package main

import (
	"crypto/hmac"
	"crypto/aes"
	"crypto/cipher"
	"encoding/base64"
	"encoding/json"
	"crypto/sha256"
	"encoding/hex"
	"context"
	"net/http"
	"net"
	"io"
	"net/http/httptest"
	"os"
	"strconv"
	"strings"
	"sync/atomic"
	"testing"
	"time"
)

func TestSignRequestCanonicalFormat(t *testing.T) {
	key:=[]byte("01234567890123456789012345678901")
	body:=[]byte(`{"ticket":"abc"}`)
	now:=time.Unix(1796555520,0).UTC()
	nonce:=strings.Repeat("a",64)
	got:=signRequest(key,"/api/v1/internal/gateway/redeem",body,now,nonce)
	parts:=strings.Split(got,"|")
	if len(parts)!=3||parts[0]!="1796555520"||parts[1]!=nonce { t.Fatalf("unexpected signature parts: %q",got) }
	sum:=sha256.Sum256(body)
	message:="POST\n/api/v1/internal/gateway/redeem\n1796555520\n"+nonce+"\n"+hex.EncodeToString(sum[:])
	m:=hmac.New(sha256.New,key);m.Write([]byte(message))
	if !hmac.Equal([]byte(parts[2]),[]byte(hex.EncodeToString(m.Sum(nil)))) { t.Fatal("signature does not match canonical HMAC") }
}
func TestOriginWildcardIsNotAccepted(t *testing.T) {
	if originAllowed("https://attacker.example",[]string{"*"}) { t.Fatal("wildcard origin must not be accepted") }
	if !originAllowed("https://console.example",[]string{"https://console.example"}) { t.Fatal("configured origin should be accepted") }
}

func TestDecryptVaultEnvelopeMatchesPHPAESGCMLayout(t *testing.T) {
	kek:=[]byte("01234567890123456789012345678901")
	dek:=[]byte("abcdefghijklmnopqrstuvwxyz123456")
	aad:="mtechcare-credential:v1:17:29:password:3"
	secretJSON,_:=json.Marshal(secret{Username:"ops",Password:"not-for-logs"})
	block,_:=aes.NewCipher(dek);gcm,_:=cipher.NewGCM(block)
	nonce:=[]byte("123456789012")
	sealed:=gcm.Seal(nil,nonce,secretJSON,[]byte(aad))
	wrapBlock,_:=aes.NewCipher(kek);wrapGCM,_:=cipher.NewGCM(wrapBlock)
	wrapNonce:=[]byte("abcdefghijkl")
	wrapped:=wrapGCM.Seal(nil,wrapNonce,dek,[]byte("vault-kek-v1"))
	env:=envelope{Type:"password",KEKVersion:"vault-kek-v1",AAD:aad,
		Ciphertext:base64.StdEncoding.EncodeToString(sealed[:len(sealed)-16]),
		Nonce:base64.StdEncoding.EncodeToString(nonce),Tag:base64.StdEncoding.EncodeToString(sealed[len(sealed)-16:]),
		WrappedDEK:base64.StdEncoding.EncodeToString(wrapped[:len(wrapped)-16]),
		WrappedDEKNonce:base64.StdEncoding.EncodeToString(wrapNonce),WrappedDEKTag:base64.StdEncoding.EncodeToString(wrapped[len(wrapped)-16:])}
	got,err:=decryptWithKEK(kek,env);if err!=nil{t.Fatalf("decrypt envelope: %v",err)}
	if got.Username!="ops"||got.Password!="not-for-logs"{t.Fatal("decrypted credential did not match input")}
	env.AAD="tampered-context"
	if _,err=decryptWithKEK(kek,env);err==nil{t.Fatal("tampered AAD must fail authentication")}
}

