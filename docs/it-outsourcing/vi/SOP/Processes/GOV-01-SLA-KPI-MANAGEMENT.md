# GOV-01 — Quản lý SLA và KPI

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-GOV-01-SOP-001 |
| Phiên bản | 1.0.0 |
| Trạng thái | DỰ THẢO — CHƯA CÓ HIỆU LỰC |
| Chủ sở hữu tài liệu | Process Owner theo phân công |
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

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Chốt kỳ báo cáo] --> B[Trích xuất dữ liệu có thẩm quyền]
 B --> C[Xác thực nguồn, đồng hồ và trường hợp loại trừ]
 C --> D[Tính chỉ số và cỡ mẫu]
 D --> E[Rà soát vi phạm và chất lượng dữ liệu]
 E --> F[Phê duyệt scorecard và hành động]
```

## Quy trình
1. Duy trì sổ chỉ số gồm tên, loại (SLA hợp đồng hay KPI/OLA nội bộ), định nghĩa, chủ sở hữu, công thức, tử số, mẫu số, ưu tiên, phạm vi, lịch, múi giờ, sự kiện bắt đầu/kết thúc, tạm dừng, loại trừ, nguồn và phê duyệt mục tiêu.
2. Sao chép mục tiêu/quy tắc đồng hồ hợp đồng từ thỏa thuận đã ký; không suy diễn điều khoản còn thiếu.
3. Cấu hình đồng hồ ITSM và kiểm thử P1-P4, ngoài giờ, tạm dừng, mở lại và phụ thuộc khách hàng.
4. Chốt kỳ báo cáo; trích xuất dữ liệu thô bất biến từ hệ thống có thẩm quyền; lưu truy vấn/phiên bản.
5. Xác thực trùng, dấu thời gian thiếu, ưu tiên sai, tạm dừng không hợp lệ, hồ sơ mở lại, ticket loại trừ và outage nguồn dữ liệu.
6. Tính kết quả theo khách hàng/dịch vụ/ưu tiên; hiển thị cỡ mẫu và ngoại lệ chất lượng dữ liệu.
7. So sánh với mục tiêu; xác định vi phạm, nguy cơ vi phạm, xu hướng và nguyên nhân; phân biệt phụ thuộc nhà cung cấp/khách hàng với nguyên nhân do nhà cung cấp kiểm soát nhưng không che giấu tác động dịch vụ tổng thể.
8. Giao hành động khắc phục có chủ sở hữu/hạn; rà soát với khách hàng; lưu phê duyệt và phiên bản báo cáo.

## Kiểm soát
Phải công khai mẫu số/trường hợp loại trừ; không đổi công thức sau khi chốt kỳ nếu chưa có phiên bản và báo cáo điều chỉnh. KPI: độ đầy đủ dữ liệu, báo cáo đúng hạn, tranh chấp chỉ số, vi phạm SLA và vi phạm lặp lại. Hồ sơ: từ điển KPI, trích xuất thô, workbook/query tính toán, xác nhận dữ liệu và scorecard.

## Phê duyệt
Process Owner [Chờ] | Người rà soát [Chờ] | Người phê duyệt [Chờ] | Ngày hiệu lực [Chờ].  
Điều kiện sử dụng: phê duyệt SOP, cấu hình phạm vi/thẩm quyền/SLA khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự trước khi vận hành.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-016 — Scorecard SLA/KPI
Mã chỉ số / Định nghĩa / Loại SLA hay KPI nội bộ:  
Mục tiêu / Nguồn / Lịch / Mức ưu tiên:  
Tử số / Mẫu số / Mẫu đủ điều kiện:  
Số lượng đạt / không đạt / bị loại trừ:  
Kết quả / Quy tắc làm tròn / Kỳ báo cáo:  
Lý do loại trừ / Vấn đề chất lượng dữ liệu:  
Xu hướng / Phân tích vi phạm / Hành động khắc phục:  
Người lập / Người xác thực độc lập / Người phê duyệt:

### FRM-029 — Chất lượng Dữ liệu KPI và Xác thực SLA
Khách hàng / kỳ báo cáo / mã chỉ số / phiên bản chỉ số:  
Điều khoản hợp đồng / mục tiêu / lịch / múi giờ:  
Hệ thống nguồn / truy vấn / dấu thời gian trích xuất:  
Tổng thể / tử số / mẫu số:  
Hồ sơ tạm dừng / loại trừ / hiệu chỉnh:  
Kiểm tra trùng / null / dấu thời gian không hợp lệ:  
Xác thực mẫu / người rà soát độc lập:  
Kết quả tính lại / sai lệch / giải thích:  
Giới hạn chất lượng dữ liệu / ảnh hưởng báo cáo:  
Xác nhận / phê duyệt / tham chiếu báo cáo điều chỉnh:


FRM-016 — Scorecard SLA/KPI; FRM-029 — Chất lượng Dữ liệu KPI và Xác thực SLA; trích xuất dữ liệu nguồn.

## Cổng kết thúc
Kỳ báo cáo hoàn tất khi định nghĩa chỉ số và điều khoản hợp đồng nguồn được xác nhận, dữ liệu thô được bảo toàn, phép tính/trường hợp loại trừ được xác thực, scorecard được rà soát độc lập khi khả thi, vi phạm/hành động được giao, tranh chấp được ghi nhận và phiên bản báo cáo đã duyệt được lưu.

## Đầu vào và điều kiện tiên quyết
Hợp đồng/SLA đã ký; từ điển chỉ số và phiên bản được duyệt; lịch dịch vụ/múi giờ; dữ liệu nguồn ITSM/monitoring; mức ưu tiên/sự kiện đồng hồ; quy tắc tạm dừng/loại trừ; thời điểm chốt báo cáo; xác nhận Process Owner.

## Chuyển cấp và ngoại lệ
Chuyển cấp nghi ngờ thao túng chỉ số, thiếu/không tin cậy dữ liệu nguồn, tranh chấp quy tắc đồng hồ, loại trừ trái phép, vi phạm SLA lặp lại, trễ báo cáo hoặc nguy cơ service credit tới Service Manager, Data Owner, Account/Finance và quản trị khách hàng. Không chứng nhận chỉ số không thể tái lập; công khai giới hạn và thực hiện điều chỉnh có kiểm soát.
