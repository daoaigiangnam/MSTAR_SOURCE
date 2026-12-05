# 04 – THƯ VIỆN QUY TRÌNH CHUẨN VÀ WORKFLOW

## 1. Mục tiêu

Cung cấp bộ quy trình vận hành chuẩn để doanh nghiệp có thể áp dụng ngay, kể cả chưa có quy trình chính thức. M-Tech Care cung cấp template; khách hàng chọn, tùy chỉnh và vận hành trên dữ liệu riêng. Không đồng nhất việc có template với việc đã tuân thủ hoặc đạt chứng nhận.

## 2. Các loại tài sản quy trình

- Process Template: mẫu do Platform/MSP quản trị.
- Template Version: phiên bản bất biến đã phát hành.
- Tenant Process: bản khách hàng tạo từ template hoặc tự xây.
- Process Version: phiên bản quy trình đã ban hành trong Tenant.
- Form Definition: cấu trúc biểu mẫu.
- Checklist Definition: danh sách kiểm tra.
- Workflow Definition: các bước, điều kiện, nhánh và hành động.
- Workflow Instance: một lần chạy.
- Task/Approval: nhiệm vụ và yêu cầu phê duyệt.
- Evidence: bằng chứng thực hiện.
- Process Review: đánh giá hiệu lực và cải tiến.

## 3. Phân lớp thư viện

1. **Core templates:** quy trình chung cho ITSM, ITAM, access, backup, change, security.
2. **Industry templates:** mẫu tham khảo theo lĩnh vực như văn phòng, giáo dục, bán lẻ, sản xuất; phải thẩm định trước khi phát hành.
3. **Customer-specific processes:** quy trình do Tenant tự tạo hoặc tùy chỉnh.
4. **MSP internal processes:** quy trình vận hành nội bộ M-Techcare, không chia sẻ cho khách hàng nếu chưa được phép.

Template dùng chung chỉ chứa cấu trúc, nội dung hướng dẫn và trường mẫu; không chứa dữ liệu thực thi hay thông tin nhận diện khách hàng.

## 4. Cấu trúc một Process Template

Mỗi template phải có:
- Template Code, title, description, category.
- Purpose, scope, applicability, exclusions.
- Owner, author, reviewer, approver.
- Version, status, effective date, review date.
- Trigger, preconditions, inputs.
- Roles/RACI.
- Steps, decision branches, timeout/escalation.
- Form fields, validation, checklist.
- Required approvals.
- Outputs, evidence and records.
- Risks/controls and related policies.
- KPI/measurement.
- References and change history.

## 5. Quy trình khách hàng áp dụng template

1. Customer Process Admin mở thư viện được cấp quyền.
2. Tìm kiếm theo nhóm, mục tiêu, mức độ phức tạp.
3. Xem nội dung, điều kiện áp dụng và phiên bản.
4. Chọn “Áp dụng cho tổ chức”.
5. Hệ thống clone cấu trúc thành Tenant Process, không clone dữ liệu khách hàng khác.
6. Khách hàng cấu hình bộ phận, vai trò, người phê duyệt, SLA, form và checklist.
7. Chạy thử ở Draft/Test.
8. Process Owner rà soát, Approver ban hành.
9. Workflow Instance mới dùng phiên bản đã ban hành.
10. Định kỳ xem xét hiệu lực và cập nhật.

## 6. Quản lý phiên bản

- Template đã Published không được sửa trực tiếp; thay đổi tạo version mới.
- Tenant Process giữ liên kết tới template nguồn/version để biết nguồn gốc.
- Tenant có thể tùy chỉnh sâu; cập nhật template không ghi đè tự động.
- Hệ thống cung cấp diff giữa version mới và version đang dùng.
- Khách hàng quyết định Ignore, Review, Test, Adopt hoặc Customize.
- Workflow Instance đang chạy phải tiếp tục theo version đã khởi tạo, trừ khi có migration được kiểm soát.
- Version đã dùng trong hồ sơ hoàn tất phải được giữ để phục vụ audit.

## 7. Workflow Builder

### Thành phần

- Start trigger: manual, schedule, event, Ticket state, webhook.
- Task: công việc của một role/user/team.
- Approval: phê duyệt một hoặc nhiều cấp.
- Condition: điều kiện rẽ nhánh.
- Parallel branch: các bước song song.
- Wait: chờ thời điểm/sự kiện.
- Notification: thông báo.
- Integration action: gọi connector được allowlist.
- Form: thu thập dữ liệu.
- Evidence step: bắt buộc đính kèm/ghi nhận bằng chứng.
- End: hoàn tất, từ chối, hủy hoặc timeout.

### Quy tắc thiết kế

