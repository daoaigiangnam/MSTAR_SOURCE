# OPS-04 — Problem Management

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-OPS-04-SOP-001 |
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


**Document ID:** MSTAR-ITOS-OPS-04-SOP-001  
**Version:** 1.1.0 | **Status:** Draft for controlled review  
**Process owner:** Problem Manager | **Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md)

## 1. Purpose, scope and trigger
Reduce recurrence and impact by identifying underlying causes, publishing safe workarounds and managing permanent corrective action. Trigger: major incident, recurring incident, trend, unknown cause, supplier defect, monitoring pattern or material service risk.

## 2. Roles and authority
Problem Manager accountable for process; Technical Lead/investigator responsible for analysis; Incident Manager supplies incident evidence; Change Manager controls permanent fix; Service Manager owns customer impact and action tracking; customer owner consulted for business acceptance.

## 3. Inputs and prerequisites
Linked incident records; event and monitoring data; affected CI/service map; change history; logs and timeline; known errors; vendor cases; business impact; customer communication; evidence preservation requirements.

## 4. Procedure
1. Register problem ID and link related incidents, events, changes, CIs and supplier cases.
2. Prioritize by impact, recurrence, business criticality, workaround availability and risk; assign owner and target review date.
3. Define problem statement, affected population, time window, symptoms, impact and known unknowns.
4. Build evidence timeline from tickets, monitoring, logs, deployments, configuration changes and vendor information.
5. Form hypotheses and test them safely; obtain approval for intrusive tests and preserve relevant evidence.
6. Distinguish confirmed cause, contributing factors and unverified hypotheses; record confidence and evidence.
7. Publish known error/workaround with applicability, risk, owner, review date and rollback/expiry where appropriate.
8. Develop permanent corrective options; assess risk, cost, security, dependencies, downtime and customer impact.
9. Route implementation through approved Change/Release; define test, success criteria, rollback and communication.
10. Verify technical outcome and monitor recurrence over an agreed observation window.
11. Complete RCA and corrective/preventive actions; assign owners, due dates and effectiveness measures.
12. Close only after review confirms actions are complete or residual risk is explicitly accepted by authorized owner.

## 5. Controls and exceptions
Do not state causal certainty without evidence. Avoid blame-oriented analysis; focus on system/process conditions. Security incidents follow evidence preservation and security response. Workarounds must not create unacceptable security or data-integrity risk. A problem may remain open after service restoration.

## 6. Evidence and records
Problem record; linked incident list; timeline; logs; hypothesis/test record; known-error article; RCA; approved change; action register; effectiveness review.

## 7. Measures and review
Repeat incident rate; time to workaround; problem age; RCA completion; action closure; recurrence after fix; known-error usage. Review major problems weekly and trend monthly.

## 8. Exit gate
Close only when cause/uncertainty is documented, workaround or permanent fix disposition is recorded, required actions are verified or risk accepted, and knowledge/CMDB is updated.


## Related forms and records
FRM-026 — Problem RCA & Corrective Action; linked incident, known-error and change records.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Escalation and exception handling
Escalate major customer impact, suspected security compromise, unsafe diagnostic testing, disputed root cause, supplier non-cooperation, overdue high-risk corrective action or repeated recurrence to the Service Manager and relevant specialist owner. Permanent remediation must use Change Management.


## Process Flowchart

```mermaid
flowchart TD
 A[Recurring /<br/>major / unknown<br/>issue] --> B[Register and<br/>link incidents]
 B --> C[Investigate<br/>evidence and<br/>hypotheses]
 C --> D[Workaround /<br/>known error]
 D --> E[Approve<br/>corrective<br/>change]
 E --> F[Implement and<br/>verify<br/>effectiveness]
 F --> G[Publish RCA and<br/>close]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-026 — Problem RCA & Corrective Action
Problem ID / linked incidents / service / CI:  
Problem statement / business impact / scope:  
Timeline / source evidence / change history:  
Hypothesis / test / result / confidence:  
Confirmed cause / contributing factors / unknowns:  
Workaround / known error / risk / expiry:  
Permanent corrective option / change reference:  
Corrective action / preventive action / owner / due date:  
Effectiveness measure / observation window / retest:  
Review / approval / closure decision:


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
