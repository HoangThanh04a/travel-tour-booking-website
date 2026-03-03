/**
 * Tour Search Enhancement
 * Tải danh sách 63 tỉnh thành và xử lý tìm kiếm nâng cao
 */

// Cache cho danh sách tỉnh thành
let provincesCache = null;

/**
 * Load danh sách 63 tỉnh thành từ API
 */
async function loadProvinces() {
    if (provincesCache) {
        return provincesCache;
    }

    try {
        const response = await fetch('https://provinces.open-api.vn/api/p/');
        if (!response.ok) {
            throw new Error('Failed to fetch provinces');
        }
        const data = await response.json();
        provincesCache = data;
        return data;
    } catch (error) {
        console.error('Error loading provinces:', error);
        // Fallback: trả về danh sách tỉnh thành phổ biến
        return [
            { code: 1, name: 'Hà Nội' },
            { code: 48, name: 'Đà Nẵng' },
            { code: 79, name: 'Hồ Chí Minh' },
            { code: 56, name: 'Khánh Hòa' },
            { code: 38, name: 'Lâm Đồng' },
            { code: 15, name: 'Lào Cai' },
            { code: 22, name: 'Quảng Ninh' },
            { code: 77, name: 'Bà Rịa - Vũng Tàu' },
            { code: 68, name: 'Phú Quốc' },
            { code: 46, name: 'Thừa Thiên Huế' }
        ];
    }
}

// Mapping các tỉnh thành theo miền
const provincesByRegion = {
    north: [
        'Hà Nội', 'Hải Phòng', 'Hải Dương', 'Hưng Yên', 'Hà Nam', 'Nam Định', 'Thái Bình', 
        'Ninh Bình', 'Bắc Ninh', 'Vĩnh Phúc', 'Quảng Ninh', 'Lào Cai', 'Yên Bái', 'Tuyên Quang', 
        'Hà Giang', 'Cao Bằng', 'Bắc Kạn', 'Thái Nguyên', 'Lạng Sơn', 'Bắc Giang', 'Phú Thọ', 
        'Điện Biên', 'Lai Châu', 'Sơn La', 'Hòa Bình'
    ],
    central: [
        'Đà Nẵng', 'Quảng Nam', 'Quảng Ngãi', 'Bình Định', 'Phú Yên', 'Khánh Hòa', 'Ninh Thuận', 
        'Bình Thuận', 'Thừa Thiên Huế', 'Quảng Trị', 'Quảng Bình', 'Hà Tĩnh', 'Nghệ An', 'Thanh Hóa',
        'Kon Tum', 'Gia Lai', 'Đắk Lắk', 'Đắk Nông', 'Lâm Đồng'
    ],
    south: [
        'Hồ Chí Minh', 'Bình Dương', 'Đồng Nai', 'Bà Rịa - Vũng Tàu', 'Tây Ninh', 'Bình Phước', 
        'Long An', 'Đồng Tháp', 'An Giang', 'Kiên Giang', 'Cà Mau', 'Bạc Liêu', 'Sóc Trăng', 
        'Trà Vinh', 'Bến Tre', 'Vĩnh Long', 'Tiền Giang', 'Cần Thơ', 'Hậu Giang'
    ]
};

/**
 * Populate province dropdown với filter theo miền
 */
async function populateProvinceDropdown(selectedRegion = null) {
    const provinceSelect = document.getElementById('tour-province');
    if (!provinceSelect) return;

    // Show loading
    provinceSelect.innerHTML = '<option value="">Đang tải...</option>';
    provinceSelect.disabled = true;

    try {
        const allProvinces = await loadProvinces();
        
        // Lọc tỉnh thành theo miền nếu có chọn miền
        let filteredProvinces = allProvinces;
        if (selectedRegion && provincesByRegion[selectedRegion]) {
            const regionProvinces = provincesByRegion[selectedRegion];
            filteredProvinces = allProvinces.filter(province => {
                const provinceName = province.name || '';
                return regionProvinces.some(regionProvince => 
                    provinceName.includes(regionProvince) || regionProvince.includes(provinceName)
                );
            });
        }
        
        // Clear và thêm option "Tất cả"
        provinceSelect.innerHTML = '<option value="">Tất cả tỉnh thành</option>';
        
        // Add provinces
        filteredProvinces.forEach(province => {
            const option = document.createElement('option');
            option.value = province.name || province.code;
            option.textContent = province.name;
            provinceSelect.appendChild(option);
        });

        // Restore selected value if exists
        const savedValue = sessionStorage.getItem('tour_search_province');
        if (savedValue) {
            // Chỉ restore nếu giá trị còn trong danh sách đã filter
            const exists = Array.from(provinceSelect.options).some(opt => opt.value === savedValue);
            if (exists) {
                provinceSelect.value = savedValue;
            }
        }

        provinceSelect.disabled = false;
    } catch (error) {
        console.error('Error populating provinces:', error);
        provinceSelect.innerHTML = '<option value="">Lỗi tải dữ liệu</option>';
        provinceSelect.disabled = false;
    }
}

