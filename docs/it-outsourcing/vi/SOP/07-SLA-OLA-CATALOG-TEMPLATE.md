# Mẫu Cấu hình SLA / OLA / Danh mục Dịch vụ

**Mã tài liệu:** MSTAR-ITOS-SOP-GOV-007 | **Phiên bản:** 1.0.0 | **Trạng thái:** Mẫu dự thảo

> Đây là mẫu cấu hình, không phải cam kết mức dịch vụ. Chỉ điền mục tiêu từ hợp đồng đã ký hoặc OLA nội bộ đã được phê duyệt. Trường để trống là khoảng trống phải xử lý trước khi báo cáo SLA.

## 1. Định nghĩa dịch vụ
| Trường | Giá trị |
|---|---|
| Khách hàng / Customer ID | [Điền] |
| Mã hợp đồng / phiên bản | [Điền] |
| Dịch vụ / tower dịch vụ | [Điền] |
| Chủ sở hữu dịch vụ phía nhà cung cấp | [Điền] |
| Chủ sở hữu dịch vụ phía khách hàng | [Điền] |
| Giờ dịch vụ / múi giờ | [Điền] |
| Lịch làm việc / ngày nghỉ | [Điền] |
| Kênh hỗ trợ | [Điền] |
| Địa điểm / người dùng / tài sản được hỗ trợ | [Điền] |
| Ngoại lệ / giới hạn sản lượng | [Điền] |
| Ngày hiệu lực / hết hạn | [Điền] |

## 2. Định nghĩa mức ưu tiên
Xác định tiêu chí ảnh hưởng và tính khẩn cấp với khách hàng. Mức ưu tiên phải được tính theo ma trận đã thống nhất, không dựa trên chức vụ người yêu cầu. Bao gồm mức độ trọng yếu của dịch vụ nghiệp vụ, số người/địa điểm bị ảnh hưởng, giải pháp tạm thời, tác động dữ liệu/an toàn thông tin/an toàn và tính nhạy cảm thời gian.

| Mức ưu tiên | Tiêu chí ảnh hưởng | Tiêu chí khẩn cấp | Người phê duyệt / Ghi đè |
|---|---|---|---|
| P1 Nghiêm trọng | [Khách hàng định nghĩa] | [Khách hàng định nghĩa] | [Vai trò] |
| P2 Cao | [Khách hàng định nghĩa] | [Khách hàng định nghĩa] | [Vai trò] |
| P3 Trung bình | [Khách hàng định nghĩa] | [Khách hàng định nghĩa] | [Vai trò] |
| P4 Thấp | [Khách hàng định nghĩa] | [Khách hàng định nghĩa] | [Vai trò] |

## 3. Sổ đăng ký định nghĩa chỉ số
| Chỉ số | Loại SLA/OLA | Ưu tiên/dịch vụ | Sự kiện bắt đầu | Sự kiện kết thúc | Mục tiêu | Lịch | Tạm dừng/loại trừ | Nguồn | Chủ sở hữu |
|---|---|---|---|---|---|---|---|---|---|
| Phản hồi | [ ] | [ ] | [ ] | [ ] | [Hợp đồng] | [ ] | [ ] | ITSM | [ ] |
| Nhịp cập nhật | [ ] | [ ] | [ ] | [ ] | [Hợp đồng] | [ ] | [ ] | ITSM | [ ] |
| Khôi phục | [ ] | [ ] | [ ] | [ ] | [Hợp đồng] | [ ] | [ ] | ITSM/Monitoring | [ ] |
| Giải quyết | [ ] | [ ] | [ ] | [ ] | [Hợp đồng] | [ ] | [ ] | ITSM | [ ] |
| Hoàn thành yêu cầu | [ ] | [ ] | [ ] | [ ] | [Danh mục/Hợp đồng] | [ ] | [ ] | ITSM | [ ] |
| Tính sẵn sàng | [ ] | [ ] | [ ] | [ ] | [Hợp đồng] | [ ] | [ ] | Monitoring | [ ] |

Phản hồi không phải khôi phục; khôi phục không nhất thiết là giải quyết lâu dài. Định nghĩa riêng từng chỉ số. Nêu rõ đồng hồ chạy theo giờ làm việc hay giờ trôi qua và cách áp dụng múi giờ.

## 4. Mẫu mục danh mục dịch vụ
Mã danh mục; tên dịch vụ; mô tả; người yêu cầu đủ điều kiện; điều kiện tiên quyết; luồng phê duyệt; nhóm thực hiện; mục tiêu hoàn thành dự kiến; số lượng bao gồm; ranh giới tính phí; trường bắt buộc; phân loại an toàn thông tin/dữ liệu; xác thực; bằng chứng đóng; tham chiếu thay đổi tiêu chuẩn; chủ sở hữu; ngày rà soát.

## 5. Trường hợp kiểm thử đồng hồ SLA
Kiểm thử: trong giờ dịch vụ; ngoài giờ; cuối tuần/ngày nghỉ; thay đổi mức ưu tiên; tạm dừng chờ khách hàng; quy tắc chờ nhà cung cấp; mở lại; chuyển nhóm; trùng lặp; khẩn cấp; thiếu dấu thời gian; ranh giới múi giờ. Ghi nhận kết quả kỳ vọng so với thực tế và ký xác nhận trước kích hoạt.

## 6. Scorecard SLA hằng tháng
Kỳ; dấu thời gian trích xuất nguồn; chỉ số; mục tiêu; số lượng đủ điều kiện; số lượng đạt; số lượng không đạt; kết quả; số lượng/lý do loại trừ; cỡ mẫu; ngoại lệ chất lượng dữ liệu; phân tích vi phạm; hành động khắc phục; chủ sở hữu; hạn; người phê duyệt.

## 7. Phê duyệt và kiểm soát thay đổi
Chủ hợp đồng phía khách hàng phê duyệt SLA hợp đồng. Service Director phê duyệt OLA nội bộ và cam kết nguồn lực. Chủ sở hữu ITSM xác thực cấu hình. Mọi thay đổi mục tiêu, lịch, tạm dừng, loại trừ hoặc công thức phải có phiên bản, ngày hiệu lực, đánh giá tác động, phê duyệt và truyền thông có kiểm soát.
