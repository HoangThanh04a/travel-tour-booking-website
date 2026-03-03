<?php
// Xử lý avatar
$avatarUrl = !empty($review->user_avatar) 
    ? (strpos($review->user_avatar, 'http') === 0 ? $review->user_avatar : SITE_URL . '/' . $review->user_avatar)
    : 'https://ui-avatars.com/api/?name=' . urlencode($review->user_name) . '&background=dc2626&color=fff';
?>
<div class="review-item" id="review-<?php echo $review->id; ?>">
    <div style="display: flex; gap: 1rem;">
        <div style="flex-shrink: 0;">
            <img src="<?php echo htmlspecialchars($avatarUrl); ?>" 
                 alt="<?php echo htmlspecialchars($review->user_name); ?>"
                 style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
        </div>
        <div style="flex: 1;">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                <div>
                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.25rem;">
                        <?php echo htmlspecialchars($review->user_name); ?>
                    </div>
                    <?php if (!empty($review->rating)): ?>
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="<?php echo $i <= $review->rating ? 'fas' : 'far'; ?> fa-star" 
                                   style="color: #fbbf24; font-size: 0.875rem;"></i>
                            <?php endfor; ?>
                            <span style="color: #64748b; font-size: 0.875rem;">
                                <?php echo $review->rating; ?>/5
                            </span>
                        </div>
                    <?php endif; ?>
                    <div style="color: #64748b; font-size: 0.875rem;">
                        <i class="far fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($review->created_at)); ?>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($review->title)): ?>
                <h5 style="color: #1e293b; font-weight: 600; margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($review->title); ?>
                </h5>
            <?php endif; ?>
            
            <?php 
            // Extract và loại bỏ hashtag khỏi nội dung
            preg_match_all('/#[\p{L}\p{N}_]+/u', $review->content, $matches);
            $hashtags = !empty($matches[0]) ? array_unique($matches[0]) : [];
            $displayContent = $review->content;
            if (!empty($hashtags)) {
                foreach ($hashtags as $tag) {
                    // Thay thế hashtag bằng khoảng trắng hoặc xóa hoàn toàn
                    $displayContent = preg_replace('/' . preg_quote($tag, '/') . '\s*/u', '', $displayContent);
                }
                // Làm sạch khoảng trắng thừa
                $displayContent = preg_replace('/\s+/u', ' ', $displayContent);
                $displayContent = trim($displayContent);
            }
            ?>
            <p style="color: #64748b; line-height: 1.6; margin-bottom: 1rem; white-space: pre-wrap;">
                <?php echo nl2br(htmlspecialchars($displayContent)); ?>
            </p>
            
            <div style="display: flex; gap: 1rem; align-items: center;">
                <button type="button" 
                        id="like-btn-<?php echo $review->id; ?>"
                        onclick="toggleLike(<?php echo $review->id; ?>)"
                        class="<?php echo $review->user_liked ? 'liked' : ''; ?>"
                        style="background: <?php echo $review->user_liked ? '#dc2626' : '#f3f4f6'; ?>; 
                               color: <?php echo $review->user_liked ? 'white' : '#1e293b'; ?>; 
                               border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem; transition: all 0.3s;">
                    <i class="<?php echo $review->user_liked ? 'fas' : 'far'; ?> fa-thumbs-up"></i> 
                    <span><?php echo $review->user_liked ? 'Đã thích' : 'Thích'; ?></span>
                    <span id="like-count-<?php echo $review->id; ?>"><?php echo $review->likes_count; ?></span>
                </button>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                <button type="button" 
                        onclick="showReplyForm(<?php echo $review->id; ?>)"
                        style="background: #f3f4f6; color: #1e293b; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="far fa-comment"></i> Phản hồi
                </button>
                <?php endif; ?>
            </div>
            
            <!-- Replies Container -->
            <?php if (!empty($review->replies)): ?>
            <div id="replies-container-<?php echo $review->id; ?>" style="margin-top: 1rem;">
                <?php foreach ($review->replies as $reply): ?>
                    <?php
                    $replyAvatarUrl = !empty($reply->user_avatar) 
                        ? (strpos($reply->user_avatar, 'http') === 0 ? $reply->user_avatar : SITE_URL . '/' . $reply->user_avatar)
                        : 'https://ui-avatars.com/api/?name=' . urlencode($reply->user_name) . '&background=dc2626&color=fff';
                    ?>
                    <div class="reply-item">
                        <div style="display: flex; gap: 0.75rem;">
                            <div style="flex-shrink: 0;">
                                <img src="<?php echo htmlspecialchars($replyAvatarUrl); ?>" 
                                     alt="<?php echo htmlspecialchars($reply->user_name); ?>"
                                     style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover;">
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.25rem; font-size: 0.875rem;">
                                    <?php echo htmlspecialchars($reply->user_name); ?>
                                </div>
                                <p style="color: #64748b; line-height: 1.5; margin-bottom: 0.5rem; font-size: 0.875rem; white-space: pre-wrap;">
                                    <?php echo nl2br(htmlspecialchars($reply->content)); ?>
                                </p>
                                <div style="display: flex; gap: 1rem; align-items: center;">
                                    <button type="button" 
                                            id="like-btn-<?php echo $reply->id; ?>"
                                            onclick="toggleLike(<?php echo $reply->id; ?>)"
                                            class="<?php echo $reply->user_liked ? 'liked' : ''; ?>"
                                            style="background: <?php echo $reply->user_liked ? '#dc2626' : '#f3f4f6'; ?>; 
                                                   color: <?php echo $reply->user_liked ? 'white' : '#1e293b'; ?>; 
                                                   border: none; padding: 0.375rem 0.75rem; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 0.75rem; display: flex; align-items: center; gap: 0.25rem;">
                                        <i class="<?php echo $reply->user_liked ? 'fas' : 'far'; ?> fa-thumbs-up"></i> 
                                        <span id="like-count-<?php echo $reply->id; ?>"><?php echo $reply->likes_count; ?></span>
                                    </button>
                                    <span style="color: #94a3b8; font-size: 0.75rem;">
                                        <i class="far fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($reply->created_at)); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div id="replies-container-<?php echo $review->id; ?>" style="margin-top: 1rem;"></div>
            <?php endif; ?>
        </div>
    </div>
</div>

