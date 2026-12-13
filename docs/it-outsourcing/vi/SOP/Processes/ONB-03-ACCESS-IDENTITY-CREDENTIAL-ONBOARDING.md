# ONB-03 — Tiếp nhận Truy cập, Danh tính và Thông tin xác thực

**Mã tài liệu:** MSTAR-ITOS-ONB-03-SOP-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
**Chủ sở hữu:** Theo RACI quy trình và Service Pack khách hàng.  
**Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI cấp quy trình](../06-PROCESS-RACI-MATRIX.md)

**Mục đích/điều kiện kích hoạt:** cấp quyền truy cập có kiểm soát cho nhà cung cấp vào hệ thống khách hàng.

**RACI:** Customer System Owner A về ủy quyền khách hàng; Security Owner A/R về thiết kế kiểm soát; Technical Lead R triển khai; Service Manager C; kỹ sư được chỉ định R xác nhận.

## Đầu vào
Yêu cầu truy cập đã duyệt, người dùng định danh, hệ thống/vai trò, mục đích nghiệp vụ, người bảo trợ, thời hạn, chính sách khách hàng, MFA/PAM/Vault.

## Luồng
Yêu cầu → xác minh người bảo trợ/phạm vi → phê duyệt → cấp quyền → kiểm thử/ghi log → rà soát → thu hồi.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Yêu cầu truy cập] --> B[Xác minh danh tính, người bảo trợ và mục đích]
 B --> C{Đã đủ phê duyệt?}
 C -- Không --> D[Từ chối / Yêu cầu làm rõ]
 C -- Có --> E[Cấp quyền định danh theo nguyên tắc đặc quyền tối thiểu]
 E --> F[Kiểm thử MFA, logging và Vault]
 F --> G[Đăng ký ngày hết hạn và lịch rà soát]
 G --> H[Rà soát định kỳ / Thu hồi]
```

## Quy trình
1. Yêu cầu quyền theo từng người được định danh; cấm tài khoản dùng chung trừ khi không thể tránh, được phê duyệt rõ và có khả năng truy vết từng cá nhân qua PAM.
2. Xác thực danh tính, trạng thái làm việc/phân công, người bảo trợ khách hàng, hệ thống, vai trò, mục đích, đặc quyền và ngày hết hạn.
3. Nhận phê duyệt của chủ hệ thống khách hàng và Security đối với truy cập đặc quyền/nhạy cảm.
4. Cấp danh tính riêng, MFA và đặc quyền tối thiểu; phân tách tenant/môi trường khách hàng.
5. Chỉ lưu bí mật trong Vault/PAM được duyệt; ghi tham chiếu Vault, không ghi giá trị bí mật.
6. Kiểm thử truy cập, logging, ghi phiên khi yêu cầu và giới hạn nguồn/mạng đã duyệt.
7. Ghi ngày cấp, người phê duyệt, chủ sở hữu, ngày hết hạn, ngày rà soát và tuyến thu hồi khẩn cấp.
8. Rà soát truy cập khi đổi vai trò, thay đổi hợp đồng, tái xác nhận định kỳ và nghi ngờ bị xâm phạm.
9. Thu hồi kịp thời khi kết thúc phân công; xác minh việc gỡ quyền trong log hệ thống.

## Kiểm soát và bằng chứng
Không dùng email/điện thoại cá nhân làm kênh khôi phục tổ chức duy nhất cho hạ tầng dùng chung; không lưu bí mật trong source control, ticket, chat hoặc bảng tính. Bằng chứng: FRM-007, phê duyệt, tham chiếu audit Vault, kiểm thử và bằng chứng thu hồi. KPI: rà soát truy cập quá hạn, tài khoản mồ côi, ngoại lệ truy cập đặc quyền.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-007 — Sổ Truy cập (chỉ metadata)
Mã yêu cầu truy cập / Khách hàng:  
Người dùng được định danh / Danh tính tổ chức:  
Hệ thống / Môi trường / Vai trò / Đặc quyền:  
Mục đích / Người bảo trợ / Người phê duyệt khách hàng:  
Yêu cầu MFA / Giới hạn nguồn / PAM:  
Tham chiếu Vault (không ghi giá trị bí mật):  
Người cấp / Ngày cấp:  
Ngày hết hạn / Ngày tái xác nhận:  
Lần rà soát gần nhất / Người rà soát:  
Ngày thu hồi / Phương thức / Bằng chứng:

### FRM-023 — Ma trận Năng lực và Phạm vi Hỗ trợ Nhân sự
Khách hàng / tower dịch vụ / vai trò / cấp L1-L6:  
Nhân sự chính / dự phòng được chỉ định (chỉ lưu tham chiếu danh tính):  
Kỹ năng kỹ thuật bắt buộc / tri thức riêng khách hàng / ngôn ngữ:  
Đào tạo / chứng chỉ / ngày hết hạn:  
Đánh giá năng lực quan sát được / người đánh giá / ngày / kết quả:  
Tác vụ được ủy quyền / hồ sơ truy cập / tham chiếu phê duyệt:  
Ca trực / on-call / phạm vi thay thế khi nghỉ phép:  
Phụ thuộc vào một cá nhân / biện pháp giảm thiểu:  
Khắc phục / chủ sở hữu / hạn / đánh giá lại:

### FRM-027 — Chuyển Dữ liệu và Ngoại lệ An toàn Thông tin
Khách hàng / chủ sở hữu dữ liệu / mã yêu cầu / mục đích:  
Phân loại dữ liệu / nhóm dữ liệu / chủ thể dữ liệu nếu áp dụng:  
Tập dữ liệu / sản lượng / nguồn / đích / người nhận:  
Căn cứ pháp lý/hợp đồng và tham chiếu ủy quyền:  
Phương thức chuyển / mã hóa / kiểm soát truy cập:  
Tối thiểu hóa / che dữ liệu / xác thực toàn vẹn:  
Thời hạn lưu / ngày xóa / kiểm tra legal hold:  
Bên thứ ba/bên xử lý phụ / địa điểm:  
Rủi ro / kiểm soát bù trừ / ngày hết hạn ngoại lệ:  
Phê duyệt Security/Privacy / khách hàng:  
Bằng chứng chuyển / biên nhận / xác nhận xóa:

## Điều kiện kích hoạt và đầu vào
Nhân sự/nhà cung cấp được định danh cần quyền khách hàng, đổi vai trò, đổi đặc quyền, tái xác nhận hoặc thu hồi quyền.

## Cổng kết thúc
Hoàn tất khi danh tính/người bảo trợ được xác minh, phê duyệt khách hàng/hệ thống/Security được ghi nhận, quyền tối thiểu được cấp và kiểm thử, ngày hết hạn/rá soát được lên lịch, metadata Vault được đăng ký mà không lưu bí mật.

## Chuyển cấp và ngoại lệ
Chuyển cấp thiếu/mâu thuẫn phê duyệt, sai danh tính, quyền đặc quyền, phụ thuộc tài khoản dùng chung, lỗi MFA/logging, truy cập khẩn cấp ngoài luồng thường hoặc nghi ngờ lộ bí mật tới Security và chủ hệ thống khách hàng. Từ chối/giữ yêu cầu cho tới khi thẩm quyền rõ; truy cập khẩn cấp theo break-glass.
