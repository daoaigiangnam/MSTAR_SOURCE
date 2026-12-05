# 06 – MONITORING, CONNECTOR VÀ EVENT MANAGEMENT

## 1. Entities

ConnectorDefinition, TenantConnector, ConnectorCredentialReference, SyncRun, SyncCursor, ExternalObjectMapping, RawEventReference, NormalizedEvent, Alert, AlertCorrelation, MaintenanceWindow, EventRule, IntegrationError.

## 2. Connector lifecycle

Draft → Configured → Connection Test → Active → Degraded → Disabled / Revoked.

Credential values never appear in API response or logs. Store secret in approved secret manager and retain only reference/metadata.

## 3. Configure connector

1. Admin selects connector type.
2. Select Tenant scope or MSP scope.
3. Enter endpoint and required credential through secure form.
4. Server validates permission, URL allowlist/SSRF policy, scope and required fields.
5. Secret stored in secret manager; response masks values.
6. Connection test runs async or with strict timeout.
7. Admin confirms object mapping and sync schedule.
8. Activate; create audit and health record.

## 4. Event normalization

Normalized event fields:
event_id, tenant_id, source_connector_id, external_event_id, external_object_id, mapped_ci_id, event_type, severity, occurred_at, received_at, title, description, dedupe_key, payload_reference, processing_status.

Raw payload may contain sensitive data. Store only necessary fields, redact secrets/PII, apply retention and access controls.

## 5. Alert correlation and deduplication

- Dedupe key derived from connector + external object + event signature + correlation window.
- If matching open Alert exists, update last_seen/count and preserve history.
- If maintenance window applies, mark suppressed but retain event.
- Recovery event resolves Alert only when matching condition and source mapping are valid.
- Alert closure does not automatically close Incident unless explicit synchronization policy exists.

## 6. Event-to-ticket rule

Rule fields: rule_code, Tenant scope, event filters, severity threshold, CI/service mapping, dedupe strategy, ticket type/category/priority, assignment group, suppression, enabled flag, version.

Before Ticket creation:
- check tenant mapping;
- check open Alert/Ticket correlation;
- check maintenance window;
- validate rule active;
- apply rate limit/circuit breaker;
- create Incident idempotently;
- link source Alert/Event.

## 7. Webhook security

- Verify signature or provider authentication.
- Validate timestamp/replay window.
- Use idempotency/external event ID.
- Restrict accepted content type and payload size.
- Rate limit by connector.
- Do not trust tenant_id in payload without mapping.
- Keep webhook endpoint isolated from administrative API.
- SSRF protection for connector URLs and callbacks.

## 8. Sync engine

SyncRun fields: started_at, completed_at, status, cursor_start/end, fetched_count, created_count, updated_count, skipped_count, error_count, retry_count.

Use incremental cursor/watermark and periodic reconciliation. Handle API pagination, rate limits, partial failure and clock skew. Do not mark full success if some pages failed.

## 9. API contracts

- GET /api/v1/connector-definitions
- POST /api/v1/tenants/{tenantId}/connectors
- POST /api/v1/connectors/{id}/test
- POST /api/v1/connectors/{id}/activate
- POST /api/v1/connectors/{id}/disable
- POST /api/v1/webhooks/{providerKey}
- GET /api/v1/connectors/{id}/sync-runs
- POST /api/v1/alerts/{id}/acknowledge
- POST /api/v1/alerts/{id}/resolve
- POST /api/v1/event-rules

## 10. Screens

Connector catalog, connection setup wizard, test result, object mapping, sync schedule, sync history, unmatched events, alert console, maintenance windows, event rule builder and error queue.

## 11. Acceptance tests

- Invalid webhook signature rejected.
- Replay event does not duplicate alert/ticket.
- Unmapped event goes to unmatched queue.
- Maintenance suppression retains event but does not page on-call.
- Connector credential never returned in API.
- Tenant connector cannot ingest into another Tenant.
- Partial sync failure visible and retryable.
- SSRF attempts to internal metadata/private endpoints blocked.
