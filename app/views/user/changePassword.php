<?php require_once APP_PATH . 'views/layouts/user_header.php'; ?>

<!-- Change Password Section -->
<section class="section" style="padding: 120px 0; background: white;">
    <div class="container">
        <div style="max-width: 500px; margin: 0 auto;">
            <div style="background: var(--light-color); padding: 3rem; border-radius: 20px; box-shadow: var(--shadow-lg); border: 1px solid var(--border-color);">
                
                <!-- Header -->
                <div style="text-align: center; margin-bottom: 2rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-key" style="font-size: 2rem; color: white;"></i>
                    </div>
                    <h1 style="font-size: 2rem; color: var(--dark-color); margin-bottom: 0.5rem;">Đổi mật khẩu</h1>
                    <p style="color: var(--text-color);">Bảo mật tài khoản của bạn</p>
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

                <!-- Change Password Form -->
                <form method="POST" action="<?php echo SITE_URL; ?>/user/changePassword">
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label for="current_password" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--dark-color);">
                            <i class="fas fa-lock"></i> Mật khẩu hiện tại
                        </label>
                        <div style="position: relative;">
                            <input type="password" id="current_password" name="current_password" class="form-control" 
                                   placeholder="Nhập mật khẩu hiện tại" required
                                   style="padding: 1rem; padding-right: 3rem; border-radius: 12px; border: 2px solid var(--border-color); font-size: 1rem;">
                            <button type="button" onclick="togglePassword('current_password')" 
                                    style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-color); cursor: pointer;">
                                <i class="fas fa-eye" id="toggleIcon1"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label for="new_password" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--dark-color);">
                            <i class="fas fa-lock"></i> Mật khẩu mới
                        </label>
                        <div style="position: relative;">
                            <input type="password" id="new_password" name="new_password" class="form-control" 
                                   placeholder="Nhập mật khẩu mới" required
                                   style="padding: 1rem; padding-right: 3rem; border-radius: 12px; border: 2px solid var(--border-color); font-size: 1rem;">
                            <button type="button" onclick="togglePassword('new_password')" 
                                    style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-color); cursor: pointer;">
                                <i class="fas fa-eye" id="toggleIcon2"></i>
                            </button>
                        </div>
                        <small style="color: var(--text-color); font-size: 0.875rem;">Tối thiểu 6 ký tự</small>
                    </div>

                    <div class="form-group" style="margin-bottom: 2rem;">
                        <label for="confirm_password" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--dark-color);">
                            <i class="fas fa-lock"></i> Xác nhận mật khẩu mới
                        </label>
                        <div style="position: relative;">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                                   placeholder="Nhập lại mật khẩu mới" required
                                   style="padding: 1rem; padding-right: 3rem; border-radius: 12px; border: 2px solid var(--border-color); font-size: 1rem;">
                            <button type="button" onclick="togglePassword('confirm_password')" 
                                    style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-color); cursor: pointer;">
                                <i class="fas fa-eye" id="toggleIcon3"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" 
                            style="width: 100%; padding: 1rem; font-size: 1.1rem; border-radius: 12px; margin-bottom: 1.5rem;">
                        <i class="fas fa-save"></i> Đổi mật khẩu
                    </button>

                    <div style="text-align: center;">
                        <a href="<?php echo SITE_URL; ?>/user/profile" 
                           style="color: var(--primary-color); text-decoration: none; font-weight: 600;">
                            <i class="fas fa-arrow-left"></i> Quay lại profile
                        </a>
                    </div>
                </form>

                <!-- Security Tips -->
                <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--border-color);">
                    <h4 style="text-align: center; margin-bottom: 1rem; color: var(--dark-color);">Mẹo bảo mật:</h4>
                    <ul style="color: var(--text-color); font-size: 0.9rem; line-height: 1.6;">
                        <li>Sử dụng mật khẩu có ít nhất 8 ký tự</li>
                        <li>Kết hợp chữ hoa, chữ thường, số và ký tự đặc biệt</li>
                        <li>Không sử dụng thông tin cá nhân trong mật khẩu</li>
                        <li>Đổi mật khẩu định kỳ để bảo mật tài khoản</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function togglePassword(fieldId) {
    const passwordField = document.getElementById(fieldId);
    const toggleIcon = document.getElementById('toggleIcon' + (fieldId === 'current_password' ? '1' : fieldId === 'new_password' ? '2' : '3'));
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

// Password validation
document.getElementById('confirm_password').addEventListener('input', function() {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = this.value;
    
    if (newPassword !== confirmPassword) {
        this.style.borderColor = 'var(--danger-color)';
    } else {
        this.style.borderColor = 'var(--success-color)';
    }
});

// Auto-focus vào current password field
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('current_password').focus();
});
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
