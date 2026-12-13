# OPS-04 — Quản lý Vấn đề

**Chủ sở hữu:** Problem Manager / Technical Lead

## Điều kiện kích hoạt
Sự cố tái diễn, Major Incident, nguyên nhân chưa rõ, giải pháp tạm thời phải dùng lặp lại, rủi ro vận hành đáng kể hoặc phân tích xu hướng chủ động.

## Quy trình thực hiện
1. Đăng ký Problem và liên kết các sự cố, dịch vụ và CI liên quan.
2. Xác định ưu tiên theo ảnh hưởng kinh doanh, tần suất, rủi ro và chi phí tái diễn.
3. Chỉ định người điều tra và phạm vi điều tra.
4. Thu thập dòng thời gian, monitoring, log, lịch sử cấu hình và hồ sơ thay đổi.
5. Đưa ra và kiểm tra giả thuyết bằng phương pháp an toàn, được duyệt.
6. Xác định nguyên nhân gốc khi có bằng chứng hỗ trợ; nếu chưa đủ, ghi nhận giả thuyết chính và mức độ không chắc chắn.
7. Tạo giải pháp tạm thời và công bố bài viết lỗi đã biết/giải pháp tạm thời khi an toàn.
8. Đề xuất thay đổi khắc phục/phòng ngừa kèm ảnh hưởng, rủi ro, chi phí và rollback.
9. Nhận phê duyệt bắt buộc và triển khai qua Change Management.
10. Xác minh hiệu quả bằng monitoring và theo dõi sự tái diễn.
11. Đóng Problem với RCA, thay đổi liên kết, rủi ro còn lại và bài học kinh nghiệm.

## Tiêu chuẩn RCA
Mô tả sự kiện, ảnh hưởng khách hàng/kinh doanh, cách phát hiện, điều kiện góp phần, nguyên nhân kỹ thuật, lý do kiểm soát không ngăn chặn/phát hiện được, khôi phục, hành động khắc phục/phòng ngừa, người phụ trách và hạn hoàn thành. Tránh cách diễn đạt nhằm quy kết cá nhân.

## KPI
Tỷ lệ sự cố lặp lại; thời gian xác định nguyên nhân gốc; tỷ lệ hành động khắc phục quá hạn và tỷ lệ tái diễn sau khi đóng.
