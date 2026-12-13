# Mô hình Vận hành các Tuyến Dịch vụ IT Outsourcing MSTAR

**Mã tài liệu:** MSTAR-ITOS-OPS-MODEL-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo thiết kế dịch vụ  
**Mục đích:** áp dụng một khung quản trị thống nhất cho các tuyến dịch vụ khác nhau mà không áp đặt mô hình nhân sự, workflow hoặc giả định SLA giống hệt nhau.

## 1. Kiến trúc tuyến dịch vụ

| Tuyến dịch vụ | Nhóm dịch vụ | Phạm vi điển hình |
|---|---|---|
| B2P | Service Desk | Tiếp nhận yêu cầu người dùng, xác minh danh tính, phân loại ban đầu, hỗ trợ tiêu chuẩn và trao đổi thông tin |
| B2P | Desktop / EUC / Workplace | Hỗ trợ máy tính để bàn, laptop, hệ điều hành, bộ ứng dụng năng suất, thiết bị ngoại vi và môi trường làm việc |
| B2P | Endpoint | Đăng ký thiết bị, tuân thủ, vá lỗi, bảo mật thiết bị đầu cuối và quản lý vòng đời |
| B2P | Field Support | Điều phối nhân sự onsite, thay thế phần cứng, hỗ trợ tại địa điểm, kiểm tra vật lý và hỗ trợ trực tiếp |
| B2C | Customer Support | Tiếp nhận hỗ trợ hướng tới khách hàng, xử lý case và trao đổi dịch vụ |
| B2C | Application Support | Phân loại sự cố ứng dụng L1/L2, log, cấu hình và chuyển cấp nhà cung cấp |
| B2C | Digital Platform | Tính sẵn sàng kênh/nền tảng số, phối hợp xử lý sự cố và hỗ trợ phát hành |
| B2C | Contact Center | Máy trạm điện thoại viên, nền tảng thoại/contact center và hỗ trợ vận hành |
| B2C | Cloud / Application | Hạ tầng Cloud, nền tảng, vận hành ứng dụng và chuyển cấp kỹ thuật |

Mỗi hợp đồng phải chọn các tower áp dụng và xác định ranh giới dịch vụ, giờ hỗ trợ, ngôn ngữ, sản lượng, đơn vị dịch vụ, quan hệ phụ thuộc, trách nhiệm khách hàng và giao tiếp với bên thứ ba.

## 2. Các cấp hỗ trợ chung

| Cấp | Trách nhiệm điển hình | Ranh giới công việc |
|---|---|---|
| L1 | Service Desk / Support | Tiếp nhận, xác minh, phân loại, ưu tiên, xử lý lỗi đã biết/tác vụ tiêu chuẩn, trao đổi và bảo đảm chất lượng hồ sơ |
| L2 | Technical Support | Chẩn đoán nâng cao, cấu hình được phê duyệt, thực hiện tác vụ kỹ thuật và chuyển cấp chuyên gia |
| L3 | Senior / Specialist | Kỹ thuật phức tạp, phân tích nguyên nhân gốc, khắc phục cấp kiến trúc và tiêu chuẩn kỹ thuật |
| L4 | Team Lead | Kiểm soát hàng đợi/ca trực, rà soát chất lượng, cân bằng tải, hướng dẫn nhân viên và chuyển cấp vận hành |
| L5 | Service Manager | Quản lý dịch vụ khách hàng đầu-cuối, SLA, năng lực, rủi ro, báo cáo và quản trị khách hàng |
| L6 | Service Delivery Manager | Quản lý danh mục nhiều khách hàng, hiệu suất dịch vụ, phối hợp thương mại và quản trị chiến lược |

Cấp hỗ trợ không đồng nghĩa với quyền truy cập đặc quyền. Mọi thao tác vẫn phải tuân thủ quyền truy cập theo vai trò và phê duyệt của khách hàng.

## 3. Quy tắc định tuyến và sở hữu công việc
- Mỗi ticket tại một thời điểm chỉ có một nhóm xử lý chịu trách nhiệm và một người phụ trách được chỉ định.
- L1 duy trì trách nhiệm trao đổi với khách hàng cho đến khi việc bàn giao được xác nhận rõ ràng.
- L2/L3 chịu trách nhiệm chẩn đoán kỹ thuật và ghi chú công việc cho tác vụ được giao; phải trả lại cho L1 kết quả xử lý/bước tiếp theo rõ ràng.
- Field Support chỉ được điều phối khi đã có địa điểm, liên hệ, quyền vào, tài sản, tác vụ và tiêu chí hoàn thành được phê duyệt.
- Sự cố Application/Cloud/Platform phải được liên kết với dịch vụ nghiệp vụ bị ảnh hưởng và các CI phụ thuộc.
- Sự cố Contact Center phải xác định phạm vi ảnh hưởng là máy trạm điện thoại viên, nhà mạng thoại, định tuyến, ghi âm, tích hợp CRM hay nền tảng.
- Việc chuyển cấp nhà cung cấp không làm chấm dứt trách nhiệm của nhà cung cấp dịch vụ; Service Manager vẫn theo dõi khôi phục và cập nhật khách hàng.
- Sự cố an toàn thông tin/quyền riêng tư phải theo tuyến xử lý sự cố an toàn thông tin, không chỉ xử lý như troubleshooting thông thường.

