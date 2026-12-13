# Theo dõi Chất lượng và Phát hành Khung

**Khung:** Khung Quản lý Dịch vụ Thuê ngoài CNTT MSTAR  
**Branch:** `docs/it-outsourcing-service-management`  
**Trạng thái:** Dự thảo để rà soát có kiểm soát — chưa được phê duyệt Production  
**Cập nhật lần cuối:** 2026-12-13

## 1. Tiến độ công việc

| Gói công việc | Phạm vi | Trạng thái | Bằng chứng |
|---|---|---|---|
| WP-01 Đường cơ sở vòng đời | 5 giai đoạn vòng đời và 26 mã quy trình | Hoàn thành ở mức tài liệu nền | Master Process Register |
| WP-02 Thư viện SOP | 26 SOP độc lập và các bộ SOP theo giai đoạn | Hoàn thành bản dự thảo đầu tiên; tiếp tục mở rộng và rà soát có mục tiêu | SOP/Processes |
| WP-03 Sơ đồ quy trình | 26 lưu đồ cấp quy trình | Đã xác minh số lượng | SOP/11-PROCESS-LEVEL-FLOWCHARTS.md |
| WP-04 Biểu mẫu và hồ sơ | FRM-001 đến FRM-020 | Đã xác minh 20 mã biểu mẫu duy nhất | 06-Templates |
| WP-05 Mô hình vận hành | Các tower B2P/B2C và thang vai trò L1-L6 | Hoàn thành bản dự thảo | SERVICE-LINE-OPERATING-MODEL.md |
| WP-06 Tiêu chuẩn liên chức năng | Hợp đồng, nhân lực, an toàn thông tin, tài chính, công cụ/bằng chứng, KPI và bảo đảm | Đã bổ sung và lập chỉ mục các tài liệu dự thảo | Các thư mục Governance, 04, 07, 09 |
| WP-07 Kiểm soát phát hành | Lộ trình, checklist sẵn sàng 30 mục và 15 kịch bản nghiệm thu | Hoàn thành dự thảo; đang chờ bằng chứng thực thi | IMPLEMENTATION-CHECKLIST.md và IMPLEMENTATION-ACCEPTANCE-TEST-PLAN.md |
| WP-08 Đảm bảo chất lượng | Xác thực liên kết, tính nhất quán quy trình, rà soát vai trò/phê duyệt, kiểm thử mẫu | Hoàn thành kiểm toán cấu trúc; còn chờ xác thực vận hành | Tracker này và các phát hiện rà soát |

## 2. Số liệu cấu trúc đã xác minh

- 26 file SOP độc lập: PRE 5, ONB 5, OPS 9, GOV 4, EXT 3.
- 26 phần lưu đồ cấp quy trình.
- 30 mã biểu mẫu duy nhất (FRM-001 đến FRM-030), bao gồm 10 biểu mẫu kiểm soát mở rộng.
- 30 mục checklist sẵn sàng phát hành.
- 15 kịch bản nghiệm thu triển khai.

Các số liệu chỉ xác nhận sự hiện diện của tài liệu, không chứng minh hiệu quả vận hành, nghiệm thu khách hàng hoặc phê duyệt của Ban quản lý.

## 3. Kết quả kiểm toán chất lượng cấu trúc

- Đã kiểm tra 26/26 SOP độc lập về điều kiện kích hoạt, đầu vào/điều kiện tiên quyết, RACI, quy trình thực hiện, kiểm soát, bằng chứng, KPI/chỉ số, biểu mẫu liên quan, SLA/mục tiêu, chuyển cấp và cổng kết thúc.
- 26/26 phần lưu đồ cấp quy trình khớp với 26 mã quy trình.
- 26/26 liên kết SOP trực tiếp trong Master Process Register trỏ tới file hiện hữu.
- 26/26 SOP quy trình có mục biểu mẫu/hồ sơ liên quan; bảng ánh xạ quy trình-biểu mẫu tham chiếu danh mục FRM-001 đến FRM-030.
- Kiểm tra RACI cấp quy trình: mỗi dòng có đúng một A nội bộ; phê duyệt phía khách hàng được nhận diện riêng bằng A*.
- Các cổng phê duyệt RACI cấp cao đối với ký hợp đồng, truy cập khách hàng, thay đổi ảnh hưởng khách hàng, chấp nhận rủi ro và đóng dịch vụ đã được hiệu chỉnh và kiểm tra lại.

