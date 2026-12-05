# M-TECH CARE 2.0 – BỘ ĐẶC TẢ NGHIỆP VỤ TỔNG THỂ

> Phiên bản: 1.0 – Bản định nghĩa nghiệp vụ nền tảng  
> Trạng thái: Đề xuất để khảo sát và thẩm định; chưa phải yêu cầu đã được BOD phê duyệt  
> Phạm vi: IT Outsourcing / Managed Service Provider (MSP), ITSM, ITAM, IT Operations, Security, Governance và AI Support

## 1. Mục đích

Bộ tài liệu này định nghĩa M-Tech Care 2.0 ở cấp nghiệp vụ: ai sử dụng, quản lý đối tượng nào, quy trình bắt đầu/kết thúc ra sao, dữ liệu nào được tạo, ai có quyền phê duyệt, điều kiện xử lý, trạng thái, ngoại lệ, báo cáo và tiêu chí nghiệm thu.

Đây là cơ sở để thực hiện BRD, FRD, User Story, Use Case, Data Dictionary, API Specification, UX/UI, Test Case và kế hoạch triển khai. Không xem đây là cam kết rằng toàn bộ chức năng sẽ được phát triển ngay trong MVP.

## 2. Tài liệu thành phần

| Tài liệu | Nội dung |
|---|---|
| [01 – Nguyên tắc nghiệp vụ và mô hình vận hành](01-business-foundation.md) | Đối tượng, Tenant, nguyên tắc dữ liệu, vòng đời khách hàng, mô hình MSP |
| [02 – Khách hàng, hợp đồng và dịch vụ](02-customer-contract-service.md) | Customer 360, hợp đồng, danh mục dịch vụ, entitlement, tự gia hạn |
| [03 – ITSM và Service Desk](03-itsm-service-desk.md) | Ticket, Incident, Request, Problem, Change, SLA, CSAT |
| [04 – Thư viện quy trình và Workflow](04-process-library-workflow.md) | Quy trình mẫu dùng chung, bản riêng Tenant, biểu mẫu, phê duyệt |
| [05 – ITAM, CMDB và Agent](05-itam-cmdb-agent.md) | Tài sản, cấu hình, vòng đời, kiểm kê, Agent |
| [06 – Hạ tầng, giám sát và tích hợp](06-infrastructure-monitoring-integrations.md) | Monitoring, event, alert, connector, đồng bộ |
| [07 – Tài khoản, Vault/PAM và bảo mật](07-access-vault-security.md) | Identity, quyền truy cập, secret, phê duyệt đặc quyền |
| [08 – ISMS, rủi ro và kiểm toán](08-isms-risk-audit.md) | Chính sách, rủi ro, kiểm soát, bằng chứng, CAPA |
| [09 – Tài chính dịch vụ, KPI và báo cáo](09-commercial-kpi-reporting.md) | Báo giá, gia hạn, công nợ tham chiếu, KPI, Dashboard |
| [10 – AI Support Agent và Knowledge](10-ai-knowledge.md) | Knowledge Base, AI, RAG theo Tenant, human-in-the-loop |
| [11 – Vai trò, phân quyền và quản trị dữ liệu](11-roles-permissions-data-governance.md) | Role catalog, ma trận quyền, audit, retention, export |
| [12 – Yêu cầu xuyên suốt và nghiệm thu](12-cross-cutting-acceptance.md) | NFR, bảo mật, vận hành, tiêu chí nghiệm thu và quyết định mở |

## Tài liệu đặc tả dành cho đội phát triển

Bộ nghiệp vụ ở đây mô tả domain và chính sách. Khi cần đặc tả sâu tới field, state machine, API contract tham chiếu, validation, event/job, screen và QA, xem:

**[M-Tech Care 2.0 – Developer-Ready Specification](../mtech-care-2.0-dev-spec/README.md)**

Đây là tài liệu logical specification. API path/entity/schema là đề xuất để thảo luận; Tech Lead/Architect cần chuẩn hóa trước khi triển khai.

## 3. Phạm vi sản phẩm

M-Tech Care 2.0 được định nghĩa là nền tảng quản trị và vận hành dịch vụ CNTT cho nhiều doanh nghiệp. Nền tảng có hai lớp nghiệp vụ:

