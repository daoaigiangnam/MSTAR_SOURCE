# 3. Các phân hệ và quy trình nghiệp vụ

## 3.1. Nền tảng lõi
Quản lý khách hàng, tổ chức, chi nhánh, phòng ban, địa điểm, nhân viên, người dùng, tài khoản dịch vụ, vai trò, quyền, MFA/SSO, cấu hình, hạn mức, nhật ký kiểm toán và thông báo. Quyền phải được gán theo phạm vi khách hàng và tài nguyên; không viết điều kiện nghiệp vụ phụ thuộc cứng vào tên vai trò.

## 3.2. Quản lý dịch vụ CNTT (ITSM)
- Yêu cầu dịch vụ, sự cố, vấn đề, thay đổi.
- Ticket, bình luận, tệp đính kèm, hàng đợi, phân công.
- Danh mục, mức ưu tiên, lịch sử trạng thái.
- Danh mục dịch vụ, lịch SLA, điều kiện tạm dừng và chuyển cấp.
- Cơ sở tri thức và đánh giá khách hàng.

Ticket có thể liên kết khách hàng, địa điểm, người yêu cầu, tài sản, dịch vụ, SLA, cảnh báo giám sát, Incident hoặc Change. Mỗi lần đổi trạng thái phải lưu người thực hiện, thời gian, trạng thái cũ/mới và lý do.

## 3.3. Quản lý tài sản CNTT (ITAM)

### Nhóm tài sản
- Thiết bị đầu cuối: PC Windows, laptop, workstation, Mac và Linux.
- Hạ tầng: máy chủ vật lý/ảo, NAS/lưu trữ, firewall, router, switch, Access Point, máy in, camera, IP Phone.
- Phần mềm: sản phẩm, bản cài đặt, giấy phép và quyền sử dụng.

### Vòng đời tài sản
Yêu cầu → phê duyệt → mua sắm → tiếp nhận → ghi nhận → bàn giao → sử dụng → bảo trì/điều chuyển → thu hồi → thanh lý.

Thông tin gồm mã tài sản, loại, hãng/model, số serial và định danh khác, ngày mua/bảo hành, khách hàng/địa điểm, người sử dụng, nhà cung cấp, hợp đồng, trạng thái và lịch sử bảo trì. Không coi số serial là khóa duy nhất toàn hệ thống.

## 3.4. Quản lý Agent
Đăng ký và định danh; phiên bản; nhịp kết nối; chính sách; kiểm kê; danh mục tác vụ được phép; kết quả tác vụ; thu hồi; cách ly và gỡ bỏ.

## 3.5. Giám sát vận hành hạ tầng
Giám sát LAN/WAN, firewall, VPN, switch, Wi-Fi, server, ảo hóa, NAS, database, backup, website, domain và SSL/TLS.

M-Tech Care quản lý ánh xạ khách hàng/tài sản, tình trạng bộ kết nối, vòng đời cảnh báo, cửa sổ bảo trì và quy tắc chuyển sự kiện thành Ticket. Công cụ giám sát chuyên dụng chịu trách nhiệm thu thập chỉ số gốc và lưu chuỗi thời gian.

## 3.6. Vận hành an toàn thông tin
Theo dõi tình trạng bảo mật thiết bị, bản vá, lỗ hổng, Antivirus/EDR, rà soát firewall và tài khoản đặc quyền, sự cố bảo mật, khắc phục và ngoại lệ. Agent trực tuyến không đồng nghĩa thiết bị đạt chuẩn; phải xác định tiêu chí, bằng chứng, thời điểm cập nhật và trạng thái ngoại lệ.

## 3.7. Quản trị CNTT và hỗ trợ ISO 27001
Quản lý phiên bản chính sách/quy trình, chủ sở hữu, người phê duyệt, ngày hiệu lực/ngày rà soát; danh mục rủi ro, đánh giá và xử lý rủi ro; danh mục kiểm soát; Bản tuyên bố áp dụng (SoA); kế hoạch đánh giá, phát hiện, hành động khắc phục, bằng chứng và rà soát quyền truy cập.

Tính áp dụng của từng kiểm soát phụ thuộc phạm vi ISMS và đánh giá rủi ro của doanh nghiệp.

## 3.8. Bộ máy quy trình và checklist
Các thành phần: sự kiện kích hoạt, điều kiện có kiểu dữ liệu rõ ràng, công việc, hạn hoàn thành, người phụ trách, phê duyệt, bằng chứng, chuyển cấp và hoàn tất. Định nghĩa quy trình phải có phiên bản; quy trình đang chạy tiếp tục tham chiếu phiên bản đã khởi tạo.

