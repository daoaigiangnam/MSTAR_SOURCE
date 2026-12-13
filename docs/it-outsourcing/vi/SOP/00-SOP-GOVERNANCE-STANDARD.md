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
 A[Kích hoạt / Yêu<br/>cầu] --> B[Xác thực danh<br/>tính, phạm vi<br/>và hồ sơ]
 B --> C{Được ủy quyền<br/>và nằm trong<br/>phạm vi?}
 C -- Không --> D[Từ chối, làm rõ<br/>hoặc chuyển<br/>sang thay<br/>đổi/thương mại]
 C -- Có --> E[Đánh giá rủi ro<br/>và phân công<br/>chủ sở hữu]
 E --> F{Có yêu cầu phê<br/>duyệt?}
 F -- Có --> G[Nhận phê duyệt]
 G --> H[Thực hiện theo<br/>quy trình đã<br/>duyệt]
 F -- Không --> H
 H --> I[Xác minh kết<br/>quả và thu thập<br/>bằng chứng]
 I --> J[Trao đổi và cập<br/>nhật hồ sơ]
 J --> K[Đóng / Rà soát<br/>/ Cải tiến]
```

## 10. Lịch sử phê duyệt
| Phiên bản | Ngày | Thay đổi | Người soạn | Người rà soát | Người phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Tiêu chuẩn quản trị SOP ban đầu | ITSM | Chờ rà soát | Chờ phê duyệt | Dự thảo |


## 11. Nguyên tắc SOP độc lập và biểu mẫu tích hợp
Mỗi SOP độc lập phải là tài liệu có thể sử dụng riêng lẻ, không yêu cầu người thực thi ghép nội dung từ nhiều file. Trong cùng một SOP phải có tối thiểu: mục đích/phạm vi/điều kiện kích hoạt; định nghĩa cần thiết; vai trò và RACI; đầu vào/điều kiện tiên quyết; sơ đồ luồng; quy trình từng bước; cổng quyết định; kiểm soát; SLA/OLA/KPI; đầu ra và bằng chứng; điều kiện đóng; chuyển cấp/ngoại lệ; hồ sơ phê duyệt; và biểu mẫu áp dụng.

Toàn văn từng biểu mẫu FRM thực sự được quy trình sử dụng phải được nhúng trong mục **Biểu mẫu áp dụng – bản tích hợp để sao chép** của chính SOP đó. Không chỉ ghi mã FRM hoặc đường dẫn tới thư mục biểu mẫu. Mỗi biểu mẫu phải có metadata hồ sơ chung, trường điền đủ dùng và hướng dẫn bảo vệ dữ liệu. Danh mục FRM tập trung vẫn được duy trì làm bản master kiểm soát phiên bản; mọi thay đổi phải được đồng bộ với các SOP sử dụng biểu mẫu đó.

Không nhúng mật khẩu, token, private key, mã khôi phục hoặc dữ liệu khách hàng thật vào SOP/biểu mẫu mẫu. Chỉ sử dụng trường trống, mã tham chiếu và vị trí lưu bằng chứng trong hệ thống hồ sơ được phê duyệt.


## 12. Chuẩn kiểm soát tài liệu theo thông lệ ISO

Bộ SOP áp dụng cấu trúc kiểm soát tài liệu theo thông lệ của ISO 9001:2015 (kiểm soát thông tin dạng văn bản, vận hành, đánh giá và cải tiến), ISO/IEC 20000-1:2018 (quản lý dịch vụ) và ISO/IEC 27001:2022 (an toàn thông tin khi phù hợp). Đây là chuẩn nội bộ tham chiếu, không phải tuyên bố MSTAR đã được chứng nhận ISO hoặc toàn bộ SOP đã được đánh giá phù hợp bởi tổ chức chứng nhận.

Mỗi SOP phải có bảng kiểm soát tài liệu ở đầu file với mã, phiên bản, trạng thái, chủ sở hữu, Process Owner, người soạn/rà soát/phê duyệt, ngày hiệu lực, ngày rà soát tiếp theo, phân loại, phân phối và nơi lưu bản gốc. Mỗi SOP phải xác định rõ phạm vi, tài liệu viện dẫn/nguồn có thẩm quyền, thuật ngữ, trách nhiệm, đầu vào/đầu ra, luồng, các bước thực hiện, tiêu chí chấp nhận, kiểm soát rủi ro, SLA/OLA, hồ sơ/bằng chứng, KPI, sai lệch/CAPA, đào tạo, rà soát và biểu mẫu tích hợp.

Mỗi bước cần nêu được vai trò, hành động, đầu vào, đầu ra, phê duyệt, tiêu chí đạt, bằng chứng và hướng xử lý khi không đạt. Hồ sơ phải truy vết được, bảo vệ toàn vẹn và lưu theo hợp đồng/chính sách; không tự đặt thời hạn lưu. Các tham số SLA, quyền phê duyệt khách hàng và tiêu chí vận hành phải lấy từ nguồn đã phê duyệt, không được suy diễn.

SOP chỉ được ban hành khi Process Owner và người phê duyệt có thẩm quyền đã được chỉ định; RACI/thẩm quyền được xác nhận; FRM nhúng đã đối chiếu bản master; yêu cầu Security/Privacy/Legal/Finance được rà soát khi áp dụng; hệ thống hồ sơ, đào tạo và ngày hiệu lực được xác lập. Trước đó trạng thái phải là Dự thảo/Chờ rà soát và không được dùng làm căn cứ vận hành Production.

### 12.1 Tài liệu chuẩn tham chiếu
- ISO 9001:2015 — Quality management systems — Requirements.
- ISO/IEC 20000-1:2018 — Information technology — Service management — Service management system requirements.
- ISO/IEC 27001:2022 — Information security management systems — Requirements.
- Chính sách MSTAR, hợp đồng/SOW, Service Pack, RACI và Ma trận Thẩm quyền khách hàng được phê duyệt.
