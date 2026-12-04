# 2. Kiến trúc hệ thống

## 2.1. Nguyên tắc kiến trúc
- Ưu tiên API và hợp đồng giao tiếp rõ ràng.
- Phân tách dữ liệu khách hàng ngay từ thiết kế; máy chủ phải xác thực ngữ cảnh khách hàng.
- Khởi đầu bằng kiến trúc nguyên khối có phân hệ (Modular Monolith).
- Xử lý bất đồng bộ các tác vụ thu thập dữ liệu, cảnh báo, thông báo và đồng bộ.
- Công cụ chuyên dụng hoạt động độc lập, kết nối qua lớp tích hợp.
- Tách dữ liệu giao dịch khỏi dữ liệu chỉ số, nhật ký và sự kiện dung lượng lớn.
- Dùng chung mã nguồn ứng dụng cho SaaS và triển khai riêng, khác nhau bằng cấu hình triển khai.

## 2.2. Sơ đồ kiến trúc logic

~~~text
Cổng MSP / Cổng khách hàng / Ứng dụng tích hợp
                    |
             Giao diện Web / API
                    |
       Xác thực + Xác định phạm vi khách hàng
                    |
             NỀN TẢNG NGHIỆP VỤ
   +---------+---------+---------+----------+
   | ITSM    | ITAM    | Agent   | Workflow |
   | Quản trị| Báo cáo | Bản quyền| Khách hàng|
   +---------+---------+---------+----------+
                    |
             Hàng đợi / Sự kiện
                    |
              LỚP TÍCH HỢP
   +---------+---------+---------+----------+
   | Zabbix  | Wazuh   | M365    | Bitrix24 |
   | NAS/API | SNMP    | Google  | Webhook  |
   +---------+---------+---------+----------+
                    |
       +------------+-------------+
       |            |             |
  CSDL nghiệp vụ  Lưu trữ tệp   Chỉ số / Nhật ký
  MySQL           S3 API        Công cụ chuyên dụng
       |
  Redis: bộ nhớ đệm / hàng đợi
~~~

## 2.3. Công nghệ đề xuất ban đầu
- Backend: Laravel theo kiến trúc Modular Monolith; chốt phiên bản trong ADR.
- Frontend: Vue 3 và TypeScript.
- CSDL nghiệp vụ: chọn một phiên bản MySQL 8 hoặc MariaDB đã kiểm thử tương thích.
- Redis: bộ nhớ đệm và hàng đợi.
- Agent: Go, kết hợp thành phần riêng theo từng hệ điều hành.
- Lưu trữ tệp: giao diện tương thích S3, ví dụ MinIO khi tự triển khai.
- Đóng gói: Docker; Docker Compose cho hệ thống nhỏ, nền tảng điều phối cho quy mô lớn.
- Đặc tả API: OpenAPI.
- Giám sát/bảo mật: tích hợp Zabbix, Wazuh; Grafana phục vụ trực quan hóa.

Đây là phương án đề xuất, chưa phải quyết định bắt buộc. Cần kiểm tra vòng đời hỗ trợ, tương thích, giấy phép và năng lực đội ngũ.

## 2.4. Ranh giới các phân hệ
- Danh tính và phân quyền.
- Khách hàng và tổ chức.
- Khách hàng và hợp đồng.
- Quản lý dịch vụ.
- Quản lý tài sản.
- Quản lý Agent.
- Tích hợp giám sát.
- An toàn thông tin và tuân thủ.
- Quy trình và checklist.
- Báo cáo và KPI.
- Gói dịch vụ và hạn mức.
- Tích hợp và thông báo.
- Cổng khách hàng (Customer Portal) và bảng điều hành MSP.
- Kho bí mật/PAM tích hợp, không tự lưu secret dạng rõ.
- Quản lý hợp đồng, entitlement, gia hạn và vòng đời khách hàng.
- Quản trị ISMS, rủi ro, kiểm toán và bằng chứng.

Mỗi phân hệ quản lý quy tắc nghiệp vụ của mình. Các phân hệ trao đổi qua giao diện ứng dụng hoặc sự kiện nghiệp vụ, không tự ý ghi trực tiếp vào bảng của nhau.

