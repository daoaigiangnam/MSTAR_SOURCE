# 6. API và tích hợp hệ thống

## 6.1. Quy chuẩn API
Đường dẫn gốc đề xuất: /api/v1. Tên miền phải lấy từ cấu hình môi trường, tuyệt đối không ghi cứng trong mã nguồn.

- Chỉ dùng HTTPS; API nghiệp vụ trao đổi JSON.
- Có tài liệu hợp đồng OpenAPI và chính sách phiên bản.
- Phân trang có giới hạn; lọc/sắp xếp theo danh sách cho phép.
- Thời gian theo UTC, định dạng ISO 8601.
- Định danh công khai UUID/ULID.
- Mẫu phản hồi lỗi thống nhất và mã yêu cầu.
- Giới hạn tần suất theo người dùng, khách hàng, bộ kết nối và Agent.
- Khóa chống xử lý trùng cho các yêu cầu có thể gửi lại.
- Phân quyền và phạm vi khách hàng được kiểm tra ở máy chủ.
- Bí mật lấy từ cấu hình bảo mật/kho bí mật, không lưu trong Git.

## 6.2. Mẫu phản hồi chuẩn

~~~json
{
  "success": true,
  "data": {},
  "meta": {"request_id": "ma-yeu-cau"}
}
~~~

Mẫu lỗi:

~~~json
{
  "success": false,
  "error": {
    "code": "ASSET_NOT_FOUND",
    "message": "Không tìm thấy tài sản được yêu cầu"
  },
  "meta": {"request_id": "ma-yeu-cau"}
}
~~~

Không trả stack trace, lỗi SQL, thông tin xác thực hoặc chi tiết hạ tầng nội bộ cho API client.

## 6.3. Nhóm tài nguyên API

### Danh tính và khách hàng
- POST /auth/login
- POST /auth/logout
- POST /auth/refresh
- GET /auth/me
- CRUD /tenants, /organizations, /departments, /employees, /users, /roles

### Tài sản
- CRUD /assets
- POST /assets/{assetId}/assignments
- POST /assets/{assetId}/transfers
- POST /assets/{assetId}/maintenance
- GET /assets/{assetId}/history
- CRUD /software-products và /software-licenses

### Agent (dùng thông tin xác thực thiết bị, không dùng token người dùng)
- POST /agent/enroll
- POST /agent/heartbeat
- POST /agent/inventory
- POST /agent/health
- GET /agent/policy
- GET /agent/jobs
- POST /agent/jobs/{jobId}/result
- GET /agent/update/manifest

### Cổng khách hàng (API Portal)
- GET /portal/me
- GET /portal/service-catalogues
- POST /portal/tickets
- GET /portal/tickets
- GET /portal/tickets/{ticketId}
- POST /portal/tickets/{ticketId}/comments
- POST /portal/tickets/{ticketId}/attachments
- POST /portal/tickets/{ticketId}/confirm-resolution
- POST /portal/tickets/{ticketId}/reopen
- POST /portal/tickets/{ticketId}/feedback

API Portal phải tự xác định Tenant và phạm vi dữ liệu từ phiên đăng nhập đã xác thực; không tin Tenant ID do client tự gửi. Mọi truy vấn Ticket phải kiểm tra quyền ở cấp bản ghi. API công khai không trả ghi chú nội bộ, trường nội bộ, thông tin bí mật hoặc URL tệp không kiểm soát.

### ITSM
- CRUD /tickets
- POST /tickets/{ticketId}/comments
- POST /tickets/{ticketId}/assignments
- POST /tickets/{ticketId}/transitions
- CRUD /incidents, /problems, /changes
- CRUD /sla-policies và /service-catalogues

### Giám sát và bảo mật
- GET /monitoring/hosts, /alerts, /events
- POST /monitoring/alerts/{alertId}/acknowledgements
- GET /security/findings và /security/incidents
- CRUD /security/access-reviews

### Quy trình và quản trị
- CRUD /workflows, /checklists, /policies, /risks, /audits
- GET/POST /workflow-instances và /workflow-tasks
- POST /audits/{auditId}/evidence
- CRUD /corrective-actions

Tên tài nguyên trên là đề xuất. Cấu trúc request/response và nghiệp vụ từng thao tác phải được chốt trong OpenAPI.

## 6.4. Chuẩn sự kiện và Webhook

~~~json
{
  "event_id": "ma-su-kien-duy-nhat",
  "event_type": "monitoring.alert.created",
  "schema_version": "1",
  "occurred_at": "2026-12-04T00:00:00Z",
  "source": "monitoring-connector",
  "correlation_id": "ma-lien-ket",
  "payload": {}
}
~~~

Phạm vi khách hàng phải được xác định từ cấu hình/bí mật của bộ kết nối đã xác thực, không lấy trực tiếp từ nội dung webhook. Webhook cần xác thực, kiểm tra dữ liệu, giới hạn kích thước và chống phát lại.

## 6.5. Yêu cầu đối với bộ kết nối
Mỗi bộ kết nối phải mô tả: sản phẩm/phiên bản hỗ trợ, phương thức xác thực và nơi lưu bí mật, phạm vi khách hàng, ánh xạ trường, phương thức/tần suất đồng bộ, giới hạn tốc độ, thử lại, xử lý trùng/xung đột, tối thiểu hóa dữ liệu, tình trạng kết nối, lần đồng bộ thành công gần nhất và tài liệu vận hành.

## 6.6. Ưu tiên tích hợp

| Hệ thống | Mục đích | Phương thức |
|---|---|---|
| Zabbix | Giám sát mạng/server/NAS | API + webhook |
| Wazuh | Phát hiện an toàn thông tin | API/sự kiện |
| Grafana | Trực quan hóa | Liên kết/nhúng có phân quyền |
| Prometheus | Chỉ số dịch vụ | Exporter/truy vấn |
| Loki | Nhật ký | Truy vấn có giới hạn quyền |
| Bitrix24 | Đồng bộ Ticket/nhân sự chọn lọc | REST + webhook |
| Microsoft Graph | Tài khoản/giấy phép M365 | OAuth quyền tối thiểu |
| Google Workspace | Tài khoản/giấy phép | Admin SDK |
| NAS | Tình trạng lưu trữ | API nhà sản xuất/SNMP |
| Firewall | Interface/VPN | API/SNMP/syslog |
| Cloudflare | DNS/thông tin chứng chỉ | API token giới hạn quyền |

## 6.7. Nguyên tắc đồng tồn tại với Bitrix24
Phải xác định hệ thống nguồn cho từng loại dữ liệu. M-Tech Care nên làm chủ tài sản, định danh Agent và liên kết cảnh báo. Bitrix24 có thể làm nguồn cho một số dữ liệu nhân sự/quy trình nếu được thống nhất. Ghi rõ chiều đồng bộ, mã định danh bên ngoài, quy tắc xử lý xung đột, xóa/vô hiệu hóa, thử lại và đối soát. Tránh đồng bộ hai chiều không kiểm soát.
