# v1.0 – Browser SSH Terminal and Session Control

## User flow

1. User signs in to the Control Plane and completes MFA.
2. The Access panel loads the user's authorized assets and visible credential metadata.
3. User submits an SSH access request with a reason.
4. An authorized approver approves the request from the same tenant. A requester cannot approve their own request.
5. The requester selects **Launch SSH**. The browser obtains a short-lived, one-time ticket from the Control Plane.
6. Browser opens `wss://<console-host>/gateway/ws` and sends the ticket in the first WebSocket text frame. The ticket is never placed in a URL or browser storage.
7. Go Gateway redeems the ticket, decrypts the Vault envelope in memory, verifies the pinned SSH host key, creates a PTY, and streams terminal bytes.
8. While the terminal is active, Gateway sends signed heartbeats every five seconds. Closing the terminal closes the WebSocket and SSH session; an authorized administrator can also request remote termination through the Control Plane.

## Browser implementation

The Admin Console embeds xterm.js 5.5.0 and FitAddon 0.10.0 from version-pinned jsDelivr URLs. These libraries render the terminal and fit the PTY dimensions; SSH credentials remain server-side. The browser must be able to load these static assets. For restricted/offline deployments, vendor the exact package assets under the same-origin public directory and remove the CDN dependency before rollout.

The WebSocket uses the current page origin and chooses `wss:` when the console is served over HTTPS. The Gateway enforces an exact Origin allowlist. Production deployment must terminate TLS at a trusted reverse proxy and must not publish Gateway port 8081 directly.

## Lifecycle callbacks and heartbeat

The Gateway invokes signed lifecycle callbacks:
- `active` after SSH authentication and PTY shell startup succeed.
- `failed` when setup fails after ticket redemption.
- `terminated` when the WebSocket/PTY handler exits after becoming active.

Each callback is HMAC-SHA256 signed with a fresh 256-bit nonce and timestamp. The Control Plane rejects stale timestamps, replayed nonces, and mismatched session references.

For active sessions:
- Gateway calls `POST /api/v1/internal/gateway/heartbeat` every five seconds.
- The Control Plane checks the current authoritative session status and returns `terminate=true` for terminating, revoked, expired, failed, or terminated sessions.
- Gateway closes the SSH session and WebSocket when termination is requested.
- Two consecutive heartbeat failures cause Gateway to close the session (fail closed); a successful heartbeat resets the failure counter.
- Gateway enforces a maximum session duration of 30 minutes.

## Tenant-scoped request inbox

The access-request list returns:
- The caller's own requests.
- For users with `access.approve`, requests belonging to customers for which the approver is a member.
- Platform administrators may see requests across tenants.

A non-platform user without `access.approve` cannot enumerate other users' requests. Approval remains enforced by the Control Plane, including the no-self-approval rule.

## Current limitations

- An ungraceful Gateway process/container/host crash can leave a session stale until an operational reconciliation job is added.
- No terminal recording, command capture, clipboard, file transfer, SSH agent forwarding, or RDP.
- The WebSocket does not yet enforce a separate per-user concurrent-session quota.
- The UI currently depends on the browser loading pinned xterm.js assets from jsDelivr; vendor the exact assets for restricted/offline production environments.
- Heartbeat and lifecycle callbacks are not a substitute for external monitoring, alerting, or a tested incident-response process.

## Verification boundary

CI checks PHP syntax and tests, MySQL migration/tenant integration tests, browser inline JavaScript syntax, Go unit and race tests, Go static analysis, host-key handshake tests, Go compilation, and Gateway image build. CI does not prove reachability to a customer SSH host, correct host-key provisioning, reverse-proxy TLS configuration, browser compatibility, or successful real terminal interaction. Perform an end-to-end test against a disposable SSH target before any production rollout.
