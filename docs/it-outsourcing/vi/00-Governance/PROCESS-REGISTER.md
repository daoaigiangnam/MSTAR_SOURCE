# Sổ Đăng ký Quy trình Tổng thể

**Mã sổ đăng ký:** MSTAR-ITOS-REG-001 | **Phiên bản:** 1.0.0

| Mã | Quy trình | Chủ sở hữu (vai trò) | Đầu ra / hồ sơ chính | Cổng kiểm soát |
|---|---|---|---|---|
| PRE-01 | Đánh giá và sàng lọc khách hàng | Account Manager | Hồ sơ đánh giá cơ hội | Chấp nhận / từ chối cơ hội |
| PRE-02 | Đánh giá yêu cầu và phạm vi dịch vụ | Service Manager | Ma trận yêu cầu và phạm vi | Phạm vi được ký duyệt |
| PRE-03 | Đánh giá hạ tầng CNTT | Technical Lead | Báo cáo đánh giá và sổ rủi ro | Rà soát phát hiện |
| PRE-04 | Đề xuất dịch vụ, giải pháp và tính chi phí | Account + Service Manager | Phê duyệt giải pháp, năng lực và chi phí | Phê duyệt biên lợi nhuận/năng lực |
| PRE-05 | Quản lý hợp đồng, SLA và danh mục dịch vụ | Account Manager | Hợp đồng, SLA và danh mục đã ký | Hợp đồng có hiệu lực |
| ONB-01 | Bàn giao từ Kinh doanh sang Vận hành | Service Manager | Bộ hồ sơ và biên bản bàn giao | Vận hành chấp nhận |
| ONB-02 | Khảo sát và thiết lập đường cơ sở hạ tầng | Technical Lead | Kiểm kê, sơ đồ, đường cơ sở | Rà soát khảo sát |
| ONB-03 | Tiếp nhận truy cập, danh tính và thông tin xác thực | Security/Technical Lead | Sổ truy cập và hồ sơ Vault | Xác minh truy cập |
| ONB-04 | Thiết lập tài liệu, CMDB và tri thức | Configuration Manager | CMDB và danh mục tài liệu | Hoàn thành hồ sơ tối thiểu |
| ONB-05 | Chuyển đổi, nghiệm thu và Go-live dịch vụ | Service Manager | Đánh giá sẵn sàng và nghiệm thu | Go-live được ủy quyền |
| OPS-01 | Quản lý Service Desk và ticket | Service Desk Lead | Hồ sơ ticket và hàng đợi | Đạt tiêu chí đóng ticket |
| OPS-02 | Quản lý sự cố | Incident Manager | Hồ sơ sự cố và trao đổi | Dịch vụ khôi phục / sự cố đóng |
| OPS-03 | Quản lý yêu cầu dịch vụ | Service Desk Lead | Yêu cầu đã hoàn thành và phê duyệt | Yêu cầu hoàn tất |
| OPS-04 | Quản lý vấn đề | Problem Manager | RCA, lỗi đã biết và hành động | Rà soát RCA/hành động |
| OPS-05 | Quản lý thay đổi và phát hành | Change Manager | Thay đổi được duyệt và xác thực | Thay đổi được ủy quyền và rà soát |
| OPS-06 | Quản lý giám sát và sự kiện | Monitoring Lead | Hồ sơ sự kiện, cảnh báo và phản hồi | Sự kiện được tương quan/xử lý |
| OPS-07 | Bảo trì phòng ngừa | Technical Lead | Work order và báo cáo bảo trì | Hoàn tất xác thực |
| OPS-08 | Sao lưu, khôi phục và khôi phục thảm họa | Backup/DR Owner | Báo cáo job và bằng chứng khôi phục | Đã kiểm thử mục tiêu khôi phục |
| OPS-09 | Quản trị truy cập, an toàn thông tin và Endpoint | Security/Technical Lead | Hồ sơ kiểm toán truy cập/thay đổi | Truy cập được ủy quyền và rà soát |
| GOV-01 | Quản lý SLA và KPI | Service Manager | Bộ dữ liệu KPI và scorecard | Chỉ số được xác thực |
| GOV-02 | Báo cáo dịch vụ và rà soát khách hàng | Service Manager | Báo cáo tháng và biên bản | Giao hành động sau rà soát |
| GOV-03 | Quản lý rủi ro, tuân thủ và nhà cung cấp | Service Manager / Risk Owner | Sổ rủi ro và nhà cung cấp | Rủi ro được chấp nhận/xử lý |
| GOV-04 | Cải tiến dịch vụ liên tục | Service Manager | Sổ đăng ký cải tiến | Xác minh lợi ích và đóng |
| EXT-01 | Chấm dứt hợp đồng và lập kế hoạch kết thúc | Account + Service Manager | Kế hoạch kết thúc | Kế hoạch được duyệt |
| EXT-02 | Bàn giao dịch vụ, tài sản, dữ liệu và tri thức | Transition Lead | Kiểm kê bàn giao và nghiệm thu | Bên nhận chấp nhận |
| EXT-03 | Thu hồi truy cập, đối soát và đóng dịch vụ | Security + Service Manager | Chứng nhận thu hồi và đóng | Đóng dịch vụ được duyệt |

