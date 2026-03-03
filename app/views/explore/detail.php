<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><?php echo htmlspecialchars($destination->name); ?></h1>
        <p>Khám phá điểm đến tuyệt vời cùng TripAI</p>
    </div>
</section>

<!-- Destination Detail -->
<section class="detail-section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <!-- Main Content -->
            <div>
                <!-- Destination Images -->
                <div class="detail-images mb-4" style="border-radius: 15px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                    <div class="main-image" style="height: 500px; overflow: hidden; position: relative;">
                        <?php
                        // Xử lý đường dẫn ảnh chính
                        $mainImageUrl = '';
                        if (!empty($destination->image)) {
                            if (strpos($destination->image, 'http') === 0) {
                                $mainImageUrl = $destination->image;
                            } elseif (strpos($destination->image, 'public/') === 0) {
                                $mainImageUrl = SITE_URL . '/' . $destination->image;
                            } elseif (strpos($destination->image, 'images/') === 0) {
                                $mainImageUrl = SITE_URL . '/public/' . $destination->image;
                            } else {
                                $mainImageUrl = SITE_URL . '/public/images/destinations/' . $destination->image;
                            }
                        } else {
                            $mainImageUrl = 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80';
                        }
                        ?>
                        <img src="<?php echo htmlspecialchars($mainImageUrl); ?>" 
                             alt="<?php echo htmlspecialchars($destination->name); ?>" 
                             style="width: 100%; height: 100%; object-fit: cover;"
                             onerror="this.src='https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80';">
                        <?php if ($destination->featured): ?>
                            <div style="position: absolute; top: 20px; left: 20px; background: rgba(220, 38, 38, 0.95); color: white; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                                <i class="fas fa-star"></i> Nổi bật
                            </div>
                        <?php endif; ?>
                        <div style="position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 25px; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                            <i class="fas fa-star" style="color: #fbbf24;"></i> 
                            <span><?php echo number_format($destination->rating, 1); ?></span>
                        </div>
                    </div>
                    <?php if (!empty($gallery) && count($gallery) > 0): ?>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; padding: 0.5rem; background: #f8f9fa;">
                        <?php foreach (array_slice($gallery, 0, 4) as $img): 
                            // Xử lý đường dẫn ảnh gallery
                            $galleryImageUrl = '';
                            if (!empty($img)) {
                                if (strpos($img, 'http') === 0) {
                                    $galleryImageUrl = $img;
                                } elseif (strpos($img, 'public/') === 0) {
                                    $galleryImageUrl = SITE_URL . '/' . $img;
                                } elseif (strpos($img, 'images/') === 0) {
                                    $galleryImageUrl = SITE_URL . '/public/' . $img;
                                } else {
                                    $galleryImageUrl = SITE_URL . '/public/images/destinations/' . $img;
                                }
                            }
                            if (!empty($galleryImageUrl)):
                        ?>
                            <div style="height: 100px; overflow: hidden; border-radius: 8px; cursor: pointer; transition: transform 0.3s;" 
                                 onmouseover="this.style.transform='scale(1.05)';" 
                                 onmouseout="this.style.transform='scale(1)';"
                                 onclick="document.querySelector('.main-image img').src='<?php echo htmlspecialchars($galleryImageUrl); ?>';">
                                <img src="<?php echo htmlspecialchars($galleryImageUrl); ?>" 
                                     alt="Gallery" 
                                     style="width: 100%; height: 100%; object-fit: cover;"
                                     onerror="this.parentElement.style.display='none';">
                            </div>
                        <?php endif; endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Destination Info -->
                <div class="detail-info mb-4" style="background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="detail-meta mb-3" style="display: flex; flex-wrap: wrap; gap: 1rem;">
                        <span style="background: #fee2e2; color: #dc2626; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-map-marker-alt"></i> 
                            <?php echo htmlspecialchars($destination->location ?? 'Việt Nam'); ?>
                        </span>
                        <span style="background: <?php echo $destination->region === 'north' ? '#dbeafe' : ($destination->region === 'central' ? '#fef3c7' : '#d1fae5'); ?>; color: <?php echo $destination->region === 'north' ? '#1e40af' : ($destination->region === 'central' ? '#92400e' : '#059669'); ?>; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-globe-asia"></i> 
                            <?php echo $destination->region === 'north' ? 'Miền Bắc' : ($destination->region === 'central' ? 'Miền Trung' : 'Miền Nam'); ?>
                        </span>
                        <span style="background: #f3f4f6; color: #64748b; padding: 0.5rem 1rem; border-radius: 25px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-eye"></i> 
                            <?php echo number_format($destination->views); ?> lượt xem
                        </span>
                    </div>
                    <?php if (!empty($destination->description)): ?>
                        <p style="color: #64748b; font-size: 1.1rem; line-height: 1.8; margin-bottom: 0;">
                            <?php echo htmlspecialchars($destination->description); ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Destination Details -->
                <div class="detail-tabs" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div style="border-bottom: 2px solid #e2e8f0; padding: 1.5rem;">
                        <h3 style="color: #1e293b; font-weight: 700; margin: 0;">
                            <i class="fas fa-info-circle" style="color: #dc2626; margin-right: 0.5rem;"></i>Thông tin chi tiết
                        </h3>
                    </div>
                    <div style="padding: 2rem;">
                        <?php if (!empty($destination->content)): ?>
                            <div style="color: #64748b; line-height: 1.8; margin-bottom: 2rem;">
                                <?php echo nl2br(htmlspecialchars($destination->content)); ?>
                            </div>
                        <?php else: ?>
                            <p style="color: #64748b; line-height: 1.8;">
                                Điểm đến tuyệt vời với nhiều cảnh quan đẹp và trải nghiệm đáng nhớ đang chờ bạn khám phá.
                            </p>
                        <?php endif; ?>
                        
                        <h5 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem; margin-top: 2rem;">Thông tin điểm đến</h5>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                                <div style="color: #64748b; margin-bottom: 0.5rem; font-size: 0.875rem;">
                                    <i class="fas fa-map-marker-alt" style="color: #dc2626; margin-right: 0.5rem;"></i><strong>Vị trí:</strong>
                                </div>
                                <div style="color: #1e293b; font-weight: 600;">
                                    <?php echo htmlspecialchars($destination->location ?? 'Việt Nam'); ?>
                                </div>
                            </div>
                            <?php if (!empty($destination->latitude) && !empty($destination->longitude)): ?>
                            <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                                <div style="color: #64748b; margin-bottom: 0.5rem; font-size: 0.875rem;">
                                    <i class="fas fa-map-pin" style="color: #dc2626; margin-right: 0.5rem;"></i><strong>Tọa độ:</strong>
                                </div>
                                <div style="color: #1e293b; font-weight: 600; font-size: 0.875rem;">
                                    <?php echo number_format($destination->latitude, 6); ?>, <?php echo number_format($destination->longitude, 6); ?>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                                <div style="color: #64748b; margin-bottom: 0.5rem; font-size: 0.875rem;">
                                    <i class="fas fa-star" style="color: #dc2626; margin-right: 0.5rem;"></i><strong>Đánh giá:</strong>
                                </div>
                                <div style="color: #1e293b; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                                    <?php 
                                    $rating = (float)$destination->rating;
                                    for ($i = 1; $i <= 5; $i++): 
                                        if ($i <= $rating):
                                    ?>
                                        <i class="fas fa-star" style="color: #fbbf24;"></i>
                                    <?php elseif ($i - 0.5 <= $rating): ?>
                                        <i class="fas fa-star-half-alt" style="color: #fbbf24;"></i>
                                    <?php else: ?>
                                        <i class="far fa-star" style="color: #d1d5db;"></i>
                                    <?php endif; endfor; ?>
                                    <span><?php echo number_format($rating, 1); ?></span>
                                </div>
                            </div>
                            <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                                <div style="color: #64748b; margin-bottom: 0.5rem; font-size: 0.875rem;">
                                    <i class="fas fa-eye" style="color: #dc2626; margin-right: 0.5rem;"></i><strong>Lượt xem:</strong>
                                </div>
                                <div style="color: #1e293b; font-weight: 600;">
                                    <?php echo number_format($destination->views); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Destinations -->
                <?php if (!empty($relatedDestinations)): ?>
                <div style="margin-top: 2rem;">
                    <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem;">
                        <i class="fas fa-map-marked-alt" style="color: #dc2626; margin-right: 0.5rem;"></i>Điểm đến liên quan
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;">
                        <?php foreach ($relatedDestinations as $related): ?>
                            <?php
                            $relatedImageUrl = '';
                            if (!empty($related->image)) {
                                if (strpos($related->image, 'http') === 0) {
                                    $relatedImageUrl = $related->image;
                                } elseif (strpos($related->image, 'public/') === 0) {
                                    $relatedImageUrl = SITE_URL . '/' . $related->image;
                                } elseif (strpos($related->image, 'images/') === 0) {
                                    $relatedImageUrl = SITE_URL . '/public/' . $related->image;
                                } else {
                                    $relatedImageUrl = SITE_URL . '/public/images/destinations/' . $related->image;
                                }
                            } else {
                                $relatedImageUrl = 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80';
                            }
                            ?>
                            <a href="<?php echo SITE_URL; ?>/explore/detail/<?php echo $related->id; ?>" style="text-decoration: none; color: inherit;">
                                <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)';">
                                    <div style="height: 150px; overflow: hidden;">
                                        <img src="<?php echo htmlspecialchars($relatedImageUrl); ?>" 
                                             alt="<?php echo htmlspecialchars($related->name); ?>" 
                                             style="width: 100%; height: 100%; object-fit: cover;"
                                             onerror="this.src='https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80';">
                                    </div>
                                    <div style="padding: 1rem;">
                                        <h4 style="color: #1e293b; font-weight: 600; margin-bottom: 0.5rem; font-size: 1rem;">
                                            <?php echo htmlspecialchars($related->name); ?>
                                        </h4>
                                        <p style="color: #64748b; font-size: 0.875rem; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-map-marker-alt" style="color: #dc2626;"></i>
                                            <?php echo htmlspecialchars($related->location ?? 'Việt Nam'); ?>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div>
                <!-- Quick Actions -->
                <div style="background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem; position: sticky; top: 100px;">
                    <h4 style="color: #1e293b; font-weight: 700; margin-bottom: 1.5rem;">
                        <i class="fas fa-info-circle" style="color: #dc2626; margin-right: 0.5rem;"></i>Thông tin nhanh
                    </h4>
                    <div style="margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b;"><i class="fas fa-map-marker-alt" style="color: #dc2626; margin-right: 0.5rem;"></i>Vị trí:</span>
                            <span style="color: #1e293b; font-weight: 600; text-align: right;">
                                <?php echo htmlspecialchars($destination->location ?? 'Việt Nam'); ?>
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b;"><i class="fas fa-globe-asia" style="color: #dc2626; margin-right: 0.5rem;"></i>Khu vực:</span>
                            <span style="color: #1e293b; font-weight: 600;">
                                <?php echo $destination->region === 'north' ? 'Miền Bắc' : ($destination->region === 'central' ? 'Miền Trung' : 'Miền Nam'); ?>
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                            <span style="color: #64748b;"><i class="fas fa-star" style="color: #dc2626; margin-right: 0.5rem;"></i>Đánh giá:</span>
                            <span style="color: #1e293b; font-weight: 600;">
                                <?php echo number_format($destination->rating, 1); ?>/5.0
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0;">
                            <span style="color: #64748b;"><i class="fas fa-eye" style="color: #dc2626; margin-right: 0.5rem;"></i>Lượt xem:</span>
                            <span style="color: #1e293b; font-weight: 600;">
                                <?php echo number_format($destination->views); ?>
                            </span>
                        </div>
                    </div>
                    <a href="<?php echo SITE_URL; ?>/tour" style="display: block; background: #dc2626; color: white; padding: 1rem; border-radius: 8px; text-align: center; font-weight: 600; text-decoration: none; margin-bottom: 1rem; transition: background 0.3s;" onmouseover="this.style.background='#b91c1c';" onmouseout="this.style.background='#dc2626';">
                        <i class="fas fa-plane"></i> Xem các tour liên quan
                    </a>
                    <a href="<?php echo SITE_URL; ?>/hotel" style="display: block; background: #f3f4f6; color: #1e293b; padding: 1rem; border-radius: 8px; text-align: center; font-weight: 600; text-decoration: none; transition: background 0.3s;" onmouseover="this.style.background='#e5e7eb';" onmouseout="this.style.background='#f3f4f6';">
                        <i class="fas fa-bed"></i> Tìm khách sạn
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Reviews Section -->
        <div style="margin-top: 3rem; grid-column: 1 / -1;">
            <div style="background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h3 style="color: #1e293b; font-weight: 700; margin: 0;">
                        <i class="fas fa-comments" style="color: #dc2626; margin-right: 0.5rem;"></i>Đánh giá và bình luận
                        <?php if ($totalReviews > 0): ?>
                            <span style="color: #64748b; font-size: 1rem; font-weight: 600;">(<?php echo $totalReviews; ?>)</span>
                        <?php endif; ?>
                    </h3>
                </div>

                <!-- Review Form -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (!$userReviewed): ?>
                        <?php if ($userCanReview): ?>
                        <div id="review-form-container" style="margin-bottom: 2rem; padding: 1.5rem; background: #f8f9fa; border-radius: 12px;">
                            <h4 style="color: #1e293b; font-weight: 600; margin-bottom: 1rem;">
                                <i class="fas fa-star" style="color: #fbbf24;"></i> Viết đánh giá của bạn
                            </h4>
                        <?php else: ?>
                        <div style="padding: 1rem; background: #fef3c7; border-radius: 8px; margin-bottom: 2rem; color: #92400e;">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Lưu ý:</strong> Bạn chỉ có thể đánh giá điểm đến này sau khi đã hoàn thành tour liên quan. 
                            <a href="<?php echo SITE_URL; ?>/tour" style="color: #dc2626; font-weight: 600; text-decoration: underline;">Vui lòng đặt và hoàn thành tour trước khi đánh giá.</a>
                        </div>
                        <?php endif; ?>
                            <form id="review-form">
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600;">
                                        Đánh giá sao <span style="color: #dc2626;">*</span>
                                    </label>
                                    <div id="rating-stars" style="display: flex; gap: 0.5rem;">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="far fa-star rating-star" 
                                               data-rating="<?php echo $i; ?>"
                                               style="font-size: 2rem; color: #d1d5db; cursor: pointer; transition: color 0.2s;"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <input type="hidden" name="rating" id="rating-value" value="">
                                    <small id="rating-error" style="color: #dc2626; display: none;">Vui lòng chọn đánh giá sao</small>
                                </div>
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600;">
                                        Tiêu đề (tùy chọn)
                                    </label>
                                    <input type="text" name="title" id="review-title" 
                                           style="width: 100%; padding: 0.875rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                                           placeholder="Ví dụ: Trải nghiệm tuyệt vời!">
                                </div>
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600;">
                                        Nội dung đánh giá <span style="color: #dc2626;">*</span>
                                    </label>
                                    <textarea name="content" id="review-content" rows="4" required
                                              style="width: 100%; padding: 0.875rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; font-family: inherit; resize: vertical;"
                                              placeholder="Chia sẻ trải nghiệm của bạn... Bạn có thể sử dụng hashtag như #ĐàLạt #DuLịch"
                                              oninput="previewHashtagsInReview(this.value)"></textarea>
                                    <!-- Hashtag Preview -->
                                    <div id="review-hashtag-preview" style="margin-top: 0.5rem; min-height: 30px; padding: 0.5rem; background: #f8f9fa; border-radius: 8px; display: none;">
                                        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                                            <span style="color: #64748b; font-size: 0.875rem; font-weight: 600; margin-right: 0.5rem;">
                                                <i class="fas fa-hashtag"></i> Hashtag:
                                            </span>
                                            <div id="review-hashtag-tags" style="display: flex; flex-wrap: wrap; gap: 0.5rem;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600;">
                                        <i class="fas fa-images"></i> Hình ảnh (tối đa 10 ảnh, mỗi ảnh < 5MB)
                                    </label>
                                    <input type="file" name="images[]" id="review-images" multiple accept="image/*" 
                                           style="width: 100%; padding: 0.875rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; cursor: pointer;"
                                           onchange="previewReviewImages(this)">
                                    <div id="review-images-preview" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 0.5rem; margin-top: 0.5rem;"></div>
                                </div>
                                <div style="display: flex; gap: 1rem; justify-content: end;">
                                    <button type="button" onclick="cancelReview()" 
                                            style="background: #f3f4f6; color: #1e293b; border: none; padding: 0.875rem 2rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                                        Hủy
                                    </button>
                                    <button type="submit" 
                                            style="background: #dc2626; color: white; border: none; padding: 0.875rem 2rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                                        <i class="fas fa-paper-plane"></i> Đăng đánh giá
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php else: ?>
                        <div style="padding: 1rem; background: #fef3c7; border-radius: 8px; margin-bottom: 2rem; color: #92400e;">
                            <i class="fas fa-info-circle"></i> Bạn đã đánh giá điểm đến này rồi.
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div style="padding: 1rem; background: #dbeafe; border-radius: 8px; margin-bottom: 2rem; color: #1e40af;">
                        <i class="fas fa-info-circle"></i> 
                        <a href="<?php echo SITE_URL; ?>/user/login" style="color: #1e40af; font-weight: 600;">Đăng nhập</a> để viết đánh giá.
                    </div>
                <?php endif; ?>

                <!-- Reviews List -->
                <div id="reviews-container">
                    <?php if (!empty($reviews)): ?>
                        <?php foreach ($reviews as $review): ?>
                            <?php include APP_PATH . 'views/explore/partials/review_item.php'; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 3rem; color: #64748b;">
                            <i class="fas fa-comments" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                            <p>Chưa có đánh giá nào. Hãy là người đầu tiên đánh giá!</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Load More Reviews -->
                <?php if ($totalReviewPages > 1 && $currentReviewPage < $totalReviewPages): ?>
                    <div style="text-align: center; margin-top: 2rem;">
                        <button id="load-more-reviews" 
                                onclick="loadMoreReviews()"
                                style="background: #f3f4f6; color: #1e293b; border: none; padding: 0.875rem 2rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            <i class="fas fa-chevron-down"></i> Xem thêm đánh giá
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
@media (max-width: 992px) {
    .detail-section > .container > div {
        grid-template-columns: 1fr !important;
    }
}

