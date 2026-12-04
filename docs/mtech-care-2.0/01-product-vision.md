# 1. Tầm nhìn và phạm vi sản phẩm

## 1.1. Tầm nhìn

M-Tech Care 2.0 là nền tảng thống nhất để quản lý, giám sát, bảo mật và vận hành dịch vụ CNTT. Hệ thống phục vụ M-Techcare trong vai trò nhà cung cấp dịch vụ CNTT thuê ngoài (MSP), đồng thời hỗ trợ triển khai riêng tại doanh nghiệp.

Thông điệp sản phẩm: **Quản lý – Giám sát – Bảo mật – Tự động hóa – Tối ưu.**

## 1.2. Các mô hình hoạt động

### Mô hình MSP / SaaS dùng chung
- Một nền tảng trung tâm phục vụ nhiều khách hàng.
- Danh tính, dữ liệu nghiệp vụ, tệp, cấu hình và quyền truy cập dữ liệu giám sát của từng khách hàng được phân tách.
- Nhân sự M-Techcare chỉ được truy cập nhiều khách hàng khi có quyền và phạm vi được cấp rõ ràng.
- Mỗi khách hàng có cổng thông tin, danh mục dịch vụ, SLA, báo cáo và màn hình giám sát theo quyền.
- Có thể tính phí theo người dùng, máy tính, thiết bị, địa điểm hoặc gói dịch vụ.

### Mô hình triển khai riêng / On-premise
- Mỗi doanh nghiệp có môi trường ứng dụng và dữ liệu riêng.
- Sử dụng cùng mã nguồn và giao diện API với phiên bản SaaS.
- Bộ thu thập dữ liệu và kết nối hệ thống có thể chạy trong mạng nội bộ khách hàng.
- Khả năng hoạt động ngoại tuyến, cấp phép và cập nhật phải được quy định theo chính sách sản phẩm.

### Mô hình kết hợp (Hybrid)
Khách hàng có thể sử dụng bộ thu thập dữ liệu hoặc một phần hệ thống tại chỗ, sau đó đồng bộ những dữ liệu đã được cho phép về nền tảng MSP trung tâm. Việc đồng bộ phải được mã hóa, giới hạn phạm vi, cấu hình rõ ràng; không mặc định chuyển toàn bộ dữ liệu giám sát của khách hàng lên trung tâm.

## 1.3. Các nhóm chức năng sản phẩm

1. **Nền tảng lõi:** khách hàng, tổ chức, tài khoản, phân quyền, cấu hình, nhật ký kiểm toán, thông báo và bản quyền.
2. **Quản lý dịch vụ CNTT (ITSM):** yêu cầu hỗ trợ, sự cố, vấn đề, thay đổi, danh mục dịch vụ, SLA, tri thức và đánh giá.
3. **Quản lý tài sản CNTT (ITAM):** phần cứng, phần mềm, hợp đồng, bảo hành, bàn giao, người sử dụng và vòng đời tài sản.
4. **Agent đầu cuối:** đăng ký, định danh, nhịp kết nối, kiểm kê, chính sách, tình trạng hoạt động và cập nhật.
5. **Vận hành hạ tầng (IT Operations):** mạng, máy chủ, NAS, ảo hóa, website, tên miền, chứng chỉ SSL/TLS và sao lưu.
6. **An toàn thông tin:** tình trạng bảo mật thiết bị, lỗ hổng, bản vá, cảnh báo bảo mật và rà soát quyền truy cập.
7. **Quản trị CNTT:** chính sách, quy trình, rủi ro, kiểm soát, đánh giá, bằng chứng và hành động khắc phục.
8. **Quy trình vận hành:** checklist, bảo trì định kỳ, tiếp nhận/nghỉ việc, phê duyệt và bàn giao.
9. **Phân tích và KPI:** KPI kỹ thuật viên/đội nhóm, SLA, chất lượng dịch vụ và sức khỏe CNTT khách hàng.
10. **Trợ lý AI:** tra cứu tri thức theo quyền, phân loại Ticket, gợi ý xử lý và tóm tắt sự cố.
11. **Cổng khách hàng:** tạo yêu cầu, theo dõi Ticket, xem tài sản được phép, báo cáo và đánh giá.
12. **Quản lý thương mại:** hợp đồng, gói dịch vụ, hạn mức sử dụng, đo lường và gia hạn.

## 1.4. Cổng Web Portal dành cho khách hàng

