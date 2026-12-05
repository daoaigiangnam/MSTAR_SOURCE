# ĐỀ ÁN TỔNG THỂ M-TECH CARE 2.0
## Nền tảng quản trị dịch vụ CNTT, tài sản, hạ tầng, an toàn thông tin và hỗ trợ khách hàng bằng AI

> **Tài liệu trình Ban Điều hành (BOD)**  
> Phiên bản: 1.1 – Đề xuất ý tưởng và định hướng sản phẩm  
> Trạng thái: Ý tưởng ban đầu; chưa thành lập dự án, chưa bổ nhiệm Project Manager (PM), chưa chốt ngân sách, nhân sự, công nghệ hoặc tiến độ  
> Đơn vị đề xuất: Khối/Công ty Dịch vụ CNTT  
>
> **Lưu ý về giai đoạn hiện tại:** M-Tech Care 2.0 hiện mới là ý tưởng/đề án để BOD xem xét. Các chức năng và sơ đồ trong tài liệu thể hiện định hướng mong muốn, chưa phải đặc tả đã được phê duyệt hoặc cam kết triển khai. Nếu được chấp thuận chủ trương, cần tổ chức Giai đoạn 0 để khảo sát, xác định Product Owner, PM/đầu mối điều phối, nhóm nghiệp vụ, phạm vi MVP, nguồn lực, ngân sách và kế hoạch thực tế.

---

# 1. Tóm tắt điều hành

M-Tech Care 2.0 được đề xuất là nền tảng quản trị và vận hành dịch vụ CNTT tập trung dành cho mô hình IT Outsourcing / Managed Service Provider (MSP). Hệ thống giúp M-Techcare quản lý xuyên suốt mọi thông tin và hoạt động của khách hàng: từ hợp đồng, dịch vụ, thời hạn gia hạn, tài sản CNTT, máy tính, máy chủ, mạng, NAS, hosting, domain, SSL, bản quyền phần mềm, tài khoản quản trị, yêu cầu hỗ trợ, sự cố, thay đổi, quy trình nội bộ đến hồ sơ kiểm toán an toàn thông tin.

Khách hàng có một **Cổng Web Portal** để gửi yêu cầu, theo dõi tiến độ, trao đổi với đội ngũ IT, phê duyệt và đánh giá chất lượng dịch vụ. Đội ngũ M-Techcare làm việc trên một hệ thống điều hành tập trung, có quy trình, SLA, phân công, nhật ký và báo cáo.

Nền tảng đồng thời tạo ra dữ liệu vận hành có cấu trúc để hỗ trợ quản trị theo hướng ISO/IEC 27001:2022, lưu vết hoạt động, quản lý rủi ro, kiểm soát truy cập, bằng chứng và hành động khắc phục. AI được tích hợp như một trợ lý hỗ trợ các yêu cầu đơn giản, tra cứu tri thức và hỗ trợ kỹ thuật viên; AI không tự ý thực hiện thao tác đặc quyền hoặc vượt qua quy trình phê duyệt.

**Thông điệp chính:** Chuyển từ quản lý dịch vụ CNTT phân tán bằng nhiều file, email, công cụ và kinh nghiệm cá nhân sang một nền tảng quản trị thống nhất, có quy trình, dữ liệu, trách nhiệm và khả năng kiểm toán.

# 2. Bối cảnh và vấn đề cần giải quyết

Trong mô hình cung cấp dịch vụ CNTT cho nhiều khách hàng, thông tin và công việc thường nằm rải rác ở nhiều nơi:

- Hợp đồng, phụ lục, danh mục dịch vụ và ngày gia hạn được theo dõi riêng lẻ.
- Danh sách máy tính, máy chủ, thiết bị mạng, NAS và phần mềm chưa được liên kết đầy đủ với khách hàng, địa điểm và hợp đồng.
- Domain, DNS, SSL, hosting, cloud, license, backup và bảo hành có thời hạn khác nhau; dễ bỏ sót lịch gia hạn.
- Tài khoản quản trị của khách hàng được nhiều kỹ thuật viên sử dụng; khó biết ai được cấp quyền gì, ai đã truy cập, quyền còn hiệu lực hay không.
- Yêu cầu hỗ trợ đến từ điện thoại, email, tin nhắn, Portal hoặc trao đổi trực tiếp; khó tập trung lịch sử và đo SLA.
- Quy trình thay đổi, cấp quyền, bảo trì, backup/restore, xử lý sự cố và kiểm tra định kỳ có thể chưa có biểu mẫu, phê duyệt và bằng chứng thống nhất.
- Khi khách hàng yêu cầu báo cáo hoặc khi có kiểm toán, đội ngũ phải mất thời gian tổng hợp dữ liệu từ nhiều nguồn.
- Kiến thức xử lý thường nằm trong kinh nghiệm của từng nhân viên; khó chuẩn hóa, bàn giao và mở rộng đội ngũ.

## Hệ quả đối với quản trị

1. Khó có một bức tranh đầy đủ về tình trạng dịch vụ của từng khách hàng.
2. Khó kiểm soát rủi ro bỏ sót gia hạn, bảo trì, backup, bản quyền và lỗ hổng.
3. Khó đo chính xác SLA, chất lượng dịch vụ, năng suất và chi phí vận hành.
4. Rủi ro phụ thuộc vào cá nhân và rủi ro lộ thông tin truy cập.
5. Khó chứng minh hoạt động kiểm soát khi khách hàng hoặc đơn vị đánh giá yêu cầu bằng chứng.
6. Khó mở rộng số lượng khách hàng mà không tăng tương ứng khối lượng công việc thủ công.

# 3. Tầm nhìn và mục tiêu

## 3.1. Tầm nhìn

Xây dựng M-Tech Care 2.0 thành nền tảng điều hành dịch vụ CNTT tập trung của M-Techcare, quản lý được toàn bộ vòng đời khách hàng và cung cấp một trải nghiệm dịch vụ chuyên nghiệp, minh bạch, an toàn, có thể đo lường và mở rộng.

## 3.2. Mục tiêu kinh doanh

- Nắm được toàn bộ khách hàng, hợp đồng, dịch vụ, doanh thu/chi phí và thời hạn cam kết.
- Hạn chế bỏ sót hợp đồng, domain, SSL, hosting, license, bảo hành và các kỳ bảo trì.
- Nâng cao chất lượng phục vụ bằng quy trình Ticket và SLA thống nhất.
- Giảm phụ thuộc vào cá nhân thông qua tài liệu, tri thức, quy trình và lịch sử tập trung.
- Quản lý được năng lực, khối lượng công việc và hiệu quả của đội ngũ IT Outsourcing.
- Tạo nền tảng cung cấp dịch vụ MSP có tiêu chuẩn và có thể mở rộng.
- Tăng khả năng giữ chân khách hàng nhờ minh bạch, chủ động và báo cáo dịch vụ định kỳ.

