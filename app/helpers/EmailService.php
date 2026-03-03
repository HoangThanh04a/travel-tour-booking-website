<?php
/**
 * Email Service
 * Gửi email thông báo cho booking và các sự kiện khác
 */

class EmailService {
    private $fromEmail;
    private $fromName;
    private $siteUrl;
    
    public function __construct() {
        // Lấy từ .env hoặc config
        $this->fromEmail = getenv('SMTP_FROM_EMAIL') ?: (defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : 'noreply@tripai.com');
        $this->fromName = getenv('SMTP_FROM_NAME') ?: (defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : APP_NAME);
        $this->siteUrl = SITE_URL;
        
        // Log cấu hình email
        error_log('EmailService initialized - From: ' . $this->fromEmail . ', Name: ' . $this->fromName);
    }
    
    /**
     * Gửi email sử dụng PHPMailer (nếu có) hoặc mail() function
     */
    public function sendMail($to, $subject, $body, $isHTML = true) {
        // Log thông tin gửi email
        error_log('=== EMAIL SENDING ATTEMPT ===');
        error_log('To: ' . $to);
        error_log('Subject: ' . $subject);
        error_log('From: ' . $this->fromEmail);
        error_log('From Name: ' . $this->fromName);
        
        // Thử sử dụng PHPMailer nếu có cấu hình SMTP
        $smtpHost = getenv('SMTP_HOST') ?: (defined('SMTP_HOST') ? SMTP_HOST : '');
        $smtpUser = getenv('SMTP_USERNAME') ?: (defined('SMTP_USERNAME') ? SMTP_USERNAME : '');
        $smtpPass = getenv('SMTP_PASSWORD') ?: (defined('SMTP_PASSWORD') ? SMTP_PASSWORD : '');
        
        if (!empty($smtpHost) && !empty($smtpUser) && !empty($smtpPass)) {
            return $this->sendMailWithPHPMailer($to, $subject, $body, $isHTML);
        }
        
        // Fallback: Sử dụng mail() function
        return $this->sendMailWithMailFunction($to, $subject, $body, $isHTML);
    }
    
