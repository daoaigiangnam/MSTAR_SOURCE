# 9. Lộ trình và tiêu chí nghiệm thu

Đây là kế hoạch tham chiếu, không phải cam kết thời gian. Cần ước lượng lại sau khi khảo sát source, nhân lực và phạm vi thử nghiệm.

## Giai đoạn 0 — Khảo sát và kiến trúc (2–3 tuần)
Bàn giao: yêu cầu nghiệp vụ và hành trình người dùng; từ điển thuật ngữ; ranh giới phân hệ; quyết định Tenant/mô hình triển khai; sơ đồ kiến trúc; ERD/từ điển dữ liệu; chuẩn API/OpenAPI ban đầu; mô hình đe dọa; phân loại dữ liệu; bản phác giao diện; ADR; kế hoạch thử nghiệm.

Điều kiện hoàn thành: ranh giới Tenant rõ ràng; Asset/Agent/Monitoring Host được phân biệt; mô hình triển khai và quyền Agent được xác định.

## Giai đoạn 1 — Nền tảng lõi và ITSM (6–8 tuần)
Bàn giao: xác thực, Tenant/tổ chức/RBAC, khách hàng/hợp đồng, Ticket, phân công, bình luận, lịch sử trạng thái, danh mục dịch vụ, SLA, nhật ký, thông báo và nền tảng Cổng khách hàng.

Nghiệm thu: kiểm thử phân tách khách hàng đạt; chuyển trạng thái có nhật ký; SLA tính đúng theo lịch kiểm thử; Cổng khách hàng chỉ hiển thị dữ liệu được phép; khôi phục sao lưu thành công ở Staging.

### Phạm vi nghiệm thu riêng cho Web Portal và Ticket
- Người dùng khách hàng đăng nhập và chỉ xem được Ticket thuộc phạm vi được cấp; kiểm thử truy cập chéo bằng cách thay ID phải bị từ chối.
- Tạo Ticket qua Portal sinh mã duy nhất, xác định đúng khách hàng/người yêu cầu/kênh tiếp nhận và áp dụng đúng SLA.
- Ticket được định tuyến, phân công, chuyển trạng thái, chuyển cấp và ghi nhận đầy đủ lịch sử.
- Trao đổi công khai hiển thị hai phía; ghi chú nội bộ tuyệt đối không xuất hiện trên Portal, email hoặc API khách hàng.
- Tệp đính kèm được kiểm tra quyền tải, loại/kích thước và quét mã độc.
- Khách hàng nhận thông báo, bổ sung thông tin, xác nhận giải quyết, đánh giá và yêu cầu mở lại theo chính sách.
- Ticket tạo từ Portal, email, tích hợp và cảnh báo giám sát đi vào cùng bộ máy quy trình, có nguồn tiếp nhận rõ ràng.

## Giai đoạn 1B — Hồ sơ khách hàng, hợp đồng và dịch vụ (3–5 tuần, có thể triển khai song song)
Bàn giao: hồ sơ khách hàng 360, nhiều pháp nhân/địa điểm, hợp đồng/phụ lục/phiên bản, gia hạn, danh mục dịch vụ, entitlement, SLA theo hợp đồng, nhà cung cấp, domain/SSL/hosting/license/bảo hành và quy trình onboarding/offboarding.

Nghiệm thu: một khách hàng có thể có nhiều hợp đồng/dịch vụ/địa điểm; Ticket đối chiếu đúng entitlement; cảnh báo gia hạn có cấu hình và tạo công việc; thay đổi hợp đồng lưu lịch sử; offboarding có xác nhận thu hồi và bàn giao.

## Giai đoạn 2 — ITAM và Agent đa nền tảng (8–10 tuần)
Bàn giao: danh mục/vòng đời tài sản, bàn giao/điều chuyển/bảo hành/bảo trì, đăng ký/định danh/heartbeat/thu hồi Agent, kiểm kê phần cứng/hệ điều hành/mạng/phần mềm, gói Windows/macOS/Linux, ảnh chụp kiểm kê/phát hiện thay đổi và chính sách cập nhật.

Nghiệm thu: có ma trận hệ điều hành hỗ trợ; mã đăng ký không bị tái sử dụng trái phép; thu hồi Agent có hiệu lực; dữ liệu gửi lên chống trùng và đúng Tenant; hàng đợi ngoại tuyến được kiểm thử; xác minh chữ ký cập nhật; dữ liệu thu thập đúng chính sách tối thiểu hóa.