Mỗi khách hàng có Portal riêng theo thương hiệu/cấu hình được cấp. Người dùng đăng nhập bằng tài khoản định danh, MFA/SSO nếu được cấu hình, và chỉ nhìn thấy dữ liệu trong tổ chức/địa điểm/phạm vi được phân quyền.

Chức năng phía khách hàng:
- Tạo yêu cầu hỗ trợ từ danh mục dịch vụ; chọn dịch vụ, loại yêu cầu, mức độ ảnh hưởng, địa điểm và tài sản liên quan.
- Mô tả sự cố, trả lời câu hỏi hướng dẫn, đính kèm ảnh/tệp theo chính sách kiểm soát tệp.
- Nhận mã Ticket; theo dõi trạng thái, SLA hiển thị, người/nhóm đang phụ trách và lịch sử trao đổi được phép công khai.
- Bổ sung thông tin, phản hồi, xác nhận đã xử lý hoặc yêu cầu mở lại theo quy định.
- Tìm kiếm câu hỏi thường gặp/Knowledge Base, xem thông báo bảo trì và đánh giá chất lượng sau khi hoàn tất.
- Người quản trị khách hàng có thể tạo yêu cầu cho người khác, theo dõi yêu cầu của đơn vị và xem báo cáo nếu được cấp quyền.

Không hiển thị ghi chú nội bộ, trao đổi nội bộ, thông tin xác thực, dữ liệu của khách hàng khác, dữ liệu giám sát thô hoặc thông tin kỹ thuật nhạy cảm. Cần có cơ chế lọc nội dung/tệp đính kèm, giới hạn dung lượng, loại tệp, quét mã độc và thời hạn lưu trữ.

## 1.5. Nhóm người dùng
- Quản trị nền tảng MSP.
- Quản lý dịch vụ MSP.
- Quản lý CNTT phía khách hàng.
- Kỹ thuật viên / kỹ sư.
- Quản trị viên phía khách hàng.
- Nhân viên gửi yêu cầu.
- Kiểm toán viên / phụ trách tuân thủ.
- Nhân sự vận hành an toàn thông tin.

## 1.6. Ranh giới trách nhiệm của hệ thống

M-Tech Care là nơi quản lý dữ liệu nghiệp vụ về dịch vụ, tài sản, quy trình, quản trị và liên kết cảnh báo. Không nên viết lại các công cụ chuyên dụng đã có:
- Zabbix: giám sát mạng và máy chủ.
- Wazuh: thu thập dữ liệu an toàn thông tin và tình trạng bảo mật đầu cuối.
- Grafana: trực quan hóa dữ liệu.
- Prometheus: thu thập chỉ số ứng dụng/dịch vụ khi phù hợp.
- Loki hoặc công cụ tương đương: tập trung nhật ký.
- Bitrix24: đồng bộ một số nghiệp vụ Ticket/nhân sự theo cấu hình.
- Microsoft Graph và Google Workspace API: thông tin tài khoản, giấy phép.
- API nhà sản xuất và SNMP: firewall, switch, NAS.

Mỗi tích hợp phải có người phụ trách, phiên bản hỗ trợ, cách xác thực, ánh xạ dữ liệu, cơ chế thử lại và tài liệu vận hành.

## 1.7. Những nội dung chưa đặt mục tiêu ở phiên bản đầu
- Thay thế hoàn toàn hệ thống SIEM, EDR, RMM hoặc công cụ giám sát chuyên dụng.
- Cho phép truy cập dòng lệnh hoặc điều khiển máy tính từ xa không giới hạn qua Agent.
- Tự động chứng nhận doanh nghiệp đạt ISO/IEC 27001.
- Xây dựng hệ thống kế toán/ERP đầy đủ.
- Thu thập nội dung cá nhân không phục vụ mục đích quản trị CNTT đã được phê duyệt.

## 1.8. Chỉ số đánh giá thành công
- Không xảy ra truy cập chéo dữ liệu khách hàng; có kiểm thử phân tách dữ liệu tự động.
- Tỷ lệ thiết bị được kiểm kê và tỷ lệ Agent gửi tín hiệu đúng hạn.
- Mức độ đầy đủ và chính xác của danh mục tài sản.
- Tỷ lệ đáp ứng SLA, thời gian tiếp nhận và xử lý sự cố.
- Chất lượng chuyển cảnh báo giám sát thành Ticket.
- Tỷ lệ hoàn thành bảo trì định kỳ.
- Mức độ hài lòng và thời gian gửi báo cáo cho khách hàng.
- Thời gian khắc phục phát hiện an toàn thông tin.
- Tính sẵn sàng của nền tảng và khả năng phục hồi đã được kiểm thử.
