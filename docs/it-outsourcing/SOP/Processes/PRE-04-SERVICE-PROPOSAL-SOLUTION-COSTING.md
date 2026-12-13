# PRE-04 — Service Proposal, Solution & Costing

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-PRE-04-SOP-001 |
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


**Document ID:** MSTAR-ITOS-PRE-04-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### Purpose and trigger
Produce a deliverable, supportable service and transparent commercial model after scope and assessment are sufficiently mature.

### RACI
| Activity | Account Manager | Service Manager | Technical Lead | Finance | Security/Legal |
|---|---|---|---|---|---|
| Solution design | C | A | R | I | C |
| Capacity and staffing | C | A/R | C | C | I |
| Cost and margin | R | C | C | A | I |
| Proposal approval | R | C | C | C | C |
| Customer submission | A/R | C | I | I | I |

### Inputs
Approved scope; assessment; volumes; coverage; supplier quotes; staffing rates; platform/license requirements; transition estimate; risk and assumptions.

### Workflow and work instructions
1. Confirm source baselines and unresolved conditions; stop if material scope/volume assumptions are missing.
2. Design service model: service desk, L1-L3, onsite/field support, infrastructure/cloud/application towers, supplier interface and escalation.
3. Define coverage, shift patterns, language, location, dispatch, holiday/after-hours and continuity.
4. Model demand by ticket type, complexity, handle time, concurrency, peaks, project/change and non-ticket workload.
5. Calculate staffing, skills, supervision, primary/backup coverage, leave, training, attrition and capacity buffer.
6. Define tooling, monitoring, ITSM, remote support, security, vault/PAM, endpoint agents, licenses and reporting.
7. Estimate one-time transition, discovery, migration, documentation, training and parallel-run cost separately from recurring operations.
8. Include supplier charges, travel, taxes, hardware/software, inflation/indexation, overage, change/project rates and exit assistance.
9. Define assumptions, exclusions, dependencies, customer responsibilities, service credits/remedies only as approved, and commercial change process.
10. Validate technical feasibility, security, staffing, gross margin and risk; document scenario sensitivity for uncertain demand.
11. Obtain delegated approval from Service Director/Finance/Legal as required; issue controlled proposal version.
12. Track clarifications and deviations; update cost/scope baseline after approved changes.

### Controls and evidence
No SLA commitment without capacity and calendar validation. No price commitment outside delegation. Do not conceal transition costs or supplier dependencies. Evidence: solution design, capacity model, costing workbook, risk review, approval record and proposal version.

### KPIs and records
Forecast vs actual effort; gross margin variance; transition estimate variance; scope assumptions changed after award. Records: solution pack, resource plan, costing and approval.

---

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-021 — Service Solution & Costing Approval; approved proposal and cost model.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
An approved scope and assessment are available and the customer requests a solution, proposal, renewal price or material scope variation.

## Exit gate
Proposal may be issued only after technical feasibility, capacity, workforce coverage, cost, margin, risk and delegated commercial approvals are complete; all assumptions, exclusions and validity dates are explicit.


## Process Flowchart

```mermaid
flowchart TD
 A[Approved scope<br/>and assessment] --> B[Design service<br/>and support<br/>model]
 B --> C[Forecast demand<br/>and staffing]
 C --> D[Cost<br/>transition,<br/>tools and<br/>operations]
 D --> E[Validate<br/>margin,<br/>capacity and<br/>risk]
 E --> F{Delegated<br/>approval?}
 F -- No --> B
 F -- Yes --> G[Issue<br/>controlled<br/>proposal]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


The following form templates are embedded here so the operator can complete the required record without navigating to a separate file. The central FRM library remains the master template register. Create a controlled record for each transaction and retain it in the designated system of record.

## FRM-021 — Service Solution & Costing Approval
Opportunity / customer / service towers / scope version:  
Demand and volume assumptions by interval:  
Coverage hours / shift model / language / onsite requirement:  
Role and skill mix / primary and backup coverage:  
Transition effort / recurring effort / exit effort:  
Labor / overtime / recruitment / training / tooling / license / supplier / travel / overhead costs:  
One-time vs recurring cost:  
Pricing unit / quantity / rate / currency / included volume / overage:  
Gross margin / sensitivity / scenario:  
Capacity and technical feasibility:  
Risks / assumptions / exclusions:  
Approval authority / decision / conditions / validity date:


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
