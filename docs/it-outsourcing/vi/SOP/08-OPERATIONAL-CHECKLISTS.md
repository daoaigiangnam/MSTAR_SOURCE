# Checklist Vận hành — Hằng ngày, Hằng tuần, Hằng tháng và Các Cổng Vòng đời

**Mã tài liệu:** MSTAR-ITOS-SOP-OPS-008 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
Sử dụng các checklist này như hồ sơ được kiểm soát trong ITSM hoặc hệ thống vận hành được chỉ định. Mỗi mục phải đánh dấu Đạt / Không đạt / Không áp dụng, kèm người phụ trách, dấu thời gian và tham chiếu bằng chứng. Mục Không áp dụng phải có lý do.

## Checklist bắt đầu ca hằng ngày
- [ ] Rà soát nhân sự, chấm công, phạm vi nhân sự chính/dự phòng và bàn giao ca.
- [ ] Rà soát sự cố P1/P2 đang mở; xác nhận Incident Owner, cập nhật tiếp theo và trao đổi khách hàng.
- [ ] Rà soát ticket sắp vi phạm SLA và hàng đợi tồn lâu/chưa phân công.
- [ ] Rà soát cảnh báo monitoring, tình trạng collector và sự kiện trọng yếu chưa xác nhận.
- [ ] Rà soát job sao lưu thất bại và cảnh báo khôi phục/replication chưa xử lý nếu thuộc phạm vi.
- [ ] Rà soát thay đổi đã duyệt, cửa sổ bảo trì, freeze và xung đột lịch.
- [ ] Rà soát phê duyệt khách hàng đang chờ, phụ thuộc nhà cung cấp và công việc bị chặn.
- [ ] Xác nhận liên hệ khẩn cấp và kênh chuyển cấp sẵn sàng.

## Checklist kết thúc ca / bàn giao hằng ngày
- [ ] Mỗi ticket ưu tiên đang mở có một người phụ trách và hành động tiếp theo.
- [ ] Tác động P1/P2, giải pháp tạm thời, dòng thời gian và cập nhật khách hàng tiếp theo đã được cập nhật.
- [ ] Rủi ro SLA và phê duyệt đang chờ được nêu rõ.
- [ ] Thay đổi/bảo trì đang thực hiện có trạng thái, xác thực và trạng thái rollback.
- [ ] Cảnh báo và ngoại lệ backup có người phụ trách và theo dõi.
- [ ] Trao đổi khách hàng và chuyển cấp nhà cung cấp được ghi nhận.
- [ ] Ca tiếp theo xác nhận đã nhận bàn giao.

## Checklist Service Manager hằng tuần
- [ ] Rà soát sản lượng ticket, tuổi backlog, chuyển nhóm, mở lại và SLA có nguy cơ.
- [ ] Rà soát sự cố tái diễn và Problem/RCA đang mở.
- [ ] Rà soát thay đổi, bảo trì, công việc nhà cung cấp và ngày blackout của khách hàng sắp tới.
- [ ] Rà soát khoảng trống giám sát, nhiễu cảnh báo và tài sản trọng yếu chưa giám sát.
- [ ] Rà soát backup thất bại, kế hoạch kiểm thử khôi phục và hành động khôi phục quá hạn.
- [ ] Rà soát nhân sự vào/chuyển/rời, ngoại lệ truy cập đặc quyền và rà soát quá hạn.
- [ ] Rà soát rủi ro cao, ngoại lệ, vướng mắc nhà cung cấp và hành động khách hàng quá hạn.
- [ ] Rà soát năng lực nhân sự, nghỉ phép, đào tạo và khoảng trống phạm vi hỗ trợ.
- [ ] Công bố hành động kèm chủ sở hữu, hạn và bằng chứng.

## Checklist quản trị dịch vụ hằng tháng
- [ ] Chốt kỳ báo cáo và bảo toàn trích xuất nguồn.
- [ ] Xác thực công thức SLA/KPI, lịch, trường hợp loại trừ, mẫu số và chất lượng dữ liệu.
- [ ] Đối soát số lượng ticket với dữ liệu ITSM và monitoring.
- [ ] Thu thập đầu vào từ chủ tower: sự cố, thay đổi, bảo trì, tính sẵn sàng, năng lực, backup và an toàn thông tin.
- [ ] Rà soát sự cố lớn, vấn đề tái diễn, RCA và hiệu quả hành động khắc phục.
- [ ] Rà soát sổ rủi ro, ngoại lệ và hiệu suất nhà cung cấp.
- [ ] Rà soát phản hồi khách hàng, thay đổi phạm vi/sản lượng và ranh giới thương mại.
- [ ] Phê duyệt và phân phối báo cáo tới người nhận được ủy quyền.
- [ ] Họp rà soát với khách hàng; ghi nhận quyết định, hành động, chủ sở hữu và hạn.
- [ ] Theo dõi hành động cuộc họp trước đến khi đóng.

