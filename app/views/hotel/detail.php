<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><?php echo htmlspecialchars($hotel->name); ?></h1>
        <p>Khách sạn chất lượng cao với tiện nghi đầy đủ</p>
    </div>
</section>

<!-- Hotel Detail -->
<section class="detail-section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Hotel Images -->
                <div class="detail-images mb-4" style="border-radius: 15px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                    <div class="main-image" style="height: 500px; overflow: hidden; position: relative;">
                        <?php
                        // Xử lý đường dẫn ảnh chính
                        $mainImageUrl = '';
                        if (!empty($hotel->image)) {
                            if (strpos($hotel->image, 'http') === 0) {
                                $mainImageUrl = $hotel->image;
                            } elseif (strpos($hotel->image, 'public/') === 0) {
                                $mainImageUrl = SITE_URL . '/' . $hotel->image;
                            } elseif (strpos($hotel->image, 'images/') === 0) {
                                $mainImageUrl = SITE_URL . '/public/' . $hotel->image;
                            } else {
                                $mainImageUrl = SITE_URL . '/public/images/hotels/' . $hotel->image;
                            }
                        } else {
                            $mainImageUrl = SITE_URL . '/public/assets/images/destinations/visiting-place1.jpg';
                        }
                        ?>
                        <img src="<?php echo htmlspecialchars($mainImageUrl); ?>" 
                             alt="<?php echo htmlspecialchars($hotel->name); ?>" 
                             style="width: 100%; height: 100%; object-fit: cover;"
                             onerror="this.src='<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place1.jpg';">
                        <?php if ($hotel->featured ?? false): ?>
                            <div style="position: absolute; top: 20px; left: 20px; background: rgba(220, 38, 38, 0.95); color: white; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                                <i class="fas fa-star"></i> Nổi bật
                            </div>
                        <?php endif; ?>
                        <div style="position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 25px; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                            <i class="fas fa-star" style="color: #fbbf24;"></i> 
                            <span><?php echo number_format($hotel->rating ?? 4.5, 1); ?></span>
                    </div>
                    </div>
                    <?php 
                    // Parse gallery nếu chưa được parse (fallback)
                    if (empty($gallery) && !empty($hotel->gallery)) {
                        $gallery = json_decode($hotel->gallery, true);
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
                                    $galleryImageUrl = SITE_URL . '/public/images/hotels/' . $img;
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
                                         onclick="event.stopPropagation(); openHotelGalleryModal();">
                                        +<?php echo $totalGalleryImages - 4; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; endforeach; ?>
                        <?php if ($totalGalleryImages > 4): ?>
                            <div style="height: 100px; border-radius: 8px; cursor: pointer; background: #dc2626; color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.875rem; transition: background 0.3s;"
                                 onmouseover="this.style.background='#b91c1c';"
                                 onmouseout="this.style.background='#dc2626';"
                                 onclick="openHotelGalleryModal();">
                                <i class="fas fa-images" style="margin-right: 0.5rem;"></i>
                                Xem tất cả (<?php echo $totalGalleryImages; ?>)
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Hotel Info -->
                <div class="detail-info mb-4" style="background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="detail-meta mb-3" style="display: flex; flex-wrap: wrap; gap: 1rem;">
                        <span style="background: #fee2e2; color: #dc2626; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-star"></i> <?php echo $hotel->stars ?? 4; ?> sao
                        </span>
                        <span style="background: #dbeafe; color: #1e40af; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($hotel->location ?? $hotel->address ?? 'Việt Nam'); ?>
                        </span>
                        <span style="background: #fef3c7; color: #92400e; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-bed"></i> <?php echo $hotel->total_rooms ?? 50; ?> phòng
                        </span>
                    </div>
                    <p style="color: #64748b; font-size: 1.1rem; line-height: 1.8; margin-bottom: 0;"><?php echo htmlspecialchars($hotel->description ?? 'Khách sạn chất lượng cao với đầy đủ tiện nghi hiện đại và dịch vụ chuyên nghiệp.'); ?></p>
                </div>

                <!-- Hotel Details Tabs -->
                <div class="detail-tabs" id="hotel-details-section" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <ul class="nav nav-tabs" id="hotelTabs" role="tablist" style="border-bottom: 2px solid #e2e8f0; padding: 0 1.5rem; margin: 0;">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="overview-tab" data-target="overview" type="button" style="border: none; border-bottom: 3px solid #dc2626; padding: 1rem 1.5rem; font-weight: 600; color: #dc2626; background: transparent; cursor: pointer;">
                                <i class="fas fa-info-circle me-2"></i>Tổng quan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="amenities-tab" data-target="amenities" type="button" style="border: none; border-bottom: 3px solid transparent; padding: 1rem 1.5rem; font-weight: 600; color: #64748b; background: transparent; cursor: pointer;">
                                <i class="fas fa-spa me-2"></i>Tiện nghi
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="rooms-tab" data-target="rooms" type="button" style="border: none; border-bottom: 3px solid transparent; padding: 1rem 1.5rem; font-weight: 600; color: #64748b; background: transparent; cursor: pointer;">
                                <i class="fas fa-bed me-2"></i>Phòng
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="reviews-tab" data-target="reviews" type="button" style="border: none; border-bottom: 3px solid transparent; padding: 1rem 1.5rem; font-weight: 600; color: #64748b; background: transparent; cursor: pointer;">
                                <i class="fas fa-star me-2"></i>Đánh giá
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="hotelTabsContent" style="padding: 2rem;">
                        <!-- Overview -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" style="display: block;">
                            <?php if (!empty($hotel->owner_name)): ?>
                                <div style="background: #e0f2fe; border-left: 4px solid #0ea5e9; padding: 1rem 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
                                    <p style="color: #0369a1; margin: 0; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                                        <i class="fas fa-user-tie" style="color: #0ea5e9;"></i>
                                        <strong>Chủ khách sạn:</strong> <?php echo htmlspecialchars($hotel->owner_name); ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                            <h4 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem;">Mô tả chi tiết</h4>
                            <p style="color: #64748b; line-height: 1.8; margin-bottom: 2rem;"><?php echo nl2br(htmlspecialchars($hotel->content ?? $hotel->description ?? 'Khách sạn sang trọng với đầy đủ tiện nghi và dịch vụ chuyên nghiệp.')); ?></p>
                                
                            <h5 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem;">Thông tin khách sạn</h5>
                            <ul class="list-unstyled" style="margin: 0; padding: 0;">
                                <li style="padding: 1rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                                    <span style="color: #64748b; font-size: 1rem; display: flex; align-items: center; gap: 0.75rem;">
                                        <i class="fas fa-star" style="color: #dc2626; font-size: 1rem; width: 20px; text-align: center;"></i>
                                        <strong style="font-weight: 600;">Hạng sao:</strong>
                                    </span>
                                    <span style="color: #1e293b; font-weight: 600; font-size: 1rem; margin-left: 1rem;"><?php echo $hotel->stars ?? 4; ?> sao</span>
                                </li>
                                <li style="padding: 1rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                                    <span style="color: #64748b; font-size: 1rem; display: flex; align-items: center; gap: 0.75rem;">
                                        <i class="fas fa-map-marker-alt" style="color: #dc2626; font-size: 1rem; width: 20px; text-align: center;"></i>
                                        <strong style="font-weight: 600;">Địa chỉ:</strong>
                                    </span>
                                    <span style="color: #1e293b; font-weight: 600; font-size: 1rem; margin-left: 1rem; text-align: right; max-width: 55%;"><?php echo htmlspecialchars($hotel->address ?? 'Chưa cập nhật'); ?></span>
                                </li>
                                <li style="padding: 1rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                                    <span style="color: #64748b; font-size: 1rem; display: flex; align-items: center; gap: 0.75rem;">
                                        <i class="fas fa-bed" style="color: #dc2626; font-size: 1rem; width: 20px; text-align: center;"></i>
                                        <strong style="font-weight: 600;">Số phòng:</strong>
                                    </span>
                                    <span style="color: #1e293b; font-weight: 600; font-size: 1rem; margin-left: 1rem;"><?php echo $hotel->total_rooms ?? 50; ?> phòng</span>
                                </li>
                                <li style="padding: 1rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                                    <span style="color: #64748b; font-size: 1rem; display: flex; align-items: center; gap: 0.75rem;">
                                        <i class="fas fa-sign-in-alt" style="color: #dc2626; font-size: 1rem; width: 20px; text-align: center;"></i>
                                        <strong style="font-weight: 600;">Check-in:</strong>
                                    </span>
                                    <span style="color: #1e293b; font-weight: 600; font-size: 1rem; margin-left: 1rem;">14:00</span>
                                </li>
                                <li style="padding: 1rem 0; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                                    <span style="color: #64748b; font-size: 1rem; display: flex; align-items: center; gap: 0.75rem;">
                                        <i class="fas fa-sign-out-alt" style="color: #dc2626; font-size: 1rem; width: 20px; text-align: center;"></i>
                                        <strong style="font-weight: 600;">Check-out:</strong>
                                    </span>
                                    <span style="color: #1e293b; font-weight: 600; font-size: 1rem; margin-left: 1rem;">12:00</span>
                                </li>
                                <li style="padding: 1rem 0; display: flex; align-items: center; justify-content: space-between;">
                                    <span style="color: #64748b; font-size: 1rem; display: flex; align-items: center; gap: 0.75rem;">
                                        <i class="fas fa-wifi" style="color: #dc2626; font-size: 1rem; width: 20px; text-align: center;"></i>
                                        <strong style="font-weight: 600;">WiFi:</strong>
                                    </span>
                                    <span style="color: #10b981; font-weight: 600; font-size: 1rem; margin-left: 1rem;">Miễn phí</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Amenities -->
                        <div class="tab-pane fade" id="amenities" role="tabpanel" style="display: none;">
                            <h4 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem;">Tiện nghi khách sạn</h4>
                            <?php 
                            // Parse amenities nếu chưa được parse (fallback)
                            if (empty($amenities) && !empty($hotel->amenities)) {
                                $amenities = json_decode($hotel->amenities, true);
                                if (!is_array($amenities)) {
                                    $amenities = [];
                                }
                            }
                            // Lọc bỏ các giá trị rỗng
                            if (!empty($amenities)) {
                                $amenities = array_filter($amenities);
                            }
                            if (!empty($amenities) && count($amenities) > 0): 
                            ?>
                                <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                                    <?php foreach ($amenities as $amenity): 
                                        if (empty($amenity)) continue;
                                    ?>
                                        <div style="background: #f8f9fa; padding: 1rem 1.5rem; border-radius: 10px; display: flex; align-items: center; gap: 0.75rem; border-left: 4px solid #dc2626; flex: 1; min-width: 250px;">
                                            <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.2rem;"></i>
                                            <span style="color: #1e293b; font-weight: 600;"><?php echo htmlspecialchars($amenity); ?></span>
                                    </div>
                                    <?php endforeach; ?>
                                    </div>
                            <?php else: ?>
                                <div style="text-align: center; padding: 3rem; background: #f8f9fa; border-radius: 10px;">
                                    <i class="fas fa-list-check" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                                    <p style="color: #64748b; font-size: 1.1rem; margin: 0;">Chưa có thông tin tiện nghi.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Rooms -->
                        <div class="tab-pane fade" id="rooms" role="tabpanel" style="display: none;">
                            <h4 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem;">Các loại phòng</h4>
                            
                            <?php 
                            // Đảm bảo $rooms được định nghĩa
                            if (!isset($rooms)) {
                                $rooms = [];
                            }
                            
                            // Debug: Kiểm tra rooms
                            // Nếu rooms rỗng, thử lấy lại từ database (fallback)
                            if (empty($rooms) && isset($hotel)) {
                                require_once APP_PATH . 'models/HotelModel.php';
                                $hotelModel = new HotelModel();
                                $rooms = $hotelModel->getRoomsByHotelId($hotel->id, 'active');
                                if (empty($rooms)) {
                                    $rooms = $hotelModel->getRoomsByHotelId($hotel->id, null);
                                }
                            }
                            
                            // Debug output
                            if (empty($rooms)) {
                                error_log('Hotel Detail View - No rooms found for hotel_id: ' . ($hotel->id ?? 'N/A'));
                            } else {
                                error_log('Hotel Detail View - Rooms count: ' . count($rooms));
                            }
                            
                            if (!empty($rooms) && count($rooms) > 0): ?>
                                <?php foreach ($rooms as $room): 
                                    // Xử lý đường dẫn ảnh
                                    $roomImageUrl = '';
                                    if (!empty($room->image)) {
                                        if (strpos($room->image, 'http') === 0) {
                                            $roomImageUrl = $room->image;
                                        } elseif (strpos($room->image, 'public/') === 0) {
                                            $roomImageUrl = SITE_URL . '/' . $room->image;
                                        } elseif (strpos($room->image, 'images/') === 0) {
                                            $roomImageUrl = SITE_URL . '/public/' . $room->image;
                                        } else {
                                            $roomImageUrl = SITE_URL . '/public/images/hotels/' . $room->image;
                                        }
                                    } else {
                                        $roomImageUrl = SITE_URL . '/public/assets/images/destinations/visiting-place1.jpg';
                                    }
                                    
                                    // Parse features từ JSON
                                    $features = [];
                                    if (!empty($room->features)) {
                                        $features = json_decode($room->features, true);
                                        if (!is_array($features)) {
                                            $features = [];
                                        }
                                    }
                                ?>
                                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem; border-left: 4px solid #dc2626;">
                                    <div class="row">
                                        <div class="col-md-4 mb-3 mb-md-0">
                                            <img src="<?php echo htmlspecialchars($roomImageUrl); ?>" 
                                                 alt="<?php echo htmlspecialchars($room->name); ?>" 
                                                 style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;"
                                                 onerror="this.src='<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place1.jpg';">
                                        </div>
                                        <div class="col-md-8">
                                            <h5 style="color: #1e293b; font-weight: 700; margin-bottom: 0.75rem;"><?php echo htmlspecialchars($room->name); ?></h5>
                                            <p style="color: #64748b; line-height: 1.8; margin-bottom: 1rem;"><?php echo htmlspecialchars($room->description ?? 'Phòng chất lượng cao với đầy đủ tiện nghi.'); ?></p>
                                            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;">
                                                <?php if (!empty($room->size)): ?>
                                                    <span style="background: #f1f5f9; color: #1e293b; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;"><?php echo htmlspecialchars($room->size); ?></span>
                                                <?php endif; ?>
                                                <?php if (!empty($room->bed_type)): ?>
                                                    <span style="background: #f1f5f9; color: #1e293b; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;"><?php echo htmlspecialchars($room->bed_type); ?></span>
                                                <?php endif; ?>
                                                <?php if (!empty($room->max_guests)): ?>
                                                    <span style="background: #f1f5f9; color: #1e293b; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">Tối đa <?php echo $room->max_guests; ?> người</span>
                                                <?php endif; ?>
                                                <?php foreach ($features as $feature): 
                                                    if (empty($feature)) continue;
                                                ?>
                                                    <span style="background: #f1f5f9; color: #1e293b; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;"><?php echo htmlspecialchars($feature); ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                            <div>
                                                <?php if (!empty($room->discount_price) && $room->discount_price < $room->price): ?>
                                                    <div style="margin-bottom: 0.25rem;">
                                                        <span style="color: #64748b; text-decoration: line-through; font-size: 0.875rem;"><?php echo number_format($room->price); ?>đ</span>
                                                        <span style="color: #dc2626; font-size: 0.875rem; margin-left: 0.5rem; font-weight: 600;">-<?php echo round((($room->price - $room->discount_price) / $room->price) * 100); ?>%</span>
                                            </div>
                                                    <strong style="color: #dc2626; font-size: 1.25rem;"><?php echo number_format($room->discount_price); ?>đ<span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/đêm</span></strong>
                                                <?php else: ?>
                                                    <strong style="color: #dc2626; font-size: 1.25rem;"><?php echo number_format($room->price); ?>đ<span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/đêm</span></strong>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div style="text-align: center; padding: 3rem; background: #f8f9fa; border-radius: 10px;">
                                    <i class="fas fa-bed" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                                    <p style="color: #64748b; font-size: 1.1rem; margin: 0;">Chưa có thông tin phòng.</p>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Reviews -->
                        <div class="tab-pane fade" id="reviews" role="tabpanel" style="display: none;">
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
                                        <small style="color: #64748b;"><?php echo date('d/m/Y', strtotime($review->created_at ?? 'now')); ?></small>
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
                                    <p style="color: #64748b; font-size: 1.1rem; margin: 0;">Chưa có đánh giá nào cho khách sạn này.</p>
                                </div>
                                <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="booking-card" style="background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 8px 25px rgba(0,0,0,0.1); position: sticky; top: 20px;">
                    <div class="price-section mb-4" style="text-align: center; padding-bottom: 1.5rem; border-bottom: 2px solid #e2e8f0;">
                        <div style="color: #64748b; font-size: 0.9rem; font-weight: 600; margin-bottom: 0.5rem;">Giá từ</div>
                        <div style="color: #dc2626; font-size: 2.5rem; font-weight: 700; line-height: 1;">
                            <?php echo number_format($hotel->price ?? 0); ?><span style="font-size: 1rem; color: #64748b; font-weight: 500;">đ</span>
                        </div>
                        <small style="color: #64748b;">/ đêm</small>
                    </div>

                    <!-- Confirmation Modal for Incomplete Booking -->
                    <?php if (isset($hasIncompleteBooking) && $hasIncompleteBooking && isset($latestIncompleteBooking) && $latestIncompleteBooking): ?>
                    <div id="hotel-booking-confirmation-modal" style="display: block; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
                        <div style="background: white; border-radius: 15px; padding: 2rem; max-width: 500px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
                            <div style="text-align: center; margin-bottom: 1.5rem;">
                                <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #f59e0b; margin-bottom: 1rem;"></i>
                                <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 0.5rem;">Xác nhận đặt phòng</h3>
                                <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">
                                    Bạn đang có một đơn đặt phòng ở trạng thái <strong style="color: #dc2626;">chưa hoàn thành</strong> (đang chờ duyệt hoặc đã xác nhận):
                                </p>
                                <div style="background: #f8fafc; border-left: 4px solid #dc2626; padding: 1rem; border-radius: 8px; margin: 1rem 0; text-align: left;">
                                    <p style="color: #1e293b; font-weight: 600; margin: 0 0 0.5rem 0;">
                                        <i class="fas fa-bed" style="color: #dc2626; margin-right: 0.5rem;"></i>
                                        <?php echo htmlspecialchars($latestIncompleteBooking->hotel_name ?? 'Khách sạn'); ?>
                                    </p>
                                    <p style="color: #64748b; font-size: 0.875rem; margin: 0.25rem 0;">
                                        <i class="fas fa-calendar-check" style="margin-right: 0.5rem;"></i>
                                        Check-in: <?php echo date('d/m/Y', strtotime($latestIncompleteBooking->check_in ?? 'now')); ?>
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
                                    Bạn có muốn đặt thêm phòng này khi đơn phòng kia chưa hoàn thành không?
                                </p>
                                <p style="color: #dc2626; font-size: 0.875rem; font-weight: 600; margin-top: 0.5rem;">
                                    <i class="fas fa-exclamation-triangle"></i> Vui lòng xác nhận để tiếp tục đặt phòng mới.
                                </p>
                            </div>
                            <div style="display: flex; gap: 1rem; justify-content: center;">
                                <button type="button" onclick="closeHotelBookingModal()" 
                                        style="padding: 0.75rem 2rem; background: #e2e8f0; color: #1e293b; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;"
                                        onmouseover="this.style.background='#cbd5e1';"
                                        onmouseout="this.style.background='#e2e8f0';">
                                    <i class="fas fa-times"></i> Hủy
                                </button>
                                <button type="button" onclick="confirmHotelBooking()" 
                                        style="padding: 0.75rem 2rem; background: #dc2626; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;"
                                        onmouseover="this.style.background='#b91c1c';"
                                        onmouseout="this.style.background='#dc2626';">
                                    <i class="fas fa-check"></i> Xác nhận đặt phòng
                                </button>
                            </div>
                        </div>
                    </div>
                    <script>
                    function closeHotelBookingModal() {
                        document.getElementById('hotel-booking-confirmation-modal').style.display = 'none';
                        document.getElementById('hotel-booking-form-wrapper').style.display = 'none';
                    }
                    function confirmHotelBooking() {
                        document.getElementById('hotel-booking-confirmation-modal').style.display = 'none';
                        document.getElementById('hotel-booking-form-wrapper').style.display = 'block';
                    }
                    </script>
                    <?php endif; ?>

                    <div class="hotel-booking-form-wrapper" id="hotel-booking-form-wrapper" style="<?php echo (isset($hasIncompleteBooking) && $hasIncompleteBooking) ? 'display: none;' : 'display: block;'; ?>">
                        <h5 style="color: #1e293b; font-weight: 700; margin-bottom: 1rem; font-size: 1.125rem;">Đặt phòng ngay</h5>
                        <form action="<?php echo SITE_URL; ?>/hotel/book/<?php echo $hotel->id; ?>" method="POST" id="hotel-booking-form-submit" class="hotel-booking-form">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.75rem;">
                                <div>
                                    <label style="color: #1e293b; font-weight: 600; margin-bottom: 0.375rem; display: block; font-size: 0.875rem;">
                                        <i class="fas fa-sign-in-alt" style="color: #dc2626; margin-right: 0.25rem; font-size: 0.75rem;"></i>Check-in
                                    </label>
                                    <?php
                                    // Tính min date: 24h từ bây giờ
                                    $minCheckInDate = new DateTime();
                                    $minCheckInDate->modify('+24 hours');
                                    $minCheckInDateStr = $minCheckInDate->format('Y-m-d');
                                    ?>
                                    <input type="date" name="check_in" id="check_in" required 
                                           min="<?php echo htmlspecialchars($minCheckInDateStr); ?>"
                                           style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.875rem;"
                                           onfocus="this.style.borderColor='#dc2626';"
                                           onblur="this.style.borderColor='#e2e8f0'; validateHotelCheckIn(this);">
                                    <small style="color: #dc2626; font-size: 0.75rem; display: block; margin-top: 0.25rem;">
                                        <i class="fas fa-info-circle"></i> Ngày nhận phòng phải cách thời gian hiện tại ít nhất 24 tiếng
                                    </small>
                                </div>
                                <div>
                                    <label style="color: #1e293b; font-weight: 600; margin-bottom: 0.375rem; display: block; font-size: 0.875rem;">
                                        <i class="fas fa-sign-out-alt" style="color: #dc2626; margin-right: 0.25rem; font-size: 0.75rem;"></i>Check-out
                                    </label>
                                    <input type="date" name="check_out" id="check_out" required 
                                           style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.875rem;"
                                           onfocus="this.style.borderColor='#dc2626';"
                                           onblur="this.style.borderColor='#e2e8f0';">
                                    <div id="date-error" style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem; display: none;">
                                        <i class="fas fa-exclamation-circle"></i> Ngày check-out phải sau ngày check-in
                                    </div>
                                </div>
                                </div>
                            <?php 
                            // Đảm bảo $rooms được định nghĩa
                            if (!isset($rooms)) {
                                $rooms = [];
                            }
                            if (!empty($rooms) && count($rooms) > 0): ?>
                            <div style="margin-bottom: 0.75rem;">
                                <label style="color: #1e293b; font-weight: 600; margin-bottom: 0.375rem; display: block; font-size: 0.875rem;">
                                    <i class="fas fa-bed" style="color: #dc2626; margin-right: 0.25rem; font-size: 0.75rem;"></i>Loại phòng <span style="color: #dc2626;">*</span>
                                </label>
                                <select name="room_id" id="room_id" required
                                        style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.875rem; background: white;"
                                        onfocus="this.style.borderColor='#dc2626';"
                                        onblur="this.style.borderColor='#e2e8f0';"
                                        onchange="updateRoomInfo(this.value);">
                                    <option value="">-- Chọn loại phòng --</option>
                                    <?php foreach ($rooms as $room): 
                                        $roomPrice = !empty($room->discount_price) && $room->discount_price < $room->price ? $room->discount_price : $room->price;
                                    ?>
                                        <option value="<?php echo $room->id; ?>" 
                                                data-price="<?php echo $room->price; ?>"
                                                data-discount-price="<?php echo $room->discount_price ?? $room->price; ?>"
                                                data-max-guests="<?php echo $room->max_guests ?? 2; ?>">
                                            <?php echo htmlspecialchars($room->name); ?> - <?php echo number_format($roomPrice); ?>đ/đêm
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div id="room-info" style="margin-top: 0.5rem; padding: 0.75rem; background: #f8f9fa; border-radius: 8px; display: none;">
                                    <div id="room-details" style="font-size: 0.875rem; color: #64748b;"></div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 0.75rem; margin-bottom: 0.75rem;">
                                <div>
                                    <label style="color: #1e293b; font-weight: 600; margin-bottom: 0.375rem; display: block; font-size: 0.875rem;">
                                        <i class="fas fa-user" style="color: #dc2626; margin-right: 0.25rem; font-size: 0.75rem;"></i>Người lớn
                                    </label>
                                    <select name="adults" id="adults" style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.875rem; background: white;"
                                            onfocus="this.style.borderColor='#dc2626';"
                                            onblur="this.style.borderColor='#e2e8f0';">
                                        <option value="1">1</option>
                                        <option value="2" selected>2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                    </select>
                                </div>
                                <div>
                                    <label style="color: #1e293b; font-weight: 600; margin-bottom: 0.375rem; display: block; font-size: 0.875rem;">
                                        <i class="fas fa-child" style="color: #dc2626; margin-right: 0.25rem; font-size: 0.75rem;"></i>Trẻ em
                                    </label>
                                    <select name="children" id="children" style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.875rem; background: white;"
                                            onfocus="this.style.borderColor='#dc2626';"
                                            onblur="this.style.borderColor='#e2e8f0';">
                                        <option value="0" selected>0</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                    </select>
                                </div>
                                <div>
                                    <label style="color: #1e293b; font-weight: 600; margin-bottom: 0.375rem; display: block; font-size: 0.875rem;">
                                        <i class="fas fa-bed" style="color: #dc2626; margin-right: 0.25rem; font-size: 0.75rem;"></i>Số phòng
                                    </label>
                                    <select name="rooms" id="rooms" style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.875rem; background: white;"
                                            onfocus="this.style.borderColor='#dc2626';"
                                            onblur="this.style.borderColor='#e2e8f0';"
                                            onchange="calculateTotalPrice();">
                                        <option value="1" selected>1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                    </select>
                                </div>
                            </div>
                            <div id="total-price-display" style="margin-bottom: 0.75rem; padding: 0.75rem; background: #fee2e2; border-radius: 8px; display: none;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="color: #1e293b; font-weight: 600; font-size: 0.875rem;">Tổng tiền:</span>
                                    <span id="total-price-amount" style="color: #dc2626; font-weight: 700; font-size: 1.125rem;">0đ</span>
                                </div>
                            </div>
                            <div style="margin-bottom: 0.75rem;">
                                <label style="color: #1e293b; font-weight: 600; margin-bottom: 0.375rem; display: block; font-size: 0.875rem;">
                                    <i class="fas fa-user" style="color: #dc2626; margin-right: 0.25rem; font-size: 0.75rem;"></i>Họ tên
                                </label>
                                <input type="text" name="name" required 
                                       value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>"
                                       style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.875rem;"
                                       placeholder="Nhập họ tên"
                                       onfocus="this.style.borderColor='#dc2626';"
                                       onblur="this.style.borderColor='#e2e8f0';">
                            </div>
                            <div style="margin-bottom: 0.75rem;">
                                <label style="color: #1e293b; font-weight: 600; margin-bottom: 0.375rem; display: block; font-size: 0.875rem;">
                                    <i class="fas fa-envelope" style="color: #dc2626; margin-right: 0.25rem; font-size: 0.75rem;"></i>Email
                                </label>
                                <input type="email" name="email" required 
                                       value="<?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''; ?>"
                                       style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.875rem;"
                                       placeholder="email@example.com"
                                       onfocus="this.style.borderColor='#dc2626';"
                                       onblur="this.style.borderColor='#e2e8f0';">
                            </div>
                            <div style="margin-bottom: 0.75rem;">
                                <label style="color: #1e293b; font-weight: 600; margin-bottom: 0.375rem; display: block; font-size: 0.875rem;">
                                    <i class="fas fa-phone" style="color: #dc2626; margin-right: 0.25rem; font-size: 0.75rem;"></i>Số điện thoại
                                </label>
                                <input type="tel" name="phone" required 
                                       value="<?php echo isset($_SESSION['user_phone']) ? htmlspecialchars($_SESSION['user_phone']) : ''; ?>"
                                       style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.875rem;"
                                       placeholder="0900 123 456"
                                       onfocus="this.style.borderColor='#dc2626';"
                                       onblur="this.style.borderColor='#e2e8f0';">
                            </div>
                            <div style="margin-bottom: 1rem;">
                                <label style="color: #1e293b; font-weight: 600; margin-bottom: 0.375rem; display: block; font-size: 0.875rem;">
                                    <i class="fas fa-comment" style="color: #dc2626; margin-right: 0.25rem; font-size: 0.75rem;"></i>Ghi chú
                                </label>
                                <textarea name="message" rows="2" 
                                          style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.625rem; font-size: 0.875rem; resize: vertical;"
                                          placeholder="Ghi chú thêm (nếu có)"
                                          onfocus="this.style.borderColor='#dc2626';"
                                          onblur="this.style.borderColor='#e2e8f0';"></textarea>
                            </div>
                            <button type="submit" 
                                    style="width: 100%; background: #dc2626; color: white; padding: 0.875rem; border-radius: 8px; font-weight: 600; font-size: 1rem; border: none; cursor: pointer; transition: all 0.3s; margin-bottom: 1rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem;"
                                    onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)';"
                                    onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)';"
                                    onclick="event.stopPropagation(); return true;">
                                <i class="fas fa-bed"></i> Đặt phòng ngay
                            </button>
                        </form>
                    </div>

                    <div class="contact-info" style="padding-top: 1rem; border-top: 2px solid #e2e8f0; text-align: center;">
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

