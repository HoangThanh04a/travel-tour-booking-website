<?php

class ChatModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getDefaultAdminId() {
        $this->db->query('SELECT id FROM users WHERE role = :role ORDER BY id ASC LIMIT 1');
        $this->db->bind(':role', 'admin');
        $admin = $this->db->single();
        return $admin ? (int)$admin->id : null;
    }

    public function getConversation($userId, $adminId, $limit = 50) {
        $this->db->query(
            'SELECT id, sender_id, receiver_id, message, sent_at, is_read 
             FROM chat_messages 
             WHERE (sender_id = :user_id AND receiver_id = :admin_id)
                OR (sender_id = :admin_id AND receiver_id = :user_id)
             ORDER BY id DESC
             LIMIT :limit'
        );
        $this->db->bind(':user_id', $userId, PDO::PARAM_INT);
        $this->db->bind(':admin_id', $adminId, PDO::PARAM_INT);
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $rows = $this->db->resultSet();
        return array_reverse($rows ?? []);
    }

    public function getConversationSince($userId, $adminId, $lastId) {
        $this->db->query(
            'SELECT id, sender_id, receiver_id, message, sent_at, is_read 
             FROM chat_messages
             WHERE id > :last_id AND (
                (sender_id = :user_id AND receiver_id = :admin_id)
                OR (sender_id = :admin_id AND receiver_id = :user_id)
             )
             ORDER BY id ASC'
        );
        $this->db->bind(':last_id', $lastId, PDO::PARAM_INT);
        $this->db->bind(':user_id', $userId, PDO::PARAM_INT);
        $this->db->bind(':admin_id', $adminId, PDO::PARAM_INT);
        return $this->db->resultSet() ?? [];
    }

    public function createMessage($senderId, $receiverId, $message, $imageUrl = null) {
        // Nếu có ảnh, lưu dưới dạng JSON
        if ($imageUrl) {
            $data = [
                'text' => $message,
                'image_url' => $imageUrl
            ];
            $message = json_encode($data);
        }
        
        $this->db->query(
            'INSERT INTO chat_messages (sender_id, receiver_id, message, sent_at, is_read)
             VALUES (:sender_id, :receiver_id, :message, NOW(), 0)'
        );
        $this->db->bind(':sender_id', $senderId, PDO::PARAM_INT);
        $this->db->bind(':receiver_id', $receiverId, PDO::PARAM_INT);
        $this->db->bind(':message', $message);
        if ($this->db->execute()) {
            return $this->getMessageById($this->db->lastInsertId());
        }
        return null;
    }

    public function markMessagesAsRead($receiverId, $senderId) {
        $this->db->query(
            'UPDATE chat_messages 
             SET is_read = 1 
             WHERE receiver_id = :receiver_id AND sender_id = :sender_id AND is_read = 0'
        );
        $this->db->bind(':receiver_id', $receiverId, PDO::PARAM_INT);
        $this->db->bind(':sender_id', $senderId, PDO::PARAM_INT);
        $this->db->execute();
    }

    private function getMessageById($id) {
        $this->db->query(
            'SELECT id, sender_id, receiver_id, message, sent_at, is_read 
             FROM chat_messages WHERE id = :id'
        );
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->single();
    }

    /**
     * Lấy danh sách user đã chat với admin (cho admin xem)
     */
    public function getUsersChattingWithAdmin($adminId) {
        $this->db->query(
            'SELECT DISTINCT u.id, u.name, u.email, u.role,
                    (SELECT message FROM chat_messages 
                     WHERE (sender_id = u.id AND receiver_id = :admin_id) 
                        OR (sender_id = :admin_id AND receiver_id = u.id)
                     ORDER BY id DESC LIMIT 1) as last_message,
                    (SELECT sent_at FROM chat_messages 
                     WHERE (sender_id = u.id AND receiver_id = :admin_id) 
                        OR (sender_id = :admin_id AND receiver_id = u.id)
                     ORDER BY id DESC LIMIT 1) as last_message_time,
                    (SELECT COUNT(*) FROM chat_messages 
                     WHERE sender_id = u.id AND receiver_id = :admin_id AND is_read = 0) as unread_count
             FROM users u
             INNER JOIN chat_messages cm ON (cm.sender_id = u.id AND cm.receiver_id = :admin_id)
                OR (cm.sender_id = :admin_id AND cm.receiver_id = u.id)
             WHERE u.id != :admin_id
             GROUP BY u.id, u.name, u.email, u.role
             ORDER BY last_message_time DESC'
        );
        $this->db->bind(':admin_id', $adminId, PDO::PARAM_INT);
        return $this->db->resultSet() ?? [];
    }

    /**
     * Lấy user cuối cùng đã gửi tin nhắn cho admin (để admin trả lời nhanh)
     */
    public function getLastUserWhoMessagedAdmin($adminId) {
        $this->db->query(
            'SELECT sender_id 
             FROM chat_messages 
             WHERE receiver_id = :admin_id 
             ORDER BY id DESC 
             LIMIT 1'
        );
        $this->db->bind(':admin_id', $adminId, PDO::PARAM_INT);
        $result = $this->db->single();
        return $result ? (int)$result->sender_id : null;
    }

    /**
     * Lấy số tin nhắn chưa đọc cho user
     */
    public function getUnreadCount($userId, $senderId = null) {
        if ($senderId) {
            // Đếm tin nhắn chưa đọc từ một người gửi cụ thể
            $this->db->query(
                'SELECT COUNT(*) as count 
                 FROM chat_messages 
                 WHERE receiver_id = :user_id AND sender_id = :sender_id AND is_read = 0'
            );
            $this->db->bind(':user_id', $userId, PDO::PARAM_INT);
            $this->db->bind(':sender_id', $senderId, PDO::PARAM_INT);
        } else {
            // Đếm tổng số tin nhắn chưa đọc
            $this->db->query(
                'SELECT COUNT(*) as count 
                 FROM chat_messages 
                 WHERE receiver_id = :user_id AND is_read = 0'
            );
            $this->db->bind(':user_id', $userId, PDO::PARAM_INT);
        }
        $result = $this->db->single();
        return $result ? (int)$result->count : 0;
    }
}


