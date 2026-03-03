# TripAI - Nền tảng gợi ý du lịch thông minh

![TripAI](https://img.shields.io/badge/Version-1.0.0-blue)
![PHP](https://img.shields.io/badge/PHP-7.4+-green)
![License](https://img.shields.io/badge/License-MIT-yellow)

## 📖 Giới thiệu

**TripAI** là nền tảng gợi ý du lịch thông minh ứng dụng AI & Blockchain, nhằm hỗ trợ người dùng lập kế hoạch và trải nghiệm du lịch hiện đại theo hướng cá nhân hóa.

### ✨ Tính năng chính

- 🤖 **AI Gợi ý thông minh**: Hệ thống AI phân tích sở thích và đề xuất điểm đến phù hợp
- 🔒 **Blockchain bảo mật**: Thanh toán an toàn và minh bạch với công nghệ Blockchain
- 🌍 **Khám phá điểm đến**: Hơn 1000+ điểm đến trên khắp Việt Nam và thế giới
- 🎫 **Đặt tour du lịch**: Dễ dàng tìm kiếm và đặt tour phù hợp
- 🏨 **Đặt khách sạn**: Tìm và đặt khách sạn với giá tốt nhất
- ⭐ **Đánh giá cộng đồng**: Chia sẻ trải nghiệm và đọc review từ cộng đồng
- 🎯 **Cá nhân hóa**: Trải nghiệm được tùy chỉnh theo sở thích người dùng

## 🏗️ Công nghệ sử dụng

- **Backend**: PHP 7.4+
- **Architecture**: MVC Pattern
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Icons**: Font Awesome 6.4
- **Fonts**: Google Fonts (Poppins)

## 📋 Yêu cầu hệ thống

- PHP >= 7.4
- MySQL >= 5.7
- Apache/Nginx Web Server
- Composer (tùy chọn)

## 🚀 Cài đặt

### Bước 1: Clone hoặc tải về project

```bash
git clone https://github.com/yourusername/tripai.git
cd tripai
```

### Bước 2: Cấu hình Database

1. Tạo database mới trong MySQL:
```sql
CREATE DATABASE tripai_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import file SQL:
```bash
mysql -u username -p tripai_db < database/tripai_db.sql
```

### Bước 3: Cấu hình ứng dụng

#### 3.1. Cấu hình Database

Mở file `app/config/config.php` và cấu hình thông tin database:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'tripai_db');

define('URL_ROOT', '/TripAI');
define('SITE_URL', 'http://localhost/TripAI');
```

#### 3.2. Cấu hình Google Maps API (Tùy chọn)

1. **Tạo file `.env`** trong thư mục gốc:
```env
GOOGLE_MAPS_API_KEY=your_api_key_here
```

2. **Lấy API Key**:
   - Truy cập: https://console.cloud.google.com/google/maps-apis
   - Tạo project mới hoặc chọn project có sẵn
   - Bật các API: **Maps JavaScript API**, **Places API**, **Geocoding API**
   - Tạo API Key và thêm vào file `.env`

3. **Restart web server** sau khi thêm API key

**Lưu ý**: Nếu không có API key, website vẫn hoạt động bình thường nhưng tính năng Google Maps sẽ không khả dụng.

### Bước 4: Cấu hình Apache (nếu sử dụng)

Đảm bảo module `mod_rewrite` đã được bật:

```bash
sudo a2enmod rewrite
sudo service apache2 restart
```

### Bước 5: Cấu hình quyền thư mục

```bash
chmod -R 755 .
chmod -R 777 public/images
```

### Bước 6: Truy cập website

Mở trình duyệt và truy cập:
```
http://localhost/TripAI
```

## 📁 Cấu trúc thư mục

```
TripAI/
├── app/
│   ├── config/         # File cấu hình
│   ├── controllers/    # Controllers (MVC)
│   ├── models/         # Models (MVC)
│   └── views/          # Views (MVC)
│       └── layouts/    # Header, Footer
├── core/               # Core framework files
│   ├── App.php         # Routing engine
│   ├── Controller.php  # Base controller
│   └── Database.php    # Database handler
├── database/           # SQL files
├── public/             # Public assets
│   ├── css/           # Stylesheets
│   ├── js/            # JavaScript files
│   └── images/        # Images & uploads
├── .htaccess          # Apache rewrite rules
├── index.php          # Entry point
└── README.md          # Documentation
```

## 🎯 Sử dụng

### Tài khoản mặc định

**Admin:**
- Email: `admin@tripai.com`
- Password: `password`

**User:**
- Email: `user1@example.com`
- Password: `password`

### Các trang chính

- **Trang chủ**: `/`
- **Khám phá điểm đến**: `/explore`
- **Tour du lịch**: `/tour`
- **Khách sạn**: `/hotel`
- **Đánh giá cộng đồng**: `/review`

## 🔧 Phát triển

### Thêm Controller mới

Tạo file mới trong `app/controllers/`:

```php
<?php
class YourController extends Controller {
    public function index() {
        $data = ['title' => 'Your Page'];
        $this->view('your/index', $data);
    }
}
```

### Thêm Model mới

Tạo file mới trong `app/models/`:

```php
<?php
class YourModel {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function getData() {
        $this->db->query('SELECT * FROM your_table');
        return $this->db->resultSet();
    }
}
```

### Thêm View mới

Tạo file mới trong `app/views/`:

```php
<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<section class="section">
    <div class="container">
        <h1><?php echo $title; ?></h1>
        <!-- Your content here -->
    </div>
</section>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
```

## 🎨 Tùy chỉnh giao diện

Các biến CSS chính trong `public/css/style.css`:

```css
:root {
    --primary-color: #2563eb;
    --secondary-color: #f59e0b;
    --dark-color: #1e293b;
    --light-color: #f8fafc;
    --text-color: #334155;
}
```

## 📊 Database Schema

Các bảng chính:
- `users` - Người dùng
- `destinations` - Điểm đến
- `tours` - Tour du lịch
- `hotels` - Khách sạn
- `reviews` - Đánh giá
- `tour_bookings` - Đặt tour
- `hotel_bookings` - Đặt phòng
- `ai_recommendations` - Gợi ý AI
- `blockchain_transactions` - Giao dịch Blockchain

## 🔐 Bảo mật

- Sử dụng PDO với Prepared Statements để chống SQL Injection
- Password được mã hóa bằng `password_hash()`
- XSS protection với `htmlspecialchars()`
- CSRF protection (cần implement thêm)

## 🚀 Tối ưu hóa

- Sử dụng indexes cho các truy vấn thường xuyên
- Cache query results khi có thể
- Minify CSS/JS cho production
- Optimize images
- Enable GZIP compression

## 📝 Roadmap

- [ ] Tích hợp AI recommendation engine
- [ ] Tích hợp Blockchain payment
- [ ] Xây dựng Mobile App (React Native)
- [ ] Thêm tính năng chat realtime
- [ ] Multi-language support
- [ ] PWA support
- [ ] Social login (Google, Facebook)

## 🤝 Đóng góp

Mọi đóng góp đều được chào đón! Vui lòng:

1. Fork project
2. Tạo branch mới (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Tạo Pull Request

## 📄 License

Dự án này được phát hành dưới giấy phép MIT. Xem file `LICENSE` để biết thêm chi tiết.

## 👥 Tác giả

**TripAI Team**
- Website: [tripai.com](https://tripai.com)
- Email: info@tripai.com

## 🙏 Lời cảm ơn

- Font Awesome cho icons
- Google Fonts cho typography
- Cộng đồng PHP Việt Nam

## 📞 Liên hệ & Hỗ trợ

- **Email**: support@tripai.com
- **Phone**: 0123 456 789
- **Address**: Hà Nội, Việt Nam

---

⭐ Nếu bạn thấy project hữu ích, hãy cho chúng tôi một star trên GitHub!

**Made with ❤️ by TripAI Team**

