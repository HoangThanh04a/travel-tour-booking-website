<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<section class="section" style="padding: 80px 0; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <!-- Success Message -->
            <div style="background: white; border-radius: 20px; padding: 3rem; box-shadow: 0 10px 40px rgba(0,0,0,0.1); text-align: center;">
                <div style="width: 100px; height: 100px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem;">
                    <i class="fas fa-check-circle" style="font-size: 4rem; color: #10b981;"></i>
                </div>
                
                <h1 style="color: #1e293b; font-weight: 700; font-size: 2rem; margin-bottom: 1rem;">
                    Đặt phòng thành công!
                </h1>
                
                <p style="color: #64748b; font-size: 1.125rem; margin-bottom: 2rem; line-height: 1.6;">
                    Cảm ơn bạn đã đặt phòng với TripAI! Chúng tôi đã nhận được thanh toán của bạn.
                </p>

                <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; text-align: left;">
                    <p style="color: #92400e; font-weight: 600; margin: 0; font-size: 1rem;">
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                        Đơn hàng của bạn đang chờ được xác nhận. Chúng tôi sẽ gửi email khi phòng được duyệt.
                    </p>
                </div>

                <?php if ($booking): ?>
                <!-- Blockchain Invoice Info -->
                <?php if (isset($_SESSION['invoice_hash']) || isset($_SESSION['invoice_number'])): ?>
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem; color: white;">
                    <h3 style="color: white; font-weight: 700; margin-bottom: 1rem; font-size: 1.125rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-link"></i>
                        Hóa đơn điện tử Blockchain
                    </h3>
                    <?php if (isset($_SESSION['invoice_number'])): ?>
                    <div style="margin-bottom: 0.75rem;">
                        <span style="opacity: 0.9; font-size: 0.875rem;">Số hóa đơn:</span>
                        <span style="font-weight: 600; font-size: 1rem; margin-left: 0.5rem;"><?php echo htmlspecialchars($_SESSION['invoice_number']); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['invoice_hash'])): ?>
                    <div style="margin-bottom: 0.75rem;">
                        <span style="opacity: 0.9; font-size: 0.875rem;">Transaction Hash:</span>
                        <span style="font-family: monospace; font-size: 0.75rem; word-break: break-all; display: block; margin-top: 0.25rem; background: rgba(255,255,255,0.2); padding: 0.5rem; border-radius: 4px;">
                            <?php echo htmlspecialchars($_SESSION['invoice_hash']); ?>
                        </span>
                    </div>
                    <?php endif; ?>
                    <div style="font-size: 0.875rem; opacity: 0.9; margin-top: 0.75rem;">
                        <i class="fas fa-shield-alt" style="margin-right: 0.5rem;"></i>
                        Hóa đơn đã được lưu trữ trên Blockchain và không thể thay đổi
                    </div>
                </div>
                <?php 
                    unset($_SESSION['invoice_hash']);
                    unset($_SESSION['invoice_number']);
                endif; ?>
                
                <!-- Booking Info -->
                <div style="background: #f8f9fa; border-radius: 12px; padding: 2rem; margin-bottom: 2rem; text-align: left;">
                    <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem; font-size: 1.25rem;">
                        <i class="fas fa-receipt" style="color: #dc2626; margin-right: 0.5rem;"></i>Thông tin đặt phòng
                    </h3>
                    
                    <div style="display: grid; gap: 1rem;">
                        <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b; font-weight: 600;">Mã đặt phòng:</span>
                            <span style="color: #1e293b; font-weight: 700;">#<?php echo $booking->id; ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b; font-weight: 600;">Khách sạn:</span>
                            <span style="color: #1e293b; font-weight: 600; text-align: right;"><?php echo htmlspecialchars($booking->hotel_name ?? $hotel->name); ?></span>
                        </div>
                        <?php if (!empty($booking->room_name)): ?>
                        <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b; font-weight: 600;">Loại phòng:</span>
                            <span style="color: #1e293b; font-weight: 600; text-align: right;"><?php echo htmlspecialchars($booking->room_name); ?></span>
                        </div>
                        <?php endif; ?>
                        <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b; font-weight: 600;">Check-in:</span>
                            <span style="color: #1e293b; font-weight: 600;"><?php echo date('d/m/Y', strtotime($booking->checkin_date)); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b; font-weight: 600;">Check-out:</span>
                            <span style="color: #1e293b; font-weight: 600;"><?php echo date('d/m/Y', strtotime($booking->checkout_date)); ?></span>
                        </div>
                        <?php 
                        // Tính số đêm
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
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #64748b; font-weight: 600;">Trạng thái:</span>
                            <span style="background: #fef3c7; color: #92400e; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                                <i class="fas fa-clock"></i> Chờ duyệt
                            </span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Actions -->
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <?php if ($booking && $booking->payment_status === 'paid'): ?>
                    <a href="<?php echo SITE_URL; ?>/payment/invoice/<?php echo $booking->id; ?>/hotel" 
                       style="background: #dc2626; color: white; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s;"
                       onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)';"
                       onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)';">
                        <i class="fas fa-file-invoice"></i> Xem hóa đơn
                    </a>
                    <?php endif; ?>
                    <a href="<?php echo SITE_URL; ?>/user/bookings" 
                       style="background: #64748b; color: white; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s;"
                       onmouseover="this.style.background='#475569'; this.style.transform='translateY(-2px)';"
                       onmouseout="this.style.background='#64748b'; this.style.transform='translateY(0)';">
                        <i class="fas fa-calendar-check"></i> Xem lịch đặt
                    </a>
                    <a href="<?php echo SITE_URL; ?>/hotel/detail/<?php echo $hotel->id; ?>" 
                       style="background: #f3f4f6; color: #1e293b; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s;"
                       onmouseover="this.style.background='#e5e7eb';"
                       onmouseout="this.style.background='#f3f4f6';">
                        <i class="fas fa-arrow-left"></i> Về trang khách sạn
                    </a>
                    <a href="<?php echo SITE_URL; ?>/hotel" 
                       style="background: #f3f4f6; color: #1e293b; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s;"
                       onmouseover="this.style.background='#e5e7eb';"
                       onmouseout="this.style.background='#f3f4f6';">
                        <i class="fas fa-search"></i> Tìm khách sạn khác
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>


