<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
    <section class="page-header" data-aos="fade-down">
        <div class="container">
            <h1 data-aos="fade-up" data-aos-delay="100">Điểm đến phổ biến</h1>
            <p data-aos="fade-up" data-aos-delay="200">Khám phá những địa danh tuyệt vời trên khắp thế giới</p>
        </div>
    </section>

    <!-- Destinations Section -->
    <section class="destinations">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title">Tất cả điểm đến</h2>
                <p class="section-subtitle">Chọn điểm đến lý tưởng cho chuyến đi của bạn</p>
            </div>
            
            <!-- Search and Filter Section -->
            <div class="filter-section" data-aos="fade-up" data-aos-delay="100" style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 3rem;">
                <form method="GET" action="<?php echo SITE_URL; ?>/explore" id="filter-form">
                    <!-- Main Search Bar -->
                    <div style="margin-bottom: 1.5rem; width: 100%; box-sizing: border-box;">
                        <div class="voice-search-wrapper" style="position: relative; width: 100%; display: flex; align-items: center; gap: 0; box-sizing: border-box; margin: 0; padding: 0;">
                            <div style="flex: 1; min-width: 0; position: relative; box-sizing: border-box; margin: 0; padding: 0;">
                                <input type="text" 
                                       name="q" 
                                       value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>" 
                                       placeholder="Tìm kiếm điểm đến, địa danh, mô tả..."
                                       id="search-input"
                                       style="width: 100%; padding: 1.25rem 1.5rem; padding-right: 50px; border: 2px solid #e2e8f0; border-right: none; border-radius: 12px 0 0 12px; font-size: 1.1rem; transition: all 0.3s ease; color: #1e293b; background: #ffffff; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); box-sizing: border-box; margin: 0; height: auto; min-height: 58px;"
                                       onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 4px rgba(220, 38, 38, 0.1)'; var btn = document.getElementById('search-submit-btn'); if(btn) { btn.style.borderColor='#dc2626'; btn.style.boxShadow='0 0 0 4px rgba(220, 38, 38, 0.1)'; }"
                                       onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='0 2px 8px rgba(0, 0, 0, 0.05)'; var btn = document.getElementById('search-submit-btn'); if(btn) { btn.style.borderColor='#dc2626'; btn.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.3)'; }">
                                <button type="button" class="voice-search-btn" title="Tìm kiếm bằng giọng nói" aria-label="Tìm kiếm bằng giọng nói" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); z-index: 999; width: 32px; height: 32px; background: rgba(255, 255, 255, 0.95); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); border: none; cursor: pointer; color: #64748b;"
                                        onmouseover="this.style.background='#f1f5f9'; this.style.color='#dc2626';"
                                        onmouseout="this.style.background='rgba(255, 255, 255, 0.95)'; this.style.color='#64748b';">
                                    <i class="fas fa-microphone" style="font-size: 0.9rem;"></i>
                                </button>
                            </div>
                            <button type="submit" 
                                    id="search-submit-btn"
                                    style="padding: 1.25rem 2.5rem; background: #dc2626; color: white; border: 2px solid #dc2626; border-left: none; border-radius: 0 12px 12px 0; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 0.75rem; white-space: nowrap; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3); flex-shrink: 0; box-sizing: border-box; min-height: 58px; height: 100%; margin: 0;"
                                    onmouseover="this.style.background='#b91c1c'; this.style.borderColor='#b91c1c'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220, 38, 38, 0.4)';"
                                    onmouseout="this.style.background='#dc2626'; this.style.borderColor='#dc2626'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.3)';">
                                <i class="fas fa-search"></i> Tìm kiếm
                            </button>
                        </div>
                    </div>

                    <!-- Quick Filter Tabs -->
                    <div class="filter-tabs" style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 2px solid #f1f5f9; width: 100%; box-sizing: border-box; align-items: center;">
                        <button type="button" class="filter-tab <?php echo empty($filters['region']) && empty($filters['featured']) && empty($filters['sort']) ? 'active' : ''; ?>" data-region="" data-sort="" data-featured="" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s; white-space: nowrap; flex-shrink: 0; box-sizing: border-box;"
                                onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Tất cả</button>
                        <button type="button" class="filter-tab <?php echo $filters['region'] === 'north' ? 'active' : ''; ?>" data-region="north" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s; white-space: nowrap; flex-shrink: 0; box-sizing: border-box;"
                                onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Miền Bắc</button>
                        <button type="button" class="filter-tab <?php echo $filters['region'] === 'central' ? 'active' : ''; ?>" data-region="central" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s; white-space: nowrap; flex-shrink: 0; box-sizing: border-box;"
                                onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Miền Trung</button>
                        <button type="button" class="filter-tab <?php echo $filters['region'] === 'south' ? 'active' : ''; ?>" data-region="south" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s; white-space: nowrap; flex-shrink: 0; box-sizing: border-box;"
                                onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Miền Nam</button>
                        <button type="button" class="filter-tab <?php echo $filters['featured'] === '1' ? 'active' : ''; ?>" data-featured="1" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s; white-space: nowrap; flex-shrink: 0; box-sizing: border-box;"
                                onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Nổi bật</button>
                        <button type="button" class="filter-tab <?php echo $filters['sort'] === 'popular' ? 'active' : ''; ?>" data-sort="popular" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s; white-space: nowrap; flex-shrink: 0; box-sizing: border-box;"
                                onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Phổ biến</button>
                    </div>

                    <!-- Advanced Filters (Collapsible) -->
                    <div id="advanced-filters" style="display: none;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem;">
                            <!-- Location Filter -->
                            <div>
                                <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                    <i class="fas fa-map-marker-alt" style="color: #dc2626; margin-right: 0.5rem;"></i>Địa điểm
                                </label>
                                <input type="text" 
                                       name="location" 
                                       value="<?php echo htmlspecialchars($filters['location'] ?? ''); ?>" 
                                       placeholder="Tỉnh thành, địa danh..."
                                       style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                       onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                            </div>

                            <!-- Region Filter -->
                            <div>
                                <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                    <i class="fas fa-map" style="color: #dc2626; margin-right: 0.5rem;"></i>Miền
                                </label>
                                <select name="region" 
                                        id="filter-region"
                                        style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                        onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                        onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                    <option value="">Tất cả miền</option>
                                    <option value="north" <?php echo (isset($filters['region']) && $filters['region'] === 'north') ? 'selected' : ''; ?>>Miền Bắc</option>
                                    <option value="central" <?php echo (isset($filters['region']) && $filters['region'] === 'central') ? 'selected' : ''; ?>>Miền Trung</option>
                                    <option value="south" <?php echo (isset($filters['region']) && $filters['region'] === 'south') ? 'selected' : ''; ?>>Miền Nam</option>
                                </select>
                            </div>

                            <!-- Rating Filter -->
                            <div>
                                <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                    <i class="fas fa-star-half-alt" style="color: #dc2626; margin-right: 0.5rem;"></i>Đánh giá
                                </label>
                                <select name="rating" 
                                        style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                        onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                        onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                    <option value="">Tất cả</option>
                                    <option value="4.5" <?php echo (isset($filters['rating']) && $filters['rating'] === '4.5') ? 'selected' : ''; ?>>4.5+ sao</option>
                                    <option value="4.0" <?php echo (isset($filters['rating']) && $filters['rating'] === '4.0') ? 'selected' : ''; ?>>4.0+ sao</option>
                                    <option value="3.5" <?php echo (isset($filters['rating']) && $filters['rating'] === '3.5') ? 'selected' : ''; ?>>3.5+ sao</option>
                                    <option value="3.0" <?php echo (isset($filters['rating']) && $filters['rating'] === '3.0') ? 'selected' : ''; ?>>3.0+ sao</option>
                                </select>
                            </div>

                            <!-- Featured Filter -->
                            <div>
                                <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                    <i class="fas fa-star" style="color: #dc2626; margin-right: 0.5rem;"></i>Loại
                                </label>
                                <select name="featured" 
                                        style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                        onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                        onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                    <option value="">Tất cả</option>
                                    <option value="1" <?php echo (isset($filters['featured']) && $filters['featured'] === '1') ? 'selected' : ''; ?>>Chỉ nổi bật</option>
                                </select>
                            </div>

                            <!-- Sort -->
                            <div>
                                <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                    <i class="fas fa-sort" style="color: #dc2626; margin-right: 0.5rem;"></i>Sắp xếp
                                </label>
                                <select name="sort" 
                                        id="sort-select"
                                        style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                        onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                        onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                    <option value="latest" <?php echo (isset($filters['sort']) && $filters['sort'] === 'latest') ? 'selected' : ''; ?>>Mới nhất</option>
                                    <option value="popular" <?php echo (isset($filters['sort']) && $filters['sort'] === 'popular') ? 'selected' : ''; ?>>Phổ biến nhất</option>
                                    <option value="rating" <?php echo (isset($filters['sort']) && $filters['sort'] === 'rating') ? 'selected' : ''; ?>>Đánh giá cao nhất</option>
                                    <option value="featured" <?php echo (isset($filters['sort']) && $filters['sort'] === 'featured') ? 'selected' : ''; ?>>Nổi bật</option>
                                    <option value="name" <?php echo (isset($filters['sort']) && $filters['sort'] === 'name') ? 'selected' : ''; ?>>Tên A-Z</option>
                                </select>
                            </div>
                        </div>
                </div>

                    <!-- Toggle Advanced Filters Button -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                        <button type="button" 
                                id="toggle-advanced-filters"
                                onclick="toggleAdvancedFilters()"
                                style="background: transparent; border: none; color: #dc2626; font-weight: 600; font-size: 0.95rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0; transition: color 0.3s;"
                                onmouseover="this.style.color='#b91c1c';"
                                onmouseout="this.style.color='#dc2626';">
                            <i class="fas fa-filter" id="filter-icon"></i>
                            <span id="filter-text">Bộ lọc nâng cao</span>
                            <i class="fas fa-chevron-down" id="filter-arrow" style="font-size: 0.75rem; transition: transform 0.3s;"></i>
                        </button>

                        <!-- Clear Filters Button -->
                        <?php 
                        $hasExploreFilters = !empty($filters['search']) || !empty($filters['location']) || !empty($filters['region']) || 
                                             !empty($filters['rating']) || !empty($filters['featured']) || 
                                             (isset($filters['sort']) && $filters['sort'] !== 'latest');
                        ?>
                        <a href="<?php echo SITE_URL; ?>/explore" 
                           id="clear-filters-explore"
                           style="color: #64748b; text-decoration: none; font-size: 0.9rem; display: <?php echo $hasExploreFilters ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 0.5rem; transition: color 0.3s; font-weight: 600; cursor: pointer;"
                           onmouseover="this.style.color='#dc2626';"
                           onmouseout="this.style.color='#64748b';">
                            <i class="fas fa-times-circle"></i> Xóa bộ lọc
                        </a>
                </div>
            </form>
            </div>

            <!-- Results Count -->
            <?php if (isset($filters) && (!empty($filters['search']) || !empty($filters['location']) || !empty($filters['region']) || 
                      !empty($filters['rating']) || !empty($filters['featured']) || 
                      (isset($filters['sort']) && $filters['sort'] !== 'latest'))): ?>
            <div id="results-count-explore" style="margin-bottom: 2rem; padding: 1rem; background: #f1f5f9; border-radius: 10px; border-left: 4px solid #dc2626;" data-aos="fade-up">
                <p style="margin: 0; color: #1e293b; font-weight: 600;">
                    <i class="fas fa-info-circle" style="color: #dc2626; margin-right: 0.5rem;"></i>
                    Tìm thấy <strong style="color: #dc2626;" id="results-count-number-explore"><?php echo $total_destinations; ?></strong> điểm đến phù hợp với tiêu chí của bạn
                </p>
            </div>
            <?php else: ?>
            <div id="results-count-explore" style="display: none; margin-bottom: 2rem; padding: 1rem; background: #f1f5f9; border-radius: 10px; border-left: 4px solid #dc2626;" data-aos="fade-up">
                <p style="margin: 0; color: #1e293b; font-weight: 600;">
                    <i class="fas fa-info-circle" style="color: #dc2626; margin-right: 0.5rem;"></i>
                    Tìm thấy <strong style="color: #dc2626;" id="results-count-number-explore">0</strong> điểm đến phù hợp với tiêu chí của bạn
                </p>
            </div>
            <?php endif; ?>

            <div class="destinations-grid" id="destinations-container">
            <?php if (!empty($destinations)): ?>
                <?php $delay = 0; foreach ($destinations as $destination): $delay += 50; ?>
                <div class="destination-card" data-aos="zoom-in" data-aos-delay="<?php echo $delay; ?>">
                    <div class="destination-image">
                            <?php
                            // Xử lý đường dẫn ảnh
                            $imageUrl = '';
                            $defaultImage = 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                            
                            if (!empty($destination->image)) {
                                // Nếu là URL đầy đủ (bắt đầu bằng http)
                                if (strpos($destination->image, 'http') === 0) {
                                    $imageUrl = $destination->image;
                                }
                                // Nếu bắt đầu bằng public/ hoặc không có public/
                                elseif (strpos($destination->image, 'public/') === 0) {
                                    $imageUrl = SITE_URL . '/' . $destination->image;
                                }
                                // Nếu bắt đầu bằng images/
                                elseif (strpos($destination->image, 'images/') === 0) {
                                    $imageUrl = SITE_URL . '/public/' . $destination->image;
                                }
                                // Ngược lại, thử public/images/destinations/
                                else {
                                    $imageUrl = SITE_URL . '/public/images/destinations/' . $destination->image;
                                }
                            } else {
                                $imageUrl = $defaultImage;
                            }
                            ?>
                            <img src="<?php echo htmlspecialchars($imageUrl); ?>" 
                                 alt="<?php echo htmlspecialchars($destination->name); ?>"
                                 onerror="this.onerror=null; this.src='<?php echo $defaultImage; ?>';"
                                 loading="lazy">
                            <?php if ($destination->featured): ?>
                        <div class="destination-overlay">
                                    <span class="destination-badge" style="background: #dc2626; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem;">
                                        <i class="fas fa-star"></i> Nổi bật
                                    </span>
                        </div>
                            <?php endif; ?>
                    </div>
                    <div class="destination-content">
                            <h3><?php echo htmlspecialchars($destination->name); ?></h3>
                            <p class="destination-location">
                                <i class="fas fa-map-marker-alt"></i> 
                                <?php echo htmlspecialchars($destination->location ?? 'Việt Nam'); ?>
                            </p>
                        <div class="destination-rating">
                                <?php 
                                $rating = (float)$destination->rating;
                                $fullStars = floor($rating);
                                $hasHalfStar = ($rating - $fullStars) >= 0.5;
                                for ($i = 0; $i < $fullStars; $i++): ?>
                            <i class="fas fa-star"></i>
                                <?php endfor; ?>
                                <?php if ($hasHalfStar): ?>
                            <i class="fas fa-star-half-alt"></i>
                                <?php endif; ?>
                                <?php 
                                $emptyStars = 5 - $fullStars - ($hasHalfStar ? 1 : 0);
                                for ($i = 0; $i < $emptyStars; $i++): ?>
                                    <i class="far fa-star"></i>
                                <?php endfor; ?>
                                <span><?php echo number_format($rating, 1); ?> (<?php echo number_format($destination->views); ?> lượt xem)</span>
                        </div>
                            <p class="destination-desc">
                                <?php 
                                $description = !empty($destination->description) ? $destination->description : 'Điểm đến tuyệt vời đang chờ bạn khám phá.';
                                echo htmlspecialchars(mb_substr($description, 0, 100)) . (mb_strlen($description) > 100 ? '...' : ''); 
                                ?>
                            </p>
                            <a href="<?php echo SITE_URL; ?>/explore/detail/<?php echo $destination->id; ?>" class="btn btn-primary btn-block">Khám phá ngay</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem;">
                    <i class="fas fa-map-marked-alt" style="font-size: 4rem; color: #e2e8f0; margin-bottom: 1rem;"></i>
                    <h3 style="color: #64748b; margin-bottom: 0.5rem;">Không tìm thấy điểm đến nào</h3>
                    <p style="color: #94a3b8;">Hãy thử thay đổi bộ lọc hoặc từ khóa tìm kiếm</p>
                </div>
            <?php endif; ?>
            </div>

            <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
            <?php 
            // Build query string for pagination
            $queryParams = [];
            if (!empty($filters['search'])) $queryParams['q'] = $filters['search'];
            if (!empty($filters['location'])) $queryParams['location'] = $filters['location'];
            if (!empty($filters['region'])) $queryParams['region'] = $filters['region'];
            if (!empty($filters['rating'])) $queryParams['rating'] = $filters['rating'];
            if (!empty($filters['featured'])) $queryParams['featured'] = $filters['featured'];
            if (!empty($filters['sort']) && $filters['sort'] !== 'latest') $queryParams['sort'] = $filters['sort'];
            $queryString = !empty($queryParams) ? '&' . http_build_query($queryParams) : '';
            ?>
            <?php if ($current_page > 1): ?>
                <a href="<?php echo SITE_URL; ?>/explore?page=<?php echo $current_page - 1; ?><?php echo $queryString; ?>" class="page-btn">
                    <i class="fas fa-chevron-left"></i>
                </a>
            <?php else: ?>
                <span class="page-btn disabled"><i class="fas fa-chevron-left"></i></span>
            <?php endif; ?>
            
            <?php 
            $startPage = max(1, $current_page - 2);
            $endPage = min($total_pages, $current_page + 2);
            
            if ($startPage > 1): ?>
                <a href="<?php echo SITE_URL; ?>/explore?page=1<?php echo $queryString; ?>" class="page-btn">1</a>
                <?php if ($startPage > 2): ?>
                    <span class="page-btn disabled">...</span>
                <?php endif; ?>
            <?php endif; ?>
            
            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                <a href="<?php echo SITE_URL; ?>/explore?page=<?php echo $i; ?><?php echo $queryString; ?>" 
                   class="page-btn <?php echo $i == $current_page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($endPage < $total_pages): ?>
                <?php if ($endPage < $total_pages - 1): ?>
                    <span class="page-btn disabled">...</span>
                <?php endif; ?>
                <a href="<?php echo SITE_URL; ?>/explore?page=<?php echo $total_pages; ?><?php echo $queryString; ?>" class="page-btn"><?php echo $total_pages; ?></a>
            <?php endif; ?>
            
            <?php if ($current_page < $total_pages): ?>
                <a href="<?php echo SITE_URL; ?>/explore?page=<?php echo $current_page + 1; ?><?php echo $queryString; ?>" class="page-btn">
                    <i class="fas fa-chevron-right"></i>
                </a>
            <?php else: ?>
                <span class="page-btn disabled"><i class="fas fa-chevron-right"></i></span>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.filter-tab.active {
    background: #dc2626 !important;
    color: white !important;
    border-color: #dc2626 !important;
    box-shadow: 0 2px 8px rgba(220, 38, 38, 0.2) !important;
}

