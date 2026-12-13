# IT Outsourcing Service Management Framework

> **Single entry point:** [START HERE — complete English document set, ordered reading guide and direct links to all 26 SOPs](START-HERE.md). Bookmark this page.

**Framework ID:** MSTAR-ITOS-FWK-001  
**Version:** 1.0.0 (Initial controlled baseline)  
**Status:** Draft for internal review  
**Owner:** IT Service Management / Service Operations  
**Applies to:** IT Outsourcing, Managed Services Provider (MSP), IT Support, Infrastructure, Network, Cloud and Security Operations.

## English edition

The English document set is maintained in this directory. Use [`START-HERE.md`](START-HERE.md) as the single entry point for the ordered reading guide and direct links to all 26 standalone SOPs. The English and Vietnamese editions share the same lifecycle, process IDs, FRM IDs, governance structure and controlled-document requirements.

## Vietnamese edition

The complete Vietnamese document set is maintained in [`vi/README.md`](vi/README.md). The Vietnamese edition mirrors the lifecycle, SOP library, forms, governance standards, KPI, service-line model and Mermaid flowcharts. Both editions share process IDs, form IDs and control references.

## 1. Purpose

This framework defines a controlled, repeatable operating model for the complete customer and service lifecycle: qualification, contracting, transition, steady-state service delivery, governance, continual improvement and service exit.

It is designed to ensure that:
- services are delivered within an explicitly approved scope;
- customer environments are accepted with known risks and documented access;
- work is traceable through an authoritative service-management record;
- service levels, responsibilities and approvals are measurable;
- privileged access, customer data and operational changes are controlled;
- the service remains resilient to staff absence or turnover; and
- contract exit is planned, secure and evidenced.

## 2. Framework hierarchy

| Level | Controlled artifact | Purpose |
|---|---|---|
| L1 | Policy and governance standard | Mandatory principles, authority and control requirements |
| L2 | Process | End-to-end workflow, triggers, roles, controls and outputs |
| L3 | SOP / Work Instruction | Operator-level steps and decision points |
| L4 | Forms / Records / Evidence | Approved templates, registers, logs and proof of completion |

## 3. Lifecycle

1. **PRE-SERVICE:** qualify the opportunity, understand requirements, assess the environment, cost the service and approve contract/SLA.
2. **TRANSITION & ONBOARDING:** hand over the customer, discover assets and dependencies, establish secure access and documentation, resolve transition gaps and authorize Go-live.
3. **SERVICE OPERATIONS:** operate the service desk, incidents, requests, problems, changes, monitoring, maintenance, backup/recovery and access controls.
4. **SERVICE GOVERNANCE:** measure SLA/KPI, report and review service, manage risk/compliance and drive improvement.
5. **SERVICE EXIT:** plan termination, transfer service/assets/data/knowledge, revoke access, reconcile obligations and formally close.

## 4. Process catalog

| ID | Process |
|---|---|
| PRE-01 | Customer Qualification |
| PRE-02 | Requirement & Service Scope Assessment |
| PRE-03 | IT Infrastructure Assessment |
| PRE-04 | Service Proposal, Solution & Costing |
| PRE-05 | Contract, SLA & Service Catalog Management |
| ONB-01 | Sales-to-Operations Customer Handover |
| ONB-02 | Infrastructure Discovery & Baseline |
| ONB-03 | Access, Identity & Credential Onboarding |
| ONB-04 | Documentation, CMDB & Knowledge Setup |
| ONB-05 | Service Transition, Acceptance & Go-live |
| OPS-01 | Service Desk & Ticket Management |
| OPS-02 | Incident Management |
| OPS-03 | Service Request Management |
| OPS-04 | Problem Management |
| OPS-05 | Change & Release Management |
| OPS-06 | Monitoring & Event Management |
| OPS-07 | Preventive Maintenance |
| OPS-08 | Backup, Restore & Disaster Recovery |
| OPS-09 | Access, Security & Endpoint Administration |
| GOV-01 | SLA & KPI Management |
| GOV-02 | Service Reporting & Customer Review |
| GOV-03 | Risk, Compliance & Supplier Management |
| GOV-04 | Continual Service Improvement |
| EXT-01 | Contract Termination & Exit Planning |
| EXT-02 | Service, Asset, Data & Knowledge Handover |
| EXT-03 | Access Revocation, Reconciliation & Closure |

## 5. Mandatory control model

Every process must define:
- trigger and entry criteria;
- required inputs and authoritative source;
- process owner, executor, approver and consulted/informed parties;
- steps, decision gates and escalation path;
- customer-impact and security controls;
- target time / SLA where contractually applicable;
- outputs, required evidence and retention location;
- exception handling and approval authority;
- KPIs and review cadence.

**No undocumented operational work:** customer-impacting work must be traceable to a ticket, approved change, incident record, maintenance work order or other approved record. Emergency work must be retrospectively documented within the defined emergency-change window.

## 6. Authoritative records and systems

The organization must nominate a system of record for each data class. Recommended separation:
- ITSM platform: tickets, incidents, requests, problems, changes, SLA, service records and customer communications;
- monitoring platform: telemetry, alert history and availability evidence;
- CMDB / asset register: configuration items, ownership, dependencies and lifecycle;
- approved document repository: contracts, procedures, diagrams, reports and handover evidence;
- vault / PAM: credentials, secrets, privileged sessions and access audit;
- collaboration platform: coordination only; decisions affecting service must be copied into the system of record.

