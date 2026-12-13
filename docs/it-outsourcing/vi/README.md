# Khung Quản lý Dịch vụ Thuê ngoài CNTT

**Mã khung:** MSTAR-ITOS-FWK-001  
**Phiên bản:** 1.0.0 (Đường cơ sở kiểm soát ban đầu)  
**Trạng thái:** Dự thảo để rà soát nội bộ  
**Đơn vị sở hữu:** Quản lý Dịch vụ CNTT / Vận hành Dịch vụ  
**Phạm vi áp dụng:** Dịch vụ thuê ngoài CNTT, Nhà cung cấp Dịch vụ Quản lý (MSP), Hỗ trợ CNTT, Hạ tầng, Mạng, Cloud và Vận hành An toàn thông tin.

> Đây là bản tiếng Việt tương ứng với tài liệu gốc. Mã quy trình, mã biểu mẫu và tên file nguồn được giữ nguyên để bảo đảm khả năng đối chiếu.

## 1. Mục đích

Khung này xác định mô hình vận hành có kiểm soát và có thể lặp lại cho toàn bộ vòng đời khách hàng và dịch vụ: đánh giá cơ hội, ký kết hợp đồng, chuyển giao, cung cấp dịch vụ ổn định, quản trị, cải tiến liên tục và kết thúc dịch vụ.

Khung được xây dựng nhằm bảo đảm:
- dịch vụ được cung cấp trong phạm vi đã được phê duyệt rõ ràng;
- môi trường khách hàng được tiếp nhận với các rủi ro đã biết và quyền truy cập được ghi nhận;
- mọi công việc có thể truy vết thông qua hồ sơ quản lý dịch vụ có thẩm quyền;
- mức dịch vụ, trách nhiệm và phê duyệt có thể đo lường;
- quyền truy cập đặc quyền, dữ liệu khách hàng và thay đổi vận hành được kiểm soát;
- dịch vụ duy trì khả năng hoạt động khi nhân sự vắng mặt hoặc nghỉ việc; và
- việc kết thúc hợp đồng được lập kế hoạch, bảo đảm an toàn và có bằng chứng.

## 2. Cấu trúc phân cấp của khung

| Cấp | Tài liệu được kiểm soát | Mục đích |
|---|---|---|
| L1 | Chính sách và tiêu chuẩn quản trị | Các nguyên tắc bắt buộc, thẩm quyền và yêu cầu kiểm soát |
| L2 | Quy trình | Luồng công việc đầu-cuối, điều kiện kích hoạt, vai trò, kiểm soát và đầu ra |
| L3 | SOP / Hướng dẫn công việc | Các bước thao tác và điểm ra quyết định ở cấp thực thi |
| L4 | Biểu mẫu / Hồ sơ / Bằng chứng | Biểu mẫu được phê duyệt, sổ đăng ký, nhật ký và bằng chứng hoàn thành |

## 3. Vòng đời dịch vụ

1. **TRƯỚC KHI CUNG CẤP DỊCH VỤ (PRE-SERVICE):** đánh giá cơ hội, tìm hiểu yêu cầu, đánh giá môi trường, tính chi phí dịch vụ và phê duyệt hợp đồng/SLA.
2. **CHUYỂN ĐỔI VÀ TIẾP NHẬN (TRANSITION & ONBOARDING):** bàn giao khách hàng, kiểm kê tài sản và quan hệ phụ thuộc, thiết lập quyền truy cập an toàn và tài liệu, xử lý các khoảng trống chuyển đổi và phê duyệt Go-live.
3. **VẬN HÀNH DỊCH VỤ (SERVICE OPERATIONS):** vận hành Service Desk, sự cố, yêu cầu, vấn đề, thay đổi, giám sát, bảo trì, sao lưu/khôi phục và kiểm soát truy cập.
4. **QUẢN TRỊ DỊCH VỤ (SERVICE GOVERNANCE):** đo lường SLA/KPI, báo cáo và rà soát dịch vụ, quản lý rủi ro/tuân thủ và thúc đẩy cải tiến.
5. **KẾT THÚC DỊCH VỤ (SERVICE EXIT):** lập kế hoạch chấm dứt, chuyển giao dịch vụ/tài sản/dữ liệu/tri thức, thu hồi quyền truy cập, đối soát nghĩa vụ và đóng dịch vụ chính thức.

