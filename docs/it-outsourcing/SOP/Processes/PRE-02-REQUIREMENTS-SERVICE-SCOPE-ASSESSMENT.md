# PRE-02 — Requirements & Service Scope Assessment

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-PRE-02-SOP-001 |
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


**Document ID:** MSTAR-ITOS-PRE-02-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### Purpose, scope and trigger
Create an unambiguous, measurable service baseline. Trigger: qualified opportunity, renewal, service expansion or scope dispute.

### RACI
| Activity | Account Manager | Service Manager | Technical Lead | Security/Legal | Customer Service Owner |
|---|---|---|---|---|---|
| Facilitate discovery | R | A | R | C | C |
| Define operational scope | C | A/R | C | C | C |
| Validate technical boundaries | I | A | R | C | C |
| Approve baseline | R | R | C | C | A* |

*A is the authorized customer signatory under contract/delegation; internal owner must also approve feasibility.

### Inputs
Qualification record; customer objectives; asset/service information; volume estimates; locations; support hours; contract/RFP requirements; security/privacy obligations; supplier responsibilities.

### Workflow
```mermaid
flowchart TD
 A[Approved<br/>opportunity] --> B[Discovery<br/>workshops]
 B --> C[Decompose<br/>service and<br/>requirements]
 C --> D[Classify in /<br/>out /<br/>conditional /<br/>project]
 D --> E[Define volumes,<br/>hours, SLA and<br/>responsibilities]
 E --> F[Feasibility and<br/>gap review]
 F --> G{Customer and<br/>internal<br/>approval?}
 G -- No --> H[Resolve<br/>assumptions and<br/>redlines]
 H --> E
 G -- Yes --> I[Baseline and<br/>version scope]
```

### Work instructions
1. Schedule discovery with business, technical, security, procurement and service stakeholders.
2. Capture business outcome, service tower, supported users/sites/devices/systems, criticality, operating hours, languages and support channels.
3. Quantify demand: users, endpoints, locations, monthly ticket volume, peak periods, onsite dispatch, after-hours and project/change demand.
4. For each requirement assign unique ID, description, priority, acceptance criteria, service owner and evidence source.
5. Classify each item: In Scope, Out of Scope, Conditional, Project/Change, Customer Responsibility or Third Party.
6. Define service boundaries and units: per user/device/site/application, ticket limits, dispatch radius, included hours and overage rules.
7. Define service hours/calendar/time zone; priority model; response/update/restoration/resolution measures; pause/exclusion rules and reporting.
8. Build responsibility matrix covering customer, provider and supplier duties, including approvals, licenses, backups, security and vendor support.
9. Record assumptions, dependencies, constraints, transition prerequisites, exclusions and unresolved questions.
10. Technical Lead and Service Manager validate feasibility, staffing and tooling. Account Manager validates commercial consistency.
11. Walk through each requirement with customer; resolve ambiguity; version the baseline and obtain internal plus authorized customer approval.

### Controls and evidence
No vague “all IT support” scope. Every included service has boundary, unit, hours, volume/limit, responsibility and acceptance criteria. Keep contractual SLA separate from internal OLA. Evidence: FRM-002/004, signed scope matrix, meeting minutes, assumption/exclusion log.

### SLA/OLA and escalation
Assessment due date is project-specific. Escalate unbounded scope, missing volumes, unsupported systems, unclear customer duties or unachievable targets before proposal. Closure: approved, versioned scope baseline.

### KPIs and records
Requirements traceability (% requirements with owner and acceptance); unresolved assumptions at approval; post-contract scope disputes. Records: requirements register, scope matrix, responsibility matrix, SLA definition sheet.

---

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-002 — Requirements & Scope Register; signed scope baseline.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Inputs and prerequisites
Approved opportunity; stakeholder map; business outcomes; user/site/asset/service volumes; hours and coverage; technology and integration context; customer responsibilities; service acceptance needs; known exclusions and dependencies.

## Exit gate
Scope assessment closes when each requirement is classified, service boundaries and exclusions are documented, assumptions/dependencies are owned, feasibility gaps are recorded and the versioned scope is approved by authorized internal and customer roles.


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


The following form templates are embedded here so the operator can complete the required record without navigating to a separate file. The central FRM library remains the master template register. Create a controlled record for each transaction and retain it in the designated system of record.

## FRM-002 — Requirements & Scope Register
Requirement ID:  
Business outcome / description:  
Service tower / system / site:  
Quantity / volume / criticality:  
Coverage / service hours:  
Acceptance criteria / evidence:  
Classification: In Scope / Out of Scope / Conditional / Project / Customer / Third Party  
Provider owner / customer owner:  
Assumptions / dependencies / exclusions:  
Approval / version:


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
