<?php
/**
 * Admin Model
 * Xử lý dữ liệu quản lý admin
 */

class AdminModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Lấy tất cả users với phân trang
     */
    public function getAllUsers($page = 1, $perPage = 20, $role = '', $status = '') {
        $offset = ($page - 1) * $perPage;
        
        $where = [];
        $params = [];
        
        if (!empty($role)) {
            $where[] = 'role = :role';
            $params[':role'] = $role;
        }
        
        if (!empty($status)) {
            $where[] = 'status = :status';
            $params[':status'] = $status;
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $this->db->query('SELECT * FROM users ' . $whereClause . ' ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
        
        if (!empty($params)) {
            foreach ($params as $key => $value) {
                $this->db->bind($key, $value);
            }
        }
        
        $this->db->bind(':limit', $perPage, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm tổng số users
     */
    public function countUsers($role = '', $status = '') {
        $where = [];
        $params = [];
        
        if (!empty($role)) {
            $where[] = 'role = :role';
            $params[':role'] = $role;
        }
        
        if (!empty($status)) {
            $where[] = 'status = :status';
            $params[':status'] = $status;
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $this->db->query('SELECT COUNT(*) as total FROM users ' . $whereClause);
        
        if (!empty($params)) {
            foreach ($params as $key => $value) {
                $this->db->bind($key, $value);
            }
        }
        
        $result = $this->db->single();
        return $result ? $result->total : 0;
    }

    /**
     * Tạo user mới (admin tạo)
     */
    public function createUser($data) {
        $this->db->query('INSERT INTO users (name, email, password, phone, address, role, status, created_at) 
                         VALUES (:name, :email, :password, :phone, :address, :role, :status, NOW())');
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->bind(':phone', $data['phone'] ?? null);
        $this->db->bind(':address', $data['address'] ?? null);
        $this->db->bind(':role', $data['role'] ?? 'user');
        $this->db->bind(':status', $data['status'] ?? 'active');

        return $this->db->execute();
    }

    /**
     * Cập nhật trạng thái user (active/inactive)
     */
    public function updateUserStatus($id, $status) {
        $this->db->query('UPDATE users SET status = :status WHERE id = :id');
        
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);

        return $this->db->execute();
    }

    /**
     * Cập nhật role của user
     */
    public function updateUserRole($id, $role) {
        $this->db->query('UPDATE users SET role = :role WHERE id = :id');
        
        $this->db->bind(':id', $id);
        $this->db->bind(':role', $role);

        return $this->db->execute();
    }

    /**
     * Xóa user
     */
    public function deleteUser($id) {
        // Không cho phép xóa chính mình
        if ($id == $_SESSION['user_id']) {
            return false;
        }
        
        $this->db->query('DELETE FROM users WHERE id = :id');
        $this->db->bind(':id', $id);

        return $this->db->execute();
    }

    /**
     * Lấy thống kê tổng quan
     */
    public function getDashboardStats() {
        $stats = [];
        
        // Tổng số users
        $this->db->query('SELECT COUNT(*) as total FROM users');
        $stats['total_users'] = $this->db->single()->total;
        
        // Users theo role
        $stats['users_by_role'] = ['user' => 0, 'admin' => 0, 'guide' => 0];
        $this->db->query('SELECT role, COUNT(*) as count FROM users GROUP BY role');
        $roleStats = $this->db->resultSet();
        foreach ($roleStats as $stat) {
            $stats['users_by_role'][$stat->role] = $stat->count;
        }
        
        // Users theo status
        $stats['users_by_status'] = ['active' => 0, 'inactive' => 0];
        $this->db->query('SELECT status, COUNT(*) as count FROM users GROUP BY status');
        $statusStats = $this->db->resultSet();
        foreach ($statusStats as $stat) {
            $stats['users_by_status'][$stat->status] = $stat->count;
        }
        
        // Users mới trong tháng này
        $this->db->query('SELECT COUNT(*) as total FROM users WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())');
        $stats['new_users_this_month'] = $this->db->single()->total;
        
        // Lấy 5 users gần đây
        $this->db->query('SELECT * FROM users ORDER BY created_at DESC LIMIT 5');
        $stats['users'] = $this->db->resultSet();
        
        return $stats;
    }

    /**
     * Tìm user theo ID
     */
    public function getUserById($id) {
        $this->db->query('SELECT * FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Lấy tất cả users để export (không phân trang, áp dụng filters)
     */
    public function getAllUsersForExport($role = '', $status = '') {
        $where = [];
        $params = [];
        
        if (!empty($role)) {
            $where[] = 'role = :role';
            $params[':role'] = $role;
        }
        
        if (!empty($status)) {
            $where[] = 'status = :status';
            $params[':status'] = $status;
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $this->db->query('SELECT * FROM users ' . $whereClause . ' ORDER BY created_at DESC');
        
        if (!empty($params)) {
            foreach ($params as $key => $value) {
                $this->db->bind($key, $value);
            }
        }
        
        return $this->db->resultSet();
    }
}

