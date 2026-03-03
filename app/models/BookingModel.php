<?php
/**
 * Booking Model
 * Xử lý dữ liệu đặt tour và hotel
 */

class BookingModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Lấy tất cả tour bookings với pagination
     */
    public function getAllTourBookings($page = 1, $limit = 20, $filters = []) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT tb.*, t.name as tour_name, t.price as tour_price, t.guide_id,
                       u.name as user_name, u.email as user_email,
                       guide.name as guide_name
                FROM tour_bookings tb
                LEFT JOIN tours t ON tb.tour_id = t.id
                LEFT JOIN users u ON tb.user_id = u.id
                LEFT JOIN users guide ON t.guide_id = guide.id
                WHERE 1=1';
        
        $params = [];

        // Filter theo status
        if (!empty($filters['status'])) {
            $sql .= ' AND tb.booking_status = :status';
            $params[':status'] = $filters['status'];
        }

        // Filter theo payment status
        if (!empty($filters['payment_status'])) {
            $sql .= ' AND tb.payment_status = :payment_status';
            $params[':payment_status'] = $filters['payment_status'];
        }

        // Tìm kiếm
        if (!empty($filters['search'])) {
            $sql .= ' AND (tb.name LIKE :search OR tb.email LIKE :search OR tb.phone LIKE :search OR t.name LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $sql .= ' ORDER BY tb.created_at DESC LIMIT :limit OFFSET :offset';

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm tổng số tour bookings
     */
    public function countTourBookings($filters = []) {
        $sql = 'SELECT COUNT(*) as total
                FROM tour_bookings tb
                LEFT JOIN tours t ON tb.tour_id = t.id
                WHERE 1=1';
        
        $params = [];

        // Filter theo status
        if (!empty($filters['status'])) {
            $sql .= ' AND tb.booking_status = :status';
            $params[':status'] = $filters['status'];
        }

        // Filter theo payment status
        if (!empty($filters['payment_status'])) {
            $sql .= ' AND tb.payment_status = :payment_status';
            $params[':payment_status'] = $filters['payment_status'];
        }

        // Tìm kiếm
        if (!empty($filters['search'])) {
            $sql .= ' AND (tb.name LIKE :search OR tb.email LIKE :search OR tb.phone LIKE :search OR t.name LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        return $this->db->single()->total;
    }

    /**
     * Tính tổng số tiền của tour bookings theo bộ lọc
     */
    public function sumTourBookingAmounts($filters = []) {
        $sql = 'SELECT COALESCE(SUM(tb.total_price), 0) AS total_amount
                FROM tour_bookings tb
                LEFT JOIN tours t ON tb.tour_id = t.id
                WHERE 1=1';

        $params = [];

        if (!empty($filters['status'])) {
            $sql .= ' AND tb.booking_status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['payment_status'])) {
            $sql .= ' AND tb.payment_status = :payment_status';
            $params[':payment_status'] = $filters['payment_status'];
        }

        if (!empty($filters['search'])) {
            $sql .= ' AND (tb.name LIKE :search OR tb.email LIKE :search OR tb.phone LIKE :search OR t.name LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        $result = $this->db->single();
        return (float)($result->total_amount ?? 0);
    }

    /**
     * Lấy thống kê payment status của tour bookings
     */
    public function getTourPaymentBreakdown($filters = []) {
        $sql = 'SELECT tb.payment_status, COUNT(*) AS total_count, COALESCE(SUM(tb.total_price), 0) AS total_amount
                FROM tour_bookings tb
                LEFT JOIN tours t ON tb.tour_id = t.id
                WHERE 1=1';

        $params = [];

        if (!empty($filters['status'])) {
            $sql .= ' AND tb.booking_status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['payment_status'])) {
            $sql .= ' AND tb.payment_status = :payment_status';
            $params[':payment_status'] = $filters['payment_status'];
        }

        if (!empty($filters['search'])) {
            $sql .= ' AND (tb.name LIKE :search OR tb.email LIKE :search OR tb.phone LIKE :search OR t.name LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $sql .= ' GROUP BY tb.payment_status';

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
     * Lấy tất cả tour bookings để xuất Excel (không phân trang)
     */
    public function getAllTourBookingsForExport($filters = []) {
        $sql = 'SELECT tb.*, t.name as tour_name, t.price as tour_price, t.guide_id,
                       u.name as user_name, u.email as user_email,
                       guide.name as guide_name
                FROM tour_bookings tb
                LEFT JOIN tours t ON tb.tour_id = t.id
                LEFT JOIN users u ON tb.user_id = u.id
                LEFT JOIN users guide ON t.guide_id = guide.id
                WHERE 1=1';

        $params = [];

        if (!empty($filters['status'])) {
            $sql .= ' AND tb.booking_status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['payment_status'])) {
            $sql .= ' AND tb.payment_status = :payment_status';
            $params[':payment_status'] = $filters['payment_status'];
        }

        if (!empty($filters['search'])) {
            $sql .= ' AND (tb.name LIKE :search OR tb.email LIKE :search OR tb.phone LIKE :search OR t.name LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $sql .= ' ORDER BY tb.created_at DESC';

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->resultSet();
    }

    /**
     * Lấy booking theo ID
     */
    public function getTourBookingById($id) {
        $this->db->query('SELECT tb.*, t.name as tour_name, t.price as tour_price, t.guide_id,
                                 u.name as user_name, u.email as user_email
                          FROM tour_bookings tb
                          LEFT JOIN tours t ON tb.tour_id = t.id
                          LEFT JOIN users u ON tb.user_id = u.id
                          WHERE tb.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Cập nhật booking status
     */
    public function updateBookingStatus($id, $status) {
        $this->db->query('UPDATE tour_bookings SET booking_status = :status, updated_at = NOW() WHERE id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
    
    /**
     * Cập nhật guide approval status
     */
    public function updateGuideApprovalStatus($id, $status) {
        $this->db->query('UPDATE tour_bookings SET guide_approval_status = :status, updated_at = NOW() WHERE id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
    
    /**
     * Lấy bookings của guide (tour có guide_id)
     */
    public function getGuideBookings($guideId, $page = 1, $limit = 20, $guideApprovalStatus = null) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT tb.*, t.name as tour_name, t.price as tour_price, t.image as tour_image,
                       t.duration, t.departure_location, u.name as user_name, u.email as user_email
                FROM tour_bookings tb
                LEFT JOIN tours t ON tb.tour_id = t.id
                LEFT JOIN users u ON tb.user_id = u.id
                WHERE t.guide_id = :guide_id';
        
        $params = [':guide_id' => $guideId];
        
        if ($guideApprovalStatus !== null) {
            $sql .= ' AND tb.guide_approval_status = :guide_approval_status';
            $params[':guide_approval_status'] = $guideApprovalStatus;
        }
        
        $sql .= ' ORDER BY tb.created_at DESC LIMIT :limit OFFSET :offset';
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }
    
    /**
     * Đếm bookings của guide
     */
    public function countGuideBookings($guideId, $guideApprovalStatus = null) {
        $sql = 'SELECT COUNT(*) as total
                FROM tour_bookings tb
                LEFT JOIN tours t ON tb.tour_id = t.id
                WHERE t.guide_id = :guide_id';
        
        $params = [':guide_id' => $guideId];
        
        if ($guideApprovalStatus !== null) {
            $sql .= ' AND tb.guide_approval_status = :guide_approval_status';
            $params[':guide_approval_status'] = $guideApprovalStatus;
        }
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        return $this->db->single()->total;
    }

    /**
     * Cập nhật payment status
     */
    public function updatePaymentStatus($id, $status) {
        $this->db->query('UPDATE tour_bookings SET payment_status = :status, updated_at = NOW() WHERE id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Cập nhật lý do hủy tour
     */
    public function updateCancellationReason($id, $reason) {
        $this->db->query('UPDATE tour_bookings SET message = :reason, updated_at = NOW() WHERE id = :id');
        $this->db->bind(':reason', $reason);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Xóa booking
     */
    public function deleteBooking($id) {
        $this->db->query('DELETE FROM tour_bookings WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Lấy bookings của user cụ thể
     */
    public function getUserBookings($userId, $page = 1, $limit = 20, $status = null) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT tb.*, t.name as tour_name, t.price as tour_price, t.image as tour_image, 
                       t.duration, t.departure_location
                FROM tour_bookings tb
                LEFT JOIN tours t ON tb.tour_id = t.id
                WHERE tb.user_id = :user_id';
        
        $params = [':user_id' => $userId];
        
        // Filter theo status nếu có
        if (!empty($status)) {
            $sql .= ' AND tb.booking_status = :status';
            $params[':status'] = $status;
        }
        
        $sql .= ' ORDER BY tb.created_at DESC LIMIT :limit OFFSET :offset';
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm tổng số bookings của user
     */
    public function countUserBookings($userId, $status = null) {
        $sql = 'SELECT COUNT(*) as total
                FROM tour_bookings tb
                WHERE tb.user_id = :user_id';
        
        $params = [':user_id' => $userId];
        
        if (!empty($status)) {
            $sql .= ' AND tb.booking_status = :status';
            $params[':status'] = $status;
        }
        
        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        return $this->db->single()->total;
    }

    /**
     * Kiểm tra user có tour booking chưa hoàn thành không
     * Booking chưa hoàn thành: status không phải 'cancelled' hoặc 'completed'
     */
    public function hasIncompleteTourBooking($userId) {
        if (empty($userId)) {
            return false;
        }
        
        // Chỉ kiểm tra các booking ở trạng thái pending hoặc confirmed (chưa completed)
        $sql = 'SELECT COUNT(*) as total
                FROM tour_bookings tb
                WHERE tb.user_id = :user_id
                  AND tb.booking_status IN ("pending", "confirmed")';
        
        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        
        $result = $this->db->single();
        return (int)($result->total ?? 0) > 0;
    }

    /**
     * Lấy tour booking chưa hoàn thành gần nhất của user
     */
    public function getLatestIncompleteTourBooking($userId) {
        if (empty($userId)) {
            return null;
        }
        
        // Chỉ lấy các booking ở trạng thái pending hoặc confirmed (chưa completed)
        $sql = 'SELECT tb.*, t.name as tour_name, t.image as tour_image
                FROM tour_bookings tb
                LEFT JOIN tours t ON tb.tour_id = t.id
                WHERE tb.user_id = :user_id
                  AND tb.booking_status IN ("pending", "confirmed")
                ORDER BY tb.created_at DESC
                LIMIT 1';
        
        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        
        return $this->db->single();
    }

    /**
     * Lấy danh sách tours mà user đã hoàn thành
     * Tour hoàn thành: booking_status = 'completed' hoặc tour_date đã qua và booking_status = 'confirmed'
     */
    public function getUserCompletedTours($userId) {
        if (empty($userId)) {
            return [];
        }
        
        $sql = 'SELECT tb.*, t.name as tour_name, t.destination_id, t.image as tour_image, t.duration
                FROM tour_bookings tb
                INNER JOIN tours t ON tb.tour_id = t.id
                WHERE tb.user_id = :user_id
                AND (
                    tb.booking_status = "completed"
                    OR (tb.booking_status = "confirmed" AND tb.tour_date < CURDATE())
                )
                ORDER BY tb.tour_date DESC';
        
        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm tổng số chỗ đã được đặt (người lớn + trẻ em) của một tour
     * Chỉ tính các booking đã được xác nhận
     */
    public function getTourBookedCount($tourId) {
        $sql = 'SELECT 
                    COALESCE(SUM(tb.adults + tb.children), 0) AS total_people
                FROM tour_bookings tb
                WHERE tb.tour_id = :tour_id
                  AND tb.booking_status = "confirmed"';
        
        $this->db->query($sql);
        $this->db->bind(':tour_id', $tourId);
        
        $result = $this->db->single();
        return (int)($result->total_people ?? 0);
    }

    /**
     * Kiểm tra xem user đã đặt tour này chưa (duplicate booking)
     * Trả về true nếu đã đặt (và booking chưa bị cancelled)
     */
    public function hasExistingBooking($userId, $tourId, $tourDate) {
        if (empty($userId)) {
            return false; // Không có user_id thì không kiểm tra
        }

        $sql = 'SELECT COUNT(*) as count
                FROM tour_bookings tb
                WHERE tb.user_id = :user_id
                  AND tb.tour_id = :tour_id
                  AND tb.tour_date = :tour_date
                  AND tb.booking_status != "cancelled"';
        
        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':tour_id', $tourId);
        $this->db->bind(':tour_date', $tourDate);
        
        $result = $this->db->single();
        return (int)($result->count ?? 0) > 0;
    }

    /**
     * Parse duration string để tính số ngày
     * Ví dụ: "2 ngày 1 đêm" => 2, "3 ngày 2 đêm" => 3, "1 ngày" => 1
     */
    private function parseDurationDays($duration) {
        if (empty($duration)) {
            return 1; // Mặc định 1 ngày
        }

        // Tìm số đầu tiên trong chuỗi duration
        if (preg_match('/(\d+)\s*ngày/', $duration, $matches)) {
            return (int)$matches[1];
        }
        
        // Nếu không tìm thấy, mặc định 1 ngày
        return 1;
    }

    /**
     * Tính ngày kết thúc tour dựa trên ngày bắt đầu và duration
     */
    private function calculateEndDate($startDate, $duration) {
        $days = $this->parseDurationDays($duration);
        $start = new DateTime($startDate);
        $start->modify('+' . ($days - 1) . ' days'); // Trừ 1 vì ngày bắt đầu đã tính
        return $start->format('Y-m-d');
    }

    /**
     * Kiểm tra conflict thời gian giữa các tour bookings
     * Trả về true nếu có conflict (đã có tour trong khoảng thời gian này)
     */
    public function hasTimeConflict($userId, $newTourDate, $newTourDuration) {
        if (empty($userId)) {
            return false; // Không có user_id thì không kiểm tra
        }

        // Tính ngày kết thúc của tour mới
        $newEndDate = $this->calculateEndDate($newTourDate, $newTourDuration);
        
        // Lấy tất cả bookings của user (trừ cancelled)
        $sql = 'SELECT tb.tour_date, t.duration
                FROM tour_bookings tb
                LEFT JOIN tours t ON tb.tour_id = t.id
                WHERE tb.user_id = :user_id
                  AND tb.booking_status != "cancelled"
                  AND t.duration IS NOT NULL';
        
        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        $existingBookings = $this->db->resultSet();

        // Kiểm tra conflict với từng booking hiện có
        foreach ($existingBookings as $booking) {
            $existingStartDate = $booking->tour_date;
            $existingEndDate = $this->calculateEndDate($existingStartDate, $booking->duration);
            
            // Kiểm tra overlap: 
            // - Tour mới bắt đầu trước khi tour cũ kết thúc VÀ tour mới kết thúc sau khi tour cũ bắt đầu
            // Lưu ý: Nếu tour A kết thúc vào ngày X và tour B bắt đầu vào ngày X, thì không conflict
            if (($newTourDate < $existingEndDate && $newEndDate > $existingStartDate)) {
                return true; // Có conflict
            }
        }

        return false; // Không có conflict
    }

    /**
     * Cập nhật tour booking với mã giảm giá
     */
    public function updateTourBookingWithPromo($id, $promoCodeId, $originalPrice, $discountAmount, $finalPrice) {
        $this->db->query('UPDATE tour_bookings 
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
}

