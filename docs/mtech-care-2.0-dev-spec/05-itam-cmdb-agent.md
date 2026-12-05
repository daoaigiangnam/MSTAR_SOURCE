# 05 – ITAM, CMDB VÀ AGENT

## 1. Domain objects

Asset, AssetCategory, AssetModel, AssetAssignment, AssetMovement, AssetMaintenance, AssetInventorySession, InventoryObservation, CI, CIRelationship, Agent, AgentEnrollment, AgentHeartbeat, SoftwareInstallation, Warranty, LicenseRecord.

## 2. Asset field dictionary

asset_tag, tenant_id, category_id, manufacturer, model, serial_number, hostname, asset_status, criticality, site_id, department_id, assigned_user_id, purchase_date, purchase_cost (restricted), currency, warranty_start/end, supplier_id, source, verified_at, agent_id.

Unique rules:
- asset_tag unique trong Tenant hoặc scope đã chọn.
- Serial không nhất thiết unique toàn hệ thống.
- Hostname có thể thay đổi; cần history.
- Reference site/user/category phải thuộc cùng Tenant.
- Cost chỉ role tài chính/tài sản được xem.

## 3. Asset lifecycle state machine

Requested → Ordered → Received → In Stock → Assigned → In Use → In Repair / In Maintenance → Returned → In Stock → Retired → Disposed.

Transitions phải định nghĩa:
- actor/permission;
- required fields;
- approval;
- generated records;
- notification;
- audit.

Ví dụ Assigned → Returned yêu cầu xác nhận thu hồi, tình trạng thiết bị, người nhận lại, ngày và phụ kiện.

## 4. Use cases

### Receive asset
Tạo receipt → nhập vendor/PO/serial/model → validate duplicates → tạo asset tag → attach invoice/warranty → inspection → Received/In Stock.

### Assign asset
Chọn asset In Stock → chọn user/Site → kiểm tra assignment conflict → tạo AssetAssignment → generate handover document → recipient acknowledgment → set In Use.

### Transfer asset
Request movement → approval if cross-site/cost center → handover → update current location/owner → preserve movement history.

### Inventory
Create inventory session with frozen expected list → assign counters → record observed serial/tag/location/status → reconcile expected vs observed → review discrepancies → approve result → create remediation tasks.

### Dispose
Request disposal → confirm owner/approval → data sanitization evidence if storage device → vendor/disposal record → mark Disposed. Do not hard-delete.

## 5. CMDB

CI class examples: Server, VM, NetworkDevice, Storage, Database, Application, BusinessService, CloudResource. Each class has typed attributes and relationship rules.

CIRelationship: source_ci_id, target_ci_id, relationship_type, valid_from/to, source, verified_by. Validate both CIs same Tenant unless explicitly modeled shared provider CI with safe abstraction.

Avoid duplicate CI records using discovery source + stable identifiers and reconciliation policy. Manual verified value may outrank discovery value for selected attributes.

## 6. Agent enrollment protocol

1. Admin creates enrollment invitation/token with short expiry and target Tenant/site/group.
2. Device installer obtains token through approved channel.
3. Agent generates device key pair/identity where supported.
4. Enrollment endpoint validates token, device metadata and policy.
5. Server issues device-specific credential/certificate.
6. Agent sends heartbeat and inventory.
7. Admin can quarantine/revoke; revoked identity cannot re-enroll without new approval.

Do not embed shared static secret in installer. Enrollment tokens are one-time, hashed at rest and auditable.

## 7. Agent payload logical schema

- agent_id/device_identity.
- tenant enrollment identity.
- agent_version, os_family, os_version.
- hostname, manufacturer, model, serial (if permitted).
- cpu/memory/storage summary.
- network interfaces metadata subject to privacy policy.
- installed software inventory (name/version/publisher).
- collected_at, payload_version, signature/authentication metadata.

No credential extraction, browser password collection, keystroke capture or unrestricted command execution. Remote management is a separate high-risk feature requiring explicit scope and approval.

## 8. API contracts

- POST /api/v1/assets
- GET /api/v1/assets
- POST /api/v1/assets/{id}/assign
- POST /api/v1/assets/{id}/transfer
- POST /api/v1/assets/{id}/return
- POST /api/v1/assets/{id}/maintenance
- POST /api/v1/inventory-sessions
- POST /api/v1/inventory-sessions/{id}/observations
- POST /api/v1/inventory-sessions/{id}/reconcile
- POST /api/v1/agents/enroll
- POST /api/v1/agents/{id}/heartbeat
- POST /api/v1/agents/{id}/inventory
- POST /api/v1/agents/{id}/revoke

Agent API authentication should use device identity, rotation/revocation and rate limiting, not user session cookie.

## 9. Screen inventory

Asset list/detail, receive form, assignment/return wizard, transfer request, maintenance history, inventory session/reconciliation, CI relationship map, Agent fleet health and enrollment management.

## 10. Acceptance tests

- Same serial on different model/Tenant follows configured duplicate policy.
- Asset assignment requires valid user/site and acknowledgment.
- Transfer preserves previous owner/location history.
- Inventory records expected vs observed difference.
- Disposed asset cannot be assigned.
- Agent token is one-time and expires.
- Revoked Agent cannot send heartbeat/inventory.
- Agent cannot change Tenant identity by editing payload.
- Inventory conflict does not overwrite verified manual data silently.
