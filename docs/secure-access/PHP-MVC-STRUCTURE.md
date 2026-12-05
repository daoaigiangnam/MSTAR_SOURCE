# PHP MVC Source Structure

## 1. Principles

- Plain PHP 8.2+; no Laravel or full-stack application framework.
- PSR-4 autoloading via Composer is permitted.
- PDO with prepared statements.
- Strict typing, explicit dependency injection, small services.
- Controllers validate input and delegate business rules to services.
- Repositories own SQL and enforce tenant scope.
- Middleware enforces authentication, CSRF, rate limits, and authorization.
- No controller or template may decrypt or print credential secrets.

## 2. Proposed tree

```text
mtechcare-secure-access/
├── app/
│   ├── Core/
│   │   ├── Application.php
│   │   ├── Router.php
│   │   ├── Container.php
│   │   ├── Request.php
│   │   ├── Response.php
│   │   ├── Database.php
│   │   └── Validator.php
│   ├── Controllers/
│   ├── Models/
│   ├── Repositories/
│   ├── Services/
│   ├── Middleware/
│   ├── Security/
│   ├── Policies/
│   ├── DTO/
│   └── Exceptions/
├── gateways/
│   ├── web-gateway/
│   │   ├── cmd/
│   │   └── internal/
│   │       ├── browser/
│   │       ├── adapters/
│   │       ├── session/
│   │       ├── credential/
│   │       └── transport/
│   ├── ssh-gateway/
│   │   ├── cmd/
│   │   └── internal/
│   │       ├── client/
│   │       ├── hostkey/
│   │       ├── terminal/
│   │       └── session/
│   └── rdp-gateway/
│       ├── cmd/
│       └── internal/
│           ├── protocol/
│           ├── display/
│           ├── input/
│           └── session/
├── bin/
├── config/
├── database/
│   ├── migrations/
│   └── seeds/
├── docs/
├── public/
│   ├── index.php
│   └── assets/
├── resources/
│   └── views/
├── routes/
├── storage/
│   ├── logs/
│   ├── cache/
│   ├── recordings/
│   └── tmp/
├── tests/
│   ├── Unit/
│   ├── Integration/
│   ├── Security/
│   └── E2E/
├── workers/
├── composer.json
├── .env.example
├── docker-compose.yml
└── README.md
```

## 3. PHP namespaces

Use a consistent namespace such as `MTechcare\\SecureAccess` with PSR-4 mapping to `app/`.

Suggested layers:
- Controller: HTTP input/output only.
- Service: business use cases and transaction orchestration.
- Policy: authorization decisions.
- Repository: parameterized database operations, always with TenantContext.
- DTO: validated input/output types.
- Security: hashing, encryption facade, CSRF, session, WebAuthn/TOTP integration.
- Gateway client: service-to-service calls; never send secrets to the browser.

## 4. Request lifecycle

1. public/index.php bootstraps Composer autoload and application.
2. Router resolves route.
3. Middleware validates request, browser session, CSRF, rate limits, and identity.
4. Controller validates DTO.
5. Service loads TenantContext and asks policy engine.
6. Repository executes prepared SQL with explicit tenant filters.
7. Service writes audit event and returns sanitized DTO.
8. Response serializes only allowed fields.

## 5. Naming and implementation rules

- Use PascalCase for classes and camelCase for methods.
- One class per file.
- Avoid generic utility classes with unrelated responsibilities.
- No SQL assembled from user-provided identifiers.
- Use enums/constants for protocol and state values.
- All timestamps stored in UTC.
- All security-sensitive operations require a correlation ID.
- Log metadata only; never log password, OTP, TOTP seed, private key, session cookie, access token, or raw request bodies containing secrets.

## 6. Gateway implementation

Use Go for long-lived Web, SSH, and RDP services. Each Gateway has:
- mTLS service identity.
- Heartbeat and quarantine state.
- Session authorization client.
- Short-lived capability validator.
- Per-session memory boundary.
- Egress allowlist.
- Structured event emitter.
- Graceful and forced revocation handler.

Gateway services may use maintained libraries for protocol and browser automation. Pin versions and scan dependencies. Document licenses and security advisories.

## 7. Testing

- Unit tests for policies, tenant scope, crypto envelope handling, MFA verification.
- Integration tests for MySQL transactions, Redis expiry, service mTLS.
- Security tests for IDOR, CSRF, XSS, SSRF, replay, rate-limit bypass, secret leakage.
- E2E tests per supported device model/firmware and each protocol.
