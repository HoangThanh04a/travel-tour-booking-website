<?php

class ChatController extends Controller {
    private $chatModel;

    public function __construct() {
        $this->chatModel = $this->model('ChatModel');
    }

    /**
     * Lấy lịch sử chat với admin
     * Nếu là admin, có thể xem conversation với user cụ thể (qua user_id param)
     * Nếu là user thường, xem conversation với admin mặc định
     */
    public function adminHistory() {
        header('Content-Type: application/json; charset=utf-8');

        if (!$this->requireAuth()) {
            return;
        }

        $currentUserId = (int) $_SESSION['user_id'];
        $currentUserRole = $_SESSION['user_role'] ?? 'user';
        $adminId = $this->chatModel->getDefaultAdminId();

        if (!$adminId) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'Không tìm thấy tài khoản admin nào.'
            ]);
            return;
        }

        // Nếu là admin, có thể xem conversation với user cụ thể
        if ($currentUserRole === 'admin') {
            $targetUserId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : 0;
            
            // Nếu không có user_id, lấy user cuối cùng đã gửi tin nhắn
            if ($targetUserId <= 0) {
                $targetUserId = $this->chatModel->getLastUserWhoMessagedAdmin($adminId);
            }
            
            // Nếu vẫn không có user nào, trả về danh sách user đang chat
            if (!$targetUserId) {
                $users = $this->chatModel->getUsersChattingWithAdmin($adminId);
                echo json_encode([
                    'success' => true,
                    'messages' => [],
                    'admin_id' => $adminId,
                    'user_id' => $currentUserId,
                    'users_list' => $users,
                    'is_admin' => true
                ]);
                return;
            }
            
            $userId = $targetUserId;
        } else {
            // User thường xem conversation với admin
            $userId = $currentUserId;
        }

        $sinceId = isset($_GET['since_id']) ? (int) $_GET['since_id'] : 0;

        if ($sinceId > 0) {
            $messages = $this->chatModel->getConversationSince($userId, $adminId, $sinceId);
        } else {
            $messages = $this->chatModel->getConversation($userId, $adminId, 50);
        }

        // Đánh dấu tin nhắn đã đọc
        if (!empty($messages)) {
            if ($currentUserRole === 'admin') {
                // Admin đọc tin nhắn từ user
                $this->chatModel->markMessagesAsRead($adminId, $userId);
            } else {
                // User đọc tin nhắn từ admin
                $this->chatModel->markMessagesAsRead($userId, $adminId);
            }
        }

        // Parse JSON messages để lấy text và image_url
        $parsedMessages = [];
        foreach ($messages as $msg) {
            $messageData = json_decode($msg->message, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($messageData['image_url'])) {
                // Message có ảnh
                $parsedMessages[] = [
                    'id' => $msg->id,
                    'sender_id' => $msg->sender_id,
                    'receiver_id' => $msg->receiver_id,
                    'message' => $messageData['text'] ?? '',
                    'image_url' => $messageData['image_url'],
                    'sent_at' => $msg->sent_at,
                    'is_read' => $msg->is_read
                ];
            } else {
                // Message chỉ có text
                $parsedMessages[] = [
                    'id' => $msg->id,
                    'sender_id' => $msg->sender_id,
                    'receiver_id' => $msg->receiver_id,
                    'message' => $msg->message,
                    'image_url' => null,
                    'sent_at' => $msg->sent_at,
                    'is_read' => $msg->is_read
                ];
            }
        }

        // Nếu là admin, luôn trả về danh sách users để hiển thị bên trái
        $response = [
            'success' => true,
            'messages' => $parsedMessages,
            'admin_id' => $adminId,
            'user_id' => $userId,
            'current_user_id' => $currentUserId,
            'is_admin' => $currentUserRole === 'admin'
        ];
        
        if ($currentUserRole === 'admin') {
            $users = $this->chatModel->getUsersChattingWithAdmin($adminId);
            $response['users_list'] = $users;
        }

        echo json_encode($response);
    }

    /**
     * Gửi tin nhắn tới admin
     */
    public function adminSend() {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'error' => 'Phương thức không được hỗ trợ'
            ]);
            return;
        }

        if (!$this->requireAuth()) {
            return;
        }

        $message = '';
        $imageUrl = null;

        // Kiểm tra xem là FormData hay JSON
        if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            // Xử lý FormData (có ảnh)
            $message = isset($_POST['message']) ? trim($_POST['message']) : '';
            
            // Upload ảnh
            $uploadDir = ROOT . DS . 'public' . DS . 'images' . DS . 'chat' . DS;
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $file = $_FILES['image'];
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 5 * 1024 * 1024; // 5MB

            if (!in_array($file['type'], $allowedTypes)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'error' => 'Chỉ chấp nhận file ảnh (JPEG, PNG, GIF, WebP).'
                ]);
                return;
            }

            if ($file['size'] > $maxSize) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'error' => 'Kích thước ảnh không được vượt quá 5MB.'
                ]);
                return;
            }

            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = uniqid('chat_', true) . '.' . $extension;
            $filePath = $uploadDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $filePath)) {
                $imageUrl = SITE_URL . '/public/images/chat/' . $fileName;
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'error' => 'Không thể upload ảnh. Vui lòng thử lại.'
                ]);
                return;
            }
        } else {
            // Xử lý JSON (chỉ text hoặc không có ảnh)
            $payload = json_decode(file_get_contents('php://input'), true);
            if ($payload === null) {
                // Nếu không phải JSON, có thể là FormData nhưng không có ảnh
                if (isset($_POST['message'])) {
                    $message = trim($_POST['message']);
                }
            } else {
                $message = trim($payload['message'] ?? '');
            }
        }

        // Cho phép gửi chỉ text, chỉ ảnh, hoặc cả hai
        // Chỉ báo lỗi khi cả hai đều trống
        if (empty($message) && $imageUrl === null) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Vui lòng nhập tin nhắn hoặc chọn ảnh để gửi.'
            ]);
            return;
        }

        $senderId = (int) $_SESSION['user_id'];
        $senderRole = $_SESSION['user_role'] ?? 'user';

        $adminId = $this->chatModel->getDefaultAdminId();

        if (!$adminId) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'Không tìm thấy tài khoản admin nào.'
            ]);
            return;
        }

        if ($senderRole === 'admin') {
            // Nếu admin gửi thì tìm user id đích
            if (!empty($_POST['receiver_id'])) {
                // FormData
                $receiverId = (int) $_POST['receiver_id'];
            } elseif (isset($payload['receiver_id'])) {
                // JSON
                $receiverId = (int) $payload['receiver_id'];
            } else {
                $receiverId = 0;
            }
            
            if ($receiverId <= 0) {
                // Nếu không có receiver_id, tự động lấy user cuối cùng đã gửi tin nhắn cho admin
                $receiverId = $this->chatModel->getLastUserWhoMessagedAdmin($adminId);
                // Nếu chưa có user nào, cho phép admin gửi tin nhắn chung (sẽ được lưu với receiver_id = adminId để admin tự nhận)
                // Hoặc có thể để admin chọn user từ danh sách
                if (!$receiverId) {
                    // Cho phép admin gửi tin nhắn, nhưng sẽ không có người nhận cụ thể
                    // Tạm thời set receiver_id = adminId để không bị lỗi
                    // Trong thực tế, admin nên chọn user từ danh sách
                    $receiverId = $adminId; // Tạm thời để admin có thể test
                }
            }
        } else {
            // Người dùng gửi cho admin
            $receiverId = $adminId;
        }

        $saved = $this->chatModel->createMessage($senderId, $receiverId, $message, $imageUrl);

        if (!$saved) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'Không thể gửi tin nhắn. Vui lòng thử lại.'
            ]);
            return;
        }

        // Parse message để trả về text và image_url
        $messageData = json_decode($saved->message, true);
        $responseMessage = [
            'id' => $saved->id,
            'sender_id' => $saved->sender_id,
            'receiver_id' => $saved->receiver_id,
            'message' => '',
            'image_url' => null,
            'sent_at' => $saved->sent_at,
            'is_read' => $saved->is_read
        ];

        if (json_last_error() === JSON_ERROR_NONE && isset($messageData['image_url'])) {
            $responseMessage['message'] = $messageData['text'] ?? '';
            $responseMessage['image_url'] = $messageData['image_url'];
        } else {
            $responseMessage['message'] = $saved->message;
        }

        echo json_encode([
            'success' => true,
            'message' => $responseMessage
        ]);
    }


    /**
     * API: Lấy số tin nhắn chưa đọc
     */
    public function getUnreadCount() {
        header('Content-Type: application/json; charset=utf-8');
        
        if (!$this->requireAuth()) {
            return;
        }
        
        $userId = (int) $_SESSION['user_id'];
        $userRole = $_SESSION['user_role'] ?? 'user';
        $adminId = $this->chatModel->getDefaultAdminId();
        
        if (!$adminId) {
            echo json_encode([
                'success' => true,
                'unread_count' => 0
            ]);
            return;
        }
        
        if ($userRole === 'admin') {
            // Admin: đếm tổng số tin nhắn chưa đọc từ tất cả users
            $unreadCount = $this->chatModel->getUnreadCount($adminId);
        } else {
            // User: đếm tin nhắn chưa đọc từ admin
            $unreadCount = $this->chatModel->getUnreadCount($userId, $adminId);
        }
        
        echo json_encode([
            'success' => true,
            'unread_count' => $unreadCount
        ]);
    }

    private function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'error' => 'Vui lòng đăng nhập để sử dụng tính năng chat.'
            ]);
            return false;
        }
        return true;
    }
}


