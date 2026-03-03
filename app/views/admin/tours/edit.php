<?php 
$page_title = 'Chỉnh sửa Tour';
require_once APP_PATH . 'views/layouts/admin_header.php'; 

// Parse existing itinerary into days
$itineraryDays = [];
if (isset($_POST['itinerary_days']) && is_array($_POST['itinerary_days'])) {
    $itineraryDays = $_POST['itinerary_days'];
} elseif (!empty($tour->itinerary)) {
    // Giữ nguyên HTML để không mất định dạng
    $itineraryHtml = $tour->itinerary;
    
    // Try to parse existing itinerary - tìm các phần được đánh dấu bằng "Ngày X"
    // Pattern này sẽ match cả HTML tags và loại bỏ phần "Ngày X:" khỏi content
    if (preg_match_all('/<strong>Ngày\s*(\d+):<\/strong>\s*(.+?)(?=<strong>Ngày\s*\d+:|$)/is', $itineraryHtml, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $match) {
            $dayContent = trim($match[2]);
            // Loại bỏ các tag thừa ở đầu/cuối nhưng giữ nguyên định dạng bên trong
            $dayContent = preg_replace('/^(<p>|<\/p>|<br\s*\/?>)+/i', '', $dayContent);
            $dayContent = preg_replace('/(<p>|<\/p>|<br\s*\/?>)+$/i', '', $dayContent);
            // Loại bỏ phần "Ngày X:" nếu còn sót lại
            $dayContent = preg_replace('/^<strong>Ngày\s*\d+:<\/strong>\s*/i', '', $dayContent);
            $dayContent = preg_replace('/^Ngày\s*\d+:\s*/i', '', $dayContent);
            if (!empty($dayContent)) {
                $itineraryDays[] = $dayContent;
            }
        }
    } elseif (preg_match_all('/Ngày\s*(\d+)[:\-]?\s*(.+?)(?=Ngày\s*\d+|$)/is', $itineraryHtml, $matches, PREG_SET_ORDER)) {
        // Fallback: Parse không có HTML tags
        foreach ($matches as $match) {
            $dayContent = trim($match[2]);
            // Loại bỏ phần "Ngày X:" nếu còn sót lại
            $dayContent = preg_replace('/^Ngày\s*\d+:\s*/i', '', $dayContent);
            if (!empty($dayContent)) {
                $itineraryDays[] = $dayContent;
            }
        }
    } else {
        // Fallback: Nếu không tìm thấy pattern "Ngày X", thử split theo các tag HTML phổ biến
        // Nhưng giữ nguyên HTML
        $parts = preg_split('/(?=<h[1-6]|Ngày\s*\d+)/i', $itineraryHtml);
        $itineraryDays = array_filter(array_map('trim', $parts), function($part) {
            return !empty($part) && strlen(strip_tags($part)) > 0;
        });
    }
    
    // Nếu vẫn không có gì, thử lấy toàn bộ itinerary
    if (empty($itineraryDays) && !empty($itineraryHtml)) {
        $itineraryDays = [$itineraryHtml];
    }
}
if (empty($itineraryDays)) {
    $itineraryDays = [''];
}

// Parse existing includes
$selectedIncludes = [];
$customIncludes = '';
if (isset($_POST['includes_checkboxes']) && is_array($_POST['includes_checkboxes'])) {
    $selectedIncludes = $_POST['includes_checkboxes'];
}
if (isset($_POST['includes_custom'])) {
    $customIncludes = $_POST['includes_custom'];
} elseif (!empty($tour->includes)) {
    // Try to extract from existing includes
    $includesText = strip_tags($tour->includes);
    $commonIncludes = [
        'Buffet', 'Xe đưa đón miễn phí', 'Hướng dẫn viên', 'Bảo hiểm du lịch',
        'Vé tham quan', 'Nước uống', 'Bữa ăn', 'Khách sạn', 'Phòng nghỉ',
        'Bữa sáng', 'Bữa trưa', 'Bữa tối'
    ];
    foreach ($commonIncludes as $item) {
        if (stripos($includesText, $item) !== false) {
            $selectedIncludes[] = $item;
        }
    }
    // Extract custom text (remove common items)
    $customIncludes = $includesText;
    foreach ($commonIncludes as $item) {
        $customIncludes = str_ireplace($item, '', $customIncludes);
    }
    $customIncludes = trim(preg_replace('/[,\-•\*]+/', '', $customIncludes));
}

