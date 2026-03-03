<?php 
$page_title = 'Hotel chờ duyệt';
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
            <i class="fas fa-clock" style="color: #f59e0b; margin-right: 0.5rem;"></i> Hotel chờ duyệt
        </h2>
        <p style="color: #64748b;">Tổng cộng: <strong><?php echo number_format($total_hotels); ?></strong> hotel đang chờ duyệt</p>
    </div>
    <a href="<?php echo SITE_URL; ?>/admin/hotels" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<?php if (!empty($hotels)): ?>
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 1200px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">ID</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Hình ảnh</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tên hotel</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Chủ khách sạn</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Địa chỉ</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Giá</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Ngày tạo</th>
                    <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hotels as $hotel): ?>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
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
                        <td style="padding: 1rem;">
                            <?php if (!empty($hotel->owner_name)): ?>
                                <div style="color: #1e293b; font-weight: 600;">
                                    <?php echo htmlspecialchars($hotel->owner_name); ?>
                                </div>
                                <?php if (!empty($hotel->owner_email)): ?>
                                    <div style="font-size: 0.875rem; color: #64748b;">
                                        <?php echo htmlspecialchars($hotel->owner_email); ?>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="color: #94a3b8;">-</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem; color: #64748b; max-width: 200px;">
                            <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($hotel->address ?? ''); ?>">
                                <?php echo htmlspecialchars($hotel->address ?? 'N/A'); ?>
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="color: #dc2626; font-weight: 700;">
                                <?php echo number_format($hotel->price ?? 0); ?>đ/đêm
                            </div>
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <?php echo date('d/m/Y H:i', strtotime($hotel->created_at)); ?>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <form method="POST" action="<?php echo SITE_URL; ?>/admin/approveHotel/<?php echo $hotel->id; ?>" style="display: inline;">
                                    <button type="submit" onclick="return confirm('Bạn có chắc muốn duyệt hotel này?');"
                                            style="background: #10b981; color: white; padding: 0.5rem 1rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                                        <i class="fas fa-check"></i> Duyệt
                                    </button>
                                </form>
                                <form method="POST" action="<?php echo SITE_URL; ?>/admin/rejectHotel/<?php echo $hotel->id; ?>" style="display: inline;">
                                    <button type="submit" onclick="return confirm('Bạn có chắc muốn từ chối hotel này?');"
                                            style="background: #dc2626; color: white; padding: 0.5rem 1rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                                        <i class="fas fa-times"></i> Từ chối
                                    </button>
                                </form>
                                <a href="<?php echo SITE_URL; ?>/admin/viewHotel/<?php echo $hotel->id; ?>" 
                                   style="background: #3b82f6; color: white; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                                    <i class="fas fa-eye"></i> Xem
                                </a>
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
                   style="padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; background: <?php echo $current_page == $i ? '#dc2626' : '#f3f4f6'; ?>; color: <?php echo $current_page == $i ? 'white' : '#64748b'; ?>; font-weight: 600;">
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
    </div>
<?php else: ?>
    <div style="background: white; padding: 3rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <i class="fas fa-bed" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
        <p style="color: #64748b; font-size: 1.125rem;">Không có hotel nào đang chờ duyệt.</p>
    </div>
<?php endif; ?>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

