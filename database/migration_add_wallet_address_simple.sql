-- Migration: Thêm cột wallet_address vào bảng users
-- Chạy file này trong phpMyAdmin hoặc MySQL

USE tripai_db;

-- Thêm cột wallet_address vào bảng users
ALTER TABLE users 
ADD COLUMN wallet_address VARCHAR(42) NULL UNIQUE COMMENT 'Địa chỉ ví blockchain (MetaMask, Ethereum)',
ADD INDEX idx_wallet_address (wallet_address);

-- Cập nhật comment cho bảng users (tùy chọn)
ALTER TABLE users 
MODIFY COLUMN provider VARCHAR(50) DEFAULT 'local' COMMENT 'local, google, facebook, metamask';

