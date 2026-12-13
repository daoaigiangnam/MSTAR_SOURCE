# PRE-01 — Đánh giá và Sàng lọc Khách hàng

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-PRE-01-SOP-001 |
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
Đánh giá mức độ phù hợp chiến lược, kỹ thuật, vận hành, pháp lý và thương mại của cơ hội trước khi cam kết nguồn lực lập đề xuất. Kích hoạt khi có lead, RFP/RFQ, gia hạn, mở rộng phạm vi hoặc thay đổi đáng kể nhu cầu khách hàng.

## RACI
| Hoạt động | Account Manager | Service Manager | Technical Lead | Security/Legal/Finance | Khách hàng |
|---|---|---|---|---|---|
| Đăng ký và đánh giá lead | A/R | C | I | I | C |
| Xác thực năng lực dịch vụ | C | A | R | C | C |
| Rà soát rủi ro/tuân thủ | R | A | C | R | C |
| Quyết định tiếp tục/từ chối | R | C | C | C | I |

## Đầu vào và điều kiện tiên quyết
Cơ hội/RFP; hồ sơ khách hàng; mục tiêu kinh doanh; phạm vi/địa điểm/người dùng/sản lượng đã biết; phạm vi hỗ trợ yêu cầu; bối cảnh công nghệ; thời hạn mua sắm; ngân sách sơ bộ; ràng buộc pháp lý/an toàn thông tin.

## Quy trình
```mermaid
flowchart TD
 A[Lead / RFP / Gia hạn] --> B[Đăng ký cơ hội và người phụ trách]
 B --> C[Khảo sát và lập bản đồ bên liên quan]
 C --> D[Rà soát năng lực, nguồn lực và rủi ro]
 D --> E{Khả thi và có hiệu quả thương mại?}
 E -- Không --> F[Từ chối hoặc ghi nhận điều kiện]
 E -- Có --> G[Phê duyệt theo đuổi và khảo sát]
 F --> H[Ghi nhận quyết định và thông báo]
 G --> H
```

## Hướng dẫn công việc
1. Tạo mã cơ hội duy nhất; ghi nguồn, ngày, khách hàng, hạn và Account Manager chịu trách nhiệm.
2. Xác định người ra quyết định, chủ sở hữu dịch vụ/kỹ thuật, mua sắm, tài chính, pháp lý và an toàn thông tin; đánh dấu liên hệ chưa xác minh.
3. Ghi nhận kết quả mong muốn, tower, địa điểm, người dùng/endpoint, giờ, ngôn ngữ, nhu cầu onsite, giai đoạn trọng yếu, sản lượng ticket và tăng trưởng.
4. Thu thập thông tin công nghệ, nhà cung cấp hiện tại, tích hợp, độ nhạy dữ liệu, nghĩa vụ pháp lý và hạn chuyển đổi.
5. Service Manager xác thực mô hình vận hành, nhân sự, kỹ năng, ca/dự phòng, địa lý, công cụ và tính liên tục.
6. Technical Lead rà soát mức độ phù hợp công nghệ, nền tảng hết hỗ trợ, phụ thuộc nhà cung cấp và nội dung chưa rõ.
7. Security/Legal/Finance rà soát dữ liệu, truy cập, trách nhiệm, quyền riêng tư, hợp đồng và thương mại.
8. Chấm điểm phù hợp chiến lược, năng lực, nguồn lực, rủi ro cung cấp, phụ thuộc và tính khả thi thương mại theo mô hình được duyệt.
9. Quyết định Tiếp tục / Tiếp tục có điều kiện / Từ chối. Điều kiện phải có người phụ trách, hạn và phê duyệt.
10. Ghi nhận lý do và thông báo; không phát hành đề xuất hoặc cam kết SLA vượt thẩm quyền.

## Kiểm soát và bằng chứng
Bắt buộc có hồ sơ cơ hội, ghi chú khảo sát, sơ đồ bên liên quan, đánh giá năng lực/nguồn lực, nhật ký rủi ro, quyết định và người phê duyệt. Không thu thập thông tin xác thực Production ở giai đoạn này. Không cam kết phạm vi hỗ trợ/mục tiêu phản hồi trước khi rà soát năng lực và hợp đồng.

## SLA/OLA, chuyển cấp và đóng
Thời gian xử lý cơ hội do quản trị bán hàng quy định. Chuyển cấp deadline quá gấp, khoảng trống năng lực, vấn đề pháp lý/an toàn thông tin trọng yếu hoặc cam kết chưa duyệt tới Service Director. Đóng khi quyết định và lý do được ghi nhận.

## KPI và hồ sơ
Thời gian đánh giá cơ hội; tỷ lệ tiếp tục/từ chối; cơ hội được nhận khi còn điều kiện; cam kết sau đó không khả thi. Hồ sơ: FRM-001, sổ cơ hội, sổ rủi ro.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-001 — Đánh giá và Sàng lọc Khách hàng
Mã cơ hội:  
Khách hàng / Ngành nghề / Địa điểm:  
Kết quả kinh doanh mong muốn:  
Người ra quyết định / Chủ sở hữu dịch vụ / Kỹ thuật / Mua sắm / Pháp lý:  
Tower dịch vụ và phạm vi hỗ trợ yêu cầu:  
Người dùng / Endpoint / Sản lượng / Giai đoạn cao điểm:  
Công nghệ / Phụ thuộc nhà cung cấp:  
Ràng buộc an toàn thông tin / quyền riêng tư / tuân thủ:  
Đánh giá năng lực:  
Đánh giá năng lực nguồn lực và tính liên tục:  
Mức độ phù hợp thương mại / Giá trị ước tính:  
Rủi ro và nội dung chưa rõ:  
Quyết định: Tiếp tục / Có điều kiện / Từ chối  
Điều kiện / Người phụ trách / Hạn hoàn thành:  
Người phê duyệt / Ngày:

## Cổng kết thúc
Đóng đánh giá khi quyết định Tiếp tục/Có điều kiện/Từ chối, lý do, người phê duyệt, điều kiện chưa giải quyết, chủ sở hữu và hạn đã được ghi nhận, thông báo.
