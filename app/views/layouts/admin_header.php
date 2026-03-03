<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Admin Dashboard - ' . APP_NAME; ?></title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" type="image/x-icon">
    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            color: #1e293b;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .admin-sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }
        
        .admin-sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .admin-sidebar-header img {
            width: 40px;
            height: 40px;
        }
        
        .admin-sidebar-header h2 {
            font-size: 1.25rem;
            font-weight: 700;
        }
        
        .admin-menu {
            padding: 1rem 0;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .admin-menu-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.5rem;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .admin-menu-item:hover,
        .admin-menu-item.active {
            background: rgba(255,255,255,0.1);
            border-left-color: white;
            color: white;
        }
        
        .admin-menu-item i {
            width: 20px;
            text-align: center;
        }
        
        .admin-menu-group {
            margin: 1.5rem 0;
        }
        
        .admin-menu-group-title {
            padding: 0.5rem 1.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            margin-bottom: 0.5rem;
        }
        
        .admin-menu-group-items {
            padding: 0;
        }
        
        .admin-menu-group-items .admin-menu-item {
            padding-left: 2.5rem;
            font-size: 0.9rem;
        }
        
        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: 260px;
        }
        
        .admin-topbar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .admin-topbar h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
        }
        
        .admin-topbar-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .admin-content {
            padding: 2rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            
            .admin-sidebar.active {
                transform: translateX(0);
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .admin-topbar {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <img src="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" alt="TripAI">
                <h2>Admin Panel</h2>
            </div>
            <nav class="admin-menu">
                <?php 
                $currentUrl = isset($_GET['url']) ? $_GET['url'] : '';
                $isDashboard = ($currentUrl === 'admin' || $currentUrl === 'Admin' || empty($currentUrl) || (strpos($currentUrl, 'admin') !== false && strpos($currentUrl, 'users') === false && strpos($currentUrl, 'destinations') === false && strpos($currentUrl, 'createUser') === false && strpos($currentUrl, 'createDestination') === false && strpos($currentUrl, 'editDestination') === false && strpos($currentUrl, 'viewUser') === false && strpos($currentUrl, 'toggleStatus') === false && strpos($currentUrl, 'updateRole') === false && strpos($currentUrl, 'deleteUser') === false && strpos($currentUrl, 'toggleDestination') === false && strpos($currentUrl, 'deleteDestination') === false));
                $isUsers = (strpos($currentUrl, 'users') !== false || strpos($currentUrl, 'viewUser') !== false || strpos($currentUrl, 'createUser') !== false);
                $isRoleUpgrades = (strpos($currentUrl, 'roleUpgrades') !== false || strpos($currentUrl, 'approveRoleUpgrade') !== false || strpos($currentUrl, 'rejectRoleUpgrade') !== false);
                $isDestinations = (strpos($currentUrl, 'destinations') !== false || strpos($currentUrl, 'createDestination') !== false || strpos($currentUrl, 'editDestination') !== false || strpos($currentUrl, 'toggleDestination') !== false || strpos($currentUrl, 'deleteDestination') !== false);
                $isTours = (strpos($currentUrl, 'tours') !== false || strpos($currentUrl, 'createTour') !== false || strpos($currentUrl, 'editTour') !== false || strpos($currentUrl, 'toggleTour') !== false || strpos($currentUrl, 'deleteTour') !== false);
                $isBookings = (strpos($currentUrl, 'bookings') !== false || strpos($currentUrl, 'updateBookingStatus') !== false || strpos($currentUrl, 'updatePaymentStatus') !== false || strpos($currentUrl, 'deleteBooking') !== false);
                $isPromoCodes = (strpos($currentUrl, 'promoCodes') !== false || strpos($currentUrl, 'createPromoCode') !== false || strpos($currentUrl, 'editPromoCode') !== false || strpos($currentUrl, 'deletePromoCode') !== false);
                $isPendingTours = (strpos($currentUrl, 'pendingTours') !== false);
                $isPendingHotels = (strpos($currentUrl, 'pendingHotels') !== false);
                $isHotelBookings = (strpos($currentUrl, 'hotelBookings') !== false);
                $isHotels = (strpos($currentUrl, 'hotels') !== false && strpos($currentUrl, 'pendingHotels') === false);
                $isMessages = (strpos($currentUrl, 'messenger') !== false || strpos($currentUrl, 'messages') !== false);
                $isBlockchain = (strpos($currentUrl, 'blockchainTransactions') !== false);
                ?>
                
                <!-- Dashboard -->
                <a href="<?php echo SITE_URL; ?>/admin" class="admin-menu-item <?php echo $isDashboard ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                
                <!-- Quản lý khách hàng -->
                <div class="admin-menu-group">
                    <div class="admin-menu-group-title">
                        <i class="fas fa-users-cog"></i> Quản lý khách hàng
                    </div>
                    <div class="admin-menu-group-items">
                        <a href="#" id="open-messenger-btn-admin" class="admin-menu-item <?php echo $isMessages ? 'active' : ''; ?>" style="position: relative;">
                            <i class="fas fa-comments"></i>
                            <span>Tin nhắn</span>
                            <span class="messenger-badge" id="messenger-badge-admin" style="display: none; background: #dc2626; color: white; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.75rem; margin-left: auto;">0</span>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/admin/users" class="admin-menu-item <?php echo $isUsers ? 'active' : ''; ?>">
                            <i class="fas fa-users"></i>
                            <span>Quản lý Users</span>
                        </a>
                    </div>
                </div>
                
                <!-- Quản lý hệ thống -->
                <div class="admin-menu-group">
                    <div class="admin-menu-group-title">
                        <i class="fas fa-cog"></i> Quản lý hệ thống
                    </div>
                    <div class="admin-menu-group-items">
                        <a href="<?php echo SITE_URL; ?>/admin/tours" class="admin-menu-item <?php echo $isTours ? 'active' : ''; ?>">
                            <i class="fas fa-plane"></i>
                            <span>Quản lý Tours</span>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/admin/hotels" class="admin-menu-item <?php echo $isHotels ? 'active' : ''; ?>">
                            <i class="fas fa-bed"></i>
                            <span>Quản lý Hotels</span>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/admin/promoCodes" class="admin-menu-item <?php echo $isPromoCodes ? 'active' : ''; ?>">
                            <i class="fas fa-ticket-alt"></i>
                            <span>Quản lý mã khuyến mãi</span>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/admin/destinations" class="admin-menu-item <?php echo $isDestinations ? 'active' : ''; ?>">
                            <i class="fas fa-map-marked-alt"></i>
                            <span>Quản lý Điểm đến</span>
                        </a>
                    </div>
                </div>
                
                <!-- Quản lý chờ duyệt -->
                <div class="admin-menu-group">
                    <div class="admin-menu-group-title">
                        <i class="fas fa-clock"></i> Quản lý chờ duyệt
                    </div>
                    <div class="admin-menu-group-items">
                        <a href="<?php echo SITE_URL; ?>/admin/pendingTours" class="admin-menu-item <?php echo $isPendingTours ? 'active' : ''; ?>">
                            <i class="fas fa-plane"></i>
                            <span>Tour chờ duyệt</span>
                            <?php 
                            // Đếm tour chờ duyệt
                            require_once APP_PATH . 'models/TourModel.php';
                            $tourModel = new TourModel();
                            $pendingCount = $tourModel->countPendingTours();
                            if ($pendingCount > 0): ?>
                                <span style="background: #dc2626; color: white; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.75rem; margin-left: auto;"><?php echo $pendingCount; ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/admin/pendingHotels" class="admin-menu-item <?php echo $isPendingHotels ? 'active' : ''; ?>">
                            <i class="fas fa-bed"></i>
                            <span>Hotel chờ duyệt</span>
                            <?php 
                            // Đếm hotel chờ duyệt
                            require_once APP_PATH . 'models/HotelModel.php';
                            $hotelModel = new HotelModel();
                            $pendingHotelCount = $hotelModel->countPendingHotels();
                            if ($pendingHotelCount > 0): ?>
                                <span style="background: #dc2626; color: white; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.75rem; margin-left: auto;"><?php echo $pendingHotelCount; ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                </div>
                
                <!-- Quản lý đơn đặt -->
                <div class="admin-menu-group">
                    <div class="admin-menu-group-title">
                        <i class="fas fa-calendar-check"></i> Quản lý đơn đặt
                    </div>
                    <div class="admin-menu-group-items">
                        <a href="<?php echo SITE_URL; ?>/admin/bookings" class="admin-menu-item <?php echo $isBookings ? 'active' : ''; ?>">
                            <i class="fas fa-calendar-check"></i>
                            <span>Quản lý Đặt Tour</span>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/admin/hotelBookings" class="admin-menu-item <?php echo $isHotelBookings ? 'active' : ''; ?>">
                            <i class="fas fa-bed"></i>
                            <span>Quản lý Đặt Khách Sạn</span>
                        </a>
                    </div>
                </div>
                
                <!-- Về trang chủ -->
                <a href="<?php echo SITE_URL; ?>" class="admin-menu-item">
                    <i class="fas fa-home"></i>
                    <span>Về trang chủ</span>
                </a>
                
                <!-- Profile & Logout -->
                <div class="admin-menu-group" style="margin-top: auto; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1);">
                    <div class="admin-menu-group-items">
                        <a href="<?php echo SITE_URL; ?>/user/profile" class="admin-menu-item">
                            <i class="fas fa-user"></i>
                            <span>Profile của tôi</span>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/user/logout" class="admin-menu-item">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Đăng xuất</span>
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-topbar">
                <h1><?php echo isset($page_title) ? $page_title : 'Admin Dashboard'; ?></h1>
                <div class="admin-topbar-actions">
                    <span style="color: #64748b;">Xin chào, <strong><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></strong></span>
                    <a href="<?php echo SITE_URL; ?>/user/logout" class="btn btn-primary" style="padding: 0.5rem 1rem; text-decoration: none; border-radius: 8px; background: #dc2626; color: white; font-weight: 600;">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a>
                </div>
            </div>
            <div class="admin-content">

