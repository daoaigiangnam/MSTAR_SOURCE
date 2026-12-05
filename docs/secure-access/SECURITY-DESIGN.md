# Security Design

## 1. Security objectives

1. Employees can use authorized systems without learning target credentials.
2. Customer data and credentials remain isolated by tenant.
3. Every privileged session has explicit authorization and an audit trail.
4. Portal, Gateway, and target sessions can be revoked centrally.
5. Credentials and MFA seeds are encrypted at rest and never logged.
6. Key compromise and Gateway compromise are contained as far as practical.

## 2. Threat model

Protect against:
- Malicious or compromised employee account.
- Compromised employee browser or workstation.
- Credential theft from database or backups.
- Control Plane compromise.
- Gateway compromise.
- Cross-tenant IDOR/data leakage.
- SSRF and network pivoting through Web Gateway.
- Token theft/replay.
- Brute force and MFA fatigue.
- Insider abuse and unauthorized export.
- Incomplete offboarding and stale sessions.

Define trust boundaries and data flows before each new Gateway adapter is added.

## 3. Authentication

- Password hashes use Argon2id through a maintained library with parameters benchmarked on production hardware.
- MFA enrollment and removal require step-up authentication.
- TOTP follows RFC 6238 with a narrow time window and replay prevention.
- Email/SMS codes are random, short-lived, single-use, rate-limited, and stored hashed.
- Recovery codes are high-entropy, individually hashed, single-use, and regenerated after use.
- WebAuthn credentials validate origin, RP ID, challenge, signature, and user verification policy.
- Portal cookies: Secure, HttpOnly, SameSite; rotate session ID after login/MFA/privilege elevation.
- Rate-limit login, password reset, MFA challenge, and verification.

## 4. Encryption and key custody

Use envelope encryption:
- AES-256-GCM for credential payloads.
- Random nonce for every encryption operation; never reuse a nonce with the same key.
- DEK per credential or appropriately isolated secret record.
- KEK stored outside MySQL and outside source/image/environment files.
- Wrapped DEK, nonce, tag, algorithm, key version and authenticated metadata stored with ciphertext.
- Include tenant ID, credential ID, and schema version as authenticated additional data.
- Key rotation and re-encryption processes are versioned and auditable.
- Back up keys separately under dual control and test recovery.
- Never place secret values in logs, telemetry, crash dumps, browser storage, URLs, or analytics.

## 5. Gateway secret handling

- Gateway obtains a short-lived, one-time grant only for an authorized session.
- Decrypt only after rechecking session state, user state, tenant, asset, protocol, and Gateway identity.
- Keep plaintext in process memory for the shortest practical period.
- Do not write secrets to disk, command-line arguments, environment variables, tracing, or debug logs.
- Disable browser DevTools/debug endpoints in production.
- Use isolated browser context/container per Web session.
- Ensure the employee sees the proxied session, not browser profile or password manager.
- Scrub clipboard, downloads, file transfer, drive redirection, and copy/paste according to policy.
- Prevent user-controlled URLs and redirects from escaping approved asset origins.
- Egress allowlists and DNS/IP validation prevent SSRF and access to metadata services or unrelated internal ranges.

## 6. SSH security

- Verify target host keys and maintain a trusted host-key inventory.
- Prefer short-lived certificates or per-session keys when target systems support them.
- Do not disable host-key verification by default.
- Restrict port-forwarding, agent forwarding, X11, and arbitrary subsystems unless explicitly allowed.
- Enforce idle and absolute session timeouts.
- Log commands/session events only according to approved policy; recording may capture sensitive data and requires retention/access controls.

## 7. RDP security

- Validate TLS and server certificates.
- Support and validate Network Level Authentication/CredSSP where required.
- Do not downgrade protocol security to make a connection succeed.
- Isolate each RDP session.
- Disable clipboard, drive, printer, and device redirection by default; allow only by policy.
- Protect display/input transport and enforce session expiry/revocation.
- RDP production release requires independent protocol and penetration testing.

## 8. Web security

- CSRF protection, output encoding, CSP, secure cookies, HSTS.
- PDO prepared statements and strict validation.
- Object-level authorization for every customer/asset/credential ID.
- SSRF defense: allowlisted schemes, hosts, ports, DNS resolution checks, private/link-local address restrictions and redirect revalidation.
- Prevent open redirects and host-header injection.
- Sanitize HTML and never render untrusted device content in the Portal origin without isolation.
- Do not allow arbitrary proxying of employee-supplied URLs.

## 9. Tenant isolation

- Enforce tenant scope in repository and service layer.
- Use composite foreign keys for customer-owned relationships.
- Gateway grant includes customer_id and asset_id; validate ownership again.
- Use deny-by-default ABAC policies.
- Negative tests prove that a user assigned to Customer A cannot enumerate, read, access, or infer Customer B data.
- Avoid leaking whether a foreign tenant resource exists; return a generic not-found response.

## 10. Session and token policy

- Browser session is separate from Gateway capability.
- Gateway capability is opaque, short-lived, one-time, target-bound, audience-bound, and stored hashed where feasible.
- Rotate sessions after authentication and privilege change.
- Revalidate policy before credential release and on sensitive session operations.
- Terminate sessions when user is disabled, asset is disabled, policy is revoked, or Gateway quarantined.
- Reconciliation worker finds sessions that failed to terminate.

Suggested initial values for testing, not final policy:
- Portal idle timeout: 15 minutes.
- Portal absolute timeout: 8 hours.
- Launch capability: 60 seconds.
- Gateway heartbeat: 15 seconds.
- Target sessions have protocol-specific idle and absolute limits.

## 11. Offboarding

- Lock account and block new authentication.
- Revoke web sessions, refresh tokens, and API credentials.
- Push revocation to all Gateways and verify termination.
- Revoke platform-issued VPN certificates/keys where integrated.
- Identify secrets that may have been exposed; rotate those secrets based on risk.
- Track each downstream revocation task with retries and explicit failed state.
- Do not report completion while required revocation tasks remain pending or failed.

## 12. Audit and retention

Audit:
- Authentication and MFA outcomes.
- Customer/asset metadata changes.
- Policy changes.
- Credential create/update/disable/rotate metadata (never value).
- Session requests, grants, starts, ends, revocations.
- Offboarding and key-management operations.

Use append-only application semantics, restricted database permissions, integrity chaining or signed checkpoints, and export to protected storage. Define retention periods and access roles. Recordings require a separate retention and privacy policy.

## 13. Operational hardening

- Containers run non-root, read-only where feasible, with no-new-privileges and dropped capabilities.
- No Docker socket in application containers.
- Network segmentation and outbound allowlists.
- Pinned image digests and dependency lockfiles.
- Dependency/SAST/container scans in CI.
- Patch process and vulnerability response SLA.
- Encrypted backups and restoration drills.
- Break-glass access under dual control.
- Centralized monitoring with secret redaction.
- Incident response playbook for KEK, Gateway, DB, and employee workstation compromise.

## 14. Mandatory security gates

Do not enable production access until:
- No credential/OTP leak in browser, API, logs, traces, crash dumps, or recordings.
- Cross-tenant isolation tests pass.
- Authorization bypass and IDOR tests pass.
- SSRF and Gateway egress tests pass.
- Revocation tests prove active sessions terminate within the defined SLO.
- Key backup and restore is tested.
- Session recording and retention controls are reviewed.
- Web, SSH, and RDP protocol tests pass independently.
- Independent security review/penetration test is completed.
