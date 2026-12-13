# OPS-03 — Quản lý Yêu cầu Dịch vụ

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-OPS-03-SOP-001 |
| Phiên bản | 1.1.0 |
| Trạng thái | DỰ THẢO — CHƯA CÓ HIỆU LỰC |
| Chủ sở hữu tài liệu | Service Desk Lead | **Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md) |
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
Thực hiện yêu cầu được định nghĩa trước của người dùng/khách hàng một cách nhất quán, an toàn và trong mục tiêu dịch vụ đã thống nhất. Kích hoạt khi yêu cầu được gửi qua kênh được duyệt hoặc phát sinh từ workflow danh mục đã duyệt. Yêu cầu thực chất là gián đoạn/suy giảm dịch vụ phải phân loại thành Incident; thay đổi Production không tiêu chuẩn theo Change Management.

## 2. Vai trò và thẩm quyền
Service Desk Lead sở hữu quy trình; analyst xác thực và định tuyến; fulfiller thực hiện; quản lý/chủ hệ thống khách hàng duyệt entitlement; Security duyệt yêu cầu truy cập/dữ liệu nhạy cảm; Service Manager xử lý tranh chấp phạm vi và SLA.

## 3. Đầu vào và điều kiện tiên quyết
Danh mục dịch vụ đã duyệt; danh tính và ma trận thẩm quyền người yêu cầu; quy tắc đủ điều kiện; runbook thực hiện tiêu chuẩn; phê duyệt bắt buộc; license/tài sản/năng lực; SLA/OLA; quy tắc xử lý dữ liệu khách hàng.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Yêu cầu theo<br/>danh mục] --> B[Xác minh danh<br/>tính và điều<br/>kiện]
 B --> C[Nhận các phê<br/>duyệt bắt buộc]
 C --> D{Trong phạm vi<br/>và được ủy<br/>quyền?}
 D -- Không --> E[Từ chối /<br/>Chuyển sang<br/>thay đổi hoặc<br/>báo giá]
 D -- Có --> F[Phân công và<br/>thực hiện tác<br/>vụ tiêu chuẩn]
 F --> G[Xác thực và cập<br/>nhật hồ sơ]
 G --> H[Thông báo và<br/>đóng]
```

## 4. Quy trình
1. Tạo hồ sơ yêu cầu với người yêu cầu, người thụ hưởng, khách hàng, mục danh mục, số lượng, nhu cầu nghiệp vụ, ngày cần và CI/dịch vụ liên quan.
2. Xác minh danh tính và entitlement; xác nhận mục yêu cầu được phép với người dùng/địa điểm/vai trò đó.
3. Kiểm tra phạm vi, sản lượng bao gồm, license, tồn kho, năng lực, điều kiện tiên quyết, phụ thuộc và địa điểm giao.
4. Xác định luồng phê duyệt từ danh mục: quản lý, chủ dữ liệu, chủ hệ thống, ngân sách, thẩm quyền khách hàng hoặc Security.
5. Nếu thiếu/bị từ chối phê duyệt, chuyển trạng thái chờ hoặc từ chối kèm lý do; không bắt đầu thực hiện.
6. Nếu ngoài phạm vi, không tiêu chuẩn, tính phí hoặc thay đổi Production, chuyển quy trình thương mại/thay đổi/dự án và thông báo người yêu cầu.
7. Gán một fulfiller chịu trách nhiệm và ngày giao dự kiến; quản lý phụ thuộc và cập nhật khách hàng.
8. Chỉ thực hiện quy trình tiêu chuẩn đã duyệt; ghi serial tài sản, tài khoản, cấu hình, license hoặc tham chiếu giao dịch khi phù hợp.
9. Xác thực chức năng, phạm vi truy cập, đường cơ sở Security và người yêu cầu nghiệm thu; cập nhật CMDB/danh tính/tài sản/license.
10. Thông báo hoàn thành và hướng dẫn hỗ trợ; đóng với bằng chứng và tham chiếu phê duyệt.
11. Với yêu cầu bị từ chối/hủy/trùng, ghi lý do và công việc đã thực hiện nếu có.
12. Rà soát yêu cầu lặp lại để tự động hóa danh mục, cải tiến tri thức hoặc phát hiện xu hướng vấn đề.

## 5. Kiểm soát và ngoại lệ
Không tạo tài khoản, nâng quyền, mua phần mềm, xuất dữ liệu hoặc đổi cấu hình Production khi thiếu phê duyệt. Mục danh mục được phê duyệt trước phải có quy tắc ủy quyền, điều kiện đủ và audit trail. Yêu cầu khẩn không bỏ qua phê duyệt trừ khi có luồng khẩn cấp chính thức.

## 6. Bằng chứng và hồ sơ
Hồ sơ yêu cầu; xác minh danh tính/entitlement; dấu vết phê duyệt; work notes; cập nhật tài sản/truy cập/license; xác nhận người yêu cầu; lý do từ chối/hủy.

## 7. Chỉ số và rà soát
Thời gian thực hiện; tỷ lệ đúng hạn; thực hiện ngay lần đầu; lỗi phê duyệt; backlog/tuổi yêu cầu; yêu cầu mở lại; tỷ lệ tự động hóa danh mục. Rà soát hằng tuần và trong họp dịch vụ tháng.

## 8. Cổng kết thúc
Chỉ đóng khi kết quả thực hiện hoặc từ chối được ghi nhận, phê duyệt/hồ sơ được liên kết, khách hàng/người yêu cầu được thông báo và mọi thay đổi tài sản/truy cập phát sinh đã được ghi nhận.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-010 — Vận hành Hằng ngày và Bàn giao Ca
Ngày / Ca / Trưởng ca bàn giao / nhận:  
Nhân sự và phạm vi hỗ trợ:  
Sự cố P1/P2 / Tác động / Người phụ trách / Cập nhật tiếp theo:  
SLA có nguy cơ / Ticket tồn lâu / Ticket chưa phân công:  
Cảnh báo monitoring / Ngoại lệ backup:  
Thay đổi / Bảo trì / Trạng thái hiện tại:  
Phê duyệt đang chờ / Phụ thuộc nhà cung cấp:  
Trao đổi với khách hàng:  
Hành động tiếp theo / Người phụ trách / Hạn:  
Xác nhận của ca nhận:

## Chuyển cấp và ngoại lệ
Yêu cầu vượt entitlement danh mục, sản lượng, chi phí, rủi ro, SLA hoặc thẩm quyền được ủy quyền phải chuyển Service Manager và người duyệt khách hàng phù hợp. Truy cập nhạy cảm, xuất dữ liệu và thay đổi Production phải theo quy trình phê duyệt riêng; không thực hiện khi phê duyệt còn chờ.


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
