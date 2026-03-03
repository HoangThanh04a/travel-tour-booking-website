<?php 
$page_title = 'Quản lý mã giảm giá';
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
            <i class="fas fa-ticket-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Quản lý mã giảm giá
        </h2>
        <p style="color: #64748b;">Tổng cộng: <strong><?php echo number_format($total); ?></strong> mã giảm giá</p>
    </div>
    <a href="<?php echo SITE_URL; ?>/admin/createPromoCode" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-plus"></i> Tạo mã giảm giá mới
    </a>
</div>

<!-- Filters -->
<div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <form method="GET" action="<?php echo SITE_URL; ?>/admin/promoCodes" style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Tìm kiếm:</label>
            <input type="text" name="search" placeholder="Mã hoặc tên..." 
                   value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>"
                   style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
        </div>
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Trạng thái:</label>
            <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                <option value="">Tất cả</option>
                <option value="active" <?php echo ($filters['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo ($filters['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                <option value="expired" <?php echo ($filters['status'] ?? '') === 'expired' ? 'selected' : ''; ?>>Expired</option>
            </select>
        </div>
        <div>
            <button type="submit" style="background: #3b82f6; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                <i class="fas fa-search"></i> Tìm kiếm
            </button>
        </div>
    </form>
</div>

<!-- Table -->
<div style="background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Mã</th>
                <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Tên</th>
                <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Giảm giá</th>
                <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Áp dụng</th>
                <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Hiệu lực</th>
                <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1e293b;">Trạng thái</th>
                <th style="padding: 1rem; text-align: center; font-weight: 600; color: #1e293b;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($promoCodes)): ?>
                <tr>
                    <td colspan="7" style="padding: 2rem; text-align: center; color: #64748b;">
                        <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 0.5rem; display: block;"></i>
                        Chưa có mã giảm giá nào
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($promoCodes as $promo): 
                    $now = date('Y-m-d H:i:s');
                    $isExpired = $now > $promo->end_date;
                    $statusClass = $promo->status === 'active' && !$isExpired ? 'success' : ($isExpired ? 'expired' : 'inactive');
                    $statusText = $isExpired ? 'Hết hạn' : ucfirst($promo->status);
                    
                    $discountText = '';
                    if ($promo->discount_type === 'percentage') {
                        $discountText = $promo->discount_value . '%';
                        if ($promo->max_discount_amount) {
                            $discountText .= ' (tối đa ' . number_format($promo->max_discount_amount) . ' VND)';
                        }
                    } else {
                        $discountText = number_format($promo->discount_value) . ' VND';
                    }
                ?>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 1rem;">
                            <strong style="color: #dc2626; font-size: 1.1rem;"><?php echo htmlspecialchars($promo->code); ?></strong>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($promo->name); ?></div>
                            <?php if ($promo->description): ?>
                                <div style="font-size: 0.875rem; color: #64748b; margin-top: 0.25rem;">
                                    <?php echo htmlspecialchars(mb_substr($promo->description, 0, 50)); ?>...
                                </div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem; color: #059669; font-weight: 600;">
                            <?php echo $discountText; ?>
                        </td>
                        <td style="padding: 1rem;">
                            <?php 
                            $applicableText = [
                                'tour' => 'Tour',
                                'hotel' => 'Hotel',
                                'both' => 'Cả hai'
                            ];
                            echo $applicableText[$promo->applicable_type] ?? 'N/A';
                            ?>
                        </td>
                        <td style="padding: 1rem; font-size: 0.875rem; color: #64748b;">
                            <div><?php echo date('d/m/Y', strtotime($promo->start_date)); ?></div>
                            <div>→ <?php echo date('d/m/Y', strtotime($promo->end_date)); ?></div>
                        </td>
                        <td style="padding: 1rem;">
                            <span style="padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;
                                background: <?php echo $statusClass === 'success' ? '#d1fae5' : ($statusClass === 'expired' ? '#fee2e2' : '#f3f4f6'); ?>;
                                color: <?php echo $statusClass === 'success' ? '#059669' : ($statusClass === 'expired' ? '#dc2626' : '#64748b'); ?>;">
                                <?php echo $statusText; ?>
                            </span>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <a href="<?php echo SITE_URL; ?>/admin/editPromoCode/<?php echo $promo->id; ?>" 
                                   style="color: #3b82f6; text-decoration: none; padding: 0.5rem; border-radius: 6px; transition: background 0.3s;"
                                   onmouseover="this.style.background='#eff6ff';"
                                   onmouseout="this.style.background='transparent';"
                                   title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($promo->status === 'active' && !$isExpired): ?>
                                <form method="POST" action="<?php echo SITE_URL; ?>/admin/togglePromoCodeStatus/<?php echo $promo->id; ?>" 
                                      style="display: inline;"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn vô hiệu hóa mã giảm giá này?');">
                                    <button type="submit" 
                                            style="background: none; border: none; color: #f59e0b; cursor: pointer; padding: 0.5rem; border-radius: 6px; transition: background 0.3s;"
                                            onmouseover="this.style.background='#fffbeb';"
                                            onmouseout="this.style.background='transparent';"
                                            title="Vô hiệu hóa">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                </form>
                                <?php elseif ($promo->status === 'inactive'): ?>
                                <form method="POST" action="<?php echo SITE_URL; ?>/admin/togglePromoCodeStatus/<?php echo $promo->id; ?>" 
                                      style="display: inline;">
                                    <button type="submit" 
                                            style="background: none; border: none; color: #10b981; cursor: pointer; padding: 0.5rem; border-radius: 6px; transition: background 0.3s;"
                                            onmouseover="this.style.background='#ecfdf5';"
                                            onmouseout="this.style.background='transparent';"
                                            title="Kích hoạt">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                                <form method="POST" action="<?php echo SITE_URL; ?>/admin/deletePromoCode/<?php echo $promo->id; ?>" 
                                      style="display: inline;"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa mã giảm giá này?');">
                                    <button type="submit" 
                                            style="background: none; border: none; color: #dc2626; cursor: pointer; padding: 0.5rem; border-radius: 6px; transition: background 0.3s;"
                                            onmouseover="this.style.background='#fef2f2';"
                                            onmouseout="this.style.background='transparent';"
                                            title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
    <div style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 2rem;">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="<?php echo SITE_URL; ?>/admin/promoCodes?page=<?php echo $i; ?>&status=<?php echo urlencode($filters['status'] ?? ''); ?>&search=<?php echo urlencode($filters['search'] ?? ''); ?>"
               style="padding: 0.5rem 1rem; border: 1px solid #e2e8f0; border-radius: 6px; text-decoration: none; color: #1e293b;
                      <?php echo $i == $current_page ? 'background: #dc2626; color: white; border-color: #dc2626;' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