// Parse existing excludes
$selectedExcludes = [];
$customExcludes = '';
if (isset($_POST['excludes_checkboxes']) && is_array($_POST['excludes_checkboxes'])) {
    $selectedExcludes = $_POST['excludes_checkboxes'];
}
if (isset($_POST['excludes_custom'])) {
    $customExcludes = $_POST['excludes_custom'];
} elseif (!empty($tour->excludes)) {
    // Try to extract from existing excludes
    $excludesText = strip_tags($tour->excludes);
    $commonExcludes = [
        'Vé máy bay', 'Chi phí cá nhân', 'Thuế VAT', 'Tips', 'Đồ uống có cồn',
        'Bảo hiểm', 'Visa', 'Phí phát sinh', 'Đồ uống ngoài menu',
        'Chi phí vận chuyển ngoài tour', 'Dịch vụ spa/massage', 'Quà lưu niệm'
    ];
    foreach ($commonExcludes as $item) {
        if (stripos($excludesText, $item) !== false) {
            $selectedExcludes[] = $item;
        }
    }
    // Extract custom text (remove common items)
    $customExcludes = $excludesText;
    foreach ($commonExcludes as $item) {
        $customExcludes = str_ireplace($item, '', $customExcludes);
    }
    $customExcludes = trim(preg_replace('/[,\-•\*]+/', '', $customExcludes));
}
?>

