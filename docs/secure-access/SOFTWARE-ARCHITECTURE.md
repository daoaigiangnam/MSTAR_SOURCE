# Software Architecture Document (SAD)

**Product:** M-Techcare Secure Access  
**Version:** 1.0 baseline  
**Architecture style:** Custom Control Plane + custom Data Plane  
**Scale target:** 100+ staff, 500+ customers  
**Deployment target:** Existing Ubuntu server with Docker Compose

## 1. Purpose

Provide one authenticated portal for M-Techcare staff to discover and access only the customer systems for which they have explicit permission. The platform hides target credentials and brokers controlled sessions through dedicated Gateway services.

## 2. Functional objectives

- Centralized staff identity, roles, teams, and permissions.
- Customer, branch, asset, and endpoint inventory.
- Encrypted credentials and target-specific authentication profiles.
- MFA for portal users: TOTP, email OTP, SMS OTP, WebAuthn/passkeys, and recovery codes.
- One-click launch for supported Web, SSH, and RDP targets.
- No target credential or OTP secret exposed to employee browser.
- Session tracking, termination, audit, and optional recording.
- Offboarding workflow that disables identity and revokes access.
- Customer/tenant isolation across all APIs and Gateway services.

## 3. Non-functional requirements

- Security: least privilege, defense in depth, tenant isolation, secret minimization.
- Availability: recoverable deployment, monitored services, tested backups.
- Performance: scale for 100+ staff and 500+ customers; validate with workload tests.
- Observability: correlated logs and metrics without secrets.
- Maintainability: modular PHP MVC, explicit service interfaces, database migrations.
- Portability: Docker images built from repository source and pinned dependencies.

## 4. Architecture overview

### 4.1 Control Plane

The PHP Control Plane owns:
- Authentication and portal sessions.
- MFA enrollment and verification.
- Customers, branches, assets, endpoints, and credential metadata.
- RBAC/ABAC policy evaluation.
- Access request and approval workflow.
- Vault orchestration and key policy enforcement.
- Gateway registration, session grants, revocation.
- Audit events, offboarding, notifications, and reporting.

PHP is not used as the long-lived byte-stream handler for SSH/RDP or interactive browser streaming.

### 4.2 Data Plane

Custom Gateway services, preferably implemented in Go:
- Web Gateway: launches isolated browser contexts and approved target adapters.
- SSH Gateway: brokers interactive SSH sessions using target credentials or key material.
- RDP Gateway: brokers RDP sessions and transports display/input data to the browser client.

Each Gateway has a distinct service identity, mTLS identity, allowlisted target network access, bounded session lifetime, and revocation channel.

### 4.3 Supporting infrastructure

- MySQL 8: authoritative application metadata and encrypted secret envelopes.
- Redis: short-lived grants, queue coordination, rate limits, and ephemeral session state. Redis is not the source of truth for authorization.
- Reverse proxy: public HTTPS entrypoint; only the portal is exposed publicly.
- Workers: notifications, cleanup, revocation retries, audit export, and rotation orchestration.
- Backup: encrypted database backups plus separately protected key backups.

## 5. Trust boundaries

1. Employee browser to public portal.
2. Portal application to MySQL/Redis.
3. Control Plane to Gateway services.
4. Gateway to customer networks and target assets.
5. Key-management boundary to credential encryption/decryption processes.
6. Administration and backup boundary.

Never trust a browser-provided customer ID, asset ID, URL, protocol, or permission assertion without server-side policy evaluation.

## 6. Authentication and authorization flow

1. User submits credentials over HTTPS.
2. Control Plane verifies password hash and account status.
3. Required MFA challenge is created and validated.
4. Server establishes a secure portal session.
5. Asset catalog is filtered by server-side tenant and access policy.
6. User requests a target session.
7. Policy engine checks identity, customer, asset, protocol, time, source context, and risk conditions.
8. Session manager creates a pending session and issues a short-lived, one-time, target-bound capability to the Gateway.
9. Gateway authenticates service identity, validates capability, and requests a narrowly scoped credential grant.
10. Vault component unwraps the relevant DEK and decrypts only the required secret fields in memory.
11. Gateway authenticates to the target and brokers the session.
12. Events are written to the audit pipeline without passwords, OTPs, private keys, cookies, or sensitive screen contents.
13. Session ends on user request, timeout, policy change, user disablement, or administrator revocation.

## 7. One-click access by protocol

### Web

