<?php 
$page_title = 'Tạo điểm đến mới';
require_once APP_PATH . 'views/layouts/admin_header.php'; 
?>

<div style="max-width: 1000px; margin: 0 auto;">
    <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 2rem;">
            <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                <i class="fas fa-map-marked-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Tạo điểm đến mới
            </h2>
            <p style="color: #64748b;">Thêm điểm đến du lịch mới vào hệ thống</p>
        </div>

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

        <form method="POST" action="<?php echo SITE_URL; ?>/admin/createDestination">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-map-pin" style="color: #dc2626; margin-right: 0.5rem;"></i> Chọn Tỉnh/Thành phố <span style="color: #dc2626;">*</span>
                </label>
                <select name="province" id="province-select" required
                        style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;">
                    <option value="">-- Đang tải danh sách tỉnh thành --</option>
                    <?php if (isset($_POST['province']) && !empty($_POST['province'])): ?>
                        <option value="<?php echo htmlspecialchars($_POST['province']); ?>" selected><?php echo htmlspecialchars($_POST['province']); ?></option>
                    <?php endif; ?>
                </select>
                <input type="hidden" name="name" id="name-hidden" required
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                <small style="color: #64748b; font-size: 0.875rem; display: block; margin-top: 0.25rem;">
                    <i class="fas fa-info-circle"></i> Chọn tỉnh/thành phố từ danh sách 63 tỉnh thành Việt Nam. Tên và địa điểm sẽ được tự động điền.
                </small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-align-left" style="color: #dc2626; margin-right: 0.5rem;"></i> Mô tả ngắn
                </label>
                <textarea name="description" rows="3" data-editor="ckeditor"
                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical; transition: border-color 0.3s;"
                          placeholder="Nhập mô tả ngắn về điểm đến"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-file-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Nội dung chi tiết
                </label>
                <textarea name="content" rows="8" data-editor="ckeditor"
                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical; transition: border-color 0.3s;"
                          placeholder="Nhập nội dung chi tiết về điểm đến"><?php echo isset($_POST['content']) ? htmlspecialchars($_POST['content']) : ''; ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-map-marker-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Địa điểm
                    </label>
                    <input type="text" name="location" id="location-input"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;"
                           placeholder="Sẽ được tự động điền khi chọn tỉnh/thành phố"
                           value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>"
                           readonly>
                    <small style="color: #64748b; font-size: 0.875rem; display: block; margin-top: 0.25rem;">
                        <i class="fas fa-info-circle"></i> Địa điểm sẽ được tự động điền từ tỉnh/thành phố đã chọn
                    </small>
                </div>

                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-globe-asia" style="color: #dc2626; margin-right: 0.5rem;"></i> Khu vực <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="region" required
                            style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;">
                        <option value="north" <?php echo (!isset($_POST['region']) || $_POST['region'] === 'north') ? 'selected' : ''; ?>>Miền Bắc</option>
                        <option value="central" <?php echo (isset($_POST['region']) && $_POST['region'] === 'central') ? 'selected' : ''; ?>>Miền Trung</option>
                        <option value="south" <?php echo (isset($_POST['region']) && $_POST['region'] === 'south') ? 'selected' : ''; ?>>Miền Nam</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-latitude" style="color: #dc2626; margin-right: 0.5rem;"></i> Vĩ độ (Latitude)
                    </label>
                    <input type="number" step="any" name="latitude"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;"
                           placeholder="Ví dụ: 11.9404"
                           value="<?php echo isset($_POST['latitude']) ? htmlspecialchars($_POST['latitude']) : ''; ?>">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-longitude" style="color: #dc2626; margin-right: 0.5rem;"></i> Kinh độ (Longitude)
                    </label>
                    <input type="number" step="any" name="longitude"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;"
                           placeholder="Ví dụ: 108.4583"
                           value="<?php echo isset($_POST['longitude']) ? htmlspecialchars($_POST['longitude']) : ''; ?>">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-image" style="color: #dc2626; margin-right: 0.5rem;"></i> URL hình ảnh chính
                </label>
                <div style="display: flex; gap: 0.5rem;">
                    <input type="text" name="image" id="main-image"
                           style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;"
                           placeholder="Nhập đường dẫn hình ảnh"
                           value="<?php echo isset($_POST['image']) ? htmlspecialchars($_POST['image']) : ''; ?>">
                    <button type="button" id="btn-select-main-image" 
                            style="background: #3b82f6; color: white; border: none; padding: 0.875rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.5rem;"
                            onclick="openImageLibrary('main-image')">
                        <i class="fas fa-folder-open"></i> Chọn từ thư viện
                    </button>
                </div>
            </div>

            <!-- Gallery Images -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-images" style="color: #dc2626; margin-right: 0.5rem;"></i> Thư viện ảnh (Gallery)
                </label>
                <small style="color: #64748b; font-size: 0.875rem; display: block; margin-bottom: 0.75rem;">
                    Thêm nhiều ảnh để hiển thị trong trang chi tiết. Mỗi ảnh trên một dòng.
                </small>
                <div id="gallery-container" style="margin-bottom: 0.75rem;">
                    <?php
                    $galleryItems = [];
                    if (isset($_POST['gallery']) && is_array($_POST['gallery'])) {
                        $galleryItems = $_POST['gallery'];
                    }
                    if (empty($galleryItems)) {
                        $galleryItems = [''];
                    }
                    foreach ($galleryItems as $index => $item):
                    ?>
                        <div class="gallery-item" style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;">
                            <input type="text" name="gallery[]" 
                                   class="gallery-input"
                                   placeholder="Nhập URL hình ảnh..."
                                   value="<?php echo htmlspecialchars($item); ?>"
                                   style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                            <button type="button" class="btn-select-gallery-image" 
                                    style="background: #3b82f6; color: white; border: none; padding: 0.875rem; border-radius: 8px; cursor: pointer; font-weight: 600;"
                                    onclick="openImageLibrary(this.previousElementSibling)"
                                    title="Chọn từ thư viện">
                                <i class="fas fa-folder-open"></i>
                            </button>
                            <button type="button" class="remove-gallery-item" 
                                    style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;"
                                    <?php echo count($galleryItems) === 1 ? 'style="display: none;"' : ''; ?>>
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

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-star" style="color: #dc2626; margin-right: 0.5rem;"></i> Đánh giá
                    </label>
                    <input type="number" step="0.1" min="0" max="5" name="rating"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;"
                           placeholder="Từ 0 đến 5"
                           value="<?php echo isset($_POST['rating']) ? htmlspecialchars($_POST['rating']) : '5.0'; ?>">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-toggle-on" style="color: #dc2626; margin-right: 0.5rem;"></i> Trạng thái <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="status" required
                            style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;">
                        <option value="active" <?php echo (!isset($_POST['status']) || $_POST['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (isset($_POST['status']) && $_POST['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <input type="checkbox" name="featured" value="1" <?php echo (isset($_POST['featured']) && $_POST['featured']) ? 'checked' : ''; ?> 
                           style="margin-right: 0.5rem;">
                    <i class="fas fa-star" style="color: #fbbf24; margin-right: 0.5rem;"></i> Đánh dấu nổi bật
                </label>
                <small style="color: #64748b; font-size: 0.875rem;">Điểm đến nổi bật sẽ được hiển thị ở trang chủ</small>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: end;">
                <a href="<?php echo SITE_URL; ?>/admin/destinations" style="background: #64748b; color: white; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-times"></i> Hủy
                </a>
                <button type="submit" style="background: #dc2626; color: white; padding: 0.875rem 2rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-check"></i> Tạo điểm đến
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const galleryContainer = document.getElementById('gallery-container');
    const addGalleryBtn = document.getElementById('add-gallery-item');
    
    // Thêm ảnh vào gallery
    addGalleryBtn.addEventListener('click', function() {
        const newItem = document.createElement('div');
        newItem.className = 'gallery-item';
        newItem.style.cssText = 'display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;';
            newItem.innerHTML = `
            <input type="text" name="gallery[]" 
                   class="gallery-input"
                   placeholder="Nhập URL hình ảnh..."
                   style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
            <button type="button" class="btn-select-gallery-image" 
                    style="background: #3b82f6; color: white; border: none; padding: 0.875rem; border-radius: 8px; cursor: pointer; font-weight: 600;"
                    onclick="openImageLibrary(this.previousElementSibling)"
                    title="Chọn từ thư viện">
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
    
    // Xóa ảnh khỏi gallery
    galleryContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-gallery-item')) {
            const item = e.target.closest('.gallery-item');
            item.remove();
            updateRemoveButtons();
        }
    });
    
    // Cập nhật trạng thái nút xóa (ẩn nút xóa nếu chỉ còn 1 item)
    function updateRemoveButtons() {
        const items = galleryContainer.querySelectorAll('.gallery-item');
        items.forEach((item, index) => {
            const removeBtn = item.querySelector('.remove-gallery-item');
            if (items.length === 1) {
                removeBtn.style.display = 'none';
            } else {
                removeBtn.style.display = 'block';
            }
        });
    }
    
    // Khởi tạo
    updateRemoveButtons();
});

// Image Library Modal
let currentImageInput = null;

function openImageLibrary(inputElement) {
    // Lưu input cần điền
    if (typeof inputElement === 'string') {
        currentImageInput = document.getElementById(inputElement);
    } else {
        currentImageInput = inputElement;
    }
    
    // Hiển thị modal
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
    
    fetch('<?php echo SITE_URL; ?>/admin/getImageLibrary?type=destinations')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.images.length > 0) {
                imageGrid.innerHTML = '';
                data.images.forEach(image => {
                    const imgDiv = document.createElement('div');
                    imgDiv.className = 'library-image-item';
                    imgDiv.style.cssText = 'position: relative; cursor: pointer; border-radius: 8px; overflow: hidden; border: 2px solid transparent; transition: all 0.3s;';
                    imgDiv.innerHTML = `
                        <img src="${image.fullUrl}" alt="${image.name}" 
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
                imageGrid.innerHTML = '<div style="padding: 3rem; text-align: center; color: #64748b;"><i class="fas fa-images" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i><p>Chưa có ảnh nào trong thư viện</p><p style="font-size: 0.875rem; margin-top: 0.5rem;">Hãy upload ảnh vào thư mục public/images/destinations/</p></div>';
            }
        })
        .catch(error => {
            imageGrid.innerHTML = '<div style="padding: 2rem; text-align: center; color: #dc2626;"><i class="fas fa-exclamation-circle"></i><p>Lỗi khi tải thư viện ảnh</p></div>';
            console.error('Error loading image library:', error);
        });
}

