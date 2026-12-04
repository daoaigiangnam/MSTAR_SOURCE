# 4. Data architecture and ERD outline

## Store responsibilities

| Store | Use | Avoid |
|---|---|---|
| MySQL/MariaDB | Tenant, users, assets, tickets, workflow, contracts, audit metadata | High-frequency raw time-series |
| Redis | Cache, queue, short-lived coordination | System of record |
| S3-compatible storage | Attachments, evidence, exports, packages | Relational querying |
| Zabbix/Prometheus | Metrics and monitoring engine state | ITSM master data |
| Wazuh/log platform | Security and log telemetry | Asset master |
| Search index (optional) | Full-text search | Authorization source of truth |

## Conventions
- InnoDB, utf8mb4.
- Internal BIGINT keys are acceptable; expose UUID/ULID public identifiers.
- Store timestamps in UTC and render using tenant/user timezone.
- Use explicit currency/timezone fields.
- Normalize core relational data; use JSON only for versioned extension payloads.
- Tenant-owned tables carry tenant_id and tenant-leading indexes where useful, but that alone is not isolation.
- Soft delete only with defined restoration, audit and purge semantics.
- Retention and deletion are defined by data class and contract.

## Logical table catalogue

### Core and identity
tenants, organizations, branches, locations, departments, employees, users, service_accounts, roles, permissions, role_permissions, user_role_assignments, user_tenant_scopes, mfa_methods, sessions, audit_logs, tenant_settings, feature_entitlements.

### Customer and commercial
customer_contacts, service_contracts, service_catalogues, service_packages, subscriptions, subscription_entitlements, usage_records, vendors, purchase_orders, contract_documents.

### ITSM
tickets, ticket_comments, ticket_attachments, ticket_assignments, ticket_status_history, ticket_categories, ticket_priorities, ticket_sources, incidents, problems, changes, change_approvals, service_requests, sla_policies, sla_calendars, sla_measurements, escalation_rules, customer_feedback, knowledge_articles, knowledge_versions.

### ITAM
assets, asset_types, asset_categories, asset_models, asset_identifiers, computer_details, server_details, network_device_details, storage_details, asset_assignments, asset_locations, asset_status_history, asset_maintenance, asset_warranties, asset_documents, software_products, software_installations, software_licenses, license_entitlements.

### Agent and inventory
agents, agent_credentials, agent_enrollments, agent_versions, agent_policies, agent_heartbeats, inventory_snapshots, inventory_components, inventory_software, inventory_network_interfaces, inventory_changes, agent_jobs, agent_job_results, agent_update_channels, agent_revocations.

Credential tables store hashes/secret references, never plaintext reusable tokens.

### Monitoring and integrations
integration_connections, integration_credentials, integration_sync_runs, integration_sync_errors, monitoring_hosts, monitoring_host_asset_links, monitoring_alerts, monitoring_events, alert_rules, alert_acknowledgements, maintenance_windows, service_monitors, certificate_observations, domain_observations.

### Security and governance
security_findings, security_incidents, vulnerability_observations, patch_compliance_observations, access_reviews, policies, policy_versions, policy_acknowledgements, procedures, risks, risk_assessments, risk_treatments, compliance_frameworks, compliance_requirements, controls, control_mappings, audits, audit_findings, corrective_actions, evidence_records.

### Workflow, KPI and notifications
workflow_definitions, workflow_versions, workflow_instances, workflow_tasks, workflow_approvals, checklists, checklist_versions, checklist_items, checklist_runs, checklist_results, recurring_schedules, work_items, kpi_definitions, kpi_formula_versions, kpi_results, notification_templates, notification_deliveries, webhook_endpoints, webhook_deliveries.

This is a logical catalogue, not a migration-ready schema. Validate cardinality, ownership and indexes in the ERD/data dictionary before writing migrations.

## Core relationships
```text
TENANT
 ├─ ORGANIZATION ─ BRANCH ─ LOCATION
 │   ├─ DEPARTMENT ─ EMPLOYEE
 │   └─ ASSET ─ ASSET_ASSIGNMENT
 │       ├─ AGENT
 │       ├─ INVENTORY_SNAPSHOT
 │       └─ MONITORING_HOST_LINK
 ├─ CONTRACT ─ SERVICE_ENTITLEMENT ─ SLA_POLICY
 ├─ TICKET ─ COMMENT / ASSIGNMENT / HISTORY
 │   ├─ ASSET
 │   ├─ INCIDENT / CHANGE
 │   └─ MONITORING_ALERT
 ├─ WORKFLOW_INSTANCE ─ TASK / APPROVAL / EVIDENCE
 ├─ POLICY / RISK / AUDIT / CONTROL
 └─ KPI_DEFINITION ─ FORMULA_VERSION ─ RESULT
```

## Critical modelling rules

### Tenant versus customer
Recommended initial model: one managed customer per tenant; a tenant may contain multiple legal entities, branches and sites. The platform operator is platform-level. Dedicated installations use the same model with a primary tenant. Confirm this in ADR-001.

### Asset, Agent and Monitoring Host are different entities
Asset is the business lifecycle record. Agent is installed software identity. Monitoring Host is an external/native monitoring identity. One asset can link to one active endpoint agent and multiple monitoring host records. Network equipment can have no agent.

### Inventory history
Separate current reconciled state from historical snapshots and detected changes. Do not store a full snapshot on every heartbeat.

### Telemetry
Raw metrics and logs live in specialist engines. Store alert lifecycle, references, normalized summaries and reporting aggregates in the transactional database.

### Audit
Capture actor, tenant, action, target, timestamp, request/correlation ID, outcome and material change metadata. Redact secrets; protect history from ordinary administrator alteration.

## Retention
Set per-class retention for snapshots, heartbeats, agent logs, alerts, ticket/SLA history, security records, policies, evidence and exports. Support legal hold where required and define export/deletion on contract termination.