- **Năng lực nền tảng (Platform capabilities):** quản lý Tenant, tài khoản, phân quyền, cấu hình, thư viện quy trình mẫu, audit, tích hợp và quản trị phiên bản.
- **Năng lực theo từng khách hàng (Tenant capabilities):** hồ sơ tổ chức, hợp đồng/dịch vụ, Portal, Ticket, tài sản, CMDB, quy trình đã tùy chỉnh, dữ liệu vận hành, báo cáo và tri thức riêng.

M-Techcare vận hành với vai trò nhà cung cấp dịch vụ (MSP). Khách hàng có thể chỉ sử dụng Portal/ITSM, hoặc sử dụng thêm ITAM, quy trình chuẩn, quản trị tài sản, ISMS và các chức năng mở rộng theo gói dịch vụ.

## 4. Nguyên tắc thiết kế nghiệp vụ bắt buộc

1. Mọi dữ liệu nghiệp vụ phải xác định rõ chủ sở hữu: Platform, MSP nội bộ hay Tenant khách hàng.
2. Dữ liệu vận hành của các Tenant phải được cô lập xuyên suốt DB, API, search, cache, queue, file, log, báo cáo, AI và export.
3. Thư viện quy trình mẫu có thể dùng chung; bản quy trình tùy chỉnh, dữ liệu thực hiện, phê duyệt và bằng chứng thuộc riêng Tenant.
4. Không tự động thay đổi hợp đồng có hiệu lực, cấp quyền đặc quyền hoặc thực hiện hành động gây ảnh hưởng dịch vụ nếu thiếu phê duyệt hợp lệ.
5. Ticket phải liên kết được với khách hàng, dịch vụ, hợp đồng/entitlement, SLA và đối tượng cấu hình liên quan khi có dữ liệu.
6. Mọi đối tượng quan trọng phải có trạng thái, người sở hữu, lịch sử thay đổi và dấu thời gian.
7. Các quy trình phải cấu hình được theo khách hàng, nhưng vẫn có chuẩn dữ liệu để báo cáo và quản trị.
8. AI chỉ được truy cập dữ liệu người dùng có quyền; AI không thay thế người phê duyệt.
9. Tính năng thương mại, thanh toán, ký số, PAM và tích hợp bên ngoài phải được bật theo cấu hình và thỏa thuận.
10. Chưa chốt công nghệ, thời gian, ngân sách hoặc phạm vi MVP trước khi hoàn tất khảo sát Giai đoạn 0.

## 5. Quy ước trạng thái tài liệu

- **Proposed:** đề xuất, cần thẩm định.
- **Approved:** đã được chủ sở hữu nghiệp vụ/BOD phê duyệt.
- **Implemented:** đã phát triển và triển khai.
- **Deprecated:** ngừng áp dụng, có phương án thay thế.

Mỗi yêu cầu khi đi vào phát triển cần có ID, mô tả, actor, trigger, điều kiện trước, luồng chính, luồng ngoại lệ, dữ liệu, phân quyền, audit, thông báo, tiêu chí nghiệm thu và mức ưu tiên.

## 6. Cách sử dụng bộ đặc tả

- BOD: xem phạm vi nghiệp vụ và quyết định ưu tiên/đầu tư.
- Product Owner: quản lý backlog, chính sách nghiệp vụ và thứ tự phát hành.
- Business Analyst: chuyển định nghĩa thành User Story/Use Case chi tiết.
- Architect/Tech Lead: thiết kế kiến trúc, domain boundary, data model và API.
- Development: triển khai theo yêu cầu đã duyệt.
- QA: xây dựng test case từ business rule và acceptance criteria.
- Service Operations/khách hàng thí điểm: xác nhận quy trình thực tế.

**Lưu ý:** Bộ đặc tả là bản nền để thẩm định. Những nội dung liên quan pháp lý, thuế, hóa đơn, ký hợp đồng điện tử, bảo vệ dữ liệu cá nhân, thanh toán và chứng nhận ISO phải được bộ phận chuyên trách rà soát trước khi triển khai thực tế.
