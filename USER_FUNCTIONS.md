# Các Chức Năng Của User (Người Dùng)

Dưới đây là danh sách chi tiết các chức năng dành cho người dùng (User) trong hệ thống TripAI:

## 1. Quản Lý Tài Khoản & Xác Thực
- **Đăng ký / Đăng nhập**: 
  - Đăng nhập bằng Email và Mật khẩu truyền thống.
  - **Đăng nhập bằng Google** (Social Login).
  - **Đăng nhập bằng MetaMask**: Hỗ trợ đăng nhập bằng ví điện tử Web3.
- **Quản lý Profile**:
  - Xem và chỉnh sửa thông tin cá nhân (Họ tên, Số điện thoại, Địa chỉ).
  - Xem thống kê tài khoản (Ngày tham gia, lần cập nhật cuối).
- **Đổi mật khẩu**: Thay đổi mật khẩu đăng nhập.
- **Nâng cấp tài khoản**: Gửi yêu cầu xin nâng cấp lên tài khoản **Guide** (Hướng dẫn viên) hoặc **Hotel Owner** (Chủ khách sạn).

## 2. Tìm Kiếm & Khám Phá (AI Chatbot)
- **Tìm kiếm Tour/Khách sạn qua Chatbot**:
  - Hỗ trợ tìm kiếm bằng ngôn ngữ tự nhiên (ví dụ: "tìm tour Đà Lạt", "khách sạn tại Hà Nội").
  - Chatbot tự động nhận diện nhu cầu (Tour hay Khách sạn) và địa điểm.
- **Gợi ý Tour**:
  - Tour nổi bật (Featured).
  - Tour theo miền (Bắc, Trung, Nam).
  - Tour riêng (Private) hoặc Tour ghép đoàn.

## 3. Đặt Dịch Vụ (Booking)
- **Đặt Tour**: Quy trình chọn tour, số lượng người (người lớn, trẻ em) và đặt chỗ.
- **Đặt Khách sạn**: Tìm kiếm và đặt phòng khách sạn.
- **Áp dụng Mã giảm giá**: Sử dụng các mã Promo Code khi thanh toán.

## 4. Quản Lý Đơn Đặt (My Bookings)
- **Xem lịch sử đặt dịch vụ**: Danh sách các tour và khách sạn đã đặt.
- **Lọc trạng thái**: Xem theo trạng thái (Chờ thanh toán, Đã thanh toán, Đã hủy, v.v.).
- **Hủy đặt**: 
  - Hủy trực tiếp nếu chưa thanh toán.
  - Gửi yêu cầu hủy nếu đã thanh toán.

## 5. Thanh Toán & Blockchain
- **Thanh toán trực tuyến**: Tích hợp cổng thanh toán **VNPay**.
- **Hóa đơn Blockchain**:
  - Hệ thống tự động tạo hóa đơn điện tử và lưu trữ trên Blockchain sau khi thanh toán thành công.
  - **Xem danh sách hóa đơn**: Người dùng có thể xem lại tất cả các hóa đơn Blockchain của mình.
  - **Xác thực hóa đơn (Verify)**: Kiểm tra tính toàn vẹn và xác thực của hóa đơn bằng Transaction Hash.

## 6. Đánh Giá & Tương Tác
- **Viết đánh giá**: Gửi đánh giá và nhận xét về các tour hoặc khách sạn đã trải nghiệm.
