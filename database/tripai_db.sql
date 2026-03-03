-- =============================================
-- Database: tripai_db
-- TripAI - Nền tảng gợi ý du lịch thông minh
-- =============================================

CREATE DATABASE IF NOT EXISTS tripai_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tripai_db;

-- =============================================
-- Bảng Users (Người dùng)
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NULL,
    phone VARCHAR(20),
    address TEXT,
    avatar VARCHAR(255),
    google_id VARCHAR(255) NULL UNIQUE,
    provider VARCHAR(50) DEFAULT 'local' COMMENT 'local, google, facebook, metamask',
    provider_id VARCHAR(255) NULL COMMENT 'ID từ provider (Google, Facebook, etc.)',
    wallet_address VARCHAR(42) NULL UNIQUE COMMENT 'Địa chỉ ví blockchain (MetaMask, Ethereum)',
    role ENUM('user', 'admin', 'guide', 'hotel_owner') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index cho provider_id
CREATE INDEX IF NOT EXISTS idx_provider_id ON users(provider, provider_id);

-- Index cho wallet_address
CREATE INDEX IF NOT EXISTS idx_wallet_address ON users(wallet_address);

-- =============================================
-- Bảng Destinations (Điểm đến)
-- =============================================
CREATE TABLE IF NOT EXISTS destinations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    description TEXT,
    content LONGTEXT,
    location VARCHAR(200),
    region ENUM('north', 'central', 'south') DEFAULT 'north',
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    image VARCHAR(255),
    gallery TEXT,
    rating DECIMAL(2, 1) DEFAULT 5.0,
    views INT DEFAULT 0,
    featured BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Tours (Tour du lịch)
