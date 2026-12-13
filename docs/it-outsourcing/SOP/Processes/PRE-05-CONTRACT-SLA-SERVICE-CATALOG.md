# PRE-05 — Contract, SLA & Service Catalog

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-PRE-05-SOP-001 |
| Version | 1.1.0 |
| Status | DRAFT — NOT EFFECTIVE |
| Document owner | IT Service Management |
| Process owner | As assigned in the approved Process RACI / customer service pack |
| Prepared by | IT Service Management |
| Reviewer | Pending formal assignment |
| Approver | Pending delegated approval |
| Effective date | Pending approval |
| Next review date | Before effective date, then at least annually or after material change |
| Classification | Internal — apply customer classification where stricter |
| Controlled master | MSTAR_SOURCE repository, approved branch/release |
| Distribution | Authorized service personnel and designated customer stakeholders |

> This document is a controlled draft. It must not be used as an effective production instruction until ownership, review, approval, customer-specific scope/authority/SLA, training and effective date are completed.


**Document ID:** MSTAR-ITOS-PRE-05-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### Purpose and trigger
Convert approved solution into enforceable obligations and operationally configured service. Trigger: preferred bidder, contract negotiation, renewal or material variation.

### RACI
| Activity | Account Manager | Service Manager | Legal/Finance | Security | Customer Authorized Signatory |
|---|---|---|---|---|---|
| Coordinate contract | A/R | C | R | C | C |
| Validate operational SLA | C | A/R | C | C | C |
| Review privacy/security terms | C | C | C | A/R | C |
| Execute agreement | R | I | C | I | A* |
| Configure service catalog | C | A | I | C | C |

### Inputs
Approved proposal, scope, solution, price, risk register, customer procurement terms, security/privacy requirements, supplier terms and authority matrix.

### Workflow and work instructions
1. Assemble scope, service description, assumptions, exclusions, volumes, service hours, price and transition/exit obligations.
2. Review legal entity, term, renewal, termination notice, liability, indemnity, insurance, confidentiality, IP, data ownership, privacy, subcontracting and dispute terms with qualified reviewers.
3. Define SLA metrics individually: response, update, restoration, resolution, availability, service request fulfilment and reporting.
4. For each SLA define priority, clock start/stop, calendar/time zone, pause conditions, exclusions, measurement source, sample population and remedy/credit if applicable.
5. Validate target achievability against staffing, suppliers, tooling, customer duties and dependency assumptions.
6. Define security schedules: access, MFA, privileged access, logging, incident notification, data location/transfer, retention/deletion and audit rights.
7. Define customer approval matrix, change authority, maintenance windows, emergency contact and communication cadence.
8. Define service catalog entries, standard request authorization, included volumes, limits, exclusions, chargeable work and change/project route.
9. Resolve redlines and record approved deviations. Do not allow proposal and contract contradictions.
10. Obtain authorized signatures; register contract version, effective/expiry/notice dates, obligations and owner.
11. Configure service record, SLA clocks, queues, catalog, reporting and renewal reminders; test against examples.
12. Brief delivery team and customer; store signed contract in restricted repository.

### Controls and evidence
Signed agreement and schedules are authoritative. No verbal change to scope/SLA. Legal/privacy clauses require qualified review. Evidence: executed contract, SLA schedule, service catalog, authority matrix, approval and configuration test.

### SLA/OLA and escalation
Contractual SLA is exactly the signed target and clock rule. Configuration mismatch must be escalated before activation. Closure: contract effective, obligations registered, service catalog/SLA configuration tested and operational owner accepts handover.

### KPIs and records
Contract completeness; SLA configuration defects; renewals/notice dates missed; scope disputes. Records: contract register, obligation calendar, SLA definition sheet, catalog and FRM-004.

## PRE-SERVICE EXIT GATE
Do not hand over to Operations until there is: approved scope; signed/effective contract or explicit transition authorization; validated SLA and calendar; service solution and capacity; customer authority/contact matrix; security/privacy obligations; transition assumptions and risks; and named Account/Service owners. Any exception requires documented authority, risk, expiry and compensating control.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-004 — Scope & SLA Matrix; FRM-022 — Contract Obligation Register; executed agreement.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Process Flowchart

