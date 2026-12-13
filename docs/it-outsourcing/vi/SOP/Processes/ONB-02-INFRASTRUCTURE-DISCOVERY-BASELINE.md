# ONB-02 — Khảo sát và Thiết lập Đường cơ sở Hạ tầng

## 0. Kiểm soát tài liệu

| Thuộc tính | Giá trị kiểm soát |
|---|---|
| Mã tài liệu | MSTAR-ITOS-ONB-02-SOP-001 |
| Phiên bản | 1.0.0 |
| Trạng thái | DỰ THẢO — CHƯA CÓ HIỆU LỰC |
| Chủ sở hữu tài liệu | Theo RACI quy trình và Service Pack khách hàng. |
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

## Đầu vào
Ủy quyền bằng văn bản, phạm vi, kiến trúc, bản xuất tài sản, công cụ khảo sát được duyệt, liên hệ khách hàng, cửa sổ bảo trì và quy tắc xử lý dữ liệu.

## Luồng
Ủy quyền → thu thập hồ sơ → khảo sát → xác thực → đối soát → công bố đường cơ sở.

## Sơ đồ luồng quy trình

```mermaid
flowchart TD
 A[Phê duyệt phạm<br/>vi và phương<br/>pháp] --> B[Thu thập kiểm<br/>kê từ khách<br/>hàng]
 B --> C[Khảo sát và ghi<br/>nhận CI]
 C --> D[Lập bản đồ quan<br/>hệ phụ thuộc<br/>dịch vụ]
 D --> E[Đối soát và xác<br/>thực với chủ sở<br/>hữu]
 E --> F[Công bố đường<br/>cơ sở CMDB và<br/>khoảng trống]
```

## Quy trình
1. Xác nhận phạm vi khảo sát, phương pháp, hệ thống nguồn, thông tin xác thực được phép, cửa sổ, hoạt động bị cấm và liên hệ dừng.
2. Thu thập kiểm kê/sơ đồ khách hàng trước khi khảo sát chủ động.
3. Khảo sát thiết bị/dịch vụ trong phạm vi bằng phương pháp chỉ đọc được duyệt; ghi công cụ, ngày và nguồn.
4. Tạo hồ sơ CI với ID duy nhất, hostname, IP/FQDN, danh mục, cơ sở, model/phiên bản, chủ sở hữu, mức trọng yếu, vòng đời, bảo hành, hỗ trợ và quan hệ dịch vụ.
5. Lập bản đồ quan hệ giữa dịch vụ nghiệp vụ, ứng dụng, danh tính, mạng, compute, lưu trữ, backup và nhà cung cấp.
6. So sánh hồ sơ phát hiện với kiểm kê khách hàng; xử lý bản ghi trùng và cũ.
7. Đánh dấu chủ sở hữu chưa rõ, phiên bản không hỗ trợ, EOL, rủi ro năng lực, điểm lỗi đơn và thiếu giám sát thành phát hiện.
8. Nhận xác thực của chủ sở hữu khách hàng; công bố phiên bản đường cơ sở và giới hạn đã biết.
9. Chỉ định chủ sở hữu CMDB và tần suất rà soát.

## Kiểm soát và bằng chứng
Không quét trái phép; không lưu giá trị bí mật trong CMDB; truy cập theo đặc quyền tối thiểu. Bằng chứng: FRM-006, ủy quyền, nhật ký khảo sát, đối soát, bản đồ phụ thuộc, xác thực khách hàng. KPI: % CI trọng yếu được xác minh, độ đầy đủ quan hệ, tỷ lệ CI lỗi thời.

## Hồ sơ phê duyệt
| Phiên bản | Ngày | Thay đổi | Process Owner | Rà soát | Phê duyệt | Trạng thái |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | SOP độc lập ban đầu | Chờ phân công | Chờ rà soát | Chờ phê duyệt | Dự thảo |

**Điều kiện sử dụng:** chỉ có hiệu lực sau khi Process Owner phê duyệt, cấu hình phạm vi/thẩm quyền/SLA riêng khách hàng, chỉ định hệ thống hồ sơ và đào tạo nhân sự.

## Biểu mẫu áp dụng – bản tích hợp để sao chép

**Thông tin hồ sơ chung:** Mã hồ sơ: ____ | Khách hàng/Dịch vụ: ____ | Mã quy trình: ____ | Ngày/giờ/múi giờ: ____ | Người lập: ____ | Người rà soát: ____ | Người phê duyệt: ____ | Trạng thái: ____ | Phân loại: ____ | Tham chiếu bằng chứng: ____ | Phiên bản/lưu giữ: ____

**Lưu ý:** Chỉ ghi metadata tham chiếu thông tin xác thực trong biểu mẫu; không ghi mật khẩu, token, private key hoặc mã khôi phục.

### FRM-006 — Kiểm kê Hạ tầng
CI ID / Khách hàng / Địa điểm:  
Danh mục / Hostname / Asset tag:  
IP / FQDN / VLAN / Vị trí:  
Nhà sản xuất / Model / Phiên bản:  
Chủ sở hữu / Liên hệ hỗ trợ:  
Dịch vụ nghiệp vụ / Mức độ trọng yếu:  
Vòng đời / Bảo hành / Ngày hết hỗ trợ:  
Phụ thuộc / Thượng nguồn / Hạ nguồn:  
Phạm vi monitoring / backup / security:  
Nguồn / Lần xác minh gần nhất / Người xác minh / Độ tin cậy:

