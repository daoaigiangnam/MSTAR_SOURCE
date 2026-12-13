# KẾT THÚC DỊCH VỤ — Bộ Quy trình

**Trạng thái:** Dự thảo | **Chủ sở hữu:** Service Manager + Account Manager

## EXT-01 — Chấm dứt và Lập kế hoạch Kết thúc
Xác minh thời hạn thông báo, quyền chấm dứt, phí, hỗ trợ kết thúc, quyền sở hữu dữ liệu và lưu giữ. Ghi nhận ngày kết thúc được ủy quyền; chỉ định Exit Manager và bên tiếp nhận; lập kế hoạch các luồng công việc, rủi ro, lịch trình và truyền thông. Xác định dịch vụ/tài sản/dữ liệu/cấu hình/sơ đồ/license/ticket/sự cố/thay đổi/tri thức cần chuyển giao. Thống nhất phương thức chuyển an toàn, chạy song song, cutover, đóng băng, nghiệm thu, dự phòng và trình tự thu hồi truy cập. Đối soát nghĩa vụ thương mại, nhà cung cấp và tài sản. Phê duyệt kế hoạch kết thúc. Không phá hủy dữ liệu hoặc thu hồi quyền trước các cổng liên tục/bàn giao đã được ủy quyền.

## EXT-02 — Bàn giao Dịch vụ, Tài sản, Dữ liệu và Tri thức
Kiểm kê lịch sử dịch vụ/SLA, tài sản/quyền sở hữu/bảo hành, sơ đồ/cấu hình, runbook/lỗi đã biết, công việc/rủi ro còn mở, bằng chứng backup/khôi phục, nhà cung cấp, dữ liệu khách hàng trong phạm vi, license và metadata tài khoản/vai trò. Xác thực quyền sở hữu và quyền chuyển giao được phép; phân loại; chuẩn bị tài liệu hiện hành đã làm sạch; chuyển qua kênh mã hóa được duyệt; sử dụng manifest/kiểm tra toàn vẹn; hướng dẫn runbook; rà soát phát hiện của bên nhận; xử lý hoặc chấp nhận chính thức các mục tồn đọng; ký nghiệm thu. Không đưa bí mật vào Git/tài liệu; dùng quy trình Vault-to-Vault được phê duyệt.

## EXT-03 — Thu hồi Truy cập, Đối soát và Đóng dịch vụ
Kiểm kê danh tính MSP, tài khoản dịch vụ, VPN, công cụ từ xa, API, chứng thư, khóa, monitoring và truy cập nhà cung cấp. Thống nhất trình tự thu hồi được khách hàng duyệt; thu hồi tại thời điểm cutover; xoay vòng bí mật dịch vụ khi cần; gỡ agent/tunnel/ủy quyền trong phạm vi; xác minh log và xác nhận khách hàng. Trả/lưu/xóa dữ liệu theo hợp đồng/pháp luật; đối soát tài sản, license, nhà cung cấp, ticket, hóa đơn và credit; chuyển giao sự cố/thay đổi/vấn đề/rủi ro còn mở; nhận phê duyệt đóng nội bộ/khách hàng; lưu bằng chứng kiểm toán bắt buộc và đánh dấu Closed. Nghĩa vụ pháp lý/quyền riêng tư/tài chính/an toàn thông tin còn tồn tại vẫn phải có người phụ trách.
