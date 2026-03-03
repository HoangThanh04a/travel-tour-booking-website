<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<section style="padding: 8rem 0 4rem 0; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 80vh;">
    <div class="container" style="max-width: 900px; margin: 0 auto; padding: 0 1rem;">
        
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: #1e293b; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                <i class="fas fa-credit-card" style="color: #dc2626; margin-right: 0.5rem;"></i>
                Thanh toán đơn hàng
            </h1>
            <p style="color: #64748b; font-size: 1rem;">Vui lòng chọn phương thức thanh toán để hoàn tất đơn hàng</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            
            <!-- Thông tin đơn hàng -->
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <h2 style="color: #1e293b; font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #f1f5f9;">
                    <i class="fas fa-receipt" style="color: #dc2626; margin-right: 0.5rem;"></i>
                    Thông tin đơn hàng
                </h2>
                
                <div style="margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="color: #64748b; font-size: 0.875rem;">Mã đơn hàng:</span>
                        <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem;">#<?php echo str_pad($booking->id, 6, '0', STR_PAD_LEFT); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="color: #64748b; font-size: 0.875rem;">Khách sạn:</span>
                        <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem; text-align: right; max-width: 60%;"><?php echo htmlspecialchars($hotel->name ?? 'N/A'); ?></span>
                    </div>
                    <?php if (!empty($booking->room_name)): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="color: #64748b; font-size: 0.875rem;">Loại phòng:</span>
                        <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem; text-align: right; max-width: 60%;"><?php echo htmlspecialchars($booking->room_name); ?></span>
                    </div>
                    <?php endif; ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="color: #64748b; font-size: 0.875rem;">Check-in:</span>
                        <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem;"><?php echo date('d/m/Y', strtotime($booking->checkin_date)); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="color: #64748b; font-size: 0.875rem;">Check-out:</span>
                        <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem;"><?php echo date('d/m/Y', strtotime($booking->checkout_date)); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="color: #64748b; font-size: 0.875rem;">Số phòng:</span>
                        <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem;"><?php echo $booking->rooms; ?> phòng</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="color: #64748b; font-size: 0.875rem;">Số khách:</span>
                        <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem;"><?php echo $booking->guests; ?> người</span>
                    </div>
                    <?php 
                    // Tính số đêm
                    $checkInDate = new DateTime($booking->checkin_date);
                    $checkOutDate = new DateTime($booking->checkout_date);
                    $nights = $checkInDate->diff($checkOutDate)->days;
                    if ($nights > 0):
                    ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="color: #64748b; font-size: 0.875rem;">Số đêm:</span>
                        <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem;"><?php echo $nights; ?> đêm</span>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Mã giảm giá -->
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 2px solid #f1f5f9;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b; font-size: 0.875rem;">
                            <i class="fas fa-ticket-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Mã giảm giá
                        </label>
                        <select id="promo_code" 
                                style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; background: white; cursor: pointer; margin-bottom: 0.5rem;"
                                onchange="applyPromoCode()">
                            <option value="">-- Chọn mã giảm giá --</option>
                            <?php if (!empty($availablePromoCodes)): ?>
                                <?php foreach ($availablePromoCodes as $promo): 
                                    $discountText = '';
                                    if ($promo->discount_type === 'percentage') {
                                        $discountText = $promo->discount_value . '%';
                                        if ($promo->max_discount_amount) {
                                            $discountText .= ' (tối đa ' . number_format($promo->max_discount_amount) . 'đ)';
                                        }
                                    } else {
                                        $discountText = number_format($promo->discount_value) . 'đ';
                                    }
                                    $selected = (isset($booking->promo_code_id) && $booking->promo_code_id == $promo->id) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo $promo->id; ?>" data-code="<?php echo htmlspecialchars($promo->code); ?>" <?php echo $selected; ?>>
                                        <?php echo htmlspecialchars($promo->code); ?> - <?php echo htmlspecialchars($promo->name); ?> (Giảm <?php echo $discountText; ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                            <input type="text" id="promo_code_input" placeholder="Hoặc nhập mã giảm giá" 
                                   style="flex: 1; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; text-transform: uppercase;"
                                   value="<?php echo htmlspecialchars($booking->promo_code ?? ''); ?>">
                            <button type="button" id="apply_promo" 
                                    style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; white-space: nowrap;">
                                Áp dụng
                            </button>
                        </div>
                        <div id="promo_message" style="margin-top: 0.5rem; font-size: 0.875rem;"></div>
                        <input type="hidden" id="promo_code_id" name="promo_code_id" value="<?php echo $booking->promo_code_id ?? ''; ?>">
                    </div>
                    
                    <!-- Giá trước và sau giảm -->
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 2px solid #f1f5f9;">
                        <div id="price_breakdown">
                            <?php 
                            $originalPrice = $booking->original_price ?? $booking->total_price;
                            $discountAmount = $booking->discount_amount ?? 0;
                            $finalPrice = $booking->total_price;
                            ?>
                            <?php if ($discountAmount > 0): ?>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <span style="color: #64748b; font-size: 0.9375rem;">Tổng tiền gốc:</span>
                                    <span style="color: #64748b; font-size: 0.9375rem; text-decoration: line-through;">
                                        <?php echo number_format($originalPrice, 0, ',', '.'); ?> đ
                                    </span>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; color: #059669;">
                                    <span style="font-size: 0.9375rem;">Giảm giá:</span>
                                    <span style="font-weight: 600; font-size: 0.9375rem;">
                                        -<?php echo number_format($discountAmount, 0, ',', '.'); ?> đ
                                    </span>
                                </div>
                            <?php endif; ?>
                            <div style="display: flex; justify-content: space-between; margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px solid #e2e8f0;">
                                <span style="color: #1e293b; font-weight: 700; font-size: 1.125rem;">Tổng tiền:</span>
                                <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;" id="final_price">
                                    <?php echo number_format($finalPrice, 0, ',', '.'); ?> đ
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thông tin khách hàng -->
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <h2 style="color: #1e293b; font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #f1f5f9;">
                    <i class="fas fa-user" style="color: #dc2626; margin-right: 0.5rem;"></i>
                    Thông tin khách hàng
                </h2>
                
                <div style="margin-bottom: 0.75rem;">
                    <span style="color: #64748b; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">Họ tên:</span>
                    <span style="color: #1e293b; font-weight: 600; font-size: 0.9375rem;"><?php echo htmlspecialchars($booking->name); ?></span>
                </div>
                <div style="margin-bottom: 0.75rem;">
                    <span style="color: #64748b; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">Email:</span>
                    <span style="color: #1e293b; font-weight: 600; font-size: 0.9375rem;"><?php echo htmlspecialchars($booking->email); ?></span>
                </div>
                <div style="margin-bottom: 0.75rem;">
                    <span style="color: #64748b; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">Số điện thoại:</span>
                    <span style="color: #1e293b; font-weight: 600; font-size: 0.9375rem;"><?php echo htmlspecialchars($booking->phone); ?></span>
                </div>
            </div>
        </div>

        <!-- Phương thức thanh toán -->
        <div style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 2rem;">
            <h2 style="color: #1e293b; font-size: 1.5rem; font-weight: 600; margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 2px solid #f1f5f9;">
                <i class="fas fa-wallet" style="color: #dc2626; margin-right: 0.5rem;"></i>
                Chọn phương thức thanh toán
            </h2>

            <form id="payment-form" method="POST" action="<?php echo SITE_URL; ?>/payment/processHotel">
                <input type="hidden" name="booking_id" value="<?php echo $booking->id; ?>">
                <input type="hidden" name="promo_code_id" id="form_promo_code_id" value="<?php echo $booking->promo_code_id ?? ''; ?>">
                
                <!-- VNPay -->
                <div style="margin-bottom: 1rem;">
                    <label style="display: flex; align-items: center; padding: 1.25rem; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.3s; background: white;"
                           onmouseover="this.style.borderColor='#dc2626'; this.style.background='#fef2f2';"
                           onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='white';">
                        <input type="radio" name="payment_method" value="vnpay" checked required 
                               style="margin-right: 1rem; width: 20px; height: 20px; cursor: pointer; accent-color: #dc2626;">
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div>
                                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.25rem;">
                                        <i class="fas fa-credit-card" style="color: #dc2626; margin-right: 0.5rem;"></i>
                                        VNPay
                                    </div>
                                    <div style="font-size: 0.875rem; color: #64748b;">
                                        Thanh toán qua cổng VNPay (Thẻ tín dụng, ATM, Ví điện tử)
                                    </div>
                                </div>
                                <img src="https://vnpay.vn/wp-content/uploads/2020/07/logo-vnpay.png" 
                                     alt="VNPay" 
                                     style="height: 40px; object-fit: contain;">
                            </div>
                        </div>
                    </label>
                </div>

                <!-- MetaMask -->
                <div style="margin-bottom: 1rem;">
                    <label style="display: flex; align-items: center; padding: 1.25rem; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.3s; background: white;"
                           onmouseover="this.style.borderColor='#f6851b'; this.style.background='#fff8f0';"
                           onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='white';">
                        <input type="radio" name="payment_method" value="metamask" required 
                               style="margin-right: 1rem; width: 20px; height: 20px; cursor: pointer; accent-color: #f6851b;">
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div>
                                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.25rem;">
                                        <i class="fab fa-ethereum" style="color: #f6851b; margin-right: 0.5rem;"></i>
                                        MetaMask (ETH)
                                    </div>
                                    <div style="font-size: 0.875rem; color: #64748b;">
                                        Thanh toán bằng Ethereum qua MetaMask wallet
                                    </div>
                                </div>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/3/36/MetaMask_Fox.svg" 
                                     alt="MetaMask" 
                                     style="height: 40px; width: 40px; object-fit: contain;">
                            </div>
                        </div>
                    </label>
                </div>

                <!-- Blockchain Badge -->
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; padding: 1rem; margin-top: 1rem; display: flex; align-items: center; gap: 1rem;">
                    <div style="background: white; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-link" style="font-size: 1.5rem; color: #667eea;"></i>
                    </div>
                    <div style="flex: 1;">
                        <div style="color: white; font-weight: 600; margin-bottom: 0.25rem;">
                            <i class="fas fa-shield-alt" style="margin-right: 0.5rem;"></i>
                            Hóa đơn điện tử Blockchain
                        </div>
                        <div style="color: rgba(255,255,255,0.9); font-size: 0.875rem;">
                            Sau khi thanh toán thành công, hóa đơn điện tử sẽ được tạo và lưu trữ trên Blockchain để đảm bảo tính minh bạch và bảo mật.
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        style="width: 100%; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; padding: 1rem; border-radius: 8px; font-weight: 600; font-size: 1.125rem; border: none; cursor: pointer; transition: all 0.3s; margin-top: 2rem; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220, 38, 38, 0.4)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.3)';">
                    <i class="fas fa-lock" style="margin-right: 0.5rem;"></i>
                    Thanh toán ngay
                </button>
            </form>
        </div>

        <!-- Security Notice -->
        <div style="background: #fef2f2; border-left: 4px solid #dc2626; border-radius: 8px; padding: 1rem; margin-bottom: 2rem;">
            <div style="display: flex; align-items: start; gap: 0.75rem;">
                <i class="fas fa-info-circle" style="color: #dc2626; font-size: 1.25rem; margin-top: 0.125rem;"></i>
                <div>
                    <div style="font-weight: 600; color: #991b1b; margin-bottom: 0.25rem;">Thông tin bảo mật</div>
                    <div style="color: #7f1d1d; font-size: 0.875rem;">
                        Thông tin thanh toán của bạn được bảo mật bằng mã hóa SSL. Chúng tôi không lưu trữ thông tin thẻ tín dụng của bạn.
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
const originalPrice = <?php echo $booking->original_price ?? $booking->total_price; ?>;
const bookingId = <?php echo $booking->id; ?>;

// Hàm áp dụng mã giảm giá từ dropdown
async function applyPromoCode() {
    const select = document.getElementById('promo_code');
    const selectedOption = select.options[select.selectedIndex];
    const promoCodeId = select.value;
    const messageDiv = document.getElementById('promo_message');
    
    // Nếu không chọn mã nào, reset về giá gốc
    if (!promoCodeId) {
        messageDiv.innerHTML = '';
        document.getElementById('promo_code_id').value = '';
        document.getElementById('form_promo_code_id').value = '';
        updatePriceDisplay(originalPrice, 0, originalPrice);
        return;
    }
    
    const code = selectedOption.getAttribute('data-code');
    messageDiv.innerHTML = '<span style="color: #64748b;"><i class="fas fa-spinner fa-spin"></i> Đang kiểm tra...</span>';
    
    try {
        const response = await fetch('<?php echo SITE_URL; ?>/payment/validatePromoCode', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                code: code,
                booking_type: 'hotel',
                order_amount: originalPrice
            })
        });
        
        if (!response.ok) {
            throw new Error('HTTP error! status: ' + response.status);
        }
        
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            const text = await response.text();
            console.error('Non-JSON response:', text);
            throw new Error('Server trả về dữ liệu không hợp lệ');
        }
        
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('promo_code_id').value = data.promo_code.id;
            document.getElementById('form_promo_code_id').value = data.promo_code.id;
            updatePriceDisplay(data.original_amount, data.discount_amount, data.final_amount);
            messageDiv.innerHTML = '<span style="color: #10b981;"><i class="fas fa-check-circle"></i> ' + data.message + '</span>';
        } else {
            messageDiv.innerHTML = '<span style="color: #dc2626;"><i class="fas fa-exclamation-circle"></i> ' + (data.message || 'Mã giảm giá không hợp lệ') + '</span>';
            document.getElementById('promo_code_id').value = '';
            document.getElementById('form_promo_code_id').value = '';
            select.value = '';
            updatePriceDisplay(originalPrice, 0, originalPrice);
        }
    } catch (error) {
        console.error('Promo code validation error:', error);
        messageDiv.innerHTML = '<span style="color: #dc2626;"><i class="fas fa-exclamation-circle"></i> Có lỗi xảy ra, vui lòng thử lại</span>';
        document.getElementById('promo_code_id').value = '';
        document.getElementById('form_promo_code_id').value = '';
        select.value = '';
        updatePriceDisplay(originalPrice, 0, originalPrice);
    }
}

