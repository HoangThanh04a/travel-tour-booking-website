<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
    <section class="page-header" data-aos="fade-down">
        <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div data-aos="fade-right" data-aos-delay="100">
            <h1>Đánh giá từ cộng đồng</h1>
            <p>Chia sẻ trải nghiệm du lịch của bạn với mọi người</p>
            </div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?php echo SITE_URL; ?>/review/create" 
                   style="background: #dc2626; color: white; padding: 0.875rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: background 0.3s;"
                   onmouseover="this.style.background='#b91c1c';"
                   onmouseout="this.style.background='#dc2626';">
                    <i class="fas fa-plus"></i> Đăng bài mới
                </a>
            <?php endif; ?>
        </div>
        </div>
    </section>

    <!-- Reviews Section -->
<section class="reviews" style="padding: 60px 0; background: #f8f9fa;">
        <div class="container">
        <!-- Filter Section -->
        <div class="filter-section" data-aos="fade-up" style="background: white; border-radius: 15px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; justify-content: space-between;">
                <div class="filter-tabs" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <button class="filter-tab <?php echo $currentFilter === 'all' ? 'active' : ''; ?>" 
                            data-filter="all" 
                            style="padding: 0.5rem 1rem; border: 2px solid #e2e8f0; background: <?php echo $currentFilter === 'all' ? '#dc2626' : 'white'; ?>; color: <?php echo $currentFilter === 'all' ? 'white' : '#1e293b'; ?>; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                        Tất cả
                    </button>
                    <button class="filter-tab <?php echo $currentFilter === 'recent' ? 'active' : ''; ?>" 
                            data-filter="recent"
                            style="padding: 0.5rem 1rem; border: 2px solid #e2e8f0; background: <?php echo $currentFilter === 'recent' ? '#dc2626' : 'white'; ?>; color: <?php echo $currentFilter === 'recent' ? 'white' : '#1e293b'; ?>; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                        Gần đây
                    </button>
                    <button class="filter-tab <?php echo $currentFilter === 'popular' ? 'active' : ''; ?>" 
                            data-filter="popular"
                            style="padding: 0.5rem 1rem; border: 2px solid #e2e8f0; background: <?php echo $currentFilter === 'popular' ? '#dc2626' : 'white'; ?>; color: <?php echo $currentFilter === 'popular' ? 'white' : '#1e293b'; ?>; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                        Phổ biến
                    </button>
                    <button class="filter-tab <?php echo $currentFilter === 'highly_rated' ? 'active' : ''; ?>" 
                            data-filter="highly_rated"
                            style="padding: 0.5rem 1rem; border: 2px solid #e2e8f0; background: <?php echo $currentFilter === 'highly_rated' ? '#dc2626' : 'white'; ?>; color: <?php echo $currentFilter === 'highly_rated' ? 'white' : '#1e293b'; ?>; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                        Đánh giá cao
                    </button>
                    <button class="filter-tab <?php echo $currentFilter === 'with_images' ? 'active' : ''; ?>" 
                            data-filter="with_images"
                            style="padding: 0.5rem 1rem; border: 2px solid #e2e8f0; background: <?php echo $currentFilter === 'with_images' ? '#dc2626' : 'white'; ?>; color: <?php echo $currentFilter === 'with_images' ? 'white' : '#1e293b'; ?>; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                        Có hình ảnh
                    </button>
                </div>
                <div class="filter-search" style="display: flex; gap: 0.5rem;">
                    <input type="text" id="search-reviews" placeholder="Tìm kiếm đánh giá..." 
                           style="padding: 0.5rem 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem; width: 200px;">
                    <select id="sort-reviews" style="padding: 0.5rem 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem; cursor: pointer;">
                        <option value="latest" <?php echo $currentSort === 'latest' ? 'selected' : ''; ?>>Mới nhất</option>
                        <option value="oldest" <?php echo $currentSort === 'oldest' ? 'selected' : ''; ?>>Cũ nhất</option>
                        <option value="highly_rated" <?php echo $currentSort === 'highly_rated' ? 'selected' : ''; ?>>Đánh giá cao nhất</option>
                        <option value="most_liked" <?php echo $currentSort === 'most_liked' ? 'selected' : ''; ?>>Nhiều lượt thích nhất</option>
                    </select>
                </div>
            </div>
            </div>

        <!-- Reviews Grid -->
        <div class="reviews-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 2rem;">
            <?php if (!empty($reviews)): ?>
                <?php $reviewIndex = 0; foreach ($reviews as $review): $reviewIndex++; ?>
                    <?php
                    // Xử lý avatar
                    $avatarUrl = '';
                    if (!empty($review->user_avatar)) {
                        if (strpos($review->user_avatar, 'http') === 0) {
                            $avatarUrl = $review->user_avatar;
                        } elseif (strpos($review->user_avatar, 'public/') === 0) {
                            $avatarUrl = SITE_URL . '/' . $review->user_avatar;
                        } elseif (strpos($review->user_avatar, 'images/') === 0) {
                            $avatarUrl = SITE_URL . '/public/' . $review->user_avatar;
                        } else {
                            $avatarUrl = SITE_URL . '/public/images/users/' . $review->user_avatar;
                        }
                    } else {
                        $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($review->user_name ?? 'User') . '&size=200&background=dc2626&color=fff';
                    }
                    
                    // Tính thời gian đã đăng
                    $createdAt = new DateTime($review->created_at);
                    $now = new DateTime();
                    $diff = $now->diff($createdAt);
                    $timeAgo = '';
                    if ($diff->days > 30) {
                        $timeAgo = round($diff->days / 30) . ' tháng trước';
                    } elseif ($diff->days > 0) {
                        $timeAgo = $diff->days . ' ngày trước';
                    } elseif ($diff->h > 0) {
                        $timeAgo = $diff->h . ' giờ trước';
                    } else {
                        $timeAgo = $diff->i > 0 ? $diff->i . ' phút trước' : 'Vừa xong';
                    }
                    
                    // Lấy images
                    $reviewImages = is_array($review->images) ? $review->images : [];
                    $likesCount = $review->likes_count ?? $review->likes ?? 0;
                    $commentsCount = $review->comments_count ?? 0;
                    $userLiked = $review->user_liked ?? false;
                    ?>
                    <div class="review-card" data-aos="fade-up" data-aos-delay="<?php echo ($reviewIndex % 3) * 100; ?>" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; position: relative;" 
                         onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.15)';" 
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)';">
                        
                        <!-- Action Menu (3 dots) - Chỉ hiển thị cho chủ bài post -->
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $review->user_id): ?>
                            <div class="review-actions-menu" style="position: absolute; top: 1rem; right: 1rem; z-index: 10;">
                                <button onclick="toggleReviewMenu(<?php echo $review->id; ?>)" 
                                        style="background: rgba(255,255,255,0.9); border: none; color: #64748b; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"
                                        onmouseover="this.style.background='white'; this.style.color='#1e293b';"
                                        onmouseout="this.style.background='rgba(255,255,255,0.9)'; this.style.color='#64748b';">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <div id="review-menu-<?php echo $review->id; ?>" class="review-menu-dropdown" style="display: none; position: absolute; top: 100%; right: 0; margin-top: 0.5rem; background: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); min-width: 150px; overflow: hidden; z-index: 20;">
                                    <button onclick="editReview(<?php echo $review->id; ?>); toggleReviewMenu(<?php echo $review->id; ?>);" 
                                            style="width: 100%; padding: 0.75rem 1rem; background: none; border: none; color: #1e293b; text-align: left; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; transition: background 0.2s;"
                                            onmouseover="this.style.background='#f3f4f6';"
                                            onmouseout="this.style.background='white';">
                                        <i class="fas fa-edit" style="color: #64748b;"></i>
                                        <span>Sửa</span>
                                    </button>
                                    <button onclick="deleteReviewConfirm(<?php echo $review->id; ?>); toggleReviewMenu(<?php echo $review->id; ?>);" 
                                            style="width: 100%; padding: 0.75rem 1rem; background: none; border: none; color: #dc2626; text-align: left; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; transition: background 0.2s; border-top: 1px solid #e2e8f0;"
                                            onmouseover="this.style.background='#fee2e2';"
                                            onmouseout="this.style.background='white';">
                                        <i class="fas fa-trash"></i>
                                        <span>Xóa</span>
                                    </button>
                        </div>
                    </div>
                        <?php endif; ?>
                        
                        <!-- Review Header -->
                        <div class="review-header" style="padding: 1.5rem; display: flex; gap: 1rem; align-items: flex-start;">
                            <div class="review-avatar" style="width: 50px; height: 50px; border-radius: 50%; overflow: hidden; flex-shrink: 0;">
                                <img src="<?php echo htmlspecialchars($avatarUrl); ?>" 
                                     alt="<?php echo htmlspecialchars($review->user_name); ?>"
                                     style="width: 100%; height: 100%; object-fit: cover;"
                                     onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($review->user_name ?? 'User'); ?>&size=200&background=dc2626&color=fff';">
                    </div>
                            <div class="review-user" style="flex: 1; min-width: 0;">
                                <h4 style="color: #1e293b; font-weight: 700; margin: 0 0 0.25rem 0; font-size: 1rem;">
                                    <?php echo htmlspecialchars($review->user_name ?? 'Người dùng'); ?>
                                </h4>
                                <?php if (!empty($review->destination_name)): ?>
                                    <p style="color: #64748b; font-size: 0.875rem; margin: 0 0 0.25rem 0; display: flex; align-items: center; gap: 0.25rem;">
                                        <i class="fas fa-map-marker-alt" style="color: #dc2626; font-size: 0.75rem;"></i>
                                        <a href="<?php echo !empty($review->destination_slug) ? SITE_URL . '/explore/' . $review->destination_slug : '#'; ?>" 
                                           style="color: #64748b; text-decoration: none;">
                                            <?php echo htmlspecialchars($review->destination_name); ?>
                                        </a>
                                    </p>
                                <?php endif; ?>
                                <p class="review-time" style="color: #94a3b8; font-size: 0.75rem; margin: 0; display: flex; align-items: center; gap: 0.25rem;">
                                    <i class="far fa-clock" style="font-size: 0.75rem;"></i>
                                    <?php echo $timeAgo; ?>
                                </p>
                        </div>
                            <?php if (!empty($review->rating)): ?>
                                <div class="review-rating" style="display: flex; gap: 0.25rem; flex-shrink: 0;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="<?php echo $i <= $review->rating ? 'fas' : 'far'; ?> fa-star" 
                                           style="color: <?php echo $i <= $review->rating ? '#fbbf24' : '#d1d5db'; ?>; font-size: 0.875rem;"></i>
                                    <?php endfor; ?>
                        </div>
                            <?php endif; ?>
                    </div>
                        
                        <!-- Review Images Gallery -->
                        <?php if (!empty($reviewImages)): ?>
                            <div class="review-images" style="position: relative; height: 300px; overflow: hidden;">
                                <?php 
                                $firstImage = $reviewImages[0];
                                // Xử lý đường dẫn ảnh
                                $firstImageUrl = '';
                                if (!empty($firstImage)) {
                                    if (strpos($firstImage, 'http') === 0) {
                                        $firstImageUrl = $firstImage;
                                    } elseif (strpos($firstImage, 'public/') === 0) {
                                        $firstImageUrl = SITE_URL . '/' . $firstImage;
                                    } elseif (strpos($firstImage, 'images/') === 0) {
                                        $firstImageUrl = SITE_URL . '/public/' . $firstImage;
                                    } else {
                                        $firstImageUrl = SITE_URL . '/public/' . $firstImage;
                                    }
                                }
                                ?>
                                <img src="<?php echo htmlspecialchars($firstImageUrl); ?>" 
                                     alt="Review Image"
                                     style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;"
                                     onclick="openImageModal(<?php echo htmlspecialchars(json_encode($reviewImages)); ?>, 0)"
                                     onerror="this.parentElement.style.display='none';">
                                <?php if (count($reviewImages) > 1): ?>
                                    <div style="position: absolute; bottom: 10px; right: 10px; background: rgba(0,0,0,0.7); color: white; padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.875rem; font-weight: 600;">
                                        +<?php echo count($reviewImages) - 1; ?> ảnh nữa
                </div>
                                <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Review Content -->
                        <div class="review-content" style="padding: 1.5rem;">
                            <?php 
                            // Extract hashtags từ nội dung (hỗ trợ tiếng Việt)
                            // Pattern: # theo sau là chữ cái, số, dấu gạch dưới hoặc ký tự tiếng Việt
                            preg_match_all('/#[\p{L}\p{N}_]+/u', $review->content, $matches);
                            $hashtags = !empty($matches[0]) ? array_unique($matches[0]) : [];
                            
                            // Loại bỏ hashtag khỏi nội dung để hiển thị
                            $displayContent = $review->content;
                            if (!empty($hashtags)) {
                                foreach ($hashtags as $tag) {
                                    // Thay thế hashtag và khoảng trắng theo sau (nếu có)
                                    $displayContent = preg_replace('/' . preg_quote($tag, '/') . '\s*/u', '', $displayContent);
                                }
                                // Làm sạch khoảng trắng thừa (nhiều khoảng trắng thành 1)
                                $displayContent = preg_replace('/\s+/u', ' ', $displayContent);
                                $displayContent = trim($displayContent);
                            }
                            ?>
                            
                            <?php if (!empty($review->title)): ?>
                                <h5 style="color: #1e293b; font-weight: 700; margin: 0 0 0.75rem 0; font-size: 1.125rem;">
                                    <?php echo htmlspecialchars($review->title); ?>
                                </h5>
                            <?php endif; ?>
                            <p style="color: #64748b; line-height: 1.6; margin: 0 0 1rem 0; font-size: 0.9375rem;">
                                <?php 
                                $contentPreview = mb_substr($displayContent, 0, 200);
                                echo nl2br(htmlspecialchars($contentPreview)); 
                                ?>
                                <?php if (mb_strlen($displayContent) > 200): ?>
                                    <span style="color: #dc2626; cursor: pointer;" onclick="this.parentElement.innerHTML='<?php echo htmlspecialchars(addslashes(nl2br($displayContent))); ?>'">
                                        ... Xem thêm
                                    </span>
                                <?php endif; ?>
                            </p>
                            
                            <!-- Hashtags (extract from content) -->
                            <?php if (!empty($hashtags)): ?>
                                <div class="review-tags" style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;">
                                    <?php foreach (array_slice($hashtags, 0, 10) as $tag): 
                                        // Lấy phần text sau dấu #
                                        $tagText = mb_substr($tag, 1);
                                    ?>
                                        <span class="tag" 
                                              style="background: #f1f5f9; color: #475569; padding: 0.375rem 0.875rem; border-radius: 20px; font-size: 0.8125rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.375rem; transition: all 0.2s; cursor: default;"
                                              onmouseover="this.style.background='#e2e8f0'; this.style.transform='translateY(-1px)';"
                                              onmouseout="this.style.background='#f1f5f9'; this.style.transform='translateY(0)';">
                                            <i class="fas fa-hashtag" style="font-size: 0.625rem; color: #64748b;"></i>
                                            <span><?php echo htmlspecialchars($tagText); ?></span>
                                        </span>
                                    <?php endforeach; ?>
                                    <?php if (count($hashtags) > 10): ?>
                                        <span style="color: #94a3b8; font-size: 0.75rem; padding: 0.375rem 0.875rem;">
                                            +<?php echo count($hashtags) - 10; ?> nữa
                                        </span>
                                    <?php endif; ?>
                        </div>
                            <?php endif; ?>
                            
                            <!-- Review Meta (Like, Comment, Share) -->
                            <div class="review-meta" style="display: flex; gap: 1.5rem; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                <button class="like-btn" 
                                        data-review-id="<?php echo $review->id; ?>"
                                        style="background: none; border: none; color: <?php echo $userLiked ? '#dc2626' : '#64748b'; ?>; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; font-weight: 600; transition: color 0.3s;"
                                        onclick="toggleLike(<?php echo $review->id; ?>, this)"
                                        onmouseover="if (<?php echo $likesCount; ?> > 0) this.title='Xem danh sách người đã thích';"
                                        onmouseout="this.title='';">
                                    <i class="<?php echo $userLiked ? 'fas' : 'far'; ?> fa-heart" style="font-size: 1.125rem;"></i>
                                    <span class="likes-count" 
                                          style="cursor: <?php echo $likesCount > 0 ? 'pointer' : 'default'; ?>;"
                                          onclick="<?php echo $likesCount > 0 ? "event.stopPropagation(); showLikedUsersModal({$review->id});" : ''; ?>"><?php echo $likesCount; ?></span>
                                </button>
                                <button class="comment-btn" 
                                        data-review-id="<?php echo $review->id; ?>"
                                        onclick="showCommentsModal(<?php echo $review->id; ?>)"
                                        style="background: none; border: none; color: #64748b; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; font-weight: 600; transition: color 0.3s;"
                                        onmouseover="this.style.color='#dc2626';"
                                        onmouseout="this.style.color='#64748b';">
                                    <i class="far fa-comment" style="font-size: 1.125rem;"></i>
                                    <span><?php echo $commentsCount; ?></span>
                                </button>
                                <button class="share-btn" 
                                        data-review-id="<?php echo $review->id; ?>"
                                        onclick="shareReview(<?php echo $review->id; ?>, '<?php echo htmlspecialchars(addslashes($review->title ?? '')); ?>')"
                                        style="background: none; border: none; color: #64748b; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; font-weight: 600; transition: color 0.3s;"
                                        onmouseover="this.style.color='#dc2626';"
                                        onmouseout="this.style.color='#64748b';">
                                    <i class="far fa-share-square" style="font-size: 1.125rem;"></i>
                                    <span>Chia sẻ</span>
                                </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <i class="fas fa-inbox" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                    <h3 style="color: #64748b; margin: 0 0 0.5rem 0;">Chưa có đánh giá nào</h3>
                    <p style="color: #94a3b8; margin: 0;">Hãy là người đầu tiên chia sẻ trải nghiệm của bạn!</p>
                        </div>
            <?php endif; ?>
                        </div>

            <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination" style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 3rem;">
                <?php if ($currentPage > 1): ?>
                    <a href="?filter=<?php echo $currentFilter; ?>&sort=<?php echo $currentSort; ?>&page=<?php echo $currentPage - 1; ?>" 
                       style="padding: 0.75rem 1rem; background: white; color: #1e293b; border: 2px solid #e2e8f0; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s;"
                       onmouseover="this.style.borderColor='#dc2626'; this.style.color='#dc2626';"
                       onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#1e293b';">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>
                
                <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
                    <a href="?filter=<?php echo $currentFilter; ?>&sort=<?php echo $currentSort; ?>&page=<?php echo $i; ?>" 
                       style="padding: 0.75rem 1rem; background: <?php echo $i === $currentPage ? '#dc2626' : 'white'; ?>; color: <?php echo $i === $currentPage ? 'white' : '#1e293b'; ?>; border: 2px solid <?php echo $i === $currentPage ? '#dc2626' : '#e2e8f0'; ?>; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s;"
                       onmouseover="<?php echo $i !== $currentPage ? "this.style.borderColor='#dc2626'; this.style.color='#dc2626';" : ''; ?>"
                       onmouseout="<?php echo $i !== $currentPage ? "this.style.borderColor='#e2e8f0'; this.style.color='#1e293b';" : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?filter=<?php echo $currentFilter; ?>&sort=<?php echo $currentSort; ?>&page=<?php echo $currentPage + 1; ?>" 
                       style="padding: 0.75rem 1rem; background: white; color: #1e293b; border: 2px solid #e2e8f0; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s;"
                       onmouseover="this.style.borderColor='#dc2626'; this.style.color='#dc2626';"
                       onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#1e293b';">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
                        </div>
        <?php endif; ?>
                    </div>
    </section>

