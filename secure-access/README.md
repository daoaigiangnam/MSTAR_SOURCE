# M-Techcare Secure Access – Foundation v0.4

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

## Login security and CSRF

Before browser-based POST requests, call `GET /api/v1/auth/csrf` and send the returned `csrf_token` in the `X-CSRF-Token` header. The login response rotates the session and returns a fresh CSRF token; use that token for MFA enrollment/verification. Successful MFA promotion also rotates the session and returns another token for subsequent state-changing requests. Login, logout, MFA enrollment, MFA confirmation, and MFA verification reject missing or invalid CSRF tokens.

Failed password attempts are throttled by a hash of username+source IP and by source IP. The default policy is 5 failures in 15 minutes, followed by a 15-minute block. MFA enrollment and verification use separate throttling scopes. The application records authentication outcomes in `audit_logs`; audit records contain action/result and account ID or a one-way username hash, never passwords, OTP values, or MFA seeds. The source IP is taken from `REMOTE_ADDR`; forwarded headers are deliberately not trusted until a trusted-proxy configuration exists.

For an existing MySQL volume, apply the new migration manually: `docker compose exec -T mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < database/migrations/003_login_security.sql`. For a new volume, the migration is loaded by the MySQL initialization mount.

## Implemented foundation
PHP bootstrap, PDO connection, router, primary password verification, pending MFA state, TOTP enrollment/confirmation/verification, AES-256-GCM MFA-secret encryption, one-time TOTP counter check, login/MFA throttling, session-bound CSRF enforcement, authentication audit events, initial MySQL schema, and Docker topology.

## Still not production-ready
Account-wide administrative lockout workflow, recovery codes, WebAuthn, admin MFA reset workflow, robust migration runner, full IAM/ABAC, external audit-log shipping/alerting, independent security review, and penetration testing remain outstanding. Vault envelope encryption and versioned KEK re-wrapping are implemented; production key custody, escrow and rotation drills still require operational validation.

## Foundation v0.4 – User management and RBAC

Apply the additive migration on an existing database:
```bash
docker compose exec -T mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < database/migrations/004_user_rbac.sql
```
For a new database volume, the migration is included in the MySQL initialization directory.

The API requires an authenticated session with completed MFA. Administrative endpoints additionally require the `users.read` or `users.manage` permission (the legacy `is_admin=1` bootstrap administrator is treated as a platform administrator).

- `GET /api/v1/users` – list up to 500 users and role codes.
- `POST /api/v1/users` – create a user; JSON fields: `username`, `email`, `full_name`, `password` (minimum 14 characters), `roles` (array of role codes).
- `POST /api/v1/users/{id}/status` – set `status` to `active`, `locked`, or `disabled`. Disabling/locking the caller and disabling the last active SUPER_ADMIN are blocked. Active MFA devices are revoked and active access sessions are marked revoked when an account is not active.
- `POST /api/v1/users/{id}/roles` – replace role assignments. Only a user with the SUPER_ADMIN role can grant that role.

Role grants are seeded least-privilege defaults for SUPER_ADMIN, IT_ADMIN, IT_SYSTEM, IT_HELPDESK, and ONSITE. Permission checks query the database on each request so role/status changes take effect without waiting for session expiry. Role and account status changes are written to the audit log.

All state-changing browser requests must continue to include the current `X-CSRF-Token` header. The API does not expose password hashes, MFA secrets, or session identifiers.

## Remaining hardening
This release is an API foundation, not a finished administration UI. Before production, add recovery-code and MFA reset approval workflows, account-wide lockout controls, session inventory/revocation UI, robust migrations, comprehensive integration tests, and an independent security review. The existing bootstrap `is_admin` flag remains a compatibility bypass and should be replaced with an explicit, audited SUPER_ADMIN bootstrap process in a later migration.

## Foundation v0.5 – Administration Console

After deployment, open `/admin.html` over HTTPS and sign in with a platform account. The console supports MFA enrollment/verification, user listing, account creation, role assignment, and account activation/deactivation. See [ADMIN-CONSOLE.md](../docs/secure-access/ADMIN-CONSOLE.md) for the workflow and current limitations. Authorization remains enforced by the API; the browser UI is not a security boundary.


## Foundation v0.6 – Customer and Tenant Management

Apply migration 005 to an existing database after taking a verified backup:

```bash
docker compose exec -T mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < database/migrations/005_customer_tenant.sql
```

