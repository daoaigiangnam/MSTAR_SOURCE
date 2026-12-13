# ONB-04 — Documentation, CMDB & Knowledge Setup

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-ONB-04-SOP-001 |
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


**Document ID:** MSTAR-ITOS-ONB-04-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** establish trusted, current operational knowledge.

**RACI:** Configuration/Knowledge Owner A; Technical Lead R for technical validation; Service Manager C; customer system owner C; Security C.

**Procedure:**
1. Create customer-scoped repository with role-based permissions and classification.
2. Index contract/SLA, scope, contacts, authorization matrix, inventory, diagrams, IP/VLAN/DNS, identity, applications, suppliers, backup/DR, monitoring, runbooks, known errors and risks.
3. Assign document ID, owner, version, source, classification, approval, effective and review date.
4. Link CIs to services, dependencies, incidents, changes and maintenance records.
5. Draft runbooks with prerequisites, authorization, steps, validation, rollback, escalation and evidence.
6. Peer-review technical accuracy; test critical procedures in safe environment or walkthrough.
7. Mark unknown/unverified data; track missing/stale docs with owner and due date.
8. Obtain customer review for customer-owned facts and sensitive distribution.
9. Publish baseline and review calendar.

**Controls/evidence:** restrict network/security diagrams; no credentials or private keys in documents. Evidence: document index, CMDB sample, review record, knowledge articles. KPI: required-document completeness, stale-document rate, runbook review compliance.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-006 — Infrastructure Inventory; CMDB reconciliation record; knowledge/runbook review log.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
Customer handover and discovery outputs are available, or a material CI, dependency, runbook or service ownership change occurs.

## Exit gate
Documentation baseline is accepted when required records have owner, source, version, classification and review date; critical service dependencies and runbooks are peer-reviewed; and gaps are linked to risk/action records.


## Process Flowchart

```mermaid
flowchart TD
 A[Collect source<br/>documents] --> B[Classify and<br/>index]
 B --> C[Create CMDB<br/>links and<br/>runbooks]
 C --> D[Peer review and<br/>safe validation]
 D --> E{Complete and<br/>accurate?}
 E -- No --> F[Assign gaps and<br/>update]
 F --> C
 E -- Yes --> G[Customer<br/>baseline<br/>acceptance]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-006 — Infrastructure Inventory
CI ID / customer / site:  
Category / hostname / asset tag:  
IP / FQDN / VLAN / location:  
Manufacturer / model / version:  
Owner / support contact:  
Business service / criticality:  
Lifecycle / warranty / support end date:  
Dependencies / upstream / downstream:  
Monitoring / backup / security coverage:  
Source / last verified / verifier / confidence:


## Documented Information, Records and Retention
Retain the source request, identity/scope validation, approvals, timestamped execution, verification, customer communication, exception/CAPA and closure evidence. Records must be attributable, retrievable, protected, classified and retained under the approved schedule and contract. State the system of record and record owner in the customer service pack. Never store passwords, tokens, private keys or recovery codes in SOPs, forms, Git, tickets, spreadsheets or chat.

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
