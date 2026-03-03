<?php
/**
 * Review Model
 * Xử lý các thao tác với reviews/đánh giá
 */

class Review {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Lấy tất cả reviews của một destination (chỉ reviews chính, không phải replies)
     */
    public function getReviewsByDestination($destinationId, $page = 1, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT r.*, u.name as user_name, u.avatar as user_avatar 
                FROM reviews r 
                LEFT JOIN users u ON r.user_id = u.id 
                WHERE r.destination_id = :destination_id 
                AND r.parent_id IS NULL 
                AND r.status = 'approved'
                ORDER BY r.created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $this->db->query($sql);
        $this->db->bind(':destination_id', $destinationId);
        $this->db->bind(':limit', $perPage, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm số reviews của một destination
     */
    public function countReviewsByDestination($destinationId) {
        $sql = "SELECT COUNT(*) as total 
                FROM reviews 
                WHERE destination_id = :destination_id 
                AND parent_id IS NULL 
                AND status = 'approved'";
        
        $this->db->query($sql);
        $this->db->bind(':destination_id', $destinationId);
        $result = $this->db->single();
        return $result->total;
    }

    /**
     * Lấy tất cả replies của một review
     */
    public function getRepliesByReview($reviewId) {
        $sql = "SELECT r.*, u.name as user_name, u.avatar as user_avatar 
                FROM reviews r 
                LEFT JOIN users u ON r.user_id = u.id 
                WHERE r.parent_id = :review_id 
                AND r.status = 'approved'
                ORDER BY r.created_at ASC";
        
        $this->db->query($sql);
        $this->db->bind(':review_id', $reviewId);
        
        return $this->db->resultSet();
    }

    /**
     * Lấy review theo ID
     */
    public function getReviewById($id) {
        $sql = "SELECT r.*, u.name as user_name, u.avatar as user_avatar,
                d.name as destination_name, d.slug as destination_slug
                FROM reviews r 
                LEFT JOIN users u ON r.user_id = u.id 
                LEFT JOIN destinations d ON r.destination_id = d.id
                WHERE r.id = :id";
        
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        
        $review = $this->db->single();
        
        // Parse images từ JSON
        if ($review && !empty($review->images)) {
            $review->images = json_decode($review->images, true);
            if (!is_array($review->images)) {
                $review->images = [];
            }
        } else if ($review) {
            $review->images = [];
        }
        
        return $review;
    }

    /**
     * Tạo review mới
     */
    public function createReview($data) {
        $sql = "INSERT INTO reviews (user_id, destination_id, parent_id, rating, title, content, images, status) 
                VALUES (:user_id, :destination_id, :parent_id, :rating, :title, :content, :images, :status)";
        
        $this->db->query($sql);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':destination_id', $data['destination_id'] ?? null);
        $this->db->bind(':parent_id', $data['parent_id'] ?? null);
        $this->db->bind(':rating', $data['rating'] ?? null);
        $this->db->bind(':title', $data['title'] ?? null);
        $this->db->bind(':content', $data['content']);
        $this->db->bind(':images', !empty($data['images']) ? json_encode($data['images']) : null);
        $this->db->bind(':status', $data['status'] ?? 'approved');
        
        if ($this->db->execute()) {
            $reviewId = $this->db->lastInsertId();
            
            // Cập nhật rating trung bình của destination nếu là review chính (không phải reply)
            if (!empty($data['destination_id']) && empty($data['parent_id']) && !empty($data['rating'])) {
                $this->updateDestinationRating($data['destination_id']);
            }
            
            return $reviewId;
        }
        
        return false;
    }
    
    /**
     * Lấy tất cả reviews cho trang community (có phân trang và filter)
     */
    public function getAllReviewsPaginated($page = 1, $perPage = 12, $filter = 'all', $sort = 'latest') {
        $offset = ($page - 1) * $perPage;
        
        $whereClause = "r.parent_id IS NULL AND r.status = 'approved'";
        
        // Filter
        switch ($filter) {
            case 'recent':
                // Mặc định đã là recent (latest)
                break;
            case 'popular':
                $sort = 'popular'; // Override sort
                break;
            case 'highly_rated':
                $whereClause .= " AND r.rating >= 4";
                break;
            case 'with_images':
                $whereClause .= " AND r.images IS NOT NULL AND r.images != '' AND r.images != '[]'";
                break;
        }
        
        // Sort
        $orderBy = "r.created_at DESC";
        switch ($sort) {
            case 'oldest':
                $orderBy = "r.created_at ASC";
                break;
            case 'popular':
                $orderBy = "r.likes DESC, r.comments_count DESC, r.created_at DESC";
                break;
            case 'highly_rated':
                $orderBy = "r.rating DESC, r.created_at DESC";
                break;
            case 'most_liked':
                $orderBy = "r.likes DESC, r.created_at DESC";
                break;
        }
        
        $sql = "SELECT r.*, 
                u.name as user_name, 
                u.avatar as user_avatar,
                d.name as destination_name,
                d.slug as destination_slug,
                (SELECT COUNT(*) FROM review_likes WHERE review_id = r.id) as likes_count,
                (SELECT COUNT(*) FROM reviews WHERE parent_id = r.id AND status = 'approved') as comments_count
                FROM reviews r 
                LEFT JOIN users u ON r.user_id = u.id 
                LEFT JOIN destinations d ON r.destination_id = d.id 
                WHERE $whereClause
                ORDER BY $orderBy
                LIMIT :limit OFFSET :offset";
        
        $this->db->query($sql);
        $this->db->bind(':limit', $perPage, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        $results = $this->db->resultSet();
        
        // Parse images từ JSON
        foreach ($results as $review) {
            if (!empty($review->images)) {
                // Kiểm tra xem đã là array chưa (tránh decode lại)
                if (is_string($review->images)) {
                    $review->images = json_decode($review->images, true);
                }
                if (!is_array($review->images)) {
                    $review->images = [];
                }
            } else {
                $review->images = [];
            }
        }
        
        return $results;
    }
    
    /**
     * Đếm tổng số reviews (cho pagination)
     */
    public function countAllReviews($filter = 'all') {
        $whereClause = "r.parent_id IS NULL AND r.status = 'approved'";
        
        // Filter
        switch ($filter) {
            case 'highly_rated':
                $whereClause .= " AND r.rating >= 4";
                break;
            case 'with_images':
                $whereClause .= " AND r.images IS NOT NULL AND r.images != '' AND r.images != '[]'";
                break;
        }
        
        $sql = "SELECT COUNT(*) as total 
                FROM reviews r 
                WHERE $whereClause";
        
        $this->db->query($sql);
        $result = $this->db->single();
        return $result->total;
    }

    /**
     * Kiểm tra user đã like review chưa
     */
    public function userLikedReview($reviewId, $userId) {
        $sql = "SELECT id FROM review_likes 
                WHERE review_id = :review_id AND user_id = :user_id";
        
        $this->db->query($sql);
        $this->db->bind(':review_id', $reviewId);
        $this->db->bind(':user_id', $userId);
        $result = $this->db->single();
        return $result !== false;
    }

    /**
     * Toggle like review
     */
    public function toggleLike($reviewId, $userId) {
        $liked = $this->userLikedReview($reviewId, $userId);
        
        if ($liked) {
            // Unlike
            $sql = "DELETE FROM review_likes 
                    WHERE review_id = :review_id AND user_id = :user_id";
            $this->db->query($sql);
            $this->db->bind(':review_id', $reviewId);
            $this->db->bind(':user_id', $userId);
            $this->db->execute();
            
            $sql = "UPDATE reviews SET likes = likes - 1 WHERE id = :review_id";
            $this->db->query($sql);
            $this->db->bind(':review_id', $reviewId);
            $this->db->execute();
            
            return ['action' => 'unliked', 'likes' => $this->getLikesCount($reviewId)];
        } else {
            // Like
            $sql = "INSERT INTO review_likes (review_id, user_id) 
                    VALUES (:review_id, :user_id)";
            $this->db->query($sql);
            $this->db->bind(':review_id', $reviewId);
            $this->db->bind(':user_id', $userId);
            $this->db->execute();
            
            $sql = "UPDATE reviews SET likes = likes + 1 WHERE id = :review_id";
            $this->db->query($sql);
            $this->db->bind(':review_id', $reviewId);
            $this->db->execute();
            
            return ['action' => 'liked', 'likes' => $this->getLikesCount($reviewId)];
        }
    }

    /**
     * Lấy số lượng likes của review
     */
    public function getLikesCount($reviewId) {
        $sql = "SELECT COUNT(*) as count FROM review_likes WHERE review_id = :review_id";
        $this->db->query($sql);
        $this->db->bind(':review_id', $reviewId);
        $result = $this->db->single();
        return $result->count;
    }

    /**
     * Lấy danh sách người đã like review
     */
    public function getLikedUsers($reviewId) {
        $sql = "SELECT u.id, u.name, u.email, u.avatar, rl.created_at as liked_at
                FROM review_likes rl
                INNER JOIN users u ON rl.user_id = u.id
                WHERE rl.review_id = :review_id
                ORDER BY rl.created_at DESC";
        
        $this->db->query($sql);
        $this->db->bind(':review_id', $reviewId);
        return $this->db->resultSet();
    }

    /**
     * Cập nhật rating trung bình của destination
     * Rating từ user reviews sẽ ghi đè rating ban đầu từ admin
     * Nếu chưa có user reviews, rating từ admin sẽ được giữ nguyên
     */
    private function updateDestinationRating($destinationId) {
        $sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
                FROM reviews 
                WHERE destination_id = :destination_id 
                AND parent_id IS NULL 
                AND rating IS NOT NULL 
                AND status = 'approved'";
        
        $this->db->query($sql);
        $this->db->bind(':destination_id', $destinationId);
        $result = $this->db->single();
        
        if ($result && $result->avg_rating && $result->total_reviews > 0) {
            // Tính trung bình rating từ user reviews
            $avgRating = round($result->avg_rating, 1);
            $sql = "UPDATE destinations SET rating = :rating WHERE id = :destination_id";
            $this->db->query($sql);
            $this->db->bind(':rating', $avgRating);
            $this->db->bind(':destination_id', $destinationId);
            $this->db->execute();
        }
        // Nếu chưa có reviews, rating từ admin sẽ được giữ nguyên
    }

    /**
     * Kiểm tra user đã review destination này chưa (chỉ review chính, không phải reply)
     */
    public function userReviewedDestination($destinationId, $userId) {
        $sql = "SELECT id FROM reviews 
                WHERE destination_id = :destination_id 
                AND user_id = :user_id 
                AND parent_id IS NULL";
        
        $this->db->query($sql);
        $this->db->bind(':destination_id', $destinationId);
        $this->db->bind(':user_id', $userId);
        $result = $this->db->single();
        return $result !== false;
    }
    
    /**
     * Kiểm tra user đã hoàn thành tour cho destination này chưa
     * User chỉ có thể review nếu đã booking và hoàn thành tour liên quan đến destination
     */
    public function userCompletedTourForDestination($destinationId, $userId) {
        if (empty($destinationId) || empty($userId)) {
            return false;
        }
        
        // Kiểm tra user đã booking tour nào có destination_id này chưa
        // và tour booking đó đã hoàn thành (booking_status = 'completed' hoặc tour_date đã qua)
        $sql = "SELECT COUNT(*) as total
                FROM tour_bookings tb
                INNER JOIN tours t ON tb.tour_id = t.id
                WHERE t.destination_id = :destination_id
                AND tb.user_id = :user_id
                AND (
                    tb.booking_status = 'completed'
                    OR (tb.booking_status = 'confirmed' AND tb.tour_date < CURDATE())
                )";
        
        $this->db->query($sql);
        $this->db->bind(':destination_id', $destinationId);
        $this->db->bind(':user_id', $userId);
        $result = $this->db->single();
        
        return (int)($result->total ?? 0) > 0;
    }
    
    /**
     * Cập nhật review
     */
    public function updateReview($reviewId, $data, $userId) {
        // Kiểm tra quyền (chỉ chủ bài post mới được sửa)
        $review = $this->getReviewById($reviewId);
        if (!$review || $review->user_id != $userId) {
            return false;
        }
        
        $sql = "UPDATE reviews 
                SET rating = :rating, title = :title, content = :content, images = :images, updated_at = NOW()
                WHERE id = :id AND user_id = :user_id";
        
        $this->db->query($sql);
        $this->db->bind(':id', $reviewId);
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':rating', $data['rating'] ?? null);
        $this->db->bind(':title', $data['title'] ?? null);
        $this->db->bind(':content', $data['content']);
        $this->db->bind(':images', !empty($data['images']) ? json_encode($data['images']) : null);
        
        if ($this->db->execute()) {
            // Cập nhật rating trung bình của destination nếu là review chính
            if (!empty($review->destination_id) && empty($review->parent_id) && !empty($data['rating'])) {
                $this->updateDestinationRating($review->destination_id);
            }
            return true;
        }
        
        return false;
    }
    
    /**
     * Xóa review
     */
    public function deleteReview($reviewId, $userId) {
        // Kiểm tra quyền (chỉ chủ bài post mới được xóa)
        $review = $this->getReviewById($reviewId);
        if (!$review || $review->user_id != $userId) {
            return false;
        }
        
        // Nếu là review chính, cần cập nhật rating của destination trước khi xóa
        if (!empty($review->destination_id) && empty($review->parent_id)) {
            // Xóa review
            $sql = "DELETE FROM reviews WHERE id = :id AND user_id = :user_id";
            $this->db->query($sql);
            $this->db->bind(':id', $reviewId);
            $this->db->bind(':user_id', $userId);
            
            if ($this->db->execute()) {
                // Cập nhật lại rating của destination
                $this->updateDestinationRating($review->destination_id);
                return true;
            }
        } else {
            // Xóa reply
            $sql = "DELETE FROM reviews WHERE id = :id AND user_id = :user_id";
            $this->db->query($sql);
            $this->db->bind(':id', $reviewId);
            $this->db->bind(':user_id', $userId);
            return $this->db->execute();
        }
        
        return false;
    }
}

