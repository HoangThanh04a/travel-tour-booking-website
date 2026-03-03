<?php
/**
 * Test Controller
 * Dùng để test các chức năng như email
 */

class TestController extends Controller {
    
    /**
     * Test gửi email
     */
    public function email() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $to = $_POST['email'] ?? '';
            $type = $_POST['type'] ?? 'test';
            
            if (empty($to)) {
                $_SESSION['error'] = 'Vui lòng nhập email!';
                $this->redirect(SITE_URL . '/test/email');
                return;
            }
            
            require_once APP_PATH . 'helpers/EmailService.php';
            $emailService = new EmailService();
            
            $result = false;
            $message = '';
            
            try {
                switch ($type) {
                    case 'test':
                        // Test email đơn giản
                        $subject = 'Test Email từ TripAI';
                        $body = '<h1>Test Email</h1><p>Đây là email test từ hệ thống TripAI.</p>';
                        $result = $emailService->sendMail($to, $subject, $body);
                        $message = $result ? 'Email đã được gửi thành công!' : 'Gửi email thất bại. Kiểm tra log để biết thêm chi tiết.';
                        break;
                    
                    case 'booking':
                        // Test email booking
                        $booking = (object)[
                            'id' => 999,
                            'name' => 'Nguyễn Văn Test',
                            'email' => $to,
                            'tour_date' => date('Y-m-d'),
                            'adults' => 2,
                            'children' => 0,
                            'total_price' => 1000000,
                            'payment_status' => 'pending',
                            'booking_status' => 'pending'
                        ];
                        $tour = (object)[
                            'name' => 'Tour Test',
                            'id' => 1
                        ];
                        $result = $emailService->sendTourBookingConfirmation($booking, $tour);
                        $message = $result ? 'Email xác nhận booking đã được gửi!' : 'Gửi email thất bại.';
                        break;
                    
                    case 'payment':
                        // Test email payment
                        $booking = (object)[
                            'id' => 999,
                            'name' => 'Nguyễn Văn Test',
                            'email' => $to,
                            'total_price' => 1000000,
                            'tour_name' => 'Tour Test'
                        ];
                        $result = $emailService->sendPaymentSuccess($booking, 'tour');
                        $message = $result ? 'Email thanh toán thành công đã được gửi!' : 'Gửi email thất bại.';
                        break;
                }
                
                if ($result) {
                    $_SESSION['success'] = $message;
                } else {
                    $_SESSION['error'] = $message;
                }
            } catch (Exception $e) {
                error_log('Test Email Error: ' . $e->getMessage());
                $_SESSION['error'] = 'Lỗi: ' . $e->getMessage();
            }
            
            $this->redirect(SITE_URL . '/test/email');
            return;
        }
        
        $data = [
            'title' => 'Test Email - ' . APP_NAME
        ];
        
        $this->view('test/email', $data);
    }
}

