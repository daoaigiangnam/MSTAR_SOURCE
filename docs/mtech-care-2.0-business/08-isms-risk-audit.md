# 08 – ISMS, RỦI RO, KIỂM SOÁT VÀ KIỂM TOÁN

## 1. Mục tiêu

Hỗ trợ tổ chức quản lý hoạt động an toàn thông tin theo phạm vi ISMS đã xác định: chính sách, tài sản, rủi ro, kiểm soát, bằng chứng, đánh giá, phát hiện và hành động khắc phục. Phần mềm hỗ trợ vận hành, không tự động chứng minh tuân thủ hoặc cấp chứng nhận ISO.

## 2. Đối tượng nghiệp vụ

- ISMS Scope.
- Policy/Standard/Procedure.
- Document Version and Approval.
- Asset Register.
- Risk Assessment.
- Risk Register.
- Risk Treatment Plan.
- Control Library / Control Applicability.
- Statement of Applicability (SoA).
- Control Activity.
- Evidence.
- Audit Plan / Audit.
- Finding / Nonconformity.
- Corrective Action (CAPA).
- Management Review.

## 3. Quản lý tài liệu

Vòng đời: Draft → Review → Approved → Published → Under Review → Superseded/Retired.

Mỗi tài liệu có owner, classification, version, effective date, review date, approver, target audience và retention. Bản đã ban hành không sửa trực tiếp; cập nhật tạo version mới. Người dùng phải truy cập đúng phiên bản hiệu lực.

## 4. Quản lý rủi ro

### Trường dữ liệu
Risk ID, asset/process, threat, vulnerability, consequence, likelihood, impact, inherent score, existing controls, residual score, risk owner, treatment option, due date, acceptance authority, review date.

### Luồng
Identify → Analyze → Evaluate → Assign Owner → Select Treatment → Approve → Implement → Collect Evidence → Reassess → Accept/Close/Monitor.

Treatment: Avoid, Mitigate, Transfer/Share, Accept. Chấp nhận rủi ro phải đúng cấp thẩm quyền và có thời hạn xem xét; không mặc định người tạo được quyền chấp nhận.

## 5. Control Library và SoA

Mỗi control có control ID, objective, description, applicability, implementation status, owner, evidence requirement, review frequency và mapping tới rủi ro/chính sách/quy trình.

SoA cần ghi control áp dụng/không áp dụng, justification, trạng thái thực hiện và bằng chứng tham chiếu. Cấu trúc control cần được chuyên gia ISMS rà soát theo phiên bản tiêu chuẩn/phạm vi tổ chức; không hard-code rằng mọi khách hàng dùng một SoA chung.

## 6. Evidence Management

- Evidence có ID, loại, nguồn, ngày tạo, owner, liên kết control/risk/audit.
- Phân loại dữ liệu và quyền truy cập.
- Lưu hash/version nếu cần bảo đảm integrity.
- Retention và legal hold theo policy.
- Evidence không được sửa âm thầm; thay đổi tạo phiên bản hoặc bản ghi mới.
- Tệp phải kiểm tra quyền, malware và đường dẫn truy cập.
- Không coi một file upload là bằng chứng hợp lệ nếu chưa xác minh nội dung, phạm vi và thời điểm.

## 7. Audit Management

1. Tạo Audit Plan và scope.
2. Chọn tiêu chí, auditor và lịch.
3. Gửi yêu cầu evidence.
4. Thực hiện kiểm tra/interview/sample.
5. Ghi observation/finding/nonconformity.
6. Phân loại mức độ và owner.
7. Tạo CAPA, nguyên nhân gốc, due date.
8. Xác minh hành động.
9. Đóng finding hoặc mở lại.
10. Báo cáo kết quả và management review.

Phân tách nhiệm vụ: auditor không tự xác nhận hiệu lực khắc phục của chính finding mình chịu trách nhiệm xử lý nếu policy yêu cầu độc lập.

## 8. CAPA

CAPA gồm mô tả vấn đề, containment, root cause, corrective action, preventive/systemic action, owner, due date, evidence, verification result và closure authority.

Trạng thái: Open → Assigned → Root Cause Analysis → Action Planned → In Progress → Pending Verification → Effective/Not Effective → Closed/Reopened.

Không đóng CAPA chỉ vì đã upload file; cần xác minh hiệu lực theo tiêu chí.

## 9. Business rules

| ID | Quy tắc |
|---|---|
| BR-ISMS-001 | Tài liệu ban hành có version và approver |
| BR-ISMS-002 | Risk acceptance phải đúng authority và có review date |
| BR-ISMS-003 | Control có owner, frequency và evidence criteria |
| BR-ISMS-004 | SoA phải có justification cho quyết định áp dụng/không áp dụng |
| BR-ISMS-005 | Evidence thuộc Tenant và có classification |
| BR-ISMS-006 | Audit scope/criteria/auditor phải xác định trước |
| BR-ISMS-007 | Finding phải có owner và disposition |
| BR-ISMS-008 | CAPA chỉ đóng sau verification |
| BR-ISMS-009 | Không cho phép sửa/xóa audit trail theo quyền thông thường |
| BR-ISMS-010 | Dữ liệu ISMS của các Tenant không chia sẻ lẫn nhau |

## 10. Acceptance criteria

- Tạo và ban hành tài liệu có version/approval.
- Ghi nhận risk assessment, treatment và acceptance.
- Quản lý control/SoA và liên kết evidence.
- Lập audit, finding, CAPA và xác minh.
- Truy xuất được lịch sử và quyền truy cập theo Tenant.
