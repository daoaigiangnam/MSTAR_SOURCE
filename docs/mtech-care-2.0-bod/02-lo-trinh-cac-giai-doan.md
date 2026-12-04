# M-TECH CARE 2.0 – KẾ HOẠCH CÁC GIAI ĐOẠN ĐỀ XUẤT

> **Tài liệu chi tiết đi kèm Đề án tổng thể trình BOD**  
> Phiên bản: 1.0  
> Trạng thái: Khung kế hoạch tham khảo ở giai đoạn ý tưởng  
> Phạm vi: Mô tả các giai đoạn, mục tiêu, đầu việc, kết quả bàn giao và điều kiện chuyển giai đoạn

> **Lưu ý quan trọng:** M-Tech Care 2.0 hiện mới là ý tưởng sản phẩm. Chưa có PM, Ban dự án, ngân sách, nhân sự chính thức, tiến độ hoặc công nghệ được phê duyệt. Tài liệu này không phải kế hoạch dự án đã cam kết. Thời lượng, chi phí và nguồn lực chỉ được xác định sau Giai đoạn 0 và phải được BOD phê duyệt.

---

# 1. Mục đích và nguyên tắc triển khai

Tài liệu này cụ thể hóa lộ trình trong đề án BOD thành các giai đoạn có mục tiêu, phạm vi, đầu ra và điều kiện nghiệm thu. Mục tiêu là tránh triển khai dàn trải một hệ thống lớn ngay từ đầu, đồng thời bảo đảm mỗi giai đoạn tạo ra giá trị sử dụng được và có thể kiểm chứng.

## 1.1. Nguyên tắc

1. **Làm rõ nghiệp vụ trước khi viết phần mềm:** khảo sát người dùng, khách hàng, quy trình hiện tại, dữ liệu và hệ thống đang sử dụng.
2. **Ưu tiên luồng vận hành đầu-cuối:** khách hàng, hợp đồng/dịch vụ, Portal, Ticket, SLA, xử lý, xác nhận và báo cáo.
3. **Thiết kế đa khách hàng ngay từ nền tảng:** dữ liệu mỗi khách hàng phải được cô lập, không chờ đến giai đoạn sau mới bổ sung.
4. **Quy trình mẫu dùng chung, dữ liệu riêng:** nền tảng quản lý thư viện mẫu; từng khách hàng tạo phiên bản áp dụng riêng, tùy chỉnh và lưu dữ liệu thực thi trong Tenant của mình.
5. **Tích hợp thay vì thay thế không cần thiết:** ưu tiên kết nối Zabbix, Wazuh, Microsoft 365, Google Workspace, NAS, firewall và các hệ thống sẵn có khi phù hợp.
6. **Bảo mật là yêu cầu xuyên suốt:** IAM/RBAC, MFA, audit log, mã hóa, backup/restore, kiểm thử phân tách Tenant và quản lý secret.
7. **Thí điểm trước khi nhân rộng:** chọn nhóm khách hàng đại diện, đo kết quả và cải tiến trước khi mở rộng.
8. **Không mặc định mọi tính năng đều thuộc MVP:** các năng lực nâng cao như AI tự động hành động, PAM đầy đủ, thanh toán tự động cần đánh giá riêng.

## 1.2. Sơ đồ lộ trình tổng thể

```mermaid
flowchart LR
    P0["GĐ 0<br/>Khảo sát & thiết kế"] --> G1["GĐ 1<br/>Nền tảng & Tenant"]
    G1 --> G2["GĐ 2<br/>Customer 360 / Hợp đồng"]
    G2 --> G3["GĐ 3<br/>ITSM / Portal / SLA"]
    G3 --> G4["GĐ 4<br/>Thư viện quy trình"]
    G4 --> G5["GĐ 5<br/>ITAM / Agent / CMDB"]
    G5 --> G6["GĐ 6<br/>Monitoring & tích hợp"]
    G6 --> G7["GĐ 7<br/>Vault / ISMS / Security"]
    G7 --> G8["GĐ 8<br/>KPI / AI / Mở rộng"]
    G8 --> PILOT["Thí điểm, đánh giá<br/>và nhân rộng"]
```

Thứ tự trên là phương án tham khảo. Một số hạng mục có thể triển khai song song sau khi kiến trúc và nền tảng dữ liệu được xác nhận. Việc sắp xếp cuối cùng phụ thuộc kết quả khảo sát và quyết định của BOD.

