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


## Standalone SOP — direct process links

| Process ID | Controlled SOP |
|---|---|
| PRE-01 | [PRE-01-CUSTOMER-QUALIFICATION.md](../SOP/Processes/PRE-01-CUSTOMER-QUALIFICATION.md) |
| PRE-02 | [PRE-02-REQUIREMENTS-SERVICE-SCOPE-ASSESSMENT.md](../SOP/Processes/PRE-02-REQUIREMENTS-SERVICE-SCOPE-ASSESSMENT.md) |
| PRE-03 | [PRE-03-IT-INFRASTRUCTURE-ASSESSMENT.md](../SOP/Processes/PRE-03-IT-INFRASTRUCTURE-ASSESSMENT.md) |
| PRE-04 | [PRE-04-SERVICE-PROPOSAL-SOLUTION-COSTING.md](../SOP/Processes/PRE-04-SERVICE-PROPOSAL-SOLUTION-COSTING.md) |
| PRE-05 | [PRE-05-CONTRACT-SLA-SERVICE-CATALOG.md](../SOP/Processes/PRE-05-CONTRACT-SLA-SERVICE-CATALOG.md) |
| ONB-01 | [ONB-01-SALES-TO-OPERATIONS-HANDOVER.md](../SOP/Processes/ONB-01-SALES-TO-OPERATIONS-HANDOVER.md) |
| ONB-02 | [ONB-02-INFRASTRUCTURE-DISCOVERY-BASELINE.md](../SOP/Processes/ONB-02-INFRASTRUCTURE-DISCOVERY-BASELINE.md) |
| ONB-03 | [ONB-03-ACCESS-IDENTITY-CREDENTIAL-ONBOARDING.md](../SOP/Processes/ONB-03-ACCESS-IDENTITY-CREDENTIAL-ONBOARDING.md) |
| ONB-04 | [ONB-04-DOCUMENTATION-CMDB-KNOWLEDGE-SETUP.md](../SOP/Processes/ONB-04-DOCUMENTATION-CMDB-KNOWLEDGE-SETUP.md) |
| ONB-05 | [ONB-05-TRANSITION-ACCEPTANCE-GO-LIVE.md](../SOP/Processes/ONB-05-TRANSITION-ACCEPTANCE-GO-LIVE.md) |
| OPS-01 | [OPS-01-SERVICE-DESK-TICKET-MANAGEMENT.md](../SOP/Processes/OPS-01-SERVICE-DESK-TICKET-MANAGEMENT.md) |
| OPS-02 | [OPS-02-INCIDENT-MANAGEMENT.md](../SOP/Processes/OPS-02-INCIDENT-MANAGEMENT.md) |
| OPS-03 | [OPS-03-SERVICE-REQUEST-MANAGEMENT.md](../SOP/Processes/OPS-03-SERVICE-REQUEST-MANAGEMENT.md) |
| OPS-04 | [OPS-04-PROBLEM-MANAGEMENT.md](../SOP/Processes/OPS-04-PROBLEM-MANAGEMENT.md) |
| OPS-05 | [OPS-05-CHANGE-RELEASE-MANAGEMENT.md](../SOP/Processes/OPS-05-CHANGE-RELEASE-MANAGEMENT.md) |
| OPS-06 | [OPS-06-MONITORING-EVENT-MANAGEMENT.md](../SOP/Processes/OPS-06-MONITORING-EVENT-MANAGEMENT.md) |
| OPS-07 | [OPS-07-PREVENTIVE-MAINTENANCE.md](../SOP/Processes/OPS-07-PREVENTIVE-MAINTENANCE.md) |
| OPS-08 | [OPS-08-BACKUP-RESTORE-DISASTER-RECOVERY.md](../SOP/Processes/OPS-08-BACKUP-RESTORE-DISASTER-RECOVERY.md) |
| OPS-09 | [OPS-09-ACCESS-SECURITY-ENDPOINT-ADMINISTRATION.md](../SOP/Processes/OPS-09-ACCESS-SECURITY-ENDPOINT-ADMINISTRATION.md) |
| GOV-01 | [GOV-01-SLA-KPI-MANAGEMENT.md](../SOP/Processes/GOV-01-SLA-KPI-MANAGEMENT.md) |
| GOV-02 | [GOV-02-SERVICE-REPORTING-CUSTOMER-REVIEW.md](../SOP/Processes/GOV-02-SERVICE-REPORTING-CUSTOMER-REVIEW.md) |
| GOV-03 | [GOV-03-RISK-COMPLIANCE-SUPPLIER-MANAGEMENT.md](../SOP/Processes/GOV-03-RISK-COMPLIANCE-SUPPLIER-MANAGEMENT.md) |
| GOV-04 | [GOV-04-CONTINUAL-SERVICE-IMPROVEMENT.md](../SOP/Processes/GOV-04-CONTINUAL-SERVICE-IMPROVEMENT.md) |
| EXT-01 | [EXT-01-CONTRACT-TERMINATION-EXIT-PLANNING.md](../SOP/Processes/EXT-01-CONTRACT-TERMINATION-EXIT-PLANNING.md) |
| EXT-02 | [EXT-02-SERVICE-ASSET-DATA-KNOWLEDGE-HANDOVER.md](../SOP/Processes/EXT-02-SERVICE-ASSET-DATA-KNOWLEDGE-HANDOVER.md) |
| EXT-03 | [EXT-03-ACCESS-REVOCATION-RECONCILIATION-CLOSURE.md](../SOP/Processes/EXT-03-ACCESS-REVOCATION-RECONCILIATION-CLOSURE.md) |


