# OPS-06 — Quản lý Giám sát và Sự kiện

**Chủ sở hữu:** Monitoring Lead / Technical Lead

## Quy trình thực hiện
1. Xác định phạm vi bao phủ dịch vụ và CI theo hợp đồng, mức độ trọng yếu và ủy quyền khách hàng.
2. Cấu hình phương pháp giám sát, thông tin xác thực và đường mạng được duyệt một cách an toàn.
3. Xác định chỉ số, ngưỡng, cửa sổ bảo trì, mức độ, loại trùng và định tuyến.
4. Kiểm thử tạo cảnh báo, gửi cảnh báo, chủ sở hữu và xác nhận tiếp nhận.
5. Tương quan sự kiện liên quan để giảm nhiễu cảnh báo và nhận diện ảnh hưởng dịch vụ.
6. Tạo/liên kết sự cố khi cảnh báo đạt ngưỡng cần hành động.
7. Chỉ định người phụ trách phản hồi và tuân thủ Incident Management.
8. Rà soát cảnh báo chưa xử lý, chập chờn, bị suppression và false positive.
9. Rà soát phạm vi bao phủ, mức phù hợp ngưỡng, xu hướng năng lực và tình trạng nền tảng giám sát.
10. Lưu bằng chứng giám sát theo chính sách/hợp đồng và cập nhật CMDB.

## Kiểm soát
- Quyền giám sát phải theo đặc quyền tối thiểu và phân tách theo khách hàng.
- Không để lộ bí mật giám sát trong repository cấu hình.
- Suppression phải có lý do, chủ sở hữu, ngày hết hạn và rà soát.
- Khoảng trống giám sát đối với dịch vụ trọng yếu phải được ghi nhận thành rủi ro.

## KPI
Tỷ lệ bao phủ dịch vụ trọng yếu; thời gian xác nhận cảnh báo; tỷ lệ cảnh báo có thể hành động; tỷ lệ chuyển cảnh báo thành sự cố; tính sẵn sàng nền tảng giám sát và tỷ lệ false positive.
