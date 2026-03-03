# Giải Thích Cơ Chế Hoạt Động: Blockchain & Chatbot AI

Tài liệu này giải thích chi tiết về cách thức hoạt động của hai công nghệ nòng cốt trong dự án TripAI: **Hệ thống Blockchain** và **Chatbot Trợ lý ảo**.

---

## I. Hệ Thống Blockchain (Blockchain & MetaMask)

Hệ thống Blockchain trong TripAI được sử dụng cho hai mục đích chính: **Xác thực danh tính (Login)** và **Minh bạch hóa đơn (Invoices)**.

### 1. Đăng Nhập Bằng Ví MetaMask (Web3 Login)
Thay vì sử dụng email/mật khẩu, người dùng có thể đăng nhập bằng ví điện tử crypto của họ.

**Quy trình hoạt động:**
1.  **Yêu cầu Nonce:** Client gửi địa chỉ ví (Wallet Address) lên Server.
2.  **Tạo Challenge (Nonce):** Server tạo một chuỗi ngẫu nhiên (Nonce) và lưu vào Session. Chuỗi này chỉ tồn tại trong 5 phút để chống tấn công phát lại (Replay Attack).
3.  **Ký Message (Signing):** Client sử dụng MetaMask (Private Key của người dùng) để ký vào một thông điệp chứa Nonce này.
4.  **Xác thực (Verification):** Client gửi `Address` + `Signature` + `Message` về Server. Server kiểm tra:
    *   Địa chỉ ví có đúng định dạng Ethereum không.
    *   Nonce trong Message có khớp với Nonce trong Session không.
    *   Chữ ký có hợp lệ (đúng là do địa chỉ ví kia ký) hay không.
5.  **Cấp quyền:** Nếu hợp lệ, Server đăng nhập user vào hệ thống (tự động tạo tài khoản mới nếu chưa tồn tại).

### 2. Hóa Đơn Điện Tử Blockchain (Blockchain Invoices)
Mục tiêu là tạo ra bằng chứng thanh toán không thể giả mạo và minh bạch.

**Quy trình hoạt động:**
1.  **Thanh toán thành công:** Ngay khi người dùng thanh toán xong (qua VNPay hoặc phương thức khác).
2.  **Đóng gói dữ liệu:** Hệ thống gom các thông tin quan trọng (`Booking ID`, `User ID`, `Số tiền`, `Thời gian`) thành một gói dữ liệu JSON.
3.  **Mã hóa (Hashing):** Dữ liệu này được băm bằng thuật toán **SHA-256** để tạo ra một "Dấu vân tay số" (Digital Fingerprint) duy nhất.
4.  **Lưu trữ (Ledger):**
    *   **Mainnet Mode:** Nếu tích hợp đầy đủ, Hash này sẽ được gửi lên mạng lưới Ethereum (hoặc Testnet Sepolia) để lưu trữ vĩnh viễn.
    *   **Private Mode (Hiện tại):** Hệ thống lưu Transaction Hash này vào bảng `blockchain_transactions` đóng vai trò như một Sổ cái (Ledger) nội bộ nhưng tuân thủ nguyên tắc mật mã học.
5.  **Xác thực (Verification):** Người dùng nhận được `Transaction Hash`. Họ có thể dùng mã này để tra cứu lại hóa đơn gốc. Nếu bất kỳ thông tin nào trong hóa đơn bị sửa đổi (vd: Admin sửa số tiền từ 1 triệu thành 2 triệu), mã Hash sẽ thay đổi và không khớp với mã Hash đã lưu -> Phát hiện gian lận ngay lập tức.

---

## II. Chatbot Trợ Lý Ảo (AI Logic)

Chatbot của TripAI không chỉ là những câu trả lời tĩnh mà là một hệ thống **Xử lý ngôn ngữ tự nhiên (NLP)** đơn giản kết hợp với **Truy vấn dữ liệu thời gian thực**.

### 1. Nhận Diện Ý Định (Intent Detection)
Bot phân tích câu chat của người dùng để hiểu "người dùng muốn gì":
*   **Greeting:** Nhận diện các từ chào hỏi (xin chào, hi, hello) -> Trả lời thân thiện.
*   **Featured Search:** Nhận diện từ khóa "nổi bật", "hot" -> Tìm các tour có rating cao.
*   **Region Search:** Nhận diện "miền bắc/trung/nam" -> Điều hướng sang trang danh mục tương ứng.
*   **Specific Search:** Phân biệt người dùng đang tìm **Khách sạn** (hotel, place) hay **Tour** (đi chơi, du lịch).

### 2. Trích Xuất Thực Thể (Entity Extraction)
Bot "quét" câu văn để tìm các địa danh cụ thể.
*   *Ví dụ:* "Tìm khách sạn ở **Đà Lạt** cho tôi"
*   Bot nhận biết:
    *   Intent: `Hotel Search` (vì có từ "khách sạn")
    *   Location: `Đà Lạt` (so khớp với danh sách địa danh trong cơ sở dữ liệu)

### 3. Truy Vấn Thông Minh (Smart Querying)
Thay vì trả lời chung chung, Bot kết nối trực tiếp với Database (SQL):
1.  **Xây dựng câu SQL:** Dựa trên Intent và Location, Bot tự động tạo câu lệnh SQL (ví dụ: `SELECT * FROM hotels WHERE city LIKE '%Da Lat%'`).
2.  **Lấy dữ liệu thực:** Lấy danh sách Tour/Hotel thật đang có trong hệ thống, bao gồm giá, hình ảnh, đánh giá hiện tại.
3.  **Phản hồi:** Trả về kết quả dưới dạng thẻ (Card) đẹp mắt hoặc danh sách JSON để giao diện hiển thị cho người dùng.

### 4. Khả Năng Mở Rộng
Hệ thống được thiết kế để dễ dàng mở rộng:
*   Thêm từ khóa mới vào từ điển nhận diện.
*   Tích hợp thêm OpenAI/Gemini API trong tương lai để trả lời các câu hỏi phức tạp hơn (như tư vấn lịch trình chi tiết).
