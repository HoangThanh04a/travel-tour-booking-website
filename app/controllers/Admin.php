<?php
/**
 * Admin Controller
 * Quản lý dashboard và users cho admin
 */

class AdminController extends Controller {
    
    private $adminModel;
    private $userModel;
    private $destinationModel;
    private $bookingModel;
    private $tourModel;
    private $hotelModel;
    private $roleUpgradeModel;
    private $promoCodeModel;

    public function __construct() {
        $this->adminModel = $this->model('AdminModel');
        $this->userModel = $this->model('UserModel');
        $this->destinationModel = $this->model('Destination');
        $this->bookingModel = $this->model('BookingModel');
        $this->tourModel = $this->model('TourModel');
        $this->hotelModel = $this->model('HotelModel');
        $this->roleUpgradeModel = $this->model('RoleUpgradeModel');
        $this->promoCodeModel = $this->model('PromoCodeModel');
        
        // Kiểm tra đăng nhập và quyền admin
        $this->checkAdmin();
    }

    /**
     * Kiểm tra quyền admin
     */
    private function checkAdmin() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập!';
            $this->redirect(SITE_URL . '/user/login');
        }
        
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        
        if (!$user || $user->role !== 'admin') {
            $_SESSION['error'] = 'Bạn không có quyền truy cập trang này!';
            $this->redirect(SITE_URL);
        }
    }

    /**
     * Dashboard admin
     */
    public function index() {
        $stats = $this->adminModel->getDashboardStats();
        
        // Lấy blockchain stats
        require_once APP_PATH . 'helpers/BlockchainInvoice.php';
        $blockchainStats = BlockchainInvoice::getBlockchainStats();
        
        $data = [
            'title' => 'Admin Dashboard - ' . APP_NAME,
            'stats' => $stats,
            'blockchain_stats' => $blockchainStats
        ];

        $this->view('admin/dashboard', $data);
    }
    
    /**
     * Xem tất cả blockchain transactions
     */
    public function blockchainTransactions() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        
        $db = new Database();
        
        // Build query
        $where = [];
        $params = [];
        
        if (!empty($status)) {
            $where[] = 'bt.status = :status';
            $params[':status'] = $status;
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        // Get transactions
        $offset = ($page - 1) * $perPage;
        $query = "SELECT bt.*, 
                         u.name as user_name, u.email as user_email,
                         tb.tour_id, tb.total_price as booking_total,
                         t.name as tour_name,
                         hb.hotel_id,
                         h.name as hotel_name
                  FROM blockchain_transactions bt
                  LEFT JOIN users u ON bt.user_id = u.id
                  LEFT JOIN tour_bookings tb ON bt.booking_id = tb.id AND bt.booking_type = 'tour'
                  LEFT JOIN tours t ON tb.tour_id = t.id
                  LEFT JOIN hotel_bookings hb ON bt.booking_id = hb.id AND bt.booking_type = 'hotel'
                  LEFT JOIN hotels h ON hb.hotel_id = h.id
                  {$whereClause}
                  ORDER BY bt.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $db->query($query);
        foreach ($params as $key => $value) {
            $db->bind($key, $value);
        }
        $db->bind(':limit', $perPage);
        $db->bind(':offset', $offset);
        $transactions = $db->resultSet();
        
        // Count total
        $countQuery = "SELECT COUNT(*) as total FROM blockchain_transactions bt {$whereClause}";
        $db->query($countQuery);
        foreach ($params as $key => $value) {
            $db->bind($key, $value);
        }
        $total = $db->single()->total ?? 0;
        $totalPages = ceil($total / $perPage);
        
        // Get stats
        require_once APP_PATH . 'helpers/BlockchainInvoice.php';
        $blockchainStats = BlockchainInvoice::getBlockchainStats();
        
        $data = [
            'title' => 'Blockchain Transactions - ' . APP_NAME,
            'transactions' => $transactions,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total' => $total,
            'status_filter' => $status,
            'blockchain_stats' => $blockchainStats
        ];
        
        $this->view('admin/blockchain_transactions', $data);
    }

    /**
     * Quản lý users
     */
    public function users() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        $role = isset($_GET['role']) ? $_GET['role'] : '';
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        
        $users = $this->adminModel->getAllUsers($page, $perPage, $role, $status);
        $totalUsers = $this->adminModel->countUsers($role, $status);
        $totalPages = ceil($totalUsers / $perPage);
        
        $data = [
            'title' => 'Quản lý Users - ' . APP_NAME,
            'users' => $users,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_users' => $totalUsers,
            'role_filter' => $role,
            'status_filter' => $status
        ];

        $this->view('admin/users', $data);
    }

    /**
     * Xuất danh sách users ra file Excel
     */
    public function exportUsers() {
        $role = $_GET['role'] ?? '';
        $status = $_GET['status'] ?? '';

        $users = $this->adminModel->getAllUsersForExport($role, $status);

        $filename = 'users_' . date('Ymd_His') . '.xls';
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "<table border='1'>";
        echo '<tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Địa chỉ</th>
                <th>Role</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Ngày cập nhật</th>
              </tr>';

        if (!empty($users)) {
            foreach ($users as $user) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars('#' . $user->id) . '</td>';
                echo '<td>' . htmlspecialchars($user->name ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($user->email ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($user->phone ?? 'N/A') . '</td>';
                echo '<td>' . htmlspecialchars($user->address ?? 'N/A') . '</td>';
                echo '<td>' . htmlspecialchars($user->role ?? 'user') . '</td>';
                echo '<td>' . htmlspecialchars($user->status ?? 'active') . '</td>';
                echo '<td>' . htmlspecialchars(!empty($user->created_at) ? date('d/m/Y H:i', strtotime($user->created_at)) : '') . '</td>';
                echo '<td>' . htmlspecialchars(!empty($user->updated_at) ? date('d/m/Y H:i', strtotime($user->updated_at)) : '') . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="9" style="text-align: center;">Không có dữ liệu</td></tr>';
        }

        echo '</table>';
        exit;
    }

    /**
     * Tạo user mới (form)
     */
    public function createUser() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $role = $_POST['role'] ?? 'user';
            $status = $_POST['status'] ?? 'active';

            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Vui lòng nhập họ tên!';
            }
            
            if (empty($email)) {
                $errors[] = 'Vui lòng nhập email!';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email không hợp lệ!';
            } elseif ($this->userModel->findUserByEmail($email)) {
                $errors[] = 'Email đã được sử dụng!';
            }
            
            if (empty($password)) {
                $errors[] = 'Vui lòng nhập mật khẩu!';
            } elseif (strlen($password) < 6) {
                $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự!';
            }
            
            if ($password !== $confirm_password) {
                $errors[] = 'Mật khẩu xác nhận không khớp!';
            }

            if (!in_array($role, ['user', 'admin', 'guide', 'hotel_owner'])) {
                $errors[] = 'Role không hợp lệ!';
            }

            if (empty($errors)) {
                $userData = [
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'phone' => $phone,
                    'address' => $address,
                    'role' => $role,
                    'status' => $status
                ];

                if ($this->adminModel->createUser($userData)) {
                    $_SESSION['success'] = 'Tạo tài khoản thành công!';
                    $this->redirect(SITE_URL . '/admin/users');
                } else {
                    $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
                }
            } else {
                $_SESSION['error'] = implode('<br>', $errors);
            }
        }

        $data = [
            'title' => 'Tạo tài khoản mới - ' . APP_NAME
        ];

        $this->view('admin/createUser', $data);
    }

    /**
     * Cập nhật trạng thái user (khóa/mở khóa)
     */
    public function toggleStatus($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = $this->adminModel->getUserById($id);
            
            if (!$user) {
                $_SESSION['error'] = 'User không tồn tại!';
                $this->redirect(SITE_URL . '/admin/users');
            }
            
            // Không cho phép khóa chính mình
            if ($id == $_SESSION['user_id']) {
                $_SESSION['error'] = 'Bạn không thể khóa chính tài khoản của mình!';
                $this->redirect(SITE_URL . '/admin/users');
            }
            
            $newStatus = $user->status === 'active' ? 'inactive' : 'active';
            
            if ($this->adminModel->updateUserStatus($id, $newStatus)) {
                $_SESSION['success'] = $newStatus === 'active' ? 'Mở khóa tài khoản thành công!' : 'Khóa tài khoản thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/users');
    }

    /**
     * Cập nhật role của user
     */
    public function updateRole($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $role = $_POST['role'];
            
            if (!in_array($role, ['user', 'admin', 'guide', 'hotel_owner'])) {
                $_SESSION['error'] = 'Role không hợp lệ!';
                $this->redirect(SITE_URL . '/admin/users');
            }
            
            // Không cho phép thay đổi role của chính mình
            if ($id == $_SESSION['user_id']) {
                $_SESSION['error'] = 'Bạn không thể thay đổi role của chính mình!';
                $this->redirect(SITE_URL . '/admin/users');
            }
            
            if ($this->adminModel->updateUserRole($id, $role)) {
                $_SESSION['success'] = 'Cập nhật role thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/users');
    }

    /**
     * Xóa user
     */
    public function deleteUser($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = $this->adminModel->getUserById($id);
            
            if (!$user) {
                $_SESSION['error'] = 'User không tồn tại!';
                $this->redirect(SITE_URL . '/admin/users');
            }
            
            if ($this->adminModel->deleteUser($id)) {
                $_SESSION['success'] = 'Xóa tài khoản thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/users');
    }

    /**
     * Xem chi tiết user
     */
    public function viewUser($id) {
        $user = $this->adminModel->getUserById($id);
        
        if (!$user) {
            $_SESSION['error'] = 'User không tồn tại!';
            $this->redirect(SITE_URL . '/admin/users');
        }
        
        $data = [
            'title' => 'Chi tiết User - ' . APP_NAME,
            'user' => $user
        ];

        $this->view('admin/viewUser', $data);
    }

    /**
     * Quản lý destinations (Explore)
     */
    public function destinations() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        $region = isset($_GET['region']) ? $_GET['region'] : '';
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        $featured = isset($_GET['featured']) ? $_GET['featured'] : '';
        
        $destinations = $this->destinationModel->getAllDestinationsPaginated($page, $perPage, $region, $status, $featured);
        $totalDestinations = $this->destinationModel->countDestinations($region, $status, $featured);
        $totalPages = ceil($totalDestinations / $perPage);
        
        $data = [
            'title' => 'Quản lý Điểm đến - ' . APP_NAME,
            'destinations' => $destinations,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_destinations' => $totalDestinations,
            'region_filter' => $region,
            'status_filter' => $status,
            'featured_filter' => $featured
        ];

        $this->view('admin/destinations/index', $data);
    }

    /**
     * Tạo destination mới (form)
     */
    public function createDestination() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $description = trim($_POST['description'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $region = $_POST['region'] ?? 'north';
            $latitude = !empty($_POST['latitude']) ? $_POST['latitude'] : null;
            $longitude = !empty($_POST['longitude']) ? $_POST['longitude'] : null;
            $image = trim($_POST['image'] ?? '');
            $gallery = isset($_POST['gallery']) && is_array($_POST['gallery']) ? array_filter(array_map('trim', $_POST['gallery'])) : [];
            $rating = isset($_POST['rating']) ? (float)$_POST['rating'] : 5.0;
            $featured = isset($_POST['featured']) ? 1 : 0;
            $status = $_POST['status'] ?? 'active';

            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Vui lòng nhập tên điểm đến!';
            }
            
            if (!in_array($region, ['north', 'central', 'south'])) {
                $errors[] = 'Khu vực không hợp lệ!';
            }

            if (empty($errors)) {
                $destinationData = [
                    'name' => $name,
                    'description' => $description,
                    'content' => $content,
                    'location' => $location,
                    'region' => $region,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'image' => $image,
                    'gallery' => $gallery,
                    'rating' => $rating,
                    'featured' => $featured,
                    'status' => $status
                ];

                if ($this->destinationModel->createDestination($destinationData)) {
                    $_SESSION['success'] = 'Tạo điểm đến thành công!';
                    $this->redirect(SITE_URL . '/admin/destinations');
                } else {
                    $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
                }
            } else {
                $_SESSION['error'] = implode('<br>', $errors);
            }
        }

        $data = [
            'title' => 'Tạo điểm đến mới - ' . APP_NAME
        ];

        $this->view('admin/destinations/create', $data);
    }

    /**
     * Chỉnh sửa destination
     */
    public function editDestination($id) {
        $destination = $this->destinationModel->getDestinationById($id);
        
        if (!$destination) {
            $_SESSION['error'] = 'Điểm đến không tồn tại!';
            $this->redirect(SITE_URL . '/admin/destinations');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $slug = trim($_POST['slug'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $region = $_POST['region'] ?? 'north';
            $latitude = !empty($_POST['latitude']) ? $_POST['latitude'] : null;
            $longitude = !empty($_POST['longitude']) ? $_POST['longitude'] : null;
            $image = trim($_POST['image'] ?? '');
            $gallery = isset($_POST['gallery']) && is_array($_POST['gallery']) ? array_filter(array_map('trim', $_POST['gallery'])) : [];
            $rating = isset($_POST['rating']) ? (float)$_POST['rating'] : 5.0;
            $featured = isset($_POST['featured']) ? 1 : 0;
            $status = $_POST['status'] ?? 'active';

            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Vui lòng nhập tên điểm đến!';
            }
            
            if (!in_array($region, ['north', 'central', 'south'])) {
                $errors[] = 'Khu vực không hợp lệ!';
            }

            if (empty($errors)) {
                $destinationData = [
                    'name' => $name,
                    'slug' => $slug,
                    'description' => $description,
                    'content' => $content,
                    'location' => $location,
                    'region' => $region,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'image' => $image,
                    'gallery' => $gallery,
                    'rating' => $rating,
                    'featured' => $featured,
                    'status' => $status
                ];

                if ($this->destinationModel->updateDestination($id, $destinationData)) {
                    $_SESSION['success'] = 'Cập nhật điểm đến thành công!';
                    $this->redirect(SITE_URL . '/admin/destinations');
                } else {
                    $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
                }
            } else {
                $_SESSION['error'] = implode('<br>', $errors);
            }
        }

        // Parse gallery JSON nếu có
        $gallery = [];
        if (!empty($destination->gallery)) {
            $gallery = json_decode($destination->gallery, true);
            if (!is_array($gallery)) {
                $gallery = [];
            }
        }

        $data = [
            'title' => 'Chỉnh sửa Điểm đến - ' . APP_NAME,
            'destination' => $destination,
            'gallery' => $gallery
        ];

        $this->view('admin/destinations/edit', $data);
    }

    /**
     * Xóa destination
     */
    public function deleteDestination($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $destination = $this->destinationModel->getDestinationById($id);
            
            if (!$destination) {
                $_SESSION['error'] = 'Điểm đến không tồn tại!';
                $this->redirect(SITE_URL . '/admin/destinations');
            }
            
            if ($this->destinationModel->deleteDestination($id)) {
                $_SESSION['success'] = 'Xóa điểm đến thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/destinations');
    }

    /**
     * Cập nhật trạng thái destination (active/inactive)
     */
    public function toggleDestinationStatus($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $destination = $this->destinationModel->getDestinationById($id);
            
            if (!$destination) {
                $_SESSION['error'] = 'Điểm đến không tồn tại!';
                $this->redirect(SITE_URL . '/admin/destinations');
            }
            
            $newStatus = $destination->status === 'active' ? 'inactive' : 'active';
            
            if ($this->destinationModel->updateStatus($id, $newStatus)) {
                $_SESSION['success'] = $newStatus === 'active' ? 'Kích hoạt điểm đến thành công!' : 'Vô hiệu hóa điểm đến thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/destinations');
    }

    /**
     * Cập nhật featured status
     */
    public function toggleDestinationFeatured($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $destination = $this->destinationModel->getDestinationById($id);
            
            if (!$destination) {
                $_SESSION['error'] = 'Điểm đến không tồn tại!';
                $this->redirect(SITE_URL . '/admin/destinations');
            }
            
            $newFeatured = !$destination->featured;
            
            if ($this->destinationModel->updateFeatured($id, $newFeatured)) {
                $_SESSION['success'] = $newFeatured ? 'Đánh dấu nổi bật thành công!' : 'Bỏ đánh dấu nổi bật thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/destinations');
    }

    /**
     * Quản lý tour bookings
     */
    public function bookings() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        
        $filters = [
            'status' => $_GET['status'] ?? '',
            'payment_status' => $_GET['payment_status'] ?? '',
            'search' => $_GET['search'] ?? ''
        ];
        
        $bookings = $this->bookingModel->getAllTourBookings($page, $perPage, $filters);
        $totalBookings = $this->bookingModel->countTourBookings($filters);
        $totalPages = ceil($totalBookings / $perPage);
        $totalAmount = $this->bookingModel->sumTourBookingAmounts($filters);
        $paymentBreakdown = $this->bookingModel->getTourPaymentBreakdown($filters);
        
        $data = [
            'title' => 'Quản lý Đặt Tour - ' . APP_NAME,
            'page_title' => 'Quản lý Đặt Tour',
            'bookings' => $bookings,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_bookings' => $totalBookings,
            'filters' => $filters,
            'total_amount' => $totalAmount,
            'payment_breakdown' => $paymentBreakdown
        ];

        $this->view('admin/bookings/index', $data);
    }

    /**
     * Xuất danh sách tour bookings ra file Excel
     */
    public function exportTourBookings() {
        $filters = [
            'status' => $_GET['status'] ?? '',
            'payment_status' => $_GET['payment_status'] ?? '',
            'search' => $_GET['search'] ?? ''
        ];

        $bookings = $this->bookingModel->getAllTourBookingsForExport($filters);

        $filename = 'tour_bookings_' . date('Ymd_His') . '.xls';
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "<table border='1'>";
        echo '<tr>
                <th>ID</th>
                <th>Tour</th>
                <th>Khách hàng</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Ngày tour</th>
                <th>Số người lớn</th>
                <th>Số trẻ em</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Thanh toán</th>
                <th>Ngày đặt</th>
              </tr>';

        if (!empty($bookings)) {
            foreach ($bookings as $booking) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars('#' . $booking->id) . '</td>';
                echo '<td>' . htmlspecialchars($booking->tour_name ?? 'N/A') . '</td>';
                echo '<td>' . htmlspecialchars($booking->name ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($booking->email ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($booking->phone ?? '') . '</td>';
                echo '<td>' . htmlspecialchars(!empty($booking->tour_date) ? date('d/m/Y', strtotime($booking->tour_date)) : '') . '</td>';
                echo '<td>' . (int)($booking->adults ?? 0) . '</td>';
                echo '<td>' . (int)($booking->children ?? 0) . '</td>';
                echo '<td>' . number_format((float)($booking->total_price ?? 0), 0, '.', '') . '</td>';
                echo '<td>' . htmlspecialchars($booking->booking_status ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($booking->payment_status ?? '') . '</td>';
                echo '<td>' . htmlspecialchars(!empty($booking->created_at) ? date('d/m/Y H:i', strtotime($booking->created_at)) : '') . '</td>';
                echo '</tr>';
            }
        }

        echo '</table>';
        exit;
    }

    /**
     * Cập nhật booking status
     */
    public function updateBookingStatus() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            $status = $_POST['status'] ?? '';
            
            // Lấy booking trước khi cập nhật để lấy trạng thái cũ
            $booking = $this->bookingModel->getTourBookingById($id);
            $oldStatus = $booking->booking_status ?? 'pending';
            
            if ($this->bookingModel->updateBookingStatus($id, $status)) {
                // Gửi email thông báo thay đổi trạng thái
                try {
                    require_once APP_PATH . 'helpers/EmailService.php';
                    $emailService = new EmailService();
                    $booking = $this->bookingModel->getTourBookingById($id);
                    if ($booking && $oldStatus !== $status) {
                        $emailService->sendBookingStatusUpdate($booking, $oldStatus, $status, 'tour');
                    }
                } catch (Exception $e) {
                    error_log('Email sending error: ' . $e->getMessage());
                }
                
                $_SESSION['success'] = 'Cập nhật trạng thái booking thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi cập nhật!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/bookings');
    }

    /**
     * Cập nhật payment status
     */
    public function updatePaymentStatus() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            $status = $_POST['status'] ?? '';
            
            if ($this->bookingModel->updatePaymentStatus($id, $status)) {
                $_SESSION['success'] = 'Cập nhật trạng thái thanh toán thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi cập nhật!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/bookings');
    }
    
    /**
     * Danh sách tour chờ duyệt
     */
    public function pendingTours() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        
        $tours = $this->tourModel->getPendingTours($page, $perPage);
        $totalTours = $this->tourModel->countPendingTours();
        $totalPages = ceil($totalTours / $perPage);
        
        $data = [
            'title' => 'Tour chờ duyệt - ' . APP_NAME,
            'tours' => $tours,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_tours' => $totalTours
        ];
        
        $this->view('admin/tours/pending', $data);
    }
    
    /**
     * Duyệt tour
     */
    public function approveTour($id) {
        if ($this->tourModel->approveTour($id)) {
            $_SESSION['success'] = 'Tour đã được duyệt thành công!';
        } else {
            $_SESSION['error'] = 'Có lỗi khi duyệt tour!';
        }
        
        $this->redirect(SITE_URL . '/admin/pendingTours');
    }
    
    /**
     * Từ chối tour
     */
    public function rejectTour($id) {
        if ($this->tourModel->rejectTour($id)) {
            $_SESSION['success'] = 'Tour đã bị từ chối!';
        } else {
            $_SESSION['error'] = 'Có lỗi khi từ chối tour!';
        }
        
        $this->redirect(SITE_URL . '/admin/pendingTours');
    }

    /**
     * Duyệt booking (Approve)
     * Chuyển từ pending → confirmed
     * Nếu tour có guide, cần guide đã duyệt trước
     */
    public function approveBooking() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            
            // Lấy booking để kiểm tra
            $booking = $this->bookingModel->getTourBookingById($id);
            if (!$booking) {
                $_SESSION['error'] = 'Booking không tồn tại!';
                $this->redirect(SITE_URL . '/admin/bookings');
                return;
            }
            
            // Lấy tour để kiểm tra có guide không
            $tour = $this->tourModel->getTourById($booking->tour_id);
            
            // Nếu tour có guide, cần guide đã duyệt trước
            if (!empty($tour->guide_id)) {
                if (empty($booking->guide_approval_status) || $booking->guide_approval_status !== 'approved') {
                    $_SESSION['error'] = 'Tour này thuộc hướng dẫn viên. Cần hướng dẫn viên duyệt trước!';
                    $this->redirect(SITE_URL . '/admin/bookings');
                    return;
                }
            }
            
            // Duyệt booking
            $oldStatus = $booking->booking_status ?? 'pending';
            if ($this->bookingModel->updateBookingStatus($id, 'confirmed')) {
                // Gửi email thông báo xác nhận
                try {
                    require_once APP_PATH . 'helpers/EmailService.php';
                    $emailService = new EmailService();
                    $booking = $this->bookingModel->getTourBookingById($id);
                    if ($booking) {
                        $emailService->sendBookingStatusUpdate($booking, $oldStatus, 'confirmed', 'tour');
                    }
                } catch (Exception $e) {
                    error_log('Email sending error: ' . $e->getMessage());
                }
                
                $_SESSION['success'] = 'Đã duyệt booking thành công! Email xác nhận đã được gửi cho khách hàng.';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi duyệt booking!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/bookings');
    }

    /**
     * Từ chối booking (Reject)
     * Chuyển từ pending → cancelled và hoàn tiền
     */
    public function rejectBooking() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            $reason = $_POST['reason'] ?? 'Tour đã hết chỗ hoặc không thể xác nhận.';
            
            // Lấy thông tin booking trước khi từ chối
            $booking = $this->bookingModel->getTourBookingById($id);
            $oldStatus = $booking->booking_status ?? 'pending';
            
            if ($booking && $this->bookingModel->updateBookingStatus($id, 'cancelled')) {
                // Cập nhật payment status thành cancelled để đánh dấu cần hoàn tiền
                $this->bookingModel->updatePaymentStatus($id, 'cancelled');
                
                // Gửi email thông báo từ chối
                try {
                    require_once APP_PATH . 'helpers/EmailService.php';
                    $emailService = new EmailService();
                    $booking = $this->bookingModel->getTourBookingById($id);
                    if ($booking) {
                        $emailService->sendBookingStatusUpdate($booking, $oldStatus, 'cancelled', 'tour', $reason);
                    }
                } catch (Exception $e) {
                    error_log('Email sending error: ' . $e->getMessage());
                }
                
                $_SESSION['success'] = 'Đã từ chối booking. Quy trình hoàn tiền đã được kích hoạt.';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi từ chối booking!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/bookings');
    }

    /**
     * Đánh dấu tour booking hoàn thành
     */
    public function completeTourBooking() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            
            // Lấy booking để kiểm tra
            $booking = $this->bookingModel->getTourBookingById($id);
            if (!$booking) {
                $_SESSION['error'] = 'Booking không tồn tại!';
                $this->redirect(SITE_URL . '/admin/bookings');
                return;
            }
            
            // Chỉ cho phép đánh dấu hoàn thành nếu booking đã được confirmed
            if ($booking->booking_status !== 'confirmed') {
                $_SESSION['error'] = 'Chỉ có thể đánh dấu hoàn thành cho booking đã được xác nhận!';
                $this->redirect(SITE_URL . '/admin/bookings');
                return;
            }
            
            // Đánh dấu hoàn thành
            $oldStatus = $booking->booking_status ?? 'confirmed';
            if ($this->bookingModel->updateBookingStatus($id, 'completed')) {
                // Gửi email thông báo hoàn thành
                try {
                    require_once APP_PATH . 'helpers/EmailService.php';
                    $emailService = new EmailService();
                    $booking = $this->bookingModel->getTourBookingById($id);
                    if ($booking) {
                        $emailService->sendBookingStatusUpdate($booking, $oldStatus, 'completed', 'tour');
                    }
                } catch (Exception $e) {
                    error_log('Email sending error: ' . $e->getMessage());
                }
                
                $_SESSION['success'] = 'Đã đánh dấu booking hoàn thành! Email thông báo đã được gửi cho khách hàng.';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi đánh dấu hoàn thành!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/bookings');
    }

    /**
     * Xóa booking
     */
    public function deleteBooking() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            
            if ($this->bookingModel->deleteBooking($id)) {
                $_SESSION['success'] = 'Xóa booking thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi xóa!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/bookings');
    }

    /**
     * Quản lý hotel bookings
     */
    public function hotelBookings() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        
        $filters = [
            'search' => $_GET['search'] ?? '',
            'status' => $_GET['status'] ?? '',
            'payment_status' => $_GET['payment_status'] ?? ''
        ];
        
        $bookings = $this->hotelModel->getAllHotelBookings($filters, $page, $perPage);
        $totalBookings = $this->hotelModel->countHotelBookings($filters);
        $totalPages = ceil($totalBookings / $perPage);
        $totalAmount = $this->hotelModel->sumHotelBookingAmounts($filters);
        $paymentBreakdown = $this->hotelModel->getHotelPaymentBreakdown($filters);
        
        $data = [
            'title' => 'Quản lý Đặt Khách Sạn - ' . APP_NAME,
            'bookings' => $bookings,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_bookings' => $totalBookings,
            'filters' => $filters,
            'total_amount' => $totalAmount,
            'payment_breakdown' => $paymentBreakdown
        ];
        
        $this->view('admin/hotelBookings/index', $data);
    }

    /**
     * Xuất danh sách hotel bookings ra file Excel
     */
    public function exportHotelBookings() {
        $filters = [
            'search' => $_GET['search'] ?? '',
            'status' => $_GET['status'] ?? '',
            'payment_status' => $_GET['payment_status'] ?? ''
        ];

        $bookings = $this->hotelModel->getAllHotelBookingsForExport($filters);

        $filename = 'hotel_bookings_' . date('Ymd_His') . '.xls';
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "<table border='1'>";
        echo '<tr>
                <th>ID</th>
                <th>Khách sạn</th>
                <th>Khách hàng</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Số phòng</th>
                <th>Số khách</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Thanh toán</th>
                <th>Ngày đặt</th>
              </tr>';

        if (!empty($bookings)) {
            foreach ($bookings as $booking) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars('#' . $booking->id) . '</td>';
                echo '<td>' . htmlspecialchars($booking->hotel_name ?? 'N/A') . '</td>';
                echo '<td>' . htmlspecialchars($booking->name ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($booking->email ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($booking->phone ?? '') . '</td>';
                echo '<td>' . htmlspecialchars(!empty($booking->checkin_date) ? date('d/m/Y', strtotime($booking->checkin_date)) : '') . '</td>';
                echo '<td>' . htmlspecialchars(!empty($booking->checkout_date) ? date('d/m/Y', strtotime($booking->checkout_date)) : '') . '</td>';
                echo '<td>' . (int)($booking->rooms ?? 0) . '</td>';
                echo '<td>' . (int)($booking->guests ?? 0) . '</td>';
                echo '<td>' . number_format((float)($booking->total_price ?? 0), 0, '.', '') . '</td>';
                echo '<td>' . htmlspecialchars($booking->booking_status ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($booking->payment_status ?? '') . '</td>';
                echo '<td>' . htmlspecialchars(!empty($booking->created_at) ? date('d/m/Y H:i', strtotime($booking->created_at)) : '') . '</td>';
                echo '</tr>';
            }
        }

        echo '</table>';
        exit;
    }

    /**
     * Duyệt hotel booking
     */
    public function approveHotelBooking() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            
            // Lấy booking để kiểm tra
            $booking = $this->hotelModel->getHotelBookingById($id);
            if (!$booking) {
                $_SESSION['error'] = 'Booking không tồn tại!';
                $this->redirect(SITE_URL . '/admin/hotelBookings');
                return;
            }
            
            // Lấy hotel để kiểm tra có owner không
            $hotel = $this->hotelModel->getHotelById($booking->hotel_id);
            
            // Nếu hotel có owner, cần owner đã duyệt trước
            if (!empty($hotel->owner_id)) {
                if (empty($booking->owner_approval_status) || $booking->owner_approval_status !== 'approved') {
                    $_SESSION['error'] = 'Hotel này thuộc chủ khách sạn. Cần chủ khách sạn duyệt trước!';
                    $this->redirect(SITE_URL . '/admin/hotelBookings');
                    return;
                }
            }
            
            // Duyệt booking
            $oldStatus = $booking->booking_status ?? 'pending';
            if ($this->hotelModel->updateHotelBookingStatus($id, 'confirmed')) {
                // Gửi email thông báo xác nhận cho khách hàng
                try {
                    require_once APP_PATH . 'helpers/EmailService.php';
                    $emailService = new EmailService();
                    // Reload booking để lấy thông tin mới nhất
                    $booking = $this->hotelModel->getHotelBookingById($id);
                    if ($booking) {
                        $emailService->sendBookingStatusUpdate($booking, $oldStatus, 'confirmed', 'hotel');
                    }
                } catch (Exception $e) {
                    error_log('Email sending error: ' . $e->getMessage());
                }
                
                $_SESSION['success'] = 'Đã duyệt booking thành công! Email xác nhận đã được gửi cho khách hàng.';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi duyệt booking!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/hotelBookings');
    }

    /**
     * Từ chối hotel booking
     */
    public function rejectHotelBooking() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            
            // Lấy booking trước khi từ chối
            $booking = $this->hotelModel->getHotelBookingById($id);
            $oldStatus = $booking->booking_status ?? 'pending';
            $reason = $_POST['reason'] ?? 'Đặt phòng không thể được xác nhận.';
            
            if ($this->hotelModel->updateHotelBookingStatus($id, 'cancelled')) {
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
                
                $_SESSION['success'] = 'Đã từ chối booking. Quy trình hoàn tiền đã được kích hoạt. Email thông báo đã được gửi cho khách hàng.';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi từ chối booking!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/hotelBookings');
    }

    /**
     * Đánh dấu hotel booking hoàn thành
     */
    public function completeHotelBooking() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            
            // Lấy booking để kiểm tra
            $booking = $this->hotelModel->getHotelBookingById($id);
            if (!$booking) {
                $_SESSION['error'] = 'Booking không tồn tại!';
                $this->redirect(SITE_URL . '/admin/hotelBookings');
                return;
            }
            
            // Chỉ cho phép đánh dấu hoàn thành nếu booking đã được confirmed
            if ($booking->booking_status !== 'confirmed') {
                $_SESSION['error'] = 'Chỉ có thể đánh dấu hoàn thành cho booking đã được xác nhận!';
                $this->redirect(SITE_URL . '/admin/hotelBookings');
                return;
            }
            
            // Đánh dấu hoàn thành
            $oldStatus = $booking->booking_status ?? 'confirmed';
            if ($this->hotelModel->updateHotelBookingStatus($id, 'completed')) {
                // Gửi email thông báo hoàn thành
                try {
                    require_once APP_PATH . 'helpers/EmailService.php';
                    $emailService = new EmailService();
                    $booking = $this->hotelModel->getHotelBookingById($id);
                    if ($booking) {
                        $emailService->sendBookingStatusUpdate($booking, $oldStatus, 'completed', 'hotel');
                    }
                } catch (Exception $e) {
                    error_log('Email sending error: ' . $e->getMessage());
                }
                
                $_SESSION['success'] = 'Đã đánh dấu booking hoàn thành! Email thông báo đã được gửi cho khách hàng.';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi đánh dấu hoàn thành!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/hotelBookings');
    }

    /**
     * Xem chi tiết hotel booking
     */
    public function viewHotelBooking($id) {
        $booking = $this->hotelModel->getHotelBookingById($id);
        
        if (!$booking) {
            $_SESSION['error'] = 'Booking không tồn tại!';
            $this->redirect(SITE_URL . '/admin/hotelBookings');
            return;
        }
        
        $data = [
            'title' => 'Chi tiết Đặt Khách Sạn - ' . APP_NAME,
            'booking' => $booking
        ];
        
        $this->view('admin/hotelBookings/view', $data);
    }

    /**
     * Quản lý tours
     */
    public function tours() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        
        $filters = [
            'status' => $_GET['status'] ?? '',
            'featured' => isset($_GET['featured']) ? $_GET['featured'] : '',
            'search' => $_GET['search'] ?? ''
        ];
        
        $tours = $this->tourModel->getAllToursPaginated($page, $perPage, $filters);
        $totalTours = $this->tourModel->countTours($filters);
        $totalPages = ceil($totalTours / $perPage);
        
        $data = [
            'title' => 'Quản lý Tours - ' . APP_NAME,
            'page_title' => 'Quản lý Tours',
            'tours' => $tours,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_tours' => $totalTours,
            'filters' => $filters
        ];

        $this->view('admin/tours/index', $data);
    }

    /**
     * Tạo tour mới
     */
    public function createTour() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Xử lý departure type và dates
            $departureType = $_POST['departure_type'] ?? 'flexible';
            $fixedDates = [];
            $flexibleStartDate = null;
            $flexibleEndDate = null;
            $flexibleExcludedDates = [];
            
            if ($departureType === 'fixed') {
                // Fixed departure dates
                if (!empty($_POST['fixed_departure_dates']) && is_array($_POST['fixed_departure_dates'])) {
                    $fixedDates = array_filter($_POST['fixed_departure_dates']);
                }
            } else {
                // Flexible dates
                $flexibleStartDate = !empty($_POST['flexible_start_date']) ? $_POST['flexible_start_date'] : null;
                $flexibleEndDate = !empty($_POST['flexible_end_date']) ? $_POST['flexible_end_date'] : null;
                
                // Validate date range
                if ($flexibleStartDate && $flexibleEndDate) {
                    try {
                        $start = new DateTime($flexibleStartDate);
                        $end = new DateTime($flexibleEndDate);
                        if ($start > $end) {
                            $_SESSION['error'] = 'Ngày kết thúc phải sau ngày bắt đầu!';
                            $this->redirect(SITE_URL . '/admin/createTour');
                            return;
                        }
                    } catch (Exception $e) {
                        $_SESSION['error'] = 'Ngày không hợp lệ!';
                        $this->redirect(SITE_URL . '/admin/createTour');
                        return;
                    }
                } elseif ($departureType === 'flexible' && (!$flexibleStartDate || !$flexibleEndDate)) {
                    $_SESSION['error'] = 'Vui lòng chọn đầy đủ ngày bắt đầu và ngày kết thúc phục vụ!';
                    $this->redirect(SITE_URL . '/admin/createTour');
                    return;
                }
                
                // Flexible excluded dates
                if (!empty($_POST['flexible_excluded_dates']) && is_array($_POST['flexible_excluded_dates'])) {
                    $flexibleExcludedDates = array_filter($_POST['flexible_excluded_dates']);
                }
            }
            
            // Process itinerary days
            $itinerary = '';
            if (!empty($_POST['itinerary_days']) && is_array($_POST['itinerary_days'])) {
                $itineraryDays = array_filter($_POST['itinerary_days']);
                if (!empty($itineraryDays)) {
                    $itineraryParts = [];
                    foreach ($itineraryDays as $index => $day) {
                        $dayContent = trim($day);
                        if (!empty($dayContent)) {
                            $itineraryParts[] = '<strong>Ngày ' . ($index + 1) . ':</strong> ' . $dayContent;
                        }
                    }
                    $itinerary = implode('<br><br>', $itineraryParts);
                }
            } elseif (!empty($_POST['itinerary'])) {
                // Fallback to old format if exists
                $itinerary = $_POST['itinerary'];
            }
            
            // Process includes
            $includes = '';
            $includesParts = [];
            if (!empty($_POST['includes_checkboxes']) && is_array($_POST['includes_checkboxes'])) {
                $includesParts = array_map('trim', $_POST['includes_checkboxes']);
            }
            if (!empty($_POST['includes_custom'])) {
                $customIncludes = trim($_POST['includes_custom']);
                if (!empty($customIncludes)) {
                    $includesParts[] = $customIncludes;
                }
            }
            if (!empty($includesParts)) {
                $includes = '<ul><li>' . implode('</li><li>', array_map('htmlspecialchars', $includesParts)) . '</li></ul>';
            } elseif (!empty($_POST['includes'])) {
                // Fallback to old format if exists
                $includes = $_POST['includes'];
            }
            
            // Process excludes
            $excludes = '';
            $excludesParts = [];
            if (!empty($_POST['excludes_checkboxes']) && is_array($_POST['excludes_checkboxes'])) {
                $excludesParts = array_map('trim', $_POST['excludes_checkboxes']);
            }
            if (!empty($_POST['excludes_custom'])) {
                $customExcludes = trim($_POST['excludes_custom']);
                if (!empty($customExcludes)) {
                    $excludesParts[] = $customExcludes;
                }
            }
            if (!empty($excludesParts)) {
                $excludes = '<ul><li>' . implode('</li><li>', array_map('htmlspecialchars', $excludesParts)) . '</li></ul>';
            } elseif (!empty($_POST['excludes'])) {
                // Fallback to old format if exists
                $excludes = $_POST['excludes'];
            }
            
            // Handle destination_province - find or create destination
            $destinationId = null;
            if (!empty($_POST['destination_province'])) {
                $provinceName = trim($_POST['destination_province']);
                // Try to find existing destination by name
                $existingDest = $this->destinationModel->getDestinationByName($provinceName);
                if ($existingDest) {
                    $destinationId = $existingDest->id;
                } else {
                    // Create new destination if not exists
                    $newDestId = $this->destinationModel->createDestination([
                        'name' => $provinceName,
                        'location' => $provinceName,
                        'status' => 'active'
                    ]);
                    if ($newDestId) {
                        $destinationId = $newDestId;
                    }
                }
            } elseif (!empty($_POST['destination_id'])) {
                $destinationId = $_POST['destination_id'];
            }
            
            $data = [
                'destination_id' => $destinationId,
                'name' => trim($_POST['name']),
                'slug' => !empty($_POST['slug']) ? trim($_POST['slug']) : null,
                'description' => $_POST['description'] ?? null,
                'content' => $_POST['content'] ?? null,
                'duration' => $_POST['duration'] ?? null,
                'price' => $_POST['price'] ?? 0,
                'discount_price' => !empty($_POST['discount_price']) ? $_POST['discount_price'] : null,
                'image' => $_POST['image'] ?? null,
                'gallery' => !empty($_POST['gallery']) && is_array($_POST['gallery']) ? array_filter($_POST['gallery']) : null,
                'itinerary' => $itinerary,
                'includes' => $includes,
                'excludes' => $excludes,
                'rating' => $_POST['rating'] ?? 5.0,
                'max_people' => $_POST['max_people'] ?? 20,
                'departure_location' => $_POST['departure_location'] ?? null,
                'departure_type' => $departureType,
                'fixed_departure_dates' => $fixedDates,
                'flexible_start_date' => $flexibleStartDate,
                'flexible_end_date' => $flexibleEndDate,
                'flexible_excluded_dates' => $flexibleExcludedDates,
                'featured' => isset($_POST['featured']) ? 1 : 0,
                'status' => $_POST['status'] ?? 'active'
            ];

            // Validation
            if (empty($data['name'])) {
                $_SESSION['error'] = 'Vui lòng nhập tên tour!';
            } elseif (empty($data['price']) || $data['price'] <= 0) {
                $_SESSION['error'] = 'Vui lòng nhập giá hợp lệ!';
            } else {
                // Generate slug nếu chưa có
                if (empty($data['slug'])) {
                    $data['slug'] = $this->tourModel->generateSlug($data['name']);
                    // Đảm bảo slug unique
                    $counter = 1;
                    $originalSlug = $data['slug'];
                    while ($this->tourModel->slugExists($data['slug'])) {
                        $data['slug'] = $originalSlug . '-' . $counter;
                        $counter++;
                    }
                }

                if ($this->tourModel->createTour($data)) {
                    $_SESSION['success'] = 'Tạo tour thành công!';
                    $this->redirect(SITE_URL . '/admin/tours');
                } else {
                    $_SESSION['error'] = 'Có lỗi xảy ra khi tạo tour!';
                }
            }
        }

        // Lấy danh sách destinations
        $destinations = $this->destinationModel->getAllDestinations();

        $data = [
            'title' => 'Tạo Tour Mới - ' . APP_NAME,
            'page_title' => 'Tạo Tour Mới',
            'destinations' => $destinations
        ];

        $this->view('admin/tours/create', $data);
    }

    /**
     * Chỉnh sửa tour
     */
    public function editTour($id) {
        $tour = $this->tourModel->getTourById($id);
        
        if (!$tour) {
            $_SESSION['error'] = 'Tour không tồn tại!';
            $this->redirect(SITE_URL . '/admin/tours');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Xử lý departure type và dates
            $departureType = $_POST['departure_type'] ?? 'flexible';
            $fixedDates = [];
            $flexibleStartDate = null;
            $flexibleEndDate = null;
            $flexibleExcludedDates = [];
            
            if ($departureType === 'fixed') {
                // Fixed departure dates
                if (!empty($_POST['fixed_departure_dates']) && is_array($_POST['fixed_departure_dates'])) {
                    $fixedDates = array_filter($_POST['fixed_departure_dates']);
                }
            } else {
                // Flexible dates
                $flexibleStartDate = !empty($_POST['flexible_start_date']) ? $_POST['flexible_start_date'] : null;
                $flexibleEndDate = !empty($_POST['flexible_end_date']) ? $_POST['flexible_end_date'] : null;
                
                // Flexible excluded dates
                if (!empty($_POST['flexible_excluded_dates']) && is_array($_POST['flexible_excluded_dates'])) {
                    $flexibleExcludedDates = array_filter($_POST['flexible_excluded_dates']);
                }
            }
            
            // Process itinerary days
            $itinerary = '';
            if (!empty($_POST['itinerary_days']) && is_array($_POST['itinerary_days'])) {
                $itineraryDays = array_filter($_POST['itinerary_days']);
                if (!empty($itineraryDays)) {
                    $itineraryParts = [];
                    foreach ($itineraryDays as $index => $day) {
                        $dayContent = trim($day);
                        if (!empty($dayContent)) {
                            $itineraryParts[] = '<strong>Ngày ' . ($index + 1) . ':</strong> ' . $dayContent;
                        }
                    }
                    $itinerary = implode('<br><br>', $itineraryParts);
                }
            } elseif (!empty($_POST['itinerary'])) {
                // Fallback to old format if exists
                $itinerary = $_POST['itinerary'];
            }
            
            // Process includes
            $includes = '';
            $includesParts = [];
            if (!empty($_POST['includes_checkboxes']) && is_array($_POST['includes_checkboxes'])) {
                $includesParts = array_map('trim', $_POST['includes_checkboxes']);
            }
            if (!empty($_POST['includes_custom'])) {
                $customIncludes = trim($_POST['includes_custom']);
                if (!empty($customIncludes)) {
                    $includesParts[] = $customIncludes;
                }
            }
            if (!empty($includesParts)) {
                $includes = '<ul><li>' . implode('</li><li>', array_map('htmlspecialchars', $includesParts)) . '</li></ul>';
            } elseif (!empty($_POST['includes'])) {
                // Fallback to old format if exists
                $includes = $_POST['includes'];
            }
            
            // Process excludes
            $excludes = '';
            $excludesParts = [];
            if (!empty($_POST['excludes_checkboxes']) && is_array($_POST['excludes_checkboxes'])) {
                $excludesParts = array_map('trim', $_POST['excludes_checkboxes']);
            }
            if (!empty($_POST['excludes_custom'])) {
                $customExcludes = trim($_POST['excludes_custom']);
                if (!empty($customExcludes)) {
                    $excludesParts[] = $customExcludes;
                }
            }
            if (!empty($excludesParts)) {
                $excludes = '<ul><li>' . implode('</li><li>', array_map('htmlspecialchars', $excludesParts)) . '</li></ul>';
            } elseif (!empty($_POST['excludes'])) {
                // Fallback to old format if exists
                $excludes = $_POST['excludes'];
            }
            
            // Handle destination_province - find or create destination
            $destinationId = null;
            if (!empty($_POST['destination_province'])) {
                $provinceName = trim($_POST['destination_province']);
                // Try to find existing destination by name
                $existingDest = $this->destinationModel->getDestinationByName($provinceName);
                if ($existingDest) {
                    $destinationId = $existingDest->id;
                } else {
                    // Create new destination if not exists
                    $newDestId = $this->destinationModel->createDestination([
                        'name' => $provinceName,
                        'location' => $provinceName,
                        'status' => 'active'
                    ]);
                    if ($newDestId) {
                        $destinationId = $newDestId;
                    }
                }
            } elseif (!empty($_POST['destination_id'])) {
                $destinationId = $_POST['destination_id'];
            }
            
            $data = [
                'destination_id' => $destinationId,
                'name' => trim($_POST['name']),
                'slug' => !empty($_POST['slug']) ? trim($_POST['slug']) : null,
                'description' => $_POST['description'] ?? null,
                'content' => $_POST['content'] ?? null,
                'duration' => $_POST['duration'] ?? null,
                'price' => $_POST['price'] ?? 0,
                'discount_price' => !empty($_POST['discount_price']) ? $_POST['discount_price'] : null,
                'image' => $_POST['image'] ?? null,
                'gallery' => !empty($_POST['gallery']) && is_array($_POST['gallery']) ? array_filter($_POST['gallery']) : null,
                'itinerary' => $itinerary,
                'includes' => $includes,
                'excludes' => $excludes,
                'rating' => $_POST['rating'] ?? 5.0,
                'max_people' => $_POST['max_people'] ?? 20,
                'departure_location' => $_POST['departure_location'] ?? null,
                'departure_type' => $departureType,
                'fixed_departure_dates' => $fixedDates,
                'flexible_start_date' => $flexibleStartDate,
                'flexible_end_date' => $flexibleEndDate,
                'flexible_excluded_dates' => $flexibleExcludedDates,
                'featured' => isset($_POST['featured']) ? 1 : 0,
                'status' => $_POST['status'] ?? 'active'
            ];

            // Validation
            if (empty($data['name'])) {
                $_SESSION['error'] = 'Vui lòng nhập tên tour!';
            } elseif (empty($data['price']) || $data['price'] <= 0) {
                $_SESSION['error'] = 'Vui lòng nhập giá hợp lệ!';
            } else {
                // Generate slug nếu chưa có
                if (empty($data['slug'])) {
                    $data['slug'] = $this->tourModel->generateSlug($data['name']);
                    // Đảm bảo slug unique (trừ tour hiện tại)
                    $counter = 1;
                    $originalSlug = $data['slug'];
                    while ($this->tourModel->slugExists($data['slug'], $id)) {
                        $data['slug'] = $originalSlug . '-' . $counter;
                        $counter++;
                    }
                }

                if ($this->tourModel->updateTour($id, $data)) {
                    $_SESSION['success'] = 'Cập nhật tour thành công!';
                    $this->redirect(SITE_URL . '/admin/tours');
                } else {
                    $_SESSION['error'] = 'Có lỗi xảy ra khi cập nhật tour!';
                }
            }
        }

        // Parse gallery từ JSON
        if (!empty($tour->gallery)) {
            if (is_string($tour->gallery)) {
                $tour->gallery = json_decode($tour->gallery, true);
            }
            if (!is_array($tour->gallery)) {
                $tour->gallery = [];
            }
        } else {
            $tour->gallery = [];
        }

        // Lấy danh sách destinations
        $destinations = $this->destinationModel->getAllDestinations();

        $data = [
            'title' => 'Chỉnh sửa Tour - ' . APP_NAME,
            'page_title' => 'Chỉnh sửa Tour',
            'tour' => $tour,
            'destinations' => $destinations
        ];

        $this->view('admin/tours/edit', $data);
    }

    /**
     * Xóa tour
     */
    public function deleteTour() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            
            // Lấy thông tin tour trước khi xóa
            $tour = $this->tourModel->getTourById($id);
            
            if (!$tour) {
                $_SESSION['error'] = 'Tour không tồn tại!';
                $this->redirect(SITE_URL . '/admin/tours');
                return;
            }
            
            // Kiểm tra: Nếu tour đã có booking thì không cho xóa
            $bookingModel = $this->model('BookingModel');
            $bookedCount = $bookingModel->getTourBookedCount($id);
            if ($bookedCount > 0) {
                $_SESSION['error'] = 'Không thể xóa tour này vì tour đã có ' . $bookedCount . ' người đặt.';
                $this->redirect(SITE_URL . '/admin/tours');
                return;
            }
            
            if ($this->tourModel->deleteTour($id)) {
                $_SESSION['success'] = 'Xóa tour thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi xóa tour!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/tours');
    }

    /**
     * Toggle tour status
     */
    public function toggleTourStatus() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            
            if ($this->tourModel->toggleStatus($id)) {
                $_SESSION['success'] = 'Cập nhật trạng thái thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/tours');
    }

    /**
     * Toggle tour featured
     */
    public function toggleTourFeatured() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? 0;
            
            if ($this->tourModel->toggleFeatured($id)) {
                $_SESSION['success'] = 'Cập nhật trạng thái nổi bật thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/tours');
    }

    /**
     * Lấy danh sách ảnh từ thư viện
     */
    public function getImageLibrary() {
        header('Content-Type: application/json');
        
        $type = isset($_GET['type']) ? $_GET['type'] : 'destinations';
        $allowedTypes = ['destinations', 'tours', 'hotels'];
        
        if (!in_array($type, $allowedTypes)) {
            echo json_encode(['success' => false, 'message' => 'Type không hợp lệ']);
            exit;
        }
        
        $imageDir = ROOT . DS . 'public' . DS . 'images' . DS . $type . DS;
        $images = [];
        
        if (is_dir($imageDir)) {
            $files = scandir($imageDir);
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            foreach ($files as $file) {
                if ($file === '.' || $file === '..') continue;
                
                $filePath = $imageDir . $file;
                if (is_file($filePath)) {
                    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    if (in_array($extension, $allowedExtensions)) {
                        $relativePath = 'public/images/' . $type . '/' . $file;
                        $images[] = [
                            'url' => $relativePath,
                            'name' => $file,
                            'fullUrl' => SITE_URL . '/' . $relativePath
                        ];
                    }
                }
            }
        }
        
        // Sắp xếp theo tên file
        usort($images, function($a, $b) {
            return strcmp($a['name'], $b['name']);
        });
        
        echo json_encode([
            'success' => true,
            'images' => $images
        ]);
        exit;
    }
    
    /**
     * Xem chi tiết booking
     */
    public function viewBooking($id) {
        $booking = $this->bookingModel->getTourBookingById($id);
        
        if (!$booking) {
            $_SESSION['error'] = 'Booking không tồn tại!';
            $this->redirect(SITE_URL . '/admin/bookings');
            return;
        }
        
        // Lấy thông tin tour
        $tour = $this->tourModel->getTourById($booking->tour_id);
        
        $data = [
            'title' => 'Chi tiết Booking #' . $booking->id . ' - ' . APP_NAME,
            'page_title' => 'Chi tiết Booking',
            'booking' => $booking,
            'tour' => $tour
        ];
        
        $this->view('admin/bookings/view', $data);
    }

    /**
     * Quản lý hotels
     */
    public function hotels() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        
        $filters = [
            'search' => $_GET['search'] ?? '',
            'status' => $_GET['status'] ?? '',
            'featured' => $_GET['featured'] ?? '',
            'region' => $_GET['region'] ?? '',
            'limit' => $perPage,
            'offset' => ($page - 1) * $perPage
        ];
        
        $hotels = $this->hotelModel->getAllHotelsForAdmin($filters);
        $totalHotels = $this->hotelModel->countHotels($filters);
        $totalPages = ceil($totalHotels / $perPage);
        $bookingStats = $this->hotelModel->getHotelBookingStats();
        
        $data = [
            'title' => 'Quản lý Hotels - ' . APP_NAME,
            'hotels' => $hotels,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_hotels' => $totalHotels,
            'filters' => $filters
        ];

        $this->view('admin/hotels/index', $data);
    }

    /**
     * Tạo hotel mới (form)
     */
    public function createHotel() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $description = trim($_POST['description'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $city = trim($_POST['city'] ?? '');
            $region = $_POST['region'] ?? 'north';
            $latitude = !empty($_POST['latitude']) ? $_POST['latitude'] : null;
            $longitude = !empty($_POST['longitude']) ? $_POST['longitude'] : null;
            $stars = isset($_POST['stars']) ? (int)$_POST['stars'] : 3;
            $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
            $discount_price = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
            $image = trim($_POST['image'] ?? '');
            $gallery = isset($_POST['gallery']) && is_array($_POST['gallery']) ? array_filter(array_map('trim', $_POST['gallery'])) : [];
            $amenities = isset($_POST['amenities']) && is_array($_POST['amenities']) ? array_filter(array_map('trim', $_POST['amenities'])) : [];
            $rating = isset($_POST['rating']) ? (float)$_POST['rating'] : 5.0;
            $total_rooms = isset($_POST['total_rooms']) ? (int)$_POST['total_rooms'] : 10;
            $featured = isset($_POST['featured']) ? 1 : 0;
            $status = $_POST['status'] ?? 'active';

            $errors = [];

            if (empty($name)) {
                $errors[] = 'Tên khách sạn không được để trống!';
            }

            if ($price <= 0) {
                $errors[] = 'Giá phòng phải lớn hơn 0!';
            }

            if (!empty($errors)) {
                $_SESSION['error'] = implode('<br>', $errors);
                $this->redirect(SITE_URL . '/admin/createHotel');
                return;
            }

            $data = [
                'name' => $name,
                'description' => $description,
                'content' => $content,
                'address' => $address,
                'city' => $city,
                'region' => $region,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'stars' => $stars,
                'price' => $price,
                'discount_price' => $discount_price,
                'image' => $image,
                'gallery' => $gallery,
                'amenities' => $amenities,
                'rating' => $rating,
                'total_rooms' => $total_rooms,
                'featured' => $featured,
                'status' => $status
            ];

            $hotelId = $this->hotelModel->createHotel($data);
            if ($hotelId) {
                $_SESSION['success'] = 'Tạo khách sạn thành công! Bạn có thể quản lý loại phòng ngay bây giờ.';
                // Redirect đến trang quản lý phòng của hotel vừa tạo
                $this->redirect(SITE_URL . '/admin/hotelRooms/' . $hotelId);
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi tạo khách sạn!';
                $this->redirect(SITE_URL . '/admin/createHotel');
            }
            return;
        }

        $data = [
            'title' => 'Tạo Hotel mới - ' . APP_NAME
        ];

        $this->view('admin/hotels/create', $data);
    }

    /**
     * Chỉnh sửa hotel
     */
    public function editHotel($id) {
        $hotel = $this->hotelModel->getHotelById($id);
        
        if (!$hotel) {
            $_SESSION['error'] = 'Khách sạn không tồn tại!';
            $this->redirect(SITE_URL . '/admin/hotels');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $description = trim($_POST['description'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $city = trim($_POST['city'] ?? '');
            $region = $_POST['region'] ?? 'north';
            $latitude = !empty($_POST['latitude']) ? $_POST['latitude'] : null;
            $longitude = !empty($_POST['longitude']) ? $_POST['longitude'] : null;
            $stars = isset($_POST['stars']) ? (int)$_POST['stars'] : 3;
            $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
            $discount_price = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
            $image = trim($_POST['image'] ?? '');
            $gallery = isset($_POST['gallery']) && is_array($_POST['gallery']) ? array_filter(array_map('trim', $_POST['gallery'])) : [];
            $amenities = isset($_POST['amenities']) && is_array($_POST['amenities']) ? array_filter(array_map('trim', $_POST['amenities'])) : [];
            $rating = isset($_POST['rating']) ? (float)$_POST['rating'] : 5.0;
            $total_rooms = isset($_POST['total_rooms']) ? (int)$_POST['total_rooms'] : 10;
            $featured = isset($_POST['featured']) ? 1 : 0;
            $status = $_POST['status'] ?? 'active';

            $errors = [];

            if (empty($name)) {
                $errors[] = 'Tên khách sạn không được để trống!';
            }

            if ($price <= 0) {
                $errors[] = 'Giá phòng phải lớn hơn 0!';
            }

            if (!empty($errors)) {
                $_SESSION['error'] = implode('<br>', $errors);
                $this->redirect(SITE_URL . '/admin/editHotel/' . $id);
                return;
            }

            // Nếu không có ảnh mới, giữ ảnh cũ
            if (empty($image)) {
                $image = $hotel->image;
            }

            $data = [
                'name' => $name,
                'description' => $description,
                'content' => $content,
                'address' => $address,
                'city' => $city,
                'region' => $region,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'stars' => $stars,
                'price' => $price,
                'discount_price' => $discount_price,
                'image' => $image,
                'gallery' => $gallery,
                'amenities' => $amenities,
                'rating' => $rating,
                'total_rooms' => $total_rooms,
                'featured' => $featured,
                'status' => $status
            ];

            if ($this->hotelModel->updateHotel($id, $data)) {
                $_SESSION['success'] = 'Cập nhật khách sạn thành công!';
                $this->redirect(SITE_URL . '/admin/hotels');
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi cập nhật khách sạn!';
                $this->redirect(SITE_URL . '/admin/editHotel/' . $id);
            }
            return;
        }

        $data = [
            'title' => 'Chỉnh sửa Hotel - ' . APP_NAME,
            'hotel' => $hotel
        ];

        $this->view('admin/hotels/edit', $data);
    }

    /**
     * Xóa hotel
     */
    public function deleteHotel($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $hotel = $this->hotelModel->getHotelById($id);
            
            if (!$hotel) {
                $_SESSION['error'] = 'Khách sạn không tồn tại!';
                $this->redirect(SITE_URL . '/admin/hotels');
                return;
            }
            
            if ($this->hotelModel->deleteHotel($id)) {
                $_SESSION['success'] = 'Xóa khách sạn thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi xóa khách sạn!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/hotels');
    }

    /**
     * Xem chi tiết hotel
     */
    public function viewHotel($id) {
        $hotel = $this->hotelModel->getHotelById($id);
        
        if (!$hotel) {
            $_SESSION['error'] = 'Khách sạn không tồn tại!';
            $this->redirect(SITE_URL . '/admin/hotels');
            return;
        }

        $data = [
            'title' => 'Chi tiết Hotel - ' . APP_NAME,
            'hotel' => $hotel
        ];

        $this->view('admin/hotels/view', $data);
    }

    /**
     * Toggle featured hotel
     */
    /**
     * Danh sách hotels chờ duyệt
     */
    public function pendingHotels() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        
        $hotels = $this->hotelModel->getPendingHotels($page, $perPage);
        $totalHotels = $this->hotelModel->countPendingHotels();
        $totalPages = ceil($totalHotels / $perPage);
        
        $data = [
            'title' => 'Hotel chờ duyệt - ' . APP_NAME,
            'page_title' => 'Hotel chờ duyệt',
            'hotels' => $hotels,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_hotels' => $totalHotels
        ];
        
        $this->view('admin/hotels/pending', $data);
    }
    
    /**
     * Duyệt hotel
     */
    public function approveHotel($id) {
        if ($this->hotelModel->approveHotel($id)) {
            $_SESSION['success'] = 'Hotel đã được duyệt thành công!';
        } else {
            $_SESSION['error'] = 'Có lỗi khi duyệt hotel!';
        }
        
        $this->redirect(SITE_URL . '/admin/pendingHotels');
    }
    
    /**
     * Từ chối hotel
     */
    public function rejectHotel($id) {
        if ($this->hotelModel->rejectHotel($id)) {
            $_SESSION['success'] = 'Hotel đã bị từ chối!';
        } else {
            $_SESSION['error'] = 'Có lỗi khi từ chối hotel!';
        }
        
        $this->redirect(SITE_URL . '/admin/pendingHotels');
    }

    public function toggleFeaturedHotel($id) {
        if ($this->hotelModel->toggleFeatured($id)) {
            $_SESSION['success'] = 'Cập nhật trạng thái nổi bật thành công!';
        } else {
            $_SESSION['error'] = 'Có lỗi xảy ra!';
        }
        
        $this->redirect(SITE_URL . '/admin/hotels');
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
        $hotel = $this->hotelModel->getHotelById($hotelId);
        
        if (!$hotel) {
            $_SESSION['error'] = 'Khách sạn không tồn tại!';
            $this->redirect(SITE_URL . '/admin/hotels');
            return;
        }

        $rooms = $this->hotelModel->getRoomsByHotelId($hotelId, null);

        $data = [
            'title' => 'Quản lý Phòng - ' . $hotel->name . ' - ' . APP_NAME,
            'hotel' => $hotel,
            'rooms' => $rooms
        ];

        $this->view('admin/hotels/rooms', $data);
    }

    /**
     * Tạo phòng mới
     */
    public function createRoom($hotelId) {
        $hotel = $this->hotelModel->getHotelById($hotelId);
        
        if (!$hotel) {
            $_SESSION['error'] = 'Khách sạn không tồn tại!';
            $this->redirect(SITE_URL . '/admin/hotels');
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
                $this->redirect(SITE_URL . '/admin/createRoom/' . $hotelId);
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
                $this->redirect(SITE_URL . '/admin/hotelRooms/' . $hotelId);
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi tạo phòng!';
                $this->redirect(SITE_URL . '/admin/createRoom/' . $hotelId);
            }
            return;
        }

        $data = [
            'title' => 'Tạo Phòng mới - ' . $hotel->name . ' - ' . APP_NAME,
            'hotel' => $hotel
        ];

        $this->view('admin/hotels/create_room', $data);
    }

    /**
     * Chỉnh sửa phòng
     */
    public function editRoom($hotelId, $roomId) {
        $hotel = $this->hotelModel->getHotelById($hotelId);
        $room = $this->hotelModel->getRoomById($roomId);
        
        if (!$hotel || !$room || $room->hotel_id != $hotelId) {
            $_SESSION['error'] = 'Phòng không tồn tại!';
            $this->redirect(SITE_URL . '/admin/hotelRooms/' . $hotelId);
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
                $this->redirect(SITE_URL . '/admin/editRoom/' . $hotelId . '/' . $roomId);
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
                $this->redirect(SITE_URL . '/admin/hotelRooms/' . $hotelId);
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi cập nhật phòng!';
                $this->redirect(SITE_URL . '/admin/editRoom/' . $hotelId . '/' . $roomId);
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

        $this->view('admin/hotels/edit_room', $data);
    }

    /**
     * Xóa phòng
     */
    public function deleteRoom($hotelId, $roomId) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->hotelModel->deleteRoom($roomId)) {
                $_SESSION['success'] = 'Xóa phòng thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi xóa phòng!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/hotelRooms/' . $hotelId);
    }

    /**
     * Quản lý yêu cầu nâng cấp role
     */
    public function roleUpgrades() {
        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $requests = $this->roleUpgradeModel->getAllRequests($status);
        $pendingCount = $this->roleUpgradeModel->countPendingRequests();

        $data = [
            'title' => 'Quản lý yêu cầu nâng cấp role - ' . APP_NAME,
            'requests' => $requests,
            'pendingCount' => $pendingCount,
            'statusFilter' => $status
        ];

        $this->view('admin/roleUpgrades', $data);
    }

    /**
     * Duyệt yêu cầu nâng cấp role
     */
    public function approveRoleUpgrade($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $adminNote = trim($_POST['admin_note'] ?? '');
            
            if ($this->roleUpgradeModel->approveRequest($id, $_SESSION['user_id'], $adminNote)) {
                $_SESSION['success'] = 'Duyệt yêu cầu nâng cấp role thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/roleUpgrades');
    }

    /**
     * Từ chối yêu cầu nâng cấp role
     */
    public function rejectRoleUpgrade($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $adminNote = trim($_POST['admin_note'] ?? '');
            
            if ($this->roleUpgradeModel->rejectRequest($id, $_SESSION['user_id'], $adminNote)) {
                $_SESSION['success'] = 'Từ chối yêu cầu nâng cấp role thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/roleUpgrades');
    }

    /**
     * =============================================
     * QUẢN LÝ MÃ GIẢM GIÁ
     * =============================================
     */

    /**
     * Danh sách mã giảm giá
     */
    public function promoCodes() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        $filters = [
            'status' => $_GET['status'] ?? '',
            'search' => $_GET['search'] ?? ''
        ];
        
        $promoCodes = $this->promoCodeModel->getAll($page, $perPage, $filters);
        $total = $this->promoCodeModel->count($filters);
        $totalPages = ceil($total / $perPage);
        
        $data = [
            'title' => 'Quản lý mã giảm giá - ' . APP_NAME,
            'promoCodes' => $promoCodes,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total' => $total,
            'filters' => $filters
        ];

        $this->view('admin/promo_codes/index', $data);
    }

    /**
     * Tạo mã giảm giá mới
     */
    public function createPromoCode() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'code' => trim($_POST['code']),
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description'] ?? ''),
                'discount_type' => $_POST['discount_type'],
                'discount_value' => (float)$_POST['discount_value'],
                'min_order_amount' => (float)($_POST['min_order_amount'] ?? 0),
                'max_discount_amount' => !empty($_POST['max_discount_amount']) ? (float)$_POST['max_discount_amount'] : null,
                'applicable_type' => $_POST['applicable_type'] ?? 'both',
                'usage_limit' => !empty($_POST['usage_limit']) ? (int)$_POST['usage_limit'] : null,
                'user_limit' => !empty($_POST['user_limit']) ? (int)$_POST['user_limit'] : null,
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
                'status' => $_POST['status'] ?? 'active'
            ];

            // Validate
            if (empty($data['code']) || empty($data['name'])) {
                $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin!';
                $this->redirect(SITE_URL . '/admin/promoCodes');
                return;
            }

            // Kiểm tra code đã tồn tại chưa
            $existing = $this->promoCodeModel->getByCode($data['code']);
            if ($existing) {
                $_SESSION['error'] = 'Mã giảm giá đã tồn tại!';
                $this->redirect(SITE_URL . '/admin/promoCodes');
                return;
            }

            if ($this->promoCodeModel->create($data)) {
                $_SESSION['success'] = 'Tạo mã giảm giá thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi tạo mã giảm giá!';
            }
            
            $this->redirect(SITE_URL . '/admin/promoCodes');
            return;
        }

        $data = [
            'title' => 'Tạo mã giảm giá - ' . APP_NAME
        ];

        $this->view('admin/promo_codes/create', $data);
    }

    /**
     * Chỉnh sửa mã giảm giá
     */
    public function editPromoCode($id) {
        $promoCode = $this->promoCodeModel->getById($id);
        
        if (!$promoCode) {
            $_SESSION['error'] = 'Mã giảm giá không tồn tại!';
            $this->redirect(SITE_URL . '/admin/promoCodes');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'code' => trim($_POST['code']),
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description'] ?? ''),
                'discount_type' => $_POST['discount_type'],
                'discount_value' => (float)$_POST['discount_value'],
                'min_order_amount' => (float)($_POST['min_order_amount'] ?? 0),
                'max_discount_amount' => !empty($_POST['max_discount_amount']) ? (float)$_POST['max_discount_amount'] : null,
                'applicable_type' => $_POST['applicable_type'] ?? 'both',
                'usage_limit' => !empty($_POST['usage_limit']) ? (int)$_POST['usage_limit'] : null,
                'user_limit' => !empty($_POST['user_limit']) ? (int)$_POST['user_limit'] : null,
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
                'status' => $_POST['status'] ?? 'active'
            ];

            // Kiểm tra code đã tồn tại chưa (trừ chính nó)
            $existing = $this->promoCodeModel->getByCode($data['code']);
            if ($existing && $existing->id != $id) {
                $_SESSION['error'] = 'Mã giảm giá đã tồn tại!';
                $this->redirect(SITE_URL . '/admin/editPromoCode/' . $id);
                return;
            }

            if ($this->promoCodeModel->update($id, $data)) {
                $_SESSION['success'] = 'Cập nhật mã giảm giá thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi cập nhật mã giảm giá!';
            }
            
            $this->redirect(SITE_URL . '/admin/promoCodes');
            return;
        }

        $data = [
            'title' => 'Chỉnh sửa mã giảm giá - ' . APP_NAME,
            'promoCode' => $promoCode
        ];

        $this->view('admin/promo_codes/edit', $data);
    }

    /**
     * Toggle trạng thái mã giảm giá (active/inactive)
     */
    public function togglePromoCodeStatus($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $promoCode = $this->promoCodeModel->getById($id);
            
            if (!$promoCode) {
                $_SESSION['error'] = 'Mã giảm giá không tồn tại!';
                $this->redirect(SITE_URL . '/admin/promoCodes');
                return;
            }
            
            $newStatus = $promoCode->status === 'active' ? 'inactive' : 'active';
            
            if ($this->promoCodeModel->updateStatus($id, $newStatus)) {
                $_SESSION['success'] = $newStatus === 'active' ? 'Kích hoạt mã giảm giá thành công!' : 'Vô hiệu hóa mã giảm giá thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi cập nhật trạng thái!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/promoCodes');
    }

    /**
     * Xóa mã giảm giá
     */
    public function deletePromoCode($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->promoCodeModel->delete($id)) {
                $_SESSION['success'] = 'Xóa mã giảm giá thành công!';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra khi xóa mã giảm giá!';
            }
        }
        
        $this->redirect(SITE_URL . '/admin/promoCodes');
    }
}

