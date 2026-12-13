# OPS-09 — Access, Security & Endpoint Administration

**Owner:** Security Owner / Technical Lead

## Workflow
1. Receive an authorized joiner/mover/leaver or access-change request.
2. Verify identity, requester authority, customer sponsor, business purpose and data/system scope.
3. Apply least privilege, role template, customer segmentation and time limit.
4. Obtain system owner/security approval for privileged, sensitive or cross-tenant access.
5. Provision named identity, MFA and approved remote access; store secrets in vault/PAM.
6. Validate function and logging; record entitlement metadata without secret value.
7. Review privileged access and dormant accounts on a defined risk-based cadence.
8. Remove/adjust access promptly when role, assignment or contract changes.
9. For suspected compromise, invoke security incident process, preserve evidence and rotate/revoke credentials.
10. Report exceptions and access review results to service governance.

## Endpoint and security operations
Maintain approved inventory, configuration baseline, patch/vulnerability status, endpoint protection, encryption, policy compliance and exception tracking as included in scope. Security testing must be explicitly authorized.

## Controls
- No credential sharing or personal email/phone as sole recovery owner for business-critical infrastructure.
- No secrets in tickets, documents, shell history or Git.
- Administrative actions must be attributable and logged.
- Customer tenant data must remain segregated.
- Customer consent and data-processing terms govern remote support and evidence collection.

## KPI
Access request cycle time, access review completion, leaver revocation timeliness, privileged access exceptions and security action aging.