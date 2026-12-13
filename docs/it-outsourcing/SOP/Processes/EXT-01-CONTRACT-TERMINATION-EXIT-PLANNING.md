# EXT-01 — Contract Termination & Exit Planning

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-EXT-01-SOP-001 |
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


**Document ID:** MSTAR-ITOS-EXT-01-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### RACI
| Activity | Account Manager | Service Manager / Exit Manager | Technical Lead | Security/Privacy | Customer Owner |
|---|---|---|---|---|---|
| Validate notice/terms | A/R | C | I | C | C |
| Build exit plan | C | A/R | R | R | C |
| Approve transfer/cutover | C | R | C | C | A |
| Approve data disposition | C | R | I | A/R | A* |

### Inputs and flow
Contract, notice, service inventory, asset/data ownership, open tickets/changes/risks, supplier terms, retention obligations and receiver details. Flow: `Notice → validate terms → appoint exit owner → scope workstreams → agree cutover/transfer → approve exit plan`.

### Procedure
1. Register notice date, effective termination date, notice period, renewal/termination rights, fees and exit assistance.
2. Ask qualified Legal/Privacy/Finance owners to interpret obligations, data retention, deletion, IP, license and liability clauses.
3. Appoint Exit Manager, customer decision owner, receiving provider/insourcing lead and workstream owners.
4. Inventory services, sites, users, assets, configs, diagrams, data, licenses, accounts, suppliers, open incidents/problems/changes, risks and reports.
5. Define transfer scope, ownership, allowed destination, format, encryption, transfer method and acceptance evidence.
6. Plan parallel run, cutover window, change freeze, rollback/contingency, communications and decision authority.
7. Sequence access revocation to preserve safe continuity; do not revoke operational access before approved cutover except emergency/security need.
8. Define data return, retention, legal hold and deletion authorization; do not destroy data unilaterally.
9. Agree schedule, dependencies, costs, supplier coordination and exit assistance.
10. Review risks and obtain customer and internal approval of exit plan.

**Controls/evidence:** no unilateral deletion or premature access revocation; preserve audit trail and customer data segregation. Evidence: termination notice, contract review, exit plan, inventory, approvals and communications. KPI: exit milestones on time, unresolved obligations at end date.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-019 — Customer Exit Checklist; FRM-022 — Contract Obligation Register; approved exit plan.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
Customer termination/non-renewal notice, contract expiry, material service reduction, provider/customer exit decision or an approved transition to another provider.

## Exit gate
Exit planning is complete only when contractual notice and obligations are validated, named workstream owners and receiver are confirmed, data/asset/access workstreams are planned, cutover and rollback are defined, and customer/internal approvals are recorded.


## Escalation and exception handling
Escalate disputed notice/termination rights, unclear data ownership, legal hold, missing receiving party, material exit cost, unsafe cutover, supplier refusal or continuity risk to Account Manager, Legal/Privacy, Service Director and customer contract authority. Do not delete data or revoke critical access outside the approved exit sequence.


## Process Flowchart

```mermaid
flowchart TD
 A[Termination<br/>notice] --> B[Validate<br/>contract and<br/>appoint Exit<br/>Manager]
 B --> C[Inventory<br/>transfer scope<br/>and obligations]
 C --> D[Plan cutover,<br/>continuity and<br/>data handling]
 D --> E[Obtain customer<br/>and internal<br/>approval]
 E --> F[Execute exit<br/>plan]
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

## FRM-022 — Contract Obligation Register
Obligation ID / contract and clause reference:  
Obligation statement / obligation type: Scope / SLA / Security / Privacy / Commercial / Reporting / Exit:  
Provider owner / customer owner / approver:  
Trigger / due date / frequency:  
Process ID / SOP / service catalog item:  
System of record / evidence required:  
Failure consequence / escalation:  
Status / exception / risk acceptance / expiry:  
Last review / next review / change history:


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
