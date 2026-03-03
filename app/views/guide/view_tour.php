<?php 
$page_title = 'Chi tiết Tour';
require_once APP_PATH . 'views/layouts/guide_header.php'; 
?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
        <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                <?php echo htmlspecialchars($tour->name); ?>
            </h2>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <?php
                $statusColors = [
                    'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chờ duyệt'],
                    'approved' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã duyệt'],
                    'rejected' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Bị từ chối']
                ];
                $status = $tour->approval_status ?? 'pending';
                $color = $statusColors[$status] ?? $statusColors['pending'];
                ?>
                <span style="background: <?php echo $color['bg']; ?>; color: <?php echo $color['text']; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem;">
                    <?php echo $color['label']; ?>
                </span>
                <span style="background: <?php echo $tour->status === 'active' ? '#d1fae5' : '#fee2e2'; ?>; color: <?php echo $tour->status === 'active' ? '#065f46' : '#991b1b'; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem;">
                    <?php echo $tour->status === 'active' ? 'Hoạt động' : 'Không hoạt động'; ?>
                </span>
            </div>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <a href="<?php echo SITE_URL; ?>/guide/editTour/<?php echo $tour->id; ?>" 
               style="background: #10b981; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
                <i class="fas fa-edit"></i> Chỉnh sửa
                <?php if ($tour->approval_status === 'approved'): ?>
                    <small style="display: block; font-size: 0.75rem; margin-top: 0.25rem; opacity: 0.9;">(Sẽ cần duyệt lại)</small>
                <?php endif; ?>
            </a>
            <a href="<?php echo SITE_URL; ?>/guide" 
               style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
        <div>
            <img src="<?php echo !empty($tour->image) ? (strpos($tour->image, 'http') === 0 ? $tour->image : SITE_URL . '/public/' . $tour->image) : SITE_URL . '/public/assets/images/destinations/visiting-place1.jpg'; ?>" 
                 alt="<?php echo htmlspecialchars($tour->name); ?>" 
                 style="width: 100%; height: 300px; object-fit: cover; border-radius: 12px;">
        </div>
        <div>
            <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">Thông tin tour</h3>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <div style="display: flex; justify-content: space-between; padding: 0.75rem; background: #f8f9fa; border-radius: 8px;">
                    <span style="color: #64748b;"><strong>Giá:</strong></span>
                    <span style="color: #1e293b; font-weight: 600;"><?php echo number_format($tour->price); ?> VNĐ</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0.75rem; background: #f8f9fa; border-radius: 8px;">
                    <span style="color: #64748b;"><strong>Thời gian:</strong></span>
                    <span style="color: #1e293b; font-weight: 600;"><?php echo htmlspecialchars($tour->duration ?? 'N/A'); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0.75rem; background: #f8f9fa; border-radius: 8px;">
                    <span style="color: #64748b;"><strong>Số người tối đa:</strong></span>
                    <span style="color: #1e293b; font-weight: 600;"><?php echo $tour->max_people ?? 20; ?> người</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0.75rem; background: #f8f9fa; border-radius: 8px;">
                    <span style="color: #64748b;"><strong>Điểm khởi hành:</strong></span>
                    <span style="color: #1e293b; font-weight: 600;"><?php echo htmlspecialchars($tour->departure_location ?? 'N/A'); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0.75rem; background: #f8f9fa; border-radius: 8px;">
                    <span style="color: #64748b;"><strong>Đánh giá:</strong></span>
                    <span style="color: #1e293b; font-weight: 600;"><?php echo number_format($tour->rating ?? 5, 1); ?> <i class="fas fa-star" style="color: #fbbf24;"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">Mô tả</h3>
        <p style="color: #64748b; line-height: 1.8;"><?php echo nl2br(htmlspecialchars($tour->description ?? 'Chưa có mô tả')); ?></p>
    </div>

    <?php if (!empty($tour->content)): ?>
    <div style="margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">Nội dung chi tiết</h3>
        <div style="color: #64748b; line-height: 1.8;"><?php echo nl2br(htmlspecialchars($tour->content)); ?></div>
    </div>
    <?php endif; ?>

    <?php if (!empty($tour->itinerary)): ?>
    <div style="margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">Lịch trình</h3>
        <div style="color: #64748b; line-height: 1.8; white-space: pre-line;"><?php echo htmlspecialchars($tour->itinerary); ?></div>
    </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . 'views/layouts/guide_footer.php'; ?>

