# Production Readiness Gate – M-Techcare Secure Access

**Status:** Release checklist; not evidence that the system is production-ready.  
**Applies to:** PHP Control Plane, MySQL 8, Vault, Go SSH Gateway, browser terminal.  
**Rule:** A failed or unverified mandatory item blocks customer production access.

## 1. Release decision

Do not enable production customer access until all mandatory gates below are evidenced, reviewed, and signed off by an independent reviewer. A green CI run is necessary but is not a production security approval.

Record for each test: date/time (UTC), environment, tester, build/commit SHA, test data, expected result, actual result, evidence link, and pass/fail.

## 2. Build and deployment integrity

- [ ] Pin PHP, MySQL, Go, Node, Nginx, and Gateway image versions; avoid floating production tags.
- [ ] Build images from the reviewed commit SHA; record image digests and an SBOM.
- [ ] Verify CI on the exact release commit, including PHP syntax, PHP tests, MySQL migration/integration tests, JavaScript syntax, Go unit tests, and Gateway image build.
- [ ] Run dependency and container vulnerability scans; review and disposition all critical/high findings.
- [ ] Confirm production secrets, certificates, and SSH known_hosts are not present in Git, image layers, CI artifacts, or logs.
- [ ] Confirm only the reverse proxy is publicly reachable; MySQL, PHP-FPM, and Gateway control endpoints remain on private Docker/network segments.
- [ ] Verify HTTPS, HSTS, secure session cookies, CSP, and exact Gateway WebSocket origin allowlisting.

## 3. Database and recovery

- [ ] Take a consistent MySQL backup and perform a restore test into an isolated environment.
- [ ] Confirm migrations 001 onward are applied in order and schema version is recorded.
- [ ] Review indexes, foreign keys, composite tenant ownership constraints, and database account privileges.
- [ ] Confirm the application DB account has only required privileges; no remote root access.
- [ ] Define backup retention, encryption, access control, RPO, and RTO.
- [ ] Verify restore of the database together with separately escrowed encryption keys. A database-only restore is insufficient for Vault recovery.
- [ ] Test rollback/forward-fix procedure for application and schema changes. Never delete a production volume to rerun initialization migrations.

## 4. Key custody and Vault

- [ ] Provision Vault KEK and Gateway HMAC key as separate random 32-byte values, stored in separate protected host files/container secrets.
- [ ] Verify file ownership and permissions; keys must not be readable by unrelated containers or host users.
- [ ] Confirm keys are absent from MySQL, browser responses, environment dumps, command-line arguments, logs, crash reports, and support bundles.
- [ ] Test credential create, decrypt in Gateway memory, rotation, revocation, tampered ciphertext/AAD rejection, wrong-key rejection, and key-version handling.
- [ ] Document dual-control escrow, key rotation, emergency replacement, and recovery drills.
- [ ] Verify secret buffers are not intentionally written to disk and are not included in telemetry.

## 5. Identity, authorization, and tenant isolation

- [ ] Test login throttling, CSRF enforcement, MFA enrollment/verification, TOTP replay rejection, session rotation, and logout.
- [ ] Test disabled/locked users cannot authenticate, request access, redeem tickets, or continue using privileged sessions.
- [ ] Test SUPER_ADMIN, IT_ADMIN, IT_SYSTEM, IT_HELPDESK, and ONSITE permissions against the approved role matrix.
- [ ] Test customer, branch, asset, credential, access-request, audit, and Gateway APIs for cross-tenant IDOR using two or more tenants.
- [ ] Verify every mutation checks ownership and permission server-side; never trust customer/asset IDs supplied by the browser.
- [ ] Review and explicitly approve the legacy is_admin=1 compatibility bypass and its retirement plan.
- [ ] Verify self-approval is rejected and approval requires the intended permission and tenant scope.

## 6. SSH Gateway and session lifecycle