## 4. Danh mục quy trình

| Mã | Quy trình |
|---|---|
| PRE-01 | Đánh giá và sàng lọc khách hàng/cơ hội |
| PRE-02 | Đánh giá yêu cầu và phạm vi dịch vụ |
| PRE-03 | Đánh giá hạ tầng CNTT |
| PRE-04 | Đề xuất dịch vụ, giải pháp và tính giá |
| PRE-05 | Quản lý hợp đồng, SLA và danh mục dịch vụ |
| ONB-01 | Bàn giao khách hàng từ Kinh doanh sang Vận hành |
| ONB-02 | Khảo sát và thiết lập đường cơ sở hạ tầng |
| ONB-03 | Tiếp nhận danh tính, quyền truy cập và thông tin xác thực |
| ONB-04 | Thiết lập tài liệu, CMDB và tri thức |
| ONB-05 | Chuyển đổi dịch vụ, nghiệm thu và Go-live |
| OPS-01 | Quản lý Service Desk và ticket |
| OPS-02 | Quản lý sự cố (Incident Management) |
| OPS-03 | Quản lý yêu cầu dịch vụ (Service Request) |
| OPS-04 | Quản lý vấn đề (Problem Management) |
| OPS-05 | Quản lý thay đổi và phát hành |
| OPS-06 | Quản lý giám sát và sự kiện |
| OPS-07 | Bảo trì phòng ngừa |
| OPS-08 | Sao lưu, khôi phục và khôi phục thảm họa (DR) |
| OPS-09 | Quản trị truy cập, an toàn thông tin và thiết bị đầu cuối |
| GOV-01 | Quản lý SLA và KPI |
| GOV-02 | Báo cáo dịch vụ và họp rà soát với khách hàng |
| GOV-03 | Quản lý rủi ro, tuân thủ và nhà cung cấp |
| GOV-04 | Cải tiến dịch vụ liên tục |
| EXT-01 | Chấm dứt hợp đồng và lập kế hoạch kết thúc dịch vụ |
| EXT-02 | Bàn giao dịch vụ, tài sản, dữ liệu và tri thức |
| EXT-03 | Thu hồi quyền truy cập, đối soát và đóng dịch vụ |

## 5. Mô hình kiểm soát bắt buộc

Mỗi quy trình phải xác định:
- điều kiện kích hoạt và điều kiện bắt đầu;
- đầu vào bắt buộc và nguồn dữ liệu có thẩm quyền;
- chủ sở hữu quy trình, người thực hiện, người phê duyệt và các bên được tham vấn/nhận thông tin;
- các bước thực hiện, điểm quyết định và tuyến chuyển cấp;
- kiểm soát ảnh hưởng đến khách hàng và an toàn thông tin;
- thời gian mục tiêu / SLA khi được quy định trong hợp đồng;
- đầu ra, bằng chứng bắt buộc và nơi lưu trữ;
- cách xử lý ngoại lệ và thẩm quyền phê duyệt;
- KPI và chu kỳ rà soát.

**Không thực hiện công việc vận hành không có hồ sơ:** công việc ảnh hưởng đến khách hàng phải truy vết được tới ticket, thay đổi đã phê duyệt, hồ sơ sự cố, lệnh công việc bảo trì hoặc hồ sơ được phê duyệt khác. Công việc khẩn cấp phải được ghi nhận hồi tố trong khoảng thời gian xử lý thay đổi khẩn cấp đã quy định.

## 6. Hồ sơ và hệ thống có thẩm quyền

