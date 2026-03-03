/**
 * Google Maps Integration
 * Xử lý tất cả tính năng Google Maps
 */

let map;
let markers = [];
let directionsService;
let directionsRenderer;
let autocomplete;
let currentMarker;
let userLocation = null;

// Initialize Google Maps
function initGoogleMaps() {
    // Check if API key is available first
    if (!window.GOOGLE_MAPS_API_KEY || window.GOOGLE_MAPS_API_KEY === '') {
        console.warn('Google Maps API Key chưa được cấu hình');
        showMapsError('Google Maps API Key chưa được cấu hình. Vui lòng thêm GOOGLE_MAPS_API_KEY vào file .env');
        return;
    }

    // Check if Google Maps API is loaded (sẽ được load sau khi có API key)
    if (typeof google === 'undefined' || !google.maps) {
        console.warn('Google Maps API đang được load...');
        // Đợi một chút để API load xong (tối đa 5 lần, mỗi lần 1 giây)
        let retryCount = 0;
        const maxRetries = 5;
        
        const checkGoogleMaps = setInterval(() => {
            retryCount++;
            if (typeof google !== 'undefined' && google.maps) {
                clearInterval(checkGoogleMaps);
                initGoogleMaps();
            } else if (retryCount >= maxRetries) {
                clearInterval(checkGoogleMaps);
                console.error('Google Maps API không thể load sau ' + maxRetries + ' lần thử.');
                console.error('Kiểm tra:');
                console.error('1. API key có hợp lệ không: ' + (window.GOOGLE_MAPS_API_KEY ? 'Có' : 'Không'));
                console.error('2. Maps JavaScript API đã được bật trong Google Cloud Console chưa?');
                console.error('3. Xem Network tab để kiểm tra lỗi load script');
                showMapsError('Google Maps API không thể load. Vui lòng kiểm tra:\n1. API key có hợp lệ không\n2. Maps JavaScript API đã được bật trong Google Cloud Console\n3. Places API đã được bật\n4. Xem Console để biết chi tiết lỗi');
            }
        }, 1000);
        return;
    }
    
    // Kiểm tra Places API
    if (typeof google.maps.places === 'undefined') {
        console.warn('Places API chưa được load. Một số tính năng tìm kiếm có thể không hoạt động.');
        console.warn('Để sử dụng đầy đủ tính năng, vui lòng bật Places API trong Google Cloud Console.');
    }

    // Initialize map when modal opens
    const floatingMapsBtn = document.getElementById('floating-maps-btn');
    const mapsModal = document.getElementById('maps-modal');
    const mapsClose = document.getElementById('maps-close');

    if (floatingMapsBtn) {
        floatingMapsBtn.addEventListener('click', () => {
            openMapsModal();
        });
    }

    if (mapsClose) {
        mapsClose.addEventListener('click', () => {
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
}

// Show error message
function showMapsError(message) {
    const floatingMapsBtn = document.getElementById('floating-maps-btn');
    if (floatingMapsBtn) {
        // Remove existing listeners to avoid duplicates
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
                '   - Places API\n' +
                '   - Geocoding API\n' +
                '   - Directions API (nếu cần chỉ đường)\n' +
                '5. Restart web server sau khi thêm API key';
            alert(fullMessage);
        });
    }
}

// Show toast message (non-blocking notification)
function showToastMessage(message, type = 'info') {
    // Remove existing toast if any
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
    
    // Auto remove after 5 seconds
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
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
}

// Open Maps Modal and initialize map
function openMapsModal() {
    // Check if Google Maps API is loaded
    if (typeof google === 'undefined' || !google.maps) {
        showToastMessage('Google Maps API chưa được load. Vui lòng kiểm tra API key trong file .env', 'error');
        console.error('Google Maps API chưa được load. Kiểm tra:', {
            hasGoogle: typeof google !== 'undefined',
            hasMaps: typeof google !== 'undefined' && typeof google.maps !== 'undefined',
            apiKey: window.GOOGLE_MAPS_API_KEY ? 'Có' : 'Không có'
        });
        return;
    }

    const mapsModal = document.getElementById('maps-modal');
    if (!mapsModal) {
        console.error('Maps modal không tìm thấy');
        return;
    }

    mapsModal.classList.add('active');
    document.body.style.overflow = 'hidden';

    // Initialize map if not already initialized
    if (!map) {
        const mapElement = document.getElementById('google-map');
        if (!mapElement) {
            console.error('Map element không tìm thấy');
            return;
        }

        try {
            // Default center: Ho Chi Minh City
            const defaultCenter = { lat: 10.8231, lng: 106.6297 };

            map = new google.maps.Map(mapElement, {
                center: defaultCenter,
                zoom: 13,
                mapTypeControl: true,
                streetViewControl: true,
                fullscreenControl: true,
                zoomControl: true,
                mapTypeId: google.maps.MapTypeId.ROADMAP,
                // Enable Street View
                streetViewControlOptions: {
                    position: google.maps.ControlPosition.RIGHT_TOP
                }
            });

            // Initialize directions service
            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer();
            directionsRenderer.setMap(map);

            // Initialize autocomplete
            const searchInput = document.getElementById('maps-search-input');
            if (searchInput) {
                try {
                    autocomplete = new google.maps.places.Autocomplete(searchInput, {
                        fields: ['geometry', 'name', 'formatted_address', 'place_id', 'types'],
                        componentRestrictions: { country: 'vn' },
                        types: ['geocode', 'establishment'] // Tìm cả địa chỉ và địa điểm
                    });

                    autocomplete.addListener('place_changed', () => {
                        const place = autocomplete.getPlace();
                        if (place.geometry) {
                            clearMarkers();
                            map.setCenter(place.geometry.location);
                            map.setZoom(15);
                            addMarker(place.geometry.location, place.name, place.formatted_address);
                            currentMarker = markers[markers.length - 1];
                        }
                    });
                } catch (error) {
                    console.error('Autocomplete initialization error:', error);
                    alert('Không thể khởi tạo autocomplete. Vui lòng kiểm tra Places API đã được bật chưa.');
                }
            }
        } catch (error) {
            console.error('Map initialization error:', error);
            alert('Không thể khởi tạo Google Maps. Vui lòng kiểm tra:\n\n1. API key có hợp lệ không\n2. Maps JavaScript API đã được bật chưa\n3. Xem console để biết chi tiết lỗi');
            closeMapsModal();
            return;
        }
    }

    // Get user location (optional, don't block if it fails)
    // Chỉ thử lấy vị trí nếu user chưa từ chối trước đó
    if (!sessionStorage.getItem('geolocation-denied')) {
    getCurrentLocation();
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

// Known locations with coordinates (fallback for popular places)
const knownLocations = {
    'đà lạt': { lat: 11.9404, lng: 108.4583, name: 'Đà Lạt, Lâm Đồng', address: 'Đà Lạt, Lâm Đồng, Vietnam' },
    'da lat': { lat: 11.9404, lng: 108.4583, name: 'Đà Lạt, Lâm Đồng', address: 'Đà Lạt, Lâm Đồng, Vietnam' },
    'dalat': { lat: 11.9404, lng: 108.4583, name: 'Đà Lạt, Lâm Đồng', address: 'Đà Lạt, Lâm Đồng, Vietnam' },
    'hà nội': { lat: 21.0285, lng: 105.8542, name: 'Hà Nội', address: 'Hà Nội, Vietnam' },
    'hanoi': { lat: 21.0285, lng: 105.8542, name: 'Hà Nội', address: 'Hà Nội, Vietnam' },
    'hồ chí minh': { lat: 10.8231, lng: 106.6297, name: 'Hồ Chí Minh', address: 'Hồ Chí Minh, Vietnam' },
    'ho chi minh': { lat: 10.8231, lng: 106.6297, name: 'Hồ Chí Minh', address: 'Hồ Chí Minh, Vietnam' },
    'saigon': { lat: 10.8231, lng: 106.6297, name: 'Hồ Chí Minh', address: 'Hồ Chí Minh, Vietnam' },
    'tp.hcm': { lat: 10.8231, lng: 106.6297, name: 'Hồ Chí Minh', address: 'Hồ Chí Minh, Vietnam' },
    'đà nẵng': { lat: 16.0544, lng: 108.2022, name: 'Đà Nẵng', address: 'Đà Nẵng, Vietnam' },
    'da nang': { lat: 16.0544, lng: 108.2022, name: 'Đà Nẵng', address: 'Đà Nẵng, Vietnam' },
    'hội an': { lat: 15.8801, lng: 108.3380, name: 'Hội An, Quảng Nam', address: 'Hội An, Quảng Nam, Vietnam' },
    'hoi an': { lat: 15.8801, lng: 108.3380, name: 'Hội An, Quảng Nam', address: 'Hội An, Quảng Nam, Vietnam' },
    'phú quốc': { lat: 10.2899, lng: 103.9840, name: 'Phú Quốc, Kiên Giang', address: 'Phú Quốc, Kiên Giang, Vietnam' },
    'phu quoc': { lat: 10.2899, lng: 103.9840, name: 'Phú Quốc, Kiên Giang', address: 'Phú Quốc, Kiên Giang, Vietnam' },
    'sapa': { lat: 22.3402, lng: 103.8441, name: 'Sapa, Lào Cai', address: 'Sapa, Lào Cai, Vietnam' },
    'sa pa': { lat: 22.3402, lng: 103.8441, name: 'Sapa, Lào Cai', address: 'Sapa, Lào Cai, Vietnam' },
    'hạ long': { lat: 20.9101, lng: 107.1839, name: 'Hạ Long, Quảng Ninh', address: 'Hạ Long, Quảng Ninh, Vietnam' },
    'ha long': { lat: 20.9101, lng: 107.1839, name: 'Hạ Long, Quảng Ninh', address: 'Hạ Long, Quảng Ninh, Vietnam' },
    'nha trang': { lat: 12.2388, lng: 109.1967, name: 'Nha Trang, Khánh Hòa', address: 'Nha Trang, Khánh Hòa, Vietnam' },
    'huế': { lat: 16.4637, lng: 107.5909, name: 'Huế, Thừa Thiên Huế', address: 'Huế, Thừa Thiên Huế, Vietnam' },
    'hue': { lat: 16.4637, lng: 107.5909, name: 'Huế, Thừa Thiên Huế', address: 'Huế, Thừa Thiên Huế, Vietnam' }
};

// Perform search
function performSearch(query) {
    if (!query || !map) {
        showToastMessage('Vui lòng nhập địa điểm cần tìm', 'info');
        return;
    }

    const trimmedQuery = query.trim();
    if (!trimmedQuery) {
        showToastMessage('Vui lòng nhập địa điểm cần tìm', 'info');
        return;
    }

    // Hiển thị loading
    const loadingMsg = document.getElementById('maps-search-loading');
    if (loadingMsg) loadingMsg.remove();
    
    const loading = document.createElement('div');
    loading.id = 'maps-search-loading';
    loading.style.cssText = 'position: absolute; top: 10px; left: 50%; transform: translateX(-50%); background: rgba(0,0,0,0.7); color: white; padding: 0.5rem 1rem; border-radius: 8px; z-index: 1000; font-size: 0.875rem;';
    loading.textContent = 'Đang tìm kiếm...';
    const mapContainer = document.getElementById('google-map');
    if (mapContainer && mapContainer.parentElement) {
        mapContainer.parentElement.appendChild(loading);
    }

    // Helper function để remove loading
    function removeLoading() {
        const loading = document.getElementById('maps-search-loading');
        if (loading) loading.remove();
    }

    // Kiểm tra known locations trước (fallback nhanh)
    const lowerQuery = trimmedQuery.toLowerCase().trim();
    let matchedKnownLocation = null;
    
    // Tìm exact match trước
    if (knownLocations[lowerQuery]) {
        matchedKnownLocation = knownLocations[lowerQuery];
    } else {
        // Tìm partial match
        for (const [key, loc] of Object.entries(knownLocations)) {
            if (lowerQuery.includes(key) || key.includes(lowerQuery)) {
                matchedKnownLocation = loc;
                break;
            }
        }
    }
    
    if (matchedKnownLocation) {
        const location = new google.maps.LatLng(matchedKnownLocation.lat, matchedKnownLocation.lng);
        
        removeLoading();
        clearMarkers();
        map.setCenter(location);
        map.setZoom(15);
        
        // Thử reverse geocoding để lấy địa chỉ chính xác
        const geocoder = new google.maps.Geocoder();
        geocoder.geocode({ location: location }, (results, status) => {
            const address = (status === 'OK' && results && results.length > 0) 
                ? results[0].formatted_address 
                : matchedKnownLocation.address;
            
            // Thử lấy place details nếu có Places API
            if (typeof google.maps.places !== 'undefined' && results && results.length > 0 && results[0].place_id) {
                getPlaceDetails(results[0].place_id, (place) => {
                    if (place) {
                        addMarkerWithDetails(location, place, address);
                    } else {
                        addMarker(location, matchedKnownLocation.name, address);
                    }
                });
            } else {
                addMarker(location, matchedKnownLocation.name, address);
            }
        });
        
        showToastMessage('Tìm thấy: ' + matchedKnownLocation.name, 'success');
        return;
    }

    // Chuẩn hóa query và tạo variations
    const geocodeVariations = generateSearchVariations(trimmedQuery);
    const normalizedQuery = normalizeSearchQuery(trimmedQuery);
    const geocoder = new google.maps.Geocoder();
    
    // Method 1: Geocoding trước (nhanh hơn và không cần Places API)
    let geocodeIndex = 0;
    function tryGeocoding(index) {
        if (index >= geocodeVariations.length) {
            // Nếu geocoding fail, thử Places API (nếu có)
            if (typeof google.maps.places !== 'undefined') {
                tryPlacesAPI();
            } else {
                removeLoading();
                showToastMessage('Không tìm thấy địa điểm "' + trimmedQuery + '". Vui lòng thử tên địa điểm cụ thể hơn.', 'error');
                console.warn('Geocoding failed và Places API không khả dụng');
            }
            return;
        }
        
        // Thử geocoding với và không có componentRestrictions
        const geocodeOptions = index === 0 
            ? { address: geocodeVariations[index] } // Không giới hạn country ở lần thử đầu
            : { address: geocodeVariations[index], componentRestrictions: { country: 'VN' } };
        
        geocoder.geocode(geocodeOptions, (results, status) => {
            if (status === 'OK' && results && results.length > 0) {
                removeLoading();
            clearMarkers();
            
                const location = results[0].geometry.location;
                const address = results[0].formatted_address;
                
                map.setCenter(location);
                map.setZoom(15);
                
                // Thử lấy thông tin chi tiết từ Places API nếu có
                if (typeof google.maps.places !== 'undefined' && results[0].place_id) {
                    getPlaceDetails(results[0].place_id, (place) => {
                        if (place) {
                            addMarkerWithDetails(location, place, address);
                        } else {
                            addMarker(location, trimmedQuery, address);
                        }
                    });
                } else {
                    addMarker(location, trimmedQuery, address);
                }
                
                showToastMessage('Tìm thấy: ' + address, 'success');
                return;
            }
            
            // Thử variation tiếp theo
            if (status === 'ZERO_RESULTS' && index < geocodeVariations.length - 1) {
                tryGeocoding(index + 1);
            } else if (status === 'OVER_QUERY_LIMIT') {
                removeLoading();
                showToastMessage('Đã vượt quá giới hạn truy vấn. Vui lòng thử lại sau.', 'error');
            } else if (index >= geocodeVariations.length - 1) {
                // Đã thử hết variations, thử Places API hoặc known locations
                if (typeof google.maps.places !== 'undefined') {
                    tryPlacesAPI();
                } else {
                    // Thử known locations như fallback cuối cùng
                    const lowerQuery = trimmedQuery.toLowerCase();
                    for (const [key, loc] of Object.entries(knownLocations)) {
                        if (lowerQuery.includes(key) || key.includes(lowerQuery)) {
                            const location = new google.maps.LatLng(loc.lat, loc.lng);
                            removeLoading();
                            clearMarkers();
                            map.setCenter(location);
                    map.setZoom(15);
                            addMarker(location, loc.name, loc.address);
                            showToastMessage('Tìm thấy: ' + loc.name, 'success');
                            return;
                        }
                    }
                    removeLoading();
                    showToastMessage('Không tìm thấy địa điểm "' + trimmedQuery + '".', 'error');
                }
            } else {
                tryGeocoding(index + 1);
            }
        });
    }
    
    // Method 2: Places API (nếu có)
    function tryPlacesAPI() {
        if (typeof google.maps.places === 'undefined') {
            removeLoading();
            showToastMessage('Places API chưa được bật. Đang sử dụng Geocoding API.', 'info');
            return;
        }

    const service = new google.maps.places.PlacesService(map);
    
        // textSearch trước (tốt hơn cho tìm kiếm tự do)
        const request2 = {
            query: normalizedQuery
            // Không giới hạn type để tìm được nhiều kết quả hơn
        };

        service.textSearch(request2, (results, status) => {
            if (status === google.maps.places.PlacesServiceStatus.OK && results && results.length > 0) {
                removeLoading();
                clearMarkers();
                
                const maxResults = Math.min(5, results.length);
                const bounds = new google.maps.LatLngBounds();
                let placeDetailsLoaded = 0;
                const totalPlaces = results.slice(0, maxResults).filter(p => p.geometry).length;
                
                // Extend bounds for all places first
                results.slice(0, maxResults).forEach((place) => {
                    if (place.geometry) {
                        bounds.extend(place.geometry.location);
                    }
                });
                
                // Add markers with details
                results.slice(0, maxResults).forEach((place) => {
                    if (place.geometry) {
                        // Lấy chi tiết đầy đủ cho mỗi place
                        if (place.place_id) {
                            getPlaceDetails(place.place_id, (detailedPlace) => {
                                if (detailedPlace) {
                                    addMarkerWithDetails(place.geometry.location, detailedPlace, place.formatted_address || place.vicinity);
                                } else {
                                    addMarker(place.geometry.location, place.name, place.formatted_address || place.vicinity);
                                }
                                placeDetailsLoaded++;
                                if (placeDetailsLoaded === totalPlaces) {
                                    if (totalPlaces > 1) {
                                        map.fitBounds(bounds);
                                    } else if (results[0].geometry) {
                                        map.setCenter(results[0].geometry.location);
                                        map.setZoom(15);
                                    }
                                }
                            });
                        } else {
                            addMarker(place.geometry.location, place.name, place.formatted_address || place.vicinity);
                            placeDetailsLoaded++;
                            if (placeDetailsLoaded === totalPlaces) {
                                if (totalPlaces > 1) {
                    map.fitBounds(bounds);
                } else if (results[0].geometry) {
                    map.setCenter(results[0].geometry.location);
                    map.setZoom(15);
                }
                            }
                        }
                    }
                });

                showToastMessage('Tìm thấy ' + results.length + ' kết quả', 'success');
                return;
            }

            // findPlaceFromQuery (fallback)
            const request1 = {
                query: normalizedQuery,
                fields: ['geometry', 'name', 'formatted_address', 'place_id', 'photos', 'rating', 'user_ratings_total'],
            };

            service.findPlaceFromQuery(request1, (results, status) => {
                if (status === google.maps.places.PlacesServiceStatus.OK && results && results.length > 0) {
                    removeLoading();
                    clearMarkers();
                    
                    results.forEach((place) => {
                        if (place.geometry) {
                            map.setCenter(place.geometry.location);
                            map.setZoom(15);
                            if (place.place_id) {
                                getPlaceDetails(place.place_id, (detailedPlace) => {
                                    if (detailedPlace) {
                                        addMarkerWithDetails(place.geometry.location, detailedPlace, place.formatted_address);
                                    } else {
                                        addMarker(place.geometry.location, place.name, place.formatted_address);
                                    }
                                });
                            } else {
                                addMarker(place.geometry.location, place.name, place.formatted_address);
                            }
                        }
                    });
                    showToastMessage('Tìm thấy ' + results.length + ' kết quả', 'success');
                    return;
                }
                
                // Nếu Places API cũng fail, thử known locations
                const lowerQuery = trimmedQuery.toLowerCase();
                let foundInKnown = false;
                
                for (const [key, loc] of Object.entries(knownLocations)) {
                    if (lowerQuery.includes(key) || key.includes(lowerQuery)) {
                        foundInKnown = true;
                        const location = new google.maps.LatLng(loc.lat, loc.lng);
                        removeLoading();
                        clearMarkers();
                        map.setCenter(location);
                        map.setZoom(15);
                        addMarker(location, loc.name, loc.address);
                        showToastMessage('Tìm thấy: ' + loc.name, 'success');
                        return;
                    }
                }
                
                if (!foundInKnown) {
                    removeLoading();
                    console.error('Places API search failed. Status:', status);
                    
                    // Hiển thị thông báo với gợi ý
                    const suggestions = generateSearchSuggestions(trimmedQuery);
                    let errorMsg = 'Không tìm thấy địa điểm "' + trimmedQuery + '".';
                    if (suggestions.length > 0) {
                        errorMsg += '\n\nGợi ý:\n' + suggestions.map(s => '- ' + s).join('\n');
                    } else {
                        errorMsg += '\n\nVui lòng thử:\n- Tên địa điểm cụ thể hơn\n- Thêm tên tỉnh/thành phố\n- Ví dụ: "Đà Lạt, Lâm Đồng"';
                    }
                    
                    showToastMessage(errorMsg, 'error');
                }
        });
    });
}

    // Bắt đầu với geocoding (nhanh hơn và không cần Places API)
    tryGeocoding(0);
}

// Normalize search query
function normalizeSearchQuery(query) {
    const lowerQuery = query.toLowerCase();
    
    // Nếu đã có "vietnam" hoặc "việt nam" thì giữ nguyên
    if (lowerQuery.includes('vietnam') || lowerQuery.includes('việt nam')) {
        return query;
    }
    
    // Thêm "Vietnam" vào cuối
    return query + ', Vietnam';
}

// Generate search variations
function generateSearchVariations(query) {
    const variations = [query];
    const lowerQuery = query.toLowerCase();
    
    // Các địa danh phổ biến ở Việt Nam
    const popularPlaces = {
        'đà lạt': ['Đà Lạt, Lâm Đồng, Vietnam', 'Da Lat, Lam Dong, Vietnam', 'Dalat, Lam Dong, Vietnam'],
        'hà nội': ['Hà Nội, Vietnam', 'Hanoi, Vietnam'],
        'hồ chí minh': ['Hồ Chí Minh, Vietnam', 'Ho Chi Minh City, Vietnam', 'Saigon, Vietnam', 'TP.HCM, Vietnam'],
        'đà nẵng': ['Đà Nẵng, Vietnam', 'Da Nang, Vietnam'],
        'hội an': ['Hội An, Quảng Nam, Vietnam', 'Hoi An, Quang Nam, Vietnam'],
        'phú quốc': ['Phú Quốc, Kiên Giang, Vietnam', 'Phu Quoc, Kien Giang, Vietnam'],
        'sapa': ['Sapa, Lào Cai, Vietnam', 'Sa Pa, Lao Cai, Vietnam'],
        'hạ long': ['Hạ Long, Quảng Ninh, Vietnam', 'Ha Long, Quang Ninh, Vietnam', 'Vịnh Hạ Long, Vietnam'],
        'nha trang': ['Nha Trang, Khánh Hòa, Vietnam', 'Nha Trang, Khanh Hoa, Vietnam'],
        'huế': ['Huế, Thừa Thiên Huế, Vietnam', 'Hue, Thua Thien Hue, Vietnam']
    };
    
    // Kiểm tra nếu là địa danh phổ biến
    for (const [key, values] of Object.entries(popularPlaces)) {
        if (lowerQuery.includes(key)) {
            variations.push(...values);
            break;
        }
    }
    
    // Thêm các biến thể chung
    if (!lowerQuery.includes('vietnam') && !lowerQuery.includes('việt nam')) {
        variations.push(query + ', Vietnam');
        variations.push(query + ', Việt Nam');
    }
    
    return [...new Set(variations)]; // Loại bỏ trùng lặp
}

// Generate search suggestions for error messages
function generateSearchSuggestions(query) {
    const lowerQuery = query.toLowerCase();
    const suggestions = [];
    
    if (lowerQuery.includes('đà lạt') || lowerQuery.includes('da lat') || lowerQuery.includes('dalat')) {
        suggestions.push('Đà Lạt, Lâm Đồng');
        suggestions.push('Hồ Xuân Hương Đà Lạt');
        suggestions.push('Chợ Đà Lạt');
        suggestions.push('Thác Datanla Đà Lạt');
    } else if (lowerQuery.includes('hà nội') || lowerQuery.includes('hanoi')) {
        suggestions.push('Hà Nội, Vietnam');
        suggestions.push('Hoàn Kiếm, Hà Nội');
        suggestions.push('Phố cổ Hà Nội');
    } else if (lowerQuery.includes('hồ chí minh') || lowerQuery.includes('ho chi minh') || lowerQuery.includes('saigon')) {
        suggestions.push('Hồ Chí Minh, Vietnam');
        suggestions.push('Quận 1, Hồ Chí Minh');
        suggestions.push('Bến Thành, Hồ Chí Minh');
    } else if (lowerQuery.includes('phú quốc') || lowerQuery.includes('phu quoc')) {
        suggestions.push('Phú Quốc, Kiên Giang');
        suggestions.push('Bãi Sao Phú Quốc');
        suggestions.push('Chợ đêm Phú Quốc');
    } else if (lowerQuery.includes('hội an') || lowerQuery.includes('hoi an')) {
        suggestions.push('Hội An, Quảng Nam');
        suggestions.push('Phố cổ Hội An');
        suggestions.push('Chùa Cầu Hội An');
    }
    
    return suggestions;
}

// Get place details from Places API
function getPlaceDetails(placeId, callback) {
    if (!placeId || typeof google.maps.places === 'undefined') {
        callback(null);
        return;
    }

    const service = new google.maps.places.PlacesService(map);
    const request = {
        placeId: placeId,
        fields: ['name', 'formatted_address', 'photos', 'rating', 'user_ratings_total', 'reviews', 'website', 'international_phone_number', 'geometry', 'place_id', 'types']
    };

    service.getDetails(request, (place, status) => {
        if (status === google.maps.places.PlacesServiceStatus.OK && place) {
            callback(place);
        } else {
            callback(null);
        }
    });
}

// Add marker with full place details
function addMarkerWithDetails(position, place, fallbackAddress) {
    if (!map) return;

    const marker = new google.maps.Marker({
        position: position,
        map: map,
        title: place.name || 'Địa điểm',
        animation: google.maps.Animation.DROP,
    });

    // Build info window content with photos and details
    let content = `
        <div style="max-width: 300px;">
            <div style="margin-bottom: 0.75rem;">
                <h4 style="margin: 0 0 0.5rem 0; font-size: 1.1rem; font-weight: 600; color: #1e293b;">${place.name || 'Địa điểm'}</h4>
                ${place.formatted_address ? `<p style="margin: 0; font-size: 0.875rem; color: #6b7280; line-height: 1.4;">${place.formatted_address}</p>` : ''}
            </div>
    `;

    // Add photo if available
    if (place.photos && place.photos.length > 0) {
        const photo = place.photos[0];
        const photoUrl = photo.getUrl({ maxWidth: 300, maxHeight: 200 });
        content += `
            <div style="margin-bottom: 0.75rem; border-radius: 8px; overflow: hidden;">
                <img src="${photoUrl}" alt="${place.name}" style="width: 100%; height: 150px; object-fit: cover; cursor: pointer;" onclick="window.open('${photoUrl}', '_blank')">
            </div>
        `;
    }

    // Add rating if available
    if (place.rating) {
        const stars = '⭐'.repeat(Math.round(place.rating));
        content += `
            <div style="margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <span style="font-size: 0.875rem; color: #f59e0b;">${stars}</span>
                <span style="font-size: 0.875rem; font-weight: 600; color: #1e293b;">${place.rating.toFixed(1)}</span>
                ${place.user_ratings_total ? `<span style="font-size: 0.75rem; color: #6b7280;">(${place.user_ratings_total} đánh giá)</span>` : ''}
            </div>
        `;
    }

    // Add action buttons
    content += `
        <div style="display: flex; gap: 0.5rem; margin-top: 0.75rem;">
    `;

    // Street View button
    if (place.geometry && place.geometry.location) {
        const lat = place.geometry.location.lat();
        const lng = place.geometry.location.lng();
        content += `
            <button onclick="window.open('https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=${lat},${lng}', '_blank')" 
                    style="flex: 1; padding: 0.5rem; background: #4285f4; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500;">
                <i class="fas fa-street-view"></i> Street View
            </button>
        `;
    }

    // View on Google Maps button
    if (place.place_id) {
        content += `
            <button onclick="window.open('https://www.google.com/maps/place/?q=place_id:${place.place_id}', '_blank')" 
                    style="flex: 1; padding: 0.5rem; background: #34a853; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500;">
                <i class="fas fa-external-link-alt"></i> Xem thêm
            </button>
        `;
    }

    content += `
        </div>
        </div>
    `;

    const infoWindow = new google.maps.InfoWindow({
        content: content
    });

    marker.addListener('click', () => {
        infoWindow.open(map, marker);
    });

    markers.push(marker);
    currentMarker = marker;

    // Center map on marker
    map.setCenter(position);
}

// Add marker to map (simple version)
function addMarker(position, title, description) {
    if (!map) return;

    const marker = new google.maps.Marker({
        position: position,
        map: map,
        title: title,
        animation: google.maps.Animation.DROP,
    });

    const infoWindow = new google.maps.InfoWindow({
        content: `
            <div style="padding: 0.5rem; max-width: 300px;">
                <h4 style="margin: 0 0 0.5rem 0; font-size: 1rem; font-weight: 600;">${title || 'Địa điểm'}</h4>
                ${description ? `<p style="margin: 0; font-size: 0.875rem; color: #6b7280; line-height: 1.4;">${description}</p>` : ''}
                <div style="margin-top: 0.75rem;">
                    <button onclick="window.open('https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=${position.lat()},${position.lng()}', '_blank')" 
                            style="padding: 0.5rem; background: #4285f4; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-street-view"></i> Street View
                    </button>
                </div>
            </div>
        `
    });

    marker.addListener('click', () => {
        infoWindow.open(map, marker);
    });

    markers.push(marker);
    currentMarker = marker;

    // Center map on marker
    map.setCenter(position);
}

// Clear all markers
function clearMarkers() {
    markers.forEach(marker => marker.setMap(null));
    markers = [];
    if (directionsRenderer) {
        directionsRenderer.setDirections({ routes: [] });
    }
}

// Initialize action buttons
function initActionButtons() {
    // Directions button
    const directionsBtn = document.getElementById('maps-directions-btn');
    if (directionsBtn) {
        directionsBtn.addEventListener('click', () => {
            if (currentMarker) {
                openDirections(currentMarker.getPosition());
            } else {
                alert('Vui lòng tìm kiếm một địa điểm trước khi sử dụng chức năng chỉ đường.');
            }
        });
    }

    // Nearby search button
    const nearbyBtn = document.getElementById('maps-nearby-btn');
    if (nearbyBtn) {
        nearbyBtn.addEventListener('click', () => {
            const center = map ? map.getCenter() : null;
            if (center) {
                searchNearby(center);
            } else {
                alert('Vui lòng mở bản đồ trước.');
            }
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
        console.warn('Trình duyệt của bạn không hỗ trợ định vị.');
        // Không hiển thị alert, chỉ log để không làm gián đoạn trải nghiệm
        return;
    }

    // Hiển thị loading indicator (optional)
    const loadingMsg = document.createElement('div');
    loadingMsg.id = 'maps-location-loading';
    loadingMsg.style.cssText = 'position: absolute; top: 10px; left: 50%; transform: translateX(-50%); background: rgba(0,0,0,0.7); color: white; padding: 0.5rem 1rem; border-radius: 8px; z-index: 1000; font-size: 0.875rem;';
    loadingMsg.textContent = 'Đang lấy vị trí...';
    const mapContainer = document.getElementById('google-map');
    if (mapContainer && mapContainer.parentElement) {
        mapContainer.parentElement.appendChild(loadingMsg);
    }

    navigator.geolocation.getCurrentPosition(
        (position) => {
            // Xóa loading indicator
            const loading = document.getElementById('maps-location-loading');
            if (loading) loading.remove();

            userLocation = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };

            if (map) {
                map.setCenter(userLocation);
                map.setZoom(15);
                addMarker(userLocation, 'Vị trí của bạn', 'Đây là vị trí hiện tại của bạn');
            }
        },
        (error) => {
            // Xóa loading indicator
            const loading = document.getElementById('maps-location-loading');
            if (loading) loading.remove();

            console.error('Geolocation error:', error);
            
            // Lưu trạng thái từ chối để không hỏi lại
            if (error.code === error.PERMISSION_DENIED) {
                sessionStorage.setItem('geolocation-denied', 'true');
            }
            
            // Chỉ hiển thị thông báo nhẹ nhàng, không block user
            let errorMessage = '';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    errorMessage = 'Bạn đã từ chối quyền truy cập vị trí. Bạn vẫn có thể sử dụng bản đồ bằng cách tìm kiếm địa điểm.';
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMessage = 'Không thể xác định vị trí của bạn. Vui lòng thử lại hoặc tìm kiếm địa điểm thủ công.';
                    break;
                case error.TIMEOUT:
                    errorMessage = 'Hết thời gian chờ khi lấy vị trí. Vui lòng thử lại.';
                    break;
                default:
                    errorMessage = 'Không thể lấy vị trí của bạn. Bạn vẫn có thể sử dụng bản đồ bằng cách tìm kiếm địa điểm.';
                    break;
            }
            
            // Chỉ hiển thị toast cho lỗi permission denied, các lỗi khác chỉ log
            if (error.code === error.PERMISSION_DENIED) {
                showToastMessage(errorMessage, 'info');
            } else {
                console.warn(errorMessage);
            }
        },
        {
            enableHighAccuracy: false, // Không yêu cầu độ chính xác cao để tránh timeout
            timeout: 10000, // 10 giây timeout
            maximumAge: 60000 // Cache vị trí trong 1 phút
        }
    );
}

// Open directions
function openDirections(destination) {
    if (!map || !directionsService || !directionsRenderer) return;

    const origin = userLocation || map.getCenter();

    directionsService.route(
        {
            origin: origin,
            destination: destination,
            travelMode: google.maps.TravelMode.DRIVING,
        },
        (result, status) => {
            if (status === 'OK') {
                directionsRenderer.setDirections(result);
            } else {
                console.error('Directions request failed:', status);
                alert('Không thể tìm đường đi. Vui lòng thử lại.');
            }
        }
    );
}

// Search nearby places
function searchNearby(center) {
    if (!map) {
        alert('Vui lòng mở bản đồ trước khi tìm kiếm.');
        return;
    }

    const service = new google.maps.places.PlacesService(map);
    
    // Tìm nhiều loại địa điểm
    const types = [
        'tourist_attraction',
        'restaurant', 
        'hotel',
        'cafe',
        'atm',
        'gas_station',
        'shopping_mall',
        'park',
        'museum'
    ];

    // Tìm từng loại để có nhiều kết quả hơn
    let allResults = [];
    let completedSearches = 0;

    types.forEach((type) => {
        const request = {
            location: center,
            radius: 3000, // 3km
            type: type,
        };

        service.nearbySearch(request, (results, status) => {
            completedSearches++;
            
            if (status === google.maps.places.PlacesServiceStatus.OK && results) {
                allResults = allResults.concat(results);
            }

            // Khi tất cả searches hoàn thành
            if (completedSearches === types.length) {
                if (allResults.length > 0) {
                    clearMarkers();
                    
                    // Loại bỏ trùng lặp
                    const uniqueResults = [];
                    const seenPlaceIds = new Set();
                    
                    allResults.forEach((place) => {
                        if (place.place_id && !seenPlaceIds.has(place.place_id)) {
                            seenPlaceIds.add(place.place_id);
                            uniqueResults.push(place);
                        }
                    });

                    const bounds = new google.maps.LatLngBounds();
                    const maxResults = Math.min(20, uniqueResults.length);
                    
                    uniqueResults.slice(0, maxResults).forEach((place) => {
                        if (place.geometry) {
                            bounds.extend(place.geometry.location);
                            addMarker(place.geometry.location, place.name, place.vicinity || place.formatted_address);
                        }
                    });

                    if (uniqueResults.length > 0) {
                        map.fitBounds(bounds);
                        // Thông báo số lượng kết quả
                        const infoDiv = document.createElement('div');
                        infoDiv.style.cssText = 'position: absolute; top: 10px; left: 10px; background: white; padding: 0.5rem 1rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.2); z-index: 1000; font-size: 0.875rem;';
                        infoDiv.textContent = `Tìm thấy ${uniqueResults.length} địa điểm xung quanh`;
                        document.getElementById('google-map').parentElement.appendChild(infoDiv);
                        setTimeout(() => infoDiv.remove(), 3000);
                    }
                } else {
                    alert('Không tìm thấy địa điểm xung quanh trong bán kính 3km.');
                }
            }
        });
    });
}

// Export functions for global access
window.initGoogleMaps = initGoogleMaps;
window.openMapsModal = openMapsModal;
window.closeMapsModal = closeMapsModal;

