<?php
// Guide Header - tương tự admin header nhưng đơn giản hơn
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Dashboard Hướng dẫn viên - ' . APP_NAME; ?></title>
    <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" type="image/x-icon">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; color: #1e293b; }
        .guide-container { display: flex; min-height: 100vh; }
        .guide-sidebar { width: 260px; background: linear-gradient(180deg, #059669 0%, #10b981 100%); color: white; position: fixed; height: 100vh; overflow-y: auto; z-index: 1000; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .guide-sidebar-header { padding: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 1rem; }
        .guide-sidebar-header h3 { font-size: 1.25rem; font-weight: 700; }
        .guide-sidebar-menu { padding: 1rem 0; }
        .guide-sidebar-menu a { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.5rem; color: rgba(255,255,255,0.9); text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; }
        .guide-sidebar-menu a:hover, .guide-sidebar-menu a.active { background: rgba(255,255,255,0.1); border-left-color: white; color: white; }
        .guide-sidebar-menu a i { width: 20px; text-align: center; }
        .guide-sidebar-actions { padding: 1rem 1.5rem; margin-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1); }
        .guide-btn-primary { background: #10b981; color: white; width: 100%; padding: 0.875rem 1rem; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 0.5rem; transition: all 0.3s; margin-bottom: 0.5rem; }
        .guide-btn-primary:hover { background: #059669; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3); }
        .guide-content { flex: 1; margin-left: 260px; padding: 2rem; }
        .guide-header { background: white; padding: 1.5rem 2rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; }
        .guide-header h1 { font-size: 1.75rem; font-weight: 700; color: #1e293b; }
        .guide-user-info { display: flex; align-items: center; gap: 1rem; }
        .guide-user-info img { width: 40px; height: 40px; border-radius: 50%; }
        .guide-home-btn { padding: 0.5rem 1rem; text-decoration: none; border-radius: 8px; background: #10b981; color: white; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s; }
        .guide-home-btn:hover { background: #059669; }
        @media (max-width: 768px) {
            .guide-sidebar { width: 100%; position: relative; height: auto; }
            .guide-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="guide-container">
        <div class="guide-sidebar">
            <div class="guide-sidebar-header">
                <i class="fas fa-user-tie" style="font-size: 1.5rem;"></i>
                <h3>Hướng dẫn viên</h3>
            </div>
            <nav class="guide-sidebar-menu">
                <?php 
                $currentUrl = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'guide';
                $status = isset($_GET['status']) ? $_GET['status'] : '';
                
                // Logic xác định menu active
                $isDashboard = ($currentUrl === 'guide' && $status === '');
                $isCreateTour = (strpos($currentUrl, 'guide/createTour') !== false);
                $isPending = ($currentUrl === 'guide' && $status === 'pending');
                $isApproved = ($currentUrl === 'guide' && $status === 'approved');
                $isRejected = ($currentUrl === 'guide' && $status === 'rejected');
                $isBookings = (strpos($currentUrl, 'guide/bookings') !== false);
                $isProfile = (strpos($currentUrl, 'user/profile') !== false);
                ?>

                <a href="<?php echo SITE_URL; ?>">
                    <i class="fas fa-globe"></i> Trang chủ
                </a>
                <a href="<?php echo SITE_URL; ?>/guide" class="<?php echo $isDashboard ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="<?php echo SITE_URL; ?>/guide/createTour" class="<?php echo $isCreateTour ? 'active' : ''; ?>">
                    <i class="fas fa-plus-circle"></i> Tạo tour mới
                </a>
                <a href="<?php echo SITE_URL; ?>/guide?status=pending" class="<?php echo $isPending ? 'active' : ''; ?>">
                    <i class="fas fa-clock"></i> Tour chờ duyệt
                </a>
                <a href="<?php echo SITE_URL; ?>/guide?status=approved" class="<?php echo $isApproved ? 'active' : ''; ?>">
                    <i class="fas fa-check-circle"></i> Tour đã duyệt
                </a>
                <a href="<?php echo SITE_URL; ?>/guide?status=rejected" class="<?php echo $isRejected ? 'active' : ''; ?>">
                    <i class="fas fa-times-circle"></i> Tour bị từ chối
                </a>
                <a href="<?php echo SITE_URL; ?>/guide/bookings" class="<?php echo $isBookings ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check"></i> Đặt tour
                </a>
                <a href="<?php echo SITE_URL; ?>/user/profile" class="<?php echo $isProfile ? 'active' : ''; ?>">
                    <i class="fas fa-user"></i> Hồ sơ
                </a>
                <a href="<?php echo SITE_URL; ?>/user/logout">
                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                </a>
            </nav>
            <div class="guide-sidebar-actions">
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'guide'): ?>
                    <a href="<?php echo SITE_URL; ?>/guide" class="guide-btn-primary">
                        <i class="fas fa-user-tie"></i> Guide
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="guide-content">
            <div class="guide-header">
                <h1><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
                <div class="guide-user-info">
                    <span>Xin chào, <strong><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Guide'); ?></strong></span>
                    <?php if (!empty($_SESSION['user_avatar'])): ?>
                        <img src="<?php echo htmlspecialchars($_SESSION['user_avatar']); ?>" alt="Avatar">
                    <?php else: ?>
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: #10b981; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                            <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'G', 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

