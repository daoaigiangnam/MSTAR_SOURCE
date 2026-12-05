# M-TECH CARE 2.0 – DEVELOPER-READY SPECIFICATION

> Phiên bản 1.0 – Đặc tả chức năng và hành vi hệ thống dành cho BA, Architect, Backend, Frontend, QA và DevOps.  
> Trạng thái: Bản phân tích đề xuất; cần PO/nghiệp vụ xác nhận trước khi xem là baseline phát triển.

## Mục tiêu

Bộ này chuyển mô tả nghiệp vụ thành yêu cầu có thể thiết kế và kiểm thử. Mỗi module được mô tả theo actor, use case, dữ liệu, validation, trạng thái, API contract tham chiếu, quyền, audit, notification, exception và acceptance criteria.

**API path, tên bảng và kiểu dữ liệu trong bộ tài liệu là logical proposal.** Chưa phải cam kết framework, ORM, database engine, naming convention hoặc endpoint production. Architect/Tech Lead sẽ chuẩn hóa sau khi chốt kiến trúc.

## Danh mục

1. [00 – Quy ước kỹ thuật và đặc tả chung](00-specification-conventions.md)
2. [01 – Identity, Tenant và phân quyền](01-identity-tenant-access.md)
3. [02 – Customer, Contract, Service và Renewal](02-customer-contract-renewal.md)
4. [03 – Ticket, SLA và Service Desk](03-ticket-sla-service-desk.md)
5. [04 – Process Library và Workflow Engine](04-process-workflow-engine.md)
6. [05 – ITAM, CMDB và Agent](05-itam-cmdb-agent.md)
7. [06 – Monitoring, Connector và Event](06-monitoring-connectors-events.md)
8. [07 – Vault, ISMS, KPI, AI và Knowledge](07-security-isms-kpi-ai.md)
9. [08 – UI screen inventory, notifications, jobs và QA](08-ui-notification-jobs-qa.md)

## Cách đọc

- BA/PO: kiểm tra actor, use case, rule, ngoại lệ và quyết định còn mở.
- Backend: dùng entity, state machine, API contract, permission và transaction boundary.
- Frontend: dùng screen inventory, field behavior, action và validation.
- QA: dùng acceptance criteria, negative case và E2E scenario.
- DevOps/Security: dùng NFR, audit, secret, integration, backup và observability.

## Definition of Ready (DoR)

Không đưa User Story vào Sprint khi chưa có:
- Business owner và mục tiêu.
- Actor, scope và permission.
- Luồng chính, alternate flow và error flow.
- Field definition, validation và state transition.
- API/data dependency.
- Acceptance criteria và test data.
- UX wireframe hoặc mô tả màn hình đủ rõ.
- Security/privacy impact được đánh giá.

## Definition of Done (DoD)

- Code review và automated tests đạt.
- Authorization và Tenant isolation được kiểm thử server-side.
- Validation và error handling đầy đủ.
- Audit/notification/background job đúng yêu cầu.
- API/documentation và migration được cập nhật.
- Logging không lộ secret/PII không cần thiết.
- QA regression và UAT đạt.
- Monitoring/runbook/release note được cập nhật nếu ảnh hưởng production.

## Quyết định chưa được giả định

- Công nghệ/framework/database và deployment topology.
- Shared DB/schema hay dedicated database cho Tenant.
- API versioning/auth protocol cuối cùng.
- Payment gateway, e-signature, accounting/CRM source of truth.
- SLA targets, priority matrix và retention period.
- MVP boundary và thứ tự release.

Không tự ý biến các ví dụ trong tài liệu thành quyết định kỹ thuật hoặc chính sách thương mại.
