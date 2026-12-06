# M-Techcare Secure Access

**Project:** M-Techcare Secure Access  
**Architecture:** Custom Development  
**Status:** Architecture baseline v1.0  
**Target:** 100+ IT users, 500+ customers, 5,000+ assets (initial test target)  
**Backend:** Plain PHP MVC  
**Database:** MySQL 8  
**Deployment:** Docker Compose on existing Ubuntu infrastructure

## Product objective

Provide a centralized one-click access portal. IT staff authenticate to the portal once, complete the required MFA, and see only customers and assets assigned to them. Clicking an asset launches a controlled Web, SSH, or RDP session. Staff must not receive or view target usernames, passwords, TOTP seeds, OTP values, recovery codes, or encryption keys.

When staff leave, administrators disable the portal identity and the platform revokes portal sessions, gateway capabilities, active sessions, and applicable downstream access.

## Architecture decisions

1. Build the application Control Plane and Web, SSH, and RDP Gateway services as M-Techcare-owned custom software.
2. Do not adopt an existing PAM or password-vault product as the platform foundation.
3. Use plain PHP MVC for the Control Plane; use Go for long-lived Gateway services and protocol handling.
4. Use MySQL 8 for metadata and encrypted credential payloads; Redis for ephemeral state and queue coordination.
5. Use established cryptographic and protocol libraries. Do not invent cryptographic algorithms or reimplement browser, SSH, or RDP standards from scratch.
6. Separate Control Plane and Data Plane.
7. Enforce tenant isolation in every repository query, service operation, Gateway grant, and audit event.
8. No credential plaintext or reusable access token may be returned to the employee's browser.
9. Gateway access must be explicit, time-limited, target-bound, auditable, and revocable.
10. Web automation supports only approved device adapters and authorized authentication flows. CAPTCHA, push approval, FIDO2, and other interactive challenges may require authorized human action.

## Documents

- [Software Architecture Document](./SOFTWARE-ARCHITECTURE.md)
- [Database ERD and MySQL DDL](./DATABASE-ERD.md)
- [PHP MVC Source Structure](./PHP-MVC-STRUCTURE.md)
- [Docker Compose and Deployment](./DOCKER-DEPLOYMENT.md)
- [API Specification](./API-SPECIFICATION.md)
- [Security Design](./SECURITY-DESIGN.md)
- [MVP Roadmap and Acceptance Criteria](./MVP-PLAN.md)
- [Production Readiness Checklist](./PRODUCTION-READINESS-CHECKLIST.md)
- [SSH Gateway Security Validation](./SSH-GATEWAY-SECURITY-VALIDATION.md)

## Important scope clarification

“Custom Development” means custom application logic, data model, Control Plane, Vault orchestration, policy engine, session control, and Gateway services. It does not mean writing cryptography, TLS, a browser engine, SSH, or RDP protocol implementations from scratch. Use maintained, vetted libraries and document their licenses and versions.

## Release principles

- Never deploy an unreviewed Gateway or credential-handling path to production.
- Run security tests and tenant-isolation tests before production.
- MVP may include Web, SSH, and RDP technical proofs of concept, but each protocol must meet its own acceptance criteria before being enabled for production users.
- A failed revocation task must remain visible and must not be reported as completed.
