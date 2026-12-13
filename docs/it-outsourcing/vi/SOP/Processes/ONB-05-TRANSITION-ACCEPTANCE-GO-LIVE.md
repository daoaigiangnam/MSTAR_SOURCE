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
 A[Kế hoạch chuyển đổi] --> B[Thu thập bằng chứng sẵn sàng]
 B --> C[Kiểm thử vận hành và an toàn thông tin]
 C --> D{Còn điểm chặn trọng yếu?}
 D -- Có --> E[Khắc phục / Hoãn Go-live]
 E --> B
 D -- Không --> F[Phê duyệt sẵn sàng nội bộ]
 F --> G[Khách hàng nghiệm thu]
 G --> H{Cả hai bên đã duyệt?}
 H -- Không --> E
 H -- Có --> I[Kích hoạt dịch vụ và hypercare]
 I --> J[Rà soát kết thúc hypercare]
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
