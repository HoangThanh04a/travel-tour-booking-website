<?php
/**
 * User Controller
 * Xử lý đăng nhập, đăng ký, profile
 */

class UserController extends Controller {
    
    private $userModel;
    private $bookingModel;
    private $roleUpgradeModel;

    public function __construct() {
        $this->userModel = $this->model('UserModel');
        $this->bookingModel = $this->model('BookingModel');
        $this->roleUpgradeModel = $this->model('RoleUpgradeModel');
    }

    /**
     * Trang chủ User - Redirect theo role
     */
    public function index() {
        // Nếu đã đăng nhập, redirect theo role
        if (isset($_SESSION['user_id'])) {
            $role = $_SESSION['user_role'] ?? 'user';
            
            if ($role === 'admin') {
                $this->redirect(SITE_URL . '/admin');
            } elseif ($role === 'guide') {
                $this->redirect(SITE_URL . '/guide');
            } else {
                $this->redirect(SITE_URL . '/user/profile');
            }
        } else {
            // Nếu chưa đăng nhập, redirect đến login
            $this->redirect(SITE_URL . '/user/login');
        }
    }

    /**
     * Trang đăng nhập
     */
    public function login() {
        // Redirect nếu đã đăng nhập
        if (isset($_SESSION['user_id'])) {
            $this->redirect(SITE_URL);
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            // Validation
            if (empty($email) || empty($password)) {
                $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin!';
            } else {
                $user = $this->userModel->login($email, $password);
                
                if ($user) {
                    // Đăng nhập thành công
                    $_SESSION['user_id'] = $user->id;
                    $_SESSION['user_name'] = $user->name;
                    $_SESSION['user_email'] = $user->email;
                    $_SESSION['user_role'] = $user->role;
                    
                    $_SESSION['success'] = 'Đăng nhập thành công!';
                    
                    // Redirect theo role
                    if ($user->role === 'admin') {
                        $this->redirect(SITE_URL . '/admin');
                    } elseif ($user->role === 'guide') {
                        $this->redirect(SITE_URL . '/guide');
                    } elseif ($user->role === 'hotel_owner') {
                        $this->redirect(SITE_URL . '/hotelOwner');
                    } else {
                        $this->redirect(SITE_URL);
                    }
                } else {
                    $_SESSION['error'] = 'Email hoặc mật khẩu không đúng!';
                }
            }
        }

        $data = [
            'title' => 'Đăng nhập - ' . APP_NAME
        ];

        $this->view('user/login', $data);
    }

    /**
     * Trang đăng ký
     */
    public function register() {
        // Redirect nếu đã đăng nhập
        if (isset($_SESSION['user_id'])) {
            $this->redirect(SITE_URL);
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            // Validation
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

            if (empty($errors)) {
                $userData = [
                    'name' => $name,
                    'email' => $email,
                    'password' => $password
                ];

                if ($this->userModel->register($userData)) {
                    $_SESSION['success'] = 'Đăng ký thành công! Vui lòng đăng nhập.';
                    $this->redirect(SITE_URL . '/user/login');
                } else {
                    $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
                }
            } else {
                $_SESSION['error'] = implode('<br>', $errors);
            }
        }

        $data = [
            'title' => 'Đăng ký - ' . APP_NAME
        ];

        $this->view('user/register', $data);
    }

    /**
     * Đăng xuất
     */
    public function logout() {
        session_destroy();
        $this->redirect(SITE_URL);
    }

    /**
     * Profile người dùng
     */
    public function profile() {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để xem profile!';
            $this->redirect(SITE_URL . '/user/login');
        }

        $user = $this->userModel->getUserById($_SESSION['user_id']);
        
        // Kiểm tra user có tồn tại không
        if (!$user) {
            session_destroy();
            $_SESSION['error'] = 'Tài khoản không tồn tại!';
            $this->redirect(SITE_URL . '/user/login');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $phone = trim($_POST['phone']);
            $address = trim($_POST['address']);

            $updateData = [
                'name' => $name,
                'phone' => $phone,
                'address' => $address
            ];

            if ($this->userModel->updateProfile($_SESSION['user_id'], $updateData)) {
                $_SESSION['user_name'] = $name;
                $_SESSION['success'] = 'Cập nhật profile thành công!';
                $this->redirect(SITE_URL . '/user/profile');
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
            }
        }

