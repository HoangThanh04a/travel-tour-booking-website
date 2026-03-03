<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

        <!-- Page Header -->
        <section class="page-header" data-aos="fade-down">
            <div class="container">
                <h1 data-aos="fade-up" data-aos-delay="100">Tour Du Lịch</h1>
                <p data-aos="fade-up" data-aos-delay="200">Khám phá những chuyến đi tuyệt vời cùng TripAI</p>
            </div>
        </section>
        
        
        <!-- Tours Area start -->
        <section class="section" style="padding: 80px 0; background: #f8f9fa;">
            <div class="container">
                <div style="text-align: center; margin-bottom: 3rem;" data-aos="fade-up">
                    <h2 style="font-size: 2.5rem; color: #1e293b; font-weight: 700; margin-bottom: 1rem;">Khám phá các tour du lịch tuyệt vời</h2>
                    <p style="font-size: 1.25rem; color: #64748b; margin-bottom: 2rem;">Hơn <span style="color: #dc2626; font-weight: 700;">1000+</span> tour được yêu thích nhất</p>
                </div>

                <!-- Search and Filter Bar -->
                <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 3rem;" data-aos="fade-up" data-aos-delay="100">
                    <form method="GET" action="<?php echo SITE_URL; ?>/tour" id="tour-search-form">
                        <!-- Hidden input for departure_type filter -->
                        <input type="hidden" name="departure_type" id="tour-departure-type" value="<?php echo htmlspecialchars($_GET['departure_type'] ?? ''); ?>">
                        
                        <!-- Main Search Bar -->
                        <div style="margin-bottom: 1.5rem;">
                            <div class="voice-search-wrapper" style="position: relative; width: 100%; display: flex; align-items: center; gap: 1rem;">
                                <div style="flex: 1; position: relative;">
                                    <input type="text" 
                                           name="search" 
                                           value="<?php echo htmlspecialchars($keyword ?? ''); ?>" 
                                           placeholder="Tìm kiếm tour, địa điểm, mô tả..."
                                           id="tour-search-input"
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
                            <button type="button" class="filter-tab <?php echo empty($_GET['region']) && empty($selectedType) && empty($_GET['departure_type']) && (empty($selectedSort) || $selectedSort === 'latest') ? 'active' : ''; ?>" data-region="" data-type="" data-departure_type="" data-sort="" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Tất cả</button>
                            <button type="button" class="filter-tab <?php echo (isset($_GET['region']) && $_GET['region'] === 'north') ? 'active' : ''; ?>" data-region="north" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Miền Bắc</button>
                            <button type="button" class="filter-tab <?php echo (isset($_GET['region']) && $_GET['region'] === 'central') ? 'active' : ''; ?>" data-region="central" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Miền Trung</button>
                            <button type="button" class="filter-tab <?php echo (isset($_GET['region']) && $_GET['region'] === 'south') ? 'active' : ''; ?>" data-region="south" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Miền Nam</button>
                            <button type="button" class="filter-tab <?php echo (isset($_GET['departure_type']) && $_GET['departure_type'] === 'flexible') ? 'active' : ''; ?>" data-departure_type="flexible" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Tour riêng</button>
                            <button type="button" class="filter-tab <?php echo (isset($_GET['departure_type']) && $_GET['departure_type'] === 'fixed') ? 'active' : ''; ?>" data-departure_type="fixed" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Tour ghép đoàn</button>
                            <button type="button" class="filter-tab <?php echo (isset($selectedSort) && $selectedSort === 'popular') ? 'active' : ''; ?>" data-sort="popular" style="padding: 0.75rem 1.5rem; border: 2px solid #e2e8f0; border-radius: 25px; background: white; color: #64748b; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s;"
                                    onmouseover="if(!this.classList.contains('active')) { this.style.borderColor='#dc2626'; this.style.color='#dc2626'; }"
                                    onmouseout="if(!this.classList.contains('active')) { this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; }">Phổ biến</button>
                        </div>

                        <!-- Advanced Filters (Collapsible) -->
                        <div id="advanced-filters-tour" style="display: none;">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem;">

                            <!-- Region Filter -->
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-map" style="color: #dc2626; margin-right: 0.5rem;"></i>Miền
                                </label>
                                <select name="region" 
                                        id="tour-region"
                                            style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                            onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                    <option value="">Tất cả miền</option>
                                    <option value="north" <?php echo (isset($_GET['region']) && $_GET['region'] === 'north') ? 'selected' : ''; ?>>Miền Bắc</option>
                                    <option value="central" <?php echo (isset($_GET['region']) && $_GET['region'] === 'central') ? 'selected' : ''; ?>>Miền Trung</option>
                                    <option value="south" <?php echo (isset($_GET['region']) && $_GET['region'] === 'south') ? 'selected' : ''; ?>>Miền Nam</option>
                                </select>
                            </div>

                            <!-- Province/Destination Filter -->
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-map-marker-alt" style="color: #dc2626; margin-right: 0.5rem;"></i>Điểm đến
                                </label>
                                <select name="province" 
                                        id="tour-province"
                                            style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                            onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                    <option value="">Tất cả tỉnh thành</option>
                                    <?php if (isset($_GET['province']) && !empty($_GET['province'])): ?>
                                        <option value="<?php echo htmlspecialchars($_GET['province']); ?>" selected><?php echo htmlspecialchars($_GET['province']); ?></option>
                                    <?php endif; ?>
                                </select>
                            </div>

                                <!-- Duration Filter -->
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-calendar-day" style="color: #dc2626; margin-right: 0.5rem;"></i>Số ngày
                                    </label>
                                    <select name="duration" 
                                            id="tour-duration"
                                            style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                            onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                        <option value="">Tất cả</option>
                                        <option value="1" <?php echo (isset($_GET['duration']) && $_GET['duration'] === '1') ? 'selected' : ''; ?>>1 ngày</option>
                                        <option value="2" <?php echo (isset($_GET['duration']) && $_GET['duration'] === '2') ? 'selected' : ''; ?>>2 ngày</option>
                                        <option value="3" <?php echo (isset($_GET['duration']) && $_GET['duration'] === '3') ? 'selected' : ''; ?>>3 ngày</option>
                                        <option value="4" <?php echo (isset($_GET['duration']) && $_GET['duration'] === '4') ? 'selected' : ''; ?>>4 ngày</option>
                                        <option value="5" <?php echo (isset($_GET['duration']) && $_GET['duration'] === '5') ? 'selected' : ''; ?>>5 ngày</option>
                                        <option value="6+" <?php echo (isset($_GET['duration']) && $_GET['duration'] === '6+') ? 'selected' : ''; ?>>6+ ngày</option>
                                    </select>
                        </div>

                                <!-- Number of People Filter -->
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-users" style="color: #dc2626; margin-right: 0.5rem;"></i>Số người
                                    </label>
                                    <select name="people" 
                                            id="tour-people"
                                            style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                            onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                        <option value="">Tất cả</option>
                                        <option value="1-2" <?php echo (isset($_GET['people']) && $_GET['people'] === '1-2') ? 'selected' : ''; ?>>1-2 người</option>
                                        <option value="3-5" <?php echo (isset($_GET['people']) && $_GET['people'] === '3-5') ? 'selected' : ''; ?>>3-5 người</option>
                                        <option value="6-10" <?php echo (isset($_GET['people']) && $_GET['people'] === '6-10') ? 'selected' : ''; ?>>6-10 người</option>
                                        <option value="11-20" <?php echo (isset($_GET['people']) && $_GET['people'] === '11-20') ? 'selected' : ''; ?>>11-20 người</option>
                                        <option value="20+" <?php echo (isset($_GET['people']) && $_GET['people'] === '20+') ? 'selected' : ''; ?>>20+ người</option>
                                    </select>
                                </div>

                            <!-- Price Range -->
                                <div style="grid-column: span 2;">
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-money-bill-wave" style="color: #dc2626; margin-right: 0.5rem;"></i>Chi phí (triệu VNĐ)
                                </label>
                                <div style="display: flex; gap: 0.75rem; align-items: center;">
                                    <div style="flex: 1;">
                                        <input type="text" 
                                               name="price_min" 
                                               id="tour-price-min"
                                                   placeholder="Từ (ví dụ: 1)"
                                               value="<?php 
                                                   if (isset($_GET['price_min']) && !empty($_GET['price_min'])) {
                                                       $priceMin = (int)$_GET['price_min'];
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
                                               id="tour-price-max"
                                                   placeholder="Đến (ví dụ: 20)"
                                               value="<?php 
                                                   if (isset($_GET['price_max']) && !empty($_GET['price_max'])) {
                                                       $priceMax = (int)$_GET['price_max'];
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

                                <!-- Type Filter -->
                            <?php if (!empty($tourTypes) && is_array($tourTypes) && count($tourTypes) > 0): ?>
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-filter" style="color: #dc2626; margin-right: 0.5rem;"></i>Phân loại
                                </label>
                                <select name="type" 
                                            style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                            onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                    <option value="">Tất cả</option>
                                    <?php foreach ($tourTypes as $tourType): ?>
                                        <?php if (isset($tourType->type) && !empty($tourType->type)): ?>
                                            <option value="<?php echo htmlspecialchars($tourType->type); ?>" 
                                                    <?php echo (isset($selectedType) && $selectedType === $tourType->type) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($tourType->type); ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php endif; ?>

                            <!-- Sort Filter -->
                                <div>
                                    <label style="display: block; margin-bottom: 0.75rem; color: #1e293b; font-weight: 600; font-size: 0.9rem;">
                                        <i class="fas fa-sort" style="color: #dc2626; margin-right: 0.5rem;"></i>Sắp xếp
                                </label>
                                <select name="sort" 
                                            id="tour-sort"
                                            style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; background: white; cursor: pointer; transition: all 0.3s;"
                                            onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220, 38, 38, 0.1)';"
                                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                    <option value="latest" <?php echo (isset($selectedSort) && $selectedSort === 'latest') ? 'selected' : ''; ?>>Mới nhất</option>
                                    <option value="popular" <?php echo (isset($selectedSort) && $selectedSort === 'popular') ? 'selected' : ''; ?>>Phổ biến</option>
                                    <option value="rating" <?php echo (isset($selectedSort) && $selectedSort === 'rating') ? 'selected' : ''; ?>>Đánh giá cao</option>
                                    <option value="price_asc" <?php echo (isset($selectedSort) && $selectedSort === 'price_asc') ? 'selected' : ''; ?>>Giá tăng dần</option>
                                    <option value="price_desc" <?php echo (isset($selectedSort) && $selectedSort === 'price_desc') ? 'selected' : ''; ?>>Giá giảm dần</option>
                                </select>
                            </div>
                            </div>
                            </div>

                        <!-- Toggle Advanced Filters Button -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                                <button type="button" 
                                    id="toggle-advanced-filters-tour"
                                    onclick="toggleAdvancedFiltersTour()"
                                    style="background: transparent; border: none; color: #dc2626; font-weight: 600; font-size: 0.95rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0; transition: color 0.3s;"
                                    onmouseover="this.style.color='#b91c1c';"
                                    onmouseout="this.style.color='#dc2626';">
                                <i class="fas fa-filter" id="filter-icon-tour"></i>
                                <span id="filter-text-tour">Bộ lọc nâng cao</span>
                                <i class="fas fa-chevron-down" id="filter-arrow-tour" style="font-size: 0.75rem; transition: transform 0.3s;"></i>
                                </button>

                            <!-- Clear Filters Button -->
                            <?php 
                            $hasTourFilters = !empty($keyword) || !empty($selectedType) || !empty($_GET['departure_type']) || 
                                             !empty($_GET['province']) || !empty($_GET['price_min']) || !empty($_GET['price_max']) || 
                                             !empty($_GET['duration']) || !empty($_GET['people']) || 
                                             (isset($selectedSort) && $selectedSort !== 'latest');
                            ?>
                            <a href="<?php echo SITE_URL; ?>/tour" 
                               id="clear-filters-tour"
                               style="color: #64748b; text-decoration: none; font-size: 0.9rem; display: <?php echo $hasTourFilters ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 0.5rem; transition: color 0.3s; font-weight: 600; cursor: pointer;"
                               onmouseover="this.style.color='#dc2626';"
                               onmouseout="this.style.color='#64748b';">
                                <i class="fas fa-times-circle"></i> Xóa bộ lọc
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Results Count -->
                <div id="results-count-tour" style="margin-bottom: 2rem; <?php 
                    $hasTourFilters = !empty($keyword ?? '') || !empty($selectedType ?? '') || !empty($_GET['departure_type']) || 
                                 !empty($_GET['province']) || !empty($_GET['price_min']) || !empty($_GET['price_max']) || 
                                 !empty($_GET['duration']) || !empty($_GET['people']) || 
                                 (isset($selectedSort) && $selectedSort !== 'latest');
                    echo $hasTourFilters ? '' : 'display: none;';
                ?>">
                    <div style="padding: 1rem; background: #f1f5f9; border-radius: 10px; border-left: 4px solid #dc2626;" data-aos="fade-up">
                        <p style="margin: 0; color: #1e293b; font-weight: 600;">
                            <i class="fas fa-info-circle" style="color: #dc2626; margin-right: 0.5rem;"></i>
                            Tìm thấy <strong style="color: #dc2626;" id="results-count-number-tour"><?php echo !empty($tours) && is_array($tours) ? count($tours) : 0; ?></strong> tour phù hợp với tiêu chí của bạn
                        </p>
                    </div>
                </div>

                <div id="tours-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
                    <?php if (!empty($tours) && is_array($tours) && count($tours) > 0): ?>
                        <?php foreach ($tours as $index => $tour): ?>
                        <div class="tour-card" data-aos="zoom-in" data-aos-delay="<?php echo ($index % 3) * 100; ?>" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; display: flex; flex-direction: column; height: 100%;">
                            <div style="position: relative; overflow: hidden;">
                                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                                    <i class="fas fa-star" style="color: #fbbf24;"></i> <?php echo number_format($tour->rating ?? 4.8, 1); ?>
                                </div>
                                <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none; transition: all 0.3s;">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <!-- Tour Type Badge -->
                                <?php
                                $departureType = $tour->departure_type ?? 'flexible';
                                if ($departureType === 'fixed') {
                                    $badgeText = 'Tour ghép đoàn';
                                    $badgeIcon = 'fa-users';
                                    $badgeColor = '#f59e0b';
                                    $badgeBg = '#fef3c7';
                                } else {
                                    $badgeText = 'Tour riêng';
                                    $badgeIcon = 'fa-calendar-alt';
                                    $badgeColor = '#10b981';
                                    $badgeBg = '#d1fae5';
                                }
                                ?>
                                <div style="position: absolute; bottom: 1rem; left: 1rem; background: <?php echo $badgeBg; ?>; color: <?php echo $badgeColor; ?>; padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 700; font-size: 0.875rem; border: 2px solid <?php echo $badgeColor; ?>;">
                                    <i class="fas <?php echo $badgeIcon; ?>" style="font-size: 0.875rem;"></i>
                                    <span><?php echo $badgeText; ?></span>
                                </div>
                                <?php
                                // Lấy image từ tour hoặc fallback
                                $tourImage = !empty($tour->image) ? $tour->image : (SITE_URL . '/public/assets/images/destinations/visiting-place' . (($index % 4) + 1) . '.jpg');
                                $tourDetailUrl = SITE_URL . '/tour/detail/' . $tour->id;
                                ?>
                                <a href="<?php echo $tourDetailUrl; ?>" style="display: block;">
                                    <img src="<?php echo htmlspecialchars($tourImage); ?>" alt="<?php echo htmlspecialchars($tour->name); ?>" style="width: 100%; height: 250px; object-fit: cover; display: block;" onerror="this.src='<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place<?php echo ($index % 4) + 1; ?>.jpg'">
                                </a>
                            </div>
                            <div style="padding: 1.5rem; display: flex; flex-direction: column; flex: 1;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                                    <i class="fas fa-calendar-alt" style="color: #dc2626;"></i>
                                    <span><?php echo $tour->duration ?? '3 ngày 2 đêm'; ?></span>
                                </div>
                                <h5 style="margin-bottom: 0.75rem; min-height: 3rem;">
                                    <a href="<?php echo SITE_URL; ?>/tour/detail/<?php echo $tour->id; ?>" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s; line-height: 1.4;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'"><?php echo htmlspecialchars($tour->name); ?></a>
                                </h5>
                                <?php if (!empty($tour->guide_name)): ?>
                                <div style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem; color: #64748b; font-size: 0.875rem;">
                                    <i class="fas fa-user-tie" style="color: #4285f4;"></i>
                                    <span><strong>Hướng dẫn viên:</strong> <?php echo htmlspecialchars($tour->guide_name); ?></span>
                                </div>
                                <?php endif; ?>
                                <div style="margin-bottom: 1rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <?php if (!empty($tour->type)): ?>
                                        <span style="background: #f1f5f9; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;"><?php echo htmlspecialchars($tour->type); ?></span>
                                    <?php endif; ?>
                                    <!-- Small badge for departure type -->
                                    <span style="background: <?php echo $badgeBg; ?>; color: <?php echo $badgeColor; ?>; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.375rem;">
                                        <i class="fas <?php echo $badgeIcon; ?>" style="font-size: 0.75rem;"></i>
                                        <span><?php echo $departureType === 'fixed' ? 'Giờ cố định' : 'Giờ linh hoạt'; ?></span>
                                    </span>
                                </div>
                                
                                <?php if ($departureType === 'fixed'): ?>
                                    <!-- Hiển thị các ngày khởi hành cho tour ghép -->
                                    <?php
                                    $fixedDates = [];
                                    if (!empty($tour->fixed_departure_dates)) {
                                        $fixedDates = json_decode($tour->fixed_departure_dates, true);
                                        if (!is_array($fixedDates)) $fixedDates = [];
                                    }
                                    $fixedDates = array_filter($fixedDates);
                                    sort($fixedDates);
                                    
                                    if (!empty($fixedDates)):
                                        // Hiển thị tối đa 3 ngày đầu tiên
                                        $displayDates = array_slice($fixedDates, 0, 3);
                                    ?>
                                        <div style="background: <?php echo $badgeBg; ?>; padding: 0.75rem; border-radius: 8px; border-left: 3px solid <?php echo $badgeColor; ?>; margin-bottom: 1rem;">
                                            <div style="color: <?php echo $badgeColor; ?>; font-size: 0.75rem; font-weight: 700; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.375rem;">
                                                <i class="fas fa-calendar-check" style="font-size: 0.75rem;"></i>
                                                <span>Ngày khởi hành:</span>
                                            </div>
                                            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                                                <?php foreach ($displayDates as $date): ?>
                                                    <span style="background: <?php echo $badgeColor; ?>; color: white; padding: 0.375rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600; white-space: nowrap;">
                                                        <?php echo date('d/m/Y', strtotime($date)); ?>
                                                    </span>
                                                <?php endforeach; ?>
                                                <?php if (count($fixedDates) > 3): ?>
                                                    <span style="background: <?php echo $badgeColor; ?>; color: white; padding: 0.375rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600; white-space: nowrap; opacity: 0.8;">
                                                        +<?php echo count($fixedDates) - 3; ?>
                                                    </span>
                                                <?php endif; ?>
                                </div>
                                </div>
                                    <?php else: ?>
                                        <!-- Placeholder để đảm bảo chiều cao đồng nhất -->
                                        <div style="margin-bottom: 1rem; min-height: 60px;"></div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <!-- Placeholder cho tour riêng để đảm bảo chiều cao đồng nhất -->
                                    <div style="margin-bottom: 1rem; min-height: 60px;"></div>
                                <?php endif; ?>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0; margin-top: auto;">
                                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                                        <span><?php echo number_format($tour->price ?? 2000000); ?>đ</span>
                                        <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/người</span>
                                    </span>
                                    <a href="<?php echo SITE_URL; ?>/tour/detail/<?php echo $tour->id; ?>" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'">
                                        Đặt ngay <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php elseif (!$hasTourFilters): ?>
                        <!-- Default tours (chỉ hiển thị khi không có filter) -->
                        <div class="tour-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;">
                            <div style="position: relative; overflow: hidden;">
                                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                                    <i class="fas fa-star" style="color: #fbbf24;"></i> 4.8
                                </div>
                                <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none;">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/tour/detail/1" style="display: block;">
                                    <img src="<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place1.jpg" alt="Tour Đà Lạt" style="width: 100%; height: 250px; object-fit: cover; display: block;">
                                </a>
                            </div>
                            <div style="padding: 1.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                                    <i class="fas fa-calendar-alt" style="color: #dc2626;"></i>
                                    <span>3 ngày 2 đêm</span>
                                </div>
                                <h5 style="margin-bottom: 0.75rem;">
                                    <a href="<?php echo SITE_URL; ?>/tour/detail/1" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">Tour Đà Lạt Lãng Mạn</a>
                                </h5>
                                <div style="margin-bottom: 1.5rem;">
                                    <span style="background: #f1f5f9; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">Cặp đôi</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                                        <span>2.990.000đ</span>
                                        <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/người</span>
                                    </span>
                                    <a href="<?php echo SITE_URL; ?>/tour/detail/1" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'">
                                        Đặt ngay <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tour-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;">
                            <div style="position: relative; overflow: hidden;">
                                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                                    <i class="fas fa-star" style="color: #fbbf24;"></i> 5.0
                                </div>
                                <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none;">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/tour/detail/2" style="display: block;">
                                    <img src="<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place2.jpg" alt="Tour Hạ Long" style="width: 100%; height: 250px; object-fit: cover; display: block;">
                                </a>
                            </div>
                            <div style="padding: 1.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                                    <i class="fas fa-calendar-alt" style="color: #dc2626;"></i>
                                    <span>2 ngày 1 đêm</span>
                                </div>
                                <h5 style="margin-bottom: 0.75rem;">
                                    <a href="<?php echo SITE_URL; ?>/tour/detail/2" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">Tour Hạ Long - Thiên đường</a>
                                </h5>
                                <div style="margin-bottom: 1.5rem;">
                                    <span style="background: #f1f5f9; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">Gia đình</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                                        <span>3.500.000đ</span>
                                        <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/người</span>
                                    </span>
                                    <a href="<?php echo SITE_URL; ?>/tour/detail/2" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'">
                                        Đặt ngay <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tour-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;">
                            <div style="position: relative; overflow: hidden;">
                                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                                    <i class="fas fa-star" style="color: #fbbf24;"></i> 4.7
                                </div>
                                <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none;">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/tour/detail/3" style="display: block;">
                                    <img src="<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place3.jpg" alt="Tour Phú Quốc" style="width: 100%; height: 250px; object-fit: cover; display: block;">
                                </a>
                            </div>
                            <div style="padding: 1.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                                    <i class="fas fa-calendar-alt" style="color: #dc2626;"></i>
                                    <span>4 ngày 3 đêm</span>
                                </div>
                                <h5 style="margin-bottom: 0.75rem;">
                                    <a href="<?php echo SITE_URL; ?>/tour/detail/3" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">Tour Phú Quốc - Đảo Ngọc</a>
                                </h5>
                                <div style="margin-bottom: 1.5rem;">
                                    <span style="background: #f1f5f9; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">Honeymoon</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                                        <span>5.990.000đ</span>
                                        <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/người</span>
                                    </span>
                                    <a href="<?php echo SITE_URL; ?>/tour/detail/3" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'">
                                        Đặt ngay <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tour-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;">
                            <div style="position: relative; overflow: hidden;">
                                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                                    <i class="fas fa-star" style="color: #fbbf24;"></i> 4.9
                                </div>
                                <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none;">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/tour/detail/4" style="display: block;">
                                    <img src="<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place4.jpg" alt="Tour Sapa" style="width: 100%; height: 250px; object-fit: cover; display: block;">
                                </a>
                            </div>
                            <div style="padding: 1.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                                    <i class="fas fa-calendar-alt" style="color: #dc2626;"></i>
                                    <span>3 ngày 2 đêm</span>
                                </div>
                                <h5 style="margin-bottom: 0.75rem;">
                                    <a href="<?php echo SITE_URL; ?>/tour/detail/4" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">Tour Sapa - Miền Núi Mây</a>
                                </h5>
                                <div style="margin-bottom: 1.5rem;">
                                    <span style="background: #f1f5f9; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">Nhóm bạn</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                                        <span>3.290.000đ</span>
                                        <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/người</span>
                                    </span>
                                    <a href="<?php echo SITE_URL; ?>/tour/detail/4" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'">
                                        Đặt ngay <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Không có kết quả khi có filter -->
                        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #64748b;">
                            <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                            <h3 style="color: #1e293b; margin-bottom: 0.5rem;">Không tìm thấy tour nào</h3>
                            <p>Vui lòng thử lại với bộ lọc khác hoặc <a href="<?php echo SITE_URL; ?>/tour" style="color: #dc2626; text-decoration: underline;">xóa bộ lọc</a> để xem tất cả tour.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <!-- Tours Area end -->

<style>
.tour-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

.tour-card a:hover {
    color: #b91c1c !important;
}

@media (max-width: 768px) {
    .container > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
    }
}

