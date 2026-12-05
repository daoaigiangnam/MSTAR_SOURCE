# M-Techcare Secure Access – Foundation v0.2

## Requirements
- Docker Engine and Docker Compose plugin.
- Git.
- Linux host.
- Unique database credentials.
- A separate 32-byte MFA encryption key.

## Local setup
1. Copy `.env.example` to `.env`.
2. Set unique `DB_PASSWORD` and `DB_ROOT_PASSWORD`.
3. Generate an MFA key: `php -r 'echo base64_encode(random_bytes(32)), PHP_EOL;'`
4. Set the generated value as `MFA_ENCRYPTION_KEY`. Never commit it or store it with database backups.
5. Run `docker compose up -d --build`.
6. Check `curl http://localhost:8080/api/v1/health`.

The SQL files in `database/migrations` are mounted into MySQL's initialization directory and run only when the database volume is first created. Later schema changes on an existing volume require an explicit migration runner; do not delete a production volume to rerun migrations.

## Authentication and TOTP MFA flow
1. `POST /api/v1/auth/login` with username/password. This creates a short-lived pending authentication state only.
2. For a first-time MFA setup, call `POST /api/v1/auth/mfa/enroll`. The response contains a Base32 secret and an `otpauth://` URI. Display it once to the signed-in user and add it to an authenticator app.
3. Call `POST /api/v1/auth/mfa/confirm` with JSON `{"code":"123456"}` to confirm enrollment and promote the pending state to an authenticated session.
4. For subsequent logins, call `POST /api/v1/auth/mfa/verify` with the current six-digit code. Successful verification promotes the session.
5. `POST /api/v1/auth/logout` destroys the current session.

MFA endpoints use the PHP session cookie. Enrollment is available only during the five-minute pending-authentication window. TOTP secrets are encrypted with AES-256-GCM using `MFA_ENCRYPTION_KEY`; codes are checked for counter replay. Losing the encryption key makes enrolled TOTP devices unusable.

Example requests:
```json
{"username":"admin@example.com","password":"your-password"}
{"code":"123456"}
```

## Provision first administrator
Generate an Argon2id hash with PHP CLI:
```bash
php -r 'echo password_hash("REPLACE_WITH_LONG_RANDOM_PASSWORD", PASSWORD_ARGON2ID), PHP_EOL;'
```
Insert using a protected provisioning process:
```sql
INSERT INTO users (username,email,full_name,password_hash,status,is_admin)
VALUES ('platform-admin','admin@example.invalid','Platform Administrator','PASTE_ARGON2ID_HASH','active',1);
```
Never commit real credentials.

## Login security and CSRF\n\nBefore browser-based POST requests, call `GET /api/v1/auth/csrf` and send the returned `csrf_token` in the `X-CSRF-Token` header. The login response rotates the session and returns a fresh CSRF token; use that token for MFA enrollment/verification. Successful MFA promotion also rotates the session and returns another token for subsequent state-changing requests. Login, logout, MFA enrollment, MFA confirmation, and MFA verification reject missing or invalid CSRF tokens.\n\nFailed password attempts are throttled by a hash of username+source IP and by source IP. The default policy is 5 failures in 15 minutes, followed by a 15-minute block. MFA enrollment and verification use separate throttling scopes. The application records authentication outcomes in `audit_logs`; audit records contain action/result and account ID or a one-way username hash, never passwords, OTP values, or MFA seeds. The source IP is taken from `REMOTE_ADDR`; forwarded headers are deliberately not trusted until a trusted-proxy configuration exists.\n\nFor an existing MySQL volume, apply the new migration manually: `docker compose exec -T mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < database/migrations/003_login_security.sql`. For a new volume, the migration is loaded by the MySQL initialization mount.\n\n## Implemented foundation
PHP bootstrap, PDO connection, router, primary password verification, pending MFA state, TOTP enrollment/confirmation/verification, AES-256-GCM MFA-secret encryption, one-time TOTP counter check, login/MFA throttling, session-bound CSRF enforcement, authentication audit events, initial MySQL schema, and Docker topology.

## Still not production-ready
Account-wide administrative lockout workflow, recovery codes, WebAuthn, admin MFA reset workflow, robust migration runner, full IAM/ABAC and tenant-safe CRUD, Vault/key custody and rotation, Gateway services, monitoring, security review, and penetration testing remain outstanding. Do not connect customer production systems or store real customer credentials yet.