// Đóng modal khi click bên ngoài
document.addEventListener('click', function(e) {
    const modal = document.getElementById('image-library-modal');
    if (modal && e.target === modal) {
        closeImageLibrary();
    }
});

// Load 63 provinces from API
async function loadProvinces() {
    const provinceSelect = document.getElementById('province-select');
    if (!provinceSelect) return;
    
    try {
        const response = await fetch('https://provinces.open-api.vn/api/p/');
        if (!response.ok) {
            throw new Error('Failed to fetch provinces');
        }
        const provinces = await response.json();
        
        // Clear và thêm option mặc định
        provinceSelect.innerHTML = '<option value="">-- Chọn tỉnh/thành phố --</option>';
        
        // Get saved value
        const savedValue = '<?php echo isset($_POST['province']) ? htmlspecialchars($_POST['province']) : ''; ?>';
        
        // Add provinces
        provinces.forEach(province => {
            const option = document.createElement('option');
            const provinceName = province.name || province.code;
            option.value = provinceName;
            option.textContent = provinceName;
            
            // Select if matches saved value
            if (savedValue && savedValue === provinceName) {
                option.selected = true;
            }
            
            provinceSelect.appendChild(option);
        });
        
        // Restore selected value if exists
        if (savedValue) {
            provinceSelect.value = savedValue;
            updateNameAndLocation(savedValue);
        }
        
    } catch (error) {
        console.error('Error loading provinces:', error);
        provinceSelect.innerHTML = '<option value="">Lỗi tải dữ liệu. Vui lòng tải lại trang.</option>';
        
        // Fallback: thêm một số tỉnh thành phổ biến
        const fallbackProvinces = [
            'Hà Nội', 'Hồ Chí Minh', 'Đà Nẵng', 'Hải Phòng', 'Cần Thơ',
            'An Giang', 'Bà Rịa - Vũng Tàu', 'Bạc Liêu', 'Bắc Kạn', 'Bắc Giang',
            'Bắc Ninh', 'Bến Tre', 'Bình Dương', 'Bình Định', 'Bình Phước',
            'Bình Thuận', 'Cà Mau', 'Cao Bằng', 'Đắk Lắk', 'Đắk Nông',
            'Điện Biên', 'Đồng Nai', 'Đồng Tháp', 'Gia Lai', 'Hà Giang',
            'Hà Nam', 'Hà Tĩnh', 'Hải Dương', 'Hậu Giang', 'Hòa Bình',
            'Hưng Yên', 'Khánh Hòa', 'Kiên Giang', 'Kon Tum', 'Lai Châu',
            'Lâm Đồng', 'Lạng Sơn', 'Lào Cai', 'Long An', 'Nam Định',
            'Nghệ An', 'Ninh Bình', 'Ninh Thuận', 'Phú Thọ', 'Phú Yên',
            'Quảng Bình', 'Quảng Nam', 'Quảng Ngãi', 'Quảng Ninh', 'Quảng Trị',
            'Sóc Trăng', 'Sơn La', 'Tây Ninh', 'Thái Bình', 'Thái Nguyên',
            'Thanh Hóa', 'Thừa Thiên Huế', 'Tiền Giang', 'Trà Vinh', 'Tuyên Quang',
            'Vĩnh Long', 'Vĩnh Phúc', 'Yên Bái'
        ];
        
        fallbackProvinces.forEach(province => {
            const option = document.createElement('option');
            option.value = province;
            option.textContent = province;
            provinceSelect.appendChild(option);
        });
    }
}

// Update name and location when province is selected
function updateNameAndLocation(provinceName) {
    const nameInput = document.getElementById('name-hidden');
    const locationInput = document.getElementById('location-input');
    
    if (nameInput) {
        nameInput.value = provinceName;
    }
    if (locationInput) {
        locationInput.value = provinceName + ', Việt Nam';
    }
}

// Initialize provinces when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadProvinces();
    
    // Update name and location when province changes
    const provinceSelect = document.getElementById('province-select');
    if (provinceSelect) {
        provinceSelect.addEventListener('change', function() {
            if (this.value) {
                updateNameAndLocation(this.value);
            } else {
                const nameInput = document.getElementById('name-hidden');
                const locationInput = document.getElementById('location-input');
                if (nameInput) nameInput.value = '';
                if (locationInput) locationInput.value = '';
            }
        });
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
                <!-- Images will be loaded here -->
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

