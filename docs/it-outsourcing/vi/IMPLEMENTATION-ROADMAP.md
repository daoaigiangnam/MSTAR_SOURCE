# Lộ trình Triển khai Khung IT Outsourcing

## 1. Phương pháp áp dụng

Triển khai các kiểm soát theo từng lớp. Khung hiện là đường cơ sở dự thảo; chỉ trở thành mô hình vận hành chính thức sau khi hoàn tất phân công chủ sở hữu, đối chiếu hợp đồng, công cụ, đào tạo và phê duyệt.

## 2. Các luồng công việc

| Luồng | Sản phẩm bàn giao | Tiêu chí hoàn tất |
|---|---|---|
| W1 Quản trị | Chính sách, mô hình vai trò, sổ quy trình, phân quyền, kiểm soát tài liệu | Ban quản lý phê duyệt mô hình quản trị |
| W2 Đường cơ sở khách hàng | Hồ sơ khách hàng, danh mục dịch vụ, phạm vi, liên hệ, SLA và ma trận thẩm quyền | Mỗi khách hàng pilot có một Service Pack hoàn chỉnh được phê duyệt |
| W3 Chuyển đổi | Bàn giao, khảo sát, sổ truy cập, CMDB, rủi ro/khoảng trống và Go-live | Khách hàng pilot vượt qua cổng Go-live |
| W4 Vận hành ITSM | Tiếp nhận, phân loại ticket, mức ưu tiên, sự cố, yêu cầu, vấn đề, thay đổi và chuyển cấp | Ticket và phê duyệt có thể truy vết |
| W5 Vận hành kỹ thuật | SOP giám sát, bảo trì, sao lưu/khôi phục, truy cập và an toàn thông tin | Bằng chứng được tạo đúng lịch |
| W6 Quản trị | Từ điển KPI, báo cáo tháng, rà soát dịch vụ, sổ rủi ro và cải tiến | Hoàn thành kỳ rà soát dịch vụ đầu tiên với dữ liệu đã xác thực |
| W7 Sẵn sàng kết thúc | Kế hoạch kết thúc, bàn giao, thu hồi quyền và biểu mẫu đóng | Hoàn thành diễn tập trên bàn cho tình huống kết thúc |
| W8 Đảm bảo | Đào tạo, lấy mẫu kiểm toán, hành động khắc phục và rà soát | Các phát hiện có người phụ trách và bằng chứng đóng |

## 3. Trình tự triển khai khuyến nghị

1. Xác nhận nhà bảo trợ cấp điều hành, Service Manager và toàn bộ chủ sở hữu quy trình.
2. Chọn một khách hàng pilot có phạm vi dịch vụ ở mức có thể quản lý.
3. Đối chiếu khung với hợp đồng, quyền riêng tư, an toàn thông tin, pháp lý và quy định riêng của khách hàng.
4. Cấu hình hồ sơ khách hàng, liên hệ được ủy quyền, danh mục dịch vụ, SLA và workflow ticket.
5. Hoàn tất tiếp nhận và thiết lập đường cơ sở môi trường.
6. Chạy pilot có kiểm soát; lấy mẫu ticket, thay đổi, truy cập và hồ sơ bảo trì.
7. Rà soát chất lượng dữ liệu KPI và báo cáo dịch vụ với khách hàng.
8. Khắc phục khoảng trống, phê duyệt phát hành vận hành và triển khai cho khách hàng khác.
9. Thực hiện bảo đảm định kỳ và rà soát khung hằng năm.

## 4. Danh sách công việc triển khai

| Mã | Ưu tiên | Công việc | Vai trò phụ trách | Bằng chứng |
|---|---|---|---|---|
| IMP-001 | Nghiêm trọng | Bổ nhiệm nhà bảo trợ cấp điều hành và chủ sở hữu khung | Ban quản lý | Quyết định bổ nhiệm |
| IMP-002 | Nghiêm trọng | Phê duyệt mô hình dịch vụ và thẩm quyền khách hàng | Ban quản lý / Account | Ma trận phê duyệt |
| IMP-003 | Nghiêm trọng | Chỉ định hệ thống ITSM làm hệ thống hồ sơ chính thức | Giám đốc Dịch vụ | Quyết định chỉ định hệ thống |
| IMP-004 | Nghiêm trọng | Xác định quy tắc P1-P4 và ánh xạ SLA hợp đồng | Service Manager | Ma trận SLA |
| IMP-005 | Cao | Xây dựng hồ sơ khách hàng và Service Pack | Account / Service Manager | Sổ đăng ký khách hàng |
| IMP-006 | Cao | Thiết lập Vault thông tin xác thực, MFA và truy cập đặc quyền | Chủ sở hữu Security | Bằng chứng kiểm soát truy cập |
| IMP-007 | Cao | Cấu hình biểu mẫu ticket, trường bắt buộc và chuyển cấp | Chủ sở hữu ITSM | Kiểm thử workflow |
| IMP-008 | Cao | Thiết lập tập dữ liệu CMDB tối thiểu và chủ sở hữu | Chủ sở hữu Configuration | Mẫu CMDB |
| IMP-009 | Cao | Phê duyệt mô hình thay đổi và rà soát thay đổi khẩn cấp | Change Manager | Quy trình thay đổi |
| IMP-010 | Cao | Xác định phạm vi giám sát và chủ sở hữu cảnh báo | Monitoring Lead | Ma trận giám sát |
| IMP-011 | Cao | Xác định phạm vi sao lưu, RPO/RTO và kiểm thử khôi phục | Backup Owner | Kế hoạch khôi phục |
| IMP-012 | Trung bình | Công bố mẫu báo cáo dịch vụ hằng tháng | Service Manager | Mẫu được phê duyệt |
| IMP-013 | Trung bình | Đào tạo vai trò và đánh giá năng lực | Team Lead | Hồ sơ đào tạo |
| IMP-014 | Trung bình | Thực hiện lấy mẫu kiểm soát nội bộ | Quality / Process Owner | Báo cáo kiểm toán |
| IMP-015 | Trung bình | Tổ chức diễn tập trên bàn tình huống kết thúc dịch vụ | Service Manager | Báo cáo diễn tập |

