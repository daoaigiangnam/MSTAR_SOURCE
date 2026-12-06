# v0.9.2 – SSH Gateway ticket redemption contract

## Scope

This milestone adds the Control Plane redemption endpoint and signed Gateway service authentication. It is not an SSH proxy or a production-ready Gateway. The Gateway must keep the HMAC key and Vault KEK outside its process arguments, source control, browser, and logs.

## Provisioning

Generate two independent 32-byte keys on the deployment host (run once per environment):

```bash
sudo install -d -m 0700 /etc/mtechcare
sudo sh -c 'umask 077; php -r "echo base64_encode(random_bytes(32)), PHP_EOL;" > /etc/mtechcare/gateway-hmac-key'
sudo chmod 0400 /etc/mtechcare/gateway-hmac-key
# .env: GATEWAY_HMAC_KEY_HOST_FILE=/etc/mtechcare/gateway-hmac-key
```

- HMAC key: store as a base64 single-line file readable only by the PHP-FPM service and trusted Gateway service. Configure `GATEWAY_HMAC_KEY_HOST_FILE` to the host path and `GATEWAY_HMAC_KEY_FILE=/run/secrets/gateway_hmac_key` in the Control Plane `.env`. Compose mounts it as a read-only secret into PHP-FPM. Mount the same key file read-only into the separate trusted Gateway deployment.
- Vault KEK: keep the existing Vault key file separate. The trusted Gateway needs its own protected read-only KEK mount to unwrap the DEK; never reuse the HMAC key as a KEK.
- Configure Gateway-to-Control-Plane traffic over a private network. The supplied Compose topology uses an isolated internal Docker network for this hop and signs every request with HMAC; if the services are deployed across hosts, use TLS (preferably mTLS) in addition to HMAC. Browser-to-Gateway traffic must always use TLS/WSS.

## Signed request

Endpoint: `POST /api/v1/internal/gateway/redeem`

JSON body contains exactly one property:

```json
{"ticket":"<43-character-base64url-ticket>"}
```

Headers:
- `X-Gateway-Timestamp`: Unix seconds, exactly 10 decimal digits; accepted clock skew is at most 60 seconds.
- `X-Gateway-Nonce`: 32 random bytes encoded as 64 lowercase hexadecimal characters.
- `X-Gateway-Signature`: lowercase hex HMAC-SHA256.

Canonical message (UTF-8, LF separators, no trailing LF):

```text
POST
/api/v1/internal/gateway/redeem
<timestamp>
<nonce>
<lowercase-hex-sha256-of-canonical-json-body>
```

The body used for signing is compact JSON with property order exactly `ticket`, encoded without escaped slashes. Signature is HMAC-SHA256 over the canonical message using the 32-byte decoded HMAC key. Each nonce is persisted under a unique primary key and can be accepted only once.

## Redemption behavior

The API:
1. Authenticates the Gateway request and rejects stale timestamps, malformed signatures, and reused nonces.
2. Hashes the bearer ticket and locks its row.
3. Rejects unknown, expired, revoked, or previously consumed tickets.
4. Rechecks requester status, tenant membership/platform scope, credential grant, customer/asset/credential status, expiry, and current SSH access policy.
5. Atomically marks the ticket consumed and changes the access session from `authorized` to `launching`.
6. Returns target endpoint metadata and the Vault's encrypted envelope only. It does not return plaintext credentials.

The response includes ciphertext, nonce/tag, wrapped DEK, KEK version, and the exact AAD string. The trusted Gateway must unwrap/decrypt locally with the separately provisioned Vault KEK, validate AES-256-GCM authentication, and never log or return secret material to the browser.

## Limits and remaining work

- Ticket is one-use; a second redemption must fail.
- Ticket validity is 30 seconds. The access-session approval window is 30 minutes.
- The returned connection deadline is 30 seconds and the planned maximum session duration is 30 minutes; the Gateway must enforce these limits.
- The endpoint currently transitions to `launching`. A subsequent Gateway callback protocol must transition to `active`, update activity, and support terminate/failure/revocation callbacks.
- Nonce rows expire after five minutes; schedule periodic deletion of expired nonce rows.
- Implement mTLS or equivalent private service identity, key rotation, rate limiting, API-level integration tests, and an independent security review before production.
- Do not expose this endpoint publicly or enable production SSH access based only on this milestone.
