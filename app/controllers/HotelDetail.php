<?php
/**
 * Hotel Detail Controller
 * Xử lý trang chi tiết hotel
 */

class HotelDetailController extends Controller {
    
    private $hotelModel;
    private $reviewModel;

    public function __construct() {
        $this->hotelModel = $this->model('HotelModel');
        $this->reviewModel = $this->model('ReviewModel');
    }

    /**
     * Trang chi tiết hotel
     */
    public function index($id) {
        $hotel = $this->hotelModel->getHotelById($id);
        
        if (!$hotel) {
            $_SESSION['error'] = 'Khách sạn không tồn tại!';
            $this->redirect(SITE_URL . '/hotel');
            return;
        }

        // Lấy đánh giá của hotel
        $reviews = $this->reviewModel->getReviewsByHotel($id);

        // Parse gallery nếu có
        $gallery = [];
        if (!empty($hotel->gallery)) {
            $gallery = json_decode($hotel->gallery, true);
            if (!is_array($gallery)) {
                $gallery = [];
            }
        }
        // Lọc bỏ các giá trị rỗng
        if (!empty($gallery)) {
            $gallery = array_filter($gallery);
        }

        // Parse amenities nếu có
        $amenities = [];
        if (!empty($hotel->amenities)) {
            $amenities = json_decode($hotel->amenities, true);
            if (!is_array($amenities)) {
                $amenities = [];
            }
        }
        // Lọc bỏ các giá trị rỗng
        if (!empty($amenities)) {
            $amenities = array_filter($amenities);
        }

        // Lấy danh sách phòng của hotel (lấy tất cả active rooms)
        $rooms = $this->hotelModel->getRoomsByHotelId($id, 'active');
        
        // Debug: Nếu không có rooms active, thử lấy tất cả rooms để kiểm tra
        if (empty($rooms)) {
            // Thử lấy tất cả rooms không filter status để debug
            $allRooms = $this->hotelModel->getRoomsByHotelId($id, null);
            // Nếu có rooms nhưng không active, có thể cần hiển thị cả inactive
            // Hoặc có thể do hotel_id không khớp
            // Tạm thời dùng allRooms nếu có
            if (!empty($allRooms)) {
                $rooms = $allRooms;
            }
        }
        
        // Debug: Log để kiểm tra
        error_log('Hotel Detail - Hotel ID: ' . $id);
        error_log('Hotel Detail - Rooms count: ' . count($rooms));
        if (!empty($rooms)) {
            error_log('Hotel Detail - First room hotel_id: ' . ($rooms[0]->hotel_id ?? 'N/A'));
            error_log('Hotel Detail - First room: ' . json_encode($rooms[0]));
        } else {
            error_log('Hotel Detail - No rooms found for hotel_id: ' . $id);
        }

        // Kiểm tra user có hotel booking chưa hoàn thành không
        $hasIncompleteBooking = false;
        $latestIncompleteBooking = null;
        if (isset($_SESSION['user_id'])) {
            $hasIncompleteBooking = $this->hotelModel->hasIncompleteHotelBooking($_SESSION['user_id']);
            if ($hasIncompleteBooking) {
                $latestIncompleteBooking = $this->hotelModel->getLatestIncompleteHotelBooking($_SESSION['user_id']);
            }
        }

        $data = [
            'title' => $hotel->name . ' - ' . APP_NAME,
            'hotel' => $hotel,
            'reviews' => $reviews,
            'gallery' => $gallery,
            'amenities' => $amenities,
            'rooms' => $rooms,
            'hasIncompleteBooking' => $hasIncompleteBooking,
            'latestIncompleteBooking' => $latestIncompleteBooking
        ];

        $this->view('hotel/detail', $data);
    }

    /**
     * Đặt phòng
     */
    public function book($id) {
        $hotel = $this->hotelModel->getHotelById($id);
        
        if (!$hotel) {
            $_SESSION['error'] = 'Khách sạn không tồn tại!';
            $this->redirect(SITE_URL . '/hotel');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $roomId = !empty($_POST['room_id']) ? (int)$_POST['room_id'] : null;
            $checkIn = $_POST['check_in'] ?? '';
            $checkOut = $_POST['check_out'] ?? '';
            $adults = isset($_POST['adults']) ? (int)$_POST['adults'] : 1;
            $children = isset($_POST['children']) ? (int)$_POST['children'] : 0;
            $rooms = isset($_POST['rooms']) ? (int)$_POST['rooms'] : 1;

            // Tính tổng giá nếu có room_id
            $totalPrice = null;
            if ($roomId) {
                $room = $this->hotelModel->getRoomById($roomId);
                if ($room && $room->hotel_id == $id) {
                    $roomPrice = $room->discount_price ?? $room->price;
                    // Tính số đêm
                    $checkInDate = new DateTime($checkIn);
                    $checkOutDate = new DateTime($checkOut);
                    $nights = $checkInDate->diff($checkOutDate)->days;
                    if ($nights > 0) {
                        $totalPrice = $roomPrice * $rooms * $nights;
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
                // Redirect đến trang thanh toán
                $this->redirect(SITE_URL . '/payment/hotel/' . $bookingId);
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
                $this->redirect(SITE_URL . '/hotel/detail/' . $id);
            }
        }

        // Lấy danh sách phòng của hotel
        $rooms = $this->hotelModel->getRoomsByHotelId($id, 'active');

        $data = [
            'title' => 'Đặt phòng: ' . $hotel->name . ' - ' . APP_NAME,
            'hotel' => $hotel,
            'rooms' => $rooms
        ];

        $this->view('hotel/book', $data);
    }

    /**
     * Trang thành công sau khi đặt phòng
     */
    public function success($id) {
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
}

