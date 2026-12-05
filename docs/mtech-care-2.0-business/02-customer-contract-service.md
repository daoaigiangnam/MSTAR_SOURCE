# 02 – KHÁCH HÀNG, HỢP ĐỒNG VÀ DỊCH VỤ

## 1. Mục tiêu phân hệ

Quản lý đầy đủ khách hàng, pháp nhân, Site, đầu mối, hợp đồng, dịch vụ, gói dịch vụ, SLA và quyền lợi (entitlement). Đây là nguồn dữ liệu để Portal hiển thị dịch vụ, ITSM xác định phạm vi hỗ trợ và hệ thống quản lý gia hạn.

## 2. Đối tượng dữ liệu

- Customer Account: hồ sơ khách hàng thương mại.
- Legal Entity: pháp nhân ký hợp đồng.
- Tenant: không gian dữ liệu vận hành.
- Contact: đầu mối kinh doanh/kỹ thuật/tài chính.
- Site: văn phòng, chi nhánh, nhà máy, trung tâm dữ liệu.
- Department: phòng ban khách hàng.
- Contract: hợp đồng chính.
- Contract Amendment: phụ lục/điều chỉnh.
- Service Catalog: danh mục dịch vụ chuẩn.
- Service Instance: dịch vụ khách hàng đang sử dụng.
- Service Package: gói dịch vụ.
- SLA Policy: chính sách SLA.
- Entitlement: quyền lợi và hạn mức.
- Renewal Request: yêu cầu gia hạn.
- Quote/Proposal: báo giá/đề nghị thương mại.
- Provider/Vendor: nhà cung cấp liên quan.

## 3. Hồ sơ Customer 360

### Trường dữ liệu tối thiểu

- Mã khách hàng duy nhất, tên giao dịch, tên pháp lý.
- Mã số thuế/quốc gia đăng ký (theo yêu cầu pháp lý).
- Ngành nghề, quy mô, website và địa chỉ.
- Trạng thái khách hàng và phân loại.
- Người đại diện/đầu mối kinh doanh/kỹ thuật/tài chính.
- Tenant liên kết, danh sách pháp nhân và Site.
- Hợp đồng, dịch vụ, Ticket, tài sản và lịch sử tương tác.
- Chủ sở hữu account phía MSP.
- Nguồn dữ liệu, ngày xác minh và người cập nhật.

Không hiển thị dữ liệu thương mại nội bộ như giá vốn/biên lợi nhuận cho Customer User.

## 4. Quản lý danh mục dịch vụ

Mỗi Service Catalog Item cần có:

- Service Code, tên và mô tả.
- Nhóm dịch vụ: Help Desk, System, Network, Security, Cloud, Backup, License, Consulting...
- Phạm vi bao gồm và không bao gồm.
- Đơn vị tính: user/device/site/month/hour/transaction hoặc cách tính khác.
- Giờ cung cấp dịch vụ, ngày nghỉ và vùng thời gian.
- Mức hỗ trợ, kênh tiếp nhận và điều kiện tiên quyết.
- SLA mặc định và ma trận ưu tiên.
- Hạn mức, quota, overage rule (nếu có).
- Yêu cầu thông tin/tài sản đầu vào.
- Giá niêm yết, thời hạn hiệu lực và điều kiện thương mại (chỉ role được phép xem).
- Trạng thái: Draft, Published, Retired.

Service Instance là dịch vụ cụ thể đã cấp cho một Tenant, có ngày bắt đầu/kết thúc, số lượng, cấu hình và trạng thái riêng.

## 5. Quản lý hợp đồng

### 5.1. Thông tin hợp đồng

Contract Code, loại hợp đồng, pháp nhân hai bên, ngày ký, ngày hiệu lực, ngày hết hạn, chu kỳ thanh toán, tiền tệ, giá trị, thuế/điều kiện hóa đơn (nếu quản lý), điều khoản gia hạn, thời hạn báo trước, phụ lục, file hợp đồng, người phụ trách, trạng thái phê duyệt và trạng thái thực hiện.

### 5.2. Trạng thái hợp đồng