Before applying migration 005 to a database with existing branch records, check for duplicate branch names within a customer because the migration adds a unique key:

```sql
SELECT customer_id, name, COUNT(*) AS duplicates
FROM customer_branches
GROUP BY customer_id, name
HAVING COUNT(*) > 1;
```

Resolve any duplicates before migration. The migration adds customer contact fields, a customer-member lookup index, and unique branch names per customer. Existing customer memberships are preserved. It deliberately does not automatically assign users to every customer.

Tenant scope:
- SUPER_ADMIN and IT_ADMIN have platform-wide customer and asset visibility.
- IT_SYSTEM, IT_HELPDESK and ONSITE see only active customers assigned in `customer_members`.
- Customer-specific branch/member reads and asset lists are scoped on the server. Customer IDs submitted by a browser do not grant access.
- Customer create/update and branch creation require `customers.manage`; user assignment/removal requires `users.manage`.

New endpoints and request examples are documented in [API-SPECIFICATION.md](API-SPECIFICATION.md). The administration page now includes a basic customer creation/list panel. Branch and membership assignment are available through the API; a richer workflow UI is still pending.

This release adds the tenant-scope foundation but is not a complete production-ready multi-tenant product. Before production, add integration tests against MySQL, branch update/deactivation workflows, customer deletion/retention policy, tenant-scoped audit querying, session inventory, gateway services, and an independent security review.


Runtime note: the v0.6 customer controller validates UTF-8 text lengths without requiring the optional PHP `mbstring` extension; the current PHP-FPM image installs `pdo_mysql` and `opcache`.


## Foundation v0.7 – Asset Management

For an existing database, back up and verify the backup before applying migration 006:

```bash
docker compose exec -T mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < database/migrations/006_asset_management.sql
```

Migration 006 adds inventory metadata to assets (manufacturer, model, serial number, operating system, environment, criticality, and description) and a label/index for asset connection endpoints. It is additive; it does not delete existing inventory.

Implemented:
- Asset type catalog endpoint.
- Tenant-scoped asset list and detail.
- Asset creation and metadata/status update.
- Endpoint creation/removal for HTTP, HTTPS, SSH, and RDP.
- Customer membership and branch ownership checks at the API layer.
- Database composite foreign keys already present in migration 001 ensure a branch and endpoint cannot be attached to an asset under a different customer.
- Basic authenticated Asset Inventory panel in `/admin.html`.

New API details and JSON examples are in [API-SPECIFICATION.md](../docs/secure-access/API-SPECIFICATION.md).

The current administration panel supports basic asset creation, listing, and detail inspection. Full edit workflows, branch selection, bulk import, asset lifecycle approvals, and MySQL-backed integration tests remain future work. Endpoint records contain connection coordinates only; they do not contain passwords, private keys, or other credentials. Do not use this release to store customer secrets or enable production SSH/RDP access.


## Foundation v0.8 – Credential Vault

Migration 007 creates encrypted credential records and per-user grants. Back up MySQL before applying it to an existing database:

```bash
docker compose exec -T mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < database/migrations/007_credential_vault.sql
```


### Vault KEK rotation procedure

The active KEK is selected by `VAULT_KEK_VERSION` and `VAULT_KEK_FILE`. During rotation, retain the old KEK as a read-only file and configure `VAULT_KEK_PREVIOUS_FILES` as comma-separated `version=/absolute/path` entries. The rotation utility never prints secret values.

1. Back up the database and both old/new KEK files using the approved encrypted backup process.
2. Provision a new random 32-byte base64 KEK in a protected host file. Mount it as the active `VAULT_KEK_FILE`; set a new `VAULT_KEK_VERSION`.
3. Keep the old key available in `VAULT_KEK_PREVIOUS_FILES`. Recreate PHP-FPM and the CLI container environment so both keys are available.
4. Run a dry run: `docker compose exec php-fpm php /var/www/app/bin/rotate_vault_kek.php`. Review scanned, would-rewrap, and failed counts. This mode does not update MySQL.
5. Apply: `docker compose exec php-fpm php /var/www/app/bin/rotate_vault_kek.php --apply`. The command updates only wrapped DEK fields and `kek_version`, using compare-and-swap on the previous version. It processes rows in bounded batches and exits non-zero if any row fails.
6. Run the dry run again; it must report zero rows to re-wrap. Verify representative credentials can be decrypted by the trusted server-side service and complete a restore drill before retiring the old key.
7. Keep the old key escrowed according to retention policy until all database backups that depend on it have expired.

