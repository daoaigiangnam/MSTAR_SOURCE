# OPS-04 — Quản lý Vấn đề

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-OPS-04-SOP-001 |
| Phiên bản | 1.1.0 |
| Trạng thái | DỰ THẢO — CHƯA CÓ HIỆU LỰC |
| Chủ sở hữu tài liệu | Problem Manager | **Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md) |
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
Giảm tái diễn và ảnh hưởng bằng cách xác định nguyên nhân nền, công bố workaround an toàn và quản lý hành động khắc phục lâu dài. Kích hoạt bởi Major Incident, sự cố tái diễn, xu hướng, nguyên nhân chưa rõ, lỗi nhà cung cấp, mẫu monitoring hoặc rủi ro dịch vụ trọng yếu.

## 2. Vai trò và thẩm quyền
Problem Manager chịu trách nhiệm quy trình; Technical Lead/người điều tra chịu trách nhiệm phân tích; Incident Manager cung cấp bằng chứng sự cố; Change Manager kiểm soát sửa lỗi lâu dài; Service Manager sở hữu tác động khách hàng và theo dõi hành động; Customer Owner được tham vấn về nghiệm thu nghiệp vụ.

## 3. Đầu vào và điều kiện tiên quyết
Hồ sơ sự cố liên kết; dữ liệu event/monitoring; bản đồ dịch vụ/CI; lịch sử thay đổi; log/timeline; lỗi đã biết; case nhà cung cấp; ảnh hưởng nghiệp vụ; trao đổi khách hàng; yêu cầu bảo toàn bằng chứng.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Vấn đề tái diễn<br/>/ nghiêm trọng<br/>/ chưa rõ<br/>nguyên nhân] --> B[Đăng ký và liên<br/>kết sự cố]
 B --> C[Điều tra bằng<br/>chứng và giả<br/>thuyết]
 C --> D[Giải pháp tạm<br/>thời / Lỗi đã<br/>biết]
 D --> E[Phê duyệt thay<br/>đổi khắc phục]
 E --> F[Triển khai và<br/>xác minh hiệu<br/>quả]
 F --> G[Công bố RCA và<br/>đóng]
```

## 4. Quy trình
1. Đăng ký Problem ID và liên kết sự cố, event, change, CI và case nhà cung cấp liên quan.
2. Ưu tiên theo tác động, tái diễn, mức trọng yếu nghiệp vụ, khả năng workaround và rủi ro; chỉ định chủ sở hữu/ngày rà soát.
3. Xác định vấn đề, nhóm bị ảnh hưởng, khoảng thời gian, triệu chứng, tác động và nội dung chưa rõ.
4. Xây dựng timeline bằng chứng từ ticket, monitoring, log, triển khai, thay đổi cấu hình và thông tin nhà cung cấp.
5. Đưa ra giả thuyết và kiểm thử an toàn; xin phê duyệt đối với kiểm thử xâm lấn và bảo toàn bằng chứng liên quan.
6. Phân biệt nguyên nhân đã xác nhận, yếu tố góp phần và giả thuyết chưa xác minh; ghi mức độ tin cậy và bằng chứng.
7. Công bố lỗi đã biết/workaround với phạm vi áp dụng, rủi ro, chủ sở hữu, ngày rà soát và rollback/hết hạn khi phù hợp.
8. Xây dựng phương án khắc phục lâu dài; đánh giá rủi ro, chi phí, Security, phụ thuộc, downtime và tác động khách hàng.
9. Chuyển triển khai qua Change/Release đã duyệt; xác định kiểm thử, tiêu chí thành công, rollback và truyền thông.
10. Xác minh kết quả kỹ thuật và theo dõi tái diễn trong cửa sổ quan sát đã thống nhất.
11. Hoàn thành RCA và hành động khắc phục/phòng ngừa; giao chủ sở hữu, hạn và chỉ số hiệu quả.
12. Chỉ đóng khi rà soát xác nhận hành động hoàn tất hoặc rủi ro còn lại được người có thẩm quyền chấp nhận rõ ràng.

## 5. Kiểm soát và ngoại lệ
Không khẳng định chắc chắn nguyên nhân khi thiếu bằng chứng. Tránh phân tích đổ lỗi cá nhân; tập trung vào điều kiện hệ thống/quy trình. Sự cố an toàn thông tin phải tuân thủ bảo toàn bằng chứng và ứng phó Security. Workaround không được tạo rủi ro Security/toàn vẹn dữ liệu không chấp nhận được. Problem có thể vẫn mở sau khi dịch vụ khôi phục.

## 6. Bằng chứng và hồ sơ
Hồ sơ Problem; danh sách Incident liên kết; timeline; log; hồ sơ giả thuyết/kiểm thử; bài viết lỗi đã biết; RCA; Change được duyệt; sổ hành động; rà soát hiệu quả.

## 7. Chỉ số và rà soát
Tỷ lệ sự cố lặp lại; thời gian có workaround; tuổi Problem; hoàn tất RCA; đóng hành động; tái diễn sau sửa lỗi; mức sử dụng lỗi đã biết. Rà soát Problem lớn hằng tuần và xu hướng hằng tháng.

## 8. Cổng kết thúc
Chỉ đóng khi nguyên nhân/mức độ chưa chắc chắn được ghi nhận, workaround hoặc phương án sửa lỗi lâu dài được xác định, hành động bắt buộc đã xác minh hoặc rủi ro được chấp nhận, tri thức/CMDB đã cập nhật.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-026 — RCA Vấn đề và Hành động Khắc phục
Mã Problem / sự cố liên kết / dịch vụ / CI:  
Mô tả vấn đề / ảnh hưởng kinh doanh / phạm vi:  
Dòng thời gian / bằng chứng nguồn / lịch sử thay đổi:  
Giả thuyết / kiểm thử / kết quả / độ tin cậy:  
Nguyên nhân đã xác nhận / yếu tố góp phần / nội dung chưa rõ:  
Giải pháp tạm thời / lỗi đã biết / rủi ro / ngày hết hạn:  
Phương án khắc phục lâu dài / tham chiếu thay đổi:  
Hành động khắc phục / phòng ngừa / người phụ trách / hạn:  
Chỉ số hiệu quả / cửa sổ quan sát / kiểm thử lại:  
Rà soát / phê duyệt / quyết định đóng:

## Chuyển cấp và ngoại lệ
Chuyển cấp ảnh hưởng khách hàng lớn, nghi ngờ xâm phạm Security, kiểm thử chẩn đoán không an toàn, tranh chấp nguyên nhân, nhà cung cấp không hợp tác, hành động khắc phục rủi ro cao quá hạn hoặc tái diễn tới Service Manager/chuyên gia liên quan. Khắc phục lâu dài phải đi qua Change Management.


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
