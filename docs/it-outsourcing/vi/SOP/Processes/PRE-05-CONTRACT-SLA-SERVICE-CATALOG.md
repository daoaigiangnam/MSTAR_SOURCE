# PRE-05 — Hợp đồng, SLA và Danh mục Dịch vụ

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-PRE-05-SOP-001 |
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
Chuyển giải pháp đã duyệt thành nghĩa vụ có hiệu lực và dịch vụ được cấu hình trong vận hành. Kích hoạt khi được chọn nhà thầu, đàm phán hợp đồng, gia hạn hoặc điều chỉnh trọng yếu.

## RACI
| Hoạt động | Account Manager | Service Manager | Legal/Finance | Security | Người ký khách hàng có thẩm quyền |
|---|---|---|---|---|---|
| Điều phối hợp đồng | A/R | C | R | C | C |
| Xác thực SLA vận hành | C | A/R | C | C | C |
| Rà soát điều khoản quyền riêng tư/an toàn thông tin | C | C | C | A/R | C |
| Ký thỏa thuận | R | I | C | I | A* |
| Cấu hình danh mục dịch vụ | C | A | I | C | C |

## Đầu vào
Đề xuất, phạm vi, giải pháp, giá, sổ rủi ro đã duyệt, điều khoản mua sắm khách hàng, yêu cầu an toàn thông tin/quyền riêng tư, điều khoản nhà cung cấp và ma trận thẩm quyền.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Đề xuất đã<br/>duyệt] --> B[Rà soát Pháp<br/>chế, Security<br/>và Finance]
 B --> C[Định nghĩa đồng<br/>hồ SLA, lịch và<br/>trường hợp loại<br/>trừ]
 C --> D[Xử lý điều<br/>khoản chỉnh sửa<br/>và sai khác]
 D --> E{Đã có chữ ký<br/>đúng thẩm<br/>quyền?}
 E -- Không --> D
 E -- Có --> F[Đăng ký hợp<br/>đồng và nghĩa<br/>vụ]
 F --> G[Cấu hình và<br/>kiểm thử danh<br/>mục dịch vụ /<br/>SLA]
 G --> H[Bàn giao cho<br/>Vận hành]
