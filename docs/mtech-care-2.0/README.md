# M-Tech Care 2.0 — Bộ tài liệu thiết kế

**Định hướng:** Nền tảng Hybrid – vừa cung cấp dịch vụ IT Outsourcing/MSP, vừa triển khai riêng cho doanh nghiệp.  
**Mô hình triển khai:** SaaS đa khách hàng, SaaS chuyên biệt và On-premise.  
**Agent:** Windows, macOS và Linux.  
**Trạng thái:** Tài liệu ý tưởng và kiến trúc đề xuất; các quyết định triển khai chính thức cần được phê duyệt.

## Danh mục tài liệu
1. [Tầm nhìn và phạm vi sản phẩm](01-product-vision.md)
2. [Kiến trúc hệ thống](02-system-architecture.md)
3. [Phân hệ và quy trình nghiệp vụ](03-modules-and-workflows.md)
4. [Kiến trúc dữ liệu và mô hình ERD](04-data-architecture.md)
5. [Kiến trúc Agent đa nền tảng](05-agent-architecture.md)
6. [API và tích hợp hệ thống](06-api-and-integrations.md)
7. [Bảo mật và quản trị ISO 27001](07-security-and-governance.md)
8. [Triển khai và vận hành](08-deployment-and-operations.md)
9. [Lộ trình và tiêu chí nghiệm thu](09-roadmap-and-acceptance.md)
10. [Các vấn đề cần quyết định và rủi ro](10-open-decisions.md)
11. [Mẫu hồ sơ quyết định kiến trúc](adr/README.md)
12. [Vòng đời khách hàng và vận hành dịch vụ](11-customer-lifecycle-and-service-operations.md)
13. [Đặc tả Cổng khách hàng và quy trình ITSM](12-customer-portal-and-itsm-runbooks.md)
14. [Kho bí mật và quản lý truy cập đặc quyền](13-credential-vault-and-privileged-access.md)
15. [Mô hình vận hành ISMS và ISO/IEC 27001](14-iso27001-isms-operating-model.md)
16. [Yêu cầu phi chức năng và kiểm thử chất lượng](15-nonfunctional-requirements-and-quality.md)
17. [Danh mục tích hợp và tự động hóa](16-integrations-and-automation-catalogue.md)
18. [Vai trò và ma trận phân quyền](17-product-roles-and-permission-matrix.md)

## Phạm vi bổ sung: Cổng khách hàng và quy trình Ticket
- Khách hàng gửi yêu cầu qua Web Portal, theo dõi tiến độ, trao đổi, bổ sung tệp và xác nhận kết quả.
- Ticket được tiếp nhận và xử lý theo quy trình ITSM có phân loại, ưu tiên, SLA, phân công, chuyển cấp, phê duyệt khi cần và lịch sử đầy đủ.
- Nhân viên khách hàng chỉ xem Ticket thuộc phạm vi được cấp; ghi chú nội bộ và dữ liệu nhạy cảm không hiển thị ra Portal.

## Định hướng giải pháp tổng thể
M-Tech Care được thiết kế theo Customer 360: hợp đồng → dịch vụ/entitlement → SLA → tài sản/CMDB → hạ tầng/giám sát → Ticket/ITSM → Vault/PAM → workflow/ISMS → bằng chứng/kiểm toán → KPI/báo cáo → AI hỗ trợ. Web Portal là kênh khách hàng; MSP Console là nơi điều hành nội bộ; Agent/Connector là lớp thu thập và tích hợp.

## Nguyên tắc cốt lõi
- Tự phát triển nghiệp vụ lõi của M-Tech Care; tích hợp các công cụ chuyên dụng đã trưởng thành.
- Thiết kế phân tách dữ liệu khách hàng và mô hình triển khai ngay từ đầu.
- Bắt đầu bằng kiến trúc nguyên khối có phân hệ rõ ràng (Modular Monolith); chỉ tách dịch vụ khi có lý do thực tế.
- Xem Agent đầu cuối là thành phần nhạy cảm về bảo mật.
- Không lưu toàn bộ dữ liệu chuỗi thời gian và nhật ký dung lượng lớn vào cơ sở dữ liệu nghiệp vụ.
- Mọi tích hợp phải có khả năng giám sát, thử lại an toàn và truy vết.

Tài liệu này ghi nhận định hướng hiện tại, chưa phải đặc tả sản xuất đã được phê duyệt và không phải bằng chứng chứng nhận ISO. Các lựa chọn kỹ thuật bắt buộc phải được ghi nhận trong hồ sơ quyết định kiến trúc (ADR).
