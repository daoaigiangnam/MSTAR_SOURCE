# Từ điển KPI và Quy tắc Đo lường

**Chủ sở hữu:** Service Manager | **Trạng thái:** Đường cơ sở dự thảo

| KPI | Định nghĩa / Công thức | Ghi chú |
|---|---|---|
| Tuân thủ SLA phản hồi | Ticket đủ điều kiện được phản hồi trong mục tiêu / tổng ticket đủ điều kiện × 100 | Theo lịch/loại trừ hợp đồng |
| Tuân thủ SLA khôi phục | Sự cố đủ điều kiện được khôi phục trong mục tiêu / tổng sự cố đủ điều kiện × 100 | Khác với giải quyết |
| Tuân thủ thời gian giải quyết | Ticket đủ điều kiện được giải quyết trong mục tiêu / tổng ticket đủ điều kiện × 100 | Áp dụng quy tắc hợp đồng |
| Giải quyết ngay lần liên hệ đầu (FCR) | Case đủ điều kiện được giải quyết ngay lần liên hệ đầu / tổng case đủ điều kiện × 100 | Xác định trường hợp loại trừ |
| Tuổi Backlog | Ticket mở theo từng nhóm tuổi | Phân đoạn theo ưu tiên/người phụ trách |
| Tỷ lệ mở lại | Ticket đã giải quyết bị mở lại trong cửa sổ xác định / tổng ticket đã giải quyết × 100 | Xác định cửa sổ |
| MTTR | Tổng thời lượng khôi phục / số sự cố đã khôi phục | Nêu rõ giờ làm việc hay giờ lịch |
| Thành công thay đổi | Thay đổi không rollback/không gây sự cố quy trách nhiệm / tổng thay đổi đã triển khai × 100 | Xác định cửa sổ quan sát |
| Hoàn thành bảo trì | Job theo kế hoạch hoàn thành đúng hạn / tổng job đến hạn × 100 | Giải thích trường hợp hủy |
| Thành công job sao lưu | Job thành công / tổng job theo lịch × 100 | Không chứng minh khả năng khôi phục |
| Thành công kiểm thử khôi phục | Kiểm thử đạt tiêu chí xác thực / tổng kiểm thử đã hoàn thành × 100 | Đồng thời báo cáo phạm vi bao phủ |
| Hoàn thành rà soát truy cập | Rà soát hoàn thành đúng hạn / tổng rà soát đến hạn × 100 | Theo dõi rà soát đặc quyền quá hạn |
| Tuân thủ tài liệu | Hồ sơ hiện hành được duyệt / tổng hồ sơ lấy mẫu × 100 | Xác định bộ hồ sơ bắt buộc |
| Mức hài lòng khách hàng | Phản hồi tích cực hợp lệ / tổng phản hồi hợp lệ × 100 | Bao gồm cỡ mẫu |
| Năng suất | Chỉ số đầu ra đã điều chỉnh theo vai trò | Không thưởng sản lượng mà bỏ qua chất lượng |

## Ví dụ trọng số KPI nhân sự nội bộ
Năng suất 25%; Tuân thủ SLA 35%; Chất lượng/Tỷ lệ mở lại 15%; Tuân thủ quy trình 15%; Tốc độ phản hồi ticket 10%. Đây là trọng số đánh giá hiệu suất nội bộ, không phải SLA hợp đồng khách hàng. Phải phê duyệt, điều chỉnh theo vai trò và hiệu chuẩn theo đường cơ sở.

Với mỗi KPI, xác định chủ sở hữu, công thức, tử số, mẫu số, phạm vi, lịch, trường hợp loại trừ, nguồn dữ liệu, tần suất, quy tắc làm tròn, cách xử lý dữ liệu thiếu, người phê duyệt mục tiêu và phiên bản. Bảo toàn hồ sơ nguồn thô; tránh so sánh thiếu công bằng giữa các phạm vi dịch vụ khác biệt đáng kể.
