# ONB-04 — Thiết lập Tài liệu, CMDB và Tri thức

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-ONB-04-SOP-001 |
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

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Thu thập tài<br/>liệu nguồn] --> B[Phân loại và<br/>lập chỉ mục]
 B --> C[Tạo liên kết<br/>CMDB và runbook]
 C --> D[Rà soát chéo và<br/>xác thực an<br/>toàn]
 D --> E{Đầy đủ và chính<br/>xác?}
 E -- Không --> F[Giao xử lý<br/>khoảng trống và<br/>cập nhật]
 F --> C
 E -- Có --> G[Khách hàng<br/>nghiệm thu<br/>đường cơ sở]
```

## Quy trình
1. Tạo kho tài liệu riêng cho khách hàng, phân quyền theo vai trò và phân loại.
2. Lập chỉ mục hợp đồng/SLA, phạm vi, liên hệ, ma trận thẩm quyền, kiểm kê, sơ đồ, IP/VLAN/DNS, danh tính, ứng dụng, nhà cung cấp, backup/DR, monitoring, runbook, lỗi đã biết và rủi ro.
3. Gán mã tài liệu, chủ sở hữu, phiên bản, nguồn, phân loại, phê duyệt, ngày hiệu lực và ngày rà soát.
4. Liên kết CI với dịch vụ, phụ thuộc, sự cố, thay đổi và hồ sơ bảo trì.
5. Soạn runbook gồm điều kiện tiên quyết, ủy quyền, bước thực hiện, xác thực, rollback, chuyển cấp và bằng chứng.
6. Rà soát chéo tính chính xác kỹ thuật; kiểm thử thủ tục trọng yếu trong môi trường an toàn hoặc walkthrough.
7. Đánh dấu dữ liệu chưa rõ/chưa xác minh; theo dõi tài liệu thiếu/cũ với chủ sở hữu và hạn.
8. Nhận khách hàng rà soát dữ kiện thuộc sở hữu khách hàng và phân phối nhạy cảm.
9. Công bố đường cơ sở và lịch rà soát.

## Kiểm soát và bằng chứng
Hạn chế sơ đồ mạng/an toàn thông tin; không lưu thông tin xác thực/private key trong tài liệu. Bằng chứng: danh mục tài liệu, mẫu CMDB, hồ sơ rà soát, bài viết tri thức. KPI: độ đầy đủ tài liệu bắt buộc, tỷ lệ tài liệu cũ, tuân thủ rà soát runbook.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-006 — Kiểm kê Hạ tầng
CI ID / Khách hàng / Địa điểm:  
Danh mục / Hostname / Asset tag:  
IP / FQDN / VLAN / Vị trí:  
Nhà sản xuất / Model / Phiên bản:  
Chủ sở hữu / Liên hệ hỗ trợ:  
Dịch vụ nghiệp vụ / Mức độ trọng yếu:  
Vòng đời / Bảo hành / Ngày hết hỗ trợ:  
Phụ thuộc / Thượng nguồn / Hạ nguồn:  
Phạm vi monitoring / backup / security:  
Nguồn / Lần xác minh gần nhất / Người xác minh / Độ tin cậy:

## Điều kiện kích hoạt và đầu vào
Có đầu ra bàn giao/khảo sát khách hàng hoặc xảy ra thay đổi trọng yếu về CI, phụ thuộc, runbook hay chủ sở hữu dịch vụ.

## Cổng kết thúc
Đường cơ sở tài liệu được chấp nhận khi hồ sơ bắt buộc có chủ sở hữu, nguồn, phiên bản, phân loại và ngày rà soát; phụ thuộc dịch vụ/runbook trọng yếu được rà soát chéo; khoảng trống liên kết với hồ sơ rủi ro/hành động.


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
