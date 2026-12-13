# PRE-03 — Đánh giá Hạ tầng CNTT

**Mã tài liệu:** MSTAR-ITOS-PRE-03-SOP-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
**Chủ sở hữu:** Theo RACI quy trình và Service Pack khách hàng.  
**Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI cấp quy trình](../06-PROCESS-RACI-MATRIX.md)

## Mục đích, phạm vi và điều kiện kích hoạt
Thiết lập đường cơ sở hiện trạng có căn cứ, rủi ro vận hành và công sức chuyển đổi. Kích hoạt trước đề xuất khi được cấp quyền khảo sát hoặc trước onboarding.

## RACI
| Hoạt động | Service Manager | Technical Lead | Engineer | Security Owner | Customer System Owner |
|---|---|---|---|---|---|
| Phê duyệt phạm vi đánh giá | A | R | I | C | A* |
| Thực hiện khảo sát | I | A | R | C | C |
| Đánh giá khoảng trống Security/kiểm soát | C | R | C | A | C |
| Xác thực phát hiện | A | R | C | C | A* |

## Đầu vào và điều kiện tiên quyết
Ủy quyền bằng văn bản; phạm vi/ROE; liên hệ khách hàng; kiến trúc/kiểm kê; cửa sổ bảo trì; phương pháp khảo sát an toàn; hướng dẫn xử lý dữ liệu; NDA/hợp đồng khi áp dụng.

## Quy trình
```mermaid
flowchart TD
 A[Ủy quyền và phạm vi] --> B[Thu thập tài liệu hiện có]
 B --> C[Khảo sát và phỏng vấn được duyệt]
 C --> D[Xác thực tài sản và phụ thuộc]
 D --> E[Đánh giá vòng đời, năng lực, khả năng phục hồi và an toàn thông tin]
 E --> F[Đánh giá phát hiện và khắc phục]
 F --> G[Khách hàng xác minh dữ kiện]
 G --> H[Phát hành đường cơ sở và sổ rủi ro]
```

## Hướng dẫn công việc
1. Xác nhận ủy quyền bằng văn bản, hệ thống được phép, IP nguồn/công cụ, phương pháp, cửa sổ, kiểm thử bị cấm, xử lý dữ liệu và liên hệ dừng khẩn cấp.
2. Thu thập sơ đồ mạng, danh sách tài sản, hợp đồng, bảo hành, subscription Cloud, báo cáo backup, monitoring và log vấn đề đã biết.
3. Kiểm kê WAN/ISP, router/firewall, switch, Wi-Fi, VLAN/IP, DNS/DHCP, server, ảo hóa, lưu trữ, endpoint, MDM, Cloud/SaaS, danh tính, ứng dụng, cơ sở dữ liệu và công cụ Security.
4. Ghi CI ID, hostname, IP/FQDN, cơ sở, chủ sở hữu, model/phiên bản, vòng đời, bảo hành/hỗ trợ, mức trọng yếu, dịch vụ nghiệp vụ và nguồn/ngày/độ tin cậy.
5. Lập bản đồ phụ thuộc: người dùng → endpoint → mạng → danh tính → ứng dụng → database/compute/storage → nhà cung cấp/nhà thầu.
6. Rà soát năng lực, EOL/EOS, tình trạng vá lỗi, backup cấu hình, dự phòng, điểm lỗi đơn, truy cập đặc quyền, logging, bảo vệ endpoint và monitoring.
7. Rà soát phạm vi backup, thời hạn lưu, thiết kế offsite/immutable khi áp dụng, bằng chứng kiểm thử khôi phục, RPO/RTO và phụ thuộc DR.
8. Phân loại phát hiện theo tác động, khả năng xảy ra, mức phơi nhiễm, độ tin cậy bằng chứng và mức khẩn cấp khắc phục; tách dữ kiện khỏi giả định.
9. Ước tính công sức chuyển đổi, thành phần không còn hỗ trợ, phụ thuộc nhà cung cấp và khắc phục bắt buộc trước nghiệm thu.
10. Rà soát độ chính xác dữ kiện và giới hạn với chủ hệ thống khách hàng; ghi nhận bất đồng, không âm thầm thay đổi bằng chứng.
11. Phát hành báo cáo đường cơ sở, sơ đồ, kiểm kê, sổ rủi ro/khoảng trống và hành động khuyến nghị.

## Kiểm soát và bằng chứng
Không quét, kiểm thử xâm nhập, xác thực khai thác, kiểm thử mật khẩu, thay đổi cấu hình hoặc khảo sát gây gián đoạn nếu chưa có ủy quyền rõ ràng. Ưu tiên phương pháp chỉ đọc. Không xuất bí mật hoặc dữ liệu cá nhân không cần thiết. Bằng chứng: FRM-003/006, ủy quyền, nhật ký khảo sát, kết quả đã làm sạch, sơ đồ, sổ rủi ro và hồ sơ rà soát khách hàng.

## SLA/OLA, chuyển cấp và đóng
Lịch đánh giá theo từng hợp đồng. Dừng và chuyển cấp nếu phạm vi/ủy quyền chưa rõ, ổn định dịch vụ bị đe dọa hoặc phát hiện dữ liệu nhạy cảm. Đóng khi phát hiện được rà soát và giới hạn được xác nhận.

## KPI và hồ sơ
Tỷ lệ xác minh tài sản; tỷ lệ bao phủ phụ thuộc trọng yếu; phát hiện rủi ro cao có chủ sở hữu; công việc đánh giá phải làm lại do đường cơ sở sai. Hồ sơ: kiểm kê, topology, báo cáo đánh giá, sổ rủi ro.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-003 — Đánh giá Hạ tầng
Tham chiếu ủy quyền / Phạm vi / Phương pháp được phép:  
Ngày đánh giá / Người đánh giá / Liên hệ khách hàng:  
Tài sản/dịch vụ / CI:  
Hiện trạng / Nguồn / Độ tin cậy:  
Phát hiện / Bằng chứng:  
Tác động / Khả năng xảy ra / Mức rủi ro:  
Ảnh hưởng an toàn thông tin / vòng đời / năng lực / khả năng phục hồi:  
Khuyến nghị / Khắc phục bắt buộc:  
Người phụ trách / Hạn / Người duyệt rủi ro còn lại:  
Giới hạn / Xác nhận của khách hàng:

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

## Cổng kết thúc
Đóng khi phát hiện được khách hàng xác minh, bằng chứng/giới hạn được ghi nhận, rủi ro trọng yếu có chủ sở hữu/phương án xử lý và báo cáo đường cơ sở được bàn giao, xác nhận.
