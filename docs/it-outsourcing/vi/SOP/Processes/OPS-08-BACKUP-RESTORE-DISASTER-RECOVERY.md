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
 A[Xác định workload, RPO/RTO và thời hạn lưu] --> B[Cấu hình và giám sát sao lưu]
 B --> C{Job sao lưu thành công?}
 C -- Không --> D[Điều tra và khắc phục]
 D --> B
 C -- Có --> E[Lên lịch kiểm thử khôi phục đại diện]
 E --> F[Xác thực toàn vẹn và ứng dụng]
 F --> G[Ghi nhận RPO/RTO đạt được và khoảng trống]
 G --> H[Diễn tập DR và cải tiến]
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
