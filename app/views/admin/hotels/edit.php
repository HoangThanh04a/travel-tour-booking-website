<?php 
$page_title = 'Chỉnh sửa Hotel';
require_once APP_PATH . 'views/layouts/admin_header.php'; 
?>

<div style="max-width: 1200px; margin: 0 auto;">
    <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 2rem;">
            <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                <i class="fas fa-edit" style="color: #dc2626; margin-right: 0.5rem;"></i> Chỉnh sửa Hotel
            </h2>
            <p style="color: #64748b;">Cập nhật thông tin khách sạn: <strong><?php echo htmlspecialchars($hotel->name); ?></strong></p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo SITE_URL; ?>/admin/editHotel/<?php echo $hotel->id; ?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-tag" style="color: #dc2626; margin-right: 0.5rem;"></i> Tên khách sạn <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="name" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Nhập tên khách sạn"
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($hotel->name); ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-star" style="color: #dc2626; margin-right: 0.5rem;"></i> Hạng sao <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="stars" required
                            style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                        <option value="1" <?php echo ((isset($_POST['stars']) && $_POST['stars'] == 1) || (!isset($_POST['stars']) && $hotel->stars == 1)) ? 'selected' : ''; ?>>1 sao</option>
                        <option value="2" <?php echo ((isset($_POST['stars']) && $_POST['stars'] == 2) || (!isset($_POST['stars']) && $hotel->stars == 2)) ? 'selected' : ''; ?>>2 sao</option>
                        <option value="3" <?php echo ((isset($_POST['stars']) && $_POST['stars'] == 3) || (!isset($_POST['stars']) && $hotel->stars == 3)) ? 'selected' : ''; ?>>3 sao</option>
                        <option value="4" <?php echo ((isset($_POST['stars']) && $_POST['stars'] == 4) || (!isset($_POST['stars']) && $hotel->stars == 4)) ? 'selected' : ''; ?>>4 sao</option>
                        <option value="5" <?php echo ((isset($_POST['stars']) && $_POST['stars'] == 5) || (!isset($_POST['stars']) && $hotel->stars == 5)) ? 'selected' : ''; ?>>5 sao</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-align-left" style="color: #dc2626; margin-right: 0.5rem;"></i> Mô tả ngắn
                </label>
                <textarea name="description" rows="3" data-editor="ckeditor"
                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"
                          placeholder="Nhập mô tả ngắn về khách sạn"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : htmlspecialchars($hotel->description ?? ''); ?></textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-file-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Nội dung chi tiết
                </label>
                <textarea name="content" rows="6" data-editor="ckeditor"
                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"
                          placeholder="Nhập nội dung chi tiết về khách sạn"><?php echo isset($_POST['content']) ? htmlspecialchars($_POST['content']) : htmlspecialchars($hotel->content ?? ''); ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-map-marker-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Địa chỉ <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="address" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Nhập địa chỉ khách sạn"
                           value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : htmlspecialchars($hotel->address ?? ''); ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-city" style="color: #dc2626; margin-right: 0.5rem;"></i> Thành phố <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="city" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: Hà Nội, Đà Nẵng, TP.HCM"
                           value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : htmlspecialchars($hotel->city ?? ''); ?>">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-globe-asia" style="color: #dc2626; margin-right: 0.5rem;"></i> Khu vực <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="region" required
                            style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                        <option value="north" <?php echo ((!isset($_POST['region']) && ($hotel->region ?? 'north') === 'north') || (isset($_POST['region']) && $_POST['region'] === 'north')) ? 'selected' : ''; ?>>Miền Bắc</option>
                        <option value="central" <?php echo ((!isset($_POST['region']) && ($hotel->region ?? '') === 'central') || (isset($_POST['region']) && $_POST['region'] === 'central')) ? 'selected' : ''; ?>>Miền Trung</option>
                        <option value="south" <?php echo ((!isset($_POST['region']) && ($hotel->region ?? '') === 'south') || (isset($_POST['region']) && $_POST['region'] === 'south')) ? 'selected' : ''; ?>>Miền Nam</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-map-pin" style="color: #dc2626; margin-right: 0.5rem;"></i> Vĩ độ (Latitude)
                    </label>
                    <input type="number" step="0.00000001" name="latitude"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: 10.8231"
                           value="<?php echo isset($_POST['latitude']) ? htmlspecialchars($_POST['latitude']) : htmlspecialchars($hotel->latitude ?? ''); ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-map-pin" style="color: #dc2626; margin-right: 0.5rem;"></i> Kinh độ (Longitude)
                    </label>
                    <input type="number" step="0.00000001" name="longitude"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: 106.6297"
                           value="<?php echo isset($_POST['longitude']) ? htmlspecialchars($_POST['longitude']) : htmlspecialchars($hotel->longitude ?? ''); ?>">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-money-bill-wave" style="color: #dc2626; margin-right: 0.5rem;"></i> Giá phòng/đêm <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="number" name="price" required min="0" step="0.01"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="0"
                           value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : htmlspecialchars($hotel->price ?? ''); ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-tag" style="color: #dc2626; margin-right: 0.5rem;"></i> Giá khuyến mãi
                    </label>
                    <input type="number" name="discount_price" min="0" step="0.01"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="0"
                           value="<?php echo isset($_POST['discount_price']) ? htmlspecialchars($_POST['discount_price']) : htmlspecialchars($hotel->discount_price ?? ''); ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-door-open" style="color: #dc2626; margin-right: 0.5rem;"></i> Tổng số phòng
                    </label>
                    <input type="number" name="total_rooms" min="1"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="10"
                           value="<?php echo isset($_POST['total_rooms']) ? htmlspecialchars($_POST['total_rooms']) : htmlspecialchars($hotel->total_rooms ?? 10); ?>">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-star" style="color: #dc2626; margin-right: 0.5rem;"></i> Đánh giá
                    </label>
                    <input type="number" step="0.1" min="0" max="5" name="rating"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="5.0"
                           value="<?php echo isset($_POST['rating']) ? htmlspecialchars($_POST['rating']) : htmlspecialchars($hotel->rating ?? 5.0); ?>">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-image" style="color: #dc2626; margin-right: 0.5rem;"></i> URL hình ảnh chính
                </label>
                <div style="display: flex; gap: 0.5rem;">
                    <input type="text" name="image" id="main-image"
                           style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Nhập đường dẫn hình ảnh"
                           value="<?php echo isset($_POST['image']) ? htmlspecialchars($_POST['image']) : htmlspecialchars($hotel->image ?? ''); ?>">
                    <button type="button" onclick="openImageLibrary('main-image')"
                            style="background: #3b82f6; color: white; border: none; padding: 0.875rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-folder-open"></i> Chọn từ thư viện
                    </button>
                </div>
                <?php if (!empty($hotel->image)): ?>
                    <div style="margin-top: 0.5rem;">
                        <img src="<?php echo strpos($hotel->image, 'http') === 0 ? $hotel->image : (strpos($hotel->image, 'public/') === 0 ? SITE_URL . '/' . $hotel->image : (strpos($hotel->image, 'images/') === 0 ? SITE_URL . '/public/' . $hotel->image : SITE_URL . '/public/images/hotels/' . $hotel->image)); ?>" 
                             alt="Current image" 
                             style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    </div>
                <?php endif; ?>
            </div>

            <!-- Gallery Images -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-images" style="color: #dc2626; margin-right: 0.5rem;"></i> Thư viện ảnh (Gallery)
                </label>
                <div id="gallery-container" style="margin-bottom: 0.75rem;">
                    <?php
                    $gallery = [];
                    if (!empty($hotel->gallery)) {
                        $gallery = json_decode($hotel->gallery, true);
                        if (!is_array($gallery)) {
                            $gallery = [];
                        }
                    }
                    if (empty($gallery)) {
                        $gallery = [''];
                    }
                    foreach ($gallery as $img): 
                    ?>
                    <div class="gallery-item" style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;">
                        <input type="text" name="gallery[]" class="gallery-input"
                               placeholder="Nhập URL hình ảnh..."
                               value="<?php echo htmlspecialchars($img); ?>"
                               style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                        <button type="button" class="btn-select-gallery-image" 
                                style="background: #3b82f6; color: white; border: none; padding: 0.875rem; border-radius: 8px; cursor: pointer; font-weight: 600;"
                                onclick="openImageLibrary(this.previousElementSibling)" title="Chọn từ thư viện">
                            <i class="fas fa-folder-open"></i>
                        </button>
                        <button type="button" class="remove-gallery-item" 
                                style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; <?php echo count($gallery) <= 1 ? 'display: none;' : ''; ?>">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" id="add-gallery-item" 
                        style="background: #10b981; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-plus"></i> Thêm ảnh
                </button>
            </div>

            <!-- Amenities -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-list-check" style="color: #dc2626; margin-right: 0.5rem;"></i> Tiện ích (Amenities)
                </label>
                <div id="amenities-container" style="margin-bottom: 0.75rem;">
                    <?php
                    $amenities = [];
                    if (!empty($hotel->amenities)) {
                        $amenities = json_decode($hotel->amenities, true);
                        if (!is_array($amenities)) {
                            $amenities = [];
                        }
                    }
                    if (empty($amenities)) {
                        $amenities = [''];
                    }
                    foreach ($amenities as $amenity): 
                    ?>
                    <div class="amenity-item" style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;">
                        <input type="text" name="amenities[]" class="amenity-input"
                               placeholder="Ví dụ: WiFi miễn phí, Bể bơi, Gym..."
                               value="<?php echo htmlspecialchars($amenity); ?>"
                               style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                        <button type="button" class="remove-amenity-item" 
                                style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; <?php echo count($amenities) <= 1 ? 'display: none;' : ''; ?>">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" id="add-amenity-item" 
                        style="background: #10b981; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-plus"></i> Thêm tiện ích
                </button>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-toggle-on" style="color: #dc2626; margin-right: 0.5rem;"></i> Trạng thái <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="status" required
                            style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                        <option value="active" <?php echo ((!isset($_POST['status']) && ($hotel->status ?? 'active') === 'active') || (isset($_POST['status']) && $_POST['status'] === 'active')) ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ((!isset($_POST['status']) && ($hotel->status ?? '') === 'inactive') || (isset($_POST['status']) && $_POST['status'] === 'inactive')) ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <input type="checkbox" name="featured" value="1" <?php echo ((!isset($_POST['featured']) && $hotel->featured) || (isset($_POST['featured']) && $_POST['featured'])) ? 'checked' : ''; ?> 
                               style="margin-right: 0.5rem;">
                        <i class="fas fa-star" style="color: #fbbf24; margin-right: 0.5rem;"></i> Đánh dấu nổi bật
                    </label>
                    <small style="color: #64748b; font-size: 0.875rem;">Khách sạn nổi bật sẽ được hiển thị ở trang chủ</small>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: end;">
                <a href="<?php echo SITE_URL; ?>/admin/hotels" style="background: #64748b; color: white; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-times"></i> Hủy
                </a>
                <button type="submit" style="background: #dc2626; color: white; padding: 0.875rem 2rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-check"></i> Cập nhật hotel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const galleryContainer = document.getElementById('gallery-container');
    const addGalleryBtn = document.getElementById('add-gallery-item');
    
    addGalleryBtn.addEventListener('click', function() {
        const newItem = document.createElement('div');
        newItem.className = 'gallery-item';
        newItem.style.cssText = 'display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;';
        newItem.innerHTML = `
            <input type="text" name="gallery[]" class="gallery-input"
                   placeholder="Nhập URL hình ảnh..."
                   style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
            <button type="button" class="btn-select-gallery-image" 
                    style="background: #3b82f6; color: white; border: none; padding: 0.875rem; border-radius: 8px; cursor: pointer; font-weight: 600;"
                    onclick="openImageLibrary(this.previousElementSibling)" title="Chọn từ thư viện">
                <i class="fas fa-folder-open"></i>
            </button>
            <button type="button" class="remove-gallery-item" 
                    style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-times"></i>
            </button>
        `;
        galleryContainer.appendChild(newItem);
        updateRemoveButtons();
    });
    
    galleryContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-gallery-item')) {
            const item = e.target.closest('.gallery-item');
            item.remove();
            updateRemoveButtons();
        }
    });
    
    function updateRemoveButtons() {
        const items = galleryContainer.querySelectorAll('.gallery-item');
        items.forEach((item) => {
            const removeBtn = item.querySelector('.remove-gallery-item');
            if (items.length === 1) {
                removeBtn.style.display = 'none';
            } else {
                removeBtn.style.display = 'block';
            }
        });
    }
    
    updateRemoveButtons();

    // Amenities
    const amenitiesContainer = document.getElementById('amenities-container');
    const addAmenityBtn = document.getElementById('add-amenity-item');
    
    addAmenityBtn.addEventListener('click', function() {
        const newItem = document.createElement('div');
        newItem.className = 'amenity-item';
        newItem.style.cssText = 'display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;';
        newItem.innerHTML = `
            <input type="text" name="amenities[]" class="amenity-input"
                   placeholder="Ví dụ: WiFi miễn phí, Bể bơi, Gym..."
                   style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
            <button type="button" class="remove-amenity-item" 
                    style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-times"></i>
            </button>
        `;
        amenitiesContainer.appendChild(newItem);
        updateAmenityRemoveButtons();
    });
    
    amenitiesContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-amenity-item')) {
            const item = e.target.closest('.amenity-item');
            item.remove();
            updateAmenityRemoveButtons();
        }
    });
    
    function updateAmenityRemoveButtons() {
        const items = amenitiesContainer.querySelectorAll('.amenity-item');
        items.forEach((item) => {
            const removeBtn = item.querySelector('.remove-amenity-item');
            if (items.length === 1) {
                removeBtn.style.display = 'none';
            } else {
                removeBtn.style.display = 'block';
            }
        });
    }
    
    updateAmenityRemoveButtons();
});

