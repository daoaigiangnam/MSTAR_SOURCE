package main

import (
	"bytes"
	"context"
	"crypto/aes"
	"crypto/cipher"
	"crypto/hmac"
	"crypto/rand"
	"crypto/sha256"
	"encoding/base64"
	"encoding/hex"
	"encoding/json"
	"errors"
	"fmt"
	"io"
	"log"
	"net"
	"net/http"
	"strconv"
	"os"
	"strings"
	"sync"
	"time"

	"github.com/gorilla/websocket"
	"golang.org/x/crypto/ssh"
	"golang.org/x/crypto/ssh/knownhosts"
)

type Config struct {
	Listen, ControlPlaneURL, HMACKeyFile, VaultKEKFile, KnownHostsFile string
	AllowedOrigins []string
	AllowedEgress []*net.IPNet
	ConnectionSlots chan struct{}
}
type ticketMessage struct { Ticket string `json:"ticket"` }
type envelope struct {
	ID int64 `json:"id"`
	Type string `json:"type"`
	SecretVersion int `json:"secret_version"`
	Ciphertext string `json:"ciphertext"`
	Nonce string `json:"nonce"`
	Tag string `json:"tag"`
	WrappedDEK string `json:"wrapped_dek"`
	WrappedDEKNonce string `json:"wrapped_dek_nonce"`
	WrappedDEKTag string `json:"wrapped_dek_tag"`
	KEKVersion string `json:"kek_version"`
	AAD string `json:"aad"`
}
type redemption struct {
	GatewaySessionRef string `json:"gateway_session_ref"`
	AccessSessionID string `json:"access_session_id"`
	Asset struct { Host string `json:"host"`; Port int `json:"port"`; Protocol string `json:"protocol"` } `json:"asset"`
	Credential envelope `json:"credential"`
	Limits struct { ConnectBySeconds int `json:"connect_by_seconds"`; SessionMaxSeconds int `json:"session_max_seconds"` } `json:"limits"`
}
type apiResponse struct { Success bool `json:"success"`; Data redemption `json:"data"`; Error *struct{Code string `json:"code"`;Message string `json:"message"`} `json:"error"` }
type secret struct { Username string `json:"username"`; Password string `json:"password"`; PrivateKey string `json:"private_key"`; Passphrase string `json:"passphrase"` }

