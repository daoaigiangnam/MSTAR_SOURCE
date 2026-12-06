package main

import (
	"crypto/hmac"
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
