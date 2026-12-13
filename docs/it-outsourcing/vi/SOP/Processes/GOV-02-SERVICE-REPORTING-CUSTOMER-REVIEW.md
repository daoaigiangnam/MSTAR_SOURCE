# GOV-02 — Báo cáo Dịch vụ và Rà soát Khách hàng

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-GOV-02-SOP-001 |
| Phiên bản | 1.1.0 |
| Trạng thái | DỰ THẢO — CHƯA CÓ HIỆU LỰC |
| Chủ sở hữu tài liệu | Service Manager | **Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md) |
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
Cung cấp góc nhìn chính xác, kịp thời và hỗ trợ ra quyết định về hiệu suất, rủi ro và cải tiến dịch vụ. Kích hoạt theo kỳ báo cáo hợp đồng, họp rà soát tháng/quý, rà soát Major Incident hoặc yêu cầu khách hàng trong phạm vi đã thống nhất.

## 2. Vai trò và thẩm quyền
Service Manager chịu trách nhiệm báo cáo/rá soát; Account Manager điều phối nội dung thương mại; chủ tower/quy trình cung cấp dữ liệu và nhận định đã xác thực; Reporting/ITSM Owner cung cấp dữ liệu nguồn; Security kiểm soát nội dung nhạy cảm; Customer Service Owner nhận và ghi nhận quyết định.

## 3. Đầu vào và điều kiện tiên quyết
Đường cơ sở dịch vụ đã ký; từ điển KPI; lịch báo cáo; dữ liệu ITSM/monitoring; hồ sơ Incident/Problem/Change; sổ rủi ro/hành động; ngoại lệ nhân lực/phạm vi hỗ trợ; dữ liệu nhà cung cấp; mức hài lòng; dữ liệu Finance khi hợp đồng bao gồm.

## 4. Nội dung tối thiểu báo cáo tháng
Tóm tắt điều hành; thay đổi phạm vi/sản lượng; sản lượng ticket và tuổi backlog; SLA/KPI kèm mẫu số/trường hợp loại trừ; sự cố lớn/tái diễn và RCA; tỷ lệ thành công thay đổi/thay đổi khẩn cấp; bảo trì; tính sẵn sàng/monitoring/năng lực; backup/restore khi thuộc hợp đồng; ngoại lệ truy cập/an toàn thông tin theo phân loại; rủi ro/nhà cung cấp; phụ thuộc khách hàng; mức hài lòng; dữ liệu tài chính/service credit khi được phép; trạng thái cải tiến; quyết định và hành động.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Scorecard đã xác thực] --> B[Thu thập nhận định theo tower]
 B --> C[Soạn báo cáo và rà soát chất lượng]
 C --> D[Phân phối an toàn]
 D --> E[Họp rà soát dịch vụ với khách hàng]
 E --> F[Ghi nhận quyết định và hành động]
 F --> G[Theo dõi đóng hành động]
