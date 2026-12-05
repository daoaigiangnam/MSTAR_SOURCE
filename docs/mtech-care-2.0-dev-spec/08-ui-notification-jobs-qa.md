# 08 – UI, NOTIFICATION, BACKGROUND JOBS VÀ QA

## 1. Screen inventory tối thiểu

| Module | Screen | Mục đích | Actions chính |
|---|---|---|---|
| Platform | Tenant List/Detail | Provisioning, cấu hình, lifecycle | Create, view, suspend, resume |
| Identity | User & Role Management | Membership, invitation, quyền | Invite, assign, revoke |
| MSP | Customer 360 | Hồ sơ và lịch sử khách hàng | Create, edit, view |
| Commercial | Contract List/Detail | Hợp đồng, phụ lục, dịch vụ | Draft, review, approve |
| Portal | My Contracts/Renewal | Khách hàng xem và yêu cầu gia hạn | Request renewal, view status |
| Service | Ticket Queue | Điều phối Ticket | Assign, transition, reply |
| Service | Ticket Detail | Xử lý đầu-cuối | Worklog, resolve, reopen |
| Admin | SLA Configuration | Lịch, priority, target | Configure, version, publish |
| Process | Template Library | Chọn quy trình mẫu | Search, preview, adopt |
| Process | Process Designer | Cấu hình quy trình Tenant | Edit, validate, submit, publish |
| Process | Workflow Inbox | Việc chờ xử lý/phê duyệt | Complete, approve, reject |
| ITAM | Asset Register | Quản lý tài sản | Create, assign, transfer |
| ITAM | Inventory Session | Kiểm kê/đối chiếu | Scan, reconcile, approve |
| Monitoring | Alert Console | Điều phối cảnh báo | Acknowledge, suppress, resolve |
| Security | Access Requests | Quyền đặc quyền | Request, approve, revoke |
| Governance | Risk/Audit/CAPA | Quản trị kiểm soát | Assess, finding, verify |
| Analytics | Dashboard | KPI theo vai trò | Filter, drill-down, export |
| AI | Support Assistant | Tìm kiếm/hỗ trợ | Ask, create draft, feedback |

## 2. Screen behavior rules

- List screen phải có pagination server-side, filter, sort allowlist, empty/loading/error state.
- Detail screen hiển thị status, owner, timestamps, activity timeline và actions theo permission/state.
- Form hiển thị required marker, validation tại field và summary lỗi.
- Destructive action yêu cầu confirmation và reason nếu cần.
- Không chỉ disable nút ở frontend; backend phải kiểm tra lại.
- Không đưa internal note, cost, secret hoặc data ngoài Tenant vào client payload.
- Mọi action bất đồng bộ hiển thị trạng thái Processing/Success/Failed và request reference.

## 3. Notification catalog

| Event | Recipient | Kênh | Nội dung |
|---|---|---|---|
| InvitationCreated | Invitee | Email | Link mời, hạn sử dụng |
| ContractExpiring | Contract Admin/Owner | Email/Portal | Hợp đồng sắp hết hạn |
| RenewalSubmitted | Account Manager | In-app/Email | Yêu cầu mới |
| RenewalStatusChanged | Customer requester | Portal/Email | Trạng thái gia hạn |
| TicketCreated | Requester/Queue | Portal/Email | Mã Ticket |
| TicketAssigned | Assignee | In-app | Ticket được giao |
| SLADueSoon/Breached | Team Lead/Manager | In-app/Email | Cảnh báo SLA |
| ApprovalPending | Approver | In-app/Email | Việc chờ duyệt |
| WorkflowTaskAssigned | Assignee | In-app | Task quy trình |
| AssetAssigned | Recipient/Asset Manager | Email/Portal | Bàn giao tài sản |
| AlertTriggered | On-call group | In-app/connector | Cảnh báo |
| AccessGrantExpiring | Requester/Owner | In-app | Quyền sắp hết hạn |
| CAPAOverdue | Owner/Manager | In-app/Email | CAPA quá hạn |

Notification template hỗ trợ language, Tenant branding, variable allowlist và deep link authorization. Không đưa secret vào nội dung.

## 4. Background jobs catalog

- TenantProvisioningJob
- ContractExpiryScanJob
- RenewalReminderJob
- RenewalEscalationJob
- EntitlementActivationJob
- SLAClock/SLABreachJob
- PendingCustomerReminderJob
- AutoCloseTicketJob (nếu policy cho phép)
- WorkflowTimeoutJob
- ConnectorSyncJob
- EventCorrelationJob
- AgentStaleDetectionJob
- AccessExpiry/RevokeJob
- AccessReviewReminderJob
- CAPAOverdueJob
- KPIAggregationJob
- ReportExportJob
- DataRetention/DeletionJob (controlled approval)

Mỗi job phải có tenant context, idempotency, retry, timeout, error visibility, dead-letter và audit khi thực hiện thay đổi quan trọng.

## 5. QA test layers

### Unit
Business rules, state transitions, validation, SLA calculation, entitlement, KPI formula, workflow conditions.

### Integration
DB transaction, queue/outbox, email, Vault adapter, monitoring connector, object storage, identity provider.

### API
Authentication, authorization, Tenant scope, schema validation, error contract, rate limit, idempotency.

### UI
Role-based visibility, form validation, status/action, loading/error/empty state, responsive.

### Security
IDOR/BOLA, privilege escalation, cross-tenant leakage, SSRF, webhook replay, file access, secret leakage, prompt injection.

### E2E
Onboarding customer; Ticket with SLA; self-service renewal; template adoption; asset assignment; event-to-incident; privileged access; audit/CAPA.

## 6. Minimum test data

- Tenant A and Tenant B.
- User with roles: Platform Admin, MSP Engineer, MSP Manager, Customer Admin, Customer User, Approver, Auditor.
- Contract active, expiring, expired, terminated.
- Service with entitlement and without entitlement.
- Ticket in every major state and priority.
- Published template v1 and v2; Tenant customization.
- Asset in stock, assigned, repair, disposed.
- Connector valid, invalid, degraded.
- Access request approved/rejected/expired.
- Risk accepted/open; CAPA overdue/effective.
- Knowledge published/draft/archived.

## 7. Release gate

Không release khi:
- Có critical/high vulnerability chưa được chấp nhận chính thức.
- Cross-tenant isolation test fail.
- Có secret leakage.
- Migration không rollback/recovery plan.
- Background jobs có thể tạo duplicate destructive action.
- Audit không ghi được thao tác đặc quyền.
- Backup/restore chưa kiểm chứng theo target đã phê duyệt.
- UAT critical path chưa đạt.

## 8. Definition of Done theo Story

- Acceptance criteria được QA xác nhận.
- Unit/integration/API tests cập nhật.
- Permission và Tenant isolation test pass.
- Error states và audit hoàn chỉnh.
- API docs và UI behavior cập nhật.
- Không có secret trong log/response.
- Migration/rollback được review.
- User guide/release note cập nhật khi cần.