## 3.3. Mục tiêu quản trị và an toàn thông tin

- Quản lý tài sản và thông tin theo chủ sở hữu, mức độ quan trọng và vòng đời.
- Kiểm soát tài khoản đặc quyền, phân quyền tối thiểu, phê duyệt và thu hồi.
- Chuẩn hóa biểu mẫu, quy trình, kiểm soát, đánh giá rủi ro và bằng chứng.
- Có nhật ký truy vết cho các hoạt động quan trọng.
- Hỗ trợ triển khai và vận hành ISMS theo ISO/IEC 27001:2022.
- Tăng khả năng phục hồi thông qua quản lý backup, kiểm thử khôi phục và quy trình ứng phó sự cố.

# 4. Phạm vi giải pháp – Một hồ sơ tổng thể cho mỗi khách hàng

Mỗi khách hàng được quản lý theo mô hình **Customer 360**. Từ một hồ sơ khách hàng, người có thẩm quyền có thể truy cập các nhóm thông tin liên quan theo đúng quyền được cấp.

| Nhóm quản lý | Nội dung chính |
|---|---|
| Hồ sơ khách hàng | Pháp nhân, đầu mối, chi nhánh, địa điểm, người dùng, lịch làm việc |
| Hợp đồng | Hợp đồng, phụ lục, thời hạn, điều khoản, giá trị, gia hạn, nhà cung cấp |
| Dịch vụ | Danh mục dịch vụ, phạm vi, hạn mức, giờ hỗ trợ, SLA, ngoại lệ |
| Tài sản CNTT | PC, Laptop, Server, máy in, thiết bị mạng, NAS, thiết bị ngoại vi |
| Hạ tầng | On-premise, cloud, máy chủ, ảo hóa, mạng, firewall, Wi-Fi, backup |
| Dịch vụ trực tuyến | Domain, DNS, SSL/TLS, hosting, website, email, cloud subscription |
| Phần mềm và bản quyền | Phần mềm cài đặt, license, số lượng, thời hạn, tình trạng tuân thủ |
| Tài khoản truy cập | Tài khoản quản trị, quyền, người được cấp, phê duyệt, lịch sử truy cập |
| Hỗ trợ khách hàng | Portal, Ticket, Incident, Request, Problem, Change, Knowledge Base |
| Quy trình và tuân thủ | Workflow, biểu mẫu, checklist, chính sách, rủi ro, kiểm toán, CAPA |
| Báo cáo | SLA, chất lượng dịch vụ, tài sản, hạ tầng, rủi ro, KPI, chi phí và xu hướng |

## 4.1. Vòng đời khách hàng

```mermaid
flowchart LR
    A["Tiếp nhận khách hàng"] --> B["Khảo sát hiện trạng CNTT"]
    B --> C["Thiết kế dịch vụ và SLA"]
    C --> D["Hợp đồng / Phê duyệt"]
    D --> E["Onboarding khách hàng"]
    E --> F["Vận hành dịch vụ"]
    F --> G["Báo cáo và rà soát định kỳ"]
    G --> H{"Gia hạn / Thay đổi?"}
    H -->|"Gia hạn"| D
    H -->|"Tiếp tục"| F
    H -->|"Chấm dứt"| I["Offboarding / Bàn giao / Thu hồi"]
```

## 4.2. Quản lý hợp đồng dịch vụ và khách hàng tự gia hạn

Mỗi hợp đồng có thể liên kết nhiều dịch vụ, gói dịch vụ, địa điểm và phụ lục. Hệ thống quản lý tối thiểu: mã hợp đồng, pháp nhân ký kết, ngày ký, ngày hiệu lực, ngày hết hạn, chu kỳ thanh toán, giá trị, điều khoản gia hạn, thời hạn thông báo trước, phạm vi dịch vụ, hạn mức, SLA, người phụ trách và trạng thái thanh toán (nếu có tích hợp).

**Định hướng Self-service Renewal:** Khách hàng có tài khoản hợp lệ trên Customer Portal có thể chủ động:

- Xem hợp đồng đang hiệu lực, gói dịch vụ, phạm vi hỗ trợ, SLA, số lượng/hạn mức được cung cấp và ngày hết hạn.
- Xem lịch sử gia hạn, phụ lục và các thay đổi được phép công bố.
- Chọn gia hạn gói hiện tại, thay đổi chu kỳ hoặc gửi yêu cầu nâng cấp/hạ cấp dịch vụ.
- Cập nhật thông tin liên hệ, thông tin xuất hóa đơn hoặc thông tin cần thiết theo quyền được cấp.
- Gửi yêu cầu báo giá/đề nghị gia hạn và theo dõi trạng thái xử lý.
- Xác nhận đề nghị, điều khoản hoặc thực hiện thanh toán trực tuyến nếu mô hình thương mại và cổng thanh toán được phê duyệt.

**Luồng gia hạn đề xuất:**

```mermaid
flowchart TD
    A["Hệ thống theo dõi thời hạn hợp đồng"] --> B["Gửi thông báo trước hạn"]
    B --> C["Khách hàng đăng nhập Portal"]
    C --> D["Xem hợp đồng và gói dịch vụ"]
    D --> E{"Chọn phương án"}
    E -->|"Gia hạn gói hiện tại"| F["Gửi yêu cầu gia hạn"]
    E -->|"Nâng cấp / Thay đổi"| G["Gửi yêu cầu điều chỉnh dịch vụ"]
    E -->|"Không gia hạn"| H["Ghi nhận ý định kết thúc"]
    F --> I["Kiểm tra công nợ / điều khoản / giá"]
    G --> I
    I --> J["Kinh doanh / Người có thẩm quyền xác nhận"]
    J --> K{"Được chấp thuận?"}
    K -->|"Không"| L["Phản hồi và trao đổi với khách hàng"]
    K -->|"Có"| M["Khách hàng xác nhận / Thanh toán nếu áp dụng"]
    M --> N["Phát hành phụ lục / Hợp đồng gia hạn"]
    N --> O["Cập nhật thời hạn và entitlement dịch vụ"]
    O --> P["Thông báo kết quả và lưu lịch sử"]
```

Các mốc nhắc gia hạn cần cấu hình theo chính sách, ví dụ 120/90/60/30/7 ngày. Khách hàng có thể khởi tạo yêu cầu gia hạn bất kỳ lúc nào trong khoảng thời gian được cho phép; hệ thống không bắt buộc khách hàng phải chờ nhân viên liên hệ.