# 2. Giai đoạn 0 – Khảo sát, xác định yêu cầu và thiết kế

<badge-placeholder />

**Mục tiêu:** Chuyển ý tưởng thành bộ yêu cầu và phương án đầu tư có căn cứ. Đây là giai đoạn cần được xem xét trước tiên; chưa phải giai đoạn phát triển sản phẩm.

### Công việc chính

- Khảo sát quy trình cung cấp dịch vụ IT Outsourcing/MSP hiện tại của M-Techcare.
- Phỏng vấn các nhóm: kinh doanh, quản lý dịch vụ, IT Help Desk, IT System, onsite, tài chính/kế toán, pháp chế và an toàn thông tin.
- Khảo sát một số khách hàng đại diện: khách hàng có quy trình vận hành tương đối hoàn chỉnh và khách hàng chưa có quy trình chuẩn.
- Kiểm kê hệ thống, phần mềm, source code, dữ liệu và các tích hợp hiện có; đánh giá khả năng tái sử dụng nếu có.
- Thu thập danh mục dịch vụ, mẫu hợp đồng, SLA, bảng giá, biểu mẫu, checklist, báo cáo và quy định hiện hành.
- Xác định nhóm người dùng, vai trò, quyền và hành trình sử dụng của M-Techcare/khách hàng.
- Phân tích yêu cầu hợp đồng, khách hàng tự yêu cầu gia hạn, phê duyệt thương mại, công nợ và thanh toán (nếu có).
- Thiết kế mô hình thư viện quy trình mẫu, cách tạo bản riêng theo Tenant, quản lý phiên bản và cơ chế cập nhật.
- Xác định yêu cầu phân tách dữ liệu Tenant, bảo mật, lưu trữ, audit, backup, DR và tuân thủ.
- Đề xuất kiến trúc, công nghệ, phương án SaaS/On-premise/Hybrid và tích hợp.
- Xác định MVP, tiêu chí nghiệm thu, kế hoạch thí điểm, nhân sự, chi phí và rủi ro.

### Kết quả bàn giao

- Business Requirements Document (BRD) / danh mục yêu cầu nghiệp vụ.
- Sơ đồ quy trình As-Is và To-Be.
- Danh mục module và phân loại MVP / Phase 2 / Future.
- Persona, User Journey, ma trận vai trò và phân quyền sơ bộ.
- Mô hình dữ liệu khái niệm, Tenant isolation và kiến trúc tổng thể.
- Danh mục tích hợp, đánh giá khả thi và phụ thuộc.
- Phương án công nghệ, hạ tầng, bảo mật và vận hành.
- Ước lượng nguồn lực, chi phí, tiến độ và kế hoạch thí điểm.
- Hồ sơ trình BOD quyết định có thành lập dự án và đầu tư hay không.

### Điều kiện kết thúc

BOD xem xét và phê duyệt phạm vi MVP, mô hình triển khai, ngân sách khung, nguồn lực, Sponsor, Product Owner, PM/đầu mối điều phối và kế hoạch thực hiện. Nếu chưa được phê duyệt, dừng ở mức đề án/thiết kế.

# 3. Giai đoạn 1 – Nền tảng hệ thống và quản trị đa khách hàng

**Mục tiêu:** Xây dựng nền móng kỹ thuật và quản trị để các phân hệ tiếp theo có thể hoạt động an toàn trên cùng một nền tảng.

### Phạm vi chức năng

- Đăng nhập, quản lý người dùng, tổ chức, nhóm và vai trò.
- Mô hình Tenant/Customer, chi nhánh, địa điểm và đơn vị.
- RBAC và phân quyền theo Tenant, khách hàng, đối tượng và hành động.
- Quản lý cấu hình nền tảng, danh mục dùng chung và tham số hệ thống.
- Audit log cho đăng nhập, thay đổi cấu hình, phân quyền và thao tác quan trọng.
- Notification framework: email, thông báo Portal và kênh tích hợp được phê duyệt.
- API nền tảng, webhook, hàng đợi tác vụ và cơ chế retry.
- Quản lý tệp đính kèm, phân quyền tải xuống và chính sách lưu trữ.
- Thiết lập môi trường Dev/Test/Production, CI/CD, giám sát ứng dụng và backup.

