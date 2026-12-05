# 03 – ITSM VÀ SERVICE DESK

## 1. Mục tiêu

Tập trung mọi yêu cầu hỗ trợ vào một quy trình có mã theo dõi, người chịu trách nhiệm, mức ưu tiên, SLA, lịch sử trao đổi, kết quả và đánh giá. Hỗ trợ cả vận hành nội bộ MSP và kênh tự phục vụ của khách hàng.

## 2. Phân loại bản ghi

| Loại | Mục đích | Ví dụ |
|---|---|---|
| Incident | Khôi phục dịch vụ bị gián đoạn/suy giảm | Mất mạng, email lỗi, server down |
| Service Request | Yêu cầu dịch vụ tiêu chuẩn | Cấp user, cài phần mềm, cấp laptop |
| Problem | Điều tra nguyên nhân gốc của một/nhiều Incident | Lỗi VPN tái diễn |
| Change | Thay đổi có kiểm soát đối với môi trường IT | Đổi VLAN, nâng cấp server |
| Task/Work Item | Công việc vận hành không nhất thiết phát sinh từ khách hàng | Kiểm kê định kỳ, bảo trì |
| Major Incident | Incident có mức độ ảnh hưởng lớn, cần điều phối đặc biệt | Mất dịch vụ diện rộng |

Một Ticket là bản ghi điều phối; loại nghiệp vụ quyết định quy trình, trường dữ liệu, SLA và phê duyệt. Không dùng một trạng thái chung để thay thế toàn bộ lifecycle chuyên biệt.

## 3. Kênh tiếp nhận

- Customer Portal.
- Email-to-Ticket.
- Hotline/call center (nhân viên tạo Ticket thay khách hàng).
- Chat/Omni-channel qua connector.
- Monitoring event tạo Incident theo rule.
- MSP staff tạo Ticket/Task nội bộ.
- API tích hợp từ hệ thống khác.

Mọi kênh phải chuẩn hóa thành bản ghi có Tenant, requester, source channel, timestamp, category và ownership. Nếu chưa xác định được khách hàng, đưa vào hàng đợi Unmatched để xác minh, không tự gán tùy tiện.

## 4. Trường dữ liệu Ticket

### Bắt buộc ở mức lõi

- Ticket ID/Number, Tenant, Customer, Site.
- Type, Category, Subcategory, Service.
- Requester, affected user, contact.
- Subject, description, impact, urgency, priority.
- Status, assignment group, assignee.
- Source channel, created time, updated time.
- SLA policy, response due, resolution due.
- Related Contract/Entitlement (nếu áp dụng).
- Related Asset/CI/Incident/Problem/Change.
- Public conversation, internal note, attachment.
- Resolution code, resolution summary, closure time.

Trường riêng theo loại Ticket có thể mở rộng qua form schema; không bắt mọi loại phải nhập tất cả trường.

## 5. Incident Management

### Luồng chính

1. Tiếp nhận qua kênh.
2. Xác thực Tenant, requester và phạm vi dịch vụ.
3. Phân loại dịch vụ, Site, CI và mức ảnh hưởng.
4. Tính impact, urgency, priority.
5. Tính SLA theo lịch áp dụng.
6. Phân công hàng đợi/nhóm/kỹ thuật viên.
7. Chẩn đoán, ghi nhận hoạt động và cập nhật khách hàng.
8. Nếu cần, chuyển cấp hoặc khai báo Major Incident.
9. Khôi phục dịch vụ, kiểm tra với người dùng.
10. Ghi resolution code và nguyên nhân sơ bộ.
11. Khách hàng xác nhận/đánh giá hoặc đóng theo chính sách.
12. Nếu tái diễn, liên kết Problem.
13. Cập nhật Knowledge Base khi phù hợp.

### Trạng thái tham chiếu

New → Triage → Assigned → In Progress → Pending Customer / Pending Vendor / Pending Approval → Resolved → Closed.

Reopened là chuyển trạng thái hợp lệ từ Resolved/Closed theo cửa sổ và quyền được cấu hình. Mọi trạng thái Pending phải có reason, owner và điều kiện resume.

### Major Incident

- Kích hoạt theo ngưỡng impact, số người/dịch vụ bị ảnh hưởng hoặc rule.
- Chỉ định Incident Commander/điều phối viên.
- Mở kênh cập nhật nội bộ và thông báo khách hàng theo mẫu.
- Ghi timeline, quyết định, workaround, khôi phục và xác nhận.
- Tổ chức post-incident review, RCA và action items.
- Không công khai ghi chú nội bộ/đánh giá nguyên nhân chưa xác minh.

## 6. Service Request Management

- Catalog định nghĩa loại yêu cầu chuẩn, điều kiện, form, SLA, approver và fulfillment task.
- Request có thể sinh một hoặc nhiều task cho các nhóm.
- Ví dụ: tạo tài khoản gồm xác nhận quản lý, tạo identity, gán license, cấu hình MFA, gửi hướng dẫn và xác nhận.
- Yêu cầu có thể tự động hoàn tất khi các task con hoàn tất, nhưng phải kiểm tra bước xác nhận bắt buộc.
- Request ngoài catalog có thể chuyển thành yêu cầu tùy chỉnh hoặc Incident nếu bản chất là sự cố.

## 7. Problem Management

- Tạo Problem từ Incident lặp lại, Major Incident hoặc phân tích chủ động.
- Ghi nhận symptoms, affected CI/services, workaround, root cause, known error.
- Liên kết Incident liên quan.
- Tạo action để xử lý nguyên nhân.
- Đánh giá hiệu lực và đóng Problem.
- Không đóng Problem chỉ vì Incident tạm thời đã khôi phục.