Never remove the previous key merely because the live database is fully rotated: historical database backups may still require it. Do not run rotation concurrently from multiple operators. The command is intentionally CLI-only and defaults to dry-run.

### Provision the Vault KEK

Generate a unique 32-byte key on the deployment host. Never paste the key into Git, chat, the database, or a browser:

```bash
sudo install -d -o 10001 -g 10001 -m 0700 /etc/mtechcare
sudo sh -c 'umask 077; php -r "echo base64_encode(random_bytes(32)), PHP_EOL;" > /etc/mtechcare/vault-kek'
sudo chown 10001:10001 /etc/mtechcare/vault-kek
sudo chmod 0400 /etc/mtechcare/vault-kek
```

Set these values in the deployment `.env` (not in Git):

```dotenv
VAULT_KEK_HOST_FILE=/etc/mtechcare/vault-kek
VAULT_KEK_FILE=/run/secrets/vault_kek
```

The Compose stack mounts the host file as a container secret for PHP-FPM only. Recreate PHP-FPM after provisioning. The MySQL container does not receive the KEK. Back up the KEK separately using the organization's approved encrypted key-escrow process; a database backup without its KEK cannot restore credentials.

### Cryptographic design

Each credential receives a random 256-bit DEK. AES-256-GCM encrypts the JSON secret payload; the DEK is separately wrapped with the KEK. The authenticated additional data binds the ciphertext to customer, asset, credential type, and secret version. Credential secret rotation creates a new DEK and increments the secret version. KEK rotation is a separate operation: `VaultCrypto::rewrap()` re-wraps the existing DEK under the active KEK without changing the encrypted secret payload. Tampering or changing the associated tenant/asset context causes decryption to fail.

The API returns metadata only. There is deliberately no browser-facing secret reveal endpoint. The server-side `VaultCrypto` service is intended for a future trusted Gateway integration. Secret values are never written to audit logs.

### Permission model

- SUPER_ADMIN and IT_ADMIN receive Vault read/use/manage permissions.
- IT_SYSTEM receives read/use permissions but requires an explicit per-credential user grant.
- IT_HELPDESK and ONSITE receive no default Vault permission.
- Customer membership and per-credential grants are checked server-side.
- The current console supports credential creation, metadata listing, and revocation. Rotation and grants are API-only for this milestone.

Do not use production customer credentials until KEK recovery/escrow, a staged KEK rotation drill, operational monitoring, and an independent security review have been completed.


## Foundation v0.8.1 – Security hardening and MySQL integration tests

The CI workflow now starts an ephemeral MySQL 8 service, installs `pdo_mysql`, applies migrations 001–007 in order to an isolated CI database, and verifies the Vault schema and tenant ownership constraints. The integration suite checks that a credential cannot reference an asset owned by another customer and that a credential grant cannot be attached under a different customer ID. It also checks the legacy active `is_admin=1` bootstrap administrator retains platform-wide scope.

The application change in this hardening pass makes `AccessControl::isPlatformAdmin()` explicitly honor an active legacy bootstrap administrator. This keeps the tenant-scope behavior consistent with the existing compatibility contract rather than relying only on migration 004 to have assigned a SUPER_ADMIN role.

Run the same checks locally against a disposable MySQL 8 database:

```bash
docker compose exec php-fpm php tests/run.php
docker compose exec php-fpm php tests/mysql_integration.php
```

The integration test applies migrations to the database named by `DB_DATABASE`; use a throwaway database only. Do not point it at an existing or production database. The test fixtures are rolled back after assertions, but migration DDL is not transactional.

CI success proves the migration sequence and selected database constraints work in the ephemeral CI database. It does not replace API-level authorization tests, deployment key-escrow validation, browser testing, penetration testing, or an independent security review.


## Foundation v0.9 – Secure Gateway Control Plane (SSH request and approval)

Migration 008 adds SSH access-request metadata and approval permissions to the existing `access_sessions` table. For an existing database, back up and verify the backup, then apply it explicitly:

```bash
docker compose exec -T mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < database/migrations/008_access_control_plane.sql
```

