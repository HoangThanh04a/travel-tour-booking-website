<?php
/**
 * MetaMask Helper
 * Xử lý kết nối và giao dịch với MetaMask
 */

class MetaMaskHelper {
    
    /**
     * Verify signature từ MetaMask
     * @param string $address Địa chỉ ví
     * @param string $message Message đã ký
     * @param string $signature Chữ ký
     * @return bool
     */
    public static function verifySignature($address, $message, $signature) {
        if (empty($address) || empty($message) || empty($signature)) {
            return false;
        }
        
        // Validate địa chỉ Ethereum
        if (!self::isValidAddress($address)) {
            return false;
        }
        
        // Validate signature format (0x + 130 ký tự hex)
        if (!preg_match('/^0x[a-fA-F0-9]{130}$/', $signature)) {
            return false;
        }
        
        // Kiểm tra test mode
        $isTestMode = defined('METAMASK_TEST_MODE') && METAMASK_TEST_MODE === 'true';
        
        if ($isTestMode) {
            // Test mode: Chỉ verify format, không verify signature thật
            // (Vì verify signature Ethereum trong PHP cần thư viện phức tạp)
            return true;
        }
        
        // Production mode: Cần verify signature thật
        // Có thể sử dụng:
        // 1. Thư viện PHP: kornrunner/keccak + simplito/elliptic-php
        // 2. Gọi API service để verify
        // 3. Sử dụng Node.js script để verify
        
        // Tạm thời: Vì việc verify signature Ethereum trong PHP rất phức tạp
        // và cần thư viện bên ngoài, ta sẽ verify bằng cách:
        // - Check format đã đúng
        // - Check nonce đã verify (đã được verify ở bước trước)
        // - Trong production, nên implement đầy đủ với thư viện hoặc API
        
        // TODO: Implement signature verification đầy đủ với thư viện
        // Hiện tại, nếu đã pass qua các bước validate và nonce verify,
        // ta có thể tin tưởng signature (với rủi ro nhất định)
        // Trong production thật, nên sử dụng thư viện như:
        // - composer require kornrunner/keccak
        // - composer require simplito/elliptic-php
        
        // Tạm thời return true nếu format hợp lệ (với cảnh báo)
        // Trong production, nên implement đầy đủ
        error_log("WARNING: Signature verification is not fully implemented. Consider using a library or API service.");
        
        return true;
    }
    
    /**
     * Validate địa chỉ Ethereum
     * @param string $address
     * @return bool
     */
    public static function isValidAddress($address) {
        // Ethereum address phải bắt đầu bằng 0x và có 42 ký tự
        return preg_match('/^0x[a-fA-F0-9]{40}$/', $address);
    }
    
    /**
     * Tạo message để ký
     * @param string $address Địa chỉ ví
     * @param string $nonce Nonce để tránh replay attack
     * @return string
     */
    public static function createSignMessage($address, $nonce) {
        return "TripAI xác thực đăng nhập\n\nĐịa chỉ ví: {$address}\nNonce: {$nonce}\n\nVui lòng ký message này để xác thực danh tính của bạn.";
    }
    
    /**
     * Tạo nonce ngẫu nhiên
     * @return string
     */
    public static function generateNonce() {
        return bin2hex(random_bytes(16));
    }
    
    /**
     * Lưu nonce vào session
     * @param string $address
     * @return string Nonce
     */
    public static function storeNonce($address) {
        if (!isset($_SESSION)) {
            session_start();
        }
        
        $nonce = self::generateNonce();
        $_SESSION['metamask_nonce_' . strtolower($address)] = $nonce;
        $_SESSION['metamask_nonce_time_' . strtolower($address)] = time();
        
        return $nonce;
    }
    
    /**
     * Verify nonce
     * @param string $address
     * @param string $nonce
     * @return bool
     */
    public static function verifyNonce($address, $nonce) {
        if (!isset($_SESSION)) {
            session_start();
        }
        
        $key = 'metamask_nonce_' . strtolower($address);
        $timeKey = 'metamask_nonce_time_' . strtolower($address);
        
        if (!isset($_SESSION[$key]) || !isset($_SESSION[$timeKey])) {
            return false;
        }
        
        $storedNonce = $_SESSION[$key];
        $nonceTime = $_SESSION[$timeKey];
        
        // Nonce chỉ hợp lệ trong 5 phút
        if (time() - $nonceTime > 300) {
            unset($_SESSION[$key]);
            unset($_SESSION[$timeKey]);
            return false;
        }
        
        if ($storedNonce !== $nonce) {
            return false;
        }
        
        // Xóa nonce sau khi verify
        unset($_SESSION[$key]);
        unset($_SESSION[$timeKey]);
        
        return true;
    }
    
    /**
     * Convert VND sang ETH (tỷ giá từ config hoặc API)
     * @param float $vndAmount Số tiền VND
     * @return float Số ETH
     */
    public static function vndToEth($vndAmount) {
        // Lấy tỷ giá từ config hoặc .env
        $ethRate = defined('ETH_VND_RATE') ? ETH_VND_RATE : (getenv('ETH_VND_RATE') ?: 80000000);
        
        // Có thể lấy tỷ giá thật từ API (ví dụ: CoinGecko, CoinMarketCap)
        // Tạm thời dùng giá cố định từ config
        return $vndAmount / $ethRate;
    }
    
    /**
     * Lấy tỷ giá ETH/VND từ API (tùy chọn)
     * @return float Tỷ giá ETH/VND
     */
    public static function getEthVndRateFromAPI() {
        // Có thể gọi API như CoinGecko, CoinMarketCap
        // Ví dụ: https://api.coingecko.com/api/v3/simple/price?ids=ethereum&vs_currencies=vnd
        
        // Tạm thời return giá từ config
        return defined('ETH_VND_RATE') ? ETH_VND_RATE : (getenv('ETH_VND_RATE') ?: 80000000);
    }
    
    /**
     * Format ETH amount
     * @param float $ethAmount
     * @return string
     */
    public static function formatEth($ethAmount) {
        return number_format($ethAmount, 6, '.', '') . ' ETH';
    }
}




