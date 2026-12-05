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
