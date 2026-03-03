<?php 
$page_title = 'Tạo tài khoản mới';
require_once APP_PATH . 'views/layouts/admin_header.php'; 
?>

<div style="max-width: 800px; margin: 0 auto;">
    <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 2rem;">
            <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                <i class="fas fa-user-plus" style="color: #3b82f6; margin-right: 0.5rem;"></i> Tạo tài khoản mới
            </h2>
            <p style="color: #64748b;">Tạo tài khoản cho user, guide, hotel owner hoặc admin mới</p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success" style="background: #d1fae5; color: #059669; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #059669;">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo SITE_URL; ?>/admin/createUser">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-user" style="color: #3b82f6; margin-right: 0.5rem;"></i> Họ và tên <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="name" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;"
                           placeholder="Nhập họ và tên"
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-envelope" style="color: #3b82f6; margin-right: 0.5rem;"></i> Email <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="email" name="email" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;"
                           placeholder="Nhập email"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-lock" style="color: #3b82f6; margin-right: 0.5rem;"></i> Mật khẩu <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="password" name="password" id="password" required minlength="6"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;"
                           placeholder="Tối thiểu 6 ký tự">
                    <small style="color: #64748b; font-size: 0.875rem;">Tối thiểu 6 ký tự</small>
                </div>

                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-lock" style="color: #3b82f6; margin-right: 0.5rem;"></i> Xác nhận mật khẩu <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="password" name="confirm_password" id="confirm_password" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;"
                           placeholder="Nhập lại mật khẩu">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-phone" style="color: #3b82f6; margin-right: 0.5rem;"></i> Số điện thoại
                    </label>
                    <input type="tel" name="phone"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;"
                           placeholder="Nhập số điện thoại"
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-user-tag" style="color: #3b82f6; margin-right: 0.5rem;"></i> Role <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="role" required
                            style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;">
                        <option value="user" <?php echo (isset($_POST['role']) && $_POST['role'] === 'user') ? 'selected' : ''; ?>>User</option>
                        <option value="guide" <?php echo (isset($_POST['role']) && $_POST['role'] === 'guide') ? 'selected' : ''; ?>>Guide</option>
                        <option value="hotel_owner" <?php echo (isset($_POST['role']) && $_POST['role'] === 'hotel_owner') ? 'selected' : ''; ?>>Hotel Owner</option>
                        <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-map-marker-alt" style="color: #3b82f6; margin-right: 0.5rem;"></i> Địa chỉ
                </label>
                <textarea name="address" rows="3"
                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical; transition: border-color 0.3s;"
                          placeholder="Nhập địa chỉ"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-toggle-on" style="color: #3b82f6; margin-right: 0.5rem;"></i> Trạng thái <span style="color: #dc2626;">*</span>
                </label>
                <select name="status" required
                        style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;">
                    <option value="active" <?php echo (!isset($_POST['status']) || $_POST['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo (isset($_POST['status']) && $_POST['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: end;">
                <a href="<?php echo SITE_URL; ?>/admin/users" style="background: #64748b; color: white; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-times"></i> Hủy
                </a>
                <button type="submit" style="background: #3b82f6; color: white; padding: 0.875rem 2rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-check"></i> Tạo tài khoản
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Password confirmation validation
document.getElementById('confirm_password').addEventListener('input', function() {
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

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