<div style="max-width: 1200px; margin: 0 auto;">
    <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 2rem;">
            <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                <i class="fas fa-edit" style="color: #dc2626; margin-right: 0.5rem;"></i> Chỉnh sửa Tour
            </h2>
            <p style="color: #64748b;">Cập nhật thông tin tour: <strong><?php echo htmlspecialchars($tour->name); ?></strong></p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo SITE_URL; ?>/admin/editTour/<?php echo $tour->id; ?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-map-pin" style="color: #dc2626; margin-right: 0.5rem;"></i> Điểm đến (Tỉnh/Thành phố)
                    </label>
                    <select name="destination_province" id="destination-province" style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                        <option value="">-- Đang tải danh sách tỉnh thành --</option>
                        <?php 
                        // Lấy tên destination hiện tại của tour (đã được join trong getTourById)
                        $currentDestinationName = $tour->destination_name ?? '';
                        if (!empty($currentDestinationName)): ?>
                            <option value="<?php echo htmlspecialchars($currentDestinationName); ?>" selected><?php echo htmlspecialchars($currentDestinationName); ?></option>
                        <?php endif; ?>
                    </select>
                    <input type="hidden" name="destination_id" id="destination-id-hidden" value="<?php echo isset($_POST['destination_id']) ? htmlspecialchars($_POST['destination_id']) : ($tour->destination_id ?? ''); ?>">
                    <small style="color: #64748b; font-size: 0.875rem; display: block; margin-top: 0.25rem;">
                        <i class="fas fa-info-circle"></i> Chọn tỉnh/thành phố từ danh sách 63 tỉnh thành Việt Nam
                    </small>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-tag" style="color: #dc2626; margin-right: 0.5rem;"></i> Tên tour <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="name" required
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Nhập tên tour"
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($tour->name); ?>">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-link" style="color: #dc2626; margin-right: 0.5rem;"></i> Slug (URL)
                </label>
                <input type="text" name="slug"
                       style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                       placeholder="auto-generate từ tên"
                       value="<?php echo isset($_POST['slug']) ? htmlspecialchars($_POST['slug']) : htmlspecialchars($tour->slug ?? ''); ?>">
                <small style="color: #64748b; font-size: 0.875rem;">Để trống để tự động tạo từ tên</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-align-left" style="color: #dc2626; margin-right: 0.5rem;"></i> Mô tả ngắn
                </label>
                <textarea name="description" rows="3" data-editor="ckeditor"
                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"
                          placeholder="Nhập mô tả ngắn về tour"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : htmlspecialchars($tour->description ?? ''); ?></textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-file-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Nội dung chi tiết
                </label>
                <textarea name="content" rows="6" data-editor="ckeditor"
                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"
                          placeholder="Nhập nội dung chi tiết về tour"><?php echo isset($_POST['content']) ? htmlspecialchars($_POST['content']) : htmlspecialchars($tour->content ?? ''); ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-clock" style="color: #dc2626; margin-right: 0.5rem;"></i> Thời gian
                    </label>
                    <input type="text" name="duration" id="duration-input"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: 3 (tự động hiểu là 3 ngày 2 đêm)"
                           value="<?php echo isset($_POST['duration']) ? htmlspecialchars($_POST['duration']) : htmlspecialchars($tour->duration ?? ''); ?>"
                           onblur="formatDuration(this)">
                    <small style="color: #64748b; font-size: 0.875rem; display: block; margin-top: 0.25rem;">
                        <i class="fas fa-info-circle"></i> Chỉ cần nhập số (ví dụ: 3), hệ thống sẽ tự động format thành "3 ngày 2 đêm"
                    </small>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-money-bill-wave" style="color: #dc2626; margin-right: 0.5rem;"></i> Giá vé <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="number" name="price" required min="0" step="0.01"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="0"
                           value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : htmlspecialchars($tour->price ?? ''); ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-tag" style="color: #dc2626; margin-right: 0.5rem;"></i> Giá khuyến mãi
                    </label>
                    <input type="number" name="discount_price" min="0" step="0.01"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="0"
                           value="<?php echo isset($_POST['discount_price']) ? htmlspecialchars($_POST['discount_price']) : htmlspecialchars($tour->discount_price ?? ''); ?>">
                    <small style="color: #64748b; font-size: 0.875rem; display: block; margin-top: 0.25rem;">
                        <i class="fas fa-info-circle"></i> Giá vé trẻ em sẽ tự động = 70% giá vé người lớn
                    </small>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-map-marker-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Điểm khởi hành
                    </label>
                    <select name="departure_location" id="departure-location-select"
                            style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                        <option value="">-- Đang tải danh sách tỉnh thành --</option>
                        <?php 
                        $departureLocation = isset($_POST['departure_location']) ? $_POST['departure_location'] : ($tour->departure_location ?? '');
                        if (!empty($departureLocation)): ?>
                            <option value="<?php echo htmlspecialchars($departureLocation); ?>" selected><?php echo htmlspecialchars($departureLocation); ?></option>
                        <?php endif; ?>
                    </select>
                    <small style="color: #64748b; font-size: 0.875rem; display: block; margin-top: 0.25rem;">
                        <i class="fas fa-info-circle"></i> Chọn tỉnh/thành phố khởi hành từ danh sách 63 tỉnh thành Việt Nam
                    </small>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-users" style="color: #dc2626; margin-right: 0.5rem;"></i> Số người tối đa
                    </label>
                    <input type="number" name="max_people" min="1"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="20"
                           value="<?php echo isset($_POST['max_people']) ? htmlspecialchars($_POST['max_people']) : htmlspecialchars($tour->max_people ?? 20); ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-star" style="color: #dc2626; margin-right: 0.5rem;"></i> Đánh giá
                    </label>
                    <input type="number" step="0.1" min="0" max="5" name="rating"
                           style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="5.0"
                           value="<?php echo isset($_POST['rating']) ? htmlspecialchars($_POST['rating']) : htmlspecialchars($tour->rating ?? 5.0); ?>">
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
                           value="<?php echo isset($_POST['image']) ? htmlspecialchars($_POST['image']) : htmlspecialchars($tour->image ?? ''); ?>">
                    <button type="button" onclick="openImageLibrary('main-image')"
                            style="background: #3b82f6; color: white; border: none; padding: 0.875rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-folder-open"></i> Chọn từ thư viện
                    </button>
                </div>
            </div>

            <!-- Gallery Images -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-images" style="color: #dc2626; margin-right: 0.5rem;"></i> Thư viện ảnh (Gallery)
                </label>
                <div id="gallery-container" style="margin-bottom: 0.75rem;">
                    <?php
                    $galleryItems = [];
                    if (isset($_POST['gallery']) && is_array($_POST['gallery'])) {
                        $galleryItems = array_filter($_POST['gallery']);
                    } elseif (!empty($tour->gallery) && is_array($tour->gallery)) {
                        $galleryItems = $tour->gallery;
                    }
                    if (empty($galleryItems)) {
                        $galleryItems = [''];
                    }
                    foreach ($galleryItems as $index => $item):
                    ?>
                        <div class="gallery-item" style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;">
                            <input type="text" name="gallery[]" class="gallery-input"
                                   placeholder="Nhập URL hình ảnh..."
                                   value="<?php echo htmlspecialchars($item); ?>"
                                   style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                            <button type="button" class="btn-select-gallery-image" 
                                    style="background: #3b82f6; color: white; border: none; padding: 0.875rem; border-radius: 8px; cursor: pointer; font-weight: 600;"
                                    onclick="openImageLibrary(this.previousElementSibling)" title="Chọn từ thư viện">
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

            <!-- Itinerary Section - Day by Day -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-route" style="color: #dc2626; margin-right: 0.5rem;"></i> Lịch trình (Itinerary) - Theo từng ngày
                </label>
                <div id="itinerary_days_container" style="margin-bottom: 0.75rem;">
                    <?php foreach ($itineraryDays as $index => $day): ?>
                    <div class="itinerary-day-item" style="margin-bottom: 0.75rem; padding: 1rem; background: #f8f9fa; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <div style="display: flex; gap: 0.5rem; align-items: start;">
                            <div style="flex: 1;">
                                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #64748b; font-size: 0.875rem;">
                                    Ngày <?php echo $index + 1; ?>
                                </label>
                                <textarea name="itinerary_days[]" rows="3" data-editor="ckeditor"
                                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical; background: white;"
                                          placeholder="Nhập lịch trình cho ngày <?php echo $index + 1; ?>"><?php echo $day; ?></textarea>
                            </div>
                            <button type="button" class="remove-itinerary-day" 
                                    style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; margin-top: 1.75rem;"
                                    onclick="removeItineraryDay(this)" <?php echo count($itineraryDays) <= 1 ? 'style="display:none; background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; margin-top: 1.75rem;"' : ''; ?>>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" onclick="addItineraryDay()" 
                        style="background: #10b981; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-plus"></i> Thêm ngày
                </button>
            </div>

            <!-- Includes and Excludes Section -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-check-circle" style="color: #dc2626; margin-right: 0.5rem;"></i> Bao gồm (Includes)
                    </label>
                    
                    <!-- Common Includes Checkboxes -->
                    <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 0.75rem; border: 1px solid #e2e8f0;">
                        <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #64748b; font-size: 0.875rem;">
                            <i class="fas fa-list-check" style="margin-right: 0.5rem;"></i> Chọn các mục có sẵn:
                        </label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                            <?php 
                            $commonIncludes = [
                                'Buffet',
                                'Xe đưa đón miễn phí',
                                'Hướng dẫn viên',
                                'Bảo hiểm du lịch',
                                'Vé tham quan',
                                'Nước uống',
                                'Bữa ăn',
                                'Khách sạn',
                                'Phòng nghỉ',
                                'Bữa sáng',
                                'Bữa trưa',
                                'Bữa tối'
                            ];
                            foreach ($commonIncludes as $item): 
                            ?>
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.5rem; border-radius: 4px; transition: background 0.2s;" 
                                   onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='transparent'">
                                <input type="checkbox" name="includes_checkboxes[]" value="<?php echo htmlspecialchars($item); ?>"
                                       <?php echo in_array($item, $selectedIncludes) ? 'checked' : ''; ?>
                                       style="margin: 0; cursor: pointer;">
                                <span style="font-size: 0.875rem; color: #1e293b;"><?php echo htmlspecialchars($item); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Custom Includes Textarea -->
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #64748b; font-size: 0.875rem;">
                        <i class="fas fa-edit" style="margin-right: 0.5rem;"></i> Ghi thêm (tùy chọn):
                    </label>
                    <textarea name="includes_custom" rows="3" data-editor="ckeditor"
                              style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"
                              placeholder="Nhập thêm những gì bao gồm trong tour (nếu có)"><?php echo htmlspecialchars($customIncludes); ?></textarea>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-times-circle" style="color: #dc2626; margin-right: 0.5rem;"></i> Không bao gồm (Excludes)
                    </label>
                    
                    <!-- Common Excludes Checkboxes -->
                    <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 0.75rem; border: 1px solid #e2e8f0;">
                        <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #64748b; font-size: 0.875rem;">
                            <i class="fas fa-list-check" style="margin-right: 0.5rem;"></i> Chọn các mục có sẵn:
                        </label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                            <?php 
                            $commonExcludes = [
                                'Vé máy bay',
                                'Chi phí cá nhân',
                                'Thuế VAT',
                                'Tips',
                                'Đồ uống có cồn',
                                'Bảo hiểm',
                                'Visa',
                                'Phí phát sinh',
                                'Đồ uống ngoài menu',
                                'Chi phí vận chuyển ngoài tour',
                                'Dịch vụ spa/massage',
                                'Quà lưu niệm'
                            ];
                            foreach ($commonExcludes as $item): 
                            ?>
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.5rem; border-radius: 4px; transition: background 0.2s;" 
                                   onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='transparent'">
                                <input type="checkbox" name="excludes_checkboxes[]" value="<?php echo htmlspecialchars($item); ?>"
                                       <?php echo in_array($item, $selectedExcludes) ? 'checked' : ''; ?>
                                       style="margin: 0; cursor: pointer;">
                                <span style="font-size: 0.875rem; color: #1e293b;"><?php echo htmlspecialchars($item); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Custom Excludes Textarea -->
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #64748b; font-size: 0.875rem;">
                        <i class="fas fa-edit" style="margin-right: 0.5rem;"></i> Ghi thêm (tùy chọn):
                    </label>
                    <textarea name="excludes_custom" rows="3" data-editor="ckeditor"
                              style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"
                              placeholder="Nhập thêm những gì không bao gồm trong tour (nếu có)"><?php echo htmlspecialchars($customExcludes); ?></textarea>
                </div>
            </div>

            <!-- Departure Type Section -->
            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 12px; margin-bottom: 1.5rem; border: 2px solid #e2e8f0;">
                <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">
                    <i class="fas fa-calendar-alt" style="color: #dc2626; margin-right: 0.5rem;"></i> Loại ngày khởi hành
                </h3>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1e293b;">
                        Chọn loại tour <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="departure_type" id="departure_type" required
                            style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; background: white;"
                            onchange="toggleDepartureTypeFields()">
                        <option value="flexible" <?php echo ((isset($_POST['departure_type']) && $_POST['departure_type'] === 'flexible') || (!isset($_POST['departure_type']) && ($tour->departure_type ?? 'flexible') === 'flexible')) ? 'selected' : ''; ?>>
                            Tour riêng (Giờ linh hoạt - User tự chọn ngày)
                        </option>
                        <option value="fixed" <?php echo ((isset($_POST['departure_type']) && $_POST['departure_type'] === 'fixed') || (!isset($_POST['departure_type']) && ($tour->departure_type ?? 'flexible') === 'fixed')) ? 'selected' : ''; ?>>
                            Tour ghép đoàn (Giờ cố định - Admin định sẵn ngày)
                        </option>
                    </select>
                </div>

                <!-- Fixed Departure Dates -->
                <div id="fixed_departure_section" style="display: <?php echo ((isset($_POST['departure_type']) && $_POST['departure_type'] === 'fixed') || (!isset($_POST['departure_type']) && ($tour->departure_type ?? 'flexible') === 'fixed')) ? 'block' : 'none'; ?>;">
                    <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-calendar-check" style="color: #dc2626; margin-right: 0.5rem;"></i> Các ngày khởi hành cố định <span style="color: #dc2626;">*</span>
                    </label>
                    <div id="fixed_dates_container" style="margin-bottom: 0.75rem;">
                        <?php 
                        $fixedDates = [];
                        if (isset($_POST['fixed_departure_dates']) && is_array($_POST['fixed_departure_dates'])) {
                            $fixedDates = array_filter($_POST['fixed_departure_dates']);
                        } elseif (!empty($tour->fixed_departure_dates)) {
                            $fixedDates = json_decode($tour->fixed_departure_dates, true);
                            if (!is_array($fixedDates)) $fixedDates = [];
                        }
                        $fixedDates = array_filter($fixedDates);
                        if (empty($fixedDates)) $fixedDates = [''];
                        foreach ($fixedDates as $date): 
                        ?>
                        <div class="fixed-date-item" style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;">
                            <input type="date" name="fixed_departure_dates[]" 
                                   value="<?php echo htmlspecialchars($date); ?>"
                                   style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; background: white;">
                            <button type="button" class="remove-fixed-date" 
                                    style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;"
                                    onclick="removeFixedDate(this)" <?php echo count($fixedDates) <= 1 ? 'style="display:none;"' : ''; ?>>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addFixedDate()" 
                            style="background: #10b981; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-plus"></i> Thêm ngày
                    </button>
                    <small style="display: block; color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">
                        User chỉ có thể chọn một trong các ngày bạn định sẵn ở đây
                    </small>
                </div>

                <!-- Flexible Dates -->
                <div id="flexible_departure_section" style="display: <?php echo ((isset($_POST['departure_type']) && $_POST['departure_type'] === 'flexible') || (!isset($_POST['departure_type']) && ($tour->departure_type ?? 'flexible') === 'flexible')) ? 'block' : 'none'; ?>;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                                <i class="fas fa-calendar-plus" style="color: #dc2626; margin-right: 0.5rem;"></i> Ngày bắt đầu phục vụ
                            </label>
                            <input type="date" name="flexible_start_date" id="flexible_start_date"
                                   value="<?php echo isset($_POST['flexible_start_date']) ? htmlspecialchars($_POST['flexible_start_date']) : htmlspecialchars($tour->flexible_start_date ?? ''); ?>"
                                   style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #dc2626; border-radius: 8px; font-size: 1rem; background: white; font-weight: 600; color: #1e293b;"
                                   onchange="validateDateRange()"
                                   required>
                            <small id="start_date_error" style="display: none; color: #dc2626; font-size: 0.875rem; margin-top: 0.25rem;"></small>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                                <i class="fas fa-calendar-minus" style="color: #dc2626; margin-right: 0.5rem;"></i> Ngày kết thúc phục vụ
                            </label>
                            <input type="date" name="flexible_end_date" id="flexible_end_date"
                                   value="<?php echo isset($_POST['flexible_end_date']) ? htmlspecialchars($_POST['flexible_end_date']) : htmlspecialchars($tour->flexible_end_date ?? ''); ?>"
                                   style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #dc2626; border-radius: 8px; font-size: 1rem; background: white; font-weight: 600; color: #1e293b;"
                                   onchange="validateDateRange()"
                                   required>
                            <small id="end_date_error" style="display: none; color: #dc2626; font-size: 0.875rem; margin-top: 0.25rem;"></small>
                        </div>
                    </div>
                    
                    <div>
                        <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1e293b;">
                            <i class="fas fa-ban" style="color: #dc2626; margin-right: 0.5rem;"></i> Các ngày không phục vụ (ngày lễ, ngày nghỉ)
                        </label>
                        <div id="excluded_dates_container" style="margin-bottom: 0.75rem;">
                            <?php 
                            $excludedDates = [];
                            if (isset($_POST['flexible_excluded_dates']) && is_array($_POST['flexible_excluded_dates'])) {
                                $excludedDates = array_filter($_POST['flexible_excluded_dates']);
                            } elseif (!empty($tour->flexible_excluded_dates)) {
                                $excludedDates = json_decode($tour->flexible_excluded_dates, true);
                                if (!is_array($excludedDates)) $excludedDates = [];
                            }
                            $excludedDates = array_filter($excludedDates);
                            if (empty($excludedDates)) $excludedDates = [''];
                            foreach ($excludedDates as $date): 
                            ?>
                            <div class="excluded-date-item" style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;">
                                <input type="date" name="flexible_excluded_dates[]" 
                                       value="<?php echo htmlspecialchars($date); ?>"
                                       style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; background: white;">
                                <button type="button" class="remove-excluded-date" 
                                        style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;"
                                        onclick="removeExcludedDate(this)" <?php echo count($excludedDates) <= 1 ? 'style="display:none;"' : ''; ?>>
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" onclick="addExcludedDate()" 
                                style="background: #10b981; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-plus"></i> Thêm ngày không phục vụ
                        </button>
                        <small style="display: block; color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">
                            User không thể chọn các ngày này khi đặt tour
                        </small>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-toggle-on" style="color: #dc2626; margin-right: 0.5rem;"></i> Trạng thái <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="status" required
                            style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                        <option value="active" <?php echo ((isset($_POST['status']) && $_POST['status'] === 'active') || (!isset($_POST['status']) && $tour->status === 'active')) ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ((isset($_POST['status']) && $_POST['status'] === 'inactive') || (!isset($_POST['status']) && $tour->status === 'inactive')) ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                        <input type="checkbox" name="featured" value="1" <?php echo ((isset($_POST['featured']) && $_POST['featured']) || (!isset($_POST['featured']) && $tour->featured)) ? 'checked' : ''; ?> 
                               style="margin-right: 0.5rem;">
                        <i class="fas fa-star" style="color: #fbbf24; margin-right: 0.5rem;"></i> Đánh dấu nổi bật
                    </label>
                    <small style="color: #64748b; font-size: 0.875rem;">Tour nổi bật sẽ được hiển thị ở trang chủ</small>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: end;">
                <a href="<?php echo SITE_URL; ?>/admin/tours" style="background: #64748b; color: white; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-times"></i> Hủy
                </a>
                <button type="submit" style="background: #dc2626; color: white; padding: 0.875rem 2rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-save"></i> Lưu thay đổi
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
});