// Hàm áp dụng mã giảm giá từ input text
document.getElementById('apply_promo').addEventListener('click', async function() {
    const code = document.getElementById('promo_code_input').value.trim().toUpperCase();
    const messageDiv = document.getElementById('promo_message');
    const applyBtn = this;
    
    if (!code) {
        messageDiv.innerHTML = '<span style="color: #dc2626;"><i class="fas fa-exclamation-circle"></i> Vui lòng nhập mã giảm giá</span>';
        return;
    }
    
    applyBtn.disabled = true;
    applyBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang kiểm tra...';
    messageDiv.innerHTML = '';
    
    try {
        const response = await fetch('<?php echo SITE_URL; ?>/payment/validatePromoCode', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                code: code,
                booking_type: 'hotel',
                order_amount: originalPrice
            })
        });
        
        // Kiểm tra response status
        if (!response.ok) {
            throw new Error('HTTP error! status: ' + response.status);
        }
        
        // Kiểm tra content type
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            const text = await response.text();
            console.error('Non-JSON response:', text);
            throw new Error('Server trả về dữ liệu không hợp lệ');
        }
        
        const data = await response.json();
        
        if (data.success) {
            messageDiv.innerHTML = '<span style="color: #10b981;"><i class="fas fa-check-circle"></i> ' + data.message + '</span>';
            document.getElementById('promo_code_id').value = data.promo_code.id;
            document.getElementById('form_promo_code_id').value = data.promo_code.id;
            
            // Cập nhật dropdown nếu mã có trong danh sách
            const select = document.getElementById('promo_code');
            select.value = data.promo_code.id;
            
            // Cập nhật giá
            updatePriceDisplay(data.original_amount, data.discount_amount, data.final_amount);
        } else {
            messageDiv.innerHTML = '<span style="color: #dc2626;"><i class="fas fa-times-circle"></i> ' + (data.message || 'Mã giảm giá không hợp lệ') + '</span>';
            document.getElementById('promo_code_id').value = '';
            document.getElementById('form_promo_code_id').value = '';
            const select = document.getElementById('promo_code');
            select.value = '';
            updatePriceDisplay(originalPrice, 0, originalPrice);
        }
    } catch (error) {
        console.error('Promo code validation error:', error);
        messageDiv.innerHTML = '<span style="color: #dc2626;"><i class="fas fa-exclamation-circle"></i> ' + (error.message || 'Có lỗi xảy ra, vui lòng thử lại') + '</span>';
        document.getElementById('promo_code_id').value = '';
        document.getElementById('form_promo_code_id').value = '';
        const select = document.getElementById('promo_code');
        select.value = '';
        updatePriceDisplay(originalPrice, 0, originalPrice);
    } finally {
        applyBtn.disabled = false;
        applyBtn.innerHTML = 'Áp dụng';
    }
});

