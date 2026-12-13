# Tiêu chuẩn Công cụ ITSM, Hệ thống Hồ sơ và Bằng chứng

**Mã tài liệu:** MSTAR-ITOS-TOOL-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo để rà soát có kiểm soát  
**Chủ sở hữu:** ITSM Platform Owner / Quản lý Dịch vụ | **Người phê duyệt:** Trưởng bộ phận CNTT

## 1. Mục đích
Xác định hồ sơ có thẩm quyền và bằng chứng tối thiểu để việc cung cấp dịch vụ có thể đo lường, kiểm toán, khôi phục và không phụ thuộc vào hộp thư cá nhân hoặc lịch sử chat.

## 2. Chỉ định hệ thống hồ sơ chính thức
Ban quản lý phải phê duyệt một hệ thống chính cho từng nhóm hồ sơ:

| Nhóm hồ sơ | Hệ thống có thẩm quyền | Dữ liệu tối thiểu |
|---|---|---|
| Sự cố/yêu cầu/vấn đề/thay đổi | ITSM | ID, khách hàng, dịch vụ/CI, ưu tiên, chủ sở hữu, dấu thời gian, phê duyệt, hành động, kết quả |
| SLA/KPI | ITSM/kho dữ liệu báo cáo | phiên bản chỉ số, sự kiện thô, phép tính, trường hợp loại trừ, xác thực |
| Tài sản/cấu hình | CMDB/sổ đăng ký tài sản | CI ID, chủ sở hữu, địa điểm, trạng thái, quan hệ, vòng đời |
| Thông tin xác thực/bí mật | Vault/PAM | metadata bí mật, chủ sở hữu, chính sách truy cập, xoay vòng và kiểm toán (không lưu plaintext) |
| Giám sát/sự kiện | Nền tảng giám sát | nguồn, dấu thời gian, mức độ, tương quan, xác nhận, hành động |
| Hợp đồng/thương mại | Kho tài liệu hạn chế/sổ hợp đồng | phiên bản đã ký, ánh xạ nghĩa vụ, phê duyệt |
| Tri thức/runbook | Kho tri thức có kiểm soát | chủ sở hữu, phiên bản, ngày xác thực, đối tượng sử dụng, ngày rà soát |
| Nhân sự | Hệ thống HR/Workforce được duyệt | vai trò, kỹ năng, lịch trực, đào tạo và trạng thái ủy quyền |
| Quyết định khách hàng | ITSM hoặc nhật ký quyết định được duyệt | quyết định, người phê duyệt, ngày, tác động và hồ sơ liên kết |

## 3. Chất lượng dữ liệu ticket tối thiểu
Khách hàng/dịch vụ; xác minh danh tính người yêu cầu khi áp dụng; kênh liên hệ; dịch vụ/CI/địa điểm bị ảnh hưởng; danh mục/nhóm phụ; mức ảnh hưởng và tính khẩn cấp; mức ưu tiên; mô tả triệu chứng ngắn gọn; thời điểm bắt đầu/phát hiện đầu tiên; nhóm phân công và người phụ trách; trạng thái đồng hồ SLA; sự cố/vấn đề/thay đổi/tri thức liên kết; lịch sử trao đổi; phê duyệt; ghi chú công việc; mã giải quyết; xác nhận khách hàng; lý do đóng.

## 4. Chất lượng bằng chứng
Bằng chứng phải trả lời được: ai thực hiện; đã làm gì; khi nào; trên khách hàng/hệ thống/tài sản nào; theo ủy quyền nào; kết quả ra sao; người rà soát/phê duyệt là ai; và nguồn gốc được lưu ở đâu. Khi khả thi, dùng log bất biến hoặc được kiểm soát truy cập. Ảnh chụp màn hình không đủ nếu đã có log kiểm toán gốc hoặc hồ sơ giao dịch.

## 5. Truy cập, lưu giữ và sao lưu
Áp dụng quyền theo vai trò, MFA, rà soát truy cập định kỳ, audit log, kiểm thử sao lưu/khôi phục, lịch lưu giữ, legal hold, kiểm soát xuất dữ liệu và xóa an toàn. Thời hạn lưu giữ phải theo hợp đồng, pháp luật và chính sách hồ sơ; khung này không tự đặt thời hạn lưu giữ chung.

## 6. Tích hợp và quản trị dữ liệu
Xác định ánh xạ trường dữ liệu, múi giờ, đối chiếu danh tính, phân tách khách hàng/tenant, tài khoản dịch vụ API, xoay vòng bí mật, hàng đợi lỗi, đối soát và chủ sở hữu cho từng tích hợp. Báo cáo phải công khai dữ liệu thiếu, sự kiện đến trễ, ghi đè thủ công và phiên bản phép tính. Ngăn rò rỉ dữ liệu chéo khách hàng trong dashboard và file xuất.

## 7. Bộ bằng chứng vận hành
Với mỗi kỳ báo cáo, lưu: trích xuất ticket và từ điển dữ liệu; phép tính SLA; bằng chứng tính sẵn sàng từ monitoring; hồ sơ thay đổi và sự cố lớn; ngoại lệ truy cập; bằng chứng sao lưu/khôi phục; biên bản rà soát khách hàng; nhật ký hành động; sổ rủi ro; ngoại lệ nhân sự/phạm vi trực; thay đổi phạm vi đã duyệt.

## 8. Thay đổi công cụ và kết thúc dịch vụ
Thay đổi cấu hình công cụ ảnh hưởng đến mức ưu tiên, SLA, định tuyến, truy cập hoặc báo cáo phải qua kiểm soát thay đổi và kiểm thử hồi quy. Khi kết thúc, xuất hồ sơ theo định dạng đã thỏa thuận, chuyển quyền sở hữu, thu hồi thông tin xác thực tích hợp, đối soát nghĩa vụ lưu giữ/xóa và ghi nhận nghiệm thu.