// Departure Type Functions
function toggleDepartureTypeFields() {
    const departureType = document.getElementById('departure_type').value;
    const fixedSection = document.getElementById('fixed_departure_section');
    const flexibleSection = document.getElementById('flexible_departure_section');
    
    if (departureType === 'fixed') {
        fixedSection.style.display = 'block';
        flexibleSection.style.display = 'none';
    } else {
        fixedSection.style.display = 'none';
        flexibleSection.style.display = 'block';
    }
}

function addFixedDate() {
    const container = document.getElementById('fixed_dates_container');
    const newItem = document.createElement('div');
    newItem.className = 'fixed-date-item';
    newItem.style.cssText = 'display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;';
    newItem.innerHTML = `
        <input type="date" name="fixed_departure_dates[]" 
               style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; background: white;">
        <button type="button" class="remove-fixed-date" 
                style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;"
                onclick="removeFixedDate(this)">
            <i class="fas fa-times"></i>
        </button>
    `;
    container.appendChild(newItem);
    updateFixedDateRemoveButtons();
}

function removeFixedDate(button) {
    button.closest('.fixed-date-item').remove();
    updateFixedDateRemoveButtons();
}

function updateFixedDateRemoveButtons() {
    const items = document.querySelectorAll('.fixed-date-item');
    items.forEach((item) => {
        const removeBtn = item.querySelector('.remove-fixed-date');
        if (items.length === 1) {
            removeBtn.style.display = 'none';
        } else {
            removeBtn.style.display = 'block';
        }
    });
}

