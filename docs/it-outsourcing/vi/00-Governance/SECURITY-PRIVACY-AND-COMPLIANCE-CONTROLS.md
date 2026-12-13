# Tiêu chuẩn Kiểm soát An toàn Thông tin, Quyền riêng tư và Tuân thủ

**Mã tài liệu:** MSTAR-ITOS-SEC-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo để rà soát có kiểm soát  
**Chủ sở hữu:** Security / Privacy | **Người phê duyệt:** Ban quản lý Kinh doanh và An toàn thông tin có thẩm quyền

## 1. Mục đích và phạm vi áp dụng
Thiết lập kiểm soát tối thiểu phía nhà cung cấp đối với thông tin khách hàng, thiết bị đầu cuối, danh tính, vận hành đặc quyền, hỗ trợ từ xa, nhà cung cấp, sự cố, bằng chứng và kết thúc dịch vụ. Hợp đồng riêng của khách hàng, pháp luật áp dụng và phụ lục an toàn thông tin đã duyệt có thể đặt ra yêu cầu nghiêm ngặt hơn; áp dụng yêu cầu nghiêm ngặt hơn đã được phê duyệt.

## 2. Nguyên tắc an toàn thông tin
Đặc quyền tối thiểu; danh tính riêng; MFA; thiết bị đầu cuối được quản lý và phê duyệt; phân tách nhiệm vụ; truy cập có thời hạn; lưu bí mật an toàn; mã hóa khi truyền và khi lưu trữ nếu được hỗ trợ; hành động quản trị có thể truy vết; tối thiểu hóa dữ liệu; kênh chuyển giao được duyệt; tiêu hủy an toàn; chuyển cấp sự cố kịp thời.

## 3. Vòng đời danh tính và truy cập
1. Chủ sở hữu khách hàng/dịch vụ tạo yêu cầu truy cập, nêu người dùng, nhu cầu nghiệp vụ, hệ thống, vai trò, đặc quyền, thời hạn và môi trường.
2. Quản lý trực tiếp xác thực tình trạng làm việc, đào tạo và tính cần thiết của vai trò.
3. Chủ sở hữu dữ liệu/hệ thống phía khách hàng phê duyệt truy cập phía khách hàng; Security phê duyệt truy cập đặc quyền hoặc ngoại lệ.
4. Quản trị viên IAM/Vault/PAM cấp danh tính riêng, MFA và quyền được duyệt; cấm tài khoản dùng chung trừ khi không thể tránh về kỹ thuật và đã có kiểm soát chính thức.
5. Kiểm thử và ghi nhận quyền truy cập; ghi log phiên đặc quyền khi công cụ hỗ trợ.
6. Tái xác nhận quyền theo chu kỳ quy định trong hợp đồng và sau khi thay đổi vai trò/khách hàng/phạm vi.
7. Thu hồi quyền kịp thời khi chấm dứt công việc, đổi vai trò, có sự cố hoặc kết thúc hợp đồng; xác minh token, API key, chứng thư, SSH key, VPN, tài khoản local và quyền nhà cung cấp.

## 4. Hỗ trợ từ xa và truy cập đặc quyền
Sử dụng VPN/ZTNA/PAM được duyệt, thiết bị đầu cuối được quản lý, MFA và nguồn truy cập được khách hàng phê duyệt. Không phơi bày trực tiếp giao diện quản trị ra Internet công cộng. Dùng tài khoản định danh, ghi hình phiên khi hợp pháp và được hỗ trợ, log lệnh/hoạt động, tham chiếu ticket/change, nâng quyền có thời hạn và kiểm soát break-glass khẩn cấp. Việc dùng break-glass phải có lý do, mã sự cố, thông báo, rà soát sau sử dụng và xoay vòng thông tin xác thực.

