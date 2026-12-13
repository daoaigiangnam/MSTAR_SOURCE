# OPS-02 — Quản lý Sự cố

**Chủ sở hữu:** Incident Manager / Service Manager | **Hồ sơ:** ticket sự cố và rà soát sau sự cố

## Điều kiện kích hoạt
Gián đoạn ngoài kế hoạch, suy giảm dịch vụ, sự kiện an toàn thông tin ảnh hưởng dịch vụ, cảnh báo monitoring cần phản hồi hoặc gián đoạn do người dùng báo cáo.

## Quy trình thực hiện
1. Phát hiện và ghi nhận sự cố; liên kết cảnh báo và dịch vụ/CI bị ảnh hưởng.
2. Đánh giá mức ảnh hưởng, tính khẩn cấp, phạm vi, an toàn và mức độ trọng yếu nghiệp vụ.
3. Gán mức ưu tiên theo ma trận riêng của khách hàng và chỉ định Incident Owner.
4. Với Major Incident, chỉ định Incident Commander; thiết lập các luồng kỹ thuật và đầu mối truyền thông.
5. Ổn định: bảo vệ con người/dữ liệu, cô lập ảnh hưởng, kích hoạt giải pháp tạm thời hoặc kế hoạch khôi phục.
6. Điều tra bằng công cụ chẩn đoán được duyệt; bảo toàn log/bằng chứng liên quan cho trường hợp an toàn thông tin/pháp chứng.
7. Chuyển cấp tới Engineering cấp cao, nhà cung cấp, chủ sở hữu khách hàng hoặc nhóm Security/Privacy khi cần.
8. Cập nhật khách hàng theo tần suất hợp đồng quy định, gồm ảnh hưởng, hành động, giải pháp tạm thời và thời điểm cập nhật tiếp theo.
9. Khôi phục dịch vụ và xác thực bằng monitoring cùng chủ sở hữu dịch vụ/khách hàng.
10. Ghi nhận dòng thời gian, người dùng/dịch vụ bị ảnh hưởng, hành động, nguyên nhân (đã biết/chưa biết), khôi phục và rủi ro còn lại.
11. Đóng sự cố khi đạt tiêu chí; tạo hồ sơ Problem cho sự kiện tái diễn, ảnh hưởng cao hoặc chưa rõ nguyên nhân.
12. Tổ chức rà soát sau sự cố đối với Major Incident, khôi phục thất bại, sự cố an toàn thông tin hoặc xu hướng đáng chú ý; giao hành động khắc phục.

## Kiểm soát Major Incident
- Tuyên bố sự cố theo ngưỡng và thẩm quyền đã ghi nhận.
- Duy trì một dòng thời gian và nhật ký quyết định duy nhất.
- Tách hoạt động khôi phục kỹ thuật khỏi truyền thông khách hàng.
- Bảo toàn bằng chứng và tránh thay đổi chưa được duyệt trong quá trình điều tra.
- Không công bố nguyên nhân gốc suy đoán hoặc quy kết lỗi.
- Theo dõi hành động đến khi xác minh đóng.

## KPI
Thời gian xác nhận tiếp nhận, thời gian khôi phục, tỷ lệ sự cố tái diễn, tỷ lệ đóng hành động Major Incident và tuân thủ cập nhật khách hàng. Khôi phục và giải quyết là hai chỉ số khác nhau.