Trạng thái tham chiếu: New → Investigation → Root Cause Identified → Known Error / Workaround → Fix Planned → Resolved → Closed.

## 8. Change Management

### Phân loại

- Standard Change: đã được đánh giá trước, lặp lại, rủi ro thấp, có runbook được duyệt.
- Normal Change: cần đánh giá ảnh hưởng/rủi ro và phê duyệt.
- Emergency Change: xử lý khẩn cấp; có cơ chế phê duyệt khẩn và hậu kiểm.

### Luồng

Request for Change → Impact/Risk Assessment → Schedule → Approval → Implementation Plan → Execute → Test/Validation → Close/Review.

Mỗi Change phải có:
- Mục tiêu, phạm vi, CI/service ảnh hưởng.
- Lý do, rủi ro, tác động, downtime.
- Kế hoạch triển khai, người thực hiện.
- Kế hoạch backup/rollback.
- Cửa sổ bảo trì, thông báo.
- Kết quả kiểm thử, bằng chứng và người xác nhận.

Không cho phép người yêu cầu tự phê duyệt Change rủi ro cao nếu chính sách yêu cầu phân tách nhiệm vụ.

## 9. Task và Work Item

Dùng cho công việc có thể tính tải và KPI nhưng không phải lúc nào cũng là Ticket khách hàng. Ví dụ: bảo trì định kỳ, audit, kiểm kê, triển khai dự án, xử lý cảnh báo nội bộ.

Trường dữ liệu: Work Item Type, catalog, coefficient/effort estimate, owner, due date, status, linked customer/project/asset, evidence, actual effort. Hệ số KPI phải có phiên bản và chủ sở hữu; không tự suy diễn từ priority Ticket.

## 10. SLA Engine

### Thành phần SLA

- Response target.
- Update target (nếu có).
- Resolution target.
- Business calendar/time zone.
- Priority mapping.
- Pause conditions.
- Escalation levels.
- Exclusion rules.

SLA được xác định từ hợp đồng/Service Instance/Service Catalog và priority tại thời điểm áp dụng. Phải lưu snapshot policy/version để khi chính sách đổi không làm sai lịch sử.

### Priority matrix

Priority được suy ra từ Impact × Urgency theo ma trận cấu hình. Ví dụ P1/P2/P3/P4; tên và thời hạn thực tế phải được khách hàng/MSP thống nhất.

### Quy tắc tính thời gian

- Chỉ tính trong lịch làm việc của SLA trừ khi gói 24x7.
- Tạm dừng chỉ ở trạng thái và lý do được phép.
- Không xóa thời gian đã tiêu thụ khi đổi assignee.
- Chuyển mức ưu tiên phải ghi người thay đổi, lý do và tác động đến SLA theo policy.
- Lưu cả target, actual, paused duration, breach flag và breach reason.

## 11. Giao tiếp và thông báo

- Public reply: khách hàng nhìn thấy.
- Internal note: chỉ nhân sự MSP/role được phép.
- System event: tự động, có actor system.
- Template notification theo loại sự kiện, ngôn ngữ và Tenant.
- Không gửi secret hoặc thông tin đặc quyền trong email/chat.
- Thông báo không thay thế Ticket làm nguồn ghi nhận chính thức.

## 12. CSAT và chất lượng

Sau khi Resolved/Closed, khách hàng có thể đánh giá theo thang điểm và nhận xét. Cần lưu survey version, respondent, response time, score và comment. Cho phép cấu hình tỷ lệ gửi khảo sát và tránh spam. CSAT phải phân biệt tỷ lệ phản hồi với điểm trung bình; không dùng một mình để đánh giá hiệu suất nhân viên.

## 13. Business rules quan trọng

| ID | Quy tắc |
|---|---|
| BR-ITSM-001 | Mỗi Ticket có Tenant và số định danh duy nhất |
| BR-ITSM-002 | Requester phải được xác thực hoặc được nhân viên ghi nhận nguồn tiếp nhận |
| BR-ITSM-003 | Ticket có dịch vụ phải kiểm tra entitlement/SLA phù hợp |
| BR-ITSM-004 | Internal note không được hiển thị trên Portal khách hàng |
| BR-ITSM-005 | Mọi thay đổi priority/assignee/status đều có audit |
| BR-ITSM-006 | Pending phải có reason và owner |
| BR-ITSM-007 | Chỉ trạng thái đủ điều kiện mới cho phép resolve/close |
| BR-ITSM-008 | Major Incident phải có timeline và post-incident review |
| BR-ITSM-009 | Change phải có risk/approval/rollback theo loại |
| BR-ITSM-010 | SLA dùng calendar/policy snapshot tại thời điểm áp dụng |
| BR-ITSM-011 | Không tự đóng Ticket khi còn task/approval bắt buộc |
| BR-ITSM-012 | Reopen phải ghi lý do và nằm trong policy cho phép |

## 14. Báo cáo

- Ticket volume theo Tenant, dịch vụ, loại, kênh, nhóm và assignee.
- SLA response/resolution, breach rate, pause time.
- Backlog, aging, reopened, first contact resolution.
- Major Incident và RCA/action status.
- Change success/failure/emergency ratio.
- Work Item theo loại, effort và overdue.
- CSAT score và response rate.

## 15. Acceptance criteria

- Ticket đi qua lifecycle đúng loại và phân quyền.
- SLA tính chính xác theo business calendar, priority và pause rules.
- Customer chỉ thấy public conversation và dữ liệu của Tenant.
- Major Incident, Problem và Change liên kết được với CI/Ticket.
- Audit đầy đủ các thay đổi quan trọng.
- Báo cáo đối chiếu được với dữ liệu Ticket nguồn.
