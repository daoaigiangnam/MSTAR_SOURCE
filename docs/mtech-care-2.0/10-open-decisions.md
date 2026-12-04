# 10. Các vấn đề cần quyết định, giả định và rủi ro

Tài liệu này phân biệt rõ đề xuất với quyết định kiến trúc đã được phê duyệt.

## 10.1. Các quyết định cần chốt

| Mã | Nội dung | Câu hỏi/lựa chọn | Đề xuất ban đầu |
|---|---|---|---|
| D-001 | Mô hình Tenant | Một khách hàng là một Tenant hay một Tenant chứa nhiều tổ chức? | Mỗi khách hàng được quản lý là một Tenant; có nhiều chi nhánh/pháp nhân |
| D-002 | CSDL | MySQL 8 hay MariaDB đã kiểm thử? | Chọn một hệ CSDL chính sau khi kiểm tra tương thích |
| D-003 | Backend | Framework/phiên bản nào? | Laravel Modular Monolith, chốt phiên bản bằng ADR |
| D-004 | Frontend | Vue hay React? | Vue 3 theo đề xuất hiện tại |
| D-005 | Mức cô lập | Chung schema, CSDL riêng hay triển khai riêng? | Dùng chung có kiểm thử nghiêm ngặt cho gói tiêu chuẩn; có tùy chọn riêng |
| D-006 | Giám sát | Zabbix/Prometheus/kết hợp? | Zabbix cho hạ tầng; Prometheus cho chỉ số ứng dụng khi cần |
| D-007 | Công cụ bảo mật | Wazuh hay giải pháp khác? | Tích hợp Wazuh sau khi đánh giá phù hợp/giấy phép |
| D-008 | Dữ liệu Agent | Thu thập trường và kiểm tra nào? | Bắt đầu với kiểm kê chỉ đọc tối thiểu |
| D-009 | Tác vụ từ xa | Có nằm trong phạm vi không? | Chưa cho phép shell tùy ý; chỉ tác vụ định kiểu được duyệt |
| D-010 | Quyền sở hữu Bitrix24 | Hệ thống nào làm chủ Ticket/nhân sự? | Quy định nguồn dữ liệu cho từng loại |
| D-011 | Bản quyền On-premise | Xác thực ngoại tuyến/cập nhật thế nào? | Bản quyền ký số, có thời gian gia hạn và quy trình làm mới |
| D-012 | Lưu giữ dữ liệu | Thời hạn từng loại dữ liệu? | Chốt trước khi thử nghiệm |
| D-013 | SLA | Lịch, tạm dừng và ngoại lệ? | Đặc tả SLA chính thức theo từng gói |
| D-014 | ISMS | Hỗ trợ tiêu chuẩn/phạm vi nào? | Hỗ trợ ISO/IEC 27001:2022 có cấu hình |
| D-015 | Tên miền | Tên miền API/Portal? | Lấy từ cấu hình môi trường, không ghi cứng |\n| D-016 | Credential Vault | Tự xây hay tích hợp? | Tích hợp Vault/PAM chuyên dụng; M-Tech Care chỉ quản lý metadata/reference |\n| D-017 | Portal Identity | Tài khoản Portal, SSO, MFA? | Hỗ trợ tài khoản riêng và SSO/MFA theo gói/khách hàng |\n| D-018 | Ticket Source of Truth | Portal, Bitrix24 hay M-Tech Care? | M-Tech Care làm chủ Ticket mới; đồng bộ có quy tắc với hệ thống hiện hữu |\n| D-019 | Email Ingestion | Tiếp nhận email vào Ticket thế nào? | Địa chỉ theo Tenant/dịch vụ, xác minh người gửi và chống vòng lặp |\n| D-020 | Object Storage | Lưu tệp/bằng chứng ở đâu? | S3 API, bucket/prefix tách Tenant, mã hóa và retention |\n| D-021 | SLA Calendar | Lịch nghỉ và múi giờ? | Lịch theo hợp đồng/địa điểm, có phiên bản và ngoại lệ |\n| D-022 | ISO Control Library | Nội dung kiểm soát nào được nạp sẵn? | Khung cấu hình có nguồn/phiên bản và rà soát pháp lý/bản quyền |

## 10.2. Rủi ro và biện pháp
- **Rò rỉ dữ liệu giữa khách hàng:** xác thực Tenant, giới hạn tác vụ/bộ nhớ đệm/lưu trữ và kiểm thử tấn công chéo.
- **Agent bị xâm nhập hoặc lạm dụng:** quyền tối thiểu, gói ký số, đăng ký ngắn hạn, thu hồi và không thực thi lệnh tùy ý.
- **Quá nhiều cảnh báo:** loại trùng, cửa sổ bảo trì, liên kết sự kiện, phân mức và tinh chỉnh khi thử nghiệm.
- **Tích hợp không ổn định:** bộ kết nối riêng, ma trận phiên bản, thử lại/hàng đợi lỗi, đối soát và giám sát sức khỏe.
- **Phát triển quá rộng trước khi xác thực:** Modular Monolith, triển khai từng luồng hoàn chỉnh, thử nghiệm khách hàng và tiêu chí nghiệm thu.
- **Nhầm lẫn công cụ với chứng nhận:** xác định rõ đây là công cụ hỗ trợ ISMS; tổ chức vẫn chịu trách nhiệm phạm vi, rủi ro và bằng chứng.
- **Thu thập quá nhiều dữ liệu:** tối thiểu hóa, quy định mục đích/thời hạn, giới hạn quyền và thông báo khách hàng.

## 10.3. Quy trình ghi nhận quyết định kiến trúc (ADR)
Mỗi quyết định bắt buộc cần ghi: bối cảnh, quyết định, phương án thay thế, hệ quả, tác động bảo mật/quyền riêng tư, kế hoạch chuyển đổi/quay lui, người phụ trách và ngày quyết định.

Các ADR nên làm trước:
- ADR-001: ranh giới Tenant và khách hàng.
- ADR-002: Modular Monolith và ranh giới phân hệ.
- ADR-003: CSDL giao dịch và chính sách migration.
- ADR-004: định danh/đăng ký/cập nhật Agent.
- ADR-005: công cụ giám sát và bộ tiếp nhận sự kiện.
- ADR-006: mô hình SaaS/triển khai riêng/On-premise.