```mermaid
flowchart TD
 A[Approved<br/>proposal] --> B[Legal, security<br/>and finance<br/>review]
 B --> C[Define SLA<br/>clocks,<br/>calendar and<br/>exclusions]
 C --> D[Resolve<br/>redlines and<br/>deviations]
 D --> E{Authorized<br/>signatures?}
 E -- No --> D
 E -- Yes --> F[Register<br/>contract and<br/>obligations]
 F --> G[Configure and<br/>test catalog /<br/>SLA]
 G --> H[Handover to<br/>Operations]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


The following form templates are embedded here so the operator can complete the required record without navigating to a separate file. The central FRM library remains the master template register. Create a controlled record for each transaction and retain it in the designated system of record.

## FRM-004 — Scope & SLA Matrix
Service / service unit:  
Included activities / excluded activities:  
Locations / users / assets / volume limits:  
Hours / time zone / calendar:  
Priority definitions:  
Response / update / restoration / resolution targets (copy from signed contract):  
Clock start/stop / pause / exclusions:  
Customer responsibilities / provider responsibilities / supplier responsibilities:  
Metric source / report frequency:  
Commercial change / overage route:  
Internal and customer approval:

---

## FRM-022 — Contract Obligation Register
Obligation ID / contract and clause reference:  
Obligation statement / obligation type: Scope / SLA / Security / Privacy / Commercial / Reporting / Exit:  
Provider owner / customer owner / approver:  
Trigger / due date / frequency:  
Process ID / SOP / service catalog item:  
System of record / evidence required:  
Failure consequence / escalation:  
Status / exception / risk acceptance / expiry:  
Last review / next review / change history:


## Documented Information, Records and Retention

For every execution, retain the source request, identity and scope validation, approvals, timestamped execution record, verification result, customer communication, exception/CAPA reference and closure evidence. Records must be attributable, legible, retrievable, protected against unauthorized alteration, classified and retained/disposed of under the approved records-retention schedule and customer contract. The designated system of record and record owner must be stated in the customer service pack. Do not store passwords, tokens, private keys, recovery codes or other secrets in this SOP, forms, Git, tickets, spreadsheets or chat.

## Nonconformity, Exception and Corrective Action (CAPA)

Record each deviation or control failure with a unique reference, requirement breached, facts/evidence, impact and risk, containment, root-cause analysis proportionate to severity, corrective action, accountable owner, due date, approver, effectiveness check and closure evidence. Exceptions must be risk-assessed, approved by the authorized role, time-bound, assigned compensating controls and reviewed before expiry. Critical security, privacy, safety or service-continuity events must be escalated immediately through the approved incident route.

## Competence, Communication and Operational Readiness

Personnel performing this SOP must have role-appropriate competence, access authorization and training. The Process Owner must communicate revisions, assess training impact, retain attendance/competence evidence and ensure staff use the current controlled version. No person may perform an activity solely on the basis of this document if required authorization or competence is absent.

## Review, Change Control and Approval

The Process Owner reviews this SOP at least annually and after material service, contract, technology, legal, security, audit or incident changes. Changes require version history, impact assessment, review, delegated approval, communication and training before the effective date. Obsolete copies must be withdrawn or clearly marked obsolete.

### Approval and Revision Record

| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone SOP | Pending | Pending | Pending | Superseded draft |
| 1.1.0 | 2026-12-13 | Added ISO-style document control, embedded process flowchart/forms where mapped, records, CAPA, competence and release controls | ITSM | Pending | Pending | Draft |

## Release Gate

This SOP may become effective only after: (1) named Process Owner, reviewer and approver are assigned; (2) RACI and approval authority are validated; (3) customer contract, scope, service hours and SLA/OLA are mapped; (4) applicable FRM fields and system of record are confirmed; (5) security/privacy/legal/finance reviews are completed where applicable; (6) pilot or walkthrough evidence is accepted; (7) affected personnel are trained; and (8) the approver records the effective date.
