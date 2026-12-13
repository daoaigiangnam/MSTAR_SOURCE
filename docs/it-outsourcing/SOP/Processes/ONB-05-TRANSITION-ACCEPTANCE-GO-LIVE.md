# ONB-05 — Transition Acceptance & Go-live

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-ONB-05-SOP-001 |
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


**Document ID:** MSTAR-ITOS-ONB-05-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** authorize start of steady-state service only when operational readiness is evidenced.

**RACI:** Service Manager A/R for readiness recommendation; Service Director A for internal exception; customer service owner A for customer acceptance; Technical Lead, Security, Service Desk Lead R/C.

**Inputs:** signed scope/contract, handover, CMDB, access register, runbooks, risk register, SLA configuration, monitoring, staffing plan, supplier contacts.

**Flow:**
```mermaid
flowchart TD
 A[Transition plan] --> B[Collect<br/>readiness<br/>evidence]
 B --> C[Operational and<br/>security tests]
 C --> D{Critical<br/>blockers?}
 D -- Yes --> E[Remediate /<br/>defer Go-live]
 E --> B
 D -- No --> F[Internal<br/>readiness<br/>approval]
 F --> G[Customer<br/>acceptance]
 G --> H{Both approved?}
 H -- No --> E
 H -- Yes --> I[Activate<br/>service and<br/>hypercare]
 I --> J[Hypercare exit<br/>review]
```

**Procedure:**
1. Build transition plan with milestones, owners, dependencies, communications and rollback/deferral plan.
2. Verify contract/scope/SLA effective or explicit authorization; service hours/calendar and authority matrix published.
3. Test ticket intake, routing, priority, SLA clock, escalation, customer notification and report extraction.
4. Verify critical CI and dependencies; validate secure access, MFA, vault, logs and revocation route.
5. Test monitoring alert delivery and ownership; verify backup responsibilities, recent job status and restore evidence where contracted.
6. Confirm runbooks, supplier escalation, primary/backup staffing, shift handover and customer contact channels.
7. Review risk/gap register. Critical security, privacy, safety, access, recovery or coverage gaps block Go-live unless authorized exception with compensating control is approved.
8. Obtain internal sign-off and explicit customer acceptance by authorized person.
9. Publish activation date, support channel, escalation and hypercare schedule.
10. Run hypercare; review ticket quality, alert noise, access issues, unresolved risks and staffing. Exit hypercare only with documented acceptance.

**Evidence:** FRM-005/009, test records, approvals, risk exceptions, activation notice, hypercare report. KPI: readiness pass rate, post-Go-live critical defects, transition action aging.

## ONBOARDING EXIT GATE
No steady-state ownership transfer without: accepted handover; customer authorization; minimum CI/dependency baseline; working secure access; service desk/SLA/monitoring tests; runbooks and supplier routes; staffed coverage; risk acceptance; internal and customer Go-live approval.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-009 — Go-live Readiness; FRM-005 — Customer Handover; test evidence and approval record.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-005 — Sales-to-Operations Handover
Contract / proposal version:  
Scope / SLA / service catalog:  
Commitments / exclusions / assumptions:  
Transition milestones / deliverables:  
Customer contacts / authority / escalation:  
Sites / systems / suppliers / dependencies:  
Staffing / coverage / capacity:  
Known risks / remediation promises:  
Open questions / owner / due:  
Handover meeting date / attendees:  
Service Manager decision: Accept / Reject / Conditional  
Acceptance evidence / approver:

---

## FRM-009 — Go-live Readiness
Readiness item / requirement:  
Evidence reference:  
Owner / reviewer:  
Status: Pass / Fail / Conditional / N/A  
Blocker? / risk / impact:  
Remediation / owner / due date:  
Exception approver / expiry / compensating control:  
Internal readiness decision:  
Customer acceptance / authorized signatory:  
Activation date / hypercare exit decision:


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