/**
 * Initialize tour search form
 */
function initializeTourSearch() {
    // Lấy region từ URL hoặc sessionStorage
    const urlParams = new URLSearchParams(window.location.search);
    const selectedRegion = urlParams.get('region') || sessionStorage.getItem('tour_search_region') || null;
    
    // Load provinces when page loads với region nếu có
    if (document.getElementById('tour-province')) {
        populateProvinceDropdown(selectedRegion);
    }
    
    // Lắng nghe sự kiện thay đổi miền để lọc lại tỉnh thành
    const regionSelect = document.getElementById('tour-region');
    if (regionSelect) {
        regionSelect.addEventListener('change', function() {
            const region = this.value || null;
            sessionStorage.setItem('tour_search_region', region || '');
            populateProvinceDropdown(region);
            // Reset province khi đổi miền
            const provinceSelect = document.getElementById('tour-province');
            if (provinceSelect) {
                provinceSelect.value = '';
                sessionStorage.removeItem('tour_search_province');
            }
        });
    }

    // Save form values to sessionStorage for persistence
    const searchForm = document.getElementById('tour-search-form');
    if (searchForm) {
        // Load saved values
        const savedProvince = sessionStorage.getItem('tour_search_province');
        const savedPriceMin = sessionStorage.getItem('tour_search_price_min');
        const savedPriceMax = sessionStorage.getItem('tour_search_price_max');
        const savedDuration = sessionStorage.getItem('tour_search_duration');
        const savedPeople = sessionStorage.getItem('tour_search_people');

        if (savedProvince && document.getElementById('tour-province')) {
            document.getElementById('tour-province').value = savedProvince;
        }
        if (savedPriceMin && document.getElementById('tour-price-min')) {
            document.getElementById('tour-price-min').value = savedPriceMin;
        }
        if (savedPriceMax && document.getElementById('tour-price-max')) {
            document.getElementById('tour-price-max').value = savedPriceMax;
        }
        if (savedDuration && document.getElementById('tour-duration')) {
            document.getElementById('tour-duration').value = savedDuration;
        }
        if (savedPeople && document.getElementById('tour-people')) {
            document.getElementById('tour-people').value = savedPeople;
        }

        // Save values on change
        searchForm.addEventListener('change', (e) => {
            if (e.target.id === 'tour-province') {
                sessionStorage.setItem('tour_search_province', e.target.value);
            } else if (e.target.id === 'tour-price-min') {
                sessionStorage.setItem('tour_search_price_min', e.target.value);
            } else if (e.target.id === 'tour-price-max') {
                sessionStorage.setItem('tour_search_price_max', e.target.value);
            } else if (e.target.id === 'tour-duration') {
                sessionStorage.setItem('tour_search_duration', e.target.value);
            } else if (e.target.id === 'tour-people') {
                sessionStorage.setItem('tour_search_people', e.target.value);
            }
        });

        // Clear session storage on form submit (optional)
        searchForm.addEventListener('submit', () => {
            // Keep values for next search
        });
    }

    // Format price inputs với auto-format khi đang gõ
    const priceInputs = ['tour-price-min', 'tour-price-max'];
    priceInputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            // Format khi blur (khi rời khỏi ô)
            input.addEventListener('blur', function() {
                const value = this.value.replace(/[^\d]/g, '');
                if (value) {
                    const numValue = parseInt(value);
                    if (numValue > 0) {
                        this.value = numValue.toLocaleString('vi-VN');
                    } else {
                        this.value = '';
                    }
                } else {
                    this.value = '';
                }
            });
            
            // Xóa format khi focus (để dễ nhập)
            input.addEventListener('focus', function() {
                const numericValue = this.value.replace(/[^\d]/g, '');
                if (numericValue) {
                    this.value = numericValue;
                }
            });
            
            // Chỉ cho phép nhập số (loại bỏ ký tự không phải số khi paste)
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const paste = (e.clipboardData || window.clipboardData).getData('text');
                const numericValue = paste.replace(/[^\d]/g, '');
                if (numericValue) {
                    this.value = numericValue;
                }
            });
            
            // Chỉ cho phép nhập số
            input.addEventListener('keypress', function(e) {
                const char = String.fromCharCode(e.which);
                if (!/[0-9]/.test(char) && e.which !== 8 && e.which !== 0 && e.which !== 46) {
                    e.preventDefault();
                }
            });
        }
    });
    
    // Quick select buttons cho giá
    const quickPriceButtons = document.querySelectorAll('.price-quick-btn');
    quickPriceButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const price = this.getAttribute('data-price');
            const type = this.getAttribute('data-type'); // 'min' or 'max'
            const inputId = type === 'min' ? 'tour-price-min' : 'tour-price-max';
            const input = document.getElementById(inputId);
            
            if (input) {
                const numPrice = parseInt(price);
                input.value = numPrice.toLocaleString('vi-VN');
                input.focus();
                
                // Highlight button
                quickPriceButtons.forEach(b => {
                    b.style.background = '#f3f4f6';
                    b.style.borderColor = '#e2e8f0';
                    b.style.color = '#1e293b';
                });
                this.style.background = '#dcfce7';
                this.style.borderColor = '#10b981';
                this.style.color = '#059669';
                
                // Save to sessionStorage
                sessionStorage.setItem('tour_search_price_' + type, input.value);
            }
        });
    });
    
    // Price range buttons (set cả min và max)
    const priceRangeButtons = document.querySelectorAll('.price-range-btn');
    priceRangeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const minPrice = this.getAttribute('data-min');
            const maxPrice = this.getAttribute('data-max');
            const minInput = document.getElementById('tour-price-min');
            const maxInput = document.getElementById('tour-price-max');
            
            if (minInput && minPrice) {
                minInput.value = parseInt(minPrice).toLocaleString('vi-VN');
                sessionStorage.setItem('tour_search_price_min', minInput.value);
            }
            if (maxInput && maxPrice) {
                maxInput.value = parseInt(maxPrice).toLocaleString('vi-VN');
                sessionStorage.setItem('tour_search_price_max', maxInput.value);
            }
            
            // Highlight range button
            priceRangeButtons.forEach(b => {
                b.style.background = '#dbeafe';
                b.style.borderColor = '#93c5fd';
                b.style.color = '#1e40af';
            });
            this.style.background = '#3b82f6';
            this.style.borderColor = '#2563eb';
            this.style.color = '#ffffff';
            
            // Reset quick buttons
            quickPriceButtons.forEach(b => {
                b.style.background = '#f3f4f6';
                b.style.borderColor = '#e2e8f0';
                b.style.color = '#1e293b';
            });
        });
    });
    
    // Clear price button
    const clearPriceBtn = document.querySelector('.price-clear-btn');
    if (clearPriceBtn) {
        clearPriceBtn.addEventListener('click', function() {
            const minInput = document.getElementById('tour-price-min');
            const maxInput = document.getElementById('tour-price-max');
            
            if (minInput) {
                minInput.value = '';
                sessionStorage.removeItem('tour_search_price_min');
            }
            if (maxInput) {
                maxInput.value = '';
                sessionStorage.removeItem('tour_search_price_max');
            }
            
            // Reset all buttons
            quickPriceButtons.forEach(btn => {
                btn.style.background = '#f3f4f6';
                btn.style.borderColor = '#e2e8f0';
                btn.style.color = '#1e293b';
            });
            priceRangeButtons.forEach(btn => {
                btn.style.background = '#dbeafe';
                btn.style.borderColor = '#93c5fd';
                btn.style.color = '#1e40af';
            });
        });
    }
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeTourSearch);
} else {
    initializeTourSearch();
}

