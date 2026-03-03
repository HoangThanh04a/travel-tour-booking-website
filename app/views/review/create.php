<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Viết đánh giá mới</h1>
        <p>Chia sẻ trải nghiệm du lịch của bạn với cộng đồng</p>
    </div>
</section>

<!-- Create Review Form -->
<section style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto; background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <form id="review-form" enctype="multipart/form-data">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600;">
                        <i class="fas fa-map-marker-alt" style="color: #dc2626;"></i> Chọn điểm đến (tùy chọn)
                    </label>
                    <select name="destination_id" id="destination-id" 
                            style="width: 100%; padding: 0.875rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; cursor: pointer;">
                        <option value="">-- Không chọn điểm đến --</option>
                        <?php if (!empty($destinations)): ?>
                            <?php 
                            $completedIds = $completedDestinationIds ?? [];
                            foreach ($destinations as $dest): 
                                $canReview = in_array($dest->id, $completedIds);
                            ?>
                                <option value="<?php echo $dest->id; ?>" <?php echo !$canReview ? 'disabled' : ''; ?>>
                                    <?php echo htmlspecialchars($dest->name); ?>
                                    <?php if (!$canReview): ?>
                                        (Chưa hoàn thành tour)
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div id="destination-warning" style="display: none; margin-top: 0.5rem; padding: 0.75rem; background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 4px; color: #92400e; font-size: 0.875rem;">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Lưu ý:</strong> Bạn chỉ có thể đánh giá điểm đến này sau khi đã hoàn thành tour liên quan. Vui lòng đặt và hoàn thành tour trước khi đánh giá.
                    </div>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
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
                    <input type="hidden" name="rating" id="rating-value" value="" required>
                    <small id="rating-error" style="color: #dc2626; display: none;">Vui lòng chọn đánh giá sao</small>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: #1e293b; font-weight: 600;">
                        Tiêu đề (tùy chọn)
                    </label>
                    <input type="text" name="title" id="review-title" 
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
                              oninput="previewHashtags(this.value)"></textarea>
                    <!-- Hashtag Preview -->
                    <div id="hashtag-preview" style="margin-top: 0.5rem; min-height: 40px; padding: 0.5rem; background: #f8f9fa; border-radius: 8px; display: none;">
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
                    <div id="review-images-preview" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 0.5rem; margin-top: 0.5rem;"></div>
                </div>
                
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <a href="<?php echo SITE_URL; ?>/review" 
                       style="background: #f3f4f6; color: #1e293b; border: none; padding: 0.875rem 2rem; border-radius: 8px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block;">
                        Hủy
                    </a>
                    <button type="submit" 
                            style="background: #dc2626; color: white; border: none; padding: 0.875rem 2rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                        <i class="fas fa-paper-plane"></i> Đăng đánh giá
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
let selectedReviewImages = [];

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
    
    // Kiểm tra destination khi user chọn
    const destinationSelect = document.getElementById('destination-id');
    const destinationWarning = document.getElementById('destination-warning');
    const completedDestinationIds = <?php echo json_encode($completedDestinationIds ?? []); ?>;
    
    if (destinationSelect && destinationWarning) {
        destinationSelect.addEventListener('change', function() {
            const selectedId = this.value;
            if (selectedId && !completedDestinationIds.includes(parseInt(selectedId))) {
                destinationWarning.style.display = 'block';
            } else {
                destinationWarning.style.display = 'none';
            }
        });
    }
    
    // Form Submit
    document.getElementById('review-form').addEventListener('submit', function(e) {
        e.preventDefault();
        submitReview();
    });
});

function submitReview() {
    const rating = document.getElementById('rating-value').value;
    const destinationId = document.getElementById('destination-id').value;
    const title = document.getElementById('review-title').value;
    const content = document.getElementById('review-content').value.trim();
    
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
    if (destinationId) formData.append('destination_id', destinationId);
    formData.append('rating', rating);
    formData.append('title', title);
    formData.append('content', content);
    
    // Thêm images
    if (selectedReviewImages.length > 0) {
        for (let i = 0; i < selectedReviewImages.length; i++) {
            formData.append('images[]', selectedReviewImages[i]);
        }
    }
    
    // Disable submit button
    const submitBtn = document.querySelector('button[type="submit"]');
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
            window.location.href = '<?php echo SITE_URL; ?>/review';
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
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