.filter-tab.active:hover {
    background: #b91c1c !important;
    border-color: #b91c1c !important;
}

#advanced-filters {
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Fix destination cards - Button alignment */
.destination-card {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
}

.destination-content {
    display: flex !important;
    flex-direction: column !important;
    flex: 1 !important;
    padding: 1.5rem !important;
}

.destination-desc {
    flex: 1 !important;
    margin-bottom: 1rem !important;
    min-height: 60px !important;
}

.destination-content .btn-primary {
    margin-top: auto !important;
    width: 100% !important;
    padding: 0.875rem 1.5rem !important;
    font-size: 1rem !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    text-align: center !important;
    background: #dc2626 !important;
    color: white !important;
    border: none !important;
    transition: all 0.3s ease !important;
    display: block !important;
}

.destination-content .btn-primary:hover {
    background: #b91c1c !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3) !important;
}

/* Fix Search Bar - Full Width, No Gap */
.filter-section #filter-form {
    width: 100% !important;
    box-sizing: border-box !important;
}

.filter-section #filter-form > div:first-child {
    width: 100% !important;
    box-sizing: border-box !important;
    margin: 0 !important;
    margin-bottom: 1.5rem !important;
}

.filter-section .voice-search-wrapper {
    width: 100% !important;
    display: flex !important;
    align-items: center !important;
    gap: 0 !important;
    box-sizing: border-box !important;
    margin: 0 !important;
    padding: 0 !important;
}

