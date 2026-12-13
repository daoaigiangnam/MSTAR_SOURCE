# OPS-07 — Bảo trì Phòng ngừa

**Chủ sở hữu:** Technical Lead | **Hồ sơ:** lịch bảo trì, work order và báo cáo

## Quy trình thực hiện
1. Duy trì kế hoạch bảo trì riêng cho khách hàng dựa trên phạm vi dịch vụ, hướng dẫn nhà cung cấp, rủi ro và vòng đời.
2. Xác định hệ thống, tác vụ, tần suất, chủ sở hữu, điều kiện tiên quyết và cửa sổ bảo trì.
3. Đánh giá ảnh hưởng dịch vụ, phụ thuộc, sao lưu/rollback và trao đổi với khách hàng.
4. Nhận phê duyệt thay đổi nếu công việc làm thay đổi trạng thái Production hoặc vượt ranh giới tiêu chuẩn đã duyệt.
5. Xác nhận quyền truy cập, công cụ, phạm vi hỗ trợ nhà cung cấp và kiểm tra trước.
6. Thực hiện checklist bảo trì đã duyệt.
7. Kiểm tra sau: tình trạng dịch vụ, năng lực, log, an toàn thông tin, monitoring và chức năng người dùng.
8. Ghi nhận phát hiện, bằng chứng, sai lệch, sự cố và tác vụ tiếp theo.
9. Cập nhật CMDB, tài liệu và sổ vòng đời.
10. Rà soát công việc bảo trì quá hạn và phát hiện lặp lại với Service Manager.

## Ví dụ các miền bảo trì
Rà soát bản vá, vòng đời firmware, năng lực, tình trạng lưu trữ, UPS/điều kiện môi trường, xác minh sao lưu, hạn chứng thư/domain, rà soát firewall/mạng, tuân thủ endpoint và rà soát tài khoản/truy cập. Tần suất phải xác định theo rủi ro, hợp đồng và khuyến nghị nhà sản xuất; không mặc định một lịch chung.

## KPI
Tỷ lệ hoàn thành bảo trì theo kế hoạch; tác vụ trọng yếu quá hạn; sự cố do bảo trì và tỷ lệ đóng hành động.
