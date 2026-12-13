# Tiêu chuẩn Quản trị SOP — MSTAR IT Outsourcing

**Mã tài liệu:** MSTAR-ITOS-SOP-STD-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
**Chủ sở hữu:** Quản lý Dịch vụ CNTT | **Người phê duyệt:** Service Director

## 1. Cấu trúc SOP bắt buộc
Mỗi SOP quy trình phải bao gồm: kiểm soát tài liệu; mục đích; phạm vi; định nghĩa; điều kiện kích hoạt/đầu vào; vai trò và RACI; đầu vào và nguồn có thẩm quyền; workflow; hướng dẫn công việc được đánh số; cổng quyết định và kiểm soát; SLA/OLA và chuyển cấp; đầu ra và bằng chứng; ngoại lệ; KPI; hồ sơ liên quan; đào tạo và rà soát.

## 2. RACI và thẩm quyền
Mỗi hoạt động có đúng một vai trò Accountable (A). Phê duyệt của khách hàng thuộc vai trò phía khách hàng được nêu trong Ma trận Thẩm quyền khách hàng. Phê duyệt nội bộ không thay thế ủy quyền khách hàng. Khi khả thi, tách người yêu cầu, người phê duyệt và người triển khai đối với thay đổi đặc quyền/rủi ro cao. Nếu không thể tách, phải yêu cầu rà soát độc lập sau thực hiện và ghi nhận kiểm soát bù trừ.

## 3. Vòng đời hồ sơ công việc tiêu chuẩn
**Yêu cầu → Xác thực → Ủy quyền → Phân công → Thực hiện → Xác minh → Trao đổi → Đóng → Rà soát.**

Không thực hiện hành động Production nếu chưa có hồ sơ công việc truy vết được và ủy quyền bắt buộc, ngoại trừ hành động khẩn cấp cần thiết để bảo vệ tính mạng, an toàn, dữ liệu hoặc dịch vụ; công việc khẩn cấp phải được ghi nhận và rà soát hồi tố theo quy trình khẩn cấp đã duyệt.

## 4. Yêu cầu kiểm soát tiêu chuẩn
- Xác minh khách hàng, danh tính người yêu cầu, thẩm quyền, phạm vi dịch vụ và CI bị ảnh hưởng.
- Áp dụng đặc quyền tối thiểu, MFA, phân tách khách hàng và Vault/PAM được duyệt.
- Tuyệt đối không lưu mật khẩu, token, private key hoặc mã khôi phục trong Git, bình luận ticket, chat, bảng tính hoặc SOP.
- Ghi nhận dấu thời gian, danh tính người thao tác, phê duyệt, hành động, kết quả, xác thực và trao đổi với khách hàng.
- Sử dụng cửa sổ bảo trì và kiểm soát thay đổi được duyệt đối với công việc ảnh hưởng Production.
- Bảo vệ dữ liệu cá nhân/khách hàng; chỉ thu thập bằng chứng tối thiểu cần thiết và che bí mật.
- Chuyển cấp ngay sự kiện nghi ngờ liên quan an toàn thông tin/quyền riêng tư qua kênh được chỉ định.
- Lưu bằng chứng trong hệ thống có thẩm quyền, có kiểm soát truy cập và lưu giữ.

## 5. Quy tắc cấu hình SLA/OLA
Với mỗi chỉ số, xác định sự kiện bắt đầu/kết thúc, lịch dịch vụ, múi giờ, mức ưu tiên, mục tiêu, điều kiện tạm dừng, trường hợp loại trừ, nguồn dữ liệu, chủ sở hữu và phương pháp báo cáo. Mục tiêu hợp đồng phải sao chép từ thỏa thuận đã ký và lịch SLA riêng của khách hàng. Mục tiêu nội bộ phải được gắn nhãn OLA/nội bộ và Ban quản lý phê duyệt. Không suy diễn hoặc tự đặt SLA khách hàng.

## 6. Tiêu chí chấp nhận bằng chứng
Chỉ chấp nhận bằng chứng khi xác định được nguồn/người thực hiện, có dấu thời gian, liên kết khách hàng/dịch vụ/mã công việc, đủ chứng minh ủy quyền và kết quả, được lưu tại vị trí được duyệt và đã làm sạch dữ liệu nhạy cảm. Ticket đánh dấu “done” nhưng không có bằng chứng kiểm thử/kết quả không đáp ứng kiểm soát đóng.

