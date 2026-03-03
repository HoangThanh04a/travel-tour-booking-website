<?php require_once APP_PATH . 'views/layouts/admin_header.php'; ?>

<?php
    $exportParams = [
        'search' => $filters['search'] ?? '',
        'status' => $filters['status'] ?? '',
        'payment_status' => $filters['payment_status'] ?? ''
    ];
    $exportParams = array_filter($exportParams, function($value) {
        return $value !== null && $value !== '';
    });
    $exportUrl = SITE_URL . '/admin/exportHotelBookings';
    if (!empty($exportParams)) {
        $exportUrl .= '?' . http_build_query($exportParams);
    }

    $paymentBreakdown = $payment_breakdown ?? [];
    $totalAmount = isset($total_amount) ? (float)$total_amount : 0;
    $paidAmount = isset($paymentBreakdown['paid']['amount']) ? (float)$paymentBreakdown['paid']['amount'] : 0;

    $statusMeta = [
        'paid' => ['label' => 'Đã thanh toán', 'color' => '#22c55e'],
        'pending' => ['label' => 'Chưa thanh toán', 'color' => '#facc15'],
        'cancelled' => ['label' => 'Đã hủy', 'color' => '#f87171']
    ];

    $chartData = [];
    $totalCountForChart = 0;
    foreach ($statusMeta as $key => $meta) {
        $count = isset($paymentBreakdown[$key]['count']) ? (int)$paymentBreakdown[$key]['count'] : 0;
        $amount = isset($paymentBreakdown[$key]['amount']) ? (float)$paymentBreakdown[$key]['amount'] : 0;
        $chartData[$key] = array_merge($meta, [
            'count' => $count,
            'amount' => $amount
        ]);
        $totalCountForChart += $count;
    }

    $startPercent = 0;
    $segments = [];
    if ($totalCountForChart > 0) {
        foreach ($chartData as $meta) {
            if ($meta['count'] <= 0) {
                continue;
            }
            $percentage = ($meta['count'] / $totalCountForChart) * 100;
            $endPercent = $startPercent + $percentage;
            $segments[] = $meta['color'] . ' ' . $startPercent . '% ' . $endPercent . '%';
            $startPercent = $endPercent;
        }
    }
    $chartBackground = $totalCountForChart > 0 ? implode(', ', $segments) : '#e2e8f0 0% 100%';
?>

