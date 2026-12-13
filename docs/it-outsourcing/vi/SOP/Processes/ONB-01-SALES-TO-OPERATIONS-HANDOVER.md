# ONB-01 — Bàn giao từ Kinh doanh sang Vận hành

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-ONB-01-SOP-001 |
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

## Mục đích và điều kiện kích hoạt
Chuyển giao đầy đủ, chính xác các cam kết từ Sales sang Delivery sau khi ký hợp đồng hoặc có ủy quyền chuyển đổi được duyệt.

## RACI
Account Manager A/R về tính đầy đủ; Service Manager A về nghiệm thu vận hành; Technical Lead R về rà soát kỹ thuật; Security/Finance/Legal C; Customer Service Owner C/I.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Trao hợp đồng /<br/>Ủy quyền chuyển<br/>đổi] --> B[Tập hợp cam kết<br/>và bằng chứng]
 B --> C[Họp bàn giao]
 C --> D[Rà soát khoảng<br/>trống, rủi ro<br/>và năng lực]
 D --> E{Vận hành chấp<br/>nhận?}
 E -- Không --> F[Khắc phục<br/>khoảng trống và<br/>trình lại]
 F --> C
 E -- Có --> G[Tạo hồ sơ dịch<br/>vụ khách hàng]
```

## Đầu vào
Hợp đồng và phụ lục đã ký, đề xuất đã duyệt, phạm vi/SLA, mô hình giải pháp/năng lực, đánh giá, ranh giới giá, giả định/ngoại lệ, sổ rủi ro, danh sách bên liên quan và nhà cung cấp.

## Luồng quy trình
Trao hợp đồng/ủy quyền → tập hợp hồ sơ → họp bàn giao → rà soát khoảng trống → chấp nhận/từ chối → tạo hồ sơ dịch vụ.

## Quy trình thực hiện
1. Account Manager mở hồ sơ bàn giao và liên kết tài liệu đã ký có thẩm quyền.
2. Chuyển giao mọi lời hứa khách hàng, SLA, phạm vi hỗ trợ, sản lượng, ngoại lệ, giả định, cam kết khắc phục, mốc chuyển đổi, ranh giới tính phí và nghĩa vụ kết thúc.
3. Rà soát phát hiện hiện trạng, rủi ro đã biết, tài sản không còn hỗ trợ, phụ thuộc, hợp đồng nhà cung cấp và hành động khách hàng.
4. Xác nhận Customer Service Owner, người yêu cầu/người phê duyệt được ủy quyền, liên hệ khẩn cấp, chuyển cấp, kênh trao đổi và múi giờ.
5. Xác nhận nhân sự, kỹ năng, phạm vi dự phòng, ca trực, điều phối onsite và chuyển cấp nhà cung cấp.
6. Service Manager kiểm tra SLA có thể đo lường và cung cấp được; Technical Lead kiểm tra giả định kỹ thuật; Security kiểm tra nghĩa vụ truy cập/dữ liệu.
7. Ghi khoảng trống thành điểm chặn, chấp nhận có điều kiện hoặc rủi ro được chấp nhận, kèm người phê duyệt, chủ sở hữu và hạn.
8. Service Manager ký chấp nhận hoặc trả lại hồ sơ kèm mục thiếu rõ ràng; Account Manager xử lý và trình lại.
9. Tạo ID khách hàng/dịch vụ và lên lịch kickoff chuyển đổi.

## Kiểm soát và bằng chứng
Không dựa vào slide bán hàng đơn thuần; hợp đồng đã ký là căn cứ. Bằng chứng: checklist bàn giao, biên bản họp, liên kết hợp đồng, danh sách rủi ro/hành động, hồ sơ chấp nhận. KPI: tính đầy đủ bàn giao, khoảng trống phát hiện sau nghiệm thu, thời gian từ trao hợp đồng tới chấp nhận bàn giao.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-005 — Bàn giao từ Kinh doanh sang Vận hành
Phiên bản hợp đồng / đề xuất:  
Phạm vi / SLA / Danh mục dịch vụ:  
Cam kết / Ngoại lệ / Giả định:  
Mốc chuyển đổi / Sản phẩm bàn giao:  
Liên hệ khách hàng / Thẩm quyền / Chuyển cấp:  
Địa điểm / Hệ thống / Nhà cung cấp / Phụ thuộc:  
Nhân sự / Phạm vi hỗ trợ / Năng lực:  
Rủi ro đã biết / Cam kết khắc phục:  
Câu hỏi còn mở / Người phụ trách / Hạn:  
Ngày họp bàn giao / Người tham dự:  
Quyết định Service Manager: Chấp nhận / Từ chối / Có điều kiện  
Bằng chứng nghiệm thu / Người phê duyệt:

## Điều kiện kích hoạt và đầu vào
Trao hợp đồng/SOW, phạm vi đã ký, ủy quyền chuyển đổi được phê duyệt hoặc thay đổi dịch vụ trọng yếu cần chuyển quyền sở hữu sang Operations.

## Cổng kết thúc
Operations chỉ chấp nhận bàn giao khi cam kết hợp đồng, phạm vi, SLA, giả định, ngoại lệ, liên hệ khách hàng, thẩm quyền, năng lực, rủi ro, mốc chuyển đổi và hành động còn mở đã được ghi nhận và Service Manager tiếp nhận xác nhận.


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
