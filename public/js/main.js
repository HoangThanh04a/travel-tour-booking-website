// Mobile Navigation Toggle - Removed duplicate code, using the one below instead

// Navbar Scroll Effect
const navbar = document.querySelector('.navbar');
let lastScroll = 0;

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 100) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
    
    lastScroll = currentScroll;
});

// Active Navigation Link on Scroll
const sections = document.querySelectorAll('section[id]');

function scrollActive() {
    const scrollY = window.pageYOffset;
    
    sections.forEach(section => {
        const sectionHeight = section.offsetHeight;
        const sectionTop = section.offsetTop - 150;
        const sectionId = section.getAttribute('id');
        
        // Bỏ qua nếu sectionId không hợp lệ
        if (!sectionId) {
            return;
        }
        
        const navLink = document.querySelector(`.nav-link[href="#${sectionId}"]`);
        
        if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
            navLink?.classList.add('active');
        } else {
            navLink?.classList.remove('active');
        }
    });
}

window.addEventListener('scroll', scrollActive);

// Mobile Menu Toggle
const hamburgerMenu = document.getElementById('hamburger-menu');
const mobileMenu = document.getElementById('mobile-menu');
const mobileMenuClose = document.getElementById('mobile-menu-close');
const floatingChatBtn = document.getElementById('floating-chat-btn');

// Function to toggle floating buttons visibility - sử dụng class 'show' để đồng bộ
function toggleFloatingButtons(hide) {
    const floatingButtons = [
        document.getElementById('floating-maps-btn'),
        document.getElementById('floating-messenger-btn'),
        document.getElementById('floating-chat-btn')
    ];
    
    floatingButtons.forEach(function(btn) {
        if (btn) {
            if (hide) {
                btn.classList.remove('show');
            } else {
                btn.classList.add('show');
            }
        }
    });
}

if (hamburgerMenu && mobileMenu) {
    hamburgerMenu.addEventListener('click', () => {
        mobileMenu.classList.add('active');
        document.body.style.overflow = 'hidden';
        toggleFloatingButtons(true);
    });
}

if (mobileMenuClose) {
    mobileMenuClose.addEventListener('click', () => {
        mobileMenu.classList.remove('active');
        document.body.style.overflow = '';
        toggleFloatingButtons(false);
    });
}

// Close mobile menu when clicking outside
if (mobileMenu) {
    mobileMenu.addEventListener('click', (e) => {
        if (e.target === mobileMenu) {
            mobileMenu.classList.remove('active');
            document.body.style.overflow = '';
            toggleFloatingButtons(false);
        }
    });
}

// Chatbot Toggle (Floating Button)
// floatingChatBtn đã được khai báo ở trên
const chatbotWidget = document.getElementById('chatbot-widget');
const chatbotClose = document.getElementById('chatbot-close');
const chatbotInput = document.getElementById('chatbot-input');
const chatbotSend = document.getElementById('chatbot-send');
const chatbotMessages = document.getElementById('chatbot-messages');

if (floatingChatBtn) {
    floatingChatBtn.addEventListener('click', () => {
        chatbotWidget.classList.toggle('active');
        updateWidgetPositions();
        if (chatbotWidget.classList.contains('active')) {
            // Ẩn tất cả nút floating khi mở chatbot
            toggleFloatingButtons(true);
        } else {
            // Kiểm tra xem messenger có đang mở không
            const messengerWidget = document.getElementById('messenger-widget');
            if (!messengerWidget || !messengerWidget.classList.contains('active')) {
                // Nếu messenger không mở thì hiển thị lại nút floating
                toggleFloatingButtons(false);
            }
        }
    });
}

if (chatbotClose) {
    chatbotClose.addEventListener('click', () => {
        chatbotWidget.classList.remove('active');
        updateWidgetPositions();
        // Kiểm tra xem messenger có đang mở không
        const messengerWidget = document.getElementById('messenger-widget');
        if (!messengerWidget || !messengerWidget.classList.contains('active')) {
            // Nếu messenger không mở thì hiển thị lại nút floating
            toggleFloatingButtons(false);
        }
    });
}

// Function to update widget positions when both are open
function updateWidgetPositions() {
    const chatbotWidget = document.getElementById('chatbot-widget');
    const messengerWidget = document.getElementById('messenger-widget');
    
    if (chatbotWidget && messengerWidget) {
        const bothOpen = chatbotWidget.classList.contains('active') && messengerWidget.classList.contains('active');
        
        if (bothOpen) {
            // Cả hai cùng mở: đặt chatbot sang trái, messenger ở vị trí gốc
            chatbotWidget.style.right = '410px';
            messengerWidget.style.right = '30px';
        } else {
            // Chỉ một cái mở: đặt về vị trí gốc
            chatbotWidget.style.right = '';
            messengerWidget.style.right = '';
        }
    }
}

// Floating Messenger Button Toggle
const floatingMessengerBtn = document.getElementById('floating-messenger-btn');
const messengerWidget = document.getElementById('messenger-widget');
const messengerClose = document.getElementById('messenger-close');

if (floatingMessengerBtn && messengerWidget) {
    floatingMessengerBtn.addEventListener('click', () => {
        messengerWidget.classList.toggle('active');
        updateWidgetPositions();
        if (messengerWidget.classList.contains('active')) {
            // Ẩn tất cả nút floating khi mở messenger
            toggleFloatingButtons(true);
            // Trigger messenger initialization if needed
            if (typeof window.toggleMessengerWidget === 'function') {
                window.toggleMessengerWidget(true);
            }
        } else {
            // Kiểm tra xem chatbot có đang mở không
            const chatbotWidget = document.getElementById('chatbot-widget');
            if (!chatbotWidget || !chatbotWidget.classList.contains('active')) {
                // Nếu chatbot không mở thì hiển thị lại nút floating
                toggleFloatingButtons(false);
            }
        }
    });
}

if (messengerClose && floatingMessengerBtn) {
    messengerClose.addEventListener('click', () => {
        messengerWidget.classList.remove('active');
        updateWidgetPositions();
        // Kiểm tra xem chatbot có đang mở không
        const chatbotWidget = document.getElementById('chatbot-widget');
        if (!chatbotWidget || !chatbotWidget.classList.contains('active')) {
            // Nếu chatbot không mở thì hiển thị lại nút floating
            toggleFloatingButtons(false);
        }
    });
}

// Chatbot Messages - Store conversation history
let conversationHistory = [];

// Function to add message to chat
function addMessage(message, isUser = false, isLoading = false) {
    const chatbotMessagesEl = document.getElementById('chatbot-messages');
    if (!chatbotMessagesEl) {
        console.error('Chatbot messages container not found');
        return null;
    }
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `chatbot-message ${isUser ? 'user' : 'bot'} ${isLoading ? 'loading' : ''}`;
    
    const avatar = document.createElement('div');
    avatar.className = 'message-avatar';
    avatar.innerHTML = isUser ? '<i class="fas fa-user"></i>' : '<i class="fas fa-robot"></i>';
    
    const content = document.createElement('div');
    content.className = 'message-content';
    
    if (isLoading) {
        content.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
    } else {
        // Format message với line breaks và escape HTML để tránh XSS
        const formattedMessage = message.replace(/\n/g, '<br>');
        content.innerHTML = `<p>${formattedMessage}</p>`;
    }
    
    messageDiv.appendChild(avatar);
    messageDiv.appendChild(content);
    chatbotMessagesEl.appendChild(messageDiv);
    
    // Scroll to bottom
    chatbotMessagesEl.scrollTop = chatbotMessagesEl.scrollHeight;
    
    return messageDiv;
}

// Function to remove loading message
function removeLoadingMessage(loadingElement) {
    if (loadingElement && loadingElement.parentNode) {
        loadingElement.parentNode.removeChild(loadingElement);
    }
}