function addExcludedDate() {
    const container = document.getElementById('excluded_dates_container');
    const newItem = document.createElement('div');
    newItem.className = 'excluded-date-item';
    newItem.style.cssText = 'display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center;';
    newItem.innerHTML = `
        <input type="date" name="flexible_excluded_dates[]" 
               style="flex: 1; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; background: white;">
        <button type="button" class="remove-excluded-date" 
                style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;"
                onclick="removeExcludedDate(this)">
            <i class="fas fa-times"></i>
        </button>
    `;
    container.appendChild(newItem);
    updateExcludedDateRemoveButtons();
}

function removeExcludedDate(button) {
    button.closest('.excluded-date-item').remove();
    updateExcludedDateRemoveButtons();
}

function updateExcludedDateRemoveButtons() {
    const items = document.querySelectorAll('.excluded-date-item');
    items.forEach((item) => {
        const removeBtn = item.querySelector('.remove-excluded-date');
        if (items.length === 1) {
            removeBtn.style.display = 'none';
        } else {
            removeBtn.style.display = 'block';
        }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateFixedDateRemoveButtons();
    updateExcludedDateRemoveButtons();
    updateItineraryDayRemoveButtons();
    
    // Set min date to today for start date
    const startDateInput = document.getElementById('flexible_start_date');
    const endDateInput = document.getElementById('flexible_end_date');
    if (startDateInput) {
        const today = new Date().toISOString().split('T')[0];
        startDateInput.setAttribute('min', today);
    }
    if (endDateInput && startDateInput) {
        startDateInput.addEventListener('change', function() {
            if (this.value) {
                endDateInput.setAttribute('min', this.value);
            }
        });
    }
    
    // Validate on form submit
    const form = document.querySelector('form[action*="editTour"]');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!validateDateRange()) {
                e.preventDefault();
                return false;
            }
        });
    }
});

