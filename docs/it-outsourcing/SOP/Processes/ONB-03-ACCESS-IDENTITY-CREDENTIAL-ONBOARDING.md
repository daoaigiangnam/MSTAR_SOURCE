# ONB-03 — Access, Identity & Credential Onboarding

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-ONB-03-SOP-001 |
| Version | 1.1.0 |
| Status | DRAFT — NOT EFFECTIVE |
| Document owner | IT Service Management |
| Process owner | As assigned in approved Process RACI / customer service pack |
| Prepared by | IT Service Management |
| Reviewer / Approver | Pending formal assignment / delegated approval |
| Effective date | Pending approval |
| Review cycle | At least annually and after material change |
| Classification | Internal — apply stricter customer classification |
| Controlled master | MSTAR_SOURCE repository, approved release |
| Distribution | Authorized service personnel and designated customer stakeholders |

> Controlled draft only. Do not use as an effective production instruction until ownership, review, approval, customer-specific scope/authority/SLA, training and effective date are completed.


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


## Process Flowchart

```mermaid
flowchart TD
 A[Access request] --> B[Verify<br/>identity,<br/>sponsor and<br/>purpose]
 B --> C{Approvals<br/>complete?}
 C -- No --> D[Reject /<br/>clarify]
 C -- Yes --> E[Provision named<br/>least-privilege<br/>access]
 E --> F[Test MFA,<br/>logging and<br/>vault]
 F --> G[Register expiry<br/>and review]
 G --> H[Periodic review<br/>/ revoke]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete the applicable controlled record below; retain it in the designated system of record. The central FRM library remains the master template register.

## FRM-007 — Access Register (metadata only)
Access request ID / customer:  
Named user / organization identity:  
System / environment / role / privilege:  
Purpose / sponsor / customer approver:  
MFA / source restriction / PAM required:  
Vault reference (never secret value):  
Provisioned by / date:  
Expiry / recertification date:  
Last review / reviewer:  
Revocation date / method / evidence:

---

## FRM-023 — Workforce Competency & Coverage Matrix
Customer / service tower / role / L1-L6 level:  
Named primary / backup resource (store identity references only):  
Required technical skills / customer-specific knowledge / language:  
Training / certification / expiry:  
Observed competency assessment / assessor / date / result:  
Authorized tasks / access profile / approval reference:  
Shift / on-call / leave coverage:  
Single-person dependency / mitigation:  
Remediation / owner / due date / re-assessment:

---

## FRM-027 — Data Transfer & Security Exception
Customer / data owner / request ID / purpose:  
Data classification / categories / data subjects if applicable:  
Dataset / volume / source / destination / recipient:  
Legal/contractual basis and authorization reference:  
Transfer method / encryption / access controls:  
Minimization / masking / integrity validation:  
Retention / deletion date / legal hold check:  
Third-party/subprocessor / location:  
Risk / compensating controls / exception expiry:  
Security/Privacy approval / customer approval:  
Transfer evidence / receipt / deletion confirmation:


## Documented Information, Records and Retention

Retain the source request, identity and scope validation, approvals, timestamped execution record, verification result, customer communication, exception/CAPA reference and closure evidence. Records must be attributable, legible, retrievable, protected against unauthorized alteration, classified and retained/disposed of under the approved retention schedule and customer contract. State the designated system of record and record owner in the customer service pack. Never store passwords, tokens, private keys or recovery codes in SOPs, forms, Git, tickets, spreadsheets or chat.

## Nonconformity, Exception and Corrective Action (CAPA)

Record each deviation/control failure with unique reference, requirement, facts/evidence, impact/risk, containment, proportionate root-cause analysis, corrective action, owner, due date, approver, effectiveness check and closure evidence. Exceptions require authorized approval, time limit, compensating controls and review before expiry. Immediately escalate critical security, privacy, safety or continuity events.

## Competence, Communication and Operational Readiness

Personnel must have role-appropriate competence, authorization and training. The Process Owner communicates revisions, assesses training impact, retains competence evidence and ensures use of the current controlled version.

## Review, Change Control and Approval

Review at least annually and after material service, contract, technology, legal, security, audit or incident changes. Changes require version history, impact assessment, review, delegated approval, communication and training before the effective date. Withdraw or mark obsolete copies.

### Approval and Revision Record

| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone SOP | Pending | Pending | Pending | Superseded draft |
| 1.1.0 | 2026-12-13 | Added controlled-document metadata, embedded flow/forms, records, CAPA, competence and release controls | ITSM | Pending | Pending | Draft |

## Release Gate

Effective use requires named Process Owner/reviewer/approver; validated RACI and authority; mapped customer contract, scope, hours and SLA/OLA; confirmed FRM fields and system of record; applicable Security/Privacy/Legal/Finance review; accepted pilot/walkthrough evidence; staff training; and recorded effective date. This document remains Draft until all gates pass.