```

## 5. Quy trình
1. Xác nhận kỳ báo cáo, múi giờ, thời điểm chốt, người nhận, phân loại và hạn gửi theo hợp đồng.
2. Chốt bản trích xuất nguồn; bảo toàn truy vấn, thời điểm trích xuất, phiên bản chỉ số và tham chiếu nguồn.
3. Đối soát số lượng ticket/tổng với nguồn; kiểm tra trùng, trường thiếu, tạm dừng/loại trừ không hợp lệ và khoảng trống dữ liệu.
4. Yêu cầu chủ tower cung cấp nhận định; tách dữ kiện đo được, phân tích, giả định, dự báo và giới hạn.
5. Tính SLA/KPI theo từ điển được duyệt; hiển thị tử số, mẫu số, mục tiêu, thực tế, xu hướng và trường hợp loại trừ.
6. Giải thích vi phạm/suýt vi phạm bằng tác động khách hàng, nguyên nhân, khả năng kiểm soát, phụ thuộc và hành động; không che giấu tổng tác động.
7. Bao gồm nội dung trọng yếu về sự cố, thay đổi, Security, rủi ro, năng lực, nhà cung cấp và liên tục dịch vụ phù hợp với quyền người nhận.
8. Service Manager rà soát chất lượng và xác nhận dữ liệu; Security/Account rà soát nội dung hạn chế/thương mại khi cần.
9. Chỉ phân phối cho người nhận được ủy quyền qua kho/kênh đã duyệt đúng hạn.
10. Tổ chức họp rà soát: xác nhận hiệu suất, rủi ro, phụ thuộc khách hàng, quyết định, tranh chấp và ưu tiên cải tiến.
11. Ghi biên bản, quyết định, chủ sở hữu, hạn, nghiệm thu và chuyển cấp; cập nhật sổ hành động.
12. Theo dõi hành động kỳ trước và mục quá hạn; chuyển cấp hành động quá hạn lặp lại và tranh chấp chỉ số chưa giải quyết.

## 6. Kiểm soát và ngoại lệ
Không đưa ra tuyên bố hiệu suất thiếu bằng chứng hoặc điều chỉnh chỉ số thủ công khi chưa có phiên bản điều chỉnh. Không tiết lộ dữ liệu khách hàng khác. Dữ liệu nguồn trễ/thiếu phải công khai và điều chỉnh qua quy trình restatement có kiểm soát. Hạn giao hợp đồng ưu tiên hơn giả định lịch nội bộ.

## 7. Bằng chứng và hồ sơ
FRM-015/017; trích xuất thô; phép tính/phiên bản KPI; xác nhận dữ liệu; báo cáo được duyệt; log phân phối; biên bản; sổ hành động; nhật ký tranh chấp.

## 8. Chỉ số và rà soát
Tỷ lệ gửi báo cáo đúng hạn; tỷ lệ sửa/restatement dữ liệu; tỷ lệ tranh chấp KPI; đóng hành động; tỷ lệ tham dự rà soát khách hàng; số quyết định quá hạn. Rà soát tháng và xu hướng quý.

## 9. Cổng kết thúc
Kỳ báo cáo đóng khi báo cáo đã xác thực được phát hành, quyết định họp được ghi nhận, hành động có chủ sở hữu/hạn, tranh chấp được theo dõi và bằng chứng được lưu theo chính sách.

## Biểu mẫu và hồ sơ liên quan
FRM-015 — Báo cáo Dịch vụ Hằng tháng; FRM-017 — Biên bản Rà soát Dịch vụ Khách hàng.
## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-015 — Báo cáo Dịch vụ Hằng tháng
Khách hàng / Dịch vụ / Kỳ báo cáo:  
Tóm tắt điều hành / Thay đổi phạm vi:  
Sản lượng ticket / Backlog / Tuổi tồn:  
Scorecard SLA/KPI / Mẫu số / Trường hợp loại trừ:  
Sự cố lớn và tái diễn / RCA:  
Thay đổi / Thành công / Thất bại:  
Bảo trì / Monitoring / Tính sẵn sàng / Năng lực:  
Ngoại lệ backup/restore và security/access (nếu thuộc phạm vi):  
Hiệu suất nhà cung cấp / Phụ thuộc khách hàng:  
Rủi ro / Cải tiến / Quyết định cần thiết:  
Người lập / Người rà soát / Ngày phát hành:

### FRM-017 — Biên bản Rà soát Dịch vụ
Khách hàng / Ngày / Người tham dự / Kỳ:  
Chương trình / Scorecard đã rà soát:  
Sự cố lớn / Rủi ro / Vấn đề nhà cung cấp:  
Phản hồi khách hàng / Quyết định:  
Mã hành động / Hành động / Người phụ trách / Hạn / Ưu tiên:  
Phụ thuộc khách hàng / Phê duyệt cần thiết:  
Trạng thái hành động kỳ trước:  
Phê duyệt biên bản / Danh sách phân phối:
