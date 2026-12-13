# GOV-03 — Quản lý Rủi ro, Tuân thủ và Nhà cung cấp

**Mã tài liệu:** MSTAR-ITOS-GOV-03-SOP-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
**Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI cấp quy trình](../06-PROCESS-RACI-MATRIX.md)

**RACI:** Service Manager A về rủi ro dịch vụ; Security/Privacy Owner A về rủi ro chuyên môn; Supplier Owner R; Account Manager C; Customer Owner A về chấp nhận rủi ro khách hàng.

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

## Biểu mẫu và hồ sơ liên quan
FRM-008 — Sổ Rủi ro và Khoảng trống; FRM-024 — Đánh giá Nhà cung cấp và Phụ thuộc Dịch vụ; FRM-030 — Kiểm thử Kiểm soát, Phát hiện và CAPA.

## Điều kiện kích hoạt và đầu vào
Rủi ro dịch vụ mới/thay đổi; phát hiện kiểm toán; vấn đề Security/Privacy; onboarding/gia hạn nhà cung cấp; thay đổi hợp đồng/quy định; kiểm soát quá hạn hoặc tới ngày rà soát rủi ro.

## Cổng kết thúc
Chỉ đóng rủi ro khi có bằng chứng hiệu quả xử lý hoặc chấp nhận rủi ro còn lại có thời hạn và đúng thẩm quyền. Chỉ đóng rà soát nhà cung cấp khi nghĩa vụ, hiệu suất, truy cập, liên tục và phát hiện mở có chủ sở hữu/ngày rà soát tiếp theo.

## Đầu vào và điều kiện tiên quyết
Đường cơ sở dịch vụ/hợp đồng; hồ sơ rủi ro, Incident, Change và kiểm toán; nghĩa vụ pháp lý/Security/Privacy; hợp đồng/liên hệ nhà cung cấp; phơi nhiễm truy cập/dữ liệu; phụ thuộc dịch vụ; phát hiện trước; tiêu chí rủi ro và phân quyền.
