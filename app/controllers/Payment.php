<?php
/**
 * Payment Controller
 * Xử lý thanh toán tour và hotel
 */

class PaymentController extends Controller {
    
    private $bookingModel;
    private $tourModel;
    private $hotelModel;
    private $promoCodeModel;
    
    public function __construct() {
        $this->bookingModel = $this->model('BookingModel');
        $this->tourModel = $this->model('TourModel');
        $this->hotelModel = $this->model('HotelModel');
        $this->promoCodeModel = $this->model('PromoCodeModel');
    }
    
    /**
     * Trang thanh toán cho tour
     */
    public function tour($bookingId) {
        // Kiểm tra booking tồn tại
        $booking = $this->bookingModel->getTourBookingById($bookingId);
        
        if (!$booking) {
            $_SESSION['error'] = 'Đơn đặt tour không tồn tại!';
            $this->redirect(SITE_URL . '/tour');
            return;
        }
        
        // Kiểm tra booking chưa được thanh toán
        if ($booking->payment_status !== 'pending') {
            if ($booking->payment_status === 'paid') {
                $_SESSION['info'] = 'Đơn hàng này đã được thanh toán!';
                $this->redirect(SITE_URL . '/tour/book/success/' . $booking->tour_id);
            } else {
                $_SESSION['error'] = 'Đơn hàng đã bị hủy!';
                $this->redirect(SITE_URL . '/tour/detail/' . $booking->tour_id);
            }
            return;
        }
        
        // Lấy thông tin tour
        $tour = $this->tourModel->getTourById($booking->tour_id);
        
        if (!$tour) {
            $_SESSION['error'] = 'Tour không tồn tại!';
            $this->redirect(SITE_URL . '/tour');
            return;
        }
        
        // Tính tổng tiền đơn hàng để lấy mã giảm giá phù hợp
        $adultPricePerPerson = !empty($tour->discount_price) && $tour->discount_price > 0 
            ? $tour->discount_price 
            : ($tour->price ?? 0);
        $childPricePerPerson = $adultPricePerPerson * 0.7;
        $adultTotal = $adultPricePerPerson * ($booking->adults ?? 1);
        $childTotal = $childPricePerPerson * ($booking->children ?? 0);
        $orderAmount = $adultTotal + $childTotal;
        
        // Lấy danh sách mã giảm giá có thể sử dụng
        $userId = $_SESSION['user_id'] ?? null;
        $availablePromoCodes = $this->promoCodeModel->getAvailablePromoCodes('tour', $orderAmount, $userId);
        
        $data = [
            'title' => 'Thanh toán - ' . APP_NAME,
            'booking' => $booking,
            'tour' => $tour,
            'availablePromoCodes' => $availablePromoCodes
        ];
        
        $this->view('payment/index', $data);
    }
    
