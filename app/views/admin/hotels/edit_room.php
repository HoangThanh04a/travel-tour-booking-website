<?php 
$page_title = 'Chỉnh sửa Phòng - ' . $hotel->name;
require_once APP_PATH . 'views/layouts/admin_header.php'; 
?>

<div style="max-width: 1200px; margin: 0 auto;">
    <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 2rem;">
            <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                <i class="fas fa-edit" style="color: #dc2626; margin-right: 0.5rem;"></i> Chỉnh sửa Phòng
            </h2>
            <p style="color: #64748b;">Khách sạn: <strong><?php echo htmlspecialchars($hotel->name); ?></strong> | Phòng: <strong><?php echo htmlspecialchars($room->name); ?></strong></p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo SITE_URL; ?>/admin/editRoom/<?php echo $hotel->id; ?>/<?php echo $room->id; ?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-tag" style="color: #dc2626; margin-right: 0.5rem;"></i> Tên phòng <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="name" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: Phòng Deluxe, Phòng Suite..."
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($room->name); ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-ruler-combined" style="color: #dc2626; margin-right: 0.5rem;"></i> Kích thước
                    </label>
                    <input type="text" name="size"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: 25m², 45m²..."
                           value="<?php echo isset($_POST['size']) ? htmlspecialchars($_POST['size']) : htmlspecialchars($room->size ?? ''); ?>">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-bed" style="color: #dc2626; margin-right: 0.5rem;"></i> Loại giường
                    </label>
                    <input type="text" name="bed_type"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: Giường đôi, Giường King..."
                           value="<?php echo isset($_POST['bed_type']) ? htmlspecialchars($_POST['bed_type']) : htmlspecialchars($room->bed_type ?? ''); ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-users" style="color: #dc2626; margin-right: 0.5rem;"></i> Số người tối đa
                    </label>
                    <input type="number" name="max_guests" min="1" max="10"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="2"
                           value="<?php echo isset($_POST['max_guests']) ? htmlspecialchars($_POST['max_guests']) : ($room->max_guests ?? 2); ?>">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-align-left" style="color: #dc2626; margin-right: 0.5rem;"></i> Mô tả
                </label>
                <textarea name="description" rows="3"
                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"
                          placeholder="Nhập mô tả về phòng"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : htmlspecialchars($room->description ?? ''); ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-money-bill-wave" style="color: #dc2626; margin-right: 0.5rem;"></i> Giá phòng/đêm <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="number" name="price" required min="0" step="0.01"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="0"
                           value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : $room->price; ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-tag" style="color: #dc2626; margin-right: 0.5rem;"></i> Giá khuyến mãi
                    </label>
                    <input type="number" name="discount_price" min="0" step="0.01"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="0"
                           value="<?php echo isset($_POST['discount_price']) ? htmlspecialchars($_POST['discount_price']) : ($room->discount_price ?? ''); ?>">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-image" style="color: #dc2626; margin-right: 0.5rem;"></i> URL hình ảnh
                </label>
                <div style="display: flex; gap: 0.5rem;">
                    <input type="text" name="image" id="main-image"
                           style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Nhập đường dẫn hình ảnh"
                           value="<?php echo isset($_POST['image']) ? htmlspecialchars($_POST['image']) : htmlspecialchars($room->image ?? ''); ?>">
                    <button type="button" onclick="openImageLibrary('main-image')"
                            style="background: #3b82f6; color: white; border: none; padding: 0.875rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-folder-open"></i> Chọn từ thư viện
                    </button>
                </div>
                <?php if (!empty($room->image)): 
                    $currentImageUrl = '';
                    if (strpos($room->image, 'http') === 0) {
                        $currentImageUrl = $room->image;
                    } elseif (strpos($room->image, 'public/') === 0) {
                        $currentImageUrl = SITE_URL . '/' . $room->image;
                    } elseif (strpos($room->image, 'images/') === 0) {
                        $currentImageUrl = SITE_URL . '/public/' . $room->image;
                    } else {
                        $currentImageUrl = SITE_URL . '/public/images/hotels/' . $room->image;
                    }
                ?>
                    <div style="margin-top: 0.5rem;">
                        <img src="<?php echo htmlspecialchars($currentImageUrl); ?>" 
                             alt="Current image" 
                             style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 1px solid #e2e8f0;"
                             onerror="this.style.display='none';">
                    </div>
                <?php endif; ?>
            </div>

            <!-- Features -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-list-check" style="color: #dc2626; margin-right: 0.5rem;"></i> Đặc điểm (Features)
                </label>
                <div id="features-container" style="margin-bottom: 0.75rem;">
                    <?php 
                    $existingFeatures = isset($_POST['features']) && is_array($_POST['features']) ? $_POST['features'] : $features;
                    if (empty($existingFeatures)) $existingFeatures = [''];
                    foreach ($existingFeatures as $feature): 
                    ?>
                    <div class="feature-item" style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;">
                        <input type="text" name="features[]" class="feature-input"
                               placeholder="Ví dụ: View đẹp, Ban công riêng, Mini bar..."
                               style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                               value="<?php echo htmlspecialchars($feature); ?>">
                        <button type="button" class="remove-feature-item" 
                                style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; <?php echo count($existingFeatures) <= 1 ? 'display: none;' : ''; ?>">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" id="add-feature-item" 
                        style="background: #10b981; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-plus"></i> Thêm đặc điểm
                </button>
            </div>

            <!-- Amenities -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-list-check" style="color: #dc2626; margin-right: 0.5rem;"></i> Tiện nghi (Amenities)
                </label>
                <div id="amenities-container" style="margin-bottom: 0.75rem;">
                    <?php 
                    $existingAmenities = isset($_POST['amenities']) && is_array($_POST['amenities']) ? $_POST['amenities'] : $amenities;
                    if (empty($existingAmenities)) $existingAmenities = [''];
                    foreach ($existingAmenities as $amenity): 
                    ?>
                    <div class="amenity-item" style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;">
                        <input type="text" name="amenities[]" class="amenity-input"
                               placeholder="Ví dụ: WiFi, TV, Điều hòa, Tủ lạnh..."
                               style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                               value="<?php echo htmlspecialchars($amenity); ?>">
                        <button type="button" class="remove-amenity-item" 
                                style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; <?php echo count($existingAmenities) <= 1 ? 'display: none;' : ''; ?>">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" id="add-amenity-item" 
                        style="background: #10b981; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-plus"></i> Thêm tiện nghi
                </button>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-toggle-on" style="color: #dc2626; margin-right: 0.5rem;"></i> Trạng thái <span style="color: #dc2626;">*</span>
                </label>
                <select name="status" required
                        style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                    <option value="active" <?php echo ((!isset($_POST['status']) && $room->status === 'active') || (isset($_POST['status']) && $_POST['status'] === 'active')) ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo ((!isset($_POST['status']) && $room->status === 'inactive') || (isset($_POST['status']) && $_POST['status'] === 'inactive')) ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: end;">
                <a href="<?php echo SITE_URL; ?>/admin/hotelRooms/<?php echo $hotel->id; ?>" style="background: #64748b; color: white; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-times"></i> Hủy
                </a>
                <button type="submit" style="background: #dc2626; color: white; padding: 0.875rem 2rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-check"></i> Cập nhật phòng
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Features
    const featuresContainer = document.getElementById('features-container');
    const addFeatureBtn = document.getElementById('add-feature-item');
    
    addFeatureBtn.addEventListener('click', function() {
        const newItem = document.createElement('div');
        newItem.className = 'feature-item';
        newItem.style.cssText = 'display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;';
        newItem.innerHTML = `
            <input type="text" name="features[]" class="feature-input"
                   placeholder="Ví dụ: View đẹp, Ban công riêng, Mini bar..."
                   style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
            <button type="button" class="remove-feature-item" 
                    style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-times"></i>
            </button>
        `;
        featuresContainer.appendChild(newItem);
        updateFeatureRemoveButtons();
    });
    
    featuresContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-feature-item')) {
            const item = e.target.closest('.feature-item');
            item.remove();
            updateFeatureRemoveButtons();
        }
    });
    
    function updateFeatureRemoveButtons() {
        const items = featuresContainer.querySelectorAll('.feature-item');
        items.forEach((item) => {
            const removeBtn = item.querySelector('.remove-feature-item');
            if (items.length === 1) {
                removeBtn.style.display = 'none';
            } else {
                removeBtn.style.display = 'block';
            }
        });
    }
    
    updateFeatureRemoveButtons();

    // Amenities
    const amenitiesContainer = document.getElementById('amenities-container');
    const addAmenityBtn = document.getElementById('add-amenity-item');
    
    addAmenityBtn.addEventListener('click', function() {
        const newItem = document.createElement('div');
        newItem.className = 'amenity-item';
        newItem.style.cssText = 'display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;';
        newItem.innerHTML = `
            <input type="text" name="amenities[]" class="amenity-input"
                   placeholder="Ví dụ: WiFi, TV, Điều hòa, Tủ lạnh..."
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

// Image Library Modal
function openImageLibrary(targetInputId) {
    const modal = document.getElementById('image-library-modal');
    const targetInput = document.getElementById(targetInputId);
    
    if (!modal || !targetInput) return;
    
    modal.style.display = 'block';
    modal.setAttribute('data-target', targetInputId);
    
    loadImageLibrary('hotels');
}

function closeImageLibrary() {
    const modal = document.getElementById('image-library-modal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function loadImageLibrary(type) {
    const imageGrid = document.getElementById('image-library-grid');
    if (!imageGrid) return;
    
    imageGrid.innerHTML = '<div style="text-align: center; padding: 2rem; color: #64748b;">Đang tải...</div>';
    
    fetch('<?php echo SITE_URL; ?>/admin/getImageLibrary?type=' + type)
        .then(response => response.json())
        .then(data => {
            imageGrid.innerHTML = '';
            
            const images = Array.isArray(data) ? data : (data.images || []);
            
            if (images.length === 0) {
                imageGrid.innerHTML = '<div style="text-align: center; padding: 2rem; color: #64748b;">Không có ảnh nào</div>';
                return;
            }
            
            images.forEach(image => {
                const imgUrl = image.fullUrl || image.url || image;
                const imgDiv = document.createElement('div');
                imgDiv.style.cssText = 'position: relative; border-radius: 8px; overflow: hidden; cursor: pointer; transition: transform 0.3s; border: 2px solid transparent;';
                imgDiv.onmouseover = function() { 
                    this.style.transform = 'scale(1.05)'; 
                    this.style.borderColor = '#dc2626';
                };
                imgDiv.onmouseout = function() { 
                    this.style.transform = 'scale(1)'; 
                    this.style.borderColor = 'transparent';
                };
                imgDiv.onclick = function() {
                    const targetInputId = document.getElementById('image-library-modal').getAttribute('data-target');
                    const targetInput = document.getElementById(targetInputId);
                    if (targetInput) {
                        targetInput.value = imgUrl;
                        closeImageLibrary();
                    }
                };
                imgDiv.innerHTML = `
                    <img src="${imgUrl}" 
                         alt="Image" 
                         style="width: 100%; height: 150px; object-fit: cover; display: block;"
                         onerror="this.parentElement.style.display='none';">
                `;
                imageGrid.appendChild(imgDiv);
            });
        })
        .catch(error => {
            console.error('Error loading image library:', error);
            imageGrid.innerHTML = '<div style="text-align: center; padding: 2rem; color: #dc2626;">Lỗi khi tải thư viện ảnh</div>';
        });
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    const modal = document.getElementById('image-library-modal');
    if (modal && e.target === modal) {
        closeImageLibrary();
    }
});
</script>

<!-- Image Library Modal -->
<div id="image-library-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.8); z-index: 10000; overflow-y: auto; padding: 2rem;">
    <div style="max-width: 1200px; margin: 0 auto; background: white; border-radius: 15px; padding: 2rem; position: relative;">
        <button onclick="closeImageLibrary()" style="position: absolute; top: 1rem; right: 1rem; background: #dc2626; color: white; border: none; width: 40px; height: 40px; border-radius: 50%; font-size: 1.25rem; cursor: pointer; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-times"></i>
        </button>
        <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem;">
            <i class="fas fa-images" style="color: #dc2626; margin-right: 0.5rem;"></i> Chọn ảnh từ thư viện
        </h3>
        <div id="image-library-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem;">
            <!-- Images will be loaded here -->
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

$page_title = 'Chỉnh sửa Phòng - ' . $hotel->name;
require_once APP_PATH . 'views/layouts/admin_header.php'; 
?>

<div style="max-width: 1200px; margin: 0 auto;">
    <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 2rem;">
            <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                <i class="fas fa-edit" style="color: #dc2626; margin-right: 0.5rem;"></i> Chỉnh sửa Phòng
            </h2>
            <p style="color: #64748b;">Khách sạn: <strong><?php echo htmlspecialchars($hotel->name); ?></strong> | Phòng: <strong><?php echo htmlspecialchars($room->name); ?></strong></p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo SITE_URL; ?>/admin/editRoom/<?php echo $hotel->id; ?>/<?php echo $room->id; ?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-tag" style="color: #dc2626; margin-right: 0.5rem;"></i> Tên phòng <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="name" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: Phòng Deluxe, Phòng Suite..."
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($room->name); ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-ruler-combined" style="color: #dc2626; margin-right: 0.5rem;"></i> Kích thước
                    </label>
                    <input type="text" name="size"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: 25m², 45m²..."
                           value="<?php echo isset($_POST['size']) ? htmlspecialchars($_POST['size']) : htmlspecialchars($room->size ?? ''); ?>">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-bed" style="color: #dc2626; margin-right: 0.5rem;"></i> Loại giường
                    </label>
                    <input type="text" name="bed_type"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: Giường đôi, Giường King..."
                           value="<?php echo isset($_POST['bed_type']) ? htmlspecialchars($_POST['bed_type']) : htmlspecialchars($room->bed_type ?? ''); ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-users" style="color: #dc2626; margin-right: 0.5rem;"></i> Số người tối đa
                    </label>
                    <input type="number" name="max_guests" min="1" max="10"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="2"
                           value="<?php echo isset($_POST['max_guests']) ? htmlspecialchars($_POST['max_guests']) : ($room->max_guests ?? 2); ?>">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-align-left" style="color: #dc2626; margin-right: 0.5rem;"></i> Mô tả
                </label>
                <textarea name="description" rows="3"
                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"
                          placeholder="Nhập mô tả về phòng"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : htmlspecialchars($room->description ?? ''); ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-money-bill-wave" style="color: #dc2626; margin-right: 0.5rem;"></i> Giá phòng/đêm <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="number" name="price" required min="0" step="0.01"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="0"
                           value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : $room->price; ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-tag" style="color: #dc2626; margin-right: 0.5rem;"></i> Giá khuyến mãi
                    </label>
                    <input type="number" name="discount_price" min="0" step="0.01"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="0"
                           value="<?php echo isset($_POST['discount_price']) ? htmlspecialchars($_POST['discount_price']) : ($room->discount_price ?? ''); ?>">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-image" style="color: #dc2626; margin-right: 0.5rem;"></i> URL hình ảnh
                </label>
                <div style="display: flex; gap: 0.5rem;">
                    <input type="text" name="image" id="main-image"
                           style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Nhập đường dẫn hình ảnh"
                           value="<?php echo isset($_POST['image']) ? htmlspecialchars($_POST['image']) : htmlspecialchars($room->image ?? ''); ?>">
                    <button type="button" onclick="openImageLibrary('main-image')"
                            style="background: #3b82f6; color: white; border: none; padding: 0.875rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-folder-open"></i> Chọn từ thư viện
                    </button>
                </div>
                <?php if (!empty($room->image)): 
                    $currentImageUrl = '';
                    if (strpos($room->image, 'http') === 0) {
                        $currentImageUrl = $room->image;
                    } elseif (strpos($room->image, 'public/') === 0) {
                        $currentImageUrl = SITE_URL . '/' . $room->image;
                    } elseif (strpos($room->image, 'images/') === 0) {
                        $currentImageUrl = SITE_URL . '/public/' . $room->image;
                    } else {
                        $currentImageUrl = SITE_URL . '/public/images/hotels/' . $room->image;
                    }
                ?>
                    <div style="margin-top: 0.5rem;">
                        <img src="<?php echo htmlspecialchars($currentImageUrl); ?>" 
                             alt="Current image" 
                             style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 1px solid #e2e8f0;"
                             onerror="this.style.display='none';">
                    </div>
                <?php endif; ?>
            </div>

            <!-- Features -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-list-check" style="color: #dc2626; margin-right: 0.5rem;"></i> Đặc điểm (Features)
                </label>
                <div id="features-container" style="margin-bottom: 0.75rem;">
                    <?php 
                    $existingFeatures = isset($_POST['features']) && is_array($_POST['features']) ? $_POST['features'] : $features;
                    if (empty($existingFeatures)) $existingFeatures = [''];
                    foreach ($existingFeatures as $feature): 
                    ?>
                    <div class="feature-item" style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;">
                        <input type="text" name="features[]" class="feature-input"
                               placeholder="Ví dụ: View đẹp, Ban công riêng, Mini bar..."
                               style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                               value="<?php echo htmlspecialchars($feature); ?>">
                        <button type="button" class="remove-feature-item" 
                                style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; <?php echo count($existingFeatures) <= 1 ? 'display: none;' : ''; ?>">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" id="add-feature-item" 
                        style="background: #10b981; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-plus"></i> Thêm đặc điểm
                </button>
            </div>

            <!-- Amenities -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-list-check" style="color: #dc2626; margin-right: 0.5rem;"></i> Tiện nghi (Amenities)
                </label>
                <div id="amenities-container" style="margin-bottom: 0.75rem;">
                    <?php 
                    $existingAmenities = isset($_POST['amenities']) && is_array($_POST['amenities']) ? $_POST['amenities'] : $amenities;
                    if (empty($existingAmenities)) $existingAmenities = [''];
                    foreach ($existingAmenities as $amenity): 
                    ?>
                    <div class="amenity-item" style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;">
                        <input type="text" name="amenities[]" class="amenity-input"
                               placeholder="Ví dụ: WiFi, TV, Điều hòa, Tủ lạnh..."
                               style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                               value="<?php echo htmlspecialchars($amenity); ?>">
                        <button type="button" class="remove-amenity-item" 
                                style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; <?php echo count($existingAmenities) <= 1 ? 'display: none;' : ''; ?>">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" id="add-amenity-item" 
                        style="background: #10b981; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-plus"></i> Thêm tiện nghi
                </button>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-toggle-on" style="color: #dc2626; margin-right: 0.5rem;"></i> Trạng thái <span style="color: #dc2626;">*</span>
                </label>
                <select name="status" required
                        style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                    <option value="active" <?php echo ((!isset($_POST['status']) && $room->status === 'active') || (isset($_POST['status']) && $_POST['status'] === 'active')) ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo ((!isset($_POST['status']) && $room->status === 'inactive') || (isset($_POST['status']) && $_POST['status'] === 'inactive')) ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: end;">
                <a href="<?php echo SITE_URL; ?>/admin/hotelRooms/<?php echo $hotel->id; ?>" style="background: #64748b; color: white; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-times"></i> Hủy
                </a>
                <button type="submit" style="background: #dc2626; color: white; padding: 0.875rem 2rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-check"></i> Cập nhật phòng
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Features
    const featuresContainer = document.getElementById('features-container');
    const addFeatureBtn = document.getElementById('add-feature-item');
    
    addFeatureBtn.addEventListener('click', function() {
        const newItem = document.createElement('div');
        newItem.className = 'feature-item';
        newItem.style.cssText = 'display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;';
        newItem.innerHTML = `
            <input type="text" name="features[]" class="feature-input"
                   placeholder="Ví dụ: View đẹp, Ban công riêng, Mini bar..."
                   style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
            <button type="button" class="remove-feature-item" 
                    style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-times"></i>
            </button>
        `;
        featuresContainer.appendChild(newItem);
        updateFeatureRemoveButtons();
    });
    
    featuresContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-feature-item')) {
            const item = e.target.closest('.feature-item');
            item.remove();
            updateFeatureRemoveButtons();
        }
    });
    
    function updateFeatureRemoveButtons() {
        const items = featuresContainer.querySelectorAll('.feature-item');
        items.forEach((item) => {
            const removeBtn = item.querySelector('.remove-feature-item');
            if (items.length === 1) {
                removeBtn.style.display = 'none';
            } else {
                removeBtn.style.display = 'block';
            }
        });
    }
    
    updateFeatureRemoveButtons();

    // Amenities
    const amenitiesContainer = document.getElementById('amenities-container');
    const addAmenityBtn = document.getElementById('add-amenity-item');
    
    addAmenityBtn.addEventListener('click', function() {
        const newItem = document.createElement('div');
        newItem.className = 'amenity-item';
        newItem.style.cssText = 'display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;';
        newItem.innerHTML = `
            <input type="text" name="amenities[]" class="amenity-input"
                   placeholder="Ví dụ: WiFi, TV, Điều hòa, Tủ lạnh..."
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

// Image Library Modal
function openImageLibrary(targetInputId) {
    const modal = document.getElementById('image-library-modal');
    const targetInput = document.getElementById(targetInputId);
    
    if (!modal || !targetInput) return;
    
    modal.style.display = 'block';
    modal.setAttribute('data-target', targetInputId);
    
    loadImageLibrary('hotels');
}

function closeImageLibrary() {
    const modal = document.getElementById('image-library-modal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function loadImageLibrary(type) {
    const imageGrid = document.getElementById('image-library-grid');
    if (!imageGrid) return;
    
    imageGrid.innerHTML = '<div style="text-align: center; padding: 2rem; color: #64748b;">Đang tải...</div>';
    
    fetch('<?php echo SITE_URL; ?>/admin/getImageLibrary?type=' + type)
        .then(response => response.json())
        .then(data => {
            imageGrid.innerHTML = '';
            
            const images = Array.isArray(data) ? data : (data.images || []);
            
            if (images.length === 0) {
                imageGrid.innerHTML = '<div style="text-align: center; padding: 2rem; color: #64748b;">Không có ảnh nào</div>';
                return;
            }
            
            images.forEach(image => {
                const imgUrl = image.fullUrl || image.url || image;
                const imgDiv = document.createElement('div');
                imgDiv.style.cssText = 'position: relative; border-radius: 8px; overflow: hidden; cursor: pointer; transition: transform 0.3s; border: 2px solid transparent;';
                imgDiv.onmouseover = function() { 
                    this.style.transform = 'scale(1.05)'; 
                    this.style.borderColor = '#dc2626';
                };
                imgDiv.onmouseout = function() { 
                    this.style.transform = 'scale(1)'; 
                    this.style.borderColor = 'transparent';
                };
                imgDiv.onclick = function() {
                    const targetInputId = document.getElementById('image-library-modal').getAttribute('data-target');
                    const targetInput = document.getElementById(targetInputId);
                    if (targetInput) {
                        targetInput.value = imgUrl;
                        closeImageLibrary();
                    }
                };
                imgDiv.innerHTML = `
                    <img src="${imgUrl}" 
                         alt="Image" 
                         style="width: 100%; height: 150px; object-fit: cover; display: block;"
                         onerror="this.parentElement.style.display='none';">
                `;
                imageGrid.appendChild(imgDiv);
            });
        })
        .catch(error => {
            console.error('Error loading image library:', error);
            imageGrid.innerHTML = '<div style="text-align: center; padding: 2rem; color: #dc2626;">Lỗi khi tải thư viện ảnh</div>';
        });
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    const modal = document.getElementById('image-library-modal');
    if (modal && e.target === modal) {
        closeImageLibrary();
    }
});
</script>

<!-- Image Library Modal -->
<div id="image-library-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.8); z-index: 10000; overflow-y: auto; padding: 2rem;">
    <div style="max-width: 1200px; margin: 0 auto; background: white; border-radius: 15px; padding: 2rem; position: relative;">
        <button onclick="closeImageLibrary()" style="position: absolute; top: 1rem; right: 1rem; background: #dc2626; color: white; border: none; width: 40px; height: 40px; border-radius: 50%; font-size: 1.25rem; cursor: pointer; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-times"></i>
        </button>
        <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem;">
            <i class="fas fa-images" style="color: #dc2626; margin-right: 0.5rem;"></i> Chọn ảnh từ thư viện
        </h3>
        <div id="image-library-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem;">
            <!-- Images will be loaded here -->
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

