# Lưu đồ Vòng đời và Các Cổng Kiểm soát

**Mã tài liệu:** MSTAR-ITOS-SOP-GOV-009 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo

## Vòng đời khách hàng đầu-cuối
```mermaid
flowchart TD
 A[Khách hàng tiềm<br/>năng / Cơ hội] --> B[TRƯỚC KHI CUNG<br/>CẤP DỊCH VỤ]
 B --> C{Hợp đồng và<br/>phạm vi đã được<br/>duyệt?}
 C -- Không --> B
 C -- Có --> D[Chuyển đổi và<br/>Tiếp nhận]
 D --> E{Đã sẵn sàng và<br/>khách hàng<br/>nghiệm thu?}
 E -- Không --> F[Khắc phục /<br/>Ngoại lệ được<br/>phê duyệt]
 F --> D
 E -- Có --> G[Vận hành ổn<br/>định]
 G --> H[Quản trị dịch<br/>vụ]
 H --> G
 H --> I{Gia hạn, mở<br/>rộng hay kết<br/>thúc?}
 I -- Gia hạn / Mở rộng --> B
 I -- Kết thúc --> J[Lập kế hoạch<br/>kết thúc và bàn<br/>giao]
 J --> K[Thu hồi quyền<br/>truy cập và đối<br/>soát]
 K --> L[Đóng dịch vụ và<br/>lưu trữ]
```

## Cổng TRƯỚC KHI CUNG CẤP DỊCH VỤ
```mermaid
flowchart LR
 A[Đánh giá cơ hội] --> B[Yêu cầu và phạm<br/>vi]
 B --> C[Đánh giá hạ<br/>tầng]
 C --> D[Giải pháp và<br/>tính chi phí]
 D --> E[Hợp đồng và SLA]
 E --> F{Đã được duyệt<br/>và có hiệu lực?}
 F -- Không --> B
 F -- Có --> G[Bàn giao cho<br/>Vận hành]
```

## Cổng tiếp nhận khách hàng
```mermaid
flowchart TD
 A[Bàn giao từ<br/>Kinh doanh] --> B[Khảo sát và<br/>thiết lập đường<br/>cơ sở]
 B --> C[Truy cập và tài<br/>liệu]
 C --> D[Cấu hình ITSM,<br/>SLA và giám sát]
 D --> E[Kiểm thử nhân<br/>sự, runbook và<br/>chuyển cấp]
 E --> F{Còn khoảng<br/>trống trọng<br/>yếu?}
 F -- Có --> G[Khắc phục hoặc<br/>xin ngoại lệ<br/>được ủy quyền]
 G --> E
 F -- Không --> H[Phê duyệt nội<br/>bộ]
 H --> I[Khách hàng<br/>nghiệm thu]
 I --> J[Go-live và hỗ<br/>trợ tăng cường]
```

## Vòng kiểm soát vận hành
```mermaid
flowchart TD
 A[Ticket / Cảnh<br/>báo / Yêu cầu] --> B[Xác minh danh<br/>tính, thẩm<br/>quyền và phạm<br/>vi]
 B --> C{Được ủy quyền<br/>và nằm trong<br/>phạm vi?}
 C -- Không --> D[Từ chối / Làm<br/>rõ / Thay đổi<br/>thương mại]
 C -- Có --> E[Phân loại và<br/>xác định ưu<br/>tiên]
 E --> F[Phân công chủ<br/>sở hữu và đồng<br/>hồ SLA]
 F --> G[Chẩn đoán /<br/>Thực hiện yêu<br/>cầu / Thay đổi]
 G --> H{Cần phê duyệt<br/>hoặc chuyển<br/>cấp?}
 H -- Có --> I[Nhận phê duyệt<br/>/ Chuyển cấp]
 I --> G
 H -- Không --> J[Xác thực kết<br/>quả]
 J --> K[Trao đổi và cập<br/>nhật bằng chứng]
 K --> L[Đóng / Liên kết<br/>vấn đề / Cải<br/>tiến]
```

## Vòng quản trị dịch vụ
```mermaid
flowchart TD
 A[Chốt kỳ báo cáo] --> B[Trích xuất hồ<br/>sơ nguồn]
 B --> C[Xác thực dữ<br/>liệu và quy tắc<br/>SLA]
 C --> D[Lập KPI và báo<br/>cáo dịch vụ]
 D --> E[Phê duyệt chất<br/>lượng]
 E --> F[Rà soát dịch vụ<br/>với khách hàng]
 F --> G[Ghi nhận hành<br/>động, chủ sở<br/>hữu và hạn hoàn<br/>thành]
 G --> H[Theo dõi và xác<br/>minh hiệu quả]
 H --> A
```

## Kiểm soát kết thúc dịch vụ
```mermaid
flowchart TD
 A[Thông báo chấm<br/>dứt] --> B[Xác thực hợp<br/>đồng và chỉ<br/>định Exit<br/>Manager]
 B --> C[Kiểm kê dịch<br/>vụ, tài sản, dữ<br/>liệu và công<br/>việc còn mở]
 C --> D[Phê duyệt kế<br/>hoạch kết thúc<br/>và chuyển giao]
 D --> E[Chuyển giao tri<br/>thức và tài sản]
 E --> F{Bên tiếp nhận<br/>chấp thuận?}
 F -- Không --> G[Khắc phục lỗi /<br/>Ngoại lệ]
 G --> E
 F -- Có --> H[Chuyển đổi và<br/>thu hồi quyền<br/>truy cập]
 H --> I[Gỡ agent, công<br/>cụ và tích hợp]
 I --> J[Đối soát dữ<br/>liệu, tài chính<br/>và nhà cung cấp]
 J --> K[Khách hàng ký<br/>xác nhận đóng<br/>dịch vụ]
 K --> L[Lưu trữ bằng<br/>chứng]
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
