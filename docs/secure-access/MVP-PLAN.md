# MVP Roadmap and Acceptance Criteria

## 1. Target

- 100+ staff identities.
- 500+ customers.
- 5,000+ seeded/test assets as an initial data target.
- One Portal login plus MFA.
- Permission-filtered asset catalog.
- One-click Web, SSH, and RDP access.
- No target credential exposed to staff.
- Central session termination and offboarding.

## 2. Delivery approach

One primary Developer, with IT team support for device inventory, network access, target test systems, security testing, and user acceptance testing.

The 12-week target is aggressive. It is a delivery plan, not a guarantee that all Gateway protocols will be production-ready within the same period. Web, SSH, and RDP require separate POC and security gates.

## 3. Weekly plan

| Week | Work | Deliverable |
|---|---|---|
| 1 | Repository baseline, architecture, host discovery, ERD | Architecture and migration plan |
| 2 | PHP MVC core, router, PDO, error handling, authentication | Working login skeleton |
| 3 | Users, teams, roles, permissions, MFA base | IAM and TOTP/email MFA |
| 4 | Customers, branches, assets, endpoints | Inventory portal |
| 5 | Vault envelope encryption, key custody prototype | Encrypted credential workflow |
| 6 | RBAC/ABAC, access request and session manager | Authorized session creation |
| 7 | Web Gateway POC and first device adapters | Supported browser access |
| 8 | SSH Gateway POC, host-key validation | Terminal broker |
| 9 | RDP Gateway POC | RDP proof of concept |
| 10 | Audit, recording controls, revocation | Session governance |
| 11 | Offboarding, tenant-isolation, threat tests | Revocation workflow and security report |
| 12 | Load tests, UAT, deployment, runbooks | MVP candidate release |

## 4. Priority plan

### P0
- Login, MFA, user administration.
- Customer, branch, asset inventory.
- RBAC/ABAC and customer isolation.
- Vault encryption and key custody.
- One-time Gateway session capability.
- Web, SSH, and RDP POCs.
- Session lifecycle and revocation.
- Audit and offboarding.

### P1
- Credential rotation by device adapter.
- Approval workflow.
- Advanced reporting.
- More device/firmware adapters.
- High availability and multi-Gateway.
- External integrations (mail/cloud providers).

## 5. Supported-target matrix

Create a controlled test matrix before implementing adapters:

| Target category | Protocol | MVP validation |
|---|---|---|
| Synology DSM | Web | Login and MFA behavior by DSM version |
| DrayTek | Web | Firmware-specific login flow |
| FortiGate | Web | Login and MFA policy |
| WordPress | Web | Admin login and supported MFA plugin flows |
| Linux Server | SSH | Host-key validation, credential injection |
| Windows Server | RDP | TLS/NLA/CredSSP, display/input, revocation |
| DVR/NVR | Web | Per-vendor/model testing |
| Microsoft 365/Google Workspace | Web/API | Prefer approved SSO/API flows; do not promise generic browser password automation |

A target is “supported” only after repeatable E2E testing for its model, firmware/software version, authentication configuration, and failure cases.

## 6. Acceptance criteria

### Portal and IAM
- Staff can enroll and verify approved MFA.
- Staff see only permitted customer and asset records.
- Cross-tenant enumeration and access tests pass.
- Disabled users cannot authenticate or create new sessions.

### Vault
- Database contains ciphertext only for secret values.
- No secret appears in application logs or API responses.
- Key restore and rotation procedures are tested.
- Gateway secret grant is session-bound and short-lived.

### Gateways
- Each protocol has a dedicated POC and security acceptance.
- Target host identity/certificate checks are enforced.
- No target password or OTP is returned to browser.
- Gateway can terminate a session on central revoke.
- Egress allowlists prevent unauthorized lateral access.

### Audit and offboarding
- Sensitive actions produce correlation-linked audit events.
- Offboarding disables identity and revokes all platform sessions/tokens.
- Downstream task failures are visible and retried.
- Report does not say complete while mandatory revocations are pending.

### Performance
- Test 100 concurrent portal users.
- Test Gateway concurrency separately for Web, SSH, and RDP.
- Establish target latency and resource thresholds on the actual server.
- Test with at least 5,000 assets across at least 500 customers.

## 7. Staffing

Primary Developer:
- PHP Control Plane, database, API, core security integration.
- Coordinate Gateway implementation and tests.
- CI/CD and deployment.

IT System support:
- Host, Docker, firewall, DNS, TLS, backup.
- Customer network routing and access controls.
- Gateway observability.

IT Help Desk / Onsite support:
- Test-user scenarios and UAT.
- Device inventory, model/firmware collection.
- Validate usability and offboarding checklist.

Security review:
- Dedicated reviewer for crypto/key handling, Gateway isolation, and protocol security. Do not rely solely on the author of the code.

## 8. Release gates

- Internal lab POC.
- Selected pilot customer with explicit written authorization.
- Security review and penetration testing.
- Limited production rollout.
- Expand supported targets after adapter qualification.

## 9. Risks

- RDP gateway scope can exceed the 12-week schedule.
- Web login flows differ significantly by vendor and firmware.
- Existing host capacity may not support concurrent browser/RDP sessions.
- Customer networks may lack safe routed access from the Gateway.
- Email/SMS delivery and external MFA channels depend on authorized provider integrations.
- Custom Vault and Gateway code require careful independent review.