## Tiêu chuẩn cấu trúc tài liệu quy trình

Mỗi quy trình phải có:
1. mục đích, phạm vi và định nghĩa;
2. điều kiện kích hoạt, điều kiện bắt đầu và điều kiện tiên quyết;
3. vai trò và RACI;
4. đầu vào và nguồn có thẩm quyền;
5. các bước workflow được đánh số và cổng quyết định;
6. điểm kiểm soát, phê duyệt và lưu ý an toàn thông tin;
7. SLA / mục tiêu và chuyển cấp;
8. đầu ra, bằng chứng và vị trí lưu hồ sơ;
9. luồng xử lý ngoại lệ;
10. KPI và chu kỳ rà soát;
11. SOP và biểu mẫu liên quan;
12. chủ sở hữu tài liệu, phiên bản và lịch sử phê duyệt.

## Trạng thái quy trình

Tất cả tài liệu quy trình trong đường cơ sở ban đầu này đều là dự thảo cho đến khi được chủ sở hữu quy trình được chỉ định và Ban quản lý rà soát, phê duyệt. Không được trình bày mục tiêu dự thảo như SLA hợp đồng.

## Ánh xạ SOP chi tiết

| Mã quy trình | Vị trí SOP chi tiết |
|---|---|
| PRE-01 đến PRE-05 | [SOP Trước khi cung cấp dịch vụ](../SOP/01-PRE-SERVICE-SOPS.md) |
| ONB-01 đến ONB-05 | [SOP Tiếp nhận khách hàng](../SOP/02-ONBOARDING-SOPS.md) |
| OPS-01 đến OPS-09 | [SOP Vận hành dịch vụ](../SOP/03-SERVICE-OPERATIONS-SOPS.md) |
| GOV-01 đến GOV-04 | [SOP Quản trị dịch vụ](../SOP/04-SERVICE-GOVERNANCE-SOPS.md) |
| EXT-01 đến EXT-03 | [SOP Kết thúc dịch vụ](../SOP/05-SERVICE-EXIT-SOPS.md) |
| Toàn bộ 26 quy trình | [RACI cấp quy trình](../SOP/06-PROCESS-RACI-MATRIX.md) |

Sử dụng danh mục thư viện SOP để tra cứu tiêu chuẩn quản trị bắt buộc, lưu đồ vòng đời, mẫu SLA/OLA và checklist vận hành. Hợp đồng và ma trận thẩm quyền riêng của khách hàng được phê duyệt có giá trị ưu tiên hơn các ví dụ chung khi được pháp lý/hợp đồng cho phép.

## Các phụ thuộc kiểm soát liên chức năng