func required(name string) string { v:=strings.TrimSpace(os.Getenv(name)); if v=="" { log.Fatalf("required environment variable %s is missing",name) }; return v }
func loadConfig() Config {
	origins:=strings.Split(os.Getenv("GATEWAY_ALLOWED_ORIGINS"),",")
	for i:=range origins { origins[i]=strings.TrimSpace(origins[i]) }
	egress,err:=parseCIDRList(os.Getenv("SSH_EGRESS_ALLOWED_CIDRS"));if err!=nil{log.Fatalf("invalid SSH_EGRESS_ALLOWED_CIDRS: %v",err)}
	maxConnections:=positiveEnvInt("GATEWAY_MAX_CONNECTIONS",200,5000)
	return Config{Listen:env("GATEWAY_LISTEN",":8081"),ControlPlaneURL:strings.TrimRight(required("CONTROL_PLANE_URL"),"/"),HMACKeyFile:required("GATEWAY_HMAC_KEY_FILE"),VaultKEKFile:required("VAULT_KEK_FILE"),KnownHostsFile:required("SSH_KNOWN_HOSTS_FILE"),AllowedOrigins:origins,AllowedEgress:egress,ConnectionSlots:make(chan struct{},maxConnections)}
}
func env(k,d string) string { if v:=os.Getenv(k);v!="" { return v };return d }
func positiveEnvInt(name string,defaultValue,maximum int) int {
    raw:=strings.TrimSpace(os.Getenv(name))
    if raw=="" { return defaultValue }
    value,err:=strconv.Atoi(raw)
    if err!=nil||value<1||value>maximum { return defaultValue }
    return value
}
func read32(path string) ([]byte,error) { b,e:=os.ReadFile(path);if e!=nil{return nil,e};v,e:=base64.StdEncoding.DecodeString(strings.TrimSpace(string(b)));if e!=nil||len(v)!=32{return nil,errors.New("key file must contain base64-encoded 32-byte key")};return v,nil }
func signRequest(key []byte,path string,body []byte,now time.Time,nonce string) string {
	ts:=fmt.Sprintf("%d",now.Unix());sum:=sha256.Sum256(body)
	msg:="POST\n"+path+"\n"+ts+"\n"+nonce+"\n"+hex.EncodeToString(sum[:])
	m:=hmac.New(sha256.New,key);m.Write([]byte(msg));return ts+"|"+nonce+"|"+hex.EncodeToString(m.Sum(nil))
}
func redeem(ctx context.Context,cfg Config,ticket string) (redemption,error) {
	var out redemption
	key,e:=read32(cfg.HMACKeyFile);if e!=nil{return out,e}
	path:="/api/v1/internal/gateway/redeem"
	body,e:=json.Marshal(ticketMessage{Ticket:ticket});if e!=nil{return out,e}
	nonceBytes:=make([]byte,32);if _,e=rand.Read(nonceBytes);e!=nil{return out,e};nonce:=hex.EncodeToString(nonceBytes)
	sig:=signRequest(key,path,body,time.Now().UTC(),nonce);parts:=strings.Split(sig,"|")
	req,e:=http.NewRequestWithContext(ctx,http.MethodPost,cfg.ControlPlaneURL+path,bytes.NewReader(body));if e!=nil{return out,e}
	req.Header.Set("Content-Type","application/json");req.Header.Set("X-Gateway-Timestamp",parts[0]);req.Header.Set("X-Gateway-Nonce",parts[1]);req.Header.Set("X-Gateway-Signature",parts[2])
	client:=&http.Client{Timeout:8*time.Second,CheckRedirect:func(*http.Request,[]*http.Request)error{return http.ErrUseLastResponse}}
	resp,e:=client.Do(req);if e!=nil{return out,e};defer resp.Body.Close()
	raw,e:=io.ReadAll(io.LimitReader(resp.Body,1<<20));if e!=nil{return out,e}
	var result apiResponse;if e=json.Unmarshal(raw,&result);e!=nil{return out,e}
	if resp.StatusCode!=http.StatusOK||!result.Success{return out,fmt.Errorf("control plane rejected ticket (HTTP %d)",resp.StatusCode)}
	if result.Data.Asset.Protocol!="ssh"||result.Data.Asset.Host==""||result.Data.Asset.Port<1||result.Data.Asset.Port>65535{return out,errors.New("control plane returned an invalid SSH endpoint")}
	return result.Data,nil
}
func decrypt(cfg Config,e envelope)(secret,error) {
	kek,err:=read32(cfg.VaultKEKFile);if err!=nil{return secret{},err}
	return decryptWithKEK(kek,e)
}
func decryptWithKEK(kek []byte,e envelope)(secret,error) {
	var out secret
	if len(kek)!=32||e.KEKVersion!="vault-kek-v1" { return out,errors.New("unsupported Vault KEK version") }
	wrapped,err:=base64.StdEncoding.DecodeString(e.WrappedDEK);if err!=nil{return out,err}
	wn,err:=base64.StdEncoding.DecodeString(e.WrappedDEKNonce);if err!=nil{return out,err}
	wt,err:=base64.StdEncoding.DecodeString(e.WrappedDEKTag);if err!=nil{return out,err}
	block,err:=aes.NewCipher(kek);if err!=nil{return out,err};gcm,err:=cipher.NewGCM(block);if err!=nil{return out,err}
	dek,err:=gcm.Open(nil,wn,append(wrapped,wt...),[]byte(e.KEKVersion));if err!=nil{return out,errors.New("Vault DEK authentication failed")}
	ct,err:=base64.StdEncoding.DecodeString(e.Ciphertext);if err!=nil{return out,err}
	n,err:=base64.StdEncoding.DecodeString(e.Nonce);if err!=nil{return out,err}
	tag,err:=base64.StdEncoding.DecodeString(e.Tag);if err!=nil{return out,err}
	dekBlock,err:=aes.NewCipher(dek);if err!=nil{return out,err};dekGCM,err:=cipher.NewGCM(dekBlock);if err!=nil{return out,err}
	plain,err:=dekGCM.Open(nil,n,append(ct,tag...),[]byte(e.AAD));if err!=nil{return out,errors.New("Vault secret authentication failed")}
	if err=json.Unmarshal(plain,&out);err!=nil{return out,errors.New("Vault secret payload is invalid")}
	if out.Username=="" { return out,errors.New("SSH credential username is missing") }
	if e.Type=="password"&&out.Password=="" { return out,errors.New("SSH password is missing") }
	if e.Type=="ssh_key"&&out.PrivateKey=="" { return out,errors.New("SSH private key is missing") }
	return out,nil
}
func sshConfig(s secret)(*ssh.ClientConfig,error) {
	var auth []ssh.AuthMethod
	if s.Password!="" { auth=append(auth,ssh.Password(s.Password)) }
	if s.PrivateKey!="" {
		var signer ssh.Signer;var err error
		if s.Passphrase!="" { signer,err=ssh.ParsePrivateKeyWithPassphrase([]byte(s.PrivateKey),[]byte(s.Passphrase)) } else { signer,err=ssh.ParsePrivateKey([]byte(s.PrivateKey)) }
		if err!=nil{return nil,errors.New("SSH private key could not be parsed")}
		auth=append(auth,ssh.PublicKeys(signer))
	}
	if len(auth)==0{return nil,errors.New("no supported SSH authentication material")}
	return &ssh.ClientConfig{User:s.Username,Auth:auth,Timeout:8*time.Second},nil
}
func originAllowed(origin string,allowed []string)bool { for _,v:=range allowed { if v=="*" { return false };if v!=""&&v==origin{return true} };return false }