@media (max-width: 991px) {
    .booking-card {
        position: relative !important;
        margin-top: 2rem;
    }
}
</style>

<script>
// Function để hiển thị tab Rooms
function showRoomsTab() {
    const tabs = document.querySelectorAll('#hotelTabs .nav-link');
    const tabPanes = document.querySelectorAll('.tab-pane');
    const hotelDetailsSection = document.getElementById('hotel-details-section');
    const roomsTab = document.getElementById('rooms-tab');
    const roomsPane = document.getElementById('rooms');
    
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
    
    // Add active class to rooms tab
    if (roomsTab) {
        roomsTab.classList.add('active');
        roomsTab.style.borderBottomColor = '#dc2626';
        roomsTab.style.color = '#dc2626';
    }
    
    // Show rooms pane
    if (roomsPane) {
        roomsPane.classList.add('active', 'show');
        roomsPane.style.display = 'block';
        
        // Smooth scroll to hotel details section
        if (hotelDetailsSection) {
            const offsetTop = hotelDetailsSection.offsetTop - 100; // 100px offset from top
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('#hotelTabs .nav-link');
    const tabPanes = document.querySelectorAll('.tab-pane');
    const hotelDetailsSection = document.getElementById('hotel-details-section');
    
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
                
                // Smooth scroll to hotel details section
                if (hotelDetailsSection) {
                    const offsetTop = hotelDetailsSection.offsetTop - 100; // 100px offset from top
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
    }
});
</script>

<!-- Gallery Modal -->
<div id="hotel-gallery-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.95); z-index: 10000; overflow-y: auto; padding: 2rem;">
    <div style="max-width: 1200px; margin: 0 auto; position: relative;">
        <button onclick="closeHotelGalleryModal()" style="position: fixed; top: 2rem; right: 2rem; background: white; color: #1e293b; border: none; width: 50px; height: 50px; border-radius: 50%; font-size: 1.5rem; cursor: pointer; z-index: 10001; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(0,0,0,0.3);"
                onmouseover="this.style.background='#dc2626'; this.style.color='white';"
                onmouseout="this.style.background='white'; this.style.color='#1e293b';">
            <i class="fas fa-times"></i>
        </button>
        <div id="hotel-gallery-content" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem; padding-top: 4rem;">
            <!-- Gallery images will be inserted here by JavaScript -->
        </div>
    </div>
</div>

<script>
let hotelGalleryImages = <?php echo json_encode($gallery ?? []); ?>;

function openHotelGalleryModal() {
    const modal = document.getElementById('hotel-gallery-modal');
    const content = document.getElementById('hotel-gallery-content');
    
    if (!modal || !content || !hotelGalleryImages || hotelGalleryImages.length === 0) return;
    
    const processedImages = hotelGalleryImages.map(img => {
        if (!img || String(img).trim() === '') return null;
        img = String(img).trim();
        if (img.indexOf('http') === 0) {
            return img;
        } else if (img.indexOf('public/') === 0) {
            return '<?php echo SITE_URL; ?>/' + img;
        } else if (img.indexOf('images/') === 0) {
            return '<?php echo SITE_URL; ?>/public/' + img;
        } else {
            return '<?php echo SITE_URL; ?>/public/images/hotels/' + img;
        }
    }).filter(img => img !== null);
    
    if (processedImages.length === 0) return;
    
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
            closeHotelGalleryModal();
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

function closeHotelGalleryModal() {
    const modal = document.getElementById('hotel-gallery-modal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('hotel-gallery-modal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeHotelGalleryModal();
            }
        });
    }
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeHotelGalleryModal();
        }
    });

    // Tính tổng giá khi thay đổi check-in, check-out
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const dateError = document.getElementById('date-error');
    
    // Validation check-in phải cách ít nhất 24h
    function validateHotelCheckIn(input) {
        if (!input || !input.value) return;
        
        const checkInDate = new Date(input.value);
        const now = new Date();
        const minCheckInDate = new Date(now.getTime() + 24 * 60 * 60 * 1000); // +24 hours
        
        if (checkInDate < minCheckInDate) {
            alert('Ngày nhận phòng phải cách thời gian hiện tại ít nhất 24 tiếng. Vui lòng chọn ngày khác!');
            input.value = '';
            input.focus();
        }
    }
    
    // Validation ngày check-in và check-out
    function validateDates() {
        if (!checkInInput || !checkOutInput) return false;
        
        const checkIn = checkInInput.value;
        const checkOut = checkOutInput.value;
        
        if (!checkIn || !checkOut) {
            if (dateError) dateError.style.display = 'none';
            return false;
        }
        
        const checkInDate = new Date(checkIn);
        const checkOutDate = new Date(checkOut);
        const now = new Date();
        const minCheckInDate = new Date(now.getTime() + 24 * 60 * 60 * 1000); // +24 hours
        
        // Kiểm tra check-in phải cách ít nhất 24h
        if (checkInDate < minCheckInDate) {
            alert('Ngày nhận phòng phải cách thời gian hiện tại ít nhất 24 tiếng. Vui lòng chọn ngày khác!');
            checkInInput.value = '';
            checkInInput.focus();
            return false;
        }
        
        // Check-out phải sau check-in ít nhất 1 ngày
        if (checkOutDate <= checkInDate) {
            if (dateError) {
                dateError.style.display = 'block';
                checkOutInput.style.borderColor = '#dc2626';
            }
            return false;
        } else {
            if (dateError) {
                dateError.style.display = 'none';
                checkOutInput.style.borderColor = '#e2e8f0';
            }
            return true;
        }
    }
    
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
            calculateTotalPrice();
        });
        
        checkOutInput.addEventListener('change', function() {
            validateDates();
            calculateTotalPrice();
        });
    }
    
    if (checkInInput) {
        checkInInput.addEventListener('change', calculateTotalPrice);
    }
    if (checkOutInput) {
        checkOutInput.addEventListener('change', calculateTotalPrice);
    }
    
    // Ngăn chặn JavaScript trong main.js chặn hotel booking form
    // Đã đổi class từ "booking-form" sang "hotel-booking-form" để tránh bị chặn
    const hotelBookingForm = document.getElementById('hotel-booking-form-submit');
    if (hotelBookingForm) {
        // Validate form trước khi submit
        hotelBookingForm.addEventListener('submit', function(e) {
            if (!validateDates()) {
                e.preventDefault();
                alert('Vui lòng chọn ngày check-out sau ngày check-in!');
                return false;
            }
        });
    }
});

