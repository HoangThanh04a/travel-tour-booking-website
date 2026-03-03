# Hướng dẫn cài đặt TripAI

## Yêu cầu hệ thống

- PHP >= 7.4
- MySQL >= 5.7
- Apache hoặc Nginx
- mod_rewrite enabled (cho Apache)

## Các bước cài đặt chi tiết

### 1. Chuẩn bị môi trường

#### Trên Windows (XAMPP)

1. Tải và cài đặt XAMPP từ https://www.apachefriends.org/
2. Khởi động Apache và MySQL từ XAMPP Control Panel
3. Copy thư mục TripAI vào `C:\xampp\htdocs\`

#### Trên Linux (Ubuntu/Debian)

```bash
# Cài đặt Apache, PHP, MySQL
sudo apt update
sudo apt install apache2 php mysql-server php-mysql

# Enable mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2

# Clone project
cd /var/www/html
git clone https://github.com/yourusername/tripai.git
```

#### Trên macOS (MAMP)

1. Tải và cài đặt MAMP từ https://www.mamp.info/
2. Khởi động servers
3. Copy thư mục TripAI vào `/Applications/MAMP/htdocs/`

### 2. Tạo Database

#### Cách 1: Sử dụng phpMyAdmin

1. Truy cập http://localhost/phpmyadmin
2. Tạo database mới tên `tripai_db`
3. Import file `database/tripai_db.sql`

#### Cách 2: Sử dụng Command Line

```bash
# Đăng nhập MySQL
mysql -u root -p

# Tạo database
CREATE DATABASE tripai_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Thoát MySQL
exit;

# Import SQL file
mysql -u root -p tripai_db < database/tripai_db.sql
```

### 3. Cấu hình ứng dụng

#### 3.1. Cấu hình Database

Mở file `app/config/config.php` và chỉnh sửa:

```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');              // Username MySQL của bạn
define('DB_PASS', 'your_password');     // Password MySQL của bạn
define('DB_NAME', 'tripai_db');

// URL Configuration
define('URL_ROOT', '/TripAI');                        // Đường dẫn folder
define('SITE_URL', 'http://localhost/TripAI');        // URL đầy đủ
```

**Lưu ý**: 
- Nếu đặt project ở thư mục gốc, dùng `URL_ROOT = ''`
- Với domain riêng, dùng `SITE_URL = 'http://yourdomain.com'`

#### 3.2. Cấu hình Google Maps API (Tùy chọn nhưng khuyến nghị)

**Bước 1**: Tạo file `.env` trong thư mục gốc của project:
```bash
# Copy file mẫu
cp .env.example .env
```

**Bước 2**: Lấy Google Maps API Key:
1. Truy cập https://console.cloud.google.com/
2. Tạo project mới hoặc chọn project có sẵn
3. Vào **APIs & Services** > **Library**
4. Bật các API sau:
   - **Maps JavaScript API** (bắt buộc)
   - **Places API** (bắt buộc)
   - **Geocoding API** (bắt buộc)
   - **Directions API** (tùy chọn, cho tính năng chỉ đường)
5. Vào **APIs & Services** > **Credentials**
6. Tạo **API Key** mới
7. (Khuyến nghị) Giới hạn API key:
   - Application restrictions: HTTP referrers
   - Thêm: `localhost/*` và domain của bạn
   - API restrictions: Chỉ chọn các API đã bật ở trên

**Bước 3**: Thêm API key vào file `.env`:
```env
GOOGLE_MAPS_API_KEY=your_api_key_here
```

**Lưu ý**: 
- Google Maps sẽ hoạt động ngay sau khi thêm API key
- Nếu không có API key, tính năng Google Maps sẽ không hoạt động nhưng website vẫn chạy bình thường
- API key miễn phí có giới hạn 200$ credit/tháng (đủ cho hầu hết các trường hợp sử dụng)

### 4. Cấu hình Apache (nếu cần)

#### Bật mod_rewrite (Windows - XAMPP)

1. Mở file `C:\xampp\apache\conf\httpd.conf`
2. Tìm dòng `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Xóa dấu `#` ở đầu dòng
4. Restart Apache

#### Cấu hình Virtual Host (Tùy chọn)

Thêm vào file `httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    ServerName tripai.local
    DocumentRoot "C:/xampp/htdocs/TripAI"
    
    <Directory "C:/xampp/htdocs/TripAI">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Thêm vào file `C:\Windows\System32\drivers\etc\hosts`:
```
127.0.0.1    tripai.local
```

### 5. Cấu hình quyền (Linux/macOS)

```bash
# Đặt quyền cho thư mục project
sudo chmod -R 755 /var/www/html/TripAI

# Đặt quyền ghi cho thư mục upload
sudo chmod -R 777 /var/www/html/TripAI/public/images

# Đặt owner (thay www-data bằng user phù hợp)
sudo chown -R www-data:www-data /var/www/html/TripAI
```

### 6. Kiểm tra cài đặt

Truy cập các URL sau để kiểm tra:

- Trang chủ: http://localhost/TripAI
- Khám phá: http://localhost/TripAI/explore
- Tour: http://localhost/TripAI/tour
- Khách sạn: http://localhost/TripAI/hotel

### 7. Đăng nhập

**Tài khoản Admin:**
- Email: admin@tripai.com
- Password: password

**Tài khoản User:**
- Email: user1@example.com
- Password: password

## Xử lý lỗi thường gặp

### Lỗi: 404 Not Found

**Nguyên nhân**: mod_rewrite chưa được bật hoặc .htaccess không hoạt động

**Giải pháp**:
1. Kiểm tra mod_rewrite đã được enable
2. Kiểm tra AllowOverride được set là All
3. Restart web server

### Lỗi: Database connection failed

**Nguyên nhân**: Thông tin database không chính xác

**Giải pháp**:
1. Kiểm tra MySQL đã chạy chưa
2. Kiểm tra username, password trong config.php
3. Kiểm tra database đã được tạo và import đúng

### Lỗi: CSS/JS không load

**Nguyên nhân**: Đường dẫn URL không đúng

**Giải pháp**:
1. Kiểm tra URL_ROOT và SITE_URL trong config.php
2. Kiểm tra đường dẫn trong header.php

### Lỗi: Permission denied khi upload

**Nguyên nhân**: Thư mục không có quyền ghi

**Giải pháp**:
```bash
chmod -R 777 public/images
```

## Tối ưu hóa Production

Khi deploy lên production:

1. **Tắt error display**:
```php
error_reporting(0);
ini_set('display_errors', 0);
```

2. **Enable cache**
3. **Minify CSS/JS**
4. **Optimize images**
5. **Enable HTTPS**
6. **Backup database thường xuyên**

## Hỗ trợ

Nếu gặp vấn đề, liên hệ:
- Email: support@tripai.com
- GitHub Issues: https://github.com/yourusername/tripai/issues

---

**Chúc bạn cài đặt thành công! 🎉**