.filter-section .voice-search-wrapper > div {
    flex: 1 !important;
    min-width: 0 !important;
    position: relative !important;
    box-sizing: border-box !important;
    margin: 0 !important;
    padding: 0 !important;
}

.filter-section .voice-search-wrapper > div input {
    width: 100% !important;
    border-right: none !important;
    border-radius: 12px 0 0 12px !important;
    box-sizing: border-box !important;
    margin: 0 !important;
}

.filter-section .voice-search-wrapper button[type="submit"] {
    border-left: none !important;
    border-radius: 0 12px 12px 0 !important;
    flex-shrink: 0 !important;
    box-sizing: border-box !important;
    margin: 0 !important;
    height: auto !important;
}

.filter-section .voice-search-wrapper > div input:focus {
    border-right: none !important;
}

.filter-section .voice-search-wrapper > div input:focus + button + button[type="submit"],
.filter-section .voice-search-wrapper > div input:focus ~ button[type="submit"] {
    border-left: none !important;
    border-color: #dc2626 !important;
}

@media (max-width: 768px) {
    .filter-section {
        padding: 1.5rem !important;
    }
    
    .voice-search-wrapper {
        flex-direction: column !important;
    }
    
    .voice-search-wrapper > div {
        width: 100% !important;
        min-width: 100% !important;
    }
    
    .voice-search-wrapper button[type="submit"] {
        width: 100% !important;
        min-height: auto !important;
    }
    
    .filter-tabs {
        justify-content: flex-start !important;
    }
    
    .filter-tabs button {
        flex: 0 0 auto !important;
    }
}

