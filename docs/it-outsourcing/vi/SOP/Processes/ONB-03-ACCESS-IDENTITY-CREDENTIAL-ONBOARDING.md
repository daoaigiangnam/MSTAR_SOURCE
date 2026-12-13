# ONB-03 — Tiếp nhận Truy cập, Danh tính và Thông tin xác thực

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-ONB-03-SOP-001 |
| Phiên bản | 1.0.0 |
| Trạng thái | DỰ THẢO — CHƯA CÓ HIỆU LỰC |
| Chủ sở hữu tài liệu | Theo RACI quy trình và Service Pack khách hàng. |
| Process Owner | Chưa xác lập tên/chức danh cụ thể — bắt buộc chỉ định trước ban hành |
| Người soạn | Chờ ghi nhận trong hồ sơ phê duyệt |
| Người rà soát | Chờ chỉ định và ký xác nhận |
| Người phê duyệt | Chờ chỉ định theo thẩm quyền MSTAR |
| Ngày hiệu lực | Chưa có — chỉ xác lập sau phê duyệt |
| Ngày rà soát tiếp theo | Xác định tại thời điểm phê duyệt; rà soát sớm khi có thay đổi trọng yếu |
| Phân loại | Theo chính sách phân loại thông tin MSTAR và hợp đồng khách hàng |
| Phân phối | Nhân sự MSTAR và bên liên quan được cấp quyền theo nhu cầu công việc |
| Bản gốc có kiểm soát | Kho tài liệu MSTAR được chỉ định; bản Git là bản làm việc cho đến khi ban hành |

**Nguyên tắc:** Không sử dụng SOP này như tài liệu có hiệu lực khi trạng thái chưa chuyển sang “Đã phê duyệt/Có hiệu lực”. Không tự điền SLA, thẩm quyền hoặc thời hạn lưu trữ nếu chưa có nguồn được phê duyệt.

## Đầu vào
Yêu cầu truy cập đã duyệt, người dùng định danh, hệ thống/vai trò, mục đích nghiệp vụ, người bảo trợ, thời hạn, chính sách khách hàng, MFA/PAM/Vault.

## Luồng
Yêu cầu → xác minh người bảo trợ/phạm vi → phê duyệt → cấp quyền → kiểm thử/ghi log → rà soát → thu hồi.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Yêu cầu truy<br/>cập] --> B[Xác minh danh<br/>tính, người bảo<br/>trợ và mục đích]
 B --> C{Đã đủ phê<br/>duyệt?}
 C -- Không --> D[Từ chối / Yêu<br/>cầu làm rõ]
 C -- Có --> E[Cấp quyền định<br/>danh theo<br/>nguyên tắc đặc<br/>quyền tối thiểu]
 E --> F[Kiểm thử MFA,<br/>logging và<br/>Vault]
 F --> G[Đăng ký ngày<br/>hết hạn và lịch<br/>rà soát]
 G --> H[Rà soát định kỳ<br/>/ Thu hồi]
