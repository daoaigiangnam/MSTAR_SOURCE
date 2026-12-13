# GOV-04 — Cải tiến Dịch vụ Liên tục

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-GOV-04-SOP-001 |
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
 A[Cơ hội cải tiến] --> B[Thiết lập đường<br/>cơ sở và định<br/>lượng lợi ích]
 B --> C[Đánh giá chi<br/>phí, rủi ro và<br/>phạm vi]
 C --> D[Nhận bảo trợ và<br/>phê duyệt]
 D --> E[Triển khai qua<br/>thay đổi / dự<br/>án]
 E --> F[Đo lường lợi<br/>ích và tác động<br/>phụ]
 F --> G[Cập nhật SOP và<br/>đóng]
```

## Quy trình
1. Đăng ký cơ hội từ SLA, sự cố, phản hồi, kiểm toán, tự động hóa, vòng đời, rủi ro hoặc năng lực.
2. Xác định vấn đề/cơ hội và đường cơ sở.
3. Định lượng kết quả kỳ vọng, lợi ích, chi phí, công sức, rủi ro và phụ thuộc.
4. Xác định đây là cải tiến vận hành đã bao gồm hay dự án/thay đổi tính phí.
5. Nhận nhà bảo trợ và phê duyệt.
6. Chỉ định người phụ trách, mốc và chỉ số đo lường.
7. Triển khai qua Change/dự án đã duyệt.
8. Đo lợi ích và tác động ngoài ý muốn so với đường cơ sở.
9. Nhận khách hàng nghiệm thu khi liên quan.
10. Cập nhật SOP, tri thức, monitoring, đào tạo và danh mục dịch vụ.
11. Chỉ đóng sau khi bằng chứng/bài học được ghi nhận.

## Kiểm soát
Không âm thầm chuyển dự án tính phí thành BAU hoặc thay đổi phạm vi hợp đồng nếu chưa có điều chỉnh chính thức.

## KPI và hồ sơ
Lợi ích được xác minh; tuổi cải tiến; giảm sự cố lặp lại; đóng hành động. Hồ sơ: FRM-018, business case, Change/dự án, bằng chứng trước/sau và nghiệm thu.

## Vòng quản trị dịch vụ hằng tháng
1. Chốt kỳ và trích xuất dữ liệu thô.
2. Xác thực chất lượng dữ liệu và SLA/KPI.
3. Thu thập đầu vào từ chủ sở hữu kỹ thuật/quy trình.
4. Service Manager rà soát chất lượng.
5. Phân phối báo cáo an toàn.
6. Họp rà soát dịch vụ với khách hàng và ghi quyết định.
7. Giao chủ sở hữu/hạn hành động.
8. Theo dõi hành động kỳ trước và chuyển cấp rủi ro.

## Cổng kết thúc quản trị
Chỉ đóng kỳ báo cáo khi dữ liệu nguồn được bảo toàn, phép tính tái lập được, trường hợp loại trừ được công khai, báo cáo được duyệt, rà soát khách hàng được ghi nhận và hành động có chủ sở hữu/hạn.

## Phê duyệt
Process Owner [Chờ] | Người rà soát [Chờ] | Người phê duyệt [Chờ] | Ngày hiệu lực [Chờ].  
Điều kiện sử dụng: phê duyệt SOP, cấu hình phạm vi/thẩm quyền/SLA khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự trước vận hành.

## Biểu mẫu và hồ sơ liên quan
FRM-018 — Sổ đăng ký Cải tiến Liên tục; bằng chứng xác thực lợi ích và đóng.
## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-018 — Sổ đăng ký Cải tiến Liên tục
Mã cải tiến / Nguồn:  
Vấn đề/cơ hội / Đường cơ sở:  
Kết quả mục tiêu / Lợi ích đo lường được:  
Chi phí / Công sức / Rủi ro / Phụ thuộc:  
BAU hay dự án/thay đổi tính phí:  
Nhà bảo trợ / Người phụ trách / Người phê duyệt:  
Mốc thực hiện / Tham chiếu triển khai:  
Bằng chứng trước/sau / Xác thực lợi ích:  
Khách hàng nghiệm thu / Cập nhật SOP hoặc đào tạo:  
Đóng / Bài học kinh nghiệm:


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