## 2.5. Các lớp giao diện và mặt phẳng bảo mật
- **MSP Console:** quản trị đa khách hàng, hợp đồng, dịch vụ, vận hành, phân công, cấu hình và báo cáo.
- **Customer Portal:** tạo/theo dõi yêu cầu, trao đổi công khai, phê duyệt, xem tài liệu/báo cáo được công bố.
- **Agent/Collector:** thu thập dữ liệu được cho phép từ endpoint và hạ tầng tại chỗ.
- **Integration Gateway:** xác thực webhook/API, ánh xạ, chống trùng, giới hạn tốc độ và đưa sự kiện vào hàng đợi.
- **Identity & Policy:** xác thực, MFA/SSO, RBAC + phạm vi, SoD và kiểm tra quyền theo từng bản ghi.
- **Secrets/PAM boundary:** tham chiếu Vault, quy trình yêu cầu/duyệt/truy xuất/thu hồi; secret không đi qua log, AI hoặc Ticket.

Các giao diện có thể dùng chung backend nhưng phải có route, policy, API resource và kiểm thử quyền tách biệt.

## 2.6. Thành phần có thể tách riêng khi mở rộng
- Tiếp nhận dữ liệu Agent và xử lý kiểm kê.
- Tiếp nhận, chuẩn hóa và liên kết sự kiện giám sát.
- Gửi thông báo.
- Chạy quy trình định kỳ.
- Tạo báo cáo.
- Dịch vụ AI.

Chỉ tách thành dịch vụ độc lập khi tải, yêu cầu cô lập lỗi, tốc độ phát hành hoặc ranh giới bảo mật chứng minh được nhu cầu. Tránh triển khai Microservices quá sớm.

## 2.7. Phân tách khách hàng và mô hình triển khai
- **SaaS dùng chung:** dùng chung hạ tầng nhưng dữ liệu phải được phân tách nghiêm ngặt.
- **SaaS chuyên biệt:** tài nguyên ứng dụng và dữ liệu riêng cho khách hàng.
- **On-premise:** khách hàng tự vận hành hạ tầng.
- **Hybrid:** bộ thu thập hoặc hệ thống tại chỗ, chỉ đồng bộ dữ liệu đã được cho phép.

Không tin cậy mã khách hàng gửi tùy ý từ trình duyệt hoặc thiết bị. Phạm vi khách hàng phải được suy ra từ danh tính đã xác thực hoặc thông tin xác thực dịch vụ đã kiểm tra. Mọi truy vấn, tác vụ nền, bộ nhớ đệm, tệp và báo cáo đều phải kiểm tra phạm vi. Có thể cân nhắc cơ sở dữ liệu riêng cho khách hàng yêu cầu mức cô lập cao.

## 2.8. Các mặt phẳng kiến trúc
- **Mặt phẳng điều khiển:** khởi tạo khách hàng, tài khoản, hạn mức, cấu hình tích hợp và phân phối chính sách.
- **Mặt phẳng dữ liệu khách hàng:** Ticket, tài sản, kiểm kê, phát hiện bảo mật và bằng chứng.
- **Mặt phẳng thu thập tại chỗ:** Agent và Collector trong mạng khách hàng.
- **Mặt phẳng đo lường:** chỉ số, nhật ký và sự kiện trong công cụ phù hợp.

## 2.9. Các luồng dữ liệu chính

### Kiểm kê máy tính
Agent → API xác thực → kiểm tra cấu trúc dữ liệu → hàng đợi → bộ xử lý kiểm kê → đối chiếu tài sản → lưu ảnh chụp/thay đổi → báo cáo và đánh giá chính sách.

### Sự cố giám sát
Công cụ giám sát → webhook hoặc bộ kết nối → chuẩn hóa sự kiện → loại trùng/liên kết → cảnh báo → tùy chọn tạo Incident/Ticket → phân công và thông báo.

### Quy trình
Điều kiện kích hoạt → kiểm tra điều kiện → tạo công việc/phê duyệt → thu thập bằng chứng → hoàn thành → nhật ký và KPI.

### Đồng bộ hệ thống ngoài
Bộ kết nối → ánh xạ/kiểm tra → nhập dữ liệu có chống trùng → xử lý xung đột → nhật ký đồng bộ → thử lại hoặc đưa vào hàng đợi lỗi.

## 2.10. Khả năng chịu lỗi và hiệu năng
Dùng hàng đợi để hấp thụ lưu lượng tăng đột biến; khóa chống ghi trùng; thử lại có thời gian chờ tăng dần và ngẫu nhiên; hàng đợi lỗi; giới hạn tốc độ theo khách hàng/Agent; giới hạn kích thước dữ liệu; lập chỉ mục theo truy vấn; lưu chỉ số và nhật ký trong công cụ chuyên dụng.
