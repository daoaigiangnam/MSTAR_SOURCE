# Theo dõi Chất lượng và Phát hành Khung

**Khung:** Quản lý Dịch vụ Thuê ngoài CNTT MSTAR  
**Branch:** docs/it-outsourcing-service-management  
**Trạng thái:** Dự thảo để rà soát có kiểm soát — chưa phê duyệt Production  
**Cập nhật:** 2026-12-13

## 1. Tiến độ công việc
| Gói công việc | Phạm vi | Trạng thái | Bằng chứng |
|---|---|---|---|
| WP-01 Baseline vòng đời | 5 giai đoạn, 26 mã quy trình | Hoàn thành baseline tài liệu | Master Process Register |
| WP-02 Thư viện SOP | 26 SOP độc lập và SOP theo giai đoạn | Bản dự thảo đầu tiên hoàn tất; rà soát/mở rộng mục tiêu đang tiếp tục | SOP/Processes |
| WP-03 Sơ đồ quy trình | 26 lưu đồ cấp quy trình | Đã kiểm đếm | SOP/11-PROCESS-LEVEL-FLOWCHARTS.md |
| WP-04 Biểu mẫu và hồ sơ | FRM-001 đến FRM-030 | 30 mã biểu mẫu đã xác minh | 06-Templates |
| WP-05 Mô hình vận hành | Tower B2P/B2C và cấp vai trò L1-L6 | Bản dự thảo hoàn tất | SERVICE-LINE-OPERATING-MODEL.md |
| WP-06 Chuẩn liên chức năng | Hợp đồng, nhân lực, Security, Finance, tooling/evidence, KPI và assurance | Đã thêm và lập chỉ mục bản dự thảo | Governance, 04, 07, 09 |
| WP-07 Kiểm soát phát hành | Roadmap, checklist 30 mục, 15 kịch bản nghiệm thu | Bản dự thảo hoàn tất; chờ bằng chứng thực thi | Implementation Checklist và Acceptance Test Plan |
| WP-08 Đảm bảo chất lượng | Kiểm tra link, tính nhất quán, vai trò/phê duyệt, lấy mẫu | Kiểm tra cấu trúc hoàn tất; xác thực vận hành còn chờ | Tracker và review findings |
| WP-09 Việt hóa | Bản tiếng Việt cho governance, lifecycle, SOP, biểu mẫu và lưu đồ | Đã tạo bản dịch; đang kiểm tra đối chiếu/liên kết | Thư mục vi/ |

## 2. Số lượng cấu trúc đã xác minh
- 26 SOP độc lập: PRE 5, ONB 5, OPS 9, GOV 4, EXT 3.
- 26 lưu đồ cấp quy trình.
- 30 mã biểu mẫu FRM-001 đến FRM-030.
- 30 mục checklist sẵn sàng phát hành.
- 15 kịch bản kiểm thử nghiệm thu.
- 26/26 lưu đồ cấp quy trình đã có phiên bản tiếng Việt; 26 sơ đồ Mermaid đã dịch nhãn, nhánh quyết định và nội dung nút.
- 5 lưu đồ vòng đời lớn đã được Việt hóa, giữ nguyên logic và cấu trúc Mermaid.
- 110/110 tài liệu nguồn có bản tiếng Việt tương ứng theo cấu trúc thư mục.

Số lượng xác nhận sự hiện diện tài liệu, không chứng minh hiệu quả vận hành, khách hàng nghiệm thu hoặc Ban quản lý phê duyệt.

## 3. Kết quả kiểm tra chất lượng cấu trúc
- 26/26 SOP độc lập đã kiểm tra trigger, inputs/prerequisites, RACI, procedure, controls, evidence, KPI/measure, related forms, SLA/target, escalation và exit gate.
- 26/26 phần lưu đồ khớp mã quy trình.
- 26/26 link SOP trực tiếp trong Master Process Register trỏ tới file tồn tại.
- 26/26 SOP có mục biểu mẫu/hồ sơ liên quan; process-to-form map tham chiếu FRM-001 đến FRM-030.
- RACI cấp quy trình: đúng một A nội bộ trên mỗi dòng; phê duyệt khách hàng tách riêng A*.
- Các cổng phê duyệt RACI cấp cao đã được sửa và kiểm tra lại.

Đây là kiểm tra cấu trúc repository/tài liệu; không thay thế pilot khách hàng thực tế, kiểm thử Security, xác thực Finance, Legal review hoặc phê duyệt quản lý có chữ ký.

## 4. Công việc chất lượng còn mở
1. Kiểm tra mọi liên kết Markdown trong toàn framework.
2. Xác thực các cổng phê duyệt với Ma trận Phân quyền và Ma trận Thẩm quyền khách hàng.
3. Rà soát từng SOP theo chuẩn: trigger, scope, RACI, input, steps, approval, controls, exception, SLA/OLA, evidence, KPI và exit gate.
4. Đối soát RACI/thẩm quyền; xác nhận mỗi quy trình có một Process Owner A nội bộ.
5. Đối chiếu mọi FRM reference trong SOP với trường biểu mẫu và owner.
6. Xác nhận công thức KPI, timezone/calendar và exclusions với hợp đồng khách hàng trước sử dụng.
7. Thực hiện pilot scenario test và đính kèm evidence.
8. Nhận phê duyệt Process Owner, Security, Finance, Service Delivery và Ban quản lý.

## 5. Tiêu chí quyết định phát hành
Production release bị chặn cho đến khi critical acceptance tests đạt, rủi ro High được xử lý/chấp nhận chính thức, owner/approver cụ thể được phân công, baseline khách hàng được duyệt, hệ thống vận hành được cấu hình, năng lực nhân sự có bằng chứng và Ban quản lý ký quyết định release.

## 6. Nhật ký thay đổi
| Ngày | Thay đổi |
|---|---|
| 2026-12-13 | Thêm chuẩn liên chức năng, checklist rollout/release, ánh xạ 26 SOP độc lập tới biểu mẫu/bằng chứng, FRM-021 đến FRM-030, mở rộng SOP, Ma trận Phân quyền và chuẩn hóa điều hướng. |
| 2026-12-13 | Tạo thư mục tiếng Việt cho governance, quy trình vòng đời, 26 SOP độc lập, biểu mẫu, KPI, training/audit, lưu đồ và tài liệu triển khai. |

## 7. Xác minh repository gần nhất
- So sánh branch với main: branch ahead 202 commits, behind 0 (số liệu ở lần kiểm tra trước khi hoàn tất Việt hóa).
- Link trực tiếp SOP trong Process Register: 26/26 hợp lệ tại lần kiểm tra cấu trúc.
- RACI quy trình: 26/26 dòng có đúng một A nội bộ.
- Chưa tạo Pull Request và chưa merge vào main.

## 8. Phân loại phát hành hiện tại
**Baseline tài liệu:** hoàn thành về cấu trúc để rà soát quản lý có kiểm soát.  
**Bản tiếng Việt:** 110/110 file nguồn đã có bản tương ứng trong thư mục vi; 26/26 sơ đồ quy trình và 5 sơ đồ vòng đời đã được Việt hóa. Cần rà soát ngôn ngữ/thuật ngữ bởi Process Owner trước khi phê duyệt chính thức.  
**Pilot vận hành:** chưa thực hiện; phải đính kèm kết quả sau khi chọn khách hàng/dịch vụ.  
**Production release:** bị chặn cho đến khi phân công người thật, ánh xạ hợp đồng/SLA/thẩm quyền, cấu hình công cụ, có bằng chứng năng lực, Security/Privacy/Finance/Legal review, pilot acceptance và phê duyệt điều hành.
