<?php 
$page_title = 'Chi tiết Booking';
require_once APP_PATH . 'views/layouts/hotel_owner_header.php'; 
?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
        <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
            <i class="fas fa-calendar-check" style="color: #0ea5e9; margin-right: 0.5rem;"></i> Chi tiết Booking #<?php echo $booking->id; ?>
        </h2>
        <p style="color: #64748b;">Ngày đặt: <?php echo date('d/m/Y H:i', strtotime($booking->created_at)); ?></p>
    </div>
    <a href="<?php echo SITE_URL; ?>/hotelOwner/bookings" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
    <!-- Thông tin Booking -->
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
            <i class="fas fa-info-circle" style="color: #0ea5e9; margin-right: 0.5rem;"></i> Thông tin Booking
        </h3>
        
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">ID Booking</label>
                <div style="color: #1e293b; font-weight: 600; font-size: 1.125rem;">#<?php echo $booking->id; ?></div>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Trạng thái duyệt (Hotel Owner)</label>
                <?php
                $statusColors = [
                    'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chờ duyệt'],
                    'approved' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã duyệt'],
                    'rejected' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Bị từ chối']
                ];
                $status = $booking->owner_approval_status ?? 'pending';
                $color = $statusColors[$status] ?? $statusColors['pending'];
                ?>
                <span style="background: <?php echo $color['bg']; ?>; color: <?php echo $color['text']; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem; white-space: nowrap; display: inline-block;">
                    <?php echo $color['label']; ?>
                </span>
                <?php if ($status === 'approved'): ?>
                    <br><small style="color: #64748b; font-size: 0.75rem; margin-top: 0.25rem; display: block;">(Đang chờ admin duyệt)</small>
                <?php endif; ?>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Trạng thái Booking</label>
                <?php
                $bookingStatusColors = [
                    'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chờ duyệt'],
                    'confirmed' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã xác nhận'],
                    'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Đã hủy']
                ];
                $bookingStatus = $booking->booking_status ?? 'pending';
                $bColor = $bookingStatusColors[$bookingStatus] ?? $bookingStatusColors['pending'];
                ?>
                <span style="background: <?php echo $bColor['bg']; ?>; color: <?php echo $bColor['text']; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem; white-space: nowrap; display: inline-block;">
                    <?php echo $bColor['label']; ?>
                </span>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Check-in</label>
                <div style="color: #1e293b; font-weight: 600;"><?php echo date('d/m/Y', strtotime($booking->checkin_date)); ?></div>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Check-out</label>
                <div style="color: #1e293b; font-weight: 600;"><?php echo date('d/m/Y', strtotime($booking->checkout_date)); ?></div>
            </div>
            
            <?php 
            $checkInDate = new DateTime($booking->checkin_date);
            $checkOutDate = new DateTime($booking->checkout_date);
            $nights = $checkInDate->diff($checkOutDate)->days;
            if ($nights > 0):
            ?>
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Số đêm</label>
                <div style="color: #0ea5e9; font-weight: 600;"><?php echo $nights; ?> đêm</div>
            </div>
            <?php endif; ?>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Số phòng</label>
                <div style="color: #1e293b; font-weight: 600;"><?php echo $booking->rooms; ?> phòng</div>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Số khách</label>
                <div style="color: #1e293b; font-weight: 600;"><?php echo $booking->guests; ?> người</div>
            </div>
            
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Tổng tiền</label>
                <div style="color: #dc2626; font-weight: 700; font-size: 1.5rem;">
                    <?php echo number_format($booking->total_price ?? 0); ?> VNĐ
                </div>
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
            
            <?php if (!empty($booking->message)): ?>
            <div>
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Ghi chú</label>
                <div style="color: #1e293b; background: #f8f9fa; padding: 1rem; border-radius: 8px; white-space: pre-wrap;"><?php echo htmlspecialchars($booking->message); ?></div>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if ($booking->owner_approval_status === 'pending'): ?>
        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e2e8f0;">
            <div style="display: flex; gap: 1rem;">
                <form method="POST" action="<?php echo SITE_URL; ?>/hotelOwner/approveBooking/<?php echo $booking->id; ?>" style="flex: 1;">
                    <button type="submit" onclick="return confirm('Bạn có chắc muốn duyệt booking này?');"
                            style="width: 100%; background: #10b981; color: white; padding: 0.875rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                        <i class="fas fa-check"></i> Duyệt booking
                    </button>
                </form>
                <form method="POST" action="<?php echo SITE_URL; ?>/hotelOwner/rejectBooking/<?php echo $booking->id; ?>" style="flex: 1;">
                    <button type="submit" onclick="return confirm('Bạn có chắc muốn từ chối booking này?');"
                            style="width: 100%; background: #dc2626; color: white; padding: 0.875rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                        <i class="fas fa-times"></i> Từ chối booking
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Thông tin Khách hàng -->
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
            <i class="fas fa-user" style="color: #0ea5e9; margin-right: 0.5rem;"></i> Thông tin Khách hàng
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

<!-- Thông tin Hotel và Room -->
<?php if ($hotel): ?>
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
        <i class="fas fa-bed" style="color: #0ea5e9; margin-right: 0.5rem;"></i> Thông tin Khách sạn
    </h3>
    
    <div style="display: grid; grid-template-columns: 200px 1fr; gap: 2rem;">
        <?php if (!empty($hotel->image)): ?>
        <div>
            <?php
            $imageUrl = '';
            if (strpos($hotel->image, 'http') === 0) {
                $imageUrl = $hotel->image;
            } elseif (strpos($hotel->image, 'public/') === 0) {
                $imageUrl = SITE_URL . '/' . $hotel->image;
            } else {
                $imageUrl = SITE_URL . '/public/images/hotels/' . $hotel->image;
            }
            ?>
            <img src="<?php echo htmlspecialchars($imageUrl); ?>" 
                 alt="<?php echo htmlspecialchars($hotel->name); ?>" 
                 style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;">
        </div>
        <?php endif; ?>
        
        <div>
            <h4 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                <?php echo htmlspecialchars($hotel->name); ?>
            </h4>
            <p style="color: #64748b; margin-bottom: 1rem;"><?php echo htmlspecialchars($hotel->address ?? ''); ?></p>
            
            <?php if (!empty($booking->room_name)): ?>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem; font-weight: 600;">Loại phòng</label>
                <div style="color: #1e293b; font-weight: 600; font-size: 1.125rem;">
                    <?php echo htmlspecialchars($booking->room_name); ?>
                </div>
            </div>
            <?php endif; ?>
            
            <div style="margin-top: 1rem;">
                <a href="<?php echo SITE_URL; ?>/hotel/detail/<?php echo $hotel->id; ?>" target="_blank" 
                   style="background: #10b981; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-external-link-alt"></i> Xem khách sạn trên website
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once APP_PATH . 'views/layouts/hotel_owner_footer.php'; ?>

