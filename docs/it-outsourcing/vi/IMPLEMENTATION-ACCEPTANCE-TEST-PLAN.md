# Khung IT Outsourcing — Kế hoạch Triển khai và Kiểm thử Nghiệm thu

**Mã tài liệu:** MSTAR-ITOS-IMP-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo để thí điểm  
**Chủ sở hữu:** Trưởng nhóm Khung / Service Delivery | **Người phê duyệt:** Trưởng bộ phận CNTT / Giám đốc Dịch vụ

## 1. Mục tiêu
Xác nhận khung có thể được nhân sự thực tế thực thi từ đầu đến cuối, sử dụng hệ thống được phê duyệt, điều khoản hợp đồng riêng của khách hàng và bằng chứng có thể kiểm toán. Chỉ rà soát tài liệu không được xem là nghiệm thu.

## 2. Điều kiện bắt đầu thí điểm
- Đã chọn khách hàng và nhóm dịch vụ thí điểm, có phê duyệt của Ban quản lý/khách hàng.
- Có hợp đồng/SOW đã ký và đường cơ sở dịch vụ được phê duyệt.
- Đã chỉ định chủ sở hữu quy trình, vai trò RACI, đầu mối chuyển cấp và người phê duyệt phía khách hàng.
- Đã cấu hình giờ dịch vụ, ma trận mức độ ưu tiên, lịch SLA và các trường hợp loại trừ.
- Đã chỉ định ITSM, monitoring, CMDB, kho tri thức và Vault/PAM.
- Nhân sự đã được đào tạo và xác minh năng lực cho nhiệm vụ thí điểm.
- Đánh giá an toàn thông tin/quyền riêng tư đã hoàn tất; rủi ro trọng yếu đã được chấp nhận hoặc khắc phục.
- Biểu mẫu, checklist và vị trí lưu bằng chứng đã sẵn sàng cho người vận hành.

## 3. Kiểm thử nghiệm thu theo kịch bản

| Mã kiểm thử | Kịch bản | Bằng chứng / điều kiện đạt |
|---|---|---|
| AT-01 | Từ đánh giá cơ hội đến đề xuất được phê duyệt | Hồ sơ đánh giá, phạm vi, tính khả thi, năng lực và phê duyệt thương mại được liên kết |
| AT-02 | Từ hợp đồng đã ký đến đường cơ sở vận hành | Nghĩa vụ được ánh xạ tới chủ sở hữu, SLA, công cụ, báo cáo và nghiệm thu khách hàng |
| AT-03 | Tiếp nhận khách hàng | Có kiểm kê, quan hệ phụ thuộc, phê duyệt truy cập, runbook và nghiệm thu chuyển đổi |
| AT-04 | Xử lý sự cố thông thường | Đúng danh tính, danh mục, mức ưu tiên, phân công, đồng hồ SLA, cập nhật, xử lý và đóng |
| AT-05 | Sự cố P1 / sự cố nghiêm trọng | Có chỉ huy sự cố, dòng thời gian, cập nhật khách hàng, chuyển cấp, khôi phục và hành động PIR |
| AT-06 | Yêu cầu dịch vụ cần phê duyệt | Có xác thực yêu cầu, bằng chứng thực hiện và xác nhận của người yêu cầu |
| AT-07 | Thay đổi thông thường và khẩn cấp | Có rủi ro/tác động, phê duyệt, triển khai, kiểm thử, rollback và rà soát sau thay đổi |
| AT-08 | Cảnh báo giám sát | Có tương quan cảnh báo, tạo ticket, xác nhận tiếp nhận, hành động và đóng |
| AT-09 | Kiểm thử khôi phục bản sao lưu | Có tập dữ liệu thống nhất, phê duyệt, kết quả khôi phục, kiểm tra toàn vẹn và so sánh RPO/RTO |
| AT-10 | Quy trình nhân sự vào/chuyển/rời (JML) | Có phê duyệt truy cập, quyền tối thiểu, tái xác nhận và bằng chứng thu hồi đúng hạn |
| AT-11 | Báo cáo SLA hằng tháng | Có dữ liệu thô tái lập được, phiên bản công thức, trường hợp loại trừ, xác thực và rà soát khách hàng |
| AT-12 | Thay đổi phạm vi/sản lượng | Có đánh giá tác động, phê duyệt thương mại và đường cơ sở dịch vụ cập nhật |
| AT-13 | Sự cố an toàn thông tin/quyền riêng tư | Có chuyển cấp, cô lập, bảo toàn bằng chứng và dấu vết quyết định thông báo |
| AT-14 | Đối soát thanh toán | Truy vết được đơn vị tính theo hợp đồng, bằng chứng vận hành, xác nhận, hóa đơn và tranh chấp |
| AT-15 | Khách hàng kết thúc dịch vụ | Có nghiệm thu chuyển giao, xử lý dữ liệu, thu hồi truy cập, đối soát tài sản và đóng dịch vụ |

## 4. Hồ sơ thực hiện kiểm thử
Với mỗi bài kiểm thử, ghi nhận: mã kiểm thử; khách hàng/môi trường; người kiểm thử; ngày/giờ/múi giờ; điều kiện trước kiểm thử; hồ sơ đầu vào; các bước thực tế; kết quả mong đợi; kết quả thực tế; tham chiếu ảnh chụp/log/ticket; đạt/không đạt/bị chặn; mức độ lỗi; người phụ trách; ngày/kết quả kiểm thử lại; người phê duyệt.

## 5. Điều kiện kết thúc thí điểm
- Tất cả kiểm thử trọng yếu đạt; không còn phát hiện nghiêm trọng chưa xử lý.
- Các phát hiện mức cao có phương án khắc phục được phê duyệt và kiểm soát bù trừ trước khi nghiệm thu Production.
- Công thức SLA/KPI được tính lại độc lập cho ít nhất một kỳ báo cáo.
- Bằng chứng truy cập và an toàn thông tin được lấy mẫu và Security chấp nhận.
- Báo cáo khách hàng và tuyến chuyển cấp đã được diễn tập.
- Service Manager ký xác nhận sẵn sàng vận hành; khách hàng ký nghiệm thu khi hợp đồng yêu cầu.
- Ban quản lý phê duyệt phát hành, ngày hiệu lực, phạm vi và rủi ro còn lại.

## 6. Quyết định phát hành
Các kết quả có thể gồm: **Từ chối** (có lỗi trọng yếu hoặc vận hành không an toàn); **Nghiệm thu có điều kiện** (khoảng trống giới hạn, có chủ sở hữu, hạn xử lý, kiểm soát bù trừ và ngày hết hạn); **Chấp nhận thí điểm có kiểm soát**; **Phê duyệt phát hành Production**. Chỉ Ban quản lý có thẩm quyền mới được phê duyệt phát hành Production. Việc đổi trạng thái tài liệu phải phản ánh hồ sơ phê duyệt, không được tự động hàm ý đã phê duyệt.

## 7. Ổn định sau phát hành
Thực hiện rà soát vận hành hằng ngày với tần suất tăng cường trong giai đoạn ổn định đã được phê duyệt; theo dõi chất lượng ticket, SLA, truy cập, backlog, nhân sự, phản hồi khách hàng và lỗi. Chỉ kết thúc giai đoạn ổn định khi đạt tiêu chí kết thúc đã thống nhất và Service Manager phê duyệt chính thức.
