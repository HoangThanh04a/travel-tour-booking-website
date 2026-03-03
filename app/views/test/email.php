<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<div class="container" style="max-width: 800px; margin: 2rem auto; padding: 2rem;">
    <h1 style="margin-bottom: 2rem;">Test Gửi Email</h1>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success" style="padding: 1rem; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger" style="padding: 1rem; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <div class="card" style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <form method="POST" action="<?php echo SITE_URL; ?>/test/email">
            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email nhận:</label>
                <input type="email" id="email" name="email" required 
                       placeholder="your-email@example.com" 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
                       value="<?php echo $_POST['email'] ?? ''; ?>">
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label for="type" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Loại email:</label>
                <select id="type" name="type" 
                        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
                    <option value="test">Email Test Đơn Giản</option>
                    <option value="booking">Email Xác Nhận Đặt Tour</option>
                    <option value="payment">Email Thanh Toán Thành Công</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary" 
                    style="padding: 0.75rem 2rem; background: #007bff; color: white; border: none; border-radius: 4px; font-size: 1rem; cursor: pointer;">
                Gửi Email Test
            </button>
        </form>
    </div>
    
    <div class="info-box" style="margin-top: 2rem; padding: 1.5rem; background: #f8f9fa; border-left: 4px solid #007bff; border-radius: 4px;">
        <h3 style="margin-top: 0;">Thông tin cấu hình hiện tại:</h3>
        <ul style="list-style: none; padding: 0;">
            <li style="margin-bottom: 0.5rem;"><strong>From Email:</strong> <?php echo defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : (getenv('SMTP_FROM_EMAIL') ?: 'noreply@tripai.com'); ?></li>
            <li style="margin-bottom: 0.5rem;"><strong>From Name:</strong> <?php echo defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : (getenv('SMTP_FROM_NAME') ?: APP_NAME); ?></li>
            <li style="margin-bottom: 0.5rem;"><strong>Mail function:</strong> <?php echo function_exists('mail') ? '✅ Available' : '❌ Not Available'; ?></li>
            <li style="margin-bottom: 0.5rem;"><strong>PHP Version:</strong> <?php echo phpversion(); ?></li>
        </ul>
        
        <div style="margin-top: 1rem; padding: 1rem; background: #fff3cd; border-radius: 4px;">
            <strong>Lưu ý:</strong>
            <ul style="margin-top: 0.5rem; padding-left: 1.5rem;">
                <li>Kiểm tra log trong <code>error_log</code> để xem chi tiết lỗi (nếu có)</li>
                <li>Trên Windows/XAMPP, cần cấu hình SMTP trong file <code>php.ini</code></li>
                <li>Email có thể bị vào thư mục Spam</li>
                <li>Nếu mail() function không available, cần cài đặt mail server hoặc sử dụng PHPMailer</li>
            </ul>
        </div>
    </div>
    
    <div style="margin-top: 2rem;">
        <h3>Kiểm tra Log:</h3>
        <p>Xem log trong file error_log của XAMPP để biết chi tiết:</p>
        <ul>
            <li>Windows: <code>C:\xampp\apache\logs\error.log</code> hoặc <code>C:\xampp\php\logs\php_error_log</code></li>
            <li>Hoặc kiểm tra trong PHP error_log được cấu hình trong <code>php.ini</code></li>
        </ul>
    </div>
</div>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

