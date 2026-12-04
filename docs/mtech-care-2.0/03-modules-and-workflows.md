# 3. Các phân hệ và quy trình nghiệp vụ

## 3.1. Nền tảng lõi
Quản lý khách hàng, tổ chức, chi nhánh, phòng ban, địa điểm, nhân viên, người dùng, tài khoản dịch vụ, vai trò, quyền, MFA/SSO, cấu hình, hạn mức, nhật ký kiểm toán và thông báo. Quyền phải được gán theo phạm vi khách hàng và tài nguyên; không viết điều kiện nghiệp vụ phụ thuộc cứng vào tên vai trò.

## 3.2. Quản lý dịch vụ CNTT (ITSM)
- Yêu cầu dịch vụ, sự cố, vấn đề, thay đổi.
- Ticket, bình luận, tệp đính kèm, hàng đợi, phân công.
- Danh mục, mức ưu tiên, lịch sử trạng thái.
- Danh mục dịch vụ, lịch SLA, điều kiện tạm dừng và chuyển cấp.
- Cơ sở tri thức và đánh giá khách hàng.

Ticket có thể liên kết khách hàng, địa điểm, người yêu cầu, tài sản, dịch vụ, SLA, cảnh báo giám sát, Incident hoặc Change. Mỗi lần đổi trạng thái phải lưu người thực hiện, thời gian, trạng thái cũ/mới và lý do.

## 3.3. Quản lý tài sản CNTT (ITAM)

### Nhóm tài sản
- Thiết bị đầu cuối: PC Windows, laptop, workstation, Mac và Linux.
- Hạ tầng: máy chủ vật lý/ảo, NAS/lưu trữ, firewall, router, switch, Access Point, máy in, camera, IP Phone.
- Phần mềm: sản phẩm, bản cài đặt, giấy phép và quyền sử dụng.

### Vòng đời tài sản
Yêu cầu → phê duyệt → mua sắm → tiếp nhận → ghi nhận → bàn giao → sử dụng → bảo trì/điều chuyển → thu hồi → thanh lý.

Thông tin gồm mã tài sản, loại, hãng/model, số serial và định danh khác, ngày mua/bảo hành, khách hàng/địa điểm, người sử dụng, nhà cung cấp, hợp đồng, trạng thái và lịch sử bảo trì. Không coi số serial là khóa duy nhất toàn hệ thống.

## 3.4. Quản lý Agent
Đăng ký và định danh; phiên bản; nhịp kết nối; chính sách; kiểm kê; danh mục tác vụ được phép; kết quả tác vụ; thu hồi; cách ly và gỡ bỏ.

## 3.5. Giám sát vận hành hạ tầng
Giám sát LAN/WAN, firewall, VPN, switch, Wi-Fi, server, ảo hóa, NAS, database, backup, website, domain và SSL/TLS.

M-Tech Care quản lý ánh xạ khách hàng/tài sản, tình trạng bộ kết nối, vòng đời cảnh báo, cửa sổ bảo trì và quy tắc chuyển sự kiện thành Ticket. Công cụ giám sát chuyên dụng chịu trách nhiệm thu thập chỉ số gốc và lưu chuỗi thời gian.

## 3.6. Vận hành an toàn thông tin
Theo dõi tình trạng bảo mật thiết bị, bản vá, lỗ hổng, Antivirus/EDR, rà soát firewall và tài khoản đặc quyền, sự cố bảo mật, khắc phục và ngoại lệ. Agent trực tuyến không đồng nghĩa thiết bị đạt chuẩn; phải xác định tiêu chí, bằng chứng, thời điểm cập nhật và trạng thái ngoại lệ.

## 3.7. Quản trị CNTT và hỗ trợ ISO 27001
Quản lý phiên bản chính sách/quy trình, chủ sở hữu, người phê duyệt, ngày hiệu lực/ngày rà soát; danh mục rủi ro, đánh giá và xử lý rủi ro; danh mục kiểm soát; Bản tuyên bố áp dụng (SoA); kế hoạch đánh giá, phát hiện, hành động khắc phục, bằng chứng và rà soát quyền truy cập.

Tính áp dụng của từng kiểm soát phụ thuộc phạm vi ISMS và đánh giá rủi ro của doanh nghiệp.

## 3.8. Bộ máy quy trình và checklist
Các thành phần: sự kiện kích hoạt, điều kiện có kiểu dữ liệu rõ ràng, công việc, hạn hoàn thành, người phụ trách, phê duyệt, bằng chứng, chuyển cấp và hoàn tất. Định nghĩa quy trình phải có phiên bản; quy trình đang chạy tiếp tục tham chiếu phiên bản đã khởi tạo.

### Ví dụ: Quy trình nhân viên nghỉ việc
1. HR gửi thông báo nghỉ việc đã được xác thực.
2. Hệ thống tạo danh sách công việc IT và kiểm tra ngày hiệu lực/phạm vi.
3. Thu hồi hoặc vô hiệu hóa quyền qua tích hợp danh tính đã được phê duyệt.
4. Thu hồi thiết bị và cập nhật người đang giữ tài sản.
5. Chủ sở hữu nghiệp vụ xem xét việc lưu trữ dữ liệu/email.
6. Kiểm tra kết quả và đính kèm bằng chứng.
7. Đóng quy trình, lưu nhật ký kiểm toán.

Thao tác ảnh hưởng lớn đến tài khoản phải có phê duyệt; không thực hiện chỉ dựa vào webhook chưa xác minh.

## 3.9. KPI và chất lượng dịch vụ
Theo dõi thời gian phản hồi đầu tiên, thời gian tiếp nhận/xử lý trung bình, tỷ lệ đạt SLA, tỷ lệ mở lại, xử lý ngay lần đầu, Ticket tồn/quá hạn, độ phủ kiểm kê, tình trạng Agent, độ sẵn sàng, bảo trì định kỳ, đánh giá khách hàng và thời gian khắc phục phát hiện bảo mật. Công thức KPI phải có phiên bản; giữ nguyên công thức đang vận hành nếu chưa được phê duyệt thay đổi.

## 3.10. Cổng khách hàng
Khách hàng có thể tạo/theo dõi yêu cầu, xem tài sản được cấp quyền, xem tổng quan dịch vụ, SLA, báo cáo, phê duyệt một số thay đổi, đánh giá dịch vụ và đọc tài liệu đã công bố. Không hiển thị ghi chú nội bộ, thông tin xác thực, dữ liệu giám sát thô hoặc dữ liệu của khách hàng khác.

## 3.11. Trợ lý AI
Giai đoạn đầu: phân loại/tóm tắt Ticket, tra cứu tri thức được phép, gợi ý xử lý, tóm tắt sự cố và soạn báo cáo. Việc truy xuất phải tuân thủ quyền và phạm vi khách hàng, dẫn nguồn hồ sơ, không đưa bí mật vào lời nhắc và yêu cầu con người phê duyệt thao tác đặc quyền/gây gián đoạn.

## 3.12. Tình huống mẫu: NAS phát cảnh báo
Công cụ giám sát phát hiện → bộ kết nối xác thực và chuẩn hóa → đối chiếu khách hàng/thiết bị → loại cảnh báo trùng → tạo/cập nhật Incident và Ticket → phân công kỹ thuật viên → thông báo khách hàng → xử lý và lưu bằng chứng → cảnh báo phục hồi → đóng Ticket theo quy trình → cập nhật SLA và lịch sử tài sản.
