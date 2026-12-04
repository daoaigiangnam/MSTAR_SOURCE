# 2. System architecture

## Principles
- API-first and contract-driven.
- Server-validated tenant context and least privilege.
- Modular monolith for the initial core, with clear module boundaries.
- Event-driven processing for ingestion, alerts, notifications and synchronization.
- Specialist engines remain independent behind adapters.
- Separate transactional records from metrics, logs and high-volume events.
- Same application code for SaaS and dedicated deployments, configured by deployment profile.

## Logical architecture
```text
MSP Console / Customer Portal / API Clients
                 |
          Web App / API Edge
                 |
       Authentication + Tenant Context
                 |
        Application Core (Modules)
   +------+------+------+-------+------+
   | ITSM | ITAM | Agent | Workflow | GRC |
   +------+------+------+-------+------+
                 |
          Domain Events / Queue
                 |
       Integration & Connector Layer
   +------+-------+-------+-------+------+
   |Zabbix| Wazuh | M365  | Google|Bitrix|
   +------+-------+-------+-------+------+
                 |
      +----------+-----------+
      |          |           |
 Transaction  Object     Metrics / Logs
 Database     Storage    Specialist engines
 MySQL        S3 API     Zabbix/Prometheus/Loki
      |
 Redis Cache / Queue
```

## Proposed initial stack
- Backend: Laravel modular monolith; pin framework/runtime versions in an ADR.
- Frontend: Vue 3 + TypeScript.
- Transactional DB: select one supported MySQL 8 or MariaDB version after compatibility testing.
- Redis for cache and queue.
- Go for shared agent core with OS-specific packaging/adapters.
- S3-compatible storage such as MinIO for self-hosted deployments.
- Docker; Compose for small installations, orchestration for larger deployments.
- OpenAPI for API contracts.
- Zabbix/Wazuh/Grafana integrations instead of reimplementing those engines.

The stack is proposed, not a binding decision. Validate support lifecycle, compatibility, licensing and team capability.

## Bounded contexts
Identity & Access; Tenant & Organization; Customer & Contract; Service Management; Asset Management; Agent Management; Monitoring Integration; Security & Compliance; Workflow & Checklist; Reporting & KPI; Subscription & Entitlement; Integration & Notification.

Each module owns its business rules. Cross-module collaboration should use explicit application interfaces or domain events, not arbitrary table writes.

## Scale-out candidates
Agent ingestion, monitoring event normalization, notifications, scheduled workflow, report generation and AI inference may become separate services if load, deployment cadence or isolation requires it. Avoid premature microservices.

## Tenant and deployment profiles
- Shared SaaS: shared infrastructure with strict tenant scoping.
- Dedicated SaaS: dedicated app/data resources for a customer.
- On-premise: customer-operated infrastructure.
- Hybrid: local collector/deployment plus explicitly selected synchronization.

Tenant must be derived from authenticated identity or validated service credentials, never trusted from an arbitrary client field/header. Scope every query, export, job, cache key and object-storage access. Evaluate database-per-tenant for high-assurance customers.

## Control, customer and telemetry planes
- Control plane: tenant provisioning, users, entitlements, integration setup and policy distribution.
- Customer data plane: tickets, assets, inventory, findings and evidence.
- Local collection plane: agents and collectors inside customer networks.
- Telemetry plane: metrics, logs and events stored in fit-for-purpose engines.

## Key flows
### Inventory
Agent → authenticated ingestion → validation → queue → inventory processor → asset matching → snapshot/change records → reporting/policy evaluation.

### Monitoring
Monitoring engine → authenticated webhook/polling adapter → normalized event → deduplication/correlation → alert → optional incident/ticket → assignment/notification.

### Workflow
Trigger → condition → task/approval → evidence → completion → audit and KPI.

### Synchronization
Connector → mapping/validation → idempotent import → conflict policy → sync log → retry/dead-letter.

## Resilience
Use bounded payloads, per-agent/tenant rate limits, idempotency, backoff+jitter, dead-letter handling, queue monitoring, indexed transactional queries and clear retention. Metrics/logs stay in specialist stores; MySQL retains business records and summaries.
