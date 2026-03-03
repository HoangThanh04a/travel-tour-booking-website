<?php 
$page_title = 'Tour chờ duyệt';
require_once APP_PATH . 'views/layouts/admin_header.php'; 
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
            <i class="fas fa-clock" style="color: #f59e0b; margin-right: 0.5rem;"></i> Tour chờ duyệt
        </h2>
        <p style="color: #64748b;">Tổng cộng: <strong><?php echo number_format($total_tours); ?></strong> tour đang chờ duyệt</p>
    </div>
    <a href="<?php echo SITE_URL; ?>/admin/tours" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<?php if (!empty($tours)): ?>
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 1200px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">ID</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Hình ảnh</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tên tour</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Hướng dẫn viên</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Giá</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Ngày tạo</th>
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
                        <td style="padding: 1rem;">
                            <div style="color: #1e293b; font-weight: 600;"><?php echo htmlspecialchars($tour->guide_name ?? 'N/A'); ?></div>
                            <?php if (!empty($tour->guide_email)): ?>
                                <small style="color: #64748b;"><?php echo htmlspecialchars($tour->guide_email); ?></small>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem; color: #1e293b; font-weight: 600;">
                            <?php echo number_format($tour->price); ?> VNĐ
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <?php echo date('d/m/Y H:i', strtotime($tour->created_at)); ?>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <a href="<?php echo SITE_URL; ?>/admin/tours?action=view&id=<?php echo $tour->id; ?>" 
                                   style="background: #3b82f6; color: white; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-size: 0.875rem;">
                                    <i class="fas fa-eye"></i> Xem
                                </a>
                                <form method="POST" action="<?php echo SITE_URL; ?>/admin/approveTour/<?php echo $tour->id; ?>" style="display: inline;">
                                    <button type="submit" onclick="return confirm('Bạn có chắc muốn duyệt tour này?');"
                                            style="background: #10b981; color: white; padding: 0.5rem 1rem; border: none; border-radius: 8px; cursor: pointer; font-size: 0.875rem;">
                                        <i class="fas fa-check"></i> Duyệt
                                    </button>
                                </form>
                                <form method="POST" action="<?php echo SITE_URL; ?>/admin/rejectTour/<?php echo $tour->id; ?>" style="display: inline;">
                                    <button type="submit" onclick="return confirm('Bạn có chắc muốn từ chối tour này?');"
                                            style="background: #dc2626; color: white; padding: 0.5rem 1rem; border: none; border-radius: 8px; cursor: pointer; font-size: 0.875rem;">
                                        <i class="fas fa-times"></i> Từ chối
                                    </button>
                                </form>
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
                <a href="<?php echo SITE_URL; ?>/admin/pendingTours?page=<?php echo $i; ?>" 
                   style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; background: <?php echo $current_page == $i ? '#dc2626' : '#f3f4f6'; ?>; color: <?php echo $current_page == $i ? 'white' : '#64748b'; ?>; font-weight: 600;">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div style="background: white; padding: 3rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <i class="fas fa-check-circle" style="font-size: 3rem; color: #10b981; margin-bottom: 1rem; opacity: 0.5;"></i>
        <p style="font-size: 1.125rem; color: #64748b;">Không có tour nào đang chờ duyệt.</p>
    </div>
<?php endif; ?>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