**Nguyên tắc kiểm soát thương mại:** Tự gia hạn là khả năng khách hàng chủ động khởi tạo và theo dõi quy trình, không mặc nhiên có nghĩa hệ thống tự ký hợp đồng hoặc tự trừ tiền. Việc gia hạn có hiệu lực phải tuân theo điều khoản hợp đồng, xác nhận của các bên, phê duyệt nội bộ, kiểm tra công nợ và quy định pháp lý. Tự động gia hạn/thanh toán chỉ được bật khi có thỏa thuận rõ ràng, cơ chế ủy quyền hợp lệ và được BOD phê duyệt.

## 4.3. Quản lý danh mục dịch vụ

Mỗi dịch vụ cần có phạm vi công việc, điều kiện hỗ trợ, giờ làm việc, SLA, mức độ ưu tiên, số lượng thiết bị/người dùng/địa điểm được bao gồm, hạn mức và ngoại lệ. Khi tiếp nhận Ticket, hệ thống đối chiếu dịch vụ trong hợp đồng để xác định trách nhiệm, SLA và trường hợp ngoài phạm vi.

# 5. Quản lý tài sản CNTT và hạ tầng

## 5.1. IT Asset Management (ITAM)

Quản lý vòng đời tài sản:

- Mua sắm/tiếp nhận.
- Gán mã tài sản và thông tin định danh.
- Gán khách hàng, đơn vị, địa điểm và người sử dụng.
- Bàn giao, điều chuyển, thu hồi.
- Bảo hành, bảo trì, sửa chữa.
- Kiểm kê định kỳ và đối chiếu dữ liệu Agent.
- Thanh lý và lưu hồ sơ.

Nhóm tài sản: Desktop, Laptop, Workstation, Server vật lý/ảo, máy in, UPS, Firewall, Router, Switch, Access Point, NAS, thiết bị lưu trữ và các tài sản CNTT khác.

## 5.2. Quản lý hạ tầng và dịch vụ kỹ thuật

Theo dõi máy chủ, hệ điều hành, CPU/RAM/disk, ảo hóa, tình trạng dịch vụ, thiết bị mạng, VPN, NAS, dung lượng lưu trữ, backup, website, domain, DNS, SSL, hosting, cloud và license.

Với mỗi đối tượng cần có chủ sở hữu, mức độ quan trọng, nhà cung cấp, ngày hết hạn, nguồn dữ liệu, lần kiểm tra gần nhất, lịch bảo trì và Ticket liên quan.

## 5.3. Agent kiểm kê

Agent dự kiến hỗ trợ Windows, macOS và Linux để thu thập thông tin đã được khách hàng cho phép như phần cứng, hệ điều hành, phần mềm, địa chỉ mạng, phiên bản và trạng thái hoạt động. Agent có định danh riêng, chính sách thu thập, heartbeat, cập nhật có chữ ký và khả năng thu hồi.

Agent mặc định hoạt động theo nguyên tắc thu thập tối thiểu và kết nối đi. Không triển khai thực thi lệnh shell tùy ý trong phạm vi MVP.

## 5.4. Sơ đồ liên kết tài sản và giám sát

```mermaid
flowchart TB
    T["Khách hàng / Địa điểm"] --> A["Danh mục tài sản ITAM"]
    A --> PC["PC / Laptop"]
    A --> SV["Server / VM"]
    A --> NW["Firewall / Switch / Wi-Fi"]
    A --> NAS["NAS / Backup"]
    PC --> AG["Agent kiểm kê"]
    SV --> AG
    NW --> MON["Zabbix / SNMP / API"]
    NAS --> MON
    AG --> INV["Inventory & Change History"]
    MON --> EVT["Sự kiện giám sát"]
    INV --> CMDB["Hồ sơ cấu hình / CMDB"]
    EVT --> CMDB
    CMDB --> TKT["Incident / Ticket"]
    TKT --> OPS["Đội IT xử lý"]
```

# 6. Cổng Web Portal – Kênh hỗ trợ khách hàng chính thức

Khách hàng được cấp tài khoản để sử dụng Web Portal, không cần biết quy trình nội bộ của IT. Portal là nơi tập trung yêu cầu và trao đổi chính thức.

## 6.1. Chức năng Portal

- Đăng nhập, MFA/SSO theo chính sách.
- Trang tổng quan yêu cầu của cá nhân/đơn vị.
- Tạo yêu cầu hỗ trợ theo biểu mẫu từng dịch vụ.
- Tra cứu Ticket, trạng thái, người phụ trách và tiến độ.
- Bổ sung thông tin, trao đổi và gửi tệp.
- Xác nhận kết quả, yêu cầu mở lại và đánh giá dịch vụ.
- Xem dịch vụ/hợp đồng/tài sản/báo cáo được công bố theo quyền.
- Gửi yêu cầu phê duyệt như cấp quyền, thay đổi hoặc mua sắm khi được cấu hình.

## 6.2. Quy trình Ticket

```mermaid
flowchart TD
    A["Khách hàng đăng nhập Portal"] --> B["Chọn dịch vụ / Loại yêu cầu"]
    B --> C["Điền biểu mẫu và gửi yêu cầu"]
    C --> D["Tạo Ticket + Mã yêu cầu"]
    D --> E["Đối chiếu khách hàng / Hợp đồng / SLA"]
    E --> F["Phân loại và xác định mức ưu tiên"]
    F --> G["Đưa vào hàng đợi / Phân công"]
    G --> H["Kỹ thuật viên tiếp nhận"]
    H --> I["Chẩn đoán và xử lý"]
    I --> J{"Cần khách hàng bổ sung?"}
    J -->|"Có"| K["Chờ khách hàng phản hồi"]
    K --> I
    J -->|"Không"| L["Cập nhật giải pháp"]
    L --> M["Khách hàng xác nhận / Đánh giá"]
    M --> N{"Đạt yêu cầu?"}
    N -->|"Chưa"| I
    N -->|"Đạt"| O["Đóng Ticket"]
    O --> P["Cập nhật SLA / KPI / Lịch sử"]
```

## 6.3. Quy trình ITSM được hỗ trợ

- **Incident Management:** khôi phục dịch vụ khi có sự cố.
- **Service Request Management:** xử lý yêu cầu tiêu chuẩn như cấp tài khoản, cài phần mềm, cấp thiết bị, VPN.
- **Problem Management:** phân tích nguyên nhân gốc và ngăn sự cố tái diễn.
- **Change Management:** đánh giá rủi ro, phê duyệt, triển khai, kiểm thử và rollback.
- **Knowledge Management:** quản lý hướng dẫn, FAQ, known error và tri thức xử lý.
- **SLA & Escalation:** theo dõi phản hồi, giải quyết, tạm dừng, chuyển cấp và cảnh báo vi phạm.

## 6.4. Nguyên tắc bảo mật Portal