A tool name in this framework is illustrative. Management must formally designate the actual production system and its data owner.

## 7. Document control

| Field | Value |
|---|---|
| Document owner | IT Service Management |
| Approver | Head of IT / Service Director |
| Review cycle | At least annually and after major incident, audit finding or material service-model change |
| Classification | Internal |
| Versioning | Major.Minor.Patch |
| Change control | Change log plus documented approval |
| Superseded copies | Mark obsolete and prevent operational use |

## 8. Approval and rollout

This repository content is a controlled **draft baseline**, not evidence that the organization has approved or implemented it. Before production use:
1. assign named process owners and approvers;
2. reconcile controls with each contract and applicable law;
3. define actual response/restoration targets and support hours;
4. configure the chosen systems of record and access controls;
5. pilot with one customer, collect evidence and revise;
6. obtain management approval and communicate the effective date.

## 9. Repository map

- `00-Governance/`: policy, roles, RACI, delegation of authority, control model and document control.
- `01-Pre-Service/`: qualification through contract/SLA.
- `02-Onboarding/`: customer transition and acceptance.
- `03-Operations/`: day-to-day service delivery processes.
- `04-Governance/`: service measurement, reporting, risk and improvement.
- `05-Exit/`: controlled termination and exit.
- `06-Templates/`: operational forms and registers.
- `07-KPI-Reporting/`: metric dictionary and reporting standards.
- `08-Customer-Runbook/`: customer-specific service pack template.
- `09-Training-Audit/`: competency, training and audit standards.
- `SOP/`: detailed SOP library, process-level RACI, SLA/OLA template, lifecycle flowcharts and operational checklists.

## 10. Detailed SOP library

The operational work instructions are maintained separately from the lifecycle summaries:
- [SOP Library Index](SOP/README.md)
- [SOP Governance Standard](SOP/00-SOP-GOVERNANCE-STANDARD.md)
- [Pre-Service SOPs](SOP/01-PRE-SERVICE-SOPS.md)
- [Onboarding SOPs](SOP/02-ONBOARDING-SOPS.md)
- [Service Operations SOPs](SOP/03-SERVICE-OPERATIONS-SOPS.md)
- [Service Governance SOPs](SOP/04-SERVICE-GOVERNANCE-SOPS.md)
- [Service Exit SOPs](SOP/05-SERVICE-EXIT-SOPS.md)
- [Process-Level RACI](SOP/06-PROCESS-RACI-MATRIX.md)
- [SLA / OLA / Service Catalog Template](SOP/07-SLA-OLA-CATALOG-TEMPLATE.md)
- [Operational Checklists](SOP/08-OPERATIONAL-CHECKLISTS.md)
- [Lifecycle Flowcharts](SOP/09-LIFECYCLE-FLOWCHARTS.md)
- [Fillable Forms FRM-001 to FRM-020](06-Templates/FRM-001-020-FILLABLE-FORMS.md)
- [Extended Forms FRM-021 to FRM-030](06-Templates/FRM-021-030-EXTENDED-FORMS.md)
- [Forms Catalog FRM-001 to FRM-030](06-Templates/FRM-001-020-TEMPLATE-CATALOG.md)

See [Master Process Register](00-Governance/PROCESS-REGISTER.md), [Operating Policy](00-Governance/IT-OUTSOURCING-POLICY.md), and [Implementation Roadmap](IMPLEMENTATION-ROADMAP.md).

- [MSTAR Service-Line Operating Model](SERVICE-LINE-OPERATING-MODEL.md) — B2P/B2C towers, L1-L6 responsibilities and routing.

- [Standalone SOP Register — all 26 processes](SOP/Processes/README.md)


## 11. Cross-functional control standards

These standards support and constrain the 26 lifecycle processes:
- [Contract, SOW & Commercial Service Control](00-Governance/CONTRACT-AND-SOW-MANAGEMENT.md)
- [Delegation of Authority & Approval Matrix](00-Governance/DELEGATION-OF-AUTHORITY-MATRIX.md)
- [Security, Privacy & Compliance Control Standard](00-Governance/SECURITY-PRIVACY-AND-COMPLIANCE-CONTROLS.md)
- [ITSM Tooling, System of Record & Evidence Standard](00-Governance/ITSM-TOOLING-AND-EVIDENCE-STANDARD.md)
- [Workforce, Competency & Service Coverage Management](09-Training-Audit/WORKFORCE-COMPETENCY-AND-COVERAGE.md)
- [Service Financial Management](04-Governance/SERVICE-FINANCIAL-MANAGEMENT.md)
- [KPI Metric Dictionary & Calculation Standard](07-KPI-Reporting/KPI-METRIC-DICTIONARY-AND-CALCULATION.md)
- [Service Assurance & Control Testing Plan](04-Governance/SERVICE-ASSURANCE-AND-CONTROL-TEST-PLAN.md)
- [Implementation & Acceptance Test Plan](IMPLEMENTATION-ACCEPTANCE-TEST-PLAN.md)

## 12. Release governance

The framework remains **Draft for controlled review** until the release checklist, pilot acceptance tests, named ownership, customer-specific contract mapping, security review and management approval are evidenced. A completed document set does not itself constitute operational implementation or certification.