## 5. Xử lý dữ liệu
Phân loại dữ liệu khách hàng; chỉ truy cập dữ liệu tối thiểu cần thiết; không sao chép dữ liệu Production sang thiết bị cá nhân, kho lưu trữ tiêu dùng, dịch vụ AI chưa được duyệt hoặc email cá nhân. Khi có thể, sử dụng dữ liệu tổng hợp/đã che thông tin để kiểm thử. Mã hóa các lần chuyển giao được phê duyệt; xác minh người nhận và đích đến; ghi log phê duyệt xuất dữ liệu, mục đích, tập dữ liệu, chủ sở hữu, phương thức chuyển và xác nhận xóa/trả lại. Lưu giữ và xóa theo hợp đồng, legal hold và lịch hồ sơ được duyệt.

## 6. Ứng phó sự cố an toàn thông tin và quyền riêng tư
Mọi nghi ngờ mất mát, truy cập trái phép, malware, lộ thông tin xác thực, lộ dữ liệu, xâm phạm dịch vụ hoặc vi phạm chính sách phải được báo ngay qua kênh Security được chỉ định và liên kết với hồ sơ sự cố. Security Incident Lead xác định mức độ, cô lập, bảo toàn bằng chứng, nghĩa vụ thông báo khách hàng/pháp lý/cơ quan quản lý và khôi phục. Nhân viên không được tự thông báo cho bên ngoài nếu chưa được ủy quyền. Bảo toàn log và chuỗi bàn giao chứng cứ; tránh biện pháp khắc phục phá hủy trước khi thu thập bằng chứng, trừ khi cần thiết để ngăn thiệt hại sắp xảy ra.

## 7. Kiểm soát Endpoint và lỗ hổng
Duy trì hệ điều hành/phần mềm còn hỗ trợ, bảo vệ endpoint, mã hóa ổ đĩa, khóa màn hình, mục tiêu vá lỗi/khắc phục lỗ hổng, cấu hình an toàn, kiểm kê và sổ ngoại lệ. Hệ thống hết hỗ trợ phải có chấp nhận rủi ro bằng văn bản, kiểm soát bù trừ và kế hoạch loại bỏ. Kiểm thử an toàn thông tin phải được ủy quyền và xác định rõ phạm vi.

## 8. Kiểm soát nhà cung cấp và bên xử lý phụ
Trước khi hợp tác, đánh giá tình trạng an toàn thông tin, quyền truy cập dữ liệu, địa điểm, thuê thầu phụ, thông báo sự cố, tính liên tục, quyền kiểm toán, xóa dữ liệu và hỗ trợ kết thúc. Phải có điều khoản chuyển tiếp nghĩa vụ hợp đồng và chủ sở hữu được chỉ định. Đánh giá lại khi có thay đổi trọng yếu và theo chu kỳ xác định.

## 9. Bằng chứng và bảo đảm
Lưu phê duyệt truy cập, tái xác nhận, log phiên đặc quyền/kiểm toán, tuân thủ endpoint, ngoại lệ lỗ hổng, đào tạo, dòng thời gian sự cố, phê duyệt chuyển dữ liệu, rà soát nhà cung cấp và chứng nhận kết thúc tại kho được duyệt, có kiểm soát truy cập và lưu giữ. Bằng chứng phải xác định nguồn, có dấu thời gian, chống sửa đổi khi khả thi và liên kết với khách hàng/dịch vụ/ticket liên quan.

## 10. Kiểm thử kiểm soát tối thiểu
Lấy mẫu hằng quý: nhân sự vào/chuyển/rời; truy cập đặc quyền; MFA; tái xác nhận truy cập; truy cập khẩn cấp; tuân thủ endpoint; ngoại lệ lỗ hổng; xuất dữ liệu; truy cập nhà cung cấp; thông báo sự cố; thu hồi quyền khi kết thúc. Phát hiện phải có mức độ, chủ sở hữu, hạn xử lý, hành động khắc phục và kiểm thử lại.

## 11. Hành vi bị cấm
Không ghi mật khẩu/bí mật trong ticket/chat/email/tài liệu thuần văn bản; không dùng tài khoản admin chung nếu chưa có kiểm soát bù trừ được duyệt; không tải dữ liệu Production chưa được phê duyệt; không quét/kiểm thử trái phép; không bỏ qua phê duyệt thay đổi của khách hàng; không lưu dữ liệu khách hàng sau thời hạn lưu giữ/kết thúc đã được ủy quyền.