| Miền kiểm soát | Tiêu chuẩn quản trị | Quy trình vòng đời chịu ảnh hưởng chính |
|---|---|---|
| Nghĩa vụ hợp đồng và SOW | [Quản lý Hợp đồng & SOW](CONTRACT-AND-SOW-MANAGEMENT.md) | PRE-02, PRE-04, PRE-05, ONB-01, ONB-05, GOV-01, GOV-02, EXT-01 |
| An toàn thông tin, quyền riêng tư và truy cập | [Kiểm soát Security & Privacy](SECURITY-PRIVACY-AND-COMPLIANCE-CONTROLS.md) | PRE-03, ONB-03, OPS-05, OPS-08, OPS-09, GOV-03, EXT-02, EXT-03 |
| Hệ thống hồ sơ và bằng chứng | [Công cụ ITSM & Bằng chứng](ITSM-TOOLING-AND-EVIDENCE-STANDARD.md) | Cả 26 quy trình |
| Nhân lực và năng lực | [Năng lực & Phạm vi hỗ trợ](../09-Training-Audit/WORKFORCE-COMPETENCY-AND-COVERAGE.md) | PRE-04, ONB-01, ONB-05, OPS-01 đến OPS-09, GOV-02, EXT-02 |
| Kiểm soát tài chính dịch vụ | [Quản lý Tài chính Dịch vụ](../04-Governance/SERVICE-FINANCIAL-MANAGEMENT.md) | PRE-04, PRE-05, GOV-01, GOV-02, GOV-03, EXT-01 |
| Tính toán và xác thực KPI | [Từ điển Chỉ số KPI](../07-KPI-Reporting/KPI-METRIC-DICTIONARY-AND-CALCULATION.md) | OPS-01 đến OPS-09, GOV-01, GOV-02, GOV-04 |
| Đảm bảo và kiểm toán | [Kế hoạch Đảm bảo Dịch vụ](../04-Governance/SERVICE-ASSURANCE-AND-CONTROL-TEST-PLAN.md) | Cả 26 quy trình |
| Pilot và nghiệm thu | [Kế hoạch Kiểm thử Nghiệm thu](../IMPLEMENTATION-ACCEPTANCE-TEST-PLAN.md) | Các cổng vòng đời PRE/ONB/OPS/GOV/EXT |

Tiêu chuẩn liên chức năng xác định kiểm soát tối thiểu. SOP quy trình xác định cách thực thi. Điều khoản đã ký và ma trận thẩm quyền được duyệt của từng khách hàng xác định mục tiêu và phê duyệt áp dụng.

## SOP độc lập — liên kết trực tiếp từng quy trình

