# Từ điển Chỉ số KPI và Tiêu chuẩn Tính toán

**Mã tài liệu:** MSTAR-ITOS-KPI-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo; mục tiêu theo từng khách hàng  
**Chủ sở hữu:** Quản lý Dịch vụ / Reporting | **Người phê duyệt:** Service Delivery Management

## 1. Nguyên tắc đo lường
Mỗi chỉ số phải có mã duy nhất, mục đích, công thức, đơn vị, tổng thể đo lường, trường hợp loại trừ, trường dữ liệu nguồn, múi giờ, lịch, chủ sở hữu, xác thực, mục tiêu, chu kỳ báo cáo và phiên bản. Hợp đồng đã ký quyết định SLA hợp đồng. Mục tiêu KPI nội bộ phải được gắn nhãn nội bộ và không được trình bày như cam kết hợp đồng.

## 2. Đặc tả chỉ số tiêu chuẩn

| Trường | Định nghĩa bắt buộc |
|---|---|
| Mã/tên chỉ số | Định danh ổn định và tên dễ hiểu trong nghiệp vụ |
| Mục tiêu | Kết quả hoặc kiểm soát được đo lường |
| Công thức | Tử số / mẫu số và cách tổng hợp |
| Tổng thể | Dịch vụ, khách hàng, mức ưu tiên, kênh và kỳ được bao gồm |
| Loại trừ | Các trường hợp loại trừ được duyệt và mã lý do |
| Quy tắc đồng hồ | Bắt đầu, tạm dừng, tiếp tục, kết thúc, lịch làm việc và múi giờ |
| Nguồn | Trường dữ liệu ITSM, monitoring, CMDB, khảo sát, tài chính hoặc nhân sự |
| Chủ sở hữu | Chủ sở hữu dữ liệu và chủ sở hữu chỉ số chịu trách nhiệm cuối cùng |
| Xác thực | Đối soát, lấy mẫu, kiểm tra dữ liệu thiếu và ghi đè |
| Mục tiêu | Theo hợp đồng hoặc nội bộ; phê duyệt và ngày hiệu lực |
| Báo cáo | Chu kỳ hằng ngày/tuần/tháng và đối tượng nhận |

## 3. Các chỉ số cốt lõi của Service Desk và vận hành
- **Tuân thủ phản hồi đầu tiên** = số ticket đủ điều kiện có phản hồi có ý nghĩa đầu tiên trong mục tiêu / tổng ticket đủ điều kiện × 100.
- **Tuân thủ giải quyết** = số ticket đủ điều kiện được giải quyết trong mục tiêu / tổng ticket đủ điều kiện × 100. Xác định mục tiêu là giải quyết hay khôi phục và đồng hồ mức ưu tiên nào được áp dụng.
- **Giải quyết ngay lần liên hệ đầu (FCR)** = số liên hệ đủ điều kiện được giải quyết không chuyển nhóm/mở lại trong cửa sổ xác định / tổng liên hệ đủ điều kiện × 100.
- **Tỷ lệ mở lại** = số ticket mở lại trong cửa sổ xác định / số ticket đã giải quyết trong nhóm dữ liệu × 100.
- **Tuổi Backlog** = ticket đủ điều kiện còn mở được phân nhóm theo tuổi tại thời điểm kết thúc kỳ.
- **Tỷ lệ thay đổi thành công** = thay đổi hoàn tất không gây sự cố quy trách nhiệm/rollback trong cửa sổ rà soát / tổng thay đổi đã triển khai × 100.
- **Tính sẵn sàng** = (số phút dịch vụ đã thống nhất − số phút không sẵn sàng) / số phút dịch vụ đã thống nhất × 100, sử dụng trường hợp loại trừ và điểm đo do hợp đồng quy định.
- **Thành công sao lưu** = job theo lịch thành công / job theo lịch đủ điều kiện × 100; kết quả kiểm thử khôi phục phải báo cáo riêng.
- **Mức hài lòng khách hàng** = điểm khảo sát hợp lệ theo tổng thể phản hồi và thang đo đã ghi nhận; công khai tỷ lệ phản hồi.

## 4. Scorecard KPI nội bộ cân bằng
Đường cơ sở trọng số nội bộ đề xuất (phải được Ban quản lý phê duyệt và áp dụng theo vai trò):

| Khía cạnh | Trọng số | Chỉ số ví dụ |
|---|---:|---|
| Năng suất | 25% | Sản lượng điều chỉnh theo độ phức tạp, năng lực hữu ích, khối lượng công việc |
| Tuân thủ SLA | 35% | Phản hồi đầu tiên, tuân thủ khôi phục/giải quyết |
| Chất lượng / Mở lại | 15% | Mở lại, chất lượng xử lý, mẫu kiểm toán |
| Tuân thủ quy trình | 15% | Phân loại, bằng chứng, phê duyệt và sử dụng tri thức |
| Tốc độ phản hồi ticket | 10% | Xác nhận tiếp nhận, nhịp cập nhật và trao đổi khách hàng |

Chấm điểm từng khía cạnh bằng thang đo được công bố và dữ liệu nguồn đã xác minh. Dữ liệu thiếu/không hợp lệ phải đánh dấu không khả dụng, không âm thầm chấm 0 hoặc 100. Không so sánh các vai trò có cơ cấu case hoặc nhiệm vụ khác biệt đáng kể bằng một mục tiêu năng suất chưa điều chỉnh. Vi phạm an toàn thông tin, làm giả bằng chứng hoặc vi phạm quy trình nghiêm trọng phải được quản trị riêng, không được bù trừ bằng sản lượng ticket cao.

## 5. Quản trị đồng hồ SLA
Xác định lịch làm việc, ngày nghỉ, múi giờ, sự kiện phản hồi, sự kiện khôi phục/giải quyết, mã tạm dừng, phụ thuộc khách hàng, phụ thuộc nhà cung cấp, cách xử lý Major Incident, ticket trùng/liên kết, trạng thái chờ, ticket mở lại, thời điểm chốt đo lường và cửa sổ hiệu chỉnh. Mọi loại trừ thủ công phải có lý do, bằng chứng và người phê duyệt.

## 6. Chất lượng dữ liệu và bảo đảm
Trước khi công bố: đối soát số ticket với nguồn; kiểm tra thứ tự dấu thời gian; phát hiện ID trùng; kiểm tra priority/customer/service bị null; xác minh lý do tạm dừng; lấy mẫu trường hợp loại trừ; tái lập phép tính; so sánh kỳ trước; nhận xác nhận của chủ sở hữu. Bảo toàn snapshot dữ liệu thô, phiên bản công thức, nhật ký hiệu chỉnh và báo cáo đã duyệt.

## 7. Báo cáo và hành động
Báo cáo kết quả thực tế, mục tiêu, xu hướng, cỡ mẫu, loại trừ, độ tin cậy/chất lượng dữ liệu, nguyên nhân gốc vi phạm, ảnh hưởng khách hàng, người phụ trách và hành động khắc phục. Chỉ số màu đỏ phải có hành động và hạn hoàn thành được ghi nhận; vi phạm lặp lại kích hoạt Problem/RCA và chuyển cấp quản trị.
