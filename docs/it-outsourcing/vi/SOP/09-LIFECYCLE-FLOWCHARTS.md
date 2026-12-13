# Lưu đồ Vòng đời và Các Cổng Kiểm soát

**Mã tài liệu:** MSTAR-ITOS-SOP-GOV-009 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo

## Vòng đời khách hàng đầu-cuối
```mermaid
flowchart TD
 A[Khách hàng tiềm năng / Cơ hội] --> B[TRƯỚC KHI CUNG CẤP DỊCH VỤ]
 B --> C{Hợp đồng và phạm vi đã được<br/>duyệt?}
 C -- Không --> B
 C -- Có --> D[Chuyển đổi và Tiếp nhận]
 D --> E{Đã sẵn sàng và khách hàng<br/>nghiệm thu?}
 E -- Không --> F[Khắc phục / Ngoại lệ được<br/>phê duyệt]
 F --> D
 E -- Có --> G[Vận hành ổn định]
 G --> H[Quản trị dịch vụ]
 H --> G
 H --> I{Gia hạn, mở rộng hay kết thúc?}
 I -- Gia hạn / Mở rộng --> B
 I -- Kết thúc --> J[Lập kế hoạch kết thúc và<br/>bàn giao]
 J --> K[Thu hồi quyền truy cập và<br/>đối soát]
 K --> L[Đóng dịch vụ và lưu trữ]
```

## Cổng TRƯỚC KHI CUNG CẤP DỊCH VỤ
```mermaid
flowchart LR
 A[Đánh giá cơ hội] --> B[Yêu cầu và phạm vi]
 B --> C[Đánh giá hạ tầng]
 C --> D[Giải pháp và tính chi phí]
 D --> E[Hợp đồng và SLA]
 E --> F{Đã được duyệt và có hiệu lực?}
 F -- Không --> B
 F -- Có --> G[Bàn giao cho Vận hành]
```

## Cổng tiếp nhận khách hàng
```mermaid
flowchart TD
 A[Bàn giao từ Kinh doanh] --> B[Khảo sát và thiết lập đường<br/>cơ sở]
 B --> C[Truy cập và tài liệu]
 C --> D[Cấu hình ITSM, SLA và giám sát]
 D --> E[Kiểm thử nhân sự, runbook<br/>và chuyển cấp]
 E --> F{Còn khoảng trống trọng yếu?}
 F -- Có --> G[Khắc phục hoặc xin ngoại lệ<br/>được ủy quyền]
 G --> E
 F -- Không --> H[Phê duyệt nội bộ]
 H --> I[Khách hàng nghiệm thu]
 I --> J[Go-live và hỗ trợ tăng cường]
```

## Vòng kiểm soát vận hành
```mermaid
flowchart TD
 A[Ticket / Cảnh báo / Yêu cầu] --> B[Xác minh danh tính, thẩm<br/>quyền và phạm vi]
 B --> C{Được ủy quyền và nằm trong<br/>phạm vi?}
 C -- Không --> D[Từ chối / Làm rõ / Thay đổi<br/>thương mại]
 C -- Có --> E[Phân loại và xác định ưu tiên]
 E --> F[Phân công chủ sở hữu và<br/>đồng hồ SLA]
 F --> G[Chẩn đoán / Thực hiện yêu<br/>cầu / Thay đổi]
 G --> H{Cần phê duyệt hoặc chuyển cấp?}
 H -- Có --> I[Nhận phê duyệt / Chuyển cấp]
 I --> G
 H -- Không --> J[Xác thực kết quả]
 J --> K[Trao đổi và cập nhật bằng<br/>chứng]
 K --> L[Đóng / Liên kết vấn đề /<br/>Cải tiến]
```

## Vòng quản trị dịch vụ
```mermaid
flowchart TD
 A[Chốt kỳ báo cáo] --> B[Trích xuất hồ sơ nguồn]
 B --> C[Xác thực dữ liệu và quy tắc<br/>SLA]
 C --> D[Lập KPI và báo cáo dịch vụ]
 D --> E[Phê duyệt chất lượng]
 E --> F[Rà soát dịch vụ với khách hàng]
 F --> G[Ghi nhận hành động, chủ sở<br/>hữu và hạn hoàn thành]
 G --> H[Theo dõi và xác minh hiệu quả]
 H --> A
```

## Kiểm soát kết thúc dịch vụ
```mermaid
flowchart TD
 A[Thông báo chấm dứt] --> B[Xác thực hợp đồng và chỉ<br/>định Exit Manager]
 B --> C[Kiểm kê dịch vụ, tài sản,<br/>dữ liệu và công việc còn mở]
 C --> D[Phê duyệt kế hoạch kết thúc<br/>và chuyển giao]
 D --> E[Chuyển giao tri thức và tài<br/>sản]
 E --> F{Bên tiếp nhận chấp thuận?}
 F -- Không --> G[Khắc phục lỗi / Ngoại lệ]
 G --> E
 F -- Có --> H[Chuyển đổi và thu hồi quyền<br/>truy cập]
 H --> I[Gỡ agent, công cụ và tích hợp]
 I --> J[Đối soát dữ liệu, tài chính<br/>và nhà cung cấp]
 J --> K[Khách hàng ký xác nhận đóng<br/>dịch vụ]
 K --> L[Lưu trữ bằng chứng]
```

## Các cổng quyết định — không được bỏ qua nếu chưa có ngoại lệ được ủy quyền

| Cổng | Bằng chứng tối thiểu | Điều kiện chặn |
|---|---|---|
| Cơ hội | Quyết định đánh giá và năng lực | Năng lực hoặc rủi ro chưa được chấp nhận |
| Phạm vi | Phạm vi, ngoại lệ và trách nhiệm đã duyệt | Còn điểm mơ hồ trọng yếu |
| Hợp đồng | Thỏa thuận đã ký và SLA | Không đúng thẩm quyền hoặc SLA không khả thi |
| Bàn giao | Cam kết và rủi ro được chuyển giao đầy đủ | Chưa rõ cam kết trọng yếu |
| Go-live | Đã kiểm thử truy cập, ticket, giám sát, phạm vi hỗ trợ và khôi phục | Còn lỗ hổng trọng yếu về bảo mật/liên tục dịch vụ |
| Thay đổi Production | Rủi ro, phê duyệt, kiểm thử và rollback | Thiếu ủy quyền hoặc phương án rollback |
| Đóng ticket | Có xử lý, xác thực và trao đổi | Thiếu bằng chứng/kết quả |
| Rà soát tháng | Dữ liệu đã xác thực và báo cáo được duyệt | Chỉ số chưa được đối soát |
| Kết thúc | Bên nhận nghiệm thu, xử lý dữ liệu và thu hồi quyền | Còn quyền đặc quyền hoặc công việc trọng yếu chưa có chủ sở hữu |

Lưu đồ mô tả logic kiểm soát; hướng dẫn thao tác chi tiết và thẩm quyền riêng của khách hàng được quy định trong từng SOP và Service Pack.
