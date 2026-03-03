<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Login Section -->
    <section class="auth-section">
        <div class="container">
            <div class="auth-wrapper">
                <div class="auth-image">
                    <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Login">
                    <div class="auth-image-overlay">
                        <h2>Chào mừng trở lại!</h2>
                        <p>Đăng nhập để tiếp tục khám phá thế giới với TripAI</p>
                    </div>
                </div>
                <div class="auth-form-wrapper">
                    <div class="auth-header">
                        <h1>Đăng nhập</h1>
                        <p>Nhập thông tin đăng nhập của bạn</p>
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
                    <form class="auth-form" id="login-form" method="POST" action="<?php echo SITE_URL; ?>/user/login">
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" name="email" placeholder="Nhập email của bạn" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Mật khẩu</label>
                            <div class="password-input">
                                <input type="password" name="password" placeholder="Nhập mật khẩu" id="password" required>
                                <button type="button" class="password-toggle" id="toggle-password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox">
                                <span>Ghi nhớ đăng nhập</span>
                            </label>
                            <a href="#" class="forgot-password">Quên mật khẩu?</a>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-large">
                            <i class="fas fa-sign-in-alt"></i> Đăng nhập
                        </button>
                        <div class="divider">
                            <span>hoặc</span>
                        </div>
                        <div class="social-login">
                            <a href="<?php echo SITE_URL; ?>/user/googleLogin" class="btn-social google" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fab fa-google"></i> Đăng nhập với Google
                            </a>
                            <button type="button" class="btn-social facebook" disabled style="opacity: 0.6; cursor: not-allowed;">
                                <i class="fab fa-facebook"></i> Đăng nhập với Facebook
                            </button>
                            <button type="button" id="metamask-login-btn" class="btn-social metamask" style="background: linear-gradient(135deg, #f6851b 0%, #e2761b 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; width: 100%; margin-top: 0.5rem; transition: all 0.3s;">
                                <i class="fab fa-ethereum"></i> Đăng nhập với MetaMask
                            </button>
                        </div>
                        <div class="auth-footer">
                            <p>Chưa có tài khoản? <a href="<?php echo SITE_URL; ?>/user/register">Đăng ký ngay</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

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

// MetaMask login button - Đảm bảo function được định nghĩa sau khi DOM ready
(function() {
    function handleMetaMaskLogin(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        // Kiểm tra xem function đã được load chưa
        const func = window.loginWithMetaMask;
        
        if (typeof func === 'function') {
            func();
        } else {
            // Nếu chưa load, đợi script load xong
            console.log('Waiting for MetaMask script to load...');
            let retries = 0;
            const checkFunction = setInterval(function() {
                retries++;
                const checkFunc = window.loginWithMetaMask;
                if (typeof checkFunc === 'function') {
                    clearInterval(checkFunction);
                    console.log('MetaMask script loaded, calling function...');
                    checkFunc();
                } else if (retries > 50) {
                    clearInterval(checkFunction);
                    alert('MetaMask script chưa được load. Vui lòng:\n1. Refresh trang (Ctrl+F5)\n2. Kiểm tra Console (F12) để xem lỗi\n3. Kiểm tra file metamask.js có được load không');
                    console.error('loginWithMetaMask function not found after 5 seconds');
                    console.log('Available functions:', Object.keys(window).filter(k => k.includes('Meta') || k.includes('login')));
                }
            }, 100);
        }
    }
    
    function initMetaMaskLogin() {
        const metamaskBtn = document.getElementById('metamask-login-btn');
        if (metamaskBtn && !metamaskBtn.hasAttribute('data-listener-added')) {
            metamaskBtn.setAttribute('data-listener-added', 'true');
            metamaskBtn.addEventListener('click', handleMetaMaskLogin);
            
            // Đảm bảo không có onclick inline nào
            metamaskBtn.removeAttribute('onclick');
        }
    }

    // Chạy khi DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMetaMaskLogin);
    } else {
        // DOM đã ready
        initMetaMaskLogin();
    }

    // Chạy lại khi window load (đảm bảo script đã load)
    window.addEventListener('load', function() {
        setTimeout(initMetaMaskLogin, 500);
    });
    
    // Chạy lại sau 1 giây nữa (đảm bảo script đã load)
    setTimeout(initMetaMaskLogin, 1000);
    
    // Expose function globally để có thể gọi từ bất kỳ đâu
    window.handleMetaMaskLogin = handleMetaMaskLogin;
})();
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
