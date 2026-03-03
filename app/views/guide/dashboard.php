<?php 
$page_title = 'Dashboard Hướng dẫn viên';
require_once APP_PATH . 'views/layouts/guide_header.php'; 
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

<!-- Stats Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Tổng số tour</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: #1e293b;"><?php echo number_format($stats['total_tours'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-plane" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
    </div>

    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Tour chờ duyệt</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: #f59e0b;"><?php echo number_format($stats['pending_tours'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-clock" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
    </div>

    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Tour đã duyệt</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: #10b981;"><?php echo number_format($stats['approved_tours'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-check-circle" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
    </div>

    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Tour bị từ chối</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: #dc2626;"><?php echo number_format($stats['rejected_tours'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-times-circle" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
    </div>

    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Booking chờ duyệt</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: #f59e0b;"><?php echo number_format($stats['pending_bookings'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-calendar-clock" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
        <a href="<?php echo SITE_URL; ?>/guide/bookings?status=pending" style="color: #10b981; text-decoration: none; font-size: 0.875rem; font-weight: 600;">
            Xem tất cả <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Booking đã duyệt</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: #10b981;"><?php echo number_format($stats['approved_bookings'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-calendar-check" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
        <a href="<?php echo SITE_URL; ?>/guide/bookings?status=approved" style="color: #10b981; text-decoration: none; font-size: 0.875rem; font-weight: 600;">
            Xem tất cả <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<!-- Quick Actions -->
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; color: #1e293b;">
        <i class="fas fa-bolt" style="color: #10b981; margin-right: 0.5rem;"></i> Thao tác nhanh
    </h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <a href="<?php echo SITE_URL; ?>/guide/createTour" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 0.75rem; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='translateY(0)';">
            <i class="fas fa-plus-circle" style="font-size: 2rem;"></i>
            <span style="font-weight: 600;">Tạo tour mới</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/guide?status=pending" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 0.75rem; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='translateY(0)';">
            <i class="fas fa-clock" style="font-size: 2rem;"></i>
            <span style="font-weight: 600;">Tour chờ duyệt</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/guide?status=approved" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 0.75rem; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='translateY(0)';">
            <i class="fas fa-check-circle" style="font-size: 2rem;"></i>
            <span style="font-weight: 600;">Tour đã duyệt</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/guide/bookings?status=pending" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 0.75rem; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='translateY(0)';">
            <i class="fas fa-calendar-clock" style="font-size: 2rem;"></i>
            <span style="font-weight: 600;">Booking chờ duyệt</span>
        </a>
    </div>
</div>