Draft → Internal Review → Customer Review → Pending Signature → Scheduled → Active → Renewal Due → Expired / Terminated.

Các trạng thái thương lượng có thể tùy biến nhưng không được làm sai trạng thái hiệu lực pháp lý. Chỉ người được ủy quyền mới xác nhận Active, Terminated hoặc Amendment Effective.

### 5.3. Liên kết hợp đồng và quyền lợi

Một hợp đồng có thể bao gồm nhiều Service Instance; một khách hàng có thể có nhiều hợp đồng. Hệ thống cần xử lý trường hợp dịch vụ được bao phủ bởi nhiều phụ lục hoặc nhiều hợp đồng theo thời gian.

Entitlement tối thiểu:
- Số lượng user/device/site.
- Giờ hỗ trợ, kênh hỗ trợ.
- SLA/priority.
- Danh mục yêu cầu được hỗ trợ.
- Hạn mức giờ công hoặc quota.
- Ngày hiệu lực và ngày hết hạn.
- Điều kiện ngoài phạm vi và quy tắc tính phí bổ sung.

Khi tạo Ticket, hệ thống xác định entitlement tại thời điểm phát sinh; không dùng hợp đồng hết hiệu lực để mặc định từ chối Ticket khẩn cấp. Trường hợp hợp đồng không rõ hoặc khách hàng cần hỗ trợ khẩn cấp phải chuyển hàng đợi xác minh/exception theo chính sách.

## 6. Khách hàng tự yêu cầu gia hạn (Self-service Renewal)

### 6.1. Actor

- Customer Contract Admin: người phía khách hàng được quyền xem và yêu cầu gia hạn.
- Customer Approver: người có thẩm quyền xác nhận.
- MSP Account Manager/Sales: xử lý đề nghị thương mại.
- Finance: kiểm tra công nợ/điều kiện thanh toán.
- Contract Approver: người phê duyệt nội bộ.
- System: nhắc hạn, tạo request, cập nhật trạng thái.

### 6.2. Luồng chính

1. Hệ thống xác định hợp đồng sắp đến hạn theo mốc cấu hình.
2. Gửi thông báo tới đầu mối được chỉ định.
3. Customer Admin đăng nhập Portal, xem bản tóm tắt hợp đồng và dịch vụ.
4. Chọn: gia hạn nguyên trạng, đề nghị thay đổi gói, yêu cầu báo giá hoặc không gia hạn.
5. Hệ thống tạo Renewal Request có mã và trạng thái.
6. MSP kiểm tra hợp đồng, giá, công nợ, phạm vi và năng lực cung cấp.
7. Nếu cần, Sales gửi Quote/Proposal mới.
8. Customer Approver xác nhận đề nghị.
9. Nội bộ phê duyệt theo hạn mức.
10. Hai bên hoàn tất ký kết/phụ lục theo phương thức được chấp thuận.
11. Finance ghi nhận thanh toán/công nợ nếu có tích hợp.
12. Hệ thống tạo kỳ hợp đồng/dịch vụ mới, cập nhật entitlement và thông báo kết quả.

### 6.3. Trạng thái Renewal Request

Draft → Submitted → Under Review → Need Information / Quoted → Pending Customer Approval → Pending Internal Approval → Pending Signature/Payment → Approved → Activated → Rejected / Withdrawn / Closed.

Tình trạng yêu cầu gia hạn không đồng nhất với trạng thái hợp đồng. Contract chỉ chuyển sang kỳ hiệu lực mới khi điều kiện có hiệu lực được xác nhận.

### 6.4. Business rules gia hạn

