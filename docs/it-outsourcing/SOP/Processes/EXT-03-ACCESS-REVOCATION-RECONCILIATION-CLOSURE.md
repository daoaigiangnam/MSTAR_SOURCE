# EXT-03 — Access Revocation, Reconciliation & Closure

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-EXT-03-SOP-001 |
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


**Document ID:** MSTAR-ITOS-EXT-03-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### RACI
Service Manager A for closure; Security Owner A/R for access assurance; Technical Lead R for platform removal; Account Manager R for commercial reconciliation; customer owner A for customer-side acceptance.

### Flow
```mermaid
flowchart TD
 A[Approved<br/>cutover] --> B[Confirm<br/>receiver and<br/>continuity]
 B --> C[Revoke provider<br/>access and<br/>rotate secrets]
 C --> D[Remove tools,<br/>agents and<br/>integrations]
 D --> E[Reconcile<br/>assets, data,<br/>suppliers and<br/>finance]
 E --> F[Transfer open<br/>work and<br/>residual risks]
 F --> G[Verify evidence<br/>and customer<br/>sign-off]
 G --> H[Close service<br/>and archive<br/>records]
```

### Procedure
1. Use approved access inventory: named users, privileged accounts, service accounts, VPN, remote support, APIs, certificates, keys, monitoring, agents, tunnels, supplier accounts and delegated OAuth/API grants.
2. Confirm cutover/receiver acceptance and customer-approved revocation sequence.
3. Disable/revoke identities, sessions, tokens, keys, certificates and remote access at agreed time; rotate shared/service secrets where exposure or shared use exists.
4. Remove provider agents, collectors, tunnels, remote tools, monitoring integrations and delegated access within scope; verify customer systems remain functional.
5. Review logs for successful revocation and unexpected residual access; escalate any unexplained account or session.
6. Reconcile hardware, licenses, cloud subscriptions, supplier obligations, purchase/lease assets, invoices, credits and deposits.
7. Transfer or close open incidents, problems, changes, requests, risks, actions and warranty claims with explicit receiving owner.
8. Execute data return/retention/deletion only under contract, legal hold and authorized written instruction; capture evidence/certificate where applicable.
9. Obtain Security, Service Manager, Account and customer sign-off; archive audit evidence under retention schedule.
10. Mark service Closed; keep outstanding obligations in a named post-exit register until resolved.

**Controls/evidence:** no closure with unknown privileged access, unowned critical open work, unapproved data disposition or unreconciled customer assets. Evidence: access revocation logs, secret rotation record, tool removal, data disposition, asset/finance reconciliation, customer closure certificate. KPI: residual access findings, outstanding obligations, closure completion time.

## SERVICE EXIT GATE
Close only when handover accepted, customer data disposition authorized/evidenced, provider access revoked and verified, assets/licenses/suppliers reconciled, open work transferred, audit evidence archived and authorized closure approvals recorded. Retain a post-exit owner for any residual obligation.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-020 — Service Handover & Closure Certificate; FRM-007 — Access Register; FRM-027 — Data Transfer & Security Exception.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
Approved cutover, contract end date, customer instruction to decommission provider access or completion of transfer workstreams.

## Exit gate
Close only after provider and supplier access are revoked and independently verified, data disposition is authorized and evidenced, assets/licenses/finance are reconciled, open work is transferred, and closure approvals are recorded.


## Inputs and prerequisites
Approved cutover and exit plan; full identity/privilege/service-account/API/key/VPN/agent inventory; data disposition instruction; asset/license/finance register; open ticket/risk/supplier list; receiving owner; contract and retention obligations.


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-020 — Service Closure Certificate
Customer / service / contract ID:  
Service end date / receiving organization:  
Handover acceptance reference:  
Assets and licenses reconciled:  
Data disposition and evidence:  
Provider access revoked and verified:  
Agents / tunnels / remote tools / integrations removed:  
Open work and residual obligations transferred:  
Supplier / finance reconciliation:  
Security / Service Manager / Account approvals:  
Customer authorized sign-off / date:  
Post-exit owner / follow-up due date:  
Final status: Closed / Closed with approved residual obligations.
# FRM-021 to FRM-030 — Extended Control Forms

**Document ID:** MSTAR-ITOS-FRM-EXT-001 | **Version:** 1.0.0 | **Status:** Draft templates  
**Use:** These supplements extend FRM-001 to FRM-020. Store completed records in the designated system of record, not in source control. Never enter passwords, tokens, private keys or recovery codes.

---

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
