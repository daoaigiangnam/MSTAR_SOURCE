# OPS-07 — Preventive Maintenance

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-OPS-07-SOP-001 |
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


**Document ID:** MSTAR-ITOS-OPS-07-SOP-001  
**Version:** 1.1.0 | **Status:** Draft for controlled review  
**Process owner:** Technical Lead | **Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md)

## 1. Purpose, scope and trigger
Reduce avoidable incidents and preserve supported, secure and reliable customer assets through planned inspection and maintenance. Applies to contracted CIs and only to tasks authorized by the customer. Trigger: maintenance calendar, vendor recommendation, risk finding, lifecycle milestone or approved service request.

## 2. Roles and authority
Technical Lead owns plan and technical quality; assigned engineer executes; Service Manager coordinates service impact and SLA; customer system owner approves window and business impact; Change Manager governs production change; Security reviews security-sensitive activity.

## 3. Inputs and prerequisites
CMDB/asset baseline; vendor guidance; maintenance history; known risks; dependency map; approved maintenance window; runbook; access approval; backup/rollback plan; customer contact and escalation matrix; change record where required.

## 4. Procedure
1. Maintain a rolling maintenance calendar by CI, criticality, contract, vendor recommendation, risk and warranty requirement.
2. Create work order with purpose, scope, exact assets, task list, expected duration, owner, dependencies, impact, prerequisites and success criteria.
3. Review lifecycle state, vendor support, known vulnerabilities, capacity, service dependencies and previous maintenance findings.
4. Determine whether work is standard pre-authorized or requires normal/emergency change; obtain customer approval for window and impact.
5. Confirm backup/restore readiness, rollback method, spare parts, licenses, supplier availability and named implementer/validator.
6. Notify affected users and stakeholders within agreed lead time; record acknowledgement for high-impact work.
7. At start, verify CI identity, access, environment, maintenance window and no conflicting change/incident. Stop if preconditions differ.
8. Execute approved checklist only; record timestamps, commands/actions at suitable level, versions, outputs and deviations.
9. Perform post-checks: service health, functionality, logs, capacity, security controls, monitoring, backup status and customer validation.
10. If failure or unexpected impact occurs, stop, invoke rollback/incident/change escalation and communicate promptly.
11. Update CMDB, patch/version baseline, warranty, runbook and next due date.
12. Review overdue and deferred high-risk maintenance; obtain explicit risk acceptance and expiry for deferrals.

## 5. Controls and exceptions
A calendar entry is not authorization to reboot, patch or alter production. Do not proceed without validated target, approvals, window and rollback. Emergency maintenance follows emergency-change controls and retrospective review. Unsupported or end-of-life assets require a risk record and remediation/retirement plan.

## 6. Evidence and records
Maintenance calendar; work order; change approval; customer notice; pre-check; execution log; post-check; rollback/incident record; CMDB update; customer acceptance; deferred-maintenance risk acceptance.

## 7. Measures and review
On-time completion; overdue critical maintenance; maintenance-caused incidents; rollback rate; repeat findings; unsupported asset count; evidence completeness. Review weekly schedule and monthly trend.

## 8. Exit gate
Close work only after post-check passes, service owner is informed, CMDB/runbook is updated, deviations are linked to incident/change/risk and customer acceptance is captured where required.


## Related forms and records
FRM-011 — Preventive Maintenance Work Order; approved change and pre/post-check evidence.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Process Flowchart

```mermaid
flowchart TD
 A[Maintenance<br/>plan due] --> B[Assess risk,<br/>window and<br/>dependencies]
 B --> C[Obtain customer<br/>/ change<br/>approval]
 C --> D[Pre-check and<br/>backup]
 D --> E[Perform<br/>approved work]
 E --> F[Post-check and<br/>validate]
 F --> G[Record evidence<br/>and follow-up]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-011 — Preventive Maintenance Work Order
Work order / customer / CI:  
Task / rationale / frequency:  
Scope / authorization:  
Window / expected impact / communication:  
Risk / dependency / backup / rollback:  
Change reference / approval:  
Pre-check results:  
Execution steps / operator / timestamps:  
Post-check / monitoring / user validation:  
Outcome / incident / follow-up / evidence:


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