// Function to add tour/hotel cards to chatbot
function addTourHotelCards(items, type) {
    const chatbotMessagesEl = document.getElementById('chatbot-messages');
    if (!chatbotMessagesEl || !items || !Array.isArray(items) || items.length === 0) {
        return;
    }
    
    const siteUrl = window.SITE_URL || window.location.origin + '/TripAI';
    const containerDiv = document.createElement('div');
    containerDiv.className = 'chatbot-message bot chatbot-results';
    containerDiv.style.cssText = 'margin: 0.5rem 0; padding: 0; align-items: flex-start;';
    
    // Thêm avatar trống để giữ layout
    const avatar = document.createElement('div');
    avatar.className = 'message-avatar';
    avatar.style.cssText = 'visibility: hidden;';
    containerDiv.appendChild(avatar);
    
    const content = document.createElement('div');
    content.className = 'message-content';
    content.style.cssText = 'width: 100%; max-width: 100%; padding: 0; background: transparent; box-shadow: none;';
    
    const cardsContainer = document.createElement('div');
    cardsContainer.style.cssText = 'display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem; max-height: 400px; overflow-y: auto; padding: 0.5rem;';
    
    items.forEach((item, index) => {
        const card = document.createElement('div');
        card.className = type === 'tour' ? 'tour-card' : 'hotel-card';
        card.style.cssText = 'background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;';
        
        card.onmouseover = function() {
            this.style.transform = 'translateY(-3px)';
            this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
        };
        card.onmouseout = function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
        };
        
        if (type === 'tour') {
            const imageUrl = item.image || `${siteUrl}/public/assets/images/destinations/visiting-place${(index % 4) + 1}.jpg`;
            const detailUrl = `${siteUrl}/tour/detail/${item.id}`;
            const price = item.discount_price || item.price || 2000000;
            const originalPrice = item.price && item.discount_price ? item.price : null;
            const rating = item.rating || 4.8;
            const duration = item.duration || '3 ngày 2 đêm';
            
            card.innerHTML = `
                <div style="position: relative; overflow: hidden;">
                    <div style="position: absolute; top: 0.5rem; left: 0.5rem; background: rgba(255,255,255,0.95); padding: 0.25rem 0.75rem; border-radius: 15px; z-index: 2; display: flex; align-items: center; gap: 0.25rem; font-weight: 600; color: #1e293b; font-size: 0.875rem;">
                        <i class="fas fa-star" style="color: #fbbf24; font-size: 0.75rem;"></i> ${parseFloat(rating).toFixed(1)}
                    </div>
                    <a href="${detailUrl}" style="display: block; text-decoration: none;">
                        <img src="${imageUrl}" alt="${item.name || 'Tour'}" style="width: 100%; height: 180px; object-fit: cover; display: block;" onerror="this.src='${siteUrl}/public/assets/images/destinations/visiting-place${(index % 4) + 1}.jpg'">
                    </a>
                </div>
                <div style="padding: 1rem;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem; color: #64748b; font-size: 0.8rem;">
                        <i class="fas fa-calendar-alt" style="color: #dc2626; font-size: 0.75rem;"></i>
                        <span>${duration}</span>
                    </div>
                    <h5 style="margin: 0 0 0.75rem 0; min-height: 2.5rem;">
                        <a href="${detailUrl}" style="color: #1e293b; text-decoration: none; font-size: 1rem; font-weight: 700; display: block; line-height: 1.3;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">${item.name || 'Tour du lịch'}</a>
                    </h5>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.75rem; border-top: 1px solid #e2e8f0; margin-top: auto;">
                        <div>
                            <span style="color: #dc2626; font-weight: 700; font-size: 1.1rem;">
                                ${parseInt(price).toLocaleString('vi-VN')}đ
                            </span>
                            ${originalPrice ? `<span style="font-size: 0.75rem; color: #64748b; text-decoration: line-through; margin-left: 0.5rem;">${parseInt(originalPrice).toLocaleString('vi-VN')}đ</span>` : ''}
                        </div>
                        <a href="${detailUrl}" style="background: #dc2626; color: white; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.25rem;" onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">
                            Xem <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i>
                        </a>
                    </div>
                </div>
            `;
        } else {
            // Hotel card
            const imageUrl = `${siteUrl}/public/assets/images/destinations/visiting-place${(index % 4) + 1}.jpg`;
            const detailUrl = `${siteUrl}/hotel/detail/${item.id}`;
            const price = item.discount_price || item.price || 1000000;
            const originalPrice = item.price && item.discount_price ? item.price : null;
            const rating = item.rating || 4.8;
            const stars = item.stars || 3;
            const city = item.city || '';
            const address = item.address || '';
            
            card.innerHTML = `
                <div style="position: relative; overflow: hidden;">
                    <div style="position: absolute; top: 0.5rem; left: 0.5rem; background: rgba(255,255,255,0.95); padding: 0.25rem 0.75rem; border-radius: 15px; z-index: 2; display: flex; align-items: center; gap: 0.25rem; font-weight: 600; color: #1e293b; font-size: 0.875rem;">
                        <i class="fas fa-star" style="color: #fbbf24; font-size: 0.75rem;"></i> ${parseFloat(rating).toFixed(1)}
                    </div>
                    <div style="position: absolute; top: 0.5rem; right: 0.5rem; background: rgba(255,255,255,0.95); padding: 0.25rem 0.5rem; border-radius: 15px; z-index: 2; font-weight: 600; color: #fbbf24; font-size: 0.75rem;">
                        ${'★'.repeat(stars)}
                    </div>
                    <a href="${detailUrl}" style="display: block; text-decoration: none;">
                        <img src="${imageUrl}" alt="${item.name || 'Khách sạn'}" style="width: 100%; height: 180px; object-fit: cover; display: block;">
                    </a>
                </div>
                <div style="padding: 1rem;">
                    <h5 style="margin: 0 0 0.5rem 0; min-height: 2rem;">
                        <a href="${detailUrl}" style="color: #1e293b; text-decoration: none; font-size: 1rem; font-weight: 700; display: block; line-height: 1.3;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#1e293b'">${item.name || 'Khách sạn'}</a>
                    </h5>
                    ${city ? `<div style="color: #64748b; font-size: 0.8rem; margin-bottom: 0.25rem;"><i class="fas fa-map-marker-alt" style="color: #dc2626; font-size: 0.75rem;"></i> ${city}</div>` : ''}
                    ${address ? `<div style="color: #64748b; font-size: 0.75rem; margin-bottom: 0.75rem;">${address}</div>` : ''}
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.75rem; border-top: 1px solid #e2e8f0; margin-top: auto;">
                        <div>
                            <span style="color: #dc2626; font-weight: 700; font-size: 1.1rem;">
                                ${parseInt(price).toLocaleString('vi-VN')}đ
                            </span>
                            ${originalPrice ? `<span style="font-size: 0.75rem; color: #64748b; text-decoration: line-through; margin-left: 0.5rem;">${parseInt(originalPrice).toLocaleString('vi-VN')}đ</span>` : ''}
                            <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.25rem;">/đêm</div>
                        </div>
                        <a href="${detailUrl}" style="background: #dc2626; color: white; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.25rem;" onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">
                            Xem <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i>
                        </a>
                    </div>
                </div>
            `;
        }
        
        cardsContainer.appendChild(card);
    });
    
    content.appendChild(cardsContainer);
    containerDiv.appendChild(content);
    chatbotMessagesEl.appendChild(containerDiv);
    
    // Scroll to bottom
    chatbotMessagesEl.scrollTop = chatbotMessagesEl.scrollHeight;
}

