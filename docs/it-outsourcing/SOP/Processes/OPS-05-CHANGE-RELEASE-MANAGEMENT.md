# OPS-05 — Change & Release Management

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-OPS-05-SOP-001 |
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


**Document ID:** MSTAR-ITOS-OPS-05-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Trigger:** any planned production modification or emergency action. **RACI:** Change Manager A for process; authorized customer owner A for customer change; Technical Lead R for plan; implementer R; Security C; CAB C/A per delegation.

**Change classes:** Standard (pre-authorized, repeatable, documented); Normal (risk-assessed and approved); Emergency (urgent to restore/protect, expedited authorization and retrospective review).

**Procedure:** submit change; identify service/CIs/customer impact; assess risk, security/privacy, outage, dependencies and supplier; attach implementation steps, pre-checks, test/acceptance, backup, rollback trigger/steps, window, communications and resource plan; obtain technical, customer and CAB approvals; check conflicts/freeze; notify stakeholders; verify preconditions; implement with timestamped evidence; test technical and business outcome; rollback if agreed trigger reached; communicate; update CMDB/runbook; review failed/emergency/high-risk change and close.

**Controls:** no implementer self-approval for high-risk changes where separation feasible; emergency route is not a shortcut for routine work; retrospective review deadline must be defined by policy. **KPIs:** change success, emergency change rate, failed change incidents, unauthorized changes. **Records:** change request, approvals, test/rollback evidence, post-implementation review.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-012 — Change Request; test, rollback, approval and post-implementation review evidence.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
A planned production modification, release, configuration change, maintenance requiring change control or urgent action to restore/protect service is proposed.

## Exit gate
Change closes only after implementation or rollback result is validated, customer communication is complete, CMDB/runbook is updated, incidents are linked, and required post-implementation review and emergency retrospective approval are recorded.


## Inputs and prerequisites
Change request and business justification; affected services/CIs; risk/security/privacy/dependency assessment; implementation and test plan; rollback trigger/steps; customer/CAB approvals; maintenance window; communication and supplier availability.


## Escalation and exception handling
Escalate failed implementation, rollback trigger, unplanned outage, security/privacy impact, conflicting freeze window, missing customer approval, high residual risk or supplier dependency to Change Manager, Incident Manager, Security and customer authority as applicable. Emergency classification is restricted to urgent protection/restoration and requires retrospective review.


## Process Flowchart

```mermaid
flowchart TD
 A[Change request] --> B[Classify and<br/>assess risk]
 B --> C[Plan test,<br/>backup and<br/>rollback]
 C --> D[Obtain<br/>technical and<br/>customer<br/>approvals]
 D --> E{Approved and<br/>window valid?}
 E -- No --> F[Rework /<br/>reschedule]
 F --> C
 E -- Yes --> G[Implement and<br/>test]
 G --> H{Successful?}
 H -- No --> I[Rollback /<br/>incident]
 H -- Yes --> J[Update CMDB and<br/>close]
 I --> K[Post-implementation<br/>review]
 J --> K
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-012 — Change Request
Change ID / type: Standard / Normal / Emergency  
Requester / implementer / approver:  
Purpose / business justification:  
Affected service / CI / customer impact:  
Risk / security / privacy / dependency assessment:  
Implementation plan / prerequisites:  
Test and acceptance criteria:  
Backup / rollback steps / trigger:  
Window / communication / supplier support:  
Customer / CAB approvals:  
Implementation evidence / result:  
Post-implementation review / CMDB update:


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
