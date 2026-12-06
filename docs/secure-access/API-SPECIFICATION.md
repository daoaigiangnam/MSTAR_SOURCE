# Secure Access API – Foundation v0.6

## Authentication and authorization
Browser clients obtain a session-bound CSRF token from `GET /api/v1/auth/csrf`. Login and MFA endpoints use the pending-authentication flow. Protected endpoints require an active user session and completed MFA. State-changing requests require `X-CSRF-Token`.

## Platform and tenant scope
- `SUPER_ADMIN` and `IT_ADMIN` have platform-wide customer and asset visibility.
- `IT_SYSTEM`, `IT_HELPDESK`, and `ONSITE` see only active customers explicitly assigned through `customer_members`.
- Tenant membership is checked server-side on every customer-specific branch/member request and on asset listing.
- A browser-supplied customer ID is never treated as proof of access. A customer outside the caller's scope returns a non-disclosing 404-style `TENANT_ACCESS_DENIED`.
- Customer create/update and branch creation require `customers.manage`; user-to-customer assignment requires `users.manage`.

## Customer administration

| Method | Endpoint | Permission | Purpose |
|---|---|---|---|
| GET | `/api/v1/customers` | `customers.read` | List customers in caller scope |
| POST | `/api/v1/customers` | `customers.manage` | Create customer |
| POST | `/api/v1/customers/{id}` | `customers.manage` | Update customer/contact/status |
| GET | `/api/v1/customers/{id}/branches` | `customers.read` + tenant scope | List customer branches |
| POST | `/api/v1/customers/{id}/branches` | `customers.manage` | Create branch |
| GET | `/api/v1/customers/{id}/members` | `users.read` + tenant scope | List customer members |
| POST | `/api/v1/customers/{id}/members` | `users.manage` | Assign active user to customer |
| POST | `/api/v1/customers/{id}/members/{user_id}/remove` | `users.manage` | Remove customer assignment |
| GET | `/api/v1/assets` | `assets.read` | List assets in caller scope |

### Create customer
```json
{
  "code": "CUSTOMER_A",
  "name": "Customer A",
  "contact_name": "IT Contact",
  "contact_email": "it@example.com",
  "contact_phone": "+84..."
}
```
Customer code must match `[A-Z0-9_-]{2,50}`. Status values are `active`, `inactive`, and `suspended`.

### Update customer
```json
{
  "name": "Customer A",
  "contact_name": "IT Contact",
  "contact_email": "it@example.com",
  "contact_phone": "+84...",
  "status": "active"
}
```

### Create branch
```json
{"name":"Head Office","address":"Ho Chi Minh City"}
```
Branch names are unique within a customer after migration 005.

### Assign user to customer
```json
{"user_id": 123}
```
Only active users and active customers can be newly assigned. The assignment is stored in `customer_members`.

## User administration

| Method | Endpoint | Permission | Purpose |
|---|---|---|---|
| GET | `/api/v1/users` | `users.read` | List users with assigned role codes |
| POST | `/api/v1/users` | `users.manage` | Create user and assign initial roles |
| POST | `/api/v1/users/{id}/status` | `users.manage` | Activate, lock, or disable account |
| POST | `/api/v1/users/{id}/roles` | `users.manage` | Replace role assignments |

Passwords must be at least 14 characters and are stored using Argon2id. Only SUPER_ADMIN can grant SUPER_ADMIN. A caller cannot lock or disable their own account. The last active SUPER_ADMIN cannot be locked or disabled.

## Error responses
- 401 `UNAUTHORIZED`: missing session or incomplete MFA.
- 403 `FORBIDDEN`: authenticated user lacks permission.
- 404 `NOT_FOUND` / `TENANT_ACCESS_DENIED`: resource missing or outside tenant scope.
- 409 `CUSTOMER_CONFLICT`, `BRANCH_CONFLICT`, `USER_CONFLICT`, or state conflict.
- 422 `VALIDATION_ERROR`: invalid request.
- 503 `SERVICE_UNAVAILABLE`: unexpected persistence/service failure.


## Asset Management v0.7

Asset records are tenant-owned. A branch, when supplied, must be an active branch belonging to the same customer. The existing composite foreign key `(customer_id, branch_id)` provides a database-level ownership guard; the API also validates it before insert/update.

### Asset types and inventory

| Method | Endpoint | Permission | Purpose |
|---|---|---|---|
| GET | `/api/v1/asset-types` | `assets.read` | List asset types |
| GET | `/api/v1/assets` | `assets.read` | List assets in caller scope |
| POST | `/api/v1/assets` | `assets.manage` + customer scope | Create asset |
| GET | `/api/v1/assets/{id}` | `assets.read` + customer scope | Read asset and endpoints |
| POST | `/api/v1/assets/{id}` | `assets.manage` + customer scope | Update asset metadata/status |
| POST | `/api/v1/assets/{id}/endpoints` | `assets.manage` + customer scope | Add connection endpoint |
| POST | `/api/v1/assets/{id}/endpoints/{endpoint_id}/remove` | `assets.manage` + customer scope | Remove endpoint |

