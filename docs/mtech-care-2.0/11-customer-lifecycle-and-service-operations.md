# 11. Vòng đời khách hàng và vận hành dịch vụ

## 11.1. Mục tiêu
Mỗi khách hàng có một hồ sơ vận hành thống nhất, liên kết hợp đồng, dịch vụ, địa điểm, tài sản, hạ tầng, tài khoản truy cập, nhân sự phụ trách, Ticket, rủi ro, quy trình và báo cáo. Dữ liệu phải có chủ sở hữu, nguồn gốc, thời điểm cập nhật và phạm vi chia sẻ.

## 11.2. Quy trình vòng đời khách hàng
1. **Tiếp nhận cơ hội/khảo sát:** ghi nhận nhu cầu, địa điểm, hệ thống, quy mô người dùng/thiết bị, yêu cầu bảo mật và mức dịch vụ.
2. **Đánh giá hiện trạng:** lập danh mục hạ tầng, tài khoản quản trị, domain/hosting/SSL, nhà cung cấp, backup, license, sơ đồ mạng và rủi ro tồn tại.
3. **Thiết kế dịch vụ:** xác định dịch vụ trong/ngoài phạm vi, SLA, giờ hỗ trợ, RACI, kênh tiếp nhận, quy trình phê duyệt, chỉ tiêu và ngoại lệ.
4. **Ký hợp đồng:** lưu hợp đồng/phụ lục, ngày hiệu lực/hết hạn, điều khoản gia hạn, giá, hạn mức, nghĩa vụ hai bên và chủ sở hữu.
5. **Onboarding:** tạo Tenant, tổ chức/địa điểm, người dùng Portal, dịch vụ, SLA, tài sản ban đầu, tích hợp, Credential Vault, lịch bảo trì và runbook.
6. **Vận hành thường xuyên:** tiếp nhận Ticket, giám sát, bảo trì, kiểm kê, quản lý thay đổi, báo cáo và họp dịch vụ.
7. **Rà soát định kỳ:** đánh giá SLA, tài sản, quyền truy cập, backup/restore, rủi ro, mức tiêu thụ và chất lượng nhà cung cấp.
8. **Gia hạn/thay đổi dịch vụ:** cảnh báo theo mốc cấu hình; tạo công việc xác nhận nhu cầu, báo giá, phê duyệt và phụ lục.
9. **Offboarding/chấm dứt:** xác nhận phạm vi kết thúc, thu hồi quyền, bàn giao tài sản/bí mật, xuất dữ liệu, chuyển giao tài liệu, xóa dữ liệu theo hợp đồng/chính sách và lưu bằng chứng.

## 11.3. Hồ sơ khách hàng chuẩn
- Thông tin pháp nhân, mã khách hàng, đầu mối nghiệp vụ/kỹ thuật, giờ làm việc và múi giờ.
- Cấu trúc tổ chức, chi nhánh, địa điểm, vùng mạng và người dùng được phép.
- Hợp đồng, phụ lục, dịch vụ, SLA, phí, hạn mức và lịch gia hạn.
- Danh mục tài sản, cấu hình liên quan, Agent/Monitoring Host và lịch sử thay đổi.
- Danh mục hệ thống: máy chủ, ảo hóa, cloud, NAS, firewall, switch, Wi-Fi, domain, DNS, hosting, website, email, backup, chứng thư số.
- Nhà cung cấp, hợp đồng bên thứ ba, đầu mối hỗ trợ, thời hạn và quyền truy cập.
- Tài khoản/secret chỉ lưu trong Vault; hồ sơ khách hàng chỉ giữ tham chiếu, chủ sở hữu, mục đích, hệ thống, mức độ đặc quyền và trạng thái.
- Ticket, Incident, Problem, Change, bảo trì, báo cáo, rủi ro, kiểm soát, audit và bằng chứng.

## 11.4. Quản lý hợp đồng và gia hạn
Hợp đồng có trạng thái Draft, Pending Approval, Active, Suspended, Expiring, Expired, Terminated. Không tự chuyển sang Active khi chưa đủ phê duyệt/điều kiện. Quản lý nhiều mốc: ngày ký, hiệu lực, hết hạn, thông báo trước, gia hạn tự động/không tự động, thời hạn báo trước, chu kỳ thanh toán và thời gian chuyển tiếp.

Cảnh báo theo lịch có thể cấu hình (ví dụ 120/90/60/30/7 ngày), tạo task cho Account/Service Manager, ghi nhận kết quả liên hệ và trạng thái gia hạn. Ngày cảnh báo là tham số, không hardcode.

## 11.5. Danh mục dịch vụ và Service Entitlement
Mỗi dịch vụ cần mã, tên, mô tả, phạm vi, điều kiện tiên quyết, giờ hỗ trợ, SLA, mức ưu tiên, giới hạn, đơn vị tính, giá/chi phí nội bộ, nhà cung cấp, người sở hữu và quy trình cung cấp.

Hợp đồng liên kết một hoặc nhiều Service Entitlement: số lượng thiết bị/người dùng/địa điểm, mức hỗ trợ, giờ hỗ trợ, hạn mức, thời hạn, ngoại lệ và trạng thái. Ticket phải đối chiếu entitlement trước khi tính SLA hoặc xác định ngoài phạm vi; ngoại lệ cần lý do và phê duyệt.

## 11.6. Danh mục hạ tầng và hạn dùng
Theo dõi domain, DNS, SSL/TLS, hosting, cloud subscription, license, bảo hành, chứng thư, backup, hợp đồng nhà cung cấp và tài khoản quản trị. Mỗi đối tượng có chủ sở hữu, nhà cung cấp, ngày hết hạn, phương thức gia hạn, nguồn kiểm tra, lần kiểm tra gần nhất và mức độ quan trọng.

Không xem kết quả dò tìm công khai là dữ liệu pháp lý chính thức về chủ sở hữu domain hoặc ngày gia hạn. Các thông tin cần xác nhận từ registrar/vendor và ghi nguồn.

## 11.7. Báo cáo dịch vụ định kỳ
Báo cáo tháng/quý theo khách hàng: tổng quan dịch vụ, Ticket theo loại/ưu tiên/trạng thái, SLA, sự cố lớn, thay đổi, bảo trì, tình trạng tài sản/Agent, sức khỏe hạ tầng, backup, rủi ro, hành động khắc phục, mức tiêu thụ và đề xuất cải tiến. Báo cáo phải chốt kỳ, lưu phiên bản dữ liệu và người phê duyệt.

## 11.8. Ma trận trách nhiệm RACI
Mỗi dịch vụ cần xác định Responsible, Accountable, Consulted, Informed cho: yêu cầu hỗ trợ, thay đổi, phê duyệt truy cập, backup/restore, xử lý sự cố, gia hạn, kiểm toán và offboarding. RACI lưu theo phiên bản hợp đồng/dịch vụ để tra cứu trách nhiệm tại thời điểm xảy ra sự kiện.
