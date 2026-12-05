# 06 – HẠ TẦNG, GIÁM SÁT VÀ TÍCH HỢP

## 1. Mục tiêu

Thu thập trạng thái vận hành từ hạ tầng và hệ thống bên ngoài, liên kết sự kiện với Tenant, Site, Service, Asset/CI và Ticket để đội MSP xử lý chủ động.

## 2. Danh mục đối tượng giám sát

- Compute: physical server, VM, hypervisor, container host.
- Network: firewall, router, switch, AP, VPN, WAN link.
- Storage: NAS, SAN, disk pool, capacity, replication.
- Backup: job, repository, last successful backup, restore test.
- Application: website, API, database, mail service, business app.
- Internet service: domain, DNS, SSL certificate, hosting, ISP.
- Cloud/SaaS: subscription, service health, license utilization.
- Security telemetry: endpoint/security events theo phạm vi connector.

## 3. Mô hình Event và Alert

- Event: tín hiệu thô từ hệ thống nguồn.
- Alert: sự kiện đã được chuẩn hóa, đánh giá và cần chú ý.
- Incident: bản ghi ITSM để điều phối xử lý.
- Maintenance Window: khoảng thời gian tạm áp dụng suppression theo chính sách.

Event cần có source, external ID, Tenant mapping, object identifier, event time, received time, severity, payload reference và correlation key. Alert có lifecycle riêng: Open, Acknowledged, Suppressed, Resolved, Closed.

## 4. Luồng xử lý cảnh báo

1. Connector nhận event hoặc polling dữ liệu.
2. Xác thực nguồn, chuẩn hóa schema và kiểm tra chữ ký/token khi áp dụng.
3. Mapping source object sang Tenant/CI/Service.
4. Kiểm tra trùng lặp, correlation và maintenance window.
5. Đánh giá severity, threshold và rule.
6. Tạo/cập nhật Alert.
7. Nếu rule phù hợp, tạo Incident/Ticket.
8. Gửi thông báo đúng nhóm.
9. Kỹ thuật viên xử lý và cập nhật trạng thái.
10. Alert được resolve khi điều kiện phục hồi thỏa mãn; Incident vẫn theo lifecycle ITSM.

Không tạo Ticket mới cho mỗi lần poll nếu alert cùng correlation key còn mở. Cần có deduplication và suppression.

## 5. Connector framework

Mỗi connector có:
- Connector Type, version, owner, Tenant scope.
- Endpoint, credential reference (không lưu secret rõ).
- Permission scopes và connection test.
- Polling/webhook mode, schedule và rate limit.
- Mapping field và mapping external ID.
- Retry policy, backoff, timeout.
- Dead-letter/error queue.
- Last sync, next sync, status và health.
- Audit log cho cấu hình, test và thao tác.

Connector có thể chạy cấp Platform hoặc Tenant. Credential phải tách theo Tenant/connection và tối thiểu quyền.

## 6. Tích hợp ưu tiên tham khảo

| Hệ thống | Nghiệp vụ | Dữ liệu trao đổi |
|---|---|---|
| Zabbix | Monitoring | Host, item, trigger, event |
| Wazuh | Security | Agent, alert, vulnerability |
| Grafana/Prometheus/Loki | Observability | Metric, log reference, dashboard |
| NAS | Storage/backup | Capacity, health, backup status |
| Firewall/Network | Network operations | Device inventory, interface, VPN, event |
| Microsoft 365/Entra | Identity/SaaS | User, group, license, sign-in signals theo quyền |
| Google Workspace | Identity/SaaS | User, group, license, service status theo quyền |
| Email | Ticket/notification | Inbound mail, outbound notice |
| Bitrix24 | Business workflow | Ticket/task/customer reference theo mapping |
| Domain/SSL provider | Renewal monitoring | Expiry, issuer, status |

Từng tích hợp phải có source-of-truth mapping để tránh ghi đè sai dữ liệu.

## 7. Đồng bộ dữ liệu

- Initial sync có preview, mapping và validation.
- Incremental sync dùng watermark/cursor hoặc event timestamp.
- Idempotency key để tránh tạo bản ghi trùng.
- Conflict handling: source authoritative, manual override, hoặc review queue.
- Retry không làm nhân đôi tác vụ.
- Có khả năng replay sự kiện lỗi theo quyền.
- Ghi nhận số lượng đọc/tạo/cập nhật/bỏ qua/lỗi.
- Có giới hạn API và lịch đồng bộ.

## 8. Business rules

| ID | Quy tắc |
|---|---|
| BR-MON-001 | Mọi event phải xác định nguồn và thời điểm |
| BR-MON-002 | Event chưa mapping Tenant/CI vào hàng đợi unmatched |
| BR-MON-003 | Alert trùng correlation key không tạo Ticket lặp |
| BR-MON-004 | Maintenance Window chỉ suppress theo policy và vẫn lưu event |
| BR-MON-005 | Connector credential không lưu dạng rõ |
| BR-MON-006 | Connector chỉ có scope tối thiểu cần thiết |
| BR-MON-007 | Sync phải có retry, idempotency và error visibility |
| BR-MON-008 | Event source không tự được phép thực hiện remediation |
| BR-MON-009 | Mapping thay đổi phải audit |
| BR-MON-010 | Cross-Tenant connector data access phải bị chặn |

## 9. Acceptance criteria

- Event được gắn đúng Tenant và CI hoặc đưa vào unmatched queue.
- Alert deduplication hoạt động.
- Có thể tạo Incident theo rule và liên kết lại nguồn.
- Connector lỗi được phát hiện và retry có kiểm soát.
- Credential được bảo vệ và phân quyền.
- Người dùng Tenant không xem được event của Tenant khác.
