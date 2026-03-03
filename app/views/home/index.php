<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-slider">
            <!-- Slide 1 -->
            <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')">
                <div class="hero-overlay"></div>
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title">Khám phá thế giới với <span class="highlight">TripAI</span></h1>
                        <p class="hero-subtitle">Nền tảng du lịch thông minh được hỗ trợ bởi AI và Blockchain</p>
                    </div>
                </div>
            </div>
            
            <!-- Slide 2 -->
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1469474968028-56623f02e42e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')">
                <div class="hero-overlay"></div>
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title">Trải nghiệm du lịch<p></p> <span class="highlight">độc đáo</span></h1>
                        <p class="hero-subtitle">Khám phá những điểm đến tuyệt vời trên khắp thế giới</p>
                    </div>
                </div>
            </div>
            
            <!-- Slide 3 -->
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')">
                <div class="hero-overlay"></div>
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title">Kỳ nghỉ <span class="highlight">hoàn hảo</span> đang chờ bạn</h1>
                        <p class="hero-subtitle">Đặt tour và khách sạn dễ dàng với công nghệ tiên tiến</p>
                    </div>
                </div>
            </div>
            
            <!-- Slide 4 -->
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')">
                <div class="hero-overlay"></div>
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title">Khám phá vẻ đẹp <p></p><span class="highlight">thiên nhiên</span></h1>
                        <p class="hero-subtitle">Những hành trình đáng nhớ cùng TripAI</p>
                    </div>
                </div>
            </div>
            
            <!-- Slide 5 -->
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')">
                <div class="hero-overlay"></div>
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title">Bắt đầu hành trình <p></p><span class="highlight">của bạn</span> ngay hôm nay</h1>
                        <p class="hero-subtitle">Nền tảng du lịch thông minh, an toàn và tiện lợi</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Search Box - Fixed Position (không thay đổi khi chuyển slide) -->
        <div class="hero-search-fixed" data-explore-url="<?php echo SITE_URL; ?>/explore">
            <div class="container">
                <div class="hero-search">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <div class="voice-search-wrapper" style="position: relative; flex: 1;">
                            <input type="text" placeholder="Bạn muốn đi đâu?" id="hero-search-input" style="padding-right: 38px; overflow: visible;">
                            <button type="button" class="voice-search-btn" title="Tìm kiếm bằng giọng nói" aria-label="Tìm kiếm bằng giọng nói">
                                <i class="fas fa-microphone"></i>
                            </button>
                        </div>
                        <button class="btn btn-primary search-btn">Tìm kiếm</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Slider Navigation Arrows -->
        <button class="hero-arrow hero-arrow-prev" aria-label="Slide trước">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="hero-arrow hero-arrow-next" aria-label="Slide sau">
            <i class="fas fa-chevron-right"></i>
        </button>
        
        <!-- Slider Dots -->
        <div class="hero-dots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
            <span class="dot" data-slide="3"></span>
            <span class="dot" data-slide="4"></span>
        </div>
        <div class="hero-stats">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item" data-aos="fade-up" data-aos-delay="100">
                        <i class="fas fa-users"></i>
                        <h3>50K+</h3>
                        <p>Người dùng tin cậy</p>
                    </div>
                    <div class="stat-item" data-aos="fade-up" data-aos-delay="200">
                        <i class="fas fa-map-marked-alt"></i>
                        <h3>200+</h3>
                        <p>Điểm đến</p>
                    </div>
                    <div class="stat-item" data-aos="fade-up" data-aos-delay="300">
                        <i class="fas fa-star"></i>
                        <h3>4.8/5</h3>
                        <p>Đánh giá trung bình</p>
                    </div>
                    <div class="stat-item" data-aos="fade-up" data-aos-delay="400">
                        <i class="fas fa-shield-alt"></i>
                        <h3>100%</h3>
                        <p>An toàn Blockchain</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Currency Exchange -->
    <section class="currency-section" data-aos="fade-up">
        <div class="container">
            <div class="currency-converter">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h3><i class="fas fa-exchange-alt"></i> Quy đổi tiền tệ</h3>
                    <div id="rate-status" style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: #64748b;">
                        <i class="fas fa-circle" style="font-size: 0.5rem; color: #10b981;"></i>
                        <span id="rate-status-text">Đang cập nhật tỷ giá...</span>
                    </div>
                </div>
                <div class="converter-box">
                    <div class="converter-input">
                        <input type="text" value="1.000.000" id="amount" inputmode="numeric" pattern="[0-9.,]*">
                        <select id="from-currency">
                            <option value="VND">VND</option>
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                            <option value="JPY">JPY</option>
                            <option value="CNY">CNY</option>
                        </select>
                    </div>
                    <button class="swap-btn"><i class="fas fa-exchange-alt"></i></button>
                    <div class="converter-output">
                        <input type="text" readonly id="result">
                        <select id="to-currency">
                            <option value="USD">USD</option>
                            <option value="VND">VND</option>
                            <option value="EUR">EUR</option>
                            <option value="JPY">JPY</option>
                            <option value="CNY">CNY</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Features Preview -->
    <section class="features-preview">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title">Tính năng nổi bật</h2>
                <p class="section-subtitle">Trải nghiệm du lịch thông minh với công nghệ tiên tiến</p>
                <a href="<?php echo SITE_URL; ?>/home/features" class="btn btn-outline">Xem tất cả tính năng</a>
            </div>
            <div class="features-grid">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h3>AI Chatbot thông minh</h3>
                    <p>Tự động xây dựng lịch trình tối ưu dựa trên thời gian, sở thích và ngân sách của bạn</p>
                    <div class="feature-image">
                        <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="AI Chatbot">
                    </div>
                </div>
                <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-link"></i>
                    </div>
                    <h3>Blockchain an toàn</h3>
                    <p>Quản lý hợp đồng điện tử và giao dịch thanh toán minh bạch, an toàn tuyệt đối</p>
                    <div class="feature-image">
                        <img src="https://images.unsplash.com/photo-1639762681485-074b7f938ba0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Blockchain">
                    </div>
                </div>
                <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3>Chat realtime</h3>
                    <p>Trao đổi trực tiếp với công ty du lịch và hướng dẫn viên mọi lúc mọi nơi</p>
                    <div class="feature-image">
                        <img src="https://images.unsplash.com/photo-1577563908411-5077b6dc7624?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Chat">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Destinations Preview -->
    <section class="destinations-preview">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title">Điểm đến phổ biến</h2>
                <p class="section-subtitle">Khám phá những địa danh tuyệt vời trên khắp thế giới</p>
                <a href="<?php echo SITE_URL; ?>/explore" class="btn btn-outline">Xem tất cả điểm đến</a>
            </div>
            <div class="destinations-grid">
                <div class="destination-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="destination-image">
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Đà Lạt">
                        <div class="destination-overlay">
                            <span class="destination-price">Từ 2.500.000đ</span>
                        </div>
                    </div>
                    <div class="destination-content">
                        <h3>Đà Lạt</h3>
                        <p class="destination-location"><i class="fas fa-map-marker-alt"></i> Lâm Đồng, Việt Nam</p>
                        <div class="destination-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span>4.8 (1.234 đánh giá)</span>
                        </div>
                        <p class="destination-desc">Thành phố ngàn hoa với khí hậu mát mẻ quanh năm</p>
                        <a href="<?php echo SITE_URL; ?>/explore" class="btn btn-primary btn-block">Khám phá ngay</a>
                    </div>
                </div>
                <div class="destination-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="destination-image">
                        <img src="https://images.unsplash.com/photo-1573843981267-be1999ff37cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Phú Quốc">
                        <div class="destination-overlay">
                            <span class="destination-price">Từ 3.500.000đ</span>
                        </div>
                    </div>
                    <div class="destination-content">
                        <h3>Phú Quốc</h3>
                        <p class="destination-location"><i class="fas fa-map-marker-alt"></i> Kiên Giang, Việt Nam</p>
                        <div class="destination-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span>4.9 (2.456 đánh giá)</span>
                        </div>
                        <p class="destination-desc">Đảo ngọc xinh đẹp với những bãi biển tuyệt vời</p>
                        <a href="<?php echo SITE_URL; ?>/explore" class="btn btn-primary btn-block">Khám phá ngay</a>
                    </div>
                </div>
                <div class="destination-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="destination-image">
                        <img src="https://sf-static.upanhlaylink.com/img/image_202512238ef7570f8d73a1c22342e0b205fbfe4f.jpg" alt="Hạ Long">
                        <div class="destination-overlay">
                            <span class="destination-price">Từ 2.800.000đ</span>
                        </div>
                    </div>
                    <div class="destination-content">
                        <h3>Vịnh Hạ Long</h3>
                        <p class="destination-location"><i class="fas fa-map-marker-alt"></i> Quảng Ninh, Việt Nam</p>
                        <div class="destination-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span>4.7 (1.876 đánh giá)</span>
                        </div>
                        <p class="destination-desc">Kỳ quan thiên nhiên thế giới với hàng ngàn đảo đá vôi</p>
                        <a href="<?php echo SITE_URL; ?>/explore" class="btn btn-primary btn-block">Khám phá ngay</a>
                    </div>
                </div>
            </div>
            <div class="text-center" style="margin-top: 2rem;">
                <a href="<?php echo SITE_URL; ?>/explore" class="btn btn-outline btn-large">Xem thêm điểm đến</a>
            </div>
        </div>
    </section>

    <!-- Quick Reviews Preview -->
    <section class="reviews-preview">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title">Đánh giá từ cộng đồng</h2>
                <p class="section-subtitle">Chia sẻ trải nghiệm du lịch của bạn với mọi người</p>
                <a href="<?php echo SITE_URL; ?>/review" class="btn btn-outline">Xem tất cả đánh giá</a>
            </div>
            <div class="reviews-grid">
                <div class="review-card" data-aos="fade-right" data-aos-delay="100">
                    <div class="review-header">
                        <div class="review-avatar">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="User">
                        </div>
                        <div class="review-user">
                            <h4>Nguyễn Thị Lan</h4>
                            <p><i class="fas fa-map-marker-alt"></i> Đà Nẵng</p>
                        </div>
                        <div class="review-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <div class="review-image">
                        <img src="https://images.unsplash.com/photo-1469474968028-56623f02e42e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Review">
                    </div>
                    <div class="review-content">
                        <h5>Trải nghiệm tuyệt vời tại Đà Lạt!</h5>
                        <p>AI Chatbot đã giúp tôi lập lịch trình hoàn hảo. Mọi thứ diễn ra đúng như dự kiến. Hệ thống nhắc nhở rất hữu ích!</p>
                        <div class="review-meta">
                            <span><i class="far fa-heart"></i> 234</span>
                            <span><i class="far fa-comment"></i> 45</span>
                            <span><i class="far fa-share-square"></i> Chia sẻ</span>
                        </div>
                    </div>
                </div>
                <div class="review-card" data-aos="fade-left" data-aos-delay="200">
                    <div class="review-header">
                        <div class="review-avatar">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="User">
                        </div>
                        <div class="review-user">
                            <h4>Trần Văn Minh</h4>
                            <p><i class="fas fa-map-marker-alt"></i> Hà Nội</p>
                        </div>
                        <div class="review-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                    <div class="review-image">
                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Review">
                    </div>
                    <div class="review-content">
                        <h5>Phú Quốc không thể quên!</h5>
                        <p>Thanh toán bằng Blockchain rất an toàn và minh bạch. Chat với hướng dẫn viên rất tiện lợi. Sẽ quay lại!</p>
                        <div class="review-meta">
                            <span><i class="far fa-heart"></i> 189</span>
                            <span><i class="far fa-comment"></i> 32</span>
                            <span><i class="far fa-share-square"></i> Chia sẻ</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center" style="margin-top: 2rem;">
                <a href="<?php echo SITE_URL; ?>/review" class="btn btn-outline btn-large">Xem thêm đánh giá</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content" data-aos="zoom-in" data-aos-delay="100">
                <h2>Sẵn sàng khởi hành?</h2>
                <p>Đặt tour ngay hôm nay và nhận nhiều ưu đãi hấp dẫn</p>
                <a href="<?php echo SITE_URL; ?>/tour" class="btn btn-primary btn-large">Đặt tour ngay</a>
            </div>
        </div>
    </section>

    <!-- Footer -->

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
