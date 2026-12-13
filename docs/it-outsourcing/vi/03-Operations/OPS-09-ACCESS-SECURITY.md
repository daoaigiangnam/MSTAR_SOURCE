# OPS-09 — Quản trị Truy cập, An toàn Thông tin và Endpoint

**Chủ sở hữu:** Security Owner / Technical Lead

## Quy trình thực hiện
1. Tiếp nhận yêu cầu nhân sự vào/chuyển/rời hoặc thay đổi truy cập đã được ủy quyền.
2. Xác minh danh tính, thẩm quyền người yêu cầu, người bảo trợ khách hàng, mục đích nghiệp vụ và phạm vi dữ liệu/hệ thống.
3. Áp dụng đặc quyền tối thiểu, mẫu vai trò, phân tách khách hàng và giới hạn thời gian.
4. Nhận phê duyệt của chủ hệ thống/Security đối với truy cập đặc quyền, nhạy cảm hoặc chéo tenant.
5. Cấp danh tính riêng, MFA và truy cập từ xa được duyệt; lưu bí mật trong Vault/PAM.
6. Xác thực chức năng và logging; ghi metadata entitlement, không ghi giá trị bí mật.
7. Rà soát truy cập đặc quyền và tài khoản không hoạt động theo chu kỳ dựa trên rủi ro đã xác định.
8. Gỡ/điều chỉnh quyền kịp thời khi vai trò, phân công hoặc hợp đồng thay đổi.
9. Khi nghi ngờ bị xâm phạm, kích hoạt quy trình sự cố an toàn thông tin, bảo toàn bằng chứng và xoay vòng/thu hồi thông tin xác thực.
10. Báo cáo ngoại lệ và kết quả rà soát truy cập cho quản trị dịch vụ.

## Vận hành Endpoint và an toàn thông tin
Duy trì kiểm kê được duyệt, đường cơ sở cấu hình, trạng thái bản vá/lỗ hổng, bảo vệ endpoint, mã hóa, tuân thủ chính sách và theo dõi ngoại lệ trong phạm vi dịch vụ. Kiểm thử an toàn thông tin phải được ủy quyền rõ ràng.

## Kiểm soát
- Không chia sẻ thông tin xác thực hoặc dùng email/điện thoại cá nhân làm đầu mối khôi phục duy nhất cho hạ tầng trọng yếu.
- Không lưu bí mật trong ticket, tài liệu, shell history hoặc Git.
- Hành động quản trị phải xác định được người thực hiện và có log.
- Dữ liệu tenant khách hàng phải được phân tách.
- Sự đồng ý của khách hàng và điều khoản xử lý dữ liệu chi phối hỗ trợ từ xa và thu thập bằng chứng.

## KPI
Thời gian xử lý yêu cầu truy cập; tỷ lệ hoàn thành rà soát truy cập; thời gian thu hồi quyền nhân sự nghỉ việc; ngoại lệ truy cập đặc quyền và tuổi hành động an toàn thông tin.
