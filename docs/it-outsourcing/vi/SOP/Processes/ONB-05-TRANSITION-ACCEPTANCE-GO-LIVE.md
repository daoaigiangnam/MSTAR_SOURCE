# ONB-05 — Nghiệm thu Chuyển đổi và Go-live

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-ONB-05-SOP-001 |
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

## Đầu vào
Phạm vi/hợp đồng đã ký, bàn giao, CMDB, sổ truy cập, runbook, sổ rủi ro, cấu hình SLA, monitoring, kế hoạch nhân sự và liên hệ nhà cung cấp.

## Luồng
```mermaid
flowchart TD
 A[Kế hoạch chuyển<br/>đổi] --> B[Thu thập bằng<br/>chứng sẵn sàng]
 B --> C[Kiểm thử vận<br/>hành và an toàn<br/>thông tin]
 C --> D{Còn điểm chặn<br/>trọng yếu?}
 D -- Có --> E[Khắc phục /<br/>Hoãn Go-live]
 E --> B
 D -- Không --> F[Phê duyệt sẵn<br/>sàng nội bộ]
 F --> G[Khách hàng<br/>nghiệm thu]
 G --> H{Cả hai bên đã<br/>duyệt?}
 H -- Không --> E
 H -- Có --> I[Kích hoạt dịch<br/>vụ và hypercare]
 I --> J[Rà soát kết<br/>thúc hypercare]
```

## Quy trình
1. Xây dựng kế hoạch chuyển đổi với mốc, người phụ trách, phụ thuộc, truyền thông và phương án rollback/hoãn.
2. Xác minh hợp đồng/phạm vi/SLA có hiệu lực hoặc có ủy quyền rõ; giờ dịch vụ/lịch và ma trận thẩm quyền đã công bố.
3. Kiểm thử tiếp nhận ticket, định tuyến, mức ưu tiên, đồng hồ SLA, chuyển cấp, thông báo khách hàng và trích xuất báo cáo.
4. Xác minh CI/phụ thuộc trọng yếu; kiểm tra truy cập an toàn, MFA, Vault, log và tuyến thu hồi.
5. Kiểm thử gửi cảnh báo monitoring và chủ sở hữu; xác minh trách nhiệm backup, trạng thái job gần nhất và bằng chứng khôi phục nếu hợp đồng quy định.
6. Xác nhận runbook, chuyển cấp nhà cung cấp, nhân sự chính/dự phòng, bàn giao ca và kênh liên hệ khách hàng.
7. Rà soát sổ rủi ro/khoảng trống. Khoảng trống trọng yếu về Security, Privacy, an toàn, truy cập, khôi phục hoặc phạm vi hỗ trợ chặn Go-live trừ khi có ngoại lệ được ủy quyền kèm kiểm soát bù trừ.
8. Nhận ký duyệt nội bộ và nghiệm thu rõ ràng từ người khách hàng được ủy quyền.
9. Công bố ngày kích hoạt, kênh hỗ trợ, chuyển cấp và lịch hypercare.
10. Chạy hypercare; rà soát chất lượng ticket, nhiễu cảnh báo, vấn đề truy cập, rủi ro chưa giải quyết và nhân sự. Chỉ kết thúc hypercare khi có nghiệm thu được ghi nhận.

## Kiểm soát và bằng chứng
Bằng chứng: FRM-005/009, hồ sơ kiểm thử, phê duyệt, ngoại lệ rủi ro, thông báo kích hoạt và báo cáo hypercare. KPI: tỷ lệ đạt sẵn sàng, lỗi trọng yếu sau Go-live, tuổi hành động chuyển đổi.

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

### FRM-009 — Sẵn sàng Go-live
Hạng mục sẵn sàng / Yêu cầu:  
Tham chiếu bằng chứng:  
Người phụ trách / Người rà soát:  
Trạng thái: Đạt / Không đạt / Có điều kiện / Không áp dụng  
Điểm chặn? / Rủi ro / Tác động:  
Khắc phục / Người phụ trách / Hạn:  
Người duyệt ngoại lệ / Ngày hết hạn / Kiểm soát bù trừ:  
Quyết định sẵn sàng nội bộ:  
Khách hàng nghiệm thu / Người ký được ủy quyền:  
Ngày kích hoạt / Quyết định kết thúc hypercare:

## Cổng kết thúc onboarding
Không chuyển quyền sở hữu sang vận hành ổn định nếu chưa có: bàn giao được chấp nhận; ủy quyền khách hàng; đường cơ sở CI/phụ thuộc tối thiểu; truy cập an toàn hoạt động; kiểm thử Service Desk/SLA/monitoring; runbook và tuyến nhà cung cấp; nhân sự bao phủ; chấp nhận rủi ro; phê duyệt Go-live nội bộ và khách hàng.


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
