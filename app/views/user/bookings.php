<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Lịch đặt của tôi</h1>
        <p>Xem và quản lý các tour và khách sạn đã đặt</p>
    </div>
</section>

<!-- Bookings Section -->
<section class="section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <!-- Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #10b981;">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Type Tabs -->
        <div style="background: white; border-radius: 15px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem;">
                <a href="<?php echo SITE_URL; ?>/user/bookings?type=tour<?php echo $status_filter ? '&status=' . $status_filter : ''; ?>" 
                   style="padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9375rem; transition: all 0.3s; <?php echo ($booking_type ?? 'tour') === 'tour' ? 'background: #dc2626; color: white;' : 'background: #f3f4f6; color: #1e293b;'; ?>"
                   onmouseover="<?php echo ($booking_type ?? 'tour') === 'tour' ? '' : "this.style.background='#e2e8f0';"; ?>"
                   onmouseout="<?php echo ($booking_type ?? 'tour') === 'tour' ? '' : "this.style.background='#f3f4f6';"; ?>">
                    <i class="fas fa-route"></i> Tour
                </a>
                <a href="<?php echo SITE_URL; ?>/user/bookings?type=hotel<?php echo $status_filter ? '&status=' . $status_filter : ''; ?>" 
                   style="padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9375rem; transition: all 0.3s; <?php echo ($booking_type ?? 'tour') === 'hotel' ? 'background: #dc2626; color: white;' : 'background: #f3f4f6; color: #1e293b;'; ?>"
                   onmouseover="<?php echo ($booking_type ?? 'tour') === 'hotel' ? '' : "this.style.background='#e2e8f0';"; ?>"
                   onmouseout="<?php echo ($booking_type ?? 'tour') === 'hotel' ? '' : "this.style.background='#f3f4f6';"; ?>">
                    <i class="fas fa-bed"></i> Khách sạn
                </a>
            </div>

            <!-- Filter Tabs -->
            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                <a href="<?php echo SITE_URL; ?>/user/bookings?type=<?php echo $booking_type ?? 'tour'; ?>" 
                   style="padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9375rem; transition: all 0.3s; <?php echo empty($status_filter) ? 'background: #dc2626; color: white;' : 'background: #f3f4f6; color: #1e293b;'; ?>"
                   onmouseover="<?php echo empty($status_filter) ? '' : "this.style.background='#e2e8f0';"; ?>"
                   onmouseout="<?php echo empty($status_filter) ? '' : "this.style.background='#f3f4f6';"; ?>">
                    <i class="fas fa-list"></i> Tất cả (<?php echo $total_bookings; ?>)
                </a>
                <a href="<?php echo SITE_URL; ?>/user/bookings?type=<?php echo $booking_type ?? 'tour'; ?>&status=pending" 
                   style="padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9375rem; transition: all 0.3s; <?php echo $status_filter === 'pending' ? 'background: #dc2626; color: white;' : 'background: #f3f4f6; color: #1e293b;'; ?>"
                   onmouseover="<?php echo $status_filter === 'pending' ? '' : "this.style.background='#e2e8f0';"; ?>"
                   onmouseout="<?php echo $status_filter === 'pending' ? '' : "this.style.background='#f3f4f6';"; ?>">
                    <i class="fas fa-clock"></i> Chờ duyệt
                </a>
                <a href="<?php echo SITE_URL; ?>/user/bookings?type=<?php echo $booking_type ?? 'tour'; ?>&status=confirmed" 
                   style="padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9375rem; transition: all 0.3s; <?php echo $status_filter === 'confirmed' ? 'background: #dc2626; color: white;' : 'background: #f3f4f6; color: #1e293b;'; ?>"
                   onmouseover="<?php echo $status_filter === 'confirmed' ? '' : "this.style.background='#e2e8f0';"; ?>"
                   onmouseout="<?php echo $status_filter === 'confirmed' ? '' : "this.style.background='#f3f4f6';"; ?>">
                    <i class="fas fa-check-circle"></i> Đã xác nhận
                </a>
                <a href="<?php echo SITE_URL; ?>/user/bookings?type=<?php echo $booking_type ?? 'tour'; ?>&status=completed" 
                   style="padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9375rem; transition: all 0.3s; <?php echo $status_filter === 'completed' ? 'background: #dc2626; color: white;' : 'background: #f3f4f6; color: #1e293b;'; ?>"
                   onmouseover="<?php echo $status_filter === 'completed' ? '' : "this.style.background='#e2e8f0';"; ?>"
                   onmouseout="<?php echo $status_filter === 'completed' ? '' : "this.style.background='#f3f4f6';"; ?>">
                    <i class="fas fa-check-double"></i> Đã hoàn thành
                </a>
                <a href="<?php echo SITE_URL; ?>/user/bookings?type=<?php echo $booking_type ?? 'tour'; ?>&status=cancelled" 
                   style="padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9375rem; transition: all 0.3s; <?php echo $status_filter === 'cancelled' ? 'background: #dc2626; color: white;' : 'background: #f3f4f6; color: #1e293b;'; ?>"
                   onmouseover="<?php echo $status_filter === 'cancelled' ? '' : "this.style.background='#e2e8f0';"; ?>"
                   onmouseout="<?php echo $status_filter === 'cancelled' ? '' : "this.style.background='#f3f4f6';"; ?>">
                    <i class="fas fa-times-circle"></i> Đã hủy
            </a>
        </div>
    </div>

        <!-- Bookings List -->
        <?php if (!empty($bookings)): ?>
            <div style="display: grid; gap: 1.5rem;">
                <?php foreach ($bookings as $booking): ?>
                <div style="background: white; border-radius: 15px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem;">
                        <div>
                            <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                Mã đặt <?php echo ($booking_type ?? 'tour') === 'hotel' ? 'phòng' : 'tour'; ?>: <strong style="color: #1e293b;">#<?php echo $booking->id; ?></strong>
                    </div>
                            <h3 style="color: #1e293b; font-weight: 700; font-size: 1.25rem; margin: 0;">
                                <?php 
                                if (($booking_type ?? 'tour') === 'hotel') {
                                    echo htmlspecialchars($booking->hotel_name ?? 'Khách sạn không xác định');
                                } else {
                                    echo htmlspecialchars($booking->tour_name ?? 'Tour không xác định');
                                }
                                ?>
                            </h3>
                        </div>
                        <div>
                            <?php
                            $statusColors = [
                                'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chờ duyệt'],
                                'confirmed' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã xác nhận'],
                                'completed' => ['bg' => '#dbeafe', 'text' => '#1e40af', 'label' => 'Đã hoàn thành'],
                                'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Đã hủy']
                            ];
                            $status = $booking->booking_status ?? 'pending';
                            $color = $statusColors[$status] ?? $statusColors['pending'];
                            ?>
                            <span style="background: <?php echo $color['bg']; ?>; color: <?php echo $color['text']; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                                <?php echo $color['label']; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 10px;">
                        <?php if (($booking_type ?? 'tour') === 'hotel'): ?>
                            <!-- Hotel Booking Info -->
                            <?php if (!empty($booking->room_name)): ?>
                            <div>
                                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <i class="fas fa-bed" style="color: #dc2626; margin-right: 0.5rem;"></i>Loại phòng
                                </div>
                                <strong style="color: #1e293b;"><?php echo htmlspecialchars($booking->room_name); ?></strong>
                            </div>
                            <?php endif; ?>
                            <div>
                                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <i class="fas fa-calendar-check" style="color: #dc2626; margin-right: 0.5rem;"></i>Check-in
                                </div>
                                <strong style="color: #1e293b;"><?php echo date('d/m/Y', strtotime($booking->checkin_date)); ?></strong>
                            </div>
                            <div>
                                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <i class="fas fa-calendar-times" style="color: #dc2626; margin-right: 0.5rem;"></i>Check-out
                                </div>
                                <strong style="color: #1e293b;"><?php echo date('d/m/Y', strtotime($booking->checkout_date)); ?></strong>
                            </div>
                            <?php 
                            $checkInDate = new DateTime($booking->checkin_date);
                            $checkOutDate = new DateTime($booking->checkout_date);
                            $nights = $checkInDate->diff($checkOutDate)->days;
                            if ($nights > 0):
                            ?>
                            <div>
                                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <i class="fas fa-moon" style="color: #dc2626; margin-right: 0.5rem;"></i>Số đêm
                                </div>
                                <strong style="color: #1e293b;"><?php echo $nights; ?> đêm</strong>
                        </div>
                            <?php endif; ?>
                            <div>
                                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <i class="fas fa-door-open" style="color: #dc2626; margin-right: 0.5rem;"></i>Số phòng
                        </div>
                                <strong style="color: #1e293b;"><?php echo $booking->rooms; ?> phòng</strong>
                        </div>
                            <div>
                                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <i class="fas fa-users" style="color: #dc2626; margin-right: 0.5rem;"></i>Số khách
                        </div>
                                <strong style="color: #1e293b;"><?php echo $booking->guests; ?> người</strong>
                    </div>
                        <?php else: ?>
                            <!-- Tour Booking Info -->
                            <div>
                                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <i class="fas fa-calendar-alt" style="color: #dc2626; margin-right: 0.5rem;"></i>Ngày tour
                    </div>
                                <strong style="color: #1e293b;"><?php echo date('d/m/Y', strtotime($booking->tour_date)); ?></strong>
                    </div>
                            <div>
                                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <i class="fas fa-clock" style="color: #dc2626; margin-right: 0.5rem;"></i>Thời gian
                </div>
                                <strong style="color: #1e293b;"><?php echo htmlspecialchars($booking->duration ?? 'N/A'); ?></strong>
                    </div>
                            <div>
                                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <i class="fas fa-users" style="color: #dc2626; margin-right: 0.5rem;"></i>Số người
                        </div>
                                <strong style="color: #1e293b;"><?php echo $booking->adults; ?> người lớn<?php echo $booking->children > 0 ? ', ' . $booking->children . ' trẻ em' : ''; ?></strong>
                        </div>
                            <div>
                                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <i class="fas fa-map-marker-alt" style="color: #dc2626; margin-right: 0.5rem;"></i>Khởi hành
                        </div>
                                <strong style="color: #1e293b;"><?php echo htmlspecialchars($booking->departure_location ?? 'N/A'); ?></strong>
                    </div>
                        <?php endif; ?>
                        <div>
                            <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                <i class="fas fa-money-bill" style="color: #dc2626; margin-right: 0.5rem;"></i>Thanh toán
                        </div>
                            <?php
                            $paymentColors = [
                                'pending' => ['text' => '#92400e', 'label' => 'Chưa thanh toán'],
                                'paid' => ['text' => '#065f46', 'label' => 'Đã thanh toán'],
                                'cancelled' => ['text' => '#991b1b', 'label' => 'Đã hủy']
                            ];
                            $payment = $booking->payment_status ?? 'pending';
                            $pColor = $paymentColors[$payment] ?? $paymentColors['pending'];
                            ?>
                            <strong style="color: <?php echo $pColor['text']; ?>;"><?php echo $pColor['label']; ?></strong>
                        </div>
                        <div>
                            <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                <i class="fas fa-calendar-check" style="color: #dc2626; margin-right: 0.5rem;"></i>Ngày đặt
                        </div>
                            <strong style="color: #1e293b;"><?php echo date('d/m/Y H:i', strtotime($booking->created_at)); ?></strong>
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0; flex-wrap: wrap; gap: 1rem;">
                        <div>
                            <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Tổng tiền</div>
                            <div style="color: #dc2626; font-size: 1.5rem; font-weight: 700;">
                                <?php echo number_format($booking->total_price ?? 0); ?>đ
                            </div>
                    </div>
                        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                            <?php if (($booking_type ?? 'tour') === 'hotel'): ?>
                                <?php if ($payment === 'paid'): ?>
                                <a href="<?php echo SITE_URL; ?>/payment/invoice/<?php echo $booking->id; ?>/hotel" 
                                   style="padding: 0.625rem 1.25rem; background: #dc2626; color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem; box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);"
                                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.4)';"
                                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(220, 38, 38, 0.3)';">
                                    <i class="fas fa-file-invoice"></i> Xem hóa đơn
                                </a>
                                <?php endif; ?>
                                
                                <a href="<?php echo SITE_URL; ?>/hotel/detail/<?php echo $booking->hotel_id; ?>" 
                                   style="padding: 0.625rem 1.25rem; background: #f3f4f6; color: #1e293b; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;"
                                   onmouseover="this.style.background='#e2e8f0';"
                                   onmouseout="this.style.background='#f3f4f6';">
                                    <i class="fas fa-eye"></i> Xem khách sạn
                                </a>
                                
                                <?php if ($payment === 'pending' && $status !== 'cancelled'): ?>
                                <a href="<?php echo SITE_URL; ?>/payment/hotel/<?php echo $booking->id; ?>" 
                                   style="padding: 0.625rem 1.25rem; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem; box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);"
                                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.4)';"
                                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(220, 38, 38, 0.3)';">
                            <i class="fas fa-credit-card"></i> Thanh toán ngay
                        </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if ($payment === 'paid'): ?>
                                <a href="<?php echo SITE_URL; ?>/payment/invoice/<?php echo $booking->id; ?>/tour" 
                                   style="padding: 0.625rem 1.25rem; background: #dc2626; color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem; box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);"
                                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.4)';"
                                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(220, 38, 38, 0.3)';">
                                    <i class="fas fa-file-invoice"></i> Xem hóa đơn
                                </a>
                                <?php endif; ?>
                                
                                <a href="<?php echo SITE_URL; ?>/tour/detail/<?php echo $booking->tour_id; ?>" 
                                   style="padding: 0.625rem 1.25rem; background: #f3f4f6; color: #1e293b; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;"
                                   onmouseover="this.style.background='#e2e8f0';"
                                   onmouseout="this.style.background='#f3f4f6';">
                                    <i class="fas fa-eye"></i> Xem tour
                                </a>
                                
                                <?php if ($payment === 'pending' && $status !== 'cancelled'): ?>
                                <a href="<?php echo SITE_URL; ?>/payment/tour/<?php echo $booking->id; ?>" 
                                   style="padding: 0.625rem 1.25rem; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem; box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);"
                                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.4)';"
                                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(220, 38, 38, 0.3)';">
                                    <i class="fas fa-credit-card"></i> Thanh toán ngay
                                </a>
                                
                                <a href="<?php echo SITE_URL; ?>/payment/checkPayment/<?php echo $booking->id; ?>" 
                                   style="padding: 0.625rem 1.25rem; background: #dbeafe; color: #1e40af; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;"
                                   onmouseover="this.style.background='#bfdbfe';"
                                   onmouseout="this.style.background='#dbeafe';"
                                   title="Kiểm tra lại trạng thái thanh toán sau khi đã thanh toán trên VNPay">
                                    <i class="fas fa-sync-alt"></i> Kiểm tra thanh toán
                                </a>
                                <?php endif; ?>
                                
                                <?php if ($status === 'pending' || $status === 'confirmed'): ?>
                                    <?php if (($booking->payment_status ?? 'pending') === 'paid'): ?>
                                        <!-- Đã thanh toán: redirect đến form hủy tour -->
                                        <a href="<?php echo SITE_URL; ?>/tour/cancel-tour/<?php echo $booking->id; ?>" 
                                           style="padding: 0.625rem 1.25rem; background: #fee2e2; color: #dc2626; border: none; border-radius: 8px; font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;"
                                           onmouseover="this.style.background='#fecaca';"
                                           onmouseout="this.style.background='#fee2e2';">
                                            <i class="fas fa-times-circle"></i> Hủy đặt tour
                                        </a>
                                    <?php else: ?>
                                        <!-- Chưa thanh toán: hủy trực tiếp -->
                                        <form method="POST" action="<?php echo SITE_URL; ?>/user/cancelBooking" style="display: inline;" 
                                              onsubmit="return confirm('Bạn có chắc muốn hủy đặt tour này?');">
                                            <input type="hidden" name="id" value="<?php echo $booking->id; ?>">
                                            <button type="submit" 
                                                    style="padding: 0.625rem 1.25rem; background: #fee2e2; color: #dc2626; border: none; border-radius: 8px; font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;"
                                                    onmouseover="this.style.background='#fecaca';"
                                                    onmouseout="this.style.background='#fee2e2';">
                                                <i class="fas fa-times-circle"></i> Hủy đặt tour
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                    </div>
                    
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div style="display: flex; justify-content: center; align-items: center; gap: 0.5rem; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e2e8f0;">
                <?php
                $currentUrl = $_SERVER['REQUEST_URI'];
                $urlParts = parse_url($currentUrl);
                $queryParams = [];
                if (isset($urlParts['query'])) {
                    parse_str($urlParts['query'], $queryParams);
                }
                
                // Previous
                if ($current_page > 1):
                    $queryParams['page'] = $current_page - 1;
                    $prevUrl = $urlParts['path'] . '?' . http_build_query($queryParams);
                ?>
                    <a href="<?php echo $prevUrl; ?>" style="padding: 0.5rem 1rem; background: #f3f4f6; color: #1e293b; border-radius: 8px; text-decoration: none; font-weight: 600;">
                        <i class="fas fa-chevron-left"></i> Trước
                    </a>
                <?php endif; ?>

                <!-- Page Numbers -->
                <?php
                $start = max(1, $current_page - 2);
                $end = min($total_pages, $current_page + 2);
                
                for ($i = $start; $i <= $end; $i++):
                    $queryParams['page'] = $i;
                    $pageUrl = $urlParts['path'] . '?' . http_build_query($queryParams);
                ?>
                    <a href="<?php echo $pageUrl; ?>" 
                       style="padding: 0.5rem 1rem; <?php echo $i == $current_page ? 'background: #dc2626; color: white;' : 'background: #f3f4f6; color: #1e293b;'; ?> border-radius: 8px; text-decoration: none; font-weight: 600;">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <!-- Next -->
                <?php if ($current_page < $total_pages):
                    $queryParams['page'] = $current_page + 1;
                    $nextUrl = $urlParts['path'] . '?' . http_build_query($queryParams);
                ?>
                    <a href="<?php echo $nextUrl; ?>" style="padding: 0.5rem 1rem; background: #f3f4f6; color: #1e293b; border-radius: 8px; text-decoration: none; font-weight: 600;">
                        Sau <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

        <?php else: ?>
            <div style="background: white; border-radius: 15px; padding: 4rem 2rem; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <i class="fas fa-calendar-times" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1.5rem;"></i>
                <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 0.75rem;">
                    Chưa có <?php echo ($booking_type ?? 'tour') === 'hotel' ? 'khách sạn' : 'tour'; ?> nào được đặt
                </h3>
                <p style="color: #64748b; margin-bottom: 2rem;">Hãy khám phá và đặt <?php echo ($booking_type ?? 'tour') === 'hotel' ? 'khách sạn' : 'tour'; ?> ngay để có những trải nghiệm tuyệt vời!</p>
                <a href="<?php echo SITE_URL; ?>/<?php echo ($booking_type ?? 'tour') === 'hotel' ? 'hotel' : 'tour'; ?>" 
                   style="display: inline-block; padding: 0.875rem 2rem; background: #dc2626; color: white; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s;"
                   onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)';"
                   onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)';">
                    <i class="fas fa-search"></i> Khám phá <?php echo ($booking_type ?? 'tour') === 'hotel' ? 'khách sạn' : 'tour'; ?>
                </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
