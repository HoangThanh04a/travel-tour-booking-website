<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<style>
    @media print {
        body { margin: 0; padding: 0; }
        .no-print { display: none !important; }
        .invoice-container { box-shadow: none !important; margin: 0 !important; padding: 0 !important; }
    }
</style>

<section class="section" style="padding: 40px 0; background: #f8f9fa;">
    <div class="container">
        <div class="invoice-container" style="max-width: 900px; margin: 0 auto; background: white; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); padding: 3rem;">
            
            <!-- Header -->
            <div style="text-align: center; margin-bottom: 3rem; padding-bottom: 2rem; border-bottom: 3px solid #dc2626;">
                <h1 style="color: #dc2626; font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem;">
                    <i class="fas fa-file-invoice"></i> HÓA ĐƠN ĐIỆN TỬ
                </h1>
                <p style="color: #64748b; font-size: 1rem; margin: 0;">Electronic Invoice / E-Invoice</p>
            </div>
            
            <!-- Company Info -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 3rem;">
                <div>
                    <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 1rem; font-size: 1.25rem;">Bên bán (Seller)</h3>
                    <div style="color: #64748b; line-height: 1.8;">
                        <p style="font-weight: 700; color: #1e293b; font-size: 1.1rem; margin-bottom: 0.5rem;"><?php echo APP_NAME; ?></p>
                        <p style="margin: 0.25rem 0;"><i class="fas fa-map-marker-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Việt Nam</p>
                        <p style="margin: 0.25rem 0;"><i class="fas fa-phone" style="color: #dc2626; margin-right: 0.5rem;"></i> Hotline: 1900-xxxx</p>
                        <p style="margin: 0.25rem 0;"><i class="fas fa-envelope" style="color: #dc2626; margin-right: 0.5rem;"></i> support@tripai.com</p>
                    </div>
                </div>
                
                <div>
                    <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 1rem; font-size: 1.25rem;">Bên mua (Buyer)</h3>
                    <div style="color: #64748b; line-height: 1.8;">
                        <p style="font-weight: 700; color: #1e293b; font-size: 1.1rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($booking->name ?? 'N/A'); ?></p>
                        <p style="margin: 0.25rem 0;"><i class="fas fa-envelope" style="color: #dc2626; margin-right: 0.5rem;"></i> <?php echo htmlspecialchars($booking->email ?? 'N/A'); ?></p>
                        <p style="margin: 0.25rem 0;"><i class="fas fa-phone" style="color: #dc2626; margin-right: 0.5rem;"></i> <?php echo htmlspecialchars($booking->phone ?? 'N/A'); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Invoice Info -->
            <div style="background: #f8f9fa; border-radius: 10px; padding: 1.5rem; margin-bottom: 2rem;">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                    <div>
                        <span style="color: #64748b; font-size: 0.9rem;">Số hóa đơn:</span>
                        <p style="color: #1e293b; font-weight: 700; font-size: 1.1rem; margin: 0.5rem 0 0 0;">
                            <?php 
                            if ($invoice) {
                                // Tạo invoice number từ transaction hash hoặc booking id
                                $invoiceNumber = 'INV-' . date('Ymd', strtotime($invoice->created_at)) . '-' . str_pad($booking->id, 6, '0', STR_PAD_LEFT);
                                echo $invoiceNumber;
                            } else {
                                echo 'INV-' . date('Ymd') . '-' . str_pad($booking->id, 6, '0', STR_PAD_LEFT);
                            }
                            ?>
                        </p>
                    </div>
                    <div>
                        <span style="color: #64748b; font-size: 0.9rem;">Ngày lập:</span>
                        <p style="color: #1e293b; font-weight: 700; font-size: 1.1rem; margin: 0.5rem 0 0 0;">
                            <?php echo date('d/m/Y H:i', strtotime($booking->created_at ?? 'now')); ?>
                        </p>
                    </div>
                    <?php if ($invoice && isset($invoice->transaction_hash)): ?>
                    <div style="grid-column: 1 / -1;">
                        <span style="color: #64748b; font-size: 0.9rem;">Transaction Hash (Blockchain):</span>
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin: 0.5rem 0 0 0; background: #f1f5f9; padding: 0.75rem; border-radius: 6px;">
                            <p style="color: #1e293b; font-family: monospace; font-size: 0.85rem; word-break: break-all; margin: 0; flex: 1;">
                                <?php echo htmlspecialchars($invoice->transaction_hash); ?>
                            </p>
                            <?php 
                            require_once APP_PATH . 'helpers/BlockchainInvoice.php';
                            $network = BlockchainInvoice::detectNetwork();
                            $etherscanUrl = BlockchainInvoice::getEtherscanUrl($invoice->transaction_hash, $network);
                            ?>
                            <a href="<?php echo $etherscanUrl; ?>" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               style="padding: 0.5rem 1rem; background: #3b82f6; color: white; border-radius: 6px; text-decoration: none; font-size: 0.875rem; font-weight: 600; white-space: nowrap; transition: all 0.3s;"
                               onmouseover="this.style.background='#2563eb';"
                               onmouseout="this.style.background='#3b82f6';"
                               title="Xem transaction trên Etherscan">
                                <i class="fas fa-external-link-alt"></i> Xem trên Etherscan
                            </a>
                        </div>
                        <p style="color: #64748b; font-size: 0.8rem; margin: 0.5rem 0 0 0; font-style: italic;">
                            <i class="fas fa-info-circle"></i> Transaction này đã được ghi trên blockchain và không thể thay đổi
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Booking Details -->
            <div style="margin-bottom: 2rem;">
                <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 1rem; font-size: 1.25rem;">
                    <i class="fas fa-list" style="color: #dc2626; margin-right: 0.5rem;"></i>Chi tiết đơn hàng
                </h3>
                
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e2e8f0; color: #1e293b; font-weight: 700;">Mô tả</th>
                            <th style="padding: 1rem; text-align: center; border-bottom: 2px solid #e2e8f0; color: #1e293b; font-weight: 700;">Số lượng</th>
                            <th style="padding: 1rem; text-align: right; border-bottom: 2px solid #e2e8f0; color: #1e293b; font-weight: 700;">Đơn giá</th>
                            <th style="padding: 1rem; text-align: right; border-bottom: 2px solid #e2e8f0; color: #1e293b; font-weight: 700;">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($type === 'hotel'): ?>
                        <tr>
                            <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0; color: #1e293b;">
                                <strong><?php echo htmlspecialchars($item->name ?? 'Khách sạn'); ?></strong><br>
                                <span style="color: #64748b; font-size: 0.9rem;">
                                    Check-in: <?php echo date('d/m/Y', strtotime($booking->checkin_date)); ?><br>
                                    Check-out: <?php echo date('d/m/Y', strtotime($booking->checkout_date)); ?><br>
                                    Số phòng: <?php echo $booking->rooms ?? 1; ?>, Số khách: <?php echo $booking->guests ?? 2; ?>
                                </span>
                            </td>
                            <td style="padding: 1rem; text-align: center; border-bottom: 1px solid #e2e8f0; color: #1e293b;">
                                <?php 
                                $nights = (strtotime($booking->checkout_date) - strtotime($booking->checkin_date)) / (60 * 60 * 24);
                                echo $nights > 0 ? $nights : 1;
                                ?> đêm
                            </td>
                            <td style="padding: 1rem; text-align: right; border-bottom: 1px solid #e2e8f0; color: #1e293b;">
                                <?php echo number_format($booking->total_price / (($nights > 0 ? $nights : 1) * ($booking->rooms ?? 1)), 0, '.', ','); ?> VNĐ
                            </td>
                            <td style="padding: 1rem; text-align: right; border-bottom: 1px solid #e2e8f0; color: #1e293b; font-weight: 600;">
                                <?php echo number_format($booking->total_price, 0, '.', ','); ?> VNĐ
                            </td>
                        </tr>
                        <?php else: ?>
                        <tr>
                            <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0; color: #1e293b;">
                                <strong><?php echo htmlspecialchars($item->name ?? 'Tour'); ?></strong><br>
                                <span style="color: #64748b; font-size: 0.9rem;">
                                    Ngày khởi hành: <?php echo date('d/m/Y', strtotime($booking->tour_date)); ?><br>
                                    Số người: <?php echo $booking->adults ?? 1; ?> người lớn<?php echo ($booking->children ?? 0) > 0 ? ', ' . $booking->children . ' trẻ em' : ''; ?>
                                </span>
                            </td>
                            <td style="padding: 1rem; text-align: center; border-bottom: 1px solid #e2e8f0; color: #1e293b;">
                                <?php echo ($booking->adults ?? 1) + ($booking->children ?? 0); ?> người
                            </td>
                            <td style="padding: 1rem; text-align: right; border-bottom: 1px solid #e2e8f0; color: #1e293b;">
                                <?php 
                                $pricePerPerson = $booking->total_price / (($booking->adults ?? 1) + ($booking->children ?? 0));
                                echo number_format($pricePerPerson, 0, '.', ','); 
                                ?> VNĐ
                            </td>
                            <td style="padding: 1rem; text-align: right; border-bottom: 1px solid #e2e8f0; color: #1e293b; font-weight: 600;">
                                <?php echo number_format($booking->total_price, 0, '.', ','); ?> VNĐ
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Summary -->
            <div style="background: #f8f9fa; border-radius: 10px; padding: 1.5rem; margin-bottom: 2rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                    <span style="color: #64748b; font-weight: 600;">Tạm tính:</span>
                    <span style="color: #1e293b; font-weight: 600;">
                        <?php 
                        $subtotal = $booking->total_price;
                        if (isset($booking->discount_amount) && $booking->discount_amount > 0) {
                            $subtotal = ($booking->original_price ?? $booking->total_price) + $booking->discount_amount;
                        }
                        echo number_format($subtotal, 0, '.', ','); 
                        ?> VNĐ
                    </span>
                </div>
                <?php if (isset($booking->discount_amount) && $booking->discount_amount > 0): ?>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; color: #10b981;">
                    <span style="font-weight: 600;">Giảm giá:</span>
                    <span style="font-weight: 600;">-<?php echo number_format($booking->discount_amount, 0, '.', ','); ?> VNĐ</span>
                </div>
                <?php endif; ?>
                <div style="display: flex; justify-content: space-between; padding-top: 1rem; border-top: 2px solid #dc2626; margin-top: 0.75rem;">
                    <span style="color: #1e293b; font-weight: 700; font-size: 1.25rem;">Tổng cộng:</span>
                    <span style="color: #dc2626; font-weight: 700; font-size: 1.5rem;">
                        <?php echo number_format($booking->total_price, 0, '.', ','); ?> VNĐ
                    </span>
                </div>
            </div>
            
            <!-- Payment Info -->
            <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
                <p style="color: #92400e; font-weight: 600; margin: 0; font-size: 1rem;">
                    <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
                    Trạng thái thanh toán: <strong style="color: #10b981;">Đã thanh toán</strong>
                </p>
                <p style="color: #92400e; margin: 0.5rem 0 0 0; font-size: 0.9rem;">
                    Phương thức: <?php echo isset($booking->payment_method) ? htmlspecialchars($booking->payment_method) : 'Chuyển khoản / VNPay'; ?>
                </p>
            </div>
            
            <!-- Footer -->
            <div style="text-align: center; padding-top: 2rem; border-top: 2px solid #e2e8f0; color: #64748b; font-size: 0.9rem;">
                <p style="margin: 0.5rem 0;">
                    <i class="fas fa-shield-alt" style="color: #dc2626; margin-right: 0.5rem;"></i>
                    Hóa đơn điện tử này có giá trị pháp lý và đã được lưu trữ trên Blockchain
                </p>
                <p style="margin: 0.5rem 0;">
                    Cảm ơn bạn đã sử dụng dịch vụ của <?php echo APP_NAME; ?>!
                </p>
            </div>
            
            <!-- Auto Redirect Notification -->
            <?php if (isset($_SESSION['auto_redirect']) && $_SESSION['auto_redirect']): ?>
            <div class="no-print" id="auto-redirect-notification" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; text-align: center; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
                <div style="display: flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 1rem;">
                    <i class="fas fa-check-circle" style="font-size: 2rem;"></i>
                    <h3 style="margin: 0; font-size: 1.25rem; font-weight: 700;">Thanh toán thành công!</h3>
                </div>
                <p style="margin: 0.5rem 0; font-size: 1rem; opacity: 0.95;">
                    Hóa đơn điện tử đã được gửi về email của bạn.
                </p>
                <p style="margin: 1rem 0 0 0; font-size: 0.95rem; opacity: 0.9;">
                    Tự động chuyển về trang chủ sau <strong id="countdown" style="font-size: 1.25rem; font-weight: 700;">15</strong> giây...
                </p>
                <a href="<?php echo SITE_URL; ?>" 
                   style="display: inline-block; margin-top: 1rem; padding: 0.75rem 2rem; background: white; color: #10b981; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.3s;"
                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(255,255,255,0.3)';"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <i class="fas fa-home"></i> Về trang chủ ngay
                </a>
            </div>
            <script>
                let countdown = 15;
                const countdownElement = document.getElementById('countdown');
                const notificationElement = document.getElementById('auto-redirect-notification');
                
                const timer = setInterval(function() {
                    countdown--;
                    if (countdownElement) {
                        countdownElement.textContent = countdown;
                    }
                    
                    if (countdown <= 0) {
                        clearInterval(timer);
                        window.location.href = '<?php echo SITE_URL; ?>';
                    }
                }, 1000);
                
                // Dừng auto-redirect nếu người dùng click vào nút in hoặc quay lại
                document.addEventListener('click', function(e) {
                    if (e.target.closest('button[onclick*="print"]') || e.target.closest('a[href*="bookings"]')) {
                        clearInterval(timer);
                        if (notificationElement) {
                            notificationElement.style.display = 'none';
                        }
                    }
                });
            </script>
            <?php 
                unset($_SESSION['auto_redirect']);
            endif; 
            ?>
            
            <!-- Action Buttons -->
            <div class="no-print" style="display: flex; gap: 1rem; justify-content: center; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e2e8f0;">
                <button onclick="window.print()" style="padding: 0.875rem 2rem; background: #dc2626; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem;"
                        onmouseover="this.style.background='#b91c1c';"
                        onmouseout="this.style.background='#dc2626';">
                    <i class="fas fa-print"></i> In hóa đơn
                </button>
                <a href="<?php echo SITE_URL; ?>" style="padding: 0.875rem 2rem; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem;"
                   onmouseover="this.style.background='#059669';"
                   onmouseout="this.style.background='#10b981';">
                    <i class="fas fa-home"></i> Về trang chủ
                </a>
                <a href="<?php echo SITE_URL; ?>/user/bookings" style="padding: 0.875rem 2rem; background: #64748b; color: white; border: none; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem;"
                   onmouseover="this.style.background='#475569';"
                   onmouseout="this.style.background='#64748b';">
                    <i class="fas fa-calendar-check"></i> Xem lịch đặt
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