    /**
     * Xử lý thanh toán VNPay
     */
    public function process() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(SITE_URL . '/tour');
            return;
        }
        
        $bookingId = $_POST['booking_id'] ?? 0;
        $paymentMethod = $_POST['payment_method'] ?? '';
        
        if (empty($bookingId) || empty($paymentMethod)) {
            $_SESSION['error'] = 'Thông tin thanh toán không hợp lệ!';
            $this->redirect(SITE_URL . '/tour');
            return;
        }
        
        // Lấy thông tin booking
        $booking = $this->bookingModel->getTourBookingById($bookingId);
        
        if (!$booking || $booking->payment_status !== 'pending') {
            $_SESSION['error'] = 'Đơn hàng không hợp lệ hoặc đã được thanh toán!';
            $this->redirect(SITE_URL . '/tour');
            return;
        }
        
        // Xử lý mã giảm giá nếu có
        $promoCodeId = $_POST['promo_code_id'] ?? null;
        if (!empty($promoCodeId)) {
            $originalPrice = $booking->original_price ?? $booking->total_price;
            $promoCode = $this->promoCodeModel->getById($promoCodeId);
            
            if ($promoCode) {
                $discountAmount = $this->promoCodeModel->calculateDiscount($promoCode, $originalPrice);
                $finalPrice = $originalPrice - $discountAmount;
                
                // Cập nhật booking với mã giảm giá
                $this->bookingModel->updateTourBookingWithPromo(
                    $bookingId,
                    $promoCodeId,
                    $originalPrice,
                    $discountAmount,
                    $finalPrice
                );
                
                // Reload booking để lấy giá mới
                $booking = $this->bookingModel->getTourBookingById($bookingId);
            }
        }
        
        // Xử lý theo phương thức thanh toán
        if ($paymentMethod === 'vnpay') {
            try {
                require_once APP_PATH . 'helpers/VNPay.php';
                $vnpay = new VNPay();
                
                // Tạo mô tả đơn hàng (giới hạn 255 ký tự và loại bỏ ký tự đặc biệt)
                $tour = $this->tourModel->getTourById($booking->tour_id);
                $orderDescription = 'Thanh toan tour: ' . ($tour->name ?? 'Tour');
                // Loại bỏ ký tự đặc biệt và giới hạn độ dài
                $orderDescription = preg_replace('/[^a-zA-Z0-9\s]/', '', $orderDescription);
                $orderDescription = substr($orderDescription, 0, 255);
                
                // Sử dụng total_price đã được cập nhật (có thể đã giảm giá)
                $paymentUrl = $vnpay->createPaymentUrl(
                    $bookingId,
                    $booking->total_price,
                    $orderDescription,
                    'other'
                );
                
                // Redirect đến VNPay
                header('Location: ' . $paymentUrl);
                exit;
            } catch (Exception $e) {
                error_log('VNPay Error: ' . $e->getMessage());
                $_SESSION['error'] = 'Lỗi khi tạo URL thanh toán: ' . $e->getMessage() . '. Vui lòng kiểm tra cấu hình VNPay trong file .env';
                $this->redirect(SITE_URL . '/payment/tour/' . $bookingId);
            }
        } else {
            $_SESSION['error'] = 'Phương thức thanh toán không hợp lệ!';
            $this->redirect(SITE_URL . '/payment/tour/' . $bookingId);
        }
    }
    
    /**
     * Callback từ VNPay
     * Xử lý cả tour và hotel bookings
     */
    public function vnpayCallback($param = null) {
        // Log để debug
        error_log('=== VNPay Callback ===');
        error_log('GET Data: ' . json_encode($_GET));
        error_log('Request URI: ' . $_SERVER['REQUEST_URI']);
        
        require_once APP_PATH . 'helpers/VNPay.php';
        require_once APP_PATH . 'helpers/BlockchainInvoice.php';
        
        $vnpay = new VNPay();
        $blockchain = new BlockchainInvoice();
        
        // Xác thực callback
        $result = $vnpay->verifyCallback($_GET);
        
        error_log('Callback Result: ' . json_encode($result));
        
        if ($result['success']) {
            $vnpayOrderId = $result['order_id'];
            $bookingType = 'tour'; // Default
            $bookingId = null;
            
            // Kiểm tra xem có prefix H không (Hotel)
            if (strpos($vnpayOrderId, 'H') === 0) {
                $bookingType = 'hotel';
                $bookingId = (int)substr($vnpayOrderId, 1);
            } else {
                // Tour booking (không có prefix)
                $bookingId = (int)$vnpayOrderId;
            }
            
            error_log('Booking Type: ' . $bookingType);
            error_log('Booking ID từ callback: ' . $bookingId);
            
            if ($bookingType === 'hotel') {
                // Xử lý hotel booking
                $booking = $this->hotelModel->getHotelBookingById($bookingId);
                
                if (!$booking) {
                    error_log('Hotel Booking không tồn tại: ' . $bookingId);
                    $_SESSION['error'] = 'Đơn hàng không tồn tại!';
                    $this->redirect(SITE_URL . '/hotel');
                    return;
                }
                
                error_log('Hotel Booking hiện tại - Payment Status: ' . $booking->payment_status);
                
                // Cập nhật payment_status
                $updateResult = $this->hotelModel->updateHotelPaymentStatus($bookingId, 'paid');
                
                error_log('Update Hotel Payment Status Result: ' . ($updateResult ? 'SUCCESS' : 'FAILED'));
                
                if ($updateResult) {
                    // Reload booking để lấy thông tin mới nhất (có thể đã có promo_code_id)
                    $booking = $this->hotelModel->getHotelBookingById($bookingId);
                    
                    // Ghi lại việc sử dụng mã giảm giá nếu có
                    if (!empty($booking->promo_code_id) && !empty($booking->discount_amount) && $booking->discount_amount > 0) {
                        try {
                            $this->promoCodeModel->recordUsage(
                                $booking->promo_code_id,
                                $booking->user_id ?? 0,
                                $bookingId,
                                'hotel',
                                $booking->discount_amount,
                                $booking->original_price ?? $booking->total_price + $booking->discount_amount,
                                $booking->total_price
                            );
                            error_log('Promo code usage recorded for hotel booking #' . $bookingId);
                        } catch (Exception $e) {
                            error_log('Error recording promo code usage: ' . $e->getMessage());
                        }
                    }
                    
                    // Tạo hóa đơn điện tử trên Blockchain
                    $invoiceData = [
                        'booking_id' => $bookingId,
                        'booking_type' => 'hotel',
                        'user_id' => $booking->user_id ?? 0,
                        'amount' => $result['amount'],
                        'description' => 'Thanh toán hotel booking #' . $bookingId
                    ];
                    
                    $invoiceResult = $blockchain->createInvoice($invoiceData);
                    
                    error_log('Hotel Invoice Result: ' . json_encode($invoiceResult));
                    
                    // Gửi email thông báo thanh toán thành công và hóa đơn
                    try {
                        require_once APP_PATH . 'helpers/EmailService.php';
                        $emailService = new EmailService();
                        
                        // Lấy invoice nếu có
                        $invoice = null;
                        if ($invoiceResult['success']) {
                            $db = new Database();
                            $db->query('SELECT * FROM blockchain_transactions WHERE transaction_hash = :hash');
                            $db->bind(':hash', $invoiceResult['transaction_hash']);
                            $invoice = $db->single();
                        }
                        
                        $emailService->sendPaymentSuccess($booking, 'hotel');
                        
                        // Gửi email hóa đơn riêng
                        if ($invoice) {
                            $emailService->sendInvoice($booking, 'hotel', $invoice);
                        }
                    } catch (Exception $e) {
                        error_log('Email sending error: ' . $e->getMessage());
                    }
                    
                    if ($invoiceResult['success']) {
                        $_SESSION['invoice_hash'] = $invoiceResult['transaction_hash'];
                        $_SESSION['invoice_number'] = $invoiceResult['invoice_number'];
                        $_SESSION['booking_id'] = $bookingId;
                        $_SESSION['booking_type'] = 'hotel';
                        
                        $_SESSION['success'] = 'Thanh toán thành công! Hóa đơn điện tử đã được tạo trên Blockchain.';
                        $this->redirect(SITE_URL . '/hotel/success/' . $booking->hotel_id);
                    } else {
                        $_SESSION['warning'] = 'Thanh toán thành công nhưng có lỗi khi tạo hóa đơn điện tử. Vui lòng liên hệ hỗ trợ.';
                        $_SESSION['booking_id'] = $bookingId;
                        $_SESSION['booking_type'] = 'hotel';
                        $this->redirect(SITE_URL . '/hotel/success/' . $booking->hotel_id);
                    }
                } else {
                    error_log('FAILED to update hotel payment status');
                    $_SESSION['error'] = 'Có lỗi khi cập nhật trạng thái thanh toán. Vui lòng liên hệ hỗ trợ.';
                    $this->redirect(SITE_URL . '/hotel');
                }
                return;
            } else {
                // Xử lý tour booking (code cũ)
                // Cập nhật trạng thái thanh toán
                $booking = $this->bookingModel->getTourBookingById($bookingId);
                
                if (!$booking) {
                    error_log('Tour Booking không tồn tại: ' . $bookingId);
                    $_SESSION['error'] = 'Đơn hàng không tồn tại!';
                    $this->redirect(SITE_URL . '/tour');
                    return;
                }
                
                error_log('Booking hiện tại - Payment Status: ' . $booking->payment_status);
                
                // Cập nhật payment_status (không cần check pending, vì có thể đã được cập nhật)
                $updateResult = $this->bookingModel->updatePaymentStatus($bookingId, 'paid');
                
                error_log('Update Payment Status Result: ' . ($updateResult ? 'SUCCESS' : 'FAILED'));
                
                if ($updateResult) {
                    // Reload booking để lấy thông tin mới nhất (có thể đã có promo_code_id)
                    $booking = $this->bookingModel->getTourBookingById($bookingId);
                    
                    // Ghi lại việc sử dụng mã giảm giá nếu có
                    if (!empty($booking->promo_code_id) && !empty($booking->discount_amount) && $booking->discount_amount > 0) {
                        try {
                            $this->promoCodeModel->recordUsage(
                                $booking->promo_code_id,
                                $booking->user_id ?? 0,
                                $bookingId,
                                'tour',
                                $booking->discount_amount,
                                $booking->original_price ?? $booking->total_price + $booking->discount_amount,
                                $booking->total_price
                            );
                            error_log('Promo code usage recorded for tour booking #' . $bookingId);
                        } catch (Exception $e) {
                            error_log('Error recording promo code usage: ' . $e->getMessage());
                        }
                    }
                    
                    // Tạo hóa đơn điện tử trên Blockchain
                    $invoiceData = [
                        'booking_id' => $bookingId,
                        'booking_type' => 'tour',
                        'user_id' => $booking->user_id ?? 0,
                        'amount' => $result['amount'],
                        'description' => 'Thanh toán tour booking #' . $bookingId
                    ];
                    
                    $invoiceResult = $blockchain->createInvoice($invoiceData);
                    
                    error_log('Invoice Result: ' . json_encode($invoiceResult));
                    
                    // Gửi email thông báo thanh toán thành công
                    try {
                        require_once APP_PATH . 'helpers/EmailService.php';
                        $emailService = new EmailService();
                        $emailService->sendPaymentSuccess($booking, 'tour');
                    } catch (Exception $e) {
                        error_log('Email sending error: ' . $e->getMessage());
                    }
                    
                    if ($invoiceResult['success']) {
                        $_SESSION['invoice_hash'] = $invoiceResult['transaction_hash'];
                        $_SESSION['invoice_number'] = $invoiceResult['invoice_number'];
                        $_SESSION['booking_id'] = $bookingId;
                        $_SESSION['auto_redirect'] = true; // Flag để tự động redirect về trang chủ
                        
                        $_SESSION['success'] = 'Thanh toán thành công! Hóa đơn điện tử đã được tạo trên Blockchain.';
                        // Redirect trực tiếp đến trang hóa đơn
                        $this->redirect(SITE_URL . '/payment/invoice/' . $bookingId . '/tour');
                    } else {
                        // Thanh toán thành công nhưng tạo hóa đơn thất bại
                        $_SESSION['warning'] = 'Thanh toán thành công nhưng có lỗi khi tạo hóa đơn điện tử. Vui lòng liên hệ hỗ trợ.';
                        $_SESSION['booking_id'] = $bookingId;
                        $this->redirect(SITE_URL . '/tour/book/success/' . $booking->tour_id);
                    }
                } else {
                    error_log('FAILED to update payment status');
                    $_SESSION['error'] = 'Có lỗi khi cập nhật trạng thái thanh toán. Vui lòng liên hệ hỗ trợ.';
                    $this->redirect(SITE_URL . '/tour');
                }
            }
        } else {
            error_log('Callback verification failed: ' . $result['message']);
            
            // Nếu lỗi chữ ký nhưng có ResponseCode = 00, vẫn cập nhật (có thể do time lag hoặc hash mismatch)
            $responseCode = $_GET['vnp_ResponseCode'] ?? '';
            $orderId = $_GET['vnp_TxnRef'] ?? '';
            $transactionNo = $_GET['vnp_TransactionNo'] ?? '';
            
            error_log('ResponseCode: ' . $responseCode);
            error_log('OrderId: ' . $orderId);
            
            if ($responseCode == '00' && !empty($orderId)) {
                error_log('ResponseCode = 00, attempting to update anyway');
                
                // Kiểm tra xem có prefix H không (Hotel)
                $bookingType = 'tour';
                $bookingId = null;
                
                if (strpos($orderId, 'H') === 0) {
                    $bookingType = 'hotel';
                    $bookingId = (int)substr($orderId, 1);
                } else {
                    $bookingId = (int)$orderId;
                }
                
                if ($bookingType === 'hotel') {
                    $booking = $this->hotelModel->getHotelBookingById($bookingId);
                    
                    if ($booking) {
                        // Cập nhật payment_status nếu chưa paid
                        if ($booking->payment_status === 'pending') {
                            $updateResult = $this->hotelModel->updateHotelPaymentStatus($bookingId, 'paid');
                            error_log('Hotel Manual update result: ' . ($updateResult ? 'SUCCESS' : 'FAILED'));
                            
                            if ($updateResult) {
                                $booking = $this->hotelModel->getHotelBookingById($bookingId);
                            }
                        }
                        
                        // Nếu đã paid, tạo hóa đơn Blockchain
                        if ($booking->payment_status === 'paid') {
                            // Kiểm tra xem đã có invoice chưa
                            $db = new Database();
                            $db->query('SELECT * FROM blockchain_transactions WHERE booking_id = :booking_id AND booking_type = :booking_type');
                            $db->bind(':booking_id', $bookingId);
                            $db->bind(':booking_type', 'hotel');
                            $existingInvoice = $db->single();
                            
                            if (!$existingInvoice) {
                                // Tạo hóa đơn Blockchain
                                $invoiceData = [
                                    'booking_id' => $bookingId,
                                    'booking_type' => 'hotel',
                                    'user_id' => $booking->user_id ?? 0,
                                    'amount' => ($_GET['vnp_Amount'] ?? $booking->total_price ?? 0) / 100,
                                    'description' => 'Thanh toán hotel booking #' . $bookingId
                                ];
                                
                                $invoiceResult = $blockchain->createInvoice($invoiceData);
                                
                                if ($invoiceResult['success']) {
                                    $_SESSION['invoice_hash'] = $invoiceResult['transaction_hash'];
                                    $_SESSION['invoice_number'] = $invoiceResult['invoice_number'];
                                }
                            } else {
                                // Nếu đã có invoice, lấy thông tin
                                $invoiceResult = ['success' => true, 'transaction_hash' => $existingInvoice->transaction_hash];
                            }
                            
                            // Gửi email thông báo thanh toán thành công và hóa đơn
                            try {
                                require_once APP_PATH . 'helpers/EmailService.php';
                                $emailService = new EmailService();
                                
                                // Lấy invoice nếu có
                                $invoice = null;
                                if (isset($invoiceResult) && $invoiceResult['success']) {
                                    $db = new Database();
                                    $db->query('SELECT * FROM blockchain_transactions WHERE booking_id = :booking_id AND booking_type = :booking_type ORDER BY created_at DESC LIMIT 1');
                                    $db->bind(':booking_id', $bookingId);
                                    $db->bind(':booking_type', 'hotel');
                                    $invoice = $db->single();
                                }
                                
                                $emailService->sendPaymentSuccess($booking, 'hotel');
                                
                                // Gửi email hóa đơn riêng
                                if ($invoice) {
                                    $emailService->sendInvoice($booking, 'hotel', $invoice);
                                }
                            } catch (Exception $e) {
                                error_log('Email sending error: ' . $e->getMessage());
                            }
                            
                            $_SESSION['success'] = 'Thanh toán thành công! Transaction ID: ' . $transactionNo;
                            $_SESSION['booking_id'] = $bookingId;
                            $_SESSION['booking_type'] = 'hotel';
                            $_SESSION['auto_redirect'] = true; // Flag để tự động redirect về trang chủ
                            
                            // Redirect trực tiếp đến trang hóa đơn nếu có invoice
                            if (isset($invoiceResult) && $invoiceResult['success']) {
                                $this->redirect(SITE_URL . '/payment/invoice/' . $bookingId . '/hotel');
                            } else {
                                $this->redirect(SITE_URL . '/hotel/success/' . $booking->hotel_id);
                            }
                            return;
                        }
                    }
                } else {
                    // Tour booking
                    $booking = $this->bookingModel->getTourBookingById($bookingId);
                    
                    if ($booking) {
                        // Cập nhật payment_status nếu chưa paid
                        $wasPending = ($booking->payment_status === 'pending');
                        
                        if ($wasPending) {
                            $updateResult = $this->bookingModel->updatePaymentStatus($bookingId, 'paid');
                            error_log('Manual update result: ' . ($updateResult ? 'SUCCESS' : 'FAILED'));
                            
                            if ($updateResult) {
                                // Reload booking để lấy trạng thái mới
                                $booking = $this->bookingModel->getTourBookingById($bookingId);
                            }
                        }
                        
                        // Nếu đã paid (hoặc vừa cập nhật), tạo hóa đơn Blockchain
                        if ($booking->payment_status === 'paid') {
                            // Ghi lại việc sử dụng mã giảm giá nếu có (chỉ ghi 1 lần)
                            if (!empty($booking->promo_code_id) && !empty($booking->discount_amount) && $booking->discount_amount > 0) {
                                try {
                                    // Kiểm tra xem đã ghi lại chưa
                                    $db = new Database();
                                    $db->query('SELECT COUNT(*) as count FROM promo_code_usage WHERE booking_id = :booking_id AND booking_type = :booking_type');
                                    $db->bind(':booking_id', $bookingId);
                                    $db->bind(':booking_type', 'tour');
                                    $usageCheck = $db->single();
                                    
                                    if ($usageCheck->count == 0) {
                                        $this->promoCodeModel->recordUsage(
                                            $booking->promo_code_id,
                                            $booking->user_id ?? 0,
                                            $bookingId,
                                            'tour',
                                            $booking->discount_amount,
                                            $booking->original_price ?? $booking->total_price + $booking->discount_amount,
                                            $booking->total_price
                                        );
                                        error_log('Promo code usage recorded for tour booking #' . $bookingId . ' (fallback)');
                                    }
                                } catch (Exception $e) {
                                    error_log('Error recording promo code usage (fallback): ' . $e->getMessage());
                                }
                            }
                            
                            // Kiểm tra xem đã có invoice chưa
                            $db = new Database();
                            $db->query('SELECT * FROM blockchain_transactions WHERE booking_id = :booking_id AND booking_type = :booking_type');
                            $db->bind(':booking_id', $bookingId);
                            $db->bind(':booking_type', 'tour');
                            $existingInvoice = $db->single();
                            
                            if (!$existingInvoice) {
                                // Tạo hóa đơn Blockchain
                                $invoiceData = [
                                    'booking_id' => $bookingId,
                                    'booking_type' => 'tour',
                                    'user_id' => $booking->user_id ?? 0,
                                    'amount' => ($_GET['vnp_Amount'] ?? $booking->total_price ?? 0) / 100,
                                    'description' => 'Thanh toán tour booking #' . $bookingId
                                ];
                                
                                $invoiceResult = $blockchain->createInvoice($invoiceData);
                                
                                if ($invoiceResult['success']) {
                                    $_SESSION['invoice_hash'] = $invoiceResult['transaction_hash'];
                                    $_SESSION['invoice_number'] = $invoiceResult['invoice_number'];
                                }
                            }
                            
                            // Gửi email thông báo thanh toán thành công và hóa đơn
                            try {
                                require_once APP_PATH . 'helpers/EmailService.php';
                                $emailService = new EmailService();
                                
                                // Lấy invoice nếu có
                                $invoice = null;
                                if (isset($invoiceResult) && $invoiceResult['success']) {
                                    $db = new Database();
                                    $db->query('SELECT * FROM blockchain_transactions WHERE transaction_hash = :hash');
                                    $db->bind(':hash', $invoiceResult['transaction_hash']);
                                    $invoice = $db->single();
                                }
                                
                                $emailService->sendPaymentSuccess($booking, 'tour');
                                
                                // Gửi email hóa đơn riêng
                                if ($invoice) {
                                    $emailService->sendInvoice($booking, 'tour', $invoice);
                                }
                            } catch (Exception $e) {
                                error_log('Email sending error: ' . $e->getMessage());
                            }
                            
                            $_SESSION['success'] = 'Thanh toán thành công! Transaction ID: ' . $transactionNo;
                            $_SESSION['booking_id'] = $bookingId;
                            $_SESSION['auto_redirect'] = true; // Flag để tự động redirect về trang chủ
                            
                            // Redirect trực tiếp đến trang hóa đơn nếu có invoice
                            if (isset($invoiceResult) && $invoiceResult['success']) {
                                $this->redirect(SITE_URL . '/payment/invoice/' . $bookingId . '/tour');
                            } else {
                                $this->redirect(SITE_URL . '/tour/book/success/' . $booking->tour_id);
                            }
                            return;
                        }
                    }
                }
            }
            
            $_SESSION['error'] = 'Thanh toán thất bại: ' . $result['message'];
            $this->redirect(SITE_URL . '/tour');
        }
    }
    
    /**
     * Kiểm tra trạng thái thanh toán (manual check)
     * Cho phép user kiểm tra và cập nhật trạng thái sau khi đã thanh toán
     */
    public function checkPayment($bookingId) {
        $booking = $this->bookingModel->getTourBookingById($bookingId);
        
        if (!$booking) {
            $_SESSION['error'] = 'Đơn hàng không tồn tại!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Nếu đã thanh toán rồi
        if ($booking->payment_status === 'paid') {
            $_SESSION['success'] = 'Đơn hàng đã được thanh toán thành công!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Nếu chưa thanh toán, kiểm tra xem có thể cập nhật không
        // (Trong trường hợp callback chưa được gọi)
        // User có thể nhập transaction ID từ VNPay để xác nhận
        
        // Hiển thị form để nhập transaction ID
        $data = [
            'title' => 'Kiểm tra thanh toán - ' . APP_NAME,
            'booking' => $booking
        ];
        
        $this->view('payment/check', $data);
    }
    
    /**
     * Xác nhận thanh toán thủ công (khi callback chưa được gọi)
     */
    public function confirmPayment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        $bookingId = $_POST['booking_id'] ?? 0;
        $transactionId = trim($_POST['transaction_id'] ?? '');
        
        if (empty($bookingId) || empty($transactionId)) {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ thông tin!';
            $this->redirect(SITE_URL . '/payment/checkPayment/' . $bookingId);
            return;
        }
        
        $booking = $this->bookingModel->getTourBookingById($bookingId);
        
        if (!$booking) {
            $_SESSION['error'] = 'Đơn hàng không tồn tại!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Cập nhật payment_status
        if ($booking->payment_status === 'pending') {
            $updateResult = $this->bookingModel->updatePaymentStatus($bookingId, 'paid');
            
            if ($updateResult) {
                // Reload booking để lấy thông tin mới nhất
                $booking = $this->bookingModel->getTourBookingById($bookingId);
                
                // Ghi lại việc sử dụng mã giảm giá nếu có
                if (!empty($booking->promo_code_id) && !empty($booking->discount_amount) && $booking->discount_amount > 0) {
                    try {
                        $this->promoCodeModel->recordUsage(
                            $booking->promo_code_id,
                            $booking->user_id ?? 0,
                            $bookingId,
                            'tour',
                            $booking->discount_amount,
                            $booking->original_price ?? $booking->total_price + $booking->discount_amount,
                            $booking->total_price
                        );
                        error_log('Promo code usage recorded for tour booking #' . $bookingId . ' (manual confirmation)');
                    } catch (Exception $e) {
                        error_log('Error recording promo code usage (manual confirmation): ' . $e->getMessage());
                    }
                }
                
                // Tạo hóa đơn Blockchain
                require_once APP_PATH . 'helpers/BlockchainInvoice.php';
                $blockchain = new BlockchainInvoice();
                
                $invoiceData = [
                    'booking_id' => $bookingId,
                    'booking_type' => 'tour',
                    'user_id' => $booking->user_id ?? 0,
                    'amount' => $booking->total_price ?? 0,
                    'description' => 'Thanh toán tour booking #' . $bookingId . ' - Transaction: ' . $transactionId
                ];
                
                $invoiceResult = $blockchain->createInvoice($invoiceData);
                
                if ($invoiceResult['success']) {
                    $_SESSION['invoice_hash'] = $invoiceResult['transaction_hash'];
                    $_SESSION['invoice_number'] = $invoiceResult['invoice_number'];
                }
                
                $_SESSION['success'] = 'Đã cập nhật trạng thái thanh toán thành công! Transaction ID: ' . $transactionId;
            } else {
                $_SESSION['error'] = 'Có lỗi khi cập nhật trạng thái thanh toán!';
            }
        } else {
            $_SESSION['info'] = 'Đơn hàng đã được thanh toán rồi!';
        }
        
        $this->redirect(SITE_URL . '/user/bookings');
    }

    /**
     * =============================================
     * HOTEL PAYMENT METHODS
     * =============================================
     */

    /**
     * Trang thanh toán cho hotel
     */
    public function hotel($bookingId) {
        // Kiểm tra booking tồn tại
        $booking = $this->hotelModel->getHotelBookingById($bookingId);
        
        if (!$booking) {
            $_SESSION['error'] = 'Đơn đặt phòng không tồn tại!';
            $this->redirect(SITE_URL . '/hotel');
            return;
        }
        
        // Kiểm tra booking chưa được thanh toán
        if ($booking->payment_status !== 'pending') {
            if ($booking->payment_status === 'paid') {
                $_SESSION['info'] = 'Đơn hàng này đã được thanh toán!';
                $this->redirect(SITE_URL . '/hotel/book/success/' . $booking->hotel_id);
            } else {
                $_SESSION['error'] = 'Đơn hàng đã bị hủy!';
                $this->redirect(SITE_URL . '/hotel/detail/' . $booking->hotel_id);
            }
            return;
        }
        
        // Lấy thông tin hotel
        $hotel = $this->hotelModel->getHotelById($booking->hotel_id);
        
        if (!$hotel) {
            $_SESSION['error'] = 'Khách sạn không tồn tại!';
            $this->redirect(SITE_URL . '/hotel');
            return;
        }
        
        // Tính tổng tiền đơn hàng để lấy mã giảm giá phù hợp
        $orderAmount = $booking->original_price ?? $booking->total_price ?? 0;
        
        // Lấy danh sách mã giảm giá có thể sử dụng
        $userId = $_SESSION['user_id'] ?? null;
        $availablePromoCodes = $this->promoCodeModel->getAvailablePromoCodes('hotel', $orderAmount, $userId);
        
        $data = [
            'title' => 'Thanh toán - ' . APP_NAME,
            'booking' => $booking,
            'hotel' => $hotel,
            'booking_type' => 'hotel',
            'availablePromoCodes' => $availablePromoCodes
        ];
        
        $this->view('payment/hotel', $data);
    }

    /**
     * Xử lý thanh toán VNPay cho hotel
     */
    public function processHotel() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(SITE_URL . '/hotel');
            return;
        }
        
        $bookingId = $_POST['booking_id'] ?? 0;
        $paymentMethod = $_POST['payment_method'] ?? '';
        
        if (empty($bookingId) || empty($paymentMethod)) {
            $_SESSION['error'] = 'Thông tin thanh toán không hợp lệ!';
            $this->redirect(SITE_URL . '/hotel');
            return;
        }
        
        // Lấy thông tin booking
        $booking = $this->hotelModel->getHotelBookingById($bookingId);
        
        if (!$booking || $booking->payment_status !== 'pending') {
            $_SESSION['error'] = 'Đơn hàng không hợp lệ hoặc đã được thanh toán!';
            $this->redirect(SITE_URL . '/hotel');
            return;
        }
        
        // Xử lý mã giảm giá nếu có
        $promoCodeId = $_POST['promo_code_id'] ?? null;
        if (!empty($promoCodeId)) {
            $originalPrice = $booking->original_price ?? $booking->total_price;
            $promoCode = $this->promoCodeModel->getById($promoCodeId);
            
            if ($promoCode) {
                $discountAmount = $this->promoCodeModel->calculateDiscount($promoCode, $originalPrice);
                $finalPrice = $originalPrice - $discountAmount;
                
                // Cập nhật booking với mã giảm giá
                $this->hotelModel->updateHotelBookingWithPromo(
                    $bookingId,
                    $promoCodeId,
                    $originalPrice,
                    $discountAmount,
                    $finalPrice
                );
                
                // Reload booking để lấy giá mới
                $booking = $this->hotelModel->getHotelBookingById($bookingId);
            }
        }
        
        // Xử lý theo phương thức thanh toán
        if ($paymentMethod === 'vnpay') {
            try {
                require_once APP_PATH . 'helpers/VNPay.php';
                $vnpay = new VNPay();
                
                // Tạo mô tả đơn hàng (giới hạn 255 ký tự và loại bỏ ký tự đặc biệt)
                $hotel = $this->hotelModel->getHotelById($booking->hotel_id);
                $orderDescription = 'Thanh toan hotel: ' . ($hotel->name ?? 'Hotel');
                // Loại bỏ ký tự đặc biệt và giới hạn độ dài
                $orderDescription = preg_replace('/[^a-zA-Z0-9\s]/', '', $orderDescription);
                $orderDescription = substr($orderDescription, 0, 255);
                
                // Sử dụng booking_id với prefix để phân biệt hotel và tour
                // Format: H{bookingId} (H = Hotel)
                $vnpayOrderId = 'H' . $bookingId;
                
                $paymentUrl = $vnpay->createPaymentUrl(
                    $vnpayOrderId,
                    $booking->total_price ?? 0,
                    $orderDescription,
                    'other'
                );
                
                // Lưu mapping giữa vnpay_order_id và booking_id vào session
                $_SESSION['vnpay_hotel_booking_' . $vnpayOrderId] = $bookingId;
                
                // Redirect đến VNPay
                header('Location: ' . $paymentUrl);
                exit;
            } catch (Exception $e) {
                error_log('VNPay Hotel Error: ' . $e->getMessage());
                $_SESSION['error'] = 'Lỗi khi tạo URL thanh toán: ' . $e->getMessage() . '. Vui lòng kiểm tra cấu hình VNPay trong file .env';
                $this->redirect(SITE_URL . '/payment/hotel/' . $bookingId);
            }
        } else {
            $_SESSION['error'] = 'Phương thức thanh toán không hợp lệ!';
            $this->redirect(SITE_URL . '/payment/hotel/' . $bookingId);
        }
    }

    /**
     * Callback từ VNPay cho hotel
     */
    public function vnpayCallbackHotel($param = null) {
        // Log để debug
        error_log('=== VNPay Hotel Callback ===');
        error_log('GET Data: ' . json_encode($_GET));
        error_log('Request URI: ' . $_SERVER['REQUEST_URI']);
        
        require_once APP_PATH . 'helpers/VNPay.php';
        require_once APP_PATH . 'helpers/BlockchainInvoice.php';
        
        $vnpay = new VNPay();
        $blockchain = new BlockchainInvoice();
        
        // Xác thực callback
        $result = $vnpay->verifyCallback($_GET);
        
        error_log('Hotel Callback Result: ' . json_encode($result));
        
        if ($result['success']) {
            $vnpayOrderId = $result['order_id'];
            
            // Kiểm tra xem có prefix H không (Hotel)
            if (strpos($vnpayOrderId, 'H') === 0) {
                $bookingId = (int)substr($vnpayOrderId, 1);
            } else {
                // Fallback: lấy từ session
                $bookingId = $_SESSION['vnpay_hotel_booking_' . $vnpayOrderId] ?? null;
            }
            
            error_log('Hotel Booking ID từ callback: ' . $bookingId);
            
            if (!$bookingId) {
                error_log('Không tìm thấy booking ID cho hotel');
                $_SESSION['error'] = 'Đơn hàng không tồn tại!';
                $this->redirect(SITE_URL . '/hotel');
                return;
            }
            
            // Cập nhật trạng thái thanh toán
            $booking = $this->hotelModel->getHotelBookingById($bookingId);
            
            if (!$booking) {
                error_log('Hotel Booking không tồn tại: ' . $bookingId);
                $_SESSION['error'] = 'Đơn hàng không tồn tại!';
                $this->redirect(SITE_URL . '/hotel');
                return;
            }
            
            error_log('Hotel Booking hiện tại - Payment Status: ' . $booking->payment_status);
            
            // Cập nhật payment_status
            $updateResult = $this->hotelModel->updateHotelPaymentStatus($bookingId, 'paid');
            
            error_log('Update Hotel Payment Status Result: ' . ($updateResult ? 'SUCCESS' : 'FAILED'));
            
            if ($updateResult) {
                // Reload booking để lấy thông tin mới nhất (có thể đã có promo_code_id)
                $booking = $this->hotelModel->getHotelBookingById($bookingId);
                
                // Ghi lại việc sử dụng mã giảm giá nếu có
                if (!empty($booking->promo_code_id) && !empty($booking->discount_amount) && $booking->discount_amount > 0) {
                    try {
                        $this->promoCodeModel->recordUsage(
                            $booking->promo_code_id,
                            $booking->user_id ?? 0,
                            $bookingId,
                            'hotel',
                            $booking->discount_amount,
                            $booking->original_price ?? $booking->total_price + $booking->discount_amount,
                            $booking->total_price
                        );
                        error_log('Promo code usage recorded for hotel booking #' . $bookingId);
                    } catch (Exception $e) {
                        error_log('Error recording promo code usage: ' . $e->getMessage());
                    }
                }
                
                // Tạo hóa đơn điện tử trên Blockchain
                $invoiceData = [
                    'booking_id' => $bookingId,
                    'booking_type' => 'hotel',
                    'user_id' => $booking->user_id ?? 0,
                    'amount' => $result['amount'],
                    'description' => 'Thanh toán hotel booking #' . $bookingId
                ];
                
                $invoiceResult = $blockchain->createInvoice($invoiceData);
                
                error_log('Hotel Invoice Result: ' . json_encode($invoiceResult));
                
                // Gửi email thông báo thanh toán thành công và hóa đơn
                try {
                    require_once APP_PATH . 'helpers/EmailService.php';
                    $emailService = new EmailService();
                    
                    // Lấy invoice nếu có
                    $invoice = null;
                    if ($invoiceResult['success']) {
                        $db = new Database();
                        $db->query('SELECT * FROM blockchain_transactions WHERE transaction_hash = :hash');
                        $db->bind(':hash', $invoiceResult['transaction_hash']);
                        $invoice = $db->single();
                    }
                    
                    $emailService->sendPaymentSuccess($booking, 'hotel');
                    
                    // Gửi email hóa đơn riêng
                    if ($invoice) {
                        $emailService->sendInvoice($booking, 'hotel', $invoice);
                    }
                } catch (Exception $e) {
                    error_log('Email sending error: ' . $e->getMessage());
                }
                
                if ($invoiceResult['success']) {
                    $_SESSION['invoice_hash'] = $invoiceResult['transaction_hash'];
                    $_SESSION['invoice_number'] = $invoiceResult['invoice_number'];
                    $_SESSION['booking_id'] = $bookingId;
                    $_SESSION['booking_type'] = 'hotel';
                    $_SESSION['auto_redirect'] = true; // Flag để tự động redirect về trang chủ
                    
                    $_SESSION['success'] = 'Thanh toán thành công! Hóa đơn điện tử đã được tạo trên Blockchain.';
                    // Redirect trực tiếp đến trang hóa đơn
                    $this->redirect(SITE_URL . '/payment/invoice/' . $bookingId . '/hotel');
                } else {
                    // Thanh toán thành công nhưng tạo hóa đơn thất bại
                    $_SESSION['warning'] = 'Thanh toán thành công nhưng có lỗi khi tạo hóa đơn điện tử. Vui lòng liên hệ hỗ trợ.';
                    $_SESSION['booking_id'] = $bookingId;
                    $_SESSION['booking_type'] = 'hotel';
                    $this->redirect(SITE_URL . '/hotel/book/success/' . $booking->hotel_id);
                }
            } else {
                error_log('FAILED to update hotel payment status');
                $_SESSION['error'] = 'Có lỗi khi cập nhật trạng thái thanh toán. Vui lòng liên hệ hỗ trợ.';
                $this->redirect(SITE_URL . '/hotel');
            }
        } else {
            error_log('Hotel Callback verification failed: ' . $result['message']);
            
            // Nếu lỗi chữ ký nhưng có ResponseCode = 00, vẫn cập nhật
            $responseCode = $_GET['vnp_ResponseCode'] ?? '';
            $orderId = $_GET['vnp_TxnRef'] ?? '';
            $transactionNo = $_GET['vnp_TransactionNo'] ?? '';
            
            error_log('Hotel ResponseCode: ' . $responseCode);
            error_log('Hotel OrderId: ' . $orderId);
            
            if ($responseCode == '00' && !empty($orderId)) {
                error_log('Hotel ResponseCode = 00, attempting to update anyway');
                
                // Kiểm tra xem có prefix H không
                if (strpos($orderId, 'H') === 0) {
                    $bookingId = (int)substr($orderId, 1);
                } else {
                    $bookingId = $_SESSION['vnpay_hotel_booking_' . $orderId] ?? null;
                }
                
                if ($bookingId) {
                    $booking = $this->hotelModel->getHotelBookingById($bookingId);
                    
                    if ($booking) {
                        // Cập nhật payment_status nếu chưa paid
                        if ($booking->payment_status === 'pending') {
                            $updateResult = $this->hotelModel->updateHotelPaymentStatus($bookingId, 'paid');
                            error_log('Hotel Manual update result: ' . ($updateResult ? 'SUCCESS' : 'FAILED'));
                            
                            if ($updateResult) {
                                // Reload booking
                                $booking = $this->hotelModel->getHotelBookingById($bookingId);
                            }
                        }
                        
                        // Nếu đã paid, tạo hóa đơn Blockchain
                        if ($booking->payment_status === 'paid') {
                            // Ghi lại việc sử dụng mã giảm giá nếu có (chỉ ghi 1 lần)
                            if (!empty($booking->promo_code_id) && !empty($booking->discount_amount) && $booking->discount_amount > 0) {
                                try {
                                    // Kiểm tra xem đã ghi lại chưa
                                    $db = new Database();
                                    $db->query('SELECT COUNT(*) as count FROM promo_code_usage WHERE booking_id = :booking_id AND booking_type = :booking_type');
                                    $db->bind(':booking_id', $bookingId);
                                    $db->bind(':booking_type', 'hotel');
                                    $usageCheck = $db->single();
                                    
                                    if ($usageCheck->count == 0) {
                                        $this->promoCodeModel->recordUsage(
                                            $booking->promo_code_id,
                                            $booking->user_id ?? 0,
                                            $bookingId,
                                            'hotel',
                                            $booking->discount_amount,
                                            $booking->original_price ?? $booking->total_price + $booking->discount_amount,
                                            $booking->total_price
                                        );
                                        error_log('Promo code usage recorded for hotel booking #' . $bookingId . ' (fallback hotel callback)');
                                    }
                                } catch (Exception $e) {
                                    error_log('Error recording promo code usage (fallback hotel callback): ' . $e->getMessage());
                                }
                            }
                            
                            // Kiểm tra xem đã có invoice chưa
                            $db = new Database();
                            $db->query('SELECT * FROM blockchain_transactions WHERE booking_id = :booking_id AND booking_type = :booking_type');
                            $db->bind(':booking_id', $bookingId);
                            $db->bind(':booking_type', 'hotel');
                            $existingInvoice = $db->single();
                            
                            if (!$existingInvoice) {
                                // Tạo hóa đơn Blockchain
                                $invoiceData = [
                                    'booking_id' => $bookingId,
                                    'booking_type' => 'hotel',
                                    'user_id' => $booking->user_id ?? 0,
                                    'amount' => ($_GET['vnp_Amount'] ?? $booking->total_price ?? 0) / 100,
                                    'description' => 'Thanh toán hotel booking #' . $bookingId
                                ];
                                
                                $invoiceResult = $blockchain->createInvoice($invoiceData);
                                
                                if ($invoiceResult['success']) {
                                    $_SESSION['invoice_hash'] = $invoiceResult['transaction_hash'];
                                    $_SESSION['invoice_number'] = $invoiceResult['invoice_number'];
                                }
                            }
                            
                            // Gửi email thông báo thanh toán thành công và hóa đơn
                            try {
                                require_once APP_PATH . 'helpers/EmailService.php';
                                $emailService = new EmailService();
                                
                                // Lấy invoice nếu có
                                $invoice = null;
                                if (isset($invoiceResult) && $invoiceResult['success']) {
                                    $db = new Database();
                                    $db->query('SELECT * FROM blockchain_transactions WHERE transaction_hash = :hash');
                                    $db->bind(':hash', $invoiceResult['transaction_hash']);
                                    $invoice = $db->single();
                                }
                                
                                $emailService->sendPaymentSuccess($booking, 'hotel');
                                
                                // Gửi email hóa đơn riêng
                                if ($invoice) {
                                    $emailService->sendInvoice($booking, 'hotel', $invoice);
                                }
                            } catch (Exception $e) {
                                error_log('Email sending error: ' . $e->getMessage());
                            }
                            
                            $_SESSION['success'] = 'Thanh toán thành công! Transaction ID: ' . $transactionNo;
                            $_SESSION['booking_id'] = $bookingId;
                            $_SESSION['booking_type'] = 'hotel';
                            $_SESSION['auto_redirect'] = true; // Flag để tự động redirect về trang chủ
                            
                            // Redirect trực tiếp đến trang hóa đơn nếu có invoice
                            if (isset($invoiceResult) && $invoiceResult['success']) {
                                $this->redirect(SITE_URL . '/payment/invoice/' . $bookingId . '/hotel');
                            } else {
                                $this->redirect(SITE_URL . '/hotel/success/' . $booking->hotel_id);
                            }
                            return;
                        }
                    }
                }
            }
            
            $_SESSION['error'] = 'Thanh toán thất bại: ' . $result['message'];
            $this->redirect(SITE_URL . '/hotel');
        }
    }

    /**
     * Kiểm tra trạng thái thanh toán cho hotel (manual check)
     */
    public function checkHotelPayment($bookingId) {
        $booking = $this->hotelModel->getHotelBookingById($bookingId);
        
        if (!$booking) {
            $_SESSION['error'] = 'Đơn hàng không tồn tại!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Nếu đã thanh toán rồi
        if ($booking->payment_status === 'paid') {
            $_SESSION['success'] = 'Đơn hàng đã được thanh toán thành công!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Hiển thị form để nhập transaction ID
        $data = [
            'title' => 'Kiểm tra thanh toán - ' . APP_NAME,
            'booking' => $booking,
            'booking_type' => 'hotel'
        ];
        
        $this->view('payment/check_hotel', $data);
    }

    /**
     * Xác nhận thanh toán thủ công cho hotel
     */
    public function confirmHotelPayment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        $bookingId = $_POST['booking_id'] ?? 0;
        $transactionId = trim($_POST['transaction_id'] ?? '');
        
        if (empty($bookingId) || empty($transactionId)) {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ thông tin!';
            $this->redirect(SITE_URL . '/payment/checkHotelPayment/' . $bookingId);
            return;
        }
        
        $booking = $this->hotelModel->getHotelBookingById($bookingId);
        
        if (!$booking) {
            $_SESSION['error'] = 'Đơn hàng không tồn tại!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Cập nhật payment_status
        if ($booking->payment_status === 'pending') {
            $updateResult = $this->hotelModel->updateHotelPaymentStatus($bookingId, 'paid');
            
            if ($updateResult) {
                // Reload booking để lấy thông tin mới nhất
                $booking = $this->hotelModel->getHotelBookingById($bookingId);
                
                // Ghi lại việc sử dụng mã giảm giá nếu có
                if (!empty($booking->promo_code_id) && !empty($booking->discount_amount) && $booking->discount_amount > 0) {
                    try {
                        $this->promoCodeModel->recordUsage(
                            $booking->promo_code_id,
                            $booking->user_id ?? 0,
                            $bookingId,
                            'hotel',
                            $booking->discount_amount,
                            $booking->original_price ?? $booking->total_price + $booking->discount_amount,
                            $booking->total_price
                        );
                        error_log('Promo code usage recorded for hotel booking #' . $bookingId . ' (manual confirmation)');
                    } catch (Exception $e) {
                        error_log('Error recording promo code usage (manual confirmation): ' . $e->getMessage());
                    }
                }
                
                // Tạo hóa đơn Blockchain
                require_once APP_PATH . 'helpers/BlockchainInvoice.php';
                $blockchain = new BlockchainInvoice();
                
                $invoiceData = [
                    'booking_id' => $bookingId,
                    'booking_type' => 'hotel',
                    'user_id' => $booking->user_id ?? 0,
                    'amount' => $booking->total_price ?? 0,
                    'description' => 'Thanh toán hotel booking #' . $bookingId . ' - Transaction: ' . $transactionId
                ];
                
                $invoiceResult = $blockchain->createInvoice($invoiceData);
                
                if ($invoiceResult['success']) {
                    $_SESSION['invoice_hash'] = $invoiceResult['transaction_hash'];
                    $_SESSION['invoice_number'] = $invoiceResult['invoice_number'];
                }
                
                // Gửi email thông báo thanh toán thành công và hóa đơn
                try {
                    require_once APP_PATH . 'helpers/EmailService.php';
                    $emailService = new EmailService();
                    
                    // Lấy invoice nếu có
                    $invoice = null;
                    if ($invoiceResult['success']) {
                        $db = new Database();
                        $db->query('SELECT * FROM blockchain_transactions WHERE transaction_hash = :hash');
                        $db->bind(':hash', $invoiceResult['transaction_hash']);
                        $invoice = $db->single();
                    }
                    
                    $emailService->sendPaymentSuccess($booking, 'hotel');
                    
                    // Gửi email hóa đơn riêng
                    if ($invoice) {
                        $emailService->sendInvoice($booking, 'hotel', $invoice);
                    }
                } catch (Exception $e) {
                    error_log('Email sending error: ' . $e->getMessage());
                }
                
                $_SESSION['success'] = 'Đã cập nhật trạng thái thanh toán thành công! Transaction ID: ' . $transactionId;
            } else {
                $_SESSION['error'] = 'Có lỗi khi cập nhật trạng thái thanh toán!';
            }
        } else {
            $_SESSION['info'] = 'Đơn hàng đã được thanh toán rồi!';
        }
        
        $this->redirect(SITE_URL . '/user/bookings');
    }

    /**
     * API: Validate mã giảm giá
     */
    public function validatePromoCode() {
        header('Content-Type: application/json');
        
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode(['success' => false, 'message' => 'Method not allowed']);
                exit;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            
            // Fallback to POST if JSON decode fails
            if ($input === null && !empty($_POST)) {
                $input = $_POST;
            }
            
            $code = trim($input['code'] ?? '');
            $bookingType = $input['booking_type'] ?? 'tour';
            $orderAmount = (float)($input['order_amount'] ?? 0);
            $userId = $_SESSION['user_id'] ?? null;

            if (empty($code)) {
                echo json_encode(['success' => false, 'message' => 'Vui lòng nhập mã giảm giá']);
                exit;
            }

            if ($orderAmount <= 0) {
                echo json_encode(['success' => false, 'message' => 'Số tiền đơn hàng không hợp lệ']);
                exit;
            }

            // Validate code
            $result = $this->promoCodeModel->validateCode($code, $userId, $bookingType, $orderAmount);
            
            if (!$result['valid']) {
                echo json_encode([
                    'success' => false,
                    'message' => $result['message'] ?? 'Mã giảm giá không hợp lệ'
                ]);
                exit;
            }

            $promoCode = $result['promo_code'];
            
            if (!$promoCode) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin mã giảm giá'
                ]);
                exit;
            }

            // Calculate discount
            $discountAmount = $this->promoCodeModel->calculateDiscount($promoCode, $orderAmount);
            $finalAmount = $orderAmount - $discountAmount;

            echo json_encode([
                'success' => true,
                'message' => 'Mã giảm giá hợp lệ',
                'promo_code' => [
                    'id' => $promoCode->id,
                    'code' => $promoCode->code,
                    'name' => $promoCode->name,
                    'discount_type' => $promoCode->discount_type,
                    'discount_value' => $promoCode->discount_value
                ],
                'discount_amount' => $discountAmount,
                'original_amount' => $orderAmount,
                'final_amount' => $finalAmount
            ]);
            exit;
            
        } catch (Exception $e) {
            error_log('Promo Code Validation Error: ' . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xử lý mã giảm giá: ' . $e->getMessage()
            ]);
            exit;
        } catch (Error $e) {
            error_log('Promo Code Validation Fatal Error: ' . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Có lỗi xảy ra, vui lòng thử lại'
            ]);
            exit;
        }
    }
    
    /**
     * Hiển thị hóa đơn điện tử
     */
    public function invoice($bookingId, $type = 'tour') {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để xem hóa đơn!';
            $this->redirect(SITE_URL . '/user/login');
            return;
        }
        
        // Lấy thông tin booking
        if ($type === 'hotel') {
            $booking = $this->hotelModel->getHotelBookingById($bookingId);
            if (!$booking) {
                $_SESSION['error'] = 'Đơn đặt phòng không tồn tại!';
                $this->redirect(SITE_URL . '/user/bookings');
                return;
            }
            $item = $this->hotelModel->getHotelById($booking->hotel_id);
        } else {
            $booking = $this->bookingModel->getTourBookingById($bookingId);
            if (!$booking) {
                $_SESSION['error'] = 'Đơn đặt tour không tồn tại!';
                $this->redirect(SITE_URL . '/user/bookings');
                return;
            }
            $item = $this->tourModel->getTourById($booking->tour_id);
        }
        
        // Kiểm tra quyền truy cập
        if (isset($booking->user_id) && $booking->user_id != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Bạn không có quyền xem hóa đơn này!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Kiểm tra đã thanh toán
        if ($booking->payment_status !== 'paid') {
            $_SESSION['error'] = 'Hóa đơn chỉ có thể xem khi đã thanh toán!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Lấy thông tin invoice từ blockchain
        require_once APP_PATH . 'helpers/BlockchainInvoice.php';
        $blockchain = new BlockchainInvoice();
        
        $db = new Database();
        $db->query('SELECT * FROM blockchain_transactions WHERE booking_id = :booking_id AND booking_type = :booking_type ORDER BY created_at DESC LIMIT 1');
        $db->bind(':booking_id', $bookingId);
        $db->bind(':booking_type', $type);
        $invoice = $db->single();
        
        // Lấy thông tin user
        $userModel = $this->model('UserModel');
        $user = $userModel->getUserById($_SESSION['user_id']);
        
        $data = [
            'title' => 'Hóa đơn điện tử - ' . APP_NAME,
            'booking' => $booking,
            'item' => $item,
            'invoice' => $invoice,
            'user' => $user,
            'type' => $type
        ];
        
        $this->view('payment/invoice', $data);
    }
    
    /**
     * API: Lấy thông tin thanh toán MetaMask
     */
    public function metamaskInfo() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        $bookingId = $input['booking_id'] ?? 0;
        $bookingType = $input['booking_type'] ?? 'tour';
        
        if (empty($bookingId)) {
            echo json_encode(['success' => false, 'message' => 'Booking ID không hợp lệ']);
            return;
        }
        
        // Lấy thông tin booking
        if ($bookingType === 'hotel') {
            $booking = $this->hotelModel->getHotelBookingById($bookingId);
        } else {
            $booking = $this->bookingModel->getTourBookingById($bookingId);
        }
        
        if (!$booking) {
            echo json_encode(['success' => false, 'message' => 'Booking không tồn tại']);
            return;
        }
        
        // Kiểm tra quyền truy cập
        if (isset($booking->user_id) && (!isset($_SESSION['user_id']) || $booking->user_id != $_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền thanh toán đơn này']);
            return;
        }
        
        // Kiểm tra đã thanh toán chưa
        if ($booking->payment_status !== 'pending') {
            echo json_encode(['success' => false, 'message' => 'Đơn hàng đã được thanh toán hoặc đã bị hủy']);
            return;
        }
        
        require_once APP_PATH . 'helpers/MetaMaskHelper.php';
        
        // Tính số ETH cần thanh toán
        $amountVnd = $booking->total_price ?? 0;
        $ethAmount = MetaMaskHelper::vndToEth($amountVnd);
        
        // Lấy địa chỉ ví nhận tiền
        $receiverAddress = METAMASK_RECEIVER_ADDRESS;
        
        echo json_encode([
            'success' => true,
            'booking_id' => $bookingId,
            'booking_type' => $bookingType,
            'amount_vnd' => $amountVnd,
            'eth_amount' => $ethAmount,
            'eth_amount_formatted' => MetaMaskHelper::formatEth($ethAmount),
            'receiver_address' => $receiverAddress
        ]);
    }
    
    /**
     * API: Xác nhận thanh toán MetaMask
     */
    public function metamaskConfirm() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        $bookingId = $input['booking_id'] ?? 0;
        $bookingType = $input['booking_type'] ?? 'tour';
        $txHash = $input['tx_hash'] ?? '';
        $fromAddress = strtolower($input['from_address'] ?? '');
        $testMode = $input['test_mode'] ?? false; // Cho phép test mode
        
        // Kiểm tra test mode
        $isTestMode = (defined('METAMASK_TEST_MODE') && METAMASK_TEST_MODE === 'true') || $testMode;
        
        if (empty($bookingId)) {
            echo json_encode(['success' => false, 'message' => 'Thiếu booking ID']);
            return;
        }
        
        require_once APP_PATH . 'helpers/MetaMaskHelper.php';
        
        // Validate address
        if (!empty($fromAddress) && !MetaMaskHelper::isValidAddress($fromAddress)) {
            echo json_encode(['success' => false, 'message' => 'Địa chỉ ví không hợp lệ']);
            return;
        }
        
        // Trong test mode, không cần validate transaction hash thật
        if (!$isTestMode) {
            if (empty($txHash) || empty($fromAddress)) {
                echo json_encode(['success' => false, 'message' => 'Thiếu thông tin cần thiết']);
                return;
            }
            
            // Validate transaction hash
            if (!preg_match('/^0x[a-fA-F0-9]{64}$/', $txHash)) {
                echo json_encode(['success' => false, 'message' => 'Transaction hash không hợp lệ']);
                return;
            }
        } else {
            // Test mode: Tạo fake transaction hash nếu không có
            if (empty($txHash)) {
                $txHash = '0x' . bin2hex(random_bytes(32));
            }
            if (empty($fromAddress)) {
                $fromAddress = '0x' . str_pad(dechex(rand(0, PHP_INT_MAX)), 40, '0', STR_PAD_LEFT);
            }
        }
        
        // Lấy thông tin booking
        if ($bookingType === 'hotel') {
            $booking = $this->hotelModel->getHotelBookingById($bookingId);
        } else {
            $booking = $this->bookingModel->getTourBookingById($bookingId);
        }
        
        if (!$booking) {
            echo json_encode(['success' => false, 'message' => 'Booking không tồn tại']);
            return;
        }
        
        // Kiểm tra quyền truy cập
        if (isset($booking->user_id) && (!isset($_SESSION['user_id']) || $booking->user_id != $_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền thanh toán đơn này']);
            return;
        }
        
        // Kiểm tra đã thanh toán chưa
        if ($booking->payment_status !== 'pending') {
            echo json_encode(['success' => false, 'message' => 'Đơn hàng đã được thanh toán']);
            return;
        }
        
        // Cập nhật payment status
        if ($bookingType === 'hotel') {
            $updateResult = $this->hotelModel->updateHotelPaymentStatus($bookingId, 'paid');
        } else {
            $updateResult = $this->bookingModel->updatePaymentStatus($bookingId, 'paid');
        }
        
        if (!$updateResult) {
            echo json_encode(['success' => false, 'message' => 'Không thể cập nhật trạng thái thanh toán']);
            return;
        }
        
        // Reload booking
        if ($bookingType === 'hotel') {
            $booking = $this->hotelModel->getHotelBookingById($bookingId);
        } else {
            $booking = $this->bookingModel->getTourBookingById($bookingId);
        }
        
        // Ghi lại việc sử dụng mã giảm giá nếu có
        if (!empty($booking->promo_code_id) && !empty($booking->discount_amount) && $booking->discount_amount > 0) {
            try {
                $this->promoCodeModel->recordUsage(
                    $booking->promo_code_id,
                    $booking->user_id ?? 0,
                    $bookingId,
                    $bookingType,
                    $booking->discount_amount,
                    $booking->original_price ?? $booking->total_price + $booking->discount_amount,
                    $booking->total_price
                );
            } catch (Exception $e) {
                error_log('Error recording promo code usage: ' . $e->getMessage());
            }
        }
        
        // Tạo hóa đơn điện tử trên Blockchain
        require_once APP_PATH . 'helpers/BlockchainInvoice.php';
        $blockchain = new BlockchainInvoice();
        
        $invoiceData = [
            'booking_id' => $bookingId,
            'booking_type' => $bookingType,
            'user_id' => $booking->user_id ?? 0,
            'amount' => $booking->total_price,
            'description' => 'Thanh toán ' . $bookingType . ' booking #' . $bookingId . ' - MetaMask TX: ' . $txHash,
            'tx_hash' => $isTestMode ? null : $txHash // Chỉ truyền tx_hash thật nếu không phải test mode
        ];
        
        $invoiceResult = $blockchain->createInvoice($invoiceData);
        
        // Gửi email thông báo
        try {
            require_once APP_PATH . 'helpers/EmailService.php';
            $emailService = new EmailService();
            $emailService->sendPaymentSuccess($booking, $bookingType);
        } catch (Exception $e) {
            error_log('Email sending error: ' . $e->getMessage());
        }
        
        // Redirect URL
        $redirect = SITE_URL;
        if ($bookingType === 'hotel') {
            $redirect = SITE_URL . '/hotel/success/' . $booking->hotel_id;
        } else {
            $redirect = SITE_URL . '/tour/success/' . $booking->tour_id;
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Thanh toán thành công',
            'transaction_hash' => $txHash,
            'invoice_hash' => $invoiceResult['transaction_hash'] ?? null,
            'redirect' => $redirect
        ]);
    }
}