### FRM-008 — Sổ Rủi ro và Khoảng trống
Mã rủi ro / Khách hàng / Dịch vụ / CI:  
Nguyên nhân:  
Sự kiện chưa chắc chắn:  
Tác động:  
Khả năng xảy ra / Mức rủi ro vốn có:  
Kiểm soát hiện hữu:  
Mức rủi ro còn lại:  
Phương án xử lý: Tránh / Giảm thiểu / Chuyển giao / Chấp nhận  
Kiểm soát bù trừ:  
Người phụ trách / Người phê duyệt / Hạn / Ngày hết hạn:  
Trạng thái / Bằng chứng / Xác minh đóng:

## Điều kiện kích hoạt và đầu vào
Bàn giao onboarding đã được chấp nhận, phạm vi/phương pháp khảo sát đã duyệt, chủ sở hữu khách hàng và quyền truy cập đã xác nhận.

## Cổng kết thúc
Hoàn tất khi CI trong phạm vi, chủ sở hữu, quan hệ dịch vụ, phụ thuộc, độ tin cậy nguồn và khoảng trống được ghi nhận; chủ sở hữu khách hàng xác thực đường cơ sở; rủi ro chưa xử lý có người phụ trách và hạn.

## Chuyển cấp và ngoại lệ
Chuyển cấp tài sản không truy cập được/ngoài phạm vi, giới hạn phương pháp khảo sát, sai lệch kiểm kê trọng yếu, nền tảng không hỗ trợ, thiếu chủ sở hữu CI, phụ thuộc trọng yếu chưa rõ hoặc phát hiện an toàn thông tin tới Service Manager và chủ hệ thống khách hàng. Dừng khảo sát chủ động nếu ủy quyền/phương pháp an toàn chưa rõ; ghi nhận giới hạn và rủi ro thay vì vượt kiểm soát.


## Kiểm soát hồ sơ, sai lệch và cải tiến

### Kiểm soát hồ sơ
Hồ sơ phát sinh từ SOP này phải truy vết được tới khách hàng/dịch vụ, mã quy trình, mã công việc hoặc CI liên quan; ghi nhận ngày giờ và múi giờ, người thực hiện, người phê duyệt, trạng thái và tham chiếu bằng chứng. Lưu hồ sơ tại hệ thống/kho được MSTAR và khách hàng (nếu áp dụng) chỉ định; áp dụng phân quyền, bảo vệ tính toàn vẹn, sao lưu và lịch lưu giữ theo hợp đồng/chính sách được phê duyệt. Không tự đặt thời hạn lưu giữ khi chưa có căn cứ. Bản ghi chứa dữ liệu nhạy cảm phải được tối thiểu hóa và che thông tin không cần thiết.

### Sai lệch và hành động khắc phục
Khi không đáp ứng bước kiểm soát, tiêu chí chấp nhận, thẩm quyền hoặc SLA áp dụng, người phát hiện phải ghi nhận sai lệch, ngăn tác động lan rộng, thông báo Process Owner và chuyển cấp theo mức độ. Hồ sơ sai lệch tối thiểu gồm: mã tham chiếu; yêu cầu không đáp ứng; mô tả và thời điểm; tác động/rủi ro; biện pháp tức thời; nguyên nhân; hành động khắc phục/phòng ngừa; chủ sở hữu; hạn hoàn thành; người chấp thuận ngoại lệ; ngày hết hạn ngoại lệ; bằng chứng xác minh hiệu lực và ngày đóng. Không cho phép ngoại lệ vô thời hạn.

### Năng lực và truyền thông
Nhân sự chỉ được thực hiện nhiệm vụ trong phạm vi năng lực và quyền được giao. Process Owner/Service Manager phải xác định nhóm cần đào tạo, nội dung, hình thức, đánh giá hiểu biết và hồ sơ hoàn tất trước ngày hiệu lực hoặc trước khi giao nhiệm vụ. Thay đổi có ảnh hưởng vai trò, công cụ, thẩm quyền hoặc kiểm soát phải được truyền thông tới các bên liên quan.

### Rà soát và kiểm soát thay đổi
Process Owner rà soát SOP tối thiểu mỗi năm một lần và ngay khi có thay đổi hợp đồng, pháp lý, công nghệ, tổ chức, rủi ro, công cụ, phát hiện kiểm toán hoặc sự cố trọng yếu. Mọi sửa đổi phải có đánh giá tác động, người soạn, người rà soát, người phê duyệt, phiên bản mới, ngày hiệu lực và bằng chứng truyền thông/đào tạo. Bản cũ phải được đánh dấu bị thay thế và ngăn sử dụng nhầm.

## Điều kiện phát hành và áp dụng
SOP này chỉ được chuyển sang trạng thái **Có hiệu lực** sau khi hoàn tất tất cả điều kiện sau: (1) Process Owner được chỉ định bằng tên/chức danh; (2) nội dung nghiệp vụ, RACI và một vai trò A nội bộ cho từng hoạt động được xác nhận; (3) thẩm quyền khách hàng và thông số SLA/OLA được ánh xạ từ nguồn có hiệu lực; (4) biểu mẫu nhúng được đối soát với bản master; (5) các rà soát Security/Privacy/Legal/Finance được thực hiện khi thuộc phạm vi; (6) kho hồ sơ và thời hạn lưu giữ được xác định theo chính sách/hợp đồng; (7) nhân sự liên quan hoàn tất đào tạo; (8) người có thẩm quyền ký phê duyệt và ngày hiệu lực được ghi trong kiểm soát tài liệu. Trước thời điểm đó, SOP chỉ là bản dự thảo để rà soát, không dùng làm căn cứ triển khai Production.
