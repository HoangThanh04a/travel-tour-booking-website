-- =============================================
-- ALTER TABLE users - Thêm cột wallet_address
-- Copy toàn bộ đoạn SQL này và paste vào phpMyAdmin
-- =============================================

USE tripai_db;

-- Thêm cột wallet_address vào bảng users
ALTER TABLE users 
ADD COLUMN wallet_address VARCHAR(42) NULL UNIQUE COMMENT 'Địa chỉ ví blockchain (MetaMask, Ethereum)',
ADD INDEX idx_wallet_address (wallet_address);

-- Cập nhật comment cho cột provider
ALTER TABLE users 
MODIFY COLUMN provider VARCHAR(50) DEFAULT 'local' COMMENT 'local, google, facebook, metamask';

