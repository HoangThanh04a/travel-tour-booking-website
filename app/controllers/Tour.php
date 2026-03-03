<?php
/**
 * Tour Controller
 * Xử lý trang tour du lịch
 */

class TourController extends Controller {
    
    private $tourModel;

    public function __construct() {
        $this->tourModel = $this->model('TourModel');
    }

    public function index() {
        // Lấy tham số tìm kiếm và filter
        $keyword = $_GET['search'] ?? '';
        $type = $_GET['type'] ?? '';
        $departureType = $_GET['departure_type'] ?? '';
        $sort = $_GET['sort'] ?? 'latest';
        $region = $_GET['region'] ?? '';
        $province = $_GET['province'] ?? '';
        $priceMin = $_GET['price_min'] ?? '';
        $priceMax = $_GET['price_max'] ?? '';
        $duration = $_GET['duration'] ?? '';
        $people = $_GET['people'] ?? '';

        // Tìm kiếm tour với các filter mới
        $filters = [
            'keyword' => $keyword,
            'type' => $type,
            'departure_type' => $departureType,
            'sort' => $sort,
            'region' => $region,
            'province' => $province,
            'price_min' => $priceMin,
            'price_max' => $priceMax,
            'duration' => $duration,
            'people' => $people
        ];

        // Kiểm tra xem có filter nào được áp dụng không
        $hasFilters = !empty($keyword) || !empty($type) || !empty($departureType) || 
                     !empty($region) || !empty($province) || !empty($priceMin) || !empty($priceMax) || 
                     !empty($duration) || !empty($people) || $sort !== 'latest';

        if ($hasFilters) {
            $tours = $this->tourModel->searchToursAdvanced($filters);
        } else {
            $tours = $this->tourModel->getAllTours();
        }

        // Lấy danh sách loại tour để filter
        $tourTypes = $this->tourModel->getTourTypes();

        $data = [
            'title' => 'Đặt Tour Du Lịch - ' . APP_NAME,
            'tours' => $tours,
            'tourTypes' => $tourTypes,
            'keyword' => $keyword,
            'selectedType' => $type,
            'selectedDepartureType' => $departureType,
            'selectedSort' => $sort
        ];

        $this->view('tour/index', $data);
    }

