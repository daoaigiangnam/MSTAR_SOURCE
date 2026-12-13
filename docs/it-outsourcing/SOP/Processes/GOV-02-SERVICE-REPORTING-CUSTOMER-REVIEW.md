# GOV-02 — Service Reporting & Customer Review

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-GOV-02-SOP-001 |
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


**Document ID:** MSTAR-ITOS-GOV-02-SOP-001  
**Version:** 1.1.0 | **Status:** Draft for controlled review  
**Process owner:** Service Manager | **Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md)

## 1. Purpose, scope and trigger
Provide an accurate, timely and decision-oriented view of service performance, risk and improvement. Trigger: contractual reporting cycle, monthly/quarterly review, major incident review or customer request within agreed scope.

## 2. Roles and authority
Service Manager accountable for report and review; Account Manager coordinates commercial topics; tower/process owners provide validated data and narrative; Reporting/ITSM owner supplies source extract; Security controls sensitive content; customer service owner receives and records decisions.

## 3. Inputs and prerequisites
Signed service baseline; KPI dictionary; reporting calendar; ITSM and monitoring extracts; incident/problem/change records; risk and action registers; workforce/coverage exceptions; supplier data; customer satisfaction; finance data where contractually included.

## 4. Monthly report minimum
Executive summary; scope/volume changes; ticket volume and backlog aging; SLA/KPI with denominator and exclusions; major/repeat incidents and RCA; change success and emergency changes; maintenance; availability/monitoring/capacity; backup/restore where contracted; access/security exceptions at appropriate classification; risks/suppliers; customer dependencies; satisfaction; financial/service-credit data where authorized; improvement status; decisions and actions.

## 5. Procedure
1. Confirm reporting period, timezone, cut-off, recipients, classification and contractual delivery deadline.
2. Freeze source extract; preserve query, extraction timestamp, metric version and source references.
3. Reconcile ticket counts and totals to source; test duplicates, missing fields, invalid pauses/exclusions and data gaps.
4. Request commentary from tower owners; separate measured fact, analysis, assumption, forecast and limitation.
5. Calculate SLA/KPI using approved metric dictionary; show numerator, denominator, target, actual, trend and exclusions.
6. Explain breach/near miss with customer impact, root cause, controllability, dependency and corrective action; do not hide total impact.
7. Include material incident, change, security, risk, capacity, supplier and continuity topics appropriate to recipient clearance.
8. Service Manager performs quality review and certifies data; Security/Account reviews restricted or commercial content as needed.
9. Distribute only to authorized recipients through approved repository/channel by due date.
10. Conduct review meeting: confirm performance, risks, customer dependencies, decisions, disputes and improvement priorities.
11. Record minutes, decisions, owner, due date, acceptance and escalation; update action register.
12. Track previous actions and overdue items; escalate repeat overdue actions and unresolved metric disputes.

## 6. Controls and exceptions
No unsupported performance claims or manual metric adjustments without versioned correction. Do not disclose another customer's information. Late or incomplete source data must be disclosed and corrected through a controlled restatement. Contractual delivery deadlines override internal calendar assumptions.

## 7. Evidence and records
FRM-015/017; raw extracts; KPI calculation/version; validation sign-off; approved report; distribution record; meeting minutes; action register; dispute log.

## 8. Measures and review
Report on-time delivery; data correction/restatement rate; KPI dispute rate; action closure; customer review attendance; overdue decision count. Review monthly and trend quarterly.

## 9. Exit gate
Report cycle closes when validated report is issued, review decisions are recorded, actions have owners/dates, disputes are tracked and evidence is archived under retention policy.


## Related forms and records
FRM-015 — Monthly Service Report; FRM-017 — Customer Service Review Minutes.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Process Flowchart

```mermaid
flowchart TD
 A[Validated<br/>scorecard] --> B[Collect tower<br/>narratives]
 B --> C[Draft and<br/>quality review<br/>report]
 C --> D[Distribute<br/>securely]
 D --> E[Customer<br/>service review]
 E --> F[Record<br/>decisions and<br/>actions]
 F --> G[Track action<br/>closure]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-015 — Monthly Service Report
Customer / service / reporting period:  
Executive summary / scope changes:  
Ticket volume / backlog / aging:  
SLA/KPI scorecard / denominator / exclusions:  
Major and repeat incidents / RCA:  
Changes / success / failures:  
Maintenance / monitoring / availability / capacity:  
Backup/restore and security/access exceptions (if in scope):  
Supplier performance / customer dependencies:  
Risks / improvement / decisions required:  
Prepared by / reviewed by / issued date:

---

## FRM-017 — Service Review Minutes
Customer / date / attendees / period:  
Agenda / scorecard reviewed:  
Major incidents / risks / supplier issues:  
Customer feedback / decisions:  
Action ID / action / owner / due date / priority:  
Customer dependency / approval required:  
Previous action status:  
Minutes approval / distribution list:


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