.rating-star.active,
.rating-star:hover {
    color: #fbbf24 !important;
}

.review-item {
    border-bottom: 1px solid #e2e8f0;
    padding: 1.5rem 0;
}

.review-item:last-child {
    border-bottom: none;
}

.reply-item {
    margin-left: 3rem;
    margin-top: 1rem;
    padding-left: 1.5rem;
    border-left: 3px solid #e2e8f0;
}
</style>

<script>
// Rating Stars
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.rating-star');
    const ratingValue = document.getElementById('rating-value');
    
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = parseInt(this.dataset.rating);
            ratingValue.value = rating;
            
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.remove('far');
                    s.classList.add('fas', 'active');
                } else {
                    s.classList.remove('fas', 'active');
                    s.classList.add('far');
                }
            });
            
            document.getElementById('rating-error').style.display = 'none';
        });
        
        star.addEventListener('mouseenter', function() {
            const rating = parseInt(this.dataset.rating);
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.style.color = '#fbbf24';
                } else {
                    s.style.color = '#d1d5db';
                }
            });
        });
    });
    
    document.getElementById('rating-stars').addEventListener('mouseleave', function() {
        const currentRating = parseInt(ratingValue.value) || 0;
        stars.forEach((s, index) => {
            if (index < currentRating) {
                s.style.color = '#fbbf24';
            } else {
                s.style.color = '#d1d5db';
            }
        });
    });
    
    // Review Form Submit
    const reviewForm = document.getElementById('review-form');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitReview();
        });
    }
});