## Process-to-form and evidence mapping

| Process | Primary form(s) | System records / evidence |
|---|---|---|
| PRE-01 | FRM-001 | Opportunity record, qualification decision |
| PRE-02 | FRM-002 | Approved requirements and scope baseline |
| PRE-03 | FRM-003, FRM-008 | Assessment evidence, risk/gap register |
| PRE-04 | FRM-021 | Solution design, capacity plan, costing and approval |
| PRE-05 | FRM-004, FRM-022 | Signed contract, SLA, service catalog and obligation register |
| ONB-01 | FRM-005 | Handover pack, commitments and action log |
| ONB-02 | FRM-006, FRM-008 | CMDB baseline, diagrams, dependencies and risks |
| ONB-03 | FRM-007, FRM-023, FRM-027 | Access approvals, competency and data/security exceptions |
| ONB-04 | FRM-006 | CMDB reconciliation, document index and knowledge review |
| ONB-05 | FRM-009, FRM-005 | Readiness tests, internal/customer Go-live acceptance |
| OPS-01 | FRM-010 | ITSM ticket, communications and shift handover |
| OPS-02 | FRM-013 (major incidents) | Incident timeline, impact, restoration and PIR |
| OPS-03 | FRM-010 (shift handover as applicable) | ITSM request, entitlement and approval trail |
| OPS-04 | FRM-026 | RCA, known error, corrective action and effectiveness review |
| OPS-05 | FRM-012 | Change approval, test, rollback and post-implementation review |
| OPS-06 | FRM-025 | Monitoring coverage, alert tests, event history and incident links |
| OPS-07 | FRM-011 | Work order, maintenance approval and pre/post-check |
| OPS-08 | FRM-014 | Backup jobs, restore test, DR exercise and RPO/RTO evidence |
| OPS-09 | FRM-007, FRM-027 | Access review, endpoint compliance, data handling and security evidence |
| GOV-01 | FRM-016, FRM-029 | Raw metric data, calculation, validation and scorecard |
| GOV-02 | FRM-015, FRM-017 | Monthly report, customer review minutes and actions |
| GOV-03 | FRM-008, FRM-024, FRM-030 | Risk, supplier assessment, control tests and CAPA |
| GOV-04 | FRM-018 | Improvement register, benefit baseline and effectiveness |
| EXT-01 | FRM-019, FRM-022 | Approved exit plan and contract obligation reconciliation |
| EXT-02 | FRM-019, FRM-027 | Asset/data/knowledge transfer and receiver acceptance |
| EXT-03 | FRM-020, FRM-007, FRM-027 | Access revocation, data disposition and closure certificate |

The referenced form is a template, not a substitute for the authoritative ITSM, CMDB, vault, HR or finance transaction record. Store the evidence reference and system ID in the form.
