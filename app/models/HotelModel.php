<?php
/**
 * Hotel Model
 * Xử lý dữ liệu khách sạn
 */

class HotelModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Lấy tất cả khách sạn (chỉ hiển thị approved)
     */
    public function getAllHotels() {
        $this->db->query('SELECT h.*, u.name as owner_name 
                         FROM hotels h 
                         LEFT JOIN users u ON h.owner_id = u.id
                         WHERE h.status = "active" AND (h.approval_status = "approved" OR h.approval_status IS NULL)
                         ORDER BY h.created_at DESC');
        return $this->db->resultSet();
    }

    /**
     * Lấy khách sạn theo ID
     */
    public function getHotelById($id) {
        $this->db->query('SELECT h.*, u.name as owner_name, u.email as owner_email
                         FROM hotels h
                         LEFT JOIN users u ON h.owner_id = u.id
                         WHERE h.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Lấy khách sạn theo region
     */
    public function getHotelsByRegion($region, $limit = 6) {
        $this->db->query('SELECT h.*, u.name as owner_name 
                         FROM hotels h 
                         LEFT JOIN users u ON h.owner_id = u.id
                         WHERE h.status = "active" 
                         AND (h.approval_status = "approved" OR h.approval_status IS NULL)
                         AND h.region = :region
                         ORDER BY h.rating DESC, h.featured DESC
                         LIMIT :limit');
        $this->db->bind(':region', $region);
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    /**
     * Lấy khách sạn theo city/location (tìm kiếm theo tên thành phố hoặc địa điểm)
     */
    public function getHotelsByLocation($location, $limit = 6) {
        $this->db->query('SELECT h.*, u.name as owner_name 
                         FROM hotels h 
                         LEFT JOIN users u ON h.owner_id = u.id
                         WHERE h.status = "active" 
                         AND (h.approval_status = "approved" OR h.approval_status IS NULL)
                         AND (h.city LIKE :location OR h.address LIKE :location)
                         ORDER BY h.rating DESC, h.featured DESC
                         LIMIT :limit');
        $this->db->bind(':location', '%' . $location . '%');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    /**
     * Tìm kiếm khách sạn
     */
    public function searchHotels($location, $checkin = '', $checkout = '') {
        $query = 'SELECT h.*, u.name as owner_name 
                 FROM hotels h 
                 LEFT JOIN users u ON h.owner_id = u.id
                 WHERE h.status = "active" AND (h.approval_status = "approved" OR h.approval_status IS NULL)';
        
        if (!empty($location)) {
            $query .= ' AND (h.name LIKE :location OR h.address LIKE :location OR h.city LIKE :location)';
        }
        
        $query .= ' ORDER BY h.rating DESC';
        
        $this->db->query($query);
        
        if (!empty($location)) {
            $this->db->bind(':location', '%' . $location . '%');
        }
        
        return $this->db->resultSet();
    }

    /**
     * Tìm kiếm khách sạn nâng cao với nhiều filter
     */
    public function searchHotelsAdvanced($filters = []) {
        $sql = 'SELECT h.*, u.name as owner_name 
                FROM hotels h 
                LEFT JOIN users u ON h.owner_id = u.id
                WHERE h.status = "active" AND (h.approval_status = "approved" OR h.approval_status IS NULL)';
        $params = [];

        // Tìm kiếm theo location (tên, địa chỉ, thành phố)
        if (!empty($filters['location'])) {
            $sql .= ' AND (h.name LIKE :location OR h.address LIKE :location OR h.city LIKE :location OR h.description LIKE :location)';
            $params[':location'] = '%' . trim($filters['location']) . '%';
        }

        // Filter theo region
        if (!empty($filters['region']) && in_array($filters['region'], ['north', 'central', 'south'])) {
            $sql .= ' AND h.region = :region';
            $params[':region'] = $filters['region'];
        }

        // Filter theo city
        if (!empty($filters['city'])) {
            $sql .= ' AND h.city LIKE :city';
            $params[':city'] = '%' . trim($filters['city']) . '%';
        }

        // Filter theo giá (price range)
        if (!empty($filters['price_min'])) {
            $priceMin = preg_replace('/[^\d]/', '', $filters['price_min']); // Remove non-numeric characters
            if (is_numeric($priceMin) && $priceMin > 0) {
                // Nếu giá trị < 1000000, nhân với 1000000 (ví dụ: 1 = 1.000.000đ)
                if ($priceMin < 1000000) {
                    $priceMin = $priceMin * 1000000;
                }
                // So sánh với discount_price nếu có, nếu không thì so với price
                $sql .= ' AND (COALESCE(h.discount_price, h.price) >= :price_min)';
                $params[':price_min'] = $priceMin;
            }
        }
        if (!empty($filters['price_max'])) {
            $priceMax = preg_replace('/[^\d]/', '', $filters['price_max']); // Remove non-numeric characters
            if (is_numeric($priceMax) && $priceMax > 0) {
                // Nếu giá trị < 1000000, nhân với 1000000 (ví dụ: 1 = 1.000.000đ)
                if ($priceMax < 1000000) {
                    $priceMax = $priceMax * 1000000;
                }
                // So sánh với discount_price nếu có, nếu không thì so với price
                $sql .= ' AND (COALESCE(h.discount_price, h.price) <= :price_max)';
                $params[':price_max'] = $priceMax;
            }
        }

        // Filter theo số sao
        if (!empty($filters['stars']) && is_numeric($filters['stars'])) {
            $sql .= ' AND h.stars = :stars';
            $params[':stars'] = (int)$filters['stars'];
        }

        // Filter theo rating tối thiểu
        if (!empty($filters['rating']) && is_numeric($filters['rating'])) {
            $sql .= ' AND h.rating >= :rating';
            $params[':rating'] = (float)$filters['rating'];
        }

        // Sắp xếp
        switch ($filters['sort'] ?? 'latest') {
            case 'price_asc':
                $sql .= ' ORDER BY COALESCE(h.discount_price, h.price) ASC';
                break;
            case 'price_desc':
                $sql .= ' ORDER BY COALESCE(h.discount_price, h.price) DESC';
                break;
            case 'rating':
                $sql .= ' ORDER BY h.rating DESC';
                break;
            case 'stars':
                $sql .= ' ORDER BY h.stars DESC, h.rating DESC';
                break;
            case 'name':
                $sql .= ' ORDER BY h.name ASC';
                break;
            case 'latest':
            default:
                $sql .= ' ORDER BY h.created_at DESC';
                break;
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        return $this->db->resultSet();
    }

    /**
     * Tạo booking khách sạn
     */
    public function createBooking($data) {
        // Xử lý check_in và check_out - hỗ trợ nhiều tên field
        $checkIn = $data['check_in'] ?? $data['checkin'] ?? $data['checkin_date'] ?? null;
        $checkOut = $data['check_out'] ?? $data['checkout'] ?? $data['checkout_date'] ?? null;
        
        // Validate required fields
        if (empty($checkIn) || empty($checkOut)) {
            error_log('HotelModel::createBooking - Missing check_in or check_out');
            error_log('Data received: ' . json_encode($data));
            return false;
        }
        
        // Kiểm tra hotel có owner_id không để set owner_approval_status
        $hotel = $this->getHotelById($data['hotel_id']);
        $ownerApprovalStatus = null;
        if ($hotel && !empty($hotel->owner_id)) {
            $ownerApprovalStatus = 'pending';
        }
        
        $this->db->query('INSERT INTO hotel_bookings (hotel_id, room_id, user_id, name, email, phone, checkin_date, checkout_date, rooms, guests, total_price, message, payment_status, booking_status, owner_approval_status, created_at) 
                         VALUES (:hotel_id, :room_id, :user_id, :name, :email, :phone, :checkin, :checkout, :rooms, :guests, :total_price, :message, :payment_status, :booking_status, :owner_approval_status, NOW())');
        
        $this->db->bind(':hotel_id', $data['hotel_id']);
        $this->db->bind(':room_id', $data['room_id'] ?? null);
        $this->db->bind(':user_id', $data['user_id'] ?? null);
        $this->db->bind(':name', $data['name'] ?? '');
        $this->db->bind(':email', $data['email'] ?? '');
        $this->db->bind(':phone', $data['phone'] ?? '');
        $this->db->bind(':checkin', $checkIn);
        $this->db->bind(':checkout', $checkOut);
        $this->db->bind(':rooms', $data['rooms'] ?? 1);
        $this->db->bind(':guests', ($data['adults'] ?? 1) + ($data['children'] ?? 0));
        $this->db->bind(':total_price', $data['total_price'] ?? null);
        $this->db->bind(':message', $data['message'] ?? null);
        $this->db->bind(':payment_status', $data['payment_status'] ?? 'pending');
        $this->db->bind(':booking_status', $data['booking_status'] ?? 'pending');
        $this->db->bind(':owner_approval_status', $ownerApprovalStatus);

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Lấy hotel booking theo ID
     */
    public function getHotelBookingById($id) {
        $this->db->query('SELECT hb.*, h.name as hotel_name, h.image as hotel_image, h.owner_id, hr.name as room_name, hr.price as room_price 
                         FROM hotel_bookings hb 
                         LEFT JOIN hotels h ON hb.hotel_id = h.id 
                         LEFT JOIN hotel_rooms hr ON hb.room_id = hr.id 
                         WHERE hb.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Cập nhật trạng thái thanh toán
     */
    public function updateHotelPaymentStatus($id, $status) {
        $this->db->query('UPDATE hotel_bookings SET payment_status = :status, updated_at = NOW() WHERE id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Cập nhật trạng thái booking
     */
    public function updateHotelBookingStatus($id, $status) {
        $this->db->query('UPDATE hotel_bookings SET booking_status = :status, updated_at = NOW() WHERE id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Cập nhật booking với mã giảm giá
     */
    public function updateHotelBookingWithPromo($id, $promoCodeId, $originalPrice, $discountAmount, $finalPrice) {
        $this->db->query('UPDATE hotel_bookings 
                         SET promo_code_id = :promo_code_id, 
                             original_price = :original_price, 
                             discount_amount = :discount_amount, 
                             total_price = :total_price, 
                             updated_at = NOW() 
                         WHERE id = :id');
        $this->db->bind(':promo_code_id', $promoCodeId);
        $this->db->bind(':original_price', $originalPrice);
        $this->db->bind(':discount_amount', $discountAmount);
        $this->db->bind(':total_price', $finalPrice);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Lấy khách sạn đề xuất
     */
    public function getFeaturedHotels($limit = 6) {
        $this->db->query('SELECT h.*, u.name as owner_name 
                         FROM hotels h 
                         LEFT JOIN users u ON h.owner_id = u.id
                         WHERE h.status = "active" AND (h.approval_status = "approved" OR h.approval_status IS NULL) AND h.featured = 1 
                         ORDER BY h.rating DESC LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    /**
     * Lấy tất cả khách sạn (cho admin - bao gồm cả inactive)
     */
    public function getAllHotelsForAdmin($filters = []) {
        $sql = 'SELECT h.*, u.name as owner_name, u.email as owner_email 
                FROM hotels h 
                LEFT JOIN users u ON h.owner_id = u.id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= ' AND (name LIKE :search OR address LIKE :search OR city LIKE :search OR description LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND status = :status';
            $params[':status'] = $filters['status'];
        }

        if (isset($filters['featured']) && $filters['featured'] !== '') {
            $sql .= ' AND featured = :featured';
            $params[':featured'] = $filters['featured'] ? 1 : 0;
        }

        if (!empty($filters['region'])) {
            $sql .= ' AND region = :region';
            $params[':region'] = $filters['region'];
        }

        $sql .= ' ORDER BY created_at DESC';

        if (!empty($filters['limit'])) {
            $sql .= ' LIMIT :limit';
            $params[':limit'] = $filters['limit'];
        }

        if (!empty($filters['offset'])) {
            $sql .= ' OFFSET :offset';
            $params[':offset'] = $filters['offset'];
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->resultSet();
    }

    /**
     * Đếm tổng số khách sạn (cho admin)
     */
    public function countHotels($filters = []) {
        $sql = 'SELECT COUNT(*) as total FROM hotels WHERE 1=1';
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= ' AND (name LIKE :search OR address LIKE :search OR city LIKE :search OR description LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND status = :status';
            $params[':status'] = $filters['status'];
        }

        if (isset($filters['featured']) && $filters['featured'] !== '') {
            $sql .= ' AND featured = :featured';
            $params[':featured'] = $filters['featured'] ? 1 : 0;
        }

        if (!empty($filters['region'])) {
            $sql .= ' AND region = :region';
            $params[':region'] = $filters['region'];
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->single()->total;
    }

    /**
     * Thống kê tổng quan bookings khách sạn
     */
    public function getHotelBookingStats() {
        $stats = [
            'total_bookings' => 0,
            'total_revenue' => 0,
            'paid_amount' => 0,
            'by_payment_status' => [
                'paid' => ['count' => 0, 'amount' => 0],
                'pending' => ['count' => 0, 'amount' => 0],
                'cancelled' => ['count' => 0, 'amount' => 0],
            ],
        ];

        // Tổng booking & doanh thu
        $this->db->query('SELECT 
                COUNT(*) as total_bookings,
                COALESCE(SUM(total_price), 0) as total_revenue,
                COALESCE(SUM(CASE WHEN payment_status = "paid" THEN total_price ELSE 0 END), 0) as paid_amount
            FROM hotel_bookings');
        $result = $this->db->single();
        if ($result) {
            $stats['total_bookings'] = (int)($result->total_bookings ?? 0);
            $stats['total_revenue'] = (float)($result->total_revenue ?? 0);
            $stats['paid_amount'] = (float)($result->paid_amount ?? 0);
        }

        // Thống kê theo trạng thái thanh toán
        $this->db->query('SELECT payment_status, COUNT(*) as count, COALESCE(SUM(total_price), 0) as amount
            FROM hotel_bookings
            GROUP BY payment_status');
        $statusRows = $this->db->resultSet();
        if (!empty($statusRows)) {
            foreach ($statusRows as $row) {
                $status = $row->payment_status ?? 'pending';
                $count = (int)($row->count ?? 0);
                $amount = (float)($row->amount ?? 0);

                if (!isset($stats['by_payment_status'][$status])) {
                    $stats['by_payment_status'][$status] = ['count' => 0, 'amount' => 0];
                }
                $stats['by_payment_status'][$status]['count'] = $count;
                $stats['by_payment_status'][$status]['amount'] = $amount;
            }
        }

        return $stats;
    }

    /**
     * Tạo khách sạn mới
     */
    public function createHotel($data) {
        // Generate slug trước khi prepare statement
        $slug = $data['slug'] ?? $this->generateSlug($data['name']);
        
        // Nếu có owner_id, set approval_status = 'pending', ngược lại = 'approved' (admin tạo)
        $ownerId = $data['owner_id'] ?? null;
        $approvalStatus = $ownerId ? 'pending' : 'approved';
        
        $sql = 'INSERT INTO hotels (owner_id, name, slug, description, content, address, city, region, latitude, longitude, stars, price, discount_price, image, gallery, amenities, rating, total_rooms, featured, status, approval_status) 
                VALUES (:owner_id, :name, :slug, :description, :content, :address, :city, :region, :latitude, :longitude, :stars, :price, :discount_price, :image, :gallery, :amenities, :rating, :total_rooms, :featured, :status, :approval_status)';
        
        $this->db->query($sql);
        $this->db->bind(':owner_id', $ownerId);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $slug);
        $this->db->bind(':description', $data['description'] ?? null);
        $this->db->bind(':content', $data['content'] ?? null);
        $this->db->bind(':address', $data['address'] ?? null);
        $this->db->bind(':city', $data['city'] ?? null);
        $this->db->bind(':region', $data['region'] ?? 'north');
        $this->db->bind(':latitude', $data['latitude'] ?? null);
        $this->db->bind(':longitude', $data['longitude'] ?? null);
        $this->db->bind(':stars', $data['stars'] ?? 3);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':discount_price', $data['discount_price'] ?? null);
        $this->db->bind(':image', $data['image'] ?? null);
        $this->db->bind(':gallery', !empty($data['gallery']) ? (is_string($data['gallery']) ? $data['gallery'] : json_encode($data['gallery'])) : null);
        $this->db->bind(':amenities', !empty($data['amenities']) ? (is_string($data['amenities']) ? $data['amenities'] : json_encode($data['amenities'])) : null);
        $this->db->bind(':rating', $data['rating'] ?? 5.0);
        $this->db->bind(':total_rooms', $data['total_rooms'] ?? 10);
        $this->db->bind(':featured', $data['featured'] ?? 0);
        $this->db->bind(':status', $data['status'] ?? 'active');
        $this->db->bind(':approval_status', $approvalStatus);

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        
        return false;
    }

    /**
     * Cập nhật khách sạn
     */
    public function updateHotel($id, $data) {
        // Lấy hotel hiện tại để lấy image nếu không có image mới
        $currentHotel = $this->getHotelById($id);
        $currentImage = $currentHotel->image ?? null;
        
        // Generate slug trước khi prepare statement
        $slug = $data['slug'] ?? $this->generateSlug($data['name'], $id);
        
        $sql = 'UPDATE hotels SET 
                name = :name,
                slug = :slug,
                description = :description,
                content = :content,
                address = :address,
                city = :city,
                region = :region,
                latitude = :latitude,
                longitude = :longitude,
                stars = :stars,
                price = :price,
                discount_price = :discount_price,
                image = :image,
                gallery = :gallery,
                amenities = :amenities,
                rating = :rating,
                total_rooms = :total_rooms,
                featured = :featured,
                status = :status';
        
        // Thêm approval_status nếu có
        if (isset($data['approval_status'])) {
            $sql .= ', approval_status = :approval_status';
        }
        
        $sql .= ' WHERE id = :id';
        
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $slug);
        $this->db->bind(':description', $data['description'] ?? null);
        $this->db->bind(':content', $data['content'] ?? null);
        $this->db->bind(':address', $data['address'] ?? null);
        $this->db->bind(':city', $data['city'] ?? null);
        $this->db->bind(':region', $data['region'] ?? 'north');
        $this->db->bind(':latitude', $data['latitude'] ?? null);
        $this->db->bind(':longitude', $data['longitude'] ?? null);
        $this->db->bind(':stars', $data['stars'] ?? 3);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':discount_price', $data['discount_price'] ?? null);
        
        // Xử lý image - sử dụng image mới nếu có, nếu không thì dùng image hiện tại
        if (isset($data['image']) && !empty($data['image'])) {
            $this->db->bind(':image', $data['image']);
        } else {
            $this->db->bind(':image', $currentImage);
        }
        
        $this->db->bind(':gallery', !empty($data['gallery']) ? (is_string($data['gallery']) ? $data['gallery'] : json_encode($data['gallery'])) : null);
        $this->db->bind(':amenities', !empty($data['amenities']) ? (is_string($data['amenities']) ? $data['amenities'] : json_encode($data['amenities'])) : null);
        $this->db->bind(':rating', $data['rating'] ?? 5.0);
        $this->db->bind(':total_rooms', $data['total_rooms'] ?? 10);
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
     * Xóa khách sạn
     */
    public function deleteHotel($id) {
        $this->db->query('DELETE FROM hotels WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Toggle featured
     */
    public function toggleFeatured($id) {
        $hotel = $this->getHotelById($id);
        if (!$hotel) return false;
        
        $newFeatured = $hotel->featured ? 0 : 1;
        $this->db->query('UPDATE hotels SET featured = :featured WHERE id = :id');
        $this->db->bind(':featured', $newFeatured);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Generate slug từ name
     */
    private function generateSlug($name, $excludeId = null) {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        
        // Kiểm tra slug đã tồn tại chưa
        $sql = 'SELECT COUNT(*) as count FROM hotels WHERE slug = :slug';
        if ($excludeId) {
            $sql .= ' AND id != :exclude_id';
        }
        $this->db->query($sql);
        $this->db->bind(':slug', $slug);
        if ($excludeId) {
            $this->db->bind(':exclude_id', $excludeId);
        }
        $count = $this->db->single()->count;
        
        if ($count > 0) {
            $slug .= '-' . time();
        }
        
        return $slug;
    }

    /**
     * =============================================
     * ROOM MANAGEMENT METHODS
     * =============================================
     */

    /**
     * Lấy tất cả phòng của một khách sạn
     */
    public function getRoomsByHotelId($hotelId, $status = 'active') {
        try {
            $sql = 'SELECT * FROM hotel_rooms WHERE hotel_id = :hotel_id';
            if ($status) {
                $sql .= ' AND status = :status';
            }
            $sql .= ' ORDER BY price ASC, created_at DESC';
            
            $this->db->query($sql);
            $this->db->bind(':hotel_id', $hotelId);
            if ($status) {
                $this->db->bind(':status', $status);
            }
            return $this->db->resultSet();
        } catch (Exception $e) {
            // Nếu bảng chưa tồn tại, trả về mảng rỗng
            error_log('Error getting rooms: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Lấy phòng theo ID
     */
    public function getRoomById($id) {
        $this->db->query('SELECT * FROM hotel_rooms WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Tạo phòng mới
     */
    public function createRoom($data) {
        $sql = 'INSERT INTO hotel_rooms (hotel_id, name, description, size, bed_type, max_guests, price, discount_price, image, amenities, features, status) 
                VALUES (:hotel_id, :name, :description, :size, :bed_type, :max_guests, :price, :discount_price, :image, :amenities, :features, :status)';
        
        $this->db->query($sql);
        $this->db->bind(':hotel_id', $data['hotel_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description'] ?? null);
        $this->db->bind(':size', $data['size'] ?? null);
        $this->db->bind(':bed_type', $data['bed_type'] ?? null);
        $this->db->bind(':max_guests', $data['max_guests'] ?? 2);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':discount_price', $data['discount_price'] ?? null);
        $this->db->bind(':image', $data['image'] ?? null);
        $this->db->bind(':amenities', !empty($data['amenities']) ? (is_string($data['amenities']) ? $data['amenities'] : json_encode($data['amenities'])) : null);
        $this->db->bind(':features', !empty($data['features']) ? (is_string($data['features']) ? $data['features'] : json_encode($data['features'])) : null);
        $this->db->bind(':status', $data['status'] ?? 'active');

        return $this->db->execute();
    }

    /**
     * Cập nhật phòng
     */
    public function updateRoom($id, $data) {
        $sql = 'UPDATE hotel_rooms SET 
                name = :name,
                description = :description,
                size = :size,
                bed_type = :bed_type,
                max_guests = :max_guests,
                price = :price,
                discount_price = :discount_price,
                image = :image,
                amenities = :amenities,
                features = :features,
                status = :status
                WHERE id = :id';
        
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description'] ?? null);
        $this->db->bind(':size', $data['size'] ?? null);
        $this->db->bind(':bed_type', $data['bed_type'] ?? null);
        $this->db->bind(':max_guests', $data['max_guests'] ?? 2);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':discount_price', $data['discount_price'] ?? null);
        $this->db->bind(':image', $data['image'] ?? null);
        $this->db->bind(':amenities', !empty($data['amenities']) ? (is_string($data['amenities']) ? $data['amenities'] : json_encode($data['amenities'])) : null);
        $this->db->bind(':features', !empty($data['features']) ? (is_string($data['features']) ? $data['features'] : json_encode($data['features'])) : null);
        $this->db->bind(':status', $data['status'] ?? 'active');

        return $this->db->execute();
    }

    /**
     * Xóa phòng
     */
    public function deleteRoom($id) {
        $this->db->query('DELETE FROM hotel_rooms WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Lấy hotel bookings của user cụ thể
     */
    public function getUserHotelBookings($userId, $page = 1, $limit = 20, $status = null) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT hb.*, h.name as hotel_name, h.image as hotel_image, h.address as hotel_address, h.stars, h.owner_id,
                       hr.name as room_name, hr.price as room_price
                FROM hotel_bookings hb
                LEFT JOIN hotels h ON hb.hotel_id = h.id
                LEFT JOIN hotel_rooms hr ON hb.room_id = hr.id
                WHERE hb.user_id = :user_id';
        
        $params = [':user_id' => $userId];
        
        // Filter theo status nếu có
        if (!empty($status)) {
            $sql .= ' AND hb.booking_status = :status';
            $params[':status'] = $status;
        }
        
        $sql .= ' ORDER BY hb.created_at DESC LIMIT :limit OFFSET :offset';
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm tổng số hotel bookings của user
     */
    public function countUserHotelBookings($userId, $status = null) {
        $sql = 'SELECT COUNT(*) as total
                FROM hotel_bookings hb
                WHERE hb.user_id = :user_id';
        
        $params = [':user_id' => $userId];
        
        if (!empty($status)) {
            $sql .= ' AND hb.booking_status = :status';
            $params[':status'] = $status;
        }
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        return $this->db->single()->total;
    }

    /**
     * Kiểm tra user có hotel booking chưa hoàn thành không
     * Booking chưa hoàn thành: status không phải 'cancelled' hoặc 'completed'
     */
    public function hasIncompleteHotelBooking($userId) {
        if (empty($userId)) {
            return false;
        }
        
        // Chỉ kiểm tra các booking ở trạng thái pending hoặc confirmed (chưa completed)
        $sql = 'SELECT COUNT(*) as total
                FROM hotel_bookings hb
                WHERE hb.user_id = :user_id
                  AND hb.booking_status IN ("pending", "confirmed")';
        
        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        
        $result = $this->db->single();
        return (int)($result->total ?? 0) > 0;
    }

    /**
     * Lấy hotel booking chưa hoàn thành gần nhất của user
     */
    public function getLatestIncompleteHotelBooking($userId) {
        if (empty($userId)) {
            return null;
        }
        
        // Chỉ lấy các booking ở trạng thái pending hoặc confirmed (chưa completed)
        $sql = 'SELECT hb.*, h.name as hotel_name, h.image as hotel_image
                FROM hotel_bookings hb
                LEFT JOIN hotels h ON hb.hotel_id = h.id
                WHERE hb.user_id = :user_id
                  AND hb.booking_status IN ("pending", "confirmed")
                ORDER BY hb.created_at DESC
                LIMIT 1';
        
        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        
        return $this->db->single();
    }

    /**
     * Lấy tất cả hotel bookings (cho admin)
     */
    public function getAllHotelBookings($filters = [], $page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT hb.*, h.name as hotel_name, h.image as hotel_image, h.address as hotel_address, h.stars, h.owner_id,
                       hr.name as room_name, hr.price as room_price,
                       u.name as user_name, u.email as user_email, u.phone as user_phone,
                       owner.name as owner_name
                FROM hotel_bookings hb
                LEFT JOIN hotels h ON hb.hotel_id = h.id
                LEFT JOIN hotel_rooms hr ON hb.room_id = hr.id
                LEFT JOIN users u ON hb.user_id = u.id
                LEFT JOIN users owner ON h.owner_id = owner.id
                WHERE 1=1';
        
        $params = [];
        
        if (!empty($filters['search'])) {
            $sql .= ' AND (h.name LIKE :search OR u.name LIKE :search OR u.email LIKE :search OR u.phone LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($filters['status'])) {
            $sql .= ' AND hb.booking_status = :status';
            $params[':status'] = $filters['status'];
        }
        
        if (!empty($filters['payment_status'])) {
            $sql .= ' AND hb.payment_status = :payment_status';
            $params[':payment_status'] = $filters['payment_status'];
        }
        
        $sql .= ' ORDER BY hb.created_at DESC LIMIT :limit OFFSET :offset';
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm tổng số hotel bookings (cho admin)
     */
    public function countHotelBookings($filters = []) {
        $sql = 'SELECT COUNT(*) as total
                FROM hotel_bookings hb
                LEFT JOIN hotels h ON hb.hotel_id = h.id
                LEFT JOIN users u ON hb.user_id = u.id
                WHERE 1=1';
        
        $params = [];
        
        if (!empty($filters['search'])) {
            $sql .= ' AND (h.name LIKE :search OR u.name LIKE :search OR u.email LIKE :search OR u.phone LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($filters['status'])) {
            $sql .= ' AND hb.booking_status = :status';
            $params[':status'] = $filters['status'];
        }
        
        if (!empty($filters['payment_status'])) {
            $sql .= ' AND hb.payment_status = :payment_status';
            $params[':payment_status'] = $filters['payment_status'];
        }
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        return $this->db->single()->total;
    }

    /**
     * Tính tổng số tiền của hotel bookings theo bộ lọc
     */
    public function sumHotelBookingAmounts($filters = []) {
        $sql = 'SELECT COALESCE(SUM(hb.total_price), 0) AS total_amount
                FROM hotel_bookings hb
                LEFT JOIN hotels h ON hb.hotel_id = h.id
                LEFT JOIN users u ON hb.user_id = u.id
                WHERE 1=1';

        $params = [];

        if (!empty($filters['search'])) {
            $sql .= ' AND (h.name LIKE :search OR u.name LIKE :search OR u.email LIKE :search OR u.phone LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND hb.booking_status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['payment_status'])) {
            $sql .= ' AND hb.payment_status = :payment_status';
            $params[':payment_status'] = $filters['payment_status'];
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        $result = $this->db->single();
        return (float)($result->total_amount ?? 0);
    }

    /**
     * Lấy thống kê payment status của hotel bookings
     */
    public function getHotelPaymentBreakdown($filters = []) {
        $sql = 'SELECT hb.payment_status, COUNT(*) AS total_count, COALESCE(SUM(hb.total_price), 0) AS total_amount
                FROM hotel_bookings hb
                LEFT JOIN hotels h ON hb.hotel_id = h.id
                LEFT JOIN users u ON hb.user_id = u.id
                WHERE 1=1';

        $params = [];

        if (!empty($filters['search'])) {
            $sql .= ' AND (h.name LIKE :search OR u.name LIKE :search OR u.email LIKE :search OR u.phone LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND hb.booking_status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['payment_status'])) {
            $sql .= ' AND hb.payment_status = :payment_status';
            $params[':payment_status'] = $filters['payment_status'];
        }

        $sql .= ' GROUP BY hb.payment_status';

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        $results = $this->db->resultSet();
        $breakdown = [];

        foreach ($results as $row) {
            $statusKey = $row->payment_status ?? 'unknown';
            $breakdown[$statusKey] = [
                'count' => (int)($row->total_count ?? 0),
                'amount' => (float)($row->total_amount ?? 0)
            ];
        }

        return $breakdown;
    }

    /**
     * Lấy tất cả hotel bookings để xuất Excel (không phân trang)
     */
    public function getAllHotelBookingsForExport($filters = []) {
        $sql = 'SELECT hb.*, h.name as hotel_name, h.image as hotel_image, h.address as hotel_address, h.stars, h.owner_id,
                       hr.name as room_name, hr.price as room_price,
                       u.name as user_name, u.email as user_email, u.phone as user_phone,
                       owner.name as owner_name
                FROM hotel_bookings hb
                LEFT JOIN hotels h ON hb.hotel_id = h.id
                LEFT JOIN hotel_rooms hr ON hb.room_id = hr.id
                LEFT JOIN users u ON hb.user_id = u.id
                LEFT JOIN users owner ON h.owner_id = owner.id
                WHERE 1=1';

        $params = [];

        if (!empty($filters['search'])) {
            $sql .= ' AND (h.name LIKE :search OR u.name LIKE :search OR u.email LIKE :search OR u.phone LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND hb.booking_status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['payment_status'])) {
            $sql .= ' AND hb.payment_status = :payment_status';
            $params[':payment_status'] = $filters['payment_status'];
        }

        $sql .= ' ORDER BY hb.created_at DESC';

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->resultSet();
    }

    /**
     * Lấy hotels của owner
     */
    public function getOwnerHotels($ownerId, $page = 1, $limit = 20, $approvalStatus = null) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT h.* 
                FROM hotels h
                WHERE h.owner_id = :owner_id';
        
        $params = [':owner_id' => $ownerId];
        
        if ($approvalStatus) {
            $sql .= ' AND h.approval_status = :approval_status';
            $params[':approval_status'] = $approvalStatus;
        }
        
        $sql .= ' ORDER BY h.created_at DESC LIMIT :limit OFFSET :offset';
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm hotels của owner
     */
    public function countOwnerHotels($ownerId, $approvalStatus = null) {
        $sql = 'SELECT COUNT(*) as total FROM hotels WHERE owner_id = :owner_id';
        $params = [':owner_id' => $ownerId];
        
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
     * Duyệt hotel (admin)
     */
    public function approveHotel($id) {
        $this->db->query('UPDATE hotels SET approval_status = "approved", status = "active" WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Từ chối hotel (admin)
     */
    public function rejectHotel($id) {
        $this->db->query('UPDATE hotels SET approval_status = "rejected", status = "inactive" WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Lấy danh sách hotels chờ duyệt (admin)
     */
    public function getPendingHotels($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT h.*, u.name as owner_name, u.email as owner_email
                FROM hotels h
                LEFT JOIN users u ON h.owner_id = u.id
                WHERE h.approval_status = "pending"
                ORDER BY h.created_at DESC
                LIMIT :limit OFFSET :offset';
        
        $this->db->query($sql);
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm hotels chờ duyệt
     */
    public function countPendingHotels() {
        $this->db->query('SELECT COUNT(*) as total FROM hotels WHERE approval_status = "pending"');
        return $this->db->single()->total;
    }

    /**
     * Lấy bookings của owner (hotel có owner_id)
     */
    public function getOwnerBookings($ownerId, $page = 1, $limit = 20, $ownerApprovalStatus = null) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT hb.*, h.name as hotel_name, h.image as hotel_image, h.address as hotel_address, h.stars,
                       hr.name as room_name, hr.price as room_price,
                       u.name as user_name, u.email as user_email, u.phone as user_phone
                FROM hotel_bookings hb
                LEFT JOIN hotels h ON hb.hotel_id = h.id
                LEFT JOIN hotel_rooms hr ON hb.room_id = hr.id
                LEFT JOIN users u ON hb.user_id = u.id
                WHERE h.owner_id = :owner_id';
        
        $params = [':owner_id' => $ownerId];
        
        if ($ownerApprovalStatus !== null) {
            $sql .= ' AND hb.owner_approval_status = :owner_approval_status';
            $params[':owner_approval_status'] = $ownerApprovalStatus;
        }
        
        $sql .= ' ORDER BY hb.created_at DESC LIMIT :limit OFFSET :offset';
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm bookings của owner
     */
    public function countOwnerBookings($ownerId, $ownerApprovalStatus = null) {
        $sql = 'SELECT COUNT(*) as total
                FROM hotel_bookings hb
                LEFT JOIN hotels h ON hb.hotel_id = h.id
                WHERE h.owner_id = :owner_id';
        
        $params = [':owner_id' => $ownerId];
        
        if ($ownerApprovalStatus !== null) {
            $sql .= ' AND hb.owner_approval_status = :owner_approval_status';
            $params[':owner_approval_status'] = $ownerApprovalStatus;
        }
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        return $this->db->single()->total;
    }

    /**
     * Cập nhật owner approval status
     */
    public function updateOwnerApprovalStatus($id, $status) {
        $this->db->query('UPDATE hotel_bookings SET owner_approval_status = :status, updated_at = NOW() WHERE id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}

