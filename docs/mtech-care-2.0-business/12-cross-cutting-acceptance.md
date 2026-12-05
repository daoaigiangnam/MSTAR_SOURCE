# 12 – YÊU CẦU XUYÊN SUỐT VÀ NGHIỆM THU

## 1. Phân loại yêu cầu

- Functional Requirement (FR): hệ thống phải làm gì.
- Business Rule (BR): điều kiện/quy tắc nghiệp vụ.
- Non-Functional Requirement (NFR): chất lượng, bảo mật, hiệu năng, vận hành.
- Acceptance Criteria (AC): điều kiện xác nhận hoàn thành.
- Assumption: giả định cần xác minh.
- Dependency: phụ thuộc nội bộ/bên ngoài.
- Decision: quyết định cần PO/BOD phê duyệt.

Mỗi yêu cầu chính thức cần ID duy nhất và traceability tới module, User Story, API/data, UI và Test Case.

## 2. Yêu cầu phi chức năng

### Security
- MFA cho role đặc quyền và các nhóm được policy yêu cầu.
- RBAC + Tenant scope server-side.
- TLS cho kết nối; encryption at rest theo phân loại.
- Secret management qua Vault/KMS; không lưu secret rõ.
- Secure coding, dependency scanning, SAST/DAST và penetration test theo release.
- Rate limit, session security, CSRF/XSS/SQLi protection.
- Audit log và alert cho hoạt động bất thường.

### Privacy and data
- Data minimization, purpose limitation, retention.
- Quyền export, correction, deletion theo chính sách và pháp luật.
- Phân loại file, log, report và AI context.
- Data residency và backup location cần được xác nhận với khách hàng.

### Availability and resilience
- Xác định service availability target sau khảo sát.
- Backup định kỳ, mã hóa và kiểm tra khả năng restore.
- Xác định RPO/RTO theo gói/độ quan trọng.
- Có DR runbook và kiểm thử định kỳ.
- Có health check và cảnh báo hệ thống.

### Performance and scalability
- Xác định số Tenant, concurrent users, Ticket/day, asset count, event volume, file volume.
- Load test cho API, search, report và background jobs.
- Phân trang, filter, export async cho dataset lớn.
- Queue có retry, idempotency và dead-letter handling.

### Usability and accessibility
- Giao diện tiếng Việt là ưu tiên ban đầu; hỗ trợ đa ngôn ngữ nếu cần.
- Responsive cho desktop/mobile.
- Form có validation, help text và lỗi dễ hiểu.
- Phân biệt rõ thao tác công khai với ghi chú nội bộ.
- Có audit-friendly timeline.

### Maintainability and operations
- Tách domain/module, API versioning.
- Có Dev/Test/Staging/Production.
- CI/CD, migration, rollback và release note.
- Centralized logs/metrics/traces.
- Runbook, monitoring, incident response và support process.

## 3. Chuẩn trạng thái chung

Mỗi module có thể có lifecycle riêng, nhưng phải định nghĩa:
- Initial state.
- Valid transitions.
- Actor/permission.
- Required fields.
- Approval requirement.
- Timeout/escalation.
- Terminal states.
- Reopen/cancel rules.
- Audit event.

Không dùng trạng thái chung nếu ngữ nghĩa khác nhau. Ví dụ Contract Active khác Ticket In Progress; Renewal Approved không tự động đồng nghĩa Contract Active.

## 4. Tiêu chuẩn hoàn thành một nghiệp vụ

Một nghiệp vụ chỉ được coi là hoàn tất khi:
1. Có BR/FR được duyệt.
2. Actor và permission rõ.
3. Luồng chính và ngoại lệ được mô tả.
4. Data fields và validation rõ.
5. Status transitions rõ.
6. Approval/notification/audit được định nghĩa.
7. Tenant isolation được kiểm thử.
8. Test case và acceptance criteria đạt.
9. Tài liệu người dùng/admin được cập nhật.
10. Có monitoring/support/runbook nếu chạy production.

## 5. Kiểm thử đầu-cuối bắt buộc

