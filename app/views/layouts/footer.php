<!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo">
                        <img src="<?php echo SITE_URL; ?>/public/assets/images/logos/logo_footer.png" alt="TripAI Logo">
                    </div>
                    <p>Nền tảng du lịch thông minh được hỗ trợ bởi AI và Blockchain, mang đến trải nghiệm du lịch hiện đại và cá nhân hóa.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Về TripAI</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/home/about">Giới thiệu</a></li>
                        <li><a href="#">Đội ngũ</a></li>
                        <li><a href="#">Tin tức</a></li>
                        <li><a href="#">Tuyển dụng</a></li>
                        <li><a href="#">Liên hệ</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Dịch vụ</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/tour">Đặt tour</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/hotel">Đặt khách sạn</a></li>
                        <li><a href="#">Vé máy bay</a></li>
                        <li><a href="#">Cho thuê xe</a></li>
                        <li><a href="#">Bảo hiểm du lịch</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Hỗ trợ</h4>
                    <ul>
                        <li><a href="#">Câu hỏi thường gặp</a></li>
                        <li><a href="#">Hướng dẫn sử dụng</a></li>
                        <li><a href="#">Chính sách bảo mật</a></li>
                        <li><a href="#">Điều khoản sử dụng</a></li>
                        <li><a href="#">Góp ý & Báo lỗi</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Liên hệ</h4>
                    <ul class="contact-info">
                        <li><i class="fas fa-phone"></i> +84 123 456 789</li>
                        <li><i class="fas fa-envelope"></i> info@tripai.vn</li>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Đường ABC, Quận XYZ, TP.HCM</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> TripAI. Tất cả quyền được bảo lưu.</p>
                <div class="footer-badges">
                    <span><i class="fas fa-shield-alt"></i> Bảo mật Blockchain</span>
                    <span><i class="fas fa-award"></i> ISO 27001</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Action Buttons -->
    <div class="floating-action-wrapper hide" id="floating-action-wrapper">
        <button class="floating-action-btn floating-maps-btn" id="floating-maps-btn" title="Mở Google Maps">
            <i class="fas fa-map-marked-alt"></i>
        </button>
        <button class="floating-action-btn floating-messenger-btn" id="floating-messenger-btn" title="Tin nhắn">
            <i class="fas fa-comments"></i>
            <span class="messenger-badge" id="messenger-badge" style="display: none;">0</span>
        </button>
        <button class="floating-action-btn floating-chat-btn" id="floating-chat-btn" title="AI Chatbot">
            <i class="fas fa-robot"></i>
        </button>
    </div>

    <!-- Messenger Widget -->
    <div class="messenger-widget" id="messenger-widget">
        <div class="messenger-header">
            <div class="messenger-header-info">
                <div class="messenger-avatar">
                    <i class="fas fa-headset"></i>
                </div>
                <div>
                    <h4 id="messenger-header-title">Tin nhắn</h4>
                    <p id="messenger-header-subtitle">Trực tuyến</p>
                </div>
            </div>
            <button class="messenger-close" id="messenger-close" aria-label="Đóng messenger">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="messenger-container">
            <!-- Sidebar: Danh sách users (chỉ hiển thị khi là admin) -->
            <div class="messenger-sidebar" id="messenger-sidebar">
                <div class="messenger-sidebar-header">
                    <h5>Danh sách người dùng</h5>
                </div>
                <div class="messenger-users-list" id="messenger-users-list">
                    <div class="messenger-users-loading">Đang tải...</div>
                </div>
            </div>
            <!-- Main: Khung chat -->
            <div class="messenger-main">
                <div class="messenger-messages" id="messenger-messages"></div>
                <div class="messenger-input-area">
                    <input type="file" id="messenger-image-input" accept="image/*" style="display: none;">
                    <button class="messenger-attach-btn" id="messenger-attach-btn" aria-label="Đính kèm ảnh">
                        <i class="fas fa-image"></i>
                    </button>
                    <form class="messenger-input-form" id="messenger-input-form">
                        <input type="text" id="messenger-input" name="message" placeholder="Nhập tin nhắn..." autocomplete="off">
                        <button type="submit" id="messenger-send" aria-label="Gửi tin nhắn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Chatbot Widget -->
    <div class="chatbot-widget" id="chatbot-widget">
        <div class="chatbot-header">
            <div class="chatbot-avatar">
                <i class="fas fa-robot"></i>
            </div>
            <div class="chatbot-info">
                <h4>TripAI Assistant</h4>
                <p>Đang trực tuyến</p>
            </div>
            <button class="chatbot-close" id="chatbot-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="chatbot-messages" id="chatbot-messages">
            <div class="chatbot-message bot">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content">
                    <p>Xin chào! Tôi là TripAI Assistant. Tôi có thể giúp bạn:</p>
                    <ul>
                        <li>Lập lịch trình du lịch tối ưu</li>
                        <li>Gợi ý điểm đến phù hợp</li>
                        <li>Tư vấn về ẩm thực và khách sạn</li>
                        <li>Hỗ trợ đặt tour và dịch vụ</li>
                    </ul>
                    <p>Bạn muốn tôi giúp gì hôm nay?</p>
                </div>
            </div>
        </div>
        <div class="chatbot-input">
            <input type="text" placeholder="Nhập tin nhắn..." id="chatbot-input">
            <button type="button" id="chatbot-send">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <!-- Google Maps Modal -->
    <div class="maps-modal" id="maps-modal">
        <div class="maps-modal-content">
            <div class="maps-header">
                <div class="maps-header-info">
                    <h3><i class="fas fa-map-marked-alt"></i> Google Maps</h3>
                    <p>Tìm kiếm địa điểm, xem lộ trình và chỉ đường</p>
                </div>
                <button class="maps-close" id="maps-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="maps-search">
                <div class="maps-search-input">
                    <i class="fas fa-search"></i>
                    <div class="voice-search-wrapper" style="position: relative; flex: 1;">
                        <input type="text" id="maps-search-input" placeholder="Tìm kiếm địa điểm..." style="padding-right: 38px; overflow: visible;">
                        <button type="button" class="voice-search-btn" title="Tìm kiếm bằng giọng nói" aria-label="Tìm kiếm bằng giọng nói">
                            <i class="fas fa-microphone"></i>
                        </button>
                    </div>
                    <button id="maps-search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            <div class="maps-container">
                <?php if (defined('GOOGLE_MAPS_API_KEY') && !empty(GOOGLE_MAPS_API_KEY)): ?>
                <iframe 
                    id="google-map-iframe" 
                    width="100%" 
                    height="500" 
                    style="border:0; border-radius: 8px;" 
                    loading="lazy" 
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps/embed/v1/place?key=<?php echo GOOGLE_MAPS_API_KEY; ?>&q=Ho+Chi+Minh+City,Vietnam&zoom=13">
                </iframe>
                <?php else: ?>
                <div style="width: 100%; height: 500px; display: flex; align-items: center; justify-content: center; background: #f3f4f6; border-radius: 8px; flex-direction: column; padding: 2rem;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #f59e0b; margin-bottom: 1rem;"></i>
                    <h3 style="color: #1e293b; margin-bottom: 0.5rem;">Google Maps API Key chưa được cấu hình</h3>
                    <p style="color: #64748b; text-align: center; max-width: 500px; margin-bottom: 1rem;">
                        Vui lòng thêm GOOGLE_MAPS_API_KEY vào file .env và bật Maps Embed API trong Google Cloud Console.
                    </p>
                    <a href="https://console.cloud.google.com/apis/library/maps-embed-backend.googleapis.com" target="_blank" style="padding: 0.75rem 1.5rem; background: #4285f4; color: white; border-radius: 8px; text-decoration: none; font-weight: 500;">
                        <i class="fas fa-external-link-alt"></i> Bật Maps Embed API
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <div class="maps-actions">
                <button class="maps-action-btn" id="maps-directions-btn">
                    <i class="fas fa-route"></i> Chỉ đường
                </button>
                <button class="maps-action-btn" id="maps-nearby-btn">
                    <i class="fas fa-map-marker-alt"></i> Tìm xung quanh
                </button>
                <button class="maps-action-btn" id="maps-my-location-btn">
                    <i class="fas fa-crosshairs"></i> Vị trí của tôi
                </button>
            </div>
        </div>
    </div>
    
    </div>
    <!--End page-wrapper-->

    <!-- JavaScript -->
    <script>
        // Make SITE_URL available to JavaScript
        window.SITE_URL = '<?php echo SITE_URL; ?>';
        // Google Maps API Key
        window.GOOGLE_MAPS_API_KEY = '<?php echo defined('GOOGLE_MAPS_API_KEY') && GOOGLE_MAPS_API_KEY ? GOOGLE_MAPS_API_KEY : ''; ?>';
        // MetaMask Test Mode
        window.METAMASK_TEST_MODE = '<?php echo defined('METAMASK_TEST_MODE') ? METAMASK_TEST_MODE : 'true'; ?>';
        
        // Initialize Google Maps callback
        window.initGoogleMapsCallback = function() {
            if (typeof google !== 'undefined' && google.maps) {
                // Google Maps loaded, initialize our function
                setTimeout(function() {
                    if (typeof initGoogleMaps === 'function') {
                        try {
                            initGoogleMaps();
                        } catch (error) {
                            console.error('Error initializing Google Maps:', error);
                        }
                    }
                }, 100);
            } else {
                console.error('Google Maps API failed to load');
            }
        };
        
        // Handle Google Maps API load error
        window.gm_authFailure = function() {
            console.error('Google Maps authentication failed. Please check your API key.');
            alert('Google Maps API Key không hợp lệ hoặc đã hết hạn. Vui lòng kiểm tra lại API key trong file .env');
        };
    </script>
    <!-- Google Maps API -->
    <?php if (defined('GOOGLE_MAPS_API_KEY') && !empty(GOOGLE_MAPS_API_KEY)): ?>
    <!-- Using Google Maps Embed API (iframe) - no need to load JavaScript API -->
    <script>
        // Initialize Google Maps Embed when DOM and scripts are ready
        (function() {
            function initializeMaps() {
                if (typeof initGoogleMaps === 'function') {
                    try {
                        console.log('Calling initGoogleMaps...');
                        initGoogleMaps();
                    } catch (error) {
                        console.error('Error initializing Google Maps Embed:', error);
                    }
                } else {
                    console.warn('initGoogleMaps function not found yet, will retry...');
                    setTimeout(initializeMaps, 200);
                }
            }
            
            // Wait for DOM and scripts to be ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(initializeMaps, 300);
                });
            } else {
                setTimeout(initializeMaps, 300);
            }
            
            // Also try when window loads
            window.addEventListener('load', function() {
                setTimeout(initializeMaps, 100);
            });
        })();
    </script>
    <?php else: ?>
    <!-- Google Maps API Key chưa được cấu hình -->
    <script>
        console.warn('Google Maps API Key chưa được cấu hình. Vui lòng:');
        console.warn('1. Tạo file .env trong thư mục gốc của project');
        console.warn('2. Thêm dòng: GOOGLE_MAPS_API_KEY=your_api_key_here');
        console.warn('3. Lấy API key tại: https://console.cloud.google.com/google/maps-apis');
        console.warn('4. Bật các API: Maps Embed API, Places API, Geocoding API');
        
        // Vẫn khởi tạo function để hiển thị thông báo khi user click
        window.initGoogleMapsCallback = function() {
            console.error('Google Maps API Key chưa được cấu hình');
        };
        
        // Override initGoogleMaps để hiển thị thông báo
        if (typeof window.initGoogleMaps === 'undefined') {
            window.initGoogleMaps = function() {
                const btn = document.getElementById('floating-maps-btn');
                if (btn) {
                    btn.addEventListener('click', function() {
                        alert('Google Maps chưa được cấu hình!\n\nVui lòng:\n1. Tạo file .env trong thư mục gốc\n2. Thêm: GOOGLE_MAPS_API_KEY=your_api_key\n3. Lấy API key tại: https://console.cloud.google.com\n4. Bật Maps Embed API và Places API');
                    });
                }
            };
        }
    </script>
    <?php endif; ?>
    <script src="<?php echo SITE_URL; ?>/public/assets/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/public/assets/js/bootstrap.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/public/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/public/assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/public/assets/js/isotope.pkgd.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/public/assets/js/script.js"></script>
    <!-- AOS - Animate On Scroll Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            easing: 'ease-in-out-cubic',
            once: false, // Cho phép animation lặp lại khi scroll
            offset: 50,
            delay: 0,
            mirror: true, // Animation khi scroll lên và xuống
            anchorPlacement: 'top-bottom'
        });
        
        // Refresh AOS khi có thay đổi động
        window.addEventListener('load', function() {
            AOS.refresh();
        });
    </script>
    <script src="<?php echo SITE_URL; ?>/public/js/main.js?v=<?php echo time(); ?>"></script>
    <?php if (defined('GOOGLE_MAPS_API_KEY') && !empty(GOOGLE_MAPS_API_KEY)): ?>
    <script src="<?php echo SITE_URL; ?>/public/js/google-maps-embed.js?v=<?php echo time(); ?>"></script>
    <?php else: ?>
    <script src="<?php echo SITE_URL; ?>/public/js/google-maps.js"></script>
    <?php endif; ?>
    <script src="<?php echo SITE_URL; ?>/public/js/voice-search.js?v=<?php echo time(); ?>"></script>
    <!-- MetaMask Integration -->
    <script src="<?php echo SITE_URL; ?>/public/js/metamask.js?v=<?php echo time(); ?>"></script>
    
    <!-- Tắt preloader -->
    <script>
    window.addEventListener('load', function() {
        const preloader = document.querySelector('.preloader');
        if (preloader) {
            setTimeout(function() {
                preloader.style.opacity = '0';
                preloader.style.transition = 'opacity 0.5s';
                setTimeout(function() {
                    preloader.style.display = 'none';
                }, 500);
            }, 200);
        }
    });
    
    // Hiển thị/ẩn floating buttons với hiệu ứng đồng bộ
    (function() {
        function toggleFloatingButtons(show) {
            const wrapper = document.getElementById('floating-action-wrapper');
            if (!wrapper) return;
            
            if (show) {
                wrapper.classList.remove('hide');
                wrapper.classList.add('show');
            } else {
                wrapper.classList.remove('show');
                wrapper.classList.add('hide');
            }
        }
        
        function checkAndToggleButtons() {
            const currentUrl = window.location.pathname.toLowerCase();
            const hideButtons = currentUrl.includes('/admin') || 
                              currentUrl.includes('/payment') ||
                              currentUrl.includes('/guide') ||
                              currentUrl.includes('/hotelowner');
            
            // Thêm/xóa class vào body
            if (hideButtons) {
                document.body.classList.add('hide-floating-buttons');
                toggleFloatingButtons(false);
            } else {
                document.body.classList.remove('hide-floating-buttons');
                // Kiểm tra xem widget có đang mở không
                const chatbotWidget = document.getElementById('chatbot-widget');
                const messengerWidget = document.getElementById('messenger-widget');
                const mapsModal = document.getElementById('maps-modal');
                const adminChatWidget = document.getElementById('admin-chat-widget');
                
                const shouldShow = !chatbotWidget?.classList.contains('active') &&
                                 !messengerWidget?.classList.contains('active') &&
                                 !mapsModal?.classList.contains('active') &&
                                 !adminChatWidget?.classList.contains('active');
                
                toggleFloatingButtons(shouldShow);
            }
        }
        
        // Chạy ngay khi DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(checkAndToggleButtons, 300);
            });
        } else {
            setTimeout(checkAndToggleButtons, 300);
        }
        
        // Chạy lại khi URL thay đổi
        window.addEventListener('popstate', checkAndToggleButtons);
        
        // Theo dõi khi widget mở/đóng
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    const target = mutation.target;
                    if (target.id === 'chatbot-widget' || 
                        target.id === 'messenger-widget' || 
                        target.id === 'maps-modal' ||
                        target.id === 'admin-chat-widget') {
                        checkAndToggleButtons();
                    }
                }
            });
        });
        
        setTimeout(function() {
            const chatbotWidget = document.getElementById('chatbot-widget');
            const messengerWidget = document.getElementById('messenger-widget');
            const mapsModal = document.getElementById('maps-modal');
            const adminChatWidget = document.getElementById('admin-chat-widget');
            
            if (chatbotWidget) observer.observe(chatbotWidget, { attributes: true, attributeFilter: ['class'] });
            if (messengerWidget) observer.observe(messengerWidget, { attributes: true, attributeFilter: ['class'] });
            if (mapsModal) observer.observe(mapsModal, { attributes: true, attributeFilter: ['class'] });
            if (adminChatWidget) observer.observe(adminChatWidget, { attributes: true, attributeFilter: ['class'] });
        }, 500);
    })();
    
    // Cập nhật số tin nhắn chưa đọc
    (function() {
        function updateUnreadCount() {
            <?php if (isset($_SESSION['user_id'])): ?>
            fetch('<?php echo SITE_URL; ?>/chat/getUnreadCount', {
                method: 'GET',
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.unread_count > 0) {
                    const count = data.unread_count;
                    const badges = document.querySelectorAll('.messenger-badge');
                    
                    badges.forEach(function(badge) {
                        badge.textContent = count > 99 ? '99+' : count;
                        badge.style.display = 'flex';
                        badge.classList.remove('hidden');
                    });
                } else {
                    const badges = document.querySelectorAll('.messenger-badge');
                    badges.forEach(function(badge) {
                        badge.style.display = 'none';
                        badge.classList.add('hidden');
                    });
                }
            })
            .catch(error => {
                console.error('Error fetching unread count:', error);
            });
            <?php endif; ?>
        }
        
        // Cập nhật ngay khi load
        updateUnreadCount();
        
        // Cập nhật mỗi 5 giây
        setInterval(updateUnreadCount, 5000);
        
        // Cập nhật khi messenger widget được mở/đóng
        const messengerWidget = document.getElementById('messenger-widget');
        if (messengerWidget) {
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                        if (messengerWidget.classList.contains('active')) {
                            // Khi mở widget, cập nhật số đếm
                            setTimeout(updateUnreadCount, 500);
                        }
                    }
                });
            });
            observer.observe(messengerWidget, { attributes: true, attributeFilter: ['class'] });
        }
    })();
    </script>
</body>
</html>