| Mã quy trình | SOP được kiểm soát |
|---|---|
| PRE-01 | [PRE-01-CUSTOMER-QUALIFICATION.md](../SOP/Processes/PRE-01-CUSTOMER-QUALIFICATION.md) |
| PRE-02 | [PRE-02-REQUIREMENTS-SERVICE-SCOPE-ASSESSMENT.md](../SOP/Processes/PRE-02-REQUIREMENTS-SERVICE-SCOPE-ASSESSMENT.md) |
| PRE-03 | [PRE-03-IT-INFRASTRUCTURE-ASSESSMENT.md](../SOP/Processes/PRE-03-IT-INFRASTRUCTURE-ASSESSMENT.md) |
| PRE-04 | [PRE-04-SERVICE-PROPOSAL-SOLUTION-COSTING.md](../SOP/Processes/PRE-04-SERVICE-PROPOSAL-SOLUTION-COSTING.md) |
| PRE-05 | [PRE-05-CONTRACT-SLA-SERVICE-CATALOG.md](../SOP/Processes/PRE-05-CONTRACT-SLA-SERVICE-CATALOG.md) |
| ONB-01 | [ONB-01-SALES-TO-OPERATIONS-HANDOVER.md](../SOP/Processes/ONB-01-SALES-TO-OPERATIONS-HANDOVER.md) |
| ONB-02 | [ONB-02-INFRASTRUCTURE-DISCOVERY-BASELINE.md](../SOP/Processes/ONB-02-INFRASTRUCTURE-DISCOVERY-BASELINE.md) |
| ONB-03 | [ONB-03-ACCESS-IDENTITY-CREDENTIAL-ONBOARDING.md](../SOP/Processes/ONB-03-ACCESS-IDENTITY-CREDENTIAL-ONBOARDING.md) |
| ONB-04 | [ONB-04-DOCUMENTATION-CMDB-KNOWLEDGE-SETUP.md](../SOP/Processes/ONB-04-DOCUMENTATION-CMDB-KNOWLEDGE-SETUP.md) |
| ONB-05 | [ONB-05-TRANSITION-ACCEPTANCE-GO-LIVE.md](../SOP/Processes/ONB-05-TRANSITION-ACCEPTANCE-GO-LIVE.md) |
| OPS-01 | [OPS-01-SERVICE-DESK-TICKET-MANAGEMENT.md](../SOP/Processes/OPS-01-SERVICE-DESK-TICKET-MANAGEMENT.md) |
| OPS-02 | [OPS-02-INCIDENT-MANAGEMENT.md](../SOP/Processes/OPS-02-INCIDENT-MANAGEMENT.md) |
| OPS-03 | [OPS-03-SERVICE-REQUEST-MANAGEMENT.md](../SOP/Processes/OPS-03-SERVICE-REQUEST-MANAGEMENT.md) |
| OPS-04 | [OPS-04-PROBLEM-MANAGEMENT.md](../SOP/Processes/OPS-04-PROBLEM-MANAGEMENT.md) |
| OPS-05 | [OPS-05-CHANGE-RELEASE-MANAGEMENT.md](../SOP/Processes/OPS-05-CHANGE-RELEASE-MANAGEMENT.md) |
| OPS-06 | [OPS-06-MONITORING-EVENT-MANAGEMENT.md](../SOP/Processes/OPS-06-MONITORING-EVENT-MANAGEMENT.md) |
| OPS-07 | [OPS-07-PREVENTIVE-MAINTENANCE.md](../SOP/Processes/OPS-07-PREVENTIVE-MAINTENANCE.md) |
| OPS-08 | [OPS-08-BACKUP-RESTORE-DISASTER-RECOVERY.md](../SOP/Processes/OPS-08-BACKUP-RESTORE-DISASTER-RECOVERY.md) |
| OPS-09 | [OPS-09-ACCESS-SECURITY-ENDPOINT-ADMINISTRATION.md](../SOP/Processes/OPS-09-ACCESS-SECURITY-ENDPOINT-ADMINISTRATION.md) |
| GOV-01 | [GOV-01-SLA-KPI-MANAGEMENT.md](../SOP/Processes/GOV-01-SLA-KPI-MANAGEMENT.md) |
| GOV-02 | [GOV-02-SERVICE-REPORTING-CUSTOMER-REVIEW.md](../SOP/Processes/GOV-02-SERVICE-REPORTING-CUSTOMER-REVIEW.md) |
| GOV-03 | [GOV-03-RISK-COMPLIANCE-SUPPLIER-MANAGEMENT.md](../SOP/Processes/GOV-03-RISK-COMPLIANCE-SUPPLIER-MANAGEMENT.md) |
| GOV-04 | [GOV-04-CONTINUAL-SERVICE-IMPROVEMENT.md](../SOP/Processes/GOV-04-CONTINUAL-SERVICE-IMPROVEMENT.md) |
| EXT-01 | [EXT-01-CONTRACT-TERMINATION-EXIT-PLANNING.md](../SOP/Processes/EXT-01-CONTRACT-TERMINATION-EXIT-PLANNING.md) |
| EXT-02 | [EXT-02-SERVICE-ASSET-DATA-KNOWLEDGE-HANDOVER.md](../SOP/Processes/EXT-02-SERVICE-ASSET-DATA-KNOWLEDGE-HANDOVER.md) |
| EXT-03 | [EXT-03-ACCESS-REVOCATION-RECONCILIATION-CLOSURE.md](../SOP/Processes/EXT-03-ACCESS-REVOCATION-RECONCILIATION-CLOSURE.md) |