### Scenario A – Onboarding khách hàng MSP
Tạo Customer → Tenant → Site/Department → Contract → Service/Entitlement → Customer Admin → Portal → Process template → Go-live.

### Scenario B – Ticket có SLA
Customer User tạo Ticket → entitlement check → SLA calculation → assignment → public/internal communication → resolution → CSAT → dashboard.

### Scenario C – Self-service renewal
Nhắc hạn → Customer Admin gửi request → Sales/Finance review → quote → approvals → signature/payment condition → contract amendment → entitlement renewal.

### Scenario D – Customer chưa có quy trình
Customer chọn template → clone Tenant process → cấu hình role/form/approval → test → publish → run instance → evidence → report.

### Scenario E – Asset lifecycle
Receive → tag → assign → transfer → maintenance → inventory → return → dispose.

### Scenario F – Alert to Incident
Monitoring event → mapping Tenant/CI → deduplicate → alert → incident → assignment → resolve → post-review.

### Scenario G – Privileged access
Access request → policy/risk check → approval → Vault grant → session/audit → expiry/revoke → review.

### Scenario H – ISMS finding
Risk/control → audit → finding → CAPA → evidence → verification → close.

### Scenario I – Cross-Tenant isolation
User Tenant A thử truy cập record/file/search/report/API/AI của Tenant B; toàn bộ phải bị từ chối và ghi nhận security event phù hợp.

## 6. Ưu tiên phát triển tham chiếu

- **P0 – Foundation:** Tenant, identity, permission, audit, customer, contract/service base.
- **P1 – Core service:** Portal, Ticket, SLA, notification, Customer 360.
- **P2 – Differentiators:** self-service renewal, process library, Tenant workflow customization.
- **P3 – Operations:** ITAM, CMDB, Agent, monitoring, integrations.
- **P4 – Governance/security:** Vault/PAM, ISMS, risk, audit, CAPA.
- **P5 – Intelligence/scale:** KPI advanced, AI, automation, multi-deployment models.

Thứ tự này là đề xuất để thẩm định, không phải cam kết MVP. Tenant isolation, authorization và audit không được trì hoãn dù module nghiệp vụ được chia giai đoạn.

## 7. Quyết định còn mở

| ID | Câu hỏi | Người cần quyết định |
|---|---|---|
| DEC-001 | Một Tenant có đại diện nhiều pháp nhân không? | PO/BOD |
| DEC-002 | CRM/ERP nào là nguồn chuẩn khách hàng, quote, invoice? | Sales/Finance |
| DEC-003 | Renewal chỉ tạo yêu cầu hay có auto-renew/payment? | BOD/Legal/Finance |
| DEC-004 | SLA calendar và priority matrix chuẩn là gì? | Service Owner |
| DEC-005 | Bộ process template MVP gồm những quy trình nào? | Service/Compliance |
| DEC-006 | Tenant data isolation dùng shared DB hay dedicated option? | Architect/Security |
| DEC-007 | Agent MVP thu thập những trường nào? | IT/Security/Customer |
| DEC-008 | Vault/PAM dùng giải pháp nào và ranh giới tích hợp? | Security/IT |
| DEC-009 | Công cụ monitoring nào là source of truth? | IT Operations |
| DEC-010 | Chính sách retention/export/deletion? | Legal/Security/Customer |
| DEC-011 | KPI và công thức nào được dùng chính thức? | BOD/HR/Service |
| DEC-012 | Mô hình SaaS/On-premise/Hybrid nào thuộc release đầu? | BOD/Architect |

## 8. Kết luận

Bộ đặc tả này định nghĩa phạm vi nghiệp vụ mục tiêu để làm đầu vào cho khảo sát và phân tích chi tiết. Trước khi phát triển, từng nội dung phải được xác minh với người dùng nghiệp vụ và khách hàng đại diện; sau đó PO/BOD phê duyệt baseline yêu cầu. Không được suy diễn rằng mọi mục trong bộ tài liệu đều thuộc MVP hoặc đã được cam kết triển khai.
