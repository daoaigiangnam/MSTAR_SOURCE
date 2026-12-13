# GOV-04 — Continual Service Improvement

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-GOV-04-SOP-001 |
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


**Document ID:** MSTAR-ITOS-GOV-04-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**RACI:** Service Manager A; improvement owner R; Technical Lead/Process Owner R; Finance C for cost/benefit; customer sponsor A for customer-funded/scope-changing work.

**Procedure:** register opportunity from SLA, incidents, feedback, audit, automation, lifecycle, risk or capacity; define problem/opportunity and baseline; quantify expected outcome, benefit, cost, effort, risk and dependency; identify whether included operational improvement or chargeable project/change; obtain sponsor and approval; assign owner, milestones and measures; implement through approved change/project; measure benefit and unintended effects against baseline; obtain customer acceptance where relevant; update SOP, knowledge, monitoring, training and service catalog; close only after evidence and lessons recorded.

**Controls:** do not silently convert chargeable project into BAU or change contracted scope without variation. **KPIs:** verified benefits, improvement aging, repeat incidents reduced, action closure. **Records:** FRM-018, business case, change/project, before/after evidence, acceptance.

## MONTHLY SERVICE GOVERNANCE CYCLE
1. Period close and raw data extraction.
2. Data quality and SLA/KPI validation.
3. Technical/process owner inputs.
4. Service Manager quality review.
5. Secure report distribution.
6. Customer service review and decisions.
7. Action owner/due date assignment.
8. Prior action follow-up and risk escalation.

## GOVERNANCE EXIT GATE
A reporting period is closed only when source data is preserved, calculations are reproducible, exclusions are disclosed, report is approved, customer review is recorded and actions have owners and due dates.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-018 — Continual Improvement Register; benefit validation and closure evidence.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
A validated KPI/SLA trend, recurring incident, customer feedback, audit finding, risk, capacity constraint, automation opportunity or service review decision.

## Exit gate
Close an improvement only after implementation evidence, baseline-to-result comparison, benefit/side-effect review, required customer acceptance and updates to affected SOPs, knowledge, monitoring or training are recorded.


## Process Flowchart

```mermaid
flowchart TD
 A[Improvement<br/>opportunity] --> B[Baseline and<br/>quantify<br/>benefit]
 B --> C[Assess cost,<br/>risk and scope]
 C --> D[Obtain sponsor<br/>and approval]
 D --> E[Implement via<br/>change /<br/>project]
 E --> F[Measure benefit<br/>and side<br/>effects]
 F --> G[Update SOP and<br/>close]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-018 — Continual Improvement Register
Improvement ID / source:  
Problem/opportunity / baseline:  
Target outcome / measurable benefit:  
Cost / effort / risk / dependencies:  
BAU or chargeable project/change:  
Sponsor / owner / approver:  
Milestones / implementation reference:  
Before/after evidence / benefit validation:  
Customer acceptance / SOP or training update:  
Closure / lessons learned:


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
