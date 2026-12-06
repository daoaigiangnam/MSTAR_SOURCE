# SSH Gateway End-to-End Test Plan (v1.0.1)

## Objective

Validate the complete browser-to-SSH path across the Gateway boundary, rather than testing the ticket signer, Vault envelope decryption, WebSocket handler, and SSH host-key callback only in isolation.

The first automated E2E layer will run in Go tests without requiring Docker or external customer infrastructure. It will use:
- an in-process HTTP Control Plane stub that implements the signed redeem, heartbeat, and lifecycle endpoints;
- an in-process SSH server with a generated host key and a minimal interactive session;
- a WebSocket client connected to the real Gateway terminal handler;
- temporary HMAC, Vault KEK, and known_hosts files.

A separate Compose-based smoke environment can be added after this deterministic test layer is stable.

## Test topology

```text
WebSocket test client
        |
        | /ws (ticket as first text frame)
        v
Real Gateway terminal handler
        |                         \
        | signed HMAC redeem       \ SSH + pinned host key
        v                           v
Control Plane HTTP stub         SSH test server
        |
        +-- signed heartbeat
        |
        +-- signed lifecycle callbacks
```

## Required scenarios

| ID | Scenario | Expected result |
|---|---|---|
| E2E-01 | Valid one-time ticket, valid Vault envelope, pinned SSH host key | WebSocket receives ready frame and terminal output |
| E2E-02 | Invalid or expired ticket | Gateway closes with policy violation; no SSH connection |
| E2E-03 | Ticket redemption returns HTTP 401/403 | No credential decryption or SSH connection |
| E2E-04 | Vault ciphertext, wrapped DEK, or AAD is tampered | Session fails closed; no SSH connection |
| E2E-05 | SSH server presents a changed host key | SSH handshake is rejected; no ready frame |
| E2E-06 | SSH host is absent from known_hosts | SSH handshake is rejected; no ready frame |
| E2E-07 | Browser Origin is not allow-listed | HTTP 403 before WebSocket upgrade |
| E2E-08 | Ticket is submitted more than once | Control Plane rejects the second redemption |
| E2E-09 | Control Plane heartbeat requests termination | Active WebSocket is closed and terminal session ends |
| E2E-10 | Heartbeat fails twice consecutively | Gateway terminates the session (fail closed) |
| E2E-11 | Browser closes the WebSocket | SSH session closes and terminated lifecycle callback is sent |
| E2E-12 | Successful PTY startup and shutdown | Signed active then terminated lifecycle callbacks are received |

## Security assertions

1. The browser receives neither the SSH password/private key nor the Vault envelope.
2. Launch ticket is sent in the first WebSocket message, never in URL/query parameters.
3. Redeem, heartbeat, and lifecycle requests carry valid timestamp, nonce, and HMAC headers.
4. A modified request body invalidates its HMAC.
5. Host-key verification uses the configured known_hosts callback; tests must not use an insecure callback.
6. Any authorization, Vault, host-key, or heartbeat failure ends the session without exposing internal error details to the browser.
7. Test logs and assertion messages must not print credentials, plaintext Vault payloads, or launch tickets.

## Implementation sequence

1. Add reusable test fixtures for generated HMAC/KEK keys, encrypted Vault envelopes, known_hosts, and an SSH test server.
2. Add a fake Control Plane with strict request-path, request-body, and HMAC validation.
3. Invoke the real Gateway HTTP handler through httptest and connect with the Gorilla WebSocket client.
4. Assert the PTY ready/output path and lifecycle transitions.
5. Add negative-path tests for ticket, Vault, host-key, Origin, heartbeat, and browser disconnect behavior.
6. Run `go test -race -count=1 -v ./...`, `go vet ./...`, and the existing PHP/MySQL integration tests in CI.

## Acceptance criteria

- All required scenarios above are automated or explicitly marked as deferred with a reason.
- No test uses `ssh.InsecureIgnoreHostKey`.
- Race detector and static analysis pass.
- Existing PHP foundation, MySQL migration/tenant integration, Go unit tests, and Docker image build remain green.
- A passing CI run is evidence of automated test success only; it is not a production security certification.

## Current boundary

This plan does not claim a live deployment, customer-network connectivity, production TLS/WSS validation, penetration-test completion, or operational readiness. Those require a separately controlled deployment environment and explicit operational approval.