// parseCIDRList returns the only network ranges to which the Gateway may open SSH sockets.
// An empty list is a deliberate fail-closed policy: no SSH destinations are reachable.
func parseCIDRList(raw string) ([]*net.IPNet,error) {
    var out []*net.IPNet
    for _,item:=range strings.Split(raw,",") {
        item=strings.TrimSpace(item)
        if item=="" { continue }
        _,network,err:=net.ParseCIDR(item)
        if err!=nil { return nil,fmt.Errorf("invalid CIDR %q",item) }
        out=append(out,network)
    }
    return out,nil
}

func safeDestinationIP(ip net.IP,allowed []*net.IPNet) bool {
    if ip==nil||ip.IsLoopback()||ip.IsLinkLocalUnicast()||ip.IsLinkLocalMulticast()||ip.IsMulticast()||ip.IsUnspecified() { return false }
    for _,network:=range allowed { if network.Contains(ip) { return true } }
    return false
}

// resolveAllowedTargets resolves once, filters every address against explicit CIDRs,
// and returns literal IP socket addresses to prevent DNS rebinding between validation and dial.
func resolveAllowedTargets(ctx context.Context,host string,port int,allowed []*net.IPNet)([]string,error) {
    if host==""||port<1||port>65535 { return nil,errors.New("invalid SSH destination") }
    if len(allowed)==0 { return nil,errors.New("SSH egress allowlist is empty") }
    var addresses []net.IPAddr
    if ip:=net.ParseIP(host);ip!=nil { addresses=[]net.IPAddr{{IP:ip}} } else {
        resolved,err:=net.DefaultResolver.LookupIPAddr(ctx,host)
        if err!=nil { return nil,errors.New("SSH destination DNS resolution failed") }
        addresses=resolved
    }
    seen:=map[string]bool{}
    var targets []string
    for _,candidate:=range addresses {
        if !safeDestinationIP(candidate.IP,allowed) { continue }
        target:=net.JoinHostPort(candidate.IP.String(),strconv.Itoa(port))
        if !seen[target] { seen[target]=true;targets=append(targets,target) }
    }
    if len(targets)==0 { return nil,errors.New("SSH destination is outside the configured egress allowlist") }
    return targets,nil
}


type heartbeatMessage struct {
    AccessSessionID string `json:"access_session_id"`
    GatewaySessionRef string `json:"gateway_session_ref"`
}
type heartbeatResponse struct {
    Success bool `json:"success"`
    Data struct { Terminate bool `json:"terminate"`; IntervalSeconds int `json:"interval_seconds"` } `json:"data"`
}
func monitorHeartbeats(ctx context.Context,cfg Config,data redemption,interval time.Duration,maxFailures int,terminateSignal chan<- struct{}) {
    if interval<=0 { interval=5*time.Second }
    if maxFailures<1 { maxFailures=2 }
    ticker:=time.NewTicker(interval);defer ticker.Stop()
    failures:=0
    for {
        select {
        case <-ctx.Done(): return
        case <-ticker.C:
            requestCtx,requestCancel:=context.WithTimeout(ctx,5*time.Second)
            terminate,heartbeatErr:=sendHeartbeat(requestCtx,cfg,data)
            requestCancel()
            if heartbeatErr!=nil {
                failures++
                log.Printf("Gateway heartbeat failed for session %s (%d/%d): %v",data.AccessSessionID,failures,maxFailures,heartbeatErr)
                if failures>=maxFailures { select { case terminateSignal<-struct{}{}: default: };return }
                continue
            }
            failures=0
            if terminate {
                log.Printf("Control Plane requested termination for session %s",data.AccessSessionID)
                select { case terminateSignal<-struct{}{}: default: }
                return
            }
        }
    }
}

