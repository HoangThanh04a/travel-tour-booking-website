<?php 
$page_title = 'Quản lý Hotels';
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

<!-- Header Actions -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
            <i class="fas fa-bed" style="color: #0ea5e9; margin-right: 0.5rem;"></i> Quản lý Hotels
        </h2>
        <p style="color: #64748b;">Tổng cộng: <strong><?php echo number_format($total_hotels); ?></strong> khách sạn</p>
    </div>
    <a href="<?php echo SITE_URL; ?>/hotelOwner/createHotel" style="background: #0ea5e9; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-plus"></i> Tạo hotel mới
    </a>
</div>

<!-- Filters -->
<div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <form method="GET" action="<?php echo SITE_URL; ?>/hotelOwner/hotels" style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Tìm kiếm:</label>
            <input type="text" name="search" value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>" 
                   placeholder="Tên khách sạn, địa chỉ, thành phố..."
                   style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
        </div>
        <div style="min-width: 150px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Trạng thái duyệt:</label>
            <select name="approval_status" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                <option value="">Tất cả</option>
                <option value="pending" <?php echo ($filters['approval_status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Chờ duyệt</option>
                <option value="approved" <?php echo ($filters['approval_status'] ?? '') === 'approved' ? 'selected' : ''; ?>>Đã duyệt</option>
                <option value="rejected" <?php echo ($filters['approval_status'] ?? '') === 'rejected' ? 'selected' : ''; ?>>Bị từ chối</option>
            </select>
        </div>
        <div style="min-width: 150px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Khu vực:</label>
            <select name="region" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                <option value="">Tất cả</option>
                <option value="north" <?php echo ($filters['region'] ?? '') === 'north' ? 'selected' : ''; ?>>Miền Bắc</option>
                <option value="central" <?php echo ($filters['region'] ?? '') === 'central' ? 'selected' : ''; ?>>Miền Trung</option>
                <option value="south" <?php echo ($filters['region'] ?? '') === 'south' ? 'selected' : ''; ?>>Miền Nam</option>
            </select>
        </div>
        <button type="submit" style="background: #0ea5e9; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
            <i class="fas fa-filter"></i> Lọc
        </button>
        <a href="<?php echo SITE_URL; ?>/hotelOwner/hotels" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
            <i class="fas fa-redo"></i> Reset
        </a>
    </form>
</div>

<!-- Hotels Table -->
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto;">
    <?php if (!empty($hotels)): ?>
        <table style="width: 100%; border-collapse: collapse; min-width: 1200px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">ID</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Hình ảnh</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tên khách sạn</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Địa chỉ</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Sao</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Giá</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Đánh giá</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Trạng thái duyệt</th>
                    <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hotels as $hotel): ?>
                <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa';" onmouseout="this.style.background='white';">
                    <td style="padding: 1rem; color: #64748b;">#<?php echo $hotel->id; ?></td>
                    <td style="padding: 1rem;">
                        <div style="width: 80px; height: 60px; border-radius: 8px; overflow: hidden; background: #f3f4f6; display: flex; align-items: center; justify-content: center;">
                            <?php
                            $imageUrl = '';
                            if (!empty($hotel->image)) {
                                if (strpos($hotel->image, 'http') === 0) {
                                    $imageUrl = $hotel->image;
                                } elseif (strpos($hotel->image, 'public/') === 0) {
                                    $imageUrl = SITE_URL . '/' . $hotel->image;
                                } elseif (strpos($hotel->image, 'images/') === 0) {
                                    $imageUrl = SITE_URL . '/public/' . $hotel->image;
                                } else {
                                    $imageUrl = SITE_URL . '/public/images/hotels/' . $hotel->image;
                                }
                            } else {
                                $imageUrl = SITE_URL . '/public/assets/images/destinations/visiting-place1.jpg';
                            }
                            ?>
                            <img src="<?php echo htmlspecialchars($imageUrl); ?>" 
                                 alt="<?php echo htmlspecialchars($hotel->name); ?>"
                                 style="width: 100%; height: 100%; object-fit: cover;"
                                 onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-image\' style=\'color: #cbd5e1; font-size: 1.5rem;\'></i>';">
                        </div>
                    </td>
                    <td style="padding: 1rem;">
                        <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.25rem;">
                            <?php echo htmlspecialchars($hotel->name); ?>
                        </div>
                        <div style="font-size: 0.875rem; color: #64748b;">
                            <?php echo htmlspecialchars($hotel->city ?? ''); ?>
                        </div>
                    </td>
                    <td style="padding: 1rem; color: #64748b; max-width: 200px;">
                        <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($hotel->address ?? ''); ?>">
                            <?php echo htmlspecialchars($hotel->address ?? 'N/A'); ?>
                        </div>
                    </td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; align-items: center; gap: 0.25rem;">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star" style="color: <?php echo $i <= ($hotel->stars ?? 3) ? '#fbbf24' : '#e2e8f0'; ?>; font-size: 0.875rem;"></i>
                            <?php endfor; ?>
                            <span style="margin-left: 0.25rem; font-weight: 600; color: #1e293b;"><?php echo $hotel->stars ?? 3; ?></span>
                        </div>
                    </td>
                    <td style="padding: 1rem;">
                        <div style="color: #dc2626; font-weight: 700;">
                            <?php echo number_format($hotel->price ?? 0); ?>đ/đêm
                        </div>
                        <?php if (!empty($hotel->discount_price)): ?>
                            <div style="font-size: 0.875rem; color: #64748b; text-decoration: line-through;">
                                <?php echo number_format($hotel->discount_price); ?>đ
                            </div>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; align-items: center; gap: 0.25rem;">
                            <i class="fas fa-star" style="color: #fbbf24;"></i>
                            <span style="font-weight: 600; color: #1e293b;"><?php echo number_format($hotel->rating ?? 5, 1); ?></span>
                        </div>
                    </td>
                    <td style="padding: 1rem; white-space: nowrap;">
                        <?php
                        $statusColors = [
                            'pending' => ['bg' => '#fef3c7', 'text' => '#92400e', 'label' => 'Chờ duyệt'],
                            'approved' => ['bg' => '#d1fae5', 'text' => '#065f46', 'label' => 'Đã duyệt'],
                            'rejected' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'label' => 'Bị từ chối']
                        ];
                        $status = $hotel->approval_status ?? 'pending';
                        $color = $statusColors[$status] ?? $statusColors['pending'];
                        ?>
                        <span style="background: <?php echo $color['bg']; ?>; color: <?php echo $color['text']; ?>; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; white-space: nowrap; display: inline-block;">
                            <?php echo $color['label']; ?>
                        </span>
                        <?php if ($status === 'approved' && $hotel->approval_status === 'approved'): ?>
                            <small style="display: block; font-size: 0.75rem; color: #64748b; margin-top: 0.25rem;">(Đang hiển thị)</small>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap;">
                            <a href="<?php echo SITE_URL; ?>/hotelOwner/hotelRooms/<?php echo $hotel->id; ?>" 
                               style="padding: 0.5rem; background: #f59e0b; color: white; border-radius: 6px; text-decoration: none; font-size: 0.875rem;" title="Quản lý Phòng">
                                <i class="fas fa-bed"></i>
                            </a>
                            <a href="<?php echo SITE_URL; ?>/hotelOwner/viewHotel/<?php echo $hotel->id; ?>" 
                               style="padding: 0.5rem; background: #3b82f6; color: white; border-radius: 6px; text-decoration: none; font-size: 0.875rem;" title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo SITE_URL; ?>/hotel/detail/<?php echo $hotel->id; ?>" target="_blank" 
                               style="padding: 0.5rem; background: #10b981; color: white; border-radius: 6px; text-decoration: none; font-size: 0.875rem;" title="Xem trên website">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            <a href="<?php echo SITE_URL; ?>/hotelOwner/editHotel/<?php echo $hotel->id; ?>" 
                               style="padding: 0.5rem; background: #dbeafe; color: #1e40af; border-radius: 6px; text-decoration: none; font-size: 0.875rem;" title="Sửa">
                                <i class="fas fa-edit"></i>
                                <?php if ($hotel->approval_status === 'approved'): ?>
                                    <small style="display: block; font-size: 0.625rem; color: #f59e0b; margin-top: 0.125rem;">(Cần duyệt lại)</small>
                                <?php endif; ?>
                            </a>
                            <?php if ($hotel->approval_status !== 'approved'): ?>
                            <form method="POST" action="<?php echo SITE_URL; ?>/hotelOwner/deleteHotel/<?php echo $hotel->id; ?>" style="display: inline;" onsubmit="return confirm('Bạn có chắc muốn xóa khách sạn này?');">
                                <button type="submit" style="padding: 0.5rem; background: #fee2e2; color: #dc2626; border: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem;" title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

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
            
            // Previous button
            if ($current_page > 1):
                $queryParams['page'] = $current_page - 1;
                $prevUrl = $urlParts['path'] . '?' . http_build_query($queryParams);
            ?>
                <a href="<?php echo SITE_URL . $prevUrl; ?>" style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; background: #f3f4f6; color: #64748b; font-weight: 600;">
                    <i class="fas fa-chevron-left"></i> Trước
                </a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): 
                $queryParams['page'] = $i;
                $pageUrl = $urlParts['path'] . '?' . http_build_query($queryParams);
            ?>
                <a href="<?php echo SITE_URL . $pageUrl; ?>" 
                   style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; background: <?php echo $current_page == $i ? '#0ea5e9' : '#f3f4f6'; ?>; color: <?php echo $current_page == $i ? 'white' : '#64748b'; ?>; font-weight: 600;">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php
            // Next button
            if ($current_page < $total_pages):
                $queryParams['page'] = $current_page + 1;
                $nextUrl = $urlParts['path'] . '?' . http_build_query($queryParams);
            ?>
                <a href="<?php echo SITE_URL . $nextUrl; ?>" style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; background: #f3f4f6; color: #64748b; font-weight: 600;">
                    Sau <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 3rem;">
            <i class="fas fa-bed" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
            <p style="color: #64748b; font-size: 1.125rem;">Không có khách sạn nào.</p>
            <a href="<?php echo SITE_URL; ?>/hotelOwner/createHotel" style="display: inline-block; margin-top: 1rem; background: #0ea5e9; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
                <i class="fas fa-plus"></i> Tạo hotel đầu tiên
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . 'views/layouts/hotel_owner_footer.php'; ?>

