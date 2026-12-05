# 05 – ITAM, CMDB VÀ AGENT

## 1. Mục tiêu

Quản lý vòng đời tài sản CNTT và quan hệ cấu hình, xác định rõ tài sản thuộc khách hàng nào, ở đâu, ai sử dụng, dịch vụ nào phụ thuộc và lịch sử thay đổi ra sao.

## 2. Phân loại tài sản

- End-user: Desktop, Laptop, Workstation, mobile device.
- Infrastructure: Server, VM, Hypervisor, Storage, NAS, UPS.
- Network: Router, Switch, Firewall, AP, VPN gateway.
- Peripheral: Printer, Scanner, Monitor, accessory.
- Software: OS, application, subscription, license.
- Cloud/Online: tenant cloud, domain, DNS, SSL, hosting, website.
- Service/Logical CI: business application, database, network service, backup service.

Asset và CI có liên hệ nhưng không đồng nhất: Asset tập trung quyền sở hữu/vòng đời; CI tập trung cấu hình và quan hệ phụ thuộc.

## 3. Hồ sơ tài sản

- Asset Tag, serial, hostname, manufacturer, model.
- Asset Type, category, status, criticality.
- Tenant, Legal Entity, Site, Department, assigned user.
- Purchase date, cost (quyền nội bộ), warranty start/end.
- Supplier, PO/invoice/reference.
- CPU/RAM/storage/network/OS theo loại.
- Agent ID, last seen, source of discovery.
- Contract/service coverage.
- Related CI, incident, change, maintenance.
- Documents, handover records, audit history.

## 4. Vòng đời tài sản

Requested → Ordered → Received → In Stock → Assigned → In Use → In Repair / In Maintenance → Returned / In Stock → Retired → Disposed.

Có thể bổ sung Lost, Stolen, Quarantined. Mọi chuyển trạng thái phải theo role và điều kiện; ví dụ Assigned cần người nhận/Site và biên bản bàn giao; Disposed cần phê duyệt và hồ sơ thanh lý.

## 5. Quy trình nghiệp vụ

### 5.1. Tiếp nhận tài sản
Tạo phiếu tiếp nhận → kiểm tra serial/model/số lượng → gán Asset Tag → nhập bảo hành/nhà cung cấp → xác nhận tình trạng → đưa vào kho hoặc cấp phát.

### 5.2. Bàn giao
Chọn tài sản → kiểm tra trạng thái đủ điều kiện → chọn người nhận/Site → lập biên bản → người giao/người nhận xác nhận → chuyển Assigned/In Use.

### 5.3. Điều chuyển
Yêu cầu điều chuyển → phê duyệt quản lý → kiểm tra tài sản → cập nhật Site/Department/user → xác nhận bàn giao mới → giữ lịch sử chủ sở hữu trước.

### 5.4. Sửa chữa/bảo trì
Tạo Maintenance Record hoặc Ticket → đánh giá bảo hành → nhà cung cấp/kỹ thuật xử lý → ghi linh kiện/chi phí/thời gian → kiểm tra nghiệm thu → cập nhật trạng thái.

### 5.5. Kiểm kê
Tạo kỳ kiểm kê theo Tenant/Site/category → chốt danh sách kỳ → giao người kiểm kê → scan/đối chiếu Agent → ghi nhận thiếu/thừa/sai thông tin → xác minh → phê duyệt kết quả và action.

### 5.6. Thu hồi/thanh lý
Yêu cầu thu hồi → xác nhận dữ liệu và tài khoản cần xử lý → thu hồi thiết bị → kiểm tra dữ liệu/secure wipe theo chính sách → phê duyệt thanh lý → lưu biên bản.

## 6. CMDB và quan hệ CI

CI cần có CI Class, identifier, status, owner, environment, criticality, Tenant và source of truth. Quan hệ có thể gồm: hosted on, depends on, connects to, runs, backs up, protected by, located at, supports service.

CMDB phải tránh biến thành danh mục nhập liệu trùng lặp. Mỗi loại CI cần xác định nguồn dữ liệu chính, cách phát hiện, người xác nhận và chu kỳ đối chiếu.

## 7. Agent

### 7.1. Chức năng định hướng
- Đăng ký thiết bị và định danh Agent.
- Heartbeat và trạng thái hoạt động.
- Thu thập phần cứng, OS, phần mềm, network metadata trong phạm vi cho phép.
- Gửi inventory định kỳ hoặc khi có thay đổi.
- Quản lý version và trạng thái cập nhật.
- Hỗ trợ revoke/uninstall và chính sách thu thập.

### 7.2. Bảo mật Agent
- Mỗi Agent có identity riêng và credential có thể thu hồi.
- Giao tiếp mã hóa, xác thực máy chủ.
- Không lưu secret quản trị dùng chung.
- Không bật remote shell tùy ý trong MVP.
- Update phải xác minh nguồn/chữ ký theo thiết kế.
- Tenant assignment phải được xác minh; không cho Agent tự chuyển Tenant.
- Thu thập tối thiểu, minh bạch và có chính sách retention.

### 7.3. Trạng thái Agent
Pending Enrollment → Active → Stale → Quarantined → Revoked. Ngưỡng Stale cấu hình theo loại thiết bị và tần suất heartbeat.

## 8. Business rules

| ID | Quy tắc |
|---|---|
| BR-ASSET-001 | Asset Tag duy nhất trong phạm vi quy định |
| BR-ASSET-002 | Serial có thể trùng giữa model/vendor; không dùng đơn độc làm khóa |
| BR-ASSET-003 | Bàn giao phải có người nhận/Site và xác nhận |
| BR-ASSET-004 | Thay đổi owner/location giữ lịch sử |
| BR-ASSET-005 | Thanh lý cần phê duyệt và evidence |
| BR-ASSET-006 | Inventory Agent không tự động ghi đè trường đã được xác nhận nếu có conflict |
| BR-ASSET-007 | Mỗi CI xác định class, owner và source of truth |
| BR-ASSET-008 | Agent credential có thể revoke và không chia sẻ giữa thiết bị |
| BR-ASSET-009 | Agent chỉ gửi dữ liệu cho Tenant đã enrollment |
| BR-ASSET-010 | Dữ liệu kiểm kê phải có source, observed_at và verified status |

## 9. Báo cáo

- Asset inventory theo Tenant/Site/Department/status.
- Tài sản thiếu người quản lý hoặc thiếu định danh.
- Bảo hành sắp hết hạn, tài sản quá vòng đời.
- Phân bổ thiết bị theo người dùng.
- Kết quả kiểm kê và chênh lệch.
- Agent active/stale/revoked, version distribution.
- CI critical và quan hệ phụ thuộc dịch vụ.

## 10. Acceptance criteria

- Theo dõi được vòng đời tài sản và lịch sử điều chuyển.
- Bàn giao/thu hồi có xác nhận.
- Kiểm kê tạo được chênh lệch và action.
- CMDB thể hiện quan hệ CI quan trọng.
- Agent gửi inventory đúng Tenant và có thể revoke.
- Conflict giữa dữ liệu Agent và dữ liệu đã xác nhận phải được xử lý, không âm thầm ghi đè.
