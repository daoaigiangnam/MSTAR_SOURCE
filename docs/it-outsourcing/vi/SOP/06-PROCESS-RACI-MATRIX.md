# Ma trận RACI Cấp Quy trình

**Mã tài liệu:** MSTAR-ITOS-SOP-GOV-006 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo

Ký hiệu: A = Accountable (chịu trách nhiệm cuối cùng, mỗi hoạt động đúng một A); R = Responsible (thực hiện); C = Consulted (tham vấn); I = Informed (được thông báo). Thẩm quyền phê duyệt của khách hàng được quy định trong Ma trận Thẩm quyền và hợp đồng riêng của từng khách hàng; ma trận chung này không thay thế các quy định đó.

| Quy trình | Account | Service Mgr | Process/Team Lead | Technical Lead / Engineer | Security | Customer Owner | Supplier |
|---|---|---|---|---|---|---|---|
| PRE-01 Đánh giá cơ hội | A/R | C | I | C | C | C | I |
| PRE-02 Phạm vi | R | A | C | C | C | A* | I |
| PRE-03 Đánh giá | I | A | C | R | C | A* | C |
| PRE-04 Giải pháp/Chi phí | R | A | C | R | C | I | C |
| PRE-05 Hợp đồng/SLA | A/R | R | I | C | C | A* | C |
| ONB-01 Bàn giao | R | A | C | C | C | I | I |
| ONB-02 Khảo sát | I | A | C | R | C | A* | C |
| ONB-03 Truy cập | I | C | I | R | A/R | A* | I |
| ONB-04 Tri thức/CMDB | I | A | R | R | C | C | C |
| ONB-05 Go-live | C | A/R | R | R | C | A* | C |
| OPS-01 Ticket | I | A | R | R | C | I | C |
| OPS-02 Sự cố | I | A | R | R | C/A* | C | R |
| OPS-03 Yêu cầu | I | A | R | R | C | A* | C |
| OPS-04 Vấn đề | I | A | R | R | C | C | C |
| OPS-05 Thay đổi | I | C | A | R | C | A* | C |
| OPS-06 Giám sát | I | A | R | R | C | C | C |
| OPS-07 Bảo trì | I | A | C | R | C | A* | C |
| OPS-08 Backup/DR | I | A | C | R | C | A* | C |
| OPS-09 Truy cập/Security | I | C | C | R | A/R | A* | C |
| GOV-01 SLA/KPI | C | A | R | C | C | C | C |
| GOV-02 Báo cáo | C | A/R | R | C | C | I | I |
| GOV-03 Rủi ro/Nhà cung cấp | C | A | R | C | A* | A* | R |
| GOV-04 Cải tiến | C | A | R | R | C | A* | C |
| EXT-01 Kế hoạch kết thúc | R | A | C | C | C | A* | C |
| EXT-02 Bàn giao | I | A | R | R | C | A* | C |
| EXT-03 Đóng dịch vụ | R | A | C | R | R | A* | C |

A* là cổng ủy quyền bổ sung từ khách hàng bên ngoài (hoặc xác nhận chuyên gia được hợp đồng yêu cầu rõ ràng); đây không phải A thứ hai trong trách nhiệm quy trình nội bộ. Mỗi dòng phải duy trì đúng một A nội bộ. Với từng khách hàng, thay tên vai trò chung bằng người được ủy quyền cụ thể và xác thực thẩm quyền được giao. Nếu một người kiêm nhiều vai trò, phải có rà soát độc lập đối với phê duyệt rủi ro cao.

## Yêu cầu phân tách nhiệm vụ tối thiểu
- Người yêu cầu truy cập không được tự phê duyệt quyền truy cập đặc quyền của mình.
- Người triển khai thay đổi không nên là người phê duyệt duy nhất đối với thay đổi Production rủi ro cao.
- Chủ sở hữu rủi ro không được đơn phương chấp nhận rủi ro còn lại trọng yếu vượt thẩm quyền.
- Người lập KPI tháng không được là người xác thực duy nhất dữ liệu nguồn khi có thể rà soát độc lập.
- Người thực hiện kết thúc dịch vụ không được tự xác nhận hoàn tất thu hồi quyền; cần Security/khách hàng rà soát bằng chứng.

## Trường bắt buộc của Ma trận Thẩm quyền Khách hàng
Mã khách hàng; người được ủy quyền; vai trò; liên hệ; hệ thống; hành động được phép; hạn mức phê duyệt; thẩm quyền ngoài giờ; ngày hiệu lực; ngày hết hạn; bằng chứng; ngày xác thực gần nhất. Rà soát khi onboarding, thay đổi nhân sự và trong kỳ rà soát dịch vụ.

**Làm rõ ký hiệu RACI:** A* là cổng phê duyệt bên ngoài từ khách hàng hoặc chuyên gia, không phải phân công chịu trách nhiệm cuối cùng nội bộ lần thứ hai. A nội bộ duy nhất chịu trách nhiệm điều phối quy trình; xác nhận bên ngoài bắt buộc là điều kiện phê duyệt bổ sung và phải được ghi riêng trong Ma trận Thẩm quyền khách hàng.
