# Kế hoạch Đảm bảo Dịch vụ, Kiểm thử Kiểm soát và Rà soát Quản lý

**Mã tài liệu:** MSTAR-ITOS-AUD-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo để rà soát có kiểm soát  
**Chủ sở hữu:** Quality / Risk / Quản lý Dịch vụ | **Người phê duyệt:** Ban quản lý

## 1. Mục đích
Xác minh các kiểm soát được tài liệu hóa thực sự vận hành và tạo ra bằng chứng đáng tin cậy. Không được xem một quy trình là đã triển khai chỉ vì tài liệu tồn tại.

## 2. Ba tuyến kiểm soát
1. **Sở hữu vận hành:** chủ sở hữu quy trình thực hiện kiểm soát và lưu bằng chứng.
2. **Giám sát dịch vụ/chất lượng:** Service Manager và Quality/Risk rà soát chỉ số, ngoại lệ, mẫu và hành động khắc phục.
3. **Đảm bảo độc lập:** kiểm toán nội bộ hoặc người rà soát độc lập được ủy quyền kiểm thử hiệu quả thiết kế và hiệu quả vận hành.

## 3. Hồ sơ kiểm thử kiểm soát
Các trường bắt buộc: mã kiểm soát; mục tiêu; rủi ro; quy trình; thủ tục kiểm thử; tổng thể; phương pháp/cỡ mẫu; kỳ; tham chiếu bằng chứng; kết quả kỳ vọng; kết quả thực tế; đạt/không đạt/chưa kiểm thử; mức độ; nguyên nhân gốc; chủ sở hữu; hạn; khắc phục; kiểm thử lại; người phê duyệt đóng.

## 4. Các miền kiểm thử tối thiểu hằng quý
- Nghĩa vụ hợp đồng/SOW được ánh xạ tới kiểm soát vận hành.
- Chất lượng ticket, mức ưu tiên, đồng hồ SLA, trường hợp loại trừ và trao đổi khách hàng.
- Chuyển cấp sự cố, chỉ huy Major Incident và rà soát sau sự cố.
- Phê duyệt thay đổi, phân tách nhiệm vụ, rà soát thay đổi khẩn cấp và bằng chứng rollback.
- Vòng đời nhân sự vào/chuyển/rời, truy cập đặc quyền, MFA và tái xác nhận.
- Tuân thủ endpoint, ngoại lệ lỗ hổng và truy cập nhà cung cấp.
- Giám sát job sao lưu và kiểm thử khôi phục thành công theo RPO/RTO đã thống nhất.
- Năng lực nhân sự, phạm vi hỗ trợ, đào tạo và phụ thuộc vào một cá nhân.
- Độ chính xác CMDB, ánh xạ dịch vụ, rà soát tri thức và lưu giữ bằng chứng.
- Đối soát thanh toán, phê duyệt vượt mức và tính service credit.
- Sẵn sàng kết thúc, chuyển/xóa dữ liệu và thu hồi truy cập.

## 5. Mức độ phát hiện
**Nghiêm trọng (Critical):** đang có phơi nhiễm đáng kể về an toàn thông tin/quyền riêng tư, thay đổi ảnh hưởng cao trái phép, làm giả bằng chứng hoặc lỗi kiểm soát có nguy cơ gây ảnh hưởng nghiêm trọng sắp xảy ra cho khách hàng/kinh doanh. Phải cô lập ngay và chuyển cấp điều hành.  
**Cao (High):** lỗi có tính hệ thống hoặc tái diễn, có khả năng gây ảnh hưởng đáng kể đến dịch vụ, tuân thủ hoặc tài chính. Cần kế hoạch khắc phục có thời hạn và giám sát quản lý.  
**Trung bình (Medium):** khoảng trống kiểm soát có ảnh hưởng giới hạn hoặc thực thi không nhất quán. Khắc phục trong thời hạn thống nhất.  
**Thấp (Low):** điểm yếu tài liệu hoặc hành chính đơn lẻ, ảnh hưởng hạn chế. Theo dõi và sửa theo quản lý hành động thông thường.

Mức độ phải được xác định theo tiêu chí rủi ro MSTAR đã phê duyệt và nghĩa vụ khách hàng/cơ quan quản lý; thang minh họa này không thay thế chính sách rủi ro doanh nghiệp chính thức.

## 6. Hành động khắc phục và phòng ngừa (CAPA)
Ghi nhận phát hiện → cô lập rủi ro tức thời → xác định nguyên nhân gốc → xác định hành động khắc phục → xác định hành động phòng ngừa/hệ thống → chỉ định chủ sở hữu chịu trách nhiệm và hạn → phê duyệt rủi ro còn lại nếu áp dụng → triển khai → kiểm thử lại độc lập → đóng hoặc chuyển cấp khi quá hạn. Không đóng chỉ dựa trên tuyên bố đã hoàn thành; phải đính kèm bằng chứng và kết quả kiểm thử lại.

## 7. Chương trình nghị sự rà soát quản lý
Hằng tháng: SLA/KPI, sự cố lớn, phản hồi khách hàng, backlog, năng lực, thay đổi, sự kiện an toàn thông tin, rủi ro, hiệu suất nhà cung cấp, ngoại lệ thanh toán, phát hiện còn mở, lợi ích CSI và quyết định. Hằng quý: kết quả kiểm thử kiểm soát, xu hướng, khả năng phục hồi/bằng chứng khôi phục, tái xác nhận truy cập, năng lực, rủi ro hợp đồng và cải tiến chiến lược. Ghi nhận người tham dự, bộ dữ liệu, quyết định, người phụ trách, hạn và chuyển cấp.

## 8. Đầu ra đảm bảo
Kế hoạch kiểm toán được duyệt, hồ sơ kiểm thử, danh mục bằng chứng, sổ phát hiện, sổ CAPA, biên bản rà soát quản lý, chấp nhận rủi ro và bằng chứng kiểm thử lại. Báo cáo hiệu quả thiết kế tách biệt với hiệu quả vận hành.
