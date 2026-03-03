<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Đặt tour & khách sạn</h1>
            <p>Chỉ với vài thao tác, bạn có thể đặt ngay chuyến đi mơ ước</p>
        </div>
    </section>

    <!-- Booking Section -->
    <section class="booking">
        <div class="container">
            <div class="booking-wrapper">
                <div class="booking-image">
                    <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Booking">
                </div>
                <div class="booking-form-wrapper">
                    <h2>Thông tin đặt tour</h2>
                    <p class="booking-subtitle">Điền thông tin để chúng tôi có thể hỗ trợ bạn tốt nhất</p>
                    <form class="booking-form">
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Điểm đến</label>
                            <input type="text" placeholder="Bạn muốn đi đâu?" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-calendar-alt"></i> Ngày đi</label>
                                <input type="date" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-calendar-check"></i> Ngày về</label>
                                <input type="date" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-users"></i> Số người</label>
                                <select required>
                                    <option value="">Chọn số người</option>
                                    <option>1 người</option>
                                    <option>2 người</option>
                                    <option>3 người</option>
                                    <option>4 người</option>
                                    <option>5+ người</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-dollar-sign"></i> Ngân sách</label>
                                <select required>
                                    <option value="">Chọn ngân sách</option>
                                    <option>Dưới 5 triệu</option>
                                    <option>5-10 triệu</option>
                                    <option>10-20 triệu</option>
                                    <option>20-50 triệu</option>
                                    <option>Trên 50 triệu</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Họ tên</label>
                            <input type="text" placeholder="Nhập họ tên của bạn" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-phone"></i> Số điện thoại</label>
                                <input type="tel" placeholder="0123456789" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-envelope"></i> Email</label>
                                <input type="email" placeholder="email@example.com" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-comment-alt"></i> Ghi chú (tùy chọn)</label>
                            <textarea rows="4" placeholder="Thêm yêu cầu hoặc ghi chú đặc biệt..."></textarea>
                        </div>
                        <div class="form-group checkbox-group">
                            <label>
                                <input type="checkbox" required>
                                Tôi đồng ý với <a href="#">điều khoản sử dụng</a> và <a href="#">chính sách bảo mật</a>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-large">
                            <i class="fas fa-paper-plane"></i> Gửi yêu cầu đặt tour
                        </button>
                        <p class="form-note">
                            <i class="fas fa-shield-alt"></i> Thanh toán an toàn với Blockchain
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Book With Us -->
    <section class="why-book">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Tại sao chọn TripAI?</h2>
                <p class="section-subtitle">Những lý do khiến hàng ngàn khách hàng tin tưởng chúng tôi</p>
            </div>
            <div class="why-grid">
                <div class="why-card">
                    <div class="why-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>An toàn Blockchain</h3>
                    <p>Mọi giao dịch được bảo mật và minh bạch với công nghệ Blockchain</p>
                </div>
                <div class="why-card">
                    <div class="why-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h3>AI Tư vấn</h3>
                    <p>Chatbot AI thông minh giúp bạn lựa chọn tour phù hợp nhất</p>
                </div>
                <div class="why-card">
                    <div class="why-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h3>Giá tốt nhất</h3>
                    <p>Đảm bảo giá tốt nhất thị trường, không có phí ẩn</p>
                </div>
                <div class="why-card">
                    <div class="why-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>Hỗ trợ 24/7</h3>
                    <p>Đội ngũ hỗ trợ luôn sẵn sàng giúp đỡ bạn mọi lúc</p>
                </div>
            </div>
        </div>
    </section>

    
        <div class="chatbot-input">
            <input type="text" placeholder="Nhập tin nhắn..." id="chatbot-input">
            <button id="chatbot-send">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <!-- Footer -->

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