// Function to send message to Gemini API
async function sendMessageToAI(userMessage) {
    const chatbotMessagesEl = document.getElementById('chatbot-messages');
    if (!chatbotMessagesEl) {
        console.error('Chatbot messages container not found');
        return;
    }
    
    try {
        // Hiển thị loading indicator
        const loadingMsg = addMessage('', false, true);
        
        // Get API URL
        const siteUrl = window.SITE_URL || window.location.origin + '/TripAI';
        const apiUrl = `${siteUrl}/chatbot/message`;
        
        console.log('Sending request to:', apiUrl);
        
        // Prepare request data with conversation history
        const requestData = {
            message: userMessage,
            history: conversationHistory.slice(-10) // Chỉ gửi 10 tin nhắn gần nhất để không vượt quá token limit
        };
        
        const response = await fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(requestData)
        });
        
        // Remove loading message
        if (loadingMsg) {
            removeLoadingMessage(loadingMsg);
        }
        
        if (!response.ok) {
            const errorText = await response.text();
            console.error('API Error Response:', errorText);
            let errorData;
            try {
                errorData = JSON.parse(errorText);
            } catch {
                throw new Error(`HTTP ${response.status}: ${errorText.substring(0, 200)}`);
            }
            throw new Error(errorData.error || 'Lỗi không xác định');
        }
        
        const data = await response.json();
        console.log('API Response:', data);
        
        if (data.success) {
            // Thêm vào conversation history
            conversationHistory.push({
                role: 'user',
                content: userMessage
            });
            
            // Lấy message từ response
            let responseMessage = data.message || '';
            
            // Xử lý type redirect
            if (data.type === 'redirect' && data.redirect_url) {
                // Hiển thị message
                addMessage(responseMessage, false, false);
                
                // Thêm button redirect
                const chatbotMessagesEl = document.getElementById('chatbot-messages');
                if (chatbotMessagesEl) {
                    const redirectDiv = document.createElement('div');
                    redirectDiv.className = 'chatbot-message bot';
                    redirectDiv.style.marginTop = '10px';
                    
                    const redirectButton = document.createElement('a');
                    redirectButton.href = data.redirect_url;
                    redirectButton.target = '_self';
                    redirectButton.className = 'chatbot-redirect-btn';
                    redirectButton.style.cssText = 'display: inline-block; padding: 12px 24px; background: #dc2626; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s; margin-top: 10px;';
                    redirectButton.innerHTML = '<i class="fas fa-external-link-alt"></i> Xem ngay';
                    redirectButton.onmouseover = function() {
                        this.style.background = '#b91c1c';
                        this.style.transform = 'translateY(-2px)';
                    };
                    redirectButton.onmouseout = function() {
                        this.style.background = '#dc2626';
                        this.style.transform = 'translateY(0)';
                    };
                    
                    redirectDiv.appendChild(redirectButton);
                    chatbotMessagesEl.appendChild(redirectDiv);
                    
                    // Scroll to bottom
                    chatbotMessagesEl.scrollTop = chatbotMessagesEl.scrollHeight;
                }
                
                conversationHistory.push({
                    role: 'assistant',
                    content: responseMessage + '\n[Redirect to: ' + data.redirect_url + ']'
                });
                return;
            }
            
            // Xử lý type greeting - chỉ hiển thị message, không kiểm tra data
            if (data.type === 'greeting') {
                // Hiển thị message
                addMessage(responseMessage, false, false);
                
                // Cập nhật conversation history
                conversationHistory.push({
                    role: 'assistant',
                    content: responseMessage
                });
                return;
            }
            
            // Hiển thị message
            addMessage(responseMessage, false, false);
            
            // Nếu có data (danh sách tour/khách sạn), hiển thị cards
            if (data.data && Array.isArray(data.data) && data.data.length > 0) {
                // Hiển thị danh sách tour/khách sạn dưới dạng cards
                addTourHotelCards(data.data, data.type || 'tour');
            } else if (data.data && Array.isArray(data.data) && data.data.length === 0 && (data.type === 'tour' || data.type === 'hotel')) {
                // Chỉ hiển thị "không tìm thấy kết quả" khi type là tour hoặc hotel
                addMessage('Không tìm thấy kết quả phù hợp. Vui lòng thử tìm kiếm với từ khóa khác.', false, false);
            }
            
            // Cập nhật conversation history
            let fullResponse = responseMessage;
            if (data.data && Array.isArray(data.data) && data.data.length > 0) {
                if (data.type === 'hotel') {
                    fullResponse += '\n\nTìm thấy ' + data.data.length + ' khách sạn phù hợp.';
                } else if (data.type === 'tour') {
                    fullResponse += '\n\nTìm thấy ' + data.data.length + ' tour du lịch phù hợp.';
                }
            }
            
            conversationHistory.push({
                role: 'assistant',
                content: fullResponse
            });
        } else {
            const errorMsg = data.error || 'Xin lỗi, có lỗi xảy ra khi xử lý tin nhắn của bạn. Vui lòng thử lại sau.';
            addMessage(errorMsg, false, false);
        }
        
    } catch (error) {
        console.error('Chatbot error:', error);
        
        // Remove loading message if still exists
        if (chatbotMessagesEl) {
            const loadingMessages = chatbotMessagesEl.querySelectorAll('.chatbot-message.loading');
            loadingMessages.forEach(msg => removeLoadingMessage(msg));
        }
        
        let errorMsg = 'Xin lỗi, không thể kết nối đến AI. ';
        if (error.message.includes('API key')) {
            errorMsg += 'Vui lòng kiểm tra cấu hình API key.';
        } else if (error.message.includes('kết nối')) {
            errorMsg += 'Vui lòng kiểm tra kết nối internet và thử lại.';
        } else {
            errorMsg += error.message || 'Vui lòng thử lại sau.';
        }
        
        addMessage(errorMsg, false, false);
    }
}

// Chatbot send handler - Đơn giản và đáng tin cậy
function handleChatbotSend(e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    console.log('handleChatbotSend called');
    
    const chatbotInputEl = document.getElementById('chatbot-input');
    const chatbotSendEl = document.getElementById('chatbot-send');
    
    console.log('Input element:', chatbotInputEl);
    console.log('Send button:', chatbotSendEl);
    
    if (!chatbotInputEl || !chatbotSendEl) {
        console.error('Chatbot elements not found');
        return false;
    }
    
    const message = chatbotInputEl.value.trim();
    console.log('Message value:', message);
    
    if (!message) {
        console.log('Message is empty, not sending');
        return false;
    }
    
    console.log('Sending message:', message);
    
    // Add user message immediately
            addMessage(message, true);
    chatbotInputEl.value = '';
    
    // Disable send button
    chatbotSendEl.disabled = true;
    chatbotSendEl.style.opacity = '0.6';
    chatbotSendEl.style.cursor = 'not-allowed';
    
    // Send to AI
    sendMessageToAI(message).finally(() => {
        // Re-enable send button
        chatbotSendEl.disabled = false;
        chatbotSendEl.style.opacity = '1';
        chatbotSendEl.style.cursor = 'pointer';
        chatbotInputEl.focus();
    });
    
    return false;
}