## 4. Ma trận trách nhiệm định tuyến theo tower (đề xuất)

| Hoạt động | Service Desk | EUC/Endpoint | Field | App/Cloud | Contact Center | Service Manager |
|---|---|---|---|---|---|---|
| Tiếp nhận và chất lượng ticket | A/R | C | I | C | C | I |
| Chẩn đoán thiết bị người dùng | R | A/R | C | I | I | I |
| Tác vụ phần cứng onsite | C | C | A/R | I | I | I |
| Chẩn đoán ứng dụng | R | I | I | A/R | C | I |
| Sự kiện Cloud/nền tảng | R | I | I | A/R | C | I |
| Lỗi thoại/contact center | R | C | C | C | A/R | I |
| Chỉ huy sự cố nghiêm trọng | R | C | C | R | R | A |
| SLA và quản trị khách hàng | C | C | C | C | C | A/R |

Điều chỉnh ma trận theo từng khách hàng và hợp đồng. Bảng này là hướng dẫn định tuyến mặc định, không phải thẩm quyền truy cập hoặc thay đổi hệ thống khách hàng.

## 5. Kiểm soát ca trực và năng lực
Với mỗi tower, ghi nhận giờ bao phủ, cơ cấu kỹ năng tối thiểu, nhân sự chính và dự phòng, lịch on-call, phương án thay thế khi nghỉ phép, nhu cầu cao điểm, dự báo ticket, thời gian di chuyển onsite, phụ thuộc thời gian phản hồi của nhà cung cấp và quản lý chuyển cấp. Không cam kết hỗ trợ 24x7 nếu nhân sự, công cụ, chuyển cấp và phê duyệt thương mại chưa đáp ứng.

## 6. Chỉ số vận hành theo dịch vụ
- Service Desk: sản lượng liên hệ, phản hồi đầu tiên, giải quyết ngay lần liên hệ đầu (FCR), tuổi backlog, chuyển/đổi nhóm xử lý và ticket mở lại.
- EUC/Endpoint: tuân thủ thiết bị, tình trạng vá lỗi, tỷ lệ sự cố endpoint, thời gian cấp phát và độ chính xác tài sản.
- Field Support: thời gian phản hồi điều phối, tỷ lệ xử lý ngay lần đầu, tỷ lệ phải quay lại, thời gian di chuyển và bằng chứng work order.
- Application/Cloud: tính sẵn sàng dịch vụ, thời gian khôi phục sự cố, tỷ lệ thay đổi thành công, năng lực, tỷ lệ lỗi và xu hướng vấn đề tái diễn.
- Contact Center: tính sẵn sàng thoại/nền tảng, sự cố hàng đợi/định tuyến, số phút ảnh hưởng điện thoại viên, lỗi tích hợp và trao đổi khi có sự cố lớn.
- Chỉ số chung: SLA hợp đồng, mức hài lòng khách hàng, ngoại lệ an toàn thông tin/truy cập, tuân thủ thay đổi, tài liệu và hiệu quả cải tiến.

Định nghĩa và mục tiêu chỉ số phải theo từng hợp đồng/khách hàng. Không so sánh các tower có cơ cấu case khác biệt đáng kể nếu chưa chuẩn hóa.

## 7. Nội dung bổ sung cho Service Pack khách hàng
Bổ sung tuyến dịch vụ/tower, ranh giới L1-L3, công nghệ hỗ trợ, giờ hỗ trợ, nhóm xử lý được chỉ định, chuỗi chuyển cấp, phụ thuộc nhà cung cấp, quy tắc điều phối onsite, ranh giới truy cập, phạm vi giám sát, KPI riêng và ví dụ ngoài phạm vi.

## 8. Cổng phê duyệt thiết kế
Trước khi kích hoạt, Service Manager xác nhận lựa chọn tower, khối lượng/năng lực, ranh giới cấp hỗ trợ, kỹ năng nhân sự chính/dự phòng, kiểm thử định tuyến, runbook riêng cho dịch vụ, giám sát, giao tiếp nhà cung cấp và nghiệm thu khách hàng.
