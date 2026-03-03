<?php 
$page_title = 'Quản lý đặt phòng';
require_once APP_PATH . 'views/layouts/hotel_owner_header.php'; 
?>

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

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
            <i class="fas fa-calendar-check" style="color: #0ea5e9; margin-right: 0.5rem;"></i> Quản lý đặt phòng
        </h2>
        <p style="color: #64748b;">Tổng cộng: <strong><?php echo number_format($total_bookings); ?></strong> booking</p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="<?php echo SITE_URL; ?>/hotelOwner/bookings" style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; background: <?php echo !$status_filter ? '#0ea5e9' : '#f3f4f6'; ?>; color: <?php echo !$status_filter ? 'white' : '#64748b'; ?>;">
            Tất cả
        </a>
        <a href="<?php echo SITE_URL; ?>/hotelOwner/bookings?status=pending" style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; background: <?php echo $status_filter === 'pending' ? '#f59e0b' : '#f3f4f6'; ?>; color: <?php echo $status_filter === 'pending' ? 'white' : '#64748b'; ?>;">
            Chờ duyệt
        </a>
        <a href="<?php echo SITE_URL; ?>/hotelOwner/bookings?status=approved" style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; background: <?php echo $status_filter === 'approved' ? '#10b981' : '#f3f4f6'; ?>; color: <?php echo $status_filter === 'approved' ? 'white' : '#64748b'; ?>;">
            Đã duyệt
        </a>
    </div>
</div>

<?php if (!empty($bookings)): ?>
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 1400px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">ID</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Khách sạn</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Loại phòng</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Khách hàng</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Check-in/Check-out</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Số phòng/Khách</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tổng tiền</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Trạng thái</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Thanh toán</th>
                    <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 1rem; color: #64748b;">#<?php echo $booking->id; ?></td>
                        <td style="padding: 1rem;">
                            <strong style="color: #1e293b;"><?php echo htmlspecialchars($booking->hotel_name ?? 'N/A'); ?></strong>
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <?php echo !empty($booking->room_name) ? htmlspecialchars($booking->room_name) : 'N/A'; ?>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="color: #1e293b; font-weight: 600;"><?php echo htmlspecialchars($booking->name); ?></div>
                            <small style="color: #64748b;"><?php echo htmlspecialchars($booking->email); ?></small><br>
                            <small style="color: #64748b;"><?php echo htmlspecialchars($booking->phone); ?></small>
                        </td>
                        <td style="padding: 1rem; color: #64748b; font-size: 0.875rem;">
                            <div><i class="fas fa-calendar-check"></i> <?php echo date('d/m/Y', strtotime($booking->checkin_date)); ?></div>
                            <div><i class="fas fa-calendar-times"></i> <?php echo date('d/m/Y', strtotime($booking->checkout_date)); ?></div>
                            <?php 
                            $checkInDate = new DateTime($booking->checkin_date);
                            $checkOutDate = new DateTime($booking->checkout_date);
                            $nights = $checkInDate->diff($checkOutDate)->days;
                            if ($nights > 0):
                            ?>
                            <div style="margin-top: 0.25rem; color: #0ea5e9; font-weight: 600;">
                                <i class="fas fa-moon"></i> <?php echo $nights; ?> đêm
                            </div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <div>Phòng: <strong><?php echo $booking->rooms; ?></strong></div>
                            <div style="font-size: 0.875rem;">Khách: <strong><?php echo $booking->guests; ?></strong></div>
                        </td>
                        <td style="padding: 1rem; color: #1e293b; font-weight: 600;">
                            <?php echo number_format($booking->total_price ?? 0); ?> VNĐ
                        </td>
                        <td style="padding: 1rem;">
                            <?php
                            $statusColors = [
                                'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chờ duyệt'],
                                'approved' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã duyệt'],
                                'rejected' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Bị từ chối']
                            ];
                            $status = $booking->owner_approval_status ?? 'pending';
                            $color = $statusColors[$status] ?? $statusColors['pending'];
                            ?>
                            <span style="background: <?php echo $color['bg']; ?>; color: <?php echo $color['text']; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem; white-space: nowrap;">
                                <?php echo $color['label']; ?>
                            </span>
                            <?php if ($status === 'approved'): ?>
                                <br><small style="color: #64748b; font-size: 0.75rem; margin-top: 0.25rem; display: block;">(Đang chờ admin duyệt)</small>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem;">
                            <?php
                            $paymentColors = [
                                'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chưa thanh toán'],
                                'paid' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã thanh toán'],
                                'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Đã hủy']
                            ];
                            $payment = $booking->payment_status ?? 'pending';
                            $pColor = $paymentColors[$payment] ?? $paymentColors['pending'];
                            ?>
                            <span style="background: <?php echo $pColor['bg']; ?>; color: <?php echo $pColor['text']; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem; white-space: nowrap;">
                                <?php echo $pColor['label']; ?>
                            </span>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <?php if ($booking->owner_approval_status === 'pending'): ?>
                                <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                    <form method="POST" action="<?php echo SITE_URL; ?>/hotelOwner/approveBooking/<?php echo $booking->id; ?>" style="display: inline;">
                                        <button type="submit" onclick="return confirm('Bạn có chắc muốn duyệt booking này?');"
                                                style="background: #10b981; color: white; padding: 0.5rem 1rem; border: none; border-radius: 8px; cursor: pointer; font-size: 0.875rem; font-weight: 600;">
                                            <i class="fas fa-check"></i> Duyệt
                                        </button>
                                    </form>
                                    <form method="POST" action="<?php echo SITE_URL; ?>/hotelOwner/rejectBooking/<?php echo $booking->id; ?>" style="display: inline;">
                                        <button type="submit" onclick="return confirm('Bạn có chắc muốn từ chối booking này?');"
                                                style="background: #dc2626; color: white; padding: 0.5rem 1rem; border: none; border-radius: 8px; cursor: pointer; font-size: 0.875rem; font-weight: 600;">
                                            <i class="fas fa-times"></i> Từ chối
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <a href="<?php echo SITE_URL; ?>/hotelOwner/viewBooking/<?php echo $booking->id; ?>" 
                                   style="background: #3b82f6; color: white; padding: 0.5rem 1rem; border: none; border-radius: 8px; cursor: pointer; font-size: 0.875rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.375rem;"
                                   title="Xem chi tiết">
                                    <i class="fas fa-eye"></i> Xem
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div style="margin-top: 2rem; display: flex; justify-content: center; gap: 0.5rem;">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="<?php echo SITE_URL; ?>/hotelOwner/bookings?page=<?php echo $i; ?><?php echo $status_filter ? '&status=' . $status_filter : ''; ?>" 
                   style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; background: <?php echo $current_page == $i ? '#0ea5e9' : '#f3f4f6'; ?>; color: <?php echo $current_page == $i ? 'white' : '#64748b'; ?>; font-weight: 600;">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div style="background: white; padding: 3rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <i class="fas fa-calendar-check" style="font-size: 3rem; color: #0ea5e9; margin-bottom: 1rem; opacity: 0.5;"></i>
        <p style="font-size: 1.125rem; color: #64748b;">Chưa có booking nào.</p>
    </div>
<?php endif; ?>

<?php require_once APP_PATH . 'views/layouts/hotel_owner_footer.php'; ?>

