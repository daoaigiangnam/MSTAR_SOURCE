# 4. Kiến trúc dữ liệu và mô hình ERD

## 4.1. Phân công nhiệm vụ cho từng kho dữ liệu

| Kho dữ liệu | Dùng để lưu | Không nên dùng để lưu |
|---|---|---|
| MySQL/MariaDB | Khách hàng, tài khoản, tài sản, Ticket, quy trình, hợp đồng, dữ liệu kiểm toán | Chuỗi thời gian tần suất cao |
| Redis | Bộ nhớ đệm, hàng đợi, điều phối ngắn hạn | Dữ liệu gốc lâu dài |
| Lưu trữ tương thích S3 | Tệp đính kèm, bằng chứng, bản xuất, gói cài đặt | Truy vấn quan hệ |
| Zabbix/Prometheus | Chỉ số và trạng thái giám sát | Dữ liệu gốc ITSM |
| Wazuh/nền tảng nhật ký | Dữ liệu an toàn thông tin và nhật ký | Danh mục tài sản chính |
| Công cụ tìm kiếm (nếu cần) | Tìm kiếm toàn văn | Nguồn quyết định phân quyền |

## 4.2. Quy ước dữ liệu
- Dùng InnoDB và utf8mb4.
- Khóa nội bộ có thể dùng BIGINT; API công khai dùng UUID/ULID.
- Lưu thời gian theo UTC, hiển thị theo múi giờ khách hàng/người dùng.
- Tiền tệ và múi giờ phải có trường riêng khi cần.
- Chuẩn hóa dữ liệu quan hệ lõi; chỉ dùng JSON cho phần mở rộng có phiên bản.
- Bảng thuộc khách hàng có tenant_id và chỉ mục phù hợp; chỉ thêm cột tenant_id không đủ để bảo đảm cách ly.
- Chỉ dùng xóa mềm khi có yêu cầu khôi phục/kiểm toán và phải có quy định xóa dữ liệu thực tế.
- Có chính sách lưu giữ và xóa theo từng loại dữ liệu.

## 4.3. Danh mục bảng logic

### Nền tảng và danh tính
tenants, organizations, branches, locations, departments, employees, users, service_accounts, roles, permissions, role_permissions, user_role_assignments, user_tenant_scopes, mfa_methods, sessions, audit_logs, tenant_settings, feature_entitlements.

### Khách hàng và thương mại
customer_contacts, service_contracts, service_catalogues, service_packages, subscriptions, subscription_entitlements, usage_records, vendors, purchase_orders, contract_documents.

### ITSM
tickets, ticket_comments, ticket_attachments, ticket_assignments, ticket_status_history, ticket_categories, ticket_priorities, ticket_sources, incidents, problems, changes, change_approvals, service_requests, sla_policies, sla_calendars, sla_measurements, escalation_rules, customer_feedback, knowledge_articles, knowledge_versions.

### ITAM
assets, asset_types, asset_categories, asset_models, asset_identifiers, computer_details, server_details, network_device_details, storage_details, asset_assignments, asset_locations, asset_status_history, asset_maintenance, asset_warranties, asset_documents, software_products, software_installations, software_licenses, license_entitlements.

### Agent và kiểm kê
agents, agent_credentials, agent_enrollments, agent_versions, agent_policies, agent_heartbeats, inventory_snapshots, inventory_components, inventory_software, inventory_network_interfaces, inventory_changes, agent_jobs, agent_job_results, agent_update_channels, agent_revocations.

### Giám sát và tích hợp
integration_connections, integration_credentials, integration_sync_runs, integration_sync_errors, monitoring_hosts, monitoring_host_asset_links, monitoring_alerts, monitoring_events, alert_rules, alert_acknowledgements, maintenance_windows, service_monitors, certificate_observations, domain_observations.

### Bảo mật và quản trị
security_findings, security_incidents, vulnerability_observations, patch_compliance_observations, access_reviews, policies, policy_versions, policy_acknowledgements, procedures, risks, risk_assessments, risk_treatments, compliance_frameworks, compliance_requirements, controls, control_mappings, audits, audit_findings, corrective_actions, evidence_records.

### Quy trình, KPI và thông báo
workflow_definitions, workflow_versions, workflow_instances, workflow_tasks, workflow_approvals, checklists, checklist_versions, checklist_items, checklist_runs, checklist_results, recurring_schedules, work_items, kpi_definitions, kpi_formula_versions, kpi_results, notification_templates, notification_deliveries, webhook_endpoints, webhook_deliveries.

Đây là danh mục logic, chưa phải cấu trúc migration có thể đưa thẳng vào sản xuất. Cần xác định lực lượng quan hệ, quyền sở hữu dữ liệu và chỉ mục trong ERD/từ điển dữ liệu trước khi viết migration.

## 4.4. Quan hệ dữ liệu trọng yếu

~~~text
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
~~~

## 4.5. Các quy tắc thiết kế quan trọng

### Phân biệt Tenant và khách hàng
Đề xuất ban đầu: mỗi khách hàng được quản lý là một Tenant; trong Tenant có thể có nhiều pháp nhân, chi nhánh và địa điểm. Đơn vị vận hành nền tảng nằm ở cấp hệ thống. Bản triển khai riêng vẫn dùng cùng mô hình. Cần xác nhận trong ADR-001.

### Phân biệt Asset, Agent và Monitoring Host
- Asset là hồ sơ tài sản và vòng đời nghiệp vụ.
- Agent là định danh phần mềm được cài trên thiết bị.
- Monitoring Host là định danh của thiết bị trong công cụ giám sát.
- Một Asset có thể liên kết một Agent đang hoạt động và nhiều bản ghi Monitoring Host.
- Thiết bị mạng có thể không cài Agent nhưng vẫn được giám sát.

### Lịch sử kiểm kê
Tách trạng thái tài sản hiện tại đã đối chiếu khỏi ảnh chụp kiểm kê và lịch sử thay đổi. Không tạo ảnh chụp toàn bộ ở mỗi lần heartbeat.

### Dữ liệu đo lường và nhật ký
Dữ liệu chỉ số thô và nhật ký lưu trong công cụ chuyên dụng. CSDL nghiệp vụ chỉ lưu vòng đời cảnh báo, tham chiếu, tóm tắt và dữ liệu tổng hợp báo cáo.

### Nhật ký kiểm toán
Ghi nhận người thực hiện, khách hàng, hành động, đối tượng, thời gian, mã yêu cầu/liên kết, kết quả và thông tin thay đổi quan trọng. Che giấu bí mật và bảo vệ nhật ký khỏi việc sửa trái phép.

## 4.6. Vòng đời và thời hạn lưu dữ liệu
Quy định riêng cho ảnh chụp kiểm kê, heartbeat, nhật ký Agent, cảnh báo, lịch sử Ticket/SLA, dữ liệu bảo mật, phiên bản chính sách, bằng chứng và tệp xuất. Hỗ trợ giữ dữ liệu phục vụ yêu cầu pháp lý khi cần; xác định quy trình xuất/xóa dữ liệu khi kết thúc hợp đồng.