<!-- Comments Modal -->
<div id="comments-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center; overflow-y: auto;">
    <div style="background: white; border-radius: 15px; max-width: 600px; width: 90%; max-height: 80vh; margin: 2rem auto; position: relative; display: flex; flex-direction: column;">
        <div style="padding: 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: #1e293b; font-size: 1.25rem; font-weight: 700;">
                <i class="far fa-comment" style="color: #dc2626; margin-right: 0.5rem;"></i>
                Bình luận
            </h3>
            <button onclick="closeCommentsModal()" style="background: none; border: none; color: #64748b; cursor: pointer; font-size: 1.5rem; padding: 0.25rem 0.5rem; transition: color 0.3s;"
                    onmouseover="this.style.color='#dc2626';"
                    onmouseout="this.style.color='#64748b';">
                <i class="fas fa-times"></i>
            </button>
                    </div>
        <div id="comments-list" style="padding: 1.5rem; overflow-y: auto; flex: 1;">
            <div style="text-align: center; padding: 2rem; color: #94a3b8;">
                <i class="fas fa-spinner fa-spin" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                <p>Đang tải bình luận...</p>
                        </div>
                    </div>
        <?php if (isset($_SESSION['user_id'])): ?>
        <div style="padding: 1.5rem; border-top: 1px solid #e2e8f0;">
            <div style="display: flex; gap: 1rem; align-items: start;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: #dc2626; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; flex-shrink: 0;">
                    <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)); ?>
                </div>
                <div style="flex: 1;">
                    <textarea id="new-comment-text" 
                              placeholder="Viết bình luận..." 
                              rows="3"
                              style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem; resize: vertical; font-family: inherit;"
                              onfocus="this.style.borderColor='#dc2626';"
                              onblur="this.style.borderColor='#e2e8f0';"></textarea>
                    <button onclick="submitComment()" 
                            style="margin-top: 0.75rem; background: #dc2626; color: white; border: none; padding: 0.625rem 1.25rem; border-radius: 8px; font-weight: 600; cursor: pointer; transition: background 0.3s;"
                            onmouseover="this.style.background='#b91c1c';"
                            onmouseout="this.style.background='#dc2626';">
                        <i class="fas fa-paper-plane"></i> Gửi
                    </button>
                        </div>
                    </div>
                </div>
        <?php else: ?>
        <div style="padding: 1.5rem; border-top: 1px solid #e2e8f0; text-align: center; color: #64748b;">
            <a href="<?php echo SITE_URL; ?>/user/login" style="color: #dc2626; text-decoration: none; font-weight: 600;">
                Đăng nhập để bình luận
            </a>
                        </div>
        <?php endif; ?>
                        </div>
                    </div>