New API routes:
- `GET /api/v1/access-requests` – tenant-scoped request/session metadata.
- `POST /api/v1/access-requests` – request SSH access with `asset_id`, `credential_id`, and a business reason.
- `POST /api/v1/access-requests/{id}/approve` – approve a pending request; SUPER_ADMIN/IT_ADMIN only by default.
- `POST /api/v1/access-requests/{id}/deny` – deny with a mandatory reason.
- `POST /api/v1/access-requests/{id}/cancel` – requester cancels a request or approved launch authorization.

The request endpoint verifies active customer/asset state, a registered SSH endpoint, a password or SSH-key Vault entry bound to that exact asset/customer, the caller's customer membership, the `credentials.use` permission, and an explicit per-credential `can_use` grant (except platform administrators). An explicit deny or out-of-window access policy blocks the request. Every request requires approval, expires after 15 minutes, and an approved request has a 30-minute launch window. Approval rechecks tenant membership, account state, active customer/asset, credential state and the requester's per-credential use grant, SSH endpoint and access policy. Requesters cannot approve or deny their own requests.

**Important boundary:** v0.9 at this point is the Gateway Control Plane only. It does not create an SSH socket, launch a terminal, proxy SSH traffic, decrypt credentials for a browser, or provide session recording. The `authorized` status is an approval decision, not proof that a remote connection has started. The SSH Gateway Data Plane and its trusted Vault integration are a separate implementation milestone.


## Foundation v0.9.1 – Gateway launch ticket broker

Apply migration 009 to an existing database only after taking and verifying a backup. Confirm migrations 001–008 have already been applied:

```bash
docker compose exec -T mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < database/migrations/009_gateway_launch_tickets.sql
```

The new endpoint `POST /api/v1/access-requests/{id}/launch-ticket` is available only to the authenticated requester with completed MFA, `access.request`, and `credentials.use`. It accepts no request body. It checks that the SSH request is still authorized and within its launch window, the requester remains active and assigned to the customer, the asset and SSH endpoint remain active, the credential is still active and attached to the same asset/customer, the current per-user `can_use` grant remains valid, and the access policy still allows the connection.

A successful response contains a random 256-bit URL-safe bearer ticket with a 30-second lifetime. The raw ticket is returned once and only its SHA-256 hash is stored in MySQL. Issuing a replacement ticket revokes previous unconsumed tickets for the same access session. Never log, persist in browser local storage, or include this token in analytics. Use HTTPS when passing it to the trusted Gateway.

This milestone only issues the ticket. It does not redeem tickets, decrypt credentials for a Gateway, establish SSH, or create a browser terminal. Do not expose a public SSH Gateway or treat an `authorized` request as an active session until the Gateway redemption protocol, one-time atomic consumption, service authentication, credential delivery, session callbacks, and termination controls are implemented and tested.


## Foundation v0.9.2 – Signed Gateway ticket redemption

Apply migration 010 to an existing database after verifying a backup:

```bash
docker compose exec -T mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < database/migrations/010_gateway_request_nonces.sql
```

The internal endpoint `POST /api/v1/internal/gateway/redeem` authenticates the trusted Gateway using HMAC-SHA256, a 60-second timestamp window, and a one-time 256-bit nonce. It accepts a single launch-ticket field, locks and validates the ticket, rechecks account/tenant/credential/policy state, atomically consumes the ticket, and moves the access session to `launching`. The response contains the SSH endpoint and encrypted Vault envelope only; the Gateway must decrypt locally with its separately provisioned KEK. See [GATEWAY-REDEMPTION.md](GATEWAY-REDEMPTION.md) for the signing contract and deployment requirements.

This is a Control Plane redemption contract, not a complete SSH Gateway. Configure `GATEWAY_HMAC_KEY_FILE` with an independently generated 32-byte key file. Keep the endpoint on a private TLS network. Implement the Gateway's local Vault decryption, SSH connection broker, lifecycle callbacks, termination/revocation handling, key rotation, and independent security review before production.


## v0.9.3 – Go SSH Gateway (experimental)

The separate Go Gateway is built from `gateway/` and is reverse-proxied by Nginx at `/gateway/ws`. It redeems the launch ticket over the isolated Docker control network, decrypts the Vault envelope in memory, validates the SSH host key using a provisioned OpenSSH `known_hosts` file, and proxies an interactive PTY over WebSocket. It does not send SSH passwords or private keys to the browser.