Khách hàng chỉ nhìn thấy dữ liệu trong phạm vi được cấp. Trao đổi công khai được tách biệt với ghi chú nội bộ. Tệp đính kèm phải kiểm tra quyền và mã độc. Ghi chú nội bộ, thông tin xác thực và dữ liệu vận hành nhạy cảm không được xuất hiện trong Portal, email hoặc thông báo khách hàng.

# 7. Quản lý tài khoản khách hàng và bảo vệ thông tin truy cập

Đây là một phân hệ nhạy cảm vì nhân viên IT Outsourcing có thể được khách hàng ủy quyền truy cập máy chủ, firewall, NAS, hosting, domain, Microsoft 365, Google Workspace và các hệ thống nghiệp vụ.

## 7.1. Quản lý danh mục tài khoản

Mỗi hồ sơ tài khoản gồm khách hàng, hệ thống, định danh tài khoản, chủ sở hữu, người phê duyệt, nhân sự được phép, mục đích, mức đặc quyền, MFA, ngày cấp, hạn dùng, lịch rà soát và trạng thái.

## 7.2. Cơ chế bảo vệ

- Tích hợp Vault/PAM chuyên dụng; không lưu mật khẩu dạng rõ trong cơ sở dữ liệu nghiệp vụ.
- Secret được mã hóa và quản lý khóa độc lập.
- Nhân sự phải được cấp quyền theo khách hàng, hệ thống, vai trò và thời hạn.
- Truy xuất thông tin nhạy cảm cần xác thực mạnh và có nhật ký.
- Hỗ trợ yêu cầu cấp quyền, phê duyệt, thu hồi và xoay vòng.
- Có quy trình khẩn cấp và hậu kiểm.
- Khi nhân sự chuyển nhóm/nghỉ việc, hệ thống kích hoạt quy trình rà soát và thu hồi ở hệ thống đích.

## 7.3. Luồng cấp quyền truy cập

```mermaid
flowchart TD
    A["Kỹ thuật viên tạo yêu cầu truy cập"] --> B["Chọn khách hàng / Hệ thống / Mục đích"]
    B --> C["Kiểm tra vai trò và phạm vi"]
    C --> D["Chủ sở hữu có thẩm quyền phê duyệt"]
    D --> E{"Được phê duyệt?"}
    E -->|"Không"| F["Từ chối và lưu lý do"]
    E -->|"Có"| G["Cấp quyền có thời hạn"]
    G --> H["Truy xuất qua Vault / PAM"]
    H --> I["Ghi nhật ký truy cập"]
    I --> J["Hết hạn / Thu hồi / Xoay vòng"]
    J --> K["Rà soát và lưu bằng chứng"]
```

# 8. Quản trị quy trình, biểu mẫu và hỗ trợ ISO/IEC 27001

Mục tiêu là đưa các hoạt động kiểm soát lên hệ thống thay vì chỉ lưu file rời. Mỗi quy trình cần có chủ sở hữu, phiên bản, người phê duyệt, thời hạn, kết quả và bằng chứng.

## 8.1. Các nhóm quy trình

- Quản lý tài sản và kiểm kê.
- Tiếp nhận và xử lý yêu cầu.
- Quản lý sự cố và sự cố nghiêm trọng.
- Quản lý thay đổi và cửa sổ bảo trì.
- Cấp mới, thay đổi và thu hồi quyền truy cập.
- Backup, kiểm tra backup và kiểm thử khôi phục.
- Quản lý lỗ hổng và cập nhật bản vá.
- Quản lý nhà cung cấp và dịch vụ thuê ngoài.
- Onboarding/offboarding nhân viên và khách hàng.
- Rà soát quyền truy cập định kỳ.
- Đánh giá nội bộ, quản lý phát hiện và hành động khắc phục.

## 8.2. Thành phần ISMS

- Phạm vi và bối cảnh ISMS.
- Chính sách, mục tiêu và trách nhiệm.
- Danh mục tài sản và chủ sở hữu.
- Phương pháp đánh giá rủi ro, Risk Register và kế hoạch xử lý.
- Statement of Applicability (SoA) và ánh xạ kiểm soát.
- Quản lý phiên bản chính sách/quy trình.
- Nhật ký thực hiện và bằng chứng.
- Đánh giá nội bộ, phát hiện, CAPA.
- Xem xét của lãnh đạo và theo dõi mục tiêu.

## 8.3. Thư viện quy trình vận hành chuẩn dùng chung cho khách hàng

Đây là một năng lực sản phẩm quan trọng: M-Tech Care 2.0 không chỉ quản lý quy trình nội bộ của M-Techcare, mà còn cung cấp **thư viện quy trình mẫu (Standard Process Library)** để khách hàng có thể sử dụng ngay, kể cả doanh nghiệp chưa có bộ quy trình vận hành CNTT bài bản.

Nền tảng đóng vai trò như một bộ khung vận hành có hướng dẫn. Khách hàng lựa chọn quy trình phù hợp, áp dụng theo mẫu chuẩn, sau đó cấu hình lại tên đơn vị, vai trò, cấp phê duyệt, thời hạn, biểu mẫu, mức độ ưu tiên và yêu cầu kiểm soát cho phù hợp với thực tế của mình.

### Cách hoạt động

1. **M-Tech Care cung cấp bộ mẫu chuẩn:** quy trình, checklist, biểu mẫu, hướng dẫn, RACI tham khảo, điều kiện đầu vào/đầu ra, bước phê duyệt và bằng chứng cần lưu.
2. **Khách hàng chọn quy trình cần áp dụng:** có thể bắt đầu từ một số quy trình cơ bản như tiếp nhận yêu cầu IT, cấp tài khoản, bàn giao thiết bị, xử lý sự cố, thay đổi hệ thống, backup/restore và offboarding.
3. **Tạo bản áp dụng riêng cho từng khách hàng:** khách hàng cấu hình người phụ trách, bộ phận, cấp duyệt, SLA nội bộ, biểu mẫu và các bước phù hợp.
4. **Vận hành trên dữ liệu riêng:** mọi Ticket, biểu mẫu đã điền, hồ sơ, tệp đính kèm, phê duyệt, nhật ký và bằng chứng phát sinh đều thuộc Tenant của khách hàng đó.
5. **Cập nhật phiên bản mẫu:** khi thư viện chuẩn có phiên bản mới, hệ thống thông báo nội dung thay đổi và cho phép quản trị viên khách hàng xem xét, thử nghiệm, chấp thuận cập nhật; không tự ghi đè quy trình đang vận hành nếu chưa được cho phép.

### Ví dụ thư viện quy trình có thể cung cấp

