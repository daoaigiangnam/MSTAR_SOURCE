# 5. Kiến trúc Agent đa nền tảng

## 5.1. Mục đích
Agent M-Tech Care thu thập thông tin kiểm kê và một số trạng thái bảo mật được phép trên Windows, macOS và Linux. Agent không phải công cụ mở cửa hậu để quản trị từ xa không giới hạn.

Chức năng ban đầu:
- Đăng ký an toàn và định danh riêng từng thiết bị.
- Kiểm kê phần cứng, hệ điều hành, mạng và phần mềm.
- Gửi heartbeat và tình trạng Agent.
- Thu thập một số trạng thái bảo mật khi hệ điều hành cho phép.
- Lịch thu thập có thể cấu hình và phát hiện thay đổi.
- Cập nhật có chữ ký và khả năng thu hồi.
- Tác vụ từ xa dạng định kiểu, nằm trong danh sách cho phép nếu được phê duyệt riêng.

## 5.2. Công nghệ và đóng gói
Đề xuất dùng Go cho lõi dùng chung, kết hợp thành phần riêng theo hệ điều hành:
- Windows: Windows Service và bộ cài có chữ ký.
- macOS: LaunchDaemon/gói cài, tài liệu quyền riêng tư và hỗ trợ triển khai qua MDM.
- Linux: dịch vụ systemd và gói cài phù hợp từng bản phân phối.

Cần đánh giá thư viện, API hệ điều hành, kiến trúc CPU và giấy phép trước khi sử dụng.

## 5.3. Cấu trúc mã nguồn đề xuất

~~~text
mtech-agent/
  cmd/agent/
  internal/
    enrollment/ identity/ collector/
    inventory/ scheduler/ policy/
    transport/ updater/ jobrunner/ logging/
  platform/
    windows/ darwin/ linux/
  packaging/
    windows/ macos/ linux/
  docs/ tests/
~~~

## 5.4. Nhóm thông tin kiểm kê

| Nhóm | Thuộc tính |
|---|---|
| Thiết bị | UUID, hostname, serial nếu có, hãng, model |
| Phần cứng | CPU, số lõi, RAM, bo mạch |
| Lưu trữ | Model/loại ổ nếu nhận diện được, dung lượng, dung lượng trống |
| Hệ điều hành | Tên, phiên bản, bản dựng, kiến trúc |
| Mạng | Card mạng, MAC, IP, gateway, DNS nếu được phép |
| Phần mềm | Tên sản phẩm, phiên bản, nhà phát hành |
| Trạng thái bảo mật | Firewall, mã hóa ổ đĩa, Antivirus/EDR nếu truy cập được |
| Hoạt động Agent | Phiên bản, lần quét gần nhất, lỗi thu thập, heartbeat |
| Người dùng | Tài khoản đang đăng nhập chỉ khi thực sự cần và được chấp thuận |

Không thu thập mật khẩu, thao tác bàn phím, lịch sử trình duyệt, nội dung tệp cá nhân hoặc dữ liệu không liên quan.

## 5.5. Quy trình đăng ký Agent
1. Quản trị viên tạo chính sách đăng ký theo khách hàng/địa điểm/nhóm thiết bị.
2. Bộ cài nhận mã đăng ký dùng một lần, thời hạn ngắn.
3. Agent chứng minh quyền đăng ký qua TLS.
4. Máy chủ xác thực phạm vi và cấp thông tin xác thực riêng cho thiết bị.
5. Agent lưu thông tin xác thực bằng cơ chế bảo vệ của hệ điều hành nếu có.
6. Máy chủ có thể xoay vòng hoặc thu hồi thông tin xác thực.
7. Đăng ký lại/thay thế thiết bị cần được cấp quyền rõ ràng.

Không nhúng bí mật dùng lâu dài vào bộ cài tải công khai. Không tin cậy mã khách hàng do Agent tự khai nếu chưa xác thực thông tin đăng ký.

## 5.6. Giao tiếp và tiếp nhận dữ liệu
- Mặc định chỉ kết nối đi qua HTTPS/TLS.
- Payload có phiên bản, giới hạn kích thước.
- Xác thực yêu cầu, kiểm tra thời gian/nonce và chống phát lại.
- Máy chủ kiểm tra thông tin xác thực, cấu trúc dữ liệu, kích thước, phạm vi và tần suất.
- Đưa vào hàng đợi trước khi xử lý kiểm kê nặng.
- Có hàng đợi cục bộ giới hạn khi mất mạng.
- Không cấp thông tin kết nối CSDL cho Agent.

## 5.7. Chu kỳ thu thập mặc định đề xuất

| Tác vụ | Chu kỳ mặc định |
|---|---:|
| Heartbeat | 5 phút |
| Kiểm kê phần cứng | 24 giờ |
| Kiểm kê phần mềm | 24 giờ |
| Trạng thái bảo mật | 1 giờ |
| Chỉ số sức khỏe nhẹ | 5 phút |
| Kiểm tra chính sách | 15 phút |
| Kiểm tra cập nhật | 6 giờ |

Có thể cấu hình theo từng khách hàng. Cần dùng thời gian chờ tăng dần và độ lệch ngẫu nhiên để tránh nhiều thiết bị gửi cùng lúc. Không quét toàn bộ mỗi lần heartbeat.

## 5.8. An toàn khi thực thi tác vụ
Giai đoạn đầu ưu tiên thu thập chỉ đọc. Nếu bổ sung tác vụ thay đổi hệ thống:
- Chỉ cho phép loại tác vụ và tham số đã định nghĩa.
- Bật tính năng theo Tenant và kiểm tra quyền.
- Yêu cầu người có thẩm quyền phê duyệt thao tác gây gián đoạn/đặc quyền.
- Lệnh phải có chữ ký, thời hạn và nonce.
- Giới hạn thời gian, tài nguyên và kích thước kết quả.
- Lưu đầy đủ người yêu cầu, người duyệt, thiết bị, tham số và kết quả.
- Có thể hủy và thu hồi khẩn cấp.
- Không xây API thực thi shell tùy ý.

Hỗ trợ từ xa nên được đánh giá như một sản phẩm/giao thức riêng và cần sự đồng ý rõ ràng của người dùng.

## 5.9. An toàn cập nhật
Ký số gói phát hành và xác minh trước khi cài. Triển khai theo các vòng: nội bộ, thử nghiệm, diện rộng. Công bố checksum, chữ ký và ghi chú phát hành. Có phương án quay lui an toàn và ngăn hạ cấp về phiên bản có lỗ hổng.

## 5.10. Độ tin cậy và kiểm thử
Theo dõi tỷ lệ đăng ký, độ mới heartbeat, độ trễ xử lý kiểm kê, phân bố phiên bản, kết quả cập nhật và lỗi thu thập. Kiểm thử các phiên bản/kiến trúc hệ điều hành được hỗ trợ, chế độ ngủ/thức, proxy, mất mạng, giới hạn quyền và nâng cấp/quay lui. Nhật ký chẩn đoán phải che thông tin bí mật.
