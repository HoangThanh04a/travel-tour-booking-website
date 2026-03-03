<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Register Section -->
    <section class="auth-section">
        <div class="container">
            <div class="auth-wrapper">
                <div class="auth-image">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Register">
                    <div class="auth-image-overlay">
                        <h2>Tham gia TripAI ngay hôm nay!</h2>
                        <p>Khám phá thế giới với nền tảng du lịch thông minh</p>
                    </div>
                </div>
                <div class="auth-form-wrapper">
                    <div class="auth-header">
                        <h1>Đăng ký</h1>
                        <p>Tạo tài khoản mới để bắt đầu hành trình</p>
                    </div>
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #dc2626;">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success" style="background: #d1fae5; color: #059669; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #059669;">
                            <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                        </div>
                    <?php endif; ?>
                    <form class="auth-form" id="register-form" method="POST" action="<?php echo SITE_URL; ?>/user/register">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Họ và tên</label>
                            <input type="text" name="name" placeholder="Nhập họ và tên" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" name="email" placeholder="Nhập email của bạn" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Mật khẩu</label>
                            <div class="password-input">
                                <input type="password" name="password" placeholder="Nhập mật khẩu (tối thiểu 6 ký tự)" id="password" required minlength="6">
                                <button type="button" class="password-toggle" id="toggle-password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="form-help">Mật khẩu phải có ít nhất 6 ký tự</small>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Xác nhận mật khẩu</label>
                            <div class="password-input">
                                <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu" id="confirm-password" required>
                                <button type="button" class="password-toggle" id="toggle-confirm-password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group checkbox-group">
                            <label>
                                <input type="checkbox" required>
                                <span>Tôi đồng ý với <a href="#">Điều khoản sử dụng</a> và <a href="#">Chính sách bảo mật</a></span>
                            </label>
                        </div>
                        <div class="form-group checkbox-group">
                            <label>
                                <input type="checkbox">
                                <span>Nhận thông báo về ưu đãi và tin tức từ TripAI</span>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-large">
                            <i class="fas fa-user-plus"></i> Đăng ký
                        </button>
                        <div class="divider">
                            <span>hoặc</span>
                        </div>
                        <div class="social-login">
                            <a href="<?php echo SITE_URL; ?>/user/googleLogin" class="btn-social google" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fab fa-google"></i> Đăng ký với Google
                            </a>
                            <button type="button" class="btn-social facebook" disabled style="opacity: 0.6; cursor: not-allowed;">
                                <i class="fab fa-facebook"></i> Đăng ký với Facebook
                            </button>
                        </div>
                        <div class="auth-footer">
                            <p>Đã có tài khoản? <a href="<?php echo SITE_URL; ?>/user/login">Đăng nhập ngay</a></p>
                        </div>
                    </form>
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

<script>
// Toggle password visibility
document.getElementById('toggle-password').addEventListener('click', function() {
    const passwordField = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

document.getElementById('toggle-confirm-password').addEventListener('click', function() {
    const passwordField = document.getElementById('confirm-password');
    const icon = this.querySelector('i');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

// Password confirmation validation
document.getElementById('confirm-password').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (confirmPassword && password !== confirmPassword) {
        this.setCustomValidity('Mật khẩu xác nhận không khớp!');
        this.style.borderColor = '#dc2626';
    } else {
        this.setCustomValidity('');
        this.style.borderColor = '';
    }
});
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
