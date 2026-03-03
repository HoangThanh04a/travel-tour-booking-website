<?php
/**
 * Review API Controller
 * Xử lý API requests cho reviews (AJAX)
 */

class ReviewApiController extends Controller {
    
    private $reviewModel;

    public function __construct() {
        $this->reviewModel = $this->model('Review');
    }

    /**
     * Lấy danh sách comments (replies) của một review
     */
    public function getComments() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        $reviewId = $_GET['review_id'] ?? 0;
        
        if (empty($reviewId)) {
            echo json_encode(['success' => false, 'message' => 'Review ID không hợp lệ']);
            exit;
        }

        try {
            $replies = $this->reviewModel->getRepliesByReview($reviewId);
            
            // Format replies
            $formattedReplies = [];
            if ($replies && is_array($replies)) {
                foreach ($replies as $reply) {
                    // Handle images
                    if (isset($reply->images)) {
                        if (is_string($reply->images)) {
                            $decoded = json_decode($reply->images, true);
                            $reply->images = is_array($decoded) ? $decoded : [];
                        } elseif (!is_array($reply->images)) {
                            $reply->images = [];
                        }
                    } else {
                        $reply->images = [];
                    }
                    
                    $reply->likes_count = $this->reviewModel->getLikesCount($reply->id);
                    
                    if (isset($_SESSION['user_id'])) {
                        $reply->user_liked = $this->reviewModel->userLikedReview($reply->id, $_SESSION['user_id']);
                    } else {
                        $reply->user_liked = false;
                    }
                    
                    // Format avatar
                    $avatarUrl = '';
                    if (!empty($reply->user_avatar)) {
                        if (strpos($reply->user_avatar, 'http') === 0) {
                            $avatarUrl = $reply->user_avatar;
                        } elseif (strpos($reply->user_avatar, 'public/') === 0) {
                            $avatarUrl = SITE_URL . '/' . $reply->user_avatar;
                        } elseif (strpos($reply->user_avatar, 'images/') === 0) {
                            $avatarUrl = SITE_URL . '/public/' . $reply->user_avatar;
                        } else {
                            $avatarUrl = SITE_URL . '/public/images/users/' . $reply->user_avatar;
                        }
                    } else {
                        $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($reply->user_name ?? 'User') . '&size=200&background=dc2626&color=fff';
                    }
                    $reply->avatar_url = $avatarUrl;
                    
                    $formattedReplies[] = $reply;
                }
            }

            echo json_encode([
                'success' => true,
                'comments' => $formattedReplies
            ]);
            exit;
        } catch (Exception $e) {
            error_log('Error in getComments: ' . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tải bình luận: ' . $e->getMessage()
            ]);
            exit;
        }
    }

    /**
     * Lấy danh sách người đã like review
     */
    public function getLikedUsers() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        $reviewId = $_GET['review_id'] ?? 0;
        
        if (empty($reviewId)) {
            echo json_encode(['success' => false, 'message' => 'Review ID không hợp lệ']);
            exit;
        }

        $likedUsers = $this->reviewModel->getLikedUsers($reviewId);

        // Format users
        $formattedUsers = [];
        foreach ($likedUsers as $user) {
            // Format avatar
            $avatarUrl = '';
            if (!empty($user->avatar)) {
                if (strpos($user->avatar, 'http') === 0) {
                    $avatarUrl = $user->avatar;
                } elseif (strpos($user->avatar, 'public/') === 0) {
                    $avatarUrl = SITE_URL . '/' . $user->avatar;
                } elseif (strpos($user->avatar, 'images/') === 0) {
                    $avatarUrl = SITE_URL . '/public/' . $user->avatar;
                } else {
                    $avatarUrl = SITE_URL . '/public/images/users/' . $user->avatar;
                }
            } else {
                $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($user->name ?? 'User') . '&size=200&background=dc2626&color=fff';
            }
            $user->avatar_url = $avatarUrl;
            
            $formattedUsers[] = $user;
        }

        echo json_encode([
            'success' => true,
            'users' => $formattedUsers,
            'total' => count($formattedUsers)
        ]);
        exit;
    }

    /**
     * Tạo review mới
     */
    public function create() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để đánh giá']);
            exit;
        }

        // Xử lý upload ảnh nếu có
        $uploadedImages = [];
        
        // Kiểm tra nếu có upload files (multipart/form-data)
        if (!empty($_FILES['images'])) {
            $uploadDir = ROOT . DS . 'public' . DS . 'images' . DS . 'reviews' . DS;
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $maxFileSize = 5 * 1024 * 1024; // 5MB
            
            // Xử lý multiple files
            if (is_array($_FILES['images']['name'])) {
                // Multiple files
                for ($i = 0; $i < count($_FILES['images']['name']); $i++) {
                    if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                        $fileType = $_FILES['images']['type'][$i];
                        $fileSize = $_FILES['images']['size'][$i];
                        
                        if (!in_array($fileType, $allowedTypes)) {
                            continue;
                        }
                        
                        if ($fileSize > $maxFileSize) {
                            continue;
                        }
                        
                        $fileExtension = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
                        $fileName = 'review_' . time() . '_' . uniqid() . '_' . $i . '.' . $fileExtension;
                        $filePath = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $filePath)) {
                            $uploadedImages[] = 'images/reviews/' . $fileName;
                        }
                    }
                }
            } else {
                // Single file
                if ($_FILES['images']['error'] === UPLOAD_ERR_OK) {
                    $fileType = $_FILES['images']['type'];
                    $fileSize = $_FILES['images']['size'];
                    
                    if (in_array($fileType, $allowedTypes) && $fileSize <= $maxFileSize) {
                        $fileExtension = pathinfo($_FILES['images']['name'], PATHINFO_EXTENSION);
                        $fileName = 'review_' . time() . '_' . uniqid() . '.' . $fileExtension;
                        $filePath = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($_FILES['images']['tmp_name'], $filePath)) {
                            $uploadedImages[] = 'images/reviews/' . $fileName;
                        }
                    }
                }
            }
            
            // Nếu có upload files, lấy data từ $_POST
            $input = $_POST;
        } else {
            // Nếu không có files, lấy từ JSON body
            $input = json_decode(file_get_contents('php://input'), true) ?? [];
            
            // Nếu có images trong JSON input
            if (!empty($input['images'])) {
                $uploadedImages = is_array($input['images']) ? $input['images'] : json_decode($input['images'], true);
            }
        }
        
        $destinationId = $input['destination_id'] ?? null;
        $parentId = $input['parent_id'] ?? null;
        $rating = $input['rating'] ?? null;
        $title = $input['title'] ?? null;
        $content = trim($input['content'] ?? '');
        
        if (empty($content)) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng nhập nội dung đánh giá']);
            exit;
        }
        
        // Kiểm tra từ ngữ thô tục
        require_once APP_PATH . 'helpers/ContentFilter.php';
        
        // Kiểm tra tiêu đề (nếu có)
        if (!empty($title)) {
            $titleCheck = ContentFilter::filterTitle($title);
            if ($titleCheck['hasBadWords']) {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Tiêu đề của bạn chứa từ ngữ không phù hợp. Vui lòng sửa lại!',
                    'badWords' => $titleCheck['badWords']
                ]);
                exit;
            }
            $title = $titleCheck['filtered'];
        }
        
        // Kiểm tra nội dung
        $contentCheck = ContentFilter::filterContent($content);
        if ($contentCheck['hasBadWords']) {
            // Tùy chọn: Từ chối hoàn toàn hoặc tự động lọc
            // Option 1: Từ chối hoàn toàn (uncomment dòng dưới)
            /*
            echo json_encode([
                'success' => false, 
                'message' => 'Nội dung của bạn chứa từ ngữ không phù hợp. Vui lòng sửa lại!',
                'badWords' => $contentCheck['badWords']
            ]);
            exit;
            */
            
            // Option 2: Tự động lọc và cảnh báo (hiện tại đang dùng)
            $content = $contentCheck['filtered'];
            // Log lại để admin có thể xem (optional)
            // Có thể lưu vào bảng logs hoặc file
        }

        // Nếu là review chính (không phải reply) và có destination_id, cần rating
        if (empty($parentId) && !empty($destinationId) && (empty($rating) || $rating < 1 || $rating > 5)) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng chọn đánh giá sao (1-5)']);
            exit;
        }
        
        // Nếu là comment (có parent_id), không cần rating và destination_id
        if (!empty($parentId)) {
            $destinationId = null;
            $rating = null;
        }

        // Kiểm tra user đã review destination này chưa (chỉ áp dụng cho review chính)
        if (empty($parentId) && !empty($destinationId)) {
            if ($this->reviewModel->userReviewedDestination($destinationId, $_SESSION['user_id'])) {
                echo json_encode(['success' => false, 'message' => 'Bạn đã đánh giá điểm đến này rồi']);
                exit;
            }
            
            // Kiểm tra user đã hoàn thành tour cho destination này chưa
            if (!$this->reviewModel->userCompletedTourForDestination($destinationId, $_SESSION['user_id'])) {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Bạn chỉ có thể đánh giá điểm đến này sau khi đã hoàn thành tour liên quan. Vui lòng đặt và hoàn thành tour trước khi đánh giá.'
                ]);
                exit;
            }
        }

        $data = [
            'user_id' => $_SESSION['user_id'],
            'destination_id' => $destinationId,
            'parent_id' => $parentId,
            'rating' => $rating,
            'title' => $title,
            'content' => $content,
            'images' => $uploadedImages,
            'status' => 'approved'
        ];

        $reviewId = $this->reviewModel->createReview($data);

        if ($reviewId) {
            $review = $this->reviewModel->getReviewById($reviewId);
            $review->replies = [];
            $review->likes_count = 0;
            $review->user_liked = false;
            
            echo json_encode([
                'success' => true,
                'message' => empty($parentId) ? 'Đánh giá của bạn đã được đăng!' : 'Phản hồi của bạn đã được đăng!',
                'review' => $review
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra, vui lòng thử lại']);
        }
        exit;
    }

    /**
     * Toggle like review
     */
    public function toggleLike() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để like']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $reviewId = $input['review_id'] ?? null;

        if (empty($reviewId)) {
            echo json_encode(['success' => false, 'message' => 'Review ID không hợp lệ']);
            exit;
        }

        $result = $this->reviewModel->toggleLike($reviewId, $_SESSION['user_id']);

        echo json_encode([
            'success' => true,
            'action' => $result['action'],
            'likes' => $result['likes']
        ]);
        exit;
    }

    /**
     * Lấy thêm reviews (pagination)
     */
    public function loadMore() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        $destinationId = $_GET['destination_id'] ?? null;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

        if (empty($destinationId)) {
            echo json_encode(['success' => false, 'message' => 'Destination ID không hợp lệ']);
            exit;
        }

        $reviews = $this->reviewModel->getReviewsByDestination($destinationId, $page, 10);
        
        // Lấy replies và likes cho mỗi review
        foreach ($reviews as $review) {
            $review->replies = $this->reviewModel->getRepliesByReview($review->id);
            $review->likes_count = $this->reviewModel->getLikesCount($review->id);
            if (isset($_SESSION['user_id'])) {
                $review->user_liked = $this->reviewModel->userLikedReview($review->id, $_SESSION['user_id']);
            } else {
                $review->user_liked = false;
            }
            
            foreach ($review->replies as $reply) {
                $reply->likes_count = $this->reviewModel->getLikesCount($reply->id);
                if (isset($_SESSION['user_id'])) {
                    $reply->user_liked = $this->reviewModel->userLikedReview($reply->id, $_SESSION['user_id']);
                } else {
                    $reply->user_liked = false;
                }
            }
        }

        echo json_encode([
            'success' => true,
            'reviews' => $reviews
        ]);
        exit;
    }
    
    /**
     * Cập nhật review
     */
    public function update() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'PUT') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            exit;
        }
        
        // Xử lý upload ảnh nếu có
        $uploadedImages = [];
        
        // Lấy data từ POST hoặc JSON
        if (!empty($_FILES['images'])) {
            $uploadDir = ROOT . DS . 'public' . DS . 'images' . DS . 'reviews' . DS;
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $maxFileSize = 5 * 1024 * 1024; // 5MB
            
            if (is_array($_FILES['images']['name'])) {
                for ($i = 0; $i < count($_FILES['images']['name']); $i++) {
                    if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                        $fileType = $_FILES['images']['type'][$i];
                        $fileSize = $_FILES['images']['size'][$i];
                        
                        if (in_array($fileType, $allowedTypes) && $fileSize <= $maxFileSize) {
                            $fileExtension = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
                            $fileName = 'review_' . time() . '_' . uniqid() . '_' . $i . '.' . $fileExtension;
                            $filePath = $uploadDir . $fileName;
                            
                            if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $filePath)) {
                                $uploadedImages[] = 'images/reviews/' . $fileName;
                            }
                        }
                    }
                }
            }
            
            $input = $_POST;
        } else {
            // Lấy từ JSON body nếu không có files
            $jsonInput = json_decode(file_get_contents('php://input'), true);
            $input = $jsonInput ?? $_POST ?? [];
            
            if (!empty($input['images'])) {
                $uploadedImages = is_array($input['images']) ? $input['images'] : json_decode($input['images'], true);
            }
        }
        
        // Lấy review_id từ nhiều nguồn có thể
        $reviewId = $input['review_id'] ?? $_POST['review_id'] ?? $_GET['review_id'] ?? null;
        $rating = $input['rating'] ?? $_POST['rating'] ?? null;
        $title = $input['title'] ?? $_POST['title'] ?? null;
        $content = trim($input['content'] ?? $_POST['content'] ?? '');
        
        if (empty($reviewId)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Review ID không hợp lệ',
                'debug' => [
                    'input' => $input,
                    'post' => $_POST,
                    'files' => !empty($_FILES)
                ]
            ]);
            exit;
        }
        
        if (empty($content)) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng nhập nội dung đánh giá']);
            exit;
        }
        
        // Kiểm tra từ ngữ thô tục
        require_once APP_PATH . 'helpers/ContentFilter.php';
        
        if (!empty($title)) {
            $titleCheck = ContentFilter::filterTitle($title);
            if ($titleCheck['hasBadWords']) {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Tiêu đề của bạn chứa từ ngữ không phù hợp. Vui lòng sửa lại!'
                ]);
                exit;
            }
            $title = $titleCheck['filtered'];
        }
        
        $contentCheck = ContentFilter::filterContent($content);
        if ($contentCheck['hasBadWords']) {
            $content = $contentCheck['filtered'];
        }
        
        // Nếu không có ảnh mới upload, giữ nguyên ảnh cũ (nếu có)
        if (empty($uploadedImages) && !empty($input['keep_images'])) {
            $uploadedImages = is_array($input['keep_images']) ? $input['keep_images'] : json_decode($input['keep_images'], true);
        }
        
        $data = [
            'rating' => $rating,
            'title' => $title,
            'content' => $content,
            'images' => $uploadedImages
        ];
        
        if ($this->reviewModel->updateReview($reviewId, $data, $_SESSION['user_id'])) {
            $review = $this->reviewModel->getReviewById($reviewId);
            echo json_encode([
                'success' => true,
                'message' => 'Đánh giá đã được cập nhật!',
                'review' => $review
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Không thể cập nhật đánh giá. Có thể bạn không có quyền hoặc có lỗi xảy ra.']);
        }
        exit;
    }
    
    /**
     * Xóa review
     */
    public function delete() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            exit;
        }
        
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST ?? [];
        $reviewId = $input['review_id'] ?? null;
        
        if (empty($reviewId)) {
            echo json_encode(['success' => false, 'message' => 'Review ID không hợp lệ']);
            exit;
        }
        
        if ($this->reviewModel->deleteReview($reviewId, $_SESSION['user_id'])) {
            echo json_encode([
                'success' => true,
                'message' => 'Đánh giá đã được xóa!'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Không thể xóa đánh giá. Có thể bạn không có quyền hoặc có lỗi xảy ra.']);
        }
        exit;
    }
}

