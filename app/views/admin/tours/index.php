<?php 
$page_title = 'Quản lý Tours';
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
            <i class="fas fa-plane" style="color: #dc2626; margin-right: 0.5rem;"></i> Quản lý Tours
        </h2>
        <p style="color: #64748b;">Tổng cộng: <strong><?php echo number_format($total_tours); ?></strong> tour</p>
    </div>
    <a href="<?php echo SITE_URL; ?>/admin/createTour" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-plus"></i> Tạo tour mới
    </a>
</div>

<!-- Filters -->
<div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <form method="GET" action="<?php echo SITE_URL; ?>/admin/tours" style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Tìm kiếm:</label>
            <input type="text" name="search" value="<?php echo htmlspecialchars($filters['search']); ?>" 
                   placeholder="Tên tour, mô tả..."
                   style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
        </div>
        <div style="min-width: 150px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Status:</label>
            <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                <option value="">Tất cả</option>
                <option value="active" <?php echo $filters['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo $filters['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>
        <div style="min-width: 150px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Nổi bật:</label>
            <select name="featured" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                <option value="">Tất cả</option>
                <option value="1" <?php echo $filters['featured'] === '1' ? 'selected' : ''; ?>>Nổi bật</option>
                <option value="0" <?php echo $filters['featured'] === '0' ? 'selected' : ''; ?>>Không nổi bật</option>
            </select>
        </div>
        <button type="submit" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
            <i class="fas fa-filter"></i> Lọc
        </button>
        <a href="<?php echo SITE_URL; ?>/admin/tours" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
            <i class="fas fa-redo"></i> Reset
        </a>
    </form>
</div>

<!-- Tours Table -->
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto;">
    <?php if (!empty($tours)): ?>
        <table style="width: 100%; border-collapse: collapse; min-width: 1200px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">ID</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Hình ảnh</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tên tour</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Điểm đến</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Giá</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Đánh giá</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Nổi bật</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Trạng thái</th>
                    <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tours as $tour): ?>
                <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa';" onmouseout="this.style.background='white';">
                    <td style="padding: 1rem; color: #64748b;">#<?php echo $tour->id; ?></td>
                    <td style="padding: 1rem;">
                        <div style="width: 80px; height: 60px; border-radius: 8px; overflow: hidden; background: #f3f4f6; display: flex; align-items: center; justify-content: center;">
                            <?php
                            $imageUrl = '';
                            if (!empty($tour->image)) {
                                if (strpos($tour->image, 'http') === 0) {
                                    $imageUrl = $tour->image;
                                } elseif (strpos($tour->image, 'public/') === 0) {
                                    $imageUrl = SITE_URL . '/' . $tour->image;
                                } elseif (strpos($tour->image, 'images/') === 0) {
                                    $imageUrl = SITE_URL . '/public/' . $tour->image;
                                } else {
                                    $imageUrl = SITE_URL . '/public/images/tours/' . $tour->image;
                                }
                            } else {
                                $imageUrl = SITE_URL . '/public/assets/images/destinations/visiting-place1.jpg';
                            }
                            ?>
                            <img src="<?php echo htmlspecialchars($imageUrl); ?>" 
                                 alt="<?php echo htmlspecialchars($tour->name); ?>"
                                 style="width: 100%; height: 100%; object-fit: cover;"
                                 onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-image\' style=\'color: #cbd5e1; font-size: 1.5rem;\'></i>';">
                        </div>
                    </td>
                    <td style="padding: 1rem;">
                        <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.25rem;">
                            <?php echo htmlspecialchars($tour->name); ?>
                        </div>
                        <div style="font-size: 0.875rem; color: #64748b;">
                            <?php echo htmlspecialchars(mb_substr($tour->description ?? '', 0, 50)) . '...'; ?>
                        </div>
                    </td>
                    <td style="padding: 1rem; color: #64748b;">
                        <?php echo htmlspecialchars($tour->destination_name ?? 'N/A'); ?>
                    </td>
                    <td style="padding: 1rem;">
                        <?php if (!empty($tour->discount_price)): ?>
                            <div style="color: #dc2626; font-weight: 700;">
                                <?php echo number_format($tour->discount_price); ?>đ
                            </div>
                            <div style="font-size: 0.875rem; color: #64748b; text-decoration: line-through;">
                                <?php echo number_format($tour->price ?? 0); ?>đ
                            </div>
                        <?php else: ?>
                            <div style="color: #dc2626; font-weight: 700;">
                                <?php echo number_format($tour->price ?? 0); ?>đ
                            </div>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; align-items: center; gap: 0.25rem;">
                            <i class="fas fa-star" style="color: #fbbf24;"></i>
                            <span style="font-weight: 600; color: #1e293b;"><?php echo number_format($tour->rating ?? 5, 1); ?></span>
                        </div>
                    </td>
                    <td style="padding: 1rem; white-space: nowrap;">
                        <?php if ($tour->featured): ?>
                            <span style="background: #fef3c7; color: #92400e; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; white-space: nowrap; display: inline-block;">
                                <i class="fas fa-star"></i> Nổi bật
                            </span>
                        <?php else: ?>
                            <span style="color: #94a3b8; font-size: 0.875rem;">-</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem; white-space: nowrap;">
                        <?php if (($tour->status ?? 'active') === 'active'): ?>
                            <span style="background: #d1fae5; color: #065f46; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; white-space: nowrap; display: inline-block;">
                                Active
                            </span>
                        <?php else: ?>
                            <span style="background: #fee2e2; color: #991b1b; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; white-space: nowrap; display: inline-block;">
                                Inactive
                            </span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap;">
                            <a href="<?php echo SITE_URL; ?>/tour/detail/<?php echo $tour->id; ?>" target="_blank" 
                               style="padding: 0.5rem; background: #10b981; color: white; border-radius: 6px; text-decoration: none; font-size: 0.875rem;" title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo SITE_URL; ?>/admin/editTour/<?php echo $tour->id; ?>" 
                               style="padding: 0.5rem; background: #dbeafe; color: #1e40af; border-radius: 6px; text-decoration: none; font-size: 0.875rem;" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="<?php echo SITE_URL; ?>/admin/toggleTourStatus" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $tour->id; ?>">
                                <button type="submit" 
                                        style="padding: 0.5rem; background: <?php echo ($tour->status ?? 'active') === 'active' ? '#fef3c7' : '#d1fae5'; ?>; color: <?php echo ($tour->status ?? 'active') === 'active' ? '#92400e' : '#065f46'; ?>; border: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem;" 
                                        title="<?php echo ($tour->status ?? 'active') === 'active' ? 'Ẩn' : 'Hiện'; ?>">
                                    <i class="fas fa-<?php echo ($tour->status ?? 'active') === 'active' ? 'eye-slash' : 'eye'; ?>"></i>
                                </button>
                            </form>
                            <form method="POST" action="<?php echo SITE_URL; ?>/admin/toggleTourFeatured" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $tour->id; ?>">
                                <button type="submit" 
                                        style="padding: 0.5rem; background: <?php echo $tour->featured ? '#fef3c7' : '#f3f4f6'; ?>; color: <?php echo $tour->featured ? '#92400e' : '#64748b'; ?>; border: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem;" 
                                        title="<?php echo $tour->featured ? 'Bỏ nổi bật' : 'Đánh dấu nổi bật'; ?>">
                                    <i class="fas fa-star"></i>
                                </button>
                            </form>
                            <form method="POST" action="<?php echo SITE_URL; ?>/admin/deleteTour" style="display: inline;" onsubmit="return confirm('Bạn có chắc muốn xóa tour này?');">
                                <input type="hidden" name="id" value="<?php echo $tour->id; ?>">
                                <button type="submit" style="padding: 0.5rem; background: #fee2e2; color: #dc2626; border: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem;" title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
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
        <div style="text-align: center; padding: 4rem 2rem;">
            <i class="fas fa-plane" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1.5rem;"></i>
            <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 0.75rem;">Chưa có tour nào</h3>
            <p style="color: #64748b; margin-bottom: 2rem;">Hãy tạo tour đầu tiên của bạn!</p>
            <a href="<?php echo SITE_URL; ?>/admin/createTour" style="background: #dc2626; color: white; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block;">
                <i class="fas fa-plus"></i> Tạo tour mới
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

