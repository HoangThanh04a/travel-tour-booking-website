<?php
/**
 * VNPay Payment Gateway Helper
 * Xử lý thanh toán qua VNPay
 * Code theo đúng tài liệu chính thức VNPay API v2.1.0
 */

class VNPay {
    private $vnp_TmnCode;
    private $vnp_HashSecret;
    private $vnp_Url;
    private $vnp_ReturnUrl;
    
    public function __construct() {
        $this->vnp_TmnCode = trim(getenv('VNPAY_TMN_CODE') ?: '');
        $this->vnp_HashSecret = trim(getenv('VNPAY_HASH_SECRET') ?: '');
        $this->vnp_Url = getenv('VNPAY_URL') ?: 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html';
        $this->vnp_ReturnUrl = SITE_URL . '/payment/vnpayCallback';
    }
    
    /**
     * Tạo URL thanh toán VNPay
     * Code mẫu chính thức từ VNPay
     */
    public function createPaymentUrl($orderId, $amount, $orderDescription, $orderType = 'other', $locale = 'vn') {
        if (empty($this->vnp_TmnCode) || empty($this->vnp_HashSecret)) {
            throw new Exception('VNPay chưa được cấu hình đầy đủ. Vui lòng kiểm tra file .env');
        }
        
        $vnp_TxnRef = (string)$orderId;
        $vnp_Amount = (int)($amount * 100);
        $vnp_Locale = $locale;
        $vnp_Command = 'pay';
        $vnp_OrderInfo = $this->cleanOrderInfo($orderDescription);
        $vnp_OrderType = $orderType;
        $vnp_CreateDate = date('YmdHis');
        $vnp_CurrCode = 'VND';
        $vnp_IpAddr = $this->getClientIp();
        
        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $this->vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => $vnp_Command,
            "vnp_CreateDate" => $vnp_CreateDate,
            "vnp_CurrCode" => $vnp_CurrCode,
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $this->vnp_ReturnUrl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );
        
        // Loại bỏ field rỗng
        $inputData = array_filter($inputData, function($value) {
            return $value !== null && $value !== '';
        });
        
        // Sắp xếp theo alphabet
        ksort($inputData);
        
        // Tạo query và hash data
        // VNPay: hash data phải URL encode
        $query = "";
        $hashdata = "";
        
        foreach ($inputData as $key => $value) {
            $value = (string)$value;
            
            // Hash data: URL encode (theo code mẫu VNPay)
            $hashdata .= urlencode($key) . "=" . urlencode($value) . "&";
            
            // Query string: URL encode
            $query .= urlencode($key) . "=" . urlencode($value) . "&";
        }
        
        // Bỏ dấu & cuối cùng
        $hashdata = rtrim($hashdata, "&");
        
        // Tạo hash
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $this->vnp_HashSecret);
        
        // Thêm SecureHash vào query
        $query .= "vnp_SecureHash=" . $vnpSecureHash;
        
        // Log để debug
        error_log('=== VNPay Debug ===');
        error_log('TMN Code: ' . $this->vnp_TmnCode);
        error_log('HashSecret: ' . substr($this->vnp_HashSecret, 0, 10) . '...' . substr($this->vnp_HashSecret, -10));
        error_log('Hash Data (encoded): ' . $hashdata);
        error_log('Secure Hash: ' . $vnpSecureHash);
        
        $vnp_Url = $this->vnp_Url . "?" . $query;
        
        return $vnp_Url;
    }
    
    /**
     * Làm sạch OrderInfo
     */
    private function cleanOrderInfo($orderInfo) {
        $orderInfo = preg_replace('/[^a-zA-Z0-9\s]/', '', $orderInfo);
        $orderInfo = substr($orderInfo, 0, 255);
        return trim($orderInfo);
    }
    
    /**
     * Xác thực callback từ VNPay
     */
    public function verifyCallback($data) {
        $vnp_SecureHash = $data['vnp_SecureHash'] ?? '';
        
        if (empty($vnp_SecureHash)) {
            return [
                'success' => false,
                'message' => 'Thiếu chữ ký bảo mật'
            ];
        }
        
        unset($data['vnp_SecureHash']);
        $data = array_filter($data, function($value) {
            return $value !== null && $value !== '';
        });
        
        ksort($data);
        
        $hashData = "";
        foreach ($data as $key => $value) {
            $hashData .= urlencode($key) . "=" . urlencode($value) . "&";
        }
        $hashData = rtrim($hashData, "&");
        
        $secureHash = hash_hmac('sha512', $hashData, $this->vnp_HashSecret);
        
        if (strcasecmp($secureHash, $vnp_SecureHash) === 0) {
            $vnp_ResponseCode = $data['vnp_ResponseCode'] ?? '';
            if ($vnp_ResponseCode == '00') {
                return [
                    'success' => true,
                    'order_id' => $data['vnp_TxnRef'] ?? '',
                    'transaction_id' => $data['vnp_TransactionNo'] ?? '',
                    'amount' => ($data['vnp_Amount'] ?? 0) / 100,
                    'message' => 'Giao dịch thành công'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Giao dịch thất bại. Mã lỗi: ' . $vnp_ResponseCode
                ];
            }
        } else {
            return [
                'success' => false,
                'message' => 'Chữ ký không hợp lệ'
            ];
        }
    }
    
    /**
     * Lấy IP của client
     */
    private function getClientIp() {
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        } else if(isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
            if (strpos($ipaddress, ',') !== false) {
                $ipaddress = explode(',', $ipaddress)[0];
            }
        } else if(isset($_SERVER['REMOTE_ADDR'])) {
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        } else {
            $ipaddress = '127.0.0.1';
        }
        
        $ipaddress = trim($ipaddress);
        
        if ($ipaddress === '::1' || $ipaddress === '::') {
            $ipaddress = '127.0.0.1';
        }
        
        if (!filter_var($ipaddress, FILTER_VALIDATE_IP)) {
            $ipaddress = '127.0.0.1';
        }
        
        return $ipaddress;
    }
}