| Nhóm | Quy trình mẫu |
|---|---|
| IT Service Desk | Tiếp nhận yêu cầu, phân loại, xử lý, xác nhận và đóng Ticket |
| Nhân sự & tài khoản | Onboarding, cấp mới, thay đổi và thu hồi tài khoản |
| Tài sản CNTT | Mua sắm, bàn giao, điều chuyển, kiểm kê và thanh lý |
| Hạ tầng | Bảo trì máy chủ, thiết bị mạng, NAS và hệ thống cloud |
| An toàn thông tin | Báo cáo sự cố, quản lý lỗ hổng, rà soát quyền truy cập |
| Vận hành dữ liệu | Backup, kiểm tra backup, khôi phục và kiểm thử DR |
| Thay đổi hệ thống | Đề xuất, đánh giá rủi ro, phê duyệt, triển khai và rollback |
| Nhà cung cấp | Đánh giá, tiếp nhận dịch vụ, theo dõi SLA và gia hạn |
| Quản trị | Quản lý tài liệu, đánh giá nội bộ, phát hiện và CAPA |

### Phân tách dữ liệu và quyền sở hữu

Thư viện quy trình mẫu là nội dung chuẩn do nền tảng quản lý và được phân phối có kiểm soát. Khi khách hàng áp dụng, hệ thống tạo bản quy trình/phiên bản cấu hình riêng cho Tenant đó. **Mỗi khách hàng có dữ liệu vận hành riêng biệt**, bao gồm người dùng, đơn vị, Ticket, biểu mẫu, thông tin tài sản, phê duyệt, tệp, nhật ký và bằng chứng. Khách hàng A không được xem hoặc tìm kiếm dữ liệu của khách hàng B; nhân sự M-Techcare cũng chỉ được truy cập theo phân quyền và phạm vi hợp đồng được ủy quyền.

Không dùng dữ liệu vận hành của khách hàng này để hiển thị cho khách hàng khác. Nếu có nhu cầu phân tích xu hướng tổng hợp hoặc cải tiến mẫu quy trình, phải áp dụng cơ chế ẩn danh/tổng hợp, có căn cứ sử dụng dữ liệu và tuân thủ thỏa thuận với khách hàng.

### Giá trị mang lại cho doanh nghiệp chưa có quy trình

- Không phải bắt đầu từ trang giấy trắng hoặc thuê tư vấn xây toàn bộ quy trình ngay từ đầu.
- Có hướng dẫn từng bước, vai trò, biểu mẫu, checklist và bằng chứng cần lưu.
- Có thể triển khai từng quy trình nhỏ, không cần áp dụng đồng loạt.
- Tạo lịch sử vận hành và dữ liệu thực tế để dần hoàn thiện quản trị.
- Có nền tảng tham chiếu cho việc xây dựng hệ thống quản lý theo thông lệ ITSM và hỗ trợ chuẩn bị ISMS/ISO phù hợp.

**Lưu ý:** Quy trình mẫu là bộ khung tham khảo, không tự động bảo đảm doanh nghiệp tuân thủ pháp luật hoặc đạt chứng nhận ISO. Khách hàng vẫn phải đánh giá tính phù hợp, phê duyệt, truyền thông và thực sự vận hành quy trình theo bối cảnh của mình.

### Luồng khách hàng áp dụng quy trình mẫu

```mermaid
flowchart TD
    A["Thư viện quy trình chuẩn của nền tảng"] --> B["Khách hàng lựa chọn quy trình"]
    B --> C["Tạo bản quy trình riêng trong Tenant"]
    C --> D["Cấu hình vai trò / bộ phận / cấp duyệt"]
    D --> E["Tùy chỉnh biểu mẫu / SLA / checklist"]
    E --> F["Quản trị khách hàng phê duyệt ban hành"]
    F --> G["Nhân viên thực hiện trên Portal"]
    G --> H["Lưu Ticket / dữ liệu / phê duyệt / bằng chứng riêng"]
    H --> I["Theo dõi KPI và cải tiến"]
    J["Phiên bản mẫu mới"] --> K["Thông báo cập nhật"]
    K --> L["Khách hàng xem xét và quyết định áp dụng"]
    L --> C
```

## 8.3. Luồng kiểm soát và kiểm toán

```mermaid
flowchart TD
    A["Xác định phạm vi / Yêu cầu kiểm soát"] --> B["Đánh giá rủi ro"]
    B --> C["Chọn kiểm soát và chủ sở hữu"]
    C --> D["Tạo chính sách / Quy trình / Checklist"]
    D --> E["Phê duyệt và ban hành"]
    E --> F["Thực hiện định kỳ hoặc theo sự kiện"]
    F --> G["Thu thập bằng chứng"]
    G --> H["Rà soát / Đánh giá nội bộ"]
    H --> I{"Có phát hiện?"}
    I -->|"Không"| J["Theo dõi hiệu lực"]
    I -->|"Có"| K["Ghi nhận phát hiện / CAPA"]
    K --> L["Phân tích nguyên nhân và khắc phục"]
    L --> M["Xác minh hiệu lực"]
    M --> J
    J --> N["Báo cáo / Xem xét lãnh đạo"]
```

**Lưu ý:** M-Tech Care hỗ trợ tổ chức vận hành ISMS và chuẩn bị bằng chứng. Việc sử dụng phần mềm không tự động đồng nghĩa tổ chức đáp ứng hoặc được chứng nhận ISO/IEC 27001; kết quả còn phụ thuộc phạm vi, thực tế vận hành, đánh giá rủi ro và đánh giá độc lập.

# 9. AI IT Support Agent

AI là lớp hỗ trợ người dùng và đội IT, khai thác tri thức nội bộ đã được phê duyệt và dữ liệu mà người dùng có quyền truy cập.

## 9.1. Các tình huống sử dụng

- Trả lời câu hỏi thường gặp: Wi-Fi, email, máy in, VPN, mật khẩu, hướng dẫn phần mềm.
- Tìm kiếm Knowledge Base và hướng dẫn xử lý theo từng khách hàng/phạm vi.
- Hỗ trợ người dùng tạo Ticket và chọn đúng danh mục.
- Tóm tắt lịch sử Ticket và đề xuất bước xử lý cho kỹ thuật viên.
- Phân loại yêu cầu, gợi ý mức độ ưu tiên và nhóm xử lý.
- Nhắc người dùng bổ sung thông tin còn thiếu.
- Hỗ trợ soạn báo cáo, checklist và biên bản xử lý.
- Gợi ý quy trình/biểu mẫu phù hợp với yêu cầu.

## 9.2. Ranh giới an toàn

- AI chỉ truy xuất dữ liệu theo quyền của người đang sử dụng.
- Phải phân tách dữ liệu giữa khách hàng.
- Không đưa mật khẩu, token, private key hoặc secret vào mô hình.
- Không tự ý restart server, thay đổi firewall, xóa dữ liệu, cấp quyền hoặc thực hiện thao tác đặc quyền.
- Hành động có ảnh hưởng dịch vụ phải được người có thẩm quyền phê duyệt.
- Nội dung do AI tạo cần được nhận diện và có cơ chế người thật xác nhận khi phù hợp.
- Có nhật ký truy vấn/tác vụ theo chính sách nhưng không ghi secret hoặc dữ liệu nhạy cảm không cần thiết.

