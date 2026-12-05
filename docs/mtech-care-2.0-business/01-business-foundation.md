# 01 – NGUYÊN TẮC NGHIỆP VỤ VÀ MÔ HÌNH VẬN HÀNH

## 1. Mô hình kinh doanh và các bên tham gia

M-Tech Care phục vụ mô hình MSP/IT Outsourcing. Có bốn nhóm chủ thể:

1. **Platform Operator:** quản trị sản phẩm, Tenant, gói tính năng, thư viện mẫu toàn nền tảng và cấu hình hệ thống.
2. **MSP Provider (M-Techcare):** bán dịch vụ, quản lý khách hàng/hợp đồng, cung cấp hỗ trợ, vận hành kỹ thuật, báo cáo và chăm sóc khách hàng.
3. **Customer Tenant:** doanh nghiệp mua dịch vụ hoặc tự sử dụng nền tảng; quản trị tổ chức, người dùng, tài sản, quy trình và dữ liệu riêng.
4. **External Provider:** nhà cung cấp cloud, ISP, domain, hosting, phần mềm, phần cứng hoặc dịch vụ kỹ thuật có liên quan.

Một tổ chức có thể vừa là khách hàng MSP vừa sử dụng các chức năng tự quản trị. Quyền của M-Techcare đối với dữ liệu khách hàng phải dựa trên hợp đồng, phạm vi ủy quyền và phân quyền nội bộ.

## 2. Định nghĩa thuật ngữ nghiệp vụ

| Thuật ngữ | Định nghĩa |
|---|---|
| Platform | Toàn bộ dịch vụ phần mềm M-Tech Care |
| Tenant | Không gian dữ liệu và cấu hình độc lập của một doanh nghiệp khách hàng |
| Customer | Hồ sơ pháp nhân/đơn vị mua hoặc sử dụng dịch vụ |
| Site | Chi nhánh, văn phòng, nhà máy hoặc địa điểm vận hành |
| Contract | Thỏa thuận thương mại và dịch vụ giữa các bên |
| Service Catalog Item | Một dịch vụ có định nghĩa phạm vi, điều kiện, SLA và giá |
| Entitlement | Quyền lợi/hạn mức dịch vụ khách hàng được hưởng theo hợp đồng/gói |
| Ticket | Bản ghi điều phối một yêu cầu, sự cố hoặc công việc dịch vụ |
| CI | Configuration Item – đối tượng cấu hình trong CMDB |
| Process Template | Mẫu quy trình được Platform/MSP quản trị và phân phối |
| Tenant Process | Bản quy trình đã được khách hàng áp dụng/tùy chỉnh riêng |
| Workflow Instance | Một lần chạy cụ thể của quy trình |
| Evidence | Tài liệu, log, ảnh hoặc bản ghi chứng minh một hoạt động |
| SLA | Cam kết mức dịch vụ với khách hàng |
| OLA | Cam kết phối hợp nội bộ giữa các nhóm xử lý |
| MSP Staff | Nhân viên thuộc nhà cung cấp dịch vụ |
| Customer User | Người dùng thuộc tổ chức khách hàng |

## 3. Cấu trúc tổ chức dữ liệu

Cấu trúc logic tham chiếu:

Platform
- MSP Organization
  - MSP Departments / Teams / Staff
  - Customer Accounts
    - Tenant
      - Legal Entities
      - Departments
      - Sites / Locations
      - Users / Groups
      - Contracts / Services / Entitlements
      - Tickets / Workflows / Approvals
      - Assets / CIs / Events
      - Knowledge / Documents / Evidence
      - Reports / Audit Records

Không mặc định một Customer chỉ có một pháp nhân hoặc một địa điểm. Một Tenant có thể quản lý nhiều pháp nhân, đơn vị và Site theo gói/giấy phép.

## 4. Nguyên tắc phân định dữ liệu

### 4.1. Ba lớp dữ liệu

- **Platform Shared Data:** danh mục quốc gia, múi giờ, danh mục chuẩn, thư viện quy trình mẫu, taxonomy chuẩn, phiên bản sản phẩm.
- **MSP Internal Data:** giá vốn, biên lợi nhuận, ghi chú nội bộ, phân công nhân sự, đánh giá nhà cung cấp và dữ liệu quản trị nội bộ.
- **Tenant Data:** người dùng, phòng ban, hợp đồng khách hàng, Ticket, tài sản, quy trình áp dụng, phê duyệt, tệp, bằng chứng, báo cáo và tri thức riêng.

### 4.2. Quy tắc Tenant isolation

