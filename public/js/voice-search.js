/**
 * Voice Search Functionality
 * Sử dụng Web Speech API để chuyển đổi giọng nói thành text
 */

class VoiceSearch {
    constructor(inputElement, buttonElement) {
        this.input = inputElement;
        this.button = buttonElement;
        this.recognition = null;
        this.isListening = false;
        this.supported = false;
        
        this.init();
    }
    
    init() {
        // Kiểm tra trình duyệt có hỗ trợ Web Speech API không
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        
        if (!SpeechRecognition) {
            // Ẩn nút microphone nếu không hỗ trợ
            if (this.button) {
                this.button.style.display = 'none';
            }
            return;
        }
        
        this.supported = true;
        this.recognition = new SpeechRecognition();
        this.setupRecognition();
        this.setupButton();
    }
    
    setupRecognition() {
        // Cấu hình recognition
        this.recognition.continuous = false; // Dừng sau khi người dùng ngừng nói
        this.recognition.interimResults = false; // Chỉ trả về kết quả cuối cùng
        this.recognition.lang = 'vi-VN'; // Ngôn ngữ tiếng Việt
        
        // Xử lý khi có kết quả
        this.recognition.onresult = (event) => {
            const transcript = event.results[0][0].transcript;
            this.input.value = transcript;
            this.input.dispatchEvent(new Event('input', { bubbles: true }));
            this.stopListening();
        };
        
        // Xử lý lỗi
        this.recognition.onerror = (event) => {
            console.error('Speech recognition error:', event.error);
            this.stopListening();
            
            let errorMessage = 'Đã xảy ra lỗi khi nhận diện giọng nói.';
            switch(event.error) {
                case 'no-speech':
                    errorMessage = 'Không phát hiện giọng nói. Vui lòng thử lại.';
                    break;
                case 'audio-capture':
                    errorMessage = 'Không thể truy cập microphone. Vui lòng kiểm tra quyền truy cập.';
                    break;
                case 'not-allowed':
                    errorMessage = 'Quyền truy cập microphone bị từ chối. Vui lòng cấp quyền trong cài đặt trình duyệt.';
                    break;
                case 'network':
                    errorMessage = 'Lỗi kết nối mạng. Vui lòng kiểm tra kết nối internet.';
                    break;
            }
            
            // Hiển thị thông báo lỗi
            this.showError(errorMessage);
        };
        
        // Xử lý khi kết thúc
        this.recognition.onend = () => {
            this.stopListening();
        };
    }
    
    setupButton() {
        if (!this.button) return;
        
        this.button.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            if (this.isListening) {
                this.stopListening();
            } else {
                this.startListening();
            }
        });
    }
    
    async startListening() {
        if (!this.supported) {
            alert('Trình duyệt của bạn không hỗ trợ tính năng tìm kiếm bằng giọng nói.');
            return;
        }
        
        try {
            // Yêu cầu quyền truy cập microphone
            await navigator.mediaDevices.getUserMedia({ audio: true });
            
            this.isListening = true;
            this.recognition.start();
            this.updateButtonState(true);
            this.showListeningIndicator();
            
        } catch (error) {
            console.error('Microphone access error:', error);
            let errorMessage = 'Không thể truy cập microphone.';
            
            if (error.name === 'NotAllowedError' || error.name === 'PermissionDeniedError') {
                errorMessage = 'Quyền truy cập microphone bị từ chối. Vui lòng cấp quyền trong cài đặt trình duyệt và thử lại.';
            } else if (error.name === 'NotFoundError') {
                errorMessage = 'Không tìm thấy microphone. Vui lòng kiểm tra thiết bị của bạn.';
            }
            
            this.showError(errorMessage);
        }
    }
    
    stopListening() {
        if (this.recognition && this.isListening) {
            try {
                this.recognition.stop();
            } catch (e) {
                // Ignore errors when stopping
            }
        }
        this.isListening = false;
        this.updateButtonState(false);
        this.hideListeningIndicator();
    }
    
    updateButtonState(listening) {
        if (!this.button) return;
        
        if (listening) {
            this.button.classList.add('listening');
            this.button.setAttribute('title', 'Đang nghe... Nhấn để dừng');
        } else {
            this.button.classList.remove('listening');
            this.button.setAttribute('title', 'Tìm kiếm bằng giọng nói');
        }
    }
    
    showListeningIndicator() {
        // Tạo hoặc cập nhật indicator
        let indicator = document.getElementById('voice-search-indicator');
        if (!indicator) {
            indicator = document.createElement('div');
            indicator.id = 'voice-search-indicator';
            indicator.innerHTML = '<i class="fas fa-microphone"></i> <span>Đang nghe...</span>';
            document.body.appendChild(indicator);
        }
        indicator.classList.add('active');
        
        // Tự động ẩn sau 5 giây nếu không có kết quả
        setTimeout(() => {
            if (this.isListening) {
                indicator.classList.remove('active');
            }
        }, 5000);
    }
    
    hideListeningIndicator() {
        const indicator = document.getElementById('voice-search-indicator');
        if (indicator) {
            indicator.classList.remove('active');
        }
    }
    
    showError(message) {
        // Tạo hoặc cập nhật thông báo lỗi
        let errorDiv = document.getElementById('voice-search-error');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.id = 'voice-search-error';
            document.body.appendChild(errorDiv);
        }
        
        errorDiv.textContent = message;
        errorDiv.classList.add('active');
        
        // Tự động ẩn sau 5 giây
        setTimeout(() => {
            errorDiv.classList.remove('active');
        }, 5000);
    }
}

// Khởi tạo voice search cho tất cả các ô tìm kiếm
document.addEventListener('DOMContentLoaded', function() {
    // Tìm tất cả các ô tìm kiếm có class hoặc data attribute đặc biệt
    const searchInputs = document.querySelectorAll('.searchbox, input[name="search"], input[name="q"], input[name="location"], #search-input, #tour-search-input, #hotel-search-input, .hero-search input[type="text"], #maps-search-input');
    
    searchInputs.forEach(input => {
        // Tạo wrapper nếu chưa có
        if (!input.parentElement.classList.contains('voice-search-wrapper')) {
            const wrapper = document.createElement('div');
            wrapper.className = 'voice-search-wrapper';
            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(input);
            
            // Tạo nút microphone
            const voiceButton = document.createElement('button');
            voiceButton.type = 'button';
            voiceButton.className = 'voice-search-btn';
            voiceButton.innerHTML = '<i class="fas fa-microphone"></i>';
            voiceButton.setAttribute('title', 'Tìm kiếm bằng giọng nói');
            voiceButton.setAttribute('aria-label', 'Tìm kiếm bằng giọng nói');
            
            wrapper.appendChild(voiceButton);
            
            // Khởi tạo VoiceSearch
            new VoiceSearch(input, voiceButton);
        }
    });
    
    // Xử lý cho các ô tìm kiếm đã có wrapper sẵn
    const existingWrappers = document.querySelectorAll('.voice-search-wrapper');
    existingWrappers.forEach(wrapper => {
        const input = wrapper.querySelector('input');
        const button = wrapper.querySelector('.voice-search-btn');
        if (input && button) {
            new VoiceSearch(input, button);
        }
    });
});

