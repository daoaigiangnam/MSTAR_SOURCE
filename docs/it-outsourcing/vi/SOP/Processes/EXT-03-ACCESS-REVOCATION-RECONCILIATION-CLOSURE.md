# EXT-03 — Thu hồi Truy cập, Đối soát và Đóng Dịch vụ

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-EXT-03-SOP-001 |
| Phiên bản | 1.0.0 |
| Trạng thái | DỰ THẢO — CHƯA CÓ HIỆU LỰC |
| Chủ sở hữu tài liệu | Process Owner theo phân công |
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

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-020 — Chứng nhận Bàn giao và Đóng Dịch vụ
Khách hàng / Dịch vụ / Mã hợp đồng:  
Ngày kết thúc dịch vụ / Tổ chức tiếp nhận:  
Tham chiếu nghiệm thu bàn giao:  
Tài sản và license đã đối soát:  
Xử lý dữ liệu và bằng chứng:  
Quyền nhà cung cấp đã thu hồi và xác minh:  
Agent / tunnel / công cụ từ xa / tích hợp đã gỡ:  
Công việc còn mở và nghĩa vụ còn lại đã chuyển giao:  
Đối soát nhà cung cấp / tài chính:  
Phê duyệt Security / Service Manager / Account:  
Khách hàng ký xác nhận đúng thẩm quyền / Ngày:  
Chủ sở hữu sau kết thúc / Hạn theo dõi:  
Trạng thái cuối: Đã đóng / Đã đóng với nghĩa vụ còn lại được phê duyệt.

### FRM-007 — Sổ Truy cập (chỉ metadata)
Mã yêu cầu truy cập / Khách hàng:  
Người dùng được định danh / Danh tính tổ chức:  
Hệ thống / Môi trường / Vai trò / Đặc quyền:  
Mục đích / Người bảo trợ / Người phê duyệt khách hàng:  
Yêu cầu MFA / Giới hạn nguồn / PAM:  
Tham chiếu Vault (không ghi giá trị bí mật):  
Người cấp / Ngày cấp:  
Ngày hết hạn / Ngày tái xác nhận:  
Lần rà soát gần nhất / Người rà soát:  
Ngày thu hồi / Phương thức / Bằng chứng:

### FRM-027 — Chuyển Dữ liệu và Ngoại lệ An toàn Thông tin
Khách hàng / chủ sở hữu dữ liệu / mã yêu cầu / mục đích:  
Phân loại dữ liệu / nhóm dữ liệu / chủ thể dữ liệu nếu áp dụng:  
Tập dữ liệu / sản lượng / nguồn / đích / người nhận:  
Căn cứ pháp lý/hợp đồng và tham chiếu ủy quyền:  
Phương thức chuyển / mã hóa / kiểm soát truy cập:  
Tối thiểu hóa / che dữ liệu / xác thực toàn vẹn:  
Thời hạn lưu / ngày xóa / kiểm tra legal hold:  
Bên thứ ba/bên xử lý phụ / địa điểm:  
Rủi ro / kiểm soát bù trừ / ngày hết hạn ngoại lệ:  
Phê duyệt Security/Privacy / khách hàng:  
Bằng chứng chuyển / biên nhận / xác nhận xóa:


FRM-020 — Chứng nhận Bàn giao và Đóng Dịch vụ; FRM-007 — Sổ Truy cập; FRM-027 — Chuyển Dữ liệu và Ngoại lệ An toàn Thông tin.

## Điều kiện kích hoạt và đầu vào
Cutover được duyệt, ngày kết thúc hợp đồng, chỉ đạo khách hàng gỡ quyền nhà cung cấp hoặc hoàn tất các luồng chuyển giao.

## Đầu vào và điều kiện tiên quyết
Cutover/kế hoạch kết thúc đã duyệt; kiểm kê đầy đủ danh tính/đặc quyền/service account/API/key/VPN/agent; chỉ đạo xử lý dữ liệu; sổ tài sản/license/tài chính; danh sách ticket/risk/nhà cung cấp mở; bên nhận; nghĩa vụ hợp đồng và lưu giữ.