## 7. Xử lý ngoại lệ
Ghi nhận mã ngoại lệ, khách hàng, quy trình, yêu cầu bị bỏ qua, lý do, rủi ro/tác động, kiểm soát bù trừ, người phê duyệt, chủ sở hữu, ngày mở, ngày hết hạn, ngày khắc phục và bằng chứng đóng. Rủi ro trọng yếu về an toàn thông tin, quyền riêng tư, an toàn hoặc tính liên tục phải chuyển cấp tới Ban quản lý/chủ sở hữu khách hàng có thẩm quyền. Không cho phép ngoại lệ vô thời hạn.

## 8. Hiệu suất quy trình
Mỗi Process Owner rà soát tuân thủ, ngoại lệ quá hạn, lỗi lặp lại, hiệu suất SLA/OLA và phát hiện kiểm toán ít nhất hằng quý hoặc thường xuyên hơn tùy rủi ro. Thay đổi SOP đã duyệt phải theo kiểm soát tài liệu và hoàn tất đào tạo/truyền thông trước ngày hiệu lực.

## 9. Lưu đồ vòng đời Mermaid tiêu chuẩn
```mermaid
flowchart TD
 A[Kích hoạt / Yêu cầu] --> B[Xác thực danh tính, phạm vi và hồ sơ]
 B --> C{Được ủy quyền và nằm trong phạm vi?}
 C -- Không --> D[Từ chối, làm rõ hoặc chuyển sang thay đổi/thương mại]
 C -- Có --> E[Đánh giá rủi ro và phân công chủ sở hữu]
 E --> F{Có yêu cầu phê duyệt?}
 F -- Có --> G[Nhận phê duyệt]
 G --> H[Thực hiện theo quy trình đã duyệt]
 F -- Không --> H
 H --> I[Xác minh kết quả và thu thập bằng chứng]
 I --> J[Trao đổi và cập nhật hồ sơ]
 J --> K[Đóng / Rà soát / Cải tiến]
```

## 10. Lịch sử phê duyệt
| Phiên bản | Ngày | Thay đổi | Người soạn | Người rà soát | Người phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Tiêu chuẩn quản trị SOP ban đầu | ITSM | Chờ rà soát | Chờ phê duyệt | Dự thảo |


## 11. Nguyên tắc SOP độc lập và biểu mẫu tích hợp
Mỗi SOP độc lập phải là tài liệu có thể sử dụng riêng lẻ, không yêu cầu người thực thi ghép nội dung từ nhiều file. Trong cùng một SOP phải có tối thiểu: mục đích/phạm vi/điều kiện kích hoạt; định nghĩa cần thiết; vai trò và RACI; đầu vào/điều kiện tiên quyết; sơ đồ luồng; quy trình từng bước; cổng quyết định; kiểm soát; SLA/OLA/KPI; đầu ra và bằng chứng; điều kiện đóng; chuyển cấp/ngoại lệ; hồ sơ phê duyệt; và biểu mẫu áp dụng.

Toàn văn từng biểu mẫu FRM thực sự được quy trình sử dụng phải được nhúng trong mục **Biểu mẫu áp dụng – bản tích hợp để sao chép** của chính SOP đó. Không chỉ ghi mã FRM hoặc đường dẫn tới thư mục biểu mẫu. Mỗi biểu mẫu phải có metadata hồ sơ chung, trường điền đủ dùng và hướng dẫn bảo vệ dữ liệu. Danh mục FRM tập trung vẫn được duy trì làm bản master kiểm soát phiên bản; mọi thay đổi phải được đồng bộ với các SOP sử dụng biểu mẫu đó.

Không nhúng mật khẩu, token, private key, mã khôi phục hoặc dữ liệu khách hàng thật vào SOP/biểu mẫu mẫu. Chỉ sử dụng trường trống, mã tham chiếu và vị trí lưu bằng chứng trong hệ thống hồ sơ được phê duyệt.
