<?php 
$page_title = 'Quản lý Phòng - ' . $hotel->name;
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

<!-- Header Actions -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
            <i class="fas fa-bed" style="color: #dc2626; margin-right: 0.5rem;"></i> Quản lý Phòng
        </h2>
        <p style="color: #64748b;">
            Khách sạn: <strong><?php echo htmlspecialchars($hotel->name); ?></strong> | 
            Tổng cộng: <strong><?php echo number_format(count($rooms)); ?></strong> phòng
        </p>
    </div>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="<?php echo SITE_URL; ?>/admin/createRoom/<?php echo $hotel->id; ?>" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-plus"></i> Tạo phòng mới
        </a>
        <a href="<?php echo SITE_URL; ?>/admin/viewHotel/<?php echo $hotel->id; ?>" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<!-- Rooms Table -->
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto;">
    <?php if (!empty($rooms)): ?>
        <table style="width: 100%; border-collapse: collapse; min-width: 1200px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">ID</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Hình ảnh</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tên phòng</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Kích thước</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Loại giường</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tối đa</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Giá</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Trạng thái</th>
                    <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rooms as $room): ?>
                    <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa';" onmouseout="this.style.background='white';">
                        <td style="padding: 1rem; color: #64748b;">#<?php echo $room->id; ?></td>
                        <td style="padding: 1rem;">
                            <div style="width: 80px; height: 60px; border-radius: 8px; overflow: hidden; background: #f3f4f6; display: flex; align-items: center; justify-content: center;">
                                <?php
                                $imageUrl = '';
                                if (!empty($room->image)) {
                                    if (strpos($room->image, 'http') === 0) {
                                        $imageUrl = $room->image;
                                    } elseif (strpos($room->image, 'public/') === 0) {
                                        $imageUrl = SITE_URL . '/' . $room->image;
                                    } elseif (strpos($room->image, 'images/') === 0) {
                                        $imageUrl = SITE_URL . '/public/' . $room->image;
                                    } else {
                                        $imageUrl = SITE_URL . '/public/images/hotels/' . $room->image;
                                    }
                                }
                                if (!empty($imageUrl)):
                                ?>
                                    <img src="<?php echo htmlspecialchars($imageUrl); ?>" 
                                         alt="<?php echo htmlspecialchars($room->name); ?>" 
                                         style="width: 100%; height: 100%; object-fit: cover;"
                                         onerror="this.parentElement.innerHTML='<i class=\'fas fa-image\' style=\'color: #cbd5e1; font-size: 1.5rem;\'></i>';">
                                <?php else: ?>
                                    <i class="fas fa-image" style="color: #cbd5e1; font-size: 1.5rem;"></i>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <strong style="color: #1e293b;"><?php echo htmlspecialchars($room->name); ?></strong>
                            <?php if (!empty($room->description)): ?>
                                <br><small style="color: #64748b;"><?php echo htmlspecialchars(mb_substr($room->description, 0, 50)) . (mb_strlen($room->description) > 50 ? '...' : ''); ?></small>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <?php echo htmlspecialchars($room->size ?? 'N/A'); ?>
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <?php echo htmlspecialchars($room->bed_type ?? 'N/A'); ?>
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <?php echo $room->max_guests ?? 2; ?> người
                        </td>
                        <td style="padding: 1rem; color: #1e293b; font-weight: 600;">
                            <?php if (!empty($room->discount_price) && $room->discount_price < $room->price): ?>
                                <div style="font-size: 0.875rem; color: #64748b; text-decoration: line-through;"><?php echo number_format($room->price); ?>đ</div>
                                <div style="color: #dc2626;"><?php echo number_format($room->discount_price); ?>đ/đêm</div>
                            <?php else: ?>
                                <?php echo number_format($room->price); ?>đ/đêm
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem;">
                            <span style="background: <?php echo $room->status === 'active' ? '#d1fae5' : '#fee2e2'; ?>; color: <?php echo $room->status === 'active' ? '#059669' : '#dc2626'; ?>; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; white-space: nowrap;">
                                <?php echo $room->status === 'active' ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <a href="<?php echo SITE_URL; ?>/admin/editRoom/<?php echo $hotel->id; ?>/<?php echo $room->id; ?>" 
                                   style="background: #3b82f6; color: white; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-size: 0.875rem;">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>
                                <form method="POST" action="<?php echo SITE_URL; ?>/admin/deleteRoom/<?php echo $hotel->id; ?>/<?php echo $room->id; ?>" style="display: inline;" onsubmit="return confirm('Bạn có chắc muốn xóa phòng này?');">
                                    <button type="submit" style="background: #dc2626; color: white; padding: 0.5rem 1rem; border: none; border-radius: 8px; cursor: pointer; font-size: 0.875rem;">
                                        <i class="fas fa-trash"></i> Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="text-align: center; padding: 3rem;">
            <i class="fas fa-bed" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
            <p style="color: #64748b; font-size: 1.125rem; margin-bottom: 1.5rem;">Chưa có phòng nào cho khách sạn này.</p>
            <a href="<?php echo SITE_URL; ?>/admin/createRoom/<?php echo $hotel->id; ?>" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-plus"></i> Tạo phòng đầu tiên
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