let currentReviewPage = <?php echo $currentReviewPage; ?>;
let totalReviewPages = <?php echo $totalReviewPages; ?>;

let selectedReviewImages = [];

// Hashtag Preview trong form review
function previewHashtagsInReview(content) {
    const previewDiv = document.getElementById('review-hashtag-preview');
    const tagsDiv = document.getElementById('review-hashtag-tags');
    
    if (!previewDiv || !tagsDiv) return;
    
    if (!content) {
        previewDiv.style.display = 'none';
        return;
    }
    
    // Extract hashtags using regex (hỗ trợ tiếng Việt)
    // Pattern: # theo sau là chữ cái, số, dấu gạch dưới (hỗ trợ Unicode)
    // Fallback nếu trình duyệt không hỗ trợ \p{}
    let hashtagRegex;
    try {
        hashtagRegex = /#[\p{L}\p{N}_]+/gu;
        // Test xem có hỗ trợ không
        if (!hashtagRegex.test('#test')) {
            throw new Error('Not supported');
        }
        hashtagRegex = /#[\p{L}\p{N}_]+/gu;
    } catch(e) {
        // Fallback: dùng pattern đơn giản hơn (vẫn hỗ trợ tiếng Việt cơ bản)
        hashtagRegex = /#[\w\u0080-\uFFFF]+/g;
    }
    const hashtags = content.match(hashtagRegex);
    
    if (hashtags && hashtags.length > 0) {
        // Remove duplicates
        const uniqueHashtags = [...new Set(hashtags)];
        
        tagsDiv.innerHTML = '';
        uniqueHashtags.forEach(tag => {
            const tagSpan = document.createElement('span');
            tagSpan.style.cssText = 'background: #f1f5f9; color: #475569; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;';
            tagSpan.innerHTML = `<i class="fas fa-hashtag" style="font-size: 0.625rem; color: #64748b;"></i>${tag.substring(1)}`;
            tagsDiv.appendChild(tagSpan);
        });
        
        previewDiv.style.display = 'block';
    } else {
        previewDiv.style.display = 'none';
    }
}

