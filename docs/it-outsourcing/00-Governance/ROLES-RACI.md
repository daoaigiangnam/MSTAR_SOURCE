# Roles, Accountability & RACI

**Document ID:** MSTAR-ITOS-GOV-002 | **Version:** 1.0.0

## 1. Role definitions

| Role | Accountability |
|---|---|
| Management / Service Director | Policy, risk appetite, budget, resource and material exception approval |
| Account Manager | Customer relationship, opportunity, contract, commercial change and renewal |
| Service Manager / IT Lead | End-to-end service ownership, resourcing, SLA, escalations, quality and reporting |
| Process Owner | Process design, controls, documentation, metrics and continual review |
| Service Desk Lead | Intake, triage, queue, ticket quality and request fulfilment |
| Incident Manager | Major incident coordination, communications and incident review |
| Change Manager / CAB | Change governance, risk review, schedule and authorization |
| Technical Lead | Technical standards, architecture, engineering quality and technical approval |
| Engineer / Onsite Engineer | Execute authorized tasks, update records, test and provide evidence |
| Security / Privacy Owner | Security controls, access governance, security incident and privacy advice |
| Configuration / Knowledge Owner | CMDB, asset records, configuration relationships and knowledge quality |
| Customer Service Owner | Customer priorities, approvals, access sponsorship and service acceptance |
| Supplier / Third Party | Contracted service delivery and agreed escalation/support obligations |

Small teams may combine roles. For critical or high-risk activities, the person implementing a change should not be the sole approver. Where separation is impossible, require documented independent post-review.

## 2. RACI definitions

- **R – Responsible:** performs the work.
- **A – Accountable:** one role ultimately owns the outcome and approval.
- **C – Consulted:** provides input before decision.
- **I – Informed:** receives status or outcome.

Each activity must have exactly one A. Multiple R roles are permitted. A customer approval is not replaced by internal approval.

## 3. High-level RACI

| Activity | Mgmt | Account | Service Mgr | Tech Lead | Engineer | Security | Customer |
|---|---|---|---|---|---|---|---|
| Qualify opportunity | I | A/R | C | C | I | I | C |
| Approve service scope | I | R | A | C | I | C | C/A* |
| Technical assessment | I | C | A | R | R | C | C |
| Approve proposal/cost | A | R | C | C | I | I | I |
| Execute contract | A | R | C | I | I | C | A* |
| Operations handover | I | R | A | C | C | C | I |
| Discover customer environment | I | I | A | R | R | C | C |
| Grant customer access | I | I | C | R | I | A/R | A* |
| Authorize Go-live | I | C | A/R | C | C | C | A* |
| Triage ticket | I | I | A | C | R | C | I |
| Coordinate major incident | I | I | A/R | R | R | C | I/C |
| Approve customer-impacting change | I | I | A | C | R | C | A* |
| Implement approved change | I | I | A | R | R | C | I |
| Validate backup/restore | I | I | A | R | R | C | I/C |
| Monthly service report | I | C | A/R | C | C | C | I |
| Accept risk exception | A | I | R | C | I | C | A* |
| Plan service exit | I | R | A | C | C | C | C |
| Revoke MSP access | I | I | A | R | R | R | C |
| Sign service closure | I | R | A | C | I | C | A* |

`A*` indicates authority depends on the contract, delegation of authority and customer approval matrix. The organization must identify the actual authorized signatory; never infer authority from job title alone.

## 4. Customer authorization matrix

Maintain a customer-specific authorization matrix containing:
- named customer service owner and delegates;
- approved requesters and approvers;
- systems and actions each approver can authorize;
- emergency contacts and out-of-hours route;
- change freeze windows and maintenance windows;
- approved communication channels;
- confirmation and evidence requirements.

Validate the matrix at onboarding, on personnel changes and at least during each service review.


## 5. Specialist role aliases used in SOPs

The following are functional assignments, not necessarily separate headcount. A person may hold more than one assignment, subject to segregation-of-duties controls.

| SOP role label | Base role / likely level | Accountability boundary |
|---|---|---|
| Problem Manager | Process Owner / Service Manager (L5) | Owns problem workflow, RCA quality and action closure |
| Monitoring Lead | Technical Lead / Team Lead (L3-L4) | Owns monitoring coverage, event quality and alert routing |
| Backup/DR Owner | Technical Lead / Specialist (L3-L4) | Owns backup design, restore evidence and DR runbook |
| Configuration Manager | Configuration / Knowledge Owner (L3-L4) | Owns CMDB quality, CI relationships and baseline |
| Knowledge Manager | Configuration / Knowledge Owner (L3-L4) | Owns knowledge lifecycle, review and publication |
| Transition Lead | Service Manager / Team Lead (L4-L5) | Coordinates transition plan, readiness and handover |
| Exit Manager | Service Manager / Account Manager (L5) | Coordinates exit obligations, handover and closure |
| ITSM/Data Owner | ITSM Platform Owner / Reporting Owner (L3-L5) | Owns workflow configuration, source data and metric lineage |
| Quality / Risk Owner | Process Owner / Risk function (L4-L5) | Owns assurance plan, finding severity and CAPA oversight |
| Supplier Owner | Account / Service Manager (L4-L5) | Owns supplier obligation, performance and escalation |
| Workforce Owner | Team Lead / Service Manager / HR partner | Owns competency, roster, coverage and training evidence |
| DR Incident Commander | Designated Service Director / Incident Manager | Coordinates recovery under approved invocation authority |

## 6. Role assignment and approval rules
- The Master Process Register identifies a **role owner**, not a named employee. Management must assign a primary and deputy for each role.
- One person may perform several roles in a small team, but high-risk approval must receive independent review.
- Process owner accountability cannot be delegated informally; any temporary delegation must have scope, dates and evidence.
- Role level L1-L6 does not automatically confer financial, customer, security or change approval authority.
- The [Delegation of Authority & Approval Matrix](DELEGATION-OF-AUTHORITY-MATRIX.md) defines minimum approval gates. Customer-specific authorization and signed contract terms remain controlling.