let currentImageInput = null;

function openImageLibrary(inputElement) {
    if (typeof inputElement === 'string') {
        currentImageInput = document.getElementById(inputElement);
    } else {
        currentImageInput = inputElement;
    }
    
    const modal = document.getElementById('image-library-modal');
    if (modal) {
        modal.style.display = 'flex';
        loadImageLibrary();
    }
}

function closeImageLibrary() {
    const modal = document.getElementById('image-library-modal');
    if (modal) {
        modal.style.display = 'none';
    }
    currentImageInput = null;
}

function loadImageLibrary() {
    const imageGrid = document.getElementById('image-library-grid');
    if (!imageGrid) return;
    
    imageGrid.innerHTML = '<div style="padding: 2rem; text-align: center; color: #64748b;"><i class="fas fa-spinner fa-spin" style="font-size: 2rem;"></i><p>Đang tải...</p></div>';
    
    fetch('<?php echo SITE_URL; ?>/admin/getImageLibrary?type=hotels')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.images.length > 0) {
                imageGrid.innerHTML = '';
                data.images.forEach(image => {
                    const imgDiv = document.createElement('div');
                    imgDiv.className = 'library-image-item';
                    imgDiv.style.cssText = 'position: relative; cursor: pointer; border-radius: 8px; overflow: hidden; border: 2px solid transparent; transition: all 0.3s;';
                    imgDiv.innerHTML = `
                        <img src="${image.fullUrl || image.url}" alt="${image.name}" 
                             style="width: 100%; height: 150px; object-fit: cover; display: block;"
                             onerror="this.parentElement.style.display='none';">
                        <div class="image-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); opacity: 0; transition: opacity 0.3s; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                            <i class="fas fa-check-circle" style="font-size: 2rem;"></i>
                        </div>
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.7); color: white; padding: 0.5rem; font-size: 0.75rem; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                            ${image.name}
                        </div>
                    `;
                    imgDiv.onmouseenter = function() {
                        this.style.borderColor = '#dc2626';
                        this.querySelector('.image-overlay').style.opacity = '1';
                    };
                    imgDiv.onmouseleave = function() {
                        this.style.borderColor = 'transparent';
                        this.querySelector('.image-overlay').style.opacity = '0';
                    };
                    imgDiv.onclick = function() {
                        if (currentImageInput) {
                            currentImageInput.value = image.url;
                        }
                        closeImageLibrary();
                    };
                    imageGrid.appendChild(imgDiv);
                });
            } else {
                imageGrid.innerHTML = '<div style="padding: 3rem; text-align: center; color: #64748b;"><i class="fas fa-images" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i><p>Chưa có ảnh nào trong thư viện</p><p style="font-size: 0.875rem; margin-top: 0.5rem;">Hãy upload ảnh vào thư mục public/images/hotels/</p></div>';
            }
        })
        .catch(error => {
            imageGrid.innerHTML = '<div style="padding: 2rem; text-align: center; color: #dc2626;"><i class="fas fa-exclamation-circle"></i><p>Lỗi khi tải thư viện ảnh</p></div>';
            console.error('Error loading image library:', error);
        });
}

document.addEventListener('click', function(e) {
    const modal = document.getElementById('image-library-modal');
    if (modal && e.target === modal) {
        closeImageLibrary();
    }
});
</script>

<!-- Image Library Modal -->
<div id="image-library-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 10000; align-items: center; justify-content: center; padding: 2rem;">
    <div style="background: white; border-radius: 15px; max-width: 900px; width: 100%; max-height: 90vh; display: flex; flex-direction: column; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="padding: 1.5rem; border-bottom: 2px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: #1e293b; font-weight: 700;">
                <i class="fas fa-images" style="color: #dc2626; margin-right: 0.5rem;"></i>Chọn ảnh từ thư viện
            </h3>
            <button type="button" onclick="closeImageLibrary()" 
                    style="background: #dc2626; color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div style="padding: 1.5rem; overflow-y: auto; flex: 1;">
            <div id="image-library-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem;">
            </div>
        </div>
        <div style="padding: 1rem 1.5rem; border-top: 2px solid #e2e8f0; display: flex; justify-content: end;">
            <button type="button" onclick="closeImageLibrary()" 
                    style="background: #64748b; color: white; border: none; padding: 0.75rem 2rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                Đóng
            </button>
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