### Yêu cầu đặc biệt về Tenant

- Mọi bản ghi nghiệp vụ phải gắn đúng Tenant hoặc có quy tắc sở hữu rõ ràng.
- Không cho phép truy cập chéo bằng cách sửa ID trên URL/API.
- Kiểm thử truy vấn, tìm kiếm, export, file, cache, queue và báo cáo để ngăn rò rỉ chéo.
- Dữ liệu mẫu toàn nền tảng phải tách khỏi dữ liệu vận hành riêng của khách hàng.
- Có quy trình tạo, khóa, xuất dữ liệu và chấm dứt Tenant.

### Kết quả bàn giao

Nền tảng đăng nhập và phân quyền; quản trị Tenant; API lõi; audit log; thông báo; môi trường triển khai; bộ kiểm thử bảo mật Tenant isolation.

### Điều kiện nghiệm thu

- Tạo được nhiều Tenant độc lập.
- Người dùng mỗi Tenant chỉ xem và thao tác đúng phạm vi.
- Các ca kiểm thử truy cập chéo đều bị chặn.
- Audit log ghi nhận được các hành động quan trọng.
- Backup và khôi phục môi trường thử nghiệm được kiểm chứng.

# 4. Giai đoạn 2 – Customer 360, hợp đồng và dịch vụ

**Mục tiêu:** Quản lý tập trung hồ sơ khách hàng, hợp đồng và quyền lợi dịch vụ làm cơ sở cho Ticket, SLA, gia hạn và báo cáo.

### Phạm vi chức năng

- Hồ sơ pháp nhân, đầu mối liên hệ, chi nhánh, địa điểm và người dùng khách hàng.
- Danh mục dịch vụ, gói dịch vụ, phạm vi hỗ trợ, giờ làm việc và SLA.
- Hợp đồng, phụ lục, thời hạn, giá trị, điều khoản và tài liệu liên quan.
- Liên kết hợp đồng với dịch vụ, địa điểm, hạn mức thiết bị/người dùng và entitlement.
- Theo dõi hợp đồng/dịch vụ sắp hết hạn, thông báo theo mốc cấu hình.
- Lịch sử thay đổi hợp đồng, trạng thái thương thảo, gia hạn và chấm dứt.
- Phân biệt dịch vụ đang hiệu lực, tạm dừng, hết hạn và ngoài phạm vi.

### Khách hàng tự yêu cầu gia hạn

Portal cho phép người có thẩm quyền phía khách hàng:

1. Xem hợp đồng, gói dịch vụ, quyền lợi và thời hạn.
2. Khởi tạo yêu cầu gia hạn gói hiện tại.
3. Gửi yêu cầu nâng cấp, hạ cấp hoặc thay đổi dịch vụ.
4. Xem báo giá/đề nghị và trạng thái xử lý.
5. Xác nhận nội dung gia hạn theo thẩm quyền.
6. Theo dõi kết quả, phụ lục hoặc hợp đồng mới.

**Kiểm soát:** Tự khởi tạo gia hạn không đồng nghĩa tự động ký hợp đồng hay tự động trừ tiền. Phải có xác nhận, phê duyệt, kiểm tra công nợ và điều khoản hợp lệ. Thanh toán trực tuyến/tự động gia hạn là tùy chọn cần được phê duyệt riêng.

### Kết quả bàn giao

Customer 360; danh mục dịch vụ; quản lý hợp đồng; lịch nhắc hết hạn; luồng khách hàng yêu cầu gia hạn; báo cáo hợp đồng và entitlement.

### Điều kiện nghiệm thu

- Tra cứu được hồ sơ khách hàng và hợp đồng theo quyền.
- Ticket/dịch vụ có thể đối chiếu quyền lợi hợp đồng ở giai đoạn tiếp theo.
- Khách hàng gửi được yêu cầu gia hạn và theo dõi trạng thái.
- Lịch sử thay đổi và phê duyệt được lưu vết.

# 5. Giai đoạn 3 – ITSM, Customer Portal, Ticket và SLA

**Mục tiêu:** Đưa hoạt động hỗ trợ khách hàng vào một luồng thống nhất, đo lường được và có lịch sử đầy đủ.

### Phạm vi chức năng

