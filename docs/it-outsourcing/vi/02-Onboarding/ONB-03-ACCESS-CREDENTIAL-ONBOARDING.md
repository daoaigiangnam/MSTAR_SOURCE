# ONB-03 — Tiếp nhận Quyền truy cập, Danh tính và Thông tin xác thực

**Chủ sở hữu:** Security Owner / Technical Lead | **Người phê duyệt:** Chủ sở hữu hệ thống khách hàng | **Hồ sơ:** FRM-007

## Quy trình thực hiện
1. Xác định từng hệ thống, mục đích nghiệp vụ, vai trò yêu cầu, nhân sự thao tác được định danh, người bảo trợ phía khách hàng và ngày hết hạn truy cập.
2. Yêu cầu tài khoản riêng có định danh; cấm sử dụng danh tính cá nhân dùng chung cho quản trị thông thường.
3. Bắt buộc MFA và đường truy cập an toàn được duyệt khi công nghệ hỗ trợ.
4. Chỉ lưu bí mật đặc quyền, chứng thư và vật liệu khôi phục trong Vault/PAM được phê duyệt; tuyệt đối không lưu trong repository, nội dung ticket, email hoặc bảng tính.
5. Áp dụng đặc quyền tối thiểu, cấp quyền đúng thời điểm/có thời hạn và phân tách khách hàng/tenant.
6. Xác thực quyền truy cập bằng kiểm thử có kiểm soát và ghi nhận bằng chứng mà không làm lộ giá trị bí mật.
7. Bật logging/ghi phiên khi được hỗ trợ và phù hợp.
8. Ghi nhận người quản lý quyền khẩn cấp/break-glass, phê duyệt và rà soát sau sử dụng.
9. Lên lịch rà soát entitlement và tái xác nhận quyền định kỳ với khách hàng.
10. Cập nhật quyền khi đổi vai trò, thay đổi hợp đồng, nhân sự nghỉ việc và kết thúc dịch vụ.

## Kiểm soát
- Mỗi thông tin xác thực phải có chủ sở hữu, mục đích, hệ thống, đặc quyền, phê duyệt và vòng đời.
- Không commit bất kỳ bí mật nào lên Git.
- Không bao giờ sử dụng thông tin xác thực khách hàng nếu chưa được ủy quyền.
- Tần suất rà soát truy cập phải dựa trên rủi ro và phù hợp hợp đồng/chính sách.
- Nghi ngờ lộ thông tin xác thực phải kích hoạt ứng phó sự cố an toàn thông tin và xoay vòng/thu hồi.

## Đầu ra
Metadata trong sổ truy cập, hồ sơ phê duyệt, tham chiếu Vault (không chứa giá trị bí mật), kiểm thử truy cập và lịch rà soát.
