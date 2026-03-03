<?php 
$page_title = 'Quản lý Điểm đến';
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
            <i class="fas fa-map-marked-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Quản lý Điểm đến
        </h2>
        <p style="color: #64748b;">Tổng cộng: <strong><?php echo number_format($total_destinations); ?></strong> điểm đến</p>
    </div>
    <a href="<?php echo SITE_URL; ?>/admin/createDestination" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-plus"></i> Tạo điểm đến mới
    </a>
</div>

<!-- Filters -->
<div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <form method="GET" action="<?php echo SITE_URL; ?>/admin/destinations" style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Lọc theo Khu vực:</label>
            <select name="region" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                <option value="">Tất cả</option>
                <option value="north" <?php echo $region_filter === 'north' ? 'selected' : ''; ?>>Miền Bắc</option>
                <option value="central" <?php echo $region_filter === 'central' ? 'selected' : ''; ?>>Miền Trung</option>
                <option value="south" <?php echo $region_filter === 'south' ? 'selected' : ''; ?>>Miền Nam</option>
            </select>
        </div>
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Lọc theo Status:</label>
            <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                <option value="">Tất cả</option>
                <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Nổi bật:</label>
            <select name="featured" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                <option value="">Tất cả</option>
                <option value="1" <?php echo $featured_filter === '1' ? 'selected' : ''; ?>>Nổi bật</option>
                <option value="0" <?php echo $featured_filter === '0' ? 'selected' : ''; ?>>Không nổi bật</option>
            </select>
        </div>
        <button type="submit" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
            <i class="fas fa-filter"></i> Lọc
        </button>
        <a href="<?php echo SITE_URL; ?>/admin/destinations" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
            <i class="fas fa-redo"></i> Reset
        </a>
    </form>
</div>

