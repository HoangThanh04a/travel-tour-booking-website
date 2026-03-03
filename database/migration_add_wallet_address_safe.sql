-- Migration: Thêm cột wallet_address vào bảng users (An toàn - Kiểm tra trước)
-- Chạy file này trong phpMyAdmin hoặc MySQL

USE tripai_db;

-- Chỉ thêm cột nếu chưa tồn tại
-- Kiểm tra xem cột đã có chưa
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = 'tripai_db' 
    AND TABLE_NAME = 'users' 
    AND COLUMN_NAME = 'wallet_address'
);

-- Nếu chưa có thì thêm
SET @sql = IF(@col_exists = 0,
    'ALTER TABLE users 
     ADD COLUMN wallet_address VARCHAR(42) NULL UNIQUE COMMENT ''Địa chỉ ví blockchain (MetaMask, Ethereum)'',
     ADD INDEX idx_wallet_address (wallet_address);',
    'SELECT ''Column wallet_address already exists'' AS message;'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Cập nhật comment cho provider (luôn chạy được)
ALTER TABLE users 
MODIFY COLUMN provider VARCHAR(50) DEFAULT 'local' COMMENT 'local, google, facebook, metamask';






