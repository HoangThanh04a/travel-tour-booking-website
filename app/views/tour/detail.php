<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><?php echo htmlspecialchars($tour->name); ?></h1>
        <p>Khám phá trải nghiệm du lịch tuyệt vời cùng TripAI</p>
    </div>
</section>

<!-- Tour Detail -->
<section class="detail-section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <!-- Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success" style="background: #d1fae5; color: #065f46; padding: 1rem 1.5rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #10b981; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <i class="fas fa-check-circle" style="font-size: 1.25rem;"></i>
                <div style="flex: 1;">
                    <strong>Thành công!</strong><br>
                    <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error" style="background: #fee2e2; color: #991b1b; padding: 1rem 1.5rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <i class="fas fa-exclamation-circle" style="font-size: 1.25rem;"></i>
                <div style="flex: 1;">
                    <strong>Lỗi!</strong><br>
                    <span><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></span>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Tour Images -->
                <div class="detail-images mb-4" style="border-radius: 15px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                    <div class="main-image" style="height: 500px; overflow: hidden; position: relative;">
                        <?php
                        // Xử lý đường dẫn ảnh chính
                        $mainImageUrl = '';
                        if (!empty($tour->image)) {
                            if (strpos($tour->image, 'http') === 0) {
                                $mainImageUrl = $tour->image;
                            } elseif (strpos($tour->image, 'public/') === 0) {
                                $mainImageUrl = SITE_URL . '/' . $tour->image;
                            } elseif (strpos($tour->image, 'images/') === 0) {
                                $mainImageUrl = SITE_URL . '/public/' . $tour->image;
                            } else {
                                $mainImageUrl = SITE_URL . '/public/images/tours/' . $tour->image;
                            }
                        } else {
                            $mainImageUrl = SITE_URL . '/public/assets/images/destinations/visiting-place1.jpg';
                        }
                        ?>
                        <img src="<?php echo htmlspecialchars($mainImageUrl); ?>" 
                             alt="<?php echo htmlspecialchars($tour->name); ?>" 
                             style="width: 100%; height: 100%; object-fit: cover;"
                             onerror="this.src='<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place1.jpg';">
                        <?php if ($tour->featured ?? false): ?>
                            <div style="position: absolute; top: 20px; left: 20px; background: rgba(220, 38, 38, 0.95); color: white; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                                <i class="fas fa-star"></i> Nổi bật
                            </div>
                        <?php endif; ?>
                        <div style="position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 25px; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                            <i class="fas fa-star" style="color: #fbbf24;"></i> 
                            <span><?php echo number_format($tour->rating ?? 5, 1); ?></span>
                        </div>
                    </div>
                    <?php 
                    // Parse gallery nếu chưa được parse (fallback)
                    if (empty($gallery) && !empty($tour->gallery)) {
                        $gallery = json_decode($tour->gallery, true);
                        if (!is_array($gallery)) {
                            $gallery = [];
                        }
                    }
                    // Lọc bỏ các giá trị rỗng
                    if (!empty($gallery)) {
                        $gallery = array_filter($gallery);
                    }
                    if (!empty($gallery) && count($gallery) > 0): 
                        $totalGalleryImages = count($gallery);
                        $displayImages = array_slice($gallery, 0, 4);
                    ?>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; padding: 0.5rem; background: #f8f9fa;">
                        <?php foreach ($displayImages as $index => $img): 
                            // Xử lý đường dẫn ảnh gallery
                            $galleryImageUrl = '';
                            if (!empty($img) && trim($img) !== '') {
                                $img = trim($img);
                                if (strpos($img, 'http') === 0) {
                                    $galleryImageUrl = $img;
                                } elseif (strpos($img, 'public/') === 0) {
                                    $galleryImageUrl = SITE_URL . '/' . $img;
                                } elseif (strpos($img, 'images/') === 0) {
                                    $galleryImageUrl = SITE_URL . '/public/' . $img;
                                } else {
                                    $galleryImageUrl = SITE_URL . '/public/images/tours/' . $img;
                                }
                            }
                            if (!empty($galleryImageUrl)):
                        ?>
                            <div style="height: 100px; overflow: hidden; border-radius: 8px; cursor: pointer; transition: transform 0.3s; border: 2px solid transparent; position: relative;" 
                                 onmouseover="this.style.transform='scale(1.05)'; this.style.borderColor='#dc2626';" 
                                 onmouseout="this.style.transform='scale(1)'; this.style.borderColor='transparent';"
                                 onclick="document.querySelector('.main-image img').src='<?php echo htmlspecialchars($galleryImageUrl); ?>';">
                                <img src="<?php echo htmlspecialchars($galleryImageUrl); ?>" 
                                     alt="Gallery" 
                                     style="width: 100%; height: 100%; object-fit: cover;"
                                     onerror="this.parentElement.style.display='none';">
                                <?php if ($index === 3 && $totalGalleryImages > 4): ?>
                                    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.25rem; cursor: pointer;"
                                         onclick="event.stopPropagation(); openTourGalleryModal();">
                                        +<?php echo $totalGalleryImages - 4; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; endforeach; ?>
                        <?php if ($totalGalleryImages > 4): ?>
                            <div style="height: 100px; border-radius: 8px; cursor: pointer; background: #dc2626; color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.875rem; transition: background 0.3s;"
                                 onmouseover="this.style.background='#b91c1c';"
                                 onmouseout="this.style.background='#dc2626';"
                                 onclick="openTourGalleryModal();">
                                <i class="fas fa-images" style="margin-right: 0.5rem;"></i>
                                Xem tất cả (<?php echo $totalGalleryImages; ?>)
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Tour Info -->
                <div class="detail-info mb-4" style="background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="detail-meta mb-3" style="display: flex; flex-wrap: wrap; gap: 1rem;">
                        <span style="background: #fee2e2; color: #dc2626; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-calendar-alt"></i> <?php echo $tour->duration ?? '3 ngày 2 đêm'; ?>
                        </span>
                        <span style="background: #dbeafe; color: #1e40af; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($destination->location ?? 'Việt Nam'); ?>
                        </span>
                        <span style="background: #fef3c7; color: #92400e; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-users"></i> Tối đa <?php echo $tour->max_people ?? 20; ?> người
                        </span>
                        <?php if (!empty($tour->guide_name)): ?>
                        <span style="background: #e0e7ff; color: #4338ca; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-user-tie"></i> Hướng dẫn viên: <?php echo htmlspecialchars($tour->guide_name); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($tour->description)): ?>
                        <div style="color: #64748b; font-size: 1.1rem; line-height: 1.8; margin-bottom: 0;">
                            <?php echo $tour->description; ?>
                        </div>
                    <?php else: ?>
                        <p style="color: #64748b; font-size: 1.1rem; line-height: 1.8; margin-bottom: 0;">Tour du lịch chất lượng cao với nhiều trải nghiệm tuyệt vời.</p>
                    <?php endif; ?>
                </div>

                <!-- Tour Details Tabs -->
                <div class="detail-tabs" id="tour-details-section" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <ul class="nav nav-tabs" id="tourTabs" role="tablist" style="border-bottom: 2px solid #e2e8f0; padding: 0 1.5rem; margin: 0;">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="overview-tab" data-target="overview" type="button" style="border: none; border-bottom: 3px solid transparent; padding: 1rem 1.5rem; font-weight: 600; color: #64748b; background: transparent; cursor: pointer;">
                                <i class="fas fa-info-circle me-2"></i> Tổng quan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="itinerary-tab" data-target="itinerary" type="button" style="border: none; border-bottom: 3px solid transparent; padding: 1rem 1.5rem; font-weight: 600; color: #64748b; background: transparent; cursor: pointer;">
                                <i class="fas fa-route me-2"></i> Lịch trình
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="includes-tab" data-target="includes" type="button" style="border: none; border-bottom: 3px solid transparent; padding: 1rem 1.5rem; font-weight: 600; color: #64748b; background: transparent; cursor: pointer;">
                                <i class="fas fa-check-circle me-2"></i> Bao gồm
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="reviews-tab" data-target="reviews" type="button" style="border: none; border-bottom: 3px solid transparent; padding: 1rem 1.5rem; font-weight: 600; color: #64748b; background: transparent; cursor: pointer;">
                                <i class="fas fa-star me-2"></i> Đánh giá
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="tourTabsContent" style="padding: 2rem;">
                        <!-- Overview -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel">
                            <h4 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem;">Mô tả chi tiết</h4>
                            <?php if (!empty($tour->content)): ?>
                                <div style="color: #64748b; line-height: 1.8; margin-bottom: 2rem;">
                                    <?php echo $tour->content; ?>
                                </div>
                            <?php elseif (!empty($tour->description)): ?>
                                <div style="color: #64748b; line-height: 1.8; margin-bottom: 2rem;">
                                    <?php echo $tour->description; ?>
                                </div>
                            <?php else: ?>
                                <p style="color: #64748b; line-height: 1.8; margin-bottom: 2rem;">Tour du lịch đặc biệt với nhiều điểm đến hấp dẫn và trải nghiệm đáng nhớ.</p>
                            <?php endif; ?>
                                
                            <h5 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem;">Thông tin tour</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                    <ul class="list-unstyled" style="margin: 0;">
                                        <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: grid; grid-template-columns: 200px 1fr; align-items: center;">
                                            <span style="color: #64748b; display: flex; align-items: center;"><i class="fas fa-clock" style="color: #dc2626; width: 20px; margin-right: 0.75rem; text-align: center;"></i><strong> Thời gian:</strong></span>
                                            <span style="color: #1e293b; font-weight: 600;"><?php echo $tour->duration ?? '3 ngày 2 đêm'; ?></span>
                                        </li>
                                        <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: grid; grid-template-columns: 200px 1fr; align-items: center;">
                                            <span style="color: #64748b; display: flex; align-items: center;"><i class="fas fa-map-marker-alt" style="color: #dc2626; width: 20px; margin-right: 0.75rem; text-align: center;"></i><strong> Điểm khởi hành:</strong></span>
                                            <span style="color: #1e293b; font-weight: 600;"><?php echo $tour->departure_location ?? 'Hà Nội'; ?></span>
                                        </li>
                                        <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: grid; grid-template-columns: 200px 1fr; align-items: center;">
                                            <span style="color: #64748b; display: flex; align-items: center;"><i class="fas fa-users" style="color: #dc2626; width: 20px; margin-right: 0.75rem; text-align: center;"></i><strong> Số người tối đa:</strong></span>
                                            <span style="color: #1e293b; font-weight: 600;"><?php echo $tour->max_people ?? 20; ?> người</span>
                                        </li>
                                        <li style="padding: 0.75rem 0; display: grid; grid-template-columns: 200px 1fr; align-items: center;">
                                            <span style="color: #64748b; display: flex; align-items: center;"><i class="fas fa-ticket-alt" style="color: #dc2626; width: 20px; margin-right: 0.75rem; text-align: center;"></i><strong> Còn lại:</strong></span>
                                            <span style="color: <?php echo ($remaining ?? 0) > 0 ? '#065f46' : '#991b1b'; ?>; font-weight: 700;">
                                                <?php echo (int)($remaining ?? 0); ?> chỗ
                                            </span>
                                        </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                    <ul class="list-unstyled" style="margin: 0;">
                                        <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: grid; grid-template-columns: 200px 1fr; align-items: center;">
                                            <span style="color: #64748b; display: flex; align-items: center;"><i class="fas fa-bus" style="color: #dc2626; width: 20px; margin-right: 0.75rem; text-align: center;"></i><strong> Phương tiện:</strong></span>
                                            <span style="color: #1e293b; font-weight: 600;">Xe du lịch</span>
                                        </li>
                                        <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: grid; grid-template-columns: 200px 1fr; align-items: center;">
                                            <span style="color: #64748b; display: flex; align-items: center;"><i class="fas fa-microphone" style="color: #dc2626; width: 20px; margin-right: 0.75rem; text-align: center;"></i><strong> Hướng dẫn viên:</strong></span>
                                            <span style="color: #1e293b; font-weight: 600;">Tiếng Việt</span>
                                        </li>
                                        <li style="padding: 0.75rem 0; display: grid; grid-template-columns: 200px 1fr; align-items: center;">
                                            <span style="color: #64748b; display: flex; align-items: center;"><i class="fas fa-child" style="color: #dc2626; width: 20px; margin-right: 0.75rem; text-align: center;"></i><strong> Độ tuổi:</strong></span>
                                            <span style="color: #1e293b; font-weight: 600;">Mọi lứa tuổi</span>
                                        </li>
                                        </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Itinerary -->
                        <div class="tab-pane fade" id="itinerary" role="tabpanel">
                            <h4 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem;">Lịch trình chi tiết</h4>
                                <?php if (!empty($tour->itinerary)): ?>
                                <div class="itinerary-content" id="itinerary-content" style="color: #64748b; line-height: 1.8;">
                                        <?php echo $tour->itinerary; ?>
                                </div>
                                <?php else: ?>
                                    <div class="itinerary-placeholder" id="itinerary-placeholder">
                                    <div class="itinerary-day" style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem; border-left: 4px solid #dc2626; opacity: 0; transform: translateX(-30px); transition: all 0.6s ease-out; cursor: pointer;">
                                        <h5 style="color: #dc2626; font-weight: 700; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-calendar-day" style="font-size: 1.1rem;"></i>
                                            Ngày 1: Khởi hành
                                        </h5>
                                        <p style="color: #64748b; margin: 0; line-height: 1.8;">Khởi hành từ Hà Nội, di chuyển đến điểm đến. Check-in khách sạn và thưởng thức bữa tối tại nhà hàng địa phương.</p>
                                    </div>
                                    
                                    <div class="itinerary-day" style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem; border-left: 4px solid #dc2626; opacity: 0; transform: translateX(-30px); transition: all 0.6s ease-out; cursor: pointer;">
                                        <h5 style="color: #dc2626; font-weight: 700; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-calendar-day" style="font-size: 1.1rem;"></i>
                                            Ngày 2: Tham quan
                                        </h5>
                                        <p style="color: #64748b; margin: 0; line-height: 1.8;">Tham quan các điểm nổi tiếng, khám phá văn hóa địa phương và thưởng thức ẩm thực đặc sản.</p>
                                    </div>
                                    
                                    <div class="itinerary-day" style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; border-left: 4px solid #dc2626; opacity: 0; transform: translateX(-30px); transition: all 0.6s ease-out; cursor: pointer;">
                                        <h5 style="color: #dc2626; font-weight: 700; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-calendar-day" style="font-size: 1.1rem;"></i>
                                            Ngày 3: Về nhà
                                        </h5>
                                        <p style="color: #64748b; margin: 0; line-height: 1.8;">Hoàn thành chuyến đi và trở về Hà Nội với nhiều kỷ niệm đáng nhớ.</p>
                                    </div>
                                    </div>
                                <?php endif; ?>
                        </div>

                        <!-- Includes -->
                        <div class="tab-pane fade" id="includes" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6">
                                    <h4 style="color: #10b981; font-weight: 700; margin-bottom: 1.5rem;">
                                        <i class="fas fa-check-circle me-2"></i>Bao gồm
                                    </h4>
                                    <?php if (!empty($tour->includes)): ?>
                                        <div style="color: #64748b; line-height: 1.8;">
                                            <?php echo $tour->includes; ?>
                                        </div>
                                    <?php else: ?>
                                        <ul class="list-unstyled" style="margin: 0;">
                                            <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem;">
                                                <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.2rem;"></i>
                                                <span style="color: #64748b;">Vận chuyển xe du lịch</span>
                                            </li>
                                            <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem;">
                                                <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.2rem;"></i>
                                                <span style="color: #64748b;">Hướng dẫn viên chuyên nghiệp</span>
                                            </li>
                                            <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem;">
                                                <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.2rem;"></i>
                                                <span style="color: #64748b;">Khách sạn 3-4 sao</span>
                                            </li>
                                            <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem;">
                                                <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.2rem;"></i>
                                                <span style="color: #64748b;">Ăn sáng tại khách sạn</span>
                                            </li>
                                            <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem;">
                                                <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.2rem;"></i>
                                                <span style="color: #64748b;">Vé tham quan các điểm</span>
                                            </li>
                                            <li style="padding: 0.75rem 0; display: flex; align-items: center; gap: 0.75rem;">
                                                <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.2rem;"></i>
                                                <span style="color: #64748b;">Bảo hiểm du lịch</span>
                                            </li>
                                        </ul>
                                    <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                    <h4 style="color: #dc2626; font-weight: 700; margin-bottom: 1.5rem;">
                                        <i class="fas fa-times-circle me-2"></i>Không bao gồm
                                    </h4>
                                    <?php if (!empty($tour->excludes)): ?>
                                        <div style="color: #64748b; line-height: 1.8;">
                                            <?php echo $tour->excludes; ?>
                                        </div>
                                    <?php else: ?>
                                        <ul class="list-unstyled" style="margin: 0;">
                                            <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem;">
                                                <i class="fas fa-times-circle" style="color: #dc2626; font-size: 1.2rem;"></i>
                                                <span style="color: #64748b;">Ăn trưa, ăn tối</span>
                                            </li>
                                            <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem;">
                                                <i class="fas fa-times-circle" style="color: #dc2626; font-size: 1.2rem;"></i>
                                                <span style="color: #64748b;">Chi phí cá nhân</span>
                                            </li>
                                            <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem;">
                                                <i class="fas fa-times-circle" style="color: #dc2626; font-size: 1.2rem;"></i>
                                                <span style="color: #64748b;">Đồ uống</span>
                                            </li>
                                            <li style="padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem;">
                                                <i class="fas fa-times-circle" style="color: #dc2626; font-size: 1.2rem;"></i>
                                                <span style="color: #64748b;">Tip cho HDV</span>
                                            </li>
                                            <li style="padding: 0.75rem 0; display: flex; align-items: center; gap: 0.75rem;">
                                                <i class="fas fa-times-circle" style="color: #dc2626; font-size: 1.2rem;"></i>
                                                <span style="color: #64748b;">Thuế VAT</span>
                                            </li>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Reviews -->
                        <div class="tab-pane fade" id="reviews" role="tabpanel">
                            <h4 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem;">Đánh giá từ khách hàng</h4>
                                <?php if (!empty($reviews)): ?>
                                    <?php foreach ($reviews as $review): ?>
                                <div class="review-item" style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem; border-left: 4px solid #dc2626;">
                                    <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                                        <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.2rem; margin-right: 1rem;">
                                                <?php echo strtoupper(substr($review->user_name ?? 'U', 0, 1)); ?>
                                            </div>
                                        <div style="flex: 1;">
                                            <h6 style="color: #1e293b; font-weight: 700; margin-bottom: 0.25rem;"><?php echo htmlspecialchars($review->user_name ?? 'Khách hàng'); ?></h6>
                                            <div style="color: #fbbf24;">
                                                    <?php 
                                                    $rating = $review->rating ?? 5;
                                                    for ($i = 1; $i <= 5; $i++): 
                                                    echo $i <= $rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                                    endfor;
                                                    ?>
                                                </div>
                                            </div>
                                        <small style="color: #64748b;"><?php echo date('d/m/Y H:i', strtotime($review->created_at ?? 'now')); ?></small>
                                        </div>
                                    <?php if ($review->title ?? ''): ?>
                                        <h6 style="color: #1e293b; font-weight: 600; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($review->title); ?></h6>
                                    <?php endif; ?>
                                    <p style="color: #64748b; line-height: 1.8; margin: 0;"><?php echo htmlspecialchars($review->content ?? ''); ?></p>
                                    </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                <div style="text-align: center; padding: 3rem; background: #f8f9fa; border-radius: 10px;">
                                    <i class="fas fa-comments" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                                    <p style="color: #64748b; font-size: 1.1rem; margin: 0;">Chưa có đánh giá nào cho tour này.</p>
                                </div>
                                <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="booking-card" style="background: white; border-radius: 15px; padding: 1.5rem; box-shadow: 0 8px 25px rgba(0,0,0,0.1); position: sticky; top: 20px;">
                    <!-- Price Section -->
                    <div class="price-section" style="text-align: center; padding-bottom: 1rem; margin-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
                        <div style="color: #64748b; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.25rem;">Giá từ</div>
                        <div style="color: #dc2626; font-size: 2rem; font-weight: 700; line-height: 1;">
                            <?php echo number_format($tour->price ?? 0); ?><span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">đ</span>
                        </div>
                        <small style="color: #64748b; font-size: 0.875rem;">/ người</small>
                    </div>

                    <!-- Tour Type Badge -->
                    <?php
                    $departureType = $tour->departure_type ?? 'flexible';
                    if ($departureType === 'fixed') {
                        $tourTypeLabel = 'Tour ghép đoàn';
                        $tourTypeIcon = 'fa-users';
                        $tourTypeColor = '#f59e0b';
                        $tourTypeBg = '#fef3c7';
                        $tourTypeDesc = 'Ngày khởi hành cố định - Chọn một trong các ngày có sẵn';
                    } else {
                        $tourTypeLabel = 'Tour riêng';
                        $tourTypeIcon = 'fa-calendar-alt';
                        $tourTypeColor = '#10b981';
                        $tourTypeBg = '#d1fae5';
                        $tourTypeDesc = 'Giờ linh hoạt - Tự chọn ngày khởi hành';
                    }
                    ?>
                    <div style="background: <?php echo $tourTypeBg; ?>; border-left: 4px solid <?php echo $tourTypeColor; ?>; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                            <i class="fas <?php echo $tourTypeIcon; ?>" style="color: <?php echo $tourTypeColor; ?>; font-size: 1rem;"></i>
                            <span style="color: <?php echo $tourTypeColor; ?>; font-weight: 700; font-size: 0.875rem;">
                                <?php echo $tourTypeLabel; ?>
                            </span>
                        </div>
                        <p style="color: #64748b; font-size: 0.75rem; margin: 0; line-height: 1.4;">
                            <i class="fas fa-info-circle" style="margin-right: 0.25rem;"></i><?php echo $tourTypeDesc; ?>
                        </p>
                    </div>

                    <!-- Confirmation Modal for Incomplete Booking -->
                    <?php if (isset($hasIncompleteBooking) && $hasIncompleteBooking && isset($latestIncompleteBooking) && $latestIncompleteBooking): ?>
                    <div id="tour-booking-confirmation-modal" style="display: block; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
                        <div style="background: white; border-radius: 15px; padding: 2rem; max-width: 500px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
                            <div style="text-align: center; margin-bottom: 1.5rem;">
                                <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #f59e0b; margin-bottom: 1rem;"></i>
                                <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 0.5rem;">Xác nhận đặt tour</h3>
                                <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">
                                    Bạn đang có một đơn đặt tour ở trạng thái <strong style="color: #dc2626;">chưa hoàn thành</strong> (đang chờ duyệt hoặc đã xác nhận):
                                </p>
                                <div style="background: #f8fafc; border-left: 4px solid #dc2626; padding: 1rem; border-radius: 8px; margin: 1rem 0; text-align: left;">
                                    <p style="color: #1e293b; font-weight: 600; margin: 0 0 0.5rem 0;">
                                        <i class="fas fa-map-marked-alt" style="color: #dc2626; margin-right: 0.5rem;"></i>
                                        <?php echo htmlspecialchars($latestIncompleteBooking->tour_name ?? 'Tour'); ?>
                                    </p>
                                    <p style="color: #64748b; font-size: 0.875rem; margin: 0.25rem 0;">
                                        <i class="fas fa-calendar" style="margin-right: 0.5rem;"></i>
                                        Ngày khởi hành: <?php echo date('d/m/Y', strtotime($latestIncompleteBooking->date ?? 'now')); ?>
                                    </p>
                                    <p style="color: #64748b; font-size: 0.875rem; margin: 0.25rem 0 0 0;">
                                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                                        Trạng thái: <?php 
                                        $status = $latestIncompleteBooking->booking_status ?? 'pending';
                                        $statusText = [
                                            'pending' => 'Chờ duyệt',
                                            'confirmed' => 'Đã xác nhận'
                                        ];
                                        echo $statusText[$status] ?? ucfirst($status);
                                        ?>
                                    </p>
                                </div>
                                <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-top: 1rem;">
                                    Bạn có muốn đặt thêm tour này khi đơn tour kia chưa hoàn thành không?
                                </p>
                                <p style="color: #dc2626; font-size: 0.875rem; font-weight: 600; margin-top: 0.5rem;">
                                    <i class="fas fa-exclamation-triangle"></i> Vui lòng xác nhận để tiếp tục đặt tour mới.
                                </p>
                            </div>
                            <div style="display: flex; gap: 1rem; justify-content: center;">
                                <button type="button" onclick="closeTourBookingModal()" 
                                        style="padding: 0.75rem 2rem; background: #e2e8f0; color: #1e293b; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;"
                                        onmouseover="this.style.background='#cbd5e1';"
                                        onmouseout="this.style.background='#e2e8f0';">
                                    <i class="fas fa-times"></i> Hủy
                                </button>
                                <button type="button" onclick="confirmTourBooking()" 
                                        style="padding: 0.75rem 2rem; background: #dc2626; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;"
                                        onmouseover="this.style.background='#b91c1c';"
                                        onmouseout="this.style.background='#dc2626';">
                                    <i class="fas fa-check"></i> Xác nhận đặt tour
                                </button>
                            </div>
                        </div>
                    </div>
                    <script>
                    function closeTourBookingModal() {
                        document.getElementById('tour-booking-confirmation-modal').style.display = 'none';
                        document.getElementById('tour-booking-form-wrapper').style.display = 'none';
                    }
                    function confirmTourBooking() {
                        document.getElementById('tour-booking-confirmation-modal').style.display = 'none';
                        document.getElementById('tour-booking-form-wrapper').style.display = 'block';
                    }
                    </script>
                    <?php endif; ?>

                    <!-- Booking Form -->
                    <div id="tour-booking-form-wrapper" style="<?php echo (isset($hasIncompleteBooking) && $hasIncompleteBooking) ? 'display: none;' : 'display: block;'; ?>">
                    <form action="<?php echo SITE_URL; ?>/tour/book/<?php echo $tour->id; ?>" method="POST" style="margin-bottom: 0;">
                        <!-- Remaining capacity -->
                        <div style="margin-bottom: 0.75rem; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem 0.75rem;">
                            <span style="color: #64748b; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-ticket-alt" style="color: #dc2626;"></i> Số chỗ còn lại
                            </span>
                            <span style="font-weight: 700; color: <?php echo ($remaining ?? 0) > 0 ? '#065f46' : '#991b1b'; ?>;">
                                <?php echo (int)($remaining ?? 0); ?>
                            </span>
                        </div>

                        <!-- Departure Location (Display only - from admin) -->
                        <?php if (!empty($tour->departure_location)): ?>
                        <div style="margin-bottom: 0.75rem; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem 0.75rem;">
                            <span style="color: #64748b; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-map-marker-alt" style="color: #dc2626;"></i> Điểm khởi hành
                            </span>
                            <span style="font-weight: 700; color: #1e293b;">
                                <?php echo htmlspecialchars($tour->departure_location); ?>
                            </span>
                        </div>
                        <?php endif; ?>

                        <!-- Date Selection based on departure_type -->
                        <div style="margin-bottom: 0.75rem;">
                            <label style="color: #1e293b; font-weight: 600; font-size: 0.875rem; margin-bottom: 0.375rem; display: block;">
                                <i class="fas fa-calendar-alt" style="color: #dc2626; margin-right: 0.5rem; font-size: 0.75rem;"></i>Ngày khởi hành
                            </label>
                            <?php
                            $departureType = $tour->departure_type ?? 'flexible';
                            
                            if ($departureType === 'fixed') {
                                // Fixed departure dates - show dropdown
                                $fixedDates = [];
                                if (!empty($tour->fixed_departure_dates)) {
                                    $fixedDates = json_decode($tour->fixed_departure_dates, true);
                                    if (!is_array($fixedDates)) $fixedDates = [];
                                }
                                $fixedDates = array_filter($fixedDates);
                                sort($fixedDates);
                                
                                // Lọc các ngày phải cách ít nhất 24h
                                $minDate = new DateTime();
                                $minDate->modify('+24 hours');
                                $availableDates = [];
                                foreach ($fixedDates as $date) {
                                    $dateObj = new DateTime($date);
                                    if ($dateObj >= $minDate) {
                                        $availableDates[] = $date;
                                    }
                                }
                                ?>
                                <select name="date" required 
                                        style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.9375rem; background: white; cursor: pointer; transition: border-color 0.3s;"
                                        onfocus="this.style.borderColor='#dc2626';"
                                        onblur="this.style.borderColor='#e2e8f0';">
                                    <option value="">-- Chọn ngày khởi hành --</option>
                                    <?php foreach ($availableDates as $date): ?>
                                        <option value="<?php echo htmlspecialchars($date); ?>">
                                            <?php echo date('d/m/Y', strtotime($date)); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (empty($availableDates)): ?>
                                    <small style="color: #dc2626; font-size: 0.75rem; display: block; margin-top: 0.25rem;">
                                        <i class="fas fa-exclamation-triangle"></i> Không có ngày khởi hành phù hợp (phải cách ít nhất 24 tiếng). Vui lòng liên hệ admin hoặc chọn tour khác.
                                    </small>
                                <?php else: ?>
                                    <small style="color: #64748b; font-size: 0.75rem; display: block; margin-top: 0.25rem;">
                                        <i class="fas fa-info-circle"></i> Tour ghép đoàn - Vui lòng chọn một trong các ngày có sẵn
                                        <br><span style="color: #dc2626; font-weight: 600;">⚠ Ngày khởi hành phải cách thời gian hiện tại ít nhất 24 tiếng</span>
                                    </small>
                                <?php endif; ?>
                            <?php } else { 
                                // Flexible dates - show date picker with restrictions
                                $startDate = $tour->flexible_start_date ?? '';
                                $endDate = $tour->flexible_end_date ?? '';
                                $excludedDates = [];
                                if (!empty($tour->flexible_excluded_dates)) {
                                    $excludedDates = json_decode($tour->flexible_excluded_dates, true);
                                    if (!is_array($excludedDates)) $excludedDates = [];
                                }
                                $excludedDates = array_filter($excludedDates);
                                ?>
                                <?php
                                // Tính min date: 24h từ bây giờ
                                $minDate = new DateTime();
                                $minDate->modify('+24 hours');
                                $minDateStr = $minDate->format('Y-m-d');
                                
                                // Nếu có startDate và startDate > minDate, dùng startDate
                                if ($startDate && strtotime($startDate) > strtotime($minDateStr)) {
                                    $minDateStr = $startDate;
                                }
                                ?>
                                <input type="date" name="date" id="tour_date" required 
                                       min="<?php echo htmlspecialchars($minDateStr); ?>"
                                       <?php if ($endDate): ?>max="<?php echo htmlspecialchars($endDate); ?>"<?php endif; ?>
                                       style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.9375rem; transition: border-color 0.3s;"
                                       onfocus="this.style.borderColor='#dc2626';"
                                       onblur="this.style.borderColor='#e2e8f0'; validateTourDate(this);">
                                <small style="color: #64748b; font-size: 0.75rem; display: block; margin-top: 0.25rem;">
                                    <i class="fas fa-info-circle"></i> Tour riêng - Bạn có thể tự chọn ngày khởi hành
                                    <br><span style="color: #dc2626; font-weight: 600;">⚠ Ngày khởi hành phải cách thời gian hiện tại ít nhất 24 tiếng</span>
                                    <?php if ($startDate && $endDate): ?>
                                        <br><span style="color: #10b981; font-weight: 600;">✓ Có thể đặt từ <?php echo date('d/m/Y', strtotime($startDate)); ?> đến <?php echo date('d/m/Y', strtotime($endDate)); ?></span>
                                    <?php elseif ($startDate): ?>
                                        <br><span style="color: #10b981; font-weight: 600;">✓ Có thể đặt từ <?php echo date('d/m/Y', strtotime($startDate)); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($excludedDates)): ?>
                                        <br><span style="color: #dc2626;">⚠ Trừ các ngày lễ: <?php echo implode(', ', array_map(function($d) { return date('d/m/Y', strtotime($d)); }, $excludedDates)); ?></span>
                                    <?php endif; ?>
                                </small>
                                <script>
                                <?php if (!empty($excludedDates)): ?>
                                if (typeof excludedDates === 'undefined') {
                                    var excludedDates = <?php echo json_encode($excludedDates); ?>;
                                }
                                <?php else: ?>
                                if (typeof excludedDates === 'undefined') {
                                    var excludedDates = [];
                                }
                                <?php endif; ?>
                                
                                function validateTourDate(input) {
                                    const selectedDate = input.value;
                                    if (!selectedDate) return;
                                    
                                    // Kiểm tra excluded dates
                                    if (excludedDates.includes(selectedDate)) {
                                        alert('Ngày này không có sẵn. Vui lòng chọn ngày khác.');
                                        input.value = '';
                                        input.focus();
                                        return;
                                    }
                                    
                                    // Kiểm tra ngày phải cách ít nhất 24h
                                    const selected = new Date(selectedDate);
                                    const now = new Date();
                                    const minDate = new Date(now.getTime() + 24 * 60 * 60 * 1000); // +24 hours
                                    
                                    if (selected < minDate) {
                                        alert('Ngày khởi hành phải cách thời gian hiện tại ít nhất 24 tiếng. Vui lòng chọn ngày khác!');
                                        input.value = '';
                                        input.focus();
                                    }
                                }
                                
                                document.getElementById('tour_date').addEventListener('change', function() {
                                    validateTourDate(this);
                                });
                                </script>
                            <?php } ?>
                            </div>

                        <!-- People -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.75rem;">
                            <div>
                                <label style="color: #1e293b; font-weight: 600; font-size: 0.875rem; margin-bottom: 0.375rem; display: block;">
                                    <i class="fas fa-user" style="color: #dc2626; margin-right: 0.5rem; font-size: 0.75rem;"></i>Người lớn
                                </label>
                                <input type="number" 
                                       name="adults" 
                                       min="1" 
                                       max="50" 
                                       value="<?php echo isset($_POST['adults']) ? htmlspecialchars($_POST['adults']) : (isset($user) && $user ? '1' : '2'); ?>"
                                       required
                                       style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.9375rem; background: white;">
                            </div>
                            <div>
                                <label style="color: #1e293b; font-weight: 600; font-size: 0.875rem; margin-bottom: 0.375rem; display: block;">
                                    <i class="fas fa-child" style="color: #dc2626; margin-right: 0.5rem; font-size: 0.75rem;"></i>Trẻ em
                                </label>
                                <input type="number" 
                                       name="children" 
                                       min="0" 
                                       max="20" 
                                       value="<?php echo isset($_POST['children']) ? htmlspecialchars($_POST['children']) : '0'; ?>"
                                       style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.9375rem; background: white;">
                            </div>
                        </div>

                        <!-- Contact Info -->
                        <div style="margin-bottom: 0.75rem;">
                            <label style="color: #1e293b; font-weight: 600; font-size: 0.875rem; margin-bottom: 0.375rem; display: block;">
                                <i class="fas fa-user" style="color: #dc2626; margin-right: 0.5rem; font-size: 0.75rem;"></i>Họ tên
                            </label>
                            <input type="text" name="name" required 
                                   value="<?php echo isset($user) && $user ? htmlspecialchars($user->name ?? '') : ''; ?>"
                                   style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.9375rem;"
                                   placeholder="Nhập họ tên"
                                   onfocus="this.style.borderColor='#dc2626';"
                                   onblur="this.style.borderColor='#e2e8f0';">
                            </div>

                        <div style="margin-bottom: 0.75rem;">
                            <label style="color: #1e293b; font-weight: 600; font-size: 0.875rem; margin-bottom: 0.375rem; display: block;">
                                <i class="fas fa-envelope" style="color: #dc2626; margin-right: 0.5rem; font-size: 0.75rem;"></i>Email
                            </label>
                            <input type="email" name="email" required 
                                   value="<?php echo isset($user) && $user ? htmlspecialchars($user->email ?? '') : ''; ?>"
                                   style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.9375rem;"
                                   placeholder="email@example.com"
                                   onfocus="this.style.borderColor='#dc2626';"
                                   onblur="this.style.borderColor='#e2e8f0';">
                            </div>

                        <div style="margin-bottom: 1rem;">
                            <label style="color: #1e293b; font-weight: 600; font-size: 0.875rem; margin-bottom: 0.375rem; display: block;">
                                <i class="fas fa-phone" style="color: #dc2626; margin-right: 0.5rem; font-size: 0.75rem;"></i>Số điện thoại
                            </label>
                            <input type="tel" name="phone" required 
                                   value="<?php echo isset($user) && $user ? htmlspecialchars($user->phone ?? '') : ''; ?>"
                                   style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.9375rem;"
                                   placeholder="0900 123 456"
                                   onfocus="this.style.borderColor='#dc2626';"
                                   onblur="this.style.borderColor='#e2e8f0';">
                            </div>

                        <!-- Submit Button -->
                        <?php $isFull = (int)($remaining ?? 0) <= 0; ?>
                        <button type="submit" <?php echo $isFull ? 'disabled' : ''; ?>
                                style="width: 100%; background: <?php echo $isFull ? '#e5e7eb' : '#dc2626'; ?>; color: <?php echo $isFull ? '#9ca3af' : 'white'; ?>; padding: 0.875rem; border-radius: 8px; font-weight: 600; font-size: 1rem; border: none; cursor: <?php echo $isFull ? 'not-allowed' : 'pointer'; ?>; transition: all 0.3s; margin-bottom: 1rem;"
                                onmouseover="<?php echo $isFull ? '' : "this.style.background='#b91c1c'; this.style.transform='translateY(-2px)';"; ?>"
                                onmouseout="<?php echo $isFull ? '' : "this.style.background='#dc2626'; this.style.transform='translateY(0)';"; ?>">
                                <i class="fas fa-calendar-check"></i> <?php echo $isFull ? 'Hết chỗ' : 'Đặt tour ngay'; ?>
                            </button>
                        </form>
                    </div>

                    <!-- Contact Info -->
                    <div style="padding-top: 1rem; border-top: 1px solid #e2e8f0; text-align: center;">
                        <p style="color: #64748b; font-size: 0.875rem; margin: 0.25rem 0;">
                            <i class="fas fa-phone" style="color: #dc2626; margin-right: 0.5rem;"></i>0123 456 789
                        </p>
                        <p style="color: #64748b; font-size: 0.875rem; margin: 0.25rem 0 0 0;">
                            <i class="fas fa-envelope" style="color: #dc2626; margin-right: 0.5rem;"></i>info@tripai.com
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.nav-link.active {
    color: #dc2626 !important;
    border-bottom-color: #dc2626 !important;
}

.nav-link:hover {
    color: #dc2626 !important;
}

.tab-pane {
    display: none;
}

.tab-pane.active {
    display: block;
}

.itinerary-day {
    transition: all 0.3s ease !important;
}

.itinerary-day:hover {
    transform: translateX(5px) !important;
    box-shadow: 0 4px 15px rgba(220, 38, 38, 0.2) !important;
    background: #ffffff !important;
}

/* Style cho các label "Ngày X:" trong nội dung itinerary */
.itinerary-content h5,
.itinerary-content h4,
.itinerary-content h3,
.itinerary-content h2,
.itinerary-content h1,
.itinerary-content strong {
    color: #dc2626 !important;
    font-weight: 700 !important;
}

/* Tìm và style các text "Ngày X:" trong nội dung */
.itinerary-content {
    color: #64748b;
    line-height: 1.8;
}

.itinerary-content p:has-text("Ngày"),
.itinerary-content div:has-text("Ngày") {
    color: #64748b;
}

/* Style cho các pattern "Ngày X:" trong text thuần */
.itinerary-content {
    position: relative;
}

@media (max-width: 991px) {
    .booking-card {
        position: relative !important;
        margin-top: 2rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('#tourTabs .nav-link');
    const tabPanes = document.querySelectorAll('.tab-pane');
    const tourDetailsSection = document.getElementById('tour-details-section');
    
    // Function to highlight "Ngày X:" labels in content
    function highlightDayLabels(container) {
        if (!container) return;
        
        // Tìm và replace trực tiếp trong HTML
        const allText = container.innerHTML;
        const updatedText = allText.replace(/(Ngày\s*\d+[:：]?)/gi, '<span style="color: #dc2626; font-weight: 700; font-size: 1.15em;">$1</span>');
        if (updatedText !== allText) {
            container.innerHTML = updatedText;
        }
    }
    
    // Function to animate itinerary days
    function animateItineraryDays() {
        const itineraryPlaceholder = document.getElementById('itinerary-placeholder');
        const itineraryContent = document.getElementById('itinerary-content');
        
        // Animate placeholder days
        if (itineraryPlaceholder) {
            const days = itineraryPlaceholder.querySelectorAll('.itinerary-day');
            days.forEach((day, index) => {
                setTimeout(() => {
                    day.style.opacity = '1';
                    day.style.transform = 'translateX(0)';
                }, index * 200); // Stagger animation: 200ms delay between each day
            });
        }
        
        // Animate content from database (parse and add classes)
        if (itineraryContent) {
            const content = itineraryContent.innerHTML;
            // Check if content contains "Ngày" pattern
            if (content.includes('Ngày') || content.includes('ngày')) {
                // Try to find day patterns and wrap them
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = content;
                
                // Find all elements that might contain day information
                const allElements = tempDiv.querySelectorAll('*');
                let dayElements = [];
                
                allElements.forEach(el => {
                    const text = el.textContent || '';
                    if (text.match(/Ngày\s*\d+/i)) {
                        dayElements.push(el);
                    }
                });
                
                // If no structured days found, try to parse text content
                if (dayElements.length === 0) {
                    const textContent = tempDiv.textContent || '';
                    const dayMatches = textContent.match(/Ngày\s*\d+[^]*?(?=Ngày\s*\d+|$)/gi);
                    
                    if (dayMatches && dayMatches.length > 0) {
                        // Rebuild content with animation classes
                        let newContent = '';
                        dayMatches.forEach((match, index) => {
                            // Extract day number and content
                            const dayMatch = match.match(/Ngày\s*(\d+)[:：]?\s*(.*)/i);
                            const dayNum = dayMatch ? dayMatch[1] : (index + 1);
                            const dayContent = dayMatch ? dayMatch[2] : match.replace(/Ngày\s*\d+[:：]?\s*/i, '');
                            
                            newContent += `<div class="itinerary-day" style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem; border-left: 4px solid #dc2626; opacity: 0; transform: translateX(-30px); transition: all 0.6s ease-out; cursor: pointer;"><h5 style="color: #dc2626; font-weight: 700; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-calendar-day" style="font-size: 1.1rem;"></i>Ngày ${dayNum}: ${dayContent.split('\n')[0] || ''}</h5><p style="color: #64748b; margin: 0; line-height: 1.8;">${dayContent.split('\n').slice(1).join('<br>') || dayContent}</p></div>`;
                        });
                        itineraryContent.innerHTML = newContent;
                        
                        // Animate the new elements
                        const newDays = itineraryContent.querySelectorAll('.itinerary-day');
                        newDays.forEach((day, index) => {
                            setTimeout(() => {
                                day.style.opacity = '1';
                                day.style.transform = 'translateX(0)';
                            }, index * 200);
                        });
                    } else {
                        // Nếu không tìm thấy pattern rõ ràng, tìm và highlight các text "Ngày X:"
                        highlightDayLabels(itineraryContent);
                    }
                } else {
                    // Wrap found day elements
                    dayElements.forEach((el, index) => {
                        el.classList.add('itinerary-day');
                        el.style.opacity = '0';
                        el.style.transform = 'translateX(-30px)';
                        el.style.transition = 'all 0.6s ease-out';
                        el.style.background = '#f8f9fa';
                        el.style.padding = '1.5rem';
                        el.style.borderRadius = '10px';
                        el.style.marginBottom = '1.5rem';
                        el.style.borderLeft = '4px solid #dc2626';
                        el.style.cursor = 'pointer';
                        
                        setTimeout(() => {
                            el.style.opacity = '1';
                            el.style.transform = 'translateX(0)';
                        }, index * 200);
                    });
                }
            } else {
                // Nếu không có "Ngày" trong nội dung, vẫn thử highlight
                highlightDayLabels(itineraryContent);
            }
        }
    }
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('data-target');
            
            // Remove active class from all tabs and panes
            tabs.forEach(t => {
                t.classList.remove('active');
                t.style.borderBottomColor = 'transparent';
                t.style.color = '#64748b';
            });
            
            tabPanes.forEach(pane => {
                pane.classList.remove('active', 'show');
                pane.style.display = 'none';
            });
            
            // Add active class to clicked tab
            this.classList.add('active');
            this.style.borderBottomColor = '#dc2626';
            this.style.color = '#dc2626';
            
            // Show corresponding tab pane
            const targetPane = document.getElementById(targetId);
            if (targetPane) {
                targetPane.classList.add('active', 'show');
                targetPane.style.display = 'block';
                
                // Animate itinerary days if itinerary tab is opened
                if (targetId === 'itinerary') {
                    setTimeout(() => {
                        animateItineraryDays();
                        // Also highlight day labels in case content is already displayed
                        const itineraryContent = document.getElementById('itinerary-content');
                        if (itineraryContent) {
                            highlightDayLabels(itineraryContent);
                        }
                    }, 100); // Small delay to ensure DOM is ready
                }
                
                // Smooth scroll to tour details section
                if (tourDetailsSection) {
                    const offsetTop = tourDetailsSection.offsetTop - 100; // 100px offset from top
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
    
    // Handle URL hash on page load
    if (window.location.hash) {
        const hash = window.location.hash.substring(1); // Remove #
        const targetTab = document.querySelector(`[data-target="${hash}"]`);
        if (targetTab) {
            targetTab.click();
        }
    } else {
        // If itinerary tab is active by default, animate on load
        const itineraryTab = document.getElementById('itinerary');
        if (itineraryTab && itineraryTab.classList.contains('active')) {
            setTimeout(() => {
                animateItineraryDays();
                // Also highlight day labels
                const itineraryContent = document.getElementById('itinerary-content');
                if (itineraryContent) {
                    highlightDayLabels(itineraryContent);
                }
            }, 300);
        }
    }
    
    // Always try to highlight day labels on page load (in case content is already visible)
    setTimeout(() => {
        const itineraryContent = document.getElementById('itinerary-content');
        if (itineraryContent) {
            highlightDayLabels(itineraryContent);
        }
    }, 500);
});
</script>

<!-- Gallery Modal -->
<div id="tour-gallery-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.95); z-index: 10000; overflow-y: auto; padding: 2rem;">
    <div style="max-width: 1200px; margin: 0 auto; position: relative;">
        <button onclick="closeTourGalleryModal()" style="position: fixed; top: 2rem; right: 2rem; background: white; color: #1e293b; border: none; width: 50px; height: 50px; border-radius: 50%; font-size: 1.5rem; cursor: pointer; z-index: 10001; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(0,0,0,0.3);"
                onmouseover="this.style.background='#dc2626'; this.style.color='white';"
                onmouseout="this.style.background='white'; this.style.color='#1e293b';">
            <i class="fas fa-times"></i>
        </button>
        <div id="tour-gallery-content" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem; padding-top: 4rem;">
            <!-- Gallery images will be inserted here by JavaScript -->
        </div>
    </div>
</div>

<script>
let tourGalleryImages = <?php echo json_encode($gallery ?? []); ?>;
let currentGalleryIndex = 0;

function openTourGalleryModal() {
    const modal = document.getElementById('tour-gallery-modal');
    const content = document.getElementById('tour-gallery-content');
    
    if (!modal || !content || !tourGalleryImages || tourGalleryImages.length === 0) return;
    
    // Xử lý đường dẫn ảnh
    const processedImages = tourGalleryImages.map(img => {
        if (!img || String(img).trim() === '') return null;
        img = String(img).trim();
        if (img.indexOf('http') === 0) {
            return img;
        } else if (img.indexOf('public/') === 0) {
            return '<?php echo SITE_URL; ?>/' + img;
        } else if (img.indexOf('images/') === 0) {
            return '<?php echo SITE_URL; ?>/public/' + img;
        } else {
            return '<?php echo SITE_URL; ?>/public/images/tours/' + img;
        }
    }).filter(img => img !== null);
    
    if (processedImages.length === 0) return;
    
    // Hiển thị tất cả ảnh trong modal
    content.innerHTML = '';
    processedImages.forEach((imgUrl, index) => {
        const imgDiv = document.createElement('div');
        imgDiv.style.cssText = 'position: relative; border-radius: 12px; overflow: hidden; cursor: pointer; transition: transform 0.3s;';
        imgDiv.onmouseover = function() { this.style.transform = 'scale(1.05)'; };
        imgDiv.onmouseout = function() { this.style.transform = 'scale(1)'; };
        imgDiv.onclick = function() { 
            const mainImg = document.querySelector('.main-image img');
            if (mainImg) {
                mainImg.src = imgUrl;
            }
            closeTourGalleryModal();
        };
        imgDiv.innerHTML = `
            <img src="${imgUrl}" 
                 alt="Gallery ${index + 1}" 
                 style="width: 100%; height: 300px; object-fit: cover; display: block;"
                 onerror="this.parentElement.style.display='none';">
        `;
        content.appendChild(imgDiv);
    });
    
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeTourGalleryModal() {
    const modal = document.getElementById('tour-gallery-modal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Đóng modal khi click bên ngoài
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('tour-gallery-modal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeTourGalleryModal();
            }
        });
    }
    
    // Đóng modal bằng phím ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeTourGalleryModal();
        }
    });
});
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
