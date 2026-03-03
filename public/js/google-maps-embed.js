/**
 * Google Maps Embed Integration
 * Sử dụng Google Maps Embed API (iframe) - đơn giản và dễ sử dụng
 */

let currentLocation = 'Ho Chi Minh City, Vietnam';
let currentZoom = 13;
let currentMapType = 'roadmap';

// Initialize Google Maps Embed
function initGoogleMaps() {
    console.log('Initializing Google Maps Embed...');
    
    // Initialize map when modal opens
    const floatingMapsBtn = document.getElementById('floating-maps-btn');
    const mapsModal = document.getElementById('maps-modal');
    const mapsClose = document.getElementById('maps-close');

    console.log('floatingMapsBtn:', floatingMapsBtn);
    console.log('mapsModal:', mapsModal);
    console.log('mapsClose:', mapsClose);

    if (floatingMapsBtn) {
        // Remove existing listeners
        const newBtn = floatingMapsBtn.cloneNode(true);
        floatingMapsBtn.parentNode.replaceChild(newBtn, floatingMapsBtn);
        
        newBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            console.log('Floating maps button clicked');
            openMapsModal();
        });
    } else {
        console.error('floating-maps-btn not found!');
    }

    if (mapsClose) {
        mapsClose.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            closeMapsModal();
        });
    }

    // Close modal when clicking outside
    if (mapsModal) {
        mapsModal.addEventListener('click', (e) => {
            if (e.target === mapsModal) {
                closeMapsModal();
            }
        });
    }

    // Initialize search functionality
    initSearch();
    
    // Initialize action buttons
    initActionButtons();
    
    console.log('Google Maps Embed initialized successfully');
}

// Show error message
function showMapsError(message) {
    const floatingMapsBtn = document.getElementById('floating-maps-btn');
    if (floatingMapsBtn) {
        const newBtn = floatingMapsBtn.cloneNode(true);
        floatingMapsBtn.parentNode.replaceChild(newBtn, floatingMapsBtn);
        
        newBtn.addEventListener('click', () => {
            const fullMessage = 'Google Maps chưa được cấu hình!\n\n' + message + 
                '\n\nHướng dẫn cấu hình:\n' +
                '1. Tạo file .env trong thư mục gốc của project\n' +
                '2. Thêm dòng: GOOGLE_MAPS_API_KEY=your_api_key_here\n' +
                '3. Lấy API key tại: https://console.cloud.google.com/google/maps-apis\n' +
                '4. Bật các API sau trong Google Cloud Console:\n' +
                '   - Maps JavaScript API\n' +
                '   - Maps Embed API\n' +
                '   - Places API\n' +
                '   - Geocoding API\n' +
                '5. Restart web server sau khi thêm API key';
            alert(fullMessage);
        });
    }
}

// Show toast message
function showToastMessage(message, type = 'info') {
    const existingToast = document.getElementById('maps-toast-message');
    if (existingToast) {
        existingToast.remove();
    }

    const toast = document.createElement('div');
    toast.id = 'maps-toast-message';
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'error' ? '#dc2626' : type === 'success' ? '#10b981' : '#2563eb'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        z-index: 10000;
        max-width: 400px;
        font-size: 0.875rem;
        line-height: 1.5;
        animation: slideInRight 0.3s ease-out;
    `;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// Add CSS animations for toast
if (!document.getElementById('maps-toast-styles')) {
    const style = document.createElement('style');
    style.id = 'maps-toast-styles';
    style.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
}

// Open Maps Modal
function openMapsModal() {
    console.log('Opening maps modal...');
    const mapsModal = document.getElementById('maps-modal');
    if (!mapsModal) {
        console.error('Maps modal không tìm thấy');
        showToastMessage('Không thể mở Google Maps. Vui lòng thử lại.', 'error');
        return;
    }

    console.log('Adding active class to modal');
    mapsModal.classList.add('active');
    document.body.style.overflow = 'hidden';
    
    // Ensure iframe is visible
    const iframe = document.getElementById('google-map-iframe');
    if (iframe) {
        console.log('Iframe found, ensuring it is visible');
        iframe.style.display = 'block';
    } else {
        console.error('Google map iframe not found!');
    }
}

// Close Maps Modal
function closeMapsModal() {
    const mapsModal = document.getElementById('maps-modal');
    if (mapsModal) {
        mapsModal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Update map iframe
function updateMapIframe(query, zoom = 13) {
    const iframe = document.getElementById('google-map-iframe');
    if (!iframe) {
        console.error('Google map iframe not found');
        return;
    }

    const apiKey = window.GOOGLE_MAPS_API_KEY || '';
    if (!apiKey) {
        showToastMessage('Google Maps API Key chưa được cấu hình. Vui lòng thêm GOOGLE_MAPS_API_KEY vào file .env', 'error');
        return;
    }

    // Encode query for URL
    const encodedQuery = encodeURIComponent(query);
    
    // Build embed URL
    const embedUrl = `https://www.google.com/maps/embed/v1/place?key=${apiKey}&q=${encodedQuery}&zoom=${zoom}&maptype=${currentMapType}`;
    
    // Handle iframe load errors
    iframe.onerror = function() {
        showToastMessage('Không thể tải Google Maps. Vui lòng kiểm tra API key và bật Maps Embed API.', 'error');
    };
    
    iframe.onload = function() {
        // Check if iframe loaded successfully
        try {
            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
            // If we can access the document, check for error messages
            if (iframeDoc.body && iframeDoc.body.textContent.includes('rejected')) {
                showToastMessage('Maps Embed API chưa được bật. Vui lòng bật Maps Embed API trong Google Cloud Console.', 'error');
            }
        } catch (e) {
            // Cross-origin, can't check content - assume it's working
            console.log('Map iframe loaded');
        }
    };
    
    iframe.src = embedUrl;
    currentLocation = query;
    currentZoom = zoom;
}