Đây là các kiểm tra cấu trúc repository/tài liệu. Chúng không thay thế pilot với khách hàng thực tế, kiểm thử an toàn thông tin, xác thực của Finance, rà soát pháp lý hoặc phê duyệt quản lý bằng văn bản.

## 4. Công việc chất lượng còn mở

1. Hoàn tất xác thực tham chiếu chéo cho mọi liên kết Markdown trong khung.
2. Xác thực tất cả cổng phê duyệt theo Ma trận Phân quyền và Ma trận Thẩm quyền riêng của khách hàng.
3. Rà soát từng SOP trong 26 SOP theo tiêu chuẩn: điều kiện kích hoạt, phạm vi, RACI, đầu vào, bước thực hiện, phê duyệt, kiểm soát, ngoại lệ, SLA/OLA, bằng chứng, KPI và cổng kết thúc.
4. Đối chiếu trách nhiệm RACI và thẩm quyền phê duyệt được ủy quyền; xác nhận mỗi quy trình chỉ có một chủ sở hữu chịu trách nhiệm cuối cùng nội bộ.
5. Đối chiếu mọi tham chiếu FRM trong SOP với trường dữ liệu thực tế và chủ sở hữu biểu mẫu.
6. Xác nhận công thức chỉ số, quy tắc múi giờ/lịch và trường hợp loại trừ theo hợp đồng khách hàng trước khi sử dụng.
7. Thực hiện kiểm thử pilot theo kịch bản và đính kèm bằng chứng.
8. Nhận phê duyệt của chủ sở hữu quy trình, Security, Finance, Service Delivery và Ban điều hành.

## 5. Tiêu chí quyết định phát hành

Chưa được phát hành Production cho đến khi các kiểm thử nghiệm thu trọng yếu đạt, rủi ro cao được xử lý hoặc chấp nhận chính thức, chủ sở hữu/người phê duyệt cụ thể được phân công, đường cơ sở riêng của khách hàng được duyệt, hệ thống vận hành được cấu hình, năng lực nhân sự có bằng chứng và Ban quản lý ký quyết định phát hành.

## 6. Nhật ký thay đổi

| Ngày | Thay đổi |
|---|---|
| 2026-12-13 | Bổ sung tiêu chuẩn liên chức năng, mở rộng triển khai và checklist phát hành, liên kết 26 SOP độc lập với biểu mẫu/bằng chứng, thêm FRM-021 đến FRM-030, ánh xạ từng SOP tới biểu mẫu/bằng chứng, mở rộng sáu SOP ngắn, bổ sung Ma trận Phân quyền và chuẩn hóa điều hướng SOP. |

## 7. Xác minh repository gần nhất

- So sánh branch với `main`: **ahead 202 commits, behind 0**.
- Số file thay đổi trong phép so sánh: **110**.
- Liên kết SOP trực tiếp trong Process Register: **26/26 hợp lệ**.
- RACI cấp quy trình: **26/26 dòng có đúng một A nội bộ**; A* là phê duyệt bên ngoài được tách riêng.
- RACI cấp cao: kiểm tra cổng phê duyệt đạt với tất cả các hoạt động.
- Chưa tạo Pull Request và chưa merge vào `main`.

## 8. Phân loại phát hành hiện tại

**Đường cơ sở tài liệu:** hoàn chỉnh về cấu trúc để đưa vào rà soát quản lý có kiểm soát.  
**Pilot vận hành:** chưa thực hiện; phải đính kèm kết quả kiểm thử sau khi chọn khách hàng/dịch vụ thực tế.  
**Phát hành Production:** đang bị chặn cho đến khi phân công vai trò cụ thể, ánh xạ hợp đồng/SLA và thẩm quyền theo khách hàng, cấu hình công cụ, bằng chứng năng lực, rà soát Security/Privacy/Finance/Legal khi áp dụng, nghiệm thu pilot và phê duyệt điều hành được hoàn tất.
