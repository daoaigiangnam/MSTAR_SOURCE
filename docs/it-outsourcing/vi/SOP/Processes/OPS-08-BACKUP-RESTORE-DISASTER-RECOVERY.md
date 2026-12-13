# OPS-08 — Sao lưu, Khôi phục và Khôi phục Thảm họa (DR)

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-OPS-08-SOP-001 |
| Phiên bản | 1.1.0 |
| Trạng thái | DỰ THẢO — CHƯA CÓ HIỆU LỰC |
| Chủ sở hữu tài liệu | Backup/DR Owner | **Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md) |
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

## 1. Mục đích, phạm vi và điều kiện kích hoạt
Bảo vệ khả năng khôi phục workload/dữ liệu trong hợp đồng và chứng minh khôi phục theo mục tiêu khách hàng phê duyệt. Kích hoạt: onboarding, job backup thất bại, yêu cầu restore, thay đổi workload trọng yếu, tuyên bố thảm họa hoặc diễn tập định kỳ.

## 2. Vai trò và thẩm quyền
Backup/DR Owner chịu trách nhiệm thiết kế/bằng chứng; backup operator thực hiện; Security quản trị truy cập backup plane và bảo vệ dữ liệu; Service Manager điều phối dịch vụ/SLA; chủ dữ liệu/dịch vụ khách hàng duyệt ưu tiên khôi phục, đích restore và nghiệm thu nghiệp vụ; chỉ thẩm quyền được chỉ định mới được kích hoạt DR.

## 3. Đầu vào
Kiểm kê workload/CI; chủ dữ liệu/phân loại; RPO/RTO; lưu giữ/legal hold; phạm vi/ngoại lệ backup; kiến trúc/phụ thuộc; mã hóa/chủ khóa; runbook khôi phục; ủy quyền restore; lịch kiểm thử; trách nhiệm nhà cung cấp.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Xác định<br/>workload,<br/>RPO/RTO và thời<br/>hạn lưu] --> B[Cấu hình và<br/>giám sát sao<br/>lưu]
 B --> C{Job sao lưu<br/>thành công?}
 C -- Không --> D[Điều tra và<br/>khắc phục]
 D --> B
 C -- Có --> E[Lên lịch kiểm<br/>thử khôi phục<br/>đại diện]
 E --> F[Xác thực toàn<br/>vẹn và ứng dụng]
 F --> G[Ghi nhận<br/>RPO/RTO đạt<br/>được và khoảng<br/>trống]
 G --> H[Diễn tập DR và<br/>cải tiến]
```

## 4. Quy trình
1. Phân loại từng workload/dataset; xác định chủ sở hữu, mức trọng yếu, phụ thuộc, vị trí dữ liệu và phạm vi hợp đồng.
2. Thống nhất RPO, RTO, lưu giữ, tần suất backup, ưu tiên restore, nhất quán ứng dụng, ngoại lệ và ranh giới trách nhiệm với khách hàng.
3. Tài liệu hóa topology backup, vị trí bản sao, mã hóa, bảo vệ immutable/offline khi phù hợp, phân tách truy cập, khôi phục khóa và monitoring.
4. Bảo vệ backup administration plane bằng danh tính riêng, MFA, đặc quyền tối thiểu, thông tin xác thực tách biệt và audit log.
5. Cấu hình lịch job, ngưỡng năng lực, thông báo thất bại, lưu giữ và kiểm soát xóa; kiểm thử định tuyến cảnh báo.
6. Theo dõi kết quả job và dung lượng hằng ngày hoặc theo lịch hợp đồng; điều tra lỗi, lỡ cửa sổ, xóa đáng ngờ và replication lag.
7. Với restore, xác minh thẩm quyền người yêu cầu, dataset, thời điểm, đích, mục đích, phân loại dữ liệu, rủi ro ghi đè và phê duyệt.
8. Ưu tiên restore vào đích cô lập/đã duyệt khi khả thi; ngăn ghi đè Production ngoài ý muốn.
9. Xác thực toàn vẹn, trạng thái malware/Security khi áp dụng, nhất quán ứng dụng, quyền, bản ghi mẫu và chức năng nghiệp vụ cùng chủ dữ liệu.
10. Ghi điểm khôi phục thực tế, yêu cầu/phê duyệt, bắt đầu/kết thúc, thời lượng, cửa sổ mất dữ liệu, RPO/RTO đạt được và kết quả xác thực.
11. Duy trì runbook DR gồm thẩm quyền quyết định, truyền thông, phụ thuộc, truy cập thay thế, liên hệ nhà cung cấp, thứ tự khôi phục và kế hoạch trở lại bình thường.
12. Diễn tập restore/DR theo tần suất rủi ro/hợp đồng; ghi quan sát, khoảng trống, chủ sở hữu và bằng chứng kiểm thử lại.

## 5. Kiểm soát và ngoại lệ
Job backup thành công không chứng minh khả năng khôi phục. Không ghi đè Production nếu thiếu ủy quyền rõ ràng và kế hoạch rollback. Dữ liệu restore giữ nguyên phân loại/quyền truy cập. Backup thất bại ảnh hưởng mục tiêu đã thống nhất phải chuyển cấp thành rủi ro/sự cố. Không tự đặt RPO/RTO khi hợp đồng không quy định; cần khách hàng quyết định.

## 6. Bằng chứng và hồ sơ
Ma trận backup; lịch sử job; ticket thất bại; audit truy cập; yêu cầu/phê duyệt restore; log restore; xác thực toàn vẹn/nghiệp vụ; kết quả RPO/RTO; báo cáo diễn tập DR; hành động khắc phục và chấp nhận rủi ro.

## 7. Chỉ số và rà soát
Tỷ lệ backup thành công theo workload; phạm vi bao phủ; tỷ lệ test restore đạt; RPO/RTO đạt được; tuổi job lỗi; dung lượng dự phòng; ngoại lệ khôi phục chưa xử lý. Báo cáo riêng tỷ lệ backup và restore.

## 8. Cổng kết thúc
Chỉ đóng restore sau khi chủ dữ liệu xác nhận kết quả và bằng chứng được lưu. Chỉ đóng diễn tập DR khi phát hiện có chủ sở hữu/tiêu chí kiểm thử lại. Restore trọng yếu thất bại vẫn là rủi ro mở cho đến khi được xử lý chính thức.

## Biểu mẫu và hồ sơ liên quan
FRM-014 — Báo cáo Sao lưu/Khôi phục; hồ sơ diễn tập DR và xác thực RPO/RTO.
## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-014 — Kiểm thử Sao lưu và Khôi phục
Workload / Chủ sở hữu dữ liệu / Mức trọng yếu:  
Chính sách sao lưu / Lịch / Thời hạn lưu:  
Mã hóa / Offsite / Kiểm soát immutable:  
Ngày job / Kết quả / Chi tiết lỗi:  
Ủy quyền khôi phục / Phạm vi kiểm thử / Đích an toàn:  
Điểm khôi phục / Bắt đầu / Kết thúc / Thời gian thực hiện:  
Toàn vẹn / Nhất quán ứng dụng / Xác thực người dùng:  
RPO / RTO đạt được so với mục tiêu:  
Ngoại lệ / Hành động khắc phục / Người phụ trách:  
Người rà soát / Khách hàng nghiệm thu / Bằng chứng:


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
