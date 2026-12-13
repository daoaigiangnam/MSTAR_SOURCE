# Danh mục Lưu đồ Cấp Quy trình — Toàn bộ 26 Quy trình

**Mã tài liệu:** MSTAR-ITOS-FLOW-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
Mỗi sơ đồ thể hiện luồng quyết định tối thiểu. Tham khảo SOP độc lập tương ứng để biết các bước chi tiết, thẩm quyền, kiểm soát và bằng chứng.

## PRE-01 — Đánh giá và sàng lọc khách hàng
```mermaid
flowchart TD
 A[Khách hàng tiềm năng / RFP / Gia hạn] --> B[Đăng ký cơ hội và người phụ trách]
 B --> C[Khảo sát và lập bản đồ các bên liên quan]
 C --> D[Rà soát năng lực, nguồn lực, rủi ro và thương mại]
 D --> E{Có tiếp tục?}
 E -- Không --> F[Từ chối và ghi rõ lý do]
 E -- Có điều kiện --> G[Giao điều kiện cần đáp ứng và hạn hoàn thành]
 E -- Có --> H[Phê duyệt theo đuổi cơ hội]
 F --> I[Ghi nhận và thông báo]
 G --> I
 H --> I
```

## PRE-02 — Yêu cầu và phạm vi dịch vụ
```mermaid
flowchart TD
 A[Cơ hội đã được duyệt] --> B[Tổ chức workshop khảo sát]
 B --> C[Xác định yêu cầu và đơn vị dịch vụ]
 C --> D[Phân loại trong phạm vi / loại trừ / có điều kiện]
 D --> E[Xác định giờ hỗ trợ, sản lượng, SLA và trách nhiệm]
 E --> F[Rà soát tính khả thi và khoảng trống]
 F --> G{Khách hàng và nội bộ đã phê duyệt?}
 G -- Không --> C
 G -- Có --> H[Quản lý phiên bản và chốt đường cơ sở phạm vi]
```

## PRE-03 — Đánh giá hạ tầng
```mermaid
flowchart TD
 A[Ủy quyền bằng văn bản] --> B[Thu thập sơ đồ và kiểm kê]
 B --> C[Khảo sát và phỏng vấn theo phương pháp được duyệt]
 C --> D[Xác thực CI và quan hệ phụ thuộc]
 D --> E[Đánh giá vòng đời, an toàn thông tin, năng lực và khả năng phục hồi]
 E --> F[Phân loại phát hiện và biện pháp khắc phục]
 F --> G[Khách hàng xác minh dữ kiện]
 G --> H[Công bố đường cơ sở và rủi ro]
```

## PRE-04 — Giải pháp và tính chi phí
```mermaid
flowchart TD
 A[Phạm vi và đánh giá đã duyệt] --> B[Thiết kế dịch vụ và mô hình hỗ trợ]
 B --> C[Dự báo nhu cầu và nhân sự]
 C --> D[Tính chi phí chuyển đổi, công cụ và vận hành]
 D --> E[Xác thực biên lợi nhuận, năng lực và rủi ro]
 E --> F{Đã được phê duyệt theo phân quyền?}
 F -- Không --> B
 F -- Có --> G[Phát hành đề xuất có kiểm soát]
```

## PRE-05 — Hợp đồng, SLA và danh mục dịch vụ
```mermaid
flowchart TD
 A[Đề xuất đã duyệt] --> B[Rà soát Pháp chế, Security và Finance]
 B --> C[Định nghĩa đồng hồ SLA, lịch và trường hợp loại trừ]
 C --> D[Xử lý điều khoản chỉnh sửa và sai khác]
 D --> E{Đã có chữ ký đúng thẩm quyền?}
 E -- Không --> D
 E -- Có --> F[Đăng ký hợp đồng và nghĩa vụ]
 F --> G[Cấu hình và kiểm thử danh mục dịch vụ / SLA]
 G --> H[Bàn giao cho Vận hành]
```

