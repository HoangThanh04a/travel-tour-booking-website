<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : APP_NAME . ' - ' . APP_DESC; ?></title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" type="image/x-icon">
    <link rel="icon" href="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" type="image/png">
    <link rel="apple-touch-icon" href="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png">
    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/css/style.css">
    <!-- AOS - Animate On Scroll Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome 6.4.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Fix Language Dropdown - Đổi màu và hiển thị chữ rõ */
        .language-selector select,
        #language {
            border: none !important;
            background: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
            font-weight: 500 !important;
            cursor: pointer !important;
            outline: none !important;
            padding: 0.5rem 1rem !important;
            padding-right: 2rem !important;
            border-radius: 6px !important;
            font-size: 0.875rem !important;
            min-width: 120px !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
        }

        .language-selector select:hover,
        #language:hover {
            background: rgba(255, 255, 255, 0.3) !important;
        }

        .language-selector select option,
        #language option {
            background: white !important;
            color: #1e293b !important;
            padding: 0.75rem 1rem !important;
            font-size: 0.875rem !important;
            font-weight: 500 !important;
        }

        .language-selector select option:hover {
            background: #f1f5f9 !important;
        }

        .language-selector select option:checked,
        #language option:checked {
            background: #dc2626 !important;
            color: white !important;
            font-weight: 600 !important;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <a href="<?php echo SITE_URL; ?>"><img src="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" alt="TripAI Logo"></a>
                </div>
                <ul class="nav-menu">
                    <?php
                    $currentUrl = isset($_GET['url']) ? $_GET['url'] : '';
                    $isHome = empty($currentUrl) || $currentUrl == 'Home';
                    ?>
                    <li><a href="<?php echo SITE_URL; ?>" class="nav-link <?php echo $isHome ? 'active' : ''; ?>">Trang chủ</a></li>
<li><a href="<?php echo SITE_URL; ?>/home/about" class="nav-link <?php echo (strpos($currentUrl, 'about') !== false) ? 'active' : ''; ?>">Giới thiệu</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/home/features" class="nav-link <?php echo (strpos($currentUrl, 'features') !== false) ? 'active' : ''; ?>">Tính năng</a></li>
                    
                    <li><a href="<?php echo SITE_URL; ?>/explore" class="nav-link <?php echo (strpos($currentUrl, 'explore') !== false) ? 'active' : ''; ?>">Điểm đến</a></li>

                    <li><a href="<?php echo SITE_URL; ?>/tour" class="nav-link <?php echo (strpos($currentUrl, 'tour') !== false || strpos($currentUrl, 'booking') !== false) ? 'active' : ''; ?>">Đặt tour</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/hotel" class="nav-link <?php echo (strpos($currentUrl, 'hotel') !== false) ? 'active' : ''; ?>">Đặt khách sạn</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/review" class="nav-link <?php echo (strpos($currentUrl, 'review') !== false) ? 'active' : ''; ?>">Đánh giá</a></li>
                </ul>
                <div class="nav-actions">
                    <div class="language-selector">
                        <i class="fas fa-globe"></i>
                        <select id="language">
                            <option value="vi">Tiếng Việt</option>
                            <option value="en">English</option>
                            <option value="zh">中文</option>
                            <option value="ja">日本語</option>
                        </select>
                    </div>
                </div>
                <div class="hamburger" id="hamburger-menu" title="Menu">
                    <i class="fas fa-bars"></i>
                </div>
                <!-- Mobile Menu -->
                <div class="mobile-menu" id="mobile-menu">
                    <div class="mobile-menu-header">
                        <h3>Menu</h3>
                        <button class="mobile-menu-close" id="mobile-menu-close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <ul class="mobile-menu-nav">
                        <li><a href="<?php echo SITE_URL; ?>" class="<?php echo $isHome ? 'active' : ''; ?>">Trang chủ</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/explore" class="<?php echo (strpos($currentUrl, 'explore') !== false) ? 'active' : ''; ?>">Điểm đến</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/home/features" class="<?php echo (strpos($currentUrl, 'features') !== false) ? 'active' : ''; ?>">Tính năng</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/review" class="<?php echo (strpos($currentUrl, 'review') !== false) ? 'active' : ''; ?>">Đánh giá</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/tour" class="<?php echo (strpos($currentUrl, 'tour') !== false || strpos($currentUrl, 'booking') !== false) ? 'active' : ''; ?>">Đặt tour</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/hotel" class="<?php echo (strpos($currentUrl, 'hotel') !== false) ? 'active' : ''; ?>">Đặt khách sạn</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/home/about" class="<?php echo (strpos($currentUrl, 'about') !== false) ? 'active' : ''; ?>">Giới thiệu</a></li>
                    </ul>
                    <div class="mobile-menu-actions">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                <a href="<?php echo SITE_URL; ?>/admin" class="btn btn-primary" style="background: #dc2626; color: white; width: 100%; justify-content: center; margin-bottom: 0.5rem;">
                                    <i class="fas fa-shield-alt"></i> Admin
                                </a>
                            <?php endif; ?>
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'guide'): ?>
                                <a href="<?php echo SITE_URL; ?>/guide" class="btn btn-primary" style="background: #10b981; color: white; width: 100%; justify-content: center; margin-bottom: 0.5rem;">
                                    <i class="fas fa-user-tie"></i> Guide
                                </a>
                            <?php endif; ?>
                            <a href="#" id="open-messenger-btn" class="btn btn-primary" style="background: #0084ff; color: white; width: 100%; justify-content: center; margin-bottom: 0.5rem; position: relative;">
                                <i class="fas fa-comments"></i> Tin nhắn
                                <span class="messenger-badge" id="messenger-badge-mobile" style="display: none;">0</span>
                            </a>
                            <a href="<?php echo SITE_URL; ?>/user/bookings" class="btn btn-outline" style="width: 100%; justify-content: center; margin-bottom: 0.5rem;">
                                <i class="fas fa-calendar-check"></i> Xem lịch đặt
                            </a>
                            <a href="<?php echo SITE_URL; ?>/user/profile" class="btn btn-outline" style="width: 100%; justify-content: center; margin-bottom: 0.5rem;">
                                <i class="fas fa-user"></i> Tài khoản
                            </a>
                            <a href="<?php echo SITE_URL; ?>/user/logout" class="btn btn-outline" style="width: 100%; justify-content: center;">
                                <i class="fas fa-sign-out-alt"></i> Đăng xuất
                            </a>
                        <?php else: ?>
                            <a href="<?php echo SITE_URL; ?>/user/login" class="btn btn-primary" style="width: 100%; justify-content: center;">
                                <i class="fas fa-sign-in-alt"></i> Đăng nhập
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

