# OPS-05 — Quản lý Thay đổi và Phát hành

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-OPS-05-SOP-001 |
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

## Phân loại thay đổi
- **Standard:** được ủy quyền trước, lặp lại, có tài liệu.
- **Normal:** được đánh giá rủi ro và phê duyệt.
- **Emergency:** khẩn cấp để khôi phục/bảo vệ; phê duyệt rút gọn và rà soát hồi tố.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Yêu cầu thay<br/>đổi] --> B[Phân loại và<br/>đánh giá rủi ro]
 B --> C[Lập kế hoạch<br/>kiểm thử, sao<br/>lưu và rollback]
 C --> D[Nhận phê duyệt<br/>kỹ thuật và<br/>khách hàng]
 D --> E{Được duyệt và<br/>đúng cửa sổ<br/>thay đổi?}
 E -- Không --> F[Điều chỉnh /<br/>Lên lịch lại]
 F --> C
 E -- Có --> G[Triển khai và<br/>kiểm thử]
 G --> H{Thành công?}
 H -- Không --> I[Rollback / Tạo<br/>sự cố]
 H -- Có --> J[Cập nhật CMDB<br/>và đóng]
 I --> K[Rà soát sau<br/>triển khai]
 J --> K
```

## Quy trình
1. Gửi yêu cầu thay đổi; xác định dịch vụ/CI/ảnh hưởng khách hàng.
2. Đánh giá rủi ro, an toàn thông tin/quyền riêng tư, gián đoạn, phụ thuộc và nhà cung cấp.
3. Đính kèm bước triển khai, kiểm tra trước, kiểm thử/nghiệm thu, backup, điều kiện/bước rollback, cửa sổ, truyền thông và nguồn lực.
4. Nhận phê duyệt kỹ thuật, khách hàng và CAB theo phân quyền.
5. Kiểm tra xung đột/cửa sổ đóng băng; thông báo các bên.
6. Xác minh điều kiện trước khi bắt đầu.
7. Triển khai kèm dấu thời gian và bằng chứng.
8. Kiểm thử kết quả kỹ thuật và nghiệp vụ; rollback khi đạt điều kiện đã thống nhất.
9. Trao đổi kết quả; cập nhật CMDB/runbook.
10. Rà soát thay đổi thất bại/khẩn cấp/rủi ro cao và đóng hồ sơ.

## Kiểm soát
Khi khả thi, người triển khai không tự phê duyệt thay đổi rủi ro cao. Luồng khẩn cấp không phải lối tắt cho công việc thường ngày; thời hạn rà soát hồi tố phải được chính sách quy định.

## KPI và hồ sơ
Tỷ lệ thay đổi thành công; tỷ lệ thay đổi khẩn cấp; sự cố do thay đổi thất bại; thay đổi trái phép. Hồ sơ: yêu cầu thay đổi, phê duyệt, bằng chứng kiểm thử/rollback, rà soát sau triển khai.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-012 — Yêu cầu Thay đổi
Mã thay đổi / Loại: Tiêu chuẩn / Thông thường / Khẩn cấp  
Người yêu cầu / Người triển khai / Người phê duyệt:  
Mục đích / Lý do nghiệp vụ:  
Dịch vụ / CI / Tác động khách hàng:  
Đánh giá rủi ro / an toàn thông tin / quyền riêng tư / phụ thuộc:  
Kế hoạch triển khai / Điều kiện tiên quyết:  
Tiêu chí kiểm thử và nghiệm thu:  
Sao lưu / Các bước rollback / Điều kiện kích hoạt:  
Cửa sổ / Trao đổi / Hỗ trợ nhà cung cấp:  
Phê duyệt khách hàng / CAB:  
Bằng chứng triển khai / Kết quả:  
Rà soát sau triển khai / Cập nhật CMDB:

## Điều kiện kích hoạt và đầu vào
Đề xuất sửa đổi Production, phát hành, thay đổi cấu hình, bảo trì cần kiểm soát thay đổi hoặc hành động khẩn để khôi phục/bảo vệ dịch vụ.

## Cổng kết thúc
Chỉ đóng khi kết quả triển khai/rollback được xác thực, trao đổi khách hàng hoàn tất, CMDB/runbook cập nhật, sự cố liên kết và rà soát sau triển khai/duyệt hồi tố khẩn cấp được ghi nhận.

## Đầu vào và điều kiện tiên quyết
Yêu cầu và lý do nghiệp vụ; dịch vụ/CI bị ảnh hưởng; đánh giá rủi ro/Security/Privacy/phụ thuộc; kế hoạch triển khai/kiểm thử; điều kiện/bước rollback; phê duyệt khách hàng/CAB; cửa sổ bảo trì; truyền thông và khả năng nhà cung cấp.

## Chuyển cấp và ngoại lệ
Chuyển cấp triển khai thất bại, kích hoạt rollback, outage ngoài kế hoạch, tác động Security/Privacy, xung đột freeze, thiếu phê duyệt khách hàng, rủi ro còn lại cao hoặc phụ thuộc nhà cung cấp tới Change Manager, Incident Manager, Security và thẩm quyền khách hàng. Chỉ phân loại Emergency cho hành động khẩn cấp bảo vệ/khôi phục và phải rà soát hồi tố.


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