<!-- Destinations Table -->
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto;">
    <?php if (!empty($destinations)): ?>
        <table style="width: 100%; border-collapse: collapse; min-width: 1000px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">ID</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Hình ảnh</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tên điểm đến</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Khu vực</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Đánh giá</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Lượt xem</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Nổi bật</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Trạng thái</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Ngày tạo</th>
                    <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($destinations as $destination): ?>
                <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.3s;">
                    <td style="padding: 1rem; color: #64748b;">#<?php echo $destination->id; ?></td>
                    <td style="padding: 1rem;">
                        <?php
                        // Xử lý đường dẫn ảnh
                        $imageUrl = '';
                        if (!empty($destination->image)) {
                            // Nếu là URL đầy đủ (bắt đầu bằng http)
                            if (strpos($destination->image, 'http') === 0) {
                                $imageUrl = $destination->image;
                            }
                            // Nếu bắt đầu bằng public/
                            elseif (strpos($destination->image, 'public/') === 0) {
                                $imageUrl = SITE_URL . '/' . $destination->image;
                            }
                            // Nếu bắt đầu bằng images/
                            elseif (strpos($destination->image, 'images/') === 0) {
                                $imageUrl = SITE_URL . '/public/' . $destination->image;
                            }
                            // Ngược lại, thử public/images/destinations/
                            else {
                                $imageUrl = SITE_URL . '/public/images/destinations/' . $destination->image;
                            }
                        }
                        ?>
                        <div style="width: 60px; height: 60px; background: #e2e8f0; border-radius: 8px; position: relative; overflow: hidden;">
                            <?php if (!empty($imageUrl)): ?>
                                <img src="<?php echo htmlspecialchars($imageUrl); ?>" 
                                     alt="<?php echo htmlspecialchars($destination->name); ?>" 
                                     style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                     id="img-<?php echo $destination->id; ?>">
                            <?php endif; ?>
                            <div style="width: 100%; height: 100%; display: <?php echo empty($imageUrl) ? 'flex' : 'none'; ?>; align-items: center; justify-content: center; color: #94a3b8; position: absolute; top: 0; left: 0;">
                                <i class="fas fa-image"></i>
                            </div>
                        </div>
                    </td>
                    <td style="padding: 1rem;">
                        <div>
                            <span style="font-weight: 600; color: #1e293b; display: block; margin-bottom: 0.25rem;"><?php echo htmlspecialchars($destination->name); ?></span>
                            <span style="font-size: 0.875rem; color: #64748b;"><?php echo htmlspecialchars($destination->location ?? 'N/A'); ?></span>
                        </div>
                    </td>
                    <td style="padding: 1rem;">
                        <span style="background: <?php echo $destination->region === 'north' ? '#dbeafe' : ($destination->region === 'central' ? '#fef3c7' : '#d1fae5'); ?>; 
                                  color: <?php echo $destination->region === 'north' ? '#3b82f6' : ($destination->region === 'central' ? '#f59e0b' : '#059669'); ?>; 
                                  padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                            <?php 
                            echo $destination->region === 'north' ? 'Miền Bắc' : 
                                 ($destination->region === 'central' ? 'Miền Trung' : 'Miền Nam'); 
                            ?>
                        </span>
                    </td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-star" style="color: #fbbf24;"></i>
                            <span style="font-weight: 600; color: #1e293b;"><?php echo number_format($destination->rating, 1); ?></span>
                        </div>
                    </td>
                    <td style="padding: 1rem; color: #64748b;">
                        <i class="fas fa-eye" style="margin-right: 0.5rem;"></i>
                        <?php echo number_format($destination->views); ?>
                    </td>
                    <td style="padding: 1rem;">
                        <form method="POST" action="<?php echo SITE_URL; ?>/admin/toggleDestinationFeatured/<?php echo $destination->id; ?>" style="display: inline-block;">
                            <button type="submit" style="background: <?php echo $destination->featured ? '#10b981' : '#64748b'; ?>; color: white; padding: 0.5rem 1rem; border: none; border-radius: 20px; font-size: 0.875rem; font-weight: 600; cursor: pointer;">
                                <i class="fas fa-<?php echo $destination->featured ? 'star' : 'star-o'; ?>"></i>
                                <?php echo $destination->featured ? 'Nổi bật' : 'Không'; ?>
                            </button>
                        </form>
                    </td>
                    <td style="padding: 1rem;">
                        <form method="POST" action="<?php echo SITE_URL; ?>/admin/toggleDestinationStatus/<?php echo $destination->id; ?>" style="display: inline-block;">
                            <button type="submit" style="background: <?php echo $destination->status === 'active' ? '#10b981' : '#f59e0b'; ?>; color: white; padding: 0.5rem 1rem; border: none; border-radius: 20px; font-size: 0.875rem; font-weight: 600; cursor: pointer;">
                                <i class="fas fa-<?php echo $destination->status === 'active' ? 'check-circle' : 'times-circle'; ?>"></i>
                                <?php echo ucfirst($destination->status); ?>
                            </button>
                        </form>
                    </td>
                    <td style="padding: 1rem; color: #64748b; font-size: 0.875rem;">
                        <?php echo date('d/m/Y H:i', strtotime($destination->created_at)); ?>
                    </td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center;">
                            <a href="<?php echo SITE_URL; ?>/explore/detail/<?php echo $destination->id; ?>" target="_blank" style="background: #10b981; color: white; padding: 0.5rem; border-radius: 8px; text-decoration: none; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;" title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo SITE_URL; ?>/admin/editDestination/<?php echo $destination->id; ?>" style="background: #3b82f6; color: white; padding: 0.5rem; border-radius: 8px; text-decoration: none; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;" title="Chỉnh sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="<?php echo SITE_URL; ?>/admin/deleteDestination/<?php echo $destination->id; ?>" style="display: inline-block;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa điểm đến này? Hành động này không thể hoàn tác!');">
                                <button type="submit" style="background: #dc2626; color: white; padding: 0.5rem; border: none; border-radius: 8px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer;" title="Xóa">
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
        <div style="display: flex; justify-content: center; align-items: center; gap: 0.5rem; margin-top: 2rem; flex-wrap: wrap;">
            <?php if ($current_page > 1): ?>
                <a href="<?php echo SITE_URL; ?>/admin/destinations?page=<?php echo $current_page - 1; ?>&region=<?php echo $region_filter; ?>&status=<?php echo $status_filter; ?>&featured=<?php echo $featured_filter; ?>" style="background: white; color: #dc2626; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    <i class="fas fa-chevron-left"></i> Trước
                </a>
            <?php endif; ?>
            
            <?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
                <a href="<?php echo SITE_URL; ?>/admin/destinations?page=<?php echo $i; ?>&region=<?php echo $region_filter; ?>&status=<?php echo $status_filter; ?>&featured=<?php echo $featured_filter; ?>" style="background: <?php echo $i == $current_page ? '#dc2626' : 'white'; ?>; color: <?php echo $i == $current_page ? 'white' : '#dc2626'; ?>; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($current_page < $total_pages): ?>
                <a href="<?php echo SITE_URL; ?>/admin/destinations?page=<?php echo $current_page + 1; ?>&region=<?php echo $region_filter; ?>&status=<?php echo $status_filter; ?>&featured=<?php echo $featured_filter; ?>" style="background: white; color: #dc2626; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    Sau <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 4rem 2rem;">
            <i class="fas fa-map-marked-alt" style="font-size: 4rem; color: #e2e8f0; margin-bottom: 1rem;"></i>
            <h3 style="color: #64748b; margin-bottom: 0.5rem;">Không tìm thấy điểm đến nào</h3>
            <p style="color: #94a3b8;">Hãy thử thay đổi bộ lọc hoặc <a href="<?php echo SITE_URL; ?>/admin/createDestination" style="color: #dc2626; text-decoration: none; font-weight: 600;">tạo điểm đến mới</a></p>
        </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

