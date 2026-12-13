# GOV-03 — Quản lý Rủi ro, Tuân thủ và Nhà cung cấp

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-GOV-03-SOP-001 |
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
 A[Phát hiện vấn<br/>đề rủi ro / nhà<br/>cung cấp] --> B[Đăng ký và đánh<br/>giá mức độ phơi<br/>nhiễm]
 B --> C[Xác định phương<br/>án xử lý và chủ<br/>sở hữu]
 C --> D{Chấp nhận rủi<br/>ro còn lại?}
 D -- Có --> E[Chấp nhận có<br/>thời hạn bởi<br/>người đúng thẩm<br/>quyền]
 D -- Không --> F[Giảm thiểu /<br/>Tránh / Chuyển<br/>giao]
 E --> G[Theo dõi ngày<br/>hết hạn và kiểm<br/>soát]
 F --> G
 G --> H[Xác minh và<br/>đóng]
```

## Quy trình
1. Đăng ký rủi ro với nguyên nhân-sự kiện-tác động, dịch vụ/CI ảnh hưởng, khả năng xảy ra, mức tác động, mức rủi ro vốn có, kiểm soát hiện hữu, mức rủi ro còn lại, phương án xử lý, chủ sở hữu, người phê duyệt, hạn, ngày hết hạn và bằng chứng.
2. Nhận diện từ đánh giá, sự cố, thay đổi, kiểm toán, năng lực, truy cập, backup, nhà cung cấp và phản hồi.
3. Chọn phương án tránh/giảm thiểu/chuyển giao/chấp nhận; chấp nhận rủi ro phải đúng thẩm quyền, có ngày hết hạn và kiểm soát bù trừ.
4. Rà soát rủi ro cao trong họp quản trị hằng tuần/tháng.
5. Duy trì sổ nhà cung cấp gồm dịch vụ, hợp đồng, chủ sở hữu, liên hệ hỗ trợ, chuyển cấp, đóng góp SLA, truy cập/phơi nhiễm dữ liệu, gia hạn và phụ thuộc liên tục.
6. Theo dõi sự cố/hiệu suất nhà cung cấp.
7. Theo dõi nghĩa vụ tuân thủ với chủ sở hữu pháp lý/an toàn thông tin đủ chuyên môn.
8. Xác minh hiệu quả xử lý rủi ro.

## Kiểm soát
Người tạo rủi ro không được tự chấp nhận rủi ro trọng yếu do mình tạo ra. Chấp nhận rủi ro phải có thời hạn. SLA nhà cung cấp không làm mất trách nhiệm của nhà cung cấp dịch vụ đối với khách hàng.

## KPI và hồ sơ
Rủi ro cao quá hạn; ngoại lệ hết hạn; SLA nhà cung cấp bị lỡ; phát hiện kiểm soát lặp lại. Hồ sơ: sổ rủi ro, sổ ngoại lệ, sổ nhà cung cấp, sổ nghĩa vụ, biên bản rà soát.

## Phê duyệt
Process Owner [Chờ] | Người rà soát [Chờ] | Người phê duyệt [Chờ] | Ngày hiệu lực [Chờ].  
Điều kiện sử dụng: phê duyệt SOP, cấu hình phạm vi/thẩm quyền/SLA khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự trước vận hành.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-008 — Sổ Rủi ro và Khoảng trống
Mã rủi ro / Khách hàng / Dịch vụ / CI:  
Nguyên nhân:  
Sự kiện chưa chắc chắn:  
Tác động:  
Khả năng xảy ra / Mức rủi ro vốn có:  
Kiểm soát hiện hữu:  
Mức rủi ro còn lại:  
Phương án xử lý: Tránh / Giảm thiểu / Chuyển giao / Chấp nhận  
Kiểm soát bù trừ:  
Người phụ trách / Người phê duyệt / Hạn / Ngày hết hạn:  
Trạng thái / Bằng chứng / Xác minh đóng:

### FRM-024 — Đánh giá Nhà cung cấp và Phụ thuộc Dịch vụ
Nhà cung cấp / dịch vụ / tham chiếu hợp đồng / chủ sở hữu:  
Dịch vụ hỗ trợ / CI / địa điểm / quyền truy cập dữ liệu:  
Giờ hỗ trợ / cam kết phản hồi và khôi phục:  
Liên hệ chuyển cấp / tham chiếu case / tuyến Major Incident:  
Đánh giá an toàn thông tin/quyền riêng tư / bên xử lý phụ / vị trí dữ liệu:  
Phương thức truy cập / danh tính / MFA / logging / ngày hết hạn:  
Tính liên tục / sao lưu / khôi phục thảm họa:  
Phụ thuộc SLA và phương pháp đo lường:  
Hiệu suất / sự cố / rủi ro / phát hiện:  
Gia hạn / chấm dứt / hỗ trợ kết thúc:  
Phê duyệt / rủi ro còn lại / ngày rà soát:

### FRM-030 — Kiểm thử Kiểm soát, Phát hiện và CAPA
Mã kiểm toán/kiểm thử / mã kiểm soát / quy trình / rủi ro:  
Mục tiêu kiểm thử / kỳ / tổng thể / phương pháp lấy mẫu:  
Các bước kiểm thử / kết quả kỳ vọng:  
Tham chiếu bằng chứng / kết quả thực tế: Đạt / Không đạt / Chưa kiểm thử:  
Phát hiện / mức độ / nguyên nhân gốc / tác động:  
Cô lập tức thời / kiểm soát bù trừ:  
Hành động khắc phục / phòng ngừa / chủ sở hữu / hạn:  
Rủi ro còn lại / chấp nhận đúng thẩm quyền / ngày hết hạn:  
Quy trình kiểm thử lại / kết quả / người rà soát:  
Phê duyệt đóng / ngày / bài học kinh nghiệm:

## Điều kiện kích hoạt và đầu vào
Rủi ro dịch vụ mới/thay đổi; phát hiện kiểm toán; vấn đề Security/Privacy; onboarding/gia hạn nhà cung cấp; thay đổi hợp đồng/quy định; kiểm soát quá hạn hoặc tới ngày rà soát rủi ro.

## Cổng kết thúc
Chỉ đóng rủi ro khi có bằng chứng hiệu quả xử lý hoặc chấp nhận rủi ro còn lại có thời hạn và đúng thẩm quyền. Chỉ đóng rà soát nhà cung cấp khi nghĩa vụ, hiệu suất, truy cập, liên tục và phát hiện mở có chủ sở hữu/ngày rà soát tiếp theo.

## Đầu vào và điều kiện tiên quyết
Đường cơ sở dịch vụ/hợp đồng; hồ sơ rủi ro, Incident, Change và kiểm toán; nghĩa vụ pháp lý/Security/Privacy; hợp đồng/liên hệ nhà cung cấp; phơi nhiễm truy cập/dữ liệu; phụ thuộc dịch vụ; phát hiện trước; tiêu chí rủi ro và phân quyền.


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
