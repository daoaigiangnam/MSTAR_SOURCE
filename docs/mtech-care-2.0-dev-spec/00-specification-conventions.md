# 00 – QUY ƯỚC ĐẶC TẢ CHO ĐỘI PHÁT TRIỂN

## 1. Quy ước ID

Dùng ID ổn định, không phụ thuộc tên hiển thị:
- Entity: TENANT, CUSTOMER, CONTRACT, SERVICE, TICKET, PROCESS.
- Requirement: FR-<DOMAIN>-NNN.
- Business Rule: BR-<DOMAIN>-NNN.
- API: API-<DOMAIN>-NNN.
- Event: EVT-<DOMAIN>-NNN.
- Permission: <domain>.<resource>.<action>.
- Test: TC-<DOMAIN>-NNN.

ID không tái sử dụng sau khi retire. Rename label không đổi ID.

## 2. Quy ước dữ liệu

Mọi entity nghiệp vụ cần xem xét các field chuẩn:
- id: định danh nội bộ bất biến.
- tenant_id: bắt buộc với dữ liệu thuộc Tenant; null chỉ khi entity thực sự thuộc Platform/MSP và có quy tắc scope rõ.
- code/number: mã hiển thị, unique trong phạm vi được quy định.
- status: trạng thái domain.
- created_at, created_by, updated_at, updated_by.
- deleted_at/deleted_by chỉ dùng khi soft-delete được phép.
- version/row_version để xử lý concurrent update khi phù hợp.

Không dùng tên, email, serial hoặc code hiển thị làm primary key. ID nên opaque và không tiết lộ thứ tự/khối lượng dữ liệu.

### Field dictionary mẫu

| Thuộc tính | Ý nghĩa |
|---|---|
| Field | Tên logic |
| Label | Nhãn giao diện |
| Type | string, integer, decimal, boolean, date, datetime, enum, reference, array, object |
| Required | Bắt buộc theo trạng thái/điều kiện nào |
| Nullable | Có được null |
| Default | Giá trị mặc định |
| Validation | Min/max/format/unique/reference |
| Editable | Role/trạng thái được sửa |
| Searchable | Có hỗ trợ tìm kiếm |
| Sensitive | Classification |
| Audit | Có lưu before/after |
| Source of truth | Người dùng, hệ thống hay connector nào là nguồn chuẩn |

## 3. Quy ước API tham chiếu

Ví dụ REST API:
- GET /api/v1/tickets
- POST /api/v1/tickets
- GET /api/v1/tickets/{ticketId}
- PATCH /api/v1/tickets/{ticketId}
- POST /api/v1/tickets/{ticketId}/assign
- POST /api/v1/tickets/{ticketId}/transitions

Đây là ví dụ logical. Endpoint thực tế cần được thiết kế theo API style guide sau khi chọn stack.

### Request/response
- JSON UTF-8.
- Timestamp ISO 8601 có timezone; lưu UTC và hiển thị theo timezone Tenant/user.
- Tiền tệ dùng decimal + currency code; không dùng floating point cho tiền.
- Pagination thống nhất, ví dụ cursor hoặc page/limit.
- Filter/sort allowlist; không nhận raw SQL/order expression.
- API mutation hỗ trợ idempotency key khi có thể gửi lặp.
- PATCH chỉ thay đổi field được phép; không cho client sửa tenant_id/owner scope tùy ý.

### Response envelope tham chiếu
```json
{
  "data": {},
  "meta": {
    "request_id": "opaque-request-id"
  }
}
```

Error:
```json
{
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Dữ liệu không hợp lệ",
    "details": [
      {"field": "subject", "code": "REQUIRED"}
    ],
    "request_id": "opaque-request-id"
  }
}
```

Không trả stack trace, SQL, secret hoặc internal path cho client.

## 4. HTTP status và error code

| HTTP | Ý nghĩa |
|---|---|
| 200 | Thành công |
| 201 | Tạo thành công |
| 202 | Đã nhận xử lý bất đồng bộ |
| 204 | Thành công, không có body |
| 400 | Request sai cấu trúc |
| 401 | Chưa xác thực |
| 403 | Không đủ quyền |
| 404 | Không tồn tại hoặc cố tình che giấu resource ngoài scope |
| 409 | Xung đột trạng thái/phiên bản/idempotency |
| 422 | Validation/business rule không đạt |
| 429 | Rate limit |
| 500 | Lỗi không dự kiến |
| 503 | Dịch vụ phụ thuộc tạm không khả dụng |

Error code phải ổn định để Frontend/QA xử lý; message có thể bản địa hóa.

## 5. Quy tắc transaction và concurrency

- Thao tác nhiều entity phải có transaction boundary rõ.
- Tạo Contract + Service Entitlement + audit cần atomic hoặc có saga/outbox nếu qua service boundary.
- Không gửi email/call external API trong DB transaction dài; dùng outbox/job.
- Cập nhật trạng thái dùng optimistic locking/version hoặc cơ chế phù hợp.
- Nếu hai người cùng approve, chỉ một quyết định hợp lệ được commit.
- Idempotency bảo đảm retry không tạo duplicate.

## 6. State machine

Mỗi state machine phải khai báo:
- Current state.
- Allowed action/transition.
- Actor/permission.
- Preconditions.
- Required fields.
- Side effects.
- Next state.
- Rejection/error behavior.
- Audit event.

Không cho client PATCH trực tiếp field status nếu transition cần nghiệp vụ. Dùng command/action endpoint để server kiểm tra transition.

## 7. Tenant context

Tenant được xác định từ authenticated principal và membership/assignment; client-supplied tenant_id chỉ là context hint và phải được server xác thực. Mọi query/mutation phải kiểm tra object scope.

Bắt buộc kiểm thử:
- đổi ID resource sang Tenant khác;
- gửi Tenant ID giả;
- truy cập file URL trực tiếp;
- search/report/export;
- job chạy nền;
- notification recipient;
- AI retrieval;
- webhook replay.

## 8. Audit và event

Audit log ghi actor, scope, action, resource, time, result, reason, correlation/request ID và before/after phù hợp. Không ghi secret.

Domain event là sự kiện đã commit, ví dụ ContractRenewalRequested, TicketAssigned, AssetTransferred. Dùng transactional outbox nếu cần bảo đảm DB commit và event publish nhất quán.

## 9. File upload

- Allowlist extension/MIME/size theo use case.
- Kiểm tra nội dung thực tế, malware scan nếu có.
- Lưu object storage private.
- Download luôn authorization check; signed URL ngắn hạn nếu dùng.
- Không dùng tên file gốc làm storage key.
- Lưu original filename như metadata đã sanitize.
- Audit upload/download/delete.

## 10. Background jobs

Job phải có idempotency, retry policy, timeout, dead-letter handling, tenant context, correlation ID và visibility trạng thái. Không để job có thể lấy dữ liệu toàn hệ thống chỉ vì chạy bằng service account.

## 11. Search và reporting

Search phải áp dụng ACL/Tenant filter ở server, không chỉ lọc kết quả ở frontend. Export lớn chạy async, có giới hạn cột, audit và thông báo khi file sẵn sàng.

## 12. Các quy tắc chung khác

- Soft delete không được dùng để che giấu audit hoặc xóa hồ sơ phải lưu.
- Enum phải có mã ổn định và label có thể dịch.
- Reference phải validate tồn tại và cùng Tenant.
- Date-only và datetime phải phân biệt.
- Mọi số lượng/đơn vị cần định nghĩa precision.
- Không hard-code SLA, role, workflow, currency hoặc timezone nếu nghiệp vụ cần cấu hình.
