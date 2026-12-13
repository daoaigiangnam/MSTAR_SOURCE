# OPS-09 — Quản trị Truy cập, An toàn Thông tin và Endpoint

**Mã tài liệu:** MSTAR-ITOS-OPS-09-SOP-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
**Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI cấp quy trình](../06-PROCESS-RACI-MATRIX.md)

**RACI:** Security Owner A về kiểm soát Security; chủ hệ thống khách hàng A về ủy quyền khách hàng; Technical Lead R; Engineer R; Service Manager C.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Sự kiện nhân sự vào / chuyển / rời hoặc yêu cầu truy cập] --> B[Xác minh danh tính, người bảo trợ và phạm vi]
 B --> C[Phê duyệt thao tác theo đặc quyền tối thiểu]
 C --> D[Cấp / sửa đổi / bảo vệ thiết bị đầu cuối]
 D --> E[Ghi log và tái xác nhận quyền]
 E --> F{Vai trò kết thúc hoặc có dấu hiệu xâm phạm?}
 F -- Có --> G[Thu hồi / Cô lập / Xoay vòng thông tin xác thực]
 F -- Không --> H[Tiếp tục rà soát định kỳ]
 G --> I[Xác minh và đóng]
```

## Quy trình
1. Phân loại sự kiện nhân sự vào/chuyển/rời, yêu cầu truy cập/đặc quyền, tác vụ endpoint, rà soát định kỳ, cảnh báo tuân thủ hoặc thay đổi hợp đồng.
2. Xác minh danh tính, người bảo trợ, quyền sở hữu thiết bị/người dùng và phạm vi.
3. Nhận phê duyệt hệ thống/Security bắt buộc.
4. Sử dụng danh tính riêng, MFA, đặc quyền tối thiểu và quyền có thời hạn.
5. Cấp quyền qua công cụ danh tính được duyệt; đăng ký tài sản và trạng thái tuân thủ.
6. Cấu hình bảo mật endpoint/mã hóa/vá lỗi/MDM theo đường cơ sở đã duyệt.
7. Ghi log phiên đặc quyền; rà soát entitlement và ngoại lệ.
8. Thu hồi khi nhân sự rời, đổi vai trò hoặc thay đổi hợp đồng.
9. Khi nghi ngờ xâm phạm, cô lập theo thẩm quyền xử lý sự cố, bảo toàn bằng chứng và xoay vòng/thu hồi thông tin xác thực.
10. Xác minh hoàn tất.

## Kiểm soát
Không dùng tài khoản cá nhân làm danh tính admin dùng chung; không thao tác đặc quyền không có log; không wipe/vô hiệu hóa thiết bị khách hàng khi chưa có thẩm quyền, trừ containment an toàn thông tin đã được duyệt.

## KPI và hồ sơ
Hoàn thành rà soát truy cập; tài khoản mồ côi; tuân thủ endpoint; ngoại lệ đặc quyền; thời gian thu hồi. Hồ sơ: sổ truy cập, kiểm kê endpoint, phê duyệt, audit log, sự cố Security.

## Vòng kiểm soát vận hành hằng ngày
Đầu ca: rà soát P1/P2 mở, SLA có nguy cơ, ticket tồn lâu, phê duyệt chờ, cảnh báo, thay đổi/bảo trì dự kiến, backup thất bại và phạm vi nhân sự. Trong ca: ghi mọi công việc, chuyển cấp trước vi phạm, cập nhật khách hàng và rà soát chéo thay đổi rủi ro cao. Cuối ca: bàn giao chủ sở hữu, trạng thái, tác động, hành động/thời điểm tiếp theo, phụ thuộc, rủi ro SLA và trạng thái trao đổi. Team Lead rà soát ngoại lệ và ký bàn giao.

## Cổng kết thúc vận hành
Mọi ticket đang hoạt động có chủ sở hữu/hành động tiếp theo; cảnh báo trọng yếu có người phản hồi; thay đổi dự kiến được duyệt; truy cập được kiểm soát; backup lỗi được theo dõi; bàn giao ca được chấp nhận; công việc ảnh hưởng khách hàng có bằng chứng.

## Phê duyệt
Process Owner [Chờ] | Người rà soát [Chờ] | Người phê duyệt [Chờ] | Ngày hiệu lực [Chờ].  
Điều kiện sử dụng: phê duyệt SOP, cấu hình phạm vi/thẩm quyền/SLA khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự trước khi vận hành.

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
Sự kiện nhân sự vào/chuyển/rời; yêu cầu truy cập/đặc quyền; cấp phát/thay đổi endpoint; rà soát truy cập định kỳ; cảnh báo tuân thủ endpoint hoặc thay đổi khách hàng/hợp đồng.

## Cổng kết thúc
Chỉ đóng khi danh tính/thẩm quyền được xác minh, phê duyệt bắt buộc đã ghi nhận, thao tác truy cập/thiết bị được kiểm thử, kiểm kê/metadata truy cập cập nhật, bằng chứng audit lưu trữ và ngoại lệ có chủ sở hữu/ngày hết hạn.

## Đầu vào và điều kiện tiên quyết
Danh tính riêng và trạng thái làm việc/hợp tác; chủ hệ thống khách hàng; yêu cầu/mục đích truy cập; vai trò/đặc quyền tối thiểu; hồ sơ tài sản endpoint; đường cơ sở Security; MFA/PAM; phê duyệt/hết hạn; tuyến Incident/ngoại lệ.
