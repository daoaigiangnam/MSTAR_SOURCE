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
 A[Phạm vi và đánh giá đã duyệt] --> B[Thiết kế dịch vụ và mô hình hỗ trợ]
 B --> C[Dự báo nhu cầu và nhân sự]
 C --> D[Tính chi phí chuyển đổi, công cụ và vận hành]
 D --> E[Xác thực biên lợi nhuận, năng lực và rủi ro]
 E --> F{Đã được phê duyệt theo phân quyền?}
 F -- Không --> B
 F -- Có --> G[Phát hành đề xuất có kiểm soát]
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
