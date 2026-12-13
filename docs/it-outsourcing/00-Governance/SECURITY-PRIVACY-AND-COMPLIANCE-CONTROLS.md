# Security, Privacy & Compliance Control Standard

**Document ID:** MSTAR-ITOS-SEC-001 | **Version:** 1.0.0 | **Status:** Draft for controlled review  
**Owner:** Security / Privacy | **Approver:** Authorized Security and Business Management

## 1. Purpose and applicability
Set minimum provider-side controls for customer information, endpoints, identities, privileged operations, remote support, suppliers, incidents, evidence and service exit. Customer-specific contracts, applicable law and approved security schedules may impose stricter controls; the stricter approved requirement applies.

## 2. Security principles
Least privilege; unique identities; MFA; approved managed endpoints; separation of duties; time-bound access; secure secret storage; encryption in transit and at rest where supported; traceable administrative actions; data minimization; approved transfer channels; secure disposal; prompt incident escalation.

## 3. Identity and access lifecycle
1. Customer/service owner raises an access request with person, business need, system, role, privilege, duration and environment.
2. Line manager validates employment, training and role necessity.
3. Customer data/system owner approves customer-side access; Security approves privileged or exceptional access.
4. IAM/Vault/PAM administrator provisions named identity, MFA and approved entitlement; shared accounts are prohibited unless technically unavoidable and formally controlled.
5. Access is tested and recorded; privileged sessions are logged where tooling supports it.
6. Recertify access at the contract-defined interval and after role/customer/scope changes.
7. Revoke access promptly on termination, role change, incident or contract exit; verify tokens, API keys, certificates, SSH keys, VPN, local accounts and supplier access.

## 4. Remote and privileged support
Use approved VPN/ZTNA/PAM path, managed endpoint, MFA and customer-approved source. Do not expose management interfaces directly to the public internet. Use named accounts, session recording where lawful and supported, command/activity logs, ticket/change reference, time-limited elevation and emergency break-glass controls. Break-glass use requires reason, incident reference, notification, post-use review and credential rotation.

## 5. Data handling
Classify customer data; access only the minimum required; do not copy production data to personal devices, consumer storage, unapproved AI services or personal email. Use synthetic/masked data for testing where possible. Encrypt approved transfers; verify recipient and destination; log export approval, purpose, dataset, owner, transfer method and deletion/return confirmation. Retention and deletion follow contract, legal hold and approved records schedule.

## 6. Security and privacy incident response
Any suspected loss, unauthorized access, malware, credential disclosure, data exposure, service compromise or policy breach must be reported immediately through the designated security channel and linked to an incident record. Security Incident Lead determines severity, containment, evidence preservation, customer/legal/regulatory notification obligations and recovery. Staff must not independently notify external parties unless authorized. Preserve logs and chain of custody; avoid destructive remediation before evidence capture unless needed to contain imminent harm.

## 7. Endpoint and vulnerability controls
Maintain supported OS/software, endpoint protection, disk encryption, screen lock, patch/vulnerability remediation targets, secure configuration, inventory and exception register. Unsupported systems require documented risk acceptance, compensating controls and retirement plan. Security testing must be authorized and scoped.

## 8. Supplier and subprocessor controls
Before engagement assess security posture, data access, locations, subcontracting, incident notification, continuity, audit rights, deletion and exit support. Contractual flow-down clauses and named owner are required. Reassess on material change and at defined intervals.

## 9. Evidence and assurance
Retain access approvals, recertification, privileged session/audit logs, endpoint compliance, vulnerability exceptions, training, incident timeline, data transfer approvals, supplier reviews and exit certificates in the approved repository with access control and retention. Evidence must be attributable, timestamped, tamper-resistant where feasible and linked to the relevant customer/service/ticket.

## 10. Minimum control tests
Quarterly sample: joiner/mover/leaver; privileged access; MFA; access recertification; emergency access; endpoint compliance; vulnerability exceptions; data exports; supplier access; incident notification; exit revocation. Findings require severity, owner, due date, corrective action and retest.

## 11. Prohibited practices
No password or secret in tickets/chat/email/plain documents; no shared admin account without approved compensating controls; no unapproved production data download; no unauthorized scanning/testing; no bypass of customer change approval; no retention of customer data after authorized retention/exit period.