// Known locations with coordinates
const knownLocations = {
    'đà lạt': { query: 'Đà Lạt, Lâm Đồng, Vietnam', zoom: 14 },
    'da lat': { query: 'Da Lat, Lam Dong, Vietnam', zoom: 14 },
    'dalat': { query: 'Dalat, Lam Dong, Vietnam', zoom: 14 },
    'hà nội': { query: 'Hà Nội, Vietnam', zoom: 13 },
    'hanoi': { query: 'Hanoi, Vietnam', zoom: 13 },
    'hồ chí minh': { query: 'Hồ Chí Minh, Vietnam', zoom: 13 },
    'ho chi minh': { query: 'Ho Chi Minh City, Vietnam', zoom: 13 },
    'saigon': { query: 'Saigon, Vietnam', zoom: 13 },
    'tp.hcm': { query: 'Ho Chi Minh City, Vietnam', zoom: 13 },
    'đà nẵng': { query: 'Đà Nẵng, Vietnam', zoom: 13 },
    'da nang': { query: 'Da Nang, Vietnam', zoom: 13 },
    'hội an': { query: 'Hội An, Quảng Nam, Vietnam', zoom: 14 },
    'hoi an': { query: 'Hoi An, Quang Nam, Vietnam', zoom: 14 },
    'phú quốc': { query: 'Phú Quốc, Kiên Giang, Vietnam', zoom: 13 },
    'phu quoc': { query: 'Phu Quoc, Kien Giang, Vietnam', zoom: 13 },
    'sapa': { query: 'Sapa, Lào Cai, Vietnam', zoom: 14 },
    'sa pa': { query: 'Sa Pa, Lao Cai, Vietnam', zoom: 14 },
    'hạ long': { query: 'Hạ Long, Quảng Ninh, Vietnam', zoom: 13 },
    'ha long': { query: 'Ha Long, Quang Ninh, Vietnam', zoom: 13 },
    'nha trang': { query: 'Nha Trang, Khánh Hòa, Vietnam', zoom: 13 },
    'huế': { query: 'Huế, Thừa Thiên Huế, Vietnam', zoom: 13 },
    'hue': { query: 'Hue, Thua Thien Hue, Vietnam', zoom: 13 }
};

// Perform search
function performSearch(query) {
    if (!query) {
        showToastMessage('Vui lòng nhập địa điểm cần tìm', 'info');
        return;
    }

    const trimmedQuery = query.trim();
    if (!trimmedQuery) {
        showToastMessage('Vui lòng nhập địa điểm cần tìm', 'info');
        return;
    }

    // Check known locations first
    const lowerQuery = trimmedQuery.toLowerCase();
    let searchQuery = trimmedQuery;
    let zoom = 13;

    if (knownLocations[lowerQuery]) {
        searchQuery = knownLocations[lowerQuery].query;
        zoom = knownLocations[lowerQuery].zoom;
    } else {
        // Try to find partial match
        for (const [key, loc] of Object.entries(knownLocations)) {
            if (lowerQuery.includes(key) || key.includes(lowerQuery)) {
                searchQuery = loc.query;
                zoom = loc.zoom;
                break;
            }
        }
        
        // If not found in known locations, add Vietnam to improve results
        if (searchQuery === trimmedQuery && !lowerQuery.includes('vietnam') && !lowerQuery.includes('việt nam')) {
            searchQuery = trimmedQuery + ', Vietnam';
        }
    }

    // Update map
    updateMapIframe(searchQuery, zoom);
    showToastMessage('Đang tìm kiếm: ' + trimmedQuery, 'info');
}

