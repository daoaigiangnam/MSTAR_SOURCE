# OPS-06 — Quản lý Giám sát và Sự kiện

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-OPS-06-SOP-001 |
| Phiên bản | 1.1.0 |
| Trạng thái | DỰ THẢO — CHƯA CÓ HIỆU LỰC |
| Chủ sở hữu tài liệu | Monitoring Lead | **Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md) |
| Process Owner | Chưa xác lập tên/chức danh cụ thể — bắt buộc chỉ định trước ban hành |
| Người soạn | Chờ ghi nhận trong hồ sơ phê duyệt |
| Người rà soát | Chờ chỉ định và ký xác nhận |
| Người phê duyệt | Chờ chỉ định theo thẩm quyền MSTAR |
| Ngày hiệu lực | Chưa có — chỉ xác lập sau phê duyệt |
| Ngày rà soát tiếp theo | Xác định tại thời điểm phê duyệt; rà soát sớm khi có thay đổi trọng yếu |
| Phân loại | Theo chính sách phân loại thông tin MSTAR và hợp đồng khách hàng |
| Phân phối | Nhân sự MSTAR và bên liên quan được cấp quyền theo nhu cầu công việc |
| Bản gốc có kiểm soát | Kho tài liệu MSTAR được chỉ định; bản Git là bản làm việc cho đến khi ban hành |

**Nguyên tắc:** Không sử dụng SOP này như tài liệu có hiệu lực khi trạng thái chưa chuyển sang “Đã phê duyệt/Có hiệu lực”. Không tự điền SLA, thẩm quyền hoặc thời hạn lưu trữ nếu chưa có nguồn được phê duyệt.

## 1. Mục đích, phạm vi và điều kiện kích hoạt
Phát hiện/xác định sự kiện dịch vụ sớm, định tuyến sự kiện có thể hành động tới đúng chủ sở hữu và duy trì telemetry đáng tin cậy. Chỉ áp dụng cho tài sản/dịch vụ khách hàng được đưa rõ vào phạm vi monitoring đã duyệt. Kích hoạt: onboarding, CI mới, cảnh báo, thay đổi ngưỡng, lỗi monitoring hoặc thay đổi dịch vụ.

## 2. Vai trò và thẩm quyền
Monitoring Lead chịu trách nhiệm về phạm vi và chất lượng sự kiện; NOC/Engineer vận hành và phân loại; Service Desk tạo/cập nhật Incident; Technical Lead sở hữu khắc phục; Service Manager sở hữu tác động khách hàng/SLA; Security sở hữu ứng phó sự kiện an toàn thông tin; chủ hệ thống khách hàng phê duyệt phạm vi và thay đổi trọng yếu. Có quyền monitoring không đồng nghĩa có quyền sửa hệ thống được giám sát.

## 3. Đầu vào
Phạm vi monitoring và bản đồ dịch vụ đã duyệt; chủ sở hữu/mức trọng yếu CI; thông tin xác thực/agent/API được duyệt; phê duyệt mạng/Security; lịch bảo trì; ngưỡng/runbook; ma trận định tuyến/on-call; SLA và mô hình mức độ sự kiện.

## Sơ đồ luồng quy trình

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