<!-- Liked Users Modal -->
<div id="liked-users-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center; overflow-y: auto;">
    <div style="background: white; border-radius: 15px; max-width: 500px; width: 90%; max-height: 80vh; margin: 2rem auto; position: relative; display: flex; flex-direction: column;">
        <div style="padding: 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: #1e293b; font-size: 1.25rem; font-weight: 700;">
                <i class="fas fa-heart" style="color: #dc2626; margin-right: 0.5rem;"></i>
                Người đã thích
            </h3>
            <button onclick="closeLikedUsersModal()" style="background: none; border: none; color: #64748b; cursor: pointer; font-size: 1.5rem; padding: 0.25rem 0.5rem; transition: color 0.3s;"
                    onmouseover="this.style.color='#dc2626';"
                    onmouseout="this.style.color='#64748b';">
                <i class="fas fa-times"></i>
            </button>
                    </div>
        <div id="liked-users-list" style="padding: 1.5rem; overflow-y: auto; flex: 1;">
            <div style="text-align: center; padding: 2rem; color: #94a3b8;">
                <i class="fas fa-spinner fa-spin" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                <p>Đang tải...</p>
                        </div>
                    </div>
                </div>
            </div>

<!-- Image Modal -->
<div id="image-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 10000; align-items: center; justify-content: center;">
    <div style="position: relative; max-width: 90%; max-height: 90%;">
        <button onclick="closeImageModal()" style="position: absolute; top: -40px; right: 0; background: rgba(255,255,255,0.2); border: none; color: white; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; font-size: 1.5rem; z-index: 10001;">
            <i class="fas fa-times"></i>
        </button>
        <img id="modal-image" src="" alt="Review Image" style="max-width: 100%; max-height: 90vh; object-fit: contain;">
        <div style="position: absolute; bottom: -50px; left: 50%; transform: translateX(-50%); display: flex; gap: 0.5rem;">
            <button onclick="previousImage()" style="background: rgba(255,255,255,0.2); border: none; color: white; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer;">
                <i class="fas fa-chevron-left"></i>
            </button>
            <span id="image-counter" style="color: white; padding: 0.5rem 1rem; display: flex; align-items: center;"></span>
            <button onclick="nextImage()" style="background: rgba(255,255,255,0.2); border: none; color: white; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer;">
                <i class="fas fa-chevron-right"></i>
            </button>
                    </div>
            </div>
        </div>

