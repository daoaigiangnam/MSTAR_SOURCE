# OPS-01 — Service Desk & Ticket Management

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-OPS-01-SOP-001 |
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


**Document ID:** MSTAR-ITOS-OPS-01-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** create one traceable record for every support interaction, event or request. **RACI:** Service Desk Lead A; Service Desk Analyst R; resolver group R; Service Manager C; requester/customer I/C.

**Inputs:** approved channels, customer identity/authority matrix, service catalog, priority matrix, CI/service catalog, SLA calendar and knowledge base.

**Flow:** `Receive → identify/authorize → classify → prioritize → assign → acknowledge → work/escalate → validate → close`.

**Procedure:**
1. Receive through approved channel; create ticket immediately and capture source/time.
2. Verify customer, requester identity, authorization and affected user/site.
3. Classify Incident, Service Request, Problem, Change, Access, Security Event or Task; do not misclassify work to bypass approval.
4. Link customer, service, CI, location, category, impact, urgency, priority and parent/related record.
5. Set owner/queue; acknowledge according to signed SLA; record next update due.
6. Record symptoms, error, business impact, start time, scope, recent changes and safe diagnostic evidence.
7. Apply approved knowledge/runbook; record actions and results as work notes.
8. Monitor SLA and aging; escalate before breach, on impact increase or when authority/skill is exceeded.
9. For pending status, record reason, dependency owner, customer notification and next follow-up. Pause SLA only under signed rules.
10. Record resolution, workaround, validation, affected CI, time spent and evidence; communicate outcome.
11. Obtain customer confirmation or apply only the documented auto-close rule; retain reopen path.
12. Link repeat incidents to Problem and production work to approved Change.

**Controls/evidence:** no ticket closure without resolution and evidence; no credentials in tickets; all work traceable. **KPIs:** ticket completeness, first response compliance, backlog aging, reassignment, reopen rate. **Records:** ITSM ticket, communication, work log, linked CI/change/problem.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-010 — Daily Operations & Shift Handover; authoritative ITSM ticket and communication records.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Inputs and prerequisites
Approved support channels; customer/requester identity and authority matrix; service catalog; priority matrix; service/CI register; SLA calendar and clock rules; resolver groups; knowledge base; escalation contacts.

## Exit gate
Ticket work closes only when classification, owner, action history, resolution/fulfillment, validation, customer communication and required evidence are complete; unresolved work remains open or is transferred with explicit ownership.


## Process Flowchart

```mermaid
flowchart TD
 A[Contact / alert] --> B[Log and verify<br/>requester]
 B --> C[Classify,<br/>prioritize and<br/>link CI]
 C --> D[Assign owner<br/>and acknowledge]
 D --> E[Resolve or<br/>escalate]
 E --> F[Validate and<br/>communicate]
 F --> G[Close with<br/>evidence]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-010 — Daily Operations & Shift Handover
Date / shift / outgoing / incoming lead:  
Staffing and coverage:  
P1/P2 incidents / impact / owner / next update:  
SLA-at-risk / aged / unassigned tickets:  
Monitoring alerts / backup exceptions:  
Changes / maintenance / current status:  
Pending approvals / supplier dependencies:  
Customer communications:  
Next actions / owner / due time:  
Incoming shift acknowledgement:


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
