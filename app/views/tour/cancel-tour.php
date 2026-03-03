<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Hủy đặt tour</h1>
        <p>Vui lòng điền thông tin để hủy đặt tour</p>
    </div>
</section>

<!-- Cancel Tour Section -->
<section class="section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <!-- Messages -->
            <?php if (isset($_SESSION['error'])): ?>
                <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #10b981;">
                    <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <!-- Tour Info Card -->
            <div style="background: white; border-radius: 15px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h2 style="color: #1e293b; font-weight: 700; font-size: 1.5rem; margin-bottom: 1rem;">
                    <?php echo htmlspecialchars($tour->name ?? 'Tour không xác định'); ?>
                </h2>
                <div style="color: #64748b; font-size: 0.9375rem; margin-bottom: 0.5rem;">
                    <strong>Mã đặt tour:</strong> #<?php echo $booking->id; ?>
                </div>
                <div style="color: #64748b; font-size: 0.9375rem; margin-bottom: 0.5rem;">
                    <strong>Tổng tiền:</strong> <span style="color: #dc2626; font-weight: 700;"><?php echo number_format($booking->total_price ?? 0, 0, ',', '.'); ?> đ</span>
                </div>
                <div style="color: #64748b; font-size: 0.9375rem;">
                    <strong>Ngày khởi hành:</strong> <?php echo date('d/m/Y', strtotime($booking->tour_date)); ?>
                </div>
            </div>

            <?php if ($step == '1'): ?>
            <!-- Step 1: Form thông tin -->
            <div style="background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #1e293b; font-weight: 700; font-size: 1.25rem; margin-bottom: 1.5rem;">
                    <i class="fas fa-info-circle" style="color: #dc2626;"></i> Thông tin đặt tour
                </h3>
                
                <div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; color: #1e293b; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9375rem;">
                            <i class="fas fa-user"></i> Họ tên
                        </label>
                        <input type="text" 
                               value="<?php echo htmlspecialchars($booking->name ?? ''); ?>" 
                               readonly
                               style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; background: #f8f9fa; color: #64748b;">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; color: #1e293b; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9375rem;">
                            <i class="fas fa-phone"></i> Số điện thoại
                        </label>
                        <input type="text" 
                               value="<?php echo htmlspecialchars($booking->phone ?? ''); ?>" 
                               readonly
                               style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; background: #f8f9fa; color: #64748b;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                        <div>
                            <label style="display: block; color: #1e293b; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9375rem;">
                                <i class="fas fa-user-friends"></i> Số lượng người lớn
                            </label>
                            <input type="number" 
                                   value="<?php echo $booking->adults ?? 1; ?>" 
                                   readonly
                                   style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; background: #f8f9fa; color: #64748b;">
                        </div>

                        <div>
                            <label style="display: block; color: #1e293b; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9375rem;">
                                <i class="fas fa-child"></i> Số lượng trẻ em
                            </label>
                            <input type="number" 
                                   value="<?php echo $booking->children ?? 0; ?>" 
                                   readonly
                                   style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; background: #f8f9fa; color: #64748b;">
                        </div>
                    </div>
                    
                    <button type="button" 
                            onclick="showReasonForm()"
                            style="width: 100%; padding: 1rem; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220, 38, 38, 0.4)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.3)';">
                        <i class="fas fa-money-bill-wave"></i> Hoàn tiền
                    </button>
                </div>
            </div>

            <!-- Step 2: Form lý do (ẩn ban đầu) -->
            <div id="reasonForm" style="display: none; background: white; border-radius: 15px; padding: 2rem; margin-top: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #1e293b; font-weight: 700; font-size: 1.25rem; margin-bottom: 1.5rem;">
                    <i class="fas fa-comment-alt" style="color: #dc2626;"></i> Lý do hủy tour
                </h3>
                
                <form method="POST" action="<?php echo SITE_URL; ?>/tour/process-cancel-tour">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; color: #1e293b; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9375rem;">
                            <i class="fas fa-edit"></i> Vui lòng nhập lý do hủy tour <span style="color: #dc2626;">*</span>
                        </label>
                        <textarea name="cancellation_reason" 
                                  rows="5" 
                                  required
                                  placeholder="Ví dụ: Thay đổi kế hoạch, không thể tham gia, v.v..."
                                  style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; font-family: inherit; resize: vertical;"
                                  onfocus="this.style.borderColor='#dc2626';"
                                  onblur="this.style.borderColor='#e2e8f0';"></textarea>
                    </div>

                    <input type="hidden" name="booking_id" value="<?php echo $booking->id; ?>">
                    
                    <div style="display: flex; gap: 1rem;">
                        <button type="button" 
                                onclick="hideReasonForm()"
                                style="flex: 1; padding: 1rem; background: #f3f4f6; color: #1e293b; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s;"
                                onmouseover="this.style.background='#e2e8f0';"
                                onmouseout="this.style.background='#f3f4f6';">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </button>
                        <button type="submit" 
                                style="flex: 1; padding: 1rem; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);"
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220, 38, 38, 0.4)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.3)';">
                            <i class="fas fa-check-circle"></i> Xác nhận hủy tour
                        </button>
                    </div>
                </form>
            </div>

            <?php elseif ($step == '2'): ?>
            <!-- Step 2: Chỉ hiển thị form lý do -->
            <div style="background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #1e293b; font-weight: 700; font-size: 1.25rem; margin-bottom: 1.5rem;">
                    <i class="fas fa-comment-alt" style="color: #dc2626;"></i> Lý do hủy tour
                </h3>
                
                <form method="POST" action="<?php echo SITE_URL; ?>/tour/process-cancel-tour">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; color: #1e293b; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9375rem;">
                            <i class="fas fa-edit"></i> Vui lòng nhập lý do hủy tour <span style="color: #dc2626;">*</span>
                        </label>
                        <textarea name="cancellation_reason" 
                                  rows="5" 
                                  required
                                  placeholder="Ví dụ: Thay đổi kế hoạch, không thể tham gia, v.v..."
                                  style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; font-family: inherit; resize: vertical;"
                                  onfocus="this.style.borderColor='#dc2626';"
                                  onblur="this.style.borderColor='#e2e8f0';"></textarea>
                    </div>

                    <input type="hidden" name="booking_id" value="<?php echo $booking->id; ?>">
                    
                    <div style="display: flex; gap: 1rem;">
                        <a href="<?php echo SITE_URL; ?>/tour/cancel-tour/<?php echo $booking->id; ?>?step=1"
                           style="flex: 1; padding: 1rem; background: #f3f4f6; color: #1e293b; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s; text-decoration: none; text-align: center; display: flex; align-items: center; justify-content: center; gap: 0.5rem;"
                           onmouseover="this.style.background='#e2e8f0';"
                           onmouseout="this.style.background='#f3f4f6';">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                        <button type="submit" 
                                style="flex: 1; padding: 1rem; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);"
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220, 38, 38, 0.4)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.3)';">
                            <i class="fas fa-check-circle"></i> Xác nhận hủy tour
                        </button>
                    </div>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
function showReasonForm() {
    document.getElementById('reasonForm').style.display = 'block';
    document.getElementById('reasonForm').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function hideReasonForm() {
    document.getElementById('reasonForm').style.display = 'none';
}
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