- Customer Portal: tạo, xem, cập nhật và đánh giá Ticket.
- MSP Console: hàng đợi, phân công, chuyển nhóm, ưu tiên và xử lý.
- Incident, Service Request, Problem và Change Management theo phạm vi MVP.
- Danh mục dịch vụ/yêu cầu và biểu mẫu động.
- SLA phản hồi, SLA xử lý, lịch làm việc, ngày nghỉ và điều kiện tạm dừng.
- Escalation, cảnh báo sắp vi phạm và quá hạn.
- Trao đổi công khai với khách hàng và ghi chú nội bộ tách biệt.
- Tệp đính kèm, nhật ký trạng thái, người xử lý và lịch sử thao tác.
- CSAT, xác nhận hoàn thành và mở lại Ticket.
- Knowledge Base cơ bản và liên kết bài hướng dẫn với Ticket.

### Luồng vận hành chuẩn

```mermaid
flowchart TD
    A["Khách hàng tạo yêu cầu"] --> B["Kiểm tra Tenant / Hợp đồng / Dịch vụ"]
    B --> C["Tạo Ticket và tính SLA"]
    C --> D["Phân loại / Ưu tiên / Phân công"]
    D --> E["Kỹ thuật viên xử lý"]
    E --> F{"Cần khách hàng hoặc bên thứ ba?"}
    F -->|Có| G["Chờ phản hồi / Nhà cung cấp"]
    G --> E
    F -->|Không| H["Cập nhật giải pháp"]
    H --> I["Khách hàng xác nhận / Đánh giá"]
    I --> J["Đóng Ticket / Báo cáo KPI"]
```

### Kết quả bàn giao

Portal khách hàng; màn hình điều hành MSP; Ticket lifecycle; SLA; thông báo; báo cáo Ticket; hướng dẫn sử dụng và quy trình hỗ trợ.

### Điều kiện nghiệm thu

- Khách hàng gửi và theo dõi được yêu cầu.
- Nhân viên tiếp nhận, phân công, xử lý và cập nhật được Ticket.
- SLA tính đúng theo lịch và quy tắc đã cấu hình.
- Dữ liệu khách hàng được cô lập.
- Có thể truy xuất lịch sử và báo cáo cơ bản.

# 6. Giai đoạn 4 – Thư viện quy trình chuẩn và Workflow Builder

**Mục tiêu:** Biến M-Tech Care thành nền tảng không chỉ quản lý Ticket mà còn giúp khách hàng xây dựng và vận hành quy trình CNTT chuẩn, kể cả doanh nghiệp chưa có quy trình sẵn.

### Thiết kế sản phẩm

**A. Thư viện mẫu cấp nền tảng**

M-Techcare quản trị các mẫu chuẩn, ví dụ:

- Tiếp nhận và xử lý yêu cầu IT.
- Onboarding/offboarding nhân sự và tài khoản.
- Cấp mới, thay đổi, thu hồi quyền truy cập.
- Bàn giao, điều chuyển, kiểm kê tài sản.
- Quản lý sự cố và sự cố nghiêm trọng.
- Quản lý thay đổi hệ thống.
- Backup, kiểm tra backup và khôi phục.
- Bảo trì máy chủ, mạng, NAS và cloud.
- Quản lý lỗ hổng và cập nhật bản vá.
- Quản lý nhà cung cấp, SLA và gia hạn.
- Rà soát quyền, đánh giá nội bộ và CAPA.

Mỗi mẫu có mục đích, phạm vi, vai trò/RACI tham khảo, bước thực hiện, biểu mẫu, checklist, điều kiện đầu vào/đầu ra, cấp phê duyệt và bằng chứng cần lưu.

**B. Bản áp dụng riêng của khách hàng**

- Khách hàng chọn mẫu từ thư viện.
- Hệ thống tạo bản riêng trong Tenant.
- Khách hàng tùy chỉnh tên phòng ban, người phụ trách, cấp phê duyệt, thời hạn, SLA và biểu mẫu.
- Quản trị viên khách hàng rà soát và ban hành.
- Nhân viên thực hiện quy trình trên Portal/Workflow.
- Ticket, dữ liệu, file, phê duyệt, nhật ký và bằng chứng phát sinh thuộc Tenant của khách hàng.

**C. Quản lý phiên bản**

