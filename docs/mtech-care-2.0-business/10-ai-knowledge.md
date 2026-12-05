# 10 – KNOWLEDGE MANAGEMENT VÀ AI SUPPORT AGENT

## 1. Mục tiêu

Giúp người dùng tự xử lý vấn đề phổ biến, giúp kỹ thuật viên tìm kiếm tri thức và hỗ trợ phân loại/tóm tắt Ticket. AI là trợ lý, không phải người tự quyết định nghiệp vụ hoặc tự thực hiện hành động đặc quyền.

## 2. Knowledge Base

### Loại nội dung
- Public knowledge: nội dung công khai cho user được phép.
- Tenant knowledge: hướng dẫn riêng của một khách hàng.
- MSP internal knowledge: runbook nội bộ chỉ nhân viên được quyền xem.
- Process guidance: hướng dẫn sử dụng quy trình và biểu mẫu.
- Known Error / Workaround: lỗi đã biết và cách xử lý tạm.

### Trường dữ liệu
Article ID, title, summary, body, category, tags, owner, audience, Tenant scope, classification, version, status, review date, approver, source, related service/CI/Ticket.

### Vòng đời
Draft → Review → Approved → Published → Review Due → Archived. Nội dung đã xuất bản cần owner và ngày rà soát; nội dung lỗi thời phải cảnh báo hoặc ngừng sử dụng.

## 3. AI Support Agent

### Tình huống sử dụng
- Hỏi đáp FAQ về email, Wi-Fi, máy in, VPN và phần mềm.
- Tìm kiếm bài hướng dẫn theo ngữ cảnh Tenant.
- Thu thập thông tin và hỗ trợ tạo Ticket.
- Phân loại, gợi ý priority và nhóm xử lý.
- Tóm tắt lịch sử Ticket cho kỹ thuật viên.
- Gợi ý runbook/process template/checklist.
- Soạn nội dung phản hồi và báo cáo để người dùng rà soát.
- Hướng dẫn Customer Admin áp dụng quy trình mẫu.

## 4. Luồng xử lý AI

1. Xác thực người dùng và Tenant context.
2. Kiểm tra quyền truy cập.
3. Xác định intent và loại dữ liệu cần truy xuất.
4. Retrieval chỉ trên nguồn mà người dùng có quyền.
5. Áp dụng filter Tenant, ACL, classification và freshness.
6. Tạo câu trả lời kèm nguồn tham chiếu khi có.
7. Nếu confidence thấp hoặc nội dung rủi ro, hỏi bổ sung/chuyển nhân viên.
8. Nếu cần hỗ trợ, tạo bản nháp Ticket để người dùng xác nhận.
9. Lưu telemetry phù hợp nhưng không ghi secret hoặc dữ liệu không cần thiết.
10. Người có quyền đánh giá và cập nhật Knowledge Base.

## 5. Guardrails

- Không truy xuất chéo Tenant.
- Không đưa password, token, private key, credential hoặc dữ liệu nhạy cảm không cần thiết vào prompt/context.
- Không tự chạy shell/PowerShell, restart server, đổi firewall, xóa dữ liệu, cấp quyền hoặc thao tác production.
- Không tự phê duyệt hợp đồng, Change, access request, payment hoặc risk acceptance.
- Các action phải qua API allowlist, policy check và human approval.
- Phân biệt nội dung AI suy luận với dữ liệu hệ thống xác nhận.
- Có khả năng chuyển người thật và ghi nhận câu trả lời sai.
- Đánh giá hallucination, prompt injection và data exfiltration trước phát hành.

## 6. Quyền AI theo actor

- Customer User: chỉ knowledge công khai/Tenant mà user có quyền.
- Customer Admin: thêm nội dung quản trị Tenant nếu được phép.
- MSP Engineer: knowledge nội bộ và Tenant được assignment.
- Service Manager: báo cáo/tóm tắt trong phạm vi quản lý.
- Platform Admin: cấu hình AI, không mặc định đọc secret hay nội dung Tenant.

## 7. Business rules

| ID | Quy tắc |
|---|---|
| BR-AI-001 | AI retrieval luôn kiểm tra Tenant và ACL |
| BR-AI-002 | Không dùng knowledge Draft/Retired làm hướng dẫn chính thức |
| BR-AI-003 | AI không tự thực hiện hành động đặc quyền |
| BR-AI-004 | Ticket chỉ được tạo sau khi user xác nhận hoặc theo policy rõ |
| BR-AI-005 | Câu trả lời quan trọng phải có nguồn hoặc nêu rõ giới hạn |
| BR-AI-006 | Không đưa secret vào model context/log |
| BR-AI-007 | Có human handoff khi confidence thấp/rủi ro cao |
| BR-AI-008 | Knowledge article có owner và review date |

## 8. Acceptance criteria

- Search trả về đúng nội dung theo quyền.
- Tenant A không thể truy xuất knowledge Tenant B.
- AI có thể tạo draft Ticket và chờ xác nhận.
- AI không thể gọi action không được allowlist.
- Có cơ chế feedback, handoff và đánh giá chất lượng.