## 9.3. Luồng AI hỗ trợ người dùng

```mermaid
flowchart TD
    A["Người dùng hỏi AI trên Portal"] --> B["Xác thực danh tính và Tenant"]
    B --> C["Kiểm tra quyền truy cập"]
    C --> D["Tìm kiếm Knowledge Base được phép"]
    D --> E["AI tạo câu trả lời / Hướng dẫn"]
    E --> F{"Người dùng tự xử lý được?"}
    F -->|"Có"| G["Xác nhận kết quả / Đánh giá"]
    F -->|"Không"| H["AI hỗ trợ tạo Ticket"]
    H --> I["Ticket vào quy trình ITSM"]
    I --> J["Kỹ thuật viên tiếp nhận"]
    J --> K["Cập nhật tri thức sau xử lý"]
```

# 10. Báo cáo, KPI và điều hành dịch vụ

## 10.1. Dashboard dành cho BOD

- Tổng số khách hàng đang hoạt động.
- Giá trị hợp đồng và doanh thu dịch vụ theo kỳ (khi tích hợp dữ liệu thương mại).
- Hợp đồng và dịch vụ sắp hết hạn.
- Tình trạng SLA và mức độ hài lòng khách hàng.
- Số lượng Ticket, tồn đọng, quá hạn và xu hướng.
- Tình trạng tài sản/hạ tầng quan trọng.
- Rủi ro an toàn thông tin và hành động khắc phục quá hạn.
- Năng lực, tải công việc và hiệu quả đội ngũ.
- Tình hình triển khai và chi phí vận hành nền tảng.

## 10.2. Dashboard dành cho Service Manager / IT Lead

- Ticket theo khách hàng, dịch vụ, ưu tiên, kỹ thuật viên và trạng thái.
- SLA phản hồi/giải quyết, vi phạm và nguyên nhân.
- Ticket chờ khách hàng, chờ nhà cung cấp, chờ phê duyệt.
- Incident lớn, Change sắp triển khai và lịch bảo trì.
- Agent mất kết nối, thiết bị chưa kiểm kê, tài sản thiếu người quản lý.
- Domain/SSL/license/backup sắp hết hạn hoặc có cảnh báo.
- Tình trạng tích hợp, đồng bộ và hàng đợi lỗi.
- Checklist, kiểm soát và CAPA quá hạn.

## 10.3. KPI đề xuất

| Nhóm KPI | Chỉ số tham khảo |
|---|---|
| Dịch vụ | Tỷ lệ đạt SLA, thời gian phản hồi, thời gian giải quyết |
| Ticket | Ticket mới/đóng/tồn, tỷ lệ mở lại, tuổi Ticket |
| Khách hàng | CSAT, tỷ lệ phản hồi, số sự cố lặp lại |
| Tài sản | Tỷ lệ kiểm kê, tài sản có chủ sở hữu, Agent hoạt động |
| Hạ tầng | Tính sẵn sàng, cảnh báo nghiêm trọng, backup đạt kiểm tra |
| Quy trình | Checklist đúng hạn, phê duyệt tồn, CAPA quá hạn |
| Bảo mật | Quyền chưa rà soát, tài khoản đặc quyền, phát hiện chưa xử lý |
| Vận hành | Khối lượng theo nhóm, thời gian xử lý, tỷ lệ công việc ngoài Ticket |

Mọi KPI cần định nghĩa công thức, nguồn dữ liệu, kỳ tính, điều kiện loại trừ, người sở hữu và phiên bản. Không sử dụng chỉ số chưa được xác thực để đánh giá nhân sự hoặc cam kết với khách hàng.

# 11. Kiến trúc giải pháp tổng thể

Đề xuất phát triển nghiệp vụ lõi trên một nền tảng thống nhất, tích hợp các công cụ chuyên dụng thay vì viết lại tất cả hệ thống giám sát, lưu trữ log hoặc bảo mật.

```mermaid
flowchart TB
    subgraph UX["LỚP GIAO DIỆN"]
      P["Customer Web Portal"]
      M["MSP Operations Console"]
      B["BOD Dashboard"]
    end
    subgraph CORE["M-TECH CARE CORE"]
      C["Customer 360 / Contract / Service"]
      I["ITSM / SLA / Workflow"]
      A["ITAM / CMDB / Agent"]
      V["Credential Vault Integration"]
      G["ISMS / Risk / Audit / Evidence"]
      R["KPI / Reporting"]
      AI["AI Support Agent"]
    end
    subgraph INT["LỚP TÍCH HỢP"]
      Z["Zabbix / Monitoring"]
      W["Wazuh / Security"]
      O["NAS / Firewall / Network API"]
      MS["Microsoft 365 / Entra"]
      GO["Google Workspace"]
      BX["Bitrix24 / Email / Webhook"]
    end
    subgraph DATA["LỚP DỮ LIỆU"]
      DB["MySQL / MariaDB"]
      Q["Redis / Queue"]
      S["S3 Object Storage"]
      LOG["Metrics / Logs Platform"]
      SEC["Vault / KMS"]
    end
    UX --> CORE
    CORE <--> INT
    CORE --> DATA
```

## 11.1. Công nghệ định hướng

| Thành phần | Đề xuất ban đầu | Vai trò |
|---|---|---|
| Backend | Laravel Modular Monolith | Nghiệp vụ lõi, API, workflow |
| Frontend | Vue 3 + TypeScript | Portal và MSP Console |
| Database | MySQL 8 hoặc MariaDB đã kiểm thử | Dữ liệu nghiệp vụ |
| Queue/Cache | Redis | Tác vụ nền, cache, đồng bộ |
| Agent | Go | Thu thập kiểm kê đa nền tảng |
| Object Storage | S3-compatible / MinIO | Tệp, bằng chứng, bản xuất |
| Monitoring | Zabbix / Prometheus / Grafana | Hạ tầng và chỉ số |
| Security Monitoring | Wazuh | Endpoint và sự kiện bảo mật |
| Secrets | Vault/PAM chuyên dụng | Secret và truy cập đặc quyền |
| Deployment | Docker | Đóng gói và triển khai |

Đây là định hướng kiến trúc để đánh giá, chưa phải quyết định công nghệ cuối cùng. Cần khảo sát mã nguồn hiện hữu, năng lực đội ngũ, chi phí bản quyền, yêu cầu triển khai và quy mô thực tế trước khi chốt.

## 11.2. Mô hình triển khai