// Initialize chatbot event listeners
function initializeChatbot() {
    const chatbotSendEl = document.getElementById('chatbot-send');
    const chatbotInputEl = document.getElementById('chatbot-input');
    
    if (!chatbotSendEl || !chatbotInputEl) {
        console.warn('Chatbot elements not found, will retry...');
        setTimeout(initializeChatbot, 500);
        return;
    }
    
    // Xóa data attribute để force re-attach (trong trường hợp cần)
    delete chatbotSendEl.dataset.listenerAttached;
    delete chatbotInputEl.dataset.listenerAttached;
    
    // Clone và replace để xóa tất cả event listeners cũ
    const newSendBtn = chatbotSendEl.cloneNode(true);
    chatbotSendEl.parentNode.replaceChild(newSendBtn, chatbotSendEl);
    
    const newInput = chatbotInputEl.cloneNode(true);
    chatbotInputEl.parentNode.replaceChild(newInput, chatbotInputEl);
    
    // Bây giờ attach event listeners vào elements mới
    // Attach click handler
    newSendBtn.addEventListener('click', handleChatbotSend, false);
    
    // Attach enter key handler
    newInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            e.stopPropagation();
            handleChatbotSend(e);
        }
    });
    
    // Mark as attached
    newSendBtn.dataset.listenerAttached = 'true';
    newInput.dataset.listenerAttached = 'true';
    
    console.log('Event listeners attached to:', {
        sendBtn: newSendBtn,
        input: newInput
    });
    console.log('Chatbot initialized successfully');
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(initializeChatbot, 100);
    });
} else {
    setTimeout(initializeChatbot, 100);
}

// Also try to initialize when chatbot widget is opened
if (chatbotWidget) {
    // Try to initialize when widget opens
    const checkAndInit = () => {
        if (chatbotWidget.classList.contains('active')) {
            setTimeout(() => {
                console.log('Widget opened, initializing chatbot...');
                initializeChatbot();
            }, 100);
        }
    };
    
    // Observe class changes
    const observer = new MutationObserver(checkAndInit);
    observer.observe(chatbotWidget, {
        attributes: true,
        attributeFilter: ['class']
    });
    
    // Also initialize on click
    if (floatingChatBtn) {
        floatingChatBtn.addEventListener('click', () => {
            setTimeout(() => {
                console.log('Floating button clicked, initializing chatbot...');
                initializeChatbot();
            }, 200);
        });
    }
}

// Currency Converter với API thời gian thực
// Fallback rates (dùng khi API fail)
const fallbackRates = {
    VND: { USD: 0.000042, EUR: 0.000038, JPY: 0.0062, CNY: 0.00030 },
    USD: { VND: 23800, EUR: 0.91, JPY: 147, CNY: 7.1 },
    EUR: { VND: 26150, USD: 1.10, JPY: 161, CNY: 7.8 },
    JPY: { VND: 162, USD: 0.0068, EUR: 0.0062, CNY: 0.048 },
    CNY: { VND: 3350, USD: 0.14, EUR: 0.13, JPY: 20.7 }
};

let exchangeRates = { ...fallbackRates };
let ratesLastUpdated = null;
let isUpdatingRates = false;
let exchangeApiUrl = null; // Sẽ được load từ config

const amountInput = document.getElementById('amount');
const fromCurrency = document.getElementById('from-currency');
const toCurrency = document.getElementById('to-currency');
const resultInput = document.getElementById('result');
const swapBtn = document.querySelector('.swap-btn');

// Lấy API URL từ server config
async function loadExchangeApiUrl() {
    if (exchangeApiUrl) return exchangeApiUrl; // Đã load rồi thì không load lại
    
    try {
        const siteUrl = window.SITE_URL || window.location.origin + '/TripAI';
        const response = await fetch(`${siteUrl}/home/getExchangeApiUrl`);
        
        if (!response.ok) {
            throw new Error('Failed to get API URL from server');
        }
        
        const data = await response.json();
        
        if (data.success && data.apiUrl) {
            exchangeApiUrl = data.apiUrl;
            console.log('Exchange API URL loaded from config:', exchangeApiUrl);
            return exchangeApiUrl;
        } else {
            throw new Error('Invalid response from server');
        }
    } catch (error) {
        console.warn('Failed to load API URL from config, using default:', error);
        // Fallback to default API
        exchangeApiUrl = 'https://api.exchangerate-api.com/v4/latest/USD';
        return exchangeApiUrl;
    }
}

// Hàm fetch tỷ giá từ API
async function fetchExchangeRates() {
    if (isUpdatingRates) return;
    
    isUpdatingRates = true;
    
    try {
        // Lấy API URL từ config trước
        const apiUrl = await loadExchangeApiUrl();
        
        // Fetch từ API
        const response = await fetch(apiUrl);
        
        if (!response.ok) {
            throw new Error('API request failed');
        }
        
        const data = await response.json();
        
        // Chuyển đổi từ rates của USD sang các cặp tiền tệ cần thiết
        const usdRates = data.rates;
        
        // Build exchange rates object
        const newRates = {
            USD: {
                VND: usdRates.VND || 23800,
                EUR: usdRates.EUR || 0.91,
                JPY: usdRates.JPY || 147,
                CNY: usdRates.CNY || 7.1
            },
            EUR: {
                VND: (usdRates.VND || 23800) / (usdRates.EUR || 0.91),
                USD: 1 / (usdRates.EUR || 0.91),
                JPY: (usdRates.JPY || 147) / (usdRates.EUR || 0.91),
                CNY: (usdRates.CNY || 7.1) / (usdRates.EUR || 0.91)
            },
            JPY: {
                VND: (usdRates.VND || 23800) / (usdRates.JPY || 147),
                USD: 1 / (usdRates.JPY || 147),
                EUR: (usdRates.EUR || 0.91) / (usdRates.JPY || 147),
                CNY: (usdRates.CNY || 7.1) / (usdRates.JPY || 147)
            },
            CNY: {
                VND: (usdRates.VND || 23800) / (usdRates.CNY || 7.1),
                USD: 1 / (usdRates.CNY || 7.1),
                EUR: (usdRates.EUR || 0.91) / (usdRates.CNY || 7.1),
                JPY: (usdRates.JPY || 147) / (usdRates.CNY || 7.1)
            },
            VND: {
                USD: 1 / (usdRates.VND || 23800),
                EUR: (usdRates.EUR || 0.91) / (usdRates.VND || 23800),
                JPY: (usdRates.JPY || 147) / (usdRates.VND || 23800),
                CNY: (usdRates.CNY || 7.1) / (usdRates.VND || 23800)
            }
        };
        
        exchangeRates = newRates;
        ratesLastUpdated = new Date();
        
        // Update status indicator
        updateRateStatus(true);
        
        // Update currency converter nếu đã có giá trị
        if (amountInput && amountInput.value) {
            // Đảm bảo giá trị input được parse đúng trước khi convert
            const parsedValue = parseNumber(amountInput.value);
            if (parsedValue > 0) {
                amountInput.value = formatNumberForDisplay(parsedValue);
                convertCurrency();
            }
        }
        
        console.log('Exchange rates updated from API at', ratesLastUpdated);
        
    } catch (error) {
        console.warn('Failed to fetch exchange rates, using fallback rates:', error);
        // Sử dụng fallback rates nếu API fail
        exchangeRates = { ...fallbackRates };
        updateRateStatus(false);
    } finally {
        isUpdatingRates = false;
    }
}