// Initialize search functionality
function initSearch() {
    const searchBtn = document.getElementById('maps-search-btn');
    const searchInput = document.getElementById('maps-search-input');

    if (searchBtn && searchInput) {
        searchBtn.addEventListener('click', () => {
            performSearch(searchInput.value);
        });

        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                performSearch(searchInput.value);
            }
        });
    }
}

// Initialize action buttons
function initActionButtons() {
    // Directions button - mở Google Maps với chỉ đường
    const directionsBtn = document.getElementById('maps-directions-btn');
    if (directionsBtn) {
        directionsBtn.addEventListener('click', () => {
            const encodedLocation = encodeURIComponent(currentLocation);
            window.open(`https://www.google.com/maps/dir/?api=1&destination=${encodedLocation}`, '_blank');
        });
    }

    // Nearby search button - mở Google Maps với tìm kiếm xung quanh
    const nearbyBtn = document.getElementById('maps-nearby-btn');
    if (nearbyBtn) {
        nearbyBtn.addEventListener('click', () => {
            const encodedLocation = encodeURIComponent(currentLocation);
            window.open(`https://www.google.com/maps/search/?api=1&query=${encodedLocation}`, '_blank');
        });
    }

    // My location button
    const myLocationBtn = document.getElementById('maps-my-location-btn');
    if (myLocationBtn) {
        myLocationBtn.addEventListener('click', () => {
            getCurrentLocation();
        });
    }
}

// Get current location
function getCurrentLocation() {
    if (!navigator.geolocation) {
        showToastMessage('Trình duyệt của bạn không hỗ trợ định vị', 'info');
        return;
    }

    const loading = document.createElement('div');
    loading.id = 'maps-location-loading';
    loading.style.cssText = 'position: absolute; top: 10px; left: 50%; transform: translateX(-50%); background: rgba(0,0,0,0.7); color: white; padding: 0.5rem 1rem; border-radius: 8px; z-index: 1000; font-size: 0.875rem;';
    loading.textContent = 'Đang lấy vị trí...';
    const mapContainer = document.getElementById('google-map-iframe');
    if (mapContainer && mapContainer.parentElement) {
        mapContainer.parentElement.appendChild(loading);
    }

    navigator.geolocation.getCurrentPosition(
        (position) => {
            const loading = document.getElementById('maps-location-loading');
            if (loading) loading.remove();

            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            
            // Update map to current location
            updateMapIframe(`${lat},${lng}`, 15);
            showToastMessage('Đã lấy vị trí của bạn', 'success');
        },
        (error) => {
            const loading = document.getElementById('maps-location-loading');
            if (loading) loading.remove();

            console.error('Geolocation error:', error);
            
            if (error.code === error.PERMISSION_DENIED) {
                sessionStorage.setItem('geolocation-denied', 'true');
                showToastMessage('Bạn đã từ chối quyền truy cập vị trí', 'info');
            } else {
                showToastMessage('Không thể lấy vị trí của bạn', 'error');
            }
        },
        {
            enableHighAccuracy: false,
            timeout: 10000,
            maximumAge: 60000
        }
    );
}

// Export functions for global access
window.initGoogleMaps = initGoogleMaps;
window.openMapsModal = openMapsModal;
window.closeMapsModal = closeMapsModal;
window.performSearch = performSearch;

// Fallback: Initialize immediately if DOM is ready
if (document.readyState === 'complete' || document.readyState === 'interactive') {
    setTimeout(function() {
        if (typeof initGoogleMaps === 'function') {
            try {
                initGoogleMaps();
            } catch (error) {
                console.error('Error in fallback initialization:', error);
            }
        }
    }, 100);
} else {
    window.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            if (typeof initGoogleMaps === 'function') {
                try {
                    initGoogleMaps();
                } catch (error) {
                    console.error('Error in DOMContentLoaded initialization:', error);
                }
            }
        }, 100);
    });
}

// Also try on window load
window.addEventListener('load', function() {
    setTimeout(function() {
        if (typeof initGoogleMaps === 'function') {
            try {
                initGoogleMaps();
            } catch (error) {
                console.error('Error in window load initialization:', error);
            }
        }
    }, 200);
});

