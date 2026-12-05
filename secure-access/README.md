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

## Implemented foundation
PHP bootstrap, PDO connection, router, primary password verification, pending MFA state, TOTP enrollment/confirmation/verification, AES-256-GCM MFA-secret encryption, one-time TOTP counter check, initial MySQL schema, and Docker topology.

## Still not production-ready
Login/MFA rate limiting and account lockout, CSRF enforcement, recovery codes, WebAuthn, admin MFA reset workflow, robust migration runner, full IAM/ABAC and tenant-safe CRUD, Vault/key custody and rotation, Gateway services, monitoring, security review, and penetration testing remain outstanding. Do not connect customer production systems or store real customer credentials yet.
