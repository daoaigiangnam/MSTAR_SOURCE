# 8. Triển khai và vận hành

## 8.1. Các mô hình triển khai
- **SaaS dùng chung:** ứng dụng/CSDL dùng chung nhưng phân tách Tenant nghiêm ngặt; hàng đợi và lưu trữ có phạm vi.
- **SaaS chuyên biệt:** tài nguyên ứng dụng và dữ liệu riêng cho khách hàng; chỉ chia sẻ dữ liệu vận hành đã được cho phép.
- **On-premise:** ứng dụng, CSDL, hàng đợi và lưu trữ do khách hàng quản lý.
- **Hybrid:** Collector hoặc hệ thống tại chỗ chỉ chuyển dữ liệu đã được phê duyệt theo chính sách đồng bộ.

## 8.2. Mô hình triển khai tham chiếu

~~~text
Internet / Mạng khách hàng
          |
       WAF / Edge
          |
   Reverse Proxy / TLS
          |
      Web + API
          |
     Redis / Queue
       |       |
    Workers  Scheduler
          |
       CSDL nghiệp vụ
          |
       Lưu trữ tệp

Hệ thống kết nối:
Zabbix, Wazuh, Grafana,
Prometheus, Loki, SMTP và dịch vụ thông báo.
~~~

Hệ thống nhỏ có thể đặt chung một số thành phần. Quy mô sản xuất phải được tính theo tải đo thực tế, mục tiêu sẵn sàng và số lượng khách hàng.

## 8.3. Môi trường và phát hành
Tách biệt môi trường Phát triển, Kiểm thử tự động, Staging/UAT và Sản xuất.

Quy trình phát hành:
1. Tạo Pull Request và rà soát mã.
2. Chạy kiểm thử, phân tích mã, quét thư viện và bí mật.
3. Đóng gói ứng dụng/Agent bất biến.
4. Phát hành gói có chữ ký và thông tin phiên bản.
5. Triển khai Staging, chạy kiểm thử nhanh/tích hợp/migration.
6. Phê duyệt triển khai sản xuất.
7. Theo dõi sức khỏe bản phát hành và điều kiện quay lui.

Migration CSDL phải tương thích ngược nếu triển khai cuốn chiếu. Thay đổi phá hủy dữ liệu cần sao lưu, phê duyệt và phương án phục hồi rõ ràng.

## 8.4. Sao lưu và phục hồi
Xác định RPO/RTO theo gói dịch vụ; sao lưu CSDL và khôi phục theo thời điểm; sao lưu/phiên bản hóa kho tệp; phục hồi cấu hình và bí mật; bản sao ngoài hệ thống hoặc bất biến; kiểm thử khôi phục định kỳ; xuất/phục hồi dữ liệu từng khách hàng; tài liệu khôi phục thảm họa.

Một tác vụ sao lưu thành công không đồng nghĩa dữ liệu có thể phục hồi. Phải kiểm thử phục hồi và tính nhất quán ứng dụng.

## 8.5. Giám sát chính nền tảng
Theo dõi tính sẵn sàng/độ trễ API, lỗi xác thực, độ sâu/tuổi hàng đợi, CSDL, lưu trữ, tốc độ tiếp nhận Agent, dữ liệu bị từ chối, tình trạng bộ kết nối, độ trễ đồng bộ, lỗi thông báo, worker bị dừng và thao tác đặc quyền.

Dùng mã yêu cầu/sự kiện xuyên suốt ứng dụng, hàng đợi và bộ kết nối. Che thông tin xác thực và dữ liệu cá nhân không cần thiết.

## 8.6. Mô hình hỗ trợ vận hành
Xác định Service Desk L1/L2/L3, Service Manager, Security/Compliance và đầu mối khách hàng. Có lịch trực, escalation matrix, on-call, kênh liên lạc, thời hạn phản hồi, quyền truy cập khẩn cấp và quy trình bàn giao ca. Mọi thao tác production phải gắn Ticket/Change hoặc phê duyệt theo chính sách.

## 8.7. Vận hành đa khách hàng
Onboarding có checklist bắt buộc; xác nhận người sở hữu dữ liệu, RACI, danh mục dịch vụ, SLA, tài sản, tích hợp, Vault, Portal user và quy tắc thông báo. Định kỳ rà soát hợp đồng, entitlement, người dùng, quyền, Agent, connector, domain/SSL/license, backup, rủi ro và báo cáo. Offboarding phải có biên bản bàn giao, xuất dữ liệu, thu hồi truy cập và chứng cứ xóa theo hợp đồng.

## 8.8. Tài liệu vận hành bắt buộc
Tiếp nhận khách hàng và khởi tạo Tenant; đăng ký Collector/Agent; thu hồi Agent; cấu hình giám sát; luân chuyển thông tin xác thực; thay đổi lịch SLA; xuất/chấm dứt dữ liệu khách hàng; phục hồi sao lưu; xử lý sự cố bảo mật; quay lui Agent; phát hành và migration CSDL.
