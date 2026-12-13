# Vai trò, Trách nhiệm Giải trình và RACI

**Mã tài liệu:** MSTAR-ITOS-GOV-002 | **Phiên bản:** 1.0.0

## 1. Định nghĩa vai trò

| Vai trò | Trách nhiệm giải trình |
|---|---|
| Ban quản lý / Service Director | Chính sách, khẩu vị rủi ro, ngân sách, nguồn lực và phê duyệt ngoại lệ trọng yếu |
| Account Manager | Quan hệ khách hàng, cơ hội, hợp đồng, thay đổi thương mại và gia hạn |
| Service Manager / IT Lead | Sở hữu dịch vụ đầu-cuối, nguồn lực, SLA, chuyển cấp, chất lượng và báo cáo |
| Process Owner | Thiết kế quy trình, kiểm soát, tài liệu, chỉ số và rà soát liên tục |
| Service Desk Lead | Tiếp nhận, phân loại ban đầu, hàng đợi, chất lượng ticket và thực hiện yêu cầu |
| Incident Manager | Điều phối sự cố nghiêm trọng, trao đổi và rà soát sự cố |
| Change Manager / CAB | Quản trị thay đổi, rà soát rủi ro, lập lịch và ủy quyền |
| Technical Lead | Tiêu chuẩn kỹ thuật, kiến trúc, chất lượng kỹ thuật và phê duyệt kỹ thuật |
| Engineer / Onsite Engineer | Thực hiện tác vụ được ủy quyền, cập nhật hồ sơ, kiểm thử và cung cấp bằng chứng |
| Security / Privacy Owner | Kiểm soát an toàn thông tin, quản trị truy cập, sự cố an toàn thông tin và tư vấn quyền riêng tư |
| Configuration / Knowledge Owner | CMDB, hồ sơ tài sản, quan hệ cấu hình và chất lượng tri thức |
| Customer Service Owner | Ưu tiên khách hàng, phê duyệt, bảo trợ truy cập và nghiệm thu dịch vụ |
| Supplier / Third Party | Cung cấp dịch vụ theo hợp đồng và thực hiện nghĩa vụ hỗ trợ/chuyển cấp đã thống nhất |

Nhóm nhỏ có thể kiêm nhiệm vai trò. Với hoạt động trọng yếu hoặc rủi ro cao, người triển khai thay đổi không được là người phê duyệt duy nhất. Nếu không thể phân tách, phải có rà soát độc lập sau thực hiện được ghi nhận.

## 2. Định nghĩa RACI

- **R – Responsible (Thực hiện):** trực tiếp thực hiện công việc.
- **A – Accountable (Chịu trách nhiệm cuối cùng):** một vai trò sở hữu kết quả và quyết định phê duyệt cuối cùng.
- **C – Consulted (Tham vấn):** cung cấp ý kiến trước khi quyết định.
- **I – Informed (Được thông báo):** nhận thông tin trạng thái hoặc kết quả.

Mỗi hoạt động phải có đúng một A. Có thể có nhiều vai trò R. Phê duyệt của khách hàng không được thay thế bằng phê duyệt nội bộ.

## 3. Ma trận RACI cấp cao

| Hoạt động | Mgmt | Account | Service Mgr | Tech Lead | Engineer | Security | Customer |
|---|---|---|---|---|---|---|---|
| Đánh giá cơ hội | I | A/R | C | C | I | I | C |
| Phê duyệt phạm vi dịch vụ | I | R | A | C | I | C | C/A* |
| Đánh giá kỹ thuật | I | C | A | R | R | C | C |
| Phê duyệt đề xuất/chi phí | A | R | C | C | I | I | I |
| Ký hợp đồng | A | R | C | I | I | C | A* |
| Bàn giao cho Vận hành | I | R | A | C | C | C | I |
| Khảo sát môi trường khách hàng | I | I | A | R | R | C | C |
| Cấp quyền truy cập khách hàng | I | I | C | R | I | A/R | A* |
| Ủy quyền Go-live | I | C | A/R | C | C | C | A* |
| Phân loại ticket | I | I | A | C | R | C | I |
| Điều phối sự cố nghiêm trọng | I | I | A/R | R | R | C | I/C |
| Phê duyệt thay đổi ảnh hưởng khách hàng | I | I | A | C | R | C | A* |
| Triển khai thay đổi đã duyệt | I | I | A | R | R | C | I |
| Xác thực sao lưu/khôi phục | I | I | A | R | R | C | I/C |
| Báo cáo dịch vụ tháng | I | C | A/R | C | C | C | I |
| Chấp nhận ngoại lệ rủi ro | A | I | R | C | I | C | A* |
| Lập kế hoạch kết thúc dịch vụ | I | R | A | C | C | C | C |
| Thu hồi quyền MSP | I | I | A | R | R | R | C |
| Ký xác nhận đóng dịch vụ | I | R | A | C | I | C | A* |