        // Kiểm tra yêu cầu nâng cấp role đang pending
        $pendingRequest = $this->roleUpgradeModel->getPendingRequestByUserId($_SESSION['user_id']);

        $data = [
            'title' => 'Profile - ' . APP_NAME,
            'user' => $user,
            'pendingRequest' => $pendingRequest
        ];

        $this->view('user/profile', $data);
    }

    /**
     * Gửi yêu cầu nâng cấp role
     */
    public function requestRoleUpgrade() {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập!';
            $this->redirect(SITE_URL . '/user/login');
        }

        $user = $this->userModel->getUserById($_SESSION['user_id']);
        
        if (!$user) {
            session_destroy();
            $_SESSION['error'] = 'Tài khoản không tồn tại!';
            $this->redirect(SITE_URL . '/user/login');
        }

        // Chỉ user mới được xin nâng cấp
        if ($user->role !== 'user') {
            $_SESSION['error'] = 'Bạn không thể xin nâng cấp role!';
            $this->redirect(SITE_URL . '/user/profile');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $requestedRole = $_POST['requested_role'] ?? '';
            $reason = trim($_POST['reason'] ?? '');

            // Validate
            if (!in_array($requestedRole, ['guide', 'hotel_owner'])) {
                $_SESSION['error'] = 'Role không hợp lệ!';
                $this->redirect(SITE_URL . '/user/profile');
            }

            // Kiểm tra đã có yêu cầu pending chưa
            $existing = $this->roleUpgradeModel->getPendingRequestByUserId($_SESSION['user_id']);
            if ($existing) {
                $_SESSION['error'] = 'Bạn đã có yêu cầu đang chờ duyệt!';
                $this->redirect(SITE_URL . '/user/profile');
            }

            // Tạo yêu cầu
            if ($this->roleUpgradeModel->createRequest($_SESSION['user_id'], $requestedRole, $reason)) {
                $_SESSION['success'] = 'Gửi yêu cầu nâng cấp role thành công! Vui lòng chờ admin duyệt.';
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
            }
        }

        $this->redirect(SITE_URL . '/user/profile');
    }

    /**
     * Đổi mật khẩu
     */
    public function changePassword() {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập!';
            $this->redirect(SITE_URL . '/user/login');
        }

        $user = $this->userModel->getUserById($_SESSION['user_id']);
        
        // Kiểm tra user có tồn tại không
        if (!$user) {
            session_destroy();
            $_SESSION['error'] = 'Tài khoản không tồn tại!';
            $this->redirect(SITE_URL . '/user/login');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            if (!password_verify($current_password, $user->password)) {
                $_SESSION['error'] = 'Mật khẩu hiện tại không đúng!';
            } elseif (strlen($new_password) < 6) {
                $_SESSION['error'] = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
            } elseif ($new_password !== $confirm_password) {
                $_SESSION['error'] = 'Mật khẩu xác nhận không khớp!';
            } else {
                if ($this->userModel->changePassword($_SESSION['user_id'], $new_password)) {
                    $_SESSION['success'] = 'Đổi mật khẩu thành công!';
                    $this->redirect(SITE_URL . '/user/profile');
                } else {
                    $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại!';
                }
            }
        }

        $data = [
            'title' => 'Đổi mật khẩu - ' . APP_NAME
        ];

        $this->view('user/changePassword', $data);
    }

    /**
     * Xem lịch đặt tour và hotel của user
     */
    public function bookings() {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để xem lịch đặt!';
            $this->redirect(SITE_URL . '/user/login');
        }

        $hotelModel = $this->model('HotelModel');
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $type = isset($_GET['type']) ? $_GET['type'] : 'tour'; // tour hoặc hotel
        $perPage = 10;

        if ($type === 'hotel') {
            $bookings = $hotelModel->getUserHotelBookings($_SESSION['user_id'], $page, $perPage, $status);
            $totalBookings = $hotelModel->countUserHotelBookings($_SESSION['user_id'], $status);
        } else {
            $bookings = $this->bookingModel->getUserBookings($_SESSION['user_id'], $page, $perPage, $status);
            $totalBookings = $this->bookingModel->countUserBookings($_SESSION['user_id'], $status);
        }
        
        $totalPages = ceil($totalBookings / $perPage);

        $data = [
            'title' => 'Lịch đặt - ' . APP_NAME,
            'bookings' => $bookings,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_bookings' => $totalBookings,
            'status_filter' => $status,
            'booking_type' => $type
        ];

        $this->view('user/bookings', $data);
    }
    
    /**
     * Xem danh sách hóa đơn Blockchain
     */
    public function invoices() {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để xem hóa đơn!';
            $this->redirect(SITE_URL . '/user/login');
        }

        require_once APP_PATH . 'helpers/BlockchainInvoice.php';
        $blockchain = new BlockchainInvoice();
        
        // Lấy danh sách hóa đơn từ database
        $db = new Database();
        $db->query('SELECT bt.*, 
                           tb.tour_id, tb.total_price, tb.booking_status,
                           t.name as tour_name
                    FROM blockchain_transactions bt
                    LEFT JOIN tour_bookings tb ON bt.booking_id = tb.id AND bt.booking_type = "tour"
                    LEFT JOIN tours t ON tb.tour_id = t.id
                    LEFT JOIN hotel_bookings hb ON bt.booking_id = hb.id AND bt.booking_type = "hotel"
                    LEFT JOIN hotels h ON hb.hotel_id = h.id
                    WHERE bt.user_id = :user_id
                    HAVING tour_name IS NOT NULL
                    ORDER BY bt.created_at DESC');
        $db->bind(':user_id', $_SESSION['user_id']);
        $invoices = $db->resultSet();

        $data = [
            'title' => 'Hóa đơn Blockchain - ' . APP_NAME,
            'invoices' => $invoices
        ];

        $this->view('user/invoices', $data);
    }
    
    /**
     * API: Lấy nonce cho đăng nhập MetaMask
     */
    public function metamaskNonce() {
        // Đảm bảo không có output trước
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            $address = $input['address'] ?? '';
            
            if (empty($address)) {
                echo json_encode(['success' => false, 'message' => 'Địa chỉ ví không được để trống']);
                exit;
            }
            
            require_once APP_PATH . 'helpers/MetaMaskHelper.php';
            
            // Validate address
            if (!MetaMaskHelper::isValidAddress($address)) {
                echo json_encode(['success' => false, 'message' => 'Địa chỉ ví không hợp lệ']);
                exit;
            }
            
            // Tạo và lưu nonce
            $nonce = MetaMaskHelper::storeNonce($address);
            $message = MetaMaskHelper::createSignMessage($address, $nonce);
            
            echo json_encode([
                'success' => true,
                'nonce' => $nonce,
                'message' => $message
            ]);
            exit;
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Lỗi server: ' . $e->getMessage()
            ]);
            exit;
        }
    }
    
    /**
     * API: Đăng nhập bằng MetaMask
     */
    public function metamaskLogin() {
        // Đảm bảo không có output trước
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                echo json_encode(['success' => false, 'message' => 'Dữ liệu JSON không hợp lệ: ' . json_last_error_msg()]);
                exit;
            }
            
            $address = strtolower($input['address'] ?? '');
            $message = $input['message'] ?? '';
            $signature = $input['signature'] ?? '';
            
            if (empty($address) || empty($message) || empty($signature)) {
                echo json_encode(['success' => false, 'message' => 'Thiếu thông tin cần thiết']);
                exit;
            }
            
            require_once APP_PATH . 'helpers/MetaMaskHelper.php';
            
            // Validate address
            if (!MetaMaskHelper::isValidAddress($address)) {
                echo json_encode(['success' => false, 'message' => 'Địa chỉ ví không hợp lệ']);
                exit;
            }
            
            // Extract nonce từ message
            preg_match('/Nonce: ([a-f0-9]+)/', $message, $matches);
            $nonce = $matches[1] ?? '';
            
            if (empty($nonce)) {
                echo json_encode(['success' => false, 'message' => 'Nonce không hợp lệ']);
                exit;
            }
            
            // Verify nonce
            if (!MetaMaskHelper::verifyNonce($address, $nonce)) {
                echo json_encode(['success' => false, 'message' => 'Nonce không hợp lệ hoặc đã hết hạn']);
                exit;
            }
            
            // Verify signature (trong thực tế cần verify chính xác)
            if (!MetaMaskHelper::verifySignature($address, $message, $signature)) {
                echo json_encode(['success' => false, 'message' => 'Chữ ký không hợp lệ']);
                exit;
            }
            
            // Tìm hoặc tạo user
            $user = $this->userModel->findUserByWalletAddress($address);
            
            if (!$user) {
                // Tạo user mới
                $user = $this->userModel->createOrUpdateMetaMaskUser($address);
            }
            
            if (!$user) {
                echo json_encode(['success' => false, 'message' => 'Không thể tạo tài khoản']);
                exit;
            }
            
            // Đăng nhập thành công
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->name;
            $_SESSION['user_email'] = $user->email;
            $_SESSION['user_role'] = $user->role;
            
            // Redirect theo role
            $redirect = SITE_URL;
            if ($user->role === 'admin') {
                $redirect = SITE_URL . '/admin';
            } elseif ($user->role === 'guide') {
                $redirect = SITE_URL . '/guide';
            } elseif ($user->role === 'hotel_owner') {
                $redirect = SITE_URL . '/hotelOwner';
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Đăng nhập thành công',
                'redirect' => $redirect
            ]);
            exit;
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Lỗi server: ' . $e->getMessage()
            ]);
            exit;
        }
    }

    /**
     * Verify hóa đơn Blockchain
     */
    public function verifyInvoice($hash = null) {
        if (empty($hash)) {
            $hash = $_GET['hash'] ?? '';
        }
        
        if (empty($hash)) {
            $_SESSION['error'] = 'Vui lòng nhập Transaction Hash!';
            $this->redirect(SITE_URL . '/user/invoices');
            return;
        }

        require_once APP_PATH . 'helpers/BlockchainInvoice.php';
        $blockchain = new BlockchainInvoice();
        
        $result = $blockchain->verifyTransaction($hash);
        
        $data = [
            'title' => 'Verify hóa đơn - ' . APP_NAME,
            'hash' => $hash,
            'result' => $result
        ];

        $this->view('user/verify_invoice', $data);
    }

    /**
     * Đăng nhập bằng Google - Redirect đến Google OAuth
     */
    public function googleLogin() {
        // Redirect nếu đã đăng nhập
        if (isset($_SESSION['user_id'])) {
            $this->redirect(SITE_URL);
            return;
        }

        require_once APP_PATH . 'helpers/GoogleAuth.php';
        $googleAuth = new GoogleAuth();

        if (!$googleAuth->isConfigured()) {
            $_SESSION['error'] = 'Chức năng đăng nhập Google chưa được cấu hình. Vui lòng liên hệ quản trị viên.';
            $this->redirect(SITE_URL . '/user/login');
            return;
        }

        $authUrl = $googleAuth->getAuthUrl();
        header('Location: ' . $authUrl);
        exit;
    }

    /**
     * Xử lý routing cho /user/google/callback
     * Method này được gọi khi URL là /user/google/callback
     * URL được parse thành: controller=User, method=google, param=callback
     */
    public function google($action = 'callback') {
        if ($action === 'callback') {
            $this->googleCallback();
        } else {
            $_SESSION['error'] = 'Trang không tồn tại!';
            $this->redirect(SITE_URL . '/user/login');
        }
    }

    /**
     * Callback từ Google OAuth
     */
    public function googleCallback() {
        // Redirect nếu đã đăng nhập
        if (isset($_SESSION['user_id'])) {
            $this->redirect(SITE_URL);
            return;
        }

        require_once APP_PATH . 'helpers/GoogleAuth.php';
        $googleAuth = new GoogleAuth();

        if (!$googleAuth->isConfigured()) {
            $_SESSION['error'] = 'Chức năng đăng nhập Google chưa được cấu hình.';
            $this->redirect(SITE_URL . '/user/login');
            return;
        }

        // Kiểm tra có authorization code không
        if (!isset($_GET['code'])) {
            // Kiểm tra có lỗi không
            if (isset($_GET['error'])) {
                $error = $_GET['error'];
                $errorDescription = isset($_GET['error_description']) ? $_GET['error_description'] : '';
                error_log('Google OAuth Error: ' . $error . ' - ' . $errorDescription);
                $_SESSION['error'] = 'Đăng nhập Google thất bại: ' . $errorDescription;
            } else {
                $_SESSION['error'] = 'Đăng nhập Google thất bại. Vui lòng thử lại!';
            }
            $this->redirect(SITE_URL . '/user/login');
            return;
        }

        // Lấy access token
        $accessToken = $googleAuth->getAccessToken($_GET['code']);
        
        if (!$accessToken) {
            $_SESSION['error'] = 'Không thể lấy token từ Google. Vui lòng kiểm tra lại cấu hình hoặc thử lại sau!';
            $this->redirect(SITE_URL . '/user/login');
            return;
        }

        // Lấy thông tin user từ Google
        $userInfo = $googleAuth->getUserInfo($accessToken);
        
        if (!$userInfo) {
            $_SESSION['error'] = 'Không thể lấy thông tin từ Google. Vui lòng thử lại sau!';
            $this->redirect(SITE_URL . '/user/login');
            return;
        }

        // Kiểm tra email đã được verify chưa
        if (!$userInfo['verified']) {
            $_SESSION['error'] = 'Email Google của bạn chưa được xác thực. Vui lòng xác thực email trước!';
            $this->redirect(SITE_URL . '/user/login');
            return;
        }

        // Tạo hoặc cập nhật user
        $userData = [
            'name' => $userInfo['name'],
            'email' => $userInfo['email'],
            'provider' => 'google',
            'provider_id' => $userInfo['google_id'],
            'avatar' => $userInfo['avatar']
        ];

        $user = $this->userModel->createOrUpdateOAuthUser($userData);

        if ($user) {
            // Đăng nhập thành công
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->name;
            $_SESSION['user_email'] = $user->email;
            $_SESSION['user_role'] = $user->role ?? 'user';
            
            // Redirect theo role
            if ($user->role === 'admin') {
                $this->redirect(SITE_URL . '/admin');
                return;
            } elseif ($user->role === 'guide') {
                $this->redirect(SITE_URL . '/guide');
                return;
            } elseif ($user->role === 'hotel_owner') {
                $this->redirect(SITE_URL . '/hotelOwner');
                return;
            }
            
            $_SESSION['success'] = 'Đăng nhập bằng Google thành công!';
            $this->redirect(SITE_URL);
        } else {
            // Log lỗi để debug
            error_log('Google OAuth Error: Failed to create or update user. Data: ' . print_r($userData, true));
            $_SESSION['error'] = 'Có lỗi xảy ra khi đăng nhập. Vui lòng kiểm tra logs hoặc liên hệ quản trị viên!';
            $this->redirect(SITE_URL . '/user/login');
        }
    }

    /**
     * Hủy đặt tour của user
     * Trường hợp 1: Chưa thanh toán - hủy trực tiếp
     * Trường hợp 2: Đã thanh toán - redirect đến form hủy tour
     */
    public function cancelBooking() {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập!';
            $this->redirect(SITE_URL . '/user/login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $bookingId = $_POST['id'] ?? 0;
            
            // Lấy thông tin booking
            $booking = $this->bookingModel->getTourBookingById($bookingId);
            
            // Kiểm tra booking có tồn tại và thuộc về user hiện tại không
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
            
            // Chỉ cho phép hủy khi status là 'pending' hoặc 'confirmed'
            $currentStatus = $booking->booking_status ?? 'pending';
            if ($currentStatus === 'cancelled') {
                $_SESSION['error'] = 'Booking này đã được hủy rồi!';
                $this->redirect(SITE_URL . '/user/bookings');
                return;
            }
            
            // Trường hợp 1: Chưa thanh toán - hủy trực tiếp
            if ($booking->payment_status === 'pending') {
                // Cập nhật booking status thành cancelled
                if ($this->bookingModel->updateBookingStatus($bookingId, 'cancelled')) {
                    $_SESSION['success'] = 'Đã hủy đặt tour thành công!';
                } else {
                    $_SESSION['error'] = 'Có lỗi xảy ra khi hủy booking, vui lòng thử lại!';
                }
                $this->redirect(SITE_URL . '/user/bookings');
                return;
            }
            
            // Trường hợp 2: Đã thanh toán - redirect đến form hủy tour
            if ($booking->payment_status === 'paid') {
                $this->redirect(SITE_URL . '/tour/cancel-tour/' . $bookingId);
                return;
            }
        }
        
        $this->redirect(SITE_URL . '/user/bookings');
    }
}
