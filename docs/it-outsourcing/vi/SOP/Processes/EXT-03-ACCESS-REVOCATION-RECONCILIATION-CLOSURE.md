# EXT-03 — Thu hồi Truy cập, Đối soát và Đóng Dịch vụ

**Mã tài liệu:** MSTAR-ITOS-EXT-03-SOP-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
**Khung:** [Tiêu chuẩn Quản trị SOP](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI cấp quy trình](../06-PROCESS-RACI-MATRIX.md)

## RACI
Service Manager A về đóng dịch vụ; Security Owner A/R về bảo đảm truy cập; Technical Lead R về gỡ nền tảng; Account Manager R về đối soát thương mại; Customer Owner A về nghiệm thu phía khách hàng.

## Luồng
```mermaid
flowchart TD
 A[Cutover đã duyệt] --> B[Xác nhận bên nhận và tính liên tục]
 B --> C[Thu hồi truy cập nhà cung cấp và xoay vòng bí mật]
 C --> D[Gỡ công cụ, agent và tích hợp]
 D --> E[Đối soát tài sản, dữ liệu, nhà cung cấp và tài chính]
 E --> F[Bàn giao công việc/rủi ro còn mở]
 F --> G[Xác minh bằng chứng và khách hàng ký]
 G --> H[Đóng dịch vụ và lưu hồ sơ]
```

## Quy trình
1. Sử dụng kiểm kê truy cập đã duyệt: người dùng định danh, tài khoản đặc quyền, service account, VPN, hỗ trợ từ xa, API, chứng thư, key, monitoring, agent, tunnel, tài khoản nhà cung cấp và ủy quyền OAuth/API.
2. Xác nhận cutover/bên nhận nghiệm thu và trình tự thu hồi được khách hàng duyệt.
3. Vô hiệu hóa/thu hồi danh tính, phiên, token, key, chứng thư và truy cập từ xa đúng thời điểm; xoay vòng bí mật service/shared khi có phơi nhiễm hoặc dùng chung.
4. Gỡ agent, collector, tunnel, công cụ từ xa, tích hợp monitoring và quyền ủy quyền trong phạm vi; xác minh hệ thống khách hàng vẫn hoạt động.
5. Rà soát log xác nhận thu hồi thành công và truy cập còn sót bất thường; chuyển cấp tài khoản/phiên không giải thích được.
6. Đối soát phần cứng, license, subscription Cloud, nghĩa vụ nhà cung cấp, tài sản mua/thuê, hóa đơn, credit và tiền đặt cọc.
7. Chuyển hoặc đóng Incident, Problem, Change, Request, Risk, Action và yêu cầu bảo hành đang mở với chủ sở hữu tiếp nhận rõ ràng.
8. Chỉ trả/lưu/xóa dữ liệu theo hợp đồng, legal hold và chỉ đạo bằng văn bản đúng thẩm quyền; lưu bằng chứng/chứng nhận khi áp dụng.
9. Nhận ký duyệt Security, Service Manager, Account và khách hàng; lưu trữ bằng chứng kiểm toán theo lịch lưu giữ.
10. Đánh dấu dịch vụ Closed; giữ nghĩa vụ còn lại trong sổ theo dõi sau kết thúc với chủ sở hữu cụ thể cho đến khi xử lý.

## Kiểm soát và bằng chứng
Không đóng khi chưa rõ quyền truy cập đặc quyền, công việc trọng yếu chưa có chủ sở hữu, xử lý dữ liệu chưa được duyệt hoặc tài sản khách hàng chưa đối soát. Bằng chứng: log thu hồi, hồ sơ xoay vòng bí mật, gỡ công cụ, xử lý dữ liệu, đối soát tài sản/tài chính, chứng nhận đóng khách hàng. KPI: phát hiện truy cập còn sót, nghĩa vụ tồn đọng, thời gian hoàn tất đóng.

## Cổng kết thúc dịch vụ
Chỉ đóng khi bàn giao được nghiệm thu, xử lý dữ liệu được ủy quyền/có bằng chứng, truy cập nhà cung cấp được thu hồi và xác minh, tài sản/license/nhà cung cấp đã đối soát, công việc mở đã chuyển giao, bằng chứng kiểm toán lưu trữ và phê duyệt đóng đúng thẩm quyền. Chỉ định chủ sở hữu sau kết thúc cho mọi nghĩa vụ còn lại.

## Phê duyệt
Process Owner [Chờ] | Người rà soát [Chờ] | Người phê duyệt [Chờ] | Ngày hiệu lực [Chờ].  
Điều kiện sử dụng: phê duyệt SOP, cấu hình phạm vi/thẩm quyền/SLA khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự trước vận hành.

## Biểu mẫu và hồ sơ liên quan
FRM-020 — Chứng nhận Bàn giao và Đóng Dịch vụ; FRM-007 — Sổ Truy cập; FRM-027 — Chuyển Dữ liệu và Ngoại lệ An toàn Thông tin.

## Điều kiện kích hoạt và đầu vào
Cutover được duyệt, ngày kết thúc hợp đồng, chỉ đạo khách hàng gỡ quyền nhà cung cấp hoặc hoàn tất các luồng chuyển giao.

## Đầu vào và điều kiện tiên quyết
Cutover/kế hoạch kết thúc đã duyệt; kiểm kê đầy đủ danh tính/đặc quyền/service account/API/key/VPN/agent; chỉ đạo xử lý dữ liệu; sổ tài sản/license/tài chính; danh sách ticket/risk/nhà cung cấp mở; bên nhận; nghĩa vụ hợp đồng và lưu giữ.