## 5. Định nghĩa sẵn sàng vận hành

Một khách hàng chỉ sẵn sàng chuyển sang cung cấp dịch vụ ổn định khi:
- hợp đồng và phạm vi đã có hiệu lực;
- giờ dịch vụ, SLA và liên hệ được ủy quyền đã được phê duyệt;
- quyền truy cập bắt buộc đã được cấp an toàn và kiểm thử;
- tài sản trọng yếu và quan hệ phụ thuộc đã được ghi nhận;
- các khoảng trống/rủi ro đã biết có chủ sở hữu và phương án xử lý được phê duyệt;
- giám sát, tuyến ticket và chuyển cấp đã được kiểm thử;
- trách nhiệm sao lưu/khôi phục đã rõ ràng;
- runbook và kênh trao đổi với khách hàng đã sẵn sàng;
- nghiệm thu dịch vụ và Go-live đã được phê duyệt.

Mọi yêu cầu chưa đáp ứng phải được ghi nhận thành ngoại lệ, có người phụ trách, hạn hoàn thành, chấp nhận rủi ro và kiểm soát bù trừ. Vấn đề rủi ro cao chưa được xử lý có thể là điều kiện chặn Go-live.

## 6. Các luồng kiểm soát bổ sung

| Luồng | Sản phẩm bàn giao | Tiêu chí hoàn tất |
|---|---|---|
| W9 Đảm bảo hợp đồng | Sổ nghĩa vụ, ánh xạ điều khoản tới kiểm soát, kiểm soát thay đổi phạm vi và gia hạn | Tất cả nghĩa vụ của pilot được ánh xạ và phê duyệt |
| W10 Đảm bảo nhân lực | Hồ sơ vai trò, ma trận năng lực, phạm vi hỗ trợ và kiểm soát nhân sự vào/chuyển/rời | Vai trò trọng yếu có nhân sự chính và dự phòng đủ năng lực |
| W11 An toàn thông tin và quyền riêng tư | Vòng đời truy cập, truy cập đặc quyền, xử lý dữ liệu, sự cố và kiểm soát nhà cung cấp | Chủ sở hữu Security chấp nhận bằng chứng và rủi ro còn lại |
| W12 Đảm bảo tài chính | Đường cơ sở chi phí, phê duyệt giá, đối soát tháng và quy trình tranh chấp | Hoàn tất đối soát một chu kỳ thanh toán pilot |
| W13 Kiến trúc bằng chứng | Hệ thống hồ sơ, từ điển trường dữ liệu, lưu giữ và bộ bằng chứng | Chứng minh được khả năng truy vết bằng chứng đầu-cuối |
| W14 Đảm bảo KPI | Từ điển chỉ số, quy tắc đồng hồ, xác thực dữ liệu thô và scorecard tái lập được | Tính lại độc lập được một kỳ báo cáo |
| W15 Nghiệm thu và phát hành | Kiểm thử kịch bản, lỗi, kiểm thử lại và quyết định quản lý | Tất cả kiểm thử trọng yếu đạt và cổng phát hành được ký |

## 7. Quy tắc quyết định phát hành

Không tuyên bố sẵn sàng Production chỉ dựa trên việc hoàn thành tài liệu hoặc số liệu repository. Phát hành Production yêu cầu có chủ sở hữu và thẩm quyền được phê duyệt, đường cơ sở riêng của khách hàng, hệ thống hoạt động, nhân sự được đào tạo, kiểm thử nghiệm thu đạt, rủi ro cao được xử lý và phê duyệt quản lý được ghi nhận. [Kế hoạch Kiểm thử Nghiệm thu](IMPLEMENTATION-ACCEPTANCE-TEST-PLAN.md) và [Checklist Triển khai](IMPLEMENTATION-CHECKLIST.md) là bằng chứng phát hành bắt buộc.
