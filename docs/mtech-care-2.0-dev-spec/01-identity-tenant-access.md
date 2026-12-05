# 01 – IDENTITY, TENANT, MEMBERSHIP VÀ AUTHORIZATION

## 1. Phạm vi

Đăng nhập, danh tính, tổ chức, Tenant, membership, role, permission, invitation, session, MFA và audit. Đây là domain nền tảng; mọi module khác phụ thuộc.

## 2. Logical entities

### User
- id, email/username, display_name, phone, locale, timezone.
- status: Invited, Active, Locked, Disabled.
- auth_provider, last_login_at, password_changed_at (nếu local auth).
- Không lưu plaintext password; credential hash theo chuẩn được chọn.

### Organization
- id, organization_type (Platform/MSP/Customer), legal_name, display_name, status.

### Tenant
- id, tenant_code, name, status, timezone, locale, data_region, plan_id.
- status: Draft, Provisioning, Active, Suspended, Offboarding, Archived.

### Membership
- id, user_id, tenant_id, status, joined_at, expires_at.
- Một user có thể có nhiều membership nếu mô hình cho phép.
- Membership revoked/expired không được cấp quyền.

### Role / Permission
- Role là tập permission; role assignment có scope.
- Permission theo format domain.resource.action, ví dụ ticket.ticket.read.
- Role assignment có assigned_by, assigned_at, expires_at, scope.

### Invitation
- id, email, tenant_id, invited_role, token_hash, expires_at, accepted_at, invited_by, status.

## 3. Use case: tạo Tenant

Actor: Platform Administrator hoặc MSP Provisioning role.

Preconditions:
- Actor có tenant.create.
- Customer account tồn tại nếu Tenant được tạo cho khách hàng.
- Plan/feature set được chọn hợp lệ.

Flow:
1. Nhập tenant name/code, timezone, locale, plan.
2. Server kiểm tra quyền và unique code.
3. Tạo Tenant ở Draft/Provisioning.
4. Khởi tạo cấu hình mặc định và storage namespace.
5. Tạo audit event.
6. Tạo task provisioning nếu cần bất đồng bộ.
7. Chỉ chuyển Active khi provisioning health check đạt.
8. Gửi thông báo cho người tạo.

Exception:
- Code trùng → 409 TENANT_CODE_EXISTS.
- Plan không hợp lệ → 422 INVALID_PLAN.
- Provisioning lỗi → giữ trạng thái lỗi có thể retry; không đánh dấu Active.

## 4. Use case: mời Customer Admin

1. Customer Admin/authorized MSP user nhập email, role, scope.
2. Server kiểm tra người mời có user.invite và role assignment không vượt quyền của họ.
3. Kiểm tra email/membership đã tồn tại.
4. Tạo invitation token ngẫu nhiên; chỉ lưu hash.
5. Gửi email có thời hạn.
6. Người nhận mở link, xác thực email/identity.
7. Accept invitation tạo membership và role assignment.
8. Token dùng một lần; sau accept/expire/revoke không dùng lại được.

## 5. Authentication

Các phương thức cần quyết định ở GĐ0: local login, SSO OIDC/SAML, Microsoft Entra, Google Workspace. Không hard-code một provider.

Luồng:
- Login → credential/provider verification → MFA policy → create session/token → audit.
- Failed login phải rate-limit và có lockout/risk policy.
- Logout revoke session/refresh token.
- Password reset token one-time, expiring, không tiết lộ email tồn tại.
- Session idle/absolute timeout theo policy.

## 6. Authorization model

Quyền hiệu lực = User active + Membership active + Role permission + Scope match + Object relationship + Policy conditions.

Ví dụ:
- engineer có ticket.ticket.read và ticket.ticket.update.
- Chỉ được cập nhật Ticket Tenant được gán hoặc thuộc team scope.
- MSP Service Manager có quyền nhiều Tenant nhưng chỉ các account được phân công.
- Platform Admin không mặc định đọc nội dung Ticket/secret khách hàng.
- Customer Admin không thể cấp role Platform/MSP.

## 7. Permission catalog tham chiếu

| Permission | Mô tả |
|---|---|
| tenant.read/create/update/suspend | Quản lý Tenant |
| user.invite/read/update/disable | Quản lý người dùng |
| role.assign/revoke | Gán/thu hồi role |
| customer.read/update | Hồ sơ khách hàng |
| contract.read/create/update/approve | Hợp đồng |
| ticket.read/create/update/assign/transition | Ticket |
| process.template.read/publish | Thư viện mẫu |
| process.tenant.manage/publish | Quy trình Tenant |
| asset.read/create/update/transfer | Tài sản |
| access.request/create/approve/revoke | Yêu cầu quyền |
| report.view/export | Báo cáo |

Danh mục cuối phải đầy đủ theo từng action; không chỉ dùng CRUD chung.

## 8. Tenant lifecycle

| Transition | Actor | Preconditions | Side effects |
|---|---|---|---|
| Draft → Provisioning | Provisioning Admin | Customer/plan hợp lệ | tạo namespace/config |
| Provisioning → Active | System/Admin | health checks đạt | gửi welcome |
| Active → Suspended | Authorized Admin | reason, approval nếu cần | chặn hoạt động theo policy |
| Suspended → Active | Authorized Admin | issue được xử lý | mở lại theo kiểm tra |
| Active → Offboarding | Contract/Customer process | ngày chấm dứt và plan | tạo checklist bàn giao |
| Offboarding → Archived | Authorized Admin | export/retention tasks hoàn tất | khóa truy cập |

Suspended không đồng nghĩa xóa dữ liệu. Archived không được hiểu là xóa vật lý ngay.

## 9. Screen requirements

### Tenant list
Filter: status, plan, customer, created date. Columns: code, name, customer, status, plan, user count, created date. Actions theo quyền: view, edit, suspend, resume, offboard.

### Tenant detail
Tabs: Overview, Organization, Users, Roles, Features, Integrations, Audit, Data lifecycle. Sensitive settings chỉ role được phép xem/sửa.

### User management
Search, invite, resend invitation, disable, revoke sessions, assign role/scope, expiry, access history.

## 10. API contract tham chiếu

- POST /api/v1/tenants
- GET /api/v1/tenants
- GET /api/v1/tenants/{tenantId}
- PATCH /api/v1/tenants/{tenantId}
- POST /api/v1/tenants/{tenantId}/suspend
- POST /api/v1/tenants/{tenantId}/resume
- POST /api/v1/tenants/{tenantId}/users/invitations
- POST /api/v1/invitations/{token}/accept
- POST /api/v1/tenants/{tenantId}/memberships/{membershipId}/roles
- DELETE /api/v1/tenants/{tenantId}/memberships/{membershipId}/roles/{roleId}

## 11. Audit events

TenantCreated, TenantProvisioningStarted, TenantActivated, TenantSuspended, TenantResumed, UserInvited, InvitationAccepted, MembershipRevoked, RoleAssigned, RoleRevoked, SessionRevoked, LoginSucceeded, LoginFailed.

## 12. Acceptance tests

- User Tenant A không đọc/ghi Tenant B dù biết ID.
- Customer Admin không thể tự cấp Platform Admin.
- MSP Engineer chỉ truy cập khách hàng được assignment.
- Invitation hết hạn/dùng lại bị từ chối.
- Role assignment hết hạn không còn quyền.
- Suspend chặn hoạt động theo policy nhưng không xóa dữ liệu.
- Tất cả thay đổi role/Tenant đều audit.
