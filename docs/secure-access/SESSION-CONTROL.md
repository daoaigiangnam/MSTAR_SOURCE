# v0.9.6 – SSH Session Control

## Heartbeat protocol

After the SSH PTY is active, the Go Gateway sends a signed heartbeat every five seconds to:

`POST /api/v1/internal/gateway/heartbeat`

The JSON body contains only `access_session_id` and `gateway_session_ref`. The request is authenticated with the existing HMAC-SHA256 service key, a fresh 256-bit nonce, and a timestamp. The Control Plane stores the nonce to reject replay and updates `access_sessions.last_activity_at` only when the session remains in `launching` or `active`.

If the Control Plane reports `terminate=true`, the Gateway closes the WebSocket, SSH PTY and SSH client, then reports the signed `terminated` lifecycle event. If two consecutive heartbeat attempts fail, the Gateway fails closed and closes the SSH session. A single transient heartbeat failure is tolerated.

## Administrator termination

Migration 011 adds `access.terminate`, granted to `SUPER_ADMIN` and `IT_ADMIN`. The Admin Console shows **Ngắt phiên SSH** only when the session is `launching` or `active` and the current user has that permission.

The endpoint is:

`POST /api/v1/access-requests/{id}/terminate`

It requires an authenticated MFA session, CSRF protection, the dedicated permission, customer-scope authorization, and a non-empty termination reason. It changes the session to `terminating` and records the administrator and reason. The Gateway observes this state on its next heartbeat (normally within five seconds) and closes the connection. The requester cannot use this endpoint unless separately granted `access.terminate`.

## Stale-session reconciliation

A Gateway host/container crash can prevent a final lifecycle callback. The CLI reconciler marks active sessions without a heartbeat for 30 seconds as `failed`, and launching sessions without a heartbeat for 45 seconds as `failed`:

```bash
docker compose exec -T php-fpm php /var/www/html/bin/reconcile_gateway_sessions.php
```

Schedule it once per minute on the application host (adjust the container working directory/path to the deployed image):

```cron
* * * * * cd /opt/mtechcare-secure-access && docker compose exec -T php-fpm php /var/www/html/bin/reconcile_gateway_sessions.php >> /var/log/mtechcare-gateway-reconcile.log 2>&1
```

The reconciler is idempotent. It does not terminate a live connection itself; it records a stale state after heartbeat loss. The Gateway's fail-closed behavior closes the SSH connection after two consecutive heartbeat failures while the process is still running.

## Migration

For an existing database, take and verify a backup, confirm migrations 001–010 have been applied, then apply migration 011 manually:

```bash
docker compose exec -T mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < database/migrations/011_gateway_session_control.sql
```

Do not apply the migration twice. Fresh MySQL volumes load ordered migrations from the initialization directory.

## Operational limits

- Heartbeat interval: 5 seconds.
- Admin termination observation: normally within 5 seconds, excluding network/API delays.
- Gateway fail-closed threshold: two consecutive heartbeat failures.
- Stale active-session threshold: 30 seconds.
- Stale launching-session threshold: 45 seconds.
- Reconciliation cadence: once per minute recommended.
- This milestone does not implement session recording, command capture, clipboard/file transfer, RDP, or a distributed session concurrency quota.
- Validate with a disposable SSH host and the actual reverse-proxy/TLS setup before customer production use.