func TestNotifyLifecycleSignsAndSendsSessionTransition(t *testing.T) {
	key:=[]byte("01234567890123456789012345678901")
	keyFile,err:=os.CreateTemp(t.TempDir(),"gateway-hmac-")
	if err!=nil { t.Fatal(err) }
	if _,err=keyFile.WriteString(base64.StdEncoding.EncodeToString(key));err!=nil { t.Fatal(err) }
	if err=keyFile.Close();err!=nil { t.Fatal(err) }
	seen:=false
	server:=httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter,r *http.Request){
		seen=true
		if r.Method!="POST"||r.URL.Path!="/api/v1/internal/gateway/lifecycle" { t.Errorf("unexpected callback route: %s %s",r.Method,r.URL.Path) }
		body:=make([]byte,4096);n,_:=r.Body.Read(body);body=body[:n]
		ts:=r.Header.Get("X-Gateway-Timestamp");nonce:=r.Header.Get("X-Gateway-Nonce");sig:=r.Header.Get("X-Gateway-Signature")
		if len(nonce)!=64||len(sig)!=64 { t.Errorf("missing signed request headers") }
		sum:=sha256.Sum256(body)
		message:="POST\n/api/v1/internal/gateway/lifecycle\n"+ts+"\n"+nonce+"\n"+hex.EncodeToString(sum[:])
		m:=hmac.New(sha256.New,key);m.Write([]byte(message))
		if !hmac.Equal([]byte(sig),[]byte(hex.EncodeToString(m.Sum(nil)))) { t.Errorf("callback HMAC mismatch") }
		var payload lifecycleMessage
		if err:=json.Unmarshal(body,&payload);err!=nil { t.Errorf("invalid callback body: %v",err) }
		if payload.AccessSessionID!="00000000-0000-4000-8000-000000000000"||payload.GatewaySessionRef!=strings.Repeat("b",64)||payload.Status!="active" { t.Errorf("unexpected lifecycle payload: %+v",payload) }
		if _,err:=strconv.ParseInt(ts,10,64);err!=nil { t.Errorf("invalid timestamp: %v",err) }
		w.WriteHeader(http.StatusOK);_,_=w.Write([]byte(`{"success":true}`))
	}))
	defer server.Close()
	cfg:=Config{ControlPlaneURL:server.URL,HMACKeyFile:keyFile.Name()}
	data:=redemption{AccessSessionID:"00000000-0000-4000-8000-000000000000",GatewaySessionRef:strings.Repeat("b",64)}
	if err:=notifyLifecycle(context.Background(),cfg,data,"active","");err!=nil { t.Fatalf("notifyLifecycle: %v",err) }
	if !seen { t.Fatal("lifecycle callback was not sent") }
}

func TestSendHeartbeatSignsSessionAndReadsTermination(t *testing.T) {
    key:=[]byte("01234567890123456789012345678901")
    keyFile,err:=os.CreateTemp(t.TempDir(),"gateway-heartbeat-key-")
    if err!=nil { t.Fatal(err) }
    if _,err=keyFile.WriteString(base64.StdEncoding.EncodeToString(key));err!=nil { t.Fatal(err) }
    if err=keyFile.Close();err!=nil { t.Fatal(err) }
    seen:=false
    server:=httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter,r *http.Request){
        seen=true
        if r.Method!="POST"||r.URL.Path!="/api/v1/internal/gateway/heartbeat" { t.Errorf("unexpected heartbeat route: %s %s",r.Method,r.URL.Path) }
        body,readErr:=io.ReadAll(r.Body);if readErr!=nil { t.Errorf("read heartbeat: %v",readErr) }
        ts:=r.Header.Get("X-Gateway-Timestamp");nonce:=r.Header.Get("X-Gateway-Nonce");sig:=r.Header.Get("X-Gateway-Signature")
        sum:=sha256.Sum256(body)
        message:="POST\n/api/v1/internal/gateway/heartbeat\n"+ts+"\n"+nonce+"\n"+hex.EncodeToString(sum[:])
        mac:=hmac.New(sha256.New,key);mac.Write([]byte(message))
        if len(nonce)!=64||!hmac.Equal([]byte(sig),[]byte(hex.EncodeToString(mac.Sum(nil)))) { t.Errorf("heartbeat HMAC is invalid") }
        var payload heartbeatMessage
        if err:=json.Unmarshal(body,&payload);err!=nil { t.Errorf("invalid heartbeat JSON: %v",err) }
        if payload.AccessSessionID!="00000000-0000-4000-8000-000000000000"||payload.GatewaySessionRef!=strings.Repeat("c",64) { t.Errorf("unexpected heartbeat payload: %+v",payload) }
        w.WriteHeader(http.StatusOK);_,_=w.Write([]byte(`{"success":true,"data":{"terminate":true,"interval_seconds":5}}`))
    }))
    defer server.Close()
    cfg:=Config{ControlPlaneURL:server.URL,HMACKeyFile:keyFile.Name()}
    data:=redemption{AccessSessionID:"00000000-0000-4000-8000-000000000000",GatewaySessionRef:strings.Repeat("c",64)}
    terminate,err:=sendHeartbeat(context.Background(),cfg,data)
    if err!=nil { t.Fatalf("sendHeartbeat: %v",err) }
    if !seen||!terminate { t.Fatal("heartbeat should be sent and return terminate=true") }
}


