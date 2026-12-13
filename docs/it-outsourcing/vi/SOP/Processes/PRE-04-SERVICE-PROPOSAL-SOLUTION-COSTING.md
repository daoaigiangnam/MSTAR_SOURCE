# PRE-04 — Đề xuất Dịch vụ, Giải pháp và Tính Chi phí

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-PRE-04-SOP-001 |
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
Tạo dịch vụ có thể cung cấp, có thể hỗ trợ và mô hình thương mại minh bạch sau khi phạm vi/đánh giá đủ trưởng thành.

## RACI
| Hoạt động | Account Manager | Service Manager | Technical Lead | Finance | Security/Legal |
|---|---|---|---|---|---|
| Thiết kế giải pháp | C | A | R | I | C |
| Năng lực và nhân sự | C | A/R | C | C | I |
| Chi phí và biên lợi nhuận | R | C | C | A | I |
| Phê duyệt đề xuất | R | C | C | C | C |
| Gửi khách hàng | A/R | C | I | I | I |

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Phạm vi và đánh<br/>giá đã duyệt] --> B[Thiết kế dịch<br/>vụ và mô hình<br/>hỗ trợ]
 B --> C[Dự báo nhu cầu<br/>và nhân sự]
 C --> D[Tính chi phí<br/>chuyển đổi,<br/>công cụ và vận<br/>hành]
 D --> E[Xác thực biên<br/>lợi nhuận, năng<br/>lực và rủi ro]
 E --> F{Đã được phê<br/>duyệt theo phân<br/>quyền?}
 F -- Không --> B
 F -- Có --> G[Phát hành đề<br/>xuất có kiểm<br/>soát]
```

## Đầu vào
Phạm vi đã duyệt; đánh giá; sản lượng; phạm vi hỗ trợ; báo giá nhà cung cấp; đơn giá nhân sự; yêu cầu nền tảng/license; ước tính chuyển đổi; rủi ro và giả định.

## Quy trình và hướng dẫn công việc
1. Xác nhận đường cơ sở nguồn và điều kiện chưa giải quyết; dừng nếu thiếu giả định trọng yếu về phạm vi/sản lượng.
2. Thiết kế mô hình dịch vụ: Service Desk, L1-L3, onsite/field support, tower hạ tầng/Cloud/ứng dụng, giao tiếp nhà cung cấp và chuyển cấp.
3. Xác định phạm vi hỗ trợ, mô hình ca, ngôn ngữ, địa điểm, điều phối, ngày nghỉ/ngoài giờ và tính liên tục.
4. Mô hình hóa nhu cầu theo loại ticket, độ phức tạp, thời gian xử lý, số việc đồng thời, cao điểm, dự án/thay đổi và công việc không qua ticket.
5. Tính nhân sự, kỹ năng, giám sát, phạm vi chính/dự phòng, nghỉ phép, đào tạo, nghỉ việc và dự phòng năng lực.
6. Xác định công cụ, monitoring, ITSM, hỗ trợ từ xa, Security, Vault/PAM, agent endpoint, license và báo cáo.
7. Ước tính riêng chi phí chuyển đổi, khảo sát, migration, tài liệu, đào tạo và chạy song song một lần so với vận hành định kỳ.
8. Bao gồm phí nhà cung cấp, di chuyển, thuế, phần cứng/phần mềm, lạm phát/điều chỉnh giá, vượt mức, đơn giá thay đổi/dự án và hỗ trợ kết thúc.
9. Xác định giả định, ngoại lệ, phụ thuộc, trách nhiệm khách hàng, service credit/biện pháp khắc phục chỉ khi đã duyệt và quy trình thay đổi thương mại.
10. Xác thực khả thi kỹ thuật, an toàn thông tin, nhân sự, biên lợi nhuận gộp và rủi ro; lập kịch bản độ nhạy cho nhu cầu chưa chắc chắn.
11. Nhận phê duyệt theo phân quyền từ Service Director/Finance/Legal khi cần; phát hành phiên bản đề xuất có kiểm soát.
12. Theo dõi nội dung cần làm rõ/sai khác; cập nhật đường cơ sở chi phí/phạm vi sau thay đổi được duyệt.

## Kiểm soát và bằng chứng
Không cam kết SLA nếu chưa xác thực năng lực và lịch. Không cam kết giá vượt thẩm quyền. Không che giấu chi phí chuyển đổi hoặc phụ thuộc nhà cung cấp. Bằng chứng: thiết kế giải pháp, mô hình năng lực, bảng tính chi phí, rà soát rủi ro, phê duyệt và phiên bản đề xuất.

## KPI và hồ sơ
Dự báo so với công sức thực tế; sai lệch biên lợi nhuận gộp; sai lệch ước tính chuyển đổi; giả định phạm vi thay đổi sau khi trúng thầu. Hồ sơ: bộ giải pháp, kế hoạch nguồn lực, tính chi phí và phê duyệt.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-021 — Phê duyệt Giải pháp Dịch vụ và Tính Chi phí
Cơ hội / khách hàng / tower dịch vụ / phiên bản phạm vi:  
Giả định nhu cầu và sản lượng theo từng khoảng thời gian:  
Giờ hỗ trợ / mô hình ca / ngôn ngữ / yêu cầu onsite:  
Cơ cấu vai trò và kỹ năng / phạm vi nhân sự chính và dự phòng:  
Công sức chuyển đổi / công sức định kỳ / công sức kết thúc:  
Chi phí lao động / làm thêm / tuyển dụng / đào tạo / công cụ / license / nhà cung cấp / di chuyển / overhead:  
Chi phí một lần và chi phí định kỳ:  
Đơn vị giá / số lượng / đơn giá / tiền tệ / sản lượng bao gồm / vượt mức:  
Biên lợi nhuận gộp / độ nhạy / kịch bản:  
Năng lực và tính khả thi kỹ thuật:  
Rủi ro / giả định / ngoại lệ:  
Thẩm quyền phê duyệt / quyết định / điều kiện / ngày hiệu lực:

## Điều kiện kích hoạt và đầu vào
Có phạm vi và đánh giá đã duyệt; khách hàng yêu cầu giải pháp, đề xuất, giá gia hạn hoặc thay đổi phạm vi trọng yếu.

## Cổng kết thúc
Chỉ phát hành đề xuất sau khi tính khả thi kỹ thuật, năng lực, nhân sự, chi phí, biên lợi nhuận, rủi ro và phê duyệt thương mại theo phân quyền đã hoàn tất; mọi giả định, ngoại lệ và ngày hiệu lực phải rõ ràng.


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
