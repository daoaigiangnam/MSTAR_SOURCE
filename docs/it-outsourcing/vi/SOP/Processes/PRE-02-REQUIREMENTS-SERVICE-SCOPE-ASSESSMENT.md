# PRE-02 — Đánh giá Yêu cầu và Phạm vi Dịch vụ

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-PRE-02-SOP-001 |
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
Tạo đường cơ sở dịch vụ rõ ràng, đo lường được và không mơ hồ. Kích hoạt khi cơ hội đã được đánh giá, gia hạn, mở rộng dịch vụ hoặc tranh chấp phạm vi.

## RACI
| Hoạt động | Account Manager | Service Manager | Technical Lead | Security/Legal | Customer Service Owner |
|---|---|---|---|---|---|
| Điều phối khảo sát | R | A | R | C | C |
| Xác định phạm vi vận hành | C | A/R | C | C | C |
| Xác thực ranh giới kỹ thuật | I | A | R | C | C |
| Phê duyệt đường cơ sở | R | R | C | C | A* |

A* là người ký được ủy quyền của khách hàng theo hợp đồng/phân quyền; chủ sở hữu nội bộ cũng phải phê duyệt tính khả thi.

## Đầu vào
Hồ sơ đánh giá cơ hội; mục tiêu khách hàng; thông tin tài sản/dịch vụ; ước tính sản lượng; địa điểm; giờ hỗ trợ; yêu cầu hợp đồng/RFP; nghĩa vụ an toàn thông tin/quyền riêng tư; trách nhiệm nhà cung cấp.

## Quy trình
```mermaid
flowchart TD
 A[Cơ hội đã duyệt] --> B[Workshop khảo sát]
 B --> C[Phân rã dịch vụ và yêu cầu]
 C --> D[Phân loại trong / ngoài / có điều kiện / dự án]
 D --> E[Xác định sản lượng, giờ, SLA và trách nhiệm]
 E --> F[Rà soát khả thi và khoảng trống]
 F --> G{Khách hàng và nội bộ phê duyệt?}
 G -- Không --> H[Giải quyết giả định và nội dung chỉnh sửa]
 H --> E
 G -- Có --> I[Chốt đường cơ sở và phiên bản phạm vi]
```

## Hướng dẫn công việc
1. Lên lịch khảo sát với các bên nghiệp vụ, kỹ thuật, an toàn thông tin, mua sắm và dịch vụ.
2. Ghi nhận kết quả kinh doanh, tower dịch vụ, người dùng/cơ sở/thiết bị/hệ thống, mức trọng yếu, giờ vận hành, ngôn ngữ và kênh hỗ trợ.
3. Định lượng nhu cầu: người dùng, endpoint, địa điểm, ticket tháng, cao điểm, onsite, ngoài giờ và nhu cầu dự án/thay đổi.
4. Với mỗi yêu cầu, gán mã duy nhất, mô tả, ưu tiên, tiêu chí nghiệm thu, chủ sở hữu dịch vụ và nguồn bằng chứng.
5. Phân loại: Trong phạm vi, Ngoài phạm vi, Có điều kiện, Dự án/Thay đổi, Trách nhiệm khách hàng hoặc Bên thứ ba.
6. Xác định ranh giới/đơn vị dịch vụ: theo người dùng/thiết bị/địa điểm/ứng dụng, giới hạn ticket, bán kính điều phối, giờ bao gồm và quy tắc vượt mức.
7. Xác định giờ/lịch/múi giờ; mô hình ưu tiên; chỉ số phản hồi/cập nhật/khôi phục/giải quyết; quy tắc tạm dừng/loại trừ và báo cáo.
8. Xây dựng ma trận trách nhiệm khách hàng/nhà cung cấp/nhà thầu, gồm phê duyệt, license, sao lưu, an toàn thông tin và hỗ trợ nhà cung cấp.
9. Ghi nhận giả định, phụ thuộc, ràng buộc, điều kiện chuyển đổi, ngoại lệ và câu hỏi chưa giải quyết.
10. Technical Lead và Service Manager xác thực tính khả thi, nhân sự, công cụ; Account Manager xác thực tính nhất quán thương mại.
11. Rà soát từng yêu cầu với khách hàng; xử lý điểm mơ hồ; quản lý phiên bản và nhận phê duyệt nội bộ/khách hàng đúng thẩm quyền.

## Kiểm soát và bằng chứng
Không chấp nhận phạm vi mơ hồ như “hỗ trợ toàn bộ CNTT”. Mỗi dịch vụ phải có ranh giới, đơn vị, giờ, sản lượng/giới hạn, trách nhiệm và tiêu chí nghiệm thu. Tách SLA hợp đồng khỏi OLA nội bộ. Bằng chứng: FRM-002/004, ma trận phạm vi đã ký, biên bản họp, nhật ký giả định/ngoại lệ.

## SLA/OLA, chuyển cấp và đóng
Hạn đánh giá theo dự án. Chuyển cấp phạm vi không giới hạn, thiếu sản lượng, hệ thống không hỗ trợ, trách nhiệm khách hàng không rõ hoặc mục tiêu không khả thi trước đề xuất. Đóng khi đường cơ sở phạm vi được duyệt và quản lý phiên bản.

## KPI và hồ sơ
Khả năng truy vết yêu cầu; giả định chưa giải quyết khi phê duyệt; tranh chấp phạm vi sau hợp đồng. Hồ sơ: sổ yêu cầu, ma trận phạm vi/trách nhiệm, bảng định nghĩa SLA.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-002 — Sổ đăng ký Yêu cầu và Phạm vi
Mã yêu cầu:  
Kết quả kinh doanh / Mô tả:  
Tower dịch vụ / Hệ thống / Địa điểm:  
Số lượng / Sản lượng / Mức độ trọng yếu:  
Phạm vi hỗ trợ / Giờ dịch vụ:  
Tiêu chí nghiệm thu / Bằng chứng:  
Phân loại: Trong phạm vi / Ngoài phạm vi / Có điều kiện / Dự án / Khách hàng / Bên thứ ba  
Chủ sở hữu phía nhà cung cấp / khách hàng:  
Giả định / Phụ thuộc / Ngoại lệ:  
Phê duyệt / Phiên bản:

## Đầu vào và điều kiện tiên quyết
Cơ hội đã duyệt; sơ đồ bên liên quan; kết quả kinh doanh; sản lượng người dùng/địa điểm/tài sản/dịch vụ; giờ và phạm vi hỗ trợ; công nghệ/tích hợp; trách nhiệm khách hàng; tiêu chí nghiệm thu; ngoại lệ và phụ thuộc đã biết.

## Cổng kết thúc
Kết thúc khi từng yêu cầu được phân loại, ranh giới/ngoại lệ được ghi nhận, giả định/phụ thuộc có chủ sở hữu, khoảng trống khả thi được ghi nhận và phiên bản phạm vi được phê duyệt bởi nội bộ và khách hàng đúng thẩm quyền.