- Mọi workflow phải có owner, version và trạng thái.
- Không cho publish nếu thiếu start/end, nhánh không hợp lệ hoặc role chưa được ánh xạ.
- Approval phải xác định approver source và delegation rule.
- Timeout phải có hành động/escalation rõ ràng.
- Không cho workflow gọi lệnh tùy ý hoặc truy cập secret trực tiếp.
- Integration action phải qua connector có quyền và audit.
- Workflow không được vượt quyền người khởi tạo hoặc Tenant.

## 8. Form Builder

Hỗ trợ text, number, date/time, select, multi-select, user, department, asset/CI, file, checkbox, signature/acknowledgement nếu được phê duyệt. Mỗi field có label, type, required, validation, visibility rule, default, help text và data classification.

Không cho phép form công khai thu thập mật khẩu hoặc secret. Thông tin nhạy cảm phải dùng Vault workflow chuyên biệt.

## 9. Approval Engine

- Approval theo một người, một trong nhóm, tất cả thành viên hoặc theo thứ tự.
- Delegation có thời hạn và audit.
- Approver không được tự phê duyệt yêu cầu của chính mình nếu policy SoD cấm.
- Có thể approve, reject, request changes, delegate.
- Reject phải có reason.
- Thay đổi nội dung trọng yếu sau approval phải invalidation hoặc re-approval.
- Quá hạn phải escalate; không tự hiểu im lặng là đồng ý.

## 10. Danh mục quy trình mẫu ban đầu

| Mã | Quy trình | Trigger | Đầu ra chính |
|---|---|---|---|
| PROC-IT-001 | Tiếp nhận và xử lý yêu cầu IT | User gửi yêu cầu | Ticket hoàn tất |
| PROC-IT-002 | Onboarding nhân viên | HR thông báo nhân sự mới | Tài khoản/thiết bị được cấp |
| PROC-IT-003 | Offboarding nhân viên | HR xác nhận nghỉ việc | Quyền thu hồi, tài sản bàn giao |
| PROC-IT-004 | Cấp/thay đổi quyền truy cập | Yêu cầu quyền | Quyền được phê duyệt và cấp |
| PROC-IT-005 | Bàn giao thiết bị | Cấp/điều chuyển tài sản | Biên bản bàn giao |
| PROC-IT-006 | Kiểm kê tài sản | Lịch định kỳ | Kết quả kiểm kê |
| PROC-IT-007 | Quản lý sự cố | Incident phát sinh | Khôi phục và RCA nếu cần |
| PROC-IT-008 | Quản lý thay đổi | RFC | Change được kiểm soát |
| PROC-IT-009 | Backup và kiểm tra backup | Lịch/trigger | Log và kết quả kiểm tra |
| PROC-IT-010 | Khôi phục dữ liệu | Yêu cầu restore | Biên bản restore |
| PROC-IT-011 | Bảo trì hạ tầng | Lịch bảo trì | Checklist và kết quả |
| PROC-SEC-001 | Báo cáo sự cố ATTT | Security event | Incident và action |
| PROC-SEC-002 | Rà soát quyền định kỳ | Lịch | Access review |
| PROC-SEC-003 | Quản lý lỗ hổng/bản vá | Finding | Remediation evidence |
| PROC-GOV-001 | Đánh giá nội bộ | Audit plan | Finding và CAPA |
| PROC-VEN-001 | Đánh giá nhà cung cấp | Onboarding/review | Vendor assessment |

## 11. Business rules

| ID | Quy tắc |
|---|---|
| BR-WF-001 | Template published là bản version bất biến |
| BR-WF-002 | Tenant Process luôn thuộc một Tenant cụ thể |
| BR-WF-003 | Clone template không sao chép instance/evidence của Tenant khác |
| BR-WF-004 | Workflow Instance lưu snapshot version đã chạy |
| BR-WF-005 | Template update không tự thay đổi workflow đang chạy |
| BR-WF-006 | Approval phải có approver, decision, time và reason khi từ chối |
| BR-WF-007 | Thay đổi nội dung quan trọng sau phê duyệt phải tái phê duyệt |
| BR-WF-008 | Workflow chỉ gọi connector/action đã được allowlist |
| BR-WF-009 | Customer Admin chỉ ban hành quy trình trong Tenant mình |
| BR-WF-010 | Evidence có classification, owner, access policy và retention |

## 12. Acceptance criteria

- Có thư viện template và tìm kiếm/lọc.
- Tenant clone template thành bản riêng.
- Tenant cấu hình role, form, SLA và approval.
- Publish/retire có version và audit.
- Workflow instance giữ đúng version.
- Có thể xem lịch sử, trạng thái, task, approval và evidence.
- Kiểm thử đảm bảo Tenant A không đọc được process/evidence của Tenant B.
