# Mẫu Service Pack Khách hàng

Tạo một thư mục/bộ hồ sơ được kiểm soát riêng cho mỗi khách hàng, có Customer ID duy nhất và quyền truy cập theo vai trò.

## 1. Hồ sơ khách hàng
Tên pháp lý, mã ID, ngành nghề, địa điểm, chủ sở hữu dịch vụ, giai đoạn kinh doanh trọng yếu, liên hệ và chuỗi chuyển cấp.

## 2. Hợp đồng và dịch vụ
Hợp đồng/phiên bản, thời hạn/gia hạn/thông báo, phạm vi/ngoại lệ, giờ dịch vụ/lịch, định nghĩa SLA, danh mục, sản lượng/giới hạn và tuyến thay đổi thương mại.

## 3. Thẩm quyền
Người yêu cầu được ủy quyền, người phê duyệt theo hệ thống/hành động, liên hệ khẩn cấp, thẩm quyền thay đổi, kênh trao đổi và bằng chứng ủy quyền.

## 4. Môi trường
Kiểm kê tài sản, sơ đồ, IP/VLAN/DNS, tenant Cloud, ứng dụng, danh tính, endpoint, lưu trữ, sao lưu, quan hệ phụ thuộc và nhà cung cấp. Liên kết CMDB; tránh sao chép không cần thiết dữ liệu nhạy cảm.

## 5. Runbook vận hành
Định tuyến ticket, mức ưu tiên, chuyển cấp sự cố, trao đổi Major Incident, cửa sổ thay đổi, bảo trì, sao lưu/khôi phục, giám sát, sự kiện an toàn thông tin và chuyển cấp nhà cung cấp.

## 6. Rủi ro và chuyển đổi
Khoảng trống đã biết, rủi ro được chấp nhận, khắc phục, ngoại lệ, nghiệm thu onboarding, Go-live và hành động hypercare.

## 7. Báo cáo và quản trị
Lịch báo cáo tháng, định nghĩa KPI, lịch rà soát dịch vụ, sổ hành động, backlog cải tiến và rà soát gia hạn.

## 8. Sẵn sàng kết thúc
Quyền sở hữu tài sản/dữ liệu, hạn chế chuyển giao, liên hệ bên nhận, hỗ trợ kết thúc, kiểm kê truy cập và kế hoạch thu hồi.

## 9. Danh mục hồ sơ

| Hồ sơ | Hệ thống/vị trí | Chủ sở hữu | Xác minh gần nhất | Phân loại |
|---|---|---|---|---|
| Hợp đồng/SLA | | | | |
| CMDB/Kiểm kê | | | | |
| Metadata truy cập/Vault | | | | |
| Runbook/Tri thức | | | | |
| Rủi ro/Hành động | | | | |
| Báo cáo/Biên bản | | | | |

Tuyệt đối không đưa mật khẩu, API key, private key hoặc mã khôi phục của khách hàng vào repository này.
