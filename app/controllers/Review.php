<?php
/**
 * Review Controller
 * Xử lý trang đánh giá cộng đồng
 */

class ReviewController extends Controller {
    
    private $reviewModel;

    public function __construct() {
        $this->reviewModel = $this->model('Review');
    }

    public function index() {
        // Lấy tham số filter và sort
        $filter = $_GET['filter'] ?? 'all';
        $sort = $_GET['sort'] ?? 'latest';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 12;
        
        // Lấy danh sách đánh giá với pagination
        $reviews = $this->reviewModel->getAllReviewsPaginated($page, $perPage, $filter, $sort);
        $totalReviews = $this->reviewModel->countAllReviews($filter);
        $totalPages = ceil($totalReviews / $perPage);
        
        // Lấy like status cho user (nếu đã đăng nhập)
        if (isset($_SESSION['user_id'])) {
            foreach ($reviews as $review) {
                $review->user_liked = $this->reviewModel->userLikedReview($review->id, $_SESSION['user_id']);
                // Images đã được parse trong model, chỉ cần đảm bảo là array
                if (!is_array($review->images)) {
                    $review->images = [];
                }
            }
        } else {
            foreach ($reviews as $review) {
                $review->user_liked = false;
                // Images đã được parse trong model, chỉ cần đảm bảo là array
                if (!is_array($review->images)) {
                    $review->images = [];
                }
            }
        }

        $data = [
            'title' => 'Đánh giá từ cộng đồng - ' . APP_NAME,
            'reviews' => $reviews,
            'currentFilter' => $filter,
            'currentSort' => $sort,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalReviews' => $totalReviews
        ];

        $this->view('review/index', $data);
    }

    public function create() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để đăng bài';
            $this->redirect(SITE_URL . '/user/login');
            return;
        }
        
        // Lấy danh sách destinations để chọn
        $destinationModel = $this->model('Destination');
        $destinations = $destinationModel->getAllDestinations();
        
        // Lấy danh sách destinations mà user đã hoàn thành tour
        $bookingModel = $this->model('BookingModel');
        $completedTours = $bookingModel->getUserCompletedTours($_SESSION['user_id']);
        $completedDestinationIds = [];
        foreach ($completedTours as $tour) {
            if (!empty($tour->destination_id)) {
                $completedDestinationIds[] = $tour->destination_id;
            }
        }
        $completedDestinationIds = array_unique($completedDestinationIds);

        $data = [
            'title' => 'Viết đánh giá mới - ' . APP_NAME,
            'destinations' => $destinations,
            'completedDestinationIds' => $completedDestinationIds
        ];

        $this->view('review/create', $data);
    }
    
    public function edit($id) {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập';
            $this->redirect(SITE_URL . '/user/login');
            return;
        }
        
        $review = $this->reviewModel->getReviewById($id);
        
        if (!$review) {
            $_SESSION['error'] = 'Không tìm thấy đánh giá';
            $this->redirect(SITE_URL . '/review');
            return;
        }
        
        // Kiểm tra quyền
        if ($review->user_id != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Bạn không có quyền chỉnh sửa đánh giá này';
            $this->redirect(SITE_URL . '/review');
            return;
        }
        
        // Parse images - getReviewById đã parse sẵn, chỉ cần đảm bảo là array
        if (!is_array($review->images)) {
            if (!empty($review->images) && is_string($review->images)) {
                $review->images = json_decode($review->images, true);
            }
            if (!is_array($review->images)) {
                $review->images = [];
            }
        }
        
        // Lấy danh sách destinations
        $destinationModel = $this->model('Destination');
        $destinations = $destinationModel->getAllDestinations();

        $data = [
            'title' => 'Chỉnh sửa đánh giá - ' . APP_NAME,
            'review' => $review,
            'destinations' => $destinations
        ];

        $this->view('review/edit', $data);
    }

    public function detail($id) {
        $review = $this->reviewModel->getReviewById($id);

        if (!$review) {
            $this->redirect(SITE_URL . '/review');
        }

        $data = [
            'title' => $review->title . ' - ' . APP_NAME,
            'review' => $review
        ];

        $this->view('review/detail', $data);
    }
}

