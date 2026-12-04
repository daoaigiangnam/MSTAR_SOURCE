# 17. Vai trò và ma trận phân quyền sản phẩm

## 17.1. Nguyên tắc
RBAC kết hợp phạm vi (Tenant, tổ chức, địa điểm, dịch vụ, tài sản, Ticket) và thuộc tính ngữ cảnh (trạng thái, mức độ nhạy cảm, thời gian, phê duyệt). Mọi quyết định truy cập do máy chủ thực hiện; ẩn nút trên giao diện không phải là kiểm soát bảo mật.

## 17.2. Vai trò tham chiếu
- Platform Owner: quản trị nền tảng, không mặc định đọc secret hoặc nội dung khách hàng.
- MSP Administrator: cấu hình khách hàng, người dùng, tích hợp và dịch vụ theo phạm vi.
- Service Manager: điều phối dịch vụ, SLA, báo cáo và chuyển cấp.
- IT Team Lead: quản lý hàng đợi, phân công và kiểm soát chất lượng.
- IT Engineer: xử lý Ticket/tài sản/hạ tầng trong phạm vi được giao.
- Security/Compliance Officer: quản lý rủi ro, kiểm soát, audit và bằng chứng.
- Vault Administrator: quản trị chính sách Vault; không mặc định có quyền phê duyệt truy cập nghiệp vụ.
- Customer Admin: quản lý người dùng và phạm vi Portal của khách hàng.
- Customer Approver: phê duyệt yêu cầu được ủy quyền.
- Customer User: tạo và theo dõi yêu cầu của bản thân.
- Auditor: quyền đọc có giới hạn, có thời hạn, không sửa dữ liệu.
- AI Service Identity: chỉ được truy xuất tài nguyên qua quyền và mục đích đã cấp.

## 17.3. Ma trận quyền mức cao
| Chức năng | MSP Admin | Service Manager | IT Engineer | Compliance | Customer Admin | Customer User |
|---|---|---|---|---|---|---|
| Hồ sơ khách hàng | Cấu hình | Xem phạm vi | Xem cần thiết | Xem theo audit | Xem tổ chức | Hạn chế |
| Hợp đồng/dịch vụ | Quản lý | Quản lý vận hành | Xem entitlement | Xem bằng chứng | Xem phần công bố | Xem dịch vụ |
| Ticket | Toàn phạm vi được cấp | Điều phối | Xử lý được giao | Đọc kiểm toán | Xem đơn vị | Tạo/xem của mình |
| Tài sản | Quản lý | Xem | Cập nhật được giao | Đọc | Xem phần công bố | Theo chính sách |
| Credential Vault | Không mặc định | Yêu cầu/duyệt theo phân quyền | Truy xuất khi được duyệt | Audit metadata | Chủ sở hữu/phê duyệt | Không |
| ISO/Risk/Audit | Cấu hình | Xem liên quan | Cung cấp bằng chứng | Quản lý | Xem phần công bố | Không |
| Người dùng Portal | Quản lý theo Tenant | Hỗ trợ | Không mặc định | Audit | Quản lý tổ chức | Hồ sơ cá nhân |
| Cấu hình hệ thống | Có giới hạn | Không | Không | Không | Không | Không |

Ma trận này chỉ là khung. Phải tạo permission nhỏ theo hành động (read/create/update/assign/approve/export/reveal secret/close) và phạm vi dữ liệu. Tách quyền người yêu cầu, người thực hiện, người duyệt và người kiểm toán khi cần.

## 17.4. Quy tắc xung đột nhiệm vụ
Hỗ trợ SoD (Segregation of Duties): người tạo yêu cầu đặc quyền không tự phê duyệt yêu cầu của mình khi chính sách yêu cầu độc lập; người thực hiện kiểm soát không tự xác nhận kiểm toán kiểm soát đó; người thay đổi workflow sản xuất không tự phê duyệt triển khai nếu rủi ro yêu cầu hai người.

## 17.5. Rà soát quyền
Quyền có ngày cấp, người cấp, lý do, phạm vi, thời hạn, ngày rà soát, kết quả và người xác nhận. Tự tạo chiến dịch rà soát theo lịch/chính sách; quyền không còn cần thiết phải thu hồi và xác minh tại hệ thống đích.
