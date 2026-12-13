# Chính sách Vận hành Dịch vụ Thuê ngoài CNTT và Dịch vụ Quản lý

**Mã chính sách:** MSTAR-ITOS-POL-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo

## 1. Tuyên bố chính sách

Tất cả dịch vụ CNTT thuê ngoài và dịch vụ quản lý phải được lập kế hoạch, ủy quyền, cung cấp, đo lường và kết thúc thông qua các kiểm soát có tài liệu. Phạm vi hợp đồng, ủy quyền của khách hàng, yêu cầu an toàn thông tin và yêu cầu bằng chứng là các ràng buộc bắt buộc trong vận hành.

## 2. Phạm vi

Áp dụng cho nhân viên, nhà thầu, nhà thầu phụ và nhà cung cấp được phê duyệt khi cung cấp hoặc hỗ trợ:
- Service Desk và hỗ trợ người dùng cuối;
- máy chủ, lưu trữ, ảo hóa, sao lưu và Cloud;
- mạng, firewall, Wi-Fi, kết nối và viễn thông;
- danh tính, endpoint, email và dịch vụ cộng tác;
- giám sát, bảo trì, an ninh mạng và quản trị an toàn thông tin;
- hỗ trợ onsite và phối hợp bên thứ ba.

Hợp đồng khách hàng và pháp luật áp dụng được ưu tiên khi đặt ra nghĩa vụ nghiêm ngặt hơn. Không quy trình nào được làm suy yếu yêu cầu hợp đồng hoặc pháp lý.

## 3. Các nguyên tắc không được thỏa hiệp

1. **Ưu tiên hợp đồng:** không thực hiện công việc ngoài phạm vi đã duyệt nếu chưa có ủy quyền và xử lý thương mại được ghi nhận.
2. **Ủy quyền khách hàng:** hành động ảnh hưởng tới hệ thống, dữ liệu, dịch vụ hoặc chi phí khách hàng phải có phê duyệt của người được ủy quyền, trừ hành động khẩn cấp đã định nghĩa.
3. **Một hồ sơ có thẩm quyền:** mọi hoạt động dịch vụ phải truy vết được trong ITSM hoặc hệ thống hồ sơ được chỉ định.
4. **Đặc quyền tối thiểu:** yêu cầu danh tính riêng, MFA, quyền theo vai trò, quyền đặc quyền có thời hạn và ghi nhận kiểm toán khi được công nghệ hỗ trợ.
5. **Không dùng thông tin xác thực cá nhân dùng chung:** không lưu thông tin xác thực trong email cá nhân, chat, bảng tính hoặc source code.
6. **Phân tách nhiệm vụ:** khi khả thi, người yêu cầu, người phê duyệt và người triển khai phải là các vai trò khác nhau đối với thay đổi rủi ro cao.
7. **Đóng việc dựa trên bằng chứng:** tác vụ chỉ hoàn tất khi có kết quả kỹ thuật, xác nhận khách hàng và hồ sơ bắt buộc.
8. **Khả năng phục hồi:** trách nhiệm dịch vụ trọng yếu phải có nhân sự chính và dự phòng; runbook phải đủ rõ để kỹ sư đủ năng lực khác sử dụng.
9. **Xử lý dữ liệu an toàn:** chỉ truy cập, lưu trữ, chuyển giao và tiêu hủy thông tin khách hàng bằng phương thức được phê duyệt.
10. **Cải tiến liên tục:** sự cố tái diễn, vi phạm SLA, phát hiện kiểm toán và phản hồi khách hàng phải được đánh giá để có hành động xử lý nguyên nhân hệ thống.

## 4. Thẩm quyền và trách nhiệm giải trình

- Ban quản lý phê duyệt chính sách, khẩu vị rủi ro, danh mục dịch vụ, cam kết nguồn lực và ngoại lệ trọng yếu.
- Service Manager sở hữu hiệu suất dịch vụ đầu-cuối và quản trị dịch vụ khách hàng.
- Process Owner duy trì quy trình, kiểm soát, KPI và đào tạo.
- Technical Lead phê duyệt phương án kỹ thuật trong phạm vi được ủy quyền.
- Engineer thực hiện công việc đã được phép và ghi nhận bằng chứng.
- Account Manager sở hữu quan hệ thương mại và điều phối thay đổi hợp đồng.
- Customer Service Owner phê duyệt quyết định và nghiệm thu phía khách hàng.
- Security / Privacy Owner tư vấn về sự cố an toàn thông tin, truy cập, xử lý dữ liệu và lưu giữ.

Mỗi quy trình bắt buộc phải có RACI. Nhóm nhỏ có thể kiêm nhiệm vai trò, nhưng nhiệm vụ phê duyệt và thực thi không tương thích phải được bù bằng rà soát độc lập.

## 5. Kiểm soát bắt buộc