<script>
// Image Modal
let currentImages = [];
let currentImageIndex = 0;

function openImageModal(images, index) {
    currentImages = images;
    currentImageIndex = index;
    updateModalImage();
    document.getElementById('image-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    document.getElementById('image-modal').style.display = 'none';
    document.body.style.overflow = '';
}

function updateModalImage() {
    if (currentImages.length === 0) return;
    
    const image = currentImages[currentImageIndex];
    let imageUrl = '';
    
    if (image.startsWith('http')) {
        imageUrl = image;
    } else if (image.startsWith('public/')) {
        imageUrl = '<?php echo SITE_URL; ?>/' + image;
    } else if (image.startsWith('images/')) {
        imageUrl = '<?php echo SITE_URL; ?>/public/' + image;
    } else {
        imageUrl = '<?php echo SITE_URL; ?>/public/' + image;
    }
    
    document.getElementById('modal-image').src = imageUrl;
    document.getElementById('image-counter').textContent = (currentImageIndex + 1) + ' / ' + currentImages.length;
}

function previousImage() {
    if (currentImages.length === 0) return;
    currentImageIndex = (currentImageIndex - 1 + currentImages.length) % currentImages.length;
    updateModalImage();
}

function nextImage() {
    if (currentImages.length === 0) return;
    currentImageIndex = (currentImageIndex + 1) % currentImages.length;
    updateModalImage();
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
    } else if (e.key === 'ArrowLeft') {
        previousImage();
    } else if (e.key === 'ArrowRight') {
        nextImage();
    }
});

