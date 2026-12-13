# GOV-03 — Risk, Compliance & Supplier Management

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-GOV-03-SOP-001 |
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


**Document ID:** MSTAR-ITOS-GOV-03-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**RACI:** Service Manager A for service risk; Security/Privacy Owner A for specialist risks; supplier owner R; Account Manager C; customer owner A for customer risk acceptance.

**Procedure:** register risk with cause-event-impact, affected service/CI, likelihood, impact, inherent rating, existing controls, residual rating, treatment, owner, approver, due date, expiry and evidence; identify from assessment, incident, change, audit, capacity, access, backup, supplier and feedback; choose avoid/mitigate/transfer/accept; require authorized risk acceptance with expiry and compensating controls; review high risks at weekly/monthly governance; maintain supplier register with service, contract, owner, support contacts, escalation, SLA contribution, access/data exposure, renewal and continuity dependency; monitor supplier incidents and performance; track compliance obligations with qualified legal/security owners; verify treatment effectiveness.

**Controls:** no self-acceptance of material risk by the person responsible for creating it; risk acceptance is time-bound; supplier SLA does not remove provider accountability to customer. **KPIs:** overdue high risks, expired exceptions, supplier SLA misses, repeat control findings. **Records:** risk register, exception register, supplier register, obligation register, review minutes.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-008 — Risk & Gap Register; FRM-024 — Supplier & Service Dependency Assessment; FRM-030 — Control Test, Finding & CAPA.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
A new or changed service risk, audit finding, security/privacy concern, supplier onboarding/renewal, contract/regulatory change, overdue control or risk review date.

## Exit gate
Close a risk only when treatment effectiveness is evidenced or an authorized, time-bound residual-risk acceptance is recorded. Close supplier review only when obligations, performance, access, continuity and open findings have owners and next review dates.


## Inputs and prerequisites
Service/contract baseline; risk, incident, change and audit records; legal/security/privacy obligations; supplier contracts and contacts; access/data exposure; service dependencies; prior findings; risk criteria and delegation of authority.


## Process Flowchart

```mermaid
flowchart TD
 A[Risk / supplier<br/>issue<br/>identified] --> B[Register and<br/>rate exposure]
 B --> C[Define<br/>treatment and<br/>owner]
 C --> D{Accept residual<br/>risk?}
 D -- Yes --> E[Authorized<br/>time-bound<br/>acceptance]
 D -- No --> F[Mitigate /<br/>avoid /<br/>transfer]
 E --> G[Monitor expiry<br/>and controls]
 F --> G
 G --> H[Verify and<br/>close]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-008 — Risk & Gap Register
Risk ID / customer / service / CI:  
Cause:  
Uncertain event:  
Impact:  
Likelihood / inherent rating:  
Existing controls:  
Residual rating:  
Treatment: Avoid / Mitigate / Transfer / Accept  
Compensating controls:  
Owner / approver / due date / expiry:  
Status / evidence / closure verification:

---

## FRM-024 — Supplier & Service Dependency Assessment
Supplier / service / contract reference / owner:  
Supported service / CIs / locations / data access:  
Support hours / response and restoration commitments:  
Escalation contacts / case reference / major incident route:  
Security/privacy assessment / subprocessor / data location:  
Access method / identity / MFA / logging / expiry:  
Continuity / backup / disaster recovery:  
SLA dependency and measurement method:  
Performance / incidents / risks / findings:  
Renewal / termination / exit assistance:  
Approval / residual risk / review date:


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