### 5.1 Kiểm soát khách hàng và hợp đồng
- Duy trì hồ sơ khách hàng chính và mã định danh khách hàng duy nhất.
- Duy trì hợp đồng đã ký, phạm vi, danh mục dịch vụ, SLA, ngoại lệ, giờ hỗ trợ, địa điểm, quan hệ phụ thuộc và liên hệ được ủy quyền.
- Ghi nhận giả định, trách nhiệm khách hàng, phụ thuộc bên thứ ba và rủi ro đã biết.
- Mọi thay đổi phạm vi phải qua đánh giá tác động và phê duyệt bằng văn bản.

### 5.2 Kiểm soát vận hành dịch vụ
- Ghi nhận mọi sự cố, yêu cầu, vấn đề và thay đổi.
- Gán danh mục, mức ảnh hưởng, tính khẩn cấp, mức ưu tiên, chủ sở hữu và dấu thời gian.
- Theo dõi đồng hồ SLA và chuyển cấp trước khi vi phạm.
- Ghi nhận cập nhật có ý nghĩa và trao đổi với khách hàng.
- Yêu cầu bằng chứng triển khai và xác thực trước khi đóng.
- Rà soát sự cố tái diễn và rủi ro chưa giải quyết.

### 5.3 Kiểm soát thay đổi
- Phân loại thay đổi tiêu chuẩn, thông thường và khẩn cấp.
- Đánh giá ảnh hưởng, rủi ro, gián đoạn, an toàn thông tin, phụ thuộc, kiểm thử và rollback.
- Nhận ủy quyền của khách hàng và phê duyệt nội bộ theo mức rủi ro.
- Lập lịch, thông báo, triển khai, xác thực và đóng.
- Thực hiện rà soát sau triển khai đối với thay đổi thất bại, khẩn cấp và rủi ro cao.

### 5.4 Kiểm soát an toàn thông tin và truy cập
- Sử dụng danh tính người dùng riêng và MFA cho truy cập đặc quyền khi được hỗ trợ.
- Chỉ lưu bí mật trong Vault hoặc PAM được phê duyệt.
- Cấp quyền theo khách hàng, hệ thống, vai trò, mục đích và thời hạn.
- Ghi log truy cập đặc quyền và rà soát định kỳ.
- Thu hồi quyền kịp thời khi đổi vai trò, kết thúc hợp đồng hoặc chấm dứt công việc.
- Tuyệt đối không đưa mật khẩu, API key, mã khôi phục hoặc private key vào repository này.

### 5.5 Kiểm soát sao lưu và khôi phục
- Xác định workload được bảo vệ, thời hạn lưu, mã hóa, bản sao offsite/immutable khi phù hợp, RPO/RTO và chủ sở hữu.
- Giám sát kết quả job và ngoại lệ.
- Kiểm thử khôi phục theo tần suất dựa trên rủi ro và lưu bằng chứng.
- Một job sao lưu thành công không tự nó chứng minh khả năng khôi phục.

### 5.6 Kiểm soát nhà cung cấp
- Ghi nhận phụ thuộc dịch vụ, chủ sở hữu nhà cung cấp, hợp đồng hỗ trợ, tuyến chuyển cấp và ngày gia hạn.
- Đánh giá quyền truy cập, xử lý dữ liệu, khả năng phục hồi và cam kết dịch vụ của nhà cung cấp.
- Theo dõi sự cố nhà cung cấp và mức đóng góp vào SLA.

## 6. Ngoại lệ và công việc khẩn cấp

Ngoại lệ phải nêu lý do nghiệp vụ, khách hàng/hệ thống bị ảnh hưởng, rủi ro, kiểm soát bù trừ, người phê duyệt, ngày hết hạn và người khắc phục. Hành động khẩn cấp phải giới hạn ở việc khôi phục hoặc bảo vệ dịch vụ, được ghi nhận sớm nhất có thể và rà soát sau sự kiện. Việc thường xuyên dùng luồng khẩn cấp phải dẫn tới hành động khắc phục.

## 7. Hồ sơ và lưu giữ

Hồ sơ bao gồm hợp đồng, phê duyệt, ticket, thay đổi, log truy cập, bằng chứng giám sát, báo cáo bảo trì, kiểm thử khôi phục, báo cáo khách hàng và chứng nhận kết thúc. Thời hạn lưu giữ phải theo hợp đồng, pháp luật, chính sách an toàn thông tin và nhu cầu nghiệp vụ. Không tự đặt một thời hạn lưu giữ chung cho mọi loại hồ sơ.

## 8. Không tuân thủ

Nghi ngờ không tuân thủ, lộ dữ liệu, truy cập trái phép, bỏ sót kiểm soát trọng yếu hoặc rủi ro SLA đáng kể phải được chuyển cấp tới Service Manager và chủ sở hữu Security/Ban quản lý liên quan. Hành động khắc phục phải có chủ sở hữu, hạn hoàn thành và bằng chứng đóng.

## 9. Rà soát

Rà soát ít nhất hằng năm, sau thay đổi trọng yếu mô hình dịch vụ, sự cố lớn, phát hiện kiểm toán đáng kể hoặc thay đổi nghĩa vụ pháp lý/hợp đồng.