Khi mẫu chuẩn được cập nhật, hệ thống thông báo thay đổi. Khách hàng được xem nội dung khác biệt, thử nghiệm và quyết định áp dụng. Không tự động ghi đè quy trình đang chạy nếu chưa có sự chấp thuận.

### Nguyên tắc dữ liệu

Mẫu quy trình có thể dùng chung; bản tùy chỉnh và mọi dữ liệu thực hiện phải riêng theo Tenant. Khách hàng A không được xem quy trình nội bộ đã cấu hình, Ticket, hồ sơ, tệp hay bằng chứng riêng của khách hàng B. Dữ liệu tổng hợp phục vụ cải tiến (nếu có) phải có cơ sở sử dụng phù hợp và được ẩn danh/tổng hợp.

### Kết quả bàn giao

Thư viện quy trình mẫu; Workflow Builder ở mức phù hợp; cơ chế tạo bản riêng; versioning; phê duyệt ban hành; lịch sử thực hiện; checklist và bằng chứng.

### Điều kiện nghiệm thu

- Khách hàng chọn được mẫu và tạo bản quy trình riêng.
- Có thể tùy chỉnh vai trò, cấp duyệt, biểu mẫu và bước thực hiện.
- Mỗi Tenant chỉ xem dữ liệu quy trình của mình.
- Có lịch sử phiên bản và kiểm soát cập nhật mẫu.
- Thử nghiệm được ít nhất một quy trình từ đầu đến cuối ở khách hàng có quy trình yếu/chưa có quy trình.

# 7. Giai đoạn 5 – ITAM, CMDB và Agent

**Mục tiêu:** Quản lý tài sản và cấu hình CNTT của khách hàng, liên kết với dịch vụ, Ticket và lịch sử thay đổi.

### Phạm vi chức năng

- Danh mục tài sản: PC, Laptop, Server, VM, máy in, firewall, switch, AP, NAS và thiết bị khác.
- Mã tài sản, serial, model, cấu hình, người sử dụng, đơn vị và địa điểm.
- Vòng đời: tiếp nhận, bàn giao, điều chuyển, bảo trì, kiểm kê, thu hồi và thanh lý.
- CMDB: quan hệ giữa thiết bị, dịch vụ, ứng dụng, địa điểm và phụ thuộc.
- Theo dõi domain, DNS, SSL, hosting, license và bảo hành theo phạm vi ưu tiên.
- Agent Windows/macOS/Linux: inventory, heartbeat, phần mềm và thông tin hệ thống được cho phép.
- Đối chiếu dữ liệu Agent với danh mục tài sản; ghi nhận thay đổi.
- Liên kết Ticket với tài sản/CI liên quan.

### Kết quả bàn giao

ITAM; CMDB cơ bản; Agent theo nền tảng được chọn; báo cáo kiểm kê; lịch sử tài sản; cảnh báo vòng đời.

### Điều kiện nghiệm thu

- Quản lý được vòng đời tài sản.
- Có thể liên kết tài sản với khách hàng, địa điểm, người dùng và Ticket.
- Agent đăng ký, gửi dữ liệu và có thể thu hồi.
- Có cơ chế xác minh dữ liệu và hạn chế thu thập quá mức.

# 8. Giai đoạn 6 – Monitoring và tích hợp hệ thống

**Mục tiêu:** Kết nối dữ liệu vận hành từ các công cụ và thiết bị hiện có để phát hiện sự cố, giảm nhập liệu thủ công và hỗ trợ xử lý chủ động.

### Tích hợp dự kiến

- Zabbix / SNMP / API cho server, network, NAS và dịch vụ.
- Wazuh cho sự kiện endpoint/security theo phạm vi.
- Grafana/Prometheus/Loki cho metrics và logs khi cần.
- NAS, firewall, router, switch và thiết bị có API phù hợp.
- Microsoft 365 / Entra ID và Google Workspace.
- Email, webhook, Bitrix24 hoặc hệ thống nghiệp vụ liên quan.
- Domain/SSL/hosting và dịch vụ bên ngoài có API đáng tin cậy.

### Năng lực cần có

