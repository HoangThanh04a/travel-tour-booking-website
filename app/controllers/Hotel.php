<?php
/**
 * Hotel Controller
 * Xử lý trang khách sạn
 */

class HotelController extends Controller {
    
    private $hotelModel;

    public function __construct() {
        $this->hotelModel = $this->model('HotelModel');
    }

    public function index() {
        // Lấy tham số tìm kiếm và filter
        $location = $_GET['location'] ?? '';
        $checkin = $_GET['checkin'] ?? '';
        $checkout = $_GET['checkout'] ?? '';
        $region = $_GET['region'] ?? '';
        $city = $_GET['city'] ?? '';
        $priceMin = $_GET['price_min'] ?? '';
        $priceMax = $_GET['price_max'] ?? '';
        $stars = $_GET['stars'] ?? '';
        $rating = $_GET['rating'] ?? '';
        $sort = $_GET['sort'] ?? 'latest';

        // Tạo filters object
        $filters = [
            'location' => $location,
            'checkin' => $checkin,
            'checkout' => $checkout,
            'region' => $region,
            'city' => $city,
            'price_min' => $priceMin,
            'price_max' => $priceMax,
            'stars' => $stars,
            'rating' => $rating,
            'sort' => $sort
        ];

        // Kiểm tra xem có filter nào được áp dụng không
        $hasFilters = !empty($location) || !empty($checkin) || !empty($checkout) || 
                     !empty($region) || !empty($city) || !empty($priceMin) || 
                     !empty($priceMax) || !empty($stars) || !empty($rating) || 
                     $sort !== 'latest';

        // Tìm kiếm nâng cao hoặc lấy danh sách
        if ($hasFilters) {
            $hotels = $this->hotelModel->searchHotelsAdvanced($filters);
        } else {
            $hotels = $this->hotelModel->getAllHotels();
        }

        $data = [
            'title' => 'Đặt Khách Sạn - ' . APP_NAME,
            'hotels' => $hotels,
            'filters' => $filters
        ];

        $this->view('hotel/index', $data);
    }

