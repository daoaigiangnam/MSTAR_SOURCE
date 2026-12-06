# v0.9.5 – Browser SSH Terminal

## User flow

1. User signs in to the Control Plane and completes MFA.
2. The Access panel loads the user's authorized assets and visible credential metadata.
3. User submits an SSH access request with a reason.
4. An authorized approver approves the request from the same tenant. A requester cannot approve their own request.
5. The requester selects **Launch SSH**. The browser obtains a short-lived, one-time ticket from the Control Plane.
6. Browser opens `wss://<console-host>/gateway/ws` and sends the ticket in the first WebSocket text frame. The ticket is never placed in a URL or browser storage.
7. Go Gateway redeems the ticket, decrypts the Vault envelope in memory, verifies the pinned SSH host key, creates a PTY, and streams terminal bytes.
8. Closing the terminal closes the WebSocket and SSH session. Gateway reports the session lifecycle to the Control Plane.

## Browser implementation

The Admin Console embeds xterm.js 5.5.0 and FitAddon 0.10.0 from version-pinned jsDelivr URLs. These libraries render the terminal and fit the PTY dimensions; SSH credentials remain server-side. The browser must be able to load these static assets. For restricted/offline deployments, vendor the exact package assets under the same-origin public directory and remove the CDN dependency before rollout.

The WebSocket uses the current page origin and chooses `wss:` when the console is served over HTTPS. The Gateway enforces an exact Origin allowlist. Production deployment must terminate TLS at a trusted reverse proxy and must not publish Gateway port 8081 directly.

## Lifecycle correction

The Gateway now invokes the existing signed lifecycle callback:
- `active` after SSH authentication and PTY shell startup succeed.
- `failed` when setup fails after ticket redemption.
- `terminated` when the WebSocket/PTY handler exits after becoming active.

Each callback is HMAC-SHA256 signed with a fresh 256-bit nonce and a timestamp. The Control Plane rejects stale timestamps, replayed nonces, and mismatched session references.

## Tenant-scoped request inbox

The access-request list returns:
- The caller's own requests.
- For users with `access.approve`, requests belonging to customers for which the approver is a member.
- Platform administrators may see requests across tenants.

A non-platform user without `access.approve` cannot enumerate other users' requests. Approval remains enforced by the Control Plane, including the no-self-approval rule.

## Current limitations

- No heartbeat is sent while a terminal remains open.
- No server-side remote terminate command is implemented yet. Closing the browser terminal ends that browser's session; it is not an administrator-initiated kill switch.
- No terminal recording, command capture, clipboard, file transfer, SSH agent forwarding, or RDP.
- The WebSocket does not yet enforce a separate per-user concurrent-session quota.
- The UI currently depends on the browser loading pinned xterm.js assets from jsDelivr.
- The Gateway uses an event callback, not periodic liveness reconciliation. If a container or host is killed ungracefully, a session may remain in a stale state until an operational reconciliation job is added.

## Verification boundary

CI checks PHP syntax and tests, MySQL migration/tenant integration tests, browser inline JavaScript syntax, Go unit tests, Go compilation, and Gateway image build. CI does not prove reachability to a customer SSH host, correct host-key provisioning, reverse-proxy TLS configuration, browser compatibility, or successful real terminal interaction. Perform an end-to-end test against a disposable SSH target before any production rollout.