Tổ chức phải chỉ định hệ thống lưu trữ hồ sơ chính thức cho từng nhóm dữ liệu. Khuyến nghị phân tách:
- Nền tảng ITSM: ticket, sự cố, yêu cầu, vấn đề, thay đổi, SLA, hồ sơ dịch vụ và trao đổi với khách hàng;
- Nền tảng giám sát: dữ liệu telemetry, lịch sử cảnh báo và bằng chứng tính sẵn sàng;
- CMDB / sổ đăng ký tài sản: cấu hình, chủ sở hữu, quan hệ phụ thuộc và vòng đời;
- Kho tài liệu được phê duyệt: hợp đồng, quy trình, sơ đồ, báo cáo và bằng chứng bàn giao;
- Vault / PAM: thông tin xác thực, bí mật, phiên truy cập đặc quyền và nhật ký truy cập;
- Nền tảng cộng tác: chỉ dùng để phối hợp; các quyết định ảnh hưởng đến dịch vụ phải được cập nhật vào hệ thống hồ sơ chính thức.

Tên công cụ trong khung chỉ mang tính minh họa. Ban quản lý phải chính thức chỉ định hệ thống thực tế dùng trong môi trường Production và chủ sở hữu dữ liệu của hệ thống đó.

## 7. Kiểm soát tài liệu

| Trường thông tin | Giá trị |
|---|---|
| Chủ sở hữu tài liệu | Quản lý Dịch vụ CNTT |
| Người phê duyệt | Trưởng bộ phận CNTT / Giám đốc Dịch vụ |
| Chu kỳ rà soát | Ít nhất hằng năm và sau sự cố lớn, phát hiện kiểm toán hoặc thay đổi đáng kể mô hình dịch vụ |
| Phân loại | Nội bộ |
| Quy tắc phiên bản | Major.Minor.Patch |
| Kiểm soát thay đổi | Nhật ký thay đổi kèm phê duyệt được ghi nhận |
| Bản bị thay thế | Đánh dấu hết hiệu lực và ngăn việc tiếp tục sử dụng trong vận hành |

## 8. Phê duyệt và triển khai

Nội dung trong repository này là **đường cơ sở dự thảo có kiểm soát**, không phải bằng chứng tổ chức đã phê duyệt hoặc triển khai. Trước khi áp dụng Production:
1. chỉ định chủ sở hữu và người phê duyệt cụ thể cho từng quy trình;
2. đối chiếu kiểm soát với từng hợp đồng và quy định pháp luật áp dụng;
3. xác định mục tiêu phản hồi/khôi phục thực tế và giờ hỗ trợ;
4. cấu hình hệ thống hồ sơ chính thức và kiểm soát truy cập đã chọn;
5. thí điểm với một khách hàng, thu thập bằng chứng và hiệu chỉnh;
6. nhận phê duyệt của Ban quản lý và thông báo ngày hiệu lực.

## 9. Cấu trúc repository

- `00-Governance/`: chính sách, vai trò, RACI, phân quyền phê duyệt, mô hình kiểm soát và kiểm soát tài liệu.
- `01-Pre-Service/`: từ đánh giá cơ hội đến hợp đồng/SLA.
- `02-Onboarding/`: chuyển đổi và nghiệm thu khách hàng.
- `03-Operations/`: quy trình cung cấp dịch vụ hằng ngày.
- `04-Governance/`: đo lường dịch vụ, báo cáo, rủi ro và cải tiến.
- `05-Exit/`: chấm dứt và kết thúc dịch vụ có kiểm soát.
- `06-Templates/`: biểu mẫu vận hành và sổ đăng ký.
- `07-KPI-Reporting/`: từ điển chỉ số và tiêu chuẩn báo cáo.
- `08-Customer-Runbook/`: mẫu Service Pack theo từng khách hàng.
- `09-Training-Audit/`: tiêu chuẩn năng lực, đào tạo và kiểm toán.
- `SOP/`: thư viện SOP chi tiết, RACI cấp quy trình, mẫu SLA/OLA, lưu đồ vòng đời và checklist vận hành.

## 10. Thư viện SOP chi tiết

