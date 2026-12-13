# PRE-03 — Đánh giá Hạ tầng CNTT

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-PRE-03-SOP-001 |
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

## Mục đích, phạm vi và điều kiện kích hoạt
Thiết lập đường cơ sở hiện trạng có căn cứ, rủi ro vận hành và công sức chuyển đổi. Kích hoạt trước đề xuất khi được cấp quyền khảo sát hoặc trước onboarding.

## RACI
| Hoạt động | Service Manager | Technical Lead | Engineer | Security Owner | Customer System Owner |
|---|---|---|---|---|---|
| Phê duyệt phạm vi đánh giá | A | R | I | C | A* |
| Thực hiện khảo sát | I | A | R | C | C |
| Đánh giá khoảng trống Security/kiểm soát | C | R | C | A | C |
| Xác thực phát hiện | A | R | C | C | A* |

## Đầu vào và điều kiện tiên quyết
Ủy quyền bằng văn bản; phạm vi/ROE; liên hệ khách hàng; kiến trúc/kiểm kê; cửa sổ bảo trì; phương pháp khảo sát an toàn; hướng dẫn xử lý dữ liệu; NDA/hợp đồng khi áp dụng.

## Quy trình
```mermaid
flowchart TD
 A[Ủy quyền và<br/>phạm vi] --> B[Thu thập tài<br/>liệu hiện có]
 B --> C[Khảo sát và<br/>phỏng vấn được<br/>duyệt]
 C --> D[Xác thực tài<br/>sản và phụ<br/>thuộc]
 D --> E[Đánh giá vòng<br/>đời, năng lực,<br/>khả năng phục<br/>hồi và an toàn<br/>thông tin]
 E --> F[Đánh giá phát<br/>hiện và khắc<br/>phục]
 F --> G[Khách hàng xác<br/>minh dữ kiện]
 G --> H[Phát hành đường<br/>cơ sở và sổ rủi<br/>ro]
```

## Hướng dẫn công việc
1. Xác nhận ủy quyền bằng văn bản, hệ thống được phép, IP nguồn/công cụ, phương pháp, cửa sổ, kiểm thử bị cấm, xử lý dữ liệu và liên hệ dừng khẩn cấp.
2. Thu thập sơ đồ mạng, danh sách tài sản, hợp đồng, bảo hành, subscription Cloud, báo cáo backup, monitoring và log vấn đề đã biết.
3. Kiểm kê WAN/ISP, router/firewall, switch, Wi-Fi, VLAN/IP, DNS/DHCP, server, ảo hóa, lưu trữ, endpoint, MDM, Cloud/SaaS, danh tính, ứng dụng, cơ sở dữ liệu và công cụ Security.
4. Ghi CI ID, hostname, IP/FQDN, cơ sở, chủ sở hữu, model/phiên bản, vòng đời, bảo hành/hỗ trợ, mức trọng yếu, dịch vụ nghiệp vụ và nguồn/ngày/độ tin cậy.
5. Lập bản đồ phụ thuộc: người dùng → endpoint → mạng → danh tính → ứng dụng → database/compute/storage → nhà cung cấp/nhà thầu.
6. Rà soát năng lực, EOL/EOS, tình trạng vá lỗi, backup cấu hình, dự phòng, điểm lỗi đơn, truy cập đặc quyền, logging, bảo vệ endpoint và monitoring.
7. Rà soát phạm vi backup, thời hạn lưu, thiết kế offsite/immutable khi áp dụng, bằng chứng kiểm thử khôi phục, RPO/RTO và phụ thuộc DR.
8. Phân loại phát hiện theo tác động, khả năng xảy ra, mức phơi nhiễm, độ tin cậy bằng chứng và mức khẩn cấp khắc phục; tách dữ kiện khỏi giả định.
9. Ước tính công sức chuyển đổi, thành phần không còn hỗ trợ, phụ thuộc nhà cung cấp và khắc phục bắt buộc trước nghiệm thu.
10. Rà soát độ chính xác dữ kiện và giới hạn với chủ hệ thống khách hàng; ghi nhận bất đồng, không âm thầm thay đổi bằng chứng.
11. Phát hành báo cáo đường cơ sở, sơ đồ, kiểm kê, sổ rủi ro/khoảng trống và hành động khuyến nghị.

## Kiểm soát và bằng chứng
Không quét, kiểm thử xâm nhập, xác thực khai thác, kiểm thử mật khẩu, thay đổi cấu hình hoặc khảo sát gây gián đoạn nếu chưa có ủy quyền rõ ràng. Ưu tiên phương pháp chỉ đọc. Không xuất bí mật hoặc dữ liệu cá nhân không cần thiết. Bằng chứng: FRM-003/006, ủy quyền, nhật ký khảo sát, kết quả đã làm sạch, sơ đồ, sổ rủi ro và hồ sơ rà soát khách hàng.

## SLA/OLA, chuyển cấp và đóng
Lịch đánh giá theo từng hợp đồng. Dừng và chuyển cấp nếu phạm vi/ủy quyền chưa rõ, ổn định dịch vụ bị đe dọa hoặc phát hiện dữ liệu nhạy cảm. Đóng khi phát hiện được rà soát và giới hạn được xác nhận.

## KPI và hồ sơ
Tỷ lệ xác minh tài sản; tỷ lệ bao phủ phụ thuộc trọng yếu; phát hiện rủi ro cao có chủ sở hữu; công việc đánh giá phải làm lại do đường cơ sở sai. Hồ sơ: kiểm kê, topology, báo cáo đánh giá, sổ rủi ro.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-003 — Đánh giá Hạ tầng
Tham chiếu ủy quyền / Phạm vi / Phương pháp được phép:  
Ngày đánh giá / Người đánh giá / Liên hệ khách hàng:  
Tài sản/dịch vụ / CI:  
Hiện trạng / Nguồn / Độ tin cậy:  
Phát hiện / Bằng chứng:  
Tác động / Khả năng xảy ra / Mức rủi ro:  
Ảnh hưởng an toàn thông tin / vòng đời / năng lực / khả năng phục hồi:  
Khuyến nghị / Khắc phục bắt buộc:  
Người phụ trách / Hạn / Người duyệt rủi ro còn lại:  
Giới hạn / Xác nhận của khách hàng:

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

## Cổng kết thúc
Đóng khi phát hiện được khách hàng xác minh, bằng chứng/giới hạn được ghi nhận, rủi ro trọng yếu có chủ sở hữu/phương án xử lý và báo cáo đường cơ sở được bàn giao, xác nhận.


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
