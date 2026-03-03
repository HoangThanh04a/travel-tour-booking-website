<?php 
$page_title = 'Tạo mã giảm giá';
require_once APP_PATH . 'views/layouts/admin_header.php'; 
?>

<div style="max-width: 1000px; margin: 0 auto;">
    <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 2rem;">
            <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                <i class="fas fa-ticket-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Tạo mã giảm giá mới
            </h2>
            <p style="color: #64748b;">Tạo mã giảm giá để khuyến khích khách hàng đặt tour/hotel</p>
        </div>

        <form method="POST" action="<?php echo SITE_URL; ?>/admin/createPromoCode">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        Mã giảm giá <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="code" required maxlength="50"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; text-transform: uppercase;"
                           placeholder="Ví dụ: SUMMER2024">
                    <small style="color: #64748b; font-size: 0.875rem;">Mã sẽ được chuyển thành chữ hoa</small>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        Tên chương trình <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="name" required maxlength="200"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: Khuyến mãi mùa hè 2024">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    Mô tả
                </label>
                <textarea name="description" rows="3"
                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"
                          placeholder="Mô tả chi tiết về chương trình khuyến mãi"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        Loại giảm giá <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="discount_type" required id="discount_type"
                            style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                            onchange="updateDiscountFields()">
                        <option value="percentage">Phần trăm (%)</option>
                        <option value="fixed">Số tiền cố định (VND)</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        Giá trị giảm giá <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="number" name="discount_value" required min="0" step="0.01" id="discount_value"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Nhập giá trị">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;" id="max_discount_row">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        Giảm giá tối đa (VND)
                    </label>
                    <input type="number" name="max_discount_amount" min="0" step="0.01" id="max_discount_amount"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Để trống nếu không giới hạn">
                    <small style="color: #64748b; font-size: 0.875rem;">Chỉ áp dụng với loại phần trăm</small>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        Đơn hàng tối thiểu (VND)
                    </label>
                    <input type="number" name="min_order_amount" min="0" step="0.01" value="0"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="0">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        Áp dụng cho <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="applicable_type" required
                            style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                        <option value="both">Cả tour và hotel</option>
                        <option value="tour">Chỉ tour</option>
                        <option value="hotel">Chỉ hotel</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        Số lần sử dụng tối đa
                    </label>
                    <input type="number" name="usage_limit" min="1" id="usage_limit"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Để trống = không giới hạn">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        Số lần mỗi user
                    </label>
                    <input type="number" name="user_limit" min="1" id="user_limit"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Để trống = không giới hạn">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        Ngày bắt đầu <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="datetime-local" name="start_date" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        Ngày kết thúc <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="datetime-local" name="end_date" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    Trạng thái
                </label>
                <select name="status"
                        style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: end;">
                <a href="<?php echo SITE_URL; ?>/admin/promoCodes" 
                   style="padding: 0.875rem 1.5rem; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; color: #1e293b; font-weight: 600;">
                    Hủy
                </a>
                <button type="submit" 
                        style="background: #dc2626; color: white; padding: 0.875rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-save"></i> Tạo mã giảm giá
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function updateDiscountFields() {
    const discountType = document.getElementById('discount_type').value;
    const maxDiscountRow = document.getElementById('max_discount_row');
    const discountValue = document.getElementById('discount_value');
    
    if (discountType === 'percentage') {
        discountValue.placeholder = 'Ví dụ: 10 (tức 10%)';
        maxDiscountRow.style.display = 'grid';
    } else {
        discountValue.placeholder = 'Ví dụ: 50000 (tức 50,000 VND)';
        maxDiscountRow.style.display = 'none';
        document.getElementById('max_discount_amount').value = '';
    }
}
</script>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