// Cập nhật thông tin phòng khi chọn
function updateRoomInfo(roomId) {
    const roomSelect = document.getElementById('room_id');
    const roomInfo = document.getElementById('room-info');
    const roomDetails = document.getElementById('room-details');
    
    if (!roomId || roomId === '') {
        roomInfo.style.display = 'none';
        document.getElementById('total-price-display').style.display = 'none';
        return;
    }
    
    const selectedOption = roomSelect.options[roomSelect.selectedIndex];
    const maxGuests = parseInt(selectedOption.getAttribute('data-max-guests')) || 2;
    const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
    const discountPrice = parseFloat(selectedOption.getAttribute('data-discount-price')) || price;
    const roomName = selectedOption.text.split(' - ')[0];
    
    // Hiển thị thông tin phòng
    roomDetails.innerHTML = `
        <div style="margin-bottom: 0.5rem;">
            <strong style="color: #1e293b;">${roomName}</strong>
        </div>
        <div style="font-size: 0.8125rem;">
            <i class="fas fa-users" style="color: #dc2626; margin-right: 0.25rem;"></i>Tối đa ${maxGuests} người
        </div>
        <div style="font-size: 0.8125rem; margin-top: 0.25rem;">
            <i class="fas fa-money-bill-wave" style="color: #dc2626; margin-right: 0.25rem;"></i>Giá: ${discountPrice.toLocaleString('vi-VN')}đ/đêm
        </div>
    `;
    roomInfo.style.display = 'block';
    
    // Cập nhật max cho adults
    const adultsSelect = document.getElementById('adults');
    if (adultsSelect) {
        const currentValue = parseInt(adultsSelect.value) || 1;
        adultsSelect.innerHTML = '';
        for (let i = 1; i <= maxGuests; i++) {
            const option = document.createElement('option');
            option.value = i;
            option.text = i;
            if (i === currentValue || (i === 2 && currentValue > maxGuests)) {
                option.selected = true;
            }
            adultsSelect.appendChild(option);
        }
    }
    
    calculateTotalPrice();
}