- Connector độc lập theo từng nhà cung cấp.
- Quản lý thông tin kết nối an toàn, giới hạn quyền API.
- Đồng bộ định kỳ và theo sự kiện.
- Retry, idempotency, hàng đợi lỗi và cảnh báo đồng bộ.
- Mapping sự kiện với Tenant, tài sản, dịch vụ và mức độ nghiêm trọng.
- Chống trùng cảnh báo, bảo trì có lịch và ngưỡng cảnh báo.
- Tạo Incident/Ticket theo quy tắc đã phê duyệt; không tự động thực hiện thay đổi rủi ro cao.

### Kết quả bàn giao

Các connector ưu tiên; trạng thái đồng bộ; bản đồ sự kiện; liên kết cảnh báo với tài sản/Ticket; báo cáo tình trạng tích hợp.

### Điều kiện nghiệm thu

- Dữ liệu nguồn được gắn đúng khách hàng và tài sản.
- Lỗi tích hợp có thể phát hiện và xử lý lại.
- Cảnh báo quan trọng tạo được Ticket theo quy tắc.
- Quyền API và secret được bảo vệ.

# 9. Giai đoạn 7 – Vault/PAM, an toàn thông tin và ISMS

**Mục tiêu:** Tăng kiểm soát tài khoản đặc quyền, quy trình an toàn thông tin và bằng chứng phục vụ quản trị/đánh giá.

### A. Credential Vault/PAM

- Danh mục tài khoản và hệ thống theo khách hàng.
- Chủ sở hữu, mục đích, người được phép và thời hạn.
- Tích hợp Vault/PAM chuyên dụng; không lưu mật khẩu dạng rõ trong DB nghiệp vụ.
- Quy trình yêu cầu, phê duyệt, truy xuất, thu hồi và xoay vòng.
- MFA, audit log, rà soát quyền và quy trình truy cập khẩn cấp.
- Tách quyền quản trị Vault khỏi người sử dụng secret.

### B. ISMS / ISO hỗ trợ vận hành

- Chính sách, quy trình, biểu mẫu và phiên bản.
- Danh mục tài sản, chủ sở hữu và phân loại.
- Risk Register, kế hoạch xử lý rủi ro và SoA.
- Checklist kiểm soát, lịch rà soát và bằng chứng.
- Incident an toàn thông tin, phát hiện, CAPA và xác minh hiệu lực.
- Đánh giá nội bộ và báo cáo xem xét lãnh đạo.

### Kết quả bàn giao

Tích hợp Vault/PAM theo phạm vi; quy trình cấp quyền; audit truy cập; module quản lý rủi ro, kiểm soát, bằng chứng và CAPA.

### Điều kiện nghiệm thu

- Secret không xuất hiện dạng rõ trong dữ liệu nghiệp vụ/log.
- Quyền truy cập có phê duyệt và thời hạn.
- Hoạt động truy xuất có nhật ký.
- Có thể quản lý phát hiện, CAPA và bằng chứng.
- Không tuyên bố phần mềm tự động giúp khách hàng đạt chứng nhận ISO; khách hàng vẫn phải thực hiện ISMS thực tế và đánh giá độc lập.

# 10. Giai đoạn 8 – Dashboard, KPI, AI và mở rộng

**Mục tiêu:** Khai thác dữ liệu đã được chuẩn hóa để hỗ trợ điều hành, cải thiện trải nghiệm và tăng năng suất.

### A. Dashboard và KPI

- BOD: khách hàng, hợp đồng, gia hạn, doanh thu (nếu có dữ liệu), SLA, rủi ro và chi phí.
- Service Manager: Ticket, backlog, SLA, tải nhóm, CSAT và xu hướng.
- IT Lead: công việc, năng suất, sự cố, tài sản, cảnh báo và quy trình.
- Khách hàng: dịch vụ, Ticket, hợp đồng, tài sản và báo cáo được phép xem.
- Định nghĩa KPI, công thức, nguồn dữ liệu, kỳ tính, điều kiện loại trừ và chủ sở hữu.

### B. AI IT Support Agent

- Tra cứu Knowledge Base theo Tenant và quyền.
- Hỗ trợ người dùng tự xử lý vấn đề cơ bản.
- Hướng dẫn chọn dịch vụ, biểu mẫu và tạo Ticket.
- Tóm tắt Ticket, phân loại và gợi ý cho kỹ thuật viên.
- Gợi ý quy trình mẫu/checklist phù hợp.
- Hỗ trợ soạn báo cáo và tổng hợp dữ liệu được phép.

