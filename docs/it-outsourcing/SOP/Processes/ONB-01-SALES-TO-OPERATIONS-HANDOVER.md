# ONB-01 — Sales-to-Operations Handover

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-ONB-01-SOP-001 |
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


**Document ID:** MSTAR-ITOS-ONB-01-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** transfer complete and accurate commitments from Sales to Delivery after contract signature or approved transition authorization.

**RACI:** Account Manager A/R for completeness; Service Manager A for operational acceptance; Technical Lead R for technical review; Security/Finance/Legal C; customer service owner C/I.

**Inputs:** signed contract and schedules, approved proposal, scope/SLA, solution/capacity model, assessment, pricing boundaries, assumptions/exclusions, risk register, stakeholder and supplier list.

**Flow:** `Award/authorization → assemble pack → handover meeting → gap review → accept/reject → create service record`.

**Procedure:**
1. Account Manager opens handover record and links authoritative signed documents.
2. Transfer every customer promise, SLA, coverage, volume, exclusion, assumption, remediation commitment, transition milestone, chargeable boundary and exit obligation.
3. Review current-state findings, known risks, unsupported assets, dependencies, supplier contracts and customer actions.
4. Confirm customer service owner, authorized requesters/approvers, emergency contacts, escalation, communication channels and time zone.
5. Confirm staffing, skills, backup coverage, shift, onsite dispatch and supplier escalation.
6. Service Manager checks that SLA is measurable and deliverable; Technical Lead checks technical assumptions; Security checks access/data obligations.
7. Record gaps as blocker, conditional acceptance or accepted risk with approver, owner and due date.
8. Service Manager signs acceptance or returns handover with explicit missing items; Account Manager resolves and resubmits.
9. Create customer/service IDs and schedule transition kickoff.

**Controls/evidence:** no reliance on sales presentation alone; signed agreement is authoritative. Evidence: handover checklist, meeting minutes, contract links, risk/action list, acceptance record. KPI: handover completeness, gaps found after acceptance, time from award to accepted handover.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-005 — Customer Handover; contract obligation register; transition action log.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
Contract/SOW award, signed scope, approved transition authorization or material service change requiring Operations ownership.

## Exit gate
Operations accepts handover only when contract commitments, scope, SLA, assumptions, exclusions, customer contacts, authority, capacity, risks, transition milestones and open actions are documented and acknowledged by the receiving Service Manager.


## Process Flowchart

```mermaid
flowchart TD
 A[Contract award<br/>/ transition<br/>authorization] --> B[Assemble<br/>commitments and<br/>evidence]
 B --> C[Handover<br/>meeting]
 C --> D[Review gaps,<br/>risks and<br/>capacity]
 D --> E{Operations<br/>accepts?}
 E -- No --> F[Resolve gaps<br/>and resubmit]
 F --> C
 E -- Yes --> G[Create customer<br/>service record]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


The following form templates are embedded here so the operator can complete the required record without navigating to a separate file. The central FRM library remains the master template register. Create a controlled record for each transaction and retain it in the designated system of record.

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