| ID | Quy tắc |
|---|---|
| BR-CON-001 | Chỉ user có quyền Contract Admin/Approver mới xem hoặc gửi yêu cầu gia hạn |
| BR-CON-002 | Mốc nhắc hạn cấu hình theo từng loại hợp đồng |
| BR-CON-003 | Mỗi yêu cầu gia hạn có mã, người gửi, timestamp và lịch sử |
| BR-CON-004 | Không tự gia hạn/thu tiền nếu không có thỏa thuận và ủy quyền hợp lệ |
| BR-CON-005 | Thay đổi giá/gói phải có Quote/Approval theo chính sách |
| BR-CON-006 | Không cập nhật entitlement kỳ mới trước khi điều kiện hiệu lực hoàn tất |
| BR-CON-007 | Yêu cầu gia hạn trùng kỳ phải được phát hiện và xử lý |
| BR-CON-008 | Khách hàng có thể rút yêu cầu khi chưa đạt trạng thái không thể đảo ngược |
| BR-CON-009 | Tất cả bản hợp đồng/phụ lục phải có version và quyền truy cập |
| BR-CON-010 | Không xóa lịch sử hợp đồng đã hết hạn/chấm dứt |

## 7. Gia hạn dịch vụ kỹ thuật định kỳ

Cần phân biệt gia hạn hợp đồng dịch vụ với gia hạn domain, SSL, hosting, license, cloud subscription và bảo hành. Những đối tượng này có thể có nhà cung cấp, chủ thể thanh toán và ngày hết hạn khác nhau. Hệ thống quản lý Renewal Item, người chịu trách nhiệm, ngân sách, nhà cung cấp, thời gian nhắc và Ticket liên quan. Không mặc định việc gia hạn dịch vụ kỹ thuật đồng nghĩa gia hạn hợp đồng MSP.

## 8. Onboarding khách hàng

1. Hợp đồng/dịch vụ được xác nhận.
2. Tạo Tenant và gói tính năng.
3. Tạo pháp nhân, Site, đơn vị, đầu mối và Customer Admin.
4. Xác nhận phạm vi dịch vụ, SLA, giờ làm việc và escalation.
5. Thu thập danh mục tài sản, hạ tầng, tài khoản và nhà cung cấp theo phạm vi được ủy quyền.
6. Thiết lập kênh Portal, email, thông báo và tích hợp.
7. Chọn quy trình mẫu, tùy chỉnh và phê duyệt áp dụng.
8. Đào tạo, chạy thử, xác nhận go-live.
9. Lập biên bản bàn giao onboarding và danh sách tồn tại.

## 9. Thay đổi dịch vụ và offboarding

### Service Change
Khởi tạo yêu cầu → đánh giá ảnh hưởng → báo giá (nếu có) → phê duyệt → cập nhật hợp đồng/entitlement → triển khai → xác nhận.

### Offboarding
Thông báo chấm dứt → xác minh ngày hiệu lực → lập kế hoạch bàn giao → thu hồi quyền truy cập MSP → chuyển giao tài sản/tài liệu/credential theo thỏa thuận → xuất dữ liệu → xác nhận hoàn tất → khóa dịch vụ/Tenant theo chính sách lưu giữ.

Không xóa dữ liệu khách hàng ngay khi hợp đồng kết thúc. Phải xác định nghĩa vụ lưu trữ, bàn giao, xóa dữ liệu và bằng chứng thực hiện.

## 10. Báo cáo

- Danh sách hợp đồng theo trạng thái, khách hàng, người phụ trách.
- Hợp đồng/dịch vụ sắp hết hạn theo 120/90/60/30/7 ngày (tham số hóa).
- Renewal pipeline, tỷ lệ gia hạn, lý do không gia hạn.
- Entitlement và dịch vụ vượt hạn mức.
- Dịch vụ ngoài phạm vi và yêu cầu cần báo giá.
- Khách hàng mới, onboarding đang trễ và offboarding.
- Domain/SSL/license/hosting expiry tách riêng khỏi hợp đồng MSP.

## 11. Acceptance criteria

- Một Customer có thể liên kết nhiều Legal Entity, Site, Contract và Service Instance.
- Hệ thống tính được entitlement theo thời gian hiệu lực.
- Customer Admin tạo được Renewal Request và theo dõi trạng thái.
- Approver chỉ xác nhận được theo quyền và phạm vi.
- Hệ thống lưu lịch sử, phiên bản, phê duyệt và thông báo.
- Không tự động gia hạn hoặc thu tiền ngoài chính sách.
- Ticket có thể xác định hợp đồng/entitlement liên quan tại thời điểm tiếp nhận.