Asset list supports optional `customer_id`, `type_id`, and `status` query filters. Non-platform users are additionally restricted to active customers assigned in `customer_members`. A supplied customer ID is checked against the caller's tenant membership before data is returned.

### Create asset request

```json
{
  "customer_id": 10,
  "branch_id": 21,
  "type_id": 6,
  "name": "Production Application Server",
  "hostname": "app01.example.internal",
  "management_ip": "10.10.10.21",
  "manufacturer": "Dell",
  "model": "PowerEdge",
  "serial_number": "SERIAL-EXAMPLE",
  "operating_system": "Ubuntu Server 24.04 LTS",
  "environment": "production",
  "criticality": "high",
  "description": "Primary application workload",
  "status": "active",
  "endpoint": {
    "protocol": "ssh",
    "label": "SSH management",
    "host": "10.10.10.21",
    "port": 22,
    "is_primary": true
  }
}
```

Allowed asset statuses: `active`, `inactive`, `maintenance`.
Allowed environments: `production`, `staging`, `development`, `dr`.
Allowed criticality: `low`, `medium`, `high`, `critical`.
Endpoint protocols: `http`, `https`, `ssh`, `rdp`; ports must be between 1 and 65535. Endpoint hosts must be IP addresses or hostnames. Endpoint removal is scoped by both asset ID and customer ID.

### Update asset request

The update endpoint accepts the same core asset metadata fields as creation, plus a status. The asset's owning customer cannot be changed through this endpoint. A branch must be active and belong to the asset's existing customer.

### Authorization model

- SUPER_ADMIN and IT_ADMIN retain platform-wide scope through existing platform-admin rules.
- Other roles can read only assets belonging to customers assigned in `customer_members`.
- Asset create/update/endpoint mutations additionally require `assets.manage`; the seeded default grants this to SUPER_ADMIN and IT_ADMIN.
- No credential values or secrets are stored in asset endpoint records. SSH/RDP gateway credential handling is a later milestone.


## Credential Vault v0.8

Credential secrets are encrypted before database persistence using envelope encryption:
- A random 256-bit Data Encryption Key (DEK) encrypts each secret payload with AES-256-GCM.
- The DEK is wrapped with the Vault Key Encryption Key (KEK), also using AES-256-GCM.
- The KEK is loaded only from the mounted file configured by `VAULT_KEK_FILE`; it is not stored in MySQL or exposed to the browser.
- AAD binds the encrypted payload to customer ID, asset ID, credential type, and secret version.
- Secret payload size is limited to 64 KiB. Allowed fields: `username`, `password`, `private_key`, `passphrase`, `token`, and `notes`.

### Endpoints

| Method | Endpoint | Permission | Purpose |
|---|---|---|---|
| GET | `/api/v1/credentials` | `credentials.read` + tenant membership + explicit grant | List metadata |
| GET | `/api/v1/credentials/{id}` | `credentials.read` + tenant membership + explicit grant | Read metadata only |
| POST | `/api/v1/credentials` | `credentials.manage` + tenant scope | Create encrypted credential |
| POST | `/api/v1/credentials/{id}/rotate` | `credentials.read` + per-credential `can_manage` grant | Replace secret; increment version |
| POST | `/api/v1/credentials/{id}/revoke` | `credentials.read` + per-credential `can_manage` grant | Revoke and remove user grants |
| POST | `/api/v1/credentials/{id}/grants` | `credentials.read` + per-credential `can_manage` grant | Grant metadata/use/manage rights to a customer member |

No public endpoint returns decrypted secret material. The `VaultCrypto` service provides authenticated decryption for a future trusted server-side Gateway integration; browser code cannot call it directly. The v0.8 console only creates, lists metadata, and revokes credentials. Secret rotation and grants are API operations at this stage.

### Create credential

```json
{
  "customer_id": 10,
  "asset_id": 21,
  "label": "Linux administrator",
  "credential_type": "password",
  "secret": {
    "username": "administrator",
    "password": "REPLACE_WITH_SECRET"
  }
}
```

For `ssh_key`, `secret.private_key` is required. For `api_token`, `secret.token` is required. For `password`, `secret.password` is required. Secret fields are never included in API responses or audit records.

### Rotate credential

```json
{"secret":{"username":"administrator","password":"NEW_SECRET_VALUE"}}
```

Rotation increments `secret_version` and creates a new random DEK. Revoked credentials cannot be rotated.

### Grant a customer member

