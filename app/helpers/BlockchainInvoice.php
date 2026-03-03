<?php
/**
 * Blockchain Invoice Helper
 * Tạo hóa đơn điện tử trên Blockchain
 */

class BlockchainInvoice {
    private $apiUrl;
    private $apiKey;
    
    public function __construct() {
        // Sử dụng Blockchain API để tạo invoice
        // Có thể dùng Ethereum, Bitcoin, hoặc các blockchain khác
        // Hoặc tạo một hệ thống đơn giản lưu hash trên blockchain
        $this->apiUrl = getenv('BLOCKCHAIN_API_URL') ?: 'https://api.blockchain.info/v2/';
        $this->apiKey = getenv('BLOCKCHAIN_API_KEY') ?: '';
    }
    
    /**
     * Tạo hóa đơn điện tử trên Blockchain
     * @param array $invoiceData Dữ liệu hóa đơn (có thể chứa 'tx_hash' nếu là transaction thật)
     * @return array Kết quả với transaction hash
     */
    public function createInvoice($invoiceData) {
        try {
            // Tạo dữ liệu hóa đơn
            $invoice = [
                'booking_id' => $invoiceData['booking_id'],
                'booking_type' => $invoiceData['booking_type'] ?? 'tour',
                'user_id' => $invoiceData['user_id'],
                'amount' => $invoiceData['amount'],
                'currency' => 'VND',
                'description' => $invoiceData['description'] ?? '',
                'created_at' => date('Y-m-d H:i:s'),
                'invoice_number' => $this->generateInvoiceNumber($invoiceData['booking_id']),
                'tx_hash' => $invoiceData['tx_hash'] ?? null // Transaction hash từ MetaMask (nếu có)
            ];
            
            // Tạo hash của hóa đơn
            $invoiceHash = hash('sha256', json_encode($invoice));
            
            // Lưu vào database (có thể là blockchain thật hoặc test mode)
            $transactionHash = $this->saveToBlockchain($invoice, $invoiceHash);
            
            if (!$transactionHash) {
                throw new Exception('Không thể lưu transaction vào database');
            }
            
            return [
                'success' => true,
                'transaction_hash' => $transactionHash,
                'invoice_hash' => $invoiceHash,
                'invoice_number' => $invoice['invoice_number'],
                'invoice_data' => $invoice,
                'is_real_blockchain' => !empty($invoice['tx_hash'])
            ];
        } catch (Exception $e) {
            error_log('Blockchain Invoice Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Không thể tạo hóa đơn điện tử: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Lưu hóa đơn vào blockchain
     * Nếu có transaction hash thật từ MetaMask, sử dụng hash đó
     * Nếu không, tạo hash giả lập (test mode)
     */
    private function saveToBlockchain($invoice, $invoiceHash) {
        $db = new Database();
        
        // Kiểm tra xem có transaction hash thật từ MetaMask không
        // (được truyền qua $invoice['tx_hash'] nếu có)
        $transactionHash = $invoice['tx_hash'] ?? null;
        $isRealBlockchain = false;
        
        if (!empty($transactionHash) && preg_match('/^0x[a-fA-F0-9]{64}$/', $transactionHash)) {
            // Có transaction hash thật từ blockchain
            $isRealBlockchain = true;
            
            // Verify transaction trên blockchain nếu có API key
            $etherscanApiKey = defined('ETHERSCAN_API_KEY') ? ETHERSCAN_API_KEY : (getenv('ETHERSCAN_API_KEY') ?: '');
            if (!empty($etherscanApiKey)) {
                $verifyResult = $this->verifyTransactionOnBlockchain($transactionHash);
                if ($verifyResult['verified']) {
                    // Transaction đã được confirm trên blockchain
                    $status = 'confirmed';
                } else {
                    // Transaction chưa được confirm hoặc chưa có trên blockchain
                    $status = 'pending';
                }
            } else {
                // Không có API key, giả định là confirmed
                $status = 'confirmed';
            }
        } else {
            // Test mode: Tạo transaction hash giả lập
            $timestamp = time();
            $data = json_encode($invoice) . $timestamp;
            $transactionHash = '0x' . hash('sha256', $data);
            $status = 'confirmed';
        }
        
        // Lưu vào database
        $db->query('INSERT INTO blockchain_transactions (user_id, booking_type, booking_id, transaction_hash, amount, status, created_at) 
                    VALUES (:user_id, :booking_type, :booking_id, :transaction_hash, :amount, :status, NOW())');
        $db->bind(':user_id', $invoice['user_id']);
        $db->bind(':booking_type', $invoice['booking_type']);
        $db->bind(':booking_id', $invoice['booking_id']);
        $db->bind(':transaction_hash', $transactionHash);
        $db->bind(':amount', $invoice['amount']);
        $db->bind(':status', $status);
        
        if ($db->execute()) {
            // Nếu là transaction thật và đang pending, có thể schedule job để verify sau
            if ($isRealBlockchain && $status === 'pending') {
                // Log để có thể verify sau
                error_log("Blockchain transaction pending: {$transactionHash} - Booking: {$invoice['booking_id']}");
            }
            
            return $transactionHash;
        }
        
        return false;
    }
    
    /**
     * Tạo số hóa đơn
     */
    private function generateInvoiceNumber($bookingId) {
        $prefix = 'INV';
        $date = date('Ymd');
        $number = str_pad($bookingId, 6, '0', STR_PAD_LEFT);
        return $prefix . '-' . $date . '-' . $number;
    }
    
    /**
     * Lấy thông tin hóa đơn từ transaction hash
     */
    public function getInvoiceByHash($transactionHash) {
        $db = new Database();
        $db->query('SELECT * FROM blockchain_transactions WHERE transaction_hash = :hash');
        $db->bind(':hash', $transactionHash);
        $result = $db->single();
        
        if ($result) {
            return [
                'success' => true,
                'transaction' => $result
            ];
        }
        
        return [
            'success' => false,
            'message' => 'Không tìm thấy hóa đơn'
        ];
    }
    
    /**
     * Verify transaction trên blockchain
     */
    public function verifyTransaction($transactionHash) {
        // Kiểm tra trong database trước
        $db = new Database();
        $db->query('SELECT * FROM blockchain_transactions WHERE transaction_hash = :hash');
        $db->bind(':hash', $transactionHash);
        $result = $db->single();
        
        if ($result && $result->status === 'confirmed') {
            // Nếu có Etherscan API key, verify trên blockchain thật
            $etherscanApiKey = getenv('ETHERSCAN_API_KEY') ?: '';
            if (!empty($etherscanApiKey)) {
                $blockchainVerify = $this->verifyTransactionOnBlockchain($transactionHash);
                if ($blockchainVerify['verified']) {
                    return [
                        'success' => true,
                        'verified' => true,
                        'transaction' => $result,
                        'blockchain_verified' => true,
                        'blockchain_data' => $blockchainVerify['transaction'] ?? null
                    ];
                }
            }
            
            return [
                'success' => true,
                'verified' => true,
                'transaction' => $result,
                'blockchain_verified' => false
            ];
        }
        
        return [
            'success' => false,
            'verified' => false,
            'message' => 'Transaction không hợp lệ hoặc chưa được xác nhận'
        ];
    }
    
    /**
     * Verify transaction trên blockchain thật (Etherscan API)
     */
    private function verifyTransactionOnBlockchain($transactionHash, $network = 'sepolia') {
        $apiKey = defined('ETHERSCAN_API_KEY') ? ETHERSCAN_API_KEY : (getenv('ETHERSCAN_API_KEY') ?: '');
        if (empty($apiKey)) {
            return ['verified' => false, 'message' => 'Etherscan API key chưa được cấu hình'];
        }
        
        // Xác định network từ config hoặc detect từ transaction hash
        // Nếu transaction hash bắt đầu bằng 0x và có 66 ký tự, có thể là Ethereum
        $apiUrl = $network === 'sepolia' 
            ? 'https://api-sepolia.etherscan.io/api'
            : ($network === 'mainnet' 
                ? 'https://api.etherscan.io/api'
                : 'https://api-sepolia.etherscan.io/api'); // Default to Sepolia for testnet
        
        $url = $apiUrl . '?module=proxy&action=eth_getTransactionByHash&txhash=' . urlencode($transactionHash) . '&apikey=' . $apiKey;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($curlError) {
            error_log("Etherscan API Error: {$curlError}");
            return [
                'verified' => false,
                'message' => 'Lỗi kết nối đến Etherscan: ' . $curlError
            ];
        }
        
        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            if ($data && isset($data['result'])) {
                if ($data['result'] !== null && !empty($data['result'])) {
                    // Transaction tồn tại trên blockchain
                    // Kiểm tra xem transaction đã được confirm chưa
                    $tx = $data['result'];
                    $blockNumber = isset($tx['blockNumber']) ? $tx['blockNumber'] : null;
                    
                    return [
                        'verified' => true,
                        'transaction' => $tx,
                        'confirmed' => !empty($blockNumber),
                        'block_number' => $blockNumber
                    ];
                } else {
                    // Transaction chưa có trên blockchain (có thể đang pending)
                    return [
                        'verified' => false,
                        'message' => 'Transaction chưa được ghi trên blockchain (có thể đang pending)'
                    ];
                }
            } else if (isset($data['message']) && $data['message'] === 'NOTOK') {
                return [
                    'verified' => false,
                    'message' => $data['result'] ?? 'Lỗi từ Etherscan API'
                ];
            }
        }
        
        return [
            'verified' => false,
            'message' => 'Không thể verify trên blockchain (HTTP ' . $httpCode . ')'
        ];
    }
    
    /**
     * Lấy Etherscan URL để xem transaction
     * @param string $transactionHash
     * @param string $network Network (sepolia, mainnet, goerli)
     * @return string URL
     */
    public static function getEtherscanUrl($transactionHash, $network = 'sepolia') {
        $baseUrls = [
            'sepolia' => 'https://sepolia.etherscan.io/tx/',
            'mainnet' => 'https://etherscan.io/tx/',
            'goerli' => 'https://goerli.etherscan.io/tx/',
            'polygon' => 'https://polygonscan.com/tx/',
            'bsc' => 'https://bscscan.com/tx/'
        ];
        
        $baseUrl = $baseUrls[$network] ?? $baseUrls['sepolia'];
        return $baseUrl . $transactionHash;
    }
    
    /**
     * Detect network từ transaction hash hoặc config
     * @return string Network name
     */
    public static function detectNetwork() {
        // Có thể detect từ chain ID hoặc config
        // Tạm thời dùng Sepolia cho testnet
        $isTestMode = defined('METAMASK_TEST_MODE') && METAMASK_TEST_MODE === 'true';
        return $isTestMode ? 'sepolia' : 'sepolia'; // Default to Sepolia for now
    }
    
    /**
     * Lấy thống kê blockchain transactions
     * @return array Stats
     */
    public static function getBlockchainStats() {
        $db = new Database();
        
        // Tổng số transactions
        $db->query('SELECT COUNT(*) as total FROM blockchain_transactions');
        $total = $db->single()->total ?? 0;
        
        // Tổng số tiền
        $db->query('SELECT SUM(amount) as total_amount FROM blockchain_transactions WHERE status = "confirmed"');
        $totalAmount = $db->single()->total_amount ?? 0;
        
        // Transactions theo status
        $db->query('SELECT status, COUNT(*) as count FROM blockchain_transactions GROUP BY status');
        $byStatus = $db->resultSet();
        $statusCounts = [];
        foreach ($byStatus as $row) {
            $statusCounts[$row->status] = $row->count;
        }
        
        // Transactions theo tháng
        $db->query('SELECT DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count 
                   FROM blockchain_transactions 
                   GROUP BY month 
                   ORDER BY month DESC 
                   LIMIT 12');
        $byMonth = $db->resultSet();
        
        return [
            'total_transactions' => $total,
            'total_amount' => $totalAmount,
            'status_counts' => $statusCounts,
            'by_month' => $byMonth
        ];
    }
}

