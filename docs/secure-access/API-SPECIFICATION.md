# Secure Access API – Foundation v0.4

## Authentication
Browser clients obtain a session-bound CSRF token from `GET /api/v1/auth/csrf`. Login and MFA endpoints use the documented pending-authentication flow. Protected endpoints require a valid PHP session and completed MFA.

## User administration

All endpoints below require an authenticated MFA session and permission checks. The legacy bootstrap `is_admin` flag grants platform-admin access for compatibility.

| Method | Endpoint | Permission | Purpose |
|---|---|---|---|
| GET | `/api/v1/users` | `users.read` | List users with assigned role codes |
| POST | `/api/v1/users` | `users.manage` | Create user and assign initial roles |
| POST | `/api/v1/users/{id}/status` | `users.manage` | Activate, lock, or disable account |
| POST | `/api/v1/users/{id}/roles` | `users.manage` | Replace role assignments |

### Create user
```json
{
  "username": "tech.user",
  "email": "tech.user@example.com",
  "full_name": "Technical User",
  "password": "use-a-long-random-password",
  "roles": ["IT_SYSTEM"]
}
```
Passwords must be at least 14 characters and are stored using Argon2id. Duplicate username/email returns HTTP 409.

### Change account status
```json
{"status": "disabled"}
```
Allowed values: `active`, `locked`, `disabled`. A caller cannot lock or disable their own account. The last active SUPER_ADMIN cannot be locked or disabled. When an account is not active, active MFA devices are revoked and active privileged-access sessions are marked revoked.

### Replace roles
```json
{"roles": ["IT_HELPDESK"]}
```
Role codes: `SUPER_ADMIN`, `IT_ADMIN`, `IT_SYSTEM`, `IT_HELPDESK`, `ONSITE`. Only a user with the SUPER_ADMIN role can grant SUPER_ADMIN. Permission checks are database-backed and take effect immediately.

## Error responses
- 401 `UNAUTHORIZED`: missing session or incomplete MFA.
- 403 `FORBIDDEN`: authenticated user lacks the required permission.
- 409 `USER_CONFLICT`, `LAST_SUPER_ADMIN`, or `SELF_LOCKOUT_BLOCKED`: state conflict.
- 422 `VALIDATION_ERROR` or `INVALID_ROLE`: invalid request.
- 503 `SERVICE_UNAVAILABLE`: unexpected persistence/service failure.