// Filter tabs
document.querySelectorAll('.filter-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        const filter = this.getAttribute('data-filter');
        const sort = document.getElementById('sort-reviews').value;
        window.location.href = `?filter=${filter}&sort=${sort}`;
    });
});

// Sort select
document.getElementById('sort-reviews')?.addEventListener('change', function() {
    const filter = new URLSearchParams(window.location.search).get('filter') || 'all';
    window.location.href = `?filter=${filter}&sort=${this.value}`;
});

// Toggle Like
function toggleLike(reviewId, btn) {
    <?php if (!isset($_SESSION['user_id'])): ?>
        alert('Vui lòng đăng nhập để thích đánh giá này!');
        return;
    <?php endif; ?>
    
    const icon = btn.querySelector('i');
    const countSpan = btn.querySelector('.likes-count');
    const currentCount = parseInt(countSpan.textContent);
    
    fetch('<?php echo SITE_URL; ?>/reviewapi/toggleLike', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            review_id: reviewId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.action === 'liked') {
                icon.classList.remove('far');
                icon.classList.add('fas');
                btn.style.color = '#dc2626';
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                btn.style.color = '#64748b';
            }
            countSpan.textContent = data.likes;
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Share Review
function shareReview(reviewId, title) {
    const url = window.location.origin + '<?php echo SITE_URL; ?>/review?review=' + reviewId;
    const shareText = title || 'Xem đánh giá này trên TripAI';
    
    if (navigator.share) {
        navigator.share({
            title: shareText + ' - TripAI',
            text: shareText,
            url: url
        }).catch(err => {
            if (err.name !== 'AbortError') {
                console.log('Error sharing', err);
                copyToClipboard(url);
            }
        });
    } else {
        copyToClipboard(url);
    }
}

function copyToClipboard(text) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Đã sao chép link vào clipboard!');
        }).catch(() => {
            prompt('Copy link này:', text);
        });
    } else {
        // Fallback for older browsers
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        try {
            document.execCommand('copy');
            alert('Đã sao chép link vào clipboard!');
        } catch (err) {
            prompt('Copy link này:', text);
        }
        document.body.removeChild(textarea);
    }
}

