<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

        <!-- Page Header -->
        <section class="page-header" data-aos="fade-down">
            <div class="container">
                <h1 data-aos="fade-up" data-aos-delay="100">Đặt Khách Sạn</h1>
                <p data-aos="fade-up" data-aos-delay="200">Khách sạn chất lượng cao với giá cả hợp lý</p>
            </div>
        </section>
        
        
        <!-- Hotels Area start -->
        <section class="section" style="padding: 80px 0; background: #f8f9fa;">
            <div class="container">
                <div style="text-align: center; margin-bottom: 3rem;" data-aos="fade-up">
                    <h2 style="font-size: 2.5rem; color: #1e293b; font-weight: 700; margin-bottom: 1rem;">Khách sạn chất lượng cao</h2>
                    <p style="font-size: 1.25rem; color: #64748b; margin-bottom: 2rem;">Hơn <span style="color: #dc2626; font-weight: 700;">500+</span> khách sạn được đánh giá cao</p>
                        </div>

                <!-- Search and Filter Bar -->
                <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 3rem;" data-aos="fade-up" data-aos-delay="100">
                    <form method="GET" action="<?php echo SITE_URL; ?>/hotel" id="hotel-search-form">
                        <!-- Main Search Bar -->
                        <div style="margin-bottom: 1.5rem;">
                            <div class="voice-search-wrapper" style="position: relative; width: 100%; display: flex; align-items: center; gap: 1rem;">
                                <div style="flex: 1; position: relative;">
                                    <input type="text" 
                                           name="location" 
                                           value="<?php echo htmlspecialchars($filters['location'] ?? ''); ?>" 
                                           placeholder="Tìm kiếm khách sạn, địa chỉ, thành phố..."
                                           id="hotel-search-input"
                                           style="width: 100%; padding: 1.25rem 1.5rem; padding-right: 50px; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 1.1rem; transition: all 0.3s ease; color: #1e293b; background: #ffffff; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);"
                                           onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 4px rgba(220, 38, 38, 0.1)';"
                                           onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='0 2px 8px rgba(0, 0, 0, 0.05)';">
                                    <button type="button" class="voice-search-btn" title="Tìm kiếm bằng giọng nói" aria-label="Tìm kiếm bằng giọng nói" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); z-index: 999; width: 32px; height: 32px; background: rgba(255, 255, 255, 0.95); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); border: none; cursor: pointer; color: #64748b;"
                                            onmouseover="this.style.background='#f1f5f9'; this.style.color='#dc2626';"
                                            onmouseout="this.style.background='rgba(255, 255, 255, 0.95)'; this.style.color='#64748b';">
                                        <i class="fas fa-microphone" style="font-size: 0.9rem;"></i>
                                    </button>
                                </div>
                                <button type="submit" 
                                        style="padding: 1.25rem 2.5rem; background: #dc2626; color: white; border: none; border-radius: 12px; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 0.75rem; white-space: nowrap; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);"
                                        onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220, 38, 38, 0.4)';"
                                        onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220, 38, 38, 0.3)';">
                                    <i class="fas fa-search"></i> Tìm kiếm
                                </button>
                            </div>
                        </div>

                        <!-- Quick Filter Tabs -->
                        <div class="filter-tabs" style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 2px solid #f1f5f9;">
                            <button type="button" class="filter-tab <?php echo empty($filters['region']) && (empty($filters['sort']) || $filters['sort'] === 'latest') ? 'active' : ''; ?>" data-region="" data-sort="" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Tất cả</button>
                            <button type="button" class="filter-tab <?php echo (isset($filters['region']) && $filters['region'] === 'north') ? 'active' : ''; ?>" data-region="north" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Miền Bắc</button>
                            <button type="button" class="filter-tab <?php echo (isset($filters['region']) && $filters['region'] === 'central') ? 'active' : ''; ?>" data-region="central" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Miền Trung</button>
                            <button type="button" class="filter-tab <?php echo (isset($filters['region']) && $filters['region'] === 'south') ? 'active' : ''; ?>" data-region="south" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Miền Nam</button>
                            <button type="button" class="filter-tab <?php echo (isset($filters['sort']) && $filters['sort'] === 'rating') ? 'active' : ''; ?>" data-sort="rating" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Đánh giá cao</button>
                        </div>

                        <!-- Advanced Filters (Collapsible) -->
                        <div id="advanced-filters-hotel" style="display: none;">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem;">
                                <!-- Check-in Date -->
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-calendar-check" style="color: #dc2626; margin-right: 0.5rem;"></i>Check-in
                                    </label>
                                    <input type="date" 
                                           name="checkin" 
                                           value="<?php echo htmlspecialchars($filters['checkin'] ?? ''); ?>"
                                           min="<?php echo date('Y-m-d'); ?>"
                                           style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                           onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                           onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                </div>

                                <!-- Check-out Date -->
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-calendar-times" style="color: #dc2626; margin-right: 0.5rem;"></i>Check-out
                                    </label>
                                    <input type="date" 
                                           name="checkout" 
                                           value="<?php echo htmlspecialchars($filters['checkout'] ?? ''); ?>"
                                           min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                                           style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                           onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                           onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                </div>

                                <!-- Region Filter -->
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-map" style="color: #dc2626; margin-right: 0.5rem;"></i>Miền
                                    </label>
                                    <select name="region" 
                                            id="hotel-region"
                                            style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                            onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                        <option value="">Tất cả miền</option>
                                        <option value="north" <?php echo (isset($filters['region']) && $filters['region'] === 'north') ? 'selected' : ''; ?>>Miền Bắc</option>
                                        <option value="central" <?php echo (isset($filters['region']) && $filters['region'] === 'central') ? 'selected' : ''; ?>>Miền Trung</option>
                                        <option value="south" <?php echo (isset($filters['region']) && $filters['region'] === 'south') ? 'selected' : ''; ?>>Miền Nam</option>
                                    </select>
                                </div>

                                <!-- City Filter -->
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-city" style="color: #dc2626; margin-right: 0.5rem;"></i>Thành phố
                                    </label>
                                    <input type="text" 
                                           name="city" 
                                           value="<?php echo htmlspecialchars($filters['city'] ?? ''); ?>" 
                                           placeholder="Ví dụ: Hà Nội, TP.HCM..."
                                           style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; transition: all 0.3s;"
                                           onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                           onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                </div>

                                <!-- Stars Filter -->
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-star" style="color: #dc2626; margin-right: 0.5rem;"></i>Số sao
                                    </label>
                                    <select name="stars" 
                                            style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                            onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                        <option value="">Tất cả</option>
                                        <option value="5" <?php echo (isset($filters['stars']) && $filters['stars'] === '5') ? 'selected' : ''; ?>>5 sao</option>
                                        <option value="4" <?php echo (isset($filters['stars']) && $filters['stars'] === '4') ? 'selected' : ''; ?>>4 sao</option>
                                        <option value="3" <?php echo (isset($filters['stars']) && $filters['stars'] === '3') ? 'selected' : ''; ?>>3 sao</option>
                                        <option value="2" <?php echo (isset($filters['stars']) && $filters['stars'] === '2') ? 'selected' : ''; ?>>2 sao</option>
                                        <option value="1" <?php echo (isset($filters['stars']) && $filters['stars'] === '1') ? 'selected' : ''; ?>>1 sao</option>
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

                                <!-- Price Range -->
                                <div style="grid-column: span 2;">
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-money-bill-wave" style="color: #dc2626; margin-right: 0.5rem;"></i>Giá phòng/đêm (triệu VNĐ)
                                    </label>
                                    <div style="display: flex; gap: 0.75rem; align-items: center;">
                                        <div style="flex: 1;">
                                            <input type="text" 
                                                   name="price_min" 
                                                   placeholder="Từ (ví dụ: 1)"
                                                   value="<?php 
                                                       if (isset($filters['price_min']) && !empty($filters['price_min'])) {
                                                           $priceMin = (int)$filters['price_min'];
                                                           if ($priceMin >= 1000000) {
                                                               echo htmlspecialchars($priceMin / 1000000);
                                                           } else {
                                                               echo htmlspecialchars($priceMin);
                                                           }
                                                       }
                                                   ?>"
                                                   style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; transition: all 0.3s;"
                                                   onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                                   onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                        </div>
                                        <span style="color: #64748b; font-weight: 600;">-</span>
                                        <div style="flex: 1;">
                                            <input type="text" 
                                                   name="price_max" 
                                                   placeholder="Đến (ví dụ: 10)"
                                                   value="<?php 
                                                       if (isset($filters['price_max']) && !empty($filters['price_max'])) {
                                                           $priceMax = (int)$filters['price_max'];
                                                           if ($priceMax >= 1000000) {
                                                               echo htmlspecialchars($priceMax / 1000000);
                                                           } else {
                                                               echo htmlspecialchars($priceMax);
                                                           }
                                                       }
                                                   ?>"
                                                   style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; transition: all 0.3s;"
                                                   onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                                   onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                        </div>
                                    </div>
                                </div>

                                <!-- Sort -->
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-sort" style="color: #dc2626; margin-right: 0.5rem;"></i>Sắp xếp
                                    </label>
                                    <select name="sort" 
                                            id="hotel-sort"
                                            style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                            onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                        <option value="latest" <?php echo (isset($filters['sort']) && $filters['sort'] === 'latest') ? 'selected' : ''; ?>>Mới nhất</option>
                                        <option value="price_asc" <?php echo (isset($filters['sort']) && $filters['sort'] === 'price_asc') ? 'selected' : ''; ?>>Giá tăng dần</option>
                                        <option value="price_desc" <?php echo (isset($filters['sort']) && $filters['sort'] === 'price_desc') ? 'selected' : ''; ?>>Giá giảm dần</option>
                                        <option value="rating" <?php echo (isset($filters['sort']) && $filters['sort'] === 'rating') ? 'selected' : ''; ?>>Đánh giá cao nhất</option>
                                        <option value="stars" <?php echo (isset($filters['sort']) && $filters['sort'] === 'stars') ? 'selected' : ''; ?>>Sao cao nhất</option>
                                        <option value="name" <?php echo (isset($filters['sort']) && $filters['sort'] === 'name') ? 'selected' : ''; ?>>Tên A-Z</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Toggle Advanced Filters Button -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                            <button type="button" 
                                    id="toggle-advanced-filters-hotel"
                                    onclick="toggleAdvancedFiltersHotel()"
                                    style="background: transparent; border: none; color: #dc2626; font-weight: 600; font-size: 0.95rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0; transition: color 0.3s;"
                                    onmouseover="this.style.color='#b91c1c';"
                                    onmouseout="this.style.color='#dc2626';">
                                <i class="fas fa-filter" id="filter-icon-hotel"></i>
                                <span id="filter-text-hotel">Bộ lọc nâng cao</span>
                                <i class="fas fa-chevron-down" id="filter-arrow-hotel" style="font-size: 0.75rem; transition: transform 0.3s;"></i>
                            </button>

                            <!-- Clear Filters Button -->
                            <?php 
                            $hasHotelFilters = !empty($filters['location']) || !empty($filters['checkin']) || !empty($filters['checkout']) || 
                                             !empty($filters['region']) || !empty($filters['city']) || !empty($filters['price_min']) || 
                                             !empty($filters['price_max']) || !empty($filters['stars']) || !empty($filters['rating']) || 
                                             (isset($filters['sort']) && $filters['sort'] !== 'latest');
                            ?>
                            <a href="<?php echo SITE_URL; ?>/hotel" 
                               id="clear-filters-hotel"
                               style="color: #64748b; text-decoration: none; font-size: 0.9rem; display: <?php echo $hasHotelFilters ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 0.5rem; transition: color 0.3s; font-weight: 600; cursor: pointer;"
                               onmouseover="this.style.color='#dc2626';"
                               onmouseout="this.style.color='#64748b';">
                                <i class="fas fa-times-circle"></i> Xóa bộ lọc
                            </a>
                        </div>
                    </form>
                </div>
                <!-- Results Count -->
                <?php 
                // Đảm bảo $filters luôn được khởi tạo
                if (!isset($filters)) {
                    $filters = [];
                }
                $hasHotelFilters = !empty($filters['location']) || !empty($filters['checkin']) || !empty($filters['checkout']) || 
                                 !empty($filters['region']) || !empty($filters['city']) || !empty($filters['price_min']) || 
                                 !empty($filters['price_max']) || !empty($filters['stars']) || !empty($filters['rating']) || 
                                 (isset($filters['sort']) && $filters['sort'] !== 'latest');
                ?>
                <?php if ($hasHotelFilters): ?>
                <div id="results-count-hotel" style="margin-bottom: 2rem; padding: 1rem; background: #f1f5f9; border-radius: 10px; border-left: 4px solid #dc2626;" data-aos="fade-up">
                    <p style="margin: 0; color: #1e293b; font-weight: 600;">
                        <i class="fas fa-info-circle" style="color: #dc2626; margin-right: 0.5rem;"></i>
                        Tìm thấy <strong style="color: #dc2626;" id="results-count-number-hotel"><?php echo !empty($hotels) && is_array($hotels) ? count($hotels) : 0; ?></strong> khách sạn phù hợp với tiêu chí của bạn
                    </p>
                </div>
                <?php else: ?>
                <div id="results-count-hotel" style="display: none; margin-bottom: 2rem; padding: 1rem; background: #f1f5f9; border-radius: 10px; border-left: 4px solid #dc2626;" data-aos="fade-up">
                    <p style="margin: 0; color: #1e293b; font-weight: 600;">
                        <i class="fas fa-info-circle" style="color: #dc2626; margin-right: 0.5rem;"></i>
                        Tìm thấy <strong style="color: #dc2626;" id="results-count-number-hotel">0</strong> khách sạn phù hợp với tiêu chí của bạn
                    </p>
                </div>
                <?php endif; ?>

                <div id="hotels-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
                    <?php if (!empty($hotels) && is_array($hotels) && count($hotels) > 0): ?>
                        <?php foreach ($hotels as $index => $hotel): ?>
                        <div class="hotel-card" data-aos="zoom-in" data-aos-delay="<?php echo ($index % 3) * 100; ?>" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;">
                            <div style="position: relative; overflow: hidden;">
                                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                                    <i class="fas fa-star" style="color: #fbbf24;"></i> <?php echo number_format($hotel->rating ?? 4.8, 1); ?>
                                </div>
                                <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none; transition: all 0.3s;">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <?php $hotelDetailUrl = SITE_URL . '/hotel/detail/' . $hotel->id; ?>
                                <a href="<?php echo $hotelDetailUrl; ?>" style="display: block;">
                                    <img src="<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place<?php echo ($index % 4) + 1; ?>.jpg" alt="<?php echo htmlspecialchars($hotel->name); ?>" style="width: 100%; height: 250px; object-fit: cover; display: block;">
                                </a>
                            </div>
                            <div style="padding: 1.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                                    <i class="fas fa-map-marker-alt" style="color: #dc2626;"></i>
                                    <span><?php echo htmlspecialchars($hotel->address ?? 'Việt Nam'); ?></span>
                                </div>
                                <h5 style="margin-bottom: 0.75rem;">
                                    <a href="<?php echo SITE_URL; ?>/hotel/detail/<?php echo $hotel->id; ?>" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'"><?php echo htmlspecialchars($hotel->name); ?></a>
                                </h5>
                                <?php if (!empty($hotel->owner_name)): ?>
                                    <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                        <i class="fas fa-user-tie" style="color: #0ea5e9; margin-right: 0.25rem;"></i>
                                        <?php echo htmlspecialchars($hotel->owner_name); ?>
                                    </p>
                                <?php endif; ?>
                                <div style="margin-bottom: 1.5rem;">
                                    <span style="background: #f1f5f9; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;"><?php echo $hotel->type ?? 'Khách sạn'; ?></span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                                        <span><?php echo number_format($hotel->price ?? 2000000); ?>đ</span>
                                        <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/đêm</span>
                                    </span>
                                    <a href="<?php echo SITE_URL; ?>/hotel/detail/<?php echo $hotel->id; ?>" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'">
                                        Đặt phòng <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php elseif (isset($filters) && (!empty($filters['location']) || !empty($filters['checkin']) || !empty($filters['checkout']) || 
                              !empty($filters['region']) || !empty($filters['city']) || !empty($filters['price_min']) || 
                              !empty($filters['price_max']) || !empty($filters['stars']) || !empty($filters['rating']))): ?>
                        <!-- No results found -->
                        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                            <i class="fas fa-search" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1.5rem;"></i>
                            <h3 style="color: #1e293b; font-size: 1.5rem; margin-bottom: 1rem;">Không tìm thấy khách sạn phù hợp</h3>
                            <p style="color: #64748b; margin-bottom: 2rem;">Vui lòng thử lại với các tiêu chí khác hoặc <a href="<?php echo SITE_URL; ?>/hotel" style="color: #dc2626; text-decoration: none; font-weight: 600;">xem tất cả khách sạn</a></p>
                        </div>
                    <?php else: ?>
                        <!-- Default hotels -->
                        <div class="hotel-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;">
                            <div style="position: relative; overflow: hidden;">
                                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                                    <i class="fas fa-star" style="color: #fbbf24;"></i> 4.9
                                </div>
                                <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none; transition: all 0.3s;">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/hotel/detail/1" style="display: block;">
                                    <img src="<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place1.jpg" alt="Hotel Đà Lạt" style="width: 100%; height: 250px; object-fit: cover; display: block;">
                                </a>
                            </div>
                            <div style="padding: 1.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                                    <i class="fas fa-map-marker-alt" style="color: #dc2626;"></i>
                                    <span>02 Trần Phú, Phường 3, Đà Lạt</span>
                                </div>
                                <h5 style="margin-bottom: 0.75rem;">
                                    <a href="<?php echo SITE_URL; ?>/hotel/detail/1" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">Dalat Palace Heritage Hotel</a>
                                </h5>
                                <div style="margin-bottom: 1.5rem;">
                                    <span style="background: #f1f5f9; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">Khách sạn 5 sao</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                                        <span>2.500.000đ</span>
                                        <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/đêm</span>
                                    </span>
                                    <a href="<?php echo SITE_URL; ?>/hotel/detail/1" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;">
                                        Đặt phòng <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="hotel-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;">
                            <div style="position: relative; overflow: hidden;">
                                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                                    <i class="fas fa-star" style="color: #fbbf24;"></i> 4.8
                                </div>
                                <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none; transition: all 0.3s;">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/hotel/detail/2" style="display: block;">
                                    <img src="<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place2.jpg" alt="Hotel Hà Nội" style="width: 100%; height: 250px; object-fit: cover; display: block;">
                                </a>
                            </div>
                            <div style="padding: 1.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                                    <i class="fas fa-map-marker-alt" style="color: #dc2626;"></i>
                                    <span>15 Ngô Quyền, Hoàn Kiếm, Hà Nội</span>
                                </div>
                                <h5 style="margin-bottom: 0.75rem;">
                                    <a href="<?php echo SITE_URL; ?>/hotel/detail/2" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">Sofitel Legend Metropole</a>
                                </h5>
                                <div style="margin-bottom: 1.5rem;">
                                    <span style="background: #f1f5f9; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">Khách sạn lịch sử</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                                        <span>3.800.000đ</span>
                                        <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/đêm</span>
                                    </span>
                                    <a href="<?php echo SITE_URL; ?>/hotel/detail/2" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;">
                                        Đặt phòng <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="hotel-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;">
                            <div style="position: relative; overflow: hidden;">
                                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                                    <i class="fas fa-star" style="color: #fbbf24;"></i> 5.0
                                </div>
                                <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none; transition: all 0.3s;">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/hotel/detail/3" style="display: block;">
                                    <img src="<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place3.jpg" alt="Resort Phú Quốc" style="width: 100%; height: 250px; object-fit: cover; display: block;">
                                </a>
                            </div>
                            <div style="padding: 1.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                                    <i class="fas fa-map-marker-alt" style="color: #dc2626;"></i>
                                    <span>Bãi Dài, Phú Quốc, Kiên Giang</span>
                                </div>
                                <h5 style="margin-bottom: 0.75rem;">
                                    <a href="<?php echo SITE_URL; ?>/hotel/detail/3" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">InterContinental Phu Quoc</a>
                                </h5>
                                <div style="margin-bottom: 1.5rem;">
                                    <span style="background: #f1f5f9; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">Resort cao cấp</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                                        <span>4.200.000đ</span>
                                        <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/đêm</span>
                                    </span>
                                    <a href="<?php echo SITE_URL; ?>/hotel/detail/3" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;">
                                        Đặt phòng <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="hotel-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;">
                            <div style="position: relative; overflow: hidden;">
                                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                                    <i class="fas fa-star" style="color: #fbbf24;"></i> 4.7
                                </div>
                                <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none; transition: all 0.3s;">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/hotel/detail/4" style="display: block;">
                                    <img src="<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place4.jpg" alt="Hotel TP.HCM" style="width: 100%; height: 250px; object-fit: cover; display: block;">
                                </a>
                            </div>
                            <div style="padding: 1.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                                    <i class="fas fa-map-marker-alt" style="color: #dc2626;"></i>
                                    <span>2 Lam Sơn Square, Quận 1, TP.HCM</span>
                                </div>
                                <h5 style="margin-bottom: 0.75rem;">
                                    <a href="<?php echo SITE_URL; ?>/hotel/detail/4" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">Park Hyatt Saigon</a>
                                </h5>
                                <div style="margin-bottom: 1.5rem;">
                                    <span style="background: #f1f5f9; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">Khách sạn sang trọng</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                                        <span>3.200.000đ</span>
                                        <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/đêm</span>
                                    </span>
                                    <a href="<?php echo SITE_URL; ?>/hotel/detail/4" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;">
                                        Đặt phòng <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <!-- Hotels Area end -->

