# 13. Kho bí mật và quản lý truy cập đặc quyền

## 13.1. Mục tiêu và ranh giới
Quản lý có kiểm soát các tài khoản mà nhân sự IT Outsourcing được khách hàng cấp hoặc ủy quyền sử dụng. M-Tech Care lưu hồ sơ quản trị và tham chiếu bí mật; việc lưu/tiết lộ secret phải thông qua Vault chuyên dụng hoặc thành phần quản lý khóa đã được đánh giá. Không lưu mật khẩu dạng rõ trong bảng nghiệp vụ, Ticket, ghi chú, email hoặc log.

## 13.2. Danh mục tài khoản
Mỗi hồ sơ gồm: khách hàng/Tenant, hệ thống, hostname/URL/IP hoặc tham chiếu tài sản, loại tài khoản, username/identifier, chủ sở hữu, người bảo trợ phía khách hàng, mức đặc quyền, mục đích, nhóm được phép, phương thức MFA, trạng thái, ngày cấp, ngày rà soát, ngày xoay vòng, ngày hết hạn và tham chiếu Vault. Không bắt buộc lưu secret trong M-Tech Care.

Nhóm hệ thống: Windows/Linux Server, Hypervisor, Firewall, Router/Switch/Wi-Fi, NAS/Backup, Domain/Registrar/DNS, Hosting/Control Panel, Website/Database, Microsoft 365, Google Workspace, Cloud, VPN, ứng dụng nghiệp vụ và nhà cung cấp.

## 13.3. Mô hình bảo vệ
- Tích hợp Vault chuyên dụng (ví dụ HashiCorp Vault hoặc giải pháp PAM/Secrets Manager được lựa chọn sau đánh giá); không tự xây mã hóa mật khẩu sơ sài.
- Khóa mã hóa do KMS/HSM hoặc Vault quản lý; tách quyền quản trị ứng dụng và quản trị khóa.
- Mã hóa khi truyền/lưu; xoay vòng khóa; backup Vault; kiểm thử phục hồi.
- MFA và xác thực lại khi xem/copy secret.
- Không gửi secret vào AI, log, analytics, email hoặc notification.
- Tách secret theo Tenant và môi trường; kiểm soát quyền service account.
- Hỗ trợ luân chuyển, thu hồi, hết hạn và phát hiện secret cũ.

## 13.4. Quy trình cấp quyền
Yêu cầu truy cập → nêu mục đích/hệ thống/thời hạn → chủ sở hữu khách hàng hoặc người có thẩm quyền phê duyệt → cấp quyền tối thiểu → ghi nhận người nhận và thời hạn → sử dụng qua cơ chế được kiểm soát → hết hạn/thu hồi → xác nhận và lưu bằng chứng.

## 13.5. Quy trình truy cập khẩn cấp
Chỉ dành cho sự cố được phân loại. Cần lý do, xác thực mạnh, phê duyệt theo chính sách (có thể hậu kiểm khi tình huống khẩn cấp), thời hạn ngắn, cảnh báo người giám sát, ghi log phiên nếu công cụ hỗ trợ, rà soát sau sử dụng và thay secret nếu có nguy cơ lộ.

## 13.6. Quản lý nhân sự IT
Khi nhân viên đổi nhóm/nghỉ việc/đổi khách hàng: vô hiệu hóa phiên và token, thu hồi nhóm Vault, rà soát quyền trực tiếp ở hệ thống khách hàng, chuyển giao quyền sở hữu, xoay vòng secret nếu cần và lưu biên bản. Không giả định thu hồi ở M-Tech Care tự động thu hồi quyền tại hệ thống ngoài nếu chưa có tích hợp xác nhận.

## 13.7. Kiểm toán và báo cáo
Ghi ai yêu cầu, ai duyệt, ai truy cập, secret nào được truy xuất (chỉ ID tham chiếu, không log giá trị), lúc nào, lý do, nguồn truy cập, kết quả và ai thu hồi. Báo cáo quyền chưa rà soát, tài khoản dùng chung, tài khoản không rõ chủ sở hữu, tài khoản đặc quyền, secret quá hạn xoay vòng và nhân sự đã nghỉ nhưng còn quyền.

## 13.8. Các điều cấm
Không lưu secret dạng rõ; không chia sẻ tài khoản cá nhân; không đưa secret vào Ticket/Knowledge Base; không xuất secret hàng loạt; không cho AI đọc secret; không cấp quyền toàn khách hàng theo mặc định; không để liên kết Vault có thể truy cập mà không kiểm tra lại quyền.
