# OPS-01 — Quản lý Service Desk và Ticket

**Mã tài liệu:** MSTAR-ITOS-OPS-01-SOP-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
**Chủ sở hữu:** Theo RACI quy trình và Service Pack khách hàng.  
**Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI cấp quy trình](../06-PROCESS-RACI-MATRIX.md)

**Mục đích/điều kiện kích hoạt:** tạo một hồ sơ có thể truy vết cho mọi tương tác hỗ trợ, sự kiện hoặc yêu cầu. RACI: Service Desk Lead A; Service Desk Analyst R; nhóm xử lý R; Service Manager C; người yêu cầu/khách hàng I/C.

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

## Biểu mẫu và hồ sơ liên quan
FRM-010 — Vận hành Hằng ngày và Bàn giao Ca; ticket ITSM và hồ sơ trao đổi có thẩm quyền.

## Đầu vào và điều kiện tiên quyết
Kênh hỗ trợ được duyệt; ma trận danh tính/thẩm quyền khách hàng/người yêu cầu; danh mục dịch vụ; ma trận ưu tiên; sổ dịch vụ/CI; lịch và quy tắc đồng hồ SLA; nhóm xử lý; tri thức; liên hệ chuyển cấp.

## Cổng kết thúc
Chỉ đóng ticket khi phân loại, chủ sở hữu, lịch sử hành động, xử lý/hoàn thành, xác thực, trao đổi khách hàng và bằng chứng bắt buộc đã đầy đủ; công việc chưa xong phải tiếp tục mở hoặc chuyển giao với chủ sở hữu rõ ràng.
