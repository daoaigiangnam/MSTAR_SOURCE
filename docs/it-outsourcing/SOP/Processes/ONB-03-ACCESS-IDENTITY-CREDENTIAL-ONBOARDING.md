# ONB-03 — Access, Identity & Credential Onboarding

**Document ID:** MSTAR-ITOS-ONB-03-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** grant controlled provider access to customer systems.

**RACI:** Customer System Owner A for customer authorization; Security Owner A/R for control design; Technical Lead R for implementation; Service Manager C; named engineer R for acknowledgement.

**Inputs:** approved access request, named user, system/role, business purpose, sponsor, duration, customer policy, MFA/PAM/Vault.

**Flow:** `Request → verify sponsor/scope → approve → provision → test/log → review → revoke`.

**Procedure:**
1. Request access per named person; shared accounts are prohibited unless unavoidable, explicitly approved and individually attributable through PAM.
2. Validate identity, employment/assignment, customer sponsor, system, role, purpose, privilege and expiry.
3. Obtain customer system owner approval and Security approval for privileged/sensitive access.
4. Provision unique identity, MFA and least privilege; segregate customer tenants and environments.
5. Store secrets only in approved vault/PAM; record vault reference, never the secret itself.
6. Test access, logging, session recording where required and approved source/network restriction.
7. Record issue date, approver, owner, expiry, review date and emergency revocation route.
8. Review access on role change, contract change, periodic recertification and suspected compromise.
9. Revoke promptly when assignment ends; verify removal in system logs.

**Controls/evidence:** no personal email/phone as sole organizational recovery channel for shared infrastructure; no secrets in source control, tickets, chat or spreadsheet. Evidence: FRM-007, approvals, vault audit reference, access test and revocation evidence. KPI: overdue access review, orphaned account, privileged access exception.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-007 — Access Register; FRM-023 — Workforce Competency & Coverage; FRM-027 — Data Transfer & Security Exception where applicable.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
A named workforce member or supplier requires customer access, role change, privilege change, recertification or access revocation.

## Exit gate
Access onboarding is complete when identity and sponsor are verified, customer/system and Security approvals are recorded, least-privilege access is provisioned and tested, expiry/review is scheduled, and vault metadata is registered without storing secret values.


## Escalation and exception handling
Escalate missing/contradictory approval, identity mismatch, privileged access, shared-account dependency, MFA/logging failure, urgent access outside normal path or suspected credential exposure to Security and the customer system owner. Deny or hold access until authority is established; emergency access follows break-glass controls.