```json
{"user_id": 123, "can_use": true, "can_manage": false}
```
The target user must be active and assigned to the credential's customer. A user with `credentials.read` plus `can_manage=true` on that credential can rotate/revoke it and manage its grants; platform administrators bypass per-credential grants. IT_HELPDESK and ONSITE have no default credential permissions. IT_SYSTEM has metadata/use permissions but still requires an explicit per-credential grant. Platform administrators retain platform-wide management scope.

### Key custody and operational warning

Generate a 32-byte random KEK, base64-encode it into a host-side file, keep it outside source control and database backups, and mount it read-only into the PHP-FPM container as `/run/secrets/vault_kek`. The file path is supplied through `VAULT_KEK_HOST_FILE`; the container path is `VAULT_KEK_FILE`. Losing the KEK makes all stored Vault entries unrecoverable. This release does not yet implement KEK rotation, recovery escrow, HSM/KMS integration, or automated secret delivery to a Gateway. Do not store production credentials until key backup/recovery and operational controls have been tested.


## Secure Gateway Control Plane v0.9

Migration 008 extends the existing `access_sessions` table with credential binding, request reason, approval/denial metadata, termination metadata, and gateway correlation fields. It adds `access.approve` and `access.read` permissions. Only SUPER_ADMIN and IT_ADMIN receive approval permission by default; IT_SYSTEM, IT_HELPDESK and ONSITE receive access-read permission, but non-platform users can list only their own requests within active customer memberships.

### SSH access request workflow

| Method | Endpoint | Permission | Purpose |
|---|---|---|---|
| GET | `/api/v1/access-requests` | `access.read` | List tenant-scoped access requests |
| POST | `/api/v1/access-requests` | `access.request` + `credentials.use` | Request SSH access |
| POST | `/api/v1/access-requests/{id}/approve` | `access.approve` | Approve a pending request |
| POST | `/api/v1/access-requests/{id}/launch-ticket` | Request owner + `access.request` + `credentials.use` | Issue a 30-second one-time Gateway launch ticket |
| POST | `/api/v1/access-requests/{id}/deny` | `access.approve` | Deny a pending request with reason |
| POST | `/api/v1/access-requests/{id}/cancel` | `access.request` | Requester cancels before Gateway launch |

Request body:

```json
{
  "asset_id": 21,
  "credential_id": 54,
  "reason": "Monthly Linux security patching"
}
```

The API accepts only an active asset with a registered SSH endpoint and an active password/SSH-key credential attached to the same asset and customer. Non-platform users must have an explicit `can_use` grant for that credential. An explicit deny or out-of-window access policy blocks the request. All requests enter `requested` and require approval; a request expires after 15 minutes. Approval revalidates the requester, account and tenant membership, active customer/asset, credential state and per-user `can_use` grant, SSH endpoint and policy, then authorizes a 30-minute launch window. Self-approval and self-denial are prohibited.

After approval, the requester may call `POST /api/v1/access-requests/{id}/launch-ticket`. The API rechecks the request owner, MFA-backed session, active user/customer/asset, SSH endpoint, credential state/type/expiry, current `can_use` grant, and current access policy. It returns a cryptographically random 256-bit URL-safe bearer ticket valid for 30 seconds. Only the SHA-256 hash is persisted. Issuing a new ticket revokes any previous unconsumed ticket for that access session. The ticket contains no username, password, private key, or other credential material. It is intended to be sent directly to a trusted Gateway over TLS and must never be written to logs or analytics.

The migration `009_gateway_launch_tickets.sql` creates the ticket table with expiry, consumption, and revocation fields. This API milestone issues tickets but does not yet provide the Gateway redemption endpoint or an SSH/WebSocket data plane. A ticket must not be treated as a usable SSH session until the trusted Gateway has redeemed it and the server has recorded the launch state.

The control plane does not open a network connection or execute SSH. `authorized` means only that the request passed approval and is eligible for a future trusted Gateway launch. Gateway ticket redemption, credential injection, session start/stop callbacks, recording, and live session heartbeats remain subsequent milestones.

All state-changing operations require the session CSRF token. Approval and denial actions are audited with customer scope. The browser must never receive decrypted Vault secrets.


## Audit log search

### GET /api/v1/audit-logs

Requires MFA-authenticated session and `audit.read` permission. Optional query parameters: `customer_id`, `from` and `to` (inclusive `YYYY-MM-DD` dates), exact `action`, `result` (`success|failure`), `page` (default 1), and `per_page` (1–100, default 25). The response returns event metadata and pagination. Platform administrators have platform-wide scope; other operational users are restricted to their own events and customer memberships. A supplied customer ID is separately checked by `requireCustomerAccess`. Both the count and result queries use the same tenant predicate.

The endpoint does not return secrets, credential ciphertext, MFA data, or session tokens. See [AUDIT-MONITORING.md](AUDIT-MONITORING.md) for the monitoring model and limitations.
