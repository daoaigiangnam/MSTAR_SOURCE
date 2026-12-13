# Theo dõi Chất lượng và Phát hành Khung

**Khung:** Quản lý Dịch vụ Thuê ngoài CNTT MSTAR  
**Branch:** docs/it-outsourcing-service-management  
**Trạng thái:** Dự thảo để rà soát có kiểm soát — chưa phê duyệt Production  
**Cập nhật:** 2026-12-13

## 1. Tiến độ công việc
| Gói công việc | Phạm vi | Trạng thái | Bằng chứng |
|---|---|---|---|
| WP-01 Baseline vòng đời | 5 giai đoạn, 26 mã quy trình | Hoàn thành baseline tài liệu | Master Process Register |
| WP-02 Thư viện SOP | 26 SOP độc lập theo mẫu kiểm soát ISO nội bộ, có nội dung/luồng/biểu mẫu tích hợp | 26/26 có bảng kiểm soát tài liệu, mã riêng theo quy trình, điều khoản hồ sơ/CAPA/đào tạo/rà soát/cổng phát hành, Mermaid và FRM áp dụng; rà soát ngữ nghĩa còn mở | SOP/Processes và ISO-SOP-CONTROLLED-TEMPLATE.md |
| WP-03 Sơ đồ quy trình | 26 lưu đồ cấp quy trình | 26/26 lưu đồ đã đặt trực tiếp trong SOP tương ứng; danh mục tổng hợp giữ vai trò phụ lục | SOP/Processes và SOP/11-PROCESS-LEVEL-FLOWCHARTS.md |
| WP-04 Biểu mẫu và hồ sơ | FRM-001 đến FRM-030 | 30 mã master; toàn văn biểu mẫu liên quan đã nhúng trong từng SOP để sao chép | 06-Templates và SOP/Processes |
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
- 26/26 SOP có sơ đồ Mermaid ngay trong file SOP.
- 26/26 SOP có mục **Biểu mẫu áp dụng – bản tích hợp để sao chép**, gồm toàn văn các FRM mà quy trình tham chiếu; biểu mẫu có metadata hồ sơ chung và hướng dẫn không lưu bí mật.
- 26/26 SOP có bảng kiểm soát tài liệu; mã tài liệu đã được xác minh theo đúng mã quy trình PRE/ONB/OPS/GOV/EXT, không trùng trong mẫu kiểm tra.
- 26/26 SOP có các điều khoản kiểm soát hồ sơ, sai lệch/CAPA, năng lực/đào tạo, rà soát thay đổi và điều kiện phát hành.
- Danh mục FRM tập trung được giữ làm bản master; SOP không yêu cầu nhân viên mở file mẫu riêng để thao tác.
- RACI cấp quy trình: đúng một A nội bộ trên mỗi dòng; phê duyệt khách hàng tách riêng A*.
- Các cổng phê duyệt RACI cấp cao đã được sửa và kiểm tra lại.

Đây là kiểm tra cấu trúc repository/tài liệu; không thay thế pilot khách hàng thực tế, kiểm thử Security, xác thực Finance, Legal review hoặc phê duyệt quản lý có chữ ký.

## 4. Công việc chất lượng còn mở

**Lưu ý sau chuẩn hóa mẫu ISO:** việc xác minh hiện tại là kiểm tra cấu trúc và sự hiện diện của các trường kiểm soát trên 26 SOP. Chưa phải đánh giá ngữ nghĩa từng bước, tính đầy đủ của mọi tiêu chí chấp nhận, tính nhất quán từng RACI, đối chiếu từng trường FRM với bản master hoặc đánh giá phù hợp ISO độc lập.
1. Kiểm tra mọi liên kết Markdown trong toàn framework.
2. Xác thực các cổng phê duyệt với Ma trận Phân quyền và Ma trận Thẩm quyền khách hàng.
3. Rà soát từng SOP theo chuẩn: trigger, scope, RACI, input, steps, approval, controls, exception, SLA/OLA, evidence, KPI và exit gate.
4. Đối soát RACI/thẩm quyền; xác nhận mỗi quy trình có một Process Owner A nội bộ.
5. Đối chiếu định kỳ bản FRM master với bản nhúng trong từng SOP, bảo đảm đồng bộ phiên bản, trường dữ liệu và owner.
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
| 2026-12-13 | Chuẩn hóa 26 SOP độc lập theo nguyên tắc self-contained: tích hợp sơ đồ Mermaid và toàn văn FRM áp dụng trong chính SOP; cập nhật tiêu chuẩn quản trị SOP, README và tracker. |
| 2026-12-13 | Áp dụng mẫu kiểm soát tài liệu theo thông lệ ISO cho 26 SOP: bổ sung metadata kiểm soát, điều khoản quản lý hồ sơ, sai lệch/CAPA, năng lực/đào tạo, rà soát thay đổi và cổng phát hành; tạo mẫu SOP kiểm soát dùng chung. Đã xác minh cấu trúc 26/26; semantic audit và phê duyệt vẫn mở. |

## 7. Xác minh repository gần nhất
- So sánh branch với main: branch ahead 202 commits, behind 0 (số liệu ở lần kiểm tra trước khi hoàn tất Việt hóa).
- Link trực tiếp SOP trong Process Register: 26/26 hợp lệ tại lần kiểm tra cấu trúc.
- RACI quy trình: 26/26 dòng có đúng một A nội bộ.
- Chưa tạo Pull Request và chưa merge vào main.

## 8. Phân loại phát hành hiện tại
**Baseline tài liệu:** hoàn thành về cấu trúc để rà soát quản lý có kiểm soát.  
**Bản tiếng Việt:** 110/110 file nguồn có bản tương ứng trong thư mục vi; 26/26 SOP đã tích hợp luồng Mermaid và biểu mẫu áp dụng để sao chép; 5 sơ đồ vòng đời đã được Việt hóa. Rà soát ngữ nghĩa, đồng bộ FRM master và thuật ngữ vẫn cần Process Owner thực hiện trước phê duyệt chính thức. Cần rà soát ngôn ngữ/thuật ngữ bởi Process Owner trước khi phê duyệt chính thức.  
**Pilot vận hành:** chưa thực hiện; phải đính kèm kết quả sau khi chọn khách hàng/dịch vụ.  
**Production release:** bị chặn cho đến khi phân công người thật, ánh xạ hợp đồng/SLA/thẩm quyền, cấu hình công cụ, có bằng chứng năng lực, Security/Privacy/Finance/Legal review, pilot acceptance và phê duyệt điều hành.

| 2026-12-13 | Chuẩn hóa hình thức kiểm soát 26/26 SOP theo thông lệ ISO: bảng kiểm soát tài liệu, trạng thái chưa hiệu lực, điều khoản kiểm soát hồ sơ, sai lệch/CAPA, năng lực/đào tạo, rà soát thay đổi và cổng phát hành; bổ sung mẫu SOP kiểm soát dùng chung. Chưa hoàn tất đánh giá ngữ nghĩa hoặc phê duyệt ban hành. |
