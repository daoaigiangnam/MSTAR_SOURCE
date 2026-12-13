# Ma trận Kiểm thử Kiểm soát và Kiểm toán Nội bộ

**Mã tài liệu:** MSTAR-ITOS-SOP-AUD-010 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
**Chủ sở hữu:** Quality / Process Owner | **Chu kỳ rà soát:** theo rủi ro; tối thiểu lấy mẫu hằng quý đối với kiểm soát trọng yếu.

## 1. Mục tiêu kiểm soát và thủ tục kiểm thử

| Mã kiểm soát | Mục tiêu / rủi ro | Kiểm soát bắt buộc | Kiểm thử mẫu | Bằng chứng kỳ vọng | Mức độ nếu thất bại |
|---|---|---|---|---|---|
| CTL-01 | Công việc khách hàng trái phép | Mọi hoạt động có hồ sơ công việc hợp lệ và ủy quyền người yêu cầu | Lấy mẫu ticket và đối chiếu người yêu cầu với ma trận thẩm quyền | Ticket, danh tính và phê duyệt | Cao |
| CTL-02 | Trượt phạm vi | Công việc được đối chiếu phạm vi/danh mục đã ký | Lấy mẫu công việc ngoài phạm vi và tính phí | Hợp đồng, danh mục, phê duyệt thay đổi/báo giá | Cao |
| CTL-03 | Báo cáo SLA sai | Đồng hồ SLA khớp định nghĩa đã ký | Tính lại độc lập hồ sơ mẫu | SLA hợp đồng, cấu hình ITSM, dữ liệu thô | Cao |
| CTL-04 | Ticket không có chủ sở hữu | Mọi ticket đang hoạt động có một chủ sở hữu chịu trách nhiệm | Lấy mẫu hàng đợi mở/chờ | Phân công và hành động tiếp theo | Trung bình |
| CTL-05 | Đóng ticket sai | Đóng yêu cầu phải có xác thực và bằng chứng | Lấy mẫu sự cố/yêu cầu đã đóng | Xử lý, kiểm thử, cập nhật khách hàng | Cao |
| CTL-06 | Kiểm soát Major Incident yếu | Sự cố lớn có chỉ huy, dòng thời gian và truyền thông | Rà soát mọi P1 hoặc mẫu sự kiện lớn | Timeline sự cố, bridge notes, PIR | Cao |
| CTL-07 | Thay đổi Production trái phép | Thay đổi Production được phê duyệt trước triển khai | Lấy mẫu thay đổi thường/khẩn cấp | Rủi ro, phê duyệt, cửa sổ, log triển khai | Nghiêm trọng |
| CTL-08 | Rollback không đầy đủ | Thay đổi có kế hoạch kiểm thử và rollback khả thi | Kiểm tra hồ sơ thay đổi rủi ro cao | Bằng chứng kiểm thử, điều kiện và bước rollback | Cao |
| CTL-09 | Lạm dụng đặc quyền | Truy cập định danh, đặc quyền tối thiểu và có thời hạn | Lấy mẫu tài khoản/phiên đặc quyền | Phê duyệt, MFA, log PAM, hết hạn | Nghiêm trọng |
| CTL-10 | Truy cập mồ côi | Quyền của nhân sự nghỉ/đổi vai trò được thu hồi | Truy vết nhân sự nghỉ tới hệ thống danh tính | Sự kiện HR/phân công, log thu hồi | Nghiêm trọng |
| CTL-11 | Rò rỉ bí mật | Bí mật không xuất hiện trong ticket, Git và tài liệu | Quét repository/ticket mẫu bằng mẫu an toàn đã duyệt | Kết quả quét và hồ sơ khắc phục | Nghiêm trọng |
| CTL-12 | CMDB không chính xác | Chủ sở hữu và quan hệ CI trọng yếu được xác thực | Lấy mẫu phụ thuộc dịch vụ trọng yếu | Hồ sơ CI, nguồn, người xác minh, chủ sở hữu | Trung bình |
| CTL-13 | Giám sát mù | Dịch vụ trọng yếu có tuyến cảnh báo đã kiểm thử | Kích hoạt cảnh báo có kiểm soát và kiểm tra gửi | Ma trận giám sát, kiểm thử cảnh báo, ticket | Cao |
| CTL-14 | Sao lưu tạo cảm giác an toàn giả | Khả năng khôi phục được kiểm thử | Kiểm tra test khôi phục và xác thực nghiệp vụ | Log khôi phục, toàn vẹn và RPO/RTO | Nghiêm trọng |
| CTL-15 | Bảo trì không kiểm soát | Bảo trì được ủy quyền và xác thực | Lấy mẫu lệnh vá/reboot/bảo trì | Phê duyệt, cửa sổ, kiểm tra trước/sau | Cao |
| CTL-16 | Phụ thuộc nhà cung cấp thất bại | Biết rõ tuyến chuyển cấp và cam kết dịch vụ nhà cung cấp | Lấy mẫu sự cố nhà cung cấp | Liên hệ, SLA và chuyển cấp nhà cung cấp | Trung bình |
| CTL-17 | Rủi ro onboarding chưa được chấp nhận | Go-live có bằng chứng sẵn sàng và phê duyệt | Lấy mẫu khách hàng vừa kích hoạt | FRM-009, chấp nhận rủi ro, khách hàng ký | Cao |
| CTL-18 | Rò rỉ dữ liệu khi kết thúc | Chuyển giao và xử lý dữ liệu được ủy quyền | Lấy mẫu hồ sơ kết thúc khách hàng | Manifest, phê duyệt, bằng chứng xóa/lưu | Nghiêm trọng |
| CTL-19 | Còn quyền nhà cung cấp sau kết thúc | Thu hồi quyền khi kết thúc được xác minh | Đối chiếu kiểm kê truy cập với log hệ thống | Log thu hồi, kiểm kê tài khoản | Nghiêm trọng |
| CTL-20 | Hành động quản trị chưa hoàn tất | Hành động rà soát có chủ sở hữu và hạn | Lấy mẫu sổ hành động họp tháng | Biên bản, trạng thái hành động, bằng chứng đóng | Trung bình |