$page_title = 'Quản lý Phòng - ' . $hotel->name;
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

<!-- Header Actions -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
            <i class="fas fa-bed" style="color: #dc2626; margin-right: 0.5rem;"></i> Quản lý Phòng
        </h2>
        <p style="color: #64748b;">
            Khách sạn: <strong><?php echo htmlspecialchars($hotel->name); ?></strong> | 
            Tổng cộng: <strong><?php echo number_format(count($rooms)); ?></strong> phòng
        </p>
    </div>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="<?php echo SITE_URL; ?>/admin/createRoom/<?php echo $hotel->id; ?>" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-plus"></i> Tạo phòng mới
        </a>
        <a href="<?php echo SITE_URL; ?>/admin/viewHotel/<?php echo $hotel->id; ?>" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<!-- Rooms Table -->
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto;">
    <?php if (!empty($rooms)): ?>
        <table style="width: 100%; border-collapse: collapse; min-width: 1200px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">ID</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Hình ảnh</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tên phòng</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Kích thước</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Loại giường</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tối đa</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Giá</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Trạng thái</th>
                    <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rooms as $room): ?>
                    <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa';" onmouseout="this.style.background='white';">
                        <td style="padding: 1rem; color: #64748b;">#<?php echo $room->id; ?></td>
                        <td style="padding: 1rem;">
                            <div style="width: 80px; height: 60px; border-radius: 8px; overflow: hidden; background: #f3f4f6; display: flex; align-items: center; justify-content: center;">
                                <?php
                                $imageUrl = '';
                                if (!empty($room->image)) {
                                    if (strpos($room->image, 'http') === 0) {
                                        $imageUrl = $room->image;
                                    } elseif (strpos($room->image, 'public/') === 0) {
                                        $imageUrl = SITE_URL . '/' . $room->image;
                                    } elseif (strpos($room->image, 'images/') === 0) {
                                        $imageUrl = SITE_URL . '/public/' . $room->image;
                                    } else {
                                        $imageUrl = SITE_URL . '/public/images/hotels/' . $room->image;
                                    }
                                }
                                if (!empty($imageUrl)):
                                ?>
                                    <img src="<?php echo htmlspecialchars($imageUrl); ?>" 
                                         alt="<?php echo htmlspecialchars($room->name); ?>" 
                                         style="width: 100%; height: 100%; object-fit: cover;"
                                         onerror="this.parentElement.innerHTML='<i class=\'fas fa-image\' style=\'color: #cbd5e1; font-size: 1.5rem;\'></i>';">
                                <?php else: ?>
                                    <i class="fas fa-image" style="color: #cbd5e1; font-size: 1.5rem;"></i>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <strong style="color: #1e293b;"><?php echo htmlspecialchars($room->name); ?></strong>
                            <?php if (!empty($room->description)): ?>
                                <br><small style="color: #64748b;"><?php echo htmlspecialchars(mb_substr($room->description, 0, 50)) . (mb_strlen($room->description) > 50 ? '...' : ''); ?></small>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <?php echo htmlspecialchars($room->size ?? 'N/A'); ?>
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <?php echo htmlspecialchars($room->bed_type ?? 'N/A'); ?>
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <?php echo $room->max_guests ?? 2; ?> người
                        </td>
                        <td style="padding: 1rem; color: #1e293b; font-weight: 600;">
                            <?php if (!empty($room->discount_price) && $room->discount_price < $room->price): ?>
                                <div style="font-size: 0.875rem; color: #64748b; text-decoration: line-through;"><?php echo number_format($room->price); ?>đ</div>
                                <div style="color: #dc2626;"><?php echo number_format($room->discount_price); ?>đ/đêm</div>
                            <?php else: ?>
                                <?php echo number_format($room->price); ?>đ/đêm
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem;">
                            <span style="background: <?php echo $room->status === 'active' ? '#d1fae5' : '#fee2e2'; ?>; color: <?php echo $room->status === 'active' ? '#059669' : '#dc2626'; ?>; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; white-space: nowrap;">
                                <?php echo $room->status === 'active' ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <a href="<?php echo SITE_URL; ?>/admin/editRoom/<?php echo $hotel->id; ?>/<?php echo $room->id; ?>" 
                                   style="background: #3b82f6; color: white; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-size: 0.875rem;">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>
                                <form method="POST" action="<?php echo SITE_URL; ?>/admin/deleteRoom/<?php echo $hotel->id; ?>/<?php echo $room->id; ?>" style="display: inline;" onsubmit="return confirm('Bạn có chắc muốn xóa phòng này?');">
                                    <button type="submit" style="background: #dc2626; color: white; padding: 0.5rem 1rem; border: none; border-radius: 8px; cursor: pointer; font-size: 0.875rem;">
                                        <i class="fas fa-trash"></i> Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="text-align: center; padding: 3rem;">
            <i class="fas fa-bed" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
            <p style="color: #64748b; font-size: 1.125rem; margin-bottom: 1.5rem;">Chưa có phòng nào cho khách sạn này.</p>
            <a href="<?php echo SITE_URL; ?>/admin/createRoom/<?php echo $hotel->id; ?>" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-plus"></i> Tạo phòng đầu tiên
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

