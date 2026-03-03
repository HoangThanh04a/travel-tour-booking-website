<?php
/**
 * Explore Controller
 * Xử lý trang khám phá điểm đến
 */

class ExploreController extends Controller {
    
    private $destinationModel;
    private $reviewModel;

    public function __construct() {
        $this->destinationModel = $this->model('Destination');
        $this->reviewModel = $this->model('Review');
    }
    
    private function getTourModel() {
        return $this->model('TourModel');
    }
    
    private function getHotelModel() {
        return $this->model('HotelModel');
    }

    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 9;
        $region = isset($_GET['region']) ? $_GET['region'] : '';
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'latest';
        $search = isset($_GET['q']) ? trim($_GET['q']) : '';
        $location = isset($_GET['location']) ? trim($_GET['location']) : '';
        $rating = isset($_GET['rating']) ? $_GET['rating'] : '';
        $featured = isset($_GET['featured']) ? $_GET['featured'] : '';
        
        // Validate sort
        if (!in_array($sort, ['latest', 'popular', 'rating', 'featured', 'name'])) {
            $sort = 'latest';
        }
        
        // Validate region
        if (!empty($region) && !in_array($region, ['north', 'central', 'south'])) {
            $region = '';
        }

        // Tạo filters object
        $filters = [
            'search' => $search,
            'location' => $location,
            'region' => $region,
            'rating' => $rating,
            'featured' => $featured,
            'sort' => $sort
        ];

        // Kiểm tra xem có filter nào được áp dụng không
        $hasFilters = !empty($search) || !empty($location) || !empty($region) || 
                     !empty($rating) || !empty($featured) || $sort !== 'latest';
        
        // Tìm kiếm nâng cao hoặc lấy danh sách
        if ($hasFilters) {
            $destinations = $this->destinationModel->searchDestinationsAdvanced($filters, $page, $perPage);
            $totalDestinations = $this->destinationModel->countDestinationsAdvanced($filters);
            $totalPages = ceil($totalDestinations / $perPage);
        } else {
            $destinations = $this->destinationModel->getAllDestinationsPaginatedPublic($page, $perPage, $region, $sort);
            $totalDestinations = $this->destinationModel->countDestinationsPublic($region);
            $totalPages = ceil($totalDestinations / $perPage);
        }

        $data = [
            'title' => 'Khám phá điểm đến - ' . APP_NAME,
            'destinations' => $destinations,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_destinations' => $totalDestinations,
            'filters' => $filters,
            'region_filter' => $region,
            'sort_filter' => $sort,
            'search_query' => $search
        ];