// Hàm cập nhật trạng thái tỷ giá
function updateRateStatus(isRealTime) {
    const rateStatus = document.getElementById('rate-status');
    const rateStatusText = document.getElementById('rate-status-text');
    const rateIcon = rateStatus?.querySelector('i');
    
    if (!rateStatus || !rateStatusText) return;
    
    if (isRealTime && ratesLastUpdated) {
        rateIcon.style.color = '#10b981';
        const updateTime = ratesLastUpdated.toLocaleTimeString('vi-VN', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
        rateStatusText.textContent = `Cập nhật lúc ${updateTime}`;
    } else {
        rateIcon.style.color = '#f59e0b';
        rateStatusText.textContent = 'Đang tải...';
    }
}

// Hàm normalize số - chuyển định dạng Việt Nam sang số
function parseNumber(value) {
    if (!value || value === '') return 0;
    
    // Chuyển thành string và loại bỏ khoảng trắng
    let str = String(value).trim().replace(/\s/g, '');
    
    // Loại bỏ tất cả dấu phẩy và chấm (có thể là separator)
    // Giữ lại dấu chấm cuối cùng nếu có (có thể là decimal separator)
    // Logic: thay thế tất cả phẩy và chấm, sau đó nếu có dấu chấm ở cuối thì giữ lại
    str = str.replace(/\./g, ''); // Loại bỏ tất cả dấu chấm (thousands separator)
    str = str.replace(/,/g, '.'); // Chuyển dấu phẩy thành chấm (decimal separator)
    
    // Parse số
    const num = parseFloat(str);
    return isNaN(num) ? 0 : num;
}

// Hàm format số cho input (chỉ format hiển thị, không dùng cho tính toán)
function formatNumberForInput(value) {
    if (!value || value === '' || isNaN(value)) return '';
    const num = Number(value);
    if (num === 0) return '0';
    
    // Format với dấu chấm làm decimal separator (cho input type="number")
    return num.toString();
}

// Hàm format số cho display (có thể có dấu phẩy và chấm)
function formatNumberForDisplay(value) {
    if (!value || value === '' || isNaN(value)) return '0';
    const num = Number(value);
    if (num === 0) return '0';
    
    // Format với locale Việt Nam cho hiển thị
    return num.toLocaleString('vi-VN', {
        maximumFractionDigits: 2,
        minimumFractionDigits: 0
    });
}

// Hàm quy đổi tiền tệ
function convertCurrency() {
    if (!amountInput || !fromCurrency || !toCurrency || !resultInput) return;
    
    // Parse input value (có thể có định dạng Việt Nam)
    const amount = parseNumber(amountInput.value);
    const from = fromCurrency.value;
    const to = toCurrency.value;
    
    if (from === to) {
        // Nếu cùng loại tiền, chỉ cần format lại
        resultInput.value = formatNumberForDisplay(amount);
        return;
    }
    
    const rate = exchangeRates[from]?.[to];
    if (rate && !isNaN(rate)) {
        const result = amount * rate;
        // Format kết quả cho display
        resultInput.value = formatNumberForDisplay(result);
    } else {
        resultInput.value = 'N/A';
    }
}

// Khởi tạo event listeners
if (amountInput && fromCurrency && toCurrency) {
    // Xử lý input với debounce để tránh parse quá nhiều
    let inputTimeout;
    amountInput.addEventListener('input', function() {
        clearTimeout(inputTimeout);
        inputTimeout = setTimeout(() => {
            // Normalize input value trước khi convert
            const currentValue = this.value;
            const parsedValue = parseNumber(currentValue);
            if (currentValue !== formatNumberForInput(parsedValue)) {
                // Nếu giá trị khác format chuẩn, cập nhật lại
                this.value = formatNumberForInput(parsedValue);
            }
            convertCurrency();
        }, 300);
    });
    
    fromCurrency.addEventListener('change', convertCurrency);
    toCurrency.addEventListener('change', convertCurrency);
}

if (swapBtn) {
    swapBtn.addEventListener('click', () => {
        const temp = fromCurrency.value;
        fromCurrency.value = toCurrency.value;
        toCurrency.value = temp;
        convertCurrency();
    });
}

// Khởi tạo currency converter khi DOM ready
function initializeCurrencyConverter() {
    // Đợi một chút để đảm bảo các element đã được render
    setTimeout(() => {
        // Fetch exchange rates khi trang load
        fetchExchangeRates();
        
        // Auto-update mỗi 30 phút
        setInterval(fetchExchangeRates, 30 * 60 * 1000);
        
        // Convert ngay nếu có giá trị mặc định (đợi một chút để rates được load xong)
        setTimeout(() => {
            if (amountInput && amountInput.value) {
                const parsedValue = parseNumber(amountInput.value);
                if (parsedValue > 0) {
                    amountInput.value = formatNumberForDisplay(parsedValue);
                    convertCurrency();
                }
            }
        }, 1500);
    }, 100);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeCurrencyConverter);
} else {
    initializeCurrencyConverter();
}

// Smooth Scroll for Anchor Links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        try {
            const href = this.getAttribute('href');
            // Bỏ qua nếu href chỉ là "#" hoặc rỗng (không hợp lệ cho querySelector)
            if (!href || href === '#' || href.length <= 1) {
                console.log('[Smooth Scroll] Skipping invalid href:', href);
                return;
            }
            
            // Kiểm tra href có hợp lệ không (phải bắt đầu bằng # và có ít nhất 1 ký tự sau)
            if (!href.startsWith('#') || href.length < 2) {
                console.log('[Smooth Scroll] Invalid href format:', href);
                return;
            }
            
            const target = document.querySelector(href);
            if (target) {
                const offsetTop = target.offsetTop - 80;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            } else {
                console.log('[Smooth Scroll] Target not found for:', href);
            }
        } catch (error) {
            console.error('[Smooth Scroll] Error:', error, 'href:', this.getAttribute('href'));
        }
    });
});

// Language Selector (Placeholder)
const languageSelector = document.getElementById('language');
if (languageSelector) {
    languageSelector.addEventListener('change', (e) => {
        console.log('Language changed to:', e.target.value);
        // In real application, this would trigger language change
        alert('Tính năng đa ngôn ngữ sẽ được cập nhật sớm!');
    });
}

// Form Validation for Booking (chỉ áp dụng cho tour booking form, không áp dụng cho hotel)
// Đã di chuyển logic này vào tour/detail.php để tránh chặn hotel booking

// Destination Card Click Handler - Removed to allow direct navigation to detail page

// Review Card Interactions
const reviewHearts = document.querySelectorAll('.review-meta .fa-heart');
reviewHearts.forEach(heart => {
    heart.addEventListener('click', function() {
        this.classList.toggle('far');
        this.classList.toggle('fas');
        if (this.classList.contains('fas')) {
            this.style.color = '#ef4444';
        } else {
            this.style.color = '';
        }
    });
});

// Lazy Loading Images (if needed)
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                }
                observer.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// Add loading animation
window.addEventListener('load', () => {
    document.body.classList.add('loaded');
});

// Console welcome message
console.log('%c TripAI - Nền tảng du lịch thông minh ', 'background: linear-gradient(135deg, #2563eb 0%, #10b981 100%); color: white; padding: 10px; font-size: 16px; font-weight: bold;');
console.log('%c Website được xây dựng với HTML, CSS & JavaScript ', 'color: #2563eb; font-size: 12px;');

// Hero Slider Auto Play
(function() {
    const heroSlides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dots .dot');
    let currentSlide = 0;
    let slideInterval;

    if (heroSlides.length === 0) return;

    // Function to show a specific slide
    function showSlide(index) {
        // Remove active class from all slides and dots
        heroSlides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));

        // Add active class to current slide and dot
        if (heroSlides[index]) {
            heroSlides[index].classList.add('active');
        }
        if (dots[index]) {
            dots[index].classList.add('active');
        }
        
        currentSlide = index;
    }

    // Function to go to next slide
    function nextSlide() {
        const nextIndex = (currentSlide + 1) % heroSlides.length;
        showSlide(nextIndex);
    }

    // Function to go to previous slide
    function prevSlide() {
        const prevIndex = (currentSlide - 1 + heroSlides.length) % heroSlides.length;
        showSlide(prevIndex);
    }

    // Auto play slides (change every 7 seconds)
    function startAutoPlay() {
        slideInterval = setInterval(nextSlide, 7000); // 7 seconds
    }

    // Stop auto play
    function stopAutoPlay() {
        if (slideInterval) {
            clearInterval(slideInterval);
        }
    }

    // Click on dots to navigate
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            stopAutoPlay();
            showSlide(index);
            startAutoPlay();
        });
    });

    // Click on next arrow
    const nextArrow = document.querySelector('.hero-arrow-next');
    if (nextArrow) {
        nextArrow.addEventListener('click', () => {
            stopAutoPlay();
            nextSlide();
            startAutoPlay();
        });
    }

    // Click on prev arrow
    const prevArrow = document.querySelector('.hero-arrow-prev');
    if (prevArrow) {
        prevArrow.addEventListener('click', () => {
            stopAutoPlay();
            prevSlide();
            startAutoPlay();
        });
    }

    // Pause on hover
    const heroSection = document.querySelector('.hero');
    if (heroSection) {
        heroSection.addEventListener('mouseenter', stopAutoPlay);
        heroSection.addEventListener('mouseleave', startAutoPlay);
    }

    // Start auto play
    startAutoPlay();
})();

