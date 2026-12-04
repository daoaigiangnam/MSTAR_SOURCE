# 14. Mô hình vận hành ISMS và hỗ trợ ISO/IEC 27001:2022

## 14.1. Nguyên tắc
Hệ thống hỗ trợ tổ chức vận hành Hệ thống quản lý an toàn thông tin (ISMS), nhưng không tự kết luận phù hợp. Phạm vi ISMS, nghĩa vụ pháp lý/hợp đồng, đánh giá rủi ro, lựa chọn kiểm soát và bằng chứng phải do tổ chức chịu trách nhiệm.

## 14.2. Các đối tượng ISMS
- Phạm vi ISMS, bối cảnh, bên quan tâm, yêu cầu và ranh giới.
- Chính sách, mục tiêu, vai trò, trách nhiệm và năng lực.
- Phương pháp đánh giá rủi ro, tiêu chí chấp nhận, Risk Register, kế hoạch xử lý.
- Statement of Applicability (SoA), kiểm soát áp dụng/không áp dụng và lý do.
- Quy trình, biểu mẫu, hồ sơ, phiên bản, phê duyệt và truyền thông.
- Chỉ số theo dõi, đánh giá nội bộ, xem xét lãnh đạo.
- Sự không phù hợp, nguyên nhân gốc, hành động khắc phục và xác minh hiệu lực.

## 14.3. Thư viện kiểm soát
Tạo thư viện kiểm soát có mã, mục tiêu, mô tả, chủ sở hữu, phạm vi, trạng thái áp dụng, lý do, rủi ro liên quan, bằng chứng yêu cầu, tần suất, cách kiểm tra và liên kết quy trình. Ánh xạ Annex A phải được quản lý theo phiên bản tiêu chuẩn/khung tham chiếu có bản quyền phù hợp; không hardcode danh sách kiểm soát thành quy tắc không thể cấu hình.

## 14.4. Chu trình quản lý rủi ro
Xác định tài sản/thông tin → mối đe dọa và điểm yếu → tác động/khả năng xảy ra → mức rủi ro vốn có → lựa chọn xử lý (giảm thiểu/chấp nhận/chuyển giao/tránh) → kiểm soát → chủ sở hữu và hạn hoàn thành → rủi ro còn lại → phê duyệt chấp nhận → giám sát và đánh giá lại.

Phương pháp, thang điểm, ngưỡng và ma trận rủi ro phải cấu hình theo tổ chức; lưu phiên bản phương pháp dùng trong từng lần đánh giá.

## 14.5. Bằng chứng và hồ sơ
Mỗi bằng chứng có mã, loại, nguồn, khách hàng/phạm vi ISMS, kiểm soát/rủi ro/quy trình liên quan, người tạo, người xác minh, thời điểm, kỳ áp dụng, phân loại, thời hạn lưu, hash toàn vẹn và vị trí lưu. Bằng chứng không được tự động coi là đạt chỉ vì đã tải lên; cần tiêu chí xác minh và người chịu trách nhiệm.

## 14.6. Quy trình kiểm toán nội bộ
Kế hoạch và phạm vi → tiêu chí/phương pháp → phân công auditor độc lập phù hợp → checklist → phỏng vấn/kiểm tra mẫu → phát hiện và bằng chứng → phân loại → báo cáo → CAPA → xác minh hiệu lực → đóng. Không để người thực hiện kiểm soát tự phê duyệt kết quả kiểm toán của chính mình nếu yêu cầu độc lập áp dụng.

## 14.7. CAPA
Ghi nhận phát hiện → kiểm soát tức thời → phân tích nguyên nhân → kế hoạch hành động/chủ sở hữu/hạn → phê duyệt → thực hiện → bằng chứng → kiểm tra hiệu lực → đóng hoặc mở lại. Theo dõi hành động quá hạn và rủi ro chấp nhận.

## 14.8. Lịch tuân thủ
Lập lịch rà soát chính sách, quyền truy cập, tài sản, nhà cung cấp, backup/restore, lỗ hổng, diễn tập BCP/DR, đánh giá nội bộ, kiểm tra hiệu lực CAPA và xem xét lãnh đạo. Tần suất phải do chính sách/rủi ro quyết định, không mặc định một chu kỳ cho mọi kiểm soát.

## 14.9. Gói báo cáo kiểm toán
Xuất danh mục chính sách và phiên bản, SoA, Risk Register, kết quả đánh giá, hồ sơ tài sản, rà soát truy cập, Ticket/Incident/Change, backup evidence, nhà cung cấp, audit finding, CAPA và nhật ký liên quan theo phạm vi/quyền. Mỗi lần xuất cần ghi người xuất, bộ lọc, thời điểm, phạm vi và mã/hash gói dữ liệu.
