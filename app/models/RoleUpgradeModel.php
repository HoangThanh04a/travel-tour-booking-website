<?php
/**
 * Role Upgrade Model
 * Xử lý yêu cầu nâng cấp role
 */

class RoleUpgradeModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Tạo yêu cầu nâng cấp role
     */
    public function createRequest($userId, $requestedRole, $reason = null) {
        // Kiểm tra xem user đã có yêu cầu pending chưa
        $existing = $this->getPendingRequestByUserId($userId);
        if ($existing) {
            return false; // Đã có yêu cầu đang chờ duyệt
        }

        // Lấy role hiện tại của user
        $this->db->query('SELECT role FROM users WHERE id = :user_id');
        $this->db->bind(':user_id', $userId);
        $user = $this->db->single();
        $previousRole = $user ? $user->role : 'user';

        $this->db->query('INSERT INTO role_upgrade_requests (user_id, requested_role, previous_role, reason, status) 
                         VALUES (:user_id, :requested_role, :previous_role, :reason, :status)');
        
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':requested_role', $requestedRole);
        $this->db->bind(':previous_role', $previousRole);
        $this->db->bind(':reason', $reason);
        $this->db->bind(':status', 'pending');

        return $this->db->execute();
    }

    /**
     * Lấy yêu cầu pending của user
     */
    public function getPendingRequestByUserId($userId) {
        $this->db->query('SELECT * FROM role_upgrade_requests 
                         WHERE user_id = :user_id AND status = "pending" 
                         ORDER BY created_at DESC LIMIT 1');
        $this->db->bind(':user_id', $userId);
        return $this->db->single();
    }

    /**
     * Lấy tất cả yêu cầu (cho admin)
     */
    public function getAllRequests($status = null) {
        $sql = 'SELECT r.*, u.name as user_name, u.email as user_email, 
                       a.name as admin_name
                FROM role_upgrade_requests r
                LEFT JOIN users u ON r.user_id = u.id
                LEFT JOIN users a ON r.admin_id = a.id';
        
        if ($status) {
            $sql .= ' WHERE r.status = :status';
        }
        
        $sql .= ' ORDER BY r.created_at DESC';
        
        $this->db->query($sql);
        if ($status) {
            $this->db->bind(':status', $status);
        }
        
        return $this->db->resultSet();
    }

    /**
     * Lấy yêu cầu theo ID
     */
    public function getRequestById($id) {
        $this->db->query('SELECT r.*, u.name as user_name, u.email as user_email, u.role as user_current_role,
                                 a.name as admin_name
                          FROM role_upgrade_requests r
                          LEFT JOIN users u ON r.user_id = u.id
                          LEFT JOIN users a ON r.admin_id = a.id
                          WHERE r.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Duyệt yêu cầu
     */
    public function approveRequest($requestId, $adminId, $adminNote = null) {
        // Lấy thông tin yêu cầu
        $request = $this->getRequestById($requestId);
        if (!$request || $request->status !== 'pending') {
            return false;
        }

        // Cập nhật role của user
        $this->db->query('UPDATE users SET role = :role WHERE id = :user_id');
        $this->db->bind(':role', $request->requested_role);
        $this->db->bind(':user_id', $request->user_id);
        $userUpdated = $this->db->execute();

        if (!$userUpdated) {
            return false;
        }

        // Cập nhật trạng thái yêu cầu
        $this->db->query('UPDATE role_upgrade_requests 
                         SET status = "approved", 
                             admin_id = :admin_id, 
                             admin_note = :admin_note,
                             reviewed_at = NOW()
                         WHERE id = :id');
        $this->db->bind(':id', $requestId);
        $this->db->bind(':admin_id', $adminId);
        $this->db->bind(':admin_note', $adminNote);

        return $this->db->execute();
    }

    /**
     * Từ chối yêu cầu
     */
    public function rejectRequest($requestId, $adminId, $adminNote = null) {
        $this->db->query('UPDATE role_upgrade_requests 
                         SET status = "rejected", 
                             admin_id = :admin_id, 
                             admin_note = :admin_note,
                             reviewed_at = NOW()
                         WHERE id = :id AND status = "pending"');
        $this->db->bind(':id', $requestId);
        $this->db->bind(':admin_id', $adminId);
        $this->db->bind(':admin_note', $adminNote);

        return $this->db->execute();
    }

    /**
     * Đếm số yêu cầu pending
     */
    public function countPendingRequests() {
        $this->db->query('SELECT COUNT(*) as total FROM role_upgrade_requests WHERE status = "pending"');
        $result = $this->db->single();
        return $result ? $result->total : 0;
    }
}

