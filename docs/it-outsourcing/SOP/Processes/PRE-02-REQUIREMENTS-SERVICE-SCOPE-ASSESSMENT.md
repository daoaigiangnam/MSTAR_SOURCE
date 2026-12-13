# PRE-02 — Requirements & Service Scope Assessment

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
 A[Approved opportunity] --> B[Discovery workshops]
 B --> C[Decompose service and requirements]
 C --> D[Classify in / out / conditional / project]
 D --> E[Define volumes, hours, SLA and responsibilities]
 E --> F[Feasibility and gap review]
 F --> G{Customer and internal approval?}
 G -- No --> H[Resolve assumptions and redlines]
 H --> E
 G -- Yes --> I[Baseline and version scope]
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