Use an isolated browser context per session. The Gateway navigates only to an approved asset endpoint, performs a device-specific adapter flow, and streams the resulting session to the employee. Do not expose browser debugging ports or raw browser control endpoints to the employee. Device adapters must use explicit selectors, allowed origins, bounded retries, and safe handling for MFA challenges.

Web automation is not universal. Different firmware, CSRF flows, CAPTCHA, push approval, FIDO2, client certificates, and vendor-specific authentication require dedicated support or human approval.

### SSH

Use an SSH client library with strict host-key verification. Prefer per-session ephemeral credentials/certificates where target infrastructure supports them; otherwise inject a vaulted account secret only within the Gateway process. Do not disable host-key verification by default. Terminal traffic must be bound to an authorized session and subject to idle/absolute timeouts.

### RDP

RDP requires a dedicated protocol implementation or vetted protocol library, browser display transport, input handling, clipboard policy, and possible audio/drive redirection controls. Do not claim production readiness until encryption negotiation, NLA/CredSSP, certificate validation, session isolation, and resource controls have been validated. RDP may be POC-only for the first MVP release if criteria are not met.

## 8. Credential and key architecture

Use envelope encryption:
- A randomly generated DEK encrypts a credential record using AES-256-GCM.
- A KEK held outside MySQL wraps the DEK.
- Store ciphertext, nonce, authentication tag, wrapped DEK, algorithm identifier, and key version.
- Bind immutable tenant, credential, and schema identifiers as authenticated additional data (AAD).
- Keep KEK out of source control, images, database, logs, and ordinary application configuration.
- Provide key rotation, backup, recovery, and dual-control procedures.
- Decryption is available only to a narrowly scoped broker/Gateway identity after policy checks.

The exact key custody mechanism must be selected after inspecting the existing host's capabilities. Prefer TPM/HSM/KMS when available; otherwise use an offline-protected root key and a dedicated key service with strict OS permissions and audited break-glass procedures.

## 9. Tenant isolation

Every customer-owned row has customer_id, either directly or through a strictly validated parent. Repositories require tenant context. Cross-tenant foreign key integrity should be enforced where practical using composite keys. Gateway grants carry customer_id and asset_id; the Gateway independently verifies that the asset belongs to the granted customer. Never trust a client-supplied tenant context.

## 10. Session lifecycle

States: requested, authorized, launching, active, terminating, terminated, expired, failed, revoked.

A session is:
- Bound to one user, customer, asset, protocol, Gateway, and policy decision.
- Created with an idempotency key.
- Short-lived at launch and bounded by idle/absolute duration.
- Revocable centrally.
- Audited with correlation IDs.
- Prevented from receiving secrets after revocation.

## 11. Offboarding

- Disable user identity and deny new sessions.
- Revoke portal sessions and API tokens.
- Publish revocation event and terminate all active Gateway sessions.
- Revoke platform-issued certificates and VPN credentials where integrated.
- Identify credentials that may have been disclosed or copied; rotate those according to policy.
- Retry failed downstream actions and report partial failure accurately.
- Preserve audit history and recordings according to retention policy.

## 12. Deployment topology

Existing server is the initial host. Production readiness depends on measured CPU, RAM, disk IOPS, network, and customer-site reachability. Separate public ingress, Control Plane, data stores, and Gateway egress using host firewall and Docker networks. Do not expose MySQL, Redis, internal APIs, or Gateway control ports publicly.

## 13. Key architecture decisions

| ID | Decision |
|---|---|
| ADR-001 | Plain PHP MVC for Control Plane |
| ADR-002 | Go for custom long-running Gateway services |
| ADR-003 | MySQL 8 is the primary metadata database |
| ADR-004 | Redis is ephemeral cache/queue only |
| ADR-005 | No existing PAM/Vault product is the platform foundation |
| ADR-006 | Envelope encryption with external KEK |
| ADR-007 | Control Plane and Data Plane are separate |
| ADR-008 | Web, SSH, RDP each have independent production acceptance |
| ADR-009 | RBAC + ABAC and mandatory tenant scope |
| ADR-010 | No credential plaintext is returned to browser |

## 14. Risks and constraints

- Universal browser auto-login cannot be guaranteed; adapters are per device/model/firmware.
- Email/SMS OTP requires authorized access to the delivery channel.
- Push approvals, CAPTCHA, and FIDO2 may need human action.
- Building a secure RDP gateway is substantial protocol work.
- A single existing server is a single point of failure until redundancy is added.
- Gateway egress must be carefully allowlisted to prevent SSRF and unauthorized network pivoting.
- One developer and 12 weeks is an aggressive plan; POC and production readiness must be distinguished.