<div style="background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <h2 style="color: #1e293b; font-weight: 700; font-size: 1.75rem; margin: 0;">
            <i class="fas fa-bed"></i> Quản lý Đặt Khách Sạn
        </h2>
        <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
            <div style="color: #64748b; font-size: 0.875rem;">
                Tổng: <strong style="color: #dc2626;"><?php echo number_format($total_bookings); ?></strong> booking
            </div>
            <a href="<?php echo $exportUrl; ?>" 
               style="display: inline-flex; align-items: center; gap: 0.5rem; background: #1d4ed8; color: white; padding: 0.65rem 1.25rem; border-radius: 8px; font-weight: 600; text-decoration: none; transition: background 0.2s;"
               onmouseover="this.style.background='#1e40af';"
               onmouseout="this.style.background='#1d4ed8';">
                <i class="fas fa-file-export"></i> Xuất Excel
            </a>
        </div>
    </div>

    <!-- Summary -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; border-radius: 12px; padding: 1.5rem;">
            <div style="font-size: 0.875rem; opacity: 0.85;">Tổng booking</div>
            <div style="font-size: 2rem; font-weight: 700; margin: 0.5rem 0;">
                <?php echo number_format($total_bookings); ?>
            </div>
            <div style="font-size: 0.875rem; opacity: 0.85;">Bao gồm tất cả trạng thái</div>
        </div>
        <div style="background: linear-gradient(135deg, #0ea5e9 0%, #38bdf8 100%); color: white; border-radius: 12px; padding: 1.5rem;">
            <div style="font-size: 0.875rem; opacity: 0.85;">Tổng số tiền</div>
            <div style="font-size: 1.75rem; font-weight: 700; margin: 0.5rem 0;">
                <?php echo number_format($totalAmount); ?>đ
            </div>
            <div style="font-size: 0.875rem; opacity: 0.85;">Đã thanh toán: <strong><?php echo number_format($paidAmount); ?>đ</strong></div>
        </div>
        <div style="background: #f8fafc; border-radius: 12px; padding: 1.5rem; display: flex; gap: 1.5rem; align-items: center;">
            <div style="width: 120px; height: 120px; border-radius: 50%; background: conic-gradient(<?php echo $chartBackground; ?>); display: flex; align-items: center; justify-content: center; position: relative;">
                <div style="position: absolute; width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                    <span style="font-weight: 700; color: #0f172a; font-size: 1rem;"><?php echo $totalCountForChart; ?></span>
                    <span style="font-size: 0.75rem; color: #64748b;">booking</span>
                </div>
            </div>
            <div style="flex: 1; display: grid; gap: 0.75rem;">
                <?php foreach ($chartData as $meta): ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; color: #1e293b;">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: <?php echo $meta['color']; ?>;"></span>
                            <span><?php echo $meta['label']; ?></span>
                        </div>
                        <div style="text-align: right;">
                            <strong><?php echo number_format($meta['count']); ?></strong>
                            <div style="font-size: 0.75rem; color: #64748b;"><?php echo number_format($meta['amount']); ?>đ</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem;">
        <form method="GET" action="<?php echo SITE_URL; ?>/admin/hotelBookings" style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: end;">
            <!-- Search -->
            <div style="flex: 1; min-width: 250px;">
                <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600; font-size: 0.875rem;">
                    <i class="fas fa-search"></i> Tìm kiếm
                </label>
                <input type="text" 
                       name="search" 
                       value="<?php echo htmlspecialchars($filters['search']); ?>" 
                       placeholder="Tên, email, số điện thoại, khách sạn..."
                       style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;">
            </div>

            <!-- Booking Status -->
            <div style="min-width: 180px;">
                <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600; font-size: 0.875rem;">
                    <i class="fas fa-filter"></i> Trạng thái
                </label>
                <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; background: white;">
                    <option value="">Tất cả</option>
                     <option value="pending" <?php echo $filters['status'] === 'pending' ? 'selected' : ''; ?>>Chờ duyệt</option>
                     <option value="confirmed" <?php echo $filters['status'] === 'confirmed' ? 'selected' : ''; ?>>Đã xác nhận</option>
                     <option value="completed" <?php echo $filters['status'] === 'completed' ? 'selected' : ''; ?>>Đã hoàn thành</option>
                     <option value="cancelled" <?php echo $filters['status'] === 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
                </select>
            </div>

            <!-- Payment Status -->
            <div style="min-width: 180px;">
                <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600; font-size: 0.875rem;">
                    <i class="fas fa-money-bill"></i> Thanh toán
                </label>
                <select name="payment_status" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; background: white;">
                    <option value="">Tất cả</option>
                    <option value="pending" <?php echo $filters['payment_status'] === 'pending' ? 'selected' : ''; ?>>Chưa thanh toán</option>
                    <option value="paid" <?php echo $filters['payment_status'] === 'paid' ? 'selected' : ''; ?>>Đã thanh toán</option>
                    <option value="cancelled" <?php echo $filters['payment_status'] === 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
                </select>
            </div>

            <!-- Submit -->
            <div>
                <button type="submit" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-search"></i> Lọc
                </button>
            </div>

            <!-- Clear -->
            <?php if (!empty($filters['search']) || !empty($filters['status']) || !empty($filters['payment_status'])): ?>
            <div>
                <a href="<?php echo SITE_URL; ?>/admin/hotelBookings" style="background: #f3f4f6; color: #1e293b; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-block;">
                    <i class="fas fa-times"></i> Xóa bộ lọc
                </a>
            </div>
            <?php endif; ?>
        </form>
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

    <!-- Bookings Table -->
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">ID</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Khách sạn</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Khách hàng</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Check-in/Check-out</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Số phòng/Khách</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Tổng tiền</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Trạng thái</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Thanh toán</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Ngày đặt</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #1e293b;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($bookings)): ?>
                    <?php foreach ($bookings as $booking): ?>
                    <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa';" onmouseout="this.style.background='white';">
                        <td style="padding: 1rem; color: #64748b;">#<?php echo $booking->id; ?></td>
                        <td style="padding: 1rem;">
                            <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.25rem;">
                                <?php echo htmlspecialchars($booking->hotel_name ?? 'N/A'); ?>
                            </div>
                            <?php if (!empty($booking->room_name)): ?>
                            <div style="font-size: 0.875rem; color: #64748b;">
                                <i class="fas fa-bed"></i> <?php echo htmlspecialchars($booking->room_name); ?>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($booking->owner_id) && !empty($booking->owner_name)): ?>
                            <div style="font-size: 0.75rem; color: #f59e0b; margin-top: 0.25rem; font-weight: 600;">
                                <i class="fas fa-user-tie"></i> Chủ KS: <?php echo htmlspecialchars($booking->owner_name); ?>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($booking->owner_id) && isset($booking->owner_approval_status)): ?>
                            <?php
                            $ownerApprovalColors = [
                                'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chờ chủ KS duyệt'],
                                'approved' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã duyệt bởi chủ KS'],
                                'rejected' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Bị từ chối bởi chủ KS']
                            ];
                            $ownerApproval = $booking->owner_approval_status ?? 'pending';
                            $ownerColor = $ownerApprovalColors[$ownerApproval] ?? $ownerApprovalColors['pending'];
                            ?>
                            <div style="margin-top: 0.25rem;">
                                <span style="background: <?php echo $ownerColor['bg']; ?>; color: <?php echo $ownerColor['text']; ?>; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600; display: inline-block;">
                                    <i class="fas fa-check-circle"></i> <?php echo $ownerColor['label']; ?>
                                </span>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.25rem;">
                                <?php echo htmlspecialchars($booking->name); ?>
                            </div>
                            <div style="font-size: 0.875rem; color: #64748b;">
                                <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($booking->email); ?><br>
                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($booking->phone); ?>
                            </div>
                            <?php if (!empty($booking->user_name)): ?>
                                <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 0.25rem;">
                                    User: <?php echo htmlspecialchars($booking->user_name); ?>
                                </div>
                            <?php endif; ?>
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
                            <div style="margin-top: 0.25rem; color: #dc2626; font-weight: 600;">
                                <i class="fas fa-moon"></i> <?php echo $nights; ?> đêm
                            </div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <div>Phòng: <strong><?php echo $booking->rooms; ?></strong></div>
                            <div style="font-size: 0.875rem;">Khách: <strong><?php echo $booking->guests; ?></strong></div>
                        </td>
                        <td style="padding: 1rem;">
                            <strong style="color: #dc2626; font-size: 1.125rem;">
                                <?php echo number_format($booking->total_price ?? 0); ?>đ
                            </strong>
                        </td>
                        <td style="padding: 1rem; white-space: nowrap;">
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
                            <span style="background: <?php echo $color['bg']; ?>; color: <?php echo $color['text']; ?>; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; white-space: nowrap; display: inline-block;">
                                <?php echo $color['label']; ?>
                            </span>
                        </td>
                        <td style="padding: 1rem; white-space: nowrap;">
                            <?php
                            $paymentColors = [
                                'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chưa thanh toán'],
                                'paid' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã thanh toán'],
                                'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Đã hủy']
                            ];
                            $payment = $booking->payment_status ?? 'pending';
                            $pColor = $paymentColors[$payment] ?? $paymentColors['pending'];
                            ?>
                            <span style="background: <?php echo $pColor['bg']; ?>; color: <?php echo $pColor['text']; ?>; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; white-space: nowrap; display: inline-block;">
                                <?php echo $pColor['label']; ?>
                            </span>
                        </td>
                        <td style="padding: 1rem; color: #64748b; font-size: 0.875rem;">
                            <?php echo date('d/m/Y H:i', strtotime($booking->created_at)); ?>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap; align-items: center;">
                                <a href="<?php echo SITE_URL; ?>/admin/viewHotelBooking/<?php echo $booking->id; ?>" 
                                   style="background: #10b981; color: white; padding: 0.5rem 1rem; border: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 600; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.375rem; text-decoration: none;"
                                   title="Xem chi tiết">
                                    <i class="fas fa-eye"></i> Xem
                                </a>
                                
                                 <?php if ($status === 'pending'): ?>
                                     <?php
                                     // Kiểm tra xem hotel có owner không và owner đã duyệt chưa
                                     $canApprove = true;
                                     $approveMessage = 'Bạn có chắc muốn duyệt booking này?';
                                     if (!empty($booking->owner_id)) {
                                         if (empty($booking->owner_approval_status) || $booking->owner_approval_status !== 'approved') {
                                             $canApprove = false;
                                             $approveMessage = 'Không thể duyệt! Hotel này thuộc chủ khách sạn. Cần chủ khách sạn duyệt trước.';
                                         } else {
                                             $approveMessage = 'Bạn có chắc muốn duyệt booking này? (Chủ khách sạn đã duyệt)';
                                         }
                                     }
                                     ?>
                                     <?php if ($canApprove): ?>
                                     <form method="POST" action="<?php echo SITE_URL; ?>/admin/approveHotelBooking" style="display: inline;">
                                         <input type="hidden" name="id" value="<?php echo $booking->id; ?>">
                                         <button type="submit" 
                                                 onclick="return confirm('<?php echo $approveMessage; ?>');"
                                                 style="background: #10b981; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 600; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.375rem;"
                                                 title="Duyệt booking">
                                             <i class="fas fa-check-circle"></i> Duyệt
                                         </button>
                                     </form>
                                     <?php else: ?>
                                     <button type="button" 
                                             disabled
                                             style="background: #e5e7eb; color: #9ca3af; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: not-allowed; font-size: 0.875rem; font-weight: 600; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.375rem;"
                                             title="<?php echo $approveMessage; ?>">
                                         <i class="fas fa-lock"></i> Chờ chủ KS duyệt
                                     </button>
                                     <?php endif; ?>
                                     
                                     <form method="POST" action="<?php echo SITE_URL; ?>/admin/rejectHotelBooking" style="display: inline;">
                                         <input type="hidden" name="id" value="<?php echo $booking->id; ?>">
                                         <button type="submit" 
                                                 onclick="return confirm('Bạn có chắc muốn từ chối booking này? Hệ thống sẽ tự động hoàn tiền cho khách hàng.');"
                                                 style="background: #dc2626; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 600; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.375rem;"
                                                 title="Từ chối và hoàn tiền">
                                             <i class="fas fa-times-circle"></i> Từ chối
                                         </button>
                                     </form>
                                 <?php elseif ($status === 'confirmed'): ?>
                                     <!-- Nút Hoàn thành - chỉ hiển thị khi status = confirmed -->
                                     <form method="POST" action="<?php echo SITE_URL; ?>/admin/completeHotelBooking" style="display: inline;">
                                         <input type="hidden" name="id" value="<?php echo $booking->id; ?>">
                                         <button type="submit" 
                                                 onclick="return confirm('Bạn có chắc muốn đánh dấu booking này đã hoàn thành? Email thông báo sẽ được gửi cho khách hàng.');"
                                                 style="background: #3b82f6; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 600; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.375rem;"
                                                 title="Đánh dấu hoàn thành">
                                             <i class="fas fa-check-double"></i> Hoàn thành
                                         </button>
                                     </form>
                                 <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" style="padding: 3rem; text-align: center; color: #64748b;">
                            <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                            <div>Không có booking nào</div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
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
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

