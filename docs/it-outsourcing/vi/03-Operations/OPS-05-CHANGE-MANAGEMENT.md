# OPS-05 — Quản lý Thay đổi và Phát hành

**Chủ sở hữu:** Change Manager | **Người phê duyệt:** Change Authority / Customer Owner được ủy quyền

## Các loại thay đổi
- **Standard (Tiêu chuẩn):** quy trình lặp lại, rủi ro thấp, được phê duyệt trước, có ranh giới và rà soát định kỳ.
- **Normal (Thông thường):** được đánh giá và phê duyệt riêng trước khi triển khai.
- **Emergency (Khẩn cấp):** hành động khẩn để khôi phục/bảo vệ dịch vụ; phê duyệt rút gọn và bắt buộc rà soát hồi tố.

## Quy trình thực hiện
1. Tạo hồ sơ thay đổi, liên kết với yêu cầu/sự cố/vấn đề và CI bị ảnh hưởng.
2. Nêu lý do, mục tiêu, phạm vi, hệ thống, ảnh hưởng khách hàng, gián đoạn và tiêu chí thành công.
3. Đánh giá rủi ro kỹ thuật, an toàn thông tin, quyền riêng tư, vận hành, nhà cung cấp và kinh doanh.
4. Kiểm tra phụ thuộc, năng lực, tương thích, cửa sổ đóng băng và nhu cầu truyền thông.
5. Xác định kế hoạch triển khai, kiểm thử, sao lưu/chụp trạng thái trước thay đổi và tiêu chí rollback.
6. Xác định người triển khai, người rà soát, người phê duyệt và ủy quyền khách hàng.
7. Lên lịch trong cửa sổ được duyệt; thông báo các bên liên quan.
8. Xác minh điều kiện tiên quyết và ủy quyền ngay trước khi bắt đầu.
9. Triển khai và ghi dấu thời gian, lệnh/hành động ở mức phù hợp cùng bằng chứng; tuyệt đối không ghi bí mật.
10. Kiểm thử và xác thực dịch vụ, an toàn thông tin, monitoring và nghiệm thu khách hàng.
11. Rollback khi đạt tiêu chí; thông báo các bên và ghi nhận kết quả.
12. Đóng thay đổi và cập nhật CMDB, sơ đồ, runbook.
13. Tổ chức rà soát sau triển khai với thay đổi thất bại, khẩn cấp hoặc rủi ro cao.

## Kiểm soát
- Không thay đổi Production nếu chưa có hồ sơ được duyệt, ngoại trừ luồng khẩn cấp đã định nghĩa.
- Thay đổi rủi ro cao cần rà soát độc lập khi khả thi.
- Phê duyệt khách hàng là bắt buộc khi hợp đồng/ma trận thẩm quyền yêu cầu.
- Thay đổi khẩn cấp phải được rà soát trong thời hạn do tổ chức quy định.
- Thay đổi thất bại và thay đổi trái phép kích hoạt rà soát Problem/Risk.

## KPI
Tỷ lệ thay đổi thành công; sự cố do thay đổi; tỷ lệ thay đổi khẩn cấp; thay đổi không được ủy quyền và tỷ lệ hoàn thành hành động rà soát sau triển khai.
