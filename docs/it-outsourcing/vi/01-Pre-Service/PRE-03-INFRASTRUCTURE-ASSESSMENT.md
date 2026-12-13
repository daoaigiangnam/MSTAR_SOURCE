# PRE-03 — Đánh giá Hạ tầng CNTT

**Chủ sở hữu:** Technical Lead | **Người phê duyệt:** Service Manager | **Hồ sơ:** FRM-003, FRM-008

## Mục đích
Đánh giá môi trường khách hàng ở mức đủ để tính giá, thiết kế, chuyển đổi và vận hành dịch vụ đề xuất một cách an toàn.

## Các miền đánh giá
- Cơ sở, WAN/Internet, đường truyền, router, switch, firewall, Wi-Fi, VLAN và kế hoạch IP.
- Compute, ảo hóa, hệ điều hành, lưu trữ, NAS/SAN và năng lực.
- Ứng dụng, cơ sở dữ liệu, tích hợp, chứng thư, DNS, domain và danh tính.
- Endpoint, thiết bị di động, quản lý endpoint, vá lỗi và kiểm kê phần mềm.
- Tenant Cloud/SaaS, subscription, license, sao lưu và lưu giữ.
- Kiểm soát an toàn thông tin, MFA, truy cập đặc quyền, EDR, logging, mức độ phơi nhiễm lỗ hổng và lịch sử sự cố.
- Phạm vi sao lưu, bằng chứng khôi phục, chiến lược DR, RPO/RTO và quan hệ phụ thuộc.
- Nhà cung cấp, bảo hành, hợp đồng hỗ trợ, vòng đời, ngày hết hỗ trợ và ngày gia hạn.
- Chất lượng tài liệu hiện tại, phạm vi giám sát và nợ vận hành đã biết.

## Quy trình thực hiện
1. Thống nhất ủy quyền đánh giá, ranh giới, phương pháp, cửa sổ thực hiện và quy tắc xử lý dữ liệu.
2. Thu thập danh mục và tài liệu do khách hàng cung cấp.
3. Thực hiện phỏng vấn và khảo sát không gây gián đoạn đã được duyệt; kiểm thử xâm nhập yêu cầu ủy quyền rõ ràng.
4. Xác thực tài sản trọng yếu và quan hệ phụ thuộc với chủ hệ thống.
5. Đánh giá năng lực, vòng đời, khả năng hỗ trợ, an toàn thông tin, khả năng phục hồi và khả năng quan sát.
6. Phân loại phát hiện theo mức độ nghiêm trọng, tác động kinh doanh, khả năng xảy ra, bằng chứng và độ tin cậy.
7. Xác định việc khắc phục bắt buộc trước tiếp nhận so với rủi ro còn lại được chấp nhận.
8. Ước tính công sức, công cụ, nhân sự và phụ thuộc bên thứ ba.
9. Rà soát phát hiện với khách hàng; nhận xác nhận về giới hạn đánh giá và khoảng trống chưa giải quyết.

## Kiểm soát
- Không quét, kiểm thử xâm nhập, kiểm thử thông tin xác thực hoặc thay đổi cấu hình nếu chưa có ủy quyền bằng văn bản và phạm vi thống nhất.
- Bảo vệ dữ liệu xuất ra từ đánh giá; tối thiểu hóa dữ liệu nhạy cảm và che bí mật.
- Ghi nhận nội dung chưa biết là chưa biết, không mặc định hệ thống đang tốt.
- Khoảng trống trọng yếu về an toàn thông tin hoặc khả năng phục hồi phải được chuyển cấp trước cam kết thương mại.

## Đầu ra
Báo cáo hiện trạng, sơ đồ kiến trúc/quan hệ phụ thuộc, đường cơ sở tài sản, sổ rủi ro/khoảng trống, khuyến nghị khắc phục và điều kiện tiên quyết chuyển đổi.

## KPI
Tỷ lệ kiểm kê tài sản trọng yếu; tỷ lệ phát hiện trọng yếu có người phụ trách xử lý; số giả định đánh giá sau đó bị chứng minh là sai.