function previewReviewImages(input) {
    const preview = document.getElementById('review-images-preview');
    preview.innerHTML = '';
    selectedReviewImages = [];
    
    if (input.files && input.files.length > 0) {
        const maxFiles = Math.min(input.files.length, 10);
        
        for (let i = 0; i < maxFiles; i++) {
            const file = input.files[i];
            if (file.type.startsWith('image/') && file.size <= 5 * 1024 * 1024) {
                selectedReviewImages.push(file);
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.style.cssText = 'position: relative; width: 100px; height: 100px; border-radius: 8px; overflow: hidden; border: 2px solid #e2e8f0;';
                    div.innerHTML = `
                        <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover;">
                        <button type="button" onclick="removeReviewImage(${selectedReviewImages.length - 1})" 
                                style="position: absolute; top: 5px; right: 5px; background: rgba(220, 38, 38, 0.9); color: white; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; font-size: 0.75rem;">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            }
        }
        
        if (input.files.length > 10) {
            alert('Chỉ có thể chọn tối đa 10 ảnh. Chỉ 10 ảnh đầu tiên được chọn.');
        }
    }
}

function removeReviewImage(index) {
    selectedReviewImages.splice(index, 1);
    const input = document.getElementById('review-images');
    const dt = new DataTransfer();
    
    for (let i = 0; i < selectedReviewImages.length; i++) {
        dt.items.add(selectedReviewImages[i]);
    }
    input.files = dt.files;
    
    previewReviewImages(input);
}

function submitReview() {
    const rating = document.getElementById('rating-value').value;
    const title = document.getElementById('review-title').value;
    const content = document.getElementById('review-content').value;
    
    if (!rating) {
        document.getElementById('rating-error').style.display = 'block';
        return;
    }
    
    // Tạo FormData để hỗ trợ upload files
    const formData = new FormData();
    formData.append('destination_id', <?php echo $destination->id; ?>);
    formData.append('rating', rating);
    formData.append('title', title);
    formData.append('content', content);
    
    // Thêm images vào FormData
    if (selectedReviewImages.length > 0) {
        for (let i = 0; i < selectedReviewImages.length; i++) {
            formData.append('images[]', selectedReviewImages[i]);
        }
    }
    
    // Disable submit button
    const submitBtn = document.querySelector('#review-form button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang đăng...';
    
    fetch('<?php echo SITE_URL; ?>/reviewapi/create', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message || 'Đánh giá của bạn đã được đăng!');
            location.reload();
        } else {
            alert(data.message || 'Có lỗi xảy ra, vui lòng thử lại');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra, vui lòng thử lại');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
}


function cancelReview() {
    document.getElementById('review-form').reset();
    selectedReviewImages = [];
    document.getElementById('review-images-preview').innerHTML = '';
    document.querySelectorAll('.rating-star').forEach(s => {
        s.classList.remove('fas', 'active');
        s.classList.add('far');
    });
    document.getElementById('rating-value').value = '';
}

function toggleLike(reviewId) {
    <?php if (isset($_SESSION['user_id'])): ?>
    fetch('<?php echo SITE_URL; ?>/reviewApi/toggleLike', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            review_id: reviewId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const likeBtn = document.getElementById('like-btn-' + reviewId);
            const likeCount = document.getElementById('like-count-' + reviewId);
            
            if (data.action === 'liked') {
                likeBtn.classList.add('liked');
                likeBtn.style.background = '#dc2626';
                likeBtn.style.color = 'white';
                likeBtn.innerHTML = '<i class="fas fa-thumbs-up"></i> <span>Đã thích</span> <span id="like-count-' + reviewId + '">' + data.likes + '</span>';
            } else {
                likeBtn.classList.remove('liked');
                likeBtn.style.background = '#f3f4f6';
                likeBtn.style.color = '#1e293b';
                likeBtn.innerHTML = '<i class="far fa-thumbs-up"></i> <span>Thích</span> <span id="like-count-' + reviewId + '">' + data.likes + '</span>';
            }
        } else {
            alert(data.message || 'Vui lòng đăng nhập');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
    <?php else: ?>
    alert('Vui lòng đăng nhập để like');
    <?php endif; ?>
}

function showReplyForm(reviewId) {
    const formId = 'reply-form-' + reviewId;
    const existingForm = document.getElementById(formId);
    
    if (existingForm) {
        existingForm.style.display = existingForm.style.display === 'none' ? 'block' : 'none';
        return;
    }
    
    const formHTML = `
        <div id="${formId}" style="margin-top: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 8px;">
            <textarea id="reply-content-${reviewId}" rows="3" 
                      style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem; font-family: inherit; resize: vertical;"
                      placeholder="Viết phản hồi..."></textarea>
            <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem; justify-content: end;">
                <button type="button" onclick="document.getElementById('${formId}').style.display='none';" 
                        style="background: #f3f4f6; color: #1e293b; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.875rem;">
                    Hủy
                </button>
                <button type="button" onclick="submitReply(${reviewId})" 
                        style="background: #dc2626; color: white; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.875rem;">
                    <i class="fas fa-paper-plane"></i> Gửi
                </button>
            </div>
        </div>
    `;
    
    const repliesContainer = document.getElementById('replies-container-' + reviewId);
    if (repliesContainer) {
        repliesContainer.insertAdjacentHTML('beforeend', formHTML);
    }
}

function submitReply(reviewId) {
    const content = document.getElementById('reply-content-' + reviewId).value.trim();
    
    if (!content) {
        alert('Vui lòng nhập nội dung phản hồi');
        return;
    }
    
    <?php if (isset($_SESSION['user_id'])): ?>
    fetch('<?php echo SITE_URL; ?>/reviewApi/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            destination_id: <?php echo $destination->id; ?>,
            parent_id: reviewId,
            content: content
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Có lỗi xảy ra');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra, vui lòng thử lại');
    });
    <?php else: ?>
    alert('Vui lòng đăng nhập để phản hồi');
    <?php endif; ?>
}

function loadMoreReviews() {
    currentReviewPage++;
    const btn = document.getElementById('load-more-reviews');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang tải...';
    }
    
    fetch(`<?php echo SITE_URL; ?>/reviewApi/loadMore?destination_id=<?php echo $destination->id; ?>&page=${currentReviewPage}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.reviews.length > 0) {
                const container = document.getElementById('reviews-container');
                data.reviews.forEach(review => {
                    // Render review item (cần tạo function để render)
                    // Hoặc reload page
                });
                
                if (currentReviewPage >= totalReviewPages) {
                    btn.style.display = 'none';
                } else {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-chevron-down"></i> Xem thêm đánh giá';
                }
            } else {
                btn.style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-chevron-down"></i> Xem thêm đánh giá';
            }
        });
}
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