function updatePriceDisplay(original, discount, final) {
    const breakdown = document.getElementById('price_breakdown');
    let html = '';
    
    if (discount > 0) {
        html += '<div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">';
        html += '<span style="color: #64748b; font-size: 0.9375rem;">Tổng tiền gốc:</span>';
        html += '<span style="color: #64748b; font-size: 0.9375rem; text-decoration: line-through;">' + formatNumber(original) + ' đ</span>';
        html += '</div>';
        html += '<div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; color: #059669;">';
        html += '<span style="font-size: 0.9375rem;">Giảm giá:</span>';
        html += '<span style="font-weight: 600; font-size: 0.9375rem;">-' + formatNumber(discount) + ' đ</span>';
        html += '</div>';
    }
    
    html += '<div style="display: flex; justify-content: space-between; margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px solid #e2e8f0;">';
    html += '<span style="color: #1e293b; font-weight: 700; font-size: 1.125rem;">Tổng tiền:</span>';
    html += '<span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">' + formatNumber(final) + ' đ</span>';
    html += '</div>';
    
    breakdown.innerHTML = html;
}

function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

document.getElementById('payment-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    if (paymentMethod === 'metamask') {
        // Thanh toán bằng MetaMask
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang kết nối MetaMask...';
        
        try {
            const bookingId = <?php echo $booking->id; ?>;
            const amount = <?php echo $booking->total_price; ?>;
            
            // Kiểm tra function đã được load chưa
            const payFunc = window.payWithMetaMask || payWithMetaMask;
            
            if (typeof payFunc === 'function') {
                await payFunc(bookingId, amount, 'hotel');
            } else {
                // Nếu chưa load, đợi script load xong
                console.log('Waiting for MetaMask script to load...');
                let retries = 0;
                const checkFunction = setInterval(async function() {
                    retries++;
                    const checkFunc = window.payWithMetaMask || payWithMetaMask;
                    if (typeof checkFunc === 'function') {
                        clearInterval(checkFunction);
                        console.log('MetaMask script loaded, calling payment function...');
                        try {
                            await checkFunc(bookingId, amount, 'hotel');
                        } catch (error) {
                            console.error('Payment error:', error);
                            alert('Lỗi: ' + error.message);
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalText;
                        }
                    } else if (retries > 50) {
                        clearInterval(checkFunction);
                        alert('MetaMask script chưa được load. Vui lòng:\n1. Refresh trang (Ctrl+F5)\n2. Kiểm tra Console (F12) để xem lỗi');
                        console.error('payWithMetaMask function not found after 5 seconds');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    }
                }, 100);
            }
        } catch (error) {
            console.error('Payment error:', error);
            alert('Lỗi: ' + error.message);
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } else {
        // Thanh toán bằng VNPay (form submit bình thường)
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
        this.submit();
    }
});
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