Hướng dẫn công việc vận hành được quản lý riêng, không gộp chung với phần mô tả vòng đời:
- [Danh mục thư viện SOP](../SOP/README.md)
- [Tiêu chuẩn quản trị SOP](../SOP/00-SOP-GOVERNANCE-STANDARD.md)
- [SOP trước khi cung cấp dịch vụ](../SOP/01-PRE-SERVICE-SOPS.md)
- [SOP tiếp nhận khách hàng](../SOP/02-ONBOARDING-SOPS.md)
- [SOP vận hành dịch vụ](../SOP/03-SERVICE-OPERATIONS-SOPS.md)
- [SOP quản trị dịch vụ](../SOP/04-SERVICE-GOVERNANCE-SOPS.md)
- [SOP kết thúc dịch vụ](../SOP/05-SERVICE-EXIT-SOPS.md)
- [Ma trận RACI cấp quy trình](../SOP/06-PROCESS-RACI-MATRIX.md)
- [Mẫu danh mục SLA / OLA / Dịch vụ](../SOP/07-SLA-OLA-CATALOG-TEMPLATE.md)
- [Checklist vận hành](../SOP/08-OPERATIONAL-CHECKLISTS.md)
- [Lưu đồ vòng đời](../SOP/09-LIFECYCLE-FLOWCHARTS.md)
- [Biểu mẫu FRM-001 đến FRM-020](../06-Templates/FRM-001-020-FILLABLE-FORMS.md)
- [Biểu mẫu mở rộng FRM-021 đến FRM-030](../06-Templates/FRM-021-030-EXTENDED-FORMS.md)
- [Danh mục FRM-001 đến FRM-030](../06-Templates/FRM-001-020-TEMPLATE-CATALOG.md)

Tham khảo [Sổ đăng ký quy trình tổng thể](../00-Governance/PROCESS-REGISTER.md), [Chính sách vận hành](../00-Governance/IT-OUTSOURCING-POLICY.md) và [Lộ trình triển khai](../IMPLEMENTATION-ROADMAP.md).

- [Mô hình vận hành các tuyến dịch vụ MSTAR](../SERVICE-LINE-OPERATING-MODEL.md) — các nhóm B2P/B2C, trách nhiệm L1-L6 và nguyên tắc định tuyến.

- [Danh mục SOP độc lập — đủ 26 quy trình](../SOP/Processes/README.md)

## 11. Các tiêu chuẩn kiểm soát liên chức năng

Các tiêu chuẩn này hỗ trợ và ràng buộc 26 quy trình vòng đời:
- [Kiểm soát hợp đồng, SOW và dịch vụ thương mại](../00-Governance/CONTRACT-AND-SOW-MANAGEMENT.md)
- [Ma trận phân quyền và thẩm quyền phê duyệt](../00-Governance/DELEGATION-OF-AUTHORITY-MATRIX.md)
- [Tiêu chuẩn kiểm soát an toàn thông tin, quyền riêng tư và tuân thủ](../00-Governance/SECURITY-PRIVACY-AND-COMPLIANCE-CONTROLS.md)
- [Tiêu chuẩn công cụ ITSM, hệ thống hồ sơ và bằng chứng](../00-Governance/ITSM-TOOLING-AND-EVIDENCE-STANDARD.md)
- [Quản lý nhân sự, năng lực và phạm vi hỗ trợ](../09-Training-Audit/WORKFORCE-COMPETENCY-AND-COVERAGE.md)
- [Quản lý tài chính dịch vụ](../04-Governance/SERVICE-FINANCIAL-MANAGEMENT.md)
- [Từ điển KPI và tiêu chuẩn tính toán](../07-KPI-Reporting/KPI-METRIC-DICTIONARY-AND-CALCULATION.md)
- [Kế hoạch bảo đảm dịch vụ và kiểm thử kiểm soát](../04-Governance/SERVICE-ASSURANCE-AND-CONTROL-TEST-PLAN.md)
- [Kế hoạch kiểm thử triển khai và nghiệm thu](../IMPLEMENTATION-ACCEPTANCE-TEST-PLAN.md)

## 12. Quản trị phát hành

Khung vẫn ở trạng thái **Dự thảo để rà soát có kiểm soát** cho đến khi có bằng chứng về checklist phát hành, nghiệm thu pilot, phân công chủ sở hữu, ánh xạ hợp đồng theo khách hàng, rà soát an toàn thông tin và phê duyệt của Ban quản lý. Hoàn thành bộ tài liệu không đồng nghĩa với việc đã triển khai vận hành hoặc được chứng nhận.
