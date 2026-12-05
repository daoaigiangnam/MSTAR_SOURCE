# 07 – IDENTITY, ACCESS, VAULT/PAM VÀ BẢO MẬT

## 1. Mục tiêu

Kiểm soát ai được truy cập hệ thống nào, của khách hàng nào, vì mục đích gì, trong thời gian bao lâu và ai đã phê duyệt. Phân hệ nghiệp vụ không thay thế một Vault/PAM chuyên dụng nếu cần session recording hoặc credential injection nâng cao.

## 2. Đối tượng

- Identity/User, Group, Role, Membership.
- Access Request.
- Access Policy.
- Approval.
- Account Record/Secret Reference.
- Privileged Session.
- Access Review.
- Credential Rotation.
- Emergency/Breach Access.
- Audit Event.

## 3. Quản lý danh mục tài khoản

Mỗi account record gồm Tenant, hệ thống đích, hostname/URL, account name/identifier, loại quyền, owner, custodian, purpose, approver, authorized staff/group, MFA requirement, secret reference, validity period, review date và trạng thái.

Không lưu password/API key/private key dạng rõ trong database nghiệp vụ, ticket, email, attachment hoặc log. Chỉ lưu secret reference tới Vault/KMS được phê duyệt.

## 4. Access Request

### Luồng
1. Staff tạo yêu cầu, chọn Tenant, system, account/role, purpose và thời hạn.
2. Hệ thống kiểm tra assignment, hợp đồng, policy và xung đột quyền.
3. Chủ sở hữu hệ thống/Customer Approver xem xét.
4. Security/Manager phê duyệt bổ sung nếu policy yêu cầu.
5. Cấp quyền tạm thời hoặc tạo session access.
6. Người dùng truy cập qua Vault/PAM hoặc quy trình kiểm soát.
7. Hết hạn thì thu hồi tự động hoặc tạo task thu hồi có xác minh.
8. Lưu access log và kết quả.

### Trạng thái
Draft → Submitted → Risk Review → Pending Approval → Approved → Provisioning → Active → Expired/Revoked/Rejected.

## 5. Access review

- Lập lịch theo mức độ rủi ro (ví dụ hàng quý/6 tháng) do policy quyết định.
- Owner rà soát user, quyền, mục đích, lần truy cập cuối và thời hạn.
- Decision: Keep, Modify, Revoke, Investigate.
- Quá hạn phải escalate.
- Quyền không còn cần thiết phải tạo task thu hồi.
- Lưu snapshot danh sách được rà soát và kết quả.

## 6. Emergency access (Break-glass)

Chỉ áp dụng khi có sự cố khẩn cấp và không thể chờ luồng thông thường. Cần reason, incident reference, thời gian giới hạn, thông báo, audit tăng cường và hậu kiểm bắt buộc. Không dùng emergency access để né quy trình thường xuyên.

## 7. Credential lifecycle

Create/Import → Validate Owner → Store in Vault → Grant Reference Access → Use → Rotate → Review → Revoke/Archive. Việc xoay vòng cần xác minh ứng dụng/hệ thống phụ thuộc để tránh gián đoạn.

## 8. Business rules

| ID | Quy tắc |
|---|---|
| BR-ACC-001 | Không lưu secret rõ trong DB nghiệp vụ |
| BR-ACC-002 | Mọi truy cập đặc quyền có purpose và authorization |
| BR-ACC-003 | Access có thời hạn và owner |
| BR-ACC-004 | Không tự phê duyệt yêu cầu của chính mình khi SoD áp dụng |
| BR-ACC-005 | Emergency access bắt buộc hậu kiểm |
| BR-ACC-006 | Hết hợp đồng/assignment phải rà soát quyền MSP |
| BR-ACC-007 | Secret rotation phải ghi kết quả, không ghi giá trị secret |
| BR-ACC-008 | MSP staff chỉ xem account thuộc Tenant được giao |
| BR-ACC-009 | Customer Admin quản lý quyền khách hàng theo policy riêng |
| BR-ACC-010 | Revoke phải xác minh ở hệ thống đích khi có thể |

## 9. Acceptance criteria

- Access request có approver, purpose, scope và expiry.
- Không hiển thị secret cho user không có quyền.
- Có access review và danh sách quyền cần thu hồi.
- Có audit cho truy cập, phê duyệt, rotation và revoke.
- Offboarding nhân sự/khách hàng tạo danh sách quyền cần rà soát.