<section class="section" style="padding: 80px 0; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <!-- Success Message -->
            <div style="background: white; border-radius: 20px; padding: 3rem; box-shadow: 0 10px 40px rgba(0,0,0,0.1); text-align: center;">
                <div style="width: 100px; height: 100px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem;">
                    <i class="fas fa-check-circle" style="font-size: 4rem; color: #10b981;"></i>
                </div>
                
                <h1 style="color: #1e293b; font-weight: 700; font-size: 2rem; margin-bottom: 1rem;">
                    Đặt phòng thành công!
                </h1>
                
                <p style="color: #64748b; font-size: 1.125rem; margin-bottom: 2rem; line-height: 1.6;">
                    Cảm ơn bạn đã đặt phòng với TripAI! Chúng tôi đã nhận được thanh toán của bạn.
                </p>

                <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; text-align: left;">
                    <p style="color: #92400e; font-weight: 600; margin: 0; font-size: 1rem;">
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                        Đơn hàng của bạn đang chờ được xác nhận. Chúng tôi sẽ gửi email khi phòng được duyệt.
                    </p>
                </div>

                <?php if ($booking): ?>
                <!-- Blockchain Invoice Info -->
                <?php if (isset($_SESSION['invoice_hash']) || isset($_SESSION['invoice_number'])): ?>
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem; color: white;">
                    <h3 style="color: white; font-weight: 700; margin-bottom: 1rem; font-size: 1.125rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-link"></i>
                        Hóa đơn điện tử Blockchain
                    </h3>
                    <?php if (isset($_SESSION['invoice_number'])): ?>
                    <div style="margin-bottom: 0.75rem;">
                        <span style="opacity: 0.9; font-size: 0.875rem;">Số hóa đơn:</span>
                        <span style="font-weight: 600; font-size: 1rem; margin-left: 0.5rem;"><?php echo htmlspecialchars($_SESSION['invoice_number']); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['invoice_hash'])): ?>
                    <div style="margin-bottom: 0.75rem;">
                        <span style="opacity: 0.9; font-size: 0.875rem;">Transaction Hash:</span>
                        <span style="font-family: monospace; font-size: 0.75rem; word-break: break-all; display: block; margin-top: 0.25rem; background: rgba(255,255,255,0.2); padding: 0.5rem; border-radius: 4px;">
                            <?php echo htmlspecialchars($_SESSION['invoice_hash']); ?>
                        </span>
                    </div>
                    <?php endif; ?>
                    <div style="font-size: 0.875rem; opacity: 0.9; margin-top: 0.75rem;">
                        <i class="fas fa-shield-alt" style="margin-right: 0.5rem;"></i>
                        Hóa đơn đã được lưu trữ trên Blockchain và không thể thay đổi
                    </div>
                </div>
                <?php 
                    unset($_SESSION['invoice_hash']);
                    unset($_SESSION['invoice_number']);
                endif; ?>
                
                <!-- Booking Info -->
                <div style="background: #f8f9fa; border-radius: 12px; padding: 2rem; margin-bottom: 2rem; text-align: left;">
                    <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem; font-size: 1.25rem;">
                        <i class="fas fa-receipt" style="color: #dc2626; margin-right: 0.5rem;"></i>Thông tin đặt phòng
                    </h3>
                    
                    <div style="display: grid; gap: 1rem;">
                        <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b; font-weight: 600;">Mã đặt phòng:</span>
                            <span style="color: #1e293b; font-weight: 700;">#<?php echo $booking->id; ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b; font-weight: 600;">Khách sạn:</span>
                            <span style="color: #1e293b; font-weight: 600; text-align: right;"><?php echo htmlspecialchars($booking->hotel_name ?? $hotel->name); ?></span>
                        </div>
                        <?php if (!empty($booking->room_name)): ?>
                        <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b; font-weight: 600;">Loại phòng:</span>
                            <span style="color: #1e293b; font-weight: 600; text-align: right;"><?php echo htmlspecialchars($booking->room_name); ?></span>
                        </div>
                        <?php endif; ?>
                        <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b; font-weight: 600;">Check-in:</span>
                            <span style="color: #1e293b; font-weight: 600;"><?php echo date('d/m/Y', strtotime($booking->checkin_date)); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b; font-weight: 600;">Check-out:</span>
                            <span style="color: #1e293b; font-weight: 600;"><?php echo date('d/m/Y', strtotime($booking->checkout_date)); ?></span>
                        </div>
                        <?php 
                        // Tính số đêm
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
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #64748b; font-weight: 600;">Trạng thái:</span>
                            <span style="background: #fef3c7; color: #92400e; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                                <i class="fas fa-clock"></i> Chờ duyệt
                            </span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Actions -->
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <?php if ($booking && $booking->payment_status === 'paid'): ?>
                    <a href="<?php echo SITE_URL; ?>/payment/invoice/<?php echo $booking->id; ?>/hotel" 
                       style="background: #dc2626; color: white; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s;"
                       onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)';"
                       onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)';">
                        <i class="fas fa-file-invoice"></i> Xem hóa đơn
                    </a>
                    <?php endif; ?>
                    <a href="<?php echo SITE_URL; ?>/user/bookings" 
                       style="background: #64748b; color: white; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s;"
                       onmouseover="this.style.background='#475569'; this.style.transform='translateY(-2px)';"
                       onmouseout="this.style.background='#64748b'; this.style.transform='translateY(0)';">
                        <i class="fas fa-calendar-check"></i> Xem lịch đặt
                    </a>
                    <a href="<?php echo SITE_URL; ?>/hotel/detail/<?php echo $hotel->id; ?>" 
                       style="background: #f3f4f6; color: #1e293b; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s;"
                       onmouseover="this.style.background='#e5e7eb';"
                       onmouseout="this.style.background='#f3f4f6';">
                        <i class="fas fa-arrow-left"></i> Về trang khách sạn
                    </a>
                    <a href="<?php echo SITE_URL; ?>/hotel" 
                       style="background: #f3f4f6; color: #1e293b; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s;"
                       onmouseover="this.style.background='#e5e7eb';"
                       onmouseout="this.style.background='#f3f4f6';">
                        <i class="fas fa-search"></i> Tìm khách sạn khác
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