// Enhanced AOS with Dynamic Refresh
(function() {
    // Refresh AOS khi có thay đổi nội dung động
    function refreshAOS() {
        if (typeof AOS !== 'undefined') {
            AOS.refresh();
        }
    }
    
    // Refresh khi DOM thay đổi
    const observer = new MutationObserver(function(mutations) {
        let shouldRefresh = false;
        mutations.forEach(function(mutation) {
            if (mutation.addedNodes.length > 0 || mutation.removedNodes.length > 0) {
                shouldRefresh = true;
            }
        });
        if (shouldRefresh) {
            setTimeout(refreshAOS, 100);
        }
    });
    
    // Bắt đầu observe
    if (document.body) {
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }
    
    // Refresh khi scroll (để đảm bảo animation trigger đúng)
    let scrollTimeout;
    window.addEventListener('scroll', function() {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(refreshAOS, 150);
    }, { passive: true });
    
    // Refresh khi resize
    window.addEventListener('resize', function() {
        refreshAOS();
    });
})();

// Lazy Load Images with Animation
(function() {
    const images = document.querySelectorAll('img[loading="lazy"]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        });
        
        images.forEach(function(img) {
            imageObserver.observe(img);
        });
    } else {
        // Fallback cho browsers không hỗ trợ IntersectionObserver
        images.forEach(function(img) {
            img.classList.add('loaded');
        });
    }
})();

// Smooth Scroll with Animation
(function() {
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
})();

// Hero Search Functionality
(function() {
    const heroSearchInput = document.getElementById('hero-search-input');
    const heroSearchBtn = document.querySelector('.hero-search-fixed .search-btn');
    const heroSearchFixed = document.querySelector('.hero-search-fixed');
    
    if (heroSearchInput && heroSearchBtn && heroSearchFixed) {
        // Lấy explore URL từ data attribute
        const exploreUrl = heroSearchFixed.getAttribute('data-explore-url') || '/explore';
        
        // Xử lý click nút tìm kiếm
        heroSearchBtn.addEventListener('click', function(e) {
            e.preventDefault();
            performHeroSearch();
        });
        
        // Xử lý nhấn Enter trong input
        heroSearchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                performHeroSearch();
            }
        });
        
        function performHeroSearch() {
            const query = heroSearchInput.value.trim();
            
            if (query) {
                // Chuyển hướng đến trang explore với query parameter
                window.location.href = exploreUrl + '?q=' + encodeURIComponent(query);
            } else {
                // Nếu không có query, chỉ chuyển đến trang explore
                window.location.href = exploreUrl;
            }
        }
    }
})();

