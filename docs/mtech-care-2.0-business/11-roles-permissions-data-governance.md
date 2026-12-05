# 11 – VAI TRÒ, PHÂN QUYỀN VÀ QUẢN TRỊ DỮ LIỆU

## 1. Mô hình phân quyền

Dùng kết hợp:
- RBAC: Role-Based Access Control – quyền theo vai trò.
- Scope: Platform, MSP Organization, Tenant, Legal Entity, Site, Department, Object.
- Relationship/Assignment: quan hệ nhân sự với khách hàng, Ticket, tài sản hoặc dịch vụ.
- Policy: điều kiện bổ sung như thời gian, trạng thái, mức độ nhạy cảm, phê duyệt.

Không dùng một role tên chung như Admin với toàn quyền mặc định. Tách quyền quản trị Platform, MSP và Customer.

## 2. Vai trò tham chiếu

### Platform
- Platform Owner: chủ sở hữu sản phẩm/chính sách nền tảng.
- Platform Administrator: cấu hình kỹ thuật Platform.
- Platform Support: hỗ trợ Tenant theo ticket/ủy quyền, không tự động có quyền đọc mọi dữ liệu.
- Template Publisher: quản lý thư viện template toàn nền tảng.

### MSP
- MSP Administrator: quản trị tổ chức MSP.
- Sales/Account Manager: hồ sơ khách hàng, quote và renewal pipeline.
- Contract Manager: hợp đồng, phụ lục và hiệu lực.
- Finance Viewer/Approver: dữ liệu thương mại được cấp.
- Service Manager: vận hành dịch vụ và SLA.
- IT Team Lead: phân công, giám sát nhóm.
- IT Engineer/Help Desk/Onsite: xử lý Ticket/Task theo assignment.
- Security Officer: policy, access review và incident ATTT.
- Vault Administrator: quản trị tích hợp Vault/PAM.
- Auditor: đọc hồ sơ/evidence theo phạm vi audit.

### Customer
- Customer Tenant Owner: quản trị cấp cao Tenant.
- Customer Admin: người dùng, đơn vị, Site và cấu hình Tenant.
- Customer Process Owner: quản lý quy trình.
- Customer Approver: phê duyệt yêu cầu theo phạm vi.
- Customer Asset Manager: quản lý tài sản.
- Customer User: tạo và theo dõi yêu cầu.
- Customer Auditor: xem bằng chứng được cấp.

## 3. Ma trận quyền khái quát

| Nghiệp vụ | MSP role | Customer role |
|---|---|---|
| Tenant provisioning | Platform/MSP Admin | Không |
| Hồ sơ khách hàng | Account Manager | Xem phần công bố |
| Hợp đồng/Quote | Contract/Sales/Finance | Contract Admin xem/yêu cầu |
| Renewal request | Sales/Contract | Contract Admin/Approver |
| Ticket | Service Manager/Engineer | User tạo/theo dõi |
| SLA policy | Service Manager | Xem cam kết |
| Process template gốc | Template Publisher | Đọc/chọn theo entitlement |
| Tenant process | MSP hỗ trợ theo ủy quyền | Process Admin/Owner |
| Asset | MSP theo assignment | Asset Manager |
| Vault secret | Theo PAM grant | Theo policy và quyền |
| ISMS/Risk | Security/Compliance | Tenant Owner/ISMS roles |
| KPI | Theo phạm vi quản lý | Tenant dashboard |
| Platform configuration | Platform Admin | Không |

Đây là ma trận khái quát; FRD phải định nghĩa quyền theo từng action: create, read, update, delete, approve, assign, export, publish, revoke.

## 4. Segregation of Duties (SoD)

Các xung đột cần kiểm soát:
- Người tạo yêu cầu không tự phê duyệt yêu cầu của mình trong trường hợp policy cấm.
- Người triển khai Change rủi ro cao không đồng thời là approver duy nhất.
- Người xử lý CAPA không tự xác minh hiệu lực nếu yêu cầu độc lập.
- Người quản trị Vault không mặc nhiên có quyền sử dụng secret.
- MSP staff không vừa thay đổi hợp đồng vừa tự phê duyệt thương mại nếu vượt hạn mức.
- Customer User không được tự nâng quyền thành Customer Admin.

Có cơ chế delegation có thời hạn, audit và không vượt cấp quyền của người ủy quyền.

## 5. Audit log

Ghi tối thiểu:
- Actor/user/service account.
- Tenant/scope.
- Action, object type, object ID.
- Timestamp/timezone.
- Before/after hoặc change summary phù hợp.
- Source IP/device/session khi chính sách cho phép.
- Reason/ticket/approval reference.
- Result/success/failure.

Không ghi password, token, private key hoặc secret vào audit log. Log bảo mật phải chống sửa/xóa trái phép và có retention policy.

## 6. Data governance

### Phân loại tham chiếu
- Public.
- Internal.
- Confidential.
- Restricted/Highly Sensitive.

### Quy tắc
- Có data owner và purpose.
- Thu thập tối thiểu, chính xác và có nguồn.
- Xác định retention, legal hold, export và deletion.
- Phân quyền file và report giống dữ liệu gốc.
- Dữ liệu cá nhân cần rà soát căn cứ xử lý, thông báo và quyền chủ thể theo pháp luật áp dụng.
- Khi offboarding phải có quy trình export, bàn giao, xóa/ẩn danh theo hợp đồng và pháp luật.
- Test/staging không dùng dữ liệu production thật nếu chưa được bảo vệ/ẩn danh phù hợp.

## 7. Quản trị dữ liệu đa khách hàng

Tenant context phải xuyên suốt:
- API và backend authorization.
- Database access/query scope.
- Search index.
- Cache key.
- Queue/background job.
- Object storage/file link.
- Notification.
- Analytics/reporting.
- AI retrieval/vector index.
- Backup/restore/export.

Kiểm thử cross-tenant cần bao gồm đọc, ghi, sửa, xóa, tìm kiếm, export, file access, report drill-down, notification recipient và AI prompt injection.

## 8. Acceptance criteria

- Có role và permission matrix chi tiết.
- Không cấp quyền toàn cục chỉ vì tên role Admin.
- SoD được áp dụng cho workflow quan trọng.
- Audit log đủ truy vết và không chứa secret.
- Retention/export/deletion được định nghĩa.
- Kiểm thử cross-tenant ở tất cả lớp dữ liệu.
