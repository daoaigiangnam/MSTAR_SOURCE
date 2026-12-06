package main

import (
	"crypto/ed25519"
	"crypto/rand"
	"fmt"
	"net"
	"os"
	"testing"
	"time"

	"golang.org/x/crypto/ssh"
	"golang.org/x/crypto/ssh/knownhosts"
)

func newTestSSHSigner(t *testing.T) ssh.Signer {
	t.Helper()
	_, privateKey, err := ed25519.GenerateKey(rand.Reader)
	if err != nil {
		t.Fatalf("generate SSH host key: %v", err)
	}
	signer, err := ssh.NewSignerFromKey(privateKey)
	if err != nil {
		t.Fatalf("create SSH host signer: %v", err)
	}
	return signer
}

func startTestSSHServer(t *testing.T, signer ssh.Signer) (string, func()) {
	t.Helper()
	listener, err := net.Listen("tcp", "127.0.0.1:0")
	if err != nil {
		t.Fatalf("listen for SSH test server: %v", err)
	}

	serverConfig := &ssh.ServerConfig{NoClientAuth: true}
	serverConfig.AddHostKey(signer)
	done := make(chan struct{})
	go func() {
		defer close(done)
		conn, acceptErr := listener.Accept()
		if acceptErr != nil {
			return
		}
		defer conn.Close()
		_, _, requests, handshakeErr := ssh.NewServerConn(conn, serverConfig)
		if handshakeErr == nil {
			go ssh.DiscardRequests(requests)
		}
	}()

	cleanup := func() {
		_ = listener.Close()
		select {
		case <-done:
		case <-time.After(2 * time.Second):
			t.Error("SSH test server did not stop")
		}
	}
	return listener.Addr().String(), cleanup
}

func writeKnownHosts(t *testing.T, address string, signer ssh.Signer) string {
	t.Helper()
	path := t.TempDir() + "/known_hosts"
	line := knownhosts.Line([]string{address}, signer.PublicKey())
	if err := os.WriteFile(path, []byte(line+"\n"), 0600); err != nil {
		t.Fatalf("write known_hosts: %v", err)
	}
	return path
}

func performSSHHandshake(address string, callback ssh.HostKeyCallback) error {
	config := &ssh.ClientConfig{
		User:            "gateway-test",
		HostKeyCallback: callback,
		Timeout:         2 * time.Second,
	}
	conn, err := net.DialTimeout("tcp", address, 2*time.Second)
	if err != nil {
		return err
	}
	defer conn.Close()
	_ = conn.SetDeadline(time.Now().Add(2 * time.Second))
	_, _, _, err = ssh.NewClientConn(conn, address, config)
	return err
}

func TestSSHHostKeyVerificationAcceptsPinnedHost(t *testing.T) {
	signer := newTestSSHSigner(t)
	address, cleanup := startTestSSHServer(t, signer)
	defer cleanup()

	callback, err := knownhosts.New(writeKnownHosts(t, address, signer))
	if err != nil {
		t.Fatalf("load pinned known_hosts: %v", err)
	}
	if err := performSSHHandshake(address, callback); err != nil {
		t.Fatalf("pinned SSH host key should be accepted: %v", err)
	}
}

func TestSSHHostKeyVerificationRejectsChangedHostKey(t *testing.T) {
	pinnedSigner := newTestSSHSigner(t)
	actualSigner := newTestSSHSigner(t)
	address, cleanup := startTestSSHServer(t, actualSigner)
	defer cleanup()

	callback, err := knownhosts.New(writeKnownHosts(t, address, pinnedSigner))
	if err != nil {
		t.Fatalf("load pinned known_hosts: %v", err)
	}
	if err := performSSHHandshake(address, callback); err == nil {
		t.Fatal("changed SSH host key must be rejected")
	}
}

func TestSSHHostKeyVerificationRejectsUnknownHost(t *testing.T) {
	signer := newTestSSHSigner(t)
	address, cleanup := startTestSSHServer(t, signer)
	defer cleanup()

	emptyKnownHosts := t.TempDir() + "/known_hosts"
	if err := os.WriteFile(emptyKnownHosts, nil, 0600); err != nil {
		t.Fatalf("create empty known_hosts: %v", err)
	}
	callback, err := knownhosts.New(emptyKnownHosts)
	if err != nil {
		t.Fatalf("load empty known_hosts: %v", err)
	}
	if err := performSSHHandshake(address, callback); err == nil {
		t.Fatal("unknown SSH host must be rejected")
	}
}

func TestKnownHostsEntryUsesExactTargetAddress(t *testing.T) {
	signer := newTestSSHSigner(t)
	address, cleanup := startTestSSHServer(t, signer)
	defer cleanup()

	callback, err := knownhosts.New(writeKnownHosts(t, address, signer))
	if err != nil {
		t.Fatalf("load known_hosts: %v", err)
	}
	host, _, err := net.SplitHostPort(address)
	if err != nil {
		t.Fatal(err)
	}
	if host == "" {
		t.Fatal(fmt.Errorf("test SSH host must not be empty"))
	}
	if err := callback(address, nil, signer.PublicKey()); err != nil {
		t.Fatalf("exact target address should match pinned host key: %v", err)
	}
}
