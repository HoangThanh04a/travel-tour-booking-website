<?php
/**
 * Guide Controller
 * Xử lý quản lý tour cho hướng dẫn viên
 */

class GuideController extends Controller {
    
    private $tourModel;
    private $userModel;
    private $bookingModel;
    
    public function __construct() {
        // Kiểm tra đăng nhập và role
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập!';
            $this->redirect(SITE_URL . '/user/login');
        }
        
        if ($_SESSION['user_role'] !== 'guide') {
            $_SESSION['error'] = 'Bạn không có quyền truy cập!';
            $this->redirect(SITE_URL);
        }
        
        $this->tourModel = $this->model('TourModel');
        $this->userModel = $this->model('UserModel');
        $this->bookingModel = $this->model('BookingModel');
    }
    
    /**
     * Dashboard hướng dẫn viên
     */
    public function index() {
        $guideId = $_SESSION['user_id'];
        
        // Thống kê
        $stats = [
            'total_tours' => $this->tourModel->countGuideTours($guideId),
            'pending_tours' => $this->tourModel->countGuideTours($guideId, 'pending'),
            'approved_tours' => $this->tourModel->countGuideTours($guideId, 'approved'),
            'rejected_tours' => $this->tourModel->countGuideTours($guideId, 'rejected'),
            'pending_bookings' => $this->bookingModel->countGuideBookings($guideId, 'pending'),
            'approved_bookings' => $this->bookingModel->countGuideBookings($guideId, 'approved'),
        ];
        
        // Lấy danh sách tour
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $perPage = 10;
        
        $tours = $this->tourModel->getGuideTours($guideId, $page, $perPage, $status);
        $totalTours = $this->tourModel->countGuideTours($guideId, $status);
        $totalPages = ceil($totalTours / $perPage);
        
        $data = [
            'title' => 'Dashboard Hướng dẫn viên - ' . APP_NAME,
            'stats' => $stats,
            'tours' => $tours,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_tours' => $totalTours,
            'status_filter' => $status
        ];
        
        $this->view('guide/dashboard', $data);
    }
    
    /**
     * Tạo tour mới
     */
    public function createTour() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $guideId = $_SESSION['user_id'];
            
            // Validate date range for flexible tours
            $departureType = $_POST['departure_type'] ?? 'fixed';
            if ($departureType === 'flexible') {
                $flexibleStartDate = !empty($_POST['flexible_start_date']) ? $_POST['flexible_start_date'] : null;
                $flexibleEndDate = !empty($_POST['flexible_end_date']) ? $_POST['flexible_end_date'] : null;
                
                if ($flexibleStartDate && $flexibleEndDate) {
                    try {
                        $start = new DateTime($flexibleStartDate);
                        $end = new DateTime($flexibleEndDate);
                        if ($start > $end) {
                            $_SESSION['error'] = 'Ngày kết thúc phải sau ngày bắt đầu!';
                            $this->redirect(SITE_URL . '/guide/createTour');
                            return;
                        }
                    } catch (Exception $e) {
                        $_SESSION['error'] = 'Ngày không hợp lệ!';
                        $this->redirect(SITE_URL . '/guide/createTour');
                        return;
                    }
                } elseif (!$flexibleStartDate || !$flexibleEndDate) {
                    $_SESSION['error'] = 'Vui lòng chọn đầy đủ ngày bắt đầu và ngày kết thúc phục vụ!';
                    $this->redirect(SITE_URL . '/guide/createTour');
                    return;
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
                $itinerary = trim($_POST['itinerary']);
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
                $includes = trim($_POST['includes']);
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
                $excludes = trim($_POST['excludes']);
            }
            
            // Lấy dữ liệu từ POST
            $data = [
                'guide_id' => $guideId,
                'destination_id' => $_POST['destination_id'] ?? null,
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'content' => trim($_POST['content'] ?? ''),
                'duration' => trim($_POST['duration'] ?? ''),
                'price' => floatval($_POST['price'] ?? 0),
                'discount_price' => !empty($_POST['discount_price']) ? floatval($_POST['discount_price']) : null,
                'departure_location' => trim($_POST['departure_location'] ?? ''),
                'max_people' => intval($_POST['max_people'] ?? 20),
                'itinerary' => $itinerary,
                'includes' => $includes,
                'excludes' => $excludes,
                'departure_type' => $_POST['departure_type'] ?? 'fixed',
                'fixed_departure_dates' => $_POST['fixed_departure_dates'] ?? [],
                'flexible_start_date' => $_POST['flexible_start_date'] ?? null,
                'flexible_end_date' => $_POST['flexible_end_date'] ?? null,
                'flexible_excluded_dates' => $_POST['flexible_excluded_dates'] ?? [],
                'status' => 'pending', // Tour của guide luôn bắt đầu với status pending
                'approval_status' => 'pending'
            ];
            
            // Validation
            if (empty($data['name']) || empty($data['description']) || $data['price'] <= 0) {
                $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin bắt buộc!';
                $this->redirect(SITE_URL . '/guide/createTour');
                return;
            }
            
            // Xử lý upload image
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = PUBLIC_PATH . 'images/tours/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $data['image'] = 'images/tours/' . $fileName;
                }
            }
            
            // Xử lý gallery
            if (isset($_FILES['gallery']) && !empty($_FILES['gallery']['name'][0])) {
                $galleryFiles = [];
                $uploadDir = PUBLIC_PATH . 'images/tours/gallery/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                foreach ($_FILES['gallery']['name'] as $key => $name) {
                    if ($_FILES['gallery']['error'][$key] === UPLOAD_ERR_OK) {
                        $fileName = time() . '_' . $key . '_' . basename($name);
                        $targetFile = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($_FILES['gallery']['tmp_name'][$key], $targetFile)) {
                            $galleryFiles[] = 'images/tours/gallery/' . $fileName;
                        }
                    }
                }
                
                if (!empty($galleryFiles)) {
                    $data['gallery'] = json_encode($galleryFiles);
                }
            }
            
            // Tạo tour
            if ($this->tourModel->createTour($data)) {
                $_SESSION['success'] = 'Tour đã được tạo thành công! Đang chờ admin duyệt.';
                $this->redirect(SITE_URL . '/guide');
            } else {
                $_SESSION['error'] = 'Có lỗi khi tạo tour!';
                $this->redirect(SITE_URL . '/guide/createTour');
            }
        } else {
            // Lấy danh sách destinations
            $db = new Database();
            $db->query('SELECT id, name FROM destinations WHERE status = "active" ORDER BY name');
            $destinations = $db->resultSet();
            
            $data = [
                'title' => 'Tạo tour mới - ' . APP_NAME,
                'destinations' => $destinations
            ];
            
            $this->view('guide/create_tour', $data);
        }
    }
    
    /**
     * Xem chi tiết tour
     */
    public function viewTour($id) {
        $guideId = $_SESSION['user_id'];
        $tour = $this->tourModel->getTourById($id);
        
        if (!$tour || $tour->guide_id != $guideId) {
            $_SESSION['error'] = 'Tour không tồn tại hoặc bạn không có quyền xem!';
            $this->redirect(SITE_URL . '/guide');
            return;
        }
        
        $data = [
            'title' => $tour->name . ' - ' . APP_NAME,
            'tour' => $tour
        ];
        
        $this->view('guide/view_tour', $data);
    }
    
    /**
     * Chỉnh sửa tour
     */
    public function editTour($id) {
        $guideId = $_SESSION['user_id'];
        $tour = $this->tourModel->getTourById($id);
        
        if (!$tour || $tour->guide_id != $guideId) {
            $_SESSION['error'] = 'Tour không tồn tại hoặc bạn không có quyền chỉnh sửa!';
            $this->redirect(SITE_URL . '/guide');
            return;
        }
        
        // Cho phép edit tour đã approved, nhưng sẽ reset về pending sau khi edit
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Validate date range for flexible tours
            $departureType = $_POST['departure_type'] ?? 'fixed';
            if ($departureType === 'flexible') {
                $flexibleStartDate = !empty($_POST['flexible_start_date']) ? $_POST['flexible_start_date'] : null;
                $flexibleEndDate = !empty($_POST['flexible_end_date']) ? $_POST['flexible_end_date'] : null;
                
                if ($flexibleStartDate && $flexibleEndDate) {
                    try {
                        $start = new DateTime($flexibleStartDate);
                        $end = new DateTime($flexibleEndDate);
                        if ($start > $end) {
                            $_SESSION['error'] = 'Ngày kết thúc phải sau ngày bắt đầu!';
                            $this->redirect(SITE_URL . '/guide/editTour/' . $id);
                            return;
                        }
                    } catch (Exception $e) {
                        $_SESSION['error'] = 'Ngày không hợp lệ!';
                        $this->redirect(SITE_URL . '/guide/editTour/' . $id);
                        return;
                    }
                } elseif (!$flexibleStartDate || !$flexibleEndDate) {
                    $_SESSION['error'] = 'Vui lòng chọn đầy đủ ngày bắt đầu và ngày kết thúc phục vụ!';
                    $this->redirect(SITE_URL . '/guide/editTour/' . $id);
                    return;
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
                $itinerary = trim($_POST['itinerary']);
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
                $includes = trim($_POST['includes']);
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
                $excludes = trim($_POST['excludes']);
            }
            
            // Lấy dữ liệu từ POST (tương tự createTour)
            $data = [
                'id' => $id,
                'destination_id' => $_POST['destination_id'] ?? null,
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'content' => trim($_POST['content'] ?? ''),
                'duration' => trim($_POST['duration'] ?? ''),
                'price' => floatval($_POST['price'] ?? 0),
                'discount_price' => !empty($_POST['discount_price']) ? floatval($_POST['discount_price']) : null,
                'departure_location' => trim($_POST['departure_location'] ?? ''),
                'max_people' => intval($_POST['max_people'] ?? 20),
                'itinerary' => $itinerary,
                'includes' => $includes,
                'excludes' => $excludes,
                'departure_type' => $_POST['departure_type'] ?? 'fixed',
                'fixed_departure_dates' => $_POST['fixed_departure_dates'] ?? [],
                'flexible_start_date' => $_POST['flexible_start_date'] ?? null,
                'flexible_end_date' => $_POST['flexible_end_date'] ?? null,
                'flexible_excluded_dates' => $_POST['flexible_excluded_dates'] ?? [],
                'approval_status' => 'pending', // Reset về pending khi edit (kể cả tour đã approved)
                'status' => 'pending' // Reset status về pending để chờ duyệt lại
            ];
            
            // Xử lý upload image (tương tự createTour)
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = PUBLIC_PATH . 'images/tours/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $data['image'] = 'images/tours/' . $fileName;
                }
            }
            
            // Validation
            if (empty($data['name']) || empty($data['description']) || $data['price'] <= 0) {
                $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin bắt buộc!';
                $this->redirect(SITE_URL . '/guide/editTour/' . $id);
                return;
            }
            
            // Cập nhật tour
            if ($this->tourModel->updateTour($id, $data)) {
                // Kiểm tra xem tour trước đó có phải là approved không
                $wasApproved = $tour->approval_status === 'approved';
                if ($wasApproved) {
                    $_SESSION['success'] = 'Tour đã được cập nhật! Tour đã được duyệt trước đó sẽ cần được admin duyệt lại sau khi chỉnh sửa.';
                } else {
                    $_SESSION['success'] = 'Tour đã được cập nhật! Đang chờ admin duyệt.';
                }
                $this->redirect(SITE_URL . '/guide');
            } else {
                $_SESSION['error'] = 'Có lỗi khi cập nhật tour!';
                $this->redirect(SITE_URL . '/guide/editTour/' . $id);
            }
        } else {
            // Lấy danh sách destinations
            $db = new Database();
            $db->query('SELECT id, name FROM destinations WHERE status = "active" ORDER BY name');
            $destinations = $db->resultSet();
            
            $data = [
                'title' => 'Chỉnh sửa tour - ' . APP_NAME,
                'tour' => $tour,
                'destinations' => $destinations
            ];
            
            $this->view('guide/edit_tour', $data);
        }
    }
    
    /**
     * Xóa tour
     */
    public function deleteTour($id) {
        $guideId = $_SESSION['user_id'];
        $tour = $this->tourModel->getTourById($id);
        
        if (!$tour || $tour->guide_id != $guideId) {
            $_SESSION['error'] = 'Tour không tồn tại hoặc bạn không có quyền xóa!';
            $this->redirect(SITE_URL . '/guide');
            return;
        }
        
        // Chỉ cho phép xóa tour pending hoặc rejected (không cho xóa tour đã approved)
        if ($tour->approval_status === 'approved') {
            $_SESSION['error'] = 'Tour đã được duyệt, không thể xóa! Vui lòng liên hệ admin nếu cần xóa tour.';
            $this->redirect(SITE_URL . '/guide');
            return;
        }
        
        if ($this->tourModel->deleteTour($id)) {
            $_SESSION['success'] = 'Tour đã được xóa!';
        } else {
            $_SESSION['error'] = 'Có lỗi khi xóa tour!';
        }
        
        $this->redirect(SITE_URL . '/guide');
    }
    
    /**
     * Lấy danh sách ảnh từ thư viện
     */
    public function getImageLibrary() {
        header('Content-Type: application/json');
        
        $type = $_GET['type'] ?? 'tours';
        $allowedTypes = ['destinations', 'tours', 'hotels'];
        
        if (!in_array($type, $allowedTypes)) {
            echo json_encode(['success' => false, 'message' => 'Type không hợp lệ']);
            exit;
        }
        
        $imageDir = PUBLIC_PATH . 'images/' . $type . '/';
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
     * Danh sách booking chờ duyệt
     */
    public function bookings() {
        $guideId = $_SESSION['user_id'];
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $perPage = 20;
        
        $bookings = $this->bookingModel->getGuideBookings($guideId, $page, $perPage, $status);
        $totalBookings = $this->bookingModel->countGuideBookings($guideId, $status);
        $totalPages = ceil($totalBookings / $perPage);
        
        $data = [
            'title' => 'Quản lý đặt tour - ' . APP_NAME,
            'bookings' => $bookings,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_bookings' => $totalBookings,
            'status_filter' => $status
        ];
        
        $this->view('guide/bookings', $data);
    }
    
    /**
     * Duyệt booking (guide)
     */
    public function approveBooking($id) {
        $guideId = $_SESSION['user_id'];
        
        // Kiểm tra booking có thuộc tour của guide không
        $booking = $this->bookingModel->getTourBookingById($id);
        if (!$booking) {
            $_SESSION['error'] = 'Booking không tồn tại!';
            $this->redirect(SITE_URL . '/guide/bookings');
            return;
        }
        
        // Lấy tour để kiểm tra guide_id
        $tour = $this->tourModel->getTourById($booking->tour_id);
        if (!$tour || $tour->guide_id != $guideId) {
            $_SESSION['error'] = 'Bạn không có quyền duyệt booking này!';
            $this->redirect(SITE_URL . '/guide/bookings');
            return;
        }
        
        // Duyệt booking (chỉ cập nhật guide_approval_status, booking_status vẫn pending để admin duyệt)
        if ($this->bookingModel->updateGuideApprovalStatus($id, 'approved')) {
            $_SESSION['success'] = 'Đã duyệt booking! Booking sẽ được gửi đến admin để duyệt lần cuối.';
        } else {
            $_SESSION['error'] = 'Có lỗi khi duyệt booking!';
        }
        
        $this->redirect(SITE_URL . '/guide/bookings');
    }
    
    /**
     * Từ chối booking (guide)
     */
    public function rejectBooking($id) {
        $guideId = $_SESSION['user_id'];
        
        // Kiểm tra booking có thuộc tour của guide không
        $booking = $this->bookingModel->getTourBookingById($id);
        if (!$booking) {
            $_SESSION['error'] = 'Booking không tồn tại!';
            $this->redirect(SITE_URL . '/guide/bookings');
            return;
        }
        
        // Lấy tour để kiểm tra guide_id
        $tour = $this->tourModel->getTourById($booking->tour_id);
        if (!$tour || $tour->guide_id != $guideId) {
            $_SESSION['error'] = 'Bạn không có quyền từ chối booking này!';
            $this->redirect(SITE_URL . '/guide/bookings');
            return;
        }
        
        // Từ chối booking (cập nhật cả guide_approval_status và booking_status)
        $oldStatus = $booking->booking_status ?? 'pending';
        $reason = 'Hướng dẫn viên đã từ chối đặt tour.';
        
        if ($this->bookingModel->updateGuideApprovalStatus($id, 'rejected') && 
            $this->bookingModel->updateBookingStatus($id, 'cancelled')) {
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
            
            $_SESSION['success'] = 'Đã từ chối booking! Email thông báo đã được gửi cho khách hàng.';
        } else {
            $_SESSION['error'] = 'Có lỗi khi từ chối booking!';
        }
        
        $this->redirect(SITE_URL . '/guide/bookings');
    }
    
    /**
     * Xem chi tiết booking
     */
    public function viewBooking($id) {
        $guideId = $_SESSION['user_id'];
        
        $booking = $this->bookingModel->getTourBookingById($id);
        
        if (!$booking) {
            $_SESSION['error'] = 'Booking không tồn tại!';
            $this->redirect(SITE_URL . '/guide/bookings');
            return;
        }
        
        // Kiểm tra booking có thuộc tour của guide không
        $tour = $this->tourModel->getTourById($booking->tour_id);
        if (!$tour || $tour->guide_id != $guideId) {
            $_SESSION['error'] = 'Bạn không có quyền xem booking này!';
            $this->redirect(SITE_URL . '/guide/bookings');
            return;
        }
        
        $data = [
            'title' => 'Chi tiết Booking #' . $booking->id . ' - ' . APP_NAME,
            'booking' => $booking,
            'tour' => $tour
        ];
        
        $this->view('guide/view_booking', $data);
    }
}

