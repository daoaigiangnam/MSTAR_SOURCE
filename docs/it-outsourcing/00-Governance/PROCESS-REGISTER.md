# Master Process Register

**Register ID:** MSTAR-ITOS-REG-001 | **Version:** 1.0.0

| ID | Process | Owner (role) | Key output / record | Gate |
|---|---|---|---|---|
| PRE-01 | Customer Qualification | Account Manager | Qualification record | Accept / reject opportunity |
| PRE-02 | Requirement & Service Scope Assessment | Service Manager | Requirements and scope matrix | Scope signed off |
| PRE-03 | IT Infrastructure Assessment | Technical Lead | Assessment and risk register | Findings reviewed |
| PRE-04 | Service Proposal, Solution & Costing | Account + Service Manager | Solution, capacity and costing approval | Margin/capacity approved |
| PRE-05 | Contract, SLA & Service Catalog Management | Account Manager | Signed contract, SLA and catalog | Contract effective |
| ONB-01 | Sales-to-Operations Handover | Service Manager | Handover pack and minutes | Operations accepts |
| ONB-02 | Infrastructure Discovery & Baseline | Technical Lead | Inventory, diagrams, baseline | Discovery reviewed |
| ONB-03 | Access, Identity & Credential Onboarding | Security/Technical Lead | Access register and vault records | Access verified |
| ONB-04 | Documentation, CMDB & Knowledge Setup | Configuration Manager | CMDB and document index | Minimum records complete |
| ONB-05 | Service Transition, Acceptance & Go-live | Service Manager | Readiness assessment and acceptance | Go-live authorized |
| OPS-01 | Service Desk & Ticket Management | Service Desk Lead | Ticket and queue records | Ticket closure criteria met |
| OPS-02 | Incident Management | Incident Manager | Incident record and communications | Service restored / incident closed |
| OPS-03 | Service Request Management | Service Desk Lead | Fulfilled request and approval | Request fulfilled |
| OPS-04 | Problem Management | Problem Manager | RCA, known error and actions | RCA/action review |
| OPS-05 | Change & Release Management | Change Manager | Approved change and validation | Change authorized and reviewed |
| OPS-06 | Monitoring & Event Management | Monitoring Lead | Event, alert and response records | Event correlated / actioned |
| OPS-07 | Preventive Maintenance | Technical Lead | Work order and maintenance report | Validation complete |
| OPS-08 | Backup, Restore & Disaster Recovery | Backup/DR Owner | Job reports and restore evidence | Recovery objective tested |
| OPS-09 | Access, Security & Endpoint Administration | Security/Technical Lead | Access/change audit record | Access authorized and reviewed |
| GOV-01 | SLA & KPI Management | Service Manager | KPI dataset and scorecard | Metrics validated |
| GOV-02 | Service Reporting & Customer Review | Service Manager | Monthly report and minutes | Review actions assigned |
| GOV-03 | Risk, Compliance & Supplier Management | Service Manager / Risk Owner | Risk and supplier registers | Risks accepted/treated |
| GOV-04 | Continual Service Improvement | Service Manager | Improvement register | Benefit and closure verified |
| EXT-01 | Contract Termination & Exit Planning | Account + Service Manager | Exit plan | Plan approved |
| EXT-02 | Service, Asset, Data & Knowledge Handover | Transition Lead | Handover inventory and acceptance | Receiver accepts |
| EXT-03 | Access Revocation, Reconciliation & Closure | Security + Service Manager | Revocation and closure certificate | Closure approved |

## Process document standard

Each process must contain:
1. purpose, scope and definitions;
2. trigger, entry criteria and prerequisites;
3. roles and RACI;
4. inputs and authoritative sources;
5. numbered workflow steps and decision gates;
6. control points, approvals and security considerations;
7. SLA / target and escalation;
8. outputs, evidence and record location;
9. exception path;
10. KPI and review cadence;
11. related SOPs and forms;
12. document owner, version and approval history.

## Process status

All process documents in this initial baseline are drafts until reviewed and approved by the designated process owner and management. Do not represent draft targets as contractual SLA.


## Detailed SOP mapping

| Process IDs | Detailed SOP location |
|---|---|
| PRE-01 to PRE-05 | [Pre-Service SOPs](../SOP/01-PRE-SERVICE-SOPS.md) |
| ONB-01 to ONB-05 | [Onboarding SOPs](../SOP/02-ONBOARDING-SOPS.md) |
| OPS-01 to OPS-09 | [Service Operations SOPs](../SOP/03-SERVICE-OPERATIONS-SOPS.md) |
| GOV-01 to GOV-04 | [Service Governance SOPs](../SOP/04-SERVICE-GOVERNANCE-SOPS.md) |
| EXT-01 to EXT-03 | [Service Exit SOPs](../SOP/05-SERVICE-EXIT-SOPS.md) |
| All 26 processes | [Process-Level RACI](../SOP/06-PROCESS-RACI-MATRIX.md) |

Use the SOP Library index for the mandatory governance standard, lifecycle flowcharts, SLA/OLA template and operational checklists. The customer-specific contract and authorization matrix override generic examples where legally and contractually approved.


## Cross-functional control dependencies

| Control domain | Governing standard | Lifecycle processes primarily affected |
|---|---|---|
| Contract and SOW obligations | [Contract & SOW Management](CONTRACT-AND-SOW-MANAGEMENT.md) | PRE-02, PRE-04, PRE-05, ONB-01, ONB-05, GOV-01, GOV-02, EXT-01 |
| Security, privacy and access | [Security & Privacy Controls](SECURITY-PRIVACY-AND-COMPLIANCE-CONTROLS.md) | PRE-03, ONB-03, OPS-05, OPS-08, OPS-09, GOV-03, EXT-02, EXT-03 |
| System of record and evidence | [ITSM Tooling & Evidence](ITSM-TOOLING-AND-EVIDENCE-STANDARD.md) | All 26 processes |
| Workforce and competency | [Workforce Competency & Coverage](../09-Training-Audit/WORKFORCE-COMPETENCY-AND-COVERAGE.md) | PRE-04, ONB-01, ONB-05, OPS-01 to OPS-09, GOV-02, EXT-02 |
| Service financial control | [Service Financial Management](../04-Governance/SERVICE-FINANCIAL-MANAGEMENT.md) | PRE-04, PRE-05, GOV-01, GOV-02, GOV-03, EXT-01 |
| KPI calculation and validation | [KPI Metric Dictionary](../07-KPI-Reporting/KPI-METRIC-DICTIONARY-AND-CALCULATION.md) | OPS-01 to OPS-09, GOV-01, GOV-02, GOV-04 |
| Assurance and audit | [Service Assurance Plan](../04-Governance/SERVICE-ASSURANCE-AND-CONTROL-TEST-PLAN.md) | All 26 processes |
| Pilot and acceptance | [Implementation Acceptance Test Plan](../IMPLEMENTATION-ACCEPTANCE-TEST-PLAN.md) | PRE/ONB/OPS/GOV/EXT lifecycle gates |

Cross-functional standards define minimum controls. Process SOPs define execution. Customer-specific signed terms and approved authority matrices define applicable targets and approvals.