## 4. Quy trình
1. Đăng ký từng CI/dịch vụ được giám sát, chủ sở hữu, môi trường, địa điểm, mức trọng yếu nghiệp vụ, phân loại dữ liệu và tower hỗ trợ.
2. Xác nhận ủy quyền bằng văn bản, phương pháp, port/protocol được phép, quyền tài khoản, tần suất thu thập và đích dữ liệu.
3. Cấu hình thông tin xác thực an toàn, TLS khi hỗ trợ, phân tách tenant, đặc quyền tối thiểu, sức khỏe collector và xoay vòng bí mật.
4. Xác định metric/event, ngưỡng, mức độ, thời lượng, loại trùng, tương quan, suppression, cửa sổ bảo trì và tuyến thông báo.
5. Kiểm thử tạo event, gửi cảnh báo, xác nhận, tạo ticket, chuyển cấp và event phục hồi/clear; lưu bằng chứng.
6. Phân loại từng event: xác thực nguồn/thời điểm, CI ảnh hưởng, phụ thuộc, cửa sổ bảo trì, trùng/flapping và tác động nghiệp vụ.
7. Với tác động cần hành động, tạo/liên kết Incident, đặt ưu tiên theo ma trận khách hàng, gán nhóm xử lý và lưu tham chiếu event.
8. Với dấu hiệu Security/nghi ngờ xâm phạm/lộ dữ liệu, kích hoạt ứng phó sự cố Security ngay; không xử lý như cảnh báo hạ tầng thông thường.
9. Theo dõi xác nhận/hành động; chuyển cấp nếu không xác nhận, event trọng yếu không có chủ sở hữu, collector lỗi hoặc có nguy cơ SLA.
10. Chỉ đóng event khi điều kiện hết hoặc có phương án xử lý được duyệt; liên kết Incident/Change/Problem và ghi nguyên nhân/false positive.
11. Rà soát cảnh báo nhiễu, tài sản trọng yếu chưa giám sát, thông tin xác thực cũ, năng lực collector và khoảng trống ít nhất hằng tháng.
12. Thay đổi ngưỡng/định tuyến/suppression/phạm vi monitoring theo Change; mỗi suppression phải có chủ sở hữu, lý do, bắt đầu, hết hạn và phát hiện bù trừ.

## 5. Kiểm soát và ngoại lệ
Không giám sát ngoài phạm vi duyệt. Không nhúng bí mật vào payload cảnh báo. Suppression phải tự hết hạn hoặc được rà soát. Collector outage tự nó là một event. CI trọng yếu không có monitoring phải có chấp nhận rủi ro và phương pháp phát hiện thay thế. Ngoại lệ monitoring do khách hàng yêu cầu phải được ghi nhận cùng chủ sở hữu/tác động.

## 6. Bằng chứng và hồ sơ
Ma trận phạm vi monitoring; bản đồ CI-dịch vụ; ủy quyền; đường cơ sở cấu hình; kiểm thử cảnh báo; lịch sử event; sổ suppression; Incident liên kết; sức khỏe collector; rà soát phạm vi hằng tháng; Change được duyệt.

## 7. Chỉ số và rà soát
Tỷ lệ bao phủ CI trọng yếu; thời gian xác nhận cảnh báo; tỷ lệ cảnh báo có thể hành động; false positive/flapping; thời gian không được giám sát; tính sẵn sàng collector; chuyển cấp bị bỏ lỡ/trễ. Mục tiêu và đồng hồ theo từng khách hàng. Rà soát ngoại lệ hằng ngày và phạm vi/nhiễu hằng tháng.

## 8. Cổng kết thúc
Chỉ đóng event khi điều kiện hết hoặc phương án xử lý được duyệt, Incident/Change liên quan được liên kết, chủ sở hữu và trao đổi khách hàng được ghi nhận, khoảng trống monitoring có hành động chịu trách nhiệm.

## Biểu mẫu và hồ sơ liên quan
FRM-025 — Ma trận Phạm vi Giám sát và Cảnh báo; lịch sử event monitoring và hồ sơ Incident liên kết.
## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-025 — Ma trận Phạm vi Giám sát và Cảnh báo
Khách hàng / dịch vụ / CI / mức trọng yếu / chủ sở hữu:  
Chỉ số hoặc sự kiện / phương pháp thu thập / tần suất:  
Ngưỡng / mức độ / thời lượng / loại trùng:  
Cửa sổ bảo trì / lý do suppression / ngày hết hạn:  
Collector / tham chiếu thông tin xác thực / đặc quyền tối thiểu / mã hóa:  
Tuyến cảnh báo / nhóm xử lý / người trực:  
Quy tắc tạo sự cố / quan hệ SLA:  
Trường hợp kiểm thử / kết quả gửi / bằng chứng xác nhận:  
Khoảng trống bao phủ / rủi ro / phát hiện thay thế / chủ sở hữu:  
Lần xác thực gần nhất / Rà soát tiếp theo:
