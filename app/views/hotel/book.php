<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Hotel Booking Page -->
<section class="booking-section" style="padding: 50px 0; background: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="booking-form-card" style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <h2 class="mb-4">Đặt phòng: <?php echo isset($hotel) && $hotel ? htmlspecialchars($hotel->name ?? 'Khách sạn') : 'Khách sạn'; ?></h2>
                    
                    <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        ✗ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo SITE_URL; ?>/hotel/book/<?php echo $hotel->id; ?>">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Họ và tên *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Số điện thoại *</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Số phòng *</label>
                                <select name="rooms" class="form-control" required>
                                    <option value="1" selected>1 phòng</option>
                                    <option value="2">2 phòng</option>
                                    <option value="3">3 phòng</option>
                                    <option value="4">4 phòng</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ngày nhận phòng *</label>
                                <input type="date" name="check_in" id="check_in_book" class="form-control" required min="<?php echo date('Y-m-d'); ?>"
                                       style="border: 2px solid #dc2626; font-weight: 600; color: #1e293b;"
                                       onchange="validateHotelDates()">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ngày trả phòng *</label>
                                <input type="date" name="check_out" id="check_out_book" class="form-control" required
                                       style="border: 2px solid #dc2626; font-weight: 600; color: #1e293b;"
                                       onchange="validateHotelDates()">
                                <div id="date-error-book" style="color: #dc2626; font-size: 0.875rem; margin-top: 0.25rem; display: none;">
                                    <i class="fas fa-exclamation-circle"></i> Ngày trả phòng phải sau ngày nhận phòng
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Số người lớn *</label>
                                <select name="adults" class="form-control" required>
                                    <option value="1">1 người</option>
                                    <option value="2" selected>2 người</option>
                                    <option value="3">3 người</option>
                                    <option value="4">4 người</option>
                                    <option value="5">5 người</option>
                                    <option value="6">6 người</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Số trẻ em</label>
                                <select name="children" class="form-control">
                                    <option value="0" selected>0 trẻ em</option>
                                    <option value="1">1 trẻ em</option>
                                    <option value="2">2 trẻ em</option>
                                    <option value="3">3 trẻ em</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ghi chú thêm</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="Yêu cầu đặc biệt, phòng tầng cao, v.v..."></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?php echo SITE_URL; ?>/hotel/detail/<?php echo $hotel->id; ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Quay lại
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-bed"></i> Xác nhận đặt phòng
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="booking-summary" style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <h4 class="mb-4">Tóm tắt đặt phòng</h4>
                    
                    <div class="hotel-info mb-4">
                        <?php if (isset($hotel) && $hotel): ?>
                        <img src="<?php echo SITE_URL; ?>/public/assets/images/hotels/<?php echo $hotel->image ?? 'hotel1.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($hotel->name ?? 'Khách sạn'); ?>" 
                             style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
                        <h5 class="mt-3"><?php echo htmlspecialchars($hotel->name ?? 'Khách sạn'); ?></h5>
                        <p class="text-muted"><?php echo $hotel->stars ?? 4; ?> sao</p>
                        <?php else: ?>
                        <div style="text-align: center; padding: 2rem;">
                            <p>Không tìm thấy thông tin khách sạn</p>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="price-breakdown">
                        <div class="price-item d-flex justify-content-between mb-2">
                            <span>Giá phòng:</span>
                            <span><?php echo isset($hotel) && $hotel ? number_format($hotel->price ?? 0) : '0'; ?>đ</span>
                        </div>
                        <div class="price-item d-flex justify-content-between mb-2">
                            <span>Số đêm:</span>
                            <span id="nights">1 đêm</span>
                        </div>
                        <div class="price-item d-flex justify-content-between mb-2">
                            <span>Số phòng:</span>
                            <span id="rooms">1 phòng</span>
                        </div>
                        <hr>
                        <div class="price-total d-flex justify-content-between">
                            <strong>Tổng cộng:</strong>
                            <strong class="text-primary" id="total"><?php echo number_format($hotel->price ?? 0); ?>đ</strong>
                        </div>
                    </div>

                    <div class="booking-note mt-4">
                        <h6>Lưu ý:</h6>
                        <ul class="small text-muted">
                            <li>Thanh toán 30% để giữ phòng</li>
                            <li>Thanh toán đủ trước ngày nhận phòng</li>
                            <li>Có thể hủy miễn phí trước 24h</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Tính toán giá tự động
document.addEventListener('DOMContentLoaded', function() {
    const checkInInput = document.getElementById('check_in_book');
    const checkOutInput = document.getElementById('check_out_book');
    const dateError = document.getElementById('date-error-book');
    const roomsSelect = document.querySelector('select[name="rooms"]');
    const pricePerNight = <?php echo isset($hotel) && $hotel ? ($hotel->price ?? 0) : 0; ?>;
    
    // Validation ngày check-in và check-out
    function validateDates() {
        if (!checkInInput || !checkOutInput) return false;
        
        const checkIn = checkInInput.value;
        const checkOut = checkOutInput.value;
        
        if (!checkIn || !checkOut) {
            if (dateError) dateError.style.display = 'none';
            // Reset styles
            if (checkInInput) {
                checkInInput.style.borderColor = '#dc2626';
                checkInInput.style.boxShadow = 'none';
            }
            if (checkOutInput) {
                checkOutInput.style.borderColor = '#dc2626';
                checkOutInput.style.boxShadow = 'none';
            }
            return false;
        }
        
        const checkInDate = new Date(checkIn);
        const checkOutDate = new Date(checkOut);
        
        // Check-out phải sau check-in ít nhất 1 ngày
        if (checkOutDate <= checkInDate) {
            if (dateError) {
                dateError.style.display = 'block';
            }
            if (checkOutInput) {
                checkOutInput.style.borderColor = '#dc2626';
                checkOutInput.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.1)';
            }
            if (checkInInput) {
                checkInInput.style.borderColor = '#dc2626';
                checkInInput.style.boxShadow = 'none';
            }
            return false;
        } else {
            if (dateError) {
                dateError.style.display = 'none';
            }
            // Valid range - highlight with green
            if (checkInInput) {
                checkInInput.style.borderColor = '#10b981';
                checkInInput.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
            }
            if (checkOutInput) {
                checkOutInput.style.borderColor = '#10b981';
                checkOutInput.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
            }
            return true;
        }
    }
    
    // Global function for onchange
    window.validateHotelDates = validateDates;
    
    // Cập nhật min date cho check-out khi check-in thay đổi
    if (checkInInput && checkOutInput) {
        checkInInput.addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            if (checkInDate) {
                // Set min date cho check-out = check-in + 1 ngày
                const minCheckOut = new Date(checkInDate);
                minCheckOut.setDate(minCheckOut.getDate() + 1);
                checkOutInput.min = minCheckOut.toISOString().split('T')[0];
                
                // Nếu check-out hiện tại <= check-in, reset check-out
                if (checkOutInput.value && new Date(checkOutInput.value) <= checkInDate) {
                    checkOutInput.value = minCheckOut.toISOString().split('T')[0];
                }
            }
            validateDates();
            calculateTotal();
        });
        
        checkOutInput.addEventListener('change', function() {
            validateDates();
            calculateTotal();
        });
    }
    
    function calculateTotal() {
        if (checkInInput && checkInInput.value && checkOutInput && checkOutInput.value) {
            const checkIn = new Date(checkInInput.value);
            const checkOut = new Date(checkOutInput.value);
            
            // Chỉ tính nếu check-out > check-in
            if (checkOut > checkIn) {
                const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
                const rooms = parseInt(roomsSelect.value) || 1;
                
                if (nights > 0) {
                    const nightsEl = document.getElementById('nights');
                    const roomsEl = document.getElementById('rooms');
                    const totalEl = document.getElementById('total');
                    
                    if (nightsEl) nightsEl.textContent = nights + ' đêm';
                    if (roomsEl) roomsEl.textContent = rooms + ' phòng';
                    
                    const total = nights * rooms * pricePerNight;
                    if (totalEl) totalEl.textContent = total.toLocaleString('vi-VN') + 'đ';
                }
            }
        }
    }
    
    // Validate form trước khi submit
    const bookingForm = document.querySelector('form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            if (!validateDates()) {
                e.preventDefault();
                alert('Vui lòng chọn ngày trả phòng sau ngày nhận phòng!');
                return false;
            }
        });
    }
    
    if (roomsSelect) {
        roomsSelect.addEventListener('change', calculateTotal);
    }
});
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>


});
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