## Checklist bảo đảm kiểm soát hằng quý
- [ ] Lấy mẫu chất lượng ticket và bằng chứng đóng.
- [ ] Lấy mẫu thay đổi về phê duyệt, kiểm thử, rollback và rà soát sau triển khai.
- [ ] Tái xác nhận truy cập đặc quyền và xác minh thu hồi quyền nhân sự nghỉ việc.
- [ ] Rà soát chủ sở hữu/phụ thuộc CI trọng yếu và độ mới của tài liệu.
- [ ] Rà soát bằng chứng kiểm thử khôi phục, liên hệ/thẩm quyền DR.
- [ ] Rà soát truy cập nhà cung cấp và phụ thuộc liên tục.
- [ ] Rà soát năng lực nhân sự và đào tạo runbook.
- [ ] Kiểm toán ngoại lệ hết hạn và hiệu quả hành động khắc phục.

## Checklist sẵn sàng tiếp nhận khách hàng
- [ ] Hợp đồng/phạm vi/SLA đã ký hoặc có ủy quyền chuyển đổi rõ ràng.
- [ ] Giờ dịch vụ, lịch, ma trận ưu tiên và ma trận thẩm quyền khách hàng.
- [ ] Bàn giao từ Kinh doanh sang Vận hành đã được chấp nhận.
- [ ] Kiểm kê trọng yếu, sơ đồ dịch vụ và khoảng trống đã biết được ghi nhận.
- [ ] Truy cập định danh, MFA, Vault và audit logging đã kiểm thử.
- [ ] Hàng đợi ITSM, trường bắt buộc, đồng hồ SLA và chuyển cấp đã kiểm thử.
- [ ] Monitoring, thông báo và chủ sở hữu on-call đã kiểm thử.
- [ ] Trách nhiệm backup, RPO/RTO và bằng chứng khôi phục đã thống nhất.
- [ ] Runbook, liên hệ nhà cung cấp và tuyến chuyển cấp sẵn sàng.
- [ ] Nhân sự chính/dự phòng và trao đổi khách hàng đã thống nhất.
- [ ] Rủi ro có chủ sở hữu, hạn và ngoại lệ được duyệt.
- [ ] Quyết định sẵn sàng nội bộ và phê duyệt Go-live khách hàng đã ghi nhận.

## Checklist trước khi triển khai thay đổi
- [ ] Xác định phạm vi, CI, ảnh hưởng khách hàng và rủi ro.
- [ ] Đã nhận phê duyệt chủ hệ thống/khách hàng.
- [ ] Các bước triển khai, điều kiện tiên quyết và nguồn lực sẵn sàng.
- [ ] Backup/khôi phục và rollback đã kiểm thử/có cơ sở tin cậy.
- [ ] Tiêu chí kiểm thử/nghiệm thu và điều kiện dừng đã xác định.
- [ ] Cửa sổ bảo trì, truyền thông và hỗ trợ nhà cung cấp đã xác nhận.
- [ ] Đã kiểm tra xung đột/cửa sổ freeze.
- [ ] Đã xác định người triển khai và người phê duyệt độc lập.

## Checklist Major Incident
- [ ] Đã tạo hồ sơ sự cố và xác định ảnh hưởng.
- [ ] Đã chỉ định Incident Commander, trưởng kỹ thuật, đầu mối truyền thông và thư ký.
- [ ] Đã kích hoạt chuyển cấp khách hàng và nhịp cập nhật.
- [ ] Đã đánh giá tác động an toàn thông tin/quyền riêng tư/an toàn.
- [ ] Giải pháp tạm thời/cô lập và quyết định có dấu thời gian.
- [ ] Đã chuyển cấp nhà cung cấp và Ban quản lý.
- [ ] Khôi phục được xác thực với khách hàng/chủ dịch vụ.
- [ ] Đã lên lịch dòng thời gian, bằng chứng, RCA/Problem và hành động.

## Checklist kết thúc dịch vụ
- [ ] Đã xác nhận thông báo hợp đồng, ngày kết thúc và hỗ trợ kết thúc.
- [ ] Đã chỉ định Exit Manager và bên tiếp nhận.
- [ ] Đã kiểm kê tài sản, dữ liệu, cấu hình, tài liệu, công việc/rủi ro còn mở.
- [ ] Quyền chuyển giao, phương thức an toàn và tiêu chí nghiệm thu đã duyệt.
- [ ] Manifest bàn giao/bằng chứng toàn vẹn đã hoàn tất.
- [ ] Đã ghi nhận hướng dẫn runbook và bên nhận nghiệm thu.
- [ ] Trình tự thu hồi truy cập/xoay vòng bí mật đã duyệt và xác minh.
- [ ] Agent, tunnel, công cụ từ xa, API và truy cập nhà cung cấp đã gỡ.
- [ ] Việc trả/lưu/xóa dữ liệu đã được ủy quyền và có bằng chứng.
- [ ] Đối soát tài sản, license, nhà cung cấp và tài chính đã hoàn tất.
- [ ] Công việc còn mở và nghĩa vụ còn lại có chủ sở hữu tiếp nhận.
- [ ] Phê duyệt đóng của khách hàng và nội bộ đã ghi nhận.

## Trường hồ sơ checklist
Mã checklist; khách hàng; dịch vụ; kỳ/cửa sổ; người thực hiện; người rà soát; trạng thái từng mục; lý do ngoại lệ; liên kết bằng chứng; hành động khắc phục; chủ sở hữu; hạn; dấu thời gian hoàn thành; phê duyệt.
