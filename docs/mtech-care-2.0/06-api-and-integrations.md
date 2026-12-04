# 6. API and integrations

## API standards
Proposed path prefix: /api/v1. The hostname must be environment/configuration driven, never hard-coded.

- HTTPS only; JSON business APIs.
- OpenAPI contract and documented versioning policy.
- Bounded pagination, whitelisted filtering/sorting.
- UTC ISO-8601 timestamps.
- Public UUID/ULID identifiers.
- Standard error envelope and request/correlation ID.
- Rate limits per user, tenant, connector and agent.
- Idempotency keys for retryable writes.
- Server-side tenant scope and authorization.
- Secrets from secure configuration/secret manager, never source control.

## Response envelope
```json
{
  "success": true,
  "data": {},
  "meta": {"request_id": "request-identifier"}
}
```

Error envelope:
```json
{
  "success": false,
  "error": {"code": "ASSET_NOT_FOUND", "message": "The requested asset was not found"},
  "meta": {"request_id": "request-identifier"}
}
```

Never expose stack traces, SQL errors, credentials or internal infrastructure details.

## Resource groups

### Identity and tenant
- POST /auth/login
- POST /auth/logout
- POST /auth/refresh
- GET /auth/me
- CRUD /tenants, /organizations, /departments, /employees, /users, /roles

### Assets
- CRUD /assets
- POST /assets/{assetId}/assignments
- POST /assets/{assetId}/transfers
- POST /assets/{assetId}/maintenance
- GET /assets/{assetId}/history
- CRUD /software-products and /software-licenses

### Agent (device credentials, not user tokens)
- POST /agent/enroll
- POST /agent/heartbeat
- POST /agent/inventory
- POST /agent/health
- GET /agent/policy
- GET /agent/jobs
- POST /agent/jobs/{jobId}/result
- GET /agent/update/manifest

### ITSM
- CRUD /tickets
- POST /tickets/{ticketId}/comments
- POST /tickets/{ticketId}/assignments
- POST /tickets/{ticketId}/transitions
- CRUD /incidents, /problems, /changes
- CRUD /sla-policies and /service-catalogues

### Monitoring and security
- GET /monitoring/hosts, /alerts, /events
- POST /monitoring/alerts/{alertId}/acknowledgements
- GET /security/findings and /security/incidents
- CRUD /security/access-reviews

### Workflow and governance
- CRUD /workflows, /checklists, /policies, /risks, /audits
- GET/POST /workflow-instances and /workflow-tasks
- POST /audits/{auditId}/evidence
- CRUD /corrective-actions

These are proposed resource names. Final request/response schemas and operation semantics belong in OpenAPI.

## Event envelope
```json
{
  "event_id": "unique-event-id",
  "event_type": "monitoring.alert.created",
  "schema_version": "1",
  "occurred_at": "2026-12-04T00:00:00Z",
  "source": "monitoring-connector",
  "correlation_id": "correlation-id",
  "payload": {}
}
```

Resolve tenant from trusted connector configuration/credentials, not arbitrary webhook body data. Authenticate, validate, limit size and protect against replay.

## Adapter contract
Every connector documents supported product/version, authentication and secret reference, tenant scope, source mapping, polling/webhook cadence, rate limits, retries, duplicate/conflict policy, data minimization, health state, last successful sync and runbook.

## Integration priorities

| Integration | Purpose | Method |
|---|---|---|
| Zabbix | Network/server/NAS | API + webhook |
| Wazuh | Security findings | API/events |
| Grafana | Visualization | Scoped link/embed |
| Prometheus | Service metrics | Exporter/query |
| Loki | Logs | Restricted query/link |
| Bitrix24 | Selected ticket/personnel sync | REST + webhook |
| Microsoft Graph | M365 identity/license metadata | Least-privilege OAuth |
| Google Workspace | User/license metadata | Admin SDK |
| NAS vendors | Storage health | Vendor API/SNMP |
| Firewall vendors | Interface/VPN health | API/SNMP/syslog |
| Cloudflare | DNS/certificate metadata | Scoped API token |

## Bitrix24 coexistence
Define source of truth per entity. M-Tech Care should own assets, agent identity and monitoring correlation. Bitrix24 may own selected HR/collaboration records if agreed. Document sync direction, external IDs, conflict winner, deletion behavior, retries and reconciliation. Avoid uncontrolled bidirectional synchronization.
