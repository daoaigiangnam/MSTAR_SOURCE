# API Specification

## 1. Conventions

Base URL: `https://secure.mtechcare.vn/api/v1`

- REST/JSON over HTTPS.
- Versioned endpoints.
- Secure, HttpOnly, SameSite cookies for browser sessions; CSRF protection on state-changing browser requests.
- Service-to-service mTLS for internal Gateway APIs.
- Request IDs and correlation IDs on all security-sensitive operations.
- Rate limits by user, source IP, and operation.
- Idempotency-Key for session creation, revocation, and offboarding.
- Never expose credential plaintext, TOTP seeds, recovery codes, KEKs, or reusable Gateway capabilities to browser clients.

Success envelope:

```json
{
  "success": true,
  "data": {},
  "request_id": "uuid",
  "timestamp": "2026-12-05T10:00:00Z"
}
```

Error envelope:

```json
{
  "success": false,
  "error": {
    "code": "ACCESS_DENIED",
    "message": "The requested action is not permitted."
  },
  "request_id": "uuid"
}
```

## 2. Authentication and MFA

| Method | Endpoint | Purpose |
|---|---|---|
| GET | /auth/csrf | Issue session-bound CSRF token (implemented) |\n| POST | /auth/login | Verify primary credentials (CSRF + throttling implemented) |
| POST | /auth/mfa/challenge | Create MFA challenge |
| POST | /auth/mfa/verify | Verify MFA challenge |
| POST | /auth/logout | Revoke current portal session (CSRF implemented) |
| GET | /auth/me | Current user and effective identity |
| POST | /auth/password/change | Change own password |
| POST | /auth/mfa/enroll | Begin TOTP enrollment (implemented) |
| POST | /auth/mfa/confirm | Confirm TOTP enrollment and establish session (implemented) |
| POST | /auth/mfa/verify | Verify TOTP and establish session (implemented) |
| DELETE | /auth/mfa/devices/{id} | Remove an MFA device, with step-up auth |

## 3. Customers and branches

| Method | Endpoint | Purpose |
|---|---|---|
| GET | /customers | List customers visible to current user |
| POST | /customers | Create customer |
| GET | /customers/{id} | Customer details |
| PATCH | /customers/{id} | Update customer |
| GET | /customers/{id}/branches | List branches |
| POST | /customers/{id}/branches | Create branch |

## 4. Assets

| Method | Endpoint | Purpose |
|---|---|---|
| GET | /assets | List permitted assets |
| POST | /assets | Create asset |
| GET | /assets/{id} | Asset details |
| PATCH | /assets/{id} | Update asset |
| GET | /customers/{id}/assets | Customer asset inventory |
| POST | /assets/{id}/test-connection | Test through authorized connector |

All asset reads and writes must enforce tenant scope and object-level authorization.

## 5. Credential metadata

| Method | Endpoint | Purpose |
|---|---|---|
| GET | /credentials | List safe metadata only |
| POST | /credentials | Create encrypted credential |
| PATCH | /credentials/{id} | Update credential via secure admin workflow |
| POST | /credentials/{id}/rotate | Queue rotation task |
| POST | /credentials/{id}/disable | Disable credential |

There is deliberately no employee-facing `GET /credentials/{id}/password` endpoint.

Secret retrieval is an internal Control Plane-to-Gateway action. It requires mTLS, registered Gateway identity, an active session, explicit secret purpose, target binding, user/policy revalidation, and one-time grant semantics.

## 6. Access and sessions

| Method | Endpoint | Purpose |
|---|---|---|
| GET | /access/available-assets | Assets current user may access |
| POST | /access/requests | Request access/approval |
| POST | /access/sessions | Create authorized session |
| GET | /access/sessions | List own or authorized sessions |
| GET | /access/sessions/{id} | Session status |
| POST | /access/sessions/{id}/terminate | Terminate session |
| GET | /access/sessions/{id}/events | Safe session event list |