## ONB-01 — Bàn giao từ Kinh doanh sang Vận hành
```mermaid
flowchart TD
 A[Trao hợp đồng / Ủy quyền chuyển đổi] --> B[Tập hợp cam kết và bằng chứng]
 B --> C[Họp bàn giao]
 C --> D[Rà soát khoảng trống, rủi ro và năng lực]
 D --> E{Vận hành chấp nhận?}
 E -- Không --> F[Khắc phục khoảng trống và trình lại]
 F --> C
 E -- Có --> G[Tạo hồ sơ dịch vụ khách hàng]
```

## ONB-02 — Khảo sát hạ tầng
```mermaid
flowchart TD
 A[Phê duyệt phạm vi và phương pháp] --> B[Thu thập kiểm kê từ khách hàng]
 B --> C[Khảo sát và ghi nhận CI]
 C --> D[Lập bản đồ quan hệ phụ thuộc dịch vụ]
 D --> E[Đối soát và xác thực với chủ sở hữu]
 E --> F[Công bố đường cơ sở CMDB và khoảng trống]
```

## ONB-03 — Tiếp nhận quyền truy cập
```mermaid
flowchart TD
 A[Yêu cầu truy cập] --> B[Xác minh danh tính, người bảo trợ và mục đích]
 B --> C{Đã đủ phê duyệt?}
 C -- Không --> D[Từ chối / Yêu cầu làm rõ]
 C -- Có --> E[Cấp quyền định danh theo nguyên tắc đặc quyền tối thiểu]
 E --> F[Kiểm thử MFA, logging và Vault]
 F --> G[Đăng ký ngày hết hạn và lịch rà soát]
 G --> H[Rà soát định kỳ / Thu hồi]
```

## ONB-04 — Tài liệu và tri thức
```mermaid
flowchart TD
 A[Thu thập tài liệu nguồn] --> B[Phân loại và lập chỉ mục]
 B --> C[Tạo liên kết CMDB và runbook]
 C --> D[Rà soát chéo và xác thực an toàn]
 D --> E{Đầy đủ và chính xác?}
 E -- Không --> F[Giao xử lý khoảng trống và cập nhật]
 F --> C
 E -- Có --> G[Khách hàng nghiệm thu đường cơ sở]
```

## ONB-05 — Go-live
```mermaid
flowchart TD
 A[Kế hoạch chuyển đổi] --> B[Thu thập bằng chứng sẵn sàng]
 B --> C[Kiểm thử truy cập, ticket, SLA, giám sát và phạm vi hỗ trợ]
 C --> D{Có điểm chặn trọng yếu?}
 D -- Có --> E[Khắc phục hoặc hoãn]
 E --> B
 D -- Không --> F[Phê duyệt nội bộ]
 F --> G[Khách hàng nghiệm thu]
 G --> H[Kích hoạt và hỗ trợ tăng cường]
 H --> I[Rà soát kết thúc giai đoạn hỗ trợ tăng cường]
```

## OPS-01 — Service Desk và ticket
```mermaid
flowchart TD
 A[Liên hệ / Cảnh báo] --> B[Ghi nhận và xác minh người yêu cầu]
 B --> C[Phân loại, xác định ưu tiên và liên kết CI]
 C --> D[Phân công người phụ trách và xác nhận tiếp nhận]
 D --> E[Xử lý hoặc chuyển cấp]
 E --> F[Xác thực và trao đổi kết quả]
 F --> G[Đóng ticket kèm bằng chứng]
```

## OPS-02 — Quản lý sự cố
```mermaid
flowchart TD
 A[Phát hiện sự cố] --> B[Đánh giá ảnh hưởng và mức ưu tiên]
 B --> C{Sự cố nghiêm trọng / an toàn thông tin?}
 C -- Có --> D[Chỉ huy xử lý sự cố và chuyển cấp]
 C -- Không --> E[Phân công nhóm xử lý]
 D --> F[Cô lập và khôi phục]
 E --> F
 F --> G[Xác thực dịch vụ và thông báo]
 G --> H[Rà soát / Vấn đề / Hành động khắc phục]
```

