<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Chỉnh sửa đánh giá</h1>
        <p>Cập nhật bài đánh giá của bạn</p>
    </div>
</section>

<!-- Edit Review Form -->
<section style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto; background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <form id="review-form" enctype="multipart/form-data">
                <input type="hidden" name="review_id" id="review-id" value="<?php echo $review->id; ?>">
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600;">
                        <i class="fas fa-map-marker-alt" style="color: #dc2626;"></i> Chọn điểm đến (tùy chọn)
                    </label>
                    <select name="destination_id" id="destination-id" 
                            style="width: 100%; padding: 0.875rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; cursor: pointer;">
                        <option value="">-- Không chọn điểm đến --</option>
                        <?php if (!empty($destinations)): ?>
                            <?php foreach ($destinations as $dest): ?>
                                <option value="<?php echo $dest->id; ?>" <?php echo $review->destination_id == $dest->id ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($dest->name); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600;">
                        Đánh giá sao <span style="color: #dc2626;">*</span>
                    </label>
                    <div id="rating-stars" style="display: flex; gap: 0.5rem;">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="<?php echo ($i <= ($review->rating ?? 0)) ? 'fas' : 'far'; ?> fa-star rating-star" 
                               data-rating="<?php echo $i; ?>"
                               style="font-size: 2rem; color: <?php echo ($i <= ($review->rating ?? 0)) ? '#fbbf24' : '#d1d5db'; ?>; cursor: pointer; transition: color 0.2s;"></i>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="rating" id="rating-value" value="<?php echo $review->rating ?? ''; ?>" required>
                    <small id="rating-error" style="color: #dc2626; display: none;">Vui lòng chọn đánh giá sao</small>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600;">
                        Tiêu đề (tùy chọn)
                    </label>
                    <input type="text" name="title" id="review-title" 
                           value="<?php echo htmlspecialchars($review->title ?? ''); ?>"
                           style="width: 100%; padding: 0.875rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;"
                           placeholder="Ví dụ: Trải nghiệm tuyệt vời tại Đà Lạt!">
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600;">
                        Nội dung đánh giá <span style="color: #dc2626;">*</span>
                        <small style="color: #64748b; font-weight: normal; margin-left: 0.5rem;">
                            <i class="fas fa-hashtag"></i> Sử dụng # để tạo hashtag (ví dụ: #ĐàLạt #DuLịch)
                        </small>
                    </label>
                    <textarea name="content" id="review-content" rows="6" required
                              style="width: 100%; padding: 0.875rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; font-family: inherit; resize: vertical;"
                              placeholder="Chia sẻ trải nghiệm của bạn... Bạn có thể sử dụng hashtag như #ĐàLạt #DuLịch"
                              oninput="previewHashtags(this.value)"><?php echo htmlspecialchars($review->content ?? ''); ?></textarea>
                    <!-- Hashtag Preview -->
                    <div id="hashtag-preview" style="margin-top: 0.5rem; min-height: 40px; padding: 0.5rem; background: #f8f9fa; border-radius: 8px;">
                        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                            <span style="color: #64748b; font-size: 0.875rem; font-weight: 600; margin-right: 0.5rem;">
                                <i class="fas fa-hashtag"></i> Hashtag:
                            </span>
                            <div id="hashtag-tags" style="display: flex; flex-wrap: wrap; gap: 0.5rem;"></div>
                        </div>
                    </div>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600;">
                        <i class="fas fa-images"></i> Hình ảnh (tối đa 10 ảnh, mỗi ảnh < 5MB)
                    </label>
                    <input type="file" name="images[]" id="review-images" multiple accept="image/*" 
                           style="width: 100%; padding: 0.875rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; cursor: pointer;"
                           onchange="previewReviewImages(this)">
                    
                    <!-- Hiển thị ảnh cũ -->
                    <?php if (!empty($review->images) && is_array($review->images)): ?>
                        <div id="existing-images" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 0.5rem; margin-top: 0.5rem;">
                            <?php foreach ($review->images as $index => $img): 
                                $imgUrl = '';
                                if (strpos($img, 'http') === 0) {
                                    $imgUrl = $img;
                                } elseif (strpos($img, 'public/') === 0) {
                                    $imgUrl = SITE_URL . '/' . $img;
                                } elseif (strpos($img, 'images/') === 0) {
                                    $imgUrl = SITE_URL . '/public/' . $img;
                                } else {
                                    $imgUrl = SITE_URL . '/public/' . $img;
                                }
                            ?>
                                <div class="existing-image-item" style="position: relative; width: 100px; height: 100px; border-radius: 8px; overflow: hidden; border: 2px solid #e2e8f0;">
                                    <img src="<?php echo htmlspecialchars($imgUrl); ?>" 
                                         style="width: 100%; height: 100%; object-fit: cover;"
                                         onerror="this.parentElement.style.display='none';">
                                    <button type="button" onclick="removeExistingImage(<?php echo $index; ?>)" 
                                            class="remove-image-btn"
                                            style="position: absolute; top: 5px; right: 5px; background: rgba(220, 38, 38, 0.9); color: white; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; font-size: 0.75rem;">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <input type="hidden" name="keep_images[]" value="<?php echo htmlspecialchars($img); ?>" class="keep-image-input">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Preview ảnh mới -->
                    <div id="review-images-preview" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 0.5rem; margin-top: 0.5rem;"></div>
                </div>
                
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <a href="<?php echo SITE_URL; ?>/review" 
                       style="background: #f3f4f6; color: #1e293b; border: none; padding: 0.875rem 2rem; border-radius: 8px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block;">
                        Hủy
                    </a>
                    <button type="submit" 
                            style="background: #dc2626; color: white; border: none; padding: 0.875rem 2rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                        <i class="fas fa-save"></i> Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
