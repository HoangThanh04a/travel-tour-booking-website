<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<section style="padding: 4rem 0; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 80vh;">
    <div class="container" style="max-width: 600px; margin: 0 auto; padding: 0 1rem;">
        
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: #1e293b; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                <i class="fas fa-search-dollar" style="color: #dc2626; margin-right: 0.5rem;"></i>
                Kiểm tra thanh toán
            </h1>
            <p style="color: #64748b; font-size: 1rem;">Nhập Transaction ID từ VNPay để xác nhận thanh toán</p>
        </div>

        <!-- Booking Info -->
        <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 2rem;">
            <h2 style="color: #1e293b; font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #f1f5f9;">
                <i class="fas fa-receipt" style="color: #dc2626; margin-right: 0.5rem;"></i>
                Thông tin đơn hàng
            </h2>
            
            <div style="margin-bottom: 0.75rem;">
                <span style="color: #64748b; font-size: 0.875rem;">Mã đơn hàng:</span>
                <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem; margin-left: 0.5rem;">#<?php echo str_pad($booking->id, 6, '0', STR_PAD_LEFT); ?></span>
            </div>
            <div style="margin-bottom: 0.75rem;">
                <span style="color: #64748b; font-size: 0.875rem;">Khách sạn:</span>
                <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem; margin-left: 0.5rem;"><?php echo htmlspecialchars($booking->hotel_name ?? 'N/A'); ?></span>
            </div>
            <div style="margin-bottom: 0.75rem;">
                <span style="color: #64748b; font-size: 0.875rem;">Tổng tiền:</span>
                <span style="color: #dc2626; font-weight: 700; font-size: 1rem; margin-left: 0.5rem;">
                    <?php echo number_format($booking->total_price ?? 0, 0, ',', '.'); ?> đ
                </span>
            </div>
        </div>

        <!-- Form -->
        <div style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <form method="POST" action="<?php echo SITE_URL; ?>/payment/confirmHotelPayment">
                <input type="hidden" name="booking_id" value="<?php echo $booking->id; ?>">
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-hashtag" style="color: #dc2626; margin-right: 0.5rem;"></i>
                        Transaction ID <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="transaction_id" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Nhập Transaction ID từ VNPay (ví dụ: 12345678)"
                           onfocus="this.style.borderColor='#dc2626';"
                           onblur="this.style.borderColor='#e2e8f0';">
                    <small style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem; display: block;">
                        Transaction ID là mã giao dịch từ VNPay sau khi thanh toán thành công
                    </small>
                </div>

                <button type="submit" 
                        style="width: 100%; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; padding: 1rem; border-radius: 8px; font-weight: 600; font-size: 1.125rem; border: none; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220, 38, 38, 0.4)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.3)';">
                    <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
                    Xác nhận thanh toán
                </button>
            </form>
        </div>

        <!-- Info -->
        <div style="background: #fef2f2; border-left: 4px solid #dc2626; border-radius: 8px; padding: 1rem; margin-top: 2rem;">
            <div style="display: flex; align-items: start; gap: 0.75rem;">
                <i class="fas fa-info-circle" style="color: #dc2626; font-size: 1.25rem; margin-top: 0.125rem;"></i>
                <div>
                    <div style="font-weight: 600; color: #991b1b; margin-bottom: 0.25rem;">Lưu ý</div>
                    <div style="color: #7f1d1d; font-size: 0.875rem;">
                        Nếu bạn đã thanh toán thành công nhưng trang này vẫn hiển thị "Chờ thanh toán", vui lòng nhập Transaction ID từ email xác nhận của VNPay để cập nhật trạng thái.
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>


<section style="padding: 4rem 0; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 80vh;">
    <div class="container" style="max-width: 600px; margin: 0 auto; padding: 0 1rem;">
        
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: #1e293b; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                <i class="fas fa-search-dollar" style="color: #dc2626; margin-right: 0.5rem;"></i>
                Kiểm tra thanh toán
            </h1>
            <p style="color: #64748b; font-size: 1rem;">Nhập Transaction ID từ VNPay để xác nhận thanh toán</p>
        </div>

        <!-- Booking Info -->
        <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 2rem;">
            <h2 style="color: #1e293b; font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #f1f5f9;">
                <i class="fas fa-receipt" style="color: #dc2626; margin-right: 0.5rem;"></i>
                Thông tin đơn hàng
            </h2>
            
            <div style="margin-bottom: 0.75rem;">
                <span style="color: #64748b; font-size: 0.875rem;">Mã đơn hàng:</span>
                <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem; margin-left: 0.5rem;">#<?php echo str_pad($booking->id, 6, '0', STR_PAD_LEFT); ?></span>
            </div>
            <div style="margin-bottom: 0.75rem;">
                <span style="color: #64748b; font-size: 0.875rem;">Khách sạn:</span>
                <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem; margin-left: 0.5rem;"><?php echo htmlspecialchars($booking->hotel_name ?? 'N/A'); ?></span>
            </div>
            <div style="margin-bottom: 0.75rem;">
                <span style="color: #64748b; font-size: 0.875rem;">Tổng tiền:</span>
                <span style="color: #dc2626; font-weight: 700; font-size: 1rem; margin-left: 0.5rem;">
                    <?php echo number_format($booking->total_price ?? 0, 0, ',', '.'); ?> đ
                </span>
            </div>
        </div>

        <!-- Form -->
        <div style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <form method="POST" action="<?php echo SITE_URL; ?>/payment/confirmHotelPayment">
                <input type="hidden" name="booking_id" value="<?php echo $booking->id; ?>">
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-hashtag" style="color: #dc2626; margin-right: 0.5rem;"></i>
                        Transaction ID <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="transaction_id" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Nhập Transaction ID từ VNPay (ví dụ: 12345678)"
                           onfocus="this.style.borderColor='#dc2626';"
                           onblur="this.style.borderColor='#e2e8f0';">
                    <small style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem; display: block;">
                        Transaction ID là mã giao dịch từ VNPay sau khi thanh toán thành công
                    </small>
                </div>

                <button type="submit" 
                        style="width: 100%; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; padding: 1rem; border-radius: 8px; font-weight: 600; font-size: 1.125rem; border: none; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220, 38, 38, 0.4)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.3)';">
                    <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
                    Xác nhận thanh toán
                </button>
            </form>
        </div>

        <!-- Info -->
        <div style="background: #fef2f2; border-left: 4px solid #dc2626; border-radius: 8px; padding: 1rem; margin-top: 2rem;">
            <div style="display: flex; align-items: start; gap: 0.75rem;">
                <i class="fas fa-info-circle" style="color: #dc2626; font-size: 1.25rem; margin-top: 0.125rem;"></i>
                <div>
                    <div style="font-weight: 600; color: #991b1b; margin-bottom: 0.25rem;">Lưu ý</div>
                    <div style="color: #7f1d1d; font-size: 0.875rem;">
                        Nếu bạn đã thanh toán thành công nhưng trang này vẫn hiển thị "Chờ thanh toán", vui lòng nhập Transaction ID từ email xác nhận của VNPay để cập nhật trạng thái.
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

