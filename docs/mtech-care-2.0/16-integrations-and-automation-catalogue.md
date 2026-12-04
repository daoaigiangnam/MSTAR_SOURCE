# 16. Danh mục tích hợp và tự động hóa

## 16.1. Nguyên tắc tích hợp
Mỗi connector có chủ sở hữu, khách hàng được cấp quyền, nguồn dữ liệu chuẩn, phạm vi API tối thiểu, secret riêng, lịch đồng bộ, giới hạn tốc độ, chống trùng, retry/backoff, dead-letter queue, giám sát, nhật ký và hướng dẫn thu hồi. Không để connector có quyền quản trị toàn cục nếu chỉ cần đọc một nhóm dữ liệu.

## 16.2. Danh mục tích hợp đề xuất
| Nhóm | Hệ thống | Dữ liệu/hoạt động | Giai đoạn |
|---|---|---|---|
| Giám sát | Zabbix | Host, trigger, event, acknowledgement | Ưu tiên 1 |
| Bảo mật | Wazuh | Agent, alert, vulnerability, security event | Ưu tiên 2 |
| Quan sát | Grafana/Prometheus/Loki | Liên kết dashboard, metrics/log tham chiếu | Ưu tiên 2 |
| ITSM hiện hữu | Bitrix24 | Ticket, nhân sự hoặc công việc theo quy tắc nguồn dữ liệu | Khảo sát |
| Danh tính | Microsoft Entra ID / Graph | Người dùng, nhóm, license, lifecycle theo quyền | Ưu tiên 2 |
| Danh tính | Google Workspace Admin SDK | Người dùng, tổ chức, license theo quyền | Ưu tiên 2 |
| Hạ tầng | NAS | Dung lượng, trạng thái volume, backup, cảnh báo | Ưu tiên 1 |
| Mạng | Firewall/Switch/AP | Interface, VPN, trạng thái, cấu hình được phép | Ưu tiên 2 |
| Domain/DNS | Registrar/Cloudflare | Zone, record, ngày gia hạn theo nguồn xác thực | Ưu tiên 2 |
| Hosting/Cloud | Nhà cung cấp cloud/hosting | Tài nguyên, trạng thái, billing/expiry theo API | Khảo sát |
| Thông báo | SMTP/Email | Xác nhận Ticket, SLA, lịch bảo trì | Ưu tiên 1 |
| Giao tiếp | Zalo OA/Teams/Telegram | Thông báo hoặc tiếp nhận theo chính sách | Sau MVP |
| Vault/PAM | Vault chuyên dụng | Tham chiếu secret, access request, audit | Ưu tiên 1 cho dữ liệu nhạy cảm |

## 16.3. Mô hình dữ liệu connector
Integration Connection → Credential Reference → Scope/Permissions → Sync Schedule → Sync Run → External Object Mapping → Normalized Record/Event → Error/Retry. Lưu external_id và nguồn; không dùng tên hiển thị làm khóa. Có màn hình kiểm tra kết nối, quyền được cấp, lần đồng bộ gần nhất và lỗi gần nhất.

## 16.4. Chính sách đồng bộ
Chọn rõ pull, push, webhook hoặc hybrid. Có watermark/cursor, phân trang, chống trùng theo external_id/event_id, cập nhật idempotent, xử lý xóa/vô hiệu hóa, xung đột, lệch thời gian, giới hạn API và đối soát định kỳ. Dữ liệu nguồn phải được xác định cho từng trường.

## 16.5. Danh mục tự động hóa
- Cảnh báo hợp đồng/dịch vụ/domain/SSL/license/bảo hành sắp hết hạn.
- Ticket từ cảnh báo Zabbix/Wazuh với loại trừ trùng và cửa sổ bảo trì.
- Nhắc SLA sắp vi phạm, quá hạn, Ticket chờ khách hàng.
- Tạo checklist bảo trì theo lịch và khách hàng.
- Đối soát Agent không heartbeat, tài sản chưa có người quản lý, license thiếu thông tin.
- Quy trình nhân viên mới/chuyển bộ phận/nghỉ việc.
- Rà soát quyền đặc quyền định kỳ.
- Nhắc backup chưa thành công và yêu cầu kiểm thử restore.
- Báo cáo dịch vụ tháng/quý và gói kiểm toán theo kỳ.

## 16.6. Kiểm soát tự động hóa
Tự động hóa phải có trigger, điều kiện, quyền chạy, giới hạn tác động, timeout, retry, người sở hữu, log và cơ chế dừng khẩn cấp. Hành động thay đổi cấu hình, thu hồi tài khoản, restart, xóa hoặc thao tác ảnh hưởng dịch vụ phải có phê duyệt và/hoặc runbook kiểm soát. AI không được bỏ qua các kiểm soát này.