**Ranh giới:** AI không tự ý cấp quyền, truy xuất secret, thay đổi firewall, restart hệ thống hoặc xóa dữ liệu. Hành động có ảnh hưởng phải qua người có thẩm quyền và workflow được phê duyệt.

### C. Mở rộng sản phẩm

- Thêm connector và Agent theo nhu cầu.
- Hoàn thiện mô hình SaaS dùng chung, SaaS chuyên biệt, On-premise và Hybrid.
- Tối ưu hiệu năng, khả năng mở rộng, DR và bảo mật.
- Xây dựng gói dịch vụ, giới hạn tính năng và mô hình thương mại.
- Đào tạo, tài liệu, hỗ trợ và quy trình release.

### Kết quả bàn giao

Dashboard theo vai trò; bộ KPI đã xác thực; AI ở phạm vi được kiểm soát; tài liệu vận hành; mô hình hỗ trợ và kế hoạch mở rộng.

### Điều kiện nghiệm thu

- Dashboard đối chiếu được với dữ liệu nguồn.
- KPI có định nghĩa và chủ sở hữu.
- AI tuân thủ phân quyền Tenant, có đánh giá chất lượng và cơ chế chuyển người thật.
- Không có hành động đặc quyền tự động ngoài chính sách.

# 11. Thí điểm, nghiệm thu tổng thể và nhân rộng

Thí điểm không nên chỉ chọn khách hàng thuận lợi nhất. Nên có ít nhất hai nhóm để kiểm chứng giá trị khác nhau:

- **Nhóm A:** khách hàng đã có quy trình tương đối rõ, để kiểm tra khả năng số hóa và tích hợp quy trình hiện tại.
- **Nhóm B:** khách hàng chưa có quy trình chuẩn, để kiểm tra thư viện quy trình mẫu, khả năng tùy chỉnh và hướng dẫn áp dụng.

### Nội dung thí điểm

- Onboarding khách hàng, người dùng và dịch vụ.
- Nhập dữ liệu hợp đồng, tài sản và danh mục dịch vụ trong phạm vi.
- Khách hàng sử dụng Portal và luồng Ticket.
- Thử yêu cầu gia hạn hợp đồng.
- Áp dụng ít nhất một quy trình mẫu và tạo bản tùy chỉnh riêng.
- Kiểm thử phân tách dữ liệu giữa các Tenant.
- Đo SLA, CSAT, thời gian xử lý và tỷ lệ hoàn thành quy trình.
- Thu thập phản hồi người dùng và lập backlog cải tiến.

### Tiêu chí quyết định nhân rộng

- Nghiệp vụ lõi vận hành ổn định.
- Không còn lỗi nghiêm trọng về phân tách dữ liệu hoặc bảo mật.
- Người dùng khách hàng và nhân viên có thể thực hiện công việc mà không cần hỗ trợ thủ công quá mức.
- Báo cáo đối chiếu được với nguồn dữ liệu.
- Có quy trình hỗ trợ, backup/restore, giám sát và xử lý sự cố.
- BOD xem xét kết quả thí điểm và phê duyệt mở rộng.

# 12. Quản trị chương trình và vai trò cần có

Hiện tại chưa có PM hoặc Ban dự án. Nếu BOD chấp thuận chuyển sang Giai đoạn 0, cần xem xét bố trí các vai trò sau:

| Vai trò | Trách nhiệm chính |
|---|---|
| Executive Sponsor | Bảo trợ, tháo gỡ vướng mắc và quyết định cấp điều hành |
| Product Owner | Chịu trách nhiệm ưu tiên sản phẩm và xác nhận giá trị nghiệp vụ |
| Project Manager | Quản lý phạm vi, kế hoạch, nguồn lực, rủi ro và báo cáo |
| Business Analyst | Khảo sát, đặc tả và quản lý yêu cầu |
| Solution Architect / Tech Lead | Kiến trúc, tiêu chuẩn kỹ thuật và tích hợp |
| Development Team | Phát triển, kiểm thử đơn vị và sửa lỗi |
| QA / Tester | Test chức năng, hồi quy, bảo mật theo kế hoạch |
| Security / Compliance | Kiểm soát an toàn thông tin và yêu cầu ISMS |
| Service Operations | Xác nhận quy trình vận hành và tham gia UAT |
| Customer Representatives | Thử nghiệm và phản hồi từ phía khách hàng |

