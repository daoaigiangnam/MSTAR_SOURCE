package main

import (
	"crypto/hmac"
	"crypto/aes"
	"crypto/cipher"
	"encoding/base64"
	"encoding/json"
	"crypto/sha256"
	"encoding/hex"
	"strings"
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
