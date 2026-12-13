# OPS-01 — Quản lý Service Desk và Ticket

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-OPS-01-SOP-001 |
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
Kênh hỗ trợ được duyệt, ma trận danh tính/thẩm quyền khách hàng, danh mục dịch vụ, ma trận ưu tiên, danh mục CI/dịch vụ, lịch SLA và cơ sở tri thức.

## Luồng

```mermaid
flowchart TD
 A[Liên hệ / Cảnh báo] --> B[Ghi nhận và xác minh người yêu cầu]
 B --> C[Phân loại, xác định ưu tiên và liên kết CI]
 C --> D[Phân công người phụ trách và xác nhận tiếp nhận]
 D --> E[Xử lý hoặc chuyển cấp]
 E --> F[Xác thực và trao đổi kết quả]
 F --> G[Đóng ticket kèm bằng chứng]
```

Tiếp nhận → xác minh danh tính/ủy quyền → phân loại → xác định ưu tiên → phân công → xác nhận tiếp nhận → xử lý/chuyển cấp → xác thực → đóng.

## Quy trình
1. Tiếp nhận qua kênh được duyệt; tạo ticket ngay và ghi nguồn/thời điểm.
2. Xác minh khách hàng, danh tính người yêu cầu, thẩm quyền và người dùng/địa điểm bị ảnh hưởng.
3. Phân loại Incident, Service Request, Problem, Change, Access, Security Event hoặc Task; không phân loại sai để né phê duyệt.
4. Liên kết khách hàng, dịch vụ, CI, địa điểm, danh mục, ảnh hưởng, khẩn cấp, ưu tiên và hồ sơ cha/liên quan.
5. Gán chủ sở hữu/hàng đợi; xác nhận tiếp nhận theo SLA đã ký; ghi hạn cập nhật tiếp theo.
6. Ghi triệu chứng, lỗi, tác động nghiệp vụ, thời điểm bắt đầu, phạm vi, thay đổi gần đây và bằng chứng chẩn đoán an toàn.
7. Áp dụng tri thức/runbook được duyệt; ghi hành động và kết quả vào work notes.
8. Theo dõi SLA/tuổi ticket; chuyển cấp trước vi phạm, khi ảnh hưởng tăng hoặc vượt thẩm quyền/kỹ năng.
9. Với trạng thái chờ, ghi lý do, chủ sở hữu phụ thuộc, thông báo khách hàng và lần theo dõi tiếp theo. Chỉ tạm dừng SLA theo quy tắc đã ký.
10. Ghi cách xử lý, workaround, xác thực, CI ảnh hưởng, thời gian xử lý và bằng chứng; thông báo kết quả.
11. Nhận xác nhận khách hàng hoặc chỉ áp dụng quy tắc tự động đóng đã ghi nhận; duy trì đường mở lại.
12. Liên kết sự cố lặp lại với Problem và công việc Production với Change đã duyệt.

## Kiểm soát và bằng chứng
Không đóng ticket khi thiếu xử lý/bằng chứng; không ghi thông tin xác thực trong ticket; mọi công việc phải truy vết được. KPI: độ đầy đủ ticket, tuân thủ phản hồi đầu tiên, tuổi backlog, chuyển nhóm, tỷ lệ mở lại. Hồ sơ: ticket ITSM, trao đổi, work log, CI/Change/Problem liên kết.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-010 — Vận hành Hằng ngày và Bàn giao Ca
Ngày / Ca / Trưởng ca bàn giao / nhận:  
Nhân sự và phạm vi hỗ trợ:  
Sự cố P1/P2 / Tác động / Người phụ trách / Cập nhật tiếp theo:  
SLA có nguy cơ / Ticket tồn lâu / Ticket chưa phân công:  
Cảnh báo monitoring / Ngoại lệ backup:  
Thay đổi / Bảo trì / Trạng thái hiện tại:  
Phê duyệt đang chờ / Phụ thuộc nhà cung cấp:  
Trao đổi với khách hàng:  
Hành động tiếp theo / Người phụ trách / Hạn:  
Xác nhận của ca nhận:

## Đầu vào và điều kiện tiên quyết
Kênh hỗ trợ được duyệt; ma trận danh tính/thẩm quyền khách hàng/người yêu cầu; danh mục dịch vụ; ma trận ưu tiên; sổ dịch vụ/CI; lịch và quy tắc đồng hồ SLA; nhóm xử lý; tri thức; liên hệ chuyển cấp.

## Cổng kết thúc
Chỉ đóng ticket khi phân loại, chủ sở hữu, lịch sử hành động, xử lý/hoàn thành, xác thực, trao đổi khách hàng và bằng chứng bắt buộc đã đầy đủ; công việc chưa xong phải tiếp tục mở hoặc chuyển giao với chủ sở hữu rõ ràng.
