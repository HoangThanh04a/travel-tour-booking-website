<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<section style="padding: 4rem 0; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 80vh;">
    <div class="container" style="max-width: 600px; margin: 0 auto; padding: 0 1rem;">
        
        <div style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h1 style="color: #1e293b; font-size: 1.75rem; font-weight: 700; margin-bottom: 1rem; text-align: center;">
                <i class="fas fa-sync-alt" style="color: #dc2626; margin-right: 0.5rem;"></i>
                Kiểm tra thanh toán
            </h1>
            
            <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
                <p style="color: #92400e; margin: 0; font-size: 0.9375rem;">
                    <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                    <strong>Hướng dẫn:</strong> Nếu bạn đã thanh toán thành công trên VNPay nhưng trạng thái chưa được cập nhật, vui lòng nhập Transaction ID từ VNPay để xác nhận.
                </p>
            </div>
            
            <!-- Thông tin booking -->
            <div style="background: #f8f9fa; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem;">
                <h3 style="color: #1e293b; font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem;">
                    <i class="fas fa-receipt" style="color: #dc2626; margin-right: 0.5rem;"></i>
                    Thông tin đơn hàng
                </h3>
                
                <div style="display: grid; gap: 0.75rem;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #64748b;">Mã đơn hàng:</span>
                        <strong style="color: #1e293b;">#<?php echo $booking->id; ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #64748b;">Tour:</span>
                        <strong style="color: #1e293b; text-align: right;"><?php echo htmlspecialchars($booking->tour_name ?? 'N/A'); ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #64748b;">Tổng tiền:</span>
                        <strong style="color: #dc2626;"><?php echo number_format($booking->total_price ?? 0); ?>đ</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #64748b;">Trạng thái thanh toán:</span>
                        <span style="background: #fef3c7; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600;">
                            Chưa thanh toán
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Form nhập Transaction ID -->
            <form method="POST" action="<?php echo SITE_URL; ?>/payment/confirmPayment">
                <input type="hidden" name="booking_id" value="<?php echo $booking->id; ?>">
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; color: #1e293b; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9375rem;">
                        <i class="fas fa-key" style="color: #dc2626; margin-right: 0.5rem;"></i>
                        Transaction ID từ VNPay
                    </label>
                    <input type="text" 
                           name="transaction_id" 
                           required
                           placeholder="Nhập Transaction ID từ email hoặc trang thanh toán VNPay"
                           style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;"
                           onfocus="this.style.borderColor='#dc2626';"
                           onblur="this.style.borderColor='#e2e8f0';">
                    <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem; margin-bottom: 0;">
                        Transaction ID thường được gửi qua email hoặc hiển thị trên trang thanh toán thành công của VNPay.
                    </p>
                </div>
                
                <button type="submit" 
                        style="width: 100%; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; padding: 0.875rem; border-radius: 8px; font-weight: 600; font-size: 1rem; border: none; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220, 38, 38, 0.4)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.3)';">
                    <i class="fas fa-check-circle"></i> Xác nhận thanh toán
                </button>
            </form>
            
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; text-align: center;">
                <a href="<?php echo SITE_URL; ?>/user/bookings" 
                   style="color: #64748b; text-decoration: none; font-size: 0.875rem;"
                   onmouseover="this.style.color='#dc2626';">
                    <i class="fas fa-arrow-left"></i> Quay lại danh sách đặt tour
                </a>
            </div>
        </div>
        
    </div>
</section>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

