<?php
/**
 * Hotel Owner Controller
 * Xử lý quản lý hotel cho chủ khách sạn
 */

class HotelOwnerController extends Controller {
    
    private $hotelModel;
    private $userModel;
    
    public function __construct() {
        // Kiểm tra đăng nhập và role
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập!';
            $this->redirect(SITE_URL . '/user/login');
        }
        
        if ($_SESSION['user_role'] !== 'hotel_owner') {
            $_SESSION['error'] = 'Bạn không có quyền truy cập!';
            $this->redirect(SITE_URL);
        }
        
        $this->hotelModel = $this->model('HotelModel');
        $this->userModel = $this->model('UserModel');
    }
    
    /**
     * Dashboard chủ khách sạn
     */
    public function index() {
        $ownerId = $_SESSION['user_id'];
        
        // Thống kê
        $stats = [
            'total_hotels' => $this->hotelModel->countOwnerHotels($ownerId),
            'pending_hotels' => $this->hotelModel->countOwnerHotels($ownerId, 'pending'),
            'approved_hotels' => $this->hotelModel->countOwnerHotels($ownerId, 'approved'),
            'rejected_hotels' => $this->hotelModel->countOwnerHotels($ownerId, 'rejected'),
            'pending_bookings' => $this->hotelModel->countOwnerBookings($ownerId, 'pending'),
            'approved_bookings' => $this->hotelModel->countOwnerBookings($ownerId, 'approved'),
        ];
        
        // Lấy danh sách hotels
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $perPage = 10;
        
        $hotels = $this->hotelModel->getOwnerHotels($ownerId, $page, $perPage, $status);
        $totalHotels = $this->hotelModel->countOwnerHotels($ownerId, $status);
        $totalPages = ceil($totalHotels / $perPage);
        
        $data = [
            'title' => 'Dashboard Chủ khách sạn - ' . APP_NAME,
            'stats' => $stats,
            'hotels' => $hotels,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_hotels' => $totalHotels,
            'status_filter' => $status
        ];
        
        $this->view('hotelOwner/dashboard', $data);
    }
    
    /**
     * Tạo hotel mới
     */
    public function createHotel() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $ownerId = $_SESSION['user_id'];
            
            // Lấy dữ liệu từ POST
            $data = [
                'owner_id' => $ownerId,
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'content' => trim($_POST['content'] ?? ''),
                'address' => trim($_POST['address'] ?? ''),
                'city' => trim($_POST['city'] ?? ''),
                'region' => $_POST['region'] ?? 'north',
                'latitude' => !empty($_POST['latitude']) ? $_POST['latitude'] : null,
                'longitude' => !empty($_POST['longitude']) ? $_POST['longitude'] : null,
                'stars' => intval($_POST['stars'] ?? 3),
                'price' => floatval($_POST['price'] ?? 0),
                'discount_price' => !empty($_POST['discount_price']) ? floatval($_POST['discount_price']) : null,
                'image' => trim($_POST['image'] ?? ''),
                'gallery' => isset($_POST['gallery']) && is_array($_POST['gallery']) ? array_filter(array_map('trim', $_POST['gallery'])) : [],
                'amenities' => isset($_POST['amenities']) && is_array($_POST['amenities']) ? array_filter(array_map('trim', $_POST['amenities'])) : [],
                'rating' => floatval($_POST['rating'] ?? 5.0),
                'total_rooms' => intval($_POST['total_rooms'] ?? 10),
                'status' => 'pending', // Hotel của owner luôn bắt đầu với status pending
                'approval_status' => 'pending'
            ];
            
            // Validation
            if (empty($data['name']) || empty($data['description']) || $data['price'] <= 0) {
                $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin!';
                $this->redirect(SITE_URL . '/hotelOwner/createHotel');
                return;
            }
            
            $hotelId = $this->hotelModel->createHotel($data);
            if ($hotelId) {
                $_SESSION['success'] = 'Đã tạo hotel thành công! Bạn có thể quản lý loại phòng ngay bây giờ.';
                // Redirect đến trang quản lý phòng của hotel vừa tạo
                $this->redirect(SITE_URL . '/hotelOwner/hotelRooms/' . $hotelId);
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
                $this->redirect(SITE_URL . '/hotelOwner/createHotel');
            }
        }
        
        $data = [
            'title' => 'Tạo hotel mới - ' . APP_NAME
        ];
        
        $this->view('hotelOwner/create_hotel', $data);
    }
    
    /**
     * Sửa hotel
     */
    public function editHotel($id) {
        $ownerId = $_SESSION['user_id'];
        
        // Kiểm tra hotel có thuộc owner không
        $hotel = $this->hotelModel->getHotelById($id);
        if (!$hotel || $hotel->owner_id != $ownerId) {
            $_SESSION['error'] = 'Bạn không có quyền sửa hotel này!';
            $this->redirect(SITE_URL . '/hotelOwner');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Lấy dữ liệu từ POST
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'content' => trim($_POST['content'] ?? ''),
                'address' => trim($_POST['address'] ?? ''),
                'city' => trim($_POST['city'] ?? ''),
                'region' => $_POST['region'] ?? 'north',
                'latitude' => !empty($_POST['latitude']) ? $_POST['latitude'] : null,
                'longitude' => !empty($_POST['longitude']) ? $_POST['longitude'] : null,
                'stars' => intval($_POST['stars'] ?? 3),
                'price' => floatval($_POST['price'] ?? 0),
                'discount_price' => !empty($_POST['discount_price']) ? floatval($_POST['discount_price']) : null,
                'image' => trim($_POST['image'] ?? ''),
                'gallery' => isset($_POST['gallery']) && is_array($_POST['gallery']) ? array_filter(array_map('trim', $_POST['gallery'])) : [],
                'amenities' => isset($_POST['amenities']) && is_array($_POST['amenities']) ? array_filter(array_map('trim', $_POST['amenities'])) : [],
                'rating' => floatval($_POST['rating'] ?? 5.0),
                'total_rooms' => intval($_POST['total_rooms'] ?? 10),
            ];
            
            // Nếu hotel đã được approved, set approval_status = 'pending' để cần duyệt lại
            if ($hotel->approval_status === 'approved') {
                $data['approval_status'] = 'pending';
                $data['status'] = 'pending';
            } else {
                $data['status'] = $hotel->status;
            }
            
            // Validation
            if (empty($data['name']) || empty($data['description']) || $data['price'] <= 0) {
                $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin!';
                $this->redirect(SITE_URL . '/hotelOwner/editHotel/' . $id);
                return;
            }
            
            if ($this->hotelModel->updateHotel($id, $data)) {
                $_SESSION['success'] = 'Đã cập nhật hotel thành công!' . ($hotel->approval_status === 'approved' ? ' Hotel cần được admin duyệt lại.' : '');
                $this->redirect(SITE_URL . '/hotelOwner');
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
                $this->redirect(SITE_URL . '/hotelOwner/editHotel/' . $id);
            }
        }
        
        // Parse gallery và amenities nếu là JSON
        $gallery = [];
        if (!empty($hotel->gallery)) {
            $gallery = json_decode($hotel->gallery, true);
            if (!is_array($gallery)) {
                $gallery = [];
            }
        }
        
        $amenities = [];
        if (!empty($hotel->amenities)) {
            $amenities = json_decode($hotel->amenities, true);
            if (!is_array($amenities)) {
                $amenities = [];
            }
        }
        
        $data = [
            'title' => 'Sửa hotel - ' . APP_NAME,
            'hotel' => $hotel,
            'gallery' => $gallery,
            'amenities' => $amenities
        ];
        
        $this->view('hotelOwner/edit_hotel', $data);
    }
    
    /**
     * Danh sách hotels
     */
    public function hotels() {
        $ownerId = $_SESSION['user_id'];
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        
        $filters = [
            'search' => $_GET['search'] ?? '',
            'approval_status' => $_GET['approval_status'] ?? '',
            'region' => $_GET['region'] ?? ''
        ];
        
        $hotels = $this->hotelModel->getOwnerHotels($ownerId, $page, $perPage, $filters['approval_status'] ?: null);
        $totalHotels = $this->hotelModel->countOwnerHotels($ownerId, $filters['approval_status'] ?: null);
        $totalPages = ceil($totalHotels / $perPage);
        
        $data = [
            'title' => 'Quản lý Hotels - ' . APP_NAME,
            'hotels' => $hotels,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_hotels' => $totalHotels,
            'filters' => $filters
        ];
        
        $this->view('hotelOwner/hotels', $data);
    }
    
    /**
     * Xóa hotel
     */
    public function deleteHotel($id) {
        $ownerId = $_SESSION['user_id'];
        
        // Kiểm tra hotel có thuộc owner không
        $hotel = $this->hotelModel->getHotelById($id);
        if (!$hotel || $hotel->owner_id != $ownerId) {
            $_SESSION['error'] = 'Bạn không có quyền xóa hotel này!';
            $this->redirect(SITE_URL . '/hotelOwner');
            return;
        }
        
        // Chỉ cho phép xóa nếu hotel chưa được approved
        if ($hotel->approval_status === 'approved') {
            $_SESSION['error'] = 'Không thể xóa hotel đã được duyệt!';
            $this->redirect(SITE_URL . '/hotelOwner');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->hotelModel->deleteHotel($id)) {
                $_SESSION['success'] = 'Đã xóa hotel thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
            }
        }
        
        $this->redirect(SITE_URL . '/hotelOwner');
    }
    
    /**
     * Xem chi tiết hotel
     */
    public function viewHotel($id) {
        $ownerId = $_SESSION['user_id'];
        
        // Kiểm tra hotel có thuộc owner không
        $hotel = $this->hotelModel->getHotelById($id);
        if (!$hotel || $hotel->owner_id != $ownerId) {
            $_SESSION['error'] = 'Bạn không có quyền xem hotel này!';
            $this->redirect(SITE_URL . '/hotelOwner');
            return;
        }
        
        // Parse gallery và amenities
        $gallery = [];
        if (!empty($hotel->gallery)) {
            $gallery = json_decode($hotel->gallery, true);
            if (!is_array($gallery)) {
                $gallery = [];
            }
        }
        
        $amenities = [];
        if (!empty($hotel->amenities)) {
            $amenities = json_decode($hotel->amenities, true);
            if (!is_array($amenities)) {
                $amenities = [];
            }
        }
        
        $data = [
            'title' => $hotel->name . ' - ' . APP_NAME,
            'hotel' => $hotel,
            'gallery' => $gallery,
            'amenities' => $amenities
        ];
        
        $this->view('hotelOwner/view_hotel', $data);
    }
    
    /**
     * Lấy image library
     */
    public function getImageLibrary() {
        $type = $_GET['type'] ?? 'hotels';
        $directory = APP_PATH . '../public/images/' . $type . '/';
        
        if (!is_dir($directory)) {
            header('Content-Type: application/json');
            echo json_encode(['images' => []]);
            return;
        }
        
        $images = [];
        $files = scandir($directory);
        
        foreach ($files as $file) {
            if ($file != '.' && $file != '..' && is_file($directory . $file)) {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $images[] = [
                        'name' => $file,
                        'url' => SITE_URL . '/public/images/' . $type . '/' . $file,
                        'fullUrl' => SITE_URL . '/public/images/' . $type . '/' . $file
                    ];
                }
            }
        }
        
        header('Content-Type: application/json');
        echo json_encode(['images' => $images]);
    }
    
    /**
     * Quản lý bookings
     */
    public function bookings() {
        $ownerId = $_SESSION['user_id'];
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $perPage = 20;
        
        $bookings = $this->hotelModel->getOwnerBookings($ownerId, $page, $perPage, $status);
        $totalBookings = $this->hotelModel->countOwnerBookings($ownerId, $status);
        $totalPages = ceil($totalBookings / $perPage);
        
        $data = [
            'title' => 'Quản lý Đặt phòng - ' . APP_NAME,
            'bookings' => $bookings,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_bookings' => $totalBookings,
            'status_filter' => $status
        ];
        
        $this->view('hotelOwner/bookings', $data);
    }
    
    /**
     * Duyệt booking (owner)
     */
    public function approveBooking($id) {
        $ownerId = $_SESSION['user_id'];
        
        // Kiểm tra booking có thuộc hotel của owner không
        $booking = $this->hotelModel->getHotelBookingById($id);
        if (!$booking) {
            $_SESSION['error'] = 'Booking không tồn tại!';
            $this->redirect(SITE_URL . '/hotelOwner/bookings');
            return;
        }
        
        // Lấy hotel để kiểm tra owner_id
        $hotel = $this->hotelModel->getHotelById($booking->hotel_id);
        if (!$hotel || $hotel->owner_id != $ownerId) {
            $_SESSION['error'] = 'Bạn không có quyền duyệt booking này!';
            $this->redirect(SITE_URL . '/hotelOwner/bookings');
            return;
        }
        
        // Duyệt booking (chỉ cập nhật owner_approval_status, booking_status vẫn pending để admin duyệt)
        if ($this->hotelModel->updateOwnerApprovalStatus($id, 'approved')) {
            // Gửi email thông báo cho khách hàng
            try {
                require_once APP_PATH . 'helpers/EmailService.php';
                $emailService = new EmailService();
                // Reload booking để lấy thông tin mới nhất
                $booking = $this->hotelModel->getHotelBookingById($id);
                if ($booking) {
                    $emailService->sendOwnerApprovalNotification($booking, $hotel);
                }
            } catch (Exception $e) {
                error_log('Email sending error: ' . $e->getMessage());
            }
            
            $_SESSION['success'] = 'Đã duyệt booking! Email đã được gửi cho khách hàng. Booking sẽ được gửi đến admin để duyệt lần cuối.';
        } else {
            $_SESSION['error'] = 'Có lỗi khi duyệt booking!';
        }
        
        $this->redirect(SITE_URL . '/hotelOwner/bookings');
    }
    
    /**
     * Từ chối booking (owner)
     */
    public function rejectBooking($id) {
        $ownerId = $_SESSION['user_id'];
        
        // Kiểm tra booking có thuộc hotel của owner không
        $booking = $this->hotelModel->getHotelBookingById($id);
        if (!$booking) {
            $_SESSION['error'] = 'Booking không tồn tại!';
            $this->redirect(SITE_URL . '/hotelOwner/bookings');
            return;
        }
        
        // Lấy hotel để kiểm tra owner_id
        $hotel = $this->hotelModel->getHotelById($booking->hotel_id);
        if (!$hotel || $hotel->owner_id != $ownerId) {
            $_SESSION['error'] = 'Bạn không có quyền từ chối booking này!';
            $this->redirect(SITE_URL . '/hotelOwner/bookings');
            return;
        }
        
        // Từ chối booking (set owner_approval_status = 'rejected' và booking_status = 'cancelled')
        $oldStatus = $booking->booking_status ?? 'pending';
        $reason = 'Chủ khách sạn đã từ chối đặt phòng.';
        
        if ($this->hotelModel->updateOwnerApprovalStatus($id, 'rejected')) {
            $this->hotelModel->updateHotelBookingStatus($id, 'cancelled');
            $this->hotelModel->updateHotelPaymentStatus($id, 'cancelled');
            
            // Gửi email thông báo từ chối
            try {
                require_once APP_PATH . 'helpers/EmailService.php';
                $emailService = new EmailService();
                $booking = $this->hotelModel->getHotelBookingById($id);
                if ($booking) {
                    $emailService->sendBookingStatusUpdate($booking, $oldStatus, 'cancelled', 'hotel', $reason);
                }
            } catch (Exception $e) {
                error_log('Email sending error: ' . $e->getMessage());
            }
            
            $_SESSION['success'] = 'Đã từ chối booking! Email thông báo đã được gửi cho khách hàng.';
        } else {
            $_SESSION['error'] = 'Có lỗi khi từ chối booking!';
        }
        
        $this->redirect(SITE_URL . '/hotelOwner/bookings');
    }
    
    /**
     * Xem chi tiết booking
     */
    public function viewBooking($id) {
        $ownerId = $_SESSION['user_id'];
        
        // Kiểm tra booking có thuộc hotel của owner không
        $booking = $this->hotelModel->getHotelBookingById($id);
        if (!$booking) {
            $_SESSION['error'] = 'Booking không tồn tại!';
            $this->redirect(SITE_URL . '/hotelOwner/bookings');
            return;
        }
        
        // Lấy hotel để kiểm tra owner_id
        $hotel = $this->hotelModel->getHotelById($booking->hotel_id);
        if (!$hotel || $hotel->owner_id != $ownerId) {
            $_SESSION['error'] = 'Bạn không có quyền xem booking này!';
            $this->redirect(SITE_URL . '/hotelOwner/bookings');
            return;
        }
        
        $data = [
            'title' => 'Chi tiết Đặt phòng - ' . APP_NAME,
            'booking' => $booking,
            'hotel' => $hotel
        ];
        
        $this->view('hotelOwner/view_booking', $data);
    }
    
    /**
     * =============================================
     * ROOM MANAGEMENT METHODS
     * =============================================
     */
    
    /**
     * Danh sách phòng của một hotel
     */
    public function hotelRooms($hotelId) {
        $ownerId = $_SESSION['user_id'];
        
        // Kiểm tra hotel có thuộc owner không
        $hotel = $this->hotelModel->getHotelById($hotelId);
        if (!$hotel || $hotel->owner_id != $ownerId) {
            $_SESSION['error'] = 'Bạn không có quyền xem phòng của hotel này!';
            $this->redirect(SITE_URL . '/hotelOwner');
            return;
        }
        
        $rooms = $this->hotelModel->getRoomsByHotelId($hotelId, null);
        
        $data = [
            'title' => 'Quản lý Phòng - ' . $hotel->name . ' - ' . APP_NAME,
            'hotel' => $hotel,
            'rooms' => $rooms
        ];
        
        $this->view('hotelOwner/rooms', $data);
    }
    
    /**
     * Tạo phòng mới
     */
    public function createRoom($hotelId) {
        $ownerId = $_SESSION['user_id'];
        
        // Kiểm tra hotel có thuộc owner không
        $hotel = $this->hotelModel->getHotelById($hotelId);
        if (!$hotel || $hotel->owner_id != $ownerId) {
            $_SESSION['error'] = 'Bạn không có quyền tạo phòng cho hotel này!';
            $this->redirect(SITE_URL . '/hotelOwner');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $description = trim($_POST['description'] ?? '');
            $size = trim($_POST['size'] ?? '');
            $bed_type = trim($_POST['bed_type'] ?? '');
            $max_guests = isset($_POST['max_guests']) ? (int)$_POST['max_guests'] : 2;
            $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
            $discount_price = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
            $image = trim($_POST['image'] ?? '');
            $amenities = isset($_POST['amenities']) && is_array($_POST['amenities']) ? array_filter(array_map('trim', $_POST['amenities'])) : [];
            $features = isset($_POST['features']) && is_array($_POST['features']) ? array_filter(array_map('trim', $_POST['features'])) : [];
            $status = $_POST['status'] ?? 'active';
            
            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Tên phòng không được để trống!';
            }
            
            if ($price <= 0) {
                $errors[] = 'Giá phòng phải lớn hơn 0!';
            }
            
            if (!empty($errors)) {
                $_SESSION['error'] = implode('<br>', $errors);
                $this->redirect(SITE_URL . '/hotelOwner/createRoom/' . $hotelId);
                return;
            }
            
            $data = [
                'hotel_id' => $hotelId,
                'name' => $name,
                'description' => $description,
                'size' => $size,
                'bed_type' => $bed_type,
                'max_guests' => $max_guests,
                'price' => $price,
                'discount_price' => $discount_price,
                'image' => $image,
                'amenities' => $amenities,
                'features' => $features,
                'status' => $status
            ];
            
            if ($this->hotelModel->createRoom($data)) {
                $_SESSION['success'] = 'Tạo phòng thành công!';
                $this->redirect(SITE_URL . '/hotelOwner/hotelRooms/' . $hotelId);
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi tạo phòng!';
                $this->redirect(SITE_URL . '/hotelOwner/createRoom/' . $hotelId);
            }
            return;
        }
        
        $data = [
            'title' => 'Tạo Phòng mới - ' . $hotel->name . ' - ' . APP_NAME,
            'hotel' => $hotel
        ];
        
        $this->view('hotelOwner/create_room', $data);
    }
    
    /**
     * Chỉnh sửa phòng
     */
    public function editRoom($hotelId, $roomId) {
        $ownerId = $_SESSION['user_id'];
        
        // Kiểm tra hotel có thuộc owner không
        $hotel = $this->hotelModel->getHotelById($hotelId);
        if (!$hotel || $hotel->owner_id != $ownerId) {
            $_SESSION['error'] = 'Bạn không có quyền sửa phòng của hotel này!';
            $this->redirect(SITE_URL . '/hotelOwner');
            return;
        }
        
        $room = $this->hotelModel->getRoomById($roomId);
        if (!$room || $room->hotel_id != $hotelId) {
            $_SESSION['error'] = 'Phòng không tồn tại!';
            $this->redirect(SITE_URL . '/hotelOwner/hotelRooms/' . $hotelId);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $description = trim($_POST['description'] ?? '');
            $size = trim($_POST['size'] ?? '');
            $bed_type = trim($_POST['bed_type'] ?? '');
            $max_guests = isset($_POST['max_guests']) ? (int)$_POST['max_guests'] : 2;
            $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
            $discount_price = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
            $image = trim($_POST['image'] ?? '');
            $amenities = isset($_POST['amenities']) && is_array($_POST['amenities']) ? array_filter(array_map('trim', $_POST['amenities'])) : [];
            $features = isset($_POST['features']) && is_array($_POST['features']) ? array_filter(array_map('trim', $_POST['features'])) : [];
            $status = $_POST['status'] ?? 'active';
            
            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Tên phòng không được để trống!';
            }
            
            if ($price <= 0) {
                $errors[] = 'Giá phòng phải lớn hơn 0!';
            }
            
            if (!empty($errors)) {
                $_SESSION['error'] = implode('<br>', $errors);
                $this->redirect(SITE_URL . '/hotelOwner/editRoom/' . $hotelId . '/' . $roomId);
                return;
            }
            
            // Giữ nguyên ảnh cũ nếu không có ảnh mới
            if (empty($image) && !empty($room->image)) {
                $image = $room->image;
            }
            
            $data = [
                'name' => $name,
                'description' => $description,
                'size' => $size,
                'bed_type' => $bed_type,
                'max_guests' => $max_guests,
                'price' => $price,
                'discount_price' => $discount_price,
                'image' => $image,
                'amenities' => $amenities,
                'features' => $features,
                'status' => $status
            ];
            
            if ($this->hotelModel->updateRoom($roomId, $data)) {
                $_SESSION['success'] = 'Cập nhật phòng thành công!';
                $this->redirect(SITE_URL . '/hotelOwner/hotelRooms/' . $hotelId);
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi cập nhật phòng!';
                $this->redirect(SITE_URL . '/hotelOwner/editRoom/' . $hotelId . '/' . $roomId);
            }
            return;
        }
        
        // Parse amenities và features từ JSON
        $amenities = [];
        if (!empty($room->amenities)) {
            $amenities = json_decode($room->amenities, true);
            if (!is_array($amenities)) {
                $amenities = [];
            }
        }
        
        $features = [];
        if (!empty($room->features)) {
            $features = json_decode($room->features, true);
            if (!is_array($features)) {
                $features = [];
            }
        }
        
        $data = [
            'title' => 'Chỉnh sửa Phòng - ' . $hotel->name . ' - ' . APP_NAME,
            'hotel' => $hotel,
            'room' => $room,
            'amenities' => $amenities,
            'features' => $features
        ];
        
        $this->view('hotelOwner/edit_room', $data);
    }
    
    /**
     * Xóa phòng
     */
    public function deleteRoom($hotelId, $roomId) {
        $ownerId = $_SESSION['user_id'];
        
        // Kiểm tra hotel có thuộc owner không
        $hotel = $this->hotelModel->getHotelById($hotelId);
        if (!$hotel || $hotel->owner_id != $ownerId) {
            $_SESSION['error'] = 'Bạn không có quyền xóa phòng của hotel này!';
            $this->redirect(SITE_URL . '/hotelOwner');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->hotelModel->deleteRoom($roomId)) {
                $_SESSION['success'] = 'Xóa phòng thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi xóa phòng!';
            }
        }
        
        $this->redirect(SITE_URL . '/hotelOwner/hotelRooms/' . $hotelId);
    }
}

