# 15. Yêu cầu phi chức năng, chất lượng và kiểm thử

## 15.1. Hiệu năng và khả năng mở rộng
Đặt mục tiêu theo quy mô triển khai thực tế: số Tenant, người dùng đồng thời, Agent, thiết bị, Ticket/ngày, sự kiện/giây, dung lượng tệp và thời gian lưu. Kiểm thử tải Portal/API, hàng đợi, truy vấn báo cáo và nhập kiểm kê. Không đưa ra cam kết số liệu trước khi có baseline và kiểm thử tải.

## 15.2. Sẵn sàng và phục hồi
Mỗi gói dịch vụ định nghĩa SLA nền tảng, cửa sổ bảo trì, RPO, RTO, quy trình DR và thông báo. Có health check, giám sát phụ thuộc, backup, phục hồi, diễn tập và biên bản. Không coi uptime của nhà cung cấp cloud là uptime của ứng dụng.

## 15.3. Bảo mật
Áp dụng Secure SDLC, threat modeling, kiểm thử phân quyền, kiểm tra OWASP Top 10, quét dependency/container, quản lý secret, MFA, mã hóa, rate limit, bảo vệ tệp, kiểm thử backup và kiểm soát truy cập vận hành.

## 15.4. Khả dụng và trải nghiệm
Giao diện tiếng Việt là mặc định, hỗ trợ đa ngôn ngữ và múi giờ. Thiết kế responsive, có trạng thái lỗi rõ ràng, biểu mẫu dễ dùng, hỗ trợ bàn phím và tiêu chuẩn accessibility phù hợp. Người dùng Portal cần được hướng dẫn bằng ngôn ngữ nghiệp vụ, không bắt buộc hiểu thuật ngữ ITSM.

## 15.5. Khả năng bảo trì
Module có ranh giới, coding standard, migration có kiểm soát, test tự động, API có phiên bản, log có correlation ID, tài liệu vận hành và cấu hình tách khỏi mã nguồn. Không hardcode domain, Tenant, SLA, lịch nghỉ, chu kỳ cảnh báo hoặc thông tin nhà cung cấp.

## 15.6. Kiểm thử bắt buộc
- Unit test cho quy tắc nghiệp vụ, SLA, phân quyền, workflow và tính phí/hạn mức.
- Integration test cho CSDL, queue, object storage, email và connector.
- API contract test theo OpenAPI.
- End-to-end test cho Portal và quy trình Ticket.
- Security test: IDOR, truy cập chéo Tenant, privilege escalation, CSRF, XSS, SQL injection, upload/download file, webhook replay.
- Agent test trên ma trận OS/phiên bản/kiến trúc được hỗ trợ.
- Performance/load/soak test.
- Backup/restore và DR exercise.
- UAT theo vai trò MSP, IT khách hàng và người dùng cuối.

## 15.7. Điều kiện phát hành
Không phát hành khi còn lỗi nghiêm trọng/cao chưa được chấp nhận rủi ro; không đạt kiểm thử phân tách khách hàng; thiếu migration/rollback; thiếu backup; thiếu log thao tác đặc quyền; hoặc còn secret trong mã nguồn/log. Ngoại lệ phải có người phê duyệt, lý do, thời hạn và kế hoạch khắc phục.

## 15.8. Tiêu chí chất lượng dữ liệu
Đo độ đầy đủ, chính xác, duy nhất, nhất quán, hợp lệ, cập nhật và truy xuất nguồn. Có quy trình xử lý trùng tài sản, định danh không khớp, dữ liệu connector lỗi, thông tin hết hạn và hồ sơ thiếu chủ sở hữu.
