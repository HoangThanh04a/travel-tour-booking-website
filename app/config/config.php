<?php
/**
 * Cấu hình ứng dụng TripAI
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tripai_db');

// App Configuration
define('APP_NAME', 'TripAI');
define('APP_DESC', 'Nền tảng gợi ý du lịch thông minh ứng dụng AI & Blockchain');
define('APP_VERSION', '1.0.0');

// URL Root - Tự động detect đường dẫn thực tế
if (!defined('URL_ROOT')) {
    // Phương pháp 1: Sử dụng SCRIPT_NAME nếu có (khi chạy qua web server)
    if (isset($_SERVER['SCRIPT_NAME']) && !empty($_SERVER['SCRIPT_NAME'])) {
        // Lấy đường dẫn từ SCRIPT_NAME (ví dụ: /TripAI/index.php)
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        $scriptName = str_replace('\\', '/', $scriptName);
        $scriptName = rtrim($scriptName, '/');
        
        if (!empty($scriptName) && $scriptName !== '.') {
            $urlRoot = $scriptName;
        } else {
            $urlRoot = '/TripAI';
        }
    }
    // Phương pháp 2: Sử dụng DOCUMENT_ROOT và đường dẫn file
    elseif (isset($_SERVER['DOCUMENT_ROOT']) && !empty($_SERVER['DOCUMENT_ROOT'])) {
        $documentRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
        $scriptPath = str_replace('\\', '/', dirname(dirname(__FILE__)));
        
        // Tính toán đường dẫn tương đối
        $urlPath = str_replace($documentRoot, '', $scriptPath);
        $urlPath = str_replace('//', '/', $urlPath); // Loại bỏ double slashes
        $urlPath = rtrim($urlPath, '/');
        
        // Nếu không tìm được, dùng giá trị mặc định
        $urlRoot = !empty($urlPath) ? $urlPath : '/TripAI';
    }
    // Phương pháp 3: Fallback - dùng giá trị mặc định
    else {
        $urlRoot = '/TripAI';
    }
    
    // Đảm bảo URL_ROOT bắt đầu bằng /
    if (substr($urlRoot, 0, 1) !== '/') {
        $urlRoot = '/' . $urlRoot;
    }
    
    define('URL_ROOT', $urlRoot);
}
define('SITE_URL', 'http://localhost' . URL_ROOT);

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Load environment variables from .env file if exists
// ROOT và DS sẽ được định nghĩa trong index.php trước khi require config.php
$envFile = (defined('ROOT') && defined('DS')) ? ROOT . DS . '.env' : dirname(dirname(__FILE__)) . DIRECTORY_SEPARATOR . '.env';
if (file_exists($envFile)) {
    $lines = @file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines) {
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line) || strpos($line, '#') === 0) continue; // Skip comments and empty lines
            
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes if present
                $value = trim($value, '"\'');
                
                if (!empty($key) && !getenv($key)) {
                    putenv("$key=$value");
                    $_ENV[$key] = $value;
                }
            }
        }
    }
}

// API Configuration
// Exchange Rate API URL - Có thể thay đổi trong file .env hoặc config
// Mặc định dùng exchangerate-api.com (miễn phí)
define('EXCHANGE_API_URL', getenv('EXCHANGE_API_URL') ?: 'https://api.exchangerate-api.com/v4/latest/USD');

// Gemini AI API Configuration
// Lấy API key từ .env hoặc để trống (cần set trong .env)
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: '');

// Google OAuth Configuration
// Lấy Client ID và Client Secret từ .env hoặc để trống (cần set trong .env)
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '');
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');

// VNPay Configuration
// Lấy thông tin từ .env hoặc để trống (cần set trong .env)
define('VNPAY_TMN_CODE', getenv('VNPAY_TMN_CODE') ?: '');
define('VNPAY_HASH_SECRET', getenv('VNPAY_HASH_SECRET') ?: '');
define('VNPAY_URL', getenv('VNPAY_URL') ?: 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');

// Google Maps API Configuration
// Lấy API key từ .env hoặc để trống (cần set trong .env)
define('GOOGLE_MAPS_API_KEY', getenv('GOOGLE_MAPS_API_KEY') ?: '');

// MetaMask/Blockchain Configuration
// Địa chỉ ví nhận thanh toán (có thể set trong .env)
define('METAMASK_RECEIVER_ADDRESS', getenv('METAMASK_RECEIVER_ADDRESS') ?: '0x742d35Cc6634C0532925a3b844Bc9e7595f0bEb');
// Tỷ giá ETH/VND (có thể lấy từ API, tạm thời dùng giá cố định)
define('ETH_VND_RATE', getenv('ETH_VND_RATE') ?: 80000000); // 1 ETH = 80,000,000 VND
// Chế độ test - Bỏ qua việc cần ETH thật (chỉ dùng để test)
// Đổi thành 'false' để dùng blockchain thật (cần ETH test)
define('METAMASK_TEST_MODE', getenv('METAMASK_TEST_MODE') ?: 'true'); // true = test mode, false = blockchain thật
// Etherscan API Key để verify transaction trên blockchain (tùy chọn)
// Lấy tại: https://etherscan.io/apis (miễn phí)
define('ETHERSCAN_API_KEY', getenv('ETHERSCAN_API_KEY') ?: '');

// Error Reporting (Tắt khi production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