```

## Quy trình
1. Yêu cầu quyền theo từng người được định danh; cấm tài khoản dùng chung trừ khi không thể tránh, được phê duyệt rõ và có khả năng truy vết từng cá nhân qua PAM.
2. Xác thực danh tính, trạng thái làm việc/phân công, người bảo trợ khách hàng, hệ thống, vai trò, mục đích, đặc quyền và ngày hết hạn.
3. Nhận phê duyệt của chủ hệ thống khách hàng và Security đối với truy cập đặc quyền/nhạy cảm.
4. Cấp danh tính riêng, MFA và đặc quyền tối thiểu; phân tách tenant/môi trường khách hàng.
5. Chỉ lưu bí mật trong Vault/PAM được duyệt; ghi tham chiếu Vault, không ghi giá trị bí mật.
6. Kiểm thử truy cập, logging, ghi phiên khi yêu cầu và giới hạn nguồn/mạng đã duyệt.
7. Ghi ngày cấp, người phê duyệt, chủ sở hữu, ngày hết hạn, ngày rà soát và tuyến thu hồi khẩn cấp.
8. Rà soát truy cập khi đổi vai trò, thay đổi hợp đồng, tái xác nhận định kỳ và nghi ngờ bị xâm phạm.
9. Thu hồi kịp thời khi kết thúc phân công; xác minh việc gỡ quyền trong log hệ thống.

## Kiểm soát và bằng chứng
Không dùng email/điện thoại cá nhân làm kênh khôi phục tổ chức duy nhất cho hạ tầng dùng chung; không lưu bí mật trong source control, ticket, chat hoặc bảng tính. Bằng chứng: FRM-007, phê duyệt, tham chiếu audit Vault, kiểm thử và bằng chứng thu hồi. KPI: rà soát truy cập quá hạn, tài khoản mồ côi, ngoại lệ truy cập đặc quyền.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-007 — Sổ Truy cập (chỉ metadata)
Mã yêu cầu truy cập / Khách hàng:  
Người dùng được định danh / Danh tính tổ chức:  
Hệ thống / Môi trường / Vai trò / Đặc quyền:  
Mục đích / Người bảo trợ / Người phê duyệt khách hàng:  
Yêu cầu MFA / Giới hạn nguồn / PAM:  
Tham chiếu Vault (không ghi giá trị bí mật):  
Người cấp / Ngày cấp:  
Ngày hết hạn / Ngày tái xác nhận:  
Lần rà soát gần nhất / Người rà soát:  
Ngày thu hồi / Phương thức / Bằng chứng:

### FRM-023 — Ma trận Năng lực và Phạm vi Hỗ trợ Nhân sự
Khách hàng / tower dịch vụ / vai trò / cấp L1-L6:  
Nhân sự chính / dự phòng được chỉ định (chỉ lưu tham chiếu danh tính):  
Kỹ năng kỹ thuật bắt buộc / tri thức riêng khách hàng / ngôn ngữ:  
Đào tạo / chứng chỉ / ngày hết hạn:  
Đánh giá năng lực quan sát được / người đánh giá / ngày / kết quả:  
Tác vụ được ủy quyền / hồ sơ truy cập / tham chiếu phê duyệt:  
Ca trực / on-call / phạm vi thay thế khi nghỉ phép:  
Phụ thuộc vào một cá nhân / biện pháp giảm thiểu:  
Khắc phục / chủ sở hữu / hạn / đánh giá lại:

### FRM-027 — Chuyển Dữ liệu và Ngoại lệ An toàn Thông tin
Khách hàng / chủ sở hữu dữ liệu / mã yêu cầu / mục đích:  
Phân loại dữ liệu / nhóm dữ liệu / chủ thể dữ liệu nếu áp dụng:  
Tập dữ liệu / sản lượng / nguồn / đích / người nhận:  
Căn cứ pháp lý/hợp đồng và tham chiếu ủy quyền:  
Phương thức chuyển / mã hóa / kiểm soát truy cập:  
Tối thiểu hóa / che dữ liệu / xác thực toàn vẹn:  
Thời hạn lưu / ngày xóa / kiểm tra legal hold:  
Bên thứ ba/bên xử lý phụ / địa điểm:  
Rủi ro / kiểm soát bù trừ / ngày hết hạn ngoại lệ:  
Phê duyệt Security/Privacy / khách hàng:  
Bằng chứng chuyển / biên nhận / xác nhận xóa:

## Điều kiện kích hoạt và đầu vào
Nhân sự/nhà cung cấp được định danh cần quyền khách hàng, đổi vai trò, đổi đặc quyền, tái xác nhận hoặc thu hồi quyền.

## Cổng kết thúc
Hoàn tất khi danh tính/người bảo trợ được xác minh, phê duyệt khách hàng/hệ thống/Security được ghi nhận, quyền tối thiểu được cấp và kiểm thử, ngày hết hạn/rá soát được lên lịch, metadata Vault được đăng ký mà không lưu bí mật.

## Chuyển cấp và ngoại lệ
Chuyển cấp thiếu/mâu thuẫn phê duyệt, sai danh tính, quyền đặc quyền, phụ thuộc tài khoản dùng chung, lỗi MFA/logging, truy cập khẩn cấp ngoài luồng thường hoặc nghi ngờ lộ bí mật tới Security và chủ hệ thống khách hàng. Từ chối/giữ yêu cầu cho tới khi thẩm quyền rõ; truy cập khẩn cấp theo break-glass.


## Kiểm soát hồ sơ, sai lệch và cải tiến

### Kiểm soát hồ sơ
Hồ sơ phát sinh từ SOP này phải truy vết được tới khách hàng/dịch vụ, mã quy trình, mã công việc hoặc CI liên quan; ghi nhận ngày giờ và múi giờ, người thực hiện, người phê duyệt, trạng thái và tham chiếu bằng chứng. Lưu hồ sơ tại hệ thống/kho được MSTAR và khách hàng (nếu áp dụng) chỉ định; áp dụng phân quyền, bảo vệ tính toàn vẹn, sao lưu và lịch lưu giữ theo hợp đồng/chính sách được phê duyệt. Không tự đặt thời hạn lưu giữ khi chưa có căn cứ. Bản ghi chứa dữ liệu nhạy cảm phải được tối thiểu hóa và che thông tin không cần thiết.

### Sai lệch và hành động khắc phục
Khi không đáp ứng bước kiểm soát, tiêu chí chấp nhận, thẩm quyền hoặc SLA áp dụng, người phát hiện phải ghi nhận sai lệch, ngăn tác động lan rộng, thông báo Process Owner và chuyển cấp theo mức độ. Hồ sơ sai lệch tối thiểu gồm: mã tham chiếu; yêu cầu không đáp ứng; mô tả và thời điểm; tác động/rủi ro; biện pháp tức thời; nguyên nhân; hành động khắc phục/phòng ngừa; chủ sở hữu; hạn hoàn thành; người chấp thuận ngoại lệ; ngày hết hạn ngoại lệ; bằng chứng xác minh hiệu lực và ngày đóng. Không cho phép ngoại lệ vô thời hạn.

### Năng lực và truyền thông
Nhân sự chỉ được thực hiện nhiệm vụ trong phạm vi năng lực và quyền được giao. Process Owner/Service Manager phải xác định nhóm cần đào tạo, nội dung, hình thức, đánh giá hiểu biết và hồ sơ hoàn tất trước ngày hiệu lực hoặc trước khi giao nhiệm vụ. Thay đổi có ảnh hưởng vai trò, công cụ, thẩm quyền hoặc kiểm soát phải được truyền thông tới các bên liên quan.

### Rà soát và kiểm soát thay đổi
Process Owner rà soát SOP tối thiểu mỗi năm một lần và ngay khi có thay đổi hợp đồng, pháp lý, công nghệ, tổ chức, rủi ro, công cụ, phát hiện kiểm toán hoặc sự cố trọng yếu. Mọi sửa đổi phải có đánh giá tác động, người soạn, người rà soát, người phê duyệt, phiên bản mới, ngày hiệu lực và bằng chứng truyền thông/đào tạo. Bản cũ phải được đánh dấu bị thay thế và ngăn sử dụng nhầm.

## Điều kiện phát hành và áp dụng
SOP này chỉ được chuyển sang trạng thái **Có hiệu lực** sau khi hoàn tất tất cả điều kiện sau: (1) Process Owner được chỉ định bằng tên/chức danh; (2) nội dung nghiệp vụ, RACI và một vai trò A nội bộ cho từng hoạt động được xác nhận; (3) thẩm quyền khách hàng và thông số SLA/OLA được ánh xạ từ nguồn có hiệu lực; (4) biểu mẫu nhúng được đối soát với bản master; (5) các rà soát Security/Privacy/Legal/Finance được thực hiện khi thuộc phạm vi; (6) kho hồ sơ và thời hạn lưu giữ được xác định theo chính sách/hợp đồng; (7) nhân sự liên quan hoàn tất đào tạo; (8) người có thẩm quyền ký phê duyệt và ngày hiệu lực được ghi trong kiểm soát tài liệu. Trước thời điểm đó, SOP chỉ là bản dự thảo để rà soát, không dùng làm căn cứ triển khai Production.