// Date Range Validation Function
function validateDateRange() {
    const startDateInput = document.getElementById('flexible_start_date');
    const endDateInput = document.getElementById('flexible_end_date');
    const startError = document.getElementById('start_date_error');
    const endError = document.getElementById('end_date_error');
    
    let isValid = true;
    
    // Reset errors
    if (startError) {
        startError.style.display = 'none';
        startError.textContent = '';
    }
    if (endError) {
        endError.style.display = 'none';
        endError.textContent = '';
    }
    
    // Reset input styles
    if (startDateInput) {
        startDateInput.style.borderColor = '#dc2626';
    }
    if (endDateInput) {
        endDateInput.style.borderColor = '#dc2626';
    }
    
    // Only validate if flexible departure type is selected
    const departureType = document.getElementById('departure_type');
    if (departureType && departureType.value !== 'flexible') {
        return true; // Skip validation for fixed dates
    }
    
    if (startDateInput && endDateInput) {
        const startDate = startDateInput.value;
        const endDate = endDateInput.value;
        
        if (startDate && endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            
            if (start > end) {
                isValid = false;
                if (endError) {
                    endError.textContent = 'Ngày kết thúc phải sau ngày bắt đầu!';
                    endError.style.display = 'block';
                }
                if (endDateInput) {
                    endDateInput.style.borderColor = '#dc2626';
                    endDateInput.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.1)';
                }
            } else {
                // Valid range - highlight with green
                if (startDateInput) {
                    startDateInput.style.borderColor = '#10b981';
                    startDateInput.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
                }
                if (endDateInput) {
                    endDateInput.style.borderColor = '#10b981';
                    endDateInput.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
                }
            }
        } else if (startDate && !endDate) {
            if (endError) {
                endError.textContent = 'Vui lòng chọn ngày kết thúc!';
                endError.style.display = 'block';
            }
            isValid = false;
        } else if (!startDate && endDate) {
            if (startError) {
                startError.textContent = 'Vui lòng chọn ngày bắt đầu!';
                startError.style.display = 'block';
            }
            isValid = false;
        }
    }
    
    return isValid;
}

