# EXT-01 — Chấm dứt Hợp đồng và Lập kế hoạch Kết thúc Dịch vụ

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-EXT-01-SOP-001 |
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

## RACI
| Hoạt động | Account Manager | Service Manager / Exit Manager | Technical Lead | Security/Privacy | Customer Owner |
|---|---|---|---|---|---|
| Xác thực thông báo/điều khoản | A/R | C | I | C | C |
| Lập kế hoạch kết thúc | C | A/R | R | R | C |
| Phê duyệt chuyển giao/cutover | C | R | C | C | A |
| Phê duyệt xử lý dữ liệu | C | R | I | A/R | A* |

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Thông báo chấm dứt] --> B[Xác thực hợp đồng và chỉ định Exit Manager]
 B --> C[Kiểm kê phạm vi chuyển giao và nghĩa vụ]
 C --> D[Lập kế hoạch cutover, liên tục dịch vụ và xử lý dữ liệu]
 D --> E[Nhận phê duyệt nội bộ và khách hàng]
 E --> F[Thực hiện kế hoạch kết thúc]
```

## Đầu vào và luồng
Hợp đồng, thông báo, kiểm kê dịch vụ, quyền sở hữu tài sản/dữ liệu, ticket/change/risk còn mở, điều khoản nhà cung cấp, nghĩa vụ lưu giữ và thông tin bên tiếp nhận. Luồng: Thông báo → xác thực điều khoản → chỉ định Exit Owner → xác định luồng công việc → thống nhất cutover/chuyển giao → duyệt kế hoạch kết thúc.

## Quy trình
1. Đăng ký ngày thông báo, ngày chấm dứt hiệu lực, thời hạn thông báo, quyền gia hạn/chấm dứt, phí và hỗ trợ kết thúc.
2. Nhờ chủ sở hữu Legal/Privacy/Finance đủ chuyên môn diễn giải nghĩa vụ, lưu giữ/xóa dữ liệu, IP, license và trách nhiệm.
3. Chỉ định Exit Manager, người quyết định phía khách hàng, nhà cung cấp tiếp nhận/đầu mối insourcing và chủ sở hữu từng luồng công việc.
4. Kiểm kê dịch vụ, địa điểm, người dùng, tài sản, cấu hình, sơ đồ, dữ liệu, license, tài khoản, nhà cung cấp, Incident/Problem/Change/risk và báo cáo đang mở.
5. Xác định phạm vi chuyển giao, quyền sở hữu, đích được phép, định dạng, mã hóa, phương thức chuyển và bằng chứng nghiệm thu.
6. Lập kế hoạch chạy song song, cửa sổ cutover, freeze, rollback/dự phòng, truyền thông và thẩm quyền quyết định.
7. Sắp xếp trình tự thu hồi truy cập để duy trì liên tục an toàn; không thu hồi quyền vận hành trước cutover đã duyệt trừ nhu cầu khẩn cấp/Security.
8. Xác định trả dữ liệu, lưu giữ, legal hold và ủy quyền xóa; không tự ý tiêu hủy dữ liệu.
9. Thống nhất lịch, phụ thuộc, chi phí, phối hợp nhà cung cấp và hỗ trợ kết thúc.
10. Rà soát rủi ro và nhận phê duyệt kế hoạch kết thúc từ khách hàng/nội bộ.

## Kiểm soát và bằng chứng
Không tự ý xóa dữ liệu hoặc thu hồi truy cập quá sớm; bảo toàn audit trail và phân tách dữ liệu khách hàng. Bằng chứng: thông báo chấm dứt, rà soát hợp đồng, kế hoạch kết thúc, kiểm kê, phê duyệt và trao đổi. KPI: mốc kết thúc đúng hạn, nghĩa vụ chưa xử lý tại ngày kết thúc.

## Phê duyệt
Process Owner [Chờ] | Người rà soát [Chờ] | Người phê duyệt [Chờ] | Ngày hiệu lực [Chờ].  
Điều kiện sử dụng: phê duyệt SOP, cấu hình phạm vi/thẩm quyền/SLA khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự trước vận hành.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-019 — Checklist Kết thúc Dịch vụ
Thông báo chấm dứt / Điều khoản hợp đồng / Ngày hiệu lực:  
Exit Manager / Chủ sở hữu bên tiếp nhận:  
Kiểm kê dịch vụ / tài sản / cấu hình / dữ liệu / tri thức:  
Quyền chuyển giao / Phân loại / Phương thức an toàn:  
Ticket / thay đổi / rủi ro / nhà cung cấp còn mở:  
Manifest bàn giao / Bằng chứng toàn vẹn:  
Hướng dẫn runbook / Bên nhận nghiệm thu:  
Kiểm kê truy cập / Thu hồi / Xoay vòng bí mật:  
Thẩm quyền trả / lưu / xóa dữ liệu:  
Đối soát tài sản / license / nhà cung cấp / tài chính:  
Ngoại lệ / Nghĩa vụ còn lại / Người phụ trách:

### FRM-022 — Sổ Đăng ký Nghĩa vụ Hợp đồng
Mã nghĩa vụ / tham chiếu hợp đồng và điều khoản:  
Nội dung nghĩa vụ / Loại nghĩa vụ: Phạm vi / SLA / An toàn thông tin / Quyền riêng tư / Thương mại / Báo cáo / Kết thúc:  
Chủ sở hữu phía nhà cung cấp / khách hàng / người phê duyệt:  
Điều kiện kích hoạt / Hạn / Tần suất:  
Mã quy trình / SOP / mục danh mục dịch vụ:  
Hệ thống hồ sơ chính thức / Bằng chứng yêu cầu:  
Hệ quả khi không thực hiện / Chuyển cấp:  
Trạng thái / Ngoại lệ / Chấp nhận rủi ro / Ngày hết hạn:  
Lần rà soát gần nhất / Rà soát tiếp theo / Lịch sử thay đổi:


FRM-019 — Checklist Kết thúc Khách hàng; FRM-022 — Sổ Nghĩa vụ Hợp đồng; kế hoạch kết thúc đã duyệt.

## Điều kiện kích hoạt và đầu vào
Thông báo chấm dứt/không gia hạn; hết hạn hợp đồng; giảm dịch vụ trọng yếu; quyết định kết thúc của nhà cung cấp/khách hàng hoặc chuyển sang nhà cung cấp khác đã duyệt.

## Cổng kết thúc
Lập kế hoạch hoàn tất khi thông báo/nghĩa vụ hợp đồng được xác thực, chủ sở hữu từng luồng và bên nhận được xác nhận, luồng dữ liệu/tài sản/truy cập có kế hoạch, cutover/rollback được định nghĩa và phê duyệt khách hàng/nội bộ đã ghi nhận.

## Chuyển cấp và ngoại lệ
Chuyển cấp tranh chấp quyền chấm dứt/thông báo, quyền sở hữu dữ liệu chưa rõ, legal hold, thiếu bên nhận, chi phí kết thúc trọng yếu, cutover không an toàn, nhà cung cấp từ chối hoặc rủi ro liên tục tới Account Manager, Legal/Privacy, Service Director và thẩm quyền hợp đồng khách hàng. Không xóa dữ liệu hoặc thu hồi truy cập trọng yếu ngoài trình tự kết thúc đã duyệt.