## Ánh xạ quy trình với biểu mẫu và bằng chứng

| Quy trình | Biểu mẫu chính | Hồ sơ hệ thống / bằng chứng |
|---|---|---|
| PRE-01 | FRM-001 | Hồ sơ cơ hội, quyết định đánh giá |
| PRE-02 | FRM-002 | Yêu cầu và đường cơ sở phạm vi đã duyệt |
| PRE-03 | FRM-003, FRM-008 | Bằng chứng đánh giá, sổ rủi ro/khoảng trống |
| PRE-04 | FRM-021 | Thiết kế giải pháp, kế hoạch năng lực, tính chi phí và phê duyệt |
| PRE-05 | FRM-004, FRM-022 | Hợp đồng đã ký, SLA, danh mục dịch vụ và sổ nghĩa vụ |
| ONB-01 | FRM-005 | Bộ bàn giao, cam kết và nhật ký hành động |
| ONB-02 | FRM-006, FRM-008 | Đường cơ sở CMDB, sơ đồ, phụ thuộc và rủi ro |
| ONB-03 | FRM-007, FRM-023, FRM-027 | Phê duyệt truy cập, năng lực và ngoại lệ dữ liệu/an toàn thông tin |
| ONB-04 | FRM-006 | Đối soát CMDB, danh mục tài liệu và rà soát tri thức |
| ONB-05 | FRM-009, FRM-005 | Kiểm thử sẵn sàng, nghiệm thu Go-live nội bộ/khách hàng |
| OPS-01 | FRM-010 | Ticket ITSM, trao đổi và bàn giao ca |
| OPS-02 | FRM-013 (sự cố nghiêm trọng) | Dòng thời gian sự cố, tác động, khôi phục và PIR |
| OPS-03 | FRM-010 (bàn giao ca khi áp dụng) | Yêu cầu ITSM, điều kiện sử dụng và dấu vết phê duyệt |
| OPS-04 | FRM-026 | RCA, lỗi đã biết, hành động khắc phục và rà soát hiệu quả |
| OPS-05 | FRM-012 | Phê duyệt thay đổi, kiểm thử, rollback và rà soát sau triển khai |
| OPS-06 | FRM-025 | Phạm vi giám sát, kiểm thử cảnh báo, lịch sử sự kiện và liên kết sự cố |
| OPS-07 | FRM-011 | Work order, phê duyệt bảo trì và kiểm tra trước/sau |
| OPS-08 | FRM-014 | Job sao lưu, kiểm thử khôi phục, diễn tập DR và bằng chứng RPO/RTO |
| OPS-09 | FRM-007, FRM-027 | Rà soát truy cập, tuân thủ endpoint, xử lý dữ liệu và bằng chứng an toàn thông tin |
| GOV-01 | FRM-016, FRM-029 | Dữ liệu chỉ số thô, phép tính, xác thực và scorecard |
| GOV-02 | FRM-015, FRM-017 | Báo cáo tháng, biên bản rà soát khách hàng và hành động |
| GOV-03 | FRM-008, FRM-024, FRM-030 | Rủi ro, đánh giá nhà cung cấp, kiểm thử kiểm soát và CAPA |
| GOV-04 | FRM-018 | Sổ cải tiến, đường cơ sở lợi ích và hiệu quả |
| EXT-01 | FRM-019, FRM-022 | Kế hoạch kết thúc đã duyệt và đối soát nghĩa vụ hợp đồng |
| EXT-02 | FRM-019, FRM-027 | Chuyển giao tài sản/dữ liệu/tri thức và nghiệm thu bên nhận |
| EXT-03 | FRM-020, FRM-007, FRM-027 | Thu hồi truy cập, xử lý dữ liệu và chứng nhận đóng |

Biểu mẫu được tham chiếu là mẫu chuẩn, không thay thế hồ sơ giao dịch chính thức trên ITSM, CMDB, Vault, HR hoặc Finance. Ghi tham chiếu bằng chứng và ID hệ thống vào biểu mẫu.
