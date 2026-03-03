            </div>
        </main>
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

    <script src="<?php echo SITE_URL; ?>/public/js/main.js?v=<?php echo time(); ?>"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
    <script>
        (function() {
            const ckEditorInstances = new Map();
            
            function initCkEditors() {
                if (typeof ClassicEditor === 'undefined') {
                    console.error('ClassicEditor is not available on this page.');
                    return;
                }

                const editors = document.querySelectorAll('textarea[data-editor="ckeditor"]');
                editors.forEach(function(textarea) {
                    if (textarea.dataset.editorInitialized === 'true') {
                        return;
                    }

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
                            
                            // Lưu editor instance để có thể sync sau
                            ckEditorInstances.set(textarea.name, editor);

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
                });
            }
            
            // Sync tất cả CKEditor trước khi submit form
            function syncAllCkEditors() {
                ckEditorInstances.forEach(function(editor, fieldName) {
                    const textarea = document.querySelector('textarea[name="' + fieldName + '"]');
                    if (textarea) {
                        textarea.value = editor.getData();
                    }
                });
            }
            
            // Đăng ký event listener cho tất cả form
            document.addEventListener('submit', function(e) {
                syncAllCkEditors();
            }, true);

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initCkEditors);
            } else {
                initCkEditors();
            }
        })();
    </script>
    
    <!-- CSS cho badge notification -->
    <style>
        .messenger-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #dc2626;
            color: white;
            border-radius: 50%;
            min-width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            padding: 0 6px;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.4);
            z-index: 1000;
            animation: pulse 2s infinite;
        }
        
        .messenger-badge.hidden {
            display: none !important;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }
    </style>
    
    <!-- Ẩn floating admin chat trong dashboard -->
    <style>
        .floating-admin-chat-btn,
        .admin-chat-widget {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            pointer-events: none !important;
        }
    </style>
    
    <script>
        // Đảm bảo ẩn floating admin chat
        (function() {
            function hideAdminChat() {
                const adminChatBtn = document.getElementById('floating-admin-chat-btn');
                const adminChatWidget = document.getElementById('admin-chat-widget');
                
                if (adminChatBtn) {
                    adminChatBtn.style.setProperty('display', 'none', 'important');
                    adminChatBtn.style.setProperty('visibility', 'hidden', 'important');
                    adminChatBtn.style.setProperty('opacity', '0', 'important');
                    adminChatBtn.style.setProperty('pointer-events', 'none', 'important');
                    adminChatBtn.classList.remove('active');
                }
                
                if (adminChatWidget) {
                    adminChatWidget.style.setProperty('display', 'none', 'important');
                    adminChatWidget.style.setProperty('visibility', 'hidden', 'important');
                    adminChatWidget.style.setProperty('opacity', '0', 'important');
                    adminChatWidget.style.setProperty('pointer-events', 'none', 'important');
                    adminChatWidget.classList.remove('active');
                }
            }
            
            // Chạy ngay
            hideAdminChat();
            
            // Chạy khi DOM ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', hideAdminChat);
            } else {
                hideAdminChat();
            }
            
            // Chạy lại sau một khoảng thời gian
            setTimeout(hideAdminChat, 100);
            setTimeout(hideAdminChat, 500);
            setTimeout(hideAdminChat, 1000);
            
            // Theo dõi và ẩn nếu có script khác cố gắng hiển thị
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                        const target = mutation.target;
                        if (target.id === 'admin-chat-widget' || target.id === 'floating-admin-chat-btn') {
                            if (target.classList.contains('active')) {
                                hideAdminChat();
                            }
                        }
                    }
                });
            });
            
            // Quan sát thay đổi
            setTimeout(function() {
                const adminChatBtn = document.getElementById('floating-admin-chat-btn');
                const adminChatWidget = document.getElementById('admin-chat-widget');
                
                if (adminChatBtn) {
                    observer.observe(adminChatBtn, { attributes: true, attributeFilter: ['class'] });
                }
                if (adminChatWidget) {
                    observer.observe(adminChatWidget, { attributes: true, attributeFilter: ['class'] });
                }
            }, 100);
        })();
        
        // Cập nhật số tin nhắn chưa đọc cho admin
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
                        const badge = document.getElementById('messenger-badge-admin');
                        
                        if (badge) {
                            badge.textContent = count > 99 ? '99+' : count;
                            badge.style.display = 'flex';
                            badge.classList.remove('hidden');
                        }
                    } else {
                        const badge = document.getElementById('messenger-badge-admin');
                        if (badge) {
                            badge.style.display = 'none';
                            badge.classList.add('hidden');
                        }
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

