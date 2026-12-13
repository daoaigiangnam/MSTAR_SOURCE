# VẬN HÀNH DỊCH VỤ — Bộ Quy trình

**Trạng thái:** Dự thảo | **Chủ sở hữu:** Service Manager

## OPS-01 — Service Desk và Quản lý Ticket
Ghi nhận mọi hoạt động trên hệ thống ITSM được chỉ định. Xác minh người yêu cầu và thẩm quyền; phân loại sự cố/yêu cầu/vấn đề/thay đổi/truy cập/tác vụ; ghi nhận khách hàng, dịch vụ, CI, danh mục, mức ảnh hưởng, tính khẩn cấp và mức ưu tiên; chỉ định một chủ sở hữu chịu trách nhiệm; xác nhận tiếp nhận theo SLA; ghi lại hành động/dấu thời gian; chuyển cấp trước khi vi phạm; trao đổi với khách hàng; ghi nhận xử lý và xác thực; nhận xác nhận hoặc áp dụng quy tắc tự động đóng đã duyệt; liên kết trường hợp lặp lại với hồ sơ vấn đề/tri thức. Trạng thái chờ phải có lý do, chủ sở hữu phụ thuộc và lịch theo dõi. Không yêu cầu/lưu mật khẩu. Không đóng nếu chưa có xử lý và bằng chứng.

## OPS-02 — Quản lý sự cố
Phát hiện/ghi nhận và liên kết dịch vụ/CI; đánh giá ảnh hưởng, tính khẩn cấp, phạm vi và an toàn thông tin; ưu tiên theo ma trận khách hàng; chỉ định Incident Owner. Với Major Incident, chỉ định Incident Commander, các luồng kỹ thuật và đầu mối truyền thông. Ổn định dịch vụ, bảo vệ dữ liệu/người dùng, kích hoạt giải pháp tạm thời/khôi phục; điều tra an toàn và bảo toàn bằng chứng khi cần; chuyển cấp Engineering/nhà cung cấp/khách hàng/Security; cập nhật khách hàng theo tần suất đã thống nhất; khôi phục và xác thực; ghi dòng thời gian, độ tin cậy nguyên nhân và rủi ro còn lại; tạo Problem cho sự kiện tái diễn/không rõ nguyên nhân; tổ chức rà soát sau sự cố đối với trường hợp lớn/an toàn thông tin/khôi phục thất bại.

## OPS-03 — Yêu cầu dịch vụ
Đăng ký yêu cầu; đối chiếu danh mục và giới hạn; xác minh danh tính/thẩm quyền; nhận phê duyệt của quản lý/chủ hệ thống/Security/ngân sách; xác thực phạm vi/license/năng lực/phụ thuộc; chuyển công việc ngoài phạm vi sang workflow thay đổi/dự án/thương mại; chỉ định người phụ trách/ngày mục tiêu; thực hiện quy trình đã duyệt; ghi bằng chứng/cập nhật tài sản; xác thực và đóng. Phê duyệt trước trong danh mục phải được quy định rõ ràng.

## OPS-04 — Quản lý vấn đề
Đăng ký vấn đề tái diễn/nghiêm trọng/chưa rõ nguyên nhân; liên kết sự cố/CI; xác định ưu tiên; chỉ định người điều tra; thu thập dòng thời gian, monitoring, log và lịch sử thay đổi; kiểm tra giả thuyết an toàn; chỉ kết luận nguyên nhân khi có bằng chứng; công bố giải pháp tạm thời/lỗi đã biết; đề xuất thay đổi khắc phục có kiểm thử/rollback; phê duyệt qua Change Management; xác minh hiệu quả; đóng với RCA, rủi ro còn lại và bài học. RCA bao gồm ảnh hưởng, phát hiện, yếu tố góp phần, độ tin cậy nguyên nhân, khoảng trống kiểm soát, khôi phục và hành động, không quy kết cá nhân.