Before starting Compose, configure these additional values in `.env`:
- `GATEWAY_ALLOWED_ORIGINS`: exact browser origin, e.g. `https://pam.example.com` (no wildcard).
- `SSH_KNOWN_HOSTS_HOST_FILE`: absolute host path to a curated OpenSSH known_hosts file.
- Keep `GATEWAY_HMAC_KEY_HOST_FILE` and `VAULT_KEK_HOST_FILE` pointing to distinct protected files.

Provision host keys out of band from a trusted source. Do not generate trust by blindly running `ssh-keyscan` against an unverified target. The Gateway service is not published directly; only Nginx exposes the WebSocket route. See [gateway README](gateway/README.md).

This section describes the initial data-plane milestone and is superseded by the v1.0 implementation and runtime-security sections below. Lifecycle callbacks, heartbeat, central termination/revocation, distributed session quotas, Gateway connection caps, API throttling, and periodic reconciliation are now implemented. Real SSH end-to-end validation and independent security testing are still required before production.


## v0.9.5 – Browser SSH Terminal

The Admin Console now includes an SSH Access panel to submit requests, view the caller's requests, approve requests when the current user has `access.approve` within the tenant, and launch an authorized SSH session in an embedded browser terminal. The terminal uses xterm.js 5.5.0 and FitAddon 0.10.0 from pinned jsDelivr URLs; offline deployments should vendor these assets same-origin.

The browser receives only a 30-second single-use launch ticket. The Go Gateway redeems it, decrypts the Vault envelope in memory, verifies the pinned SSH host key, and proxies PTY bytes over WebSocket. Credentials are never returned to the browser.

The Gateway now calls the signed lifecycle endpoint after PTY shell startup (`active`), on setup failure after redemption (`failed`), and when an active WebSocket/PTY handler exits (`terminated`). The callback uses HMAC-SHA256, a fresh nonce and a timestamp.

The access-request inbox is tenant-scoped: ordinary users see their own requests; users with `access.approve` also see requests in customers where they are members; platform administrators retain platform-wide visibility. The requester cannot approve their own request.

See [BROWSER-TERMINAL.md](../docs/secure-access/BROWSER-TERMINAL.md).

**Not production-ready:** heartbeat, administrator-initiated remote termination, stale-session reconciliation, per-user/per-customer concurrency quotas, Gateway connection caps, and API throttling are implemented and covered by CI. The Admin Console JavaScript is served as a same-origin asset to comply with CSP. Real SSH end-to-end testing, browser compatibility testing, independent security review, external audit-log shipping, and penetration testing remain outstanding.


## v0.9.6 – SSH Session Control

The Go Gateway now sends HMAC-authenticated heartbeats every five seconds while an SSH PTY is active. The Control Plane verifies timestamp and one-time nonce, updates `last_activity_at`, and signals whether the session must terminate. The Gateway closes the SSH client and WebSocket when the Control Plane requests termination. Two consecutive heartbeat failures cause fail-closed disconnection.

Migration 011 adds the dedicated `access.terminate` permission for `SUPER_ADMIN` and `IT_ADMIN`. The Admin Console exposes **Ngắt phiên SSH** for active/launching sessions only when the current user has this permission and tenant scope. The API records the actor and required reason, moves the session to `terminating`, and the Gateway observes the request on its next heartbeat.

A CLI reconciler is available at `bin/reconcile_gateway_sessions.php`. Schedule it once per minute: it marks active sessions with no heartbeat for 30 seconds and launching sessions with no heartbeat for 45 seconds as `failed`. This handles stale database state after an ungraceful Gateway crash; it does not itself kill a live SSH process.

See [SESSION-CONTROL.md](../docs/secure-access/SESSION-CONTROL.md). Apply migration 011 manually to existing databases after a verified backup. Do not claim production readiness until an end-to-end remote-termination test has been run against a disposable SSH target.


## v0.9.7 – Security Audit & Monitoring

The Admin Console now includes a searchable Security Audit & Monitoring panel. The API `GET /api/v1/audit-logs` supports date range, exact action, result, customer, and pagination filters. All filters are validated server-side; the tenant predicate applies to both count and data queries. Platform admins retain platform scope; operational roles see their own events and events for assigned customers only. The response contains event metadata, never Vault secret material or authentication tokens.

