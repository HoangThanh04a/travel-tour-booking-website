<?php
/**
 * Tour Detail Controller
 * Xử lý trang chi tiết tour
 */

class TourDetailController extends Controller {
    
    private $tourModel;
    private $destinationModel;
    private $reviewModel;

    public function __construct() {
        $this->tourModel = $this->model('TourModel');
        $this->destinationModel = $this->model('Destination');
        $this->reviewModel = $this->model('ReviewModel');
    }

    /**
     * Trang chi tiết tour
     */
    public function index($id) {
        $tour = $this->tourModel->getTourById($id);
        
        if (!$tour) {
            $_SESSION['error'] = 'Tour không tồn tại!';
            $this->redirect(SITE_URL . '/tour');
            return;
        }

        // Lấy thông tin điểm đến
        $destination = $this->destinationModel->getDestinationById($tour->destination_id);
        
        // Lấy đánh giá của tour
        $reviews = $this->reviewModel->getReviewsByDestination($tour->destination_id);

        // Parse gallery nếu có
        $gallery = [];
        if (!empty($tour->gallery)) {
            $gallery = json_decode($tour->gallery, true);
            if (!is_array($gallery)) {
                $gallery = [];
            }
        }

        // Lấy thông tin user nếu đã đăng nhập để tự động điền form
        $userData = null;
        $hasIncompleteBooking = false;
        $latestIncompleteBooking = null;
        if (isset($_SESSION['user_id'])) {
            $userModel = $this->model('UserModel');
            $userData = $userModel->getUserById($_SESSION['user_id']);
            
            // Kiểm tra user có tour booking chưa hoàn thành không
            $bookingModel = $this->model('BookingModel');
            $hasIncompleteBooking = $bookingModel->hasIncompleteTourBooking($_SESSION['user_id']);
            if ($hasIncompleteBooking) {
                $latestIncompleteBooking = $bookingModel->getLatestIncompleteTourBooking($_SESSION['user_id']);
            }
        }

        $data = [
            'title' => $tour->name . ' - ' . APP_NAME,
            'tour' => $tour,
            'destination' => $destination,
            'reviews' => $reviews,
            'user' => $userData,
            'gallery' => $gallery,
            'hasIncompleteBooking' => $hasIncompleteBooking,
            'latestIncompleteBooking' => $latestIncompleteBooking
        ];

        $this->view('tour/detail', $data);
    }

    /**
     * Đặt tour
     */
    public function book($id) {
        $tour = $this->tourModel->getTourById($id);
        
        if (!$tour) {
            $_SESSION['error'] = 'Tour không tồn tại!';
            $this->redirect(SITE_URL . '/tour');
            return;
        }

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

            $bookingData = [
                'tour_id' => $id,
                'user_id' => $_SESSION['user_id'] ?? null,
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'adults' => $adults,
                'children' => $children,
                'date' => $_POST['date'] ?? '',
                'message' => trim($_POST['message'] ?? '')
            ];

            $bookingId = $this->tourModel->createBooking($bookingData);
            
            if ($bookingId) {
                $_SESSION['booking_id'] = $bookingId;
                $_SESSION['success'] = 'Đặt tour thành công! Vui lòng thanh toán để hoàn tất đơn hàng.';
                
                // Redirect đến trang thanh toán
                $this->redirect(SITE_URL . '/payment/tour/' . $bookingId);
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi đặt tour, vui lòng thử lại!';
                $this->redirect(SITE_URL . '/tour/detail/' . $id);
            }
        }

        // Lấy thông tin user nếu đã đăng nhập để tự động điền form
        $userData = null;
        if (isset($_SESSION['user_id'])) {
            $userModel = $this->model('UserModel');
            $userData = $userModel->getUserById($_SESSION['user_id']);
        }

        $data = [
            'title' => 'Đặt tour: ' . $tour->name . ' - ' . APP_NAME,
            'tour' => $tour,
            'user' => $userData
        ];

        $this->view('tour/book', $data);
    }
}

