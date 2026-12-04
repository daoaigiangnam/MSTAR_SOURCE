# 7. Bảo mật và quản trị

## 7.1. Mục tiêu
Bảo đảm tính bí mật, toàn vẹn và sẵn sàng của dữ liệu; phân tách khách hàng; áp dụng quyền tối thiểu; bảo vệ thông tin xác thực, bằng chứng và dữ liệu giám sát; truy vết thao tác; duy trì phát triển an toàn và khả năng phục hồi.

## 7.2. Danh tính và phân quyền
- Phân quyền theo vai trò kết hợp phạm vi khách hàng/tài nguyên.
- Bật MFA cho tài khoản đặc quyền.
- Hỗ trợ SSO theo chuẩn khi cần.
- Tách danh tính người dùng, tài khoản dịch vụ, bộ kết nối và Agent.
- Hạn dùng/luân chuyển token, thu hồi phiên và giám sát đăng nhập.
- Rà soát quyền đặc quyền và có quy trình tài khoản khẩn cấp.
- Không dùng chung tài khoản kỹ thuật viên.

## 7.3. Phân tách dữ liệu khách hàng
- Xác định Tenant từ ngữ cảnh đã xác thực.
- Kiểm tra quyền tại tuyến API, tầng nghiệp vụ và tầng dữ liệu.
- Không dựa vào bộ lọc giao diện.
- Kiểm tra lại phạm vi khách hàng trong tác vụ nền.
- Khóa bộ nhớ đệm và đường dẫn lưu tệp phải có phạm vi khách hàng.
- Kiểm thử truy cập chéo, dò ID, xuất dữ liệu, tìm kiếm, tệp đính kèm và tác vụ nền.
- Cân nhắc cơ sở dữ liệu/lưu trữ riêng cho khách hàng yêu cầu mức cô lập cao.

## 7.4. Bảo mật Agent và tích hợp
Thông tin xác thực riêng từng thiết bị/bộ kết nối; mã đăng ký ngắn hạn; TLS và chống phát lại; gói cập nhật có chữ ký; danh sách tác vụ được phép; kho bí mật hoặc tham chiếu mã hóa; mặc định chỉ kết nối đi; không thực thi lệnh tùy ý.

## 7.5. Bảo mật ứng dụng và dữ liệu
- Lập trình an toàn, rà soát mã và quét thư viện phụ thuộc.
- Kiểm tra đầu vào, mã hóa đầu ra, truy vấn tham số hóa.
- Chống CSRF cho phiên trình duyệt.
- Giới hạn API và giám sát lạm dụng.
- Kiểm soát tải xuống/tải lên tệp.
- Mã hóa khi truyền và khi lưu phù hợp.
- Quản lý, luân chuyển khóa.
- Mã hóa bản sao lưu.
- Phân loại, lưu giữ và xóa dữ liệu an toàn.
- Quét lỗ hổng mã nguồn và container.

## 7.6. Bảo vệ Portal và giao tiếp khách hàng
Tách API Portal khỏi API quản trị; xác định Tenant/phạm vi từ danh tính đã xác thực; kiểm tra quyền ở cấp Ticket/comment/attachment; chống IDOR; giới hạn tốc độ và chống spam; MFA/SSO theo chính sách; kiểm soát phiên; bảo vệ upload/download; quét mã độc; không để ghi chú nội bộ lọt vào email/webhook/AI; không dùng liên kết truy cập tệp công khai.

## 7.7. Kho bí mật và truy cập đặc quyền
Không lưu mật khẩu/secret dạng rõ trong CSDL nghiệp vụ, Ticket, log, tệp export hoặc prompt AI. Tích hợp Vault/PAM, phân tách quyền quản trị khóa, mã hóa, MFA, phê duyệt truy cập, thời hạn, thu hồi, xoay vòng và audit. M-Tech Care lưu metadata và tham chiếu secret. Việc nhân viên bị thu hồi trên nền tảng không đồng nghĩa đã thu hồi ở hệ thống khách hàng; cần xác minh tại hệ thống đích.

## 7.8. Khả năng kiểm toán
Ghi nhận người thực hiện, loại danh tính, khách hàng/phạm vi, hành động, đối tượng, thời gian, mã yêu cầu/liên kết, kết quả và thông tin thay đổi quan trọng trước/sau. Che bí mật. Bảo vệ nhật ký khỏi sửa đổi trái phép.

## 7.9. Vòng đời sự cố an toàn thông tin
Phát hiện → xác minh → phân loại → cô lập → điều tra → loại bỏ nguyên nhân → khôi phục → thông báo theo nghĩa vụ → rút kinh nghiệm → hành động khắc phục. Ghi bằng chứng, người phụ trách, thời gian, mức độ, ảnh hưởng và tiêu chí đóng sự cố.

## 7.10. Hỗ trợ ISO/IEC 27001
Hỗ trợ tài liệu phạm vi/bối cảnh ISMS, đánh giá và xử lý rủi ro, ánh xạ kiểm soát và Bản tuyên bố áp dụng (SoA), vòng đời chính sách, quản lý tài sản/quyền truy cập, quản lý sự cố/thay đổi, nhà cung cấp/duy trì hoạt động, đánh giá nội bộ, xem xét của lãnh đạo và hành động khắc phục.

M-Tech Care là công cụ hỗ trợ ISMS; bản thân phần mềm không chứng minh doanh nghiệp phù hợp hoặc được chứng nhận. Việc áp dụng kiểm soát phụ thuộc phạm vi, nghĩa vụ và đánh giá rủi ro của tổ chức.

## 7.11. Quyền riêng tư và tối thiểu hóa dữ liệu
Xác định mục đích, cơ sở xử lý theo hợp đồng/pháp luật, thông báo, quyền truy cập, thời hạn lưu, xuất và xóa. Agent chỉ thu thập thông tin cần thiết cho quản trị CNTT đã được thống nhất. Tách dữ liệu khách hàng khỏi dữ liệu vận hành của M-Techcare và giới hạn quyền hỗ trợ.

## 7.12. Điều kiện bảo mật trước khi phát hành
Đánh giá mô hình đe dọa; kiểm thử phân tách Tenant; có MFA cho vai trò đặc quyền; không để bí mật trong mã nguồn/nhật ký; hoàn thành quét thư viện/container; kiểm thử khôi phục; ghi nhật ký thao tác đặc quyền; kiểm thử đăng ký/thu hồi Agent; xác minh chữ ký cập nhật; kiểm thử quyền truy cập tệp/xuất dữ liệu; có đầu mối xử lý sự cố.
