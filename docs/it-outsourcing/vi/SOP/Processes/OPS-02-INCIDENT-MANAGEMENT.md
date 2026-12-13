# OPS-02 — Quản lý Sự cố

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-OPS-02-SOP-001 |
| Phiên bản | 1.0.0 |
| Trạng thái | DỰ THẢO — CHƯA CÓ HIỆU LỰC |
| Chủ sở hữu tài liệu | Theo RACI quy trình và Service Pack khách hàng. |
| Process Owner | Chưa xác lập tên/chức danh cụ thể — bắt buộc chỉ định trước ban hành |
| Người soạn | Chờ ghi nhận trong hồ sơ phê duyệt |
| Người rà soát | Chờ chỉ định và ký xác nhận |
| Người phê duyệt | Chờ chỉ định theo thẩm quyền MSTAR |
| Ngày hiệu lực | Chưa có — chỉ xác lập sau phê duyệt |
| Ngày rà soát tiếp theo | Xác định tại thời điểm phê duyệt; rà soát sớm khi có thay đổi trọng yếu |
| Phân loại | Theo chính sách phân loại thông tin MSTAR và hợp đồng khách hàng |
| Phân phối | Nhân sự MSTAR và bên liên quan được cấp quyền theo nhu cầu công việc |
| Bản gốc có kiểm soát | Kho tài liệu MSTAR được chỉ định; bản Git là bản làm việc cho đến khi ban hành |

**Nguyên tắc:** Không sử dụng SOP này như tài liệu có hiệu lực khi trạng thái chưa chuyển sang “Đã phê duyệt/Có hiệu lực”. Không tự điền SLA, thẩm quyền hoặc thời hạn lưu trữ nếu chưa có nguồn được phê duyệt.

## Luồng

```mermaid
flowchart TD
 A[Phát hiện sự cố] --> B[Đánh giá ảnh hưởng và mức ưu tiên]
 B --> C{Sự cố nghiêm trọng / an toàn thông tin?}
 C -- Có --> D[Chỉ huy xử lý sự cố và chuyển cấp]
 C -- Không --> E[Phân công nhóm xử lý]
 D --> F[Cô lập và khôi phục]
 E --> F
 F --> G[Xác thực dịch vụ và thông báo]
 G --> H[Rà soát / Vấn đề / Hành động khắc phục]
```

Phát hiện/ghi nhận → ảnh hưởng/khẩn cấp → ưu tiên → phân công → chẩn đoán/cô lập → khôi phục → xác thực → trao đổi → rà soát.

## Quy trình
1. Ghi nhận sự cố và liên kết dịch vụ/CI bị ảnh hưởng; lưu thời điểm phát hiện và tác động.
2. Đánh giá ảnh hưởng, tính khẩn cấp, người dùng/địa điểm, mức trọng yếu nghiệp vụ, dấu hiệu Security/Privacy/Safety và workaround.
3. Gán mức ưu tiên theo ma trận khách hàng; không suy ra ưu tiên chỉ từ chức vụ người yêu cầu.
4. Với P1/Major Incident, chỉ định Incident Commander, trưởng kỹ thuật, đầu mối truyền thông và thư ký; mở bridge/kênh xử lý.
5. Bảo vệ tính mạng/an toàn, toàn vẹn dữ liệu và an toàn thông tin; kích hoạt ứng phó Security nếu nghi ngờ xâm phạm.
6. Ổn định dịch vụ bằng workaround/cô lập đã duyệt; ghi mọi hành động và quyết định.
7. Chuyển cấp L2/L3, nhà cung cấp, thẩm quyền khách hàng hoặc Ban quản lý khi cần; trao đổi theo nhịp hợp đồng.
8. Khôi phục dịch vụ; xác thực bằng monitoring và chủ sở hữu khách hàng/dịch vụ; phân biệt khôi phục với giải quyết lâu dài.
9. Ghi timeline, tác động, CI, hành động, nhà cung cấp tham gia, độ tin cậy nguyên nhân, workaround và rủi ro còn lại.
10. Liên kết Problem cho sự cố lớn/tái diễn/chưa rõ nguyên nhân; tạo Change khắc phục khi cần.
11. Tổ chức rà soát sau sự cố đối với Major Incident, Security hoặc khôi phục thất bại; theo dõi hành động tới khi đóng.

## Kiểm soát và bằng chứng
Bảo toàn bằng chứng khi nghi ngờ sự cố an toàn thông tin; không chạy kiểm thử phá hủy; chỉ người được ủy quyền mới được tuyên bố kích hoạt DR. KPI: thời gian xác nhận, khôi phục, cập nhật khách hàng, tái diễn Major Incident và đóng hành động sau sự cố. Hồ sơ: timeline, trao đổi, ghi chú bridge, RCA liên kết, khách hàng xác thực.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-013 — Báo cáo Sự cố Nghiêm trọng
Mã sự cố / Mức độ / Incident Commander:  
Dấu thời gian bắt đầu / phát hiện / xác nhận / khôi phục:  
Dịch vụ / Người dùng / Địa điểm / Ảnh hưởng kinh doanh:  
Đánh giá an toàn thông tin / quyền riêng tư / an toàn:  
Dòng thời gian sự kiện và quyết định:  
Các luồng kỹ thuật / Sự tham gia nhà cung cấp:  
Cập nhật khách hàng / Tần suất / Người nhận:  
Cô lập / Giải pháp tạm thời / Khôi phục:  
Khách hàng xác thực:  
Độ tin cậy nguyên nhân / Nội dung chưa rõ:  
Hành động khắc phục / Người phụ trách / Hạn:  
Phê duyệt rà soát sau sự cố:

## Đầu vào và điều kiện tiên quyết
Báo cáo sự cố/sự kiện; bản đồ dịch vụ/CI; ảnh hưởng/khẩn cấp; ma trận ưu tiên; quy tắc đồng hồ SLA; lỗi/runbook đã biết; liên hệ chuyển cấp; bằng chứng monitoring/log; dấu hiệu Security/Privacy; yêu cầu trao đổi khách hàng.

## Cổng kết thúc
Đóng khi khôi phục hoặc phương án xử lý được xác thực, tác động/timeline được ghi nhận, khách hàng được thông báo, rủi ro còn lại có chủ sở hữu, hồ sơ Problem/Change/Security liên kết và rà soát sau sự cố được giao.

## Chuyển cấp và ngoại lệ
Sự cố nghiêm trọng, ảnh hưởng khách hàng lớn, nghi ngờ xâm phạm Security, kiểm thử chẩn đoán không an toàn, tranh chấp nguyên nhân, nhà cung cấp không hợp tác, hành động khắc phục rủi ro cao quá hạn hoặc tái diễn phải chuyển Service Manager/chuyên gia liên quan.