// Tính tổng giá
function calculateTotalPrice() {
    const roomSelect = document.getElementById('room_id');
    const checkInInput = document.querySelector('input[name="check_in"]');
    const checkOutInput = document.querySelector('input[name="check_out"]');
    const roomsSelect = document.getElementById('rooms');
    const totalPriceDisplay = document.getElementById('total-price-display');
    const totalPriceAmount = document.getElementById('total-price-amount');
    
    if (!roomSelect || !checkInInput || !checkOutInput || !roomsSelect) {
        return;
    }
    
    const roomId = roomSelect.value;
    if (!roomId || roomId === '') {
        totalPriceDisplay.style.display = 'none';
        return;
    }
    
    const selectedOption = roomSelect.options[roomSelect.selectedIndex];
    const discountPrice = parseFloat(selectedOption.getAttribute('data-discount-price')) || 0;
    const checkIn = checkInInput.value;
    const checkOut = checkOutInput.value;
    const rooms = parseInt(roomsSelect.value) || 1;
    
    if (!checkIn || !checkOut) {
        totalPriceDisplay.style.display = 'none';
        return;
    }
    
    // Validate dates trước khi tính
    const checkInDate = new Date(checkIn);
    const checkOutDate = new Date(checkOut);
    
    if (checkOutDate <= checkInDate) {
        totalPriceDisplay.style.display = 'none';
        return;
    }
    
    // Tính số đêm
    const diffTime = Math.abs(checkOutDate - checkInDate);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays <= 0) {
        totalPriceDisplay.style.display = 'none';
        return;
    }
    
    const totalPrice = discountPrice * rooms * diffDays;
    totalPriceAmount.textContent = totalPrice.toLocaleString('vi-VN') + 'đ';
    totalPriceDisplay.style.display = 'block';
}
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
