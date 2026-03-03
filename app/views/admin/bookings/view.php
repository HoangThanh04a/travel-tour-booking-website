<?php 
$page_title = 'Chi tiết Booking';
require_once APP_PATH . 'views/layouts/admin_header.php'; 
?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
        <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
            <i class="fas fa-calendar-check" style="color: #10b981; margin-right: 0.5rem;"></i> Chi tiết Booking #<?php echo $booking->id; ?>
        </h2>
        <p style="color: #64748b;">Ngày đặt: <?php echo date('d/m/Y H:i', strtotime($booking->created_at)); ?></p>
    </div>
    <a href="<?php echo SITE_URL; ?>/admin/bookings" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
    <!-- Thông tin Booking -->
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
            <i class="fas fa-info-circle" style="color: #3b82f6; margin-right: 0.5rem;"></i> Thông tin Booking
        </h3>
        
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">ID Booking</label>
                <div style="color: #1e293b; font-weight: 600; font-size: 1.125rem;">#<?php echo $booking->id; ?></div>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Trạng thái</label>
                <?php
                $statusColors = [
                    'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chờ duyệt'],
                    'confirmed' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã xác nhận'],
                    'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Đã hủy']
                ];
                $status = $booking->booking_status ?? 'pending';
                $color = $statusColors[$status] ?? $statusColors['pending'];
                ?>
                <span style="background: <?php echo $color['bg']; ?>; color: <?php echo $color['text']; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem; white-space: nowrap; display: inline-block;">
                    <?php echo $color['label']; ?>
                </span>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Thanh toán</label>
                <?php
                $paymentColors = [
                    'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chưa thanh toán'],
                    'paid' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã thanh toán'],
                    'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Đã hủy']
                ];
                $payment = $booking->payment_status ?? 'pending';
                $pColor = $paymentColors[$payment] ?? $paymentColors['pending'];
                ?>
                <span style="background: <?php echo $pColor['bg']; ?>; color: <?php echo $pColor['text']; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem; white-space: nowrap; display: inline-block;">
                    <?php echo $pColor['label']; ?>
                </span>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Ngày tour</label>
                <div style="color: #1e293b; font-weight: 600;"><?php echo date('d/m/Y', strtotime($booking->tour_date)); ?></div>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Số người</label>
                <div style="color: #1e293b; font-weight: 600;">
                    <?php echo $booking->adults; ?> người lớn
                    <?php if ($booking->children > 0): ?>
                        <br><?php echo $booking->children; ?> trẻ em
                    <?php endif; ?>
                </div>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Tổng tiền</label>
                <div style="color: #dc2626; font-weight: 700; font-size: 1.5rem;">
                    <?php echo number_format($booking->total_price ?? 0); ?> VNĐ
                </div>
            </div>
            
            <?php if (!empty($booking->message)): ?>
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Ghi chú</label>
                <div style="color: #1e293b; background: #f8f9fa; padding: 1rem; border-radius: 8px; white-space: pre-wrap;"><?php echo htmlspecialchars($booking->message); ?></div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Thông tin Khách hàng -->
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
            <i class="fas fa-user" style="color: #3b82f6; margin-right: 0.5rem;"></i> Thông tin Khách hàng
        </h3>
        
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Tên</label>
                <div style="color: #1e293b; font-weight: 600; font-size: 1.125rem;"><?php echo htmlspecialchars($booking->name); ?></div>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Email</label>
                <div style="color: #1e293b;">
                    <i class="fas fa-envelope" style="color: #64748b; margin-right: 0.5rem;"></i>
                    <?php echo htmlspecialchars($booking->email); ?>
                </div>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Số điện thoại</label>
                <div style="color: #1e293b;">
                    <i class="fas fa-phone" style="color: #64748b; margin-right: 0.5rem;"></i>
                    <?php echo htmlspecialchars($booking->phone); ?>
                </div>
            </div>
            
            <?php if (!empty($booking->user_name)): ?>
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Tài khoản</label>
                <div style="color: #1e293b;">
                    <i class="fas fa-user-circle" style="color: #64748b; margin-right: 0.5rem;"></i>
                    <?php echo htmlspecialchars($booking->user_name); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Thông tin Tour -->
<?php if ($tour): ?>
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
        <i class="fas fa-plane" style="color: #3b82f6; margin-right: 0.5rem;"></i> Thông tin Tour
    </h3>
    
    <div style="display: grid; grid-template-columns: 200px 1fr; gap: 2rem;">
        <?php if (!empty($tour->image)): ?>
        <div>
            <?php
            $imageUrl = '';
            if (strpos($tour->image, 'http') === 0) {
                $imageUrl = $tour->image;
            } elseif (strpos($tour->image, 'public/') === 0) {
                $imageUrl = SITE_URL . '/' . $tour->image;
            } else {
                $imageUrl = SITE_URL . '/public/images/tours/' . $tour->image;
            }
            ?>
            <img src="<?php echo htmlspecialchars($imageUrl); ?>" 
                 alt="<?php echo htmlspecialchars($tour->name); ?>" 
                 style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;">
        </div>
        <?php endif; ?>
        
        <div>
            <h4 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                <?php echo htmlspecialchars($tour->name); ?>
            </h4>
            <p style="color: #64748b; margin-bottom: 1rem;"><?php echo htmlspecialchars($tour->description ?? ''); ?></p>
            
            <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                <div>
                    <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Giá tour</label>
                    <div style="color: #dc2626; font-weight: 700; font-size: 1.125rem;">
                        <?php echo number_format($tour->price ?? 0); ?> VNĐ/người
                    </div>
                </div>
                
                <?php if (!empty($tour->guide_name)): ?>
                <div>
                    <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Hướng dẫn viên</label>
                    <div style="color: #1e293b; font-weight: 600;">
                        <i class="fas fa-user-tie" style="color: #64748b; margin-right: 0.5rem;"></i>
                        <?php echo htmlspecialchars($tour->guide_name); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div style="margin-top: 1rem;">
                <a href="<?php echo SITE_URL; ?>/tour/detail/<?php echo $tour->id; ?>" target="_blank" 
                   style="background: #10b981; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-external-link-alt"></i> Xem tour trên website
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

