<?php 
$page_title = 'Chi tiết Hotel';
require_once APP_PATH . 'views/layouts/admin_header.php'; 
?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
        <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>
<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success" style="background: #d1fae5; color: #059669; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #059669;">
        <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<div style="max-width: 1200px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                <i class="fas fa-bed" style="color: #dc2626; margin-right: 0.5rem;"></i> Chi tiết Hotel
            </h2>
            <p style="color: #64748b;">ID: #<?php echo $hotel->id; ?></p>
        </div>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="<?php echo SITE_URL; ?>/admin/hotelRooms/<?php echo $hotel->id; ?>" 
               style="background: #f59e0b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-bed"></i> Quản lý Phòng
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/editHotel/<?php echo $hotel->id; ?>" 
               style="background: #dbeafe; color: #1e40af; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-edit"></i> Chỉnh sửa
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/hotels" 
               style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
        <!-- Main Image -->
        <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">
                <i class="fas fa-image" style="color: #dc2626; margin-right: 0.5rem;"></i> Hình ảnh chính
            </h3>
            <?php
            $imageUrl = '';
            if (!empty($hotel->image)) {
                if (strpos($hotel->image, 'http') === 0) {
                    $imageUrl = $hotel->image;
                } elseif (strpos($hotel->image, 'public/') === 0) {
                    $imageUrl = SITE_URL . '/' . $hotel->image;
                } elseif (strpos($hotel->image, 'images/') === 0) {
                    $imageUrl = SITE_URL . '/public/' . $hotel->image;
                } else {
                    $imageUrl = SITE_URL . '/public/images/hotels/' . $hotel->image;
                }
            } else {
                $imageUrl = SITE_URL . '/public/assets/images/destinations/visiting-place1.jpg';
            }
            ?>
            <img src="<?php echo htmlspecialchars($imageUrl); ?>" 
                 alt="<?php echo htmlspecialchars($hotel->name); ?>"
                 style="width: 100%; height: 400px; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0;"
                 onerror="this.src='<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place1.jpg';">
        </div>

        <!-- Basic Info -->
        <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem;">
                <i class="fas fa-info-circle" style="color: #dc2626; margin-right: 0.5rem;"></i> Thông tin cơ bản
            </h3>
            
            <div style="margin-bottom: 1.5rem;">
                <h4 style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($hotel->name); ?>
                </h4>
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fas fa-star" style="color: <?php echo $i <= ($hotel->stars ?? 3) ? '#fbbf24' : '#e2e8f0'; ?>; font-size: 1.25rem;"></i>
                    <?php endfor; ?>
                    <span style="color: #64748b; font-weight: 600;"><?php echo $hotel->stars ?? 3; ?> sao</span>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                    <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Địa chỉ</div>
                    <div style="color: #1e293b; font-weight: 600;">
                        <i class="fas fa-map-marker-alt" style="color: #dc2626; margin-right: 0.5rem;"></i>
                        <?php echo htmlspecialchars($hotel->address ?? 'N/A'); ?>
                    </div>
                </div>

                <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                    <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Thành phố</div>
                    <div style="color: #1e293b; font-weight: 600;">
                        <i class="fas fa-city" style="color: #dc2626; margin-right: 0.5rem;"></i>
                        <?php echo htmlspecialchars($hotel->city ?? 'N/A'); ?>
                    </div>
                </div>

                <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                    <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Khu vực</div>
                    <div style="color: #1e293b; font-weight: 600;">
                        <i class="fas fa-globe-asia" style="color: #dc2626; margin-right: 0.5rem;"></i>
                        <?php 
                        $region = $hotel->region ?? 'north';
                        echo $region === 'north' ? 'Miền Bắc' : ($region === 'central' ? 'Miền Trung' : 'Miền Nam');
                        ?>
                    </div>
                </div>

                <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                    <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Giá phòng/đêm</div>
                    <div style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                        <?php echo number_format($hotel->price ?? 0); ?>đ
                        <?php if (!empty($hotel->discount_price)): ?>
                            <span style="font-size: 0.875rem; color: #64748b; text-decoration: line-through; margin-left: 0.5rem;">
                                <?php echo number_format($hotel->discount_price); ?>đ
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                    <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Đánh giá</div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-star" style="color: #fbbf24;"></i>
                        <span style="color: #1e293b; font-weight: 700; font-size: 1.125rem;">
                            <?php echo number_format($hotel->rating ?? 5, 1); ?>/5.0
                        </span>
                    </div>
                </div>

                <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                    <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Tổng số phòng</div>
                    <div style="color: #1e293b; font-weight: 600;">
                        <i class="fas fa-door-open" style="color: #dc2626; margin-right: 0.5rem;"></i>
                        <?php echo $hotel->total_rooms ?? 10; ?> phòng
                    </div>
                </div>

                <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                    <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Trạng thái</div>
                    <div>
                        <?php if (($hotel->status ?? 'active') === 'active'): ?>
                            <span style="background: #d1fae5; color: #065f46; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                                <i class="fas fa-check-circle"></i> Active
                            </span>
                        <?php else: ?>
                            <span style="background: #fee2e2; color: #991b1b; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                                <i class="fas fa-times-circle"></i> Inactive
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                    <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Nổi bật</div>
                    <div>
                        <?php if ($hotel->featured): ?>
                            <span style="background: #fef3c7; color: #92400e; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                                <i class="fas fa-star"></i> Nổi bật
                            </span>
                        <?php else: ?>
                            <span style="color: #94a3b8; font-size: 0.875rem;">Không</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Description & Content -->
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">
            <i class="fas fa-align-left" style="color: #dc2626; margin-right: 0.5rem;"></i> Mô tả
        </h3>
        <p style="color: #64748b; line-height: 1.8; margin-bottom: 1.5rem;">
            <?php echo htmlspecialchars($hotel->description ?? 'Chưa có mô tả'); ?>
        </p>

        <?php if (!empty($hotel->content)): ?>
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem; margin-top: 2rem;">
            <i class="fas fa-file-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Nội dung chi tiết
        </h3>
        <div style="color: #64748b; line-height: 1.8;">
            <?php echo nl2br(htmlspecialchars($hotel->content)); ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Gallery -->
    <?php
    $gallery = [];
    if (!empty($hotel->gallery)) {
        $gallery = json_decode($hotel->gallery, true);
        if (!is_array($gallery)) {
            $gallery = [];
        }
    }
    if (!empty($gallery)): 
    ?>
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem;">
            <i class="fas fa-images" style="color: #dc2626; margin-right: 0.5rem;"></i> Thư viện ảnh (<?php echo count($gallery); ?> ảnh)
        </h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
            <?php foreach ($gallery as $img): 
                if (empty($img)) continue;
                $galleryImageUrl = '';
                if (strpos($img, 'http') === 0) {
                    $galleryImageUrl = $img;
                } elseif (strpos($img, 'public/') === 0) {
                    $galleryImageUrl = SITE_URL . '/' . $img;
                } elseif (strpos($img, 'images/') === 0) {
                    $galleryImageUrl = SITE_URL . '/public/' . $img;
                } else {
                    $galleryImageUrl = SITE_URL . '/public/images/hotels/' . $img;
                }
            ?>
                <div style="position: relative; border-radius: 12px; overflow: hidden; border: 2px solid #e2e8f0; transition: transform 0.3s; cursor: pointer;"
                     onmouseover="this.style.transform='scale(1.05)'; this.style.borderColor='#dc2626';"
                     onmouseout="this.style.transform='scale(1)'; this.style.borderColor='#e2e8f0';">
                    <img src="<?php echo htmlspecialchars($galleryImageUrl); ?>" 
                         alt="Gallery"
                         style="width: 100%; height: 200px; object-fit: cover; display: block;"
                         onerror="this.parentElement.style.display='none';">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Amenities -->
    <?php
    $amenities = [];
    if (!empty($hotel->amenities)) {
        $amenities = json_decode($hotel->amenities, true);
        if (!is_array($amenities)) {
            $amenities = [];
        }
    }
    if (!empty($amenities)): 
    ?>
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem;">
            <i class="fas fa-list-check" style="color: #dc2626; margin-right: 0.5rem;"></i> Tiện ích
        </h3>
        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
            <?php foreach ($amenities as $amenity): 
                if (empty($amenity)) continue;
            ?>
                <span style="background: #e0e7ff; color: #4338ca; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($amenity); ?>
                </span>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Location Info -->
    <?php if (!empty($hotel->latitude) && !empty($hotel->longitude)): ?>
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">
            <i class="fas fa-map-pin" style="color: #dc2626; margin-right: 0.5rem;"></i> Tọa độ
        </h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Vĩ độ (Latitude)</div>
                <div style="color: #1e293b; font-weight: 600; font-family: monospace;">
                    <?php echo htmlspecialchars($hotel->latitude); ?>
                </div>
            </div>
            <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Kinh độ (Longitude)</div>
                <div style="color: #1e293b; font-weight: 600; font-family: monospace;">
                    <?php echo htmlspecialchars($hotel->longitude); ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Metadata -->
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem;">
            <i class="fas fa-info-circle" style="color: #dc2626; margin-right: 0.5rem;"></i> Thông tin hệ thống
        </h3>
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
            <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Ngày tạo</div>
                <div style="color: #1e293b; font-weight: 600;">
                    <?php echo date('d/m/Y H:i', strtotime($hotel->created_at ?? 'now')); ?>
                </div>
            </div>
            <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Ngày cập nhật</div>
                <div style="color: #1e293b; font-weight: 600;">
                    <?php echo date('d/m/Y H:i', strtotime($hotel->updated_at ?? $hotel->created_at ?? 'now')); ?>
                </div>
            </div>
            <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Slug (URL)</div>
                <div style="color: #1e293b; font-weight: 600; font-family: monospace; word-break: break-all;">
                    <?php echo htmlspecialchars($hotel->slug ?? 'N/A'); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

