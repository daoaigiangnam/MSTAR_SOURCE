# Thư viện SOP — MSTAR IT Outsourcing

**Mã thư viện:** MSTAR-ITOS-SOP-LIB-001 | **Phiên bản:** 1.1.0 | **Trạng thái:** Dự thảo để rà soát có kiểm soát

## 1. Thứ tự đọc

1. [Tiêu chuẩn Quản trị SOP](00-SOP-GOVERNANCE-STANDARD.md) — cấu trúc bắt buộc, bằng chứng, phê duyệt và quy tắc ngoại lệ.
2. [SOP Trước khi Cung cấp Dịch vụ](01-PRE-SERVICE-SOPS.md) — PRE-01 đến PRE-05.
3. [SOP Tiếp nhận Khách hàng](02-ONBOARDING-SOPS.md) — ONB-01 đến ONB-05.
4. [SOP Vận hành Dịch vụ](03-SERVICE-OPERATIONS-SOPS.md) — OPS-01 đến OPS-09.
5. [SOP Quản trị Dịch vụ](04-SERVICE-GOVERNANCE-SOPS.md) — GOV-01 đến GOV-04.
6. [SOP Kết thúc Dịch vụ](05-SERVICE-EXIT-SOPS.md) — EXT-01 đến EXT-03.
7. [Ma trận RACI Cấp Quy trình](06-PROCESS-RACI-MATRIX.md) — trách nhiệm giải trình trên toàn bộ 26 quy trình.
8. [Mẫu SLA / OLA / Danh mục Dịch vụ](07-SLA-OLA-CATALOG-TEMPLATE.md).
9. [Checklist Vận hành](08-OPERATIONAL-CHECKLISTS.md).
10. [Lưu đồ Vòng đời](09-LIFECYCLE-FLOWCHARTS.md).
11. [Ma trận Kiểm thử Kiểm soát và Kiểm toán Nội bộ](10-CONTROL-TEST-AUDIT-MATRIX.md).
12. [Lưu đồ Cấp Quy trình — toàn bộ 26 quy trình](11-PROCESS-LEVEL-FLOWCHARTS.md).

## 2. SOP độc lập theo từng quy trình

Mỗi trong số 26 quy trình vòng đời có một SOP riêng, được thiết kế theo nguyên tắc **mở một file là đủ để đọc, thực hiện và sao chép**. Từng SOP đã tích hợp nội dung quy trình, sơ đồ luồng Mermaid, vai trò/RACI, hướng dẫn từng bước, kiểm soát, SLA/KPI, điều kiện kết thúc và toàn văn các biểu mẫu FRM áp dụng. Sử dụng [Sổ đăng ký SOP độc lập](Processes/README.md) để chọn SOP. Bộ SOP theo giai đoạn và danh mục biểu mẫu tập trung chỉ là tài liệu tham chiếu/quản trị phiên bản, không phải file bắt buộc phải mở khi thực hiện.

## 3. Khả năng áp dụng theo tuyến dịch vụ

Mô hình quản trị chung áp dụng cho các tuyến dịch vụ MSTAR:
- **B2P:** Service Desk, Desktop/EUC/Workplace, Endpoint và Field Support.
- **B2C:** Customer Support, Application Support, Digital Platform, Contact Center, Cloud và Application Services.

Service Pack của mỗi khách hàng phải xác định tower áp dụng, ranh giới hỗ trợ L1-L3, mô hình onsite/remote, giờ làm việc, sản lượng, công cụ, phụ thuộc, trách nhiệm khách hàng, ngoại lệ và bằng chứng. Không mặc định mọi SOP áp dụng cho mọi hợp đồng; phải ghi nhận phạm vi áp dụng và lý do.

## 4. Thang vai trò vận hành

| Cấp | Vai trò điển hình | Trách nhiệm chính |
|---|---|---|
| L1 | Service Desk / Support | Tiếp nhận, phân loại, ưu tiên, xử lý tiêu chuẩn và chất lượng hồ sơ |
| L2 | Technical Support | Chẩn đoán nâng cao và thực hiện tác vụ kỹ thuật tiêu chuẩn |
| L3 | Senior / Specialist | Kỹ thuật phức tạp, nguyên nhân gốc và tiêu chuẩn kỹ thuật |
| L4 | Team Lead | Hàng đợi, ca trực, chất lượng, rà soát chéo và hiệu suất nhóm |
| L5 | Service Manager | Dịch vụ đầu-cuối, SLA, rủi ro, quản trị khách hàng và năng lực |
| L6 | Service Delivery Manager | Danh mục nhiều khách hàng, hiệu suất dịch vụ, phối hợp thương mại và quản trị chiến lược |

Cấp vai trò không tự động cấp quyền truy cập đặc quyền hoặc thẩm quyền phê duyệt. Truy cập dựa trên ủy quyền định danh và đặc quyền tối thiểu.

## 5. Tiêu chuẩn liên chức năng

Việc thực thi SOP phải tuân thủ:
- [Quản lý Hợp đồng và SOW](../00-Governance/CONTRACT-AND-SOW-MANAGEMENT.md)
- [Ma trận Phân quyền và Thẩm quyền Phê duyệt](../00-Governance/DELEGATION-OF-AUTHORITY-MATRIX.md)
- [An toàn thông tin, Quyền riêng tư và Tuân thủ](../00-Governance/SECURITY-PRIVACY-AND-COMPLIANCE-CONTROLS.md)
- [Công cụ ITSM và Bằng chứng](../00-Governance/ITSM-TOOLING-AND-EVIDENCE-STANDARD.md)
- [Năng lực Nhân sự và Phạm vi Hỗ trợ](../09-Training-Audit/WORKFORCE-COMPETENCY-AND-COVERAGE.md)
- [Quản lý Tài chính Dịch vụ](../04-Governance/SERVICE-FINANCIAL-MANAGEMENT.md)
- [Từ điển Chỉ số KPI](../07-KPI-Reporting/KPI-METRIC-DICTIONARY-AND-CALCULATION.md)
- [Đảm bảo Dịch vụ và Kiểm thử Kiểm soát](../04-Governance/SERVICE-ASSURANCE-AND-CONTROL-TEST-PLAN.md)

## 6. Trạng thái phát hành

Thư viện này vẫn ở trạng thái **Dự thảo**. Trước khi vận hành, phải phân công chủ sở hữu/người phê duyệt cụ thể; phê duyệt phạm vi, thẩm quyền và SLA riêng của khách hàng; cấu hình hệ thống hồ sơ; đào tạo nhân sự liên quan; pilot đạt yêu cầu; và Ban quản lý phê duyệt ngày hiệu lực. Xem [Checklist Triển khai](../IMPLEMENTATION-CHECKLIST.md) và [Kế hoạch Kiểm thử Nghiệm thu](../IMPLEMENTATION-ACCEPTANCE-TEST-PLAN.md).
