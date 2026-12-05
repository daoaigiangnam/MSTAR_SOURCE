# 02 – CUSTOMER, CONTRACT, SERVICE VÀ SELF-SERVICE RENEWAL

## 1. Domain boundary

Quản lý hồ sơ thương mại, hợp đồng và quyền lợi dịch vụ. Không thay thế kế toán/ERP/phần mềm hóa đơn. Contract là thỏa thuận; Service Instance là dịch vụ đang cung cấp; Entitlement là quyền lợi có hiệu lực; Renewal Request là yêu cầu gia hạn.

## 2. Logical entities và quan hệ

- CustomerAccount 1:N LegalEntity.
- CustomerAccount 1:N Tenant (nếu mô hình triển khai cần).
- Tenant 1:N Site, Department, CustomerContact.
- CustomerAccount 1:N Contract.
- Contract 1:N ContractLine / Amendment.
- ContractLine N:1 ServiceCatalogItem.
- ContractLine 1:N ServiceInstance/Entitlement theo kỳ.
- RenewalRequest N:1 Contract và có thể tham chiếu ContractLine.
- Quote 1:N QuoteLine, có thể liên kết RenewalRequest.

## 3. Field dictionary

### CustomerAccount
customer_code (required, unique), legal_name (required), display_name, tax_identifier, industry, website, country, address, account_status, account_owner_user_id, source_system, verified_at.

### LegalEntity
customer_id, legal_name, registration_number, tax_identifier, registered_address, country, signatory_name, signatory_title, status.

### Site
tenant_id, site_code, name, address, timezone, site_type, contact_id, status.

### Contract
contract_number, customer_id, legal_entity_id, contract_type, signed_at, effective_from, effective_to, currency, total_value (decimal), payment_terms, renewal_notice_days, auto_renew_flag, auto_renew_terms_reference, status, owner_id, document_reference, approved_at, activated_at, terminated_at, termination_reason.

auto_renew_flag mặc định false. Chỉ bật khi điều khoản, consent, ủy quyền thanh toán và pháp lý được xác minh. Flag không được dùng như bằng chứng tự thân để charge payment.

### ContractLine
contract_id, service_catalog_item_id, description, quantity, unit, unit_price, discount, tax_reference, service_period_start/end, billing_frequency, line_status.

### ServiceCatalogItem
service_code, name, category, scope_included, scope_excluded, unit, default_sla_policy_id, support_hours, default_limits, published_version, status.

### ServiceInstance
tenant_id, contract_line_id, service_code, start_at, end_at, quantity, configuration_json (schema-validated), status, service_owner_id.

### Entitlement
tenant_id, service_instance_id, entitlement_type, limit_value, used_value, unit, effective_from/to, policy_snapshot, status.

### RenewalRequest
request_number, contract_id, tenant_id, requested_by, request_type, requested_term, requested_changes, customer_note, submitted_at, status, assigned_to, quote_id, decision_reason, effective_contract_reference.

## 4. Contract lifecycle

Draft → Internal Review → Customer Review → Pending Signature → Scheduled → Active → Renewal Due → Expired / Terminated.

Không tự động chuyển Active chỉ vì đã upload file hoặc customer click đồng ý. Điều kiện hiệu lực phải cấu hình theo loại hợp đồng và xác nhận hợp lệ.

Transition example:
- Draft → Internal Review: contract.create/update, required fields complete.
- Internal Review → Customer Review: internal approval passed.
- Customer Review → Pending Signature: customer accepts final version.
- Pending Signature → Scheduled: signatures/effective date verified.
- Scheduled → Active: effective_from reached and activation conditions passed.
- Active → Renewal Due: configured renewal window reached.
- Active → Terminated: authorized decision, reason and effective date.

## 5. Renewal use case chi tiết

### Trigger
Scheduler tìm Contract Active có effective_to trong các window cấu hình (ví dụ 120/90/60/30/7 ngày). Không hard-code mốc; cấu hình theo policy và timezone.

### Customer Portal flow
1. Contract Admin mở “Hợp đồng & Gia hạn”.
2. Hệ thống chỉ trả hợp đồng thuộc Tenant và được công bố cho user.
3. User xem term, service, quantity, SLA summary, end date, renewal notice.
4. Chọn Renew Same, Change Package, Request Quote hoặc Do Not Renew.
5. Nhập term đề nghị, thay đổi, note; client không được tự sửa giá/contract status.
6. Server validate role, status, deadline, duplicate pending request.
7. Tạo RenewalRequest Submitted, mã request, audit và notification.
8. Hiển thị timeline trạng thái.