-- =============================================
CREATE TABLE IF NOT EXISTS tours (
    id INT PRIMARY KEY AUTO_INCREMENT,
    destination_id INT,
    guide_id INT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    description TEXT,
    content LONGTEXT,
    duration VARCHAR(50),
    price DECIMAL(12, 2) NOT NULL,
    discount_price DECIMAL(12, 2),
    image VARCHAR(255),
    gallery TEXT,
    itinerary TEXT,
    includes TEXT,
    excludes TEXT,
    rating DECIMAL(2, 1) DEFAULT 5.0,
    bookings INT DEFAULT 0,
    max_people INT DEFAULT 20,
    departure_location VARCHAR(200),
    departure_type ENUM('fixed', 'flexible') DEFAULT 'flexible',
    fixed_departure_dates TEXT NULL COMMENT 'JSON array của các ngày khởi hành cố định (cho fixed tours), ví dụ: ["2025-11-15","2025-11-22","2025-11-29"]',
    flexible_start_date DATE NULL COMMENT 'Ngày bắt đầu phục vụ (cho flexible tours)',
    flexible_end_date DATE NULL COMMENT 'Ngày kết thúc phục vụ (cho flexible tours)',
    flexible_excluded_dates TEXT NULL COMMENT 'JSON array của các ngày không phục vụ (ngày lễ, ngày nghỉ), ví dụ: ["2025-12-25","2026-01-01"]',
    featured BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',
    approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL,
    FOREIGN KEY (guide_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Hotels (Khách sạn)
-- =============================================
CREATE TABLE IF NOT EXISTS hotels (
    id INT PRIMARY KEY AUTO_INCREMENT,
    owner_id INT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    description TEXT,
    content LONGTEXT,
    address VARCHAR(255),
    city VARCHAR(100),
    region ENUM('north', 'central', 'south'),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    stars INT DEFAULT 3,
    price DECIMAL(12, 2) NOT NULL,
    discount_price DECIMAL(12, 2),
    image VARCHAR(255),
    gallery TEXT,
    amenities TEXT,
    rating DECIMAL(2, 1) DEFAULT 5.0,
    total_rooms INT DEFAULT 10,
    featured BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Hotel Rooms (Loại phòng khách sạn)
-- =============================================
CREATE TABLE IF NOT EXISTS hotel_rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hotel_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    size VARCHAR(50),
    bed_type VARCHAR(100),
    max_guests INT DEFAULT 2,
    price DECIMAL(12, 2) NOT NULL,
    discount_price DECIMAL(12, 2),
    image VARCHAR(255),
    amenities TEXT,
    features TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Reviews (Đánh giá)
-- =============================================
CREATE TABLE IF NOT EXISTS reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    destination_id INT,
    parent_id INT DEFAULT NULL,
    rating INT DEFAULT NULL CHECK (rating IS NULL OR (rating >= 1 AND rating <= 5)),
    title VARCHAR(200),
    content TEXT,
    images TEXT DEFAULT NULL,
    likes INT DEFAULT 0,
    comments_count INT DEFAULT 0,
    featured BOOLEAN DEFAULT FALSE,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL,
    FOREIGN KEY (parent_id) REFERENCES reviews(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Review Likes (Thích đánh giá)
-- =============================================
CREATE TABLE IF NOT EXISTS review_likes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    review_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_like (review_id, user_id),
    FOREIGN KEY (review_id) REFERENCES reviews(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Tour Bookings (Đặt tour)
-- =============================================
CREATE TABLE IF NOT EXISTS tour_bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tour_id INT NOT NULL,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    adults INT DEFAULT 1,
    children INT DEFAULT 0,
    tour_date DATE NOT NULL,
    total_price DECIMAL(12, 2),
    message TEXT,
    payment_status ENUM('pending', 'paid', 'cancelled') DEFAULT 'pending',
    booking_status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    guide_approval_status ENUM('pending', 'approved', 'rejected') NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Hotel Bookings (Đặt khách sạn)
-- =============================================
CREATE TABLE IF NOT EXISTS hotel_bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hotel_id INT NOT NULL,
    room_id INT NULL,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    checkin_date DATE NOT NULL,
    checkout_date DATE NOT NULL,
    rooms INT DEFAULT 1,
    guests INT DEFAULT 2,
    total_price DECIMAL(12, 2),
    message TEXT,
    payment_status ENUM('pending', 'paid', 'cancelled') DEFAULT 'pending',
    owner_approval_status ENUM('pending', 'approved', 'rejected') NULL DEFAULT NULL,
    booking_status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES hotel_rooms(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng AI Recommendations (Gợi ý AI)
-- =============================================
CREATE TABLE IF NOT EXISTS ai_recommendations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    destination_id INT,
    score DECIMAL(5, 2),
    reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Blockchain Transactions (Giao dịch Blockchain)
-- =============================================
CREATE TABLE IF NOT EXISTS blockchain_transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    booking_type ENUM('tour', 'hotel'),
    booking_id INT NOT NULL,
    transaction_hash VARCHAR(255) UNIQUE,
    amount DECIMAL(12, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    confirmed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Promo Codes (Mã giảm giá)
-- =============================================
CREATE TABLE IF NOT EXISTS promo_codes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL COMMENT 'Mã giảm giá (ví dụ: SUMMER2024)',
    name VARCHAR(200) NOT NULL COMMENT 'Tên chương trình khuyến mãi',
    description TEXT COMMENT 'Mô tả chi tiết',
    discount_type ENUM('percentage', 'fixed') NOT NULL DEFAULT 'percentage' COMMENT 'Loại giảm giá: percentage (%), fixed (số tiền cố định)',
    discount_value DECIMAL(10, 2) NOT NULL COMMENT 'Giá trị giảm giá (nếu percentage thì là %, nếu fixed thì là số tiền VND)',
    min_order_amount DECIMAL(12, 2) DEFAULT 0 COMMENT 'Đơn hàng tối thiểu để áp dụng mã',
    max_discount_amount DECIMAL(12, 2) DEFAULT NULL COMMENT 'Giảm giá tối đa (chỉ áp dụng với percentage)',
    applicable_type ENUM('tour', 'hotel', 'both') DEFAULT 'both' COMMENT 'Áp dụng cho: tour, hotel, hoặc cả hai',
    usage_limit INT DEFAULT NULL COMMENT 'Số lần sử dụng tối đa (NULL = không giới hạn)',
    used_count INT DEFAULT 0 COMMENT 'Số lần đã sử dụng',
    user_limit INT DEFAULT NULL COMMENT 'Số lần mỗi user có thể sử dụng (NULL = không giới hạn)',
    start_date DATETIME NOT NULL COMMENT 'Ngày bắt đầu hiệu lực',
    end_date DATETIME NOT NULL COMMENT 'Ngày kết thúc hiệu lực',
    status ENUM('active', 'inactive', 'expired') DEFAULT 'active' COMMENT 'Trạng thái mã',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_code (code),
    INDEX idx_status (status),
    INDEX idx_dates (start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Promo Code Usage (Lịch sử sử dụng mã giảm giá)
-- =============================================
CREATE TABLE IF NOT EXISTS promo_code_usage (
    id INT PRIMARY KEY AUTO_INCREMENT,
    promo_code_id INT NOT NULL,
    user_id INT NOT NULL,
    booking_id INT NOT NULL COMMENT 'ID của booking (tour hoặc hotel)',
    booking_type ENUM('tour', 'hotel') NOT NULL COMMENT 'Loại booking',
    discount_amount DECIMAL(12, 2) NOT NULL COMMENT 'Số tiền đã giảm',
    original_amount DECIMAL(12, 2) NOT NULL COMMENT 'Tổng tiền trước khi giảm',
    final_amount DECIMAL(12, 2) NOT NULL COMMENT 'Tổng tiền sau khi giảm',
    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (promo_code_id) REFERENCES promo_codes(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_promo_code (promo_code_id),
    INDEX idx_user (user_id),
    INDEX idx_booking (booking_id, booking_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Role Upgrade Requests (Yêu cầu nâng cấp role)
-- =============================================
CREATE TABLE IF NOT EXISTS role_upgrade_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    requested_role ENUM('guide','hotel_owner') NOT NULL,
    previous_role VARCHAR(50) NOT NULL DEFAULT 'user',
    reason TEXT,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    admin_id INT NULL COMMENT 'Admin duyệt yêu cầu',
    admin_note TEXT NULL COMMENT 'Ghi chú của admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_requested_role (requested_role),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng Chat Messages (Tin nhắn chat)
-- =============================================
CREATE TABLE IF NOT EXISTS chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    is_read TINYINT(1) DEFAULT 0,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_sender (sender_id),
    INDEX idx_receiver (receiver_id),
    INDEX idx_sent_at (sent_at),
    INDEX idx_is_read (is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Tạo indexes để tối ưu performance
-- =============================================
CREATE INDEX idx_destinations_region ON destinations(region);
CREATE INDEX idx_destinations_featured ON destinations(featured);
CREATE INDEX idx_tours_destination ON tours(destination_id);
CREATE INDEX idx_tours_featured ON tours(featured);
CREATE INDEX idx_tours_guide_id ON tours(guide_id);
CREATE INDEX idx_tours_approval_status ON tours(approval_status);
CREATE INDEX idx_hotels_city ON hotels(city);
CREATE INDEX idx_hotels_featured ON hotels(featured);
CREATE INDEX idx_reviews_user ON reviews(user_id);
CREATE INDEX idx_reviews_destination ON reviews(destination_id);
CREATE INDEX idx_reviews_status ON reviews(status);
CREATE INDEX idx_reviews_parent_id ON reviews(parent_id);
CREATE INDEX idx_reviews_created_at ON reviews(created_at);
CREATE INDEX idx_tour_bookings_guide_approval_status ON tour_bookings(guide_approval_status);

-- =============================================
-- Cập nhật bảng tour_bookings để hỗ trợ mã giảm giá
-- =============================================
-- Kiểm tra và thêm cột promo_code_id (nếu chưa có)
SET @col_exists = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'tour_bookings' 
    AND COLUMN_NAME = 'promo_code_id');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE tour_bookings ADD COLUMN promo_code_id INT NULL AFTER total_price',
    'SELECT "Column promo_code_id already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Kiểm tra và thêm cột original_price (nếu chưa có)
SET @col_exists = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'tour_bookings' 
    AND COLUMN_NAME = 'original_price');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE tour_bookings ADD COLUMN original_price DECIMAL(12, 2) NULL AFTER promo_code_id',
    'SELECT "Column original_price already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Kiểm tra và thêm cột discount_amount (nếu chưa có)
SET @col_exists = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'tour_bookings' 
    AND COLUMN_NAME = 'discount_amount');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE tour_bookings ADD COLUMN discount_amount DECIMAL(12, 2) DEFAULT 0 AFTER original_price',
    'SELECT "Column discount_amount already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Thêm foreign key cho promo_code_id (nếu chưa có)
SET @fk_exists = (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS 
    WHERE CONSTRAINT_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'tour_bookings' 
    AND CONSTRAINT_NAME = 'tour_bookings_ibfk_3');
SET @sql = IF(@fk_exists = 0, 
    'ALTER TABLE tour_bookings ADD CONSTRAINT tour_bookings_ibfk_3 FOREIGN KEY (promo_code_id) REFERENCES promo_codes(id) ON DELETE SET NULL',
    'SELECT "Foreign key already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =============================================
-- Cập nhật bảng hotel_bookings để hỗ trợ mã giảm giá
-- =============================================
-- Kiểm tra và thêm cột promo_code_id (nếu chưa có)
SET @col_exists = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'hotel_bookings' 
    AND COLUMN_NAME = 'promo_code_id');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE hotel_bookings ADD COLUMN promo_code_id INT NULL AFTER total_price',
    'SELECT "Column promo_code_id already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Kiểm tra và thêm cột original_price (nếu chưa có)
SET @col_exists = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'hotel_bookings' 
    AND COLUMN_NAME = 'original_price');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE hotel_bookings ADD COLUMN original_price DECIMAL(12, 2) NULL AFTER promo_code_id',
    'SELECT "Column original_price already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Kiểm tra và thêm cột discount_amount (nếu chưa có)
SET @col_exists = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'hotel_bookings' 
    AND COLUMN_NAME = 'discount_amount');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE hotel_bookings ADD COLUMN discount_amount DECIMAL(12, 2) DEFAULT 0 AFTER original_price',
    'SELECT "Column discount_amount already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Thêm foreign key cho promo_code_id (nếu chưa có)
SET @fk_exists = (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS 
    WHERE CONSTRAINT_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'hotel_bookings' 
    AND CONSTRAINT_NAME = 'hotel_bookings_ibfk_4');
SET @sql = IF(@fk_exists = 0, 
    'ALTER TABLE hotel_bookings ADD CONSTRAINT hotel_bookings_ibfk_4 FOREIGN KEY (promo_code_id) REFERENCES promo_codes(id) ON DELETE SET NULL',
    'SELECT "Foreign key already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =============================================
-- INSERT DỮ LIỆU MẪU
-- =============================================

-- Users mẫu
-- LƯU Ý: Mật khẩu mặc định cho tất cả users (trừ admin) là: password
-- Admin có mật khẩu riêng: Admin123@
INSERT INTO users (name, email, password, phone, address, role, status) VALUES
('Admin', 'admin@tripai.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234567', 'Hà Nội, Việt Nam', 'admin', 'active'),
('Nguyễn Văn A', 'user1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234568', 'TP.HCM, Việt Nam', 'user', 'active'),
('Trần Thị B', 'user2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234569', 'Đà Nẵng, Việt Nam', 'user', 'active'),
('Lê Văn C', 'user3@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234570', 'Hải Phòng, Việt Nam', 'user', 'active'),
('Phạm Thị D', 'user4@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234571', 'Cần Thơ, Việt Nam', 'user', 'active'),
('Hoàng Văn E', 'user5@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234572', 'Nha Trang, Việt Nam', 'user', 'active'),
('Nguyễn Thị F', 'user6@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234573', 'Huế, Việt Nam', 'user', 'active'),
('Trần Văn G', 'guide1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234574', 'Đà Lạt, Việt Nam', 'guide', 'active'),
('Lê Thị H', 'guide2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234575', 'Sapa, Việt Nam', 'guide', 'active'),
('Phạm Văn I', 'guide3@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234576', 'Hạ Long, Việt Nam', 'guide', 'active'),
('Hoàng Thị K', 'hotelowner1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234577', 'Phú Quốc, Việt Nam', 'hotel_owner', 'active'),
('Nguyễn Văn L', 'hotelowner2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234578', 'Hội An, Việt Nam', 'hotel_owner', 'active'),
('Trần Thị M', 'hotelowner3@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234579', 'Nha Trang, Việt Nam', 'hotel_owner', 'active');

-- Cập nhật mật khẩu admin thành Admin123@
UPDATE users SET password = '$2y$10$.CkwwTPmu9LtSuaHuEE39O2i8rdSQHxVTksaDIF4MCEg4vYutMEm.' WHERE email = 'admin@tripai.com';

-- Destinations mẫu
INSERT INTO destinations (name, slug, description, location, region, rating, featured, image, views) VALUES
('Đà Lạt', 'da-lat', 'Thành phố ngàn hoa với khí hậu mát mẻ quanh năm, nổi tiếng với những đồi thông, hồ Xuân Hương và kiến trúc Pháp cổ kính.', 'Lâm Đồng, Việt Nam', 'south', 4.8, TRUE, 'dalat.jpg', 12500),
('Vịnh Hạ Long', 'vinh-ha-long', 'Di sản thiên nhiên thế giới với hàng nghìn đảo đá vôi tuyệt đẹp trên biển xanh ngọc bích.', 'Quảng Ninh, Việt Nam', 'north', 5.0, TRUE, 'halong.jpg', 15200),
('Hội An', 'hoi-an', 'Phố cổ lung linh với hàng nghìn chiếc đèn lồng, kiến trúc cổ kính độc đáo và ẩm thực đa dạng.', 'Quảng Nam, Việt Nam', 'central', 4.7, TRUE, 'hoian.jpg', 11800),
('Phú Quốc', 'phu-quoc', 'Đảo ngọc với bãi biển trắng mịn, nước biển trong xanh và hệ sinh thái phong phú.', 'Kiên Giang, Việt Nam', 'south', 4.9, TRUE, 'phuquoc.jpg', 14200),
('Sapa', 'sapa', 'Thị trấn miền núi với ruộng bậc thang tuyệt đẹp, văn hóa dân tộc thiểu số độc đáo.', 'Lào Cai, Việt Nam', 'north', 4.6, TRUE, 'sapa.jpg', 9800),
('Nha Trang', 'nha-trang', 'Thành phố biển năng động với bãi biển đẹp, hoạt động thể thao nước và ẩm thực hải sản.', 'Khánh Hòa, Việt Nam', 'central', 4.5, FALSE, 'nhatrang.jpg', 8500),
('Huế', 'hue', 'Cố đô với di sản văn hóa phong phú, các lăng tẩm cổ kính và ẩm thực cung đình đặc sắc.', 'Thừa Thiên Huế, Việt Nam', 'central', 4.6, TRUE, 'hue.jpg', 7200),
('Mỹ Tho', 'my-tho', 'Thành phố miền Tây với vườn trái cây trù phú, sông nước miệt vườn và văn hóa Nam Bộ.', 'Tiền Giang, Việt Nam', 'south', 4.4, FALSE, 'mytho.jpg', 5600),
('Mai Châu', 'mai-chau', 'Thung lũng xanh với văn hóa dân tộc Thái, homestay truyền thống và cảnh quan núi rừng.', 'Hòa Bình, Việt Nam', 'north', 4.5, FALSE, 'maichau.jpg', 4800),
('Cát Bà', 'cat-ba', 'Đảo xinh đẹp với vườn quốc gia, bãi biển hoang sơ và hệ sinh thái đa dạng.', 'Hải Phòng, Việt Nam', 'north', 4.7, TRUE, 'catba.jpg', 6400),
('Mũi Né', 'mui-ne', 'Thiên đường nghỉ dưỡng với đồi cát đỏ, bãi biển dài và hoạt động thể thao nước.', 'Bình Thuận, Việt Nam', 'south', 4.5, FALSE, 'muine.jpg', 5200),
('Đà Nẵng', 'da-nang', 'Thành phố biển hiện đại với cầu Rồng, bãi biển Mỹ Khê và ẩm thực đa dạng.', 'Đà Nẵng, Việt Nam', 'central', 4.7, TRUE, 'danang.jpg', 11200),
('Tam Đảo', 'tam-dao', 'Thị trấn nghỉ dưỡng trên núi với khí hậu mát mẻ, cảnh quan thiên nhiên tươi đẹp.', 'Vĩnh Phúc, Việt Nam', 'north', 4.4, FALSE, 'tamdao.jpg', 3800),
('Cần Thơ', 'can-tho', 'Thủ phủ miền Tây với chợ nổi Cái Răng, vườn trái cây và văn hóa sông nước.', 'Cần Thơ, Việt Nam', 'south', 4.5, FALSE, 'cantho.jpg', 6900);

-- Tours mẫu
INSERT INTO tours (destination_id, guide_id, name, slug, description, duration, price, discount_price, rating, featured, image, departure_location, departure_type, flexible_start_date, flexible_end_date, approval_status, status, bookings, max_people) VALUES
(1, 8, 'Tour Đà Lạt Lãng Mạn', 'tour-da-lat-lang-man', 'Khám phá thành phố ngàn hoa với hành trình đầy lãng mạn. Tham quan thác Datanla, Làng Cù Lần, Thiền viện Trúc Lâm.', '3 ngày 2 đêm', 2990000, 2690000, 4.8, TRUE, 'tour1.jpg', 'TP.HCM', 'flexible', '2025-01-01', '2025-12-31', 'approved', 'active', 45, 20),
(2, 10, 'Tour Hạ Long - Thiên đường', 'tour-ha-long-thien-duong', 'Du thuyền sang trọng khám phá kỳ quan thiên nhiên thế giới với các hoạt động thú vị.', '2 ngày 1 đêm', 3500000, 3150000, 5.0, TRUE, 'tour2.jpg', 'Hà Nội', 'flexible', '2025-01-01', '2025-12-31', 'approved', 'active', 62, 25),
(3, NULL, 'Tour Hội An - Phố Cổ Đêm Rằm', 'tour-hoi-an-pho-co-dem-ram', 'Khám phá phố cổ về đêm với đèn lồng rực rỡ, tham quan các làng nghề truyền thống và thưởng thức ẩm thực địa phương.', '2 ngày 1 đêm', 1890000, NULL, 4.7, TRUE, 'tour5.jpg', 'Đà Nẵng', 'fixed', NULL, NULL, 'approved', 'active', 38, 15),
(4, NULL, 'Tour Phú Quốc - Đảo Ngọc', 'tour-phu-quoc-dao-ngoc', 'Nghỉ dưỡng tại đảo ngọc với bãi biển tuyệt đẹp, khám phá vườn quốc gia và làng chài.', '4 ngày 3 đêm', 5990000, 5390000, 4.9, TRUE, 'tour3.jpg', 'TP.HCM', 'flexible', '2025-01-01', '2025-12-31', 'approved', 'active', 28, 20),
(5, 9, 'Tour Sapa - Miền Núi Mây', 'tour-sapa-mien-nui-may', 'Chinh phục Fansipan, trekking qua ruộng bậc thang và khám phá văn hóa dân tộc.', '3 ngày 2 đêm', 3290000, 2960000, 4.7, FALSE, 'tour4.jpg', 'Hà Nội', 'flexible', '2025-01-01', '2025-12-31', 'approved', 'active', 34, 18),
(6, NULL, 'Tour Nha Trang - Biển Xanh', 'tour-nha-trang-bien-xanh', 'Tham quan các đảo đẹp, lặn biển ngắm san hô và thưởng thức hải sản tươi ngon.', '3 ngày 2 đêm', 2490000, 2240000, 4.6, FALSE, 'tour6.jpg', 'Nha Trang', 'flexible', '2025-01-01', '2025-12-31', 'approved', 'active', 21, 20),
(7, NULL, 'Tour Huế - Cố Đô', 'tour-hue-co-do', 'Tham quan Đại Nội, các lăng tẩm và thưởng thức ẩm thực cung đình Huế.', '2 ngày 1 đêm', 1790000, NULL, 4.5, FALSE, 'tour7.jpg', 'Huế', 'flexible', '2025-01-01', '2025-12-31', 'approved', 'active', 19, 15),
(10, 10, 'Tour Cát Bà - Đảo Xanh', 'tour-cat-ba-dao-xanh', 'Khám phá vườn quốc gia Cát Bà, tắm biển và tham quan làng chài truyền thống.', '2 ngày 1 đêm', 1990000, 1790000, 4.6, FALSE, 'tour8.jpg', 'Hải Phòng', 'flexible', '2025-03-01', '2025-11-30', 'approved', 'active', 15, 16),
(12, NULL, 'Tour Đà Nẵng - Thành Phố Biển', 'tour-da-nang-thanh-pho-bien', 'Tham quan Bà Nà Hills, cầu Rồng, bãi biển Mỹ Khê và các điểm du lịch nổi tiếng.', '3 ngày 2 đêm', 2290000, 2060000, 4.7, TRUE, 'tour9.jpg', 'Đà Nẵng', 'flexible', '2025-01-01', '2025-12-31', 'approved', 'active', 27, 20),
(11, NULL, 'Tour Mũi Né - Đồi Cát Đỏ', 'tour-mui-ne-doi-cat-do', 'Trải nghiệm đồi cát đỏ, tham quan làng chài và thưởng thức hải sản tươi sống.', '2 ngày 1 đêm', 1690000, NULL, 4.4, FALSE, 'tour10.jpg', 'Phan Thiết', 'flexible', '2025-01-01', '2025-12-31', 'approved', 'active', 12, 15);

-- Hotels mẫu
INSERT INTO hotels (owner_id, name, slug, description, address, city, region, stars, price, discount_price, rating, featured, image, amenities, total_rooms, approval_status, status) VALUES
(11, 'Dalat Palace Heritage Hotel', 'dalat-palace-heritage-hotel', 'Khách sạn 5 sao sang trọng với kiến trúc cổ điển Pháp, view hồ Xuân Hương tuyệt đẹp.', '02 Trần Phú, Phường 3', 'Đà Lạt', 'south', 5, 2500000, 2250000, 4.9, TRUE, 'hotel1.jpg', 'WiFi, Pool, Spa, Restaurant, Parking', 50, 'approved', 'active'),
(NULL, 'Sofitel Legend Metropole Hanoi', 'sofitel-legend-metropole-hanoi', 'Khách sạn lịch sử với dịch vụ đẳng cấp quốc tế, nằm ở trung tâm phố cổ Hà Nội.', '15 Ngô Quyền, Hoàn Kiếm', 'Hà Nội', 'north', 5, 3800000, 3420000, 5.0, TRUE, 'hotel2.jpg', 'WiFi, Pool, Spa, Gym, Restaurant, Bar', 80, 'approved', 'active'),
(11, 'InterContinental Phu Quoc', 'intercontinental-phu-quoc', 'Resort cao cấp bên bờ biển với hồ bơi vô cực, spa và nhà hàng 5 sao.', 'Bãi Dài, Gành Dầu', 'Phú Quốc', 'south', 5, 4200000, 3780000, 4.8, TRUE, 'hotel3.jpg', 'WiFi, Beach, Pool, Spa, Restaurant, Bar, Gym', 120, 'approved', 'active'),
(12, 'Anantara Hoi An Resort', 'anantara-hoi-an-resort', 'Resort sang trọng ven sông Thu Bồn, kết hợp kiến trúc truyền thống và hiện đại.', '01 Phạm Hồng Thái', 'Hội An', 'central', 5, 3500000, 3150000, 4.7, FALSE, 'hotel4.jpg', 'WiFi, Pool, Spa, Restaurant, River View', 60, 'approved', 'active'),
(12, 'Fusion Suites Da Nang', 'fusion-suites-da-nang', 'Khách sạn hiện đại với view biển tuyệt đẹp, spa và nhà hàng hải sản.', '100 Võ Nguyên Giáp', 'Đà Nẵng', 'central', 4, 1800000, 1620000, 4.6, TRUE, 'hotel5.jpg', 'WiFi, Pool, Spa, Restaurant, Beach Access', 75, 'approved', 'active'),
(13, 'Novotel Nha Trang', 'novotel-nha-trang', 'Khách sạn 4 sao với view biển, hồ bơi ngoài trời và nhà hàng đa dạng.', '50 Trần Phú', 'Nha Trang', 'central', 4, 1500000, 1350000, 4.5, FALSE, 'hotel6.jpg', 'WiFi, Pool, Restaurant, Beach Access, Gym', 100, 'approved', 'active'),
(11, 'Sapa Luxury Hotel', 'sapa-luxury-hotel', 'Khách sạn view núi tuyệt đẹp, gần Fansipan và các điểm tham quan nổi tiếng.', '18 Phan Si Pan', 'Sapa', 'north', 4, 1200000, 1080000, 4.4, FALSE, 'hotel7.jpg', 'WiFi, Restaurant, Mountain View, Parking', 40, 'approved', 'active'),
(12, 'Melia Vinpearl Hue', 'melia-vinpearl-hue', 'Resort cao cấp với kiến trúc hiện đại, hồ bơi và spa đẳng cấp.', '50 Lê Lợi', 'Huế', 'central', 5, 2200000, 1980000, 4.6, FALSE, 'hotel8.jpg', 'WiFi, Pool, Spa, Restaurant, Gym, Bar', 90, 'approved', 'active'),
(13, 'Cat Ba Island Resort', 'cat-ba-island-resort', 'Resort ven biển với bãi tắm riêng, nhà hàng hải sản và dịch vụ tour.', 'Cát Bà', 'Hải Phòng', 'north', 3, 800000, 720000, 4.3, FALSE, 'hotel9.jpg', 'WiFi, Beach, Restaurant, Tour Service', 35, 'approved', 'active'),
(11, 'Mui Ne Beach Resort', 'mui-ne-beach-resort', 'Resort bên bờ biển với hồ bơi, spa và các hoạt động thể thao nước.', '24 Nguyễn Đình Chiểu', 'Mũi Né', 'south', 4, 1100000, 990000, 4.5, FALSE, 'hotel10.jpg', 'WiFi, Pool, Beach, Spa, Restaurant, Water Sports', 55, 'approved', 'active');

-- Hotel Rooms mẫu
INSERT INTO hotel_rooms (hotel_id, name, description, size, bed_type, max_guests, price, discount_price, image, amenities, features, status) VALUES
(1, 'Phòng Deluxe View Hồ', 'Phòng sang trọng với view hồ Xuân Hương tuyệt đẹp, nội thất cao cấp.', '35m²', '1 giường King', 2, 2500000, 2250000, 'room1.jpg', 'WiFi, TV, Minibar, Balcony', 'Lake View, Air Conditioning', 'active'),
(1, 'Suite Hoàng Gia', 'Suite cao cấp với phòng khách riêng, view toàn cảnh thành phố.', '60m²', '1 giường King', 3, 4500000, 4050000, 'room2.jpg', 'WiFi, TV, Minibar, Living Room, Balcony', 'City View, Jacuzzi', 'active'),
(2, 'Phòng Heritage Classic', 'Phòng cổ điển với nội thất Pháp cổ kính, view phố cổ Hà Nội.', '30m²', '1 giường Queen', 2, 3800000, 3420000, 'room3.jpg', 'WiFi, TV, Minibar, Balcony', 'Old Quarter View', 'active'),
(3, 'Villa Bãi Biển', 'Villa riêng biệt bên bờ biển với hồ bơi riêng và sân vườn.', '120m²', '1 giường King', 4, 8500000, 7650000, 'room4.jpg', 'WiFi, TV, Private Pool, Kitchen, Garden', 'Beach Access, Private Pool', 'active'),
(4, 'Phòng Superior Sông', 'Phòng view sông Thu Bồn, không gian yên tĩnh và thơ mộng.', '28m²', '1 giường Queen', 2, 3500000, 3150000, 'room5.jpg', 'WiFi, TV, Minibar, Balcony', 'River View', 'active'),
(5, 'Phòng Deluxe Biển', 'Phòng view biển với ban công riêng, không gian hiện đại.', '32m²', '1 giường King', 2, 1800000, 1620000, 'room6.jpg', 'WiFi, TV, Minibar, Balcony', 'Sea View', 'active'),
(6, 'Phòng Standard', 'Phòng tiêu chuẩn với đầy đủ tiện nghi, giá cả hợp lý.', '25m²', '2 giường đơn', 2, 1500000, 1350000, 'room7.jpg', 'WiFi, TV', 'City View', 'active'),
(7, 'Phòng View Núi', 'Phòng với view núi Fansipan tuyệt đẹp, không gian ấm cúng.', '30m²', '1 giường Queen', 2, 1200000, 1080000, 'room8.jpg', 'WiFi, TV, Balcony', 'Mountain View', 'active');

-- Reviews mẫu
INSERT INTO reviews (user_id, destination_id, rating, title, content, status, likes, comments_count) VALUES
(2, 1, 5, 'Chuyến đi tuyệt vời tại Đà Lạt', 'Đà Lạt thực sự là một điểm đến tuyệt vời cho chuyến du lịch. Thời tiết mát mẻ, không khí trong lành, phong cảnh đẹp như tranh vẽ. Đặc biệt là các đồi thông và hồ Tuyền Lâm rất đáng để ghé thăm.', 'approved', 12, 3),
(3, 2, 5, 'Hạ Long - Kỳ quan thiên nhiên', 'Du thuyền trên vịnh Hạ Long là trải nghiệm không thể quên. Những hòn đảo đá vôi ngầu đứng giữa biển xanh, tạo nên khung cảnh tuyệt đẹp. Dịch vụ trên du thuyền rất chu đáo và chuyên nghiệp.', 'approved', 18, 5),
(2, 3, 4, 'Phố cổ Hội An lung linh', 'Hội An về đêm thật sự rất đẹp với hàng nghìn chiếc đèn lồng rực rỡ. Phố cổ giữ được nét kiến trúc cổ kính, các món ăn đặc sản rất ngon. Đặc biệt cao lầu và bánh mì Hội An không thể bỏ qua.', 'approved', 15, 4),
(4, 4, 5, 'Phú Quốc - Thiên đường nghỉ dưỡng', 'Phú Quốc có những bãi biển đẹp nhất Việt Nam. Nước biển trong xanh, cát trắng mịn. Các resort ở đây rất đẹp và dịch vụ tốt. Đặc biệt là bãi Sao và bãi Khem rất đáng để tham quan.', 'approved', 20, 6),
(5, 5, 4, 'Sapa - Nơi gặp gỡ thiên nhiên', 'Sapa có cảnh quan núi rừng tuyệt đẹp, đặc biệt là ruộng bậc thang vào mùa lúa chín. Văn hóa các dân tộc thiểu số rất độc đáo. Tuy nhiên thời tiết có thể lạnh nên cần chuẩn bị quần áo ấm.', 'approved', 14, 3),
(6, 6, 4, 'Nha Trang - Thành phố biển sôi động', 'Nha Trang có nhiều hoạt động thú vị như lặn biển, chèo thuyền kayak. Bãi biển đẹp và sạch sẽ. Ẩm thực hải sản rất phong phú và ngon miệng.', 'approved', 10, 2),
(2, 7, 5, 'Huế - Cố đô lịch sử', 'Huế mang đậm dấu ấn lịch sử với Đại Nội và các lăng tẩm. Ẩm thực cung đình rất đặc sắc. Thành phố yên bình, phù hợp cho những ai yêu thích văn hóa và lịch sử.', 'approved', 11, 3),
(3, 12, 4, 'Đà Nẵng - Thành phố đáng sống', 'Đà Nẵng là thành phố hiện đại, sạch sẽ với nhiều điểm tham quan thú vị như Bà Nà Hills, cầu Rồng. Bãi biển Mỹ Khê rất đẹp. Người dân thân thiện và ẩm thực đa dạng.', 'approved', 13, 4),
(4, 10, 4, 'Cát Bà - Đảo xanh yên bình', 'Cát Bà có vẻ đẹp hoang sơ với vườn quốc gia và bãi biển đẹp. Không khí trong lành, phù hợp cho nghỉ dưỡng. Các tour tham quan đảo rất thú vị.', 'approved', 9, 2),
(5, 11, 3, 'Mũi Né - Đồi cát và biển', 'Mũi Né có đồi cát đỏ rất độc đáo. Bãi biển dài và đẹp. Tuy nhiên thời tiết có thể nắng nóng vào mùa hè. Các hoạt động thể thao nước rất thú vị.', 'approved', 7, 1);

-- Promo Codes mẫu (phải insert trước bookings vì có foreign key)
INSERT INTO promo_codes (code, name, description, discount_type, discount_value, min_order_amount, max_discount_amount, applicable_type, usage_limit, used_count, user_limit, start_date, end_date, status) VALUES
('SUMMER2025', 'Khuyến mãi mùa hè 2025', 'Giảm giá 10% cho tất cả tour và khách sạn trong mùa hè', 'percentage', 10.00, 2000000, 500000, 'both', 100, 5, 2, '2025-06-01 00:00:00', '2025-08-31 23:59:59', 'active'),
('WINTER2025', 'Khuyến mãi mùa đông 2025', 'Giảm giá 15% cho tour miền Bắc', 'percentage', 15.00, 3000000, 1000000, 'tour', 50, 2, 1, '2025-12-01 00:00:00', '2025-02-28 23:59:59', 'active'),
('HOTEL50K', 'Giảm giá khách sạn 50K', 'Giảm ngay 50.000 VNĐ cho đơn đặt phòng từ 1.000.000 VNĐ', 'fixed', 50000.00, 1000000, NULL, 'hotel', 200, 8, 3, '2025-01-01 00:00:00', '2025-12-31 23:59:59', 'active'),
('NEWUSER20', 'Chào mừng thành viên mới', 'Giảm 20% cho đơn hàng đầu tiên', 'percentage', 20.00, 1000000, 500000, 'both', NULL, 12, 1, '2025-01-01 00:00:00', '2025-12-31 23:59:59', 'active'),
('VIP500K', 'Mã VIP giảm 500K', 'Giảm ngay 500.000 VNĐ cho đơn từ 5.000.000 VNĐ', 'fixed', 500000.00, 5000000, NULL, 'both', 30, 1, 1, '2025-01-01 00:00:00', '2025-12-31 23:59:59', 'active'),
('TOUR30', 'Giảm 30% tour', 'Giảm giá 30% cho tất cả tour du lịch', 'percentage', 30.00, 2000000, 2000000, 'tour', 20, 0, 1, '2025-09-01 00:00:00', '2025-09-30 23:59:59', 'active');

-- Tour Bookings mẫu
INSERT INTO tour_bookings (tour_id, user_id, name, email, phone, adults, children, tour_date, total_price, original_price, discount_amount, promo_code_id, message, payment_status, booking_status, guide_approval_status) VALUES
(1, 2, 'Nguyễn Văn A', 'user1@example.com', '0901234568', 2, 1, '2025-03-15', 5980000, 5980000, 0, NULL, 'Xin chào, tôi muốn đặt tour cho gia đình.', 'paid', 'confirmed', 'approved'),
(2, 3, 'Trần Thị B', 'user2@example.com', '0901234569', 1, 0, '2025-04-20', 3150000, 3500000, 350000, 1, 'Đặt tour cho 1 người.', 'paid', 'confirmed', 'approved'),
(4, 4, 'Lê Văn C', 'user3@example.com', '0901234570', 2, 0, '2025-05-10', 11980000, 11980000, 0, NULL, 'Tour nghỉ dưỡng tại Phú Quốc.', 'pending', 'pending', NULL),
(5, 5, 'Phạm Thị D', 'user4@example.com', '0901234571', 1, 0, '2025-06-05', 2960000, 3290000, 330000, 2, 'Muốn trekking tại Sapa.', 'paid', 'confirmed', 'approved'),
(1, 6, 'Hoàng Văn E', 'user5@example.com', '0901234572', 3, 2, '2025-07-12', 8970000, 8970000, 0, NULL, 'Tour gia đình với trẻ em.', 'pending', 'pending', NULL),
(2, 2, 'Nguyễn Văn A', 'user1@example.com', '0901234568', 2, 0, '2025-08-18', 6300000, 7000000, 700000, 1, 'Đặt lại tour Hạ Long.', 'paid', 'confirmed', 'approved');

-- Hotel Bookings mẫu
INSERT INTO hotel_bookings (hotel_id, room_id, user_id, name, email, phone, checkin_date, checkout_date, rooms, guests, total_price, original_price, discount_amount, promo_code_id, message, payment_status, booking_status, owner_approval_status) VALUES
(1, 1, 2, 'Nguyễn Văn A', 'user1@example.com', '0901234568', '2025-03-10', '2025-03-13', 1, 2, 6750000, 7500000, 750000, 3, 'Đặt phòng cho kỳ nghỉ lễ.', 'paid', 'confirmed', 'approved'),
(2, 3, 3, 'Trần Thị B', 'user2@example.com', '0901234569', '2025-04-15', '2025-04-17', 1, 2, 6840000, 7600000, 760000, 3, 'Nghỉ dưỡng cuối tuần.', 'paid', 'confirmed', 'approved'),
(3, 4, 4, 'Lê Văn C', 'user3@example.com', '0901234570', '2025-05-20', '2025-05-24', 1, 4, 34000000, 34000000, 0, NULL, 'Nghỉ dưỡng tại Phú Quốc.', 'pending', 'pending', NULL),
(4, 5, 5, 'Phạm Thị D', 'user4@example.com', '0901234571', '2025-06-01', '2025-06-03', 1, 2, 6300000, 7000000, 700000, 3, 'Tham quan Hội An.', 'paid', 'confirmed', 'approved'),
(5, 6, 6, 'Hoàng Văn E', 'user5@example.com', '0901234572', '2025-07-08', '2025-07-11', 2, 4, 9720000, 10800000, 1080000, 3, 'Nghỉ dưỡng tại Đà Nẵng.', 'pending', 'pending', NULL),
(1, 2, 2, 'Nguyễn Văn A', 'user1@example.com', '0901234568', '2025-08-20', '2025-08-22', 1, 3, 8100000, 9000000, 900000, 3, 'Đặt lại phòng suite.', 'paid', 'confirmed', 'approved');

-- Promo Code Usage mẫu
INSERT INTO promo_code_usage (promo_code_id, user_id, booking_id, booking_type, discount_amount, original_amount, final_amount) VALUES
(1, 3, 2, 'tour', 350000, 3500000, 3150000),
(2, 5, 4, 'tour', 330000, 3290000, 2960000),
(3, 2, 1, 'hotel', 750000, 7500000, 6750000),
(3, 3, 2, 'hotel', 760000, 7600000, 6840000),
(3, 5, 4, 'hotel', 700000, 7000000, 6300000),
(3, 2, 6, 'hotel', 900000, 9000000, 8100000),
(4, 4, 3, 'hotel', 0, 0, 0),
(4, 6, 5, 'hotel', 0, 0, 0);

-- Role Upgrade Requests mẫu
INSERT INTO role_upgrade_requests (user_id, requested_role, previous_role, reason, status, admin_id, admin_note, reviewed_at) VALUES
(7, 'guide', 'user', 'Tôi có nhiều kinh nghiệm hướng dẫn du lịch và muốn tạo các tour cho khách hàng.', 'approved', 1, 'Hồ sơ đầy đủ, đã phê duyệt.', '2025-01-15 10:30:00'),
(8, 'guide', 'user', 'Tôi là người địa phương tại Đà Lạt, muốn chia sẻ kinh nghiệm du lịch.', 'approved', 1, 'Đã xác minh thông tin.', '2025-01-20 14:20:00'),
(9, 'guide', 'user', 'Có bằng hướng dẫn viên du lịch và muốn tạo tour tại Sapa.', 'pending', NULL, NULL, NULL),
(10, 'hotel_owner', 'user', 'Tôi sở hữu khách sạn tại Hạ Long và muốn quản lý trên nền tảng.', 'approved', 1, 'Đã xác minh quyền sở hữu khách sạn.', '2025-02-01 09:15:00'),
(11, 'hotel_owner', 'user', 'Sở hữu resort tại Phú Quốc, muốn đăng ký tài khoản hotel owner.', 'approved', 1, 'Đã xác minh.', '2025-02-05 11:00:00'),
(12, 'hotel_owner', 'user', 'Quản lý khách sạn tại Hội An, muốn sử dụng hệ thống.', 'approved', 1, 'Đã phê duyệt.', '2025-02-10 16:45:00'),
(13, 'hotel_owner', 'user', 'Sở hữu nhiều khách sạn tại Nha Trang.', 'pending', NULL, NULL, NULL);

-- Chat Messages mẫu
INSERT INTO chat_messages (sender_id, receiver_id, message, sent_at, is_read) VALUES
(2, 8, 'Xin chào, tôi muốn hỏi về tour Đà Lạt.', '2025-02-15 09:30:00', 1),
(8, 2, 'Chào bạn! Tôi sẵn sàng trả lời mọi thắc mắc về tour Đà Lạt.', '2025-02-15 09:35:00', 1),
(2, 8, 'Tour có bao gồm bữa ăn không?', '2025-02-15 09:40:00', 1),
(8, 2, 'Có bạn nhé, tour bao gồm 3 bữa sáng, 2 bữa trưa và 2 bữa tối.', '2025-02-15 09:42:00', 1),
(3, 10, 'Tour Hạ Long có thể đổi ngày không?', '2025-02-16 10:20:00', 1),
(10, 3, 'Có thể đổi ngày nếu còn chỗ trống, bạn vui lòng liên hệ sớm nhé.', '2025-02-16 10:25:00', 1),
(4, 11, 'Khách sạn có bãi đỗ xe không?', '2025-02-17 14:15:00', 1),
(11, 4, 'Có bạn nhé, khách sạn có bãi đỗ xe miễn phí cho khách.', '2025-02-17 14:20:00', 1),
(5, 9, 'Tour Sapa có phù hợp cho người già không?', '2025-02-18 11:00:00', 0),
(6, 12, 'Phòng có view biển không?', '2025-02-19 15:30:00', 1),
(12, 6, 'Có bạn, phòng Deluxe có view biển tuyệt đẹp.', '2025-02-19 15:35:00', 1);

-- Review Likes mẫu
INSERT INTO review_likes (review_id, user_id) VALUES
(1, 3), (1, 4), (1, 5), (1, 6),
(2, 2), (2, 4), (2, 5), (2, 6), (2, 7),
(3, 2), (3, 4), (3, 5),
(4, 2), (4, 3), (4, 5), (4, 6), (4, 7),
(5, 2), (5, 3), (5, 6),
(6, 2), (6, 3), (6, 4),
(7, 3), (7, 4), (7, 5),
(8, 2), (8, 4), (8, 5), (8, 6),
(9, 2), (9, 3),
(10, 2), (10, 3), (10, 4);

-- AI Recommendations mẫu
INSERT INTO ai_recommendations (user_id, destination_id, score, reason) VALUES
(2, 1, 95.50, 'Dựa trên lịch sử du lịch, bạn thích khí hậu mát mẻ và cảnh quan thiên nhiên. Đà Lạt phù hợp với sở thích của bạn.'),
(2, 4, 88.30, 'Bạn thường đi du lịch biển vào mùa hè. Phú Quốc có bãi biển đẹp và nhiều hoạt động thú vị.'),
(3, 2, 92.10, 'Bạn quan tâm đến di sản thiên nhiên. Vịnh Hạ Long là lựa chọn hoàn hảo với cảnh quan độc đáo.'),
(3, 3, 85.70, 'Dựa trên sở thích văn hóa và ẩm thực, Hội An sẽ mang lại trải nghiệm phong phú cho bạn.'),
(4, 4, 90.20, 'Bạn thích nghỉ dưỡng tại resort cao cấp. Phú Quốc có nhiều resort đẳng cấp phù hợp.'),
(4, 1, 82.50, 'Đà Lạt có nhiều điểm tham quan phù hợp với gia đình có trẻ em.'),
(5, 5, 89.60, 'Bạn thích trekking và khám phá văn hóa. Sapa là điểm đến lý tưởng.'),
(5, 10, 76.40, 'Cát Bà có vẻ đẹp hoang sơ phù hợp với sở thích khám phá của bạn.'),
(6, 6, 87.30, 'Nha Trang có nhiều hoạt động thể thao nước phù hợp với sở thích của bạn.'),
(6, 12, 84.20, 'Đà Nẵng là thành phố hiện đại với nhiều điểm tham quan thú vị.');

-- Blockchain Transactions mẫu
INSERT INTO blockchain_transactions (user_id, booking_type, booking_id, transaction_hash, amount, status, created_at, confirmed_at) VALUES
(2, 'tour', 1, '0x1234567890abcdef1234567890abcdef12345678', 5980000, 'confirmed', '2025-02-10 10:30:00', '2025-02-10 10:35:00'),
(3, 'tour', 2, '0xabcdef1234567890abcdef1234567890abcdef12', 3150000, 'confirmed', '2025-02-12 14:20:00', '2025-02-12 14:25:00'),
(2, 'hotel', 1, '0x9876543210fedcba9876543210fedcba98765432', 6750000, 'confirmed', '2025-02-08 09:15:00', '2025-02-08 09:20:00'),
(3, 'hotel', 2, '0xfedcba9876543210fedcba9876543210fedcba98', 6840000, 'confirmed', '2025-02-11 16:45:00', '2025-02-11 16:50:00'),
(5, 'tour', 4, '0x1122334455667788990011223344556677889900', 2960000, 'confirmed', '2025-02-14 11:00:00', '2025-02-14 11:05:00'),
(5, 'hotel', 4, '0x9988776655443322110099887766554433221100', 6300000, 'confirmed', '2025-02-13 13:30:00', '2025-02-13 13:35:00'),
(2, 'hotel', 6, '0xaabbccddeeff00112233445566778899aabbccdd', 8100000, 'pending', '2025-02-20 10:00:00', NULL),
(2, 'tour', 6, '0x5566778899aabbccddeeff001122334455667788', 6300000, 'confirmed', '2025-02-19 15:20:00', '2025-02-19 15:25:00');

-- =============================================
-- Cập nhật booking_status để thêm trạng thái 'completed'
-- =============================================
-- Cập nhật tour_bookings.booking_status
SET @col_exists = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'tour_bookings' 
    AND COLUMN_NAME = 'booking_status');
SET @sql = IF(@col_exists > 0, 
    'ALTER TABLE tour_bookings MODIFY COLUMN booking_status ENUM(\'pending\', \'confirmed\', \'completed\', \'cancelled\') DEFAULT \'pending\'',
    'SELECT "Column booking_status does not exist in tour_bookings"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Cập nhật hotel_bookings.booking_status
SET @col_exists = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'hotel_bookings' 
    AND COLUMN_NAME = 'booking_status');
SET @sql = IF(@col_exists > 0, 
    'ALTER TABLE hotel_bookings MODIFY COLUMN booking_status ENUM(\'pending\', \'confirmed\', \'completed\', \'cancelled\') DEFAULT \'pending\'',
    'SELECT "Column booking_status does not exist in hotel_bookings"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =============================================
-- KẾT THÚC
-- =============================================
