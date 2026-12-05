# 09 – THƯƠNG MẠI DỊCH VỤ, KPI VÀ BÁO CÁO

## 1. Mục tiêu

Liên kết hoạt động dịch vụ với hợp đồng, entitlement và hiệu quả kinh doanh. Phân biệt dữ liệu vận hành dịch vụ với dữ liệu kế toán chính thức nếu doanh nghiệp đã có ERP/accounting system.

## 2. Phạm vi thương mại

- Service Catalog và bảng giá.
- Quote/Proposal.
- Contract và Amendment.
- Renewal Request.
- Overage/Out-of-scope Request.
- Billing Schedule (lịch tính phí tham chiếu).
- Payment Status (nếu tích hợp).
- Vendor Cost/Cost Allocation (nội bộ, phân quyền nghiêm ngặt).
- Revenue/Profitability view (chỉ khi có nguồn dữ liệu đáng tin cậy).

M-Tech Care không tự thay thế hệ thống kế toán/hóa đơn điện tử. Giai đoạn 0 phải xác định hệ thống nguồn và ranh giới dữ liệu.

## 3. Báo giá và thay đổi phạm vi

1. Khởi tạo Quote từ khách hàng/dịch vụ/yêu cầu ngoài phạm vi.
2. Chọn service item, số lượng, đơn vị, thời hạn, giá và điều kiện.
3. Áp dụng discount/tax/approval theo chính sách được cấu hình.
4. Gửi khách hàng xem xét.
5. Ghi nhận Accepted, Rejected, Expired hoặc Revision Requested.
6. Nếu Accepted, tạo đề nghị hợp đồng/phụ lục hoặc chuyển dữ liệu sang hệ thống hợp đồng.
7. Chỉ cập nhật entitlement sau khi thỏa điều kiện hiệu lực.

Mọi thay đổi giá phải lưu version và người phê duyệt. Giá vốn và biên lợi nhuận không được hiển thị cho khách hàng.

## 4. Dịch vụ ngoài phạm vi (Out-of-Scope)

Khi Ticket/Request vượt entitlement:
- Cảnh báo cho MSP staff, không tự ý từ chối trong tình huống khẩn cấp.
- Xác định loại: ngoài phạm vi, vượt quota, ngoài giờ, phát sinh vật tư hoặc dịch vụ bên thứ ba.
- Chọn phương án: goodwill, quote bổ sung, change request hoặc từ chối có lý do.
- Ghi nhận người duyệt và tác động tới hợp đồng.
- Theo dõi việc khách hàng chấp thuận trước khi tính phí, trừ trường hợp điều khoản đã quy định.

## 5. KPI và định nghĩa chỉ số

Mỗi KPI phải có KPI ID, tên, mục đích, owner, công thức, data source, grain, time window, filters, exclusions, target, version và effective date.

### KPI dịch vụ
- SLA Response Compliance = số Ticket đạt response target / số Ticket thuộc phạm vi đo.
- SLA Resolution Compliance = số Ticket đạt resolution target / số Ticket thuộc phạm vi đo.
- First Response Time = thời điểm phản hồi đầu tiên hợp lệ trừ thời điểm tiếp nhận, theo calendar.
- Resolution Time = thời điểm resolve trừ thời điểm tiếp nhận, điều chỉnh theo pause policy.
- Backlog = số Ticket chưa ở trạng thái kết thúc tại thời điểm snapshot.
- Reopen Rate = Ticket được mở lại / Ticket đã resolve trong cohort đo.
- CSAT Average = trung bình điểm hợp lệ; luôn hiển thị Response Rate.
- First Contact Resolution = Ticket giải quyết ngay lần tiếp xúc đầu theo định nghĩa thống nhất / tổng Ticket đủ điều kiện.

### KPI vận hành
- Asset Coverage = tài sản đã kiểm kê/xác minh / tổng tài sản thuộc phạm vi.
- Agent Health = Agent active trong cửa sổ / Agent được quản lý.
- Process Compliance = workflow/checklist hoàn tất đúng yêu cầu / tổng workflow/checklist đến hạn.
- Access Review Completion = access review hoàn tất / access review đến hạn.
- CAPA Overdue = CAPA quá hạn chưa đóng.
- Workload = số lượng/effort theo nhóm, loại công việc và kỳ.
- Renewal Rate = hợp đồng được gia hạn / hợp đồng đến kỳ có kết quả xác định; cần nêu cách xử lý pending/churn.

Không dùng KPI có mẫu số không rõ hoặc dữ liệu thiếu để đánh giá cá nhân. Không so sánh nhóm có phạm vi, độ khó hoặc volume khác nhau nếu chưa chuẩn hóa.

## 6. Dashboard theo đối tượng

### BOD/Executive
- Khách hàng active, churn, renewal pipeline.
- Hợp đồng, giá trị dịch vụ theo nguồn dữ liệu đã xác nhận.
- SLA, CSAT, backlog và Major Incident.
- Rủi ro, CAPA, access review và tình trạng kiểm soát.
- Chi phí vận hành nền tảng và trạng thái đầu tư.

### MSP Service Manager
- Ticket volume, aging, SLA, escalations, CSAT.
- Workload, nhóm xử lý, vendor dependency.
- Hợp đồng/dịch vụ sắp hết hạn, out-of-scope.
- Incident/Change/Problem và maintenance calendar.

### IT Lead/Engineer
- Queue cá nhân/nhóm, due date, priority.
- Asset/CI liên quan, alert, maintenance, runbook.
- Work Item và effort.
- Checklist và task quá hạn.

### Customer Admin
- Dịch vụ/hợp đồng được phép xem.
- Ticket, SLA và báo cáo đã công bố.
- Renewal request.
- Asset/CI và quy trình của Tenant.
- Báo cáo tuân thủ do khách hàng sở hữu.

## 7. Quy tắc báo cáo

- Mọi báo cáo có Tenant scope và permission.
- Có thời điểm snapshot, timezone, filter và định nghĩa metric.
- Phân biệt dữ liệu real-time, near-real-time và batch.
- Export có audit, watermark/classification khi phù hợp.
- Không hiển thị giá vốn, margin, ghi chú nội bộ hoặc dữ liệu Tenant khác.
- KPI lịch sử phải gắn version công thức.
- Báo cáo có thể drill-down tới bản ghi nguồn theo quyền.

## 8. Business rules

| ID | Quy tắc |
|---|---|
| BR-KPI-001 | KPI phải có owner, formula, source và version |
| BR-KPI-002 | Thay đổi formula không âm thầm tính lại kỳ lịch sử |
| BR-KPI-003 | Out-of-scope phải có reason và decision |
| BR-KPI-004 | Quote Accepted không tự đồng nghĩa contract active |
| BR-KPI-005 | Financial view phân quyền theo vai trò |
| BR-KPI-006 | Customer chỉ xem báo cáo Tenant mình |
| BR-KPI-007 | Mọi metric phải có denominator và exclusions |
| BR-KPI-008 | Export dữ liệu quan trọng phải audit |

## 9. Acceptance criteria

- Quote và renewal có lifecycle, approval và audit.
- Entitlement được cập nhật đúng khi hợp đồng có hiệu lực.
- Out-of-scope có workflow quyết định.
- KPI có định nghĩa, version và source.
- Dashboard tách biệt theo vai trò/Tenant.
- Không để lộ giá vốn, margin và dữ liệu nội bộ cho khách hàng.