### MSP review
- Account Manager xác minh phạm vi, giá và nhu cầu.
- Finance kiểm tra công nợ/điều kiện nếu chính sách yêu cầu.
- Service Owner xác minh năng lực và SLA.
- Quote được tạo nếu có thay đổi.
- Contract Approver duyệt theo delegation/approval matrix.
- Legal/authorized sign process hoàn tất.
- Hệ thống kích hoạt kỳ mới và cập nhật Entitlement.

### Renewal state machine
Draft → Submitted → Under Review → Need Information / Quoted → Pending Customer Approval → Pending Internal Approval → Pending Signature → Pending Payment (optional) → Approved → Activated.

Terminal/alternate: Rejected, Withdrawn, Expired, Closed. Mỗi transition phải có actor, permission, precondition, reason và side effect.

### Duplicate prevention
Chỉ cho phép một RenewalRequest active cho cùng Contract + renewal period + request scope, trừ khi policy cho phép revision. Dùng unique business constraint hoặc transaction lock.

### Entitlement rollover
- Tạo entitlement period mới; không ghi đè lịch sử kỳ cũ.
- Quy tắc carry-over quota phải cấu hình theo contract line.
- Nếu renewal pending qua ngày hết hạn, áp dụng grace policy đã phê duyệt; không tự mặc định tiếp tục SLA.
- Ticket khẩn cấp trong thời gian pending phải có exception queue, không tự từ chối máy móc.

## 6. Screens

### Customer 360
Tabs: Overview, Contacts, Legal Entities, Sites, Contracts, Services, Tickets, Assets, Activity. Ẩn giá vốn/internal note.

### Contract list
Columns: Contract No, Customer, Legal Entity, Effective Date, End Date, Value (role-limited), Status, Owner, Renewal Status. Filters: Tenant/customer, date range, status, owner.

### Contract detail
Summary, contract lines, service/entitlements, documents, amendments, approvals, renewal history, audit. Actions contextual theo status.

### Renewal portal
Card hợp đồng sắp hết hạn, quyền lợi, request options, form changes, timeline, quote review, confirmation.

## 7. API contracts tham chiếu

- GET /api/v1/customers
- POST /api/v1/customers
- GET /api/v1/customers/{customerId}
- POST /api/v1/contracts
- GET /api/v1/contracts/{contractId}
- POST /api/v1/contracts/{contractId}/submit-review
- POST /api/v1/contracts/{contractId}/activate
- POST /api/v1/contracts/{contractId}/terminate
- GET /api/v1/portal/contracts
- POST /api/v1/portal/contracts/{contractId}/renewal-requests
- GET /api/v1/portal/renewal-requests/{requestId}
- POST /api/v1/renewal-requests/{requestId}/request-information
- POST /api/v1/renewal-requests/{requestId}/quote
- POST /api/v1/renewal-requests/{requestId}/approve
- POST /api/v1/renewal-requests/{requestId}/reject
- POST /api/v1/renewal-requests/{requestId}/activate

All mutation endpoints must enforce scope and state transition. Use idempotency for activation/payment callback.

## 8. Events and jobs

Events: CustomerCreated, ContractSubmitted, ContractApproved, ContractActivated, ContractExpiring, RenewalRequested, RenewalQuoted, RenewalApproved, ContractRenewed, ContractTerminated, EntitlementChanged.

Jobs: contract expiry scan, renewal reminders, pending request escalation, entitlement activation, renewal grace-period check. Jobs must be idempotent and tenant-aware.

## 9. Validation and errors

- Contract end date >= effective start date.
- Contract number unique in agreed legal/business scope.
- Currency valid ISO code.
- Monetary precision follows currency.
- Renewal request only for eligible contract/status.
- No duplicate active request for same period.
- Quote version must match customer-approved version.
- Activation blocked if mandatory signature/approval/payment conditions missing.

Error examples: CONTRACT_NOT_RENEWABLE, RENEWAL_ALREADY_PENDING, CONTRACT_EXPIRED, APPROVAL_REQUIRED, QUOTE_VERSION_STALE, ENTITLEMENT_PERIOD_CONFLICT.

## 10. Acceptance tests

- Customer Admin sees only published contract data for own Tenant.
- Customer User without Contract permission cannot create renewal request.
- Request creation is idempotent/duplicate-safe.
- MSP can request additional information and quote.
- Approved renewal does not activate before effective conditions.
- New entitlement period preserves old history.
- Renewal reminders do not send duplicate notices.
- Auto-renew/payment disabled unless explicit approved setup.