let selectedReviewImages = [];
let existingImages = <?php echo json_encode($review->images ?? []); ?>;

function removeExistingImage(index) {
    const item = document.querySelectorAll('.existing-image-item')[index];
    if (item) {
        item.querySelector('.keep-image-input').remove();
        item.remove();
        existingImages.splice(index, 1);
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
                        <button type="button" onclick="removeNewImage(${selectedReviewImages.length - 1})" 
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

function removeNewImage(index) {
    selectedReviewImages.splice(index, 1);
    const input = document.getElementById('review-images');
    const dt = new DataTransfer();
    
    for (let i = 0; i < selectedReviewImages.length; i++) {
        dt.items.add(selectedReviewImages[i]);
    }
    input.files = dt.files;
    
    previewReviewImages(input);
}

// Hashtag Preview
function previewHashtags(content) {
    const previewDiv = document.getElementById('hashtag-preview');
    const tagsDiv = document.getElementById('hashtag-tags');
    
    if (!content) {
        previewDiv.style.display = 'none';
        return;
    }
    
    // Extract hashtags using regex (hỗ trợ tiếng Việt)
    // Pattern: # theo sau là chữ cái, số, dấu gạch dưới (hỗ trợ Unicode)
    let hashtagRegex;
    try {
        hashtagRegex = /#[\p{L}\p{N}_]+/gu;
        if (!hashtagRegex.test('#test')) {
            throw new Error('Not supported');
        }
        hashtagRegex = /#[\p{L}\p{N}_]+/gu;
    } catch(e) {
        // Fallback: dùng pattern đơn giản hơn (vẫn hỗ trợ tiếng Việt)
        hashtagRegex = /#[\w\u0080-\uFFFF]+/g;
    }
    const hashtags = content.match(hashtagRegex);
    
    if (hashtags && hashtags.length > 0) {
        // Remove duplicates
        const uniqueHashtags = [...new Set(hashtags)];
        
        tagsDiv.innerHTML = '';
        uniqueHashtags.forEach(tag => {
            const tagSpan = document.createElement('span');
            tagSpan.className = 'hashtag-tag';
            tagSpan.style.cssText = 'background: #f1f5f9; color: #475569; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;';
            tagSpan.innerHTML = `<i class="fas fa-hashtag" style="font-size: 0.625rem;"></i>${tag.substring(1)}`;
            tagsDiv.appendChild(tagSpan);
        });
        
        previewDiv.style.display = 'block';
    } else {
        previewDiv.style.display = 'none';
    }
}

// Rating Stars
document.addEventListener('DOMContentLoaded', function() {
    // Preview hashtags from existing content on load
    const contentTextarea = document.getElementById('review-content');
    if (contentTextarea && contentTextarea.value) {
        previewHashtags(contentTextarea.value);
    }
    const stars = document.querySelectorAll('.rating-star');
    const ratingValue = document.getElementById('rating-value');
    const currentRating = parseInt(ratingValue.value) || 0;
    
    stars.forEach((star, index) => {
        if (index < currentRating) {
            star.classList.remove('far');
            star.classList.add('fas', 'active');
            star.style.color = '#fbbf24';
        }
    });
    
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = parseInt(this.dataset.rating);
            ratingValue.value = rating;
            
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.remove('far');
                    s.classList.add('fas', 'active');
                    s.style.color = '#fbbf24';
                } else {
                    s.classList.remove('fas', 'active');
                    s.classList.add('far');
                    s.style.color = '#d1d5db';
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
    
    // Form Submit
    document.getElementById('review-form').addEventListener('submit', function(e) {
        e.preventDefault();
        submitReview();
    });
});

function submitReview() {
    const reviewIdEl = document.getElementById('review-id');
    const reviewId = reviewIdEl ? reviewIdEl.value : null;
    const rating = document.getElementById('rating-value').value;
    const title = document.getElementById('review-title').value;
    const content = document.getElementById('review-content').value.trim();
    
    console.log('Review ID:', reviewId);
    console.log('Rating:', rating);
    console.log('Title:', title);
    console.log('Content:', content);
    
    if (!reviewId) {
        console.error('Review ID element:', reviewIdEl);
        alert('Review ID không hợp lệ. Vui lòng reload trang và thử lại.');
        return;
    }
    
    if (!rating) {
        document.getElementById('rating-error').style.display = 'block';
        return;
    }
    
    if (!content) {
        alert('Vui lòng nhập nội dung đánh giá');
        return;
    }
    
    // Tạo FormData
    const formData = new FormData();
    
    // Đảm bảo review_id được thêm vào (quan trọng nhất)
    if (!reviewId) {
        alert('Không tìm thấy Review ID. Vui lòng reload trang và thử lại.');
        return;
    }
    
    formData.append('review_id', reviewId);
    formData.append('rating', rating || '');
    formData.append('title', title || '');
    formData.append('content', content);
    
    // Thêm destination_id nếu có
    const destinationId = document.getElementById('destination-id');
    if (destinationId && destinationId.value) {
        formData.append('destination_id', destinationId.value);
    }
    
    // Thêm ảnh cũ còn giữ lại
    const keepImages = [];
    document.querySelectorAll('.keep-image-input').forEach(input => {
        if (input && input.value) {
            keepImages.push(input.value);
        }
    });
    if (keepImages.length > 0) {
        formData.append('keep_images', JSON.stringify(keepImages));
    }
    
    // Thêm ảnh mới
    if (selectedReviewImages && selectedReviewImages.length > 0) {
        for (let i = 0; i < selectedReviewImages.length; i++) {
            formData.append('images[]', selectedReviewImages[i]);
        }
    }
    
    // Debug: Log FormData contents
    console.log('FormData contents:');
    for (let pair of formData.entries()) {
        console.log(pair[0] + ': ' + (pair[1] instanceof File ? pair[1].name : pair[1]));
    }
    
    // Disable submit button
    const submitBtn = document.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang lưu...';
    
    fetch('<?php echo SITE_URL; ?>/reviewapi/update', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert(data.message || 'Đánh giá đã được cập nhật!');
            window.location.href = '<?php echo SITE_URL; ?>/review';
        } else {
            console.error('Error response:', data);
            alert(data.message || 'Có lỗi xảy ra, vui lòng thử lại');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra, vui lòng thử lại. Chi tiết: ' + error.message);
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
}
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

