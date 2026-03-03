<?php
/**
 * Destination Model
 * Xử lý dữ liệu điểm đến du lịch
 */

class Destination {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Lấy tất cả điểm đến
     */
    public function getAllDestinations() {
        $this->db->query('SELECT * FROM destinations WHERE status = :status ORDER BY featured DESC, created_at DESC');
        $this->db->bind(':status', 'active');
        return $this->db->resultSet();
    }

    /**
     * Lấy tất cả destinations với phân trang cho public (chỉ active)
     */
    public function getAllDestinationsPaginatedPublic($page = 1, $perPage = 9, $region = '', $sort = 'latest') {
        $offset = ($page - 1) * $perPage;
        
        $where = ['status = :status'];
        $params = [':status' => 'active'];
        
        if (!empty($region)) {
            $where[] = 'region = :region';
            $params[':region'] = $region;
        }
        
        $whereClause = 'WHERE ' . implode(' AND ', $where);
        
        // Sắp xếp - Luôn ưu tiên featured trước
        $orderBy = 'ORDER BY featured DESC, ';
        switch ($sort) {
            case 'popular':
                $orderBy .= 'views DESC, rating DESC';
                break;
            case 'rating':
                $orderBy .= 'rating DESC, views DESC';
                break;
            case 'featured':
                $orderBy .= 'views DESC, rating DESC';
                break;
            case 'latest':
            default:
                $orderBy .= 'created_at DESC';
                break;
        }
        
        $this->db->query('SELECT * FROM destinations ' . $whereClause . ' ' . $orderBy . ' LIMIT :limit OFFSET :offset');
        
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        $this->db->bind(':limit', $perPage, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm tổng số destinations cho public (chỉ active)
     */
    public function countDestinationsPublic($region = '') {
        $where = ['status = :status'];
        $params = [':status' => 'active'];
        
        if (!empty($region)) {
            $where[] = 'region = :region';
            $params[':region'] = $region;
        }
        
        $whereClause = 'WHERE ' . implode(' AND ', $where);
        
        $this->db->query('SELECT COUNT(*) as total FROM destinations ' . $whereClause);
        
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        $result = $this->db->single();
        return $result ? $result->total : 0;
    }

    /**
     * Lấy điểm đến theo ID
     */
    public function getDestinationById($id) {
        $this->db->query('SELECT * FROM destinations WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Lấy điểm đến theo tên
     */
    public function getDestinationByName($name) {
        $this->db->query('SELECT * FROM destinations WHERE name = :name LIMIT 1');
        $this->db->bind(':name', $name);
        return $this->db->single();
    }

    /**
     * Tìm kiếm điểm đến
     */
    public function searchDestinations($keyword) {
        $this->db->query('SELECT * FROM destinations 
                         WHERE (name LIKE :keyword 
                         OR description LIKE :keyword 
                         OR location LIKE :keyword)
                         AND status = :status
                         ORDER BY featured DESC, created_at DESC');
        $this->db->bind(':keyword', '%' . $keyword . '%');
        $this->db->bind(':status', 'active');
        return $this->db->resultSet();
    }

    /**
     * Tìm kiếm điểm đến nâng cao với nhiều filter và phân trang
     */
    public function searchDestinationsAdvanced($filters = [], $page = 1, $perPage = 9) {
        $offset = ($page - 1) * $perPage;
        
        $sql = 'SELECT * FROM destinations WHERE status = :status';
        $params = [':status' => 'active'];

        // Tìm kiếm theo keyword (tên, mô tả, địa điểm)
        if (!empty($filters['search'])) {
            $sql .= ' AND (name LIKE :search OR description LIKE :search OR location LIKE :search OR content LIKE :search)';
            $params[':search'] = '%' . trim($filters['search']) . '%';
        }

        // Tìm kiếm theo location (tên, địa điểm)
        if (!empty($filters['location'])) {
            $sql .= ' AND (name LIKE :location OR location LIKE :location OR description LIKE :location)';
            $params[':location'] = '%' . trim($filters['location']) . '%';
        }

        // Filter theo region
        if (!empty($filters['region']) && in_array($filters['region'], ['north', 'central', 'south'])) {
            $sql .= ' AND region = :region';
            $params[':region'] = $filters['region'];
        }

        // Filter theo rating tối thiểu
        if (!empty($filters['rating']) && is_numeric($filters['rating'])) {
            $sql .= ' AND rating >= :rating';
            $params[':rating'] = (float)$filters['rating'];
        }

        // Filter theo featured
        if ($filters['featured'] === '1' || $filters['featured'] === 'yes') {
            $sql .= ' AND featured = 1';
        }

        // Sắp xếp - Luôn ưu tiên featured trước
        $orderBy = 'ORDER BY featured DESC, ';
        switch ($filters['sort'] ?? 'latest') {
            case 'popular':
                $orderBy .= 'views DESC, rating DESC';
                break;
            case 'rating':
                $orderBy .= 'rating DESC, views DESC';
                break;
            case 'featured':
                $orderBy .= 'views DESC, rating DESC';
                break;
            case 'name':
                $orderBy .= 'name ASC';
                break;
            case 'latest':
            default:
                $orderBy .= 'created_at DESC';
                break;
        }

        $sql .= ' ' . $orderBy . ' LIMIT :limit OFFSET :offset';

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        $this->db->bind(':limit', $perPage, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultSet();
    }

    /**
     * Đếm số lượng điểm đến với filter nâng cao
     */
    public function countDestinationsAdvanced($filters = []) {
        $sql = 'SELECT COUNT(*) as total FROM destinations WHERE status = :status';
        $params = [':status' => 'active'];

        // Tìm kiếm theo keyword
        if (!empty($filters['search'])) {
            $sql .= ' AND (name LIKE :search OR description LIKE :search OR location LIKE :search OR content LIKE :search)';
            $params[':search'] = '%' . trim($filters['search']) . '%';
        }

        // Tìm kiếm theo location
        if (!empty($filters['location'])) {
            $sql .= ' AND (name LIKE :location OR location LIKE :location OR description LIKE :location)';
            $params[':location'] = '%' . trim($filters['location']) . '%';
        }

        // Filter theo region
        if (!empty($filters['region']) && in_array($filters['region'], ['north', 'central', 'south'])) {
            $sql .= ' AND region = :region';
            $params[':region'] = $filters['region'];
        }

        // Filter theo rating tối thiểu
        if (!empty($filters['rating']) && is_numeric($filters['rating'])) {
            $sql .= ' AND rating >= :rating';
            $params[':rating'] = (float)$filters['rating'];
        }

        // Filter theo featured
        if ($filters['featured'] === '1' || $filters['featured'] === 'yes') {
            $sql .= ' AND featured = 1';
        }

        $this->db->query($sql);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        $result = $this->db->single();
        return $result ? $result->total : 0;
    }

    /**
     * Lấy điểm đến theo khu vực
     */
    public function getDestinationsByRegion($region) {
        $this->db->query('SELECT * FROM destinations WHERE region = :region AND status = :status ORDER BY featured DESC, created_at DESC');
        $this->db->bind(':region', $region);
        $this->db->bind(':status', 'active');
        return $this->db->resultSet();
    }

    /**
     * Lấy điểm đến phổ biến
     */
    public function getPopularDestinations($limit = 6) {
        $this->db->query('SELECT * FROM destinations WHERE status = :status ORDER BY featured DESC, views DESC, rating DESC LIMIT :limit');
        $this->db->bind(':status', 'active');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    /**
     * Tăng lượt xem
     */
    public function incrementViews($id) {
        $this->db->query('UPDATE destinations SET views = views + 1 WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Tạo slug từ tên
     */
    private function generateSlug($name) {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        return $slug;
    }

    /**
     * Tạo destination mới
     */
    public function createDestination($data) {
        $slug = !empty($data['slug']) ? $data['slug'] : $this->generateSlug($data['name']);
        
        // Đảm bảo slug là unique
        $uniqueSlug = $slug;
        $counter = 1;
        while ($this->slugExists($uniqueSlug)) {
            $uniqueSlug = $slug . '-' . $counter;
            $counter++;
        }

        $this->db->query('INSERT INTO destinations (name, slug, description, content, location, region, latitude, longitude, image, gallery, rating, featured, status) 
                         VALUES (:name, :slug, :description, :content, :location, :region, :latitude, :longitude, :image, :gallery, :rating, :featured, :status)');
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $uniqueSlug);
        $this->db->bind(':description', $data['description'] ?? null);
        $this->db->bind(':content', $data['content'] ?? null);
        $this->db->bind(':location', $data['location'] ?? null);
        $this->db->bind(':region', $data['region'] ?? 'north');
        $this->db->bind(':latitude', !empty($data['latitude']) ? $data['latitude'] : null);
        $this->db->bind(':longitude', !empty($data['longitude']) ? $data['longitude'] : null);
        $this->db->bind(':image', $data['image'] ?? null);
        $this->db->bind(':gallery', !empty($data['gallery']) ? json_encode($data['gallery']) : null);
        $this->db->bind(':rating', $data['rating'] ?? 5.0);
        $this->db->bind(':featured', isset($data['featured']) && $data['featured'] ? 1 : 0);
        $this->db->bind(':status', $data['status'] ?? 'active');

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Cập nhật destination
     */
    public function updateDestination($id, $data) {
        $destination = $this->getDestinationById($id);
        if (!$destination) {
            return false;
        }

        $slug = !empty($data['slug']) ? $data['slug'] : $this->generateSlug($data['name']);
        
        // Đảm bảo slug là unique (trừ chính nó)
        $uniqueSlug = $slug;
        $counter = 1;
        while ($this->slugExists($uniqueSlug, $id)) {
            $uniqueSlug = $slug . '-' . $counter;
            $counter++;
        }

        $this->db->query('UPDATE destinations SET 
                         name = :name, 
                         slug = :slug, 
                         description = :description, 
                         content = :content, 
                         location = :location, 
                         region = :region, 
                         latitude = :latitude, 
                         longitude = :longitude, 
                         image = :image, 
                         gallery = :gallery, 
                         rating = :rating, 
                         featured = :featured, 
                         status = :status,
                         updated_at = NOW()
                         WHERE id = :id');
        
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $uniqueSlug);
        $this->db->bind(':description', $data['description'] ?? null);
        $this->db->bind(':content', $data['content'] ?? null);
        $this->db->bind(':location', $data['location'] ?? null);
        $this->db->bind(':region', $data['region'] ?? 'north');
        $this->db->bind(':latitude', !empty($data['latitude']) ? $data['latitude'] : null);
        $this->db->bind(':longitude', !empty($data['longitude']) ? $data['longitude'] : null);
        $this->db->bind(':image', $data['image'] ?? null);
        $this->db->bind(':gallery', !empty($data['gallery']) ? json_encode($data['gallery']) : null);
        $this->db->bind(':rating', $data['rating'] ?? 5.0);
        $this->db->bind(':featured', isset($data['featured']) && $data['featured'] ? 1 : 0);
        $this->db->bind(':status', $data['status'] ?? 'active');

        return $this->db->execute();
    }

    /**
     * Xóa destination
     */
    public function deleteDestination($id) {
        $this->db->query('DELETE FROM destinations WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Kiểm tra slug đã tồn tại chưa
     */
    private function slugExists($slug, $excludeId = null) {
        $query = 'SELECT COUNT(*) as count FROM destinations WHERE slug = :slug';
        if ($excludeId) {
            $query .= ' AND id != :id';
        }
        
        $this->db->query($query);
        $this->db->bind(':slug', $slug);
        if ($excludeId) {
            $this->db->bind(':id', $excludeId);
        }
        
        $result = $this->db->single();
        return $result && $result->count > 0;
    }

    /**
     * Lấy tất cả destinations với phân trang (cho admin)
     */
    public function getAllDestinationsPaginated($page = 1, $perPage = 20, $region = '', $status = '', $featured = '') {
        $offset = ($page - 1) * $perPage;
        
        $where = [];
        $params = [];
        
        if (!empty($region)) {
            $where[] = 'region = :region';
            $params[':region'] = $region;
        }
        
        if (!empty($status)) {
            $where[] = 'status = :status';
            $params[':status'] = $status;
        }
        
        if ($featured !== '') {
            $where[] = 'featured = :featured';
            $params[':featured'] = $featured === '1' ? 1 : 0;
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $this->db->query('SELECT * FROM destinations ' . $whereClause . ' ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
        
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
     * Đếm tổng số destinations
     */
    public function countDestinations($region = '', $status = '', $featured = '') {
        $where = [];
        $params = [];
        
        if (!empty($region)) {
            $where[] = 'region = :region';
            $params[':region'] = $region;
        }
        
        if (!empty($status)) {
            $where[] = 'status = :status';
            $params[':status'] = $status;
        }
        
        if ($featured !== '') {
            $where[] = 'featured = :featured';
            $params[':featured'] = $featured === '1' ? 1 : 0;
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $this->db->query('SELECT COUNT(*) as total FROM destinations ' . $whereClause);
        
        if (!empty($params)) {
            foreach ($params as $key => $value) {
                $this->db->bind($key, $value);
            }
        }
        
        $result = $this->db->single();
        return $result ? $result->total : 0;
    }

    /**
     * Cập nhật trạng thái destination
     */
    public function updateStatus($id, $status) {
        $this->db->query('UPDATE destinations SET status = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }

    /**
     * Cập nhật featured status
     */
    public function updateFeatured($id, $featured) {
        $this->db->query('UPDATE destinations SET featured = :featured WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':featured', $featured ? 1 : 0);
        return $this->db->execute();
    }
}

