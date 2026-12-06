# v0.9.4 – Gateway session lifecycle callbacks

## Scope

This milestone connects the Go SSH Gateway's PTY lifecycle to the PHP Control Plane. It does not yet provide a browser terminal UI, heartbeat-based remote termination, or session recording.

## State transitions

- The ticket redemption transaction changes an approved session from `authorized` to `launching` and assigns a random 256-bit `gateway_session_ref`.
- After SSH host-key verification, authentication, PTY allocation, and shell start succeed, Gateway reports `active`.
- When the WebSocket/SSH session closes or reaches the Gateway's hard duration limit, Gateway reports `terminated`.
- A callback is accepted only when both `access_session_id` and `gateway_session_ref` match the same database row.
- Duplicate lifecycle events are handled idempotently for already-active or already-closed sessions.

## Service authentication

The Gateway calls `POST /api/v1/internal/gateway/lifecycle` using the same HMAC-SHA256 canonical request format as ticket redemption:

```text
POST
/api/v1/internal/gateway/lifecycle
<unix-timestamp>
<64-char-random-nonce>
<sha256-hex-of-canonical-json-body>
```

Headers:
- `X-Gateway-Timestamp`
- `X-Gateway-Nonce`
- `X-Gateway-Signature`

The PHP service enforces a 60-second timestamp window and inserts the nonce into `gateway_request_nonces` to reject replay. The callback body is limited to the session ID, Gateway reference, status, and a short reason. It must never contain credentials, passwords, private keys, or terminal data.

## API

Internal service endpoint (not for browser use):

`POST /api/v1/internal/gateway/lifecycle`

Example body:

```json
{
  "access_session_id": "00000000-0000-4000-8000-000000000000",
  "gateway_session_ref": "64-character-hex-reference",
  "status": "active",
  "reason": ""
}
```

Allowed statuses: `active`, `terminated`, `failed`.

## Operational notes

- No database migration is required; the existing `access_sessions` fields from migration 008 and `gateway_request_nonces` from migration 010 are reused.
- Apply no migration for this milestone.
- Gateway and PHP Control Plane must share the same HMAC key file contents, mounted read-only.
- Clock synchronization is required because signed requests have a 60-second validity window.
- The current callback is event-based, not a heartbeat. It cannot interrupt an already-open SSH session immediately when an administrator revokes access.
- The Gateway does not record terminal input/output in this milestone.

## Verification

CI validates PHP syntax, foundation tests, MySQL migration/tenant integration tests, Go unit tests, Go binary compilation, and Gateway Docker image build. This is not a substitute for a live end-to-end test against a disposable SSH host with a provisioned known_hosts entry.
