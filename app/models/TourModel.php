<?php
/**
 * Tour Model
 * Xử lý dữ liệu tour du lịch
 */

class TourModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Lấy tất cả tour (chỉ tour đã được duyệt)
     */
    public function getAllTours() {
        $this->db->query('SELECT t.*, u.name as guide_name 
                          FROM tours t 
                          LEFT JOIN users u ON t.guide_id = u.id
                          WHERE t.status = "active" 
                          AND (t.approval_status = "approved" OR t.approval_status IS NULL OR t.guide_id IS NULL)
                          ORDER BY t.created_at DESC');
        return $this->db->resultSet();
    }

    /**
     * Lấy tour theo ID (kèm tên guide và destination nếu có)
     */
    public function getTourById($id) {
        $this->db->query('SELECT t.*, u.name as guide_name, u.email as guide_email, d.name as destination_name
                          FROM tours t 
                          LEFT JOIN users u ON t.guide_id = u.id
                          LEFT JOIN destinations d ON t.destination_id = d.id
                          WHERE t.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Lấy tour theo điểm đến
     */
    public function getToursByDestination($destination_id) {
        $this->db->query('SELECT * FROM tours WHERE destination_id = :destination_id AND status = "active"');
        $this->db->bind(':destination_id', $destination_id);
        return $this->db->resultSet();
    }

    /**
     * Tạo booking tour
     * Theo quy trình: User thanh toán → Booking được tạo với status = 'pending' (chờ duyệt), payment_status = 'paid'
     */
    public function createBooking($data) {
        // Lấy thông tin tour để tính giá
        $tour = $this->getTourById($data['tour_id']);
        if (!$tour) {
            return false;
        }
        
        // Tính tổng tiền: (giá tour người lớn * số người lớn) + (giá tour trẻ em * số trẻ em)
        // Giá trẻ em = 70% giá người lớn (tự động tính)
        $adultPricePerPerson = !empty($tour->discount_price) && $tour->discount_price > 0 
            ? $tour->discount_price 
            : ($tour->price ?? 0);
        
        // Giá trẻ em = 70% giá người lớn
        $childPricePerPerson = 0;
        if ($data['children'] ?? 0 > 0) {
            if (!empty($tour->discount_price) && $tour->discount_price > 0) {
                // Nếu có discount_price, giá trẻ em = 70% discount_price
                $childPricePerPerson = $tour->discount_price * 0.7;
            } else {
                // Nếu không có discount_price, giá trẻ em = 70% price
                $childPricePerPerson = ($tour->price ?? 0) * 0.7;
            }
        }
        
        $adultPrice = $adultPricePerPerson * ($data['adults'] ?? 1);
        $childPrice = $childPricePerPerson * ($data['children'] ?? 0);
        $totalPrice = $adultPrice + $childPrice;
        
        // Kiểm tra tour có guide_id không để set guide_approval_status
        $hasGuide = !empty($tour->guide_id);
        
        // Lưu original_price = total_price ban đầu (trước khi áp dụng mã giảm giá)
        $originalPrice = $totalPrice;
        
        $this->db->query('INSERT INTO tour_bookings (tour_id, user_id, name, email, phone, adults, children, tour_date, total_price, original_price, message, booking_status, payment_status, guide_approval_status, created_at) 
                         VALUES (:tour_id, :user_id, :name, :email, :phone, :adults, :children, :tour_date, :total_price, :original_price, :message, :booking_status, :payment_status, :guide_approval_status, NOW())');
        
        $this->db->bind(':tour_id', $data['tour_id']);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':adults', $data['adults'] ?? 1);
        $this->db->bind(':children', $data['children'] ?? 0);
        $this->db->bind(':tour_date', $data['date']);
        $this->db->bind(':total_price', $totalPrice);
        $this->db->bind(':original_price', $originalPrice);
        $this->db->bind(':message', $data['message'] ?? '');
        // Booking status = 'pending' (chờ duyệt)
        $this->db->bind(':booking_status', 'pending');
        // Payment status = 'pending' (chờ thanh toán) - sẽ được cập nhật sau khi thanh toán thành công
        $this->db->bind(':payment_status', 'pending');
        // Guide approval status: nếu tour có guide thì cần guide duyệt trước, nếu không thì NULL
        $this->db->bind(':guide_approval_status', $hasGuide ? 'pending' : null);

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        
        return false;
    }

    /**
     * Lấy tour phổ biến
     */
    public function getPopularTours($limit = 6) {
        $this->db->query('SELECT * FROM tours WHERE status = "active" ORDER BY bookings DESC, rating DESC LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    /**
     * Tìm kiếm tour
     */
    public function searchTours($keyword, $type = null, $sort = 'latest', $departureType = null) {
        $sql = 'SELECT t.*, u.name as guide_name 
                FROM tours t 
                LEFT JOIN users u ON t.guide_id = u.id
                WHERE t.status = "active" 
                AND (t.approval_status = "approved" OR t.approval_status IS NULL OR t.guide_id IS NULL)';
        $params = [];

        // Tìm kiếm theo từ khóa
        if (!empty($keyword)) {
            // Tìm kiếm trong name, description, và content
            // Dựa vào schema, bảng tours có: name, description, content, departure_location
            // Phải chỉ định rõ bảng alias 't.' để tránh ambiguous column error
            $sql .= ' AND (t.name LIKE :keyword OR t.description LIKE :keyword OR t.content LIKE :keyword';
            
            // Thêm departure_location nếu có (từ schema, cột này có tồn tại)
            $sql .= ' OR t.departure_location LIKE :keyword';
            
            $sql .= ')';
            $params[':keyword'] = '%' . $keyword . '%';
        }

        // Filter theo departure_type (Tour riêng/Tour ghép đoàn)
        if (!empty($departureType) && in_array($departureType, ['fixed', 'flexible'])) {
            $sql .= ' AND departure_type = :departure_type';
            $params[':departure_type'] = $departureType;
        }

        // Filter theo loại tour (chỉ áp dụng nếu cột type tồn tại)
        // Bỏ qua filter type nếu không có cột type trong database
        // (Có thể thêm cột type sau nếu cần)

        // Sắp xếp
        switch ($sort) {
            case 'price_asc':
                $sql .= ' ORDER BY price ASC';
                break;
            case 'price_desc':
                $sql .= ' ORDER BY price DESC';
                break;
            case 'rating':
                $sql .= ' ORDER BY rating DESC';
                break;
            case 'popular':
                $sql .= ' ORDER BY bookings DESC';
                break;
            default:
                $sql .= ' ORDER BY created_at DESC';
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        return $this->db->resultSet();
    }

    /**
     * Tìm kiếm tour (bao gồm tìm trong tên destination)
     * Tìm trực tiếp trong tours, không cần tìm qua destinations trước
     */
    public function searchToursWithDestination($keyword, $type = null, $sort = 'latest', $departureType = null) {
        $sql = 'SELECT t.*, u.name as guide_name, d.name as destination_name, d.location as destination_location
                FROM tours t 
                LEFT JOIN users u ON t.guide_id = u.id
                LEFT JOIN destinations d ON t.destination_id = d.id
                WHERE t.status = "active" 
                AND (t.approval_status = "approved" OR t.approval_status IS NULL OR t.guide_id IS NULL)';
        $params = [];

        // Tìm kiếm theo từ khóa - tìm trong tour và cả destination
        // MySQL với utf8mb4_unicode_ci đã tự động case-insensitive
        if (!empty($keyword)) {
            $keywordLower = mb_strtolower(trim($keyword), 'UTF-8');
            $sql .= ' AND (t.name LIKE :keyword 
                    OR t.description LIKE :keyword 
                    OR t.content LIKE :keyword
                    OR t.departure_location LIKE :keyword
                    OR d.name LIKE :keyword
                    OR d.location LIKE :keyword
                    OR d.description LIKE :keyword)';
            $params[':keyword'] = '%' . $keywordLower . '%';
        }

        // Filter theo departure_type (Tour riêng/Tour ghép đoàn)
        if (!empty($departureType) && in_array($departureType, ['fixed', 'flexible'])) {
            $sql .= ' AND t.departure_type = :departure_type';
            $params[':departure_type'] = $departureType;
        }

        // Sắp xếp
        switch ($sort) {
            case 'price_asc':
                $sql .= ' ORDER BY t.price ASC';
                break;
            case 'price_desc':
                $sql .= ' ORDER BY t.price DESC';
                break;
            case 'rating':
                $sql .= ' ORDER BY t.rating DESC';
                break;
            case 'popular':
                $sql .= ' ORDER BY t.bookings DESC';
                break;
            default:
                $sql .= ' ORDER BY t.created_at DESC';
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        return $this->db->resultSet();
    }

    /**
     * Tìm kiếm tour nâng cao với nhiều filter
     */
    public function searchToursAdvanced($filters = []) {
        $sql = 'SELECT t.*, u.name as guide_name, d.name as destination_name, d.location as destination_location
                FROM tours t 
                LEFT JOIN users u ON t.guide_id = u.id
                LEFT JOIN destinations d ON t.destination_id = d.id
                WHERE t.status = "active" 
                AND (t.approval_status = "approved" OR t.approval_status IS NULL OR t.guide_id IS NULL)';
        $params = [];

        // Tìm kiếm theo từ khóa
        if (!empty($filters['keyword'])) {
            $keyword = trim($filters['keyword']);
            $sql .= ' AND (t.name LIKE :keyword 
                    OR t.description LIKE :keyword 
                    OR t.content LIKE :keyword
                    OR t.departure_location LIKE :keyword
                    OR d.name LIKE :keyword
                    OR d.location LIKE :keyword)';
            $params[':keyword'] = '%' . $keyword . '%';
        }

        // Filter theo miền (region) - CHỈ filter theo điểm đến (destination), KHÔNG filter theo điểm xuất phát
        // Chỉ lấy tour có destination_id và destination có region khớp với filter
        // Tour không có destination_id hoặc destination không có region sẽ KHÔNG được hiển thị
        if (!empty($filters['region']) && in_array($filters['region'], ['north', 'central', 'south'])) {
            $sql .= ' AND t.destination_id IS NOT NULL AND d.region = :region';
            $params[':region'] = $filters['region'];
        }

        // Filter theo tỉnh thành (province) - chỉ filter theo điểm đến (destination), không filter theo điểm xuất phát
        if (!empty($filters['province'])) {
            $province = trim($filters['province']);
            $sql .= ' AND (d.location LIKE :province
                    OR d.name LIKE :province)';
            $params[':province'] = '%' . $province . '%';
        }

        // Filter theo giá (price range)
        if (!empty($filters['price_min'])) {
            $priceMin = preg_replace('/[^\d]/', '', $filters['price_min']); // Remove non-numeric characters
            if (is_numeric($priceMin) && $priceMin > 0) {
                // So sánh với discount_price nếu có, nếu không thì so với price
                $sql .= ' AND (COALESCE(t.discount_price, t.price) >= :price_min)';
                $params[':price_min'] = $priceMin;
            }
        }
        if (!empty($filters['price_max'])) {
            $priceMax = preg_replace('/[^\d]/', '', $filters['price_max']); // Remove non-numeric characters
            if (is_numeric($priceMax) && $priceMax > 0) {
                // So sánh với discount_price nếu có, nếu không thì so với price
                $sql .= ' AND (COALESCE(t.discount_price, t.price) <= :price_max)';
                $params[':price_max'] = $priceMax;
            }
        }

        // Filter theo số ngày (duration) - số đêm = số ngày - 1
        // Ví dụ: tìm "2 ngày" → tự động hiểu là "2 ngày 1 đêm" (1 = 2 - 1)
        // Ví dụ: tìm "3 ngày" → tự động hiểu là "3 ngày 2 đêm" (2 = 3 - 1)
        if (!empty($filters['duration'])) {
            $duration = trim($filters['duration']);
            if ($duration === '1') {
                // Match "1 ngày" hoặc "1 ngày 0 đêm" (0 = 1 - 1), nhưng không match "1 đêm"
                $sql .= ' AND (t.duration LIKE "1 ngày 0 đêm%" OR (t.duration LIKE "1 ngày%" AND t.duration NOT LIKE "%đêm%"))';
            } elseif ($duration === '2') {
                // Match "2 ngày 1 đêm" (1 = 2 - 1) hoặc "2 ngày" (không có đêm), nhưng không match "2 đêm"
                $sql .= ' AND (t.duration LIKE "2 ngày 1 đêm%" OR (t.duration LIKE "2 ngày%" AND t.duration NOT LIKE "%đêm%"))';
            } elseif ($duration === '3') {
                // Match "3 ngày 2 đêm" (2 = 3 - 1) hoặc "3 ngày" (không có đêm), nhưng không match "3 đêm"
                $sql .= ' AND (t.duration LIKE "3 ngày 2 đêm%" OR (t.duration LIKE "3 ngày%" AND t.duration NOT LIKE "%đêm%"))';
            } elseif ($duration === '4') {
                // Match "4 ngày 3 đêm" (3 = 4 - 1) hoặc "4 ngày" (không có đêm), nhưng không match "4 đêm"
                $sql .= ' AND (t.duration LIKE "4 ngày 3 đêm%" OR (t.duration LIKE "4 ngày%" AND t.duration NOT LIKE "%đêm%"))';
            } elseif ($duration === '5') {
                // Match "5 ngày 4 đêm" (4 = 5 - 1) hoặc "5 ngày" (không có đêm), nhưng không match "5 đêm"
                $sql .= ' AND (t.duration LIKE "5 ngày 4 đêm%" OR (t.duration LIKE "5 ngày%" AND t.duration NOT LIKE "%đêm%"))';
            } elseif ($duration === '6+') {
                // 6+ ngày trở lên, match các format như "6 ngày 5 đêm" (5 = 6 - 1), "7 ngày 6 đêm" (6 = 7 - 1), v.v.
                $sql .= ' AND (
                    t.duration LIKE "6 ngày 5 đêm%" OR 
                    t.duration LIKE "7 ngày 6 đêm%" OR 
                    t.duration LIKE "8 ngày 7 đêm%" OR 
                    t.duration LIKE "9 ngày 8 đêm%" OR
                    (t.duration LIKE "1% ngày%" AND CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(t.duration, " ", 1), " ", -1) AS UNSIGNED) >= 6) OR
                    (t.duration LIKE "% ngày%" AND t.duration NOT LIKE "%đêm%" AND CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(t.duration, " ", 1), " ", -1) AS UNSIGNED) >= 6)
                )';
            }
        }

        // Filter theo số lượng người (people)
        if (!empty($filters['people'])) {
            $people = trim($filters['people']);
            if ($people === '1-2') {
                $sql .= ' AND t.max_people >= 1 AND t.max_people <= 2';
            } elseif ($people === '3-5') {
                $sql .= ' AND t.max_people >= 3 AND t.max_people <= 5';
            } elseif ($people === '6-10') {
                $sql .= ' AND t.max_people >= 6 AND t.max_people <= 10';
            } elseif ($people === '11-20') {
                $sql .= ' AND t.max_people >= 11 AND t.max_people <= 20';
            } elseif ($people === '20+') {
                $sql .= ' AND t.max_people > 20';
            }
        }

        // Filter theo departure_type (Tour riêng/Tour ghép đoàn)
        if (!empty($filters['departure_type']) && in_array($filters['departure_type'], ['fixed', 'flexible'])) {
            $sql .= ' AND t.departure_type = :departure_type';
            $params[':departure_type'] = $filters['departure_type'];
        }

        // Filter theo loại tour (type)
        if (!empty($filters['type'])) {
            $sql .= ' AND t.type = :type';
            $params[':type'] = $filters['type'];
        }

        // Sắp xếp
        switch ($filters['sort'] ?? 'latest') {
            case 'price_asc':
                $sql .= ' ORDER BY COALESCE(t.discount_price, t.price) ASC';
                break;
            case 'price_desc':
                $sql .= ' ORDER BY COALESCE(t.discount_price, t.price) DESC';
                break;
            case 'rating':
                $sql .= ' ORDER BY t.rating DESC';
                break;
            case 'popular':
                $sql .= ' ORDER BY t.bookings DESC';
                break;
            default:
                $sql .= ' ORDER BY t.created_at DESC';
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        return $this->db->resultSet();
    }

    /**
     * Lấy các loại tour để filter
     * Nếu bảng tours không có cột type, trả về mảng rỗng
     */
    public function getTourTypes() {
        // Kiểm tra xem cột type có tồn tại trong bảng tours không
        try {
            // Thử query với cột type - nếu có lỗi sẽ bị catch
            $this->db->query('SELECT DISTINCT type FROM tours WHERE status = "active" AND type IS NOT NULL AND type != "" ORDER BY type');
            $result = $this->db->resultSet();
            return $result ?: [];
        } catch (PDOException $e) {
            // Nếu có lỗi (cột type không tồn tại), trả về mảng rỗng
            return [];
        } catch (Exception $e) {
            // Bất kỳ lỗi nào khác
            return [];
        }
    }

    /**
     * Lấy tất cả tours với pagination cho admin
     */
    public function getAllToursPaginated($page = 1, $limit = 20, $filters = []) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT t.*, d.name as destination_name, d.location as destination_location
                FROM tours t
                LEFT JOIN destinations d ON t.destination_id = d.id
                WHERE 1=1';
        
        $params = [];

        // Filter theo status
        if (!empty($filters['status'])) {
            $sql .= ' AND t.status = :status';
            $params[':status'] = $filters['status'];
        }

        // Filter theo featured
        if (isset($filters['featured']) && $filters['featured'] !== '') {
            $sql .= ' AND t.featured = :featured';
            $params[':featured'] = $filters['featured'] ? 1 : 0;
        }

        // Tìm kiếm
        if (!empty($filters['search'])) {
            $sql .= ' AND (t.name LIKE :search OR t.description LIKE :search OR d.name LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $sql .= ' ORDER BY t.created_at DESC LIMIT :limit OFFSET :offset';

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm tổng số tours
     */
    public function countTours($filters = []) {
        $sql = 'SELECT COUNT(*) as total
                FROM tours t
                LEFT JOIN destinations d ON t.destination_id = d.id
                WHERE 1=1';
        
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= ' AND t.status = :status';
            $params[':status'] = $filters['status'];
        }

        if (isset($filters['featured']) && $filters['featured'] !== '') {
            $sql .= ' AND t.featured = :featured';
            $params[':featured'] = $filters['featured'] ? 1 : 0;
        }

        if (!empty($filters['search'])) {
            $sql .= ' AND (t.name LIKE :search OR t.description LIKE :search OR d.name LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        return $this->db->single()->total;
    }

    /**
     * Tạo tour mới
     */
    public function createTour($data) {
        $sql = 'INSERT INTO tours (guide_id, destination_id, name, slug, description, content, duration, price, discount_price, image, gallery, itinerary, includes, excludes, rating, max_people, departure_location, departure_type, fixed_departure_dates, flexible_start_date, flexible_end_date, flexible_excluded_dates, featured, status, approval_status) 
                VALUES (:guide_id, :destination_id, :name, :slug, :description, :content, :duration, :price, :discount_price, :image, :gallery, :itinerary, :includes, :excludes, :rating, :max_people, :departure_location, :departure_type, :fixed_departure_dates, :flexible_start_date, :flexible_end_date, :flexible_excluded_dates, :featured, :status, :approval_status)';
        
        $this->db->query($sql);
        $this->db->bind(':guide_id', $data['guide_id'] ?? null);
        $this->db->bind(':destination_id', $data['destination_id'] ?? null);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug'] ?? $this->generateSlug($data['name']));
        $this->db->bind(':description', $data['description'] ?? null);
        $this->db->bind(':content', $data['content'] ?? null);
        $this->db->bind(':duration', $data['duration'] ?? null);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':discount_price', $data['discount_price'] ?? null);
        $this->db->bind(':image', $data['image'] ?? null);
        $this->db->bind(':gallery', !empty($data['gallery']) ? (is_string($data['gallery']) ? $data['gallery'] : json_encode($data['gallery'])) : null);
        $this->db->bind(':itinerary', $data['itinerary'] ?? null);
        $this->db->bind(':includes', $data['includes'] ?? null);
        $this->db->bind(':excludes', $data['excludes'] ?? null);
        $this->db->bind(':rating', $data['rating'] ?? 5.0);
        $this->db->bind(':max_people', $data['max_people'] ?? 20);
        $this->db->bind(':departure_location', $data['departure_location'] ?? null);
        $this->db->bind(':departure_type', $data['departure_type'] ?? 'flexible');
        
        // Fixed departure dates (JSON array)
        if (!empty($data['fixed_departure_dates']) && is_array($data['fixed_departure_dates'])) {
            $this->db->bind(':fixed_departure_dates', json_encode(array_filter($data['fixed_departure_dates'])));
        } else {
            $this->db->bind(':fixed_departure_dates', null);
        }
        
        // Flexible dates
        $this->db->bind(':flexible_start_date', !empty($data['flexible_start_date']) ? $data['flexible_start_date'] : null);
        $this->db->bind(':flexible_end_date', !empty($data['flexible_end_date']) ? $data['flexible_end_date'] : null);
        
        // Flexible excluded dates (JSON array)
        if (!empty($data['flexible_excluded_dates']) && is_array($data['flexible_excluded_dates'])) {
            $this->db->bind(':flexible_excluded_dates', json_encode(array_filter($data['flexible_excluded_dates'])));
        } else {
            $this->db->bind(':flexible_excluded_dates', null);
        }
        
        $this->db->bind(':featured', $data['featured'] ?? 0);
        $this->db->bind(':status', $data['status'] ?? 'active');
        $this->db->bind(':approval_status', $data['approval_status'] ?? ($data['guide_id'] ? 'pending' : 'approved'));

        return $this->db->execute();
    }

    /**
     * Cập nhật tour
     */
    public function updateTour($id, $data) {
        // Lấy image hiện tại trước khi prepare UPDATE statement (tránh conflict với PDO)
        $currentImage = null;
        if (!isset($data['image']) || empty($data['image'])) {
            $currentTourQuery = 'SELECT image FROM tours WHERE id = :id';
            $this->db->query($currentTourQuery);
            $this->db->bind(':id', $id);
            $currentTour = $this->db->single();
            $currentImage = $currentTour->image ?? null;
        }
        
        $sql = 'UPDATE tours SET 
                destination_id = :destination_id,
                name = :name,
                slug = :slug,
                description = :description,
                content = :content,
                duration = :duration,
                price = :price,
                discount_price = :discount_price,
                image = :image,
                gallery = :gallery,
                itinerary = :itinerary,
                includes = :includes,
                excludes = :excludes,
                rating = :rating,
                max_people = :max_people,
                departure_location = :departure_location,
                departure_type = :departure_type,
                fixed_departure_dates = :fixed_departure_dates,
                flexible_start_date = :flexible_start_date,
                flexible_end_date = :flexible_end_date,
                flexible_excluded_dates = :flexible_excluded_dates,
                featured = :featured,
                status = :status';
        
        // Thêm approval_status nếu có
        if (isset($data['approval_status'])) {
            $sql .= ', approval_status = :approval_status';
        }
        
        $sql .= ' WHERE id = :id';
        
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        $this->db->bind(':destination_id', $data['destination_id'] ?? null);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug'] ?? $this->generateSlug($data['name']));
        $this->db->bind(':description', $data['description'] ?? null);
        $this->db->bind(':content', $data['content'] ?? null);
        $this->db->bind(':duration', $data['duration'] ?? null);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':discount_price', $data['discount_price'] ?? null);
        
        // Xử lý image - sử dụng image mới nếu có, nếu không thì dùng image hiện tại
        if (isset($data['image']) && !empty($data['image'])) {
            $this->db->bind(':image', $data['image']);
        } else {
            $this->db->bind(':image', $currentImage);
        }
        
        $this->db->bind(':gallery', !empty($data['gallery']) ? (is_string($data['gallery']) ? $data['gallery'] : json_encode($data['gallery'])) : null);
        $this->db->bind(':itinerary', $data['itinerary'] ?? null);
        $this->db->bind(':includes', $data['includes'] ?? null);
        $this->db->bind(':excludes', $data['excludes'] ?? null);
        $this->db->bind(':rating', $data['rating'] ?? 5.0);
        $this->db->bind(':max_people', $data['max_people'] ?? 20);
        $this->db->bind(':departure_location', $data['departure_location'] ?? null);
        $this->db->bind(':departure_type', $data['departure_type'] ?? 'flexible');
        
        // Fixed departure dates (JSON array)
        if (!empty($data['fixed_departure_dates']) && is_array($data['fixed_departure_dates'])) {
            $this->db->bind(':fixed_departure_dates', json_encode(array_filter($data['fixed_departure_dates'])));
        } else {
            $this->db->bind(':fixed_departure_dates', null);
        }
        
        // Flexible dates
        $this->db->bind(':flexible_start_date', !empty($data['flexible_start_date']) ? $data['flexible_start_date'] : null);
        $this->db->bind(':flexible_end_date', !empty($data['flexible_end_date']) ? $data['flexible_end_date'] : null);
        
        // Flexible excluded dates (JSON array)
        if (!empty($data['flexible_excluded_dates']) && is_array($data['flexible_excluded_dates'])) {
            $this->db->bind(':flexible_excluded_dates', json_encode(array_filter($data['flexible_excluded_dates'])));
        } else {
            $this->db->bind(':flexible_excluded_dates', null);
        }
        
        $this->db->bind(':featured', $data['featured'] ?? 0);
        
        // Xử lý status - nếu có approval_status = 'pending' thì set status = 'pending'
        if (isset($data['approval_status']) && $data['approval_status'] === 'pending') {
            $this->db->bind(':status', 'pending');
        } else {
            $this->db->bind(':status', $data['status'] ?? 'active');
        }
        
        // Bind approval_status nếu có
        if (isset($data['approval_status'])) {
            $this->db->bind(':approval_status', $data['approval_status']);
        }

        return $this->db->execute();
    }

    /**
     * Xóa tour
     */
    public function deleteTour($id) {
        $this->db->query('DELETE FROM tours WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Toggle status
     */
    public function toggleStatus($id) {
        $tour = $this->getTourById($id);
        if (!$tour) return false;
        
        $newStatus = $tour->status === 'active' ? 'inactive' : 'active';
        $this->db->query('UPDATE tours SET status = :status WHERE id = :id');
        $this->db->bind(':status', $newStatus);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Toggle featured
     */
    public function toggleFeatured($id) {
        $tour = $this->getTourById($id);
        if (!$tour) return false;
        
        $newFeatured = $tour->featured ? 0 : 1;
        $this->db->query('UPDATE tours SET featured = :featured WHERE id = :id');
        $this->db->bind(':featured', $newFeatured);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
    
    /**
     * Lấy tours của guide
     */
    public function getGuideTours($guideId, $page = 1, $limit = 20, $approvalStatus = null) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT t.*, d.name as destination_name 
                FROM tours t
                LEFT JOIN destinations d ON t.destination_id = d.id
                WHERE t.guide_id = :guide_id';
        
        $params = [':guide_id' => $guideId];
        
        if ($approvalStatus) {
            $sql .= ' AND t.approval_status = :approval_status';
            $params[':approval_status'] = $approvalStatus;
        }
        
        $sql .= ' ORDER BY t.created_at DESC LIMIT :limit OFFSET :offset';
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }
    
    /**
     * Đếm tours của guide
     */
    public function countGuideTours($guideId, $approvalStatus = null) {
        $sql = 'SELECT COUNT(*) as total FROM tours WHERE guide_id = :guide_id';
        $params = [':guide_id' => $guideId];
        
        if ($approvalStatus) {
            $sql .= ' AND approval_status = :approval_status';
            $params[':approval_status'] = $approvalStatus;
        }
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        return $this->db->single()->total;
    }
    
    /**
     * Duyệt tour (admin)
     */
    public function approveTour($id) {
        $this->db->query('UPDATE tours SET approval_status = "approved", status = "active" WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
    
    /**
     * Từ chối tour (admin)
     */
    public function rejectTour($id) {
        $this->db->query('UPDATE tours SET approval_status = "rejected", status = "inactive" WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
    
    /**
     * Lấy danh sách tour chờ duyệt (admin)
     */
    public function getPendingTours($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT t.*, u.name as guide_name, u.email as guide_email, d.name as destination_name
                FROM tours t
                LEFT JOIN users u ON t.guide_id = u.id
                LEFT JOIN destinations d ON t.destination_id = d.id
                WHERE t.approval_status = "pending"
                ORDER BY t.created_at DESC
                LIMIT :limit OFFSET :offset';
        
        $this->db->query($sql);
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }
    
    /**
     * Đếm tour chờ duyệt
     */
    public function countPendingTours() {
        $this->db->query('SELECT COUNT(*) as total FROM tours WHERE approval_status = "pending"');
        return $this->db->single()->total;
    }

    /**
     * Generate slug từ name
     */
    public function generateSlug($name) {
        $slug = mb_strtolower($name, 'UTF-8');
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        $slug = trim($slug, '-');
        return $slug;
    }

    /**
     * Kiểm tra slug đã tồn tại chưa
     */
    public function slugExists($slug, $excludeId = null) {
        $sql = 'SELECT COUNT(*) as count FROM tours WHERE slug = :slug';
        if ($excludeId) {
            $sql .= ' AND id != :exclude_id';
        }
        $this->db->query($sql);
        $this->db->bind(':slug', $slug);
        if ($excludeId) {
            $this->db->bind(':exclude_id', $excludeId);
        }
        $result = $this->db->single();
        return $result->count > 0;
    }
}