`A*` nghĩa là thẩm quyền phụ thuộc hợp đồng, phân quyền và ma trận phê duyệt của khách hàng. Tổ chức phải xác định đúng người ký được ủy quyền; tuyệt đối không suy diễn thẩm quyền chỉ từ chức danh.

## 4. Ma trận thẩm quyền khách hàng

Duy trì ma trận thẩm quyền riêng cho từng khách hàng, bao gồm:
- chủ sở hữu dịch vụ khách hàng và người được ủy quyền thay thế;
- người yêu cầu và người phê duyệt được chấp thuận;
- hệ thống và hành động mà từng người phê duyệt được quyền ủy quyền;
- liên hệ khẩn cấp và tuyến ngoài giờ;
- cửa sổ đóng băng thay đổi và cửa sổ bảo trì;
- kênh trao đổi được chấp thuận;
- yêu cầu xác nhận và bằng chứng.

Xác thực ma trận khi tiếp nhận khách hàng, khi nhân sự thay đổi và ít nhất trong mỗi kỳ rà soát dịch vụ.

## 5. Tên vai trò chuyên biệt được sử dụng trong SOP

Các vai trò dưới đây là phân công chức năng, không nhất thiết là vị trí nhân sự riêng biệt. Một người có thể đảm nhiệm nhiều vai trò nếu tuân thủ kiểm soát phân tách nhiệm vụ.

| Tên vai trò trong SOP | Vai trò nền / cấp độ thường gặp | Ranh giới trách nhiệm |
|---|---|---|
| Problem Manager | Process Owner / Service Manager (L5) | Sở hữu workflow quản lý vấn đề, chất lượng RCA và đóng hành động |
| Monitoring Lead | Technical Lead / Team Lead (L3-L4) | Sở hữu phạm vi giám sát, chất lượng sự kiện và định tuyến cảnh báo |
| Backup/DR Owner | Technical Lead / Specialist (L3-L4) | Sở hữu thiết kế sao lưu, bằng chứng khôi phục và runbook DR |
| Configuration Manager | Configuration / Knowledge Owner (L3-L4) | Sở hữu chất lượng CMDB, quan hệ CI và đường cơ sở |
| Knowledge Manager | Configuration / Knowledge Owner (L3-L4) | Sở hữu vòng đời tri thức, rà soát và công bố |
| Transition Lead | Service Manager / Team Lead (L4-L5) | Điều phối kế hoạch chuyển đổi, mức sẵn sàng và bàn giao |
| Exit Manager | Service Manager / Account Manager (L5) | Điều phối nghĩa vụ kết thúc, bàn giao và đóng |
| ITSM/Data Owner | ITSM Platform Owner / Reporting Owner (L3-L5) | Sở hữu cấu hình workflow, dữ liệu nguồn và nguồn gốc chỉ số |
| Quality / Risk Owner | Process Owner / Risk function (L4-L5) | Sở hữu kế hoạch bảo đảm, mức độ phát hiện và giám sát CAPA |
| Supplier Owner | Account / Service Manager (L4-L5) | Sở hữu nghĩa vụ, hiệu suất và chuyển cấp nhà cung cấp |
| Workforce Owner | Team Lead / Service Manager / HR partner | Sở hữu năng lực, lịch trực, phạm vi hỗ trợ và bằng chứng đào tạo |
| DR Incident Commander | Service Director / Incident Manager được chỉ định | Điều phối khôi phục theo thẩm quyền kích hoạt đã duyệt |

## 6. Quy tắc phân công vai trò và phê duyệt
- Master Process Register xác định **chủ sở hữu theo vai trò**, không phải nhân sự cụ thể. Ban quản lý phải chỉ định người chính và người dự phòng cho từng vai trò.
- Một người có thể đảm nhiệm nhiều vai trò trong nhóm nhỏ, nhưng phê duyệt rủi ro cao phải có rà soát độc lập.
- Trách nhiệm của Process Owner không được ủy quyền không chính thức; mọi ủy quyền tạm thời phải có phạm vi, thời hạn và bằng chứng.
- Cấp vai trò L1-L6 không tự động tạo ra thẩm quyền tài chính, khách hàng, an toàn thông tin hoặc phê duyệt thay đổi.
- [Ma trận Phân quyền và Thẩm quyền Phê duyệt](DELEGATION-OF-AUTHORITY-MATRIX.md) xác định các cổng phê duyệt tối thiểu. Thẩm quyền riêng của khách hàng và điều khoản hợp đồng đã ký vẫn là căn cứ ưu tiên.