- **SaaS dùng chung:** phục vụ nhiều khách hàng, phân tách dữ liệu chặt chẽ.
- **SaaS chuyên biệt:** tài nguyên riêng cho khách hàng có yêu cầu cô lập cao.
- **On-premise:** triển khai tại hạ tầng khách hàng.
- **Hybrid:** Collector/Agent tại chỗ, đồng bộ dữ liệu theo chính sách được cho phép.

# 12. Bảo mật, phân quyền và quản trị dữ liệu

## 12.1. Phân quyền theo vai trò và phạm vi

Các vai trò tham chiếu: Platform Owner, MSP Administrator, Service Manager, IT Team Lead, IT Engineer, Security/Compliance Officer, Vault Administrator, Customer Admin, Customer Approver, Customer User và Auditor.

Quyền được kiểm tra theo Tenant, khách hàng, tổ chức, địa điểm, dịch vụ, tài sản, Ticket và hành động cụ thể. Người dùng không mặc định có quyền xem toàn bộ dữ liệu khách hàng.

## 12.2. Nguyên tắc bắt buộc

- MFA cho tài khoản đặc quyền.
- Phân tách dữ liệu giữa các khách hàng.
- Mã hóa dữ liệu khi truyền và khi lưu phù hợp.
- Quản lý vòng đời secret, token và khóa mã hóa.
- Nhật ký thao tác quan trọng và truy cập đặc quyền.
- Phân loại dữ liệu, chính sách lưu giữ/xóa và quyền xuất dữ liệu.
- Backup, kiểm thử khôi phục và kế hoạch DR.
- Kiểm thử bảo mật trước khi phát hành.
- Kiểm soát quyền của nhân viên nội bộ và nhà cung cấp.

## Đặc tả chi tiết dành cho đội Dev

Bộ tài liệu chi tiết hơn về entity, field, validation, state machine, API, screen, background job, permission và test case:

**[M-Tech Care 2.0 – Developer-Ready Specification](../mtech-care-2.0-dev-spec/README.md)**

Đây là đặc tả logic tham chiếu; chưa phải quyết định công nghệ hoặc baseline phát triển đã phê duyệt.

---

## Bộ đặc tả nghiệp vụ tổng thể

Đề án BOD mô tả tầm nhìn và giá trị sản phẩm. Để đi sâu vào nghiệp vụ, xem bộ tài liệu định nghĩa actor, đối tượng dữ liệu, quy trình, trạng thái, business rules, phân quyền và tiêu chí nghiệm thu:

**[M-Tech Care 2.0 – Bộ đặc tả nghiệp vụ tổng thể](../mtech-care-2.0-business/README.md)**

Bộ đặc tả hiện là baseline đề xuất để khảo sát/thẩm định; chưa phải backlog được duyệt và không mặc định toàn bộ tính năng thuộc MVP.

---

## Tài liệu chi tiết các giai đoạn

Để xem mục tiêu, phạm vi công việc, kết quả bàn giao, điều kiện nghiệm thu, vai trò và các cổng quyết định của từng giai đoạn, xem tài liệu:

**[M-Tech Care 2.0 – Kế hoạch chi tiết các giai đoạn](./02-lo-trinh-cac-giai-doan.md)**

Tài liệu này là khung tham khảo ở giai đoạn ý tưởng; chưa phải tiến độ hoặc ngân sách được phê duyệt. Hiện chưa có PM và Ban dự án. Chỉ sau khi BOD xem xét Giai đoạn 0 mới xác định kế hoạch triển khai chính thức.

---

# 13. Lộ trình triển khai đề xuất

Lộ trình dưới đây là khung tham chiếu để chia giai đoạn và kiểm soát rủi ro. Thời gian chính thức cần được ước lượng sau khảo sát source code, nhân sự, phạm vi khách hàng thử nghiệm và mức độ tích hợp.

| Giai đoạn | Phạm vi | Kết quả chính |
|---|---|---|
| 0. Khảo sát và thiết kế | Source hiện hữu, nghiệp vụ, kiến trúc, ERD, bảo mật | Bộ đặc tả và quyết định kiến trúc |
| 1. Nền tảng và ITSM | Tenant, khách hàng, Portal, Ticket, SLA, thông báo | Khách hàng gửi và theo dõi yêu cầu |
| 2. Customer & Service 360 | Hợp đồng, dịch vụ, entitlement, khách hàng tự khởi tạo gia hạn | Hồ sơ khách hàng, quyền lợi dịch vụ và luồng gia hạn có kiểm soát |
| 3. ITAM & Agent | Tài sản, kiểm kê, Agent Windows/macOS/Linux | Danh mục tài sản và dữ liệu kiểm kê |
| 4. Monitoring & Integration | Zabbix, Wazuh, NAS, hệ thống ngoài | Sự kiện hạ tầng gắn với tài sản/Ticket |
| 5. Vault/PAM | Tài khoản, phê duyệt, truy cập, thu hồi | Kiểm soát truy cập đặc quyền |
| 6. Workflow & ISO | Thư viện quy trình mẫu, quy trình riêng từng Tenant, biểu mẫu, rủi ro, audit, CAPA | Khách hàng có thể áp dụng quy trình chuẩn trên dữ liệu riêng và lưu bằng chứng |
| 7. KPI & AI | Dashboard, báo cáo, AI hỗ trợ | Điều hành theo dữ liệu và hỗ trợ thông minh |

## 13.1. MVP đề xuất

MVP nên tập trung vào một vòng đời khép kín:

1. Tạo hồ sơ khách hàng và dịch vụ.
2. Cấu hình Portal, người dùng và quyền.
3. Khách hàng gửi Ticket.
4. Hệ thống tính SLA, phân công và theo dõi xử lý.
5. Kỹ thuật viên liên kết Ticket với tài sản/hạ tầng.
6. Lưu lịch sử, bằng chứng và kết quả.
7. Báo cáo SLA và chất lượng dịch vụ cho khách hàng/quản lý.

Sau khi quy trình lõi hoạt động ổn định mới mở rộng Agent, giám sát sâu, Vault/PAM, ISMS và AI.

# 14. Hiệu quả kỳ vọng và cách đo lường

Không đặt trước tỷ lệ tiết kiệm hoặc doanh thu khi chưa có số liệu nền. Đề xuất đo baseline trong giai đoạn khảo sát và so sánh sau thí điểm.

| Mục tiêu | Cách đo |
|---|---|
| Giảm bỏ sót gia hạn | Số hợp đồng/dịch vụ hết hạn không có hành động xử lý |
| Nâng chất lượng hỗ trợ | Tỷ lệ đạt SLA, thời gian phản hồi/giải quyết, CSAT |
| Minh bạch tài sản | Tỷ lệ tài sản có mã, người dùng, địa điểm và trạng thái |
| Kiểm soát truy cập | Tỷ lệ tài khoản đặc quyền có chủ sở hữu, phê duyệt và rà soát |
| Nâng chất lượng quy trình | Tỷ lệ checklist/quy trình hoàn thành đúng hạn, CAPA quá hạn |
| Giảm thao tác thủ công | Thời gian tổng hợp báo cáo và số bước xử lý thủ công |
| Giảm phụ thuộc cá nhân | Tỷ lệ quy trình có runbook, người dự phòng và lịch sử bàn giao |
| Tăng khả năng kiểm toán | Thời gian tập hợp hồ sơ và tỷ lệ bằng chứng hợp lệ |

