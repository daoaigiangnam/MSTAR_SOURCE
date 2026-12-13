# EXT-02 — Bàn giao Dịch vụ, Tài sản, Dữ liệu và Tri thức

**Mã tài liệu:** MSTAR-ITOS-EXT-02-SOP-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
**Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI cấp quy trình](../06-PROCESS-RACI-MATRIX.md)

## RACI
Exit Manager A; Technical Lead R về bộ hồ sơ kỹ thuật; Configuration Owner R về đối soát tài sản; Security/Privacy R về chuyển giao an toàn; khách hàng/bên nhận A về nghiệm thu; Account Manager C.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Phạm vi chuyển giao đã duyệt] --> B[Chuẩn bị bộ hồ sơ dịch vụ và tài sản đã làm sạch]
 B --> C[Chuyển giao an toàn kèm manifest]
 C --> D[Hướng dẫn và xác thực bởi bên nhận]
 D --> E{Được chấp nhận?}
 E -- Không --> F[Khắc phục lỗi / Ngoại lệ]
 F --> C
 E -- Có --> G[Ký biên bản bàn giao và chuyển quyền sở hữu]
```

## Quy trình
1. Chốt và đóng dấu thời gian kiểm kê chuyển giao; xác định chủ sở hữu nguồn, phân loại và quyền chuyển cho từng mục.
2. Chuẩn bị lịch sử phạm vi/SLA, liên hệ dịch vụ, sơ đồ, xuất CMDB, quyền sở hữu/bảo hành tài sản, cấu hình, runbook, lỗi đã biết, lịch sử bảo trì, ngưỡng monitoring, bằng chứng backup/restore, liên hệ nhà cung cấp và công việc đang mở.
3. Làm sạch tài liệu; loại bỏ bí mật chỉ thuộc nhà cung cấp, dữ liệu khách hàng không liên quan và dữ liệu cá nhân không cần cho chuyển đổi.
4. Chỉ chuyển thông tin xác thực qua Vault-to-Vault được duyệt hoặc quy trình bàn giao bí mật do khách hàng duyệt; không nhúng bí mật vào file.
5. Chuyển dữ liệu qua kênh mã hóa được duyệt; tạo manifest gồm mục, phiên bản, kích thước/hash khi phù hợp, dấu thời gian và người nhận.
6. Hướng dẫn runbook trọng yếu, giải thích phụ thuộc, khôi phục, giới hạn đã biết và rủi ro đang chờ.
7. Bên nhận xác thực toàn vẹn, tính đầy đủ, quyền truy cập và khả năng sử dụng; ghi lỗi cùng chủ sở hữu/hạn.
8. Khắc phục lỗi hoặc nhận ngoại lệ chấp thuận rõ ràng; lấy xác nhận bàn giao có chữ ký.
9. Cập nhật CMDB/hồ sơ dịch vụ với chủ sở hữu mới và ngày chuyển giao.

## Bằng chứng và KPI
FRM-019, manifest chuyển giao, báo cáo hash/toàn vẹn, gói tài liệu đã làm sạch, danh sách tham dự walkthrough, bên nhận nghiệm thu. KPI: tỷ lệ nghiệm thu ngay lần đầu, lỗi chuyển giao, tỷ lệ thiếu tài sản/tài liệu.

## Phê duyệt
Process Owner [Chờ] | Người rà soát [Chờ] | Người phê duyệt [Chờ] | Ngày hiệu lực [Chờ].  
Điều kiện sử dụng: phê duyệt SOP, cấu hình phạm vi/thẩm quyền/SLA khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự trước vận hành.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-019 — Checklist Kết thúc Dịch vụ
Thông báo chấm dứt / Điều khoản hợp đồng / Ngày hiệu lực:  
Exit Manager / Chủ sở hữu bên tiếp nhận:  
Kiểm kê dịch vụ / tài sản / cấu hình / dữ liệu / tri thức:  
Quyền chuyển giao / Phân loại / Phương thức an toàn:  
Ticket / thay đổi / rủi ro / nhà cung cấp còn mở:  
Manifest bàn giao / Bằng chứng toàn vẹn:  
Hướng dẫn runbook / Bên nhận nghiệm thu:  
Kiểm kê truy cập / Thu hồi / Xoay vòng bí mật:  
Thẩm quyền trả / lưu / xóa dữ liệu:  
Đối soát tài sản / license / nhà cung cấp / tài chính:  
Ngoại lệ / Nghĩa vụ còn lại / Người phụ trách:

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


FRM-019 — Checklist Kết thúc Khách hàng; FRM-027 — Chuyển Dữ liệu và Ngoại lệ An toàn Thông tin; nghiệm thu bàn giao của bên nhận.

## Điều kiện kích hoạt và đầu vào
Kế hoạch kết thúc đã duyệt, bên tiếp nhận được chỉ định, mốc cutover đã thống nhất hoặc có yêu cầu chuyển dịch vụ/tài sản/dữ liệu/tri thức/công việc đang mở.

## Cổng kết thúc
Bàn giao hoàn tất khi bên nhận xác nhận đã nhận, toàn vẹn và sử dụng được; lỗi/rủi ro còn lại có chủ sở hữu; CMDB/quyền sở hữu dịch vụ cập nhật; khách hàng nghiệm thu.

## Đầu vào và điều kiện tiên quyết
Kế hoạch kết thúc đã duyệt; chủ sở hữu nguồn/bên nhận; kiểm kê chuyển giao; phân loại/quyền dữ liệu; hạn chế hợp đồng/lưu giữ; đường cơ sở CMDB/tài sản; runbook/tri thức; công việc/rủi ro mở; kênh chuyển giao và tiêu chí nghiệm thu được duyệt.

## Chuyển cấp và ngoại lệ
Chuyển cấp kiểm kê chưa đầy đủ, lỗi toàn vẹn, thiếu chủ sở hữu, chuyển giao bị cấm, đích chưa duyệt, lộ bí mật, bên nhận từ chối hoặc thiếu runbook trọng yếu tới Exit Manager, Security/Privacy và chủ sở hữu khách hàng. Tạm dừng phần chuyển giao bị ảnh hưởng cho tới khi thống nhất phương pháp an toàn/được phép.