Một người có thể kiêm nhiệm nhiều vai trò ở quy mô nhỏ, nhưng trách nhiệm phê duyệt và kiểm soát quan trọng cần được phân định rõ.

# 13. Quản lý tiến độ, ngân sách và quyết định đầu tư

Không đưa ra con số thời gian hoặc ngân sách cố định khi chưa khảo sát. Giai đoạn 0 phải ước lượng theo:

- Số lượng module trong MVP và độ phức tạp nghiệp vụ.
- Mức độ tái sử dụng source code/hệ thống hiện có.
- Số lượng tích hợp và chất lượng API của hệ thống ngoài.
- Yêu cầu bảo mật, Tenant isolation và triển khai On-premise/Hybrid.
- Số lượng khách hàng, người dùng, thiết bị và dữ liệu cần chuyển đổi.
- Năng lực đội ngũ nội bộ và nhu cầu thuê ngoài.
- Chi phí hạ tầng, bản quyền, dịch vụ bên thứ ba và vận hành dài hạn.

### Cổng quyết định (Stage Gates)

| Cổng | Thời điểm | Nội dung BOD/Steering Committee xem xét |
|---|---|---|
| Gate 0 | Sau khảo sát | Có tiếp tục thành lập dự án và đầu tư hay không |
| Gate 1 | Sau nền tảng | Tenant, bảo mật và kiến trúc có đạt yêu cầu không |
| Gate 2 | Sau Customer 360 + ITSM | Luồng nghiệp vụ lõi có đủ điều kiện thí điểm không |
| Gate 3 | Sau quy trình mẫu | Mô hình dùng chung mẫu và dữ liệu riêng có hoạt động đúng không |
| Gate 4 | Sau ITAM/tích hợp | Dữ liệu tài sản và giám sát có tin cậy không |
| Gate 5 | Sau Security/AI | Kiểm soát bảo mật và giới hạn AI có đạt không |
| Gate 6 | Sau thí điểm | Có đủ cơ sở nhân rộng và phê duyệt vận hành chính thức không |

# 14. Những nội dung cần chốt trong Giai đoạn 0

1. Khách hàng và dịch vụ mục tiêu đầu tiên.
2. MVP bao gồm module nào, module nào để giai đoạn sau.
3. Mô hình Tenant và mức độ cô lập dữ liệu.
4. Cách quản lý hợp đồng, gia hạn, báo giá, phê duyệt và thanh toán.
5. Bộ quy trình chuẩn tối thiểu cần cung cấp cho khách hàng.
6. Cơ chế khách hàng tùy chỉnh quy trình và cập nhật phiên bản.
7. Nguồn dữ liệu tài sản và phạm vi Agent.
8. Hệ thống tích hợp ưu tiên.
9. Phương án Vault/PAM và trách nhiệm quản lý secret.
10. Công nghệ, hạ tầng, triển khai và vận hành.
11. Vai trò Sponsor, Product Owner, PM và nhóm thực hiện.
12. Ngân sách, tiến độ, tiêu chí nghiệm thu và kế hoạch thí điểm.

---

# 15. Đề xuất trình BOD

**Đề nghị BOD chỉ xem xét thông qua chủ trương nghiên cứu Giai đoạn 0.** Chưa phê duyệt mặc định toàn bộ lộ trình, ngân sách phát triển hoặc ngày hoàn thành.

Sau Giai đoạn 0, nhóm phụ trách sẽ trình lại:
- Phạm vi MVP và thứ tự giai đoạn đã xác thực.
- Phương án kỹ thuật và mô hình dữ liệu.
- Nguồn lực, PM, kế hoạch và ngân sách.
- Danh sách khách hàng thí điểm.
- Rủi ro, tiêu chí nghiệm thu và phương án vận hành.

BOD sẽ quyết định có thành lập dự án và cấp nguồn lực để triển khai các giai đoạn tiếp theo hay không.

---

**Thông điệp:** M-Tech Care 2.0 nên được xây dựng theo từng bước có kiểm soát: bắt đầu từ quản trị khách hàng và dịch vụ, tạo luồng ITSM hoạt động thực tế, cung cấp quy trình chuẩn để khách hàng áp dụng, sau đó mới mở rộng tài sản, giám sát, bảo mật, AI và năng lực MSP nâng cao.