# 15. Rủi ro chính và biện pháp kiểm soát

| Rủi ro | Biện pháp |
|---|---|
| Phạm vi dự án quá lớn | Chia giai đoạn, ưu tiên MVP và nghiệm thu theo luồng đầu-cuối |
| Rò rỉ dữ liệu khách hàng | Tenant isolation, RBAC, kiểm thử truy cập chéo |
| Lộ tài khoản quản trị | Vault/PAM, MFA, quyền tối thiểu, audit và thu hồi |
| Dữ liệu kiểm kê không chính xác | Chuẩn hóa nguồn, đối chiếu, lưu lịch sử và người xác nhận |
| Cảnh báo giám sát quá nhiều | Loại trùng, ngưỡng, cửa sổ bảo trì, phân mức |
| Tích hợp hệ thống ngoài không ổn định | Connector độc lập, retry, hàng đợi lỗi, giám sát đồng bộ |
| Nhân viên không sử dụng hệ thống | Quy trình vận hành chuẩn, đào tạo, KPI và hỗ trợ thay đổi |
| AI trả lời sai hoặc lộ dữ liệu | RAG theo quyền, giới hạn dữ liệu, người xác nhận, không cho tự thao tác đặc quyền |
| Hiểu nhầm hệ thống đồng nghĩa chứng nhận ISO | Xác định rõ trách nhiệm ISMS và đánh giá độc lập |

# 16. Các nội dung cần BOD xem xét và thống nhất

Đề nghị Ban Điều hành xem xét chủ trương theo các nội dung:

1. Thống nhất định hướng xây dựng M-Tech Care 2.0 là nền tảng điều hành dịch vụ IT Outsourcing/MSP.
2. Thống nhất phạm vi định hướng: Customer 360, hợp đồng/dịch vụ và khách hàng tự gia hạn, ITSM/Portal, ITAM/CMDB, hạ tầng, thư viện quy trình mẫu dùng chung có dữ liệu riêng từng khách hàng, Vault/PAM, ISMS/ISO, AI và báo cáo.
3. Cho phép thực hiện giai đoạn khảo sát và thiết kế chi tiết trước khi chốt ngân sách phát triển toàn dự án; chưa xem đây là quyết định khởi động phát triển sản phẩm.
4. Hiện chưa có PM và chưa thành lập Ban dự án. Nếu BOD chấp thuận Giai đoạn 0, cần chỉ định Sponsor, Product Owner/đầu mối nghiệp vụ và PM/đầu mối điều phối phù hợp; huy động đại diện IT, vận hành dịch vụ, kinh doanh, tài chính, pháp chế và an toàn thông tin.
5. Chọn một nhóm khách hàng thí điểm, bao gồm khách hàng đã có quy trình và khách hàng chưa có quy trình chuẩn, để kiểm chứng thư viện quy trình dùng chung, khả năng tùy chỉnh và phân tách dữ liệu.
6. Thống nhất nguyên tắc bảo mật: không lưu secret dạng rõ, phân tách dữ liệu khách hàng và mọi thao tác đặc quyền phải được kiểm soát.
7. Sau giai đoạn khảo sát, trình BOD phương án đầu tư gồm nguồn lực, ngân sách, hạ tầng, chi phí bản quyền, tiến độ và hiệu quả kỳ vọng.

## Đề xuất quyết nghị

**Đề nghị BOD xem xét chấp thuận chủ trương nghiên cứu Giai đoạn 0 – Khảo sát và thiết kế chi tiết M-Tech Care 2.0, chưa phải quyết định triển khai phát triển sản phẩm.** Hiện tại đây mới là ý tưởng, chưa có PM, chưa có Ban dự án, chưa có ngân sách hoặc tiến độ được phê duyệt. Nếu được đồng ý, Giai đoạn 0 sẽ xác nhận hiện trạng source code, nhu cầu khách hàng, mô hình hợp đồng và tự gia hạn, thư viện quy trình chuẩn, cơ chế tùy chỉnh và cô lập dữ liệu từng Tenant, yêu cầu nghiệp vụ, phạm vi MVP, kiến trúc, bảo mật, vai trò/nhân sự, chi phí và kế hoạch thí điểm. Sau đó mới trình BOD quyết định có thành lập dự án, bổ nhiệm PM, phê duyệt nguồn lực/ngân sách và bước vào giai đoạn phát triển hay không.

# 17. Thông điệp kết luận

M-Tech Care 2.0 không đơn thuần là phần mềm quản lý Ticket. Đây là nền tảng quản trị toàn diện hoạt động cung cấp dịch vụ CNTT cho khách hàng.

Giá trị cốt lõi là kết nối được **khách hàng – hợp đồng – dịch vụ – tài sản – hạ tầng – tài khoản – quy trình – con người – dữ liệu – kiểm toán** thành một hệ thống thống nhất.

Khi triển khai đúng lộ trình, M-Techcare có thể chuyển từ cách vận hành dựa nhiều vào cá nhân và dữ liệu phân tán sang mô hình dịch vụ có chuẩn, có kiểm soát, đo lường được, minh bạch với khách hàng và sẵn sàng mở rộng.

---

## Phụ lục: Từ viết tắt

- **MSP:** Managed Service Provider – Nhà cung cấp dịch vụ CNTT quản lý.
- **ITSM:** IT Service Management – Quản lý dịch vụ CNTT.
- **ITAM:** IT Asset Management – Quản lý tài sản CNTT.
- **CMDB:** Configuration Management Database – Cơ sở dữ liệu cấu hình.
- **SLA:** Service Level Agreement – Cam kết mức dịch vụ.
- **OLA:** Operational Level Agreement – Cam kết vận hành nội bộ.
- **RACI:** Responsible, Accountable, Consulted, Informed – Ma trận trách nhiệm.
- **ISMS:** Information Security Management System – Hệ thống quản lý an toàn thông tin.
- **SoA:** Statement of Applicability – Tuyên bố áp dụng.
- **CAPA:** Corrective and Preventive Action – Hành động khắc phục và phòng ngừa.
- **PAM:** Privileged Access Management – Quản lý truy cập đặc quyền.
- **RPO/RTO:** Mục tiêu điểm khôi phục / thời gian khôi phục.
- **MVP:** Minimum Viable Product – Phiên bản sản phẩm khả dụng tối thiểu.
