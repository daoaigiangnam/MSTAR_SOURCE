# OPS-05 — Quản lý Thay đổi và Phát hành

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-OPS-05-SOP-001 |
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

## Phân loại thay đổi
- **Standard:** được ủy quyền trước, lặp lại, có tài liệu.
- **Normal:** được đánh giá rủi ro và phê duyệt.
- **Emergency:** khẩn cấp để khôi phục/bảo vệ; phê duyệt rút gọn và rà soát hồi tố.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Yêu cầu thay đổi] --> B[Phân loại và đánh giá rủi ro]
 B --> C[Lập kế hoạch kiểm thử, sao lưu và rollback]
 C --> D[Nhận phê duyệt kỹ thuật và khách hàng]
 D --> E{Được duyệt và đúng cửa sổ thay đổi?}
 E -- Không --> F[Điều chỉnh / Lên lịch lại]
 F --> C
 E -- Có --> G[Triển khai và kiểm thử]
 G --> H{Thành công?}
 H -- Không --> I[Rollback / Tạo sự cố]
 H -- Có --> J[Cập nhật CMDB và đóng]
 I --> K[Rà soát sau triển khai]
 J --> K
```

## Quy trình
1. Gửi yêu cầu thay đổi; xác định dịch vụ/CI/ảnh hưởng khách hàng.
2. Đánh giá rủi ro, an toàn thông tin/quyền riêng tư, gián đoạn, phụ thuộc và nhà cung cấp.
3. Đính kèm bước triển khai, kiểm tra trước, kiểm thử/nghiệm thu, backup, điều kiện/bước rollback, cửa sổ, truyền thông và nguồn lực.
4. Nhận phê duyệt kỹ thuật, khách hàng và CAB theo phân quyền.
5. Kiểm tra xung đột/cửa sổ đóng băng; thông báo các bên.
6. Xác minh điều kiện trước khi bắt đầu.
7. Triển khai kèm dấu thời gian và bằng chứng.
8. Kiểm thử kết quả kỹ thuật và nghiệp vụ; rollback khi đạt điều kiện đã thống nhất.
9. Trao đổi kết quả; cập nhật CMDB/runbook.
10. Rà soát thay đổi thất bại/khẩn cấp/rủi ro cao và đóng hồ sơ.

## Kiểm soát
Khi khả thi, người triển khai không tự phê duyệt thay đổi rủi ro cao. Luồng khẩn cấp không phải lối tắt cho công việc thường ngày; thời hạn rà soát hồi tố phải được chính sách quy định.

## KPI và hồ sơ
Tỷ lệ thay đổi thành công; tỷ lệ thay đổi khẩn cấp; sự cố do thay đổi thất bại; thay đổi trái phép. Hồ sơ: yêu cầu thay đổi, phê duyệt, bằng chứng kiểm thử/rollback, rà soát sau triển khai.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-012 — Yêu cầu Thay đổi
Mã thay đổi / Loại: Tiêu chuẩn / Thông thường / Khẩn cấp  
Người yêu cầu / Người triển khai / Người phê duyệt:  
Mục đích / Lý do nghiệp vụ:  
Dịch vụ / CI / Tác động khách hàng:  
Đánh giá rủi ro / an toàn thông tin / quyền riêng tư / phụ thuộc:  
Kế hoạch triển khai / Điều kiện tiên quyết:  
Tiêu chí kiểm thử và nghiệm thu:  
Sao lưu / Các bước rollback / Điều kiện kích hoạt:  
Cửa sổ / Trao đổi / Hỗ trợ nhà cung cấp:  
Phê duyệt khách hàng / CAB:  
Bằng chứng triển khai / Kết quả:  
Rà soát sau triển khai / Cập nhật CMDB:

## Điều kiện kích hoạt và đầu vào
Đề xuất sửa đổi Production, phát hành, thay đổi cấu hình, bảo trì cần kiểm soát thay đổi hoặc hành động khẩn để khôi phục/bảo vệ dịch vụ.

## Cổng kết thúc
Chỉ đóng khi kết quả triển khai/rollback được xác thực, trao đổi khách hàng hoàn tất, CMDB/runbook cập nhật, sự cố liên kết và rà soát sau triển khai/duyệt hồi tố khẩn cấp được ghi nhận.

## Đầu vào và điều kiện tiên quyết
Yêu cầu và lý do nghiệp vụ; dịch vụ/CI bị ảnh hưởng; đánh giá rủi ro/Security/Privacy/phụ thuộc; kế hoạch triển khai/kiểm thử; điều kiện/bước rollback; phê duyệt khách hàng/CAB; cửa sổ bảo trì; truyền thông và khả năng nhà cung cấp.

## Chuyển cấp và ngoại lệ
Chuyển cấp triển khai thất bại, kích hoạt rollback, outage ngoài kế hoạch, tác động Security/Privacy, xung đột freeze, thiếu phê duyệt khách hàng, rủi ro còn lại cao hoặc phụ thuộc nhà cung cấp tới Change Manager, Incident Manager, Security và thẩm quyền khách hàng. Chỉ phân loại Emergency cho hành động khẩn cấp bảo vệ/khôi phục và phải rà soát hồi tố.
