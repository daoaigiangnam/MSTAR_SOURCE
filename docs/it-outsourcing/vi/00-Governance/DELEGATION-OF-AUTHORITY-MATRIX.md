# Ma trận Phân quyền và Thẩm quyền Phê duyệt

**Mã tài liệu:** MSTAR-ITOS-GOV-004 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo trình Ban quản lý phê duyệt  
**Chủ sở hữu:** Service Delivery / Governance | **Người phê duyệt:** Ban Điều hành

## 1. Mục đích
Xác định các cổng phê duyệt tối thiểu đối với công việc IT Outsourcing. Ma trận này chỉ là đường cơ sở theo vai trò. Người phê duyệt cụ thể, hạn mức tài chính, thẩm quyền phía khách hàng và phân quyền theo hợp đồng phải được cấu hình trong Ma trận Thẩm quyền của từng khách hàng và Ma trận Phân quyền doanh nghiệp (DoA).

## 2. Nguyên tắc thẩm quyền
1. Mỗi quy trình/hoạt động chỉ có một chủ sở hữu chịu trách nhiệm cuối cùng nội bộ; phê duyệt của khách hàng là cổng ủy quyền riêng.
2. Phải nhận phê duyệt trước khi thực hiện, ngoại trừ luồng khẩn cấp được quy định chính thức.
3. Thẩm quyền phê duyệt căn cứ vào văn bản ủy quyền, không suy diễn từ cấp bậc chức danh.
4. Người yêu cầu không được tự phê duyệt quyền truy cập đặc quyền của mình hoặc thay đổi rủi ro cao.
5. Người triển khai không được là người phê duyệt duy nhất đối với thay đổi Production rủi ro cao.
6. Không phê duyệt nào được cho phép công việc trái pháp luật, hợp đồng hoặc chính sách an toàn thông tin.
7. Bằng chứng phê duyệt phải xác định người duyệt, phạm vi, quyết định, thời điểm, điều kiện và ngày hết hạn nếu có.

## 3. Ma trận phê duyệt tối thiểu

| Quyết định / hoạt động | Chủ sở hữu quy trình nội bộ | Phê duyệt nội bộ bắt buộc | Cổng phê duyệt khách hàng | Bằng chứng |
|---|---|---|---|---|
| Theo đuổi cơ hội | Account Manager | Service Manager xác nhận khả năng cung cấp; Ban quản lý duyệt ngoại lệ chiến lược/thương mại | Khách hàng cấp quyền khảo sát khi cần | Quyết định đánh giá cơ hội |
| Cam kết phạm vi và mô hình dịch vụ | Service Manager | Service Director duyệt ngoại lệ năng lực/rủi ro | Chủ sở hữu dịch vụ/mua sắm được ủy quyền của khách hàng | Đường cơ sở phạm vi đã ký |
| Phê duyệt giải pháp và giá | Account Manager | Finance + người duyệt thương mại được ủy quyền; Ban quản lý nếu vượt hạn mức biên lợi nhuận/giá | Mua sắm/người ký của khách hàng chấp nhận đề xuất | FRM-021, đề xuất được duyệt |
| Ký hợp đồng/SOW | Account Manager | Người ký doanh nghiệp có thẩm quyền + rà soát Pháp chế | Người ký được ủy quyền của khách hàng | Thỏa thuận đã ký |
| Chấp nhận nghĩa vụ hợp đồng | Service Manager | Service Director duyệt ngoại lệ vận hành trọng yếu; Security/Privacy rà soát điều khoản liên quan | Chủ sở hữu dịch vụ phía khách hàng xác nhận trách nhiệm | FRM-022 |
| Cấp quyền cho nhân sự nhà cung cấp | Chủ sở hữu Security / IAM | Chủ hệ thống và quản lý trực tiếp; Security duyệt quyền đặc quyền | Chủ hệ thống/dữ liệu phía khách hàng | FRM-007, nhật ký truy cập |
| Chuyển hoặc xuất dữ liệu khách hàng | Chủ sở hữu dữ liệu / Security | Privacy/Security và chủ hợp đồng khi áp dụng | Chủ sở hữu dữ liệu khách hàng được ủy quyền | FRM-027 |
| Phê duyệt yêu cầu dịch vụ tiêu chuẩn | Service Desk Lead | Người duyệt điều kiện sử dụng theo danh mục | Quản lý/chủ hệ thống khách hàng nếu danh mục yêu cầu | Yêu cầu ITSM |
| Phê duyệt thay đổi Production thông thường | Change Manager | Chủ sở hữu rủi ro kỹ thuật / CAB theo lớp rủi ro | Thẩm quyền thay đổi phía khách hàng | FRM-012 |
| Phê duyệt thay đổi khẩn cấp | Incident/Change Manager | Người có thẩm quyền khẩn cấp được chỉ định; CAB rà soát hồi tố | Liên hệ khẩn cấp khách hàng nếu có thể liên lạc/yêu cầu theo hợp đồng | Hồ sơ thay đổi khẩn cấp |
| Tuyên bố sự cố nghiêm trọng | Incident Manager | Service Manager / người có thẩm quyền sự cố được chỉ định | Thông báo khách hàng; khách hàng quyết định các hành động nghiệp vụ | Dòng thời gian sự cố lớn |
| Kích hoạt khôi phục thảm họa | Backup/DR Owner | Service Director / người có thẩm quyền DR được chỉ định | Chủ sở hữu nghiệp vụ/dịch vụ khách hàng phê duyệt quyết định khôi phục nghiệp vụ | Hồ sơ kích hoạt DR |
| Chấp nhận rủi ro còn lại | Risk Owner | Ban quản lý trong khẩu vị rủi ro đã duyệt; tham vấn Security | Chủ sở hữu rủi ro khách hàng nếu ảnh hưởng tới rủi ro của khách hàng | FRM-008 / sổ ngoại lệ |
| Phê duyệt báo cáo KPI/SLA tháng | Service Manager | Xác thực dữ liệu độc lập khi khả thi | Chủ sở hữu dịch vụ khách hàng chấp nhận/tranh chấp theo hợp đồng | FRM-015/016/029 |
| Phê duyệt đối soát thanh toán | Service Manager | Finance xác thực và người duyệt thương mại có thẩm quyền duyệt điều chỉnh | Đầu mối thương mại khách hàng theo hợp đồng | FRM-028 |
| Phê duyệt năng lực nhân sự | Team Lead / Workforce Owner | Service Manager duyệt phân công khách hàng; Security xác nhận điều kiện truy cập | Khách hàng phê duyệt nếu yêu cầu nhân sự chỉ định/xác minh an ninh | FRM-023 |
| Phê duyệt nhà cung cấp/bên xử lý phụ | Supplier Owner | Procurement + Security/Privacy + Pháp chế khi áp dụng | Khách hàng chấp thuận nếu hợp đồng yêu cầu | FRM-024 |
| Phê duyệt Go-live dịch vụ | Service Manager | Service Director / thẩm quyền phát hành được ủy quyền | Chủ sở hữu dịch vụ khách hàng được ủy quyền | FRM-009 |
| Nghiệm thu bàn giao khi kết thúc | Exit/Transition Lead | Service Manager + Security + Finance khi liên quan | Khách hàng/bên cung cấp kế tiếp có thẩm quyền tiếp nhận | FRM-019/020 |
| Xác nhận thu hồi quyền truy cập | Security Owner | Người rà soát độc lập / Service Manager | Chủ hệ thống khách hàng xác nhận trạng thái truy cập phía khách hàng | FRM-007, log thu hồi |
| Phê duyệt phát hành khung | Framework Owner | Head of IT / Service Director và các chủ sở hữu kiểm soát liên quan | Thông thường không áp dụng; khách hàng nghiệm thu Service Pack riêng của mình | Phê duyệt phát hành |

