<?php
// Hotel Owner Header - tương tự guide header
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Dashboard Chủ khách sạn - ' . APP_NAME; ?></title>
    <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" type="image/x-icon">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; color: #1e293b; }
        .hotel-owner-container { display: flex; min-height: 100vh; }
        .hotel-owner-sidebar { width: 260px; background: linear-gradient(180deg, #0284c7 0%, #0ea5e9 100%); color: white; position: fixed; height: 100vh; overflow-y: auto; z-index: 1000; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .hotel-owner-sidebar-header { padding: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 1rem; }
        .hotel-owner-sidebar-header h3 { font-size: 1.25rem; font-weight: 700; }
        .hotel-owner-sidebar-menu { padding: 1rem 0; }
        .hotel-owner-sidebar-menu a { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.5rem; color: rgba(255,255,255,0.9); text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; }
        .hotel-owner-sidebar-menu a:hover, .hotel-owner-sidebar-menu a.active { background: rgba(255,255,255,0.1); border-left-color: white; color: white; }
        .hotel-owner-sidebar-menu a i { width: 20px; text-align: center; }
        .hotel-owner-content { flex: 1; margin-left: 260px; padding: 2rem; }
        .hotel-owner-header { background: white; padding: 1.5rem 2rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; }
        .hotel-owner-header h1 { font-size: 1.75rem; font-weight: 700; color: #1e293b; }
        .hotel-owner-user-info { display: flex; align-items: center; gap: 1rem; }
        .hotel-owner-user-info img { width: 40px; height: 40px; border-radius: 50%; }
        @media (max-width: 768px) {
            .hotel-owner-sidebar { width: 100%; position: relative; height: auto; }
            .hotel-owner-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="hotel-owner-container">
        <div class="hotel-owner-sidebar">
            <div class="hotel-owner-sidebar-header">
                <i class="fas fa-hotel" style="font-size: 1.5rem;"></i>
                <h3>Chủ khách sạn</h3>
            </div>
            <nav class="hotel-owner-sidebar-menu">
                <?php 
                $currentUrl = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'hotelOwner';
                $status = isset($_GET['status']) ? $_GET['status'] : '';
                
                // Logic xác định menu active
                $isDashboard = ($currentUrl === 'hotelOwner' && $status === '');
                $isCreateHotel = (strpos($currentUrl, 'hotelOwner/createHotel') !== false);
                $isPending = ($currentUrl === 'hotelOwner' && $status === 'pending');
                $isApproved = ($currentUrl === 'hotelOwner' && $status === 'approved');
                $isRejected = ($currentUrl === 'hotelOwner' && $status === 'rejected');
                $isBookings = (strpos($currentUrl, 'hotelOwner/bookings') !== false);
                $isProfile = (strpos($currentUrl, 'user/profile') !== false);
                ?>
                
                <a href="<?php echo SITE_URL; ?>/hotelOwner" class="<?php echo $isDashboard ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="<?php echo SITE_URL; ?>/hotelOwner/createHotel" class="<?php echo $isCreateHotel ? 'active' : ''; ?>">
                    <i class="fas fa-plus-circle"></i> Tạo hotel mới
                </a>
                <a href="<?php echo SITE_URL; ?>/hotelOwner?status=pending" class="<?php echo $isPending ? 'active' : ''; ?>">
                    <i class="fas fa-clock"></i> Hotel chờ duyệt
                </a>
                <a href="<?php echo SITE_URL; ?>/hotelOwner?status=approved" class="<?php echo $isApproved ? 'active' : ''; ?>">
                    <i class="fas fa-check-circle"></i> Hotel đã duyệt
                </a>
                <a href="<?php echo SITE_URL; ?>/hotelOwner?status=rejected" class="<?php echo $isRejected ? 'active' : ''; ?>">
                    <i class="fas fa-times-circle"></i> Hotel bị từ chối
                </a>
                <a href="<?php echo SITE_URL; ?>/hotelOwner/bookings" class="<?php echo $isBookings ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check"></i> Đặt phòng
                </a>
                <a href="<?php echo SITE_URL; ?>/user/profile" class="<?php echo $isProfile ? 'active' : ''; ?>">
                    <i class="fas fa-user"></i> Hồ sơ
                </a>
                <a href="<?php echo SITE_URL; ?>/user/logout">
                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                </a>
            </nav>
        </div>
        <div class="hotel-owner-content">
            <div class="hotel-owner-header">
                <h1><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
                <div class="hotel-owner-user-info">
                    <span>Xin chào, <strong><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Chủ khách sạn'); ?></strong></span>
                    <?php if (!empty($_SESSION['user_avatar'])): ?>
                        <img src="<?php echo htmlspecialchars($_SESSION['user_avatar']); ?>" alt="Avatar">
                    <?php else: ?>
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: #0ea5e9; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                            <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'H', 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

