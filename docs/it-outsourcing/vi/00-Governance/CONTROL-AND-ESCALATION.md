# Tiêu chuẩn Kiểm soát Vận hành, Chuyển cấp và Bằng chứng

**Mã tài liệu:** MSTAR-ITOS-GOV-003 | **Phiên bản:** 1.0.0

## 1. Các cổng kiểm soát

| Cổng | Điều kiện bắt buộc | Bằng chứng |
|---|---|---|
| Chấp nhận cơ hội | Đã đánh giá mức độ phù hợp khách hàng, nhu cầu và năng lực | Hồ sơ đánh giá cơ hội |
| Phê duyệt phạm vi | Rõ phạm vi, loại trừ, sản lượng, địa điểm và giả định | Ma trận phạm vi đã ký |
| Kích hoạt hợp đồng | Hợp đồng, SLA, liên hệ và ma trận thẩm quyền có hiệu lực | Hợp đồng đã ký và hồ sơ dịch vụ |
| Nghiệm thu chuyển đổi | Đã ghi nhận tài sản, truy cập, khoảng trống, rủi ro và phụ thuộc | Checklist chuyển đổi |
| Go-live | Đạt tiêu chí sẵn sàng hoặc ngoại lệ được chấp nhận chính thức | Phê duyệt Go-live |
| Ủy quyền công việc | Có ticket/yêu cầu/thay đổi/work order hợp lệ và phê duyệt | Hồ sơ ITSM |
| Triển khai thay đổi | Đã hoàn tất rủi ro, kế hoạch, kiểm thử, rollback và phê duyệt | Hồ sơ thay đổi |
| Đóng ticket | Đã hoàn tất xử lý, bằng chứng, cập nhật khách hàng và phân loại | Nhật ký kiểm toán ticket |
| Quản trị hằng tháng | Dữ liệu đã xác thực, dịch vụ được rà soát và hành động được giao | Báo cáo/biên bản dịch vụ |
| Hoàn tất kết thúc | Bàn giao được chấp nhận, quyền đã thu hồi, nghĩa vụ đã đối soát | Chứng nhận kết thúc |

## 2. Mức ưu tiên và chuyển cấp

Mức ưu tiên phải được xác định từ **mức độ ảnh hưởng và tính khẩn cấp**, không chỉ dựa trên chức vụ của người yêu cầu.

Mô hình minh họa (hợp đồng phải quy định mục tiêu thực tế):

| Mức ưu tiên | Điều kiện điển hình | Cách xử lý nội bộ |
|---|---|---|
| P1 Nghiêm trọng | Mất dịch vụ diện rộng, dịch vụ nghiệp vụ trọng yếu không hoạt động, sự cố an toàn thông tin nghiêm trọng | Kích hoạt chỉ huy sự cố ngay, chuyển cấp kỹ thuật cấp cao và trao đổi với khách hàng |
| P2 Cao | Chức năng lớn suy giảm, ảnh hưởng nhiều người dùng, không có giải pháp tạm chấp nhận được | Phân công khẩn trương và cập nhật trạng thái định kỳ |
| P3 Trung bình | Ảnh hưởng giới hạn, có giải pháp tạm thời, ảnh hưởng chức năng nghiệp vụ thông thường | Hàng đợi ưu tiên theo quy trình thông thường |
| P4 Thấp | Vấn đề nhỏ, yêu cầu thông tin hoặc yêu cầu ít ảnh hưởng | Hàng đợi theo kế hoạch / workflow yêu cầu dịch vụ |

Hợp đồng/SLA phải định nghĩa riêng:
- giờ dịch vụ và lịch ngày nghỉ;
- mục tiêu phản hồi, cập nhật, khôi phục và giải quyết;
- quy tắc tạm dừng đồng hồ và phụ thuộc khách hàng;
- sự kiện bắt đầu/kết thúc đo lường;
- trường hợp loại trừ và bằng chứng;
- liên hệ chuyển cấp và ngưỡng thời gian.

Không được mặc định thời gian phản hồi bằng thời gian giải quyết. Không công bố các mục tiêu ví dụ như cam kết hợp đồng.

## 3. Điều kiện phải chuyển cấp

Chuyển cấp khi:
- ticket được dự báo sẽ vi phạm SLA;
- mức ảnh hưởng tăng hoặc giải pháp tạm thời không còn hiệu quả;
- nghi ngờ có sự kiện an toàn thông tin, quyền riêng tư hoặc an toàn vật lý;
- hành động vượt thẩm quyền kỹ sư hoặc phạm vi đã duyệt;
- thay đổi thất bại hoặc phải kích hoạt rollback;
- phụ thuộc nhà cung cấp đang cản trở khôi phục;
- phê duyệt của khách hàng bị chậm và rủi ro gia tăng;
- sự cố lặp lại cho thấy vấn đề mang tính hệ thống.

Hồ sơ chuyển cấp phải bao gồm mức ảnh hưởng hiện tại, hành động đã thực hiện, quyết định cần có, người phụ trách, thời điểm cập nhật tiếp theo và trạng thái trao đổi với khách hàng.

## 4. Chất lượng bằng chứng

Bằng chứng phải:
- xác định được người vận hành hoặc danh tính hệ thống tạo ra;
- có dấu thời gian và liên kết với khách hàng/hồ sơ công việc;
- đủ để chứng minh phê duyệt, thực thi và xác thực;
- được lưu tại vị trí được duyệt với quyền truy cập phù hợp;
- không chứa mật khẩu, token, mã khôi phục hoặc dữ liệu nhạy cảm không cần thiết.

Sử dụng log và ảnh chụp đã làm sạch dữ liệu. Che thông tin cá nhân và bí mật. Không tải dữ liệu dump Production của khách hàng hoặc thông tin xác thực vào source control.

## 5. Chu kỳ rà soát vận hành

| Chu kỳ | Nội dung rà soát | Chủ sở hữu |
|---|---|---|
| Hằng ngày | P1/P2, ticket tồn lâu, rủi ro SLA, cảnh báo giám sát, phạm vi nhân sự trực | Service Desk Lead / IT Lead |
| Hằng tuần | Backlog, sự cố lặp lại, thay đổi dự kiến, bảo trì, rủi ro | Service Manager |
| Hằng tháng | SLA/KPI, báo cáo dịch vụ, ngoại lệ an toàn thông tin/truy cập, bằng chứng sao lưu, hành động khách hàng | Service Manager |
| Hằng quý | Giá trị dịch vụ, năng lực, xu hướng rủi ro, hiệu suất nhà cung cấp, danh mục cải tiến | Service Director + Khách hàng |
| Hằng năm / rà soát hợp đồng | Phạm vi, SLA, giá, đường cơ sở tài sản/liên hệ, tính liên tục và gia hạn | Account + Service Manager |

## 6. Trường tối thiểu của sổ đăng ký ngoại lệ

Mã; khách hàng; dịch vụ/hệ thống; nội dung ngoại lệ; lý do; rủi ro; tác động; kiểm soát bù trừ; người phê duyệt; chủ sở hữu; ngày mở; ngày hết hạn; hạn khắc phục; trạng thái và bằng chứng đóng.