### Ví dụ: Quy trình nhân viên nghỉ việc
1. HR gửi thông báo nghỉ việc đã được xác thực.
2. Hệ thống tạo danh sách công việc IT và kiểm tra ngày hiệu lực/phạm vi.
3. Thu hồi hoặc vô hiệu hóa quyền qua tích hợp danh tính đã được phê duyệt.
4. Thu hồi thiết bị và cập nhật người đang giữ tài sản.
5. Chủ sở hữu nghiệp vụ xem xét việc lưu trữ dữ liệu/email.
6. Kiểm tra kết quả và đính kèm bằng chứng.
7. Đóng quy trình, lưu nhật ký kiểm toán.

Thao tác ảnh hưởng lớn đến tài khoản phải có phê duyệt; không thực hiện chỉ dựa vào webhook chưa xác minh.

## 3.9. KPI và chất lượng dịch vụ
Theo dõi thời gian phản hồi đầu tiên, thời gian tiếp nhận/xử lý trung bình, tỷ lệ đạt SLA, tỷ lệ mở lại, xử lý ngay lần đầu, Ticket tồn/quá hạn, độ phủ kiểm kê, tình trạng Agent, độ sẵn sàng, bảo trì định kỳ, đánh giá khách hàng và thời gian khắc phục phát hiện bảo mật. Công thức KPI phải có phiên bản; giữ nguyên công thức đang vận hành nếu chưa được phê duyệt thay đổi.

## 3.10. Cổng khách hàng
Khách hàng có thể tạo/theo dõi yêu cầu, xem tài sản được cấp quyền, xem tổng quan dịch vụ, SLA, báo cáo, phê duyệt một số thay đổi, đánh giá dịch vụ và đọc tài liệu đã công bố. Không hiển thị ghi chú nội bộ, thông tin xác thực, dữ liệu giám sát thô hoặc dữ liệu của khách hàng khác.

## 3.11. Cổng Web Portal và quy trình tiếp nhận Ticket

### 3.11.1. Trải nghiệm phía khách hàng
1. Người dùng đăng nhập Portal và chọn **Tạo yêu cầu hỗ trợ**.
2. Chọn danh mục dịch vụ/loại yêu cầu (Incident, Service Request hoặc câu hỏi), địa điểm và tài sản/dịch vụ liên quan nếu có.
3. Nhập tiêu đề, mô tả, mức độ ảnh hưởng, số người bị ảnh hưởng, thời điểm bắt đầu và thông tin liên hệ; đính kèm ảnh/tệp theo chính sách.
4. Hệ thống kiểm tra dữ liệu bắt buộc, quyền gửi yêu cầu, danh mục dịch vụ đang hiệu lực và cảnh báo trùng lặp nếu phát hiện yêu cầu tương tự.
5. Tạo Ticket, cấp mã tham chiếu, ghi nhận thời điểm tiếp nhận và gửi xác nhận qua Portal/email/kênh thông báo đã cấu hình.
6. Khách hàng theo dõi tiến độ, bổ sung thông tin và trao đổi trong phần hội thoại công khai.
7. Khi IT đề nghị xác nhận, khách hàng xác nhận kết quả hoặc yêu cầu hỗ trợ tiếp; sau khi đóng có thể đánh giá dịch vụ.

### 3.11.2. Luồng xử lý phía IT
1. **Tiếp nhận:** Ticket vào hàng đợi theo khách hàng, dịch vụ, giờ hỗ trợ và nhóm phụ trách.
2. **Phân loại:** xác định loại Ticket, danh mục, dịch vụ, tài sản liên quan, mức độ ảnh hưởng và mức ưu tiên theo ma trận tác động/khẩn cấp.
3. **Tính SLA:** áp dụng chính sách SLA của hợp đồng/dịch vụ, lịch làm việc, ngày nghỉ, thời điểm bắt đầu và quy tắc tạm dừng được quy định.
4. **Phân công:** tự động định tuyến theo khách hàng/dịch vụ/kỹ năng/địa điểm hoặc điều phối viên phân công thủ công.
5. **Chẩn đoán:** kiểm tra thông tin, lịch sử tài sản, sự cố tương tự, Knowledge Base và cảnh báo giám sát; yêu cầu khách hàng bổ sung nếu thiếu.
6. **Xử lý:** kỹ thuật viên cập nhật công việc, thời gian, kết quả, nguyên nhân và bằng chứng; trao đổi nội bộ ở kênh riêng, cập nhật khách hàng ở phần công khai.
7. **Chuyển cấp:** chuyển nhóm/cấp chuyên môn khi quá ngưỡng SLA, vượt thẩm quyền hoặc cần nhà cung cấp; giữ nguyên lịch sử và người chịu trách nhiệm.
8. **Chờ phản hồi:** nếu cần khách hàng hoặc bên thứ ba cung cấp thông tin, chuyển trạng thái chờ đúng lý do; chỉ tạm dừng SLA khi chính sách hợp đồng cho phép.
9. **Xác nhận và đóng:** kỹ thuật viên ghi giải pháp, nguyên nhân và kết quả; khách hàng xác nhận hoặc hệ thống đóng theo chính sách sau thời gian chờ. Quy định rõ trường hợp mở lại.
10. **Đánh giá và cải tiến:** thu thập CSAT, cập nhật Knowledge Base khi phù hợp, phân tích SLA/KPI và liên kết Problem/Change nếu có nguyên nhân gốc.