</style>

<script>
function toggleAdvancedFilters() {
    const advancedFilters = document.getElementById('advanced-filters');
    const filterArrow = document.getElementById('filter-arrow');
    const filterText = document.getElementById('filter-text');
    
    if (advancedFilters.style.display === 'none' || advancedFilters.style.display === '') {
        advancedFilters.style.display = 'block';
        filterArrow.style.transform = 'rotate(180deg)';
        filterText.textContent = 'Ẩn bộ lọc nâng cao';
    } else {
        advancedFilters.style.display = 'none';
        filterArrow.style.transform = 'rotate(0deg)';
        filterText.textContent = 'Bộ lọc nâng cao';
    }
}

// Auto-show advanced filters if any filter is active
document.addEventListener('DOMContentLoaded', function() {
    const hasActiveFilters = <?php echo (!empty($filters['location']) || !empty($filters['region']) || !empty($filters['rating']) || !empty($filters['featured']) || (isset($filters['sort']) && $filters['sort'] !== 'latest')) ? 'true' : 'false'; ?>;
    if (hasActiveFilters) {
        document.getElementById('advanced-filters').style.display = 'block';
        document.getElementById('filter-arrow').style.transform = 'rotate(180deg)';
        document.getElementById('filter-text').textContent = 'Ẩn bộ lọc nâng cao';
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filter-form');
    const filterRegionInput = document.getElementById('filter-region');
    const sortSelect = document.getElementById('sort-select');
    const searchInput = document.getElementById('search-input');
    const filterTabs = document.querySelectorAll('.filter-tab');
    
    // Handle filter tabs
    filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // If clicking the same active tab, deactivate it
            if (this.classList.contains('active')) {
                // Check if it's "Tất cả" tab
                if (!this.dataset.region && !this.dataset.sort && !this.dataset.featured) {
                    // Already active, do nothing or reset
                    return;
                }
                // Deactivate current tab
                this.classList.remove('active');
                // Reset corresponding filter
                if (this.dataset.region !== undefined) {
                    if (filterRegionInput) filterRegionInput.value = '';
                }
                if (this.dataset.sort !== undefined) {
                    if (sortSelect) sortSelect.value = 'latest';
                }
                if (this.dataset.featured !== undefined) {
                    const featuredSelect = document.querySelector('select[name="featured"]');
                    if (featuredSelect) featuredSelect.value = '';
                }
                if (hasActiveFiltersExplore()) {
                    loadDestinationsAjax(1);
                } else if (filterForm) {
                    filterForm.submit();
                }
                return;
            }
            
            // Remove active from all tabs
            filterTabs.forEach(t => t.classList.remove('active'));
            
            // Add active to clicked tab
            this.classList.add('active');
            
            // Update filter values
            if (this.dataset.region !== undefined) {
                if (filterRegionInput) {
                filterRegionInput.value = this.dataset.region;
                }
                // Reset featured and sort when region changes
                const featuredSelect = document.querySelector('select[name="featured"]');
                if (featuredSelect) featuredSelect.value = '';
                if (sortSelect) sortSelect.value = 'latest';
            }
            
            if (this.dataset.sort !== undefined) {
                if (sortSelect) {
                    sortSelect.value = this.dataset.sort;
                }
                // Reset region and featured when sort changes
                if (filterRegionInput) filterRegionInput.value = '';
                const featuredSelect = document.querySelector('select[name="featured"]');
                if (featuredSelect) featuredSelect.value = '';
            }
            
            if (this.dataset.featured !== undefined) {
                const featuredSelect = document.querySelector('select[name="featured"]');
                if (featuredSelect) {
                    featuredSelect.value = this.dataset.featured;
                }
                // Reset region and sort when featured changes
                if (filterRegionInput) filterRegionInput.value = '';
                if (sortSelect) sortSelect.value = 'latest';
            }
            
            // If "Tất cả" is clicked, reset all
            if (!this.dataset.region && !this.dataset.sort && !this.dataset.featured) {
                if (filterRegionInput) filterRegionInput.value = '';
                if (sortSelect) sortSelect.value = 'latest';
                const featuredSelect = document.querySelector('select[name="featured"]');
                if (featuredSelect) featuredSelect.value = '';
            }
            
            // Submit form or load via AJAX
            if (hasActiveFiltersExplore()) {
                loadDestinationsAjax(1);
            } else if (filterForm) {
            filterForm.submit();
            }
        });
    });
    
    // Function to check if there are active filters
    function hasActiveFiltersExplore() {
        const search = document.querySelector('input[name="q"]')?.value.trim() || '';
        const location = document.querySelector('input[name="location"]')?.value.trim() || '';
        const region = document.getElementById('filter-region')?.value || '';
        const rating = document.querySelector('select[name="rating"]')?.value || '';
        const featured = document.querySelector('select[name="featured"]')?.value || '';
        const sort = document.getElementById('filter-sort')?.value || 'latest';
        
        return !!(search || location || region || rating || featured || sort !== 'latest');
    }

    // Function to load destinations via AJAX
    async function loadDestinationsAjax(page = 1) {
        const form = document.getElementById('filter-form');
        if (!form) return;
        
        const formData = new FormData(form);
        const params = new URLSearchParams();
        
        // Add all form data to params
        for (const [key, value] of formData.entries()) {
            if (value) params.append(key, value);
        }
        params.append('page', page);
        
        // Update URL without reload
        const newUrl = window.location.origin + window.location.pathname + '?' + params.toString();
        window.history.pushState({}, '', newUrl);
        
        // Show loading state
        const container = document.getElementById('destinations-container');
        if (container) {
            container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem;"><i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: #dc2626;"></i><p style="margin-top: 1rem; color: #64748b;">Đang tải...</p></div>';
        }
        
        try {
            const response = await fetch('<?php echo SITE_URL; ?>/explore/searchAjax?' + params.toString());
            
            if (!response.ok) {
                throw new Error('HTTP error! status: ' + response.status);
            }
            
            const data = await response.json();
            
            if (data.success) {
                // Update results count
                const resultsCount = document.getElementById('results-count-explore');
                const resultsCountNumber = document.getElementById('results-count-number-explore');
                if (resultsCount && resultsCountNumber) {
                    if (data.hasFilters) {
                        resultsCount.style.display = 'block';
                        resultsCountNumber.textContent = data.count || 0;
                    } else {
                        resultsCount.style.display = 'none';
                    }
                }
                
                // Update clear filters button visibility
                const clearFiltersBtn = document.getElementById('clear-filters-explore');
                if (clearFiltersBtn) {
                    clearFiltersBtn.style.display = data.hasFilters ? 'inline-flex' : 'none';
                }
                
                // Render destinations
                renderDestinations(data.destinations || []);
                
                // Render pagination if needed
                if (data.total_pages > 1) {
                    renderPaginationExplore(data.current_page, data.total_pages, params);
                }
            } else {
                const errorMsg = data.error || 'Có lỗi xảy ra khi tải dữ liệu';
                if (container) {
                    container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem;"><p style="color: #dc2626;">' + errorMsg + '</p></div>';
                }
            }
        } catch (error) {
            console.error('Error loading destinations:', error);
            if (container) {
                container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem;"><p style="color: #dc2626;">Có lỗi xảy ra khi tải dữ liệu. Vui lòng thử lại.</p></div>';
            }
        }
    }

    // Function to render destination cards
    function renderDestinations(destinations) {
        const container = document.getElementById('destinations-container');
        if (!container) return;
        
        if (!destinations || destinations.length === 0) {
            container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem;"><p style="color: #64748b; font-size: 1.1rem;">Không tìm thấy điểm đến nào phù hợp</p></div>';
            return;
        }
        
        let html = '';
        destinations.forEach((destination, index) => {
            if (!destination || !destination.id) return;
            
            // Process image URL
            let imageUrl = destination.image || '';
            const defaultImage = 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
            
            if (imageUrl) {
                if (imageUrl.indexOf('http') === 0) {
                    // Full URL
                } else if (imageUrl.indexOf('public/') === 0) {
                    imageUrl = '<?php echo SITE_URL; ?>/' + imageUrl;
                } else if (imageUrl.indexOf('images/') === 0) {
                    imageUrl = '<?php echo SITE_URL; ?>/public/' + imageUrl;
                } else {
                    imageUrl = '<?php echo SITE_URL; ?>/public/images/destinations/' + imageUrl;
                }
            } else {
                imageUrl = defaultImage;
            }
            
            const detailUrl = '<?php echo SITE_URL; ?>/explore/detail/' + (destination.id || '');
            const rating = parseFloat(destination.rating) || 4.5;
            const fullStars = Math.floor(rating);
            const hasHalfStar = (rating - fullStars) >= 0.5;
            const location = destination.location || 'Việt Nam';
            const featured = destination.featured || false;
            const views = parseInt(destination.views) || 0;
            const description = destination.description || 'Điểm đến tuyệt vời đang chờ bạn khám phá.';
            const shortDesc = description.length > 100 ? description.substring(0, 100) + '...' : description;
            
            html += `
                <div class="destination-card" data-aos="zoom-in" data-aos-delay="${(index % 3) * 50}">
                    <div class="destination-image">
                        <img src="${imageUrl}" 
                             alt="${(destination.name || '').replace(/"/g, '&quot;')}"
                             onerror="this.onerror=null; this.src='${defaultImage}';"
                             loading="lazy">
                        ${featured ? '<div class="destination-overlay"><span class="destination-badge" style="background: #dc2626; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem;"><i class="fas fa-star"></i> Nổi bật</span></div>' : ''}
                    </div>
                    <div class="destination-content">
                        <h3>${(destination.name || '').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</h3>
                        <p class="destination-location">
                            <i class="fas fa-map-marker-alt"></i> ${(location || 'Việt Nam').replace(/</g, '&lt;').replace(/>/g, '&gt;')}
                        </p>
                        <div class="destination-rating">
                            ${Array(fullStars).fill(0).map(() => '<i class="fas fa-star"></i>').join('')}
                            ${hasHalfStar ? '<i class="fas fa-star-half-alt"></i>' : ''}
                            ${Array(5 - fullStars - (hasHalfStar ? 1 : 0)).fill(0).map(() => '<i class="far fa-star"></i>').join('')}
                            <span>${rating.toFixed(1)} (${views.toLocaleString('vi-VN')} lượt xem)</span>
                        </div>
                        <p class="destination-desc">
                            ${(shortDesc || '').replace(/</g, '&lt;').replace(/>/g, '&gt;')}
                        </p>
                        <a href="${detailUrl}" class="btn btn-primary btn-block">Khám phá ngay</a>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
    }

    // Function to render pagination
    function renderPaginationExplore(currentPage, totalPages, params) {
        // Pagination logic can be added here if needed
    }

    // Handle form submission
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            if (hasActiveFiltersExplore()) {
                e.preventDefault();
                loadDestinationsAjax(1);
            }
            // If no filters, allow normal form submission (full page reload)
        });
    }
    
    // Handle sort select change
    if (sortSelect) {
    sortSelect.addEventListener('change', function() {
            if (hasActiveFiltersExplore()) {
                loadDestinationsAjax(1);
            } else if (filterForm) {
                filterForm.submit();
            }
        });
    }
    
    // Handle other select changes
    const regionSelect = document.getElementById('filter-region');
    const ratingSelect = document.querySelector('select[name="rating"]');
    const featuredSelect = document.querySelector('select[name="featured"]');
    
    if (regionSelect) {
        regionSelect.addEventListener('change', function() {
            if (hasActiveFiltersExplore()) {
                loadDestinationsAjax(1);
            } else if (filterForm) {
                filterForm.submit();
            }
        });
    }
    
    if (ratingSelect) {
        ratingSelect.addEventListener('change', function() {
            if (hasActiveFiltersExplore()) {
                loadDestinationsAjax(1);
            } else if (filterForm) {
                filterForm.submit();
            }
        });
    }
    
    if (featuredSelect) {
        featuredSelect.addEventListener('change', function() {
            if (hasActiveFiltersExplore()) {
                loadDestinationsAjax(1);
            } else if (filterForm) {
        filterForm.submit();
            }
    });
    }
    
    // Handle search input (submit on Enter or after delay)
    let searchTimeout;
    if (searchInput) {
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
                if (hasActiveFiltersExplore()) {
                    loadDestinationsAjax(1);
                } else if (filterForm) {
            filterForm.submit();
                }
            }, 500);
    });
    
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimeout);
                if (hasActiveFiltersExplore()) {
                    loadDestinationsAjax(1);
                } else if (filterForm) {
                    filterForm.submit();
                }
            }
        });
    }
    
    // Handle location input (submit on Enter or after delay)
    const locationInput = document.querySelector('input[name="location"]');
    if (locationInput) {
        let locationTimeout;
        locationInput.addEventListener('input', function() {
            clearTimeout(locationTimeout);
            locationTimeout = setTimeout(() => {
                if (hasActiveFiltersExplore()) {
                    loadDestinationsAjax(1);
                } else if (filterForm) {
                    filterForm.submit();
                }
            }, 500);
        });
        
        locationInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(locationTimeout);
                if (hasActiveFiltersExplore()) {
                    loadDestinationsAjax(1);
                } else if (filterForm) {
            filterForm.submit();
        }
        }
    });
    }
    
    // Handle clear filters button
    const clearFiltersBtn = document.getElementById('clear-filters-explore');
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // Redirect to base URL without filters (full page reload)
            window.location.href = '<?php echo SITE_URL; ?>/explore';
        });
    }
});
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