Migration 012 adds tenant/time and action/time indexes and grants `audit.read` to operational roles. Apply migration 012 manually to an existing database after backup. This is an audit viewer, not a SIEM or immutable compliance archive: alerting, log forwarding, retention automation, and tamper-evident storage remain future work.

See [AUDIT-MONITORING.md](../docs/secure-access/AUDIT-MONITORING.md).


## v0.9.8 – Tenant-scoped Audit CSV Export

The Security Audit & Monitoring panel now supports CSV export using the currently selected date, result, and action filters. The export endpoint independently enforces `audit.read` and the same server-side tenant visibility predicate as the JSON audit listing API. It is capped at 10,000 rows, includes correlation IDs, uses UTF-8 BOM for spreadsheet compatibility, and neutralizes spreadsheet formula prefixes. See [AUDIT-MONITORING.md](../docs/secure-access/AUDIT-MONITORING.md).

This is an operational export, not an immutable compliance archive. It does not replace external log shipping, protected retention, tamper-evident storage, or SIEM alerting.


## Foundation v1.0 – SSH Gateway Data Plane

The Go SSH Gateway is now implemented as a separate service under `gateway/`. It accepts browser WebSocket terminal connections through the Nginx reverse proxy, redeems one-time launch tickets over the private Control Plane network, decrypts the Vault envelope in Gateway memory, validates the SSH server host key against a curated OpenSSH `known_hosts` file, and proxies an interactive PTY. SSH passwords and private keys are never sent to the browser.

### Runtime security controls

- Gateway is not published directly to the host; browser traffic reaches it through the Nginx `/gateway/ws` reverse-proxy route.
- Browser Origin must exactly match an entry in `GATEWAY_ALLOWED_ORIGINS`; wildcard origins are rejected.
- Control Plane requests use HMAC-SHA256, timestamp freshness, and one-time nonces.
- Launch tickets are single-use and short-lived; the raw ticket is sent only in the first WebSocket message, not in a URL.
- Vault KEK and Gateway HMAC key are separate read-only container secrets. The Gateway decrypts the credential in memory.
- SSH host key verification is mandatory. Provision `known_hosts` out of band from a trusted source; never trust an unverified `ssh-keyscan` result.
- Heartbeats run every five seconds. Two consecutive heartbeat failures close the SSH connection (fail closed); Control Plane termination is observed on the next successful heartbeat.
- Gateway enforces a maximum SSH session duration of 30 minutes.

See [Gateway deployment and protocol](gateway/README.md), [browser terminal](../docs/secure-access/BROWSER-TERMINAL.md), and [session control](../docs/secure-access/SESSION-CONTROL.md).

### Verification status and production boundary

CI runs Go unit tests with the race detector, `go vet`, a static Gateway build, and a Gateway Docker image build. CI success does not prove connectivity to a real customer SSH host. Before production, run the documented end-to-end test against a disposable SSH target through the actual TLS reverse proxy and verify ticket replay rejection, host-key mismatch rejection, heartbeat loss, administrator termination, and stale-session reconciliation.

Session recording, command capture, file transfer, RDP, external immutable audit retention, independent penetration testing, and live SSH end-to-end validation remain outside this code milestone. The Gateway now has an explicit destination CIDR allowlist, distributed per-user/per-customer concurrency quotas, and a Compose-managed 60-second session reconciler. Production still requires host firewall enforcement, TLS/service-identity review, log shipping/alerting, recovery drills, and independent security review.


## Dynamic public domain and HTTPS reverse-proxy configuration

The public domain is not compiled into the application or Gateway. Set `APP_URL` to the deployment's canonical public URL in the server-side `.env` file. Unless explicitly overridden, Docker Compose uses that URL as the Gateway's exact allowed browser Origin. For multiple front-end origins, set `GATEWAY_ALLOWED_ORIGINS` to a comma-separated list of exact origins (scheme + host + optional port); wildcards are rejected.

When HTTPS terminates at an upstream reverse proxy and the internal Nginx/PHP-FPM hop is HTTP, set `FORCE_SECURE_COOKIES=true`. This explicitly enables the PHP session cookie's `Secure` attribute. The application does not trust arbitrary `X-Forwarded-Proto` values, because PHP-FPM cannot independently identify the original edge proxy behind the internal Nginx hop. Keep the application port reachable only from the trusted reverse proxy/firewall; do not expose the internal HTTP listener directly to the Internet.

