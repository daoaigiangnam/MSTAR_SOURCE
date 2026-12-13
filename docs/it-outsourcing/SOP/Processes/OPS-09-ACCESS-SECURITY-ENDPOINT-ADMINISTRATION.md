# OPS-09 — Access, Security & Endpoint Administration

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-OPS-09-SOP-001 |
| Version | 1.1.0 |
| Status | DRAFT — NOT EFFECTIVE |
| Document owner | IT Service Management |
| Process owner | As assigned in approved Process RACI / customer service pack |
| Reviewer / Approver | Pending formal assignment / delegated approval |
| Effective date | Pending approval |
| Review cycle | At least annually and after material change |
| Classification | Internal — apply stricter customer classification |
| Controlled master | MSTAR_SOURCE repository, approved release |

> Controlled draft only; not effective until ownership, review, approval, customer-specific scope/authority/SLA, training and effective date are completed.


**Document ID:** MSTAR-ITOS-OPS-09-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**RACI:** Security Owner A for security controls; customer system owner A for customer authorization; Technical Lead R; Engineer R; Service Manager C.

**Procedure:** classify joiner/mover/leaver/access/endpoint action; verify identity, sponsor, device/user ownership and scope; obtain system/security approval; use named identity, MFA, least privilege and time-bound access; provision through approved identity tooling; register asset and compliance state; configure endpoint security/encryption/patch/MDM per approved baseline; log privileged sessions; review entitlements and exceptions; revoke on departure/role/contract change; on suspected compromise isolate according to incident authority, preserve evidence and rotate/revoke credentials; verify closure.

**Controls:** no personal accounts as shared admin identities; no unlogged privileged action; do not wipe/disable customer device without authority except approved security containment. **KPIs:** access review completion, orphaned accounts, endpoint compliance, privileged exceptions, revocation time. **Records:** access register, endpoint inventory, approval, audit logs, security incident.

## OPERATIONS DAILY CONTROL LOOP
At shift start: review open P1/P2, SLA-at-risk, aged tickets, pending approvals, alerts, planned changes/maintenance, backup failures and staffing coverage. During shift: record all work, escalate before breach, maintain customer updates and peer-review high-risk changes. At shift end: hand over owner, status, impact, next action/time, dependency, SLA risk and communication status. Team Lead reviews exceptions and signs handover.

## OPERATIONS EXIT GATE
Every active ticket has an owner and next action; critical alerts have response ownership; planned changes are approved; access is controlled; backup failures are tracked; shift handover is accepted; customer-impacting work has evidence.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-007 — Access Register; FRM-027 — Data Transfer & Security Exception; endpoint compliance and access audit evidence.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
A joiner/mover/leaver event, access or privilege request, endpoint provisioning/change, periodic access review, endpoint compliance alert or customer/contract change.

## Exit gate
Close only when identity and authority are verified, required approvals are recorded, access/device action is tested, inventory and access metadata are updated, audit evidence is retained and exceptions have an owner and expiry.


## Inputs and prerequisites
Named identity and employment/engagement status; customer/system owner; access request and purpose; role and least-privilege profile; endpoint asset record; security baseline; MFA/PAM requirements; approval and expiry; incident/exception route.


## Process Flowchart

```mermaid
flowchart TD
 A[Joiner / mover<br/>/ leaver /<br/>access event] --> B[Verify<br/>identity,<br/>sponsor and<br/>scope]
 B --> C[Approve<br/>least-privilege<br/>action]
 C --> D[Provision /<br/>modify / secure<br/>endpoint]
 D --> E[Log and<br/>recertify]
 E --> F{Role ended or<br/>compromise?}
 F -- Yes --> G[Revoke /<br/>isolate /<br/>rotate]
 F -- No --> H[Continue<br/>periodic review]
 G --> I[Verify and<br/>close]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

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
Retain source request, identity/scope validation, approvals, timestamped execution, verification, customer communication, exception/CAPA and closure evidence. Records must be attributable, retrievable, protected, classified and retained under the approved schedule and contract. State system of record and record owner in the customer service pack. Never store passwords, tokens, private keys or recovery codes in SOPs, forms, Git, tickets, spreadsheets or chat.

## Nonconformity, Exception and Corrective Action (CAPA)
Record deviation/control failure, requirement, evidence, impact/risk, containment, root cause, corrective action, owner, due date, approver, effectiveness check and closure evidence. Exceptions require authorized approval, expiry and compensating controls. Escalate critical security, privacy, safety or continuity events immediately.

## Competence, Communication and Review
Personnel require role-appropriate competence, authorization and training. Review at least annually and after material service, contract, technology, legal, security, audit or incident changes. Changes require impact assessment, version history, review, delegated approval, communication and training before effective date. Withdraw obsolete copies.

### Approval and Revision Record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone SOP | Pending | Pending | Pending | Superseded draft |
| 1.1.0 | 2026-12-13 | ISO-style controls, embedded flow/forms and release controls | ITSM | Pending | Pending | Draft |

## Release Gate
Effective use requires named owner/reviewer/approver; validated RACI/authority; customer scope, contract and SLA/OLA mapping; approved FRM/system of record; applicable specialist review; accepted pilot evidence; staff training; and recorded effective date. Until then this SOP remains Draft.