func sendHeartbeat(ctx context.Context,cfg Config,data redemption)(bool,error) {
    key,err:=read32(cfg.HMACKeyFile);if err!=nil{return false,err}
    path:="/api/v1/internal/gateway/heartbeat"
    body,err:=json.Marshal(heartbeatMessage{AccessSessionID:data.AccessSessionID,GatewaySessionRef:data.GatewaySessionRef});if err!=nil{return false,err}
    nonceBytes:=make([]byte,32);if _,err=rand.Read(nonceBytes);err!=nil{return false,err}
    nonce:=hex.EncodeToString(nonceBytes);parts:=strings.Split(signRequest(key,path,body,time.Now().UTC(),nonce),"|")
    req,err:=http.NewRequestWithContext(ctx,http.MethodPost,cfg.ControlPlaneURL+path,bytes.NewReader(body));if err!=nil{return false,err}
    req.Header.Set("Content-Type","application/json");req.Header.Set("X-Gateway-Timestamp",parts[0]);req.Header.Set("X-Gateway-Nonce",parts[1]);req.Header.Set("X-Gateway-Signature",parts[2])
    client:=&http.Client{Timeout:5*time.Second,CheckRedirect:func(*http.Request,[]*http.Request)error{return http.ErrUseLastResponse}}
    resp,err:=client.Do(req);if err!=nil{return false,err};defer resp.Body.Close()
    raw,err:=io.ReadAll(io.LimitReader(resp.Body,1<<16));if err!=nil{return false,err}
    var result heartbeatResponse
    if resp.StatusCode!=http.StatusOK||json.Unmarshal(raw,&result)!=nil||!result.Success{return false,fmt.Errorf("control plane heartbeat rejected (HTTP %d)",resp.StatusCode)}
    return result.Data.Terminate,nil
}

