# GOV-04 — Cải tiến Dịch vụ Liên tục

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-GOV-04-SOP-001 |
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
 A[Cơ hội cải tiến] --> B[Thiết lập đường cơ sở và định lượng lợi ích]
 B --> C[Đánh giá chi phí, rủi ro và phạm vi]
 C --> D[Nhận bảo trợ và phê duyệt]
 D --> E[Triển khai qua thay đổi / dự án]
 E --> F[Đo lường lợi ích và tác động phụ]
 F --> G[Cập nhật SOP và đóng]
```

## Quy trình
1. Đăng ký cơ hội từ SLA, sự cố, phản hồi, kiểm toán, tự động hóa, vòng đời, rủi ro hoặc năng lực.
2. Xác định vấn đề/cơ hội và đường cơ sở.
3. Định lượng kết quả kỳ vọng, lợi ích, chi phí, công sức, rủi ro và phụ thuộc.
4. Xác định đây là cải tiến vận hành đã bao gồm hay dự án/thay đổi tính phí.
5. Nhận nhà bảo trợ và phê duyệt.
6. Chỉ định người phụ trách, mốc và chỉ số đo lường.
7. Triển khai qua Change/dự án đã duyệt.
8. Đo lợi ích và tác động ngoài ý muốn so với đường cơ sở.
9. Nhận khách hàng nghiệm thu khi liên quan.
10. Cập nhật SOP, tri thức, monitoring, đào tạo và danh mục dịch vụ.
11. Chỉ đóng sau khi bằng chứng/bài học được ghi nhận.

## Kiểm soát
Không âm thầm chuyển dự án tính phí thành BAU hoặc thay đổi phạm vi hợp đồng nếu chưa có điều chỉnh chính thức.

## KPI và hồ sơ
Lợi ích được xác minh; tuổi cải tiến; giảm sự cố lặp lại; đóng hành động. Hồ sơ: FRM-018, business case, Change/dự án, bằng chứng trước/sau và nghiệm thu.

## Vòng quản trị dịch vụ hằng tháng
1. Chốt kỳ và trích xuất dữ liệu thô.
2. Xác thực chất lượng dữ liệu và SLA/KPI.
3. Thu thập đầu vào từ chủ sở hữu kỹ thuật/quy trình.
4. Service Manager rà soát chất lượng.
5. Phân phối báo cáo an toàn.
6. Họp rà soát dịch vụ với khách hàng và ghi quyết định.
7. Giao chủ sở hữu/hạn hành động.
8. Theo dõi hành động kỳ trước và chuyển cấp rủi ro.

## Cổng kết thúc quản trị
Chỉ đóng kỳ báo cáo khi dữ liệu nguồn được bảo toàn, phép tính tái lập được, trường hợp loại trừ được công khai, báo cáo được duyệt, rà soát khách hàng được ghi nhận và hành động có chủ sở hữu/hạn.

## Phê duyệt
Process Owner [Chờ] | Người rà soát [Chờ] | Người phê duyệt [Chờ] | Ngày hiệu lực [Chờ].  
Điều kiện sử dụng: phê duyệt SOP, cấu hình phạm vi/thẩm quyền/SLA khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự trước vận hành.

## Biểu mẫu và hồ sơ liên quan
FRM-018 — Sổ đăng ký Cải tiến Liên tục; bằng chứng xác thực lợi ích và đóng.
## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-018 — Sổ đăng ký Cải tiến Liên tục
Mã cải tiến / Nguồn:  
Vấn đề/cơ hội / Đường cơ sở:  
Kết quả mục tiêu / Lợi ích đo lường được:  
Chi phí / Công sức / Rủi ro / Phụ thuộc:  
BAU hay dự án/thay đổi tính phí:  
Nhà bảo trợ / Người phụ trách / Người phê duyệt:  
Mốc thực hiện / Tham chiếu triển khai:  
Bằng chứng trước/sau / Xác thực lợi ích:  
Khách hàng nghiệm thu / Cập nhật SOP hoặc đào tạo:  
Đóng / Bài học kinh nghiệm:
