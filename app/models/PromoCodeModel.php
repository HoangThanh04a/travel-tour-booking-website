<?php
/**
 * Promo Code Model
 * Quản lý mã giảm giá
 */

class PromoCodeModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Lấy tất cả mã giảm giá
     */
    public function getAll($page = 1, $limit = 20, $filters = []) {
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT * FROM promo_codes WHERE 1=1';
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= ' AND status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $sql .= ' AND (code LIKE :search OR name LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $sql .= ' ORDER BY created_at DESC LIMIT :limit OFFSET :offset';

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm tổng số mã giảm giá
     */
    public function count($filters = []) {
        $sql = 'SELECT COUNT(*) as total FROM promo_codes WHERE 1=1';
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= ' AND status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $sql .= ' AND (code LIKE :search OR name LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        return $this->db->single()->total;
    }

    /**
     * Lấy mã giảm giá theo ID
     */
    public function getById($id) {
        $this->db->query('SELECT * FROM promo_codes WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Lấy mã giảm giá theo code
     */
    public function getByCode($code) {
        $this->db->query('SELECT * FROM promo_codes WHERE code = :code');
        $this->db->bind(':code', strtoupper(trim($code)));
        return $this->db->single();
    }

    /**
     * Kiểm tra và validate mã giảm giá
     */
    public function validateCode($code, $userId, $bookingType, $orderAmount) {
        $promoCode = $this->getByCode($code);
        
        if (!$promoCode) {
            return ['valid' => false, 'message' => 'Mã giảm giá không tồn tại'];
        }

        // Kiểm tra trạng thái
        if ($promoCode->status !== 'active') {
            return ['valid' => false, 'message' => 'Mã giảm giá không còn hiệu lực'];
        }

        // Kiểm tra ngày hiệu lực
        $now = date('Y-m-d H:i:s');
        if ($now < $promoCode->start_date) {
            return ['valid' => false, 'message' => 'Mã giảm giá chưa có hiệu lực'];
        }
        if ($now > $promoCode->end_date) {
            return ['valid' => false, 'message' => 'Mã giảm giá đã hết hạn'];
        }

        // Kiểm tra loại áp dụng
        if ($promoCode->applicable_type !== 'both' && $promoCode->applicable_type !== $bookingType) {
            return ['valid' => false, 'message' => 'Mã giảm giá không áp dụng cho loại đơn hàng này'];
        }

        // Kiểm tra đơn hàng tối thiểu
        if ($orderAmount < $promoCode->min_order_amount) {
            return ['valid' => false, 'message' => 'Đơn hàng tối thiểu ' . number_format($promoCode->min_order_amount) . ' VND để sử dụng mã này'];
        }

        // Kiểm tra số lần sử dụng tối đa
        if ($promoCode->usage_limit !== null && $promoCode->used_count >= $promoCode->usage_limit) {
            return ['valid' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng'];
        }

        // Kiểm tra số lần user đã sử dụng
        if ($promoCode->user_limit !== null && $userId) {
            try {
                $userUsageCount = $this->getUserUsageCount($promoCode->id, $userId);
                if ($userUsageCount >= $promoCode->user_limit) {
                    return ['valid' => false, 'message' => 'Bạn đã sử dụng hết lượt mã giảm giá này'];
                }
            } catch (Exception $e) {
                // Nếu có lỗi khi đếm, log và bỏ qua check này (cho phép sử dụng)
                error_log('Error checking user usage count: ' . $e->getMessage());
            }
        }

        return [
            'valid' => true,
            'promo_code' => $promoCode,
            'message' => 'Mã giảm giá hợp lệ'
        ];
    }

    /**
     * Tính số tiền giảm giá
     */
    public function calculateDiscount($promoCode, $orderAmount) {
        if ($promoCode->discount_type === 'percentage') {
            $discount = ($orderAmount * $promoCode->discount_value) / 100;
            // Áp dụng giảm giá tối đa nếu có
            if ($promoCode->max_discount_amount !== null && $discount > $promoCode->max_discount_amount) {
                $discount = $promoCode->max_discount_amount;
            }
        } else {
            // Fixed amount
            $discount = $promoCode->discount_value;
            // Không được vượt quá tổng đơn hàng
            if ($discount > $orderAmount) {
                $discount = $orderAmount;
            }
        }

        return round($discount, 2);
    }

    /**
     * Đếm số lần user đã sử dụng mã
     */
    public function getUserUsageCount($promoCodeId, $userId) {
        if (empty($promoCodeId) || empty($userId)) {
            return 0;
        }
        
        try {
            $this->db->query('SELECT COUNT(*) as count FROM promo_code_usage 
                             WHERE promo_code_id = :promo_code_id AND user_id = :user_id');
            $this->db->bind(':promo_code_id', $promoCodeId);
            $this->db->bind(':user_id', $userId);
            $result = $this->db->single();
            return $result ? (int)$result->count : 0;
        } catch (Exception $e) {
            error_log('Error in getUserUsageCount: ' . $e->getMessage());
            return 0; // Trả về 0 nếu có lỗi để không chặn user
        }
    }

    /**
     * Tạo mã giảm giá mới
     */
    public function create($data) {
        $sql = 'INSERT INTO promo_codes 
                (code, name, description, discount_type, discount_value, min_order_amount, 
                 max_discount_amount, applicable_type, usage_limit, user_limit, start_date, end_date, status) 
                VALUES 
                (:code, :name, :description, :discount_type, :discount_value, :min_order_amount,
                 :max_discount_amount, :applicable_type, :usage_limit, :user_limit, :start_date, :end_date, :status)';
        
        $this->db->query($sql);
        $this->db->bind(':code', strtoupper(trim($data['code'])));
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description'] ?? null);
        $this->db->bind(':discount_type', $data['discount_type']);
        $this->db->bind(':discount_value', $data['discount_value']);
        $this->db->bind(':min_order_amount', $data['min_order_amount'] ?? 0);
        $this->db->bind(':max_discount_amount', $data['max_discount_amount'] ?? null);
        $this->db->bind(':applicable_type', $data['applicable_type'] ?? 'both');
        $this->db->bind(':usage_limit', $data['usage_limit'] ?? null);
        $this->db->bind(':user_limit', $data['user_limit'] ?? null);
        $this->db->bind(':start_date', $data['start_date']);
        $this->db->bind(':end_date', $data['end_date']);
        $this->db->bind(':status', $data['status'] ?? 'active');

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Cập nhật mã giảm giá
     */
    public function update($id, $data) {
        $sql = 'UPDATE promo_codes SET 
                code = :code, name = :name, description = :description, 
                discount_type = :discount_type, discount_value = :discount_value,
                min_order_amount = :min_order_amount, max_discount_amount = :max_discount_amount,
                applicable_type = :applicable_type, usage_limit = :usage_limit,
                user_limit = :user_limit, start_date = :start_date, end_date = :end_date,
                status = :status, updated_at = NOW()
                WHERE id = :id';
        
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        $this->db->bind(':code', strtoupper(trim($data['code'])));
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description'] ?? null);
        $this->db->bind(':discount_type', $data['discount_type']);
        $this->db->bind(':discount_value', $data['discount_value']);
        $this->db->bind(':min_order_amount', $data['min_order_amount'] ?? 0);
        $this->db->bind(':max_discount_amount', $data['max_discount_amount'] ?? null);
        $this->db->bind(':applicable_type', $data['applicable_type'] ?? 'both');
        $this->db->bind(':usage_limit', $data['usage_limit'] ?? null);
        $this->db->bind(':user_limit', $data['user_limit'] ?? null);
        $this->db->bind(':start_date', $data['start_date']);
        $this->db->bind(':end_date', $data['end_date']);
        $this->db->bind(':status', $data['status'] ?? 'active');

        return $this->db->execute();
    }

    /**
     * Cập nhật trạng thái mã giảm giá
     */
    public function updateStatus($id, $status) {
        $this->db->query('UPDATE promo_codes SET status = :status, updated_at = NOW() WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }

    /**
     * Toggle trạng thái mã giảm giá (active <-> inactive)
     */
    public function toggleStatus($id) {
        $promoCode = $this->getById($id);
        if (!$promoCode) {
            return false;
        }
        
        $newStatus = $promoCode->status === 'active' ? 'inactive' : 'active';
        return $this->updateStatus($id, $newStatus);
    }

    /**
     * Xóa mã giảm giá
     */
    public function delete($id) {
        $this->db->query('DELETE FROM promo_codes WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Lấy danh sách mã giảm giá có thể sử dụng
     * @param string $bookingType Loại booking: 'tour', 'hotel', hoặc 'both'
     * @param float $orderAmount Số tiền đơn hàng
     * @param int|null $userId ID của user (để kiểm tra user_limit)
     * @return array Danh sách mã giảm giá có thể sử dụng
     */
    public function getAvailablePromoCodes($bookingType, $orderAmount, $userId = null) {
        $now = date('Y-m-d H:i:s');
        
        // Lấy tất cả mã giảm giá active và trong thời gian hiệu lực
        $sql = 'SELECT * FROM promo_codes 
                WHERE status = :status 
                AND start_date <= :now 
                AND end_date >= :now
                AND (applicable_type = :both_type OR applicable_type = :booking_type)
                AND min_order_amount <= :order_amount
                ORDER BY discount_value DESC, created_at DESC';
        
        $this->db->query($sql);
        $this->db->bind(':status', 'active');
        $this->db->bind(':now', $now);
        $this->db->bind(':both_type', 'both');
        $this->db->bind(':booking_type', $bookingType);
        $this->db->bind(':order_amount', $orderAmount);
        
        $allPromoCodes = $this->db->resultSet();
        
        // Lọc các mã có thể sử dụng dựa trên usage_limit và user_limit
        $availablePromoCodes = [];
        
        foreach ($allPromoCodes as $promoCode) {
            // Kiểm tra usage_limit
            if ($promoCode->usage_limit !== null && $promoCode->used_count >= $promoCode->usage_limit) {
                continue; // Đã hết lượt sử dụng
            }
            
            // Kiểm tra user_limit
            if ($promoCode->user_limit !== null && $userId) {
                $userUsageCount = $this->getUserUsageCount($promoCode->id, $userId);
                if ($userUsageCount >= $promoCode->user_limit) {
                    continue; // User đã dùng hết lượt
                }
            }
            
            // Thêm vào danh sách có thể sử dụng
            $availablePromoCodes[] = $promoCode;
        }
        
        return $availablePromoCodes;
    }

    /**
     * Ghi lại việc sử dụng mã giảm giá
     */
    public function recordUsage($promoCodeId, $userId, $bookingId, $bookingType, $discountAmount, $originalAmount, $finalAmount) {
        $sql = 'INSERT INTO promo_code_usage 
                (promo_code_id, user_id, booking_id, booking_type, discount_amount, original_amount, final_amount) 
                VALUES 
                (:promo_code_id, :user_id, :booking_id, :booking_type, :discount_amount, :original_amount, :final_amount)';
        
        $this->db->query($sql);
        $this->db->bind(':promo_code_id', $promoCodeId);
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':booking_id', $bookingId);
        $this->db->bind(':booking_type', $bookingType);
        $this->db->bind(':discount_amount', $discountAmount);
        $this->db->bind(':original_amount', $originalAmount);
        $this->db->bind(':final_amount', $finalAmount);

        if ($this->db->execute()) {
            // Cập nhật số lần đã sử dụng
            $this->db->query('UPDATE promo_codes SET used_count = used_count + 1 WHERE id = :id');
            $this->db->bind(':id', $promoCodeId);
            $this->db->execute();
            
            return true;
        }
        return false;
    }
}

