<?php
/**
 * Review Model
 * Xử lý dữ liệu đánh giá
 */

class ReviewModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Lấy tất cả đánh giá
     */
    public function getAllReviews() {
        $this->db->query('SELECT r.*, u.name as user_name, u.avatar as user_avatar, d.name as destination_name 
                         FROM reviews r 
                         LEFT JOIN users u ON r.user_id = u.id 
                         LEFT JOIN destinations d ON r.destination_id = d.id 
                         WHERE r.status = "approved"
                         ORDER BY r.created_at DESC');
        return $this->db->resultSet();
    }

    /**
     * Lấy đánh giá theo ID
     */
    public function getReviewById($id) {
        $this->db->query('SELECT r.*, u.name as user_name, u.avatar as user_avatar, d.name as destination_name 
                         FROM reviews r 
                         LEFT JOIN users u ON r.user_id = u.id 
                         LEFT JOIN destinations d ON r.destination_id = d.id 
                         WHERE r.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Lấy đánh giá theo điểm đến
     */
    public function getReviewsByDestination($destination_id) {
        $this->db->query('SELECT r.*, u.name as user_name, u.avatar as user_avatar 
                         FROM reviews r 
                         LEFT JOIN users u ON r.user_id = u.id 
                         WHERE r.destination_id = :destination_id AND r.status = "approved"
                         ORDER BY r.created_at DESC');
        $this->db->bind(':destination_id', $destination_id);
        return $this->db->resultSet();
    }

    /**
     * Tạo đánh giá mới
     */
    public function createReview($data) {
        $this->db->query('INSERT INTO reviews (user_id, destination_id, rating, title, content, status, created_at) 
                         VALUES (:user_id, :destination_id, :rating, :title, :content, "pending", NOW())');
        
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':destination_id', $data['destination_id']);
        $this->db->bind(':rating', $data['rating']);
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':content', $data['content']);

        return $this->db->execute();
    }

    /**
     * Lấy đánh giá nổi bật
     */
    public function getFeaturedReviews($limit = 6) {
        $this->db->query('SELECT r.*, u.name as user_name, u.avatar as user_avatar, d.name as destination_name 
                         FROM reviews r 
                         LEFT JOIN users u ON r.user_id = u.id 
                         LEFT JOIN destinations d ON r.destination_id = d.id 
                         WHERE r.status = "approved" AND r.featured = 1
                         ORDER BY r.created_at DESC 
                         LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}

