# OPS-02 — Incident Management

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-OPS-02-SOP-001 |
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


**Document ID:** MSTAR-ITOS-OPS-02-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** restore service and minimize business impact after unplanned interruption/degradation. **RACI:** Incident Manager A; resolver Technical Lead R; Service Desk R; Service Manager C; customer owner C/A for business decisions; Security Owner A/R for security incident.

**Flow:** `Detect/log → impact/urgency → prioritize → assign → diagnose/contain → restore → validate → communicate → review`.

**Procedure:**
1. Log incident and link affected service/CI; record detection time and impact.
2. Assess impact, urgency, users/sites, business criticality, security/privacy/safety indicators and workaround.
3. Assign priority using customer matrix; never derive priority solely from requester seniority.
4. For P1/Major Incident appoint Incident Commander, technical lead, communications lead and scribe; open incident bridge/channel.
5. Protect life/safety, data integrity and security; invoke security response if compromise suspected.
6. Stabilize service with approved workaround/containment; record every action and decision.
7. Escalate to L2/L3, vendor, customer authority or management as required; communicate at contract cadence.
8. Restore service; validate with monitoring and customer/service owner; distinguish restored from permanently resolved.
9. Record timeline, impact, affected CIs, actions, supplier involvement, cause confidence, workaround and residual risk.
10. Link Problem for major, recurring or unknown-cause incident; create corrective Change where required.
11. Conduct post-incident review for major/security/failed recovery events; track actions to closure.

**Controls:** preserve evidence for suspected security events; do not run destructive tests; only authorized person declares disaster/recovery invocation. **KPIs:** time to acknowledge, restore, customer updates, major incident recurrence, post-incident action closure. **Records:** incident timeline, comms, bridge notes, RCA link, customer validation.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-013 — Major Incident Report for major incidents; ITSM incident timeline and customer communications.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Inputs and prerequisites
Incident/event report; affected service and CI map; customer impact/urgency; priority matrix; SLA clock rules; known errors/runbooks; escalation contacts; monitoring/log evidence; security/privacy indicators; customer communications requirements.

## Exit gate
Incident closes only when service restoration or disposition is validated, impact and timeline are recorded, customer is informed, residual risk is owned, related Problem/Change/Security records are linked and required post-incident review is assigned.


## Process Flowchart

```mermaid
flowchart TD
 A[Incident<br/>detected] --> B[Assess impact<br/>and priority]
 B --> C{Major /<br/>security<br/>incident?}
 C -- Yes --> D[Incident<br/>command and<br/>escalation]
 C -- No --> E[Assign resolver]
 D --> F[Contain and<br/>restore]
 E --> F
 F --> G[Validate<br/>service and<br/>notify]
 G --> H[Review /<br/>problem /<br/>corrective<br/>actions]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-013 — Major Incident Report
Incident ID / severity / commander:  
Start / detection / acknowledgement / restore timestamps:  
Affected service / users / sites / business impact:  
Security/privacy/safety assessment:  
Timeline of events and decisions:  
Technical workstreams / supplier involvement:  
Customer updates / cadence / recipients:  
Containment / workaround / restoration:  
Customer validation:  
Cause confidence / known unknowns:  
Corrective actions / owners / due dates:  
Post-incident review approval:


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