        $this->view('explore/index', $data);
    }

    /**
     * AJAX endpoint để tìm kiếm điểm đến
     */
    public function searchAjax() {
        header('Content-Type: application/json; charset=utf-8');
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 9;
        $region = isset($_GET['region']) ? $_GET['region'] : '';
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'latest';
        $search = isset($_GET['q']) ? trim($_GET['q']) : '';
        $location = isset($_GET['location']) ? trim($_GET['location']) : '';
        $rating = isset($_GET['rating']) ? $_GET['rating'] : '';
        $featured = isset($_GET['featured']) ? $_GET['featured'] : '';
        
        // Validate sort
        if (!in_array($sort, ['latest', 'popular', 'rating', 'featured', 'name'])) {
            $sort = 'latest';
        }
        
        // Validate region
        if (!empty($region) && !in_array($region, ['north', 'central', 'south'])) {
            $region = '';
        }

        // Tạo filters object
        $filters = [
            'search' => $search,
            'location' => $location,
            'region' => $region,
            'rating' => $rating,
            'featured' => $featured,
            'sort' => $sort
        ];

        // Kiểm tra xem có filter nào được áp dụng không
        $hasFilters = !empty($search) || !empty($location) || !empty($region) || 
                     !empty($rating) || !empty($featured) || $sort !== 'latest';
        
        // Tìm kiếm nâng cao hoặc lấy danh sách
        if ($hasFilters) {
            $destinations = $this->destinationModel->searchDestinationsAdvanced($filters, $page, $perPage);
            $totalDestinations = $this->destinationModel->countDestinationsAdvanced($filters);
        } else {
            $destinations = $this->destinationModel->getAllDestinationsPaginatedPublic($page, $perPage, $region, $sort);
            $totalDestinations = $this->destinationModel->countDestinationsPublic($region);
        }

        // Chuyển đổi destinations thành array để JSON encode
        $destinationsArray = [];
        foreach ($destinations as $destination) {
            $destinationsArray[] = [
                'id' => $destination->id,
                'name' => $destination->name,
                'image' => $destination->image,
                'location' => $destination->location ?? '',
                'region' => $destination->region ?? '',
                'rating' => $destination->rating ?? 4.5,
                'featured' => $destination->featured ?? 0,
                'views' => $destination->views ?? 0,
                'description' => $destination->description ?? '',
                'slug' => $destination->slug ?? ''
            ];
        }

        echo json_encode([
            'success' => true,
            'destinations' => $destinationsArray,
            'count' => $totalDestinations,
            'hasFilters' => $hasFilters
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function detail($id) {
        // Lấy thông tin chi tiết điểm đến
        $destination = $this->destinationModel->getDestinationById($id);

        if (!$destination || $destination->status !== 'active') {
            $_SESSION['error'] = 'Điểm đến không tồn tại hoặc đã bị vô hiệu hóa!';
            $this->redirect(SITE_URL . '/explore');
        }

        // Tăng lượt xem
        $this->destinationModel->incrementViews($id);

        // Lấy các điểm đến liên quan (cùng khu vực)
        $relatedDestinations = $this->destinationModel->getDestinationsByRegion($destination->region);
        // Loại bỏ điểm đến hiện tại
        $relatedDestinations = array_filter($relatedDestinations, function($item) use ($id) {
            return $item->id != $id;
        });
        $relatedDestinations = array_slice($relatedDestinations, 0, 3); // Lấy 3 điểm đến

        // Lấy tours liên quan đến destination này
        $tourModel = $this->getTourModel();
        $relatedTours = $tourModel->getToursByDestination($id);
        $relatedTours = array_slice($relatedTours, 0, 6); // Lấy tối đa 6 tours

        // Lấy hotels gần đó (theo region hoặc location)
        $hotelModel = $this->getHotelModel();
        $relatedHotels = [];
        // Thử lấy theo location trước (nếu destination có location)
        if (!empty($destination->location)) {
            $relatedHotels = $hotelModel->getHotelsByLocation($destination->location, 6);
        }
        // Nếu không có hoặc ít hơn 3, lấy thêm theo region
        if (count($relatedHotels) < 3 && !empty($destination->region)) {
            $hotelsByRegion = $hotelModel->getHotelsByRegion($destination->region, 6);
            // Merge và loại bỏ duplicate
            $existingIds = array_column($relatedHotels, 'id');
            foreach ($hotelsByRegion as $hotel) {
                if (!in_array($hotel->id, $existingIds)) {
                    $relatedHotels[] = $hotel;
                }
            }
        }
        $relatedHotels = array_slice($relatedHotels, 0, 6); // Lấy tối đa 6 hotels

        // Parse gallery nếu có
        $gallery = [];
        if (!empty($destination->gallery)) {
            $gallery = json_decode($destination->gallery, true);
            if (!is_array($gallery)) {
                $gallery = [];
            }
        }

        // Lấy reviews
        $reviewsPage = isset($_GET['review_page']) ? (int)$_GET['review_page'] : 1;
        $reviewsPerPage = 10;
        $reviews = $this->reviewModel->getReviewsByDestination($id, $reviewsPage, $reviewsPerPage);
        $totalReviews = $this->reviewModel->countReviewsByDestination($id);
        $totalReviewPages = ceil($totalReviews / $reviewsPerPage);
        
        // Lấy replies và likes cho mỗi review
        foreach ($reviews as $review) {
            $review->replies = $this->reviewModel->getRepliesByReview($review->id);
            $review->likes_count = $this->reviewModel->getLikesCount($review->id);
            if (isset($_SESSION['user_id'])) {
                $review->user_liked = $this->reviewModel->userLikedReview($review->id, $_SESSION['user_id']);
            } else {
                $review->user_liked = false;
            }
            
            // Kiểm tra likes cho replies
            foreach ($review->replies as $reply) {
                $reply->likes_count = $this->reviewModel->getLikesCount($reply->id);
                if (isset($_SESSION['user_id'])) {
                    $reply->user_liked = $this->reviewModel->userLikedReview($reply->id, $_SESSION['user_id']);
                } else {
                    $reply->user_liked = false;
                }
            }
        }
        
        // Kiểm tra user đã review chưa
        $userReviewed = false;
        $userCanReview = false;
        if (isset($_SESSION['user_id'])) {
            $userReviewed = $this->reviewModel->userReviewedDestination($id, $_SESSION['user_id']);
            // Kiểm tra user đã hoàn thành tour cho destination này chưa
            $userCanReview = $this->reviewModel->userCompletedTourForDestination($id, $_SESSION['user_id']);
        }

        $data = [
            'title' => $destination->name . ' - ' . APP_NAME,
            'destination' => $destination,
            'relatedDestinations' => $relatedDestinations,
            'relatedTours' => $relatedTours,
            'relatedHotels' => $relatedHotels,
            'gallery' => $gallery,
            'reviews' => $reviews,
            'totalReviews' => $totalReviews,
            'currentReviewPage' => $reviewsPage,
            'totalReviewPages' => $totalReviewPages,
            'userReviewed' => $userReviewed,
            'userCanReview' => $userCanReview
        ];

        $this->view('explore/detail', $data);
    }

    public function search() {
        $keyword = isset($_GET['q']) ? $_GET['q'] : '';
        
        $destinations = $this->destinationModel->searchDestinations($keyword);

        $data = [
            'title' => 'Tìm kiếm: ' . $keyword . ' - ' . APP_NAME,
            'keyword' => $keyword,
            'destinations' => $destinations
        ];

        $this->view('explore/search', $data);
    }
}