For a new domain, update only `APP_URL` (and, if needed, `GATEWAY_ALLOWED_ORIGINS`) in the deployment `.env`, configure the TLS certificate at the edge proxy, then recreate the stack. No source-code change or rebuild is required solely for a domain change.


### SSH target egress policy

The Go Gateway enforces `SSH_EGRESS_ALLOWED_CIDRS` before opening any SSH socket. Configure a comma-separated list of only the customer/server network ranges approved for this Gateway instance. An empty value denies every SSH destination. Targets are resolved once and the Gateway dials the validated literal IP address, preventing a DNS change between policy validation and connection. Loopback, link-local (including cloud metadata), multicast, and unspecified addresses are denied even if mistakenly included in an allowlist. Host-key verification continues to use the registered asset hostname and its curated `known_hosts` entry.

This application-layer allowlist is an additional control, not a replacement for host/network firewall policy. Restrict the Docker host's outbound traffic to the same approved ranges and required control-plane services. Do not use broad ranges such as `0.0.0.0/0` or `::/0`.


### Distributed concurrent-session quotas

The Control Plane enforces concurrent SSH session quotas inside the same MySQL transaction that redeems a one-time ticket. It serializes quota checks on the customer and requester rows, so multiple Gateway replicas cannot bypass the configured limits by racing. Defaults are two concurrent sessions per user and twenty per customer. Configure `GATEWAY_MAX_CONCURRENT_SESSIONS_PER_USER` and `GATEWAY_MAX_CONCURRENT_SESSIONS_PER_CUSTOMER` in the deployment `.env`; accepted values are positive integers within safe upper bounds. Sessions in `launching`, `active`, or `terminating` count toward the quota until the lifecycle is closed or reconciled. A quota breach returns HTTP 429 and does not consume the launch ticket.


### API abuse protection

Authentication already applies account/IP failure throttling, and MFA verification has replay protection plus failed-attempt throttling. The Control Plane now also applies shared MySQL-backed request windows to SSH access requests (10/minute), approvals (20/minute), launch-ticket issuance (5/minute), denials/cancellations/terminations (20/minute), and MFA enrollment/confirmation/verification. Each protected action is counted against the authenticated user; this avoids incorrectly combining all users behind a reverse proxy into one shared IP bucket. Limits are shared across PHP-FPM workers and application replicas. Unauthenticated login attempts continue to use the separate account/IP failure limiter. Responses use HTTP 429 with a `Retry-After` header. The counters are stored in migration `013_api_rate_limits.sql`.

For an existing database, apply the new migration once before deploying the updated application:

```bash
mysql --defaults-extra-file=/secure/path/secure-access-db.cnf mtechcare_secure_access < database/migrations/013_api_rate_limits.sql
```

The Compose MySQL initialization directory applies this migration automatically only when creating a fresh data volume; existing volumes must be migrated explicitly using the normal database change procedure.


## Production deployment preflight

Before building or starting production containers, prepare `.env`, the Vault KEK file, Gateway HMAC key file, and SSH `known_hosts` file. Keep the domain configurable: set `APP_URL` to the exact public HTTPS origin (scheme, hostname, optional port; no path or trailing slash). If the browser UI uses additional origins, set `GATEWAY_ALLOWED_ORIGINS` to a comma-separated list of exact HTTPS origins. Wildcards are rejected.

Run the preflight from this directory:

```bash
chmod 700 bin/preflight_release.sh
./bin/preflight_release.sh
```

The script checks production mode, HTTPS/cookie settings, database password separation/length, 32-byte MFA/Vault/HMAC keys, protected key-file permissions, non-empty SSH host-key pins, strict SSH egress CIDRs (rejecting unrestricted routes), exact browser origins, and Docker Compose syntax. It does not start containers, change DNS, issue TLS certificates, or replace live SSH, firewall, backup-restore, and penetration tests.

Generate independent random keys on the deployment host; do not reuse one key for multiple purposes. Keep the `.env` file and key files out of Git and backups accessible to application operators.


### Admin Console Content Security Policy

The Admin Console application logic is served from the same-origin `/admin.js` asset; inline application JavaScript is not used. The CSP permits same-origin scripts, the pinned xterm.js assets from jsDelivr, same-origin API requests, and secure same-origin WebSocket connections (`wss:`). Inline styles remain allowed for the current UI layout. When changing terminal asset providers or WebSocket topology, update the CSP deliberately and retain browser-level CSP validation.
