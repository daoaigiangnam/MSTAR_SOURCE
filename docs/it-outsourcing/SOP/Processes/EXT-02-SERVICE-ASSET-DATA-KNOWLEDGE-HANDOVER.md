# EXT-02 — Service, Asset, Data & Knowledge Handover

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-EXT-02-SOP-001 |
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


**Document ID:** MSTAR-ITOS-EXT-02-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### RACI
Exit Manager A; Technical Lead R for technical pack; Configuration Owner R for asset reconciliation; Security/Privacy R for secure transfer; customer/receiver A for acceptance; Account Manager C.

### Procedure
1. Freeze and timestamp transfer inventory; identify source owner, classification and transfer permission for each item.
2. Prepare current scope/SLA history, service contacts, diagrams, CMDB export, asset ownership/warranty, configs, runbooks, known errors, maintenance history, monitoring thresholds, backup/recovery evidence, supplier contacts and open work.
3. Sanitize documents; remove provider-only secrets, unrelated customer data and personal information not required for transition.
4. Transfer credentials only through approved vault-to-vault or customer-approved secret handover; never embed secrets in files.
5. Transfer data through approved encrypted channel; create manifest with item, version, size/hash where appropriate, timestamp and recipient.
6. Demonstrate critical runbooks and explain dependencies, recovery, known limitations and pending risks.
7. Receiver validates integrity, completeness, access and usability; record defects and owner/due date.
8. Resolve defects or obtain explicit accepted exception; obtain signed handover acceptance.
9. Update CMDB/service record to show new owner and transfer date.

**Evidence:** FRM-019, transfer manifest, hash/integrity report, sanitized package, walkthrough attendance, receiver acceptance. KPI: first-pass acceptance, transfer defects, missing asset/document rate.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-019 — Customer Exit Checklist; FRM-027 — Data Transfer & Security Exception; receiver handover acceptance.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
An approved exit plan, named receiving party, agreed cutover milestone or request to transfer service, assets, data, knowledge or open work.

## Exit gate
Handover is complete only when the receiver confirms receipt, integrity and usability; defects and residual risks have owners; CMDB/service ownership is updated; and customer acceptance is recorded.


## Inputs and prerequisites
Approved exit plan; source and receiving owners; transfer inventory; data classification and permission; contract/retention restrictions; CMDB and asset baseline; runbooks/knowledge; open work and risk; approved transfer channel and acceptance criteria.


## Escalation and exception handling
Escalate incomplete inventory, failed integrity check, missing ownership, prohibited transfer, unapproved destination, secret exposure, receiver rejection or unresolved critical runbook gap to Exit Manager, Security/Privacy and customer owner. Pause affected transfer until a safe, authorized method is agreed.


## Process Flowchart

```mermaid
flowchart TD
 A[Approved<br/>transfer scope] --> B[Prepare<br/>sanitized<br/>service and<br/>asset pack]
 B --> C[Secure transfer<br/>and manifest]
 C --> D[Walkthrough and<br/>receiver<br/>validation]
 D --> E{Accepted?}
 E -- No --> F[Resolve defect<br/>/ exception]
 F --> C
 E -- Yes --> G[Sign handover<br/>and transfer<br/>ownership]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-019 — Service Exit Checklist
Termination notice / contract clause / effective date:  
Exit Manager / receiving owner:  
Services / assets / configs / data / knowledge inventory:  
Transfer rights / classification / secure method:  
Open tickets / changes / risks / suppliers:  
Handover manifest / integrity evidence:  
Runbook walkthrough / receiver acceptance:  
Access inventory / revocation / secret rotation:  
Data return / retention / deletion authority:  
Asset / license / supplier / finance reconciliation:  
Exceptions / residual obligations / owners:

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