// Comments Modal
let currentReviewId = null;

function showCommentsModal(reviewId) {
    currentReviewId = reviewId;
    const modal = document.getElementById('comments-modal');
    const list = document.getElementById('comments-list');
    
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    // Load comments
    list.innerHTML = '<div style="text-align: center; padding: 2rem; color: #94a3b8;"><i class="fas fa-spinner fa-spin" style="font-size: 2rem; margin-bottom: 1rem;"></i><p>Đang tải bình luận...</p></div>';
    
    fetch(`<?php echo SITE_URL; ?>/reviewapi/getComments?review_id=${reviewId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayComments(data.comments);
            } else {
                list.innerHTML = `<div style="text-align: center; padding: 2rem; color: #dc2626;"><p>${data.message || 'Không thể tải bình luận'}</p></div>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            list.innerHTML = '<div style="text-align: center; padding: 2rem; color: #dc2626;"><p>Có lỗi xảy ra khi tải bình luận</p></div>';
        });
}

function closeCommentsModal() {
    document.getElementById('comments-modal').style.display = 'none';
    document.body.style.overflow = '';
    currentReviewId = null;
}

function displayComments(comments) {
    const list = document.getElementById('comments-list');
    
    if (comments.length === 0) {
        list.innerHTML = '<div style="text-align: center; padding: 2rem; color: #94a3b8;"><i class="far fa-comment" style="font-size: 2rem; margin-bottom: 1rem;"></i><p>Chưa có bình luận nào</p></div>';
        return;
    }
    
    let html = '';
    comments.forEach(comment => {
        const timeAgo = getTimeAgo(comment.created_at);
        html += `
            <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9;">
                <img src="${comment.avatar_url}" 
                     alt="${comment.user_name}" 
                     style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                <div style="flex: 1;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                        <div>
                            <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.25rem;">${escapeHtml(comment.user_name)}</div>
                            <div style="color: #94a3b8; font-size: 0.75rem;">${timeAgo}</div>
                        </div>
                    </div>
                    <p style="color: #64748b; line-height: 1.6; margin: 0; white-space: pre-wrap;">${escapeHtml(comment.content).replace(/\n/g, '<br>')}</p>
                    ${comment.images && comment.images.length > 0 ? `
                        <div style="display: flex; gap: 0.5rem; margin-top: 0.75rem; flex-wrap: wrap;">
                            ${comment.images.map(img => `
                                <img src="${img.startsWith('http') ? img : '<?php echo SITE_URL; ?>/public/' + img}" 
                                     alt="Comment image" 
                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; cursor: pointer;"
                                     onclick="openImageModal(['${comment.images.map(i => i.startsWith('http') ? i : '<?php echo SITE_URL; ?>/public/' + i).join("','")}'], ${comment.images.indexOf(img)})">
                            `).join('')}
                        </div>
                    ` : ''}
                    <div style="display: flex; gap: 1rem; align-items: center; margin-top: 0.75rem;">
                        <button onclick="toggleLikeComment(${comment.id}, this)" 
                                style="background: none; border: none; color: ${comment.user_liked ? '#dc2626' : '#64748b'}; cursor: pointer; display: flex; align-items: center; gap: 0.375rem; font-size: 0.875rem; font-weight: 600; transition: color 0.3s; padding: 0.25rem 0.5rem; border-radius: 6px;"
                                onmouseover="if (!${comment.user_liked}) this.style.background='#f1f5f9';"
                                onmouseout="if (!${comment.user_liked}) this.style.background='none';">
                            <i class="${comment.user_liked ? 'fas' : 'far'} fa-heart" style="font-size: 0.875rem;"></i>
                            <span class="comment-like-count-${comment.id}">${comment.likes_count || 0}</span>
            </button>
        </div>
    </div>
            </div>
        `;
    });
    
    list.innerHTML = html;
}