## Giai đoạn 3 — Tích hợp giám sát và bảo mật (6–8 tuần)
Bàn giao: bộ kết nối Zabbix, ánh xạ Host, chuẩn hóa/loại trùng sự kiện, quy trình cảnh báo thành Ticket, giám sát website/domain/SSL và tích hợp phát hiện Wazuh.

Nghiệm thu: gửi lại webhook không tạo Incident trùng; sự kiện không ánh xạ được được cách ly/chuyển kiểm tra; lỗi kết nối hiển thị và có thể thử lại; cảnh báo phục hồi không tự bỏ qua quy trình đóng Ticket.

## Giai đoạn 3B — Credential Vault/PAM và quản lý truy cập (4–6 tuần)
Bàn giao: danh mục tài khoản đặc quyền, tích hợp Vault/PAM, yêu cầu/phê duyệt/truy xuất/thu hồi, rà soát định kỳ, quy trình khẩn cấp và audit metadata.

Nghiệm thu: không lưu secret dạng rõ; quyền được giới hạn theo khách hàng/hệ thống/nhân sự; truy xuất secret có MFA và nhật ký; nhân sự nghỉ việc kích hoạt quy trình thu hồi; kiểm tra xác minh quyền ở hệ thống đích.

## Giai đoạn 4 — Quản trị và quy trình (6–8 tuần)
Bàn giao: vòng đời chính sách/quy trình, checklist/bảo trì định kỳ, workflow có phiên bản, phê duyệt, rủi ro, đánh giá, bằng chứng và hành động khắc phục.

Nghiệm thu: phiên bản quy trình được giữ trong lần chạy; phê duyệt ghi người duyệt/lý do; bằng chứng đúng Tenant và có nhật ký; phát hiện kiểm toán liên kết hành động khắc phục và bằng chứng đóng.

## Giai đoạn 4B — Hoàn thiện ISMS/ISO và gói bằng chứng (6–8 tuần)
Bàn giao: thư viện kiểm soát cấu hình, SoA, Risk Register, đánh giá nội bộ, CAPA, lịch tuân thủ và bộ xuất hồ sơ kiểm toán.

Nghiệm thu: bằng chứng có nguồn/chủ sở hữu/thời gian/phạm vi; phát hiện liên kết CAPA; có lịch sử phiên bản và phê duyệt; xuất dữ liệu theo đúng quyền và phạm vi.

## Giai đoạn 5 — Phân tích, thương mại và AI (6–8 tuần)
Bàn giao: KPI có phiên bản công thức, báo cáo SLA/khách hàng, tổng quan sức khỏe CNTT, gói dịch vụ/hạn mức, tra cứu tri thức AI và hỗ trợ Ticket.

Nghiệm thu: KPI tính lại được từ dữ liệu nguồn và phiên bản công thức; sử dụng dịch vụ có thể kiểm toán; AI tuân thủ quyền/Tenant; AI không tự thực hiện thao tác đặc quyền khi chưa được phê duyệt.

## Tiêu chí hoàn thành phiên bản 1.0
- Có mô hình triển khai SaaS dùng chung và triển khai chuyên biệt được tài liệu hóa/kiểm thử.
- Kiểm thử an toàn phân tách Tenant đạt.
- ITSM/SLA, vòng đời tài sản và Cổng khách hàng hoạt động xuyên suốt.
- Agent Windows, macOS, Linux đăng ký, gửi kiểm kê và thu hồi được.
- Cảnh báo giám sát liên kết được với tài sản và Ticket.
- Nhật ký bao phủ thao tác đặc quyền và thay đổi quan trọng.
- Quy trình quản trị lưu lịch sử phê duyệt/bằng chứng.
- Kiểm thử phục hồi sao lưu và runbook xử lý sự cố.
- Công bố OpenAPI và tài liệu vận hành/khách hàng.
- Hoàn tất nghiệm thu khách hàng thử nghiệm và rà soát bảo mật.

## Kế hoạch thử nghiệm
Chọn tập khách hàng nhỏ nhưng đại diện: máy Windows, macOS, máy chủ Linux, một tích hợp giám sát mạng/NAS, quy trình SLA thực tế và cả vai trò quản trị khách hàng/kỹ thuật viên. Đánh giá triển khai, phân quyền, ánh xạ dữ liệu, nhiễu cảnh báo, tài nguyên Agent, trải nghiệm Portal và chi phí trước khi mở rộng.
