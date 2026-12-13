# OPS-01 — Service Desk và Quản lý Ticket

**Chủ sở hữu:** Service Desk Lead | **Hệ thống:** Nền tảng ITSM được chỉ định

## Vòng đời ticket
1. **Ghi nhận:** tạo ticket duy nhất từ kênh được duyệt; ghi người yêu cầu, khách hàng, dịch vụ, CI bị ảnh hưởng, địa điểm và liên hệ.
2. **Xác thực:** xác nhận người yêu cầu có thẩm quyền và thông tin đầy đủ; không thu thập mật khẩu hoặc dữ liệu nhạy cảm không cần thiết.
3. **Phân loại:** sự cố, yêu cầu dịch vụ, vấn đề, thay đổi, yêu cầu truy cập, tác vụ hoặc dự án; gán danh mục/nhóm phụ.
4. **Đánh giá:** xác định mức ảnh hưởng, tính khẩn cấp, mức ưu tiên và SLA theo ma trận riêng của khách hàng.
5. **Phân công:** chuyển đúng hàng đợi và người phụ trách được chỉ định; xác nhận tiếp nhận theo SLA.
6. **Xử lý:** ghi lại bước chẩn đoán, dấu thời gian, hành động, giải pháp tạm thời, phụ thuộc và trạng thái có ý nghĩa.
7. **Chuyển cấp:** chuyển cấp trước khi vi phạm hoặc khi mức ảnh hưởng, rủi ro hay ngưỡng thẩm quyền yêu cầu.
8. **Trao đổi:** cập nhật qua kênh được duyệt với tần suất đã thống nhất.
9. **Giải quyết:** ghi nhận cách xử lý, nguyên nhân/lỗi đã biết nếu xác định được, CI bị ảnh hưởng và kết quả xác thực.
10. **Xác nhận và đóng:** nhận xác nhận người yêu cầu/khách hàng khi cần; nếu không, tuân thủ chính sách tự động đóng đã ghi nhận và có thông báo.
11. **Rút kinh nghiệm:** liên kết trường hợp tái diễn với hồ sơ vấn đề/tri thức và lưu giải pháp có thể tái sử dụng.

## Trường dữ liệu bắt buộc
Khách hàng, ticket ID, loại, người yêu cầu, trạng thái ủy quyền, dịch vụ, danh mục, mức ảnh hưởng, tính khẩn cấp, mức ưu tiên, người phụ trách, dấu thời gian tạo/tiếp nhận/giải quyết/đóng, trạng thái SLA, mô tả, nhật ký công việc, xử lý, liên kết bằng chứng và lý do đóng.

## Quy tắc chất lượng
- Mỗi thời điểm chỉ có một chủ sở hữu chịu trách nhiệm.
- Không đóng ticket khi trường xử lý còn trống.
- Chuyển nhóm phải có lý do và ghi chú bàn giao.
- Trạng thái chờ phải có lý do, chủ sở hữu phụ thuộc và ngày theo dõi tiếp theo.
- Chỉ tạm dừng SLA vì lý do được hợp đồng định nghĩa và có bằng chứng.
- Ticket trùng phải được liên kết, không được âm thầm xóa.

## KPI
Tuân thủ phản hồi đầu tiên; tuân thủ thời gian giải quyết/khôi phục; tuổi backlog; tỷ lệ mở lại; FCR (nếu có ý nghĩa); độ đầy đủ dữ liệu ticket và mức hài lòng khách hàng.