### 3.11.3. Vòng đời trạng thái Ticket đề xuất

`New → Submitted → Triaged → Assigned → In Progress → Pending Customer / Pending Vendor / Pending Change → Resolved → Closed`

Các nhánh bổ sung: `Rejected`, `Cancelled`, `Reopened`, `Escalated`. Trạng thái thực tế cần được chuẩn hóa trong cấu hình; không cho phép chuyển trạng thái tùy ý. Mỗi chuyển trạng thái phải kiểm tra quyền, điều kiện, trường bắt buộc và lưu audit event.

### 3.11.4. Quy tắc nghiệp vụ bắt buộc
- Một Ticket có mã duy nhất, Tenant/khách hàng, người yêu cầu, kênh tiếp nhận, dịch vụ, loại, mức ưu tiên, SLA và lịch sử trạng thái.
- Phân biệt **trao đổi công khai** với **ghi chú nội bộ** ở mức dữ liệu và API; mặc định ghi chú nội bộ không bao giờ xuất hiện trên Portal/email gửi khách hàng.
- SLA lưu riêng thời điểm phản hồi đầu tiên, thời điểm xử lý/giải quyết, thời gian tạm dừng và lý do; tính theo lịch dịch vụ và phiên bản chính sách.
- Hỗ trợ chống Ticket trùng, Ticket liên quan, Ticket cha/con, Incident lớn và liên kết Problem/Change/Asset/Monitoring Alert.
- Mọi tệp đính kèm phải kiểm tra quyền truy cập khi tải xuống, quét mã độc, giới hạn loại/kích thước và lưu bằng kho tệp riêng tư.
- Thông báo không được chứa bí mật hoặc nội dung ghi chú nội bộ; liên kết Portal phải yêu cầu xác thực.
- Có thể tạo Ticket từ email, API, Zalo/Bitrix24 hoặc cảnh báo giám sát, nhưng phải chuẩn hóa cùng một quy trình và ghi nhận nguồn tiếp nhận.
- Khi Ticket liên quan thay đổi có rủi ro, phải tạo/ liên kết Change Request và thực hiện phê duyệt tương ứng; không dùng Ticket thay thế quy trình Change.

### 3.11.5. Phân quyền Portal
- Người yêu cầu: tạo và xem yêu cầu của chính mình; phản hồi và xác nhận.
- Người dùng khách hàng: xem yêu cầu của bản thân hoặc phạm vi được ủy quyền.
- Quản trị viên khách hàng: quản lý người dùng Portal và xem báo cáo/phạm vi đơn vị được cấp.
- Nhân viên IT: xem hàng đợi theo khách hàng và quyền phụ trách; tách quyền trao đổi công khai/nội bộ.
- Quản lý dịch vụ: điều phối, chuyển cấp, theo dõi SLA và báo cáo.

## 3.12. Trợ lý AI
Giai đoạn đầu: phân loại/tóm tắt Ticket, tra cứu tri thức được phép, gợi ý xử lý, tóm tắt sự cố và soạn báo cáo. Việc truy xuất phải tuân thủ quyền và phạm vi khách hàng, dẫn nguồn hồ sơ, không đưa bí mật vào lời nhắc và yêu cầu con người phê duyệt thao tác đặc quyền/gây gián đoạn.

## 3.13. Tình huống mẫu: NAS phát cảnh báo
Công cụ giám sát phát hiện → bộ kết nối xác thực và chuẩn hóa → đối chiếu khách hàng/thiết bị → loại cảnh báo trùng → tạo/cập nhật Incident và Ticket → phân công kỹ thuật viên → thông báo khách hàng → xử lý và lưu bằng chứng → cảnh báo phục hồi → đóng Ticket theo quy trình → cập nhật SLA và lịch sử tài sản.