/* Price Input Styles */
#tour-price-min:focus,
#tour-price-max:focus {
    outline: none;
    border-color: #dc2626 !important;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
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

#advanced-filters-tour {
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
function toggleAdvancedFiltersTour() {
    const advancedFilters = document.getElementById('advanced-filters-tour');
    const filterArrow = document.getElementById('filter-arrow-tour');
    const filterText = document.getElementById('filter-text-tour');
    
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

// Format price input - nhập 1 thì tự hiểu là 1.000.000
function formatPriceInput(input) {
    if (!input) {
        return;
    }
    
    // Lấy giá trị và loại bỏ ký tự không phải số
    let value = input.value.toString().replace(/[^\d]/g, '');
    
    if (!value || value === '') {
        input.value = '';
        return;
    }
    
    const numValue = parseInt(value);
    
    if (isNaN(numValue) || numValue <= 0) {
        input.value = '';
        return;
    }
    
    // Nếu giá trị < 1000, tự động nhân với 1.000.000
    // Nếu >= 1000, giữ nguyên (coi như đã nhập đúng đơn vị VNĐ)
    let finalValue;
    if (numValue < 1000) {
        finalValue = numValue * 1000000;
    } else {
        finalValue = numValue;
    }
    
    // Validate max 20.000.000
    if (finalValue > 20000000) {
        finalValue = 20000000;
    }
    
    // Validate min/max
    const minInput = document.getElementById('tour-price-min');
    const maxInput = document.getElementById('tour-price-max');
    
    if (input === minInput && maxInput && maxInput.value) {
        const maxVal = parseInt(maxInput.value.replace(/[^\d]/g, ''));
        if (maxVal >= 1000 && maxVal < 1000000) {
            const maxValFormatted = maxVal * 1000000;
            if (finalValue > maxValFormatted) {
                finalValue = maxValFormatted;
            }
        } else if (maxVal >= 1000000) {
            if (finalValue > maxVal) {
                finalValue = maxVal;
            }
        }
    }
    
    if (input === maxInput && minInput && minInput.value) {
        const minVal = parseInt(minInput.value.replace(/[^\d]/g, ''));
        let minValFormatted;
        if (minVal < 1000) {
            minValFormatted = minVal * 1000000;
        } else {
            minValFormatted = minVal;
        }
        if (finalValue < minValFormatted) {
            finalValue = minValFormatted;
        }
    }
    
    // Lưu giá trị đã format vào input (dạng số thuần để submit)
    input.value = finalValue;
}

// Format giá trước khi submit form
function formatPricesBeforeSubmit() {
    const minInput = document.getElementById('tour-price-min');
    const maxInput = document.getElementById('tour-price-max');
    
    if (minInput && minInput.value) {
        formatPriceInput(minInput);
    }
    if (maxInput && maxInput.value) {
        formatPriceInput(maxInput);
    }
}

// Xóa tất cả bộ lọc và reset về default
function clearAllFilters() {
    const form = document.getElementById('tour-search-form');
    if (!form) return;
    
    // Reset tất cả input và select về giá trị mặc định
    const searchInput = form.querySelector('input[name="search"]');
    if (searchInput) searchInput.value = '';
    
    const regionSelect = form.querySelector('select[name="region"]');
    if (regionSelect) {
        regionSelect.value = '';
        // Trigger change event để reset province dropdown
        regionSelect.dispatchEvent(new Event('change'));
    }
    
    const provinceSelect = form.querySelector('select[name="province"]');
    if (provinceSelect) provinceSelect.value = '';
    
    // Đặt giá trị mặc định cho phần chi phí (min = rỗng, max = rỗng - không filter)
    const priceMinInput = document.getElementById('tour-price-min');
    if (priceMinInput) {
        priceMinInput.value = '';
    }
    
    const priceMaxInput = document.getElementById('tour-price-max');
    if (priceMaxInput) {
        priceMaxInput.value = '';
    }
    
    // Reset duration về "Tất cả"
    const durationSelect = form.querySelector('select[name="duration"]');
    if (durationSelect) durationSelect.value = '';
    
    const peopleSelect = form.querySelector('select[name="people"]');
    if (peopleSelect) peopleSelect.value = '';
    
    const depInput = document.getElementById('tour-departure-type');
    if (depInput) depInput.value = '';
    
    const typeSelect = form.querySelector('select[name="type"]');
    if (typeSelect) typeSelect.value = '';
    
    const sortSelect = form.querySelector('select[name="sort"]');
    if (sortSelect) sortSelect.value = 'latest';
    
    // Xóa sessionStorage nếu có
    if (typeof(Storage) !== "undefined") {
        sessionStorage.removeItem('tour_search_province');
        sessionStorage.removeItem('tour_search_price_min');
        sessionStorage.removeItem('tour_search_price_max');
        sessionStorage.removeItem('tour_search_duration');
        sessionStorage.removeItem('tour_search_people');
    }
    
    // Redirect về trang tour mặc định (không có filter) - đảm bảo URL hoàn toàn sạch
    const formAction = form.getAttribute('action');
    let baseUrl = '';
    
    if (formAction) {
        // Lấy base URL từ action (ví dụ: /TripAI/tour hoặc http://localhost/TripAI/tour)
        // Loại bỏ query string nếu có
        baseUrl = formAction.split('?')[0];
        // Đảm bảo là absolute URL
        if (!baseUrl.startsWith('http://') && !baseUrl.startsWith('https://')) {
            // Nếu là relative URL, tạo absolute URL
            baseUrl = window.location.origin + baseUrl;
        }
    } else {
        // Fallback: lấy từ URL hiện tại và bỏ query string
        baseUrl = window.location.origin + window.location.pathname;
    }
    
    // Đảm bảo URL không có query string và redirect (dùng replace để không lưu vào history)
    window.location.replace(baseUrl);
}

// Function to check if there are any active filters
function hasActiveFilters() {
    const form = document.getElementById('tour-search-form');
    if (!form) return false;
    
    const keyword = form.querySelector('input[name="search"]')?.value || '';
    const type = form.querySelector('select[name="type"]')?.value || '';
    const departureType = document.getElementById('tour-departure-type')?.value || '';
    const region = form.querySelector('select[name="region"]')?.value || '';
    const province = form.querySelector('select[name="province"]')?.value || '';
    const priceMin = form.querySelector('input[name="price_min"]')?.value || '';
    const priceMax = form.querySelector('input[name="price_max"]')?.value || '';
    const duration = form.querySelector('select[name="duration"]')?.value || '';
    const people = form.querySelector('select[name="people"]')?.value || '';
    const sort = form.querySelector('select[name="sort"]')?.value || 'latest';
    
    return !!(keyword || type || departureType || region || province || priceMin || priceMax || duration || people || sort !== 'latest');
}

// Function to load tours via AJAX
async function loadToursAjax() {
    const form = document.getElementById('tour-search-form');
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
    const container = document.getElementById('tours-container');
    if (container) {
        container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem;"><i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: #dc2626;"></i><p style="margin-top: 1rem; color: #64748b;">Đang tải...</p></div>';
    }
    
    try {
        const response = await fetch('<?php echo SITE_URL; ?>/tour/searchAjax?' + params.toString());
        
        // Kiểm tra response status
        if (!response.ok) {
            throw new Error('HTTP error! status: ' + response.status);
        }
        
        const data = await response.json();
        
        if (data.success) {
            // Update results count
            const resultsCount = document.getElementById('results-count-tour');
            const resultsCountNumber = document.getElementById('results-count-number-tour');
            if (resultsCount && resultsCountNumber) {
                if (data.hasFilters) {
                    resultsCount.style.display = 'block';
                    resultsCountNumber.textContent = data.count || 0;
                } else {
                    resultsCount.style.display = 'none';
                }
            }
            
            // Update clear filters button visibility
            const clearFiltersBtn = document.getElementById('clear-filters-tour');
            if (clearFiltersBtn) {
                clearFiltersBtn.style.display = data.hasFilters ? 'inline-flex' : 'none';
            }
            
            // Render tours
            renderTours(data.tours || []);
        } else {
            // Hiển thị thông báo lỗi từ server nếu có
            const errorMsg = data.error || 'Có lỗi xảy ra khi tải dữ liệu';
            if (container) {
                container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem;"><p style="color: #dc2626;">' + errorMsg + '</p></div>';
            }
        }
    } catch (error) {
        console.error('Error loading tours:', error);
        if (container) {
            container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem;"><p style="color: #dc2626;">Có lỗi xảy ra khi tải dữ liệu. Vui lòng thử lại.</p></div>';
        }
    }
}

// Function to render tour cards
function renderTours(tours) {
    const container = document.getElementById('tours-container');
    if (!container) return;
    
    if (!tours || tours.length === 0) {
        container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem;"><p style="color: #64748b; font-size: 1.1rem;">Không tìm thấy tour nào phù hợp</p></div>';
        return;
    }
    
    let html = '';
    tours.forEach((tour, index) => {
        // Đảm bảo tour có đủ thông tin
        if (!tour || !tour.id) return;
        
        const tourImage = tour.image || '<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place' + ((index % 4) + 1) + '.jpg';
        const tourDetailUrl = '<?php echo SITE_URL; ?>/tour/detail/' + (tour.slug || tour.id);
        const rating = parseFloat(tour.rating) || 4.8;
        const price = parseInt(tour.price) || 2000000;
        const duration = tour.duration || '3 ngày 2 đêm';
        const departureType = tour.departure_type || 'flexible';
        
        const badgeText = departureType === 'fixed' ? 'Tour ghép đoàn' : 'Tour riêng';
        const badgeIcon = departureType === 'fixed' ? 'fa-users' : 'fa-calendar-alt';
        const badgeColor = departureType === 'fixed' ? '#f59e0b' : '#10b981';
        const badgeBg = departureType === 'fixed' ? '#fef3c7' : '#d1fae5';
        
        html += `
        <div class="tour-card" data-aos="zoom-in" data-aos-delay="${(index % 3) * 100}" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; display: flex; flex-direction: column; height: 100%;">
            <div style="position: relative; overflow: hidden;">
                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.95); padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-star" style="color: #fbbf24;"></i> ${rating.toFixed(1)}
                </div>
                <a href="#" style="position: absolute; top: 1rem; right: 1rem; background: rgba(255,255,255,0.95); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; color: #dc2626; text-decoration: none; transition: all 0.3s;">
                    <i class="fas fa-heart"></i>
                </a>
                <div style="position: absolute; bottom: 1rem; left: 1rem; background: ${badgeBg}; color: ${badgeColor}; padding: 0.5rem 1rem; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 0.5rem; font-weight: 700; font-size: 0.875rem; border: 2px solid ${badgeColor};">
                    <i class="fas ${badgeIcon}" style="font-size: 0.875rem;"></i>
                    <span>${badgeText}</span>
                </div>
                <a href="${tourDetailUrl}" style="display: block;">
                    <img src="${tourImage}" alt="${tour.name}" style="width: 100%; height: 250px; object-fit: cover; display: block;" onerror="this.src='<?php echo SITE_URL; ?>/public/assets/images/destinations/visiting-place${(index % 4) + 1}.jpg'">
                </a>
            </div>
            <div style="padding: 1.5rem; display: flex; flex-direction: column; flex: 1;">
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; color: #64748b; font-size: 0.9rem;">
                    <i class="fas fa-calendar-alt" style="color: #dc2626;"></i>
                    <span>${duration}</span>
                </div>
                <h5 style="margin-bottom: 0.75rem; min-height: 3rem;">
                    <a href="${tourDetailUrl}" style="color: #1e293b; text-decoration: none; font-size: 1.25rem; font-weight: 700; display: block; transition: color 0.3s; line-height: 1.4;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">${tour.name}</a>
                </h5>
                <div style="margin-bottom: 1rem; min-height: 60px;"></div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e2e8f0; margin-top: auto;">
                    <span style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                        <span>${parseInt(price).toLocaleString('vi-VN')}đ</span>
                        <span style="font-size: 0.875rem; color: #64748b; font-weight: 500;">/người</span>
                    </span>
                    <a href="${tourDetailUrl}" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'">
                        Đặt ngay <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        `;
    });
    
    container.innerHTML = html;
    
    // Re-initialize AOS animations
    if (typeof AOS !== 'undefined') {
        AOS.refresh();
    }
}

// Initialize price inputs on page load
document.addEventListener('DOMContentLoaded', function() {
    // Auto-show advanced filters if any filter is active
    const hasActiveFiltersOnLoad = <?php echo $hasTourFilters ? 'true' : 'false'; ?>;
    if (hasActiveFilters) {
        const advancedFilters = document.getElementById('advanced-filters-tour');
        const filterArrow = document.getElementById('filter-arrow-tour');
        const filterText = document.getElementById('filter-text-tour');
        if (advancedFilters) advancedFilters.style.display = 'block';
        if (filterArrow) filterArrow.style.transform = 'rotate(180deg)';
        if (filterText) filterText.textContent = 'Ẩn bộ lọc nâng cao';
    }
    
    // Handle filter tabs
    const filterTabs = document.querySelectorAll('.filter-tab');
    const form = document.getElementById('tour-search-form');
    
    if (filterTabs.length > 0 && form) {
        filterTabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                if (this.classList.contains('active')) {
                    if (!this.dataset.region && !this.dataset.type && !this.dataset.departure_type && !this.dataset.sort) {
                        return;
                    }
                    this.classList.remove('active');
                    if (this.dataset.region) {
                        const regionSelect = document.getElementById('tour-region');
                        if (regionSelect) regionSelect.value = '';
                    }
                    if (this.dataset.departure_type) {
                        const depInput = document.getElementById('tour-departure-type');
                        if (depInput) depInput.value = '';
                    }
                    if (this.dataset.sort) {
                        const sortSelect = document.getElementById('tour-sort');
                        if (sortSelect) sortSelect.value = 'latest';
                    }
                    // Check if removing filter leaves no filters
                    if (!hasActiveFilters()) {
                        window.location.href = '<?php echo SITE_URL; ?>/tour';
                        return;
                    }
                    loadToursAjax();
                    return;
                }
                
                filterTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                if (this.dataset.region) {
                    const regionSelect = document.getElementById('tour-region');
                    if (regionSelect) regionSelect.value = this.dataset.region;
                    const depInput = document.getElementById('tour-departure-type');
                    if (depInput) depInput.value = '';
                    const sortSelect = document.getElementById('tour-sort');
                    if (sortSelect) sortSelect.value = 'latest';
                }
                if (this.dataset.departure_type) {
                    const depInput = document.getElementById('tour-departure-type');
                    if (depInput) depInput.value = this.dataset.departure_type;
                    const regionSelect = document.getElementById('tour-region');
                    if (regionSelect) regionSelect.value = '';
                    const sortSelect = document.getElementById('tour-sort');
                    if (sortSelect) sortSelect.value = 'latest';
                }
                if (this.dataset.sort) {
                    const sortSelect = document.getElementById('tour-sort');
                    if (sortSelect) sortSelect.value = this.dataset.sort;
                    const regionSelect = document.getElementById('tour-region');
                    if (regionSelect) regionSelect.value = '';
                    const depInput = document.getElementById('tour-departure-type');
                    if (depInput) depInput.value = '';
                }
                if (!this.dataset.region && !this.dataset.type && !this.dataset.departure_type && !this.dataset.sort) {
                    const regionSelect = document.getElementById('tour-region');
                    if (regionSelect) regionSelect.value = '';
                    const sortSelect = document.getElementById('tour-sort');
                    if (sortSelect) sortSelect.value = 'latest';
                    const depInput = document.getElementById('tour-departure-type');
                    if (depInput) depInput.value = '';
                }
                
                // Check if no filters after setting values
                if (!hasActiveFilters()) {
                    window.location.href = '<?php echo SITE_URL; ?>/tour';
                    return;
                }
                
                loadToursAjax();
            });
        });
    }
    
    // Handle select changes - use AJAX if has filters
    const regionSelect = document.getElementById('tour-region');
    const sortSelect = document.getElementById('tour-sort');
    const typeSelect = form.querySelector('select[name="type"]');
    const provinceSelect = form.querySelector('select[name="province"]');
    const durationSelect = form.querySelector('select[name="duration"]');
    const peopleSelect = form.querySelector('select[name="people"]');
    
    if (regionSelect) {
        regionSelect.addEventListener('change', function() {
            // Clear departure_type when region changes
            const depInput = document.getElementById('tour-departure-type');
            if (depInput) depInput.value = '';
            if (hasActiveFilters()) {
                loadToursAjax();
            } else {
                window.location.href = '<?php echo SITE_URL; ?>/tour';
            }
        });
    }
    
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            if (hasActiveFilters()) {
                loadToursAjax();
            } else {
                window.location.href = '<?php echo SITE_URL; ?>/tour';
            }
        });
    }
    
    if (typeSelect) {
        typeSelect.addEventListener('change', function() {
            if (hasActiveFilters()) {
                loadToursAjax();
            } else {
                window.location.href = '<?php echo SITE_URL; ?>/tour';
            }
        });
    }
    
    if (provinceSelect) {
        provinceSelect.addEventListener('change', function() {
            if (hasActiveFilters()) {
                loadToursAjax();
            } else {
                window.location.href = '<?php echo SITE_URL; ?>/tour';
            }
        });
    }
    
    if (durationSelect) {
        durationSelect.addEventListener('change', function() {
            if (hasActiveFilters()) {
                loadToursAjax();
            } else {
                window.location.href = '<?php echo SITE_URL; ?>/tour';
            }
        });
    }
    
    if (peopleSelect) {
        peopleSelect.addEventListener('change', function() {
            if (hasActiveFilters()) {
                loadToursAjax();
            } else {
                window.location.href = '<?php echo SITE_URL; ?>/tour';
            }
        });
    }
    
    // Handle input changes with debounce
    const searchInput = document.getElementById('tour-search-input');
    const priceMinInput = document.getElementById('tour-price-min');
    const priceMaxInput = document.getElementById('tour-price-max');
    
    let searchTimeout;
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (hasActiveFilters()) {
                    loadToursAjax();
                } else {
                    window.location.href = '<?php echo SITE_URL; ?>/tour';
                }
            }, 500);
        });
        
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(searchTimeout);
                if (hasActiveFilters()) {
                    loadToursAjax();
                } else {
                    window.location.href = '<?php echo SITE_URL; ?>/tour';
                }
            }
        });
    }
    
    let priceTimeout;
    if (priceMinInput) {
        priceMinInput.addEventListener('input', function() {
            clearTimeout(priceTimeout);
            priceTimeout = setTimeout(() => {
                if (hasActiveFilters()) {
                    loadToursAjax();
                } else {
                    window.location.href = '<?php echo SITE_URL; ?>/tour';
                }
            }, 500);
        });
    }
    
    if (priceMaxInput) {
        priceMaxInput.addEventListener('input', function() {
            clearTimeout(priceTimeout);
            priceTimeout = setTimeout(() => {
                if (hasActiveFilters()) {
                    loadToursAjax();
                } else {
                    window.location.href = '<?php echo SITE_URL; ?>/tour';
                }
            }, 500);
        });
    }
    
    const minInput = document.getElementById('tour-price-min');
    const maxInput = document.getElementById('tour-price-max');
    const searchForm = document.getElementById('tour-search-form');
    
    // Format giá khi blur
    if (minInput) {
        minInput.addEventListener('blur', function() {
            formatPriceInput(this);
        });
        minInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                formatPriceInput(this);
                this.blur();
            }
        });
    }
    
    if (maxInput) {
        maxInput.addEventListener('blur', function() {
            formatPriceInput(this);
        });
        maxInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                formatPriceInput(this);
                this.blur();
            }
        });
    }
    
    // Format giá trước khi submit form
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            formatPricesBeforeSubmit();
            
            // If no filters, allow normal form submit to load all data
            if (!hasActiveFilters()) {
                return; // Allow normal submit
            }
            
            // If has filters, use AJAX
            e.preventDefault();
            loadToursAjax();
        });
    }
    
    // Handle clear filters button
    const clearFiltersBtn = document.getElementById('clear-filters-tour');
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // Redirect to base URL without filters (full page reload)
            window.location.href = '<?php echo SITE_URL; ?>/tour';
        });
    }
});
</script>

<script src="<?php echo SITE_URL; ?>/public/js/tour-search.js"></script>
<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

