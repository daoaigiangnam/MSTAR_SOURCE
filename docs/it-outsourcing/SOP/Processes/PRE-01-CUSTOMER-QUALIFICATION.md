# PRE-01 — Customer Qualification

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-PRE-01-SOP-001 |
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


**Document ID:** MSTAR-ITOS-PRE-01-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### Purpose, scope and trigger
Determine whether an opportunity is strategically, technically, operationally, legally and commercially suitable before committing proposal resources. Trigger: new lead, RFP/RFQ, renewal, scope expansion or material change in customer demand.

### RACI
| Activity | Account Manager | Service Manager | Technical Lead | Security/Legal/Finance | Customer |
|---|---|---|---|---|---|
| Register and qualify lead | A/R | C | I | I | C |
| Validate service capability | C | A | R | C | C |
| Review risk/compliance | R | A | C | R | C |
| Proceed/decline decision | R | C | C | C | I |

### Inputs and prerequisites
Opportunity/RFP; customer profile; business outcomes; known scope/sites/users/volumes; requested coverage; technology landscape; procurement timeline; preliminary budget; known legal/security constraints.

### Workflow
```mermaid
flowchart TD
 A[Lead / RFP /<br/>Renewal] --> B[Register<br/>opportunity and<br/>owner]
 B --> C[Discovery and<br/>stakeholder map]
 C --> D[Capability,<br/>capacity and<br/>risk review]
 D --> E{Feasible and<br/>commercially<br/>viable?}
 E -- No --> F[Decline or<br/>document<br/>conditions]
 E -- Yes --> G[Approve pursuit<br/>and discovery]
 F --> H[Record decision<br/>and notify]
 G --> H
```

### Work instructions
1. Create unique opportunity ID; record source, date, customer, deadline and accountable Account Manager.
2. Identify decision maker, service owner, technical owner, procurement, finance, legal and security contacts; mark unverified contacts.
3. Capture outcomes, service towers, sites, users/endpoints, hours, languages, onsite needs, critical periods, ticket volumes and expected growth.
4. Ask for known technology, incumbent providers, suppliers, integrations, data sensitivity, regulatory obligations and transition deadline.
5. Service Manager validates operating model, staffing, skills, shift/backup coverage, geographic reach, tools and continuity.
6. Technical Lead reviews technology fit, unsupported platforms, supplier dependencies and material unknowns.
7. Security/Legal/Finance review material data, access, liability, privacy, contract and commercial concerns.
8. Score strategic fit, capability, capacity, delivery risk, dependency and commercial viability using the organization's approved scoring model.
9. Decide Proceed / Proceed with Conditions / Decline. Conditions require named owner, due date and approval.
10. Record rationale and notify stakeholders; no proposal or SLA promise beyond approved authority.

### Controls and evidence
Required: opportunity record, discovery notes, stakeholder map, capacity/capability assessment, risk log, decision and approver. Do not collect production credentials during qualification. Do not promise coverage or response targets before capacity and contract review.

### SLA/OLA, escalation and closure
Internal pursuit turnaround is set by sales governance, not this SOP. Escalate deadline pressure, capability gaps, material legal/security concern or unapproved commitment to Service Director. Close when decision and rationale are recorded.

### KPIs and records
Qualification cycle time; proceed/decline rate; opportunities accepted with unresolved conditions; commitments later found infeasible. Records: FRM-001, opportunity register, risk register.

---

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-001 — Customer Qualification; opportunity register; decision approval record.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.
## Exit gate
Qualification closes when the Proceed / Conditional / Decline decision, rationale, approver, unresolved conditions, owners and due dates are recorded and communicated.


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


The following form templates are embedded here so the operator can complete the required record without navigating to a separate file. The central FRM library remains the master template register. Create a controlled record for each transaction and retain it in the designated system of record.

## FRM-001 — Customer Qualification
Opportunity ID:  
Customer / industry / sites:  
Business outcomes:  
Decision maker / service owner / technical / procurement / legal contacts:  
Requested service towers and coverage:  
Users / endpoints / volumes / peak periods:  
Technology / supplier dependencies:  
Security / privacy / compliance constraints:  
Capability assessment:  
Capacity and continuity assessment:  
Commercial fit / estimated value:  
Key risks and unknowns:  
Decision: Proceed / Conditional / Decline  
Conditions / owners / due dates:  
Approver / date:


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
