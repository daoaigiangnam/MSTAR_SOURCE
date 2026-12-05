# M-Techcare Secure Access – Foundation v0.1

## Requirements
- Docker Engine and Docker Compose plugin.
- Git.
- Linux host.
- Unique database credentials.

## Local setup
1. Copy `.env.example` to `.env`.
2. Set `DB_PASSWORD` and `DB_ROOT_PASSWORD` in `.env`.
3. Run `docker compose up -d --build`.
4. Check `curl http://localhost:8080/api/v1/health`.

The initial SQL migration is mounted into MySQL's initialization directory and runs only when the database volume is first created. Later schema changes must use versioned migrations; do not delete a production volume to rerun migrations.

## Current endpoints
- `GET /api/v1/health`
- `POST /api/v1/auth/login`
- `POST /api/v1/auth/logout`
- `GET /api/v1/customers` (currently administrator and MFA gate only)

Login JSON:
```json
{"username":"admin@example.com","password":"your-password"}
```

Primary password verification currently returns `mfa_required: true`. It does not grant protected-resource access. MFA enrollment and verification are not yet implemented. Do not use this foundation for production authentication.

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

Change placeholders before use. Never commit real credentials.

## Current implementation
PHP bootstrap, PDO connection, router, health endpoint, primary password verification, initial MySQL schema, and Docker topology.

## Not production-ready
MFA, CSRF protection, rate limiting, account lockout, complete IAM policy enforcement, Vault/key custody, tenant-safe CRUD, Gateway services, security review, and penetration testing remain outstanding. Do not connect to customer production systems or store real customer credentials yet.

See [project architecture](../docs/secure-access/README.md).
