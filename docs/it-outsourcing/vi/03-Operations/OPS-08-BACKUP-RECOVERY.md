# OPS-08 — Sao lưu, Khôi phục và Khôi phục Thảm họa (DR)

**Chủ sở hữu:** Backup/DR Owner | **Người phê duyệt:** Service Manager và Customer Service Owner đối với mục tiêu nghiệp vụ

## Quy trình thực hiện
1. Xác định workload/dữ liệu, chủ sở hữu, mức trọng yếu, phân loại và trách nhiệm theo hợp đồng.
2. Thống nhất mục tiêu khôi phục: RPO, RTO, thời hạn lưu, legal hold và thứ tự ưu tiên khôi phục.
3. Thiết kế lịch, phương thức sao lưu, mã hóa, phân tách, bản sao offsite/immutable khi phù hợp và mô hình truy cập.
4. Cấu hình job và cảnh báo bằng danh tính riêng có đặc quyền tối thiểu.
5. Giám sát kết quả job và điều tra lỗi trong thời hạn đã thống nhất.
6. Bảo vệ mặt phẳng quản trị sao lưu và tách thông tin xác thực sao lưu khỏi Production khi có thể.
7. Thực hiện kiểm thử khôi phục với dữ liệu đại diện và đích cô lập/an toàn.
8. Ghi nhận thời điểm bắt đầu/kết thúc khôi phục, điểm dữ liệu, tính toàn vẹn, xác thực ứng dụng và RPO/RTO đạt được.
9. Duy trì runbook DR, danh sách phụ thuộc, cây liên hệ và thẩm quyền kích hoạt.
10. Diễn tập kế hoạch khôi phục theo tần suất dựa trên rủi ro và thống nhất trong hợp đồng.
11. Ghi nhận khoảng trống, người phụ trách khắc phục và ngày kiểm thử lại; báo cáo trạng thái cho khách hàng.

## Kiểm soát
- Sao lưu thành công không đồng nghĩa khôi phục thành công.
- Phải có phê duyệt khách hàng trước khi khôi phục/ghi đè Production và xuất dữ liệu, trừ khi hợp đồng quy định khác.
- Bảo vệ khóa mã hóa và thông tin xác thực sao lưu trong Vault được duyệt.
- Xác định rõ trách nhiệm sao lưu đối với SaaS/Cloud.
- Sự cố an toàn thông tin có thể yêu cầu bảo toàn dữ liệu trước khi khôi phục; phối hợp với Security Owner.

## KPI
Tỷ lệ job sao lưu thành công; tỷ lệ workload được bảo vệ; tỷ lệ kiểm thử khôi phục thành công; RPO/RTO đạt được và ngoại lệ sao lưu chưa giải quyết.