func TestSSHegressAllowlistFailsClosedAndBlocksSpecialRanges(t *testing.T) {
    if _,err:=resolveAllowedTargets(context.Background(),"10.20.30.40",22,nil);err==nil {
        t.Fatal("empty SSH egress allowlist must deny all destinations")
    }
    allowed,err:=parseCIDRList("10.0.0.0/8,192.168.10.0/24")
    if err!=nil { t.Fatalf("parse allowlist: %v",err) }
    if !safeDestinationIP(net.ParseIP("10.20.30.40"),allowed) { t.Fatal("explicitly allowed private target should pass") }
    if safeDestinationIP(net.ParseIP("10.20.30.40"),nil) { t.Fatal("private target without allowlist must fail") }
    if safeDestinationIP(net.ParseIP("169.254.169.254"),[]*net.IPNet{mustCIDR(t,"169.254.0.0/16")}) { t.Fatal("link-local metadata range must remain blocked") }
    if safeDestinationIP(net.ParseIP("127.0.0.1"),[]*net.IPNet{mustCIDR(t,"127.0.0.0/8")}) { t.Fatal("loopback must remain blocked even if mistakenly allowlisted") }
    if safeDestinationIP(net.ParseIP("1.1.1.1"),allowed) { t.Fatal("unlisted public target must be denied") }
}

func TestParseCIDRListRejectsMalformedRanges(t *testing.T) {
    if _,err:=parseCIDRList("10.0.0.0/8,not-a-cidr");err==nil { t.Fatal("malformed egress CIDR must fail Gateway startup") }
}

func mustCIDR(t *testing.T,value string)*net.IPNet {
    t.Helper()
    _,network,err:=net.ParseCIDR(value)
    if err!=nil { t.Fatalf("invalid test CIDR %s: %v",value,err) }
    return network
}


func TestHeartbeatMonitorContinuesUntilControlPlaneRequestsTermination(t *testing.T) {
    key:=[]byte("01234567890123456789012345678901")
    keyFile,err:=os.CreateTemp(t.TempDir(),"gateway-heartbeat-loop-key-")
    if err!=nil { t.Fatal(err) }
    if _,err=keyFile.WriteString(base64.StdEncoding.EncodeToString(key));err!=nil { t.Fatal(err) }
    if err=keyFile.Close();err!=nil { t.Fatal(err) }

    var requests atomic.Int32
    server:=httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter,r *http.Request){
        n:=requests.Add(1)
        terminate:=n>=2
        w.Header().Set("Content-Type","application/json")
        _,_=w.Write([]byte(`{"success":true,"data":{"terminate":`+strconv.FormatBool(terminate)+`,"interval_seconds":5}}`))
    }))
    defer server.Close()

    ctx,cancel:=context.WithCancel(context.Background())
    defer cancel()
    signal:=make(chan struct{},1)
    cfg:=Config{ControlPlaneURL:server.URL,HMACKeyFile:keyFile.Name()}
    data:=redemption{AccessSessionID:"00000000-0000-4000-8000-000000000000",GatewaySessionRef:strings.Repeat("d",64)}
    go monitorHeartbeats(ctx,cfg,data,5*time.Millisecond,2,signal)
    select {
    case <-signal:
    case <-time.After(time.Second): t.Fatal("heartbeat monitor did not observe the Control Plane termination")
    }
    if requests.Load()<2 { t.Fatalf("heartbeat loop stopped too early; requests=%d",requests.Load()) }
}


func TestGatewayConnectionLimitConfigurationIsBounded(t *testing.T) {
    t.Setenv("GATEWAY_MAX_CONNECTIONS","321")
    if got:=positiveEnvInt("GATEWAY_MAX_CONNECTIONS",200,5000);got!=321 { t.Fatalf("configured connection cap = %d, want 321",got) }
    t.Setenv("GATEWAY_MAX_CONNECTIONS","0")
    if got:=positiveEnvInt("GATEWAY_MAX_CONNECTIONS",200,5000);got!=200 { t.Fatalf("invalid connection cap should use safe default, got %d",got) }
    t.Setenv("GATEWAY_MAX_CONNECTIONS","99999")
    if got:=positiveEnvInt("GATEWAY_MAX_CONNECTIONS",200,5000);got!=200 { t.Fatalf("oversized connection cap should use safe default, got %d",got) }
}