```

## Quy trình và hướng dẫn công việc
1. Tập hợp phạm vi, mô tả dịch vụ, giả định, ngoại lệ, sản lượng, giờ dịch vụ, giá và nghĩa vụ chuyển đổi/kết thúc.
2. Rà soát pháp nhân, thời hạn, gia hạn, thông báo chấm dứt, trách nhiệm, bồi thường, bảo hiểm, bảo mật, IP, quyền sở hữu dữ liệu, quyền riêng tư, thầu phụ và tranh chấp với người rà soát đủ chuyên môn.
3. Định nghĩa riêng từng chỉ số SLA: phản hồi, cập nhật, khôi phục, giải quyết, tính sẵn sàng, hoàn thành Service Request và báo cáo.
4. Với mỗi SLA xác định mức ưu tiên, bắt đầu/dừng đồng hồ, lịch/múi giờ, điều kiện tạm dừng, ngoại lệ, nguồn đo, tổng thể mẫu và biện pháp khắc phục/credit nếu áp dụng.
5. Xác thực khả năng đáp ứng mục tiêu theo nhân sự, nhà cung cấp, công cụ, trách nhiệm khách hàng và giả định phụ thuộc.
6. Xác định phụ lục an toàn thông tin: truy cập, MFA, truy cập đặc quyền, logging, thông báo sự cố, vị trí/chuyển dữ liệu, lưu giữ/xóa và quyền kiểm toán.
7. Xác định ma trận phê duyệt khách hàng, thẩm quyền thay đổi, cửa sổ bảo trì, liên hệ khẩn cấp và nhịp trao đổi.
8. Xác định mục danh mục dịch vụ, ủy quyền yêu cầu tiêu chuẩn, sản lượng bao gồm, giới hạn, ngoại lệ, công việc tính phí và tuyến thay đổi/dự án.
9. Xử lý nội dung chỉnh sửa và ghi nhận sai khác đã duyệt. Không để đề xuất và hợp đồng mâu thuẫn.
10. Nhận chữ ký đúng thẩm quyền; đăng ký phiên bản hợp đồng, ngày hiệu lực/hết hạn/thông báo, nghĩa vụ và chủ sở hữu.
11. Cấu hình hồ sơ dịch vụ, đồng hồ SLA, hàng đợi, danh mục, báo cáo và nhắc gia hạn; kiểm thử bằng ví dụ.
12. Phổ biến cho đội cung cấp dịch vụ và khách hàng; lưu hợp đồng đã ký trong kho hạn chế truy cập.

## Kiểm soát và bằng chứng
Thỏa thuận và phụ lục đã ký là căn cứ có thẩm quyền. Không thay đổi phạm vi/SLA bằng lời nói. Điều khoản pháp lý/quyền riêng tư cần người đủ chuyên môn rà soát. Bằng chứng: hợp đồng đã ký, lịch SLA, danh mục dịch vụ, ma trận thẩm quyền, phê duyệt và kiểm thử cấu hình.

## SLA/OLA và chuyển cấp
SLA hợp đồng chính là mục tiêu và quy tắc đồng hồ đã ký. Sai khác cấu hình phải được chuyển cấp trước kích hoạt. Đóng khi hợp đồng có hiệu lực, nghĩa vụ đã đăng ký, cấu hình danh mục/SLA được kiểm thử và chủ sở hữu vận hành chấp nhận bàn giao.

## KPI và hồ sơ
Mức độ đầy đủ hợp đồng; lỗi cấu hình SLA; bỏ lỡ ngày gia hạn/thông báo; tranh chấp phạm vi. Hồ sơ: sổ hợp đồng, lịch nghĩa vụ, bảng định nghĩa SLA, danh mục và FRM-004.

## CỔNG KẾT THÚC GIAI ĐOẠN TRƯỚC DỊCH VỤ
Không bàn giao cho Operations cho đến khi có: phạm vi được duyệt; hợp đồng đã ký/có hiệu lực hoặc ủy quyền chuyển đổi rõ ràng; SLA và lịch được xác thực; giải pháp dịch vụ và năng lực; ma trận thẩm quyền/liên hệ khách hàng; nghĩa vụ an toàn thông tin/quyền riêng tư; giả định/rủi ro chuyển đổi; Account/Service Owner được chỉ định. Mọi ngoại lệ cần thẩm quyền được ghi nhận, rủi ro, ngày hết hạn và kiểm soát bù trừ.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu và hồ sơ liên quan
FRM-004 — Ma trận Phạm vi và SLA; FRM-022 — Sổ Nghĩa vụ Hợp đồng; thỏa thuận đã ký.
## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-004 — Ma trận Phạm vi và SLA
Dịch vụ / Đơn vị dịch vụ:  
Hoạt động bao gồm / Hoạt động loại trừ:  
Địa điểm / Người dùng / Tài sản / Giới hạn sản lượng:  
Giờ / Múi giờ / Lịch:  
Định nghĩa mức ưu tiên:  
Mục tiêu phản hồi / cập nhật / khôi phục / giải quyết (sao chép từ hợp đồng đã ký):  
Bắt đầu/dừng đồng hồ / tạm dừng / loại trừ:  
Trách nhiệm khách hàng / nhà cung cấp / bên thứ ba:  
Nguồn chỉ số / Tần suất báo cáo:  
Thay đổi thương mại / Quy trình vượt mức:  
Phê duyệt nội bộ và khách hàng:

### FRM-022 — Sổ Đăng ký Nghĩa vụ Hợp đồng
Mã nghĩa vụ / tham chiếu hợp đồng và điều khoản:  
Nội dung nghĩa vụ / Loại nghĩa vụ: Phạm vi / SLA / An toàn thông tin / Quyền riêng tư / Thương mại / Báo cáo / Kết thúc:  
Chủ sở hữu phía nhà cung cấp / khách hàng / người phê duyệt:  
Điều kiện kích hoạt / Hạn / Tần suất:  
Mã quy trình / SOP / mục danh mục dịch vụ:  
Hệ thống hồ sơ chính thức / Bằng chứng yêu cầu:  
Hệ quả khi không thực hiện / Chuyển cấp:  
Trạng thái / Ngoại lệ / Chấp nhận rủi ro / Ngày hết hạn:  
Lần rà soát gần nhất / Rà soát tiếp theo / Lịch sử thay đổi:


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