<!-- Tours List -->
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">
            <i class="fas fa-list" style="color: #10b981; margin-right: 0.5rem;"></i> Danh sách tour
        </h2>
        <div style="display: flex; gap: 0.5rem;">
            <a href="<?php echo SITE_URL; ?>/guide" style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; background: <?php echo !$status_filter ? '#10b981' : '#f3f4f6'; ?>; color: <?php echo !$status_filter ? 'white' : '#64748b'; ?>;">
                Tất cả
            </a>
            <a href="<?php echo SITE_URL; ?>/guide?status=pending" style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; background: <?php echo $status_filter === 'pending' ? '#f59e0b' : '#f3f4f6'; ?>; color: <?php echo $status_filter === 'pending' ? 'white' : '#64748b'; ?>;">
                Chờ duyệt
            </a>
            <a href="<?php echo SITE_URL; ?>/guide?status=approved" style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; background: <?php echo $status_filter === 'approved' ? '#10b981' : '#f3f4f6'; ?>; color: <?php echo $status_filter === 'approved' ? 'white' : '#64748b'; ?>;">
                Đã duyệt
            </a>
            <a href="<?php echo SITE_URL; ?>/guide?status=rejected" style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; background: <?php echo $status_filter === 'rejected' ? '#dc2626' : '#f3f4f6'; ?>; color: <?php echo $status_filter === 'rejected' ? 'white' : '#64748b'; ?>;">
                Bị từ chối
            </a>
        </div>
    </div>

    <?php if (!empty($tours)): ?>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 1000px;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">ID</th>
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Hình ảnh</th>
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tên tour</th>
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Giá</th>
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Trạng thái</th>
                        <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tours as $tour): ?>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 1rem; color: #64748b;">#<?php echo $tour->id; ?></td>
                            <td style="padding: 1rem;">
                                <img src="<?php echo !empty($tour->image) ? (strpos($tour->image, 'http') === 0 ? $tour->image : SITE_URL . '/public/' . $tour->image) : SITE_URL . '/public/assets/images/destinations/visiting-place1.jpg'; ?>" 
                                     alt="<?php echo htmlspecialchars($tour->name); ?>" 
                                     style="width: 80px; height: 60px; object-fit: cover; border-radius: 8px;">
                            </td>
                            <td style="padding: 1rem;">
                                <strong style="color: #1e293b;"><?php echo htmlspecialchars($tour->name); ?></strong>
                                <?php if (!empty($tour->destination_name)): ?>
                                    <br><small style="color: #64748b;"><?php echo htmlspecialchars($tour->destination_name); ?></small>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 1rem; color: #1e293b; font-weight: 600;">
                                <?php echo number_format($tour->price); ?> VNĐ
                            </td>
                            <td style="padding: 1rem;">
                                <?php
                                $statusColors = [
                                    'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chờ duyệt'],
                                    'approved' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã duyệt'],
                                    'rejected' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Bị từ chối']
                                ];
                                $status = $tour->approval_status ?? 'pending';
                                $color = $statusColors[$status] ?? $statusColors['pending'];
                                ?>
                                <span style="background: <?php echo $color['bg']; ?>; color: <?php echo $color['text']; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem; white-space: nowrap;">
                                    <?php echo $color['label']; ?>
                                </span>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                    <a href="<?php echo SITE_URL; ?>/guide/viewTour/<?php echo $tour->id; ?>" 
                                       style="background: #3b82f6; color: white; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-size: 0.875rem;">
                                        <i class="fas fa-eye"></i> Xem
                                    </a>
                                    <a href="<?php echo SITE_URL; ?>/guide/editTour/<?php echo $tour->id; ?>" 
                                       style="background: #10b981; color: white; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-size: 0.875rem;">
                                        <i class="fas fa-edit"></i> Sửa
                                        <?php if ($tour->approval_status === 'approved'): ?>
                                            <span style="font-size: 0.7rem; display: block; margin-top: 0.1rem; opacity: 0.9;">(Cần duyệt lại)</span>
                                        <?php endif; ?>
                                    </a>
                                    <?php if ($tour->approval_status !== 'approved'): ?>
                                        <a href="<?php echo SITE_URL; ?>/guide/deleteTour/<?php echo $tour->id; ?>" 
                                           onclick="return confirm('Bạn có chắc muốn xóa tour này?');"
                                           style="background: #dc2626; color: white; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-size: 0.875rem;">
                                            <i class="fas fa-trash"></i> Xóa
                                        </a>
                                    <?php endif; ?>
                                </div>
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
                    <a href="<?php echo SITE_URL; ?>/guide?page=<?php echo $i; ?><?php echo $status_filter ? '&status=' . $status_filter : ''; ?>" 
                       style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; background: <?php echo $current_page == $i ? '#10b981' : '#f3f4f6'; ?>; color: <?php echo $current_page == $i ? 'white' : '#64748b'; ?>; font-weight: 600;">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 3rem; color: #64748b;">
            <i class="fas fa-plane" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p style="font-size: 1.125rem;">Chưa có tour nào.</p>
            <a href="<?php echo SITE_URL; ?>/guide/createTour" style="display: inline-block; margin-top: 1rem; background: #10b981; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
                <i class="fas fa-plus"></i> Tạo tour đầu tiên
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . 'views/layouts/guide_footer.php'; ?>