## 4. Các lớp phê duyệt theo rủi ro
- **Lớp 1 — Thông thường / phê duyệt trước:** chỉ áp dụng cho thao tác rủi ro thấp, lặp lại, có trong danh mục và nằm trong phạm vi ủy quyền rõ ràng.
- **Lớp 2 — Thông thường có kiểm soát:** cần phê duyệt có hồ sơ của chủ sở hữu và, khi liên quan, phê duyệt khách hàng trước khi thực hiện.
- **Lớp 3 — Ảnh hưởng cao / đặc quyền / nhạy cảm:** cần rà soát độc lập, rà soát Security hoặc rủi ro kỹ thuật và phê duyệt khách hàng đúng thẩm quyền.
- **Lớp 4 — Khẩn cấp:** hành động giới hạn để bảo vệ hoặc khôi phục dịch vụ; sử dụng thẩm quyền khẩn cấp được chỉ định, ghi nhận lý do và rà soát hồi tố trong thời hạn do Ban quản lý quy định.

Phân loại rủi ro và hạn mức phê duyệt phải được quy định trong DoA doanh nghiệp và Ma trận Thẩm quyền khách hàng. Tiêu chuẩn này không tự đặt ra hạn mức tiền hoặc thời hạn rà soát khẩn cấp.

## 5. Trường bắt buộc của Ma trận Thẩm quyền khách hàng
Mã khách hàng; pháp nhân; người phê duyệt được chỉ định; chức danh/vai trò; người dự phòng; thông tin liên hệ và kênh đã xác minh; hệ thống/dịch vụ; loại hành động; hạn mức phê duyệt; thẩm quyền ngoài giờ; ngày hiệu lực; ngày hết hạn; nguồn bằng chứng; ngày xác thực gần nhất; chủ sở hữu.

## 6. Thay thế và vắng mặt
Mỗi người phê duyệt trọng yếu phải có người thay thế được chỉ định và thời hạn hiệu lực. Việc ủy quyền phải bằng văn bản, có phạm vi và có thể thu hồi. Nhóm dịch vụ không được xem email/chat không có phản hồi là phê duyệt.

## 7. Xử lý ngoại lệ
Ngoại lệ phải nêu quyết định cần có, lý do, tác động tới khách hàng/dịch vụ, rủi ro, kiểm soát bù trừ, người phê duyệt có thẩm quyền, ngày hết hạn, người khắc phục và bằng chứng. Ngoại lệ không được miễn trừ nghĩa vụ pháp lý hoặc ghi đè điều khoản khách hàng đã ký nếu chưa có sửa đổi chính thức.

## 8. Rà soát và bảo đảm
Rà soát khi tiếp nhận khách hàng, gia hạn hợp đồng, thay đổi vai trò, xảy ra sự cố lớn, có phát hiện kiểm toán và tối thiểu hằng năm. Lấy mẫu kiểm tra phê duyệt trái thẩm quyền, tự phê duyệt, ủy quyền hết hạn, thiếu phê duyệt khách hàng và thiếu rà soát sau sự kiện.