    /**
     * AJAX endpoint để tìm kiếm tour
     */
    public function searchAjax() {
        header('Content-Type: application/json; charset=utf-8');
        
        // Lấy tham số tìm kiếm và filter
        $keyword = $_GET['search'] ?? '';
        $type = $_GET['type'] ?? '';
        $departureType = $_GET['departure_type'] ?? '';
        $sort = $_GET['sort'] ?? 'latest';
        $region = $_GET['region'] ?? '';
        $province = $_GET['province'] ?? '';
        $priceMin = $_GET['price_min'] ?? '';
        $priceMax = $_GET['price_max'] ?? '';
        $duration = $_GET['duration'] ?? '';
        $people = $_GET['people'] ?? '';

        // Tìm kiếm tour với các filter
        $filters = [
            'keyword' => $keyword,
            'type' => $type,
            'departure_type' => $departureType,
            'sort' => $sort,
            'region' => $region,
            'province' => $province,
            'price_min' => $priceMin,
            'price_max' => $priceMax,
            'duration' => $duration,
            'people' => $people
        ];

        // Kiểm tra xem có filter nào được áp dụng không
        $hasFilters = !empty($keyword) || !empty($type) || !empty($departureType) || 
                     !empty($region) || !empty($province) || !empty($priceMin) || !empty($priceMax) || 
                     !empty($duration) || !empty($people) || $sort !== 'latest';

        try {
            if ($hasFilters) {
                $tours = $this->tourModel->searchToursAdvanced($filters);
            } else {
                $tours = $this->tourModel->getAllTours();
            }

            // Đảm bảo $tours là array
            if (!is_array($tours)) {
                $tours = [];
            }

            // Chuyển đổi tours thành array để JSON encode
            $toursArray = [];
            foreach ($tours as $tour) {
                if (is_object($tour)) {
                    $toursArray[] = [
                        'id' => $tour->id ?? 0,
                        'name' => $tour->name ?? '',
                        'image' => $tour->image ?? '',
                        'price' => $tour->price ?? 0,
                        'rating' => $tour->rating ?? 4.8,
                        'duration' => $tour->duration ?? '3 ngày 2 đêm',
                        'departure_type' => $tour->departure_type ?? 'flexible',
                        'slug' => $tour->slug ?? ''
                    ];
                }
            }

            echo json_encode([
                'success' => true,
                'tours' => $toursArray,
                'count' => count($toursArray),
                'hasFilters' => $hasFilters
            ], JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'Có lỗi xảy ra: ' . $e->getMessage(),
                'tours' => [],
                'count' => 0,
                'hasFilters' => $hasFilters
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    public function detail($id) {
        // Lấy thông tin chi tiết tour
        $tour = $this->tourModel->getTourById($id);

        if (!$tour) {
            $this->redirect(SITE_URL . '/tour');
        }

        // Lấy thông tin user nếu đã đăng nhập để tự động điền form
        $userData = null;
        if (isset($_SESSION['user_id'])) {
            $userModel = $this->model('UserModel');
            $userData = $userModel->getUserById($_SESSION['user_id']);
        }

        // Tính số lượng còn lại của tour
        $maxPeople = (int)($tour->max_people ?? 0);
        $bookingModel = $this->model('BookingModel');
        $bookedCount = $bookingModel->getTourBookedCount($id);
        $remaining = max(0, $maxPeople - $bookedCount);

        $data = [
            'title' => $tour->name . ' - ' . APP_NAME,
            'tour' => $tour,
            'user' => $userData,
            'remaining' => $remaining
        ];

        $this->view('tour/detail', $data);
    }

    public function book($id) {
        $tour = $this->tourModel->getTourById($id);
        
        if (!$tour) {
            $_SESSION['error'] = 'Tour không tồn tại!';
            $this->redirect(SITE_URL . '/tour');
            return;
        }

        // Xử lý đặt tour
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Validation
            $errors = [];
            if (empty($_POST['name'])) {
                $errors[] = 'Vui lòng nhập họ tên!';
            }
            if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Vui lòng nhập email hợp lệ!';
            }
            if (empty($_POST['phone'])) {
                $errors[] = 'Vui lòng nhập số điện thoại!';
            }
            if (empty($_POST['date'])) {
                $errors[] = 'Vui lòng chọn ngày khởi hành!';
            } else {
                // Kiểm tra ngày đặt tour phải cách thời gian hiện tại ít nhất 24 tiếng
                $bookingDate = new DateTime($_POST['date']);
                $currentDate = new DateTime();
                $minBookingDate = clone $currentDate;
                $minBookingDate->modify('+24 hours');
                
                if ($bookingDate < $minBookingDate) {
                    $errors[] = 'Ngày khởi hành phải cách thời gian hiện tại ít nhất 24 tiếng. Vui lòng chọn ngày khác!';
                }
            }

            // Kiểm tra sức chứa còn lại
            $adults = (int)($_POST['adults'] ?? 1);
            $children = (int)($_POST['children'] ?? 0);
            $requested = max(0, $adults) + max(0, $children);

            $bookingModel = $this->model('BookingModel');
            $bookedCount = $bookingModel->getTourBookedCount($id);
            $remaining = max(0, (int)($tour->max_people ?? 0) - $bookedCount);

            if ($remaining <= 0) {
                $errors[] = 'Tour đã hết chỗ!';
            } elseif ($requested > $remaining) {
                $errors[] = 'Chỉ còn ' . $remaining . ' chỗ trống. Vui lòng giảm số lượng.';
            }

            // Kiểm tra duplicate booking (nếu user đã đăng nhập)
            $userId = $_SESSION['user_id'] ?? null;
            if ($userId) {
                if ($bookingModel->hasExistingBooking($userId, $id, $_POST['date'])) {
                    $errors[] = 'Bạn đã đặt tour này cho ngày này rồi. Vui lòng chọn ngày khác hoặc kiểm tra lại booking của bạn.';
                }

                // Kiểm tra conflict thời gian với các tour khác
                if ($bookingModel->hasTimeConflict($userId, $_POST['date'], $tour->duration ?? '')) {
                    $errors[] = 'Bạn đã có tour khác trong khoảng thời gian này. Vui lòng chọn ngày khác hoặc hủy tour cũ trước.';
                }
            }
            
            if (!empty($errors)) {
                $_SESSION['error'] = implode('<br>', $errors);
                $this->redirect(SITE_URL . '/tour/detail/' . $id);
                return;
            }

            // Xử lý form đặt tour
            $bookingData = [
                'tour_id' => $id,
                'user_id' => $_SESSION['user_id'] ?? null,
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'adults' => $adults,
                'children' => $children,
                'date' => $_POST['date'],
                'message' => trim($_POST['message'] ?? '')
            ];

            // Tạo booking (sẽ tự động set status = 'pending', payment_status = 'pending')
            $bookingId = $this->tourModel->createBooking($bookingData);
            
            if ($bookingId) {
                // Gửi email xác nhận đặt tour
                try {
                    require_once APP_PATH . 'helpers/EmailService.php';
                    $emailService = new EmailService();
                    $bookingModel = $this->model('BookingModel');
                    $booking = $bookingModel->getTourBookingById($bookingId);
                    if ($booking) {
                        error_log('Attempting to send booking confirmation email to: ' . $booking->email);
                        $emailResult = $emailService->sendTourBookingConfirmation($booking, $tour);
                        if ($emailResult) {
                            error_log('Booking confirmation email sent successfully');
                        } else {
                            error_log('Failed to send booking confirmation email');
                        }
                    } else {
                        error_log('Booking not found for ID: ' . $bookingId);
                    }
                } catch (Exception $e) {
                    error_log('Email sending exception: ' . $e->getMessage());
                    error_log('Stack trace: ' . $e->getTraceAsString());
                } catch (Error $e) {
                    error_log('Email sending fatal error: ' . $e->getMessage());
                    error_log('Stack trace: ' . $e->getTraceAsString());
                }
                
                $_SESSION['booking_id'] = $bookingId;
                $_SESSION['success'] = 'Đặt tour thành công! Vui lòng thanh toán để hoàn tất đơn hàng.';
                
                // Redirect đến trang thanh toán
                $this->redirect(SITE_URL . '/payment/tour/' . $bookingId);
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi đặt tour, vui lòng thử lại!';
                $this->redirect(SITE_URL . '/tour/detail/' . $id);
            }
        } else {
            // Lấy thông tin user nếu đã đăng nhập để tự động điền form
            $userData = null;
            if (isset($_SESSION['user_id'])) {
                $userModel = $this->model('UserModel');
                $userData = $userModel->getUserById($_SESSION['user_id']);
            }
            
            // Hiển thị form đặt tour
            $data = [
                'title' => 'Đặt tour: ' . $tour->name . ' - ' . APP_NAME,
                'tour' => $tour,
                'user' => $userData
            ];

            $this->view('tour/book', $data);
        }
    }

    /**
     * Trang thành công sau khi đặt tour
     */
    public function success($id) {
        $tour = $this->tourModel->getTourById($id);
        
        if (!$tour) {
            $_SESSION['error'] = 'Tour không tồn tại!';
            $this->redirect(SITE_URL . '/tour');
            return;
        }

        $bookingId = $_SESSION['booking_id'] ?? null;
        $booking = null;
        
        if ($bookingId) {
            $bookingModel = $this->model('BookingModel');
            $booking = $bookingModel->getTourBookingById($bookingId);
            unset($_SESSION['booking_id']);
        }

        $data = [
            'title' => 'Đặt tour thành công - ' . APP_NAME,
            'tour' => $tour,
            'booking' => $booking
        ];

        $this->view('tour/success', $data);
    }

    /**
     * Hiển thị form hủy tour (cho booking đã thanh toán)
     */
    public function cancelTour($bookingId) {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập!';
            $this->redirect(SITE_URL . '/user/login');
            return;
        }

        $bookingModel = $this->model('BookingModel');
        $booking = $bookingModel->getTourBookingById($bookingId);
        
        // Kiểm tra booking có tồn tại
        if (!$booking) {
            $_SESSION['error'] = 'Booking không tồn tại!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Kiểm tra booking có thuộc về user hiện tại không
        if ($booking->user_id != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Bạn không có quyền hủy booking này!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Chỉ cho phép hủy khi đã thanh toán
        if ($booking->payment_status !== 'paid') {
            $_SESSION['error'] = 'Chỉ có thể hủy tour đã thanh toán qua form này!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Kiểm tra đã hủy chưa
        if ($booking->booking_status === 'cancelled') {
            $_SESSION['error'] = 'Tour này đã được hủy rồi!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Lấy thông tin tour
        $tour = $this->tourModel->getTourById($booking->tour_id);
        
        if (!$tour) {
            $_SESSION['error'] = 'Tour không tồn tại!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        $data = [
            'title' => 'Hủy đặt tour - ' . APP_NAME,
            'booking' => $booking,
            'tour' => $tour,
            'step' => $_GET['step'] ?? '1' // step 1: form thông tin, step 2: nhập lý do
        ];
        
        $this->view('tour/cancel-tour', $data);
    }
    
    /**
     * Xử lý hủy tour (bước 2: xác nhận và lưu lý do)
     */
    public function processCancelTour() {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập!';
            $this->redirect(SITE_URL . '/user/login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        $bookingId = $_POST['booking_id'] ?? 0;
        $cancellationReason = trim($_POST['cancellation_reason'] ?? '');
        
        if (empty($cancellationReason)) {
            $_SESSION['error'] = 'Vui lòng nhập lý do hủy tour!';
            $this->redirect(SITE_URL . '/tour/cancel-tour/' . $bookingId . '?step=2');
            return;
        }
        
        $bookingModel = $this->model('BookingModel');
        $booking = $bookingModel->getTourBookingById($bookingId);
        
        // Kiểm tra booking có tồn tại
        if (!$booking) {
            $_SESSION['error'] = 'Booking không tồn tại!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Kiểm tra booking có thuộc về user hiện tại không
        if ($booking->user_id != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Bạn không có quyền hủy booking này!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Chỉ cho phép hủy khi đã thanh toán
        if ($booking->payment_status !== 'paid') {
            $_SESSION['error'] = 'Chỉ có thể hủy tour đã thanh toán!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Kiểm tra đã hủy chưa
        if ($booking->booking_status === 'cancelled') {
            $_SESSION['error'] = 'Tour này đã được hủy rồi!';
            $this->redirect(SITE_URL . '/user/bookings');
            return;
        }
        
        // Cập nhật booking status thành cancelled và lưu lý do
        if ($bookingModel->updateBookingStatus($bookingId, 'cancelled')) {
            // Cập nhật payment status thành cancelled để đánh dấu cần hoàn tiền
            $bookingModel->updatePaymentStatus($bookingId, 'cancelled');
            
            // Lưu lý do hủy vào message field
            $bookingModel->updateCancellationReason($bookingId, $cancellationReason);
            
            $_SESSION['success'] = 'Hệ thống sẽ kiểm tra lại thông tin và sẽ hoàn tiền lại cho bạn trong vòng 1 ngày.';
        } else {
            $_SESSION['error'] = 'Có lỗi xảy ra khi hủy booking, vui lòng thử lại!';
        }
        
        $this->redirect(SITE_URL . '/user/bookings');
    }

    /**
     * Script để tự động cập nhật region cho các destination dựa trên location
     * Chạy script này một lần để sửa tất cả region trong database
     * 
     * Cách chạy: Truy cập http://localhost/TripAI/tour/fix-destinations-region
     * Hoặc chạy từ command line: php -r "require 'app/controllers/Tour.php';"
     */
    public function fixDestinationsRegion() {
        // Mapping các tỉnh thành theo miền
        $provincesByRegion = [
            'north' => [
                'Hà Nội', 'Hải Phòng', 'Hải Dương', 'Hưng Yên', 'Hà Nam', 'Nam Định', 'Thái Bình',
                'Ninh Bình', 'Bắc Ninh', 'Vĩnh Phúc', 'Quảng Ninh', 'Lào Cai', 'Yên Bái', 'Tuyên Quang',
                'Hà Giang', 'Cao Bằng', 'Bắc Kạn', 'Thái Nguyên', 'Lạng Sơn', 'Bắc Giang', 'Phú Thọ',
                'Điện Biên', 'Lai Châu', 'Sơn La', 'Hòa Bình', 'Sapa', 'Sa Pa', 'Hạ Long'
            ],
            'central' => [
                'Đà Nẵng', 'Quảng Nam', 'Quảng Ngãi', 'Bình Định', 'Phú Yên', 'Khánh Hòa', 'Ninh Thuận',
                'Bình Thuận', 'Thừa Thiên Huế', 'Huế', 'Quảng Trị', 'Quảng Bình', 'Hà Tĩnh', 'Nghệ An',
                'Thanh Hóa', 'Kon Tum', 'Gia Lai', 'Đắk Lắk', 'Đắk Nông', 'Lâm Đồng', 'Đà Lạt', 'Hội An', 'Nha Trang'
            ],
            'south' => [
                'Hồ Chí Minh', 'TP.HCM', 'Sài Gòn', 'Bình Dương', 'Đồng Nai', 'Bà Rịa', 'Vũng Tàu',
                'Tây Ninh', 'Bình Phước', 'Long An', 'Đồng Tháp', 'An Giang', 'Kiên Giang', 'Cà Mau',
                'Bạc Liêu', 'Sóc Trăng', 'Trà Vinh', 'Bến Tre', 'Vĩnh Long', 'Tiền Giang', 'Cần Thơ',
                'Hậu Giang', 'Phú Quốc', 'Mekong', 'Mê Kông'
            ]
        ];

        try {
            $db = new Database();
            
            // Lấy tất cả destinations
            $db->query('SELECT id, name, location FROM destinations');
            $destinations = $db->resultSet();
            
            $updated = 0;
            $notFound = [];
            
            foreach ($destinations as $dest) {
                $location = $dest->location ?? '';
                $name = $dest->name ?? '';
                $found = false;
                
                // Tìm region dựa trên location hoặc name
                foreach ($provincesByRegion as $region => $provinces) {
                    foreach ($provinces as $province) {
                        if (stripos($location, $province) !== false || stripos($name, $province) !== false) {
                            // Cập nhật region
                            $db->query('UPDATE destinations SET region = :region WHERE id = :id');
                            $db->bind(':region', $region);
                            $db->bind(':id', $dest->id);
                            $db->execute();
                            $updated++;
                            $found = true;
                            echo "Updated: {$dest->name} ({$dest->location}) -> {$region}\n";
                            break 2;
                        }
                    }
                }
                
                if (!$found) {
                    $notFound[] = "{$dest->name} ({$dest->location})";
                }
            }
            
            echo "\n=== Summary ===\n";
            echo "Updated: {$updated} destinations\n";
            if (!empty($notFound)) {
                echo "Not found (need manual update):\n";
                foreach ($notFound as $item) {
                    echo "  - {$item}\n";
                }
            }
            
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage() . "\n";
        }
    }
}