<style>
.hotel-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

@media (max-width: 768px) {
    .hotel-card {
        min-width: 100%;
    }
    
    div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
    }
}
</style>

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

#advanced-filters-hotel {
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

@media (max-width: 768px) {
    .voice-search-wrapper {
        flex-direction: column !important;
    }
    
    .voice-search-wrapper button[type="submit"] {
        width: 100% !important;
    }
}
</style>

<script>
function toggleAdvancedFiltersHotel() {
    const advancedFilters = document.getElementById('advanced-filters-hotel');
    const filterArrow = document.getElementById('filter-arrow-hotel');
    const filterText = document.getElementById('filter-text-hotel');
    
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

document.addEventListener('DOMContentLoaded', function() {
    // Auto-show advanced filters if any filter is active
    const hasActiveFilters = <?php echo $hasHotelFilters ? 'true' : 'false'; ?>;
    if (hasActiveFilters) {
        const advancedFilters = document.getElementById('advanced-filters-hotel');
        const filterArrow = document.getElementById('filter-arrow-hotel');
        const filterText = document.getElementById('filter-text-hotel');
        if (advancedFilters) advancedFilters.style.display = 'block';
        if (filterArrow) filterArrow.style.transform = 'rotate(180deg)';
        if (filterText) filterText.textContent = 'Ẩn bộ lọc nâng cao';
    }
    
    // Handle filter tabs
    const filterTabs = document.querySelectorAll('.filter-tab');
    const form = document.getElementById('hotel-search-form');
    
    if (filterTabs.length > 0 && form) {
        filterTabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                if (this.classList.contains('active')) {
                    if (!this.dataset.region && !this.dataset.sort) {
                        return;
                    }
                    this.classList.remove('active');
                    if (this.dataset.region) {
                        const regionSelect = document.getElementById('hotel-region');
                        if (regionSelect) regionSelect.value = '';
                    }
                    if (this.dataset.sort) {
                        const sortSelect = document.getElementById('hotel-sort');
                        if (sortSelect) sortSelect.value = 'latest';
                    }
                    // Use AJAX if filters are active, otherwise submit normally
                    if (hasActiveFiltersHotel()) {
                        loadHotelsAjax();
                    } else if (form) {
                        form.submit();
                    }
                    return;
                }
                
                filterTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                if (this.dataset.region) {
                    const regionSelect = document.getElementById('hotel-region');
                    if (regionSelect) regionSelect.value = this.dataset.region;
                    const sortSelect = document.getElementById('hotel-sort');
                    if (sortSelect) sortSelect.value = 'latest';
                }
                if (this.dataset.sort) {
                    const sortSelect = document.getElementById('hotel-sort');
                    if (sortSelect) sortSelect.value = this.dataset.sort;
                    const regionSelect = document.getElementById('hotel-region');
                    if (regionSelect) regionSelect.value = '';
                }
                if (!this.dataset.region && !this.dataset.sort) {
                    const regionSelect = document.getElementById('hotel-region');
                    if (regionSelect) regionSelect.value = '';
                    const sortSelect = document.getElementById('hotel-sort');
                    if (sortSelect) sortSelect.value = 'latest';
                }
                
                // Use AJAX if filters are active, otherwise submit normally
                if (hasActiveFiltersHotel()) {
                    loadHotelsAjax();
                } else if (form) {
                    form.submit();
                }
            });
        });
    }
    
    const checkinInput = document.querySelector('input[name="checkin"]');
    const checkoutInput = document.querySelector('input[name="checkout"]');

    // Validate check-out phải sau check-in
    if (checkinInput && checkoutInput) {
        checkinInput.addEventListener('change', function() {
            if (this.value) {
                const checkinDate = new Date(this.value);
                checkinDate.setDate(checkinDate.getDate() + 1);
                const minCheckout = checkinDate.toISOString().split('T')[0];
                checkoutInput.min = minCheckout;
                
                // Nếu check-out đã chọn và nhỏ hơn check-in mới, reset check-out
                if (checkoutInput.value && checkoutInput.value <= this.value) {
                    checkoutInput.value = '';
                }
            }
        });

        checkoutInput.addEventListener('change', function() {
            if (this.value && checkinInput.value) {
                if (this.value <= checkinInput.value) {
                    alert('Ngày check-out phải sau ngày check-in!');
                    this.value = '';
                }
            }
        });
    }

    // Function to format prices before submit
    function formatPricesBeforeSubmit() {
        const priceMinInput = document.querySelector('input[name="price_min"]');
        const priceMaxInput = document.querySelector('input[name="price_max"]');
        
        if (priceMinInput && priceMinInput.value) {
            let priceMin = parseFloat(priceMinInput.value);
            if (priceMin > 0 && priceMin < 1000000) {
                priceMinInput.value = Math.round(priceMin * 1000000);
            }
        }
        if (priceMaxInput && priceMaxInput.value) {
            let priceMax = parseFloat(priceMaxInput.value);
            if (priceMax > 0 && priceMax < 1000000) {
                priceMaxInput.value = Math.round(priceMax * 1000000);
            }
        }
    }

    // Function to check if there are active filters
    function hasActiveFiltersHotel() {
        const location = document.getElementById('hotel-search-input')?.value.trim() || '';
        const checkin = document.querySelector('input[name="checkin"]')?.value || '';
        const checkout = document.querySelector('input[name="checkout"]')?.value || '';
        const region = document.getElementById('hotel-region')?.value || '';
        const city = document.querySelector('input[name="city"]')?.value.trim() || '';
        const priceMin = document.querySelector('input[name="price_min"]')?.value || '';
        const priceMax = document.querySelector('input[name="price_max"]')?.value || '';
        const stars = document.querySelector('select[name="stars"]')?.value || '';
        const rating = document.querySelector('select[name="rating"]')?.value || '';
        const sort = document.getElementById('hotel-sort')?.value || 'latest';
        
        return !!(location || checkin || checkout || region || city || priceMin || priceMax || stars || rating || sort !== 'latest');
    }

    // Function to load hotels via AJAX
    async function loadHotelsAjax() {
        const form = document.getElementById('hotel-search-form');
        if (!form) return;
        
        formatPricesBeforeSubmit();
        
        const formData = new FormData(form);
        const params = new URLSearchParams();
        
        // Add all form data to params
        for (const [key, value] of formData.entries()) {
            if (value) params.append(key, value);
        }
        
        // Update URL without reload
        const newUrl = window.location.origin + window.location.pathname + '?' + params.toString();
        window.history.pushState({}, '', newUrl);
        
        // Show loading state
        const container = document.getElementById('hotels-container');
        if (container) {
            container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem;"><i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: #dc2626;"></i><p style="margin-top: 1rem; color: #64748b;">Đang tải...</p></div>';
        }
        
        try {
            const response = await fetch('<?php echo SITE_URL; ?>/hotel/searchAjax?' + params.toString());
            
            if (!response.ok) {
                throw new Error('HTTP error! status: ' + response.status);
            }
            
            const data = await response.json();
            
            if (data.success) {
                // Update results count
                const resultsCount = document.getElementById('results-count-hotel');
                const resultsCountNumber = document.getElementById('results-count-number-hotel');
                if (resultsCount && resultsCountNumber) {
                    if (data.hasFilters) {
                        resultsCount.style.display = 'block';
                        resultsCountNumber.textContent = data.count || 0;
                    } else {
                        resultsCount.style.display = 'none';
                    }
                }
                
                // Update clear filters button visibility
                const clearFiltersBtn = document.getElementById('clear-filters-hotel');
                if (clearFiltersBtn) {
                    clearFiltersBtn.style.display = data.hasFilters ? 'inline-flex' : 'none';
                }
                
                // Render hotels
                renderHotels(data.hotels || []);
            } else {
                const errorMsg = data.error || 'Có lỗi xảy ra khi tải dữ liệu';
                if (container) {
                    container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem;"><p style="color: #dc2626;">' + errorMsg + '</p></div>';
                }
            }
        } catch (error) {
            console.error('Error loading hotels:', error);
            if (container) {
                container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem;"><p style="color: #dc2626;">Có lỗi xảy ra khi tải dữ liệu. Vui lòng thử lại.</p></div>';
            }
        }
    }

    // Function to render hotel cards
    function renderHotels(hotels) {
        const container = document.getElementById('hotels-container');
        if (!container) return;
        
        if (!hotels || hotels.length === 0) {
            container.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);"><i class="fas fa-search" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1.5rem;"></i><h3 style="color: #1e293b; font-size: 1.5rem; margin-bottom: 1rem;">Không tìm thấy khách sạn phù hợp</h3><p style="color: #64748b; margin-bottom: 2rem;">Vui lòng thử lại với các tiêu chí khác hoặc <a href="<?php echo SITE_URL; ?>/hotel" style="color: #dc2626; text-decoration: none; font-weight: 600;">xem tất cả khách sạn</a></p></div>';
            return;
        }
        
        let html = '';
        hotels.forEach((hotel, index) => {
            if (!hotel || !hotel.id) return;
            
            // Process image URL
            // Process image URL
            let imageUrl = hotel.image || '';
            const defaultImageIndex = (index % 4) + 1;
            const defaultImage = '<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place' + defaultImageIndex + '.jpg';
            
            if (!imageUrl) {
                imageUrl = defaultImage;
            } else if (imageUrl.indexOf('http') === 0) {
                // Full URL, keep as is
            } else if (imageUrl.indexOf('public/') === 0) {
                imageUrl = '<?php echo SITE_URL; ?>/' + imageUrl;
            } else if (imageUrl.indexOf('images/') === 0) {
                imageUrl = '<?php echo SITE_URL; ?>/public/' + imageUrl;
            } else {
                // Assume it's a filename in public/assets/images/destinations/
                imageUrl = '<?php echo SITE_URL; ?>/public/assets/images/destinations/' + imageUrl;
            }
            
            const detailUrl = '<?php echo SITE_URL; ?>/hotel/detail/' + (hotel.id || '');
            const rating = parseFloat(hotel.rating) || 4.8;
            const price = parseInt(hotel.price) || 2000000;
            const address = hotel.address || hotel.city || 'Việt Nam';
            const ownerName = hotel.owner_name || '';
            // Calculate type from stars if not provided
            let hotelType = hotel.type || 'Khách sạn';
            if (!hotel.type && hotel.stars) {
                hotelType = 'Khách sạn ' + hotel.stars + ' sao';
            }
            const hotelName = (hotel.name || '').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            const safeAddress = (address || '').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            
            html += `
                <div class="hotel-card" data-aos="zoom-in" data-aos-delay="${(index % 3) * 100}" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;">
                    <div style="position: relative; overflow: hidden;">
                        <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                            <i class="fas fa-star" style="color: #fbbf24;"></i> ${rating.toFixed(1)}
                        </div>
                        <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none; transition: all 0.3s;">
                            <i class="fas fa-heart"></i>
                        </a>
                        <a href="${detailUrl}" style="display: block;">
                            <img src="${imageUrl}" 
                                 alt="${hotelName}"
                                 onerror="this.onerror=null; this.src='${defaultImage}';"
                                 style="width: 100%; height: 250px; object-fit: cover; display: block;">
                        </a>
                    </div>
                    <div style="padding: 1.5rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                            <i class="fas fa-map-marker-alt" style="color: #dc2626;"></i>
                            <span>${safeAddress}</span>
                        </div>
                        <h5 style="margin-bottom: 0.75rem;">
                            <a href="${detailUrl}" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">${hotelName}</a>
                        </h5>
                        ${ownerName ? `<p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;"><i class="fas fa-user-tie" style="color: #0ea5e9; margin-right: 0.25rem;"></i>${(ownerName || '').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;')}</p>` : ''}
                        <div style="margin-bottom: 1.5rem;">
                            <span style="background: #f1f5f9; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">${(hotelType || 'Khách sạn').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;')}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                            <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                                <span>${price.toLocaleString('vi-VN')}đ</span>
                                <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/đêm</span>
                            </span>
                            <a href="${detailUrl}" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'">
                                Đặt phòng <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
    }

    // Validate form trước khi submit
    if (form) {
        form.addEventListener('submit', function(e) {
            if (checkinInput && checkoutInput) {
                if (checkinInput.value && checkoutInput.value) {
                    if (checkoutInput.value <= checkinInput.value) {
                        e.preventDefault();
                        alert('Ngày check-out phải sau ngày check-in!');
                        return false;
                    }
                }
            }
            
            // Use AJAX if filters are active
            if (hasActiveFiltersHotel()) {
                e.preventDefault();
                loadHotelsAjax();
            }
            // If no filters, allow normal form submission (full page reload)
        });
    }

    // Handle select changes (auto-submit)
    const regionSelect = document.getElementById('hotel-region');
    const sortSelect = document.getElementById('hotel-sort');
    const starsSelect = document.querySelector('select[name="stars"]');
    const ratingSelect = document.querySelector('select[name="rating"]');
    const cityInput = document.querySelector('input[name="city"]');
    const priceMinInput = document.querySelector('input[name="price_min"]');
    const priceMaxInput = document.querySelector('input[name="price_max"]');
    
    if (regionSelect) {
        regionSelect.addEventListener('change', function() {
            if (hasActiveFiltersHotel()) {
                loadHotelsAjax();
            } else if (form) {
                form.submit();
            }
        });
    }
    
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            if (hasActiveFiltersHotel()) {
                loadHotelsAjax();
            } else if (form) {
                form.submit();
            }
        });
    }
    
    if (starsSelect) {
        starsSelect.addEventListener('change', function() {
            if (hasActiveFiltersHotel()) {
                loadHotelsAjax();
            } else if (form) {
                form.submit();
            }
        });
    }
    
    if (ratingSelect) {
        ratingSelect.addEventListener('change', function() {
            if (hasActiveFiltersHotel()) {
                loadHotelsAjax();
            } else if (form) {
                form.submit();
            }
        });
    }
    
    // Handle city input (auto-submit after delay)
    if (cityInput) {
        let cityTimeout;
        cityInput.addEventListener('input', function() {
            clearTimeout(cityTimeout);
            cityTimeout = setTimeout(() => {
                if (hasActiveFiltersHotel()) {
                    loadHotelsAjax();
                } else if (form) {
                    form.submit();
                }
            }, 500);
        });
        
        cityInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(cityTimeout);
                if (hasActiveFiltersHotel()) {
                    loadHotelsAjax();
                } else if (form) {
                    form.submit();
                }
            }
        });
    }
    
    // Handle location input (auto-submit after delay)
    const locationInput = document.getElementById('hotel-search-input');
    if (locationInput) {
        let locationTimeout;
        locationInput.addEventListener('input', function() {
            clearTimeout(locationTimeout);
            locationTimeout = setTimeout(() => {
                if (hasActiveFiltersHotel()) {
                    loadHotelsAjax();
                } else if (form) {
                    form.submit();
                }
            }, 500);
        });
        
        locationInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(locationTimeout);
                if (hasActiveFiltersHotel()) {
                    loadHotelsAjax();
                } else if (form) {
                    form.submit();
                }
            }
        });
    }
    
    // Handle price inputs (auto-submit after delay)
    if (priceMinInput) {
        let priceMinTimeout;
        priceMinInput.addEventListener('input', function() {
            clearTimeout(priceMinTimeout);
            priceMinTimeout = setTimeout(() => {
                if (hasActiveFiltersHotel()) {
                    loadHotelsAjax();
                } else if (form) {
                    form.submit();
                }
            }, 500);
        });
    }
    
    if (priceMaxInput) {
        let priceMaxTimeout;
        priceMaxInput.addEventListener('input', function() {
            clearTimeout(priceMaxTimeout);
            priceMaxTimeout = setTimeout(() => {
                if (hasActiveFiltersHotel()) {
                    loadHotelsAjax();
                } else if (form) {
                    form.submit();
                }
            }, 500);
        });
    }
    
    // Handle checkin/checkout changes
    if (checkinInput) {
        checkinInput.addEventListener('change', function() {
            if (hasActiveFiltersHotel()) {
                loadHotelsAjax();
            } else if (form) {
                form.submit();
            }
        });
    }
    
    if (checkoutInput) {
        checkoutInput.addEventListener('change', function() {
            if (hasActiveFiltersHotel()) {
                loadHotelsAjax();
            } else if (form) {
                form.submit();
            }
        });
    }
    
    // Handle clear filters button
    const clearFiltersBtn = document.getElementById('clear-filters-hotel');
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // Redirect to base URL without filters (full page reload)
            window.location.href = '<?php echo SITE_URL; ?>/hotel';
        });
    }
});
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