## OPS-03 — Yêu cầu dịch vụ
```mermaid
flowchart TD
 A[Yêu cầu theo danh mục] --> B[Xác minh danh tính và điều kiện]
 B --> C[Nhận các phê duyệt bắt buộc]
 C --> D{Trong phạm vi và được ủy quyền?}
 D -- Không --> E[Từ chối / Chuyển sang thay đổi hoặc báo giá]
 D -- Có --> F[Phân công và thực hiện tác vụ tiêu chuẩn]
 F --> G[Xác thực và cập nhật hồ sơ]
 G --> H[Thông báo và đóng]
```

## OPS-04 — Quản lý vấn đề
```mermaid
flowchart TD
 A[Vấn đề tái diễn / nghiêm trọng / chưa rõ nguyên nhân] --> B[Đăng ký và liên kết sự cố]
 B --> C[Điều tra bằng chứng và giả thuyết]
 C --> D[Giải pháp tạm thời / Lỗi đã biết]
 D --> E[Phê duyệt thay đổi khắc phục]
 E --> F[Triển khai và xác minh hiệu quả]
 F --> G[Công bố RCA và đóng]
```

## OPS-05 — Thay đổi và phát hành
```mermaid
flowchart TD
 A[Yêu cầu thay đổi] --> B[Phân loại và đánh giá rủi ro]
 B --> C[Lập kế hoạch kiểm thử, sao lưu và rollback]
 C --> D[Nhận phê duyệt kỹ thuật và khách hàng]
 D --> E{Được duyệt và đúng cửa sổ thay đổi?}
 E -- Không --> F[Điều chỉnh / Lên lịch lại]
 F --> C
 E -- Có --> G[Triển khai và kiểm thử]
 G --> H{Thành công?}
 H -- Không --> I[Rollback / Tạo sự cố]
 H -- Có --> J[Cập nhật CMDB và đóng]
 I --> K[Rà soát sau triển khai]
 J --> K
```

## OPS-06 — Giám sát và sự kiện
```mermaid
flowchart TD
 A[Xác định phạm vi và chỉ số] --> B[Cấu hình thu thập an toàn và ngưỡng]
 B --> C[Kiểm thử cảnh báo và định tuyến]
 C --> D[Phát hiện và tương quan sự kiện]
 D --> E{Có tác động cần xử lý?}
 E -- Không --> F[Tinh chỉnh / Tạm bỏ qua có thời hạn]
 E -- Có --> G[Tạo sự cố và phân công]
 G --> H[Theo dõi xác nhận tiếp nhận và xử lý]
```

## OPS-07 — Bảo trì phòng ngừa
```mermaid
flowchart TD
 A[Đến hạn kế hoạch bảo trì] --> B[Đánh giá rủi ro, cửa sổ và quan hệ phụ thuộc]
 B --> C[Nhận phê duyệt khách hàng / thay đổi]
 C --> D[Kiểm tra trước và sao lưu]
 D --> E[Thực hiện công việc đã duyệt]
 E --> F[Kiểm tra sau và xác thực]
 F --> G[Ghi nhận bằng chứng và công việc tiếp theo]
```

## OPS-08 — Sao lưu, khôi phục và DR
```mermaid
flowchart TD
 A[Xác định workload, RPO/RTO và thời hạn lưu] --> B[Cấu hình và giám sát sao lưu]
 B --> C{Job sao lưu thành công?}
 C -- Không --> D[Điều tra và khắc phục]
 D --> B
 C -- Có --> E[Lên lịch kiểm thử khôi phục đại diện]
 E --> F[Xác thực toàn vẹn và ứng dụng]
 F --> G[Ghi nhận RPO/RTO đạt được và khoảng trống]
 G --> H[Diễn tập DR và cải tiến]
```

## OPS-09 — Truy cập, an toàn thông tin và Endpoint
```mermaid
flowchart TD
 A[Sự kiện nhân sự vào / chuyển / rời hoặc yêu cầu truy cập] --> B[Xác minh danh tính, người bảo trợ và phạm vi]
 B --> C[Phê duyệt thao tác theo đặc quyền tối thiểu]
 C --> D[Cấp / sửa đổi / bảo vệ thiết bị đầu cuối]
 D --> E[Ghi log và tái xác nhận quyền]
 E --> F{Vai trò kết thúc hoặc có dấu hiệu xâm phạm?}
 F -- Có --> G[Thu hồi / Cô lập / Xoay vòng thông tin xác thực]
 F -- Không --> H[Tiếp tục rà soát định kỳ]
 G --> I[Xác minh và đóng]
```