// Itinerary Day Functions
function addItineraryDay() {
    const container = document.getElementById('itinerary_days_container');
    const items = container.querySelectorAll('.itinerary-day-item');
    const dayNumber = items.length + 1;
    
    const newItem = document.createElement('div');
    newItem.className = 'itinerary-day-item';
    newItem.style.cssText = 'margin-bottom: 0.75rem; padding: 1rem; background: #f8f9fa; border-radius: 8px; border: 1px solid #e2e8f0;';
    newItem.innerHTML = `
        <div style="display: flex; gap: 0.5rem; align-items: start;">
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #64748b; font-size: 0.875rem;">
                    Ngày ${dayNumber}
                </label>
                <textarea name="itinerary_days[]" rows="3" data-editor="ckeditor"
                          style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical; background: white;"
                          placeholder="Nhập lịch trình cho ngày ${dayNumber}"></textarea>
            </div>
            <button type="button" class="remove-itinerary-day" 
                    style="background: #dc2626; color: white; border: none; padding: 0.875rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; margin-top: 1.75rem;"
                    onclick="removeItineraryDay(this)">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    container.appendChild(newItem);
    updateItineraryDayRemoveButtons();
    
    // Initialize ClassicEditor for the new textarea
    const textarea = newItem.querySelector('textarea[data-editor="ckeditor"]');
    if (textarea && typeof ClassicEditor !== 'undefined') {
        // Đảm bảo textarea chưa được khởi tạo
        if (textarea.dataset.editorInitialized !== 'true') {
            ClassicEditor
                .create(textarea, {
                    toolbar: [
                        'heading', '|',
                        'bold', 'italic', 'underline', 'link', '|',
                        'bulletedList', 'numberedList', 'blockQuote', '|',
                        'insertTable', 'undo', 'redo'
                    ],
                    table: {
                        contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
                    }
                })
                .then(function(editor) {
                    textarea.dataset.editorInitialized = 'true';
                    
                    // Sync liên tục khi có thay đổi
                    editor.model.document.on('change:data', function() {
                        textarea.value = editor.getData();
                    });
                    
                    // Sync ngay khi editor sẵn sàng
                    textarea.value = editor.getData();
                })
                .catch(function(error) {
                    console.error('CKEditor initialization error:', error);
                });
        }
    }
}

function removeItineraryDay(button) {
    button.closest('.itinerary-day-item').remove();
    updateItineraryDayRemoveButtons();
    // Renumber days
    const container = document.getElementById('itinerary_days_container');
    const items = container.querySelectorAll('.itinerary-day-item');
    items.forEach((item, index) => {
        const label = item.querySelector('label');
        if (label) {
            label.textContent = `Ngày ${index + 1}`;
        }
        const textarea = item.querySelector('textarea');
        if (textarea) {
            textarea.setAttribute('placeholder', `Nhập lịch trình cho ngày ${index + 1}`);
        }
    });
}

function updateItineraryDayRemoveButtons() {
    const items = document.querySelectorAll('.itinerary-day-item');
    items.forEach((item) => {
        const removeBtn = item.querySelector('.remove-itinerary-day');
        if (items.length === 1) {
            removeBtn.style.display = 'none';
        } else {
            removeBtn.style.display = 'block';
        }
    });
}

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
    
    fetch('<?php echo SITE_URL; ?>/admin/getImageLibrary?type=tours')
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
                imageGrid.innerHTML = '<div style="padding: 3rem; text-align: center; color: #64748b;"><i class="fas fa-images" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i><p>Chưa có ảnh nào trong thư viện</p><p style="font-size: 0.875rem; margin-top: 0.5rem;">Hãy upload ảnh vào thư mục public/images/tours/</p></div>';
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

<script>
// Tự động format thời gian: nếu nhập số (ví dụ: 3) thì tự động thành "3 ngày 2 đêm"
function formatDuration(input) {
    let value = input.value.trim();
    
    // Nếu đã có format đầy đủ (có "đêm") thì không cần format lại
    if (value.includes('đêm')) {
        return;
    }
    
    // Nếu đã có "ngày" thì format từ "X ngày" thành "X ngày Y đêm"
    const matchWithNgay = value.match(/(\d+)\s*ngày/i);
    if (matchWithNgay) {
        const days = parseInt(matchWithNgay[1]);
        if (days > 0) {
            const nights = days - 1;
            if (nights > 0) {
                input.value = days + ' ngày ' + nights + ' đêm';
            } else {
                input.value = days + ' ngày';
            }
        }
        return;
    }
    
    // Nếu chỉ là số thuần túy (ví dụ: 3)
    const matchNumber = value.match(/^(\d+)$/);
    if (matchNumber) {
        const days = parseInt(matchNumber[1]);
        if (days > 0) {
            const nights = days - 1;
            if (nights > 0) {
                input.value = days + ' ngày ' + nights + ' đêm';
            } else {
                input.value = days + ' ngày';
            }
        }
    }
}

// Format khi submit form
document.querySelector('form').addEventListener('submit', function(e) {
    const durationInput = document.getElementById('duration-input');
    if (durationInput) {
        formatDuration(durationInput);
    }
});

// Load 63 provinces for departure location from API
async function loadDepartureProvinces() {
    const departureSelect = document.getElementById('departure-location-select');
    if (!departureSelect) return;
    
    try {
        const response = await fetch('https://provinces.open-api.vn/api/p/');
        if (!response.ok) {
            throw new Error('Failed to fetch provinces');
        }
        const provinces = await response.json();
        
        // Clear và thêm option mặc định
        departureSelect.innerHTML = '<option value="">-- Chọn tỉnh/thành phố khởi hành --</option>';
        
        // Get saved value
        const savedValue = '<?php 
        $departureLocation = isset($_POST['departure_location']) ? $_POST['departure_location'] : ($tour->departure_location ?? '');
        echo htmlspecialchars($departureLocation); 
        ?>';
        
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
            
            departureSelect.appendChild(option);
        });
        
        // Restore selected value if exists
        if (savedValue) {
            departureSelect.value = savedValue;
        }
        
    } catch (error) {
        console.error('Error loading departure provinces:', error);
        departureSelect.innerHTML = '<option value="">Lỗi tải dữ liệu. Vui lòng tải lại trang.</option>';
        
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
            departureSelect.appendChild(option);
        });
    }
}

// Load 63 provinces for destination from API
async function loadDestinationProvinces() {
    const destinationSelect = document.getElementById('destination-province');
    if (!destinationSelect) return;
    
    try {
        const response = await fetch('https://provinces.open-api.vn/api/p/');
        if (!response.ok) {
            throw new Error('Failed to fetch provinces');
        }
        const provinces = await response.json();
        
        // Clear và thêm option mặc định
        destinationSelect.innerHTML = '<option value="">-- Chọn tỉnh/thành phố --</option>';
        
        // Get saved value
        const savedValue = '<?php echo htmlspecialchars($tour->destination_name ?? ''); ?>';
        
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
            
            destinationSelect.appendChild(option);
        });
        
        // Restore selected value if exists
        if (savedValue) {
            destinationSelect.value = savedValue;
        }
        
    } catch (error) {
        console.error('Error loading destination provinces:', error);
        destinationSelect.innerHTML = '<option value="">Lỗi tải dữ liệu. Vui lòng tải lại trang.</option>';
        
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
            destinationSelect.appendChild(option);
        });
    }
}

// Load provinces when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadDepartureProvinces();
    loadDestinationProvinces();
    
    // Update hidden destination_id when province changes
    const destinationSelect = document.getElementById('destination-province');
    if (destinationSelect) {
        destinationSelect.addEventListener('change', function() {
            // For now, we'll use the province name as the destination
            // You can modify this to create/find destination in database if needed
            const hiddenInput = document.getElementById('destination-id-hidden');
            if (hiddenInput) {
                // Set province name as destination identifier
                hiddenInput.value = this.value;
            }
        });
    }
});
</script>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