- [ ] Use a disposable SSH target first; record its verified host-key fingerprint through a trusted out-of-band channel.
- [ ] Verify unknown, changed, and mismatched host keys fail closed.
- [ ] Verify launch tickets are random, short-lived, one-time, stored only as hashes, and rejected after expiry/replay/revocation.
- [ ] Verify HMAC timestamp validation, nonce replay rejection, Gateway identity, and TLS on the private control channel.
- [ ] Verify the browser receives no password, private key, Vault envelope, KEK, or reusable control-plane token.
- [ ] Verify WebSocket origin checks, authentication, message-size limits, connection limits, and idle/absolute timeouts.
- [ ] Test heartbeat loss, Gateway crash, network partition, Control Plane outage, and stale-session reconciliation.
- [ ] Test administrator termination and confirm the remote SSH process and browser terminal actually close.
- [ ] Verify the implemented `SSH_EGRESS_ALLOWED_CIDRS` destination allowlist and host firewall prevent access to unrelated internal networks, cloud metadata endpoints, and arbitrary destinations.
- [ ] Verify the implemented distributed per-user/per-customer session quotas under concurrent redemption and resource-exhaustion load on production-equivalent infrastructure.
- [ ] Verify the Compose-managed session reconciler closes stale launching/active/terminating sessions and expires abandoned requests after simulated Gateway crashes.

## 7. Audit, monitoring, and incident response

- [ ] Verify authentication, approval/denial, ticket issue/redeem, session start/stop, Vault changes, user/role changes, and administrative termination create audit events.
- [ ] Confirm audit records never contain passwords, OTPs, private keys, tokens, ciphertext envelopes, or encryption keys.
- [ ] Verify audit queries and CSV export enforce tenant scope and spreadsheet-formula neutralization.
- [ ] Forward security logs to an independently administered log platform with access controls and retention.
- [ ] Define alerts for repeated login failures, MFA failures, denied access, unusual credential use, Gateway heartbeat loss, repeated termination failures, and audit-write failures.
- [ ] Define incident runbooks for suspected user compromise, Vault key compromise, Gateway compromise, and customer data exposure.
- [ ] Confirm time synchronization and UTC handling across PHP, MySQL, Gateway, and log platform.

## 8. User acceptance and operational readiness

- [ ] Complete UAT with IT System, Help Desk, Onsite, and designated customer representatives using non-production accounts.
- [ ] Verify onboarding, MFA recovery, role changes, customer assignment, offboarding, and emergency access procedures.
- [ ] Train administrators not to share tickets, credentials, key files, or terminal screenshots containing sensitive data.
- [ ] Publish support ownership, escalation path, maintenance window, backup schedule, and contact list.
- [ ] Run load tests for the portal and separately for SSH Gateway concurrency; document measured capacity and limits.
- [ ] Complete independent threat-model review and penetration test; track all findings to closure or formally accepted risk.

## 9. Pilot release sequence

1. **Internal lab:** disposable tenants and targets only; no customer secrets.
2. **Controlled pilot:** one explicitly authorized customer, named users, approved assets, narrow network allowlist, short operating window.
3. **Review:** inspect audit evidence, failure behavior, resource usage, user feedback, and all security findings.
4. **Limited production:** enable only tested protocols and target types; retain a tested rollback/disable switch.
5. **Expansion:** add customers and target adapters only after the same acceptance gates pass.

## 10. Known limitations to close or formally accept

The code now includes distributed per-user/per-customer quotas, an application-level SSH destination CIDR allowlist, and a Compose-managed periodic session reconciler. These controls still require deployment-level validation. Remaining work includes real SSH end-to-end testing, independent security review/penetration testing, external audit-log shipping and alerting, terminal recording policy/retention decisions, and browser compatibility testing. Confirm the current branch and test evidence before treating any item as complete.

**Release authorization:** Product owner ______  Security reviewer ______  Operations owner ______  Date ______
