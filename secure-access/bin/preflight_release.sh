#!/usr/bin/env bash
set -Eeuo pipefail
fail() { printf 'ERROR: %s\n' "$*" >&2; exit 1; }
ok() { printf 'OK: %s\n' "$*"; }

[[ -f .env ]] || fail "Missing .env; copy .env.example and configure it."
command -v docker >/dev/null 2>&1 || fail "Docker CLI is required."
docker compose version >/dev/null 2>&1 || fail "Docker Compose plugin is required."
command -v openssl >/dev/null 2>&1 || fail "OpenSSL is required."
command -v python3 >/dev/null 2>&1 || fail "Python 3 is required."

# Only source an operator-controlled deployment .env file.
set -a
. ./.env
set +a

required() {
  local name="$1" value="${!1-}"
  [[ -n "$value" ]] || fail "$name is missing."
  [[ "$value" != *"replace-with"* && "$value" != *"your-secure-access-domain"* ]] || fail "$name still has an example placeholder."
}

[[ "${APP_ENV:-}" == production ]] || fail "APP_ENV must be production."
[[ "${APP_DEBUG:-true}" == false ]] || fail "APP_DEBUG must be false."
[[ "${FORCE_SECURE_COOKIES:-false}" == true ]] || fail "FORCE_SECURE_COOKIES must be true behind the TLS reverse proxy."
required APP_URL
[[ "$APP_URL" =~ ^https://[A-Za-z0-9.-]+(:[0-9]{1,5})?$ ]] || fail "APP_URL must be an HTTPS origin only, without path or trailing slash."
ok "Dynamic HTTPS APP_URL and production mode"

required DB_DATABASE
required DB_USERNAME
required DB_PASSWORD
required DB_ROOT_PASSWORD
[[ ${#DB_PASSWORD} -ge 24 && ${#DB_ROOT_PASSWORD} -ge 24 ]] || fail "Database passwords must each be at least 24 characters."
[[ "$DB_PASSWORD" != "$DB_ROOT_PASSWORD" ]] || fail "Database application and root passwords must differ."
ok "Database credentials"

required MFA_ENCRYPTION_KEY
mfa_bytes="$(printf '%s' "$MFA_ENCRYPTION_KEY" | openssl base64 -d -A 2>/dev/null | wc -c | tr -d ' ')"
[[ "$mfa_bytes" == 32 ]] || fail "MFA_ENCRYPTION_KEY must decode to exactly 32 bytes."

check_key_file() {
  local variable="$1" path mode bytes
  required "$variable"
  path="${!variable}"
  [[ -f "$path" && -r "$path" ]] || fail "$variable must point to a readable regular file."
  mode="$(stat -c '%a' "$path")"
  (( (8#$mode & 077) == 0 )) || fail "$variable must not be accessible to group/others (use chmod 600 or 400)."
  bytes="$(openssl base64 -d -A -in "$path" 2>/dev/null | wc -c | tr -d ' ')"
  [[ "$bytes" == 32 ]] || fail "$variable must contain base64 for exactly 32 random bytes."
}
check_key_file VAULT_KEK_HOST_FILE
check_key_file GATEWAY_HMAC_KEY_HOST_FILE
ok "MFA, Vault KEK and Gateway HMAC key material"

required SSH_KNOWN_HOSTS_HOST_FILE
[[ -s "$SSH_KNOWN_HOSTS_HOST_FILE" && -r "$SSH_KNOWN_HOSTS_HOST_FILE" ]] || fail "known_hosts must be readable and non-empty."
mode="$(stat -c '%a' "$SSH_KNOWN_HOSTS_HOST_FILE")"
(( (8#$mode & 022) == 0 )) || fail "known_hosts must not be group/world writable."
ok "SSH known_hosts"

required SSH_EGRESS_ALLOWED_CIDRS
python3 - "$SSH_EGRESS_ALLOWED_CIDRS" <<'PY'
import ipaddress, sys
items = [x.strip() for x in sys.argv[1].split(",") if x.strip()]
if not items:
    raise SystemExit("At least one approved SSH egress CIDR is required.")
for item in items:
    try:
        network = ipaddress.ip_network(item, strict=False)
    except ValueError as exc:
        raise SystemExit(f"Invalid CIDR {item!r}: {exc}")
    if network.prefixlen == 0:
        raise SystemExit(f"Unrestricted egress is forbidden: {item}")
print(f"Validated {len(items)} SSH egress CIDR range(s).")
PY
ok "SSH egress allowlist"

origins="${GATEWAY_ALLOWED_ORIGINS:-$APP_URL}"
IFS=',' read -r -a origin_list <<< "$origins"
for origin in "${origin_list[@]}"; do
  origin="$(printf '%s' "$origin" | xargs)"
  [[ "$origin" != "*" && "$origin" =~ ^https://[A-Za-z0-9.-]+(:[0-9]{1,5})?$ ]] || fail "Gateway origin must be an exact HTTPS origin without path or wildcard: $origin"
done
ok "Exact HTTPS Gateway origins"

docker compose config --quiet || fail "Docker Compose configuration is invalid."
ok "Docker Compose configuration"
printf '\nPreflight passed. This is configuration validation only, not SSH E2E or a security certification.\n'
