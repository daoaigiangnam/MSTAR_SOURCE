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
 A[Scorecard đã<br/>xác thực] --> B[Thu thập nhận<br/>định theo tower]
 B --> C[Soạn báo cáo và<br/>rà soát chất<br/>lượng]
 C --> D[Phân phối an<br/>toàn]
 D --> E[Họp rà soát<br/>dịch vụ với<br/>khách hàng]
 E --> F[Ghi nhận quyết<br/>định và hành<br/>động]
 F --> G[Theo dõi đóng<br/>hành động]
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
