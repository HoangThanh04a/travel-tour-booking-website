<?php
/**
 * User Model
 * Xử lý dữ liệu người dùng
 */

class UserModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Tìm user theo email
     */
    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        return $this->db->single();
    }

    /**
     * Tìm user theo provider ID (Google, Facebook, etc.)
     */
    public function findUserByProvider($provider, $providerId) {
        $this->db->query('SELECT * FROM users WHERE provider = :provider AND provider_id = :provider_id');
        $this->db->bind(':provider', $provider);
        $this->db->bind(':provider_id', $providerId);
        return $this->db->single();
    }

    /**
     * Tìm user theo wallet address
     */
    public function findUserByWalletAddress($walletAddress) {
        $this->db->query('SELECT * FROM users WHERE wallet_address = :wallet_address');
        $this->db->bind(':wallet_address', strtolower($walletAddress));
        return $this->db->single();
    }

    /**
     * Tạo hoặc cập nhật user từ MetaMask
     */
    public function createOrUpdateMetaMaskUser($walletAddress, $name = null) {
        // Tìm user theo wallet address
        $existingUser = $this->findUserByWalletAddress($walletAddress);
        
        if ($existingUser) {
            return $existingUser;
        }
        
        // Tạo user mới với wallet address
        $userData = [
            'name' => $name ?: 'User ' . substr($walletAddress, 0, 8),
            'email' => strtolower($walletAddress) . '@metamask.local',
            'provider' => 'metamask',
            'provider_id' => strtolower($walletAddress)
        ];
        
        if ($this->register($userData)) {
            // Cập nhật wallet_address
            $newUser = $this->findUserByProvider('metamask', strtolower($walletAddress));
            if ($newUser) {
                $this->db->query('UPDATE users SET wallet_address = :wallet_address WHERE id = :id');
                $this->db->bind(':wallet_address', strtolower($walletAddress));
                $this->db->bind(':id', $newUser->id);
                $this->db->execute();
                
                // Reload user
                return $this->getUserById($newUser->id);
            }
        }
        
        return false;
    }

    /**
     * Cập nhật wallet address cho user
     */
    public function updateWalletAddress($userId, $walletAddress) {
        $this->db->query('UPDATE users SET wallet_address = :wallet_address WHERE id = :id');
        $this->db->bind(':wallet_address', strtolower($walletAddress));
        $this->db->bind(':id', $userId);
        return $this->db->execute();
    }

    /**
     * Tạo user mới
     */
    public function register($data) {
        $columns = ['name', 'email'];
        $placeholders = [':name', ':email'];
        
        // Thêm password nếu có
        if (isset($data['password']) && !empty($data['password'])) {
            $columns[] = 'password';
            $placeholders[] = ':password';
        }
        
        // Thêm provider nếu có
        if (isset($data['provider'])) {
            $columns[] = 'provider';
            $columns[] = 'provider_id';
            $placeholders[] = ':provider';
            $placeholders[] = ':provider_id';
        }
        
        // Thêm avatar nếu có
        if (isset($data['avatar'])) {
            $columns[] = 'avatar';
            $placeholders[] = ':avatar';
        }
        
        $columns[] = 'created_at';
        
        $query = 'INSERT INTO users (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ', NOW())';
        
        $this->db->query($query);
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        
        if (isset($data['password']) && !empty($data['password'])) {
            $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        }
        
        if (isset($data['provider'])) {
            $this->db->bind(':provider', $data['provider']);
            $this->db->bind(':provider_id', $data['provider_id']);
        }
        
        if (isset($data['avatar'])) {
            $this->db->bind(':avatar', $data['avatar']);
        }

        return $this->db->execute();
    }

    /**
     * Tạo hoặc cập nhật user từ OAuth provider (Google, Facebook, etc.)
     */
    public function createOrUpdateOAuthUser($data) {
        // Kiểm tra xem user đã tồn tại chưa (theo provider_id)
        $existingUser = null;
        
        if (isset($data['provider']) && isset($data['provider_id'])) {
            $existingUser = $this->findUserByProvider($data['provider'], $data['provider_id']);
        }
        
        // Nếu không tìm thấy theo provider_id, thử tìm theo email
        if (!$existingUser && isset($data['email'])) {
            $existingUser = $this->findUserByEmail($data['email']);
        }
        
        if ($existingUser) {
            // Cập nhật thông tin user nếu chưa có provider_id
            if (!empty($data['provider']) && !empty($data['provider_id']) && empty($existingUser->provider_id)) {
                $this->db->query('UPDATE users SET provider = :provider, provider_id = :provider_id, avatar = :avatar WHERE id = :id');
                $this->db->bind(':provider', $data['provider']);
                $this->db->bind(':provider_id', $data['provider_id']);
                $this->db->bind(':avatar', $data['avatar'] ?? $existingUser->avatar);
                $this->db->bind(':id', $existingUser->id);
                $this->db->execute();
            } elseif (isset($data['avatar']) && $data['avatar'] !== $existingUser->avatar) {
                // Cập nhật avatar nếu có thay đổi
                $this->db->query('UPDATE users SET avatar = :avatar WHERE id = :id');
                $this->db->bind(':avatar', $data['avatar']);
                $this->db->bind(':id', $existingUser->id);
                $this->db->execute();
            }
            
            return $existingUser;
        } else {
            // Tạo user mới
            $userData = [
                'name' => $data['name'] ?? '',
                'email' => $data['email'] ?? '',
                'provider' => $data['provider'] ?? 'local',
                'provider_id' => $data['provider_id'] ?? '',
                'avatar' => $data['avatar'] ?? ''
            ];
            
            if ($this->register($userData)) {
                // Lấy user vừa tạo
                if (isset($data['provider']) && isset($data['provider_id'])) {
                    return $this->findUserByProvider($data['provider'], $data['provider_id']);
                } elseif (isset($data['email'])) {
                    return $this->findUserByEmail($data['email']);
                }
            }
        }
        
        return false;
    }

    /**
     * Login
     */
    public function login($email, $password) {
        $user = $this->findUserByEmail($email);
        
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        
        return false;
    }

    /**
     * Lấy user theo ID
     */
    public function getUserById($id) {
        $this->db->query('SELECT * FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Cập nhật profile
     */
    public function updateProfile($id, $data) {
        $this->db->query('UPDATE users SET name = :name, phone = :phone, address = :address WHERE id = :id');
        
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);

        return $this->db->execute();
    }

    /**
     * Đổi mật khẩu
     */
    public function changePassword($id, $newPassword) {
        $this->db->query('UPDATE users SET password = :password WHERE id = :id');
        
        $this->db->bind(':id', $id);
        $this->db->bind(':password', password_hash($newPassword, PASSWORD_DEFAULT));

        return $this->db->execute();
    }
}

