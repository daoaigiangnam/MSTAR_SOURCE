# Lộ trình Triển khai Khung IT Outsourcing

## 1. Phương pháp áp dụng
Triển khai kiểm soát theo từng lớp. Khung hiện là đường cơ sở dự thảo; chỉ trở thành mô hình vận hành chính thức sau khi hoàn tất phân công owner, đối chiếu hợp đồng, công cụ, đào tạo và phê duyệt.

## 2. Các luồng công việc
| Luồng | Sản phẩm bàn giao | Tiêu chí kết thúc |
|---|---|---|
| W1 Quản trị | Chính sách, mô hình vai trò, process register, phân quyền, kiểm soát tài liệu | Ban quản lý phê duyệt |
| W2 Baseline khách hàng | Customer master, catalog, scope, contacts, SLA, authority matrix | Mỗi khách hàng pilot có một Service Pack đầy đủ, được duyệt |
| W3 Chuyển đổi | Handover, discovery, access register, CMDB, risk/gap, Go-live | Khách hàng pilot đạt cổng Go-live |
| W4 ITSM Operations | Intake, taxonomy, priority, incident, request, problem, change, escalation | Ticket và approval truy vết được |
| W5 Technical Operations | Monitoring, maintenance, backup/restore, access và Security SOP | Evidence được tạo đúng lịch |
| W6 Governance | KPI dictionary, monthly report, service review, risk và improvement register | Hoàn tất kỳ rà soát dịch vụ đã xác thực đầu tiên |
| W7 Exit readiness | Exit plan, handover, revocation và closure templates | Hoàn tất diễn tập exit tabletop |
| W8 Assurance | Đào tạo, audit sampling, corrective actions và review | Finding có owner và evidence đóng |

## 3. Trình tự khuyến nghị
1. Xác nhận Executive Sponsor, Service Manager và toàn bộ Process Owner.
2. Chọn một khách hàng pilot có phạm vi dịch vụ quản lý được.
3. Đối chiếu framework với hợp đồng, privacy, security, legal và quy tắc riêng khách hàng.
4. Cấu hình customer record, authorized contacts, service catalog, SLA và ticket workflow.
5. Hoàn tất onboarding và lập baseline môi trường.
6. Chạy pilot có kiểm soát; lấy mẫu ticket, change, access và maintenance.
7. Rà soát chất lượng KPI và service report với khách hàng.
8. Khắc phục khoảng trống, phê duyệt release và mở rộng sang khách hàng khác.
9. Thực hiện assurance định kỳ và rà soát framework hằng năm.

## 4. Backlog triển khai
| ID | Ưu tiên | Công việc | Vai trò owner | Bằng chứng |
|---|---|---|---|---|
| IMP-001 | Critical | Bổ nhiệm Executive Sponsor và Framework Owner | Ban quản lý | Quyết định |
| IMP-002 | Critical | Phê duyệt mô hình dịch vụ và thẩm quyền khách hàng | Ban quản lý/Account | Approval matrix |
| IMP-003 | Critical | Chỉ định system of record ITSM | Service Director | Quyết định chỉ định hệ thống |
| IMP-004 | Critical | Định nghĩa P1-P4 và ánh xạ SLA hợp đồng | Service Manager | SLA matrix |
| IMP-005 | High | Xây dựng customer master và Service Pack | Account/Service Manager | Customer register |
| IMP-006 | High | Thiết lập Vault, MFA và privileged access | Security Owner | Access control evidence |
| IMP-007 | High | Cấu hình ticket forms, mandatory fields và escalation | ITSM Owner | Workflow test |
| IMP-008 | High | Thiết lập CMDB minimum dataset và owner | Configuration Owner | CMDB sample |
| IMP-009 | High | Phê duyệt change model và emergency review | Change Manager | Change procedure |
| IMP-010 | High | Xác định monitoring coverage và alert owner | Monitoring Lead | Monitoring matrix |
| IMP-011 | High | Xác định backup scope, RPO/RTO và restore test | Backup Owner | Recovery plan |
| IMP-012 | Medium | Công bố mẫu monthly service report | Service Manager | Template đã duyệt |
| IMP-013 | Medium | Đào tạo vai trò và đánh giá năng lực | Team Lead | Training records |
| IMP-014 | Medium | Thực hiện control sampling nội bộ | Quality/Process Owner | Audit report |
| IMP-015 | Medium | Diễn tập exit tabletop | Service Manager | Exercise report |

## 5. Định nghĩa sẵn sàng vận hành
Khách hàng chỉ sẵn sàng cho steady-state khi:
- Hợp đồng và phạm vi có hiệu lực.
- Giờ dịch vụ, SLA và liên hệ được ủy quyền đã duyệt.
- Truy cập bắt buộc được cấp an toàn và kiểm thử.
- Tài sản/phụ thuộc trọng yếu được ghi nhận.
- Khoảng trống/rủi ro đã biết có owner và treatment được duyệt.
- Monitoring, ticket routing và escalation được kiểm thử.
- Trách nhiệm backup/recovery đã rõ.
- Runbook và trao đổi khách hàng sẵn sàng.
- Service acceptance và Go-live được ủy quyền.

Yêu cầu chưa đạt phải ghi thành ngoại lệ có owner, due date, risk acceptance và compensating control. Vấn đề rủi ro cao chưa xử lý có thể chặn Go-live.

## 6. Các luồng kiểm soát bổ sung
| Luồng | Sản phẩm | Tiêu chí kết thúc |
|---|---|---|
| W9 Contract assurance | Obligation register, ánh xạ clause-to-control, scope change/renewal | Toàn bộ nghĩa vụ pilot đã ánh xạ và duyệt |
| W10 Workforce assurance | Role profile, competency matrix, coverage, JML | Vai trò trọng yếu có primary và backup đủ năng lực |
| W11 Security & Privacy | Access lifecycle, privileged access, data handling, incident/supplier | Security owner chấp nhận evidence và residual risk |
| W12 Financial assurance | Cost baseline, pricing approval, monthly reconciliation, dispute | Đối soát một chu kỳ billing pilot |
| W13 Evidence architecture | System of record, field dictionary, retention, evidence pack | Chứng minh traceability đầu-cuối |
| W14 KPI assurance | Metric dictionary, clock rules, raw data validation, scorecard | Tái tính độc lập một kỳ báo cáo |
| W15 Acceptance & release | Scenario tests, defects, retest, management decision | Tất cả critical tests đạt và release gate ký |

## 7. Quy tắc quyết định phát hành
Không tuyên bố Production-ready chỉ dựa vào tài liệu hoàn tất hoặc số liệu repository. Production release cần owner/thẩm quyền đã duyệt, baseline riêng khách hàng, hệ thống hoạt động, nhân sự được đào tạo, acceptance tests đạt, rủi ro High được xử lý và phê duyệt Ban quản lý. [Kế hoạch Kiểm thử Nghiệm thu](IMPLEMENTATION-ACCEPTANCE-TEST-PLAN.md) và [Checklist Triển khai](IMPLEMENTATION-CHECKLIST.md) là bằng chứng phát hành bắt buộc.