function submitComment() {
    <?php if (!isset($_SESSION['user_id'])): ?>
        alert('Vui lòng đăng nhập để bình luận!');
        window.location.href = '<?php echo SITE_URL; ?>/user/login';
        return;
    <?php endif; ?>
    
    const content = document.getElementById('new-comment-text').value.trim();
    if (!content) {
        alert('Vui lòng nhập nội dung bình luận!');
        return;
    }
    
    if (!currentReviewId) return;
    
    // Disable button while submitting
    const submitBtn = document.querySelector('#comments-modal button[onclick="submitComment()"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang gửi...';
    
    fetch('<?php echo SITE_URL; ?>/reviewapi/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            destination_id: null, // Comment không cần destination_id
            content: content,
            parent_id: currentReviewId // parent_id là ID của review chính
        })
    })
    .then(response => response.json())
    .then(data => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        
        if (data.success) {
            document.getElementById('new-comment-text').value = '';
            showCommentsModal(currentReviewId); // Reload comments
        } else {
            alert(data.message || 'Không thể gửi bình luận');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        alert('Có lỗi xảy ra, vui lòng thử lại');
    });
}

// Toggle like cho comment trong modal
function toggleLikeComment(commentId, btn) {
    <?php if (!isset($_SESSION['user_id'])): ?>
        alert('Vui lòng đăng nhập để thích bình luận này!');
        return;
    <?php endif; ?>
    
    const icon = btn.querySelector('i');
    const countSpan = btn.querySelector(`.comment-like-count-${commentId}`);
    const currentCount = parseInt(countSpan.textContent) || 0;
    const isLiked = icon.classList.contains('fas');
    
    fetch('<?php echo SITE_URL; ?>/reviewapi/toggleLike', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            review_id: commentId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.action === 'liked') {
                icon.classList.remove('far');
                icon.classList.add('fas');
                btn.style.color = '#dc2626';
                countSpan.textContent = data.likes;
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                btn.style.color = '#64748b';
                countSpan.textContent = data.likes;
            }
        } else {
            alert(data.message || 'Không thể thích bình luận');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra, vui lòng thử lại');
    });
}

