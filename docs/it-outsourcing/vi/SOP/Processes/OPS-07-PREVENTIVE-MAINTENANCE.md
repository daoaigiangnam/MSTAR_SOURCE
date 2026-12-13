# OPS-07 — Bảo trì Phòng ngừa

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-OPS-07-SOP-001 |
| Phiên bản | 1.1.0 |
| Trạng thái | DỰ THẢO — CHƯA CÓ HIỆU LỰC |
| Chủ sở hữu tài liệu | Technical Lead | **Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md) |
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
Giảm sự cố có thể tránh và duy trì tài sản khách hàng được hỗ trợ, an toàn, tin cậy thông qua kiểm tra/bảo trì có kế hoạch. Áp dụng cho CI trong hợp đồng và tác vụ được khách hàng ủy quyền. Kích hoạt bởi lịch bảo trì, khuyến nghị nhà sản xuất, phát hiện rủi ro, mốc vòng đời hoặc yêu cầu dịch vụ đã duyệt.

## 2. Vai trò và thẩm quyền
Technical Lead sở hữu kế hoạch/chất lượng kỹ thuật; kỹ sư được giao thực hiện; Service Manager điều phối tác động/SLA; chủ hệ thống khách hàng duyệt cửa sổ/tác động nghiệp vụ; Change Manager quản trị thay đổi Production; Security rà soát hoạt động nhạy cảm.

## 3. Đầu vào
CMDB/đường cơ sở tài sản; hướng dẫn nhà sản xuất; lịch sử bảo trì; rủi ro; bản đồ phụ thuộc; cửa sổ đã duyệt; runbook; phê duyệt truy cập; kế hoạch backup/rollback; liên hệ/chuyển cấp khách hàng; hồ sơ Change nếu cần.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Đến hạn kế hoạch bảo trì] --> B[Đánh giá rủi ro, cửa sổ và quan hệ phụ thuộc]
 B --> C[Nhận phê duyệt khách hàng / thay đổi]
 C --> D[Kiểm tra trước và sao lưu]
 D --> E[Thực hiện công việc đã duyệt]
 E --> F[Kiểm tra sau và xác thực]
 F --> G[Ghi nhận bằng chứng và công việc tiếp theo]
```

## 4. Quy trình
1. Duy trì lịch bảo trì cuốn chiếu theo CI, mức trọng yếu, hợp đồng, khuyến nghị nhà cung cấp, rủi ro và bảo hành.
2. Tạo work order gồm mục đích, phạm vi, tài sản cụ thể, checklist, thời lượng, chủ sở hữu, phụ thuộc, tác động, điều kiện tiên quyết và tiêu chí thành công.
3. Rà soát vòng đời, hỗ trợ nhà cung cấp, lỗ hổng đã biết, năng lực, phụ thuộc dịch vụ và phát hiện bảo trì trước.
4. Xác định công việc tiêu chuẩn được ủy quyền trước hay cần Change thường/khẩn; nhận khách hàng duyệt cửa sổ/tác động.
5. Xác nhận sẵn sàng backup/restore, phương pháp rollback, linh kiện dự phòng, license, nhà cung cấp và người triển khai/xác thực.
6. Thông báo người dùng/bên liên quan theo thời gian báo trước đã thống nhất; ghi xác nhận với công việc ảnh hưởng cao.
7. Khi bắt đầu, xác minh CI, quyền truy cập, môi trường, cửa sổ và không có Change/Incident xung đột. Dừng nếu điều kiện khác với kế hoạch.
8. Chỉ thực hiện checklist được duyệt; ghi dấu thời gian, lệnh/hành động phù hợp, phiên bản, kết quả và sai lệch.
9. Kiểm tra sau: sức khỏe/chức năng dịch vụ, log, năng lực, kiểm soát Security, monitoring, trạng thái backup và khách hàng xác thực.
10. Nếu thất bại/tác động ngoài dự kiến, dừng, kích hoạt rollback/Incident/Change và thông báo kịp thời.
11. Cập nhật CMDB, đường cơ sở patch/phiên bản, bảo hành, runbook và hạn tiếp theo.
12. Rà soát bảo trì rủi ro cao bị hoãn/quá hạn; yêu cầu chấp nhận rủi ro rõ ràng có ngày hết hạn.

## 5. Kiểm soát và ngoại lệ
Có lịch không đồng nghĩa được phép reboot/patch/thay đổi Production. Không thực hiện nếu chưa xác thực mục tiêu, phê duyệt, cửa sổ và rollback. Bảo trì khẩn cấp theo kiểm soát Emergency Change và rà soát hồi tố. Tài sản không hỗ trợ/EOL phải có hồ sơ rủi ro và kế hoạch xử lý/loại bỏ.

## 6. Bằng chứng và hồ sơ
Lịch bảo trì; work order; phê duyệt Change; thông báo khách hàng; kiểm tra trước; log thực hiện; kiểm tra sau; hồ sơ rollback/Incident; cập nhật CMDB; khách hàng nghiệm thu; chấp nhận rủi ro bảo trì hoãn.

## 7. Chỉ số và rà soát
Hoàn thành đúng kế hoạch; bảo trì trọng yếu quá hạn; sự cố do bảo trì; tỷ lệ rollback; phát hiện lặp lại; tài sản không còn hỗ trợ; độ đầy đủ bằng chứng. Rà soát lịch hằng tuần và xu hướng hằng tháng.

## 8. Cổng kết thúc
Chỉ đóng khi kiểm tra sau đạt, chủ dịch vụ được thông báo, CMDB/runbook cập nhật, sai lệch liên kết Incident/Change/Risk và khách hàng nghiệm thu khi yêu cầu.

## Biểu mẫu và hồ sơ liên quan
FRM-011 — Work Order Bảo trì Phòng ngừa; Change đã duyệt và bằng chứng kiểm tra trước/sau.
## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-011 — Work Order Bảo trì Phòng ngừa
Work order / Khách hàng / CI:  
Tác vụ / Lý do / Tần suất:  
Phạm vi / Ủy quyền:  
Cửa sổ / Tác động dự kiến / Trao đổi:  
Rủi ro / Phụ thuộc / Backup / Rollback:  
Tham chiếu thay đổi / Phê duyệt:  
Kết quả kiểm tra trước:  
Các bước thực hiện / Người thao tác / Dấu thời gian:  
Kiểm tra sau / Monitoring / Xác thực người dùng:  
Kết quả / Sự cố / Theo dõi / Bằng chứng:
