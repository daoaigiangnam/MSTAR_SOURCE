# 12. Đặc tả Cổng khách hàng và quy trình ITSM

## 12.1. Mục tiêu trải nghiệm
Portal là kênh giao dịch chính thức giữa khách hàng và đội IT. Portal phải đơn giản với người dùng phổ thông, nhưng Ticket phía sau phải có đủ dữ liệu để điều phối, tính SLA, kiểm toán và phân tích.

## 12.2. Các màn hình Portal
1. Đăng nhập, MFA/SSO, quên mật khẩu và quản lý phiên.
2. Trang tổng quan: Ticket của tôi/đơn vị, Ticket cần phản hồi, thông báo bảo trì, dịch vụ và trạng thái yêu cầu.
3. Tạo yêu cầu: danh mục dịch vụ động, biểu mẫu theo loại yêu cầu, gợi ý Knowledge Base và cảnh báo sự cố đã biết.
4. Danh sách Ticket: tìm kiếm, lọc theo trạng thái/ngày/dịch vụ, phân trang.
5. Chi tiết Ticket: mã, mô tả, trạng thái, mức ưu tiên được phép hiển thị, SLA hiển thị, trao đổi công khai, tệp và lịch sử công khai.
6. Phê duyệt: yêu cầu thay đổi/truy cập/mua sắm nếu được cấp quyền.
7. Knowledge Base/FAQ: tìm kiếm theo quyền và khách hàng.
8. Tài sản/dịch vụ của khách hàng: chỉ hiển thị phần được hợp đồng và vai trò cho phép.
9. Báo cáo/đánh giá: báo cáo dịch vụ đã công bố, CSAT và phản hồi.
10. Quản trị khách hàng: người dùng, nhóm, địa điểm và quyền ủy quyền trong phạm vi khách hàng.

## 12.3. Biểu mẫu yêu cầu động
Trường cơ bản: loại yêu cầu, dịch vụ, tiêu đề, mô tả, địa điểm, người bị ảnh hưởng, số người ảnh hưởng, mức độ ảnh hưởng, thời điểm bắt đầu, liên hệ, tài sản liên quan và tệp đính kèm. Trường bổ sung phụ thuộc danh mục (ví dụ máy in cần địa điểm/mã máy in; VPN cần hệ điều hành và thông báo lỗi). Quản trị viên cấu hình biểu mẫu có phiên bản; Ticket đã tạo giữ phiên bản biểu mẫu tại thời điểm gửi.

## 12.4. Quy trình Incident
Ghi nhận → xác thực → phân loại → đánh giá tác động/khẩn cấp → ưu tiên → chẩn đoán → khôi phục dịch vụ → xác minh → giải quyết → đóng → rà soát sau sự cố nếu đạt tiêu chí.

Incident lớn cần người chỉ huy, nhóm xử lý, kênh cập nhật, chu kỳ thông báo, nhật ký quyết định, tác động khách hàng, thời điểm khôi phục và báo cáo sau sự cố. Một Major Incident có thể liên kết nhiều Ticket người dùng.

## 12.5. Quy trình Service Request
Gửi yêu cầu → kiểm tra entitlement/điều kiện → phê duyệt theo loại → tạo task thực hiện → cấp phát/cấu hình → xác nhận người nhận → đóng và cập nhật tài sản/quyền. Ví dụ: cấp email, tạo tài khoản, cài phần mềm, cấp máy tính, VPN, máy in.

## 12.6. Quy trình Problem
Phát hiện xu hướng/tái diễn → tạo Problem → liên kết Incident → phân tích nguyên nhân gốc (RCA) → ghi nhận workaround/known error → đề xuất Change → theo dõi hiệu quả → đóng Problem. Ticket lặp lại không được chỉ đóng riêng lẻ mà bỏ qua xu hướng.

## 12.7. Quy trình Change
Khởi tạo RFC → phân loại Standard/Normal/Emergency → đánh giá tác động/rủi ro → kế hoạch triển khai và rollback → phê duyệt theo ma trận → lập lịch/cửa sổ bảo trì → triển khai → kiểm thử/xác minh → đóng hoặc rollback → hậu kiểm. Emergency Change vẫn phải có phê duyệt khẩn cấp và rà soát sau triển khai.

## 12.8. SLA và OLA
Tách SLA cam kết với khách hàng và OLA nội bộ giữa các nhóm. Định nghĩa rõ thời gian phản hồi, thời gian khôi phục/giải quyết, lịch làm việc, ngày nghỉ, múi giờ, mức ưu tiên, điều kiện tạm dừng, chờ khách hàng/nhà cung cấp, loại trừ, cách tính Ticket chuyển cấp và quy tắc mở lại. Mọi phép tính phải lưu mốc thời gian và phiên bản chính sách để tái tính/kiểm toán.

## 12.9. Thông báo và giao tiếp
Kênh: Portal notification, email, có thể mở rộng Zalo/Teams/Bitrix24. Sự kiện: nhận Ticket, thay đổi người phụ trách, yêu cầu bổ sung, sắp vi phạm SLA, chuyển cấp, giải quyết, đóng, mở lại và bảo trì. Mẫu thông báo có phiên bản, ngôn ngữ và tùy chọn theo khách hàng. Không gửi ghi chú nội bộ hoặc dữ liệu nhạy cảm ra kênh ngoài.

## 12.10. Quy tắc đóng và mở lại
Chỉ đóng khi có mã giải pháp, mô tả kết quả, người thực hiện và bằng chứng cần thiết. Có thể yêu cầu khách hàng xác nhận; nếu không phản hồi thì áp dụng thời gian tự đóng đã công bố. Mở lại phải có lý do, giữ nguyên lịch sử, xác định tác động SLA theo chính sách và liên kết lần xử lý trước.

## 12.11. Kênh tiếp nhận hợp nhất
Portal là kênh chuẩn. Email, hotline, Zalo, Bitrix24, API và cảnh báo giám sát có thể tạo Ticket qua bộ tiếp nhận. Tất cả kênh phải dùng chung danh mục, định danh khách hàng, chống trùng, SLA, hàng đợi và workflow; ghi rõ nguồn và mã tham chiếu ngoài.

## 12.12. Runbook chuẩn cho kỹ thuật viên
Mỗi loại dịch vụ có runbook: triệu chứng, kiểm tra an toàn, câu hỏi chẩn đoán, lệnh đọc chỉ, tiêu chí chuyển cấp, thao tác cần phê duyệt, phương án rollback, cách xác minh và bằng chứng cần lưu. Runbook phải có chủ sở hữu, phiên bản, ngày rà soát và mức phân loại.
