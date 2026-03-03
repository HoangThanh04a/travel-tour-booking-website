<!DOCTYPE html>
<html lang="vi">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="description" content="<?php echo $description ?? APP_DESC; ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title><?php echo $title ?? APP_NAME; ?></title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" type="image/x-icon">
    <link rel="icon" href="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" type="image/png">
    <link rel="apple-touch-icon" href="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Flaticon -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/assets/css/flaticon.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/assets/css/fontawesome-5.14.0.min.css">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/assets/css/bootstrap.min.css">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/assets/css/magnific-popup.min.css">
    <!-- Nice Select -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/assets/css/nice-select.min.css">
    <!-- Animate -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/assets/css/aos.css">
    <!-- Slick -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/assets/css/slick.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/assets/css/style.css?v=202410251820">
    <!-- Custom Style -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/css/style.css?v=202410251820">
    <!-- User Pages Style -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/css/user-dashboard.css">
</head>
<body>
    <div class="page-wrapper">

        <!-- Preloader -->
        <div class="preloader"><div class="custom-loader"></div></div>

        <!-- main header -->
        <header class="main-header header-one white-menu menu-absolute">
            <!--Header-Upper-->
            <div class="header-upper py-30 rpy-0">
                <div class="container-fluid clearfix">

                    <div class="header-inner rel d-flex align-items-center">
                        <div class="logo-outer">
                            <div class="logo"><a href="<?php echo SITE_URL; ?>"><img src="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" alt="TripAI" title="TripAI"></a></div>
                        </div>

                        <div class="nav-outer mx-lg-auto ps-xxl-5 clearfix">
                            <!-- Main Menu -->
                            <nav class="main-menu navbar-expand-lg">
                                <div class="navbar-header">
                                   <div class="mobile-logo">
                                       <a href="<?php echo SITE_URL; ?>">
                                            <img src="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" alt="TripAI" title="TripAI">
                                       </a>
                                   </div>
                                   
                                    <!-- Toggle Button -->
                                    <button type="button" class="navbar-toggle" data-bs-toggle="collapse" data-bs-target=".navbar-collapse">
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                    </button>
                                </div>

                                <div class="navbar-collapse collapse clearfix">
                                    <ul class="navigation clearfix">
                                        <li class="dropdown current"><a href="<?php echo SITE_URL; ?>">Trang chủ</a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/home/about">Về chúng tôi</a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/explore">Khám phá</a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/tour">Tour</a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/hotel">Khách sạn</a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/review">Đánh giá</a></li>
                                    </ul>
                                </div>

                            </nav>
                            <!-- Main Menu End-->
                        </div>
                        
                        <!-- Nav Search -->
                        <div class="nav-search">
                            <button class="far fa-search"></button>
                            <form action="<?php echo SITE_URL; ?>/explore" class="hide">
                                <div class="voice-search-wrapper">
                                    <input type="text" placeholder="Tìm kiếm..." class="searchbox" required="">
                                    <button type="button" class="voice-search-btn" title="Tìm kiếm bằng giọng nói" aria-label="Tìm kiếm bằng giọng nói">
                                        <i class="fas fa-microphone"></i>
                                    </button>
                                </div>
                                <button type="submit" class="searchbutton far fa-search"></button>
                            </form>
                        </div>
                        
                        <!-- Menu Button -->
                        <div class="menu-btns py-10">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="<?php echo SITE_URL; ?>/user/profile" class="theme-btn style-two bgc-secondary">
                                    <span data-hover="Tài khoản">Tài khoản</span>
                                    <i class="fal fa-user"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/user/logout" class="theme-btn style-two bgc-primary">
                                    <span data-hover="Đăng xuất">Đăng xuất</span>
                                    <i class="fal fa-sign-out-alt"></i>
                                </a>
                            <?php else: ?>
                                <a href="<?php echo SITE_URL; ?>/user/login" class="theme-btn style-two bgc-secondary">
                                    <span data-hover="Đăng nhập">Đăng nhập</span>
                                    <i class="fal fa-sign-in-alt"></i>
                                </a>
                            <?php endif; ?>
                            <!-- menu sidbar -->
                            <div class="menu-sidebar">
                                <button class="bg-transparent">
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Header Upper-->
        </header>
       

        <!--Form Back Drop-->
        <div class="form-back-drop"></div>
        
        <!-- Hidden Sidebar -->
        <section class="hidden-bar">
            <div class="inner-box text-center">
                <div class="cross-icon"><span class="fa fa-times"></span></div>
                <div class="title">
                    <h4>Liên hệ với chúng tôi</h4>
                </div>

                <!--Appointment Form-->
                <div class="appointment-form">
                    <form method="post" action="#">
                        <div class="form-group">
                            <input type="text" name="name" value="" placeholder="Tên" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" value="" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <textarea placeholder="Tin nhắn" rows="5"></textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="theme-btn style-two">
                                <span data-hover="Gửi ngay">Gửi ngay</span>
                                <i class="fal fa-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!--Social Icons-->
                <div class="social-style-one">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                </div>
            </div>
        </section>
        <!--End Hidden Sidebar -->

