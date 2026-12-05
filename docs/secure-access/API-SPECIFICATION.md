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