// Messenger Widget - Giống Messenger (Đầy đủ lịch sử tin nhắn)
(function() {
    // Đợi DOM load xong
    function initMessenger() {
        console.log('[Messenger] Initializing messenger widget...');
        const openMessengerBtn = document.getElementById('open-messenger-btn');
        const messengerWidget = document.getElementById('messenger-widget');
        const openMessengerBtnAdmin = document.getElementById('open-messenger-btn-admin');
        
        console.log('[Messenger] Elements found:', {
            openMessengerBtn: !!openMessengerBtn,
            messengerWidget: !!messengerWidget,
            openMessengerBtnAdmin: !!openMessengerBtnAdmin
        });
        
        // Nếu không có messenger widget, thử lại sau một chút
        if (!messengerWidget) {
            console.log('[Messenger] Messenger widget not found, will retry...');
            // Nếu có nút mở messenger hoặc nút admin, đợi thêm một chút để widget được load
            if (openMessengerBtn || openMessengerBtnAdmin) {
                console.log('[Messenger] Retrying in 200ms...');
                setTimeout(initMessenger, 200);
            } else {
                console.log('[Messenger] No buttons found, giving up');
            }
            return;
        }
        
        console.log('[Messenger] Messenger widget found, continuing initialization...');
        
        const messengerClose = document.getElementById('messenger-close');
        const messengerMessages = document.getElementById('messenger-messages');
        const messengerForm = document.getElementById('messenger-input-form');
        const messengerInput = document.getElementById('messenger-input');
        const messengerSend = document.getElementById('messenger-send');
        const messengerAttachBtn = document.getElementById('messenger-attach-btn');
        const messengerImageInput = document.getElementById('messenger-image-input');

        let pollInterval = null;
        let lastMessageId = 0;
        let isFetching = false;
        let currentChatUserId = null;
        let isAdmin = false;

    function getSiteUrl() {
        return window.SITE_URL || window.location.origin + '/TripAI';
    }

    function toggleMessenger(show) {
        const shouldShow = typeof show === 'boolean' ? show : !messengerWidget.classList.contains('active');

        if (shouldShow) {
            messengerWidget.classList.add('active');
            messengerInput.focus();
            fetchHistory(true);
            startPolling();
        } else {
            messengerWidget.classList.remove('active');
            stopPolling();
        }
    }

    // Mở messenger từ nút trong mobile menu
    if (openMessengerBtn) {
        openMessengerBtn.addEventListener('click', (e) => {
            e.preventDefault();
            // Kiểm tra xem messenger widget có tồn tại không
            if (!messengerWidget) {
                console.error('Messenger widget not found in DOM');
                alert('Messenger widget không khả dụng. Vui lòng tải lại trang.');
                return;
            }
            toggleMessenger(true);
            // Đóng mobile menu nếu có
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenu) {
                mobileMenu.classList.remove('active');
            }
        });
    }

    // Lắng nghe custom event để mở messenger từ admin sidebar
    window.addEventListener('messenger-open', () => {
        if (messengerWidget) {
            if (messengerWidget.classList.contains('active')) {
                // Nếu đã active, chỉ cần fetch history và start polling
                fetchHistory(true);
                startPolling();
            } else {
                // Nếu chưa active, gọi toggleMessenger
                toggleMessenger(true);
            }
        }
    });
    
    // Lắng nghe event để mở messenger với user cụ thể (từ admin/users)
    window.addEventListener('messenger-open-with-user', (e) => {
        const { userId, userName } = e.detail || {};
        if (userId && messengerWidget) {
            // Set currentChatUserId trong scope của messenger widget
            currentChatUserId = userId;
            isAdmin = true;
            
            // Cập nhật header
            const messengerHeaderInfo = messengerWidget.querySelector('.messenger-header-info');
            if (messengerHeaderInfo) {
                const titleElement = messengerHeaderInfo.querySelector('h4');
                if (titleElement && userName) {
                    titleElement.textContent = 'Chat với ' + userName;
                }
            }
            
            // Load history với user này
            if (messengerWidget.classList.contains('active')) {
                fetchHistory(true);
                startPolling();
            } else {
                toggleMessenger(true);
            }
        }
    });
    
    // Xử lý nút tin nhắn trong admin sidebar (hoạt động ở mọi trang)
    // Lưu ý: code này nằm trong function initMessenger, nên messengerWidget đã được kiểm tra
    console.log('[Messenger] Checking admin button:', openMessengerBtnAdmin);
    if (openMessengerBtnAdmin) {
        console.log('[Messenger] Admin button found, checking listener attribute');
        // Kiểm tra xem đã có event listener chưa để tránh duplicate
        if (!openMessengerBtnAdmin.hasAttribute('data-messenger-listener')) {
            console.log('[Messenger] Adding click listener to admin button');
            openMessengerBtnAdmin.setAttribute('data-messenger-listener', 'true');
            openMessengerBtnAdmin.addEventListener('click', (e) => {
                e.preventDefault();
                console.log('[Messenger] Admin button clicked!');
                console.log('[Messenger] Messenger widget:', messengerWidget);
                
                // Luôn mở messenger-widget (giống như các role khác)
                if (messengerWidget) {
                    console.log('[Messenger] Opening messenger widget directly');
                    if (messengerWidget.classList.contains('active')) {
                        console.log('[Messenger] Closing messenger');
                        toggleMessenger(false);
                    } else {
                        console.log('[Messenger] Opening messenger');
                        toggleMessenger(true);
                    }
                } else {
                    console.error('[Messenger] ERROR: No messenger widget found!');
                    // Dispatch custom event để thử lại
                    const event = new CustomEvent('messenger-open');
                    window.dispatchEvent(event);
                }
            });
            console.log('[Messenger] Admin button listener added successfully');
        } else {
            console.log('[Messenger] Admin button already has listener');
        }
    } else {
        console.log('[Messenger] Admin button not found in DOM');
    }
    
    // Expose toggleMessenger function để có thể gọi từ bên ngoài
    window.toggleMessengerWidget = toggleMessenger;

    // Đóng messenger
    if (messengerClose) {
        messengerClose.addEventListener('click', () => {
            toggleMessenger(false);
        });
    }

    // Thêm tin nhắn vào UI
    function appendMessage(message) {
        if (!message || !message.id) return;

        // Xác định tin nhắn là từ user hay admin
        let isUser;
        if (isAdmin) {
            isUser = Number(message.sender_id) === Number(window.currentUserId);
        } else {
            isUser = Number(message.sender_id) === Number(window.currentUserId);
        }

        const messageDiv = document.createElement('div');
        messageDiv.className = `messenger-message ${isUser ? 'sent' : 'received'}`;
        messageDiv.setAttribute('data-message-id', message.id); // Đánh dấu để tránh duplicate
        
        // Hiển thị ảnh nếu có
        if (message.image_url) {
            const img = document.createElement('img');
            img.src = message.image_url;
            img.className = 'messenger-message-image';
            img.alt = 'Hình ảnh';
            img.style.cursor = 'pointer';
            img.onclick = () => window.open(message.image_url, '_blank');
            messageDiv.appendChild(img);
        }
        
        // Hiển thị text nếu có
        if (message.message) {
            const textDiv = document.createElement('div');
            textDiv.textContent = message.message;
            messageDiv.appendChild(textDiv);
        }
        
        // Hiển thị thời gian
        const timeDiv = document.createElement('div');
        timeDiv.className = 'messenger-message-time';
        const date = new Date(message.sent_at.replace(' ', 'T'));
        timeDiv.textContent = date.toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit' });
        messageDiv.appendChild(timeDiv);
        
        messengerMessages.appendChild(messageDiv);
        messengerMessages.scrollTop = messengerMessages.scrollHeight;

        lastMessageId = Math.max(lastMessageId, Number(message.id));
    }

    // Hiển thị danh sách users bên trái (cho admin)
    function renderUsersList(usersList) {
        const usersListContainer = document.getElementById('messenger-users-list');
        if (!usersListContainer) return;
        
        if (!usersList || usersList.length === 0) {
            usersListContainer.innerHTML = '<div class="messenger-users-loading">Chưa có người dùng nào</div>';
            return;
        }
        
        usersListContainer.innerHTML = '';
        
        usersList.forEach(user => {
            const userItem = document.createElement('div');
            userItem.className = 'messenger-user-item';
            userItem.setAttribute('data-user-id', user.id);
            
            // Highlight user đang được chọn
            if (currentChatUserId && Number(user.id) === Number(currentChatUserId)) {
                userItem.classList.add('active');
            }
            
            // Avatar
            const avatar = document.createElement('div');
            avatar.className = 'messenger-user-avatar';
            const initials = user.name ? user.name.charAt(0).toUpperCase() : 'U';
            avatar.textContent = initials;
            userItem.appendChild(avatar);
            
            // User info
            const userInfo = document.createElement('div');
            userInfo.className = 'messenger-user-info';
            
            const userName = document.createElement('div');
            userName.className = 'messenger-user-name';
            userName.textContent = user.name || 'Người dùng';
            userInfo.appendChild(userName);
            
            if (user.last_message) {
                const lastMessage = document.createElement('div');
                lastMessage.className = 'messenger-user-last-message';
                lastMessage.textContent = user.last_message;
                userInfo.appendChild(lastMessage);
            }
            
            userItem.appendChild(userInfo);
            
            // Time (nếu có)
            if (user.last_message_time) {
                const time = document.createElement('div');
                time.className = 'messenger-user-time';
                const date = new Date(user.last_message_time.replace(' ', 'T'));
                time.textContent = date.toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit' });
                userItem.appendChild(time);
            }
            
            // Click handler
            userItem.addEventListener('click', () => {
                // Remove active class from all items
                usersListContainer.querySelectorAll('.messenger-user-item').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Add active class to clicked item
                userItem.classList.add('active');
                
                // Set current chat user
                currentChatUserId = user.id;
                window.currentChatUserId = user.id;
                
                // Update header
                const headerTitle = document.getElementById('messenger-header-title');
                const headerSubtitle = document.getElementById('messenger-header-subtitle');
                if (headerTitle) {
                    headerTitle.textContent = user.name || 'Người dùng';
                }
                if (headerSubtitle) {
                    headerSubtitle.textContent = 'Đang trực tuyến';
                }
                
                // Load messages with this user
                fetchHistory(true);
                startPolling();
            });
            
            usersListContainer.appendChild(userItem);
        });
    }

    // Tải lịch sử tin nhắn
    async function fetchHistory(isInitial = false) {
        if (isFetching) return;
        isFetching = true;

        try {
            let params = [];
            if (lastMessageId && !isInitial) {
                params.push(`since_id=${encodeURIComponent(lastMessageId)}`);
            }
            // Nếu là admin và đang chat với user cụ thể (từ window hoặc local scope)
            const targetUserId = currentChatUserId || window.currentChatUserId;
            if (isAdmin && targetUserId) {
                params.push(`user_id=${encodeURIComponent(targetUserId)}`);
                // Đồng bộ với window
                currentChatUserId = targetUserId;
            }
            const queryString = params.length > 0 ? '?' + params.join('&') : '';
            
            const response = await fetch(`${getSiteUrl()}/chat/adminHistory${queryString}`, {
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'include'
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                if (isInitial) {
                    messengerMessages.innerHTML = '<div style="padding: 1rem; text-align: center; color: #666;">Không thể tải tin nhắn. Vui lòng thử lại.</div>';
                }
                stopPolling();
                return;
            }

            // Ghi nhớ userId
            if (typeof window.currentUserId === 'undefined') {
                window.currentUserId = data.current_user_id || data.user_id;
            }

            // Xác định role
            if (data.is_admin) {
                isAdmin = true;
                currentChatUserId = data.user_id;
                
                // Kích hoạt admin mode cho messenger widget
                if (messengerWidget) {
                    messengerWidget.classList.add('admin-mode');
                }
                
                // Hiển thị danh sách users bên trái
                if (isInitial && data.users_list) {
                    renderUsersList(data.users_list);
                }
                
                // Nếu là admin và có danh sách user nhưng chưa chọn user nào
                if (isInitial && data.users_list && data.users_list.length > 0 && (!data.messages || data.messages.length === 0) && !currentChatUserId) {
                    messengerMessages.innerHTML = '<div style="padding: 1rem; text-align: center; color: #666;">Chọn một user từ danh sách để xem tin nhắn. Hoặc gửi tin nhắn để trả lời user cuối cùng.</div>';
                    return;
                }
            } else {
                isAdmin = false;
                currentChatUserId = null;
                
                // Tắt admin mode
                if (messengerWidget) {
                    messengerWidget.classList.remove('admin-mode');
                }
            }

            if (isInitial) {
                messengerMessages.innerHTML = '';
                lastMessageId = 0;
            }

            // Chỉ thêm tin nhắn mới (tránh duplicate)
            (data.messages || []).forEach(msg => {
                // Kiểm tra xem tin nhắn đã có chưa
                const existingMsg = messengerMessages.querySelector(`[data-message-id="${msg.id}"]`);
                if (!existingMsg) {
                    appendMessage(msg);
                }
            });

            if (isInitial && (!data.messages || data.messages.length === 0)) {
                if (isAdmin) {
                    messengerMessages.innerHTML = '<div style="padding: 1rem; text-align: center; color: #666;">Chưa có tin nhắn nào. Khi có user gửi tin nhắn, bạn sẽ thấy ở đây.</div>';
                } else {
                    messengerMessages.innerHTML = '<div style="padding: 1rem; text-align: center; color: #666;">Chưa có tin nhắn nào. Hãy bắt đầu cuộc trò chuyện!</div>';
                }
            }
        } catch (error) {
            console.error('Error loading messages:', error);
            if (isInitial) {
                messengerMessages.innerHTML = '<div style="padding: 1rem; text-align: center; color: #dc2626;">Không thể kết nối đến máy chủ.</div>';
            }
            stopPolling();
        } finally {
            isFetching = false;
        }
    }

    // Gửi tin nhắn
    async function sendMessage(message, imageFile = null) {
        try {
            let payload;
            
            if (imageFile) {
                // Gửi FormData nếu có ảnh
                const formData = new FormData();
                formData.append('message', message || '');
                formData.append('image', imageFile);
                
                // Nếu là admin và đang chat với user cụ thể
                const targetUserId = currentChatUserId || window.currentChatUserId;
                if (isAdmin && targetUserId) {
                    formData.append('receiver_id', targetUserId);
                }
                
                const response = await fetch(`${getSiteUrl()}/chat/adminSend`, {
                    method: 'POST',
                    body: formData,
                    credentials: 'include'
                });
                
                const data = await response.json();
                
                if (!response.ok || !data.success) {
                    throw new Error(data.error || 'Không thể gửi tin nhắn.');
                }
                
                return data.message;
            } else {
                // Gửi JSON nếu chỉ có text
                payload = { message };
                
                // Nếu là admin và đang chat với user cụ thể
                const targetUserId = currentChatUserId || window.currentChatUserId;
                if (isAdmin && targetUserId) {
                    payload.receiver_id = targetUserId;
                }
                
                const response = await fetch(`${getSiteUrl()}/chat/adminSend`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload),
                    credentials: 'include'
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.error || 'Không thể gửi tin nhắn.');
                }

                return data.message;
            }
        } catch (error) {
            console.error('Error sending message:', error);
            alert(error.message);
            throw error;
        }
    }

    function startPolling() {
        if (pollInterval) return;
        pollInterval = setInterval(() => fetchHistory(false), 3000);
    }

    function stopPolling() {
        if (pollInterval) {
            clearInterval(pollInterval);
            pollInterval = null;
        }
    }

    // Gửi tin nhắn từ form
    if (messengerForm) {
        messengerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messengerInput.value.trim();
            const imageFile = messengerImageInput.files[0];
            
            if (!message && !imageFile) return;

            messengerSend.disabled = true;
            const messageText = message;
            const fileToSend = imageFile;

            try {
                // Hiển thị tin nhắn ngay lập tức (optimistic update)
                if (messageText || fileToSend) {
                    const tempMessage = {
                        id: 'temp_' + Date.now(),
                        sender_id: window.currentUserId || 0,
                        message: messageText,
                        image_url: fileToSend ? URL.createObjectURL(fileToSend) : null,
                        sent_at: new Date().toISOString()
                    };
                    appendMessage(tempMessage);
                }

                messengerInput.value = '';
                messengerImageInput.value = '';

                const savedMessage = await sendMessage(messageText, fileToSend);
                
                // Cập nhật lastMessageId để polling không load lại tin nhắn vừa gửi
                if (savedMessage && savedMessage.id) {
                    lastMessageId = Math.max(lastMessageId, Number(savedMessage.id));
                }
                
                // Xóa tin nhắn tạm và thêm tin nhắn thật (chỉ nếu chưa có trong danh sách)
                const lastMsg = messengerMessages.lastElementChild;
                if (lastMsg && lastMsg.querySelector('.messenger-message-time')) {
                    lastMsg.remove();
                }
                
                // Chỉ thêm tin nhắn thật nếu chưa có (tránh duplicate)
                if (savedMessage && savedMessage.id) {
                    // Kiểm tra xem tin nhắn đã có chưa
                    const existingMsg = messengerMessages.querySelector(`[data-message-id="${savedMessage.id}"]`);
                    if (!existingMsg) {
                        appendMessage(savedMessage);
                    }
                }
            } catch (error) {
                // Xóa tin nhắn tạm nếu gửi thất bại
                const lastMsg = messengerMessages.lastElementChild;
                if (lastMsg && lastMsg.querySelector('.messenger-message-time')) {
                    lastMsg.remove();
                }
            } finally {
                messengerSend.disabled = false;
            }
        });
    }

    // Đính kèm ảnh
    if (messengerAttachBtn && messengerImageInput) {
        messengerAttachBtn.addEventListener('click', () => {
            messengerImageInput.click();
        });

        messengerImageInput.addEventListener('change', async (e) => {
            const file = e.target.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('Vui lòng chọn file ảnh!');
                messengerImageInput.value = '';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Kích thước ảnh không được vượt quá 5MB!');
                messengerImageInput.value = '';
                return;
            }

            // Tự động gửi ảnh khi chọn
            messengerSend.disabled = true;
            try {
                const tempMessage = {
                    id: 'temp_' + Date.now(),
                    sender_id: window.currentUserId || 0,
                    message: '',
                    image_url: URL.createObjectURL(file),
                    sent_at: new Date().toISOString()
                };
                appendMessage(tempMessage);

                const savedMessage = await sendMessage('', file);
                
                // Cập nhật lastMessageId để polling không load lại tin nhắn vừa gửi
                if (savedMessage && savedMessage.id) {
                    lastMessageId = Math.max(lastMessageId, Number(savedMessage.id));
                }
                
                // Xóa tin nhắn tạm và thêm tin nhắn thật (chỉ nếu chưa có)
                const lastMsg = messengerMessages.lastElementChild;
                if (lastMsg) {
                    lastMsg.remove();
                }
                
                // Chỉ thêm tin nhắn thật nếu chưa có (tránh duplicate)
                if (savedMessage && savedMessage.id) {
                    const existingMsg = messengerMessages.querySelector(`[data-message-id="${savedMessage.id}"]`);
                    if (!existingMsg) {
                        appendMessage(savedMessage);
                    }
                }
            } catch (error) {
                // Xóa preview nếu gửi thất bại
                const lastMsg = messengerMessages.lastElementChild;
                if (lastMsg) {
                    lastMsg.remove();
                }
            } finally {
                messengerSend.disabled = false;
                messengerImageInput.value = '';
            }
        });
    }

        // Đóng khi nhấn ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && messengerWidget && messengerWidget.classList.contains('active')) {
                toggleMessenger(false);
            }
        });
    }
    
    // Khởi tạo khi DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMessenger);
    } else {
        // DOM đã sẵn sàng
        initMessenger();
    }
})();