Create session request:

```json
{
  "asset_id": 125,
  "protocol": "web",
  "reason": "Troubleshoot NAS",
  "request_id": "client-generated-unique-id"
}
```

Response:

```json
{
  "success": true,
  "data": {
    "session_id": "uuid",
    "protocol": "web",
    "launch_url": "/access/launch/opaque-one-time-handle",
    "expires_in": 60
  },
  "request_id": "uuid"
}
```

The launch handle must be opaque, short-lived, one-time, bound to the user, customer, asset, protocol, Gateway, and session. It must not contain a password or reusable bearer token.

## 7. Offboarding

| Method | Endpoint | Purpose |
|---|---|---|
| POST | /offboarding | Create offboarding request |
| GET | /offboarding/{id} | Read offboarding status |
| POST | /offboarding/{id}/execute | Execute revocation workflow |
| GET | /offboarding/{id}/tasks | List revocation tasks |
| POST | /offboarding/{id}/verify | Run completion verification |

Offboarding APIs are restricted to authorized administrators and require step-up authentication.

## 8. Internal Gateway API

These endpoints are not public browser APIs:

- POST /internal/gateways/register
- POST /internal/gateways/heartbeat
- POST /internal/sessions/authorize
- POST /internal/sessions/credential-grant
- POST /internal/sessions/events
- POST /internal/sessions/close
- POST /internal/sessions/revoke

Requirements:
- mTLS with registered Gateway identity.
- Gateway status must be active and not quarantined.
- Validate session status and revocation state on every grant.
- Capability is one-time, short-lived, audience-bound, and nonce-protected.
- Return only fields required by the specific protocol adapter.
- Never log credential values or OTP values.
- Reject mismatched tenant, asset, protocol, Gateway, or session IDs.

## 9. Authorization response codes

- 400: invalid request.
- 401: unauthenticated.
- 403: authenticated but not authorized.
- 404: resource not visible to caller (avoid leaking cross-tenant existence).
- 409: state conflict or duplicate idempotency request.
- 422: validation failure.
- 429: rate limit.
- 500: generic internal failure with request ID only.

## 10. API documentation and contract tests

Maintain OpenAPI 3.1 YAML alongside implementation. Every endpoint must have:
- Request and response schema.
- Authentication requirements.
- Permission code.
- Tenant-scope behavior.
- Rate limit.
- Audit event.
- Idempotency behavior where applicable.
- Negative authorization tests.


## 11. Current implementation notes (Foundation v0.3)\n\nState-changing browser endpoints require the session-bound token from `GET /auth/csrf` in the `X-CSRF-Token` header. Login returns a rotated token after regenerating the pending-authentication session; successful MFA promotion returns another rotated token. Login failures are throttled by username+IP and source IP (default five failures per 15 minutes, then a 15-minute block). MFA enrollment and login verification use separate per-user+IP throttling scopes. Authentication events are written to `audit_logs`; passwords, OTPs and MFA seeds are excluded. Forwarded IP headers are not trusted by default.\n\nThe implementation does not yet provide account-wide lockout across multiple IPs, administrator unlock workflows, recovery codes, WebAuthn, or a durable distributed rate-limit backend. Configure the rate-limit policy for the expected deployment topology before production.\n\n## 12. Current implementation notes (Foundation v0.2)

The current code implements a pending-authentication state after password verification. Protected session state is created only after TOTP confirmation or verification. TOTP seeds are encrypted at rest using AES-256-GCM with a separately configured `MFA_ENCRYPTION_KEY`; each accepted time-step counter is stored to reject replay. The enrollment response exposes the seed and provisioning URI once to the pending user and must be handled as a secret by the client.

The implementation currently supports one active TOTP device per user. Recovery codes, WebAuthn, MFA reset administration, challenge rate limiting, and CSRF enforcement remain pending. The generic challenge, password-change, and device-removal endpoints listed above are design targets unless explicitly marked implemented.
