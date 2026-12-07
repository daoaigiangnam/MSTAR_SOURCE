# M-Techcare SSH Gateway (v1.0)

A separate Go service that accepts browser WebSocket terminal connections, redeems one-time launch tickets with the Control Plane, decrypts the Vault envelope in memory, verifies SSH host keys against a pinned `known_hosts` file, and proxies an interactive PTY. It does not expose SSH credentials to the browser.

## Configuration

- `GATEWAY_LISTEN` (default `:8081`)
- `CONTROL_PLANE_URL` (required, internal Control Plane URL; Compose uses the isolated `control` network)
- `GATEWAY_HMAC_KEY_FILE` (required, base64 32-byte HMAC key)
- `VAULT_KEK_FILE` (required, separate base64 32-byte Vault KEK)
- `SSH_KNOWN_HOSTS_FILE` (required, pinned OpenSSH known_hosts file)
- `GATEWAY_ALLOWED_ORIGINS` (comma-separated exact browser origins; wildcard is rejected)
- `SSH_EGRESS_ALLOWED_CIDRS` (comma-separated destination CIDRs; empty means deny all SSH destinations)
- `GATEWAY_MAX_CONNECTIONS` (maximum simultaneous WebSocket handlers per Gateway replica; default 200, hard maximum 5000)

Mount HMAC key, Vault KEK and known_hosts read-only. Browser traffic must use TLS/WSS at the public reverse proxy. Compose keeps Gateway-to-Control-Plane HTTP on the isolated internal Docker network and additionally signs each request with HMAC. Do not publish port 8081 directly. Do not put secrets in environment values, command arguments, logs, or images.

## Browser protocol

1. Browser opens `wss://<console-host>/gateway/ws` with an allowed Origin.
2. Within eight seconds it sends one text frame: `{"ticket":"<launch-ticket>"}`.
3. Gateway signs the canonical Control Plane request using HMAC-SHA256, timestamp and random nonce.
4. Control Plane atomically consumes the one-time ticket and returns an encrypted Vault envelope.
5. Gateway decrypts the credential in memory, verifies the SSH host key and opens an interactive PTY.
6. Gateway sends `{"type":"ready"}`; subsequent binary WebSocket frames carry terminal bytes. Text control frames support `{"type":"resize","cols":120,"rows":36}`.

The launch ticket is not accepted in the URL or query string, avoiding common URL access-log leakage. Require HTTPS/WSS. Restrict the browser Origin to the exact console origin.

## Session lifecycle and remote termination

- The Gateway sends an HMAC-authenticated lifecycle callback after successful PTY startup (`active`) and when setup fails or the terminal ends (`failed` / `terminated`).
- While a terminal is active, the Gateway calls the Control Plane heartbeat endpoint every five seconds. Each request is HMAC-SHA256 signed with a fresh timestamp and 256-bit nonce.
- The Control Plane returns a termination decision based on the authoritative access-session state. An administrator termination, revocation, expiry, or other terminal state causes the Gateway to close the SSH session and WebSocket on the next heartbeat.
- Two consecutive heartbeat failures cause the Gateway to close the session (fail closed). A successful heartbeat resets the failure counter.
- The Gateway enforces a maximum session duration of 30 minutes, even if the Control Plane continues to respond.

Lifecycle and heartbeat requests bind both the access-session ID and unguessable Gateway session reference. The Control Plane rejects stale timestamps, replayed nonces, and mismatched session references. These messages never include credentials or terminal contents.

## SSH destination policy

The Gateway resolves each target once, checks every resolved IP against `SSH_EGRESS_ALLOWED_CIDRS`, and dials only the validated literal IP. Loopback, link-local (including cloud metadata), multicast, and unspecified addresses are always denied. An empty allowlist denies all SSH connections. Host-key verification still uses the registered asset hostname. Configure only approved customer/server CIDRs and mirror the same restrictions in the Docker host firewall.

## Important limits

- Heartbeats, Control Plane-driven remote termination, distributed per-user/per-customer concurrency quotas, and periodic session reconciliation are implemented. Compose runs the reconciler every 60 seconds.
- Session recording, command capture, clipboard/file transfer, SSH agent forwarding, RDP, and per-session audit streaming are not implemented.
- Session quotas default to two concurrent sessions per user and twenty per customer; deployment values are configurable in the Control Plane `.env`.
- The Gateway also caps simultaneous WebSocket handlers per replica (`GATEWAY_MAX_CONNECTIONS`, default 200). The application-level CIDR allowlist is not a replacement for Docker host firewall/network policy.
- Host key verification is mandatory. Provision known_hosts out of band; never use `ssh.InsecureIgnoreHostKey`.
- Before production, validate the implemented quotas, connection cap, origin policy, egress allowlist, and recovery loop on the deployment topology; complete mTLS/service-identity review, request rate limits, structured external audit shipping/alerting, fuzzing, manual disposable-target end-to-end validation, and an independent penetration test.

## Browser terminal integration

The Admin Console uses xterm.js 5.5.0 and FitAddon 0.10.0 to render the `/gateway/ws` protocol. The browser sends the one-time ticket as the first WebSocket message and sends terminal input as binary frames; terminal output is returned as binary frames. See [BROWSER-TERMINAL.md](../../docs/secure-access/BROWSER-TERMINAL.md).

For restricted/offline deployments, vendor the exact pinned xterm.js and FitAddon assets under the same-origin public directory and remove the CDN dependency before rollout.