## GOV-01 — SLA và KPI
```mermaid
flowchart TD
 A[Chốt kỳ báo cáo] --> B[Trích xuất dữ liệu có thẩm quyền]
 B --> C[Xác thực nguồn, đồng hồ và trường hợp loại trừ]
 C --> D[Tính chỉ số và cỡ mẫu]
 D --> E[Rà soát vi phạm và chất lượng dữ liệu]
 E --> F[Phê duyệt scorecard và hành động]
```

## GOV-02 — Báo cáo và rà soát dịch vụ
```mermaid
flowchart TD
 A[Scorecard đã xác thực] --> B[Thu thập nhận định theo tower]
 B --> C[Soạn báo cáo và rà soát chất lượng]
 C --> D[Phân phối an toàn]
 D --> E[Họp rà soát dịch vụ với khách hàng]
 E --> F[Ghi nhận quyết định và hành động]
 F --> G[Theo dõi đóng hành động]
```

## GOV-03 — Rủi ro, tuân thủ và nhà cung cấp
```mermaid
flowchart TD
 A[Phát hiện vấn đề rủi ro / nhà cung cấp] --> B[Đăng ký và đánh giá mức độ phơi nhiễm]
 B --> C[Xác định phương án xử lý và chủ sở hữu]
 C --> D{Chấp nhận rủi ro còn lại?}
 D -- Có --> E[Chấp nhận có thời hạn bởi người đúng thẩm quyền]
 D -- Không --> F[Giảm thiểu / Tránh / Chuyển giao]
 E --> G[Theo dõi ngày hết hạn và kiểm soát]
 F --> G
 G --> H[Xác minh và đóng]
```

## GOV-04 — Cải tiến liên tục
```mermaid
flowchart TD
 A[Cơ hội cải tiến] --> B[Thiết lập đường cơ sở và định lượng lợi ích]
 B --> C[Đánh giá chi phí, rủi ro và phạm vi]
 C --> D[Nhận bảo trợ và phê duyệt]
 D --> E[Triển khai qua thay đổi / dự án]
 E --> F[Đo lường lợi ích và tác động phụ]
 F --> G[Cập nhật SOP và đóng]
```

## EXT-01 — Lập kế hoạch kết thúc dịch vụ
```mermaid
flowchart TD
 A[Thông báo chấm dứt] --> B[Xác thực hợp đồng và chỉ định Exit Manager]
 B --> C[Kiểm kê phạm vi chuyển giao và nghĩa vụ]
 C --> D[Lập kế hoạch cutover, liên tục dịch vụ và xử lý dữ liệu]
 D --> E[Nhận phê duyệt nội bộ và khách hàng]
 E --> F[Thực hiện kế hoạch kết thúc]
```

## EXT-02 — Bàn giao
```mermaid
flowchart TD
 A[Phạm vi chuyển giao đã duyệt] --> B[Chuẩn bị bộ hồ sơ dịch vụ và tài sản đã làm sạch]
 B --> C[Chuyển giao an toàn kèm manifest]
 C --> D[Hướng dẫn và xác thực bởi bên nhận]
 D --> E{Được chấp nhận?}
 E -- Không --> F[Khắc phục lỗi / Ngoại lệ]
 F --> C
 E -- Có --> G[Ký biên bản bàn giao và chuyển quyền sở hữu]
```

## EXT-03 — Thu hồi truy cập và đóng dịch vụ
```mermaid
flowchart TD
 A[Cutover đã được duyệt] --> B[Thu hồi tài khoản, phiên, token và khóa]
 B --> C[Gỡ agent, tunnel và tích hợp]
 C --> D[Đối soát tài sản, dữ liệu, nhà cung cấp và tài chính]
 D --> E[Bàn giao công việc còn mở và rủi ro còn lại]
 E --> F[Xác minh bằng chứng và nhận xác nhận]
 F --> G[Lưu trữ và đóng]
```
