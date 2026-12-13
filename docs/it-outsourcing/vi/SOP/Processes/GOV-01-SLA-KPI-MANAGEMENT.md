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
 A[Chốt kỳ báo cáo] --> B[Trích xuất dữ<br/>liệu có thẩm<br/>quyền]
 B --> C[Xác thực nguồn,<br/>đồng hồ và<br/>trường hợp loại<br/>trừ]
 C --> D[Tính chỉ số và<br/>cỡ mẫu]
 D --> E[Rà soát vi phạm<br/>và chất lượng<br/>dữ liệu]
 E --> F[Phê duyệt<br/>scorecard và<br/>hành động]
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


## Kiểm soát hồ sơ, sai lệch và cải tiến

### Kiểm soát hồ sơ
Hồ sơ phát sinh từ SOP này phải truy vết được tới khách hàng/dịch vụ, mã quy trình, mã công việc hoặc CI liên quan; ghi nhận ngày giờ và múi giờ, người thực hiện, người phê duyệt, trạng thái và tham chiếu bằng chứng. Lưu hồ sơ tại hệ thống/kho được MSTAR và khách hàng (nếu áp dụng) chỉ định; áp dụng phân quyền, bảo vệ tính toàn vẹn, sao lưu và lịch lưu giữ theo hợp đồng/chính sách được phê duyệt. Không tự đặt thời hạn lưu giữ khi chưa có căn cứ. Bản ghi chứa dữ liệu nhạy cảm phải được tối thiểu hóa và che thông tin không cần thiết.

### Sai lệch và hành động khắc phục
Khi không đáp ứng bước kiểm soát, tiêu chí chấp nhận, thẩm quyền hoặc SLA áp dụng, người phát hiện phải ghi nhận sai lệch, ngăn tác động lan rộng, thông báo Process Owner và chuyển cấp theo mức độ. Hồ sơ sai lệch tối thiểu gồm: mã tham chiếu; yêu cầu không đáp ứng; mô tả và thời điểm; tác động/rủi ro; biện pháp tức thời; nguyên nhân; hành động khắc phục/phòng ngừa; chủ sở hữu; hạn hoàn thành; người chấp thuận ngoại lệ; ngày hết hạn ngoại lệ; bằng chứng xác minh hiệu lực và ngày đóng. Không cho phép ngoại lệ vô thời hạn.

### Năng lực và truyền thông
Nhân sự chỉ được thực hiện nhiệm vụ trong phạm vi năng lực và quyền được giao. Process Owner/Service Manager phải xác định nhóm cần đào tạo, nội dung, hình thức, đánh giá hiểu biết và hồ sơ hoàn tất trước ngày hiệu lực hoặc trước khi giao nhiệm vụ. Thay đổi có ảnh hưởng vai trò, công cụ, thẩm quyền hoặc kiểm soát phải được truyền thông tới các bên liên quan.

### Rà soát và kiểm soát thay đổi
Process Owner rà soát SOP tối thiểu mỗi năm một lần và ngay khi có thay đổi hợp đồng, pháp lý, công nghệ, tổ chức, rủi ro, công cụ, phát hiện kiểm toán hoặc sự cố trọng yếu. Mọi sửa đổi phải có đánh giá tác động, người soạn, người rà soát, người phê duyệt, phiên bản mới, ngày hiệu lực và bằng chứng truyền thông/đào tạo. Bản cũ phải được đánh dấu bị thay thế và ngăn sử dụng nhầm.

## Điều kiện phát hành và áp dụng
SOP này chỉ được chuyển sang trạng thái **Có hiệu lực** sau khi hoàn tất tất cả điều kiện sau: (1) Process Owner được chỉ định bằng tên/chức danh; (2) nội dung nghiệp vụ, RACI và một vai trò A nội bộ cho từng hoạt động được xác nhận; (3) thẩm quyền khách hàng và thông số SLA/OLA được ánh xạ từ nguồn có hiệu lực; (4) biểu mẫu nhúng được đối soát với bản master; (5) các rà soát Security/Privacy/Legal/Finance được thực hiện khi thuộc phạm vi; (6) kho hồ sơ và thời hạn lưu giữ được xác định theo chính sách/hợp đồng; (7) nhân sự liên quan hoàn tất đào tạo; (8) người có thẩm quyền ký phê duyệt và ngày hiệu lực được ghi trong kiểm soát tài liệu. Trước thời điểm đó, SOP chỉ là bản dự thảo để rà soát, không dùng làm căn cứ triển khai Production.