## OPS-05 — Quản lý thay đổi và phát hành
Thay đổi tiêu chuẩn = lặp lại, rủi ro thấp, được phê duyệt trước. Thay đổi thông thường = đánh giá/phê duyệt riêng. Thay đổi khẩn cấp = cần khôi phục/bảo vệ ngay, phê duyệt rút gọn và rà soát hồi tố. Ghi nhận mục đích, phạm vi, CI, ảnh hưởng, an toàn thông tin/quyền riêng tư, phụ thuộc, gián đoạn, kiểm thử, sao lưu, rollback, cửa sổ, truyền thông, người triển khai, người rà soát và người phê duyệt. Phê duyệt trước Production; thông báo; xác minh điều kiện tiên quyết; triển khai và lưu bằng chứng; kiểm thử; rollback khi đạt điều kiện kích hoạt; cập nhật CMDB/runbook; rà soát sau triển khai với thay đổi thất bại/khẩn cấp/rủi ro cao. Khi có thể, tách người phê duyệt và người triển khai.

## OPS-06 — Giám sát và Quản lý sự kiện
Xác định phạm vi bao phủ theo hợp đồng và quyền giám sát được cấp; cấu hình thu thập theo đặc quyền tối thiểu; xác định chỉ số, ngưỡng, cửa sổ, mức độ, loại trùng và định tuyến; kiểm thử gửi/xác nhận cảnh báo; tương quan sự kiện; tạo sự cố cho sự kiện cần hành động; rà soát cảnh báo chưa xử lý/chập chờn/bị suppression/false positive và phạm vi giám sát. Việc suppression phải có lý do, chủ sở hữu, ngày hết hạn và rà soát; khoảng trống trọng yếu là rủi ro phải ghi nhận.

## OPS-07 — Bảo trì phòng ngừa
Duy trì kế hoạch theo rủi ro/nhà cung cấp/hợp đồng; xác định hệ thống/tác vụ/tần suất/chủ sở hữu/cửa sổ; đánh giá ảnh hưởng/phụ thuộc/sao lưu/rollback/truyền thông; nhận phê duyệt thay đổi bắt buộc; thực hiện kiểm tra trước; xác thực tình trạng/năng lực/log/an toàn thông tin/giám sát/chức năng người dùng sau bảo trì; ghi nhận phát hiện/bằng chứng; cập nhật CMDB/tài liệu; rà soát tác vụ quá hạn. Tần suất tùy khách hàng và rủi ro.

## OPS-08 — Sao lưu, khôi phục và DR
Xác định workload/dữ liệu/chủ sở hữu/mức trọng yếu; thống nhất RPO/RTO/lưu giữ/ưu tiên khôi phục; thiết kế lịch, mã hóa, phân tách/bản sao offsite/immutable khi phù hợp; giám sát job; bảo vệ control plane sao lưu; kiểm thử khôi phục mẫu tới đích an toàn; ghi nhận điểm khôi phục, thời gian, toàn vẹn và xác thực ứng dụng; duy trì runbook DR, liên hệ và thẩm quyền kích hoạt; diễn tập theo rủi ro/hợp đồng; theo dõi khoảng trống và kiểm thử lại. Sao lưu thành công không chứng minh khôi phục thành công.

## OPS-09 — Truy cập, An toàn thông tin và Endpoint
Tiếp nhận yêu cầu nhân sự vào/chuyển/rời hoặc truy cập đã được ủy quyền; xác minh danh tính/người bảo trợ/phạm vi; áp dụng đặc quyền tối thiểu, MFA, phân tách khách hàng và ngày hết hạn; nhận phê duyệt quyền đặc quyền; cấp danh tính riêng và bí mật trong Vault; xác thực/ghi log; rà soát entitlement; thu hồi khi đổi vai trò/kết thúc hợp đồng; kích hoạt quy trình sự cố an toàn thông tin và xoay vòng/thu hồi khi có xâm phạm. Không dùng thông tin xác thực cá nhân dùng chung, không lưu bí mật trong Git/ticket/tài liệu và không thực hiện thao tác admin không ghi log.
