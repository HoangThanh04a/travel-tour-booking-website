<?php require_once APP_PATH . 'views/layouts/admin_header.php'; ?>

<div style="background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="color: #1e293b; font-weight: 700; font-size: 1.75rem;">
            <i class="fas fa-bed"></i> Chi tiết Đặt Khách Sạn #<?php echo $booking->id; ?>
        </h2>
        <a href="<?php echo SITE_URL; ?>/admin/hotelBookings" 
           style="background: #f3f4f6; color: #1e293b; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;"
           onmouseover="this.style.background='#e2e8f0';"
           onmouseout="this.style.background='#f3f4f6';">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <!-- Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid #10b981;">
            <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid #dc2626;">
            <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
        <!-- Booking Info -->
        <div style="background: #f8f9fa; border-radius: 12px; padding: 1.5rem;">
            <h3 style="color: #1e293b; font-weight: 700; font-size: 1.25rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-receipt" style="color: #dc2626;"></i> Thông tin đặt phòng
            </h3>
            
            <div style="display: grid; gap: 1rem;">
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Mã đặt phòng:</span>
                    <span style="color: #1e293b; font-weight: 700;">#<?php echo $booking->id; ?></span>
                </div>
                
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Khách sạn:</span>
                    <span style="color: #1e293b; font-weight: 600; text-align: right;">
                        <?php echo htmlspecialchars($booking->hotel_name ?? 'N/A'); ?>
                    </span>
                </div>
                
                <?php if (!empty($booking->room_name)): ?>
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Loại phòng:</span>
                    <span style="color: #1e293b; font-weight: 600; text-align: right;">
                        <?php echo htmlspecialchars($booking->room_name); ?>
                    </span>
                </div>
                <?php endif; ?>
                
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Check-in:</span>
                    <span style="color: #1e293b; font-weight: 600;">
                        <?php echo date('d/m/Y', strtotime($booking->checkin_date)); ?>
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Check-out:</span>
                    <span style="color: #1e293b; font-weight: 600;">
                        <?php echo date('d/m/Y', strtotime($booking->checkout_date)); ?>
                    </span>
                </div>
                
                <?php 
                $checkInDate = new DateTime($booking->checkin_date);
                $checkOutDate = new DateTime($booking->checkout_date);
                $nights = $checkInDate->diff($checkOutDate)->days;
                if ($nights > 0):
                ?>
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Số đêm:</span>
                    <span style="color: #1e293b; font-weight: 600;"><?php echo $nights; ?> đêm</span>
                </div>
                <?php endif; ?>
                
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Số phòng:</span>
                    <span style="color: #1e293b; font-weight: 600;"><?php echo $booking->rooms; ?> phòng</span>
                </div>
                
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Số khách:</span>
                    <span style="color: #1e293b; font-weight: 600;"><?php echo $booking->guests; ?> người</span>
                </div>
                
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Tổng tiền:</span>
                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                        <?php echo number_format($booking->total_price ?? 0, 0, ',', '.'); ?> đ
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Trạng thái:</span>
                    <?php
                    $statusColors = [
                        'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chờ duyệt'],
                        'confirmed' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã xác nhận'],
                        'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Đã hủy']
                    ];
                    $status = $booking->booking_status ?? 'pending';
                    $color = $statusColors[$status] ?? $statusColors['pending'];
                    ?>
                    <span style="background: <?php echo $color['bg']; ?>; color: <?php echo $color['text']; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                        <?php echo $color['label']; ?>
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Thanh toán:</span>
                    <?php
                    $paymentColors = [
                        'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chưa thanh toán'],
                        'paid' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã thanh toán'],
                        'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Đã hủy']
                    ];
                    $payment = $booking->payment_status ?? 'pending';
                    $pColor = $paymentColors[$payment] ?? $paymentColors['pending'];
                    ?>
                    <span style="background: <?php echo $pColor['bg']; ?>; color: <?php echo $pColor['text']; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                        <?php echo $pColor['label']; ?>
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b; font-weight: 600;">Ngày đặt:</span>
                    <span style="color: #1e293b; font-weight: 600;">
                        <?php echo date('d/m/Y H:i', strtotime($booking->created_at)); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <div style="background: #f8f9fa; border-radius: 12px; padding: 1.5rem;">
            <h3 style="color: #1e293b; font-weight: 700; font-size: 1.25rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-user" style="color: #dc2626;"></i> Thông tin khách hàng
            </h3>
            
            <div style="display: grid; gap: 1rem;">
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Họ và tên:</span>
                    <span style="color: #1e293b; font-weight: 600; text-align: right;">
                        <?php echo htmlspecialchars($booking->name); ?>
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Email:</span>
                    <span style="color: #1e293b; font-weight: 600; text-align: right;">
                        <?php echo htmlspecialchars($booking->email); ?>
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Số điện thoại:</span>
                    <span style="color: #1e293b; font-weight: 600; text-align: right;">
                        <?php echo htmlspecialchars($booking->phone); ?>
                    </span>
                </div>
                
                <?php if (!empty($booking->user_name)): ?>
                <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #64748b; font-weight: 600;">Tài khoản:</span>
                    <span style="color: #1e293b; font-weight: 600; text-align: right;">
                        <?php echo htmlspecialchars($booking->user_name); ?>
                    </span>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($booking->message)): ?>
                <div style="padding-top: 1rem;">
                    <div style="color: #64748b; font-weight: 600; margin-bottom: 0.5rem;">Ghi chú:</div>
                    <div style="color: #1e293b; background: white; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <?php echo nl2br(htmlspecialchars($booking->message)); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div style="background: #f8f9fa; border-radius: 12px; padding: 1.5rem; margin-top: 2rem;">
        <h3 style="color: #1e293b; font-weight: 700; font-size: 1.25rem; margin-bottom: 1.5rem;">
            <i class="fas fa-cog" style="color: #dc2626;"></i> Thao tác
        </h3>
        
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <?php if ($status === 'pending'): ?>
                <form method="POST" action="<?php echo SITE_URL; ?>/admin/approveHotelBooking" style="display: inline;">
                    <input type="hidden" name="id" value="<?php echo $booking->id; ?>">
                    <button type="submit" 
                            onclick="return confirm('Bạn có chắc muốn duyệt booking này?');"
                            style="background: #10b981; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;"
                            onmouseover="this.style.background='#059669';"
                            onmouseout="this.style.background='#10b981';">
                        <i class="fas fa-check-circle"></i> Duyệt booking
                    </button>
                </form>
                
                <form method="POST" action="<?php echo SITE_URL; ?>/admin/rejectHotelBooking" style="display: inline;">
                    <input type="hidden" name="id" value="<?php echo $booking->id; ?>">
                    <button type="submit" 
                            onclick="return confirm('Bạn có chắc muốn từ chối booking này? Hệ thống sẽ tự động hoàn tiền cho khách hàng.');"
                            style="background: #dc2626; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;"
                            onmouseover="this.style.background='#b91c1c';"
                            onmouseout="this.style.background='#dc2626';">
                        <i class="fas fa-times-circle"></i> Từ chối booking
                    </button>
                </form>
            <?php endif; ?>
            
            <a href="<?php echo SITE_URL; ?>/hotel/detail/<?php echo $booking->hotel_id; ?>" 
               target="_blank"
               style="background: #3b82f6; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;"
               onmouseover="this.style.background='#2563eb';"
               onmouseout="this.style.background='#3b82f6';">
                <i class="fas fa-eye"></i> Xem khách sạn
            </a>
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