// Liked Users Modal
function showLikedUsersModal(reviewId) {
    const modal = document.getElementById('liked-users-modal');
    const list = document.getElementById('liked-users-list');
    
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    // Load liked users
    list.innerHTML = '<div style="text-align: center; padding: 2rem; color: #94a3b8;"><i class="fas fa-spinner fa-spin" style="font-size: 2rem; margin-bottom: 1rem;"></i><p>Đang tải...</p></div>';
    
    fetch(`<?php echo SITE_URL; ?>/reviewapi/getLikedUsers?review_id=${reviewId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayLikedUsers(data.users);
            } else {
                list.innerHTML = `<div style="text-align: center; padding: 2rem; color: #dc2626;"><p>${data.message || 'Không thể tải danh sách'}</p></div>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            list.innerHTML = '<div style="text-align: center; padding: 2rem; color: #dc2626;"><p>Có lỗi xảy ra khi tải danh sách</p></div>';
        });
}

function closeLikedUsersModal() {
    document.getElementById('liked-users-modal').style.display = 'none';
    document.body.style.overflow = '';
}

function displayLikedUsers(users) {
    const list = document.getElementById('liked-users-list');
    
    if (users.length === 0) {
        list.innerHTML = '<div style="text-align: center; padding: 2rem; color: #94a3b8;"><i class="far fa-heart" style="font-size: 2rem; margin-bottom: 1rem;"></i><p>Chưa có ai thích</p></div>';
        return;
    }
    
    let html = '';
    users.forEach(user => {
        const timeAgo = getTimeAgo(user.liked_at);
        html += `
            <div style="display: flex; gap: 1rem; align-items: center; padding: 1rem; border-bottom: 1px solid #f1f5f9;">
                <img src="${user.avatar_url}" 
                     alt="${user.name}" 
                     style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                <div style="flex: 1;">
                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.25rem;">${escapeHtml(user.name)}</div>
                    <div style="color: #94a3b8; font-size: 0.75rem;">${timeAgo}</div>
        </div>
                <i class="fas fa-heart" style="color: #dc2626;"></i>
    </div>
        `;
    });
    
    list.innerHTML = html;
}

function getTimeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diff = Math.floor((now - date) / 1000);
    
    if (diff < 60) return 'Vừa xong';
    if (diff < 3600) return Math.floor(diff / 60) + ' phút trước';
    if (diff < 86400) return Math.floor(diff / 3600) + ' giờ trước';
    if (diff < 2592000) return Math.floor(diff / 86400) + ' ngày trước';
    if (diff < 31536000) return Math.floor(diff / 2592000) + ' tháng trước';
    return Math.floor(diff / 31536000) + ' năm trước';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Close modals when clicking outside
document.addEventListener('click', function(e) {
    const commentsModal = document.getElementById('comments-modal');
    const likedUsersModal = document.getElementById('liked-users-modal');
    
    if (e.target === commentsModal) {
        closeCommentsModal();
    }
    if (e.target === likedUsersModal) {
        closeLikedUsersModal();
    }
});

// Toggle Review Menu (3 dots)
let openMenuId = null;

function toggleReviewMenu(reviewId) {
    const menu = document.getElementById('review-menu-' + reviewId);
    
    // Đóng menu đang mở khác nếu có
    if (openMenuId !== null && openMenuId !== reviewId) {
        const prevMenu = document.getElementById('review-menu-' + openMenuId);
        if (prevMenu) {
            prevMenu.style.display = 'none';
        }
    }
    
    if (menu) {
        if (menu.style.display === 'none' || menu.style.display === '') {
            menu.style.display = 'block';
            openMenuId = reviewId;
        } else {
            menu.style.display = 'none';
            openMenuId = null;
        }
    }
}

// Đóng menu khi click bên ngoài
document.addEventListener('click', function(e) {
    if (openMenuId !== null) {
        const menu = document.getElementById('review-menu-' + openMenuId);
        const button = e.target.closest('.review-actions-menu button');
        
        if (!menu || (!menu.contains(e.target) && !button)) {
            menu.style.display = 'none';
            openMenuId = null;
        }
    }
});

// Edit Review
function editReview(reviewId) {
    window.location.href = '<?php echo SITE_URL; ?>/review/edit/' + reviewId;
}

// Delete Review
function deleteReviewConfirm(reviewId) {
    if (confirm('Bạn có chắc chắn muốn xóa đánh giá này? Hành động này không thể hoàn tác.')) {
        deleteReview(reviewId);
    }
}

function deleteReview(reviewId) {
    fetch('<?php echo SITE_URL; ?>/reviewapi/delete', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            review_id: reviewId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message || 'Đánh giá đã được xóa!');
            location.reload();
        } else {
            alert(data.message || 'Không thể xóa đánh giá.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra, vui lòng thử lại');
    });
}
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
