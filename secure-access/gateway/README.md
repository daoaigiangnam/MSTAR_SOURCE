# M-Techcare SSH Gateway (v0.9.5)

A separate Go service that accepts browser WebSocket terminal connections, redeems one-time launch tickets with the Control Plane, decrypts the Vault envelope in memory, verifies SSH host keys against a pinned `known_hosts` file, and proxies an interactive PTY. It does not expose SSH credentials to the browser.

## Configuration

- `GATEWAY_LISTEN` (default `:8081`)
- `CONTROL_PLANE_URL` (required, internal Control Plane URL; Compose uses the isolated `control` network)
- `GATEWAY_HMAC_KEY_FILE` (required, base64 32-byte HMAC key)
- `VAULT_KEK_FILE` (required, separate base64 32-byte Vault KEK)
- `SSH_KNOWN_HOSTS_FILE` (required, pinned OpenSSH known_hosts file)
- `GATEWAY_ALLOWED_ORIGINS` (comma-separated exact browser origins; wildcard is rejected)

Mount HMAC key, Vault KEK and known_hosts read-only. Browser traffic must use TLS/WSS at the public reverse proxy. Compose keeps Gateway-to-Control-Plane HTTP on the isolated internal Docker network and additionally signs each request with HMAC. Do not publish port 8081 directly. Do not put secrets in environment values, command arguments, logs, or images.

## Browser protocol

1. Browser opens `wss://<console-host>/gateway/ws` with an allowed Origin.
2. Within eight seconds it sends one text frame: `{"ticket":"<launch-ticket>"}`.
3. Gateway signs the canonical Control Plane request using HMAC-SHA256, timestamp and random nonce.
4. Control Plane consumes the ticket and returns an encrypted Vault envelope.
5. Gateway decrypts the credential in memory, verifies the SSH host key and opens an interactive PTY.
6. Gateway sends `{"type":"ready"}`; subsequent binary WebSocket frames carry terminal bytes. Text control frames support `{"type":"resize","cols":120,"rows":36}`.

The launch ticket is not accepted in the URL or query string, avoiding common URL access-log leakage. Require HTTPS/WSS. Restrict the browser Origin to the exact console origin.

## Important limits

- The Gateway sends HMAC-authenticated lifecycle callbacks to move sessions from launching to active and to terminated when the PTY closes. Heartbeat-driven remote termination/revocation, session recording, clipboard/file transfer, RDP, and per-session audit streaming are not yet implemented.
- The Go service enforces a hard maximum duration of 30 minutes. Network policy must restrict the Gateway's outbound SSH destinations to approved customer networks.
- Host key verification is mandatory. Provision known_hosts out of band; never use `ssh.InsecureIgnoreHostKey`.
- Before production, add mTLS/service identity, heartbeat-driven remote termination/revocation, rate limits, concurrent session limits, hardened WebSocket origin/CSP policy, structured security audit, fuzzing and an independent penetration test.


## v0.9.4 lifecycle callbacks

After a successful SSH PTY shell start, Gateway sends an HMAC-authenticated callback to `POST /api/v1/internal/gateway/lifecycle` with `status=active`. When the WebSocket/SSH PTY ends or the session reaches its maximum duration, Gateway sends `status=terminated`. Callback requests use the same timestamp + nonce + canonical-body HMAC scheme as ticket redemption, and the Control Plane stores the nonce to reject replay. The Control Plane matches both the access session ID and the unguessable Gateway session reference before accepting a transition. The callback never includes credentials or terminal contents.

This callback currently records launch success and closure. It is not a heartbeat and does not yet support immediate remote termination while a terminal is open. Browser terminal UI and session recording remain follow-on work.


## v0.9.5 browser terminal integration

The Admin Console now uses xterm.js 5.5.0 and FitAddon 0.10.0 to render the existing `/gateway/ws` protocol. The browser sends the one-time ticket as the first WebSocket message and sends terminal input as binary frames; terminal output is returned as binary frames. The Gateway invokes the signed lifecycle callback after PTY startup and when the handler exits. See [BROWSER-TERMINAL.md](../../docs/secure-access/BROWSER-TERMINAL.md).