    /**
     * Gửi email sử dụng PHPMailer với SMTP authentication
     */
    private function sendMailWithPHPMailer($to, $subject, $body, $isHTML = true) {
        // Kiểm tra xem PHPMailer có được cài đặt không
        // Thử nhiều đường dẫn có thể
        $possiblePaths = [
            ROOT . DS . 'vendor' . DS . 'phpmailer' . DS . 'phpmailer' . DS . 'src' . DS . 'PHPMailer.php',
            ROOT . DS . 'vendor' . DS . 'PHPMailer' . DS . 'src' . DS . 'PHPMailer.php',
            APP_PATH . 'vendor' . DS . 'phpmailer' . DS . 'phpmailer' . DS . 'src' . DS . 'PHPMailer.php'
        ];
        
        $phpmailerPath = null;
        foreach ($possiblePaths as $path) {
            if (file_exists($path)) {
                $phpmailerPath = $path;
                break;
            }
        }
        
        if (!$phpmailerPath) {
            error_log('PHPMailer not found, falling back to mail() function');
            error_log('Searched paths: ' . implode(', ', $possiblePaths));
            return $this->sendMailWithMailFunction($to, $subject, $body, $isHTML);
        }
        
        try {
            $vendorDir = dirname(dirname($phpmailerPath));
            require_once $phpmailerPath;
            require_once $vendorDir . DS . 'src' . DS . 'SMTP.php';
            require_once $vendorDir . DS . 'src' . DS . 'Exception.php';
            
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            
            // Server settings
            $mail->isSMTP();
            $mail->Host = getenv('SMTP_HOST') ?: (defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com');
            $mail->SMTPAuth = true;
            $mail->Username = getenv('SMTP_USERNAME') ?: (defined('SMTP_USERNAME') ? SMTP_USERNAME : '');
            $mail->Password = getenv('SMTP_PASSWORD') ?: (defined('SMTP_PASSWORD') ? SMTP_PASSWORD : '');
            $mail->SMTPSecure = getenv('SMTP_ENCRYPTION') ?: (defined('SMTP_ENCRYPTION') ? SMTP_ENCRYPTION : 'tls');
            $mail->Port = getenv('SMTP_PORT') ?: (defined('SMTP_PORT') ? SMTP_PORT : 587);
            $mail->CharSet = 'UTF-8';
            
            // Recipients
            $mail->setFrom($this->fromEmail, $this->fromName);
            $mail->addAddress($to);
            $mail->addReplyTo($this->fromEmail, $this->fromName);
            
            // Content
            $mail->isHTML($isHTML);
            $mail->Subject = $subject;
            $mail->Body = $body;
            
            if (!$isHTML) {
                $mail->AltBody = strip_tags($body);
            }
            
            $mail->send();
            error_log('Email sent successfully using PHPMailer to: ' . $to);
            return true;
            
        } catch (Exception $e) {
            error_log('PHPMailer Error: ' . $mail->ErrorInfo);
            error_log('Exception: ' . $e->getMessage());
            // Fallback to mail() function
            return $this->sendMailWithMailFunction($to, $subject, $body, $isHTML);
        }
    }
    
    /**
     * Gửi email sử dụng mail() function (fallback)
     */
    private function sendMailWithMailFunction($to, $subject, $body, $isHTML = true) {
        $headers = [];
        $headers[] = 'From: ' . $this->fromName . ' <' . $this->fromEmail . '>';
        $headers[] = 'Reply-To: ' . $this->fromEmail;
        $headers[] = 'X-Mailer: PHP/' . phpversion();
        
        if ($isHTML) {
            $headers[] = 'MIME-Version: 1.0';
            $headers[] = 'Content-Type: text/html; charset=UTF-8';
        } else {
            $headers[] = 'Content-Type: text/plain; charset=UTF-8';
        }
        
        $headersString = implode("\r\n", $headers);
        
        // Log headers
        error_log('Using mail() function - Headers: ' . $headersString);
        
        try {
            // Kiểm tra xem mail() function có sẵn không
            if (!function_exists('mail')) {
                error_log('ERROR: mail() function is not available!');
                return false;
            }
            
            $result = @mail($to, $subject, $body, $headersString);
            
            if (!$result) {
                $error = error_get_last();
                error_log('Email sending failed to: ' . $to);
                if ($error) {
                    error_log('Last error: ' . $error['message']);
                }
                return false;
            }
            
            error_log('Email sent successfully using mail() to: ' . $to);
            return true;
        } catch (Exception $e) {
            error_log('Email exception: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            return false;
        } catch (Error $e) {
            error_log('Email fatal error: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            return false;
        }
    }
    
    /**
     * Gửi email xác nhận đặt tour thành công
     */
    public function sendTourBookingConfirmation($booking, $tour) {
        $to = $booking->email;
        $subject = 'Xác nhận đặt tour - ' . $tour->name;
        
        $bookingDate = !empty($booking->tour_date) ? date('d/m/Y', strtotime($booking->tour_date)) : 'Chưa xác định';
        $totalPrice = number_format($booking->total_price ?? 0, 0, '.', ',') . ' VNĐ';
        
        $body = $this->getEmailTemplate('tour_booking_confirmation', [
            'customer_name' => $booking->name,
            'tour_name' => $tour->name,
            'booking_id' => $booking->id,
            'booking_date' => $bookingDate,
            'adults' => $booking->adults ?? 0,
            'children' => $booking->children ?? 0,
            'total_price' => $totalPrice,
            'payment_status' => $this->getPaymentStatusText($booking->payment_status ?? 'pending'),
            'booking_status' => $this->getBookingStatusText($booking->booking_status ?? 'pending'),
            'site_url' => $this->siteUrl,
            'booking_url' => $this->siteUrl . '/user/bookings'
        ]);
        
        return $this->sendMail($to, $subject, $body);
    }
    
    /**
     * Gửi email xác nhận đặt hotel thành công
     */
    public function sendHotelBookingConfirmation($booking, $hotel) {
        $to = $booking->email;
        $subject = 'Xác nhận đặt phòng - ' . $hotel->name;
        
        $checkIn = !empty($booking->checkin_date) ? date('d/m/Y', strtotime($booking->checkin_date)) : (!empty($booking->check_in) ? date('d/m/Y', strtotime($booking->check_in)) : 'Chưa xác định');
        $checkOut = !empty($booking->checkout_date) ? date('d/m/Y', strtotime($booking->checkout_date)) : (!empty($booking->check_out) ? date('d/m/Y', strtotime($booking->check_out)) : 'Chưa xác định');
        $totalPrice = number_format($booking->total_price ?? 0, 0, '.', ',') . ' VNĐ';
        
        $body = $this->getEmailTemplate('hotel_booking_confirmation', [
            'customer_name' => $booking->name,
            'hotel_name' => $hotel->name,
            'booking_id' => $booking->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'adults' => $booking->adults ?? 0,
            'children' => $booking->children ?? 0,
            'rooms' => $booking->rooms ?? 1,
            'guests' => $booking->guests ?? 2,
            'total_price' => $totalPrice,
            'payment_status' => $this->getPaymentStatusText($booking->payment_status ?? 'pending'),
            'booking_status' => $this->getBookingStatusText($booking->booking_status ?? 'pending'),
            'site_url' => $this->siteUrl,
            'booking_url' => $this->siteUrl . '/user/bookings'
        ]);
        
        return $this->sendMail($to, $subject, $body);
    }
    
    /**
     * Gửi email thông báo cho hotelowner khi có booking mới
     */
    public function sendNewBookingNotificationToOwner($booking, $hotel, $owner) {
        if (!$owner || empty($owner->email)) {
            return false;
        }
        
        $to = $owner->email;
        $subject = 'Có đặt phòng mới - ' . $hotel->name . ' - Booking #' . $booking->id;
        
        $checkIn = !empty($booking->checkin_date) ? date('d/m/Y', strtotime($booking->checkin_date)) : (!empty($booking->check_in) ? date('d/m/Y', strtotime($booking->check_in)) : 'Chưa xác định');
        $checkOut = !empty($booking->checkout_date) ? date('d/m/Y', strtotime($booking->checkout_date)) : (!empty($booking->check_out) ? date('d/m/Y', strtotime($booking->check_out)) : 'Chưa xác định');
        $totalPrice = number_format($booking->total_price ?? 0, 0, '.', ',') . ' VNĐ';
        
        $body = $this->getEmailTemplate('new_booking_notification_owner', [
            'owner_name' => $owner->name,
            'customer_name' => $booking->name,
            'customer_email' => $booking->email,
            'customer_phone' => $booking->phone,
            'hotel_name' => $hotel->name,
            'booking_id' => $booking->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'rooms' => $booking->rooms ?? 1,
            'guests' => $booking->guests ?? 2,
            'total_price' => $totalPrice,
            'message' => $booking->message ?? '',
            'site_url' => $this->siteUrl,
            'booking_url' => $this->siteUrl . '/hotelOwner/bookings'
        ]);
        
        return $this->sendMail($to, $subject, $body);
    }
    
    /**
     * Gửi email thông báo cho khách hàng khi owner duyệt booking
     */
    public function sendOwnerApprovalNotification($booking, $hotel) {
        $to = $booking->email;
        $subject = 'Đặt phòng đã được chủ khách sạn duyệt - ' . $hotel->name;
        
        $checkIn = !empty($booking->checkin_date) ? date('d/m/Y', strtotime($booking->checkin_date)) : (!empty($booking->check_in) ? date('d/m/Y', strtotime($booking->check_in)) : 'Chưa xác định');
        $checkOut = !empty($booking->checkout_date) ? date('d/m/Y', strtotime($booking->checkout_date)) : (!empty($booking->check_out) ? date('d/m/Y', strtotime($booking->check_out)) : 'Chưa xác định');
        
        $body = $this->getEmailTemplate('owner_approval_notification', [
            'customer_name' => $booking->name,
            'hotel_name' => $hotel->name,
            'booking_id' => $booking->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'site_url' => $this->siteUrl,
            'booking_url' => $this->siteUrl . '/user/bookings'
        ]);
        
        return $this->sendMail($to, $subject, $body);
    }
    
    /**
     * Gửi email thông báo thanh toán thành công
     */
    public function sendPaymentSuccess($booking, $type = 'tour') {
        $to = $booking->email;
        
        // Lấy thông tin invoice
        $db = new Database();
        $db->query('SELECT * FROM blockchain_transactions WHERE booking_id = :booking_id AND booking_type = :booking_type ORDER BY created_at DESC LIMIT 1');
        $db->bind(':booking_id', $booking->id);
        $db->bind(':booking_type', $type);
        $invoice = $db->single();
        
        if ($type === 'hotel') {
            $subject = 'Thanh toán thành công - Hóa đơn điện tử #' . $booking->id;
            $itemName = $booking->hotel_name ?? 'Khách sạn';
        } else {
            $subject = 'Thanh toán thành công - Hóa đơn điện tử #' . $booking->id;
            $itemName = $booking->tour_name ?? 'Tour';
        }
        
        $totalPrice = number_format($booking->total_price ?? 0, 0, '.', ',') . ' VNĐ';
        $invoiceUrl = $this->siteUrl . '/payment/invoice/' . $booking->id . '/' . $type;
        
        $body = $this->getEmailTemplate('payment_success', [
            'customer_name' => $booking->name,
            'item_name' => $itemName,
            'booking_id' => $booking->id,
            'total_price' => $totalPrice,
            'invoice_url' => $invoiceUrl,
            'transaction_hash' => $invoice ? $invoice->transaction_hash : '',
            'site_url' => $this->siteUrl,
            'booking_url' => $this->siteUrl . '/user/bookings'
        ]);
        
        return $this->sendMail($to, $subject, $body);
    }
    
    /**
     * Gửi hóa đơn điện tử qua email
     */
    public function sendInvoice($booking, $type = 'tour', $invoice = null) {
        $to = $booking->email;
        
        if ($type === 'hotel') {
            $subject = 'Hóa đơn điện tử - Đặt phòng #' . $booking->id;
            $itemName = $booking->hotel_name ?? 'Khách sạn';
        } else {
            $subject = 'Hóa đơn điện tử - Đặt tour #' . $booking->id;
            $itemName = $booking->tour_name ?? 'Tour';
        }
        
        $invoiceUrl = $this->siteUrl . '/payment/invoice/' . $booking->id . '/' . $type;
        
        $body = $this->getEmailTemplate('invoice', [
            'customer_name' => $booking->name,
            'item_name' => $itemName,
            'booking_id' => $booking->id,
            'total_price' => number_format($booking->total_price ?? 0, 0, '.', ',') . ' VNĐ',
            'invoice_url' => $invoiceUrl,
            'transaction_hash' => $invoice ? $invoice->transaction_hash : '',
            'site_url' => $this->siteUrl,
            'booking_url' => $this->siteUrl . '/user/bookings'
        ]);
        
        return $this->sendMail($to, $subject, $body);
    }
    
    /**
     * Gửi email thông báo thay đổi trạng thái booking
     */
    public function sendBookingStatusUpdate($booking, $oldStatus, $newStatus, $type = 'tour', $reason = '') {
        $to = $booking->email;
        
        if ($type === 'hotel') {
            $subject = 'Cập nhật trạng thái đặt phòng #' . $booking->id;
            $itemName = $booking->hotel_name ?? 'Khách sạn';
        } else {
            $subject = 'Cập nhật trạng thái đặt tour #' . $booking->id;
            $itemName = $booking->tour_name ?? 'Tour';
        }
        
        $body = $this->getEmailTemplate('booking_status_update', [
            'customer_name' => $booking->name,
            'item_name' => $itemName,
            'booking_id' => $booking->id,
            'old_status' => $this->getBookingStatusText($oldStatus),
            'new_status' => $this->getBookingStatusText($newStatus),
            'reason' => $reason,
            'site_url' => $this->siteUrl,
            'booking_url' => $this->siteUrl . '/user/bookings'
        ]);
        
        return $this->sendMail($to, $subject, $body);
    }
    
    /**
     * Lấy template email
     */
    private function getEmailTemplate($templateName, $variables = []) {
        $defaultVariables = [
            'site_name' => APP_NAME,
            'site_url' => $this->siteUrl,
            'support_email' => $this->fromEmail,
            'current_year' => date('Y')
        ];
        
        $variables = array_merge($defaultVariables, $variables);
        
        switch ($templateName) {
            case 'tour_booking_confirmation':
                return $this->getTourBookingConfirmationTemplate($variables);
            case 'hotel_booking_confirmation':
                return $this->getHotelBookingConfirmationTemplate($variables);
            case 'payment_success':
                return $this->getPaymentSuccessTemplate($variables);
            case 'invoice':
                return $this->getInvoiceTemplate($variables);
            case 'booking_status_update':
                return $this->getBookingStatusUpdateTemplate($variables);
            default:
                return '';
        }
    }
    
    /**
     * Template xác nhận đặt tour
     */
    private function getTourBookingConfirmationTemplate($vars) {
        return '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4CAF50; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .info-box { background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #4CAF50; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Xác nhận đặt tour thành công!</h1>
        </div>
        <div class="content">
            <p>Xin chào <strong>' . htmlspecialchars($vars['customer_name']) . '</strong>,</p>
            <p>Cảm ơn bạn đã đặt tour tại ' . htmlspecialchars($vars['site_name']) . '!</p>
            
            <div class="info-box">
                <h3>Thông tin đặt tour:</h3>
                <p><strong>Mã đặt tour:</strong> #' . $vars['booking_id'] . '</p>
                <p><strong>Tên tour:</strong> ' . htmlspecialchars($vars['tour_name']) . '</p>
                <p><strong>Ngày khởi hành:</strong> ' . htmlspecialchars($vars['booking_date']) . '</p>
                <p><strong>Số người lớn:</strong> ' . $vars['adults'] . '</p>
                <p><strong>Số trẻ em:</strong> ' . $vars['children'] . '</p>
                <p><strong>Tổng tiền:</strong> ' . htmlspecialchars($vars['total_price']) . '</p>
                <p><strong>Trạng thái thanh toán:</strong> ' . htmlspecialchars($vars['payment_status']) . '</p>
                <p><strong>Trạng thái đặt tour:</strong> ' . htmlspecialchars($vars['booking_status']) . '</p>
            </div>
            
            <p>Vui lòng thanh toán để hoàn tất đơn hàng. Sau khi thanh toán, bạn sẽ nhận được email xác nhận.</p>
            
            <p style="text-align: center;">
                <a href="' . $vars['booking_url'] . '" class="button">Xem chi tiết đặt tour</a>
            </p>
        </div>
        <div class="footer">
            <p>© ' . $vars['current_year'] . ' ' . htmlspecialchars($vars['site_name']) . '. All rights reserved.</p>
            <p>Nếu có thắc mắc, vui lòng liên hệ: ' . htmlspecialchars($vars['support_email']) . '</p>
        </div>
    </div>
</body>
</html>';
    }
    
    /**
     * Template xác nhận đặt hotel
     */
    private function getHotelBookingConfirmationTemplate($vars) {
        return '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #2196F3; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .info-box { background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #2196F3; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; padding: 10px 20px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Xác nhận đặt phòng thành công!</h1>
        </div>
        <div class="content">
            <p>Xin chào <strong>' . htmlspecialchars($vars['customer_name']) . '</strong>,</p>
            <p>Cảm ơn bạn đã đặt phòng tại ' . htmlspecialchars($vars['site_name']) . '!</p>
            
            <div class="info-box">
                <h3>Thông tin đặt phòng:</h3>
                <p><strong>Mã đặt phòng:</strong> #' . $vars['booking_id'] . '</p>
                <p><strong>Tên khách sạn:</strong> ' . htmlspecialchars($vars['hotel_name']) . '</p>
                <p><strong>Ngày check-in:</strong> ' . htmlspecialchars($vars['check_in']) . '</p>
                <p><strong>Ngày check-out:</strong> ' . htmlspecialchars($vars['check_out']) . '</p>
                <p><strong>Số phòng:</strong> ' . $vars['rooms'] . '</p>
                <p><strong>Số người lớn:</strong> ' . $vars['adults'] . '</p>
                <p><strong>Số trẻ em:</strong> ' . $vars['children'] . '</p>
                <p><strong>Tổng tiền:</strong> ' . htmlspecialchars($vars['total_price']) . '</p>
                <p><strong>Trạng thái thanh toán:</strong> ' . htmlspecialchars($vars['payment_status']) . '</p>
                <p><strong>Trạng thái đặt phòng:</strong> ' . htmlspecialchars($vars['booking_status']) . '</p>
            </div>
            
            <p>Vui lòng thanh toán để hoàn tất đơn hàng. Sau khi thanh toán, bạn sẽ nhận được email xác nhận.</p>
            
            <p style="text-align: center;">
                <a href="' . $vars['booking_url'] . '" class="button">Xem chi tiết đặt phòng</a>
            </p>
        </div>
        <div class="footer">
            <p>© ' . $vars['current_year'] . ' ' . htmlspecialchars($vars['site_name']) . '. All rights reserved.</p>
            <p>Nếu có thắc mắc, vui lòng liên hệ: ' . htmlspecialchars($vars['support_email']) . '</p>
        </div>
    </div>
</body>
</html>';
    }
    
    /**
     * Template thanh toán thành công
     */
    private function getPaymentSuccessTemplate($vars) {
        $template = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4CAF50; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .success-box { background: #d4edda; padding: 15px; margin: 10px 0; border-left: 4px solid #4CAF50; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .button-invoice { display: inline-block; padding: 10px 20px; background: #dc2626; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Thanh toán thành công!</h1>
        </div>
        <div class="content">
            <p>Xin chào <strong>' . htmlspecialchars($vars['customer_name']) . '</strong>,</p>
            
            <div class="success-box">
                <h3>Đơn hàng của bạn đã được thanh toán thành công!</h3>
                <p><strong>Mã đơn hàng:</strong> #' . $vars['booking_id'] . '</p>
                <p><strong>Tên dịch vụ:</strong> ' . htmlspecialchars($vars['item_name']) . '</p>
                <p><strong>Số tiền đã thanh toán:</strong> ' . htmlspecialchars($vars['total_price']) . '</p>
            </div>
            
            <p>Cảm ơn bạn đã sử dụng dịch vụ của chúng tôi. Chúng tôi sẽ xử lý đơn hàng của bạn trong thời gian sớm nhất.</p>';
        
        if (!empty($vars['invoice_url'])) {
            $template .= '
            <p style="text-align: center;">
                <a href="' . $vars['invoice_url'] . '" class="button-invoice">📄 Xem hóa đơn điện tử</a>
                <a href="' . $vars['booking_url'] . '" class="button">Xem chi tiết đơn hàng</a>
            </p>';
        } else {
            $template .= '
            <p style="text-align: center;">
                <a href="' . $vars['booking_url'] . '" class="button">Xem chi tiết đơn hàng</a>
            </p>';
        }
        
        if (!empty($vars['transaction_hash'])) {
            $template .= '
            <div style="background: #f0f0f0; padding: 15px; margin: 15px 0; border-radius: 5px;">
                <p style="margin: 5px 0; font-size: 12px;"><strong>Transaction Hash (Blockchain):</strong></p>
                <p style="margin: 5px 0; font-family: monospace; font-size: 11px; word-break: break-all;">' . htmlspecialchars($vars['transaction_hash']) . '</p>
            </div>';
        }
        
        $template .= '
        </div>
        <div class="footer">
            <p>© ' . $vars['current_year'] . ' ' . htmlspecialchars($vars['site_name']) . '. All rights reserved.</p>
            <p>Nếu có thắc mắc, vui lòng liên hệ: ' . htmlspecialchars($vars['support_email']) . '</p>
        </div>
    </div>
</body>
</html>';
        
        return $template;
    }
    
    /**
     * Template hóa đơn điện tử
     */
    private function getInvoiceTemplate($vars) {
        return '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #dc2626; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .invoice-box { background: white; padding: 20px; margin: 15px 0; border: 2px solid #dc2626; border-radius: 5px; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; padding: 12px 24px; background: #dc2626; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; font-weight: 600; }
        .info-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; }
        .info-label { color: #666; }
        .info-value { font-weight: 600; color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📄 HÓA ĐƠN ĐIỆN TỬ</h1>
            <p style="margin: 5px 0; font-size: 14px;">Electronic Invoice</p>
        </div>
        <div class="content">
            <p>Xin chào <strong>' . htmlspecialchars($vars['customer_name']) . '</strong>,</p>
            
            <p>Cảm ơn bạn đã sử dụng dịch vụ của ' . htmlspecialchars($vars['site_name']) . '. Dưới đây là hóa đơn điện tử của bạn:</p>
            
            <div class="invoice-box">
                <h3 style="margin-top: 0; color: #dc2626;">Thông tin hóa đơn</h3>
                <div class="info-row">
                    <span class="info-label">Mã đơn hàng:</span>
                    <span class="info-value">#' . $vars['booking_id'] . '</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Dịch vụ:</span>
                    <span class="info-value">' . htmlspecialchars($vars['item_name']) . '</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tổng tiền:</span>
                    <span class="info-value" style="color: #dc2626; font-size: 18px;">' . htmlspecialchars($vars['total_price']) . '</span>
                </div>';
        
        if (!empty($vars['transaction_hash'])) {
            $template .= '
                <div class="info-row" style="border-bottom: none; margin-top: 10px; padding-top: 10px; border-top: 2px solid #eee;">
                    <span class="info-label">Transaction Hash:</span>
                    <span style="font-family: monospace; font-size: 11px; word-break: break-all; color: #666;">' . htmlspecialchars($vars['transaction_hash']) . '</span>
                </div>';
        }
        
        $template .= '
            </div>
            
            <p style="text-align: center; margin: 25px 0;">
                <a href="' . $vars['invoice_url'] . '" class="button">Xem hóa đơn chi tiết</a>
            </p>
            
            <p style="background: #fff3cd; padding: 15px; border-radius: 5px; border-left: 4px solid #ffc107; margin: 20px 0;">
                <strong>📌 Lưu ý:</strong> Hóa đơn điện tử này có giá trị pháp lý và đã được lưu trữ trên Blockchain. Bạn có thể xem và in hóa đơn bất cứ lúc nào từ trang lịch đặt của bạn.
            </p>
            
            <p style="text-align: center; margin-top: 25px;">
                <a href="' . $vars['booking_url'] . '" class="button" style="background: #64748b;">Xem lịch đặt</a>
            </p>
        </div>
        <div class="footer">
            <p>© ' . $vars['current_year'] . ' ' . htmlspecialchars($vars['site_name']) . '. All rights reserved.</p>
            <p>Nếu có thắc mắc, vui lòng liên hệ: ' . htmlspecialchars($vars['support_email']) . '</p>
        </div>
    </div>
</body>
</html>';
    }
    
    /**
     * Template thông báo booking mới cho owner
     */
    private function getNewBookingNotificationOwnerTemplate($vars) {
        return '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #dc2626; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .info-box { background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #dc2626; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; padding: 10px 20px; background: #dc2626; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔔 Có đặt phòng mới!</h1>
        </div>
        <div class="content">
            <p>Xin chào <strong>' . htmlspecialchars($vars['owner_name']) . '</strong>,</p>
            
            <p>Bạn có một đặt phòng mới tại khách sạn <strong>' . htmlspecialchars($vars['hotel_name']) . '</strong>:</p>
            
            <div class="info-box">
                <h3>Thông tin đặt phòng:</h3>
                <p><strong>Mã đặt phòng:</strong> #' . $vars['booking_id'] . '</p>
                <p><strong>Khách hàng:</strong> ' . htmlspecialchars($vars['customer_name']) . '</p>
                <p><strong>Email:</strong> ' . htmlspecialchars($vars['customer_email']) . '</p>
                <p><strong>Số điện thoại:</strong> ' . htmlspecialchars($vars['customer_phone']) . '</p>
                <p><strong>Check-in:</strong> ' . htmlspecialchars($vars['check_in']) . '</p>
                <p><strong>Check-out:</strong> ' . htmlspecialchars($vars['check_out']) . '</p>
                <p><strong>Số phòng:</strong> ' . $vars['rooms'] . '</p>
                <p><strong>Số khách:</strong> ' . $vars['guests'] . '</p>
                <p><strong>Tổng tiền:</strong> ' . htmlspecialchars($vars['total_price']) . '</p>';
        
        if (!empty($vars['message'])) {
            $template .= '
                <p><strong>Ghi chú:</strong> ' . htmlspecialchars($vars['message']) . '</p>';
        }
        
        $template .= '
            </div>
            
            <p><strong>⚠️ Lưu ý:</strong> Vui lòng duyệt đặt phòng này trước khi admin duyệt lần cuối.</p>
            
            <p style="text-align: center;">
                <a href="' . $vars['booking_url'] . '" class="button">Xem và duyệt đặt phòng</a>
            </p>
        </div>
        <div class="footer">
            <p>© ' . $vars['current_year'] . ' ' . htmlspecialchars($vars['site_name']) . '. All rights reserved.</p>
        </div>
    </div>
</body>
</html>';
    }
    
    /**
     * Template thông báo owner đã duyệt
     */
    private function getOwnerApprovalNotificationTemplate($vars) {
        return '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #10b981; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .success-box { background: #d1fae5; padding: 15px; margin: 10px 0; border-left: 4px solid #10b981; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; padding: 10px 20px; background: #10b981; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Đặt phòng đã được chủ khách sạn duyệt</h1>
        </div>
        <div class="content">
            <p>Xin chào <strong>' . htmlspecialchars($vars['customer_name']) . '</strong>,</p>
            
            <div class="success-box">
                <h3>Tin tốt!</h3>
                <p>Đặt phòng của bạn tại <strong>' . htmlspecialchars($vars['hotel_name']) . '</strong> đã được chủ khách sạn duyệt.</p>
                <p><strong>Mã đặt phòng:</strong> #' . $vars['booking_id'] . '</p>
                <p><strong>Check-in:</strong> ' . htmlspecialchars($vars['check_in']) . '</p>
                <p><strong>Check-out:</strong> ' . htmlspecialchars($vars['check_out']) . '</p>
            </div>
            
            <p>Đặt phòng của bạn đang chờ admin duyệt lần cuối. Chúng tôi sẽ thông báo cho bạn ngay khi được xác nhận.</p>
            
            <p style="text-align: center;">
                <a href="' . $vars['booking_url'] . '" class="button">Xem chi tiết đặt phòng</a>
            </p>
        </div>
        <div class="footer">
            <p>© ' . $vars['current_year'] . ' ' . htmlspecialchars($vars['site_name']) . '. All rights reserved.</p>
        </div>
    </div>
</body>
</html>';
    }
    
    /**
     * Template cập nhật trạng thái booking
     */
    private function getBookingStatusUpdateTemplate($vars) {
        $statusColors = [
            'Chờ duyệt' => '#ff9800',
            'Đã xác nhận' => '#4CAF50',
            'Đã hủy' => '#f44336'
        ];
        
        $newStatusColor = $statusColors[$vars['new_status']] ?? '#333';
        
        return '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: ' . $newStatusColor . '; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .status-box { background: white; padding: 15px; margin: 10px 0; border-left: 4px solid ' . $newStatusColor . '; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; padding: 10px 20px; background: ' . $newStatusColor . '; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Cập nhật trạng thái đơn hàng</h1>
        </div>
        <div class="content">
            <p>Xin chào <strong>' . htmlspecialchars($vars['customer_name']) . '</strong>,</p>
            <p>Đơn hàng của bạn đã được cập nhật trạng thái:</p>
            
            <div class="status-box">
                <p><strong>Mã đơn hàng:</strong> #' . $vars['booking_id'] . '</p>
                <p><strong>Tên dịch vụ:</strong> ' . htmlspecialchars($vars['item_name']) . '</p>
                <p><strong>Trạng thái cũ:</strong> ' . htmlspecialchars($vars['old_status']) . '</p>
                <p><strong>Trạng thái mới:</strong> <strong style="color: ' . $newStatusColor . ';">' . htmlspecialchars($vars['new_status']) . '</strong></p>
                ' . (!empty($vars['reason']) ? '<p><strong>Lý do:</strong> ' . htmlspecialchars($vars['reason']) . '</p>' : '') . '
            </div>
            
            <p style="text-align: center;">
                <a href="' . $vars['booking_url'] . '" class="button">Xem chi tiết đơn hàng</a>
            </p>
        </div>
        <div class="footer">
            <p>© ' . $vars['current_year'] . ' ' . htmlspecialchars($vars['site_name']) . '. All rights reserved.</p>
            <p>Nếu có thắc mắc, vui lòng liên hệ: ' . htmlspecialchars($vars['support_email']) . '</p>
        </div>
    </div>
</body>
</html>';
    }
    
    /**
     * Chuyển đổi payment status sang text tiếng Việt
     */
    private function getPaymentStatusText($status) {
        $statusMap = [
            'pending' => 'Chờ thanh toán',
            'paid' => 'Đã thanh toán',
            'cancelled' => 'Đã hủy',
            'refunded' => 'Đã hoàn tiền'
        ];
        return $statusMap[$status] ?? $status;
    }
    
    /**
     * Chuyển đổi booking status sang text tiếng Việt
     */
    private function getBookingStatusText($status) {
        $statusMap = [
            'pending' => 'Chờ duyệt',
            'confirmed' => 'Đã xác nhận',
            'cancelled' => 'Đã hủy',
            'completed' => 'Hoàn thành'
        ];
        return $statusMap[$status] ?? $status;
    }
}

