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
 A[Phát hiện vấn đề rủi ro / nhà cung cấp] --> B[Đăng ký và đánh giá mức độ phơi nhiễm]
 B --> C[Xác định phương án xử lý và chủ sở hữu]
 C --> D{Chấp nhận rủi ro còn lại?}
 D -- Có --> E[Chấp nhận có thời hạn bởi người đúng thẩm quyền]
 D -- Không --> F[Giảm thiểu / Tránh / Chuyển giao]
 E --> G[Theo dõi ngày hết hạn và kiểm soát]
 F --> G
 G --> H[Xác minh và đóng]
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