    /**
     * AJAX endpoint để tìm kiếm khách sạn
     */
    public function searchAjax() {
        header('Content-Type: application/json; charset=utf-8');
        
        // Lấy tham số tìm kiếm và filter
        $location = $_GET['location'] ?? '';
        $checkin = $_GET['checkin'] ?? '';
        $checkout = $_GET['checkout'] ?? '';
        $region = $_GET['region'] ?? '';
        $city = $_GET['city'] ?? '';
        $priceMin = $_GET['price_min'] ?? '';
        $priceMax = $_GET['price_max'] ?? '';
        $stars = $_GET['stars'] ?? '';
        $rating = $_GET['rating'] ?? '';
        $sort = $_GET['sort'] ?? 'latest';

        // Tạo filters object
        $filters = [
            'location' => $location,
            'checkin' => $checkin,
            'checkout' => $checkout,
            'region' => $region,
            'city' => $city,
            'price_min' => $priceMin,
            'price_max' => $priceMax,
            'stars' => $stars,
            'rating' => $rating,
            'sort' => $sort
        ];

        // Kiểm tra xem có filter nào được áp dụng không
        $hasFilters = !empty($location) || !empty($checkin) || !empty($checkout) || 
                     !empty($region) || !empty($city) || !empty($priceMin) || 
                     !empty($priceMax) || !empty($stars) || !empty($rating) || 
                     $sort !== 'latest';

        // Tìm kiếm nâng cao hoặc lấy danh sách
        if ($hasFilters) {
            $hotels = $this->hotelModel->searchHotelsAdvanced($filters);
        } else {
            $hotels = $this->hotelModel->getAllHotels();
        }

        // Chuyển đổi hotels thành array để JSON encode
        $hotelsArray = [];
        foreach ($hotels as $hotel) {
            // Tính type từ stars (ví dụ: "Khách sạn 5 sao")
            $type = 'Khách sạn';
            if (isset($hotel->stars) && $hotel->stars > 0) {
                $type = 'Khách sạn ' . $hotel->stars . ' sao';
            }
            
            $hotelsArray[] = [
                'id' => $hotel->id ?? 0,
                'name' => $hotel->name ?? '',
                'image' => $hotel->image ?? '',
                'price' => $hotel->price ?? 0,
                'rating' => $hotel->rating ?? 4.5,
                'stars' => $hotel->stars ?? 3,
                'address' => $hotel->address ?? '',
                'city' => $hotel->city ?? '',
                'region' => $hotel->region ?? '',
                'owner_name' => $hotel->owner_name ?? '',
                'type' => $type,
                'slug' => $hotel->slug ?? ''
            ];
        }

        echo json_encode([
            'success' => true,
            'hotels' => $hotelsArray,
            'count' => count($hotelsArray),
            'hasFilters' => $hasFilters
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function detail($id) {
        // Lấy thông tin chi tiết khách sạn
        $hotel = $this->hotelModel->getHotelById($id);

        if (!$hotel) {
            $this->redirect(SITE_URL . '/hotel');
        }

        $data = [
            'title' => $hotel->name . ' - ' . APP_NAME,
            'hotel' => $hotel
        ];

        $this->view('hotel/detail', $data);
    }

    public function book($id) {
        // Xử lý đặt phòng
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Hỗ trợ cả check_in/check_out và checkin/checkout
            $checkIn = $_POST['check_in'] ?? $_POST['checkin'] ?? '';
            $checkOut = $_POST['check_out'] ?? $_POST['checkout'] ?? '';
            $roomId = !empty($_POST['room_id']) ? (int)$_POST['room_id'] : null;
            $adults = isset($_POST['adults']) ? (int)$_POST['adults'] : 1;
            $children = isset($_POST['children']) ? (int)$_POST['children'] : 0;
            $rooms = isset($_POST['rooms']) ? (int)$_POST['rooms'] : 1;
            
            // Validate ngày check-in và check-out
            if (!empty($checkIn) && !empty($checkOut)) {
                $checkInDate = new DateTime($checkIn);
                $checkOutDate = new DateTime($checkOut);
                $currentDate = new DateTime();
                $minCheckInDate = clone $currentDate;
                $minCheckInDate->modify('+24 hours');
                
                // Kiểm tra check-in phải cách thời gian hiện tại ít nhất 24 tiếng
                if ($checkInDate < $minCheckInDate) {
                    $_SESSION['error'] = 'Ngày nhận phòng phải cách thời gian hiện tại ít nhất 24 tiếng. Vui lòng chọn ngày khác!';
                    $this->redirect(SITE_URL . '/hotel/detail/' . $id);
                    return;
                }
                
                // Kiểm tra check-out phải sau check-in
                if ($checkOutDate <= $checkInDate) {
                    $_SESSION['error'] = 'Ngày check-out phải sau ngày check-in!';
                    $this->redirect(SITE_URL . '/hotel/detail/' . $id);
                    return;
                }
            }
            
            // Tính tổng giá nếu có room_id
            $totalPrice = null;
            if ($roomId) {
                $room = $this->hotelModel->getRoomById($roomId);
                if ($room && $room->hotel_id == $id) {
                    $roomPrice = $room->discount_price ?? $room->price;
                    // Tính số đêm
                    if (!empty($checkIn) && !empty($checkOut)) {
                        $checkInDate = new DateTime($checkIn);
                        $checkOutDate = new DateTime($checkOut);
                        $nights = $checkInDate->diff($checkOutDate)->days;
                        if ($nights > 0) {
                            $totalPrice = $roomPrice * $rooms * $nights;
                        }
                    }
                }
            }
            
            $bookingData = [
                'hotel_id' => $id,
                'room_id' => $roomId,
                'user_id' => $_SESSION['user_id'] ?? null,
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'adults' => $adults,
                'children' => $children,
                'rooms' => $rooms,
                'total_price' => $totalPrice,
                'message' => $_POST['message'] ?? ''
            ];

            $bookingId = $this->hotelModel->createBooking($bookingData);
            if ($bookingId) {
                // Gửi email xác nhận đặt phòng cho khách hàng
                try {
                    require_once APP_PATH . 'helpers/EmailService.php';
                    $emailService = new EmailService();
                    $booking = $this->hotelModel->getHotelBookingById($bookingId);
                    if ($booking) {
                        // Gửi email cho khách hàng
                        $emailService->sendHotelBookingConfirmation($booking, $hotel);
                        
                        // Gửi email cho hotelowner nếu có
                        if (!empty($hotel->owner_id)) {
                            $userModel = $this->model('UserModel');
                            $owner = $userModel->getUserById($hotel->owner_id);
                            if ($owner) {
                                $emailService->sendNewBookingNotificationToOwner($booking, $hotel, $owner);
                            }
                        }
                    }
                } catch (Exception $e) {
                    error_log('Email sending error: ' . $e->getMessage());
                }
                
                // Redirect đến trang thanh toán
                $this->redirect(SITE_URL . '/payment/hotel/' . $bookingId);
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
                $this->redirect(SITE_URL . '/hotel/detail/' . $id);
            }
        }

        $hotel = $this->hotelModel->getHotelById($id);
        
        if (!$hotel) {
            $_SESSION['error'] = 'Khách sạn không tồn tại!';
            $this->redirect(SITE_URL . '/hotel');
            return;
        }
        
        $data = [
            'title' => 'Đặt phòng: ' . $hotel->name . ' - ' . APP_NAME,
            'hotel' => $hotel
        ];

        $this->view('hotel/book', $data);
    }

    /**
     * Trang thành công sau khi đặt phòng
     * Xử lý URL: /hotel/book/success/{id}
     */
    public function success($id) {
        // Nếu $id là 'success', lấy hotel_id từ param tiếp theo
        if ($id === 'success' && !empty($this->params)) {
            $id = $this->params[0] ?? null;
        }
        
        if (!$id || !is_numeric($id)) {
            $_SESSION['error'] = 'Khách sạn không tồn tại!';
            $this->redirect(SITE_URL . '/hotel');
            return;
        }
        
        $hotel = $this->hotelModel->getHotelById($id);
        
        if (!$hotel) {
            $_SESSION['error'] = 'Khách sạn không tồn tại!';
            $this->redirect(SITE_URL . '/hotel');
            return;
        }

        $bookingId = $_SESSION['booking_id'] ?? null;
        $booking = null;
        
        if ($bookingId) {
            $booking = $this->hotelModel->getHotelBookingById($bookingId);
            unset($_SESSION['booking_id']);
        }

        $data = [
            'title' => 'Đặt phòng thành công - ' . APP_NAME,
            'hotel' => $hotel,
            'booking' => $booking
        ];

        $this->view('hotel/success', $data);
    }

    public function search() {
        $location = isset($_GET['location']) ? $_GET['location'] : '';
        $checkin = isset($_GET['checkin']) ? $_GET['checkin'] : '';
        $checkout = isset($_GET['checkout']) ? $_GET['checkout'] : '';
        
        $hotels = $this->hotelModel->searchHotels($location, $checkin, $checkout);

        $data = [
            'title' => 'Tìm kiếm khách sạn - ' . APP_NAME,
            'hotels' => $hotels,
            'location' => $location,
            'checkin' => $checkin,
            'checkout' => $checkout
        ];

        $this->view('hotel/search', $data);
    }
}

