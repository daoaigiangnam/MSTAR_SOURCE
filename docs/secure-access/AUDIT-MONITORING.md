# v0.9.7 – Security Audit & Monitoring

## Purpose

Provide a searchable audit view for security and privileged-access events. The endpoint returns event metadata only; it never returns credential secrets, MFA seeds, session cookies, Gateway HMAC keys, or Vault ciphertext.

## API

`GET /api/v1/audit-logs`

Permission: `audit.read`. Authentication must include a completed MFA step.

Query parameters:

| Parameter | Meaning |
|---|---|
| `customer_id` | Optional customer filter; the server validates tenant membership |
| `from` | Inclusive start date, `YYYY-MM-DD` |
| `to` | Inclusive end date, `YYYY-MM-DD` |
| `action` | Exact action code, up to 100 characters |
| `result` | `success` or `failure` |
| `page` | 1-based page, default 1 |
| `per_page` | 1–100 rows, default 25 |

Response includes `items` and `pagination` metadata. Results are ordered by event timestamp and ID descending.

## Tenant isolation

- `SUPER_ADMIN` and `IT_ADMIN` retain platform-wide audit visibility through the existing platform-admin scope.
- `IT_SYSTEM`, `IT_HELPDESK`, and `ONSITE` can query their own events and events belonging to customers where they are members.
- If `customer_id` is supplied, `AccessControl::requireCustomerAccess()` is enforced before querying.
- The tenant predicate is applied to both the count query and the row query.
- Customer membership is checked in SQL with `EXISTS`, avoiding duplicate rows from joins.

## Migration

Migration 012 adds indexes for tenant/time and action/time filtering and grants `audit.read` to the five operational roles. Apply it manually to existing databases after backup. For a fresh database, execute migrations 001 through 012 in numeric order.

## Admin Console

The Security Audit & Monitoring panel supports date range, result, and exact action filters, pagination, and displays actor, tenant, action, resource, source IP, and result. Values are inserted with DOM `textContent`; no HTML from audit data is executed.

## Operational limitations

This milestone provides a searchable event log, not a SIEM. It does not yet provide alert rules, export, tamper-evident/WORM storage, log forwarding, retention automation, or terminal recording. AuditLogger currently catches and logs write failures; therefore this dashboard must not be represented as a guaranteed immutable audit trail. Add external log shipping and protected retention before production compliance use.

## CSV export (v0.9.8)

The Admin Console provides **Xuất CSV** for the current audit filters. The endpoint is:

`GET /api/v1/audit-logs/export`

It accepts the same `customer_id`, `from`, `to`, `action`, and `result` filters as the JSON listing endpoint. The server independently validates the filters, requires `audit.read`, and applies the same platform/tenant visibility predicate. Export is capped at 10,000 rows and ordered newest first. It includes the event correlation ID for operational tracing.

CSV output uses UTF-8 with BOM for spreadsheet compatibility. Cells beginning with spreadsheet formula characters are prefixed to prevent formula execution when opened in spreadsheet software. The endpoint is read-only, does not expose secret material, and sends no-store headers. Large exports beyond 10,000 matching events require narrower date/customer/action filters; pagination does not apply to the export.
