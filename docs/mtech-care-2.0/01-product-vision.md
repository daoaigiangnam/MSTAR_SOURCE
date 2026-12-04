# 1. Product vision and scope

## Vision
M-Tech Care 2.0 is a unified platform to manage, monitor, secure and operate IT services. It supports M-Techcare as an MSP and supports dedicated enterprise deployments.

Product promise: **Manage — Monitor — Secure — Automate — Optimize.**

## Operating models

### MSP / SaaS
- One centrally operated platform serves multiple customer tenants.
- Customer identities, records, files, configuration and telemetry access are isolated.
- M-Techcare staff receive only explicitly scoped cross-customer access.
- Each customer gets a portal, service catalogue, SLA, reports and permitted monitoring views.
- Entitlements can be measured by users, endpoints, sites, assets or service packages.

### Dedicated enterprise / on-premise
- Customer receives a dedicated application/data boundary.
- Same product code and APIs are used as SaaS.
- Collectors and integrations can run inside the customer network.
- Offline operation and update/licensing behavior must be defined by product policy.

### Hybrid topology
A local collector or deployment may synchronize selected normalized metadata, alerts or service records to a central MSP platform. Synchronization is explicit, encrypted, scoped and configurable; it does not imply unrestricted forwarding of telemetry.

## Product domains
1. Core platform: tenant, organization, identity, RBAC, configuration, audit, notification and license.
2. ITSM: tickets, incidents, problems, changes, service requests, service catalogue, SLA, knowledge and feedback.
3. ITAM: hardware/software, contracts, warranties, assignment, custody and lifecycle.
4. Agent: enrollment, identity, heartbeat, inventory, policy, health and updates.
5. IT operations: network, server, NAS, virtualization, websites, domains, certificates and backup monitoring.
6. Security: endpoint posture, vulnerability, patch compliance, security alerts and access review.
7. Governance: policies, procedures, risk, controls, audits, evidence and corrective actions.
8. Workflow: checklists, recurring maintenance, onboarding/offboarding, approvals and handover.
9. Analytics: technician/team KPI, SLA, service quality and customer IT health.
10. AI: permission-aware knowledge retrieval, ticket classification and incident summaries.
11. Customer portal: requests, ticket status, approved asset views, reports and feedback.
12. Commercial: contracts, packages, entitlements, usage and renewals.

## Personas
- MSP platform administrator and service manager.
- Customer IT manager and customer administrator.
- Technician / engineer.
- Customer requester.
- Auditor / compliance officer.
- Security operator.

## System-of-record boundaries
M-Tech Care owns its service, asset, workflow, governance and monitoring-correlation records. It should integrate rather than reimplement specialist engines:
- Zabbix for infrastructure monitoring.
- Wazuh for security telemetry and endpoint posture.
- Grafana for visualization.
- Prometheus for application/service metrics where suitable.
- Loki or equivalent for logs.
- Bitrix24 for selected ticket/personnel workflows.
- Microsoft Graph and Google Workspace APIs for identity/license metadata.
- Vendor API and SNMP for firewall, switch and NAS integrations.

Every integration needs an owner, supported version range, credential model, mapping, retry policy and runbook.

## Non-goals for initial release
- Replacing a full SIEM, EDR, RMM or monitoring engine.
- Unrestricted remote shell or desktop access through the agent.
- Automatically certifying a customer against ISO/IEC 27001.
- Full accounting/ERP.
- Collecting personal content unrelated to approved IT administration.

## Success measures
- Zero cross-tenant data exposure; automated tenant isolation coverage.
- Endpoint inventory coverage and agent heartbeat success.
- Asset reconciliation quality.
- SLA compliance, acknowledgement and resolution time.
- Monitoring alert-to-ticket quality.
- Preventive maintenance completion.
- Customer satisfaction and report timeliness.
- Security finding remediation time.
- Platform availability and tested recovery.