type lifecycleMessage struct {
    AccessSessionID string `json:"access_session_id"`
    GatewaySessionRef string `json:"gateway_session_ref"`
    Status string `json:"status"`
    Reason string `json:"reason"`
}
func notifyLifecycle(ctx context.Context,cfg Config,data redemption,status,reason string) error {
    key,err:=read32(cfg.HMACKeyFile);if err!=nil{return err}
    path:="/api/v1/internal/gateway/lifecycle"
    body,err:=json.Marshal(lifecycleMessage{AccessSessionID:data.AccessSessionID,GatewaySessionRef:data.GatewaySessionRef,Status:status,Reason:reason});if err!=nil{return err}
    nonceBytes:=make([]byte,32);if _,err=rand.Read(nonceBytes);err!=nil{return err}
    nonce:=hex.EncodeToString(nonceBytes);parts:=strings.Split(signRequest(key,path,body,time.Now().UTC(),nonce),"|")
    req,err:=http.NewRequestWithContext(ctx,http.MethodPost,cfg.ControlPlaneURL+path,bytes.NewReader(body));if err!=nil{return err}
    req.Header.Set("Content-Type","application/json");req.Header.Set("X-Gateway-Timestamp",parts[0]);req.Header.Set("X-Gateway-Nonce",parts[1]);req.Header.Set("X-Gateway-Signature",parts[2])
    client:=&http.Client{Timeout:5*time.Second,CheckRedirect:func(*http.Request,[]*http.Request)error{return http.ErrUseLastResponse}}
    resp,err:=client.Do(req);if err!=nil{return err};defer resp.Body.Close()
    if resp.StatusCode!=http.StatusOK{return fmt.Errorf("lifecycle callback rejected (HTTP %d)",resp.StatusCode)}
    return nil
}
func terminal(cfg Config,known ssh.HostKeyCallback,w http.ResponseWriter,r *http.Request) {
    if cfg.ConnectionSlots!=nil {
        select {
        case cfg.ConnectionSlots<-struct{}{}:
            defer func(){<-cfg.ConnectionSlots}()
        default:
            http.Error(w,"Gateway connection capacity reached",http.StatusServiceUnavailable)
            return
        }
    }
	if !originAllowed(r.Header.Get("Origin"),cfg.AllowedOrigins){http.Error(w,"origin denied",http.StatusForbidden);return}
	upgrader:=websocket.Upgrader{ReadBufferSize:4096,WriteBufferSize:4096,CheckOrigin:func(req *http.Request)bool{return originAllowed(req.Header.Get("Origin"),cfg.AllowedOrigins)}}
	conn,err:=upgrader.Upgrade(w,r,nil);if err!=nil{return};defer conn.Close();conn.SetReadLimit(4096)
	_ = conn.SetReadDeadline(time.Now().Add(8*time.Second))
	_,raw,err:=conn.ReadMessage();if err!=nil{return}
	var msg ticketMessage;if json.Unmarshal(raw,&msg)!=nil||len(msg.Ticket)!=43 { _=conn.WriteMessage(websocket.CloseMessage,websocket.FormatCloseMessage(websocket.ClosePolicyViolation,"invalid launch ticket"));return }
	ctx,cancel:=context.WithTimeout(r.Context(),8*time.Second);defer cancel()
	data,err:=redeem(ctx,cfg,msg.Ticket);if err!=nil{log.Printf("gateway redemption rejected: %v",err);_=conn.WriteMessage(websocket.CloseMessage,websocket.FormatCloseMessage(websocket.ClosePolicyViolation,"access request rejected"));return}
	lifecycleStatus:="failed"
	lifecycleReason:="gateway_session_setup_failed"
	defer func(){callbackCtx,cancel:=context.WithTimeout(context.Background(),5*time.Second);defer cancel();if callbackErr:=notifyLifecycle(callbackCtx,cfg,data,lifecycleStatus,lifecycleReason);callbackErr!=nil{log.Printf("Gateway lifecycle callback failed for session %s: %v",data.AccessSessionID,callbackErr)}}()
	sec,err:=decrypt(cfg,data.Credential);if err!=nil{log.Printf("gateway Vault decrypt failed: %v",err);_=conn.WriteMessage(websocket.CloseMessage,websocket.FormatCloseMessage(websocket.CloseInternalServerErr,"credential unavailable"));return}
	clientCfg,err:=sshConfig(sec);if err!=nil{log.Printf("gateway SSH credential invalid: %v",err);return};clientCfg.HostKeyCallback=known
	connectSeconds:=data.Limits.ConnectBySeconds;if connectSeconds<=0||connectSeconds>30{connectSeconds=30}
	connectCtx,cancelConnect:=context.WithTimeout(r.Context(),time.Duration(connectSeconds)*time.Second);defer cancelConnect()
	address:=net.JoinHostPort(data.Asset.Host,fmt.Sprint(data.Asset.Port))
	targets,err:=resolveAllowedTargets(connectCtx,data.Asset.Host,data.Asset.Port,cfg.AllowedEgress)
	if err!=nil { log.Printf("SSH egress policy denied session %s: %v",data.AccessSessionID,err);return }
	dialer:=net.Dialer{Timeout:8*time.Second}
	var rawConn net.Conn
	var lastDialErr error
	for _,target:=range targets {
		rawConn,lastDialErr=dialer.DialContext(connectCtx,"tcp",target)
		if lastDialErr==nil { break }
	}
	if lastDialErr!=nil { log.Printf("SSH dial failed for session %s: %v",data.AccessSessionID,lastDialErr);return }
	_ = rawConn.SetDeadline(time.Now().Add(time.Duration(connectSeconds)*time.Second))
	sshConn,chans,reqs,err:=ssh.NewClientConn(rawConn,address,clientCfg);if err!=nil{rawConn.Close();log.Printf("SSH handshake failed for session %s: %v",data.AccessSessionID,err);return}
	_ = rawConn.SetDeadline(time.Time{})
	sshClient:=ssh.NewClient(sshConn,chans,reqs);defer sshClient.Close()
	session,err:=sshClient.NewSession();if err!=nil{return};defer session.Close()
	stdin,err:=session.StdinPipe();if err!=nil{return};stdout,err:=session.StdoutPipe();if err!=nil{return};stderr,err:=session.StderrPipe();if err!=nil{return}
	modes:=ssh.TerminalModes{ssh.ECHO:1,ssh.TTY_OP_ISPEED:14400,ssh.TTY_OP_OSPEED:14400}
	if err=session.RequestPty("xterm-256color",24,80,modes);err!=nil{return}
	if err=session.Shell();err!=nil{return}
	activeCtx,activeCancel:=context.WithTimeout(context.Background(),5*time.Second)
	activeErr:=notifyLifecycle(activeCtx,cfg,data,"active","")
	activeCancel()
	if activeErr!=nil{log.Printf("Gateway active lifecycle callback failed for session %s: %v",data.AccessSessionID,activeErr);return}
	lifecycleStatus="terminated"
	lifecycleReason="gateway_session_closed"
	_ = conn.SetReadDeadline(time.Time{})
	done:=make(chan struct{},3)
	var writeMu sync.Mutex
	writeMessage:=func(kind int,payload []byte)error{writeMu.Lock();defer writeMu.Unlock();_ = conn.SetWriteDeadline(time.Now().Add(10*time.Second));return conn.WriteMessage(kind,payload)}
	if writeMessage(websocket.TextMessage,[]byte(`{"type":"ready"}`))!=nil{return}
	go func(){defer func(){done<-struct{}{}}();buf:=make([]byte,4096);for{n,e:=stdout.Read(buf);if n>0{if writeMessage(websocket.BinaryMessage,buf[:n])!=nil{return}};if e!=nil{return}}}()
	go func(){defer func(){done<-struct{}{}}();buf:=make([]byte,2048);for{n,e:=stderr.Read(buf);if n>0{if writeMessage(websocket.BinaryMessage,buf[:n])!=nil{return}};if e!=nil{return}}}()
	go func(){defer func(){done<-struct{}{}}();for{kind,payload,e:=conn.ReadMessage();if e!=nil{return};if kind==websocket.BinaryMessage{if _,e=stdin.Write(payload);e!=nil{return}}else if kind==websocket.TextMessage{var ctl struct{Type string `json:"type"`;Cols int `json:"cols"`;Rows int `json:"rows"`};if json.Unmarshal(payload,&ctl)==nil&&ctl.Type=="resize"&&ctl.Cols>=20&&ctl.Cols<=500&&ctl.Rows>=5&&ctl.Rows<=200{_ = session.WindowChange(ctl.Rows,ctl.Cols)}}}}()
	max:=data.Limits.SessionMaxSeconds;if max<=0||max>1800{max=1800}
	timer:=time.NewTimer(time.Duration(max)*time.Second);defer timer.Stop()
    terminateSignal:=make(chan struct{},1)
    heartbeatCtx,cancelHeartbeat:=context.WithCancel(context.Background())
    go monitorHeartbeats(heartbeatCtx,cfg,data,5*time.Second,2,terminateSignal)
    select {
    case <-done:
    case <-timer.C:
        log.Printf("SSH session maximum duration reached: %s",data.AccessSessionID)
        lifecycleReason="maximum_session_duration_reached"
    case <-terminateSignal:
        lifecycleReason="administrator_termination"
        _=conn.WriteControl(websocket.CloseMessage,websocket.FormatCloseMessage(websocket.ClosePolicyViolation,"session terminated by administrator"),time.Now().Add(time.Second))
        _=session.Close()
        _=sshClient.Close()
    case <-r.Context().Done():
        lifecycleReason="browser_or_gateway_connection_closed"
    }
    cancelHeartbeat()
}
func main(){
	cfg:=loadConfig()
	known,err:=knownhosts.New(cfg.KnownHostsFile);if err!=nil{log.Fatalf("cannot load SSH known_hosts: %v",err)}
	mux:=http.NewServeMux()
	mux.HandleFunc("/healthz",func(w http.ResponseWriter,r *http.Request){w.Header().Set("Content-Type","application/json");_,_=w.Write([]byte(`{"status":"ok"}`))})
	mux.HandleFunc("/ws",func(w http.ResponseWriter,r *http.Request){if r.Method!=http.MethodGet{http.Error(w,"method not allowed",405);return};terminal(cfg,known,w,r)})
	server:=&http.Server{Addr:cfg.Listen,Handler:mux,ReadHeaderTimeout:5*time.Second,IdleTimeout:60*time.Second}
	log.Printf("M-Techcare SSH Gateway listening on %s",cfg.Listen)
	if err:=server.ListenAndServe();err!=nil&&!errors.Is(err,http.ErrServerClosed){log.Fatal(err)}
}
