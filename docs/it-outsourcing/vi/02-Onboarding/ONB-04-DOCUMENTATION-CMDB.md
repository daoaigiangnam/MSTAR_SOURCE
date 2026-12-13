# ONB-04 — Thiết lập Tài liệu, CMDB và Tri thức

**Chủ sở hữu:** Configuration/Knowledge Owner | **Người phê duyệt:** Service Manager

## Bộ tài liệu khách hàng tối thiểu
- hợp đồng, phạm vi dịch vụ, SLA và ma trận liên hệ được ủy quyền;
- danh sách địa điểm, giờ hỗ trợ, ngày nghỉ và tuyến chuyển cấp;
- sơ đồ mạng logic/vật lý và hồ sơ IP/VLAN/DNS;
- kiểm kê máy chủ, lưu trữ, mạng, endpoint, Cloud và ứng dụng;
- quan hệ phụ thuộc dịch vụ, mức độ trọng yếu, chủ sở hữu và liên hệ nhà cung cấp;
- phạm vi sao lưu, thời hạn lưu, quy trình khôi phục, RPO/RTO và lần kiểm thử gần nhất;
- phạm vi giám sát, định tuyến cảnh báo và cửa sổ bảo trì;
- mô hình danh tính/truy cập và tham chiếu Vault;
- SOP, lỗi đã biết và runbook khôi phục;
- rủi ro còn mở, nợ kỹ thuật, ngoại lệ và kế hoạch khắc phục.

## Quy trình thực hiện
1. Tạo thư mục/không gian có kiểm soát riêng cho khách hàng, áp dụng quyền theo vai trò.
2. Áp dụng quy tắc đặt tên tài liệu, mã ID, phiên bản, chủ sở hữu, phân loại và ngày rà soát.
3. Nạp tài liệu nguồn đã duyệt và xác định phiên bản có thẩm quyền.
4. Tạo/xác thực configuration item và quan hệ.
5. Liên kết dịch vụ, ticket, thay đổi, bảo trì và sự cố với CI bị ảnh hưởng.
6. Tạo bài viết tri thức cho tác vụ lặp lại và lỗi đã biết.
7. Xác thực runbook thông qua rà soát chéo hoặc diễn tập/hướng dẫn có kiểm soát.
8. Xác định tài liệu thiếu, lỗi thời hoặc mâu thuẫn; giao người phụ trách và hạn hoàn thành.
9. Nhận Service Manager nghiệm thu đường cơ sở tài liệu tối thiểu.
10. Lên lịch rà soát định kỳ và cập nhật khi có thay đổi kích hoạt.

## Kiểm soát
Không xem sơ đồ chưa xác minh hoặc bảng tính khách hàng là sự thật đã được xác nhận. Ghi rõ nguồn, ngày, người xác minh và mức độ tin cậy. Hạn chế truy cập thông tin cấu hình và an toàn thông tin nhạy cảm.

## Đầu ra
Danh mục tài liệu, đường cơ sở CMDB, bài viết tri thức, bằng chứng rà soát runbook và sổ khoảng trống tài liệu.