- Mỗi request phải được xác định Tenant từ danh tính/session/token và kiểm tra quyền ở server-side.
- Không tin Tenant ID do client gửi nếu chưa đối chiếu với membership.
- Không chỉ dựa vào ẩn nút trên giao diện; API và truy vấn dữ liệu đều phải kiểm tra quyền.
- Áp dụng Tenant scope cho database query, search index, cache key, queue payload, object storage path, export và background job.
- Audit log phải ghi Tenant context; quyền xem audit log cũng phải giới hạn.
- File download phải kiểm tra authorization trước khi cấp URL/tải xuống.
- AI retrieval phải lọc Tenant và ACL trước khi đưa context vào model.
- Kiểm thử negative case: user Tenant A cố đọc/sửa/xóa ID của Tenant B.
- Tác vụ MSP cross-tenant chỉ dành cho role được ủy quyền, phải ghi lý do và audit.

## 5. Vòng đời Tenant

1. Prospect/Customer được tạo trong hệ thống MSP.
2. Xác nhận mô hình sử dụng: MSP managed service, self-service hoặc kết hợp.
3. Tạo Tenant và cấu hình gói/feature entitlement.
4. Tạo pháp nhân, Site, đơn vị, nhóm và Customer Admin.
5. Nhập dữ liệu khởi tạo theo mapping đã duyệt.
6. Cấu hình dịch vụ, hợp đồng, SLA và quy trình.
7. Mời người dùng, đào tạo và đưa vào vận hành.
8. Rà soát định kỳ, mở rộng hoặc thay đổi gói.
9. Tạm khóa, chấm dứt, xuất dữ liệu và xóa/ẩn danh theo chính sách lưu giữ.

Trạng thái Tenant tham chiếu: Draft → Provisioning → Active → Suspended → Offboarding → Archived. Chỉ role được ủy quyền mới chuyển trạng thái; các chuyển trạng thái phải có lý do và nhật ký.

## 6. Vòng đời khách hàng MSP

Lead → Qualified → Assessment → Proposal → Contract Review → Contract Active → Onboarding → Service Active → Renewal Review → Renewed / Changed / Churned → Offboarding.

Không phải mọi trạng thái CRM đều bắt buộc nằm trong M-Tech Care nếu đã có CRM khác; cần xác định hệ thống nguồn trong Giai đoạn 0. M-Tech Care tối thiểu phải nắm được khách hàng, hợp đồng và trạng thái dịch vụ có ảnh hưởng đến vận hành.

## 7. Quy tắc mô hình MSP và khách hàng tự vận hành

- M-Techcare có thể vận hành nhiều Tenant nhưng không có quyền mặc định xem mọi dữ liệu.
- Customer Admin quản lý người dùng, Site, quy trình và tài sản trong phạm vi Tenant.
- Khách hàng có thể dùng quy trình mẫu mà không mua dịch vụ IT Outsourcing, nếu mô hình thương mại cho phép.
- Nếu khách hàng mua MSP, entitlement quyết định phạm vi hỗ trợ, SLA, hạn mức và quyền truy cập của nhân viên M-Techcare.
- Khi hợp đồng hết hạn, cần xác định dịch vụ nào tiếp tục, dịch vụ nào chuyển trạng thái giới hạn và thời gian bàn giao dữ liệu; không xóa dữ liệu ngay.
- Tenant có thể có nhiều nhóm dịch vụ và nhiều hợp đồng; quyền lợi cần được tính theo từng dịch vụ/đối tượng.

## 8. Business rules nền tảng

| ID | Quy tắc |
|---|---|
| BR-FOUND-001 | Mọi dữ liệu nghiệp vụ phải có owner scope: Platform, MSP hoặc Tenant |
| BR-FOUND-002 | Không cho phép truy cập chéo Tenant ngoài cơ chế ủy quyền được audit |
| BR-FOUND-003 | User phải có membership hợp lệ với Tenant trước khi thao tác |
| BR-FOUND-004 | Dữ liệu shared template không chứa dữ liệu thực thi của khách hàng |
| BR-FOUND-005 | Tenant template/customization không được làm thay đổi template gốc |
| BR-FOUND-006 | Tenant suspension không đồng nghĩa xóa dữ liệu |
| BR-FOUND-007 | Mọi thao tác đặc quyền phải có actor, purpose, timestamp và kết quả |
| BR-FOUND-008 | Feature entitlement phải được kiểm tra ở backend |
| BR-FOUND-009 | Hết hợp đồng không tự động xóa dữ liệu hoặc tài sản của khách hàng |
| BR-FOUND-010 | MSP staff chỉ truy cập Tenant theo assignment/authorization còn hiệu lực |

## 9. Các câu hỏi cần khảo sát

- Một Tenant có thể đại diện cho tập đoàn nhiều công ty không?
- Có hỗ trợ MSP quản lý một khách hàng có nhiều hợp đồng độc lập không?
- Khách hàng có thể mua riêng module quy trình/ITAM mà không mua MSP không?
- Mô hình SaaS dùng chung và dedicated tenant có khác nhau về tính năng/giá không?
- Hệ thống CRM/ERP hiện tại nào là nguồn chuẩn cho Lead, báo giá, doanh thu và hóa đơn?
- Chính sách lưu giữ và xuất dữ liệu sau chấm dứt hợp đồng là bao lâu?