## 2. Phương pháp thực hiện kiểm toán
1. Xác định mục tiêu kiểm toán, kỳ, mẫu khách hàng, mẫu quy trình và kiểm toán viên.
2. Lấy bằng chứng chỉ đọc từ hệ thống có thẩm quyền; ghi nguồn, truy vấn và dấu thời gian trích xuất.
3. Chọn mẫu theo rủi ro: P1/P2, truy cập đặc quyền, thay đổi khẩn cấp, sao lưu thất bại, sự cố lặp lại, kết thúc khách hàng và ngoại lệ được ưu tiên.
4. Kiểm thử riêng hiệu quả thiết kế và hiệu quả vận hành. Quy trình có tài liệu không chứng minh được đã thực hiện.
5. Ghi nhận tiêu chí, bằng chứng, tình trạng, nguyên nhân, tác động, mức rủi ro và khuyến nghị.
6. Trao đổi tính chính xác dữ kiện với Process Owner; không cho phép chủ sở hữu che giấu hoặc viết lại bằng chứng.
7. Giao chủ sở hữu hành động khắc phục, hạn và kiểm soát bù trừ tạm thời.
8. Kiểm thử lại hiệu quả độc lập trước khi đóng.
9. Chuyển cấp ngay phát hiện nghiêm trọng tới Service Director và Security/thẩm quyền khách hàng khi phù hợp.

## 3. Mức độ phát hiện và chuyển cấp
- **Nghiêm trọng:** truy cập trái phép đang diễn ra, lộ bí mật, mất dữ liệu trọng yếu, thay đổi phá hủy chưa duyệt hoặc quyền truy cập sau kết thúc chưa xác minh. Cô lập ngay; thông báo Security/thẩm quyền khách hàng được chỉ định; Ban quản lý rà soát.
- **Cao:** lỗi SLA/kiểm soát trọng yếu, Major Incident lặp lại, thay đổi Production chưa duyệt, khả năng khôi phục thất bại hoặc khoảng trống sẵn sàng trọng yếu. Bắt buộc có kế hoạch khắc phục và theo dõi quản lý.
- **Trung bình:** thực thi quy trình không nhất quán với tác động giới hạn; giao hành động khắc phục và hạn.
- **Thấp:** cải tiến tài liệu/hiệu quả, không có lỗi kiểm soát trọng yếu.

Mức độ phải xem xét phơi nhiễm thực tế, khả năng xảy ra, tác động, phạm vi và kiểm soát bù trừ. Nghĩa vụ thông báo theo hợp đồng/khách hàng được ưu tiên.

## 4. Mẫu báo cáo kiểm toán
Mã kiểm toán; phạm vi; kỳ; kiểm toán viên; Process Owner; phương pháp mẫu; cỡ mẫu; nguồn bằng chứng; kiểm soát được kiểm thử; đạt/không đạt; phát hiện; mức độ; rủi ro; nguyên nhân; hành động khắc phục; chủ sở hữu; hạn; phản hồi Ban quản lý; ngày kiểm thử lại; kết quả hiệu quả; phê duyệt đóng.

## 5. KPI bảo đảm
Phát hiện Critical/High quá hạn; tỷ lệ phát hiện lặp lại; hiệu quả hành động khắc phục; hoàn thành rà soát truy cập đặc quyền; số thay đổi trái phép; phạm vi kiểm thử khôi phục; tuân thủ bằng chứng ticket.
