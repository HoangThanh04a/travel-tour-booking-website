<?php

class ChatbotController extends Controller {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function message() {
        header('Content-Type: application/json; charset=utf-8');
        ini_set('display_errors', '0');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'Phương thức không được hỗ trợ'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $payload = json_decode(file_get_contents('php://input'), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Dữ liệu không đúng định dạng JSON'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $message = trim($payload['message'] ?? '');
        if ($message === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Tin nhắn không được để trống'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $normalized = mb_strtolower($message, 'UTF-8');
        
        // Kiểm tra lời chào
        if (strpos($normalized, 'xin chào') !== false || strpos($normalized, 'hello') !== false || strpos($normalized, 'chào') !== false || strpos($normalized, 'hi') !== false || strpos($normalized, 'hey') !== false) {
            $greetingMessages = [
                'Xin chào! 👋 Tôi rất vui được hỗ trợ bạn!',
                'Chào bạn! 😊 Tôi là trợ lý ảo của TripAI, chuyên hỗ trợ tìm kiếm tour du lịch và khách sạn.',
                'Tôi có thể giúp bạn:',
                '• Tìm tour du lịch nổi bật',
                '• Tìm tour riêng hoặc tour ghép đoàn',
                '• Tìm tour theo miền (Bắc, Trung, Nam)',
                '• Tìm khách sạn tại các điểm đến',
                'Bạn muốn tìm gì hôm nay? 😊'
            ];
            
            echo json_encode([
                'success' => true,
                'type' => 'greeting',
                'message' => implode("\n", $greetingMessages),
                'data' => []
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Xử lý tour nổi bật
        if (strpos($normalized, 'tour nổi bật') !== false || strpos($normalized, 'tour noi bat') !== false || 
            strpos($normalized, 'tour nổi bật') !== false || strpos($normalized, 'tour nổi bật') !== false ||
            strpos($normalized, 'tour featured') !== false || strpos($normalized, 'tour nổi bật') !== false ||
            (strpos($normalized, 'tour') !== false && (strpos($normalized, 'nổi bật') !== false || strpos($normalized, 'noi bat') !== false || strpos($normalized, 'featured') !== false))) {
            
            try {
                $this->db->query('SELECT t.id, t.name, t.duration, t.price, t.discount_price, t.departure_location, t.rating, t.featured, COALESCE(d.name, t.name) AS diem_den
                                 FROM tours t
                                 LEFT JOIN destinations d ON t.destination_id = d.id
                                 WHERE t.status = "active" AND (t.featured = 1 OR t.rating >= 4.5)
                                 ORDER BY t.featured DESC, t.rating DESC, t.bookings DESC
                                 LIMIT 20');
                $rows = $this->db->resultSet();
                
                echo json_encode([
                    'success' => true,
                    'type' => 'tour',
                    'message' => 'Đây là danh sách tour nổi bật mà tôi tìm được cho bạn! 🌟 Các tour này đều có đánh giá cao và được nhiều khách hàng yêu thích.',
                    'filters' => [
                        'featured' => true,
                        'raw_message' => $message
                    ],
                    'data' => $this->normalizeRows($rows)
                ], JSON_UNESCAPED_UNICODE);
                return;
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'error' => 'Lỗi khi tìm kiếm tour nổi bật: ' . $e->getMessage()
                ], JSON_UNESCAPED_UNICODE);
                return;
            }
        }

        // Xử lý tour riêng
        if (strpos($normalized, 'tour riêng') !== false || strpos($normalized, 'tour rieng') !== false ||
            strpos($normalized, 'tour private') !== false ||
            (strpos($normalized, 'tour') !== false && strpos($normalized, 'riêng') !== false)) {
            
            $siteUrl = defined('SITE_URL') ? SITE_URL : ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . (defined('URL_ROOT') ? URL_ROOT : '/TripAI');
            $tourUrl = $siteUrl . '/tour?departure_type=flexible';
            
            echo json_encode([
                'success' => true,
                'type' => 'redirect',
                'message' => 'Đã tìm thấy trang tour riêng cho bạn! 🎯 Tour riêng cho phép bạn tự chọn ngày khởi hành linh hoạt. Nhấn vào liên kết bên dưới để xem danh sách tour riêng.',
                'redirect_url' => $tourUrl,
                'data' => []
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Xử lý tour ghép đoàn
        if (strpos($normalized, 'tour ghép đoàn') !== false || strpos($normalized, 'tour ghep doan') !== false ||
            strpos($normalized, 'tour ghép') !== false || strpos($normalized, 'tour group') !== false ||
            (strpos($normalized, 'tour') !== false && (strpos($normalized, 'ghép') !== false || strpos($normalized, 'ghep') !== false || strpos($normalized, 'đoàn') !== false || strpos($normalized, 'doan') !== false))) {
            
            $siteUrl = defined('SITE_URL') ? SITE_URL : ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . (defined('URL_ROOT') ? URL_ROOT : '/TripAI');
            $tourUrl = $siteUrl . '/tour?departure_type=fixed';
            
            echo json_encode([
                'success' => true,
                'type' => 'redirect',
                'message' => 'Đã tìm thấy trang tour ghép đoàn cho bạn! 👥 Tour ghép đoàn có ngày khởi hành cố định, giá cả hợp lý và phù hợp để kết bạn mới. Nhấn vào liên kết bên dưới để xem danh sách tour ghép đoàn.',
                'redirect_url' => $tourUrl,
                'data' => []
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Xử lý tour miền Bắc
        if (strpos($normalized, 'tour miền bắc') !== false || strpos($normalized, 'tour mien bac') !== false ||
            strpos($normalized, 'tour bắc') !== false || strpos($normalized, 'tour bac') !== false ||
            (strpos($normalized, 'tour') !== false && (strpos($normalized, 'miền bắc') !== false || strpos($normalized, 'mien bac') !== false))) {
            
            $siteUrl = defined('SITE_URL') ? SITE_URL : ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . (defined('URL_ROOT') ? URL_ROOT : '/TripAI');
            $tourUrl = $siteUrl . '/tour?region=north';
            
            echo json_encode([
                'success' => true,
                'type' => 'redirect',
                'message' => 'Đã tìm thấy trang tour miền Bắc cho bạn! 🏔️ Miền Bắc có nhiều điểm đến tuyệt đẹp như Sapa, Hà Nội, Hạ Long, Mộc Châu... Nhấn vào liên kết bên dưới để xem danh sách tour miền Bắc.',
                'redirect_url' => $tourUrl,
                'data' => []
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Xử lý tour miền Trung
        if (strpos($normalized, 'tour miền trung') !== false || strpos($normalized, 'tour mien trung') !== false ||
            strpos($normalized, 'tour trung') !== false ||
            (strpos($normalized, 'tour') !== false && (strpos($normalized, 'miền trung') !== false || strpos($normalized, 'mien trung') !== false))) {
            
            $siteUrl = defined('SITE_URL') ? SITE_URL : ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . (defined('URL_ROOT') ? URL_ROOT : '/TripAI');
            $tourUrl = $siteUrl . '/tour?region=central';
            
            echo json_encode([
                'success' => true,
                'type' => 'redirect',
                'message' => 'Đã tìm thấy trang tour miền Trung cho bạn! 🏖️ Miền Trung có nhiều điểm đến hấp dẫn như Đà Nẵng, Hội An, Huế, Nha Trang, Đà Lạt... Nhấn vào liên kết bên dưới để xem danh sách tour miền Trung.',
                'redirect_url' => $tourUrl,
                'data' => []
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Xử lý tour miền Nam
        if (strpos($normalized, 'tour miền nam') !== false || strpos($normalized, 'tour mien nam') !== false ||
            strpos($normalized, 'tour nam') !== false ||
            (strpos($normalized, 'tour') !== false && (strpos($normalized, 'miền nam') !== false || strpos($normalized, 'mien nam') !== false))) {
            
            $siteUrl = defined('SITE_URL') ? SITE_URL : ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . (defined('URL_ROOT') ? URL_ROOT : '/TripAI');
            $tourUrl = $siteUrl . '/tour?region=south';
            
            echo json_encode([
                'success' => true,
                'type' => 'redirect',
                'message' => 'Đã tìm thấy trang tour miền Nam cho bạn! 🌴 Miền Nam có nhiều điểm đến nổi tiếng như TP. Hồ Chí Minh, Phú Quốc, Cần Thơ, Vũng Tàu, Mũi Né... Nhấn vào liên kết bên dưới để xem danh sách tour miền Nam.',
                'redirect_url' => $tourUrl,
                'data' => []
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Xử lý các loại câu hỏi khác
        $intent = $this->detectIntent($message);
        $queryInfo = $this->buildQuery($intent);
        
        if (empty($queryInfo['sql'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Không xác định được truy vấn phù hợp'], JSON_UNESCAPED_UNICODE);
            return;
        }

        try {
            $this->db->query($queryInfo['sql']);
            foreach ($queryInfo['params'] as $key => $value) {
                $paramType = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
                $this->db->bind($key, $value, $paramType);
            }
            $rows = $this->db->resultSet();

            $responseMessage = '';
            if ($intent['type'] === 'hotel') {
                if (!empty($intent['location'])) {
                    $responseMessage = 'Đây là danh sách khách sạn tại ' . $intent['location'] . ' mà tôi tìm được cho bạn. ';
                } else {
                    $responseMessage = 'Đây là danh sách khách sạn phổ biến mà tôi tìm được cho bạn. ';
                }
                $responseMessage .= 'Bạn có thể xem chi tiết và đặt phòng ngay bây giờ.';
            } else {
                if (!empty($intent['location'])) {
                    $responseMessage = 'Đây là danh sách tour du lịch tại ' . $intent['location'] . ' mà tôi tìm được cho bạn. ';
                } else {
                    $responseMessage = 'Đây là danh sách tour du lịch phổ biến mà tôi tìm được cho bạn. ';
                }
                $responseMessage .= 'Bạn có thể xem chi tiết và đặt tour ngay bây giờ.';
            }

            echo json_encode([
                'success' => true,
                'type' => $intent['type'],
                'message' => $responseMessage,
                'filters' => [
                    'location' => $intent['location'],
                    'raw_message' => $message
                ],
                'sql' => [
                    'query' => $queryInfo['sql'],
                    'params' => $queryInfo['param_log']
                ],
                'data' => $this->normalizeRows($rows)
            ], JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'SQL Error',
                'details' => $e->getMessage(),
                'query' => $queryInfo['sql'],
                'params' => $queryInfo['params']
            ], JSON_UNESCAPED_UNICODE);
        }
    }
            

    private function detectIntent($message) {
        $normalized = mb_strtolower($message, 'UTF-8');
        
        $isHotel = false;
        if (strpos($normalized, 'khách sạn') !== false) {
            $isHotel = true;
        }
        if (strpos($normalized, 'khach san') !== false) {
            $isHotel = true;
        }
        if (strpos($normalized, 'hotel') !== false) {
            $isHotel = true;
        }
        
        $location = $this->extractLocation($normalized);
        
        $type = 'tour';
        if ($isHotel === true) {
            $type = 'hotel';
        }

        $general = true;
        if (!empty($location)) {
            $general = false;
        }

        return [
            'type' => $type,
            'location' => $location,
            'general' => $general
        ];
    }

    private function extractLocation($normalizedMessage) {
        if (strpos($normalizedMessage, 'đà lạt') !== false) {
            return 'Đà Lạt';
        }
        if (strpos($normalizedMessage, 'da lat') !== false) {
            return 'Đà Lạt';
        }
        if (strpos($normalizedMessage, 'dalat') !== false) {
            return 'Đà Lạt';
        }
        if (strpos($normalizedMessage, 'đà nẵng') !== false) {
            return 'Đà Nẵng';
        }
        if (strpos($normalizedMessage, 'da nang') !== false) {
            return 'Đà Nẵng';
        }
        if (strpos($normalizedMessage, 'danang') !== false) {
            return 'Đà Nẵng';
        }
        if (strpos($normalizedMessage, 'hà nội') !== false) {
            return 'Hà Nội';
        }
        if (strpos($normalizedMessage, 'ha noi') !== false) {
            return 'Hà Nội';
        }
        if (strpos($normalizedMessage, 'hanoi') !== false) {
            return 'Hà Nội';
        }
        if (strpos($normalizedMessage, 'hồ chí minh') !== false) {
            return 'Hồ Chí Minh';
        }
        if (strpos($normalizedMessage, 'ho chi minh') !== false) {
            return 'Hồ Chí Minh';
        }
        if (strpos($normalizedMessage, 'hochiminh') !== false) {
            return 'Hồ Chí Minh';
        }
        if (strpos($normalizedMessage, 'sài gòn') !== false) {
            return 'Hồ Chí Minh';
        }
        if (strpos($normalizedMessage, 'sai gon') !== false) {
            return 'Hồ Chí Minh';
        }
        if (strpos($normalizedMessage, 'saigon') !== false) {
            return 'Hồ Chí Minh';
        }
        if (strpos($normalizedMessage, 'phú quốc') !== false) {
            return 'Phú Quốc';
        }
        if (strpos($normalizedMessage, 'phu quoc') !== false) {
            return 'Phú Quốc';
        }
        if (strpos($normalizedMessage, 'sapa') !== false) {
            return 'Sapa';
        }
        if (strpos($normalizedMessage, 'sa pa') !== false) {
            return 'Sapa';
        }
        if (strpos($normalizedMessage, 'nha trang') !== false) {
            return 'Nha Trang';
        }
        if (strpos($normalizedMessage, 'nhatrang') !== false) {
            return 'Nha Trang';
        }
        if (strpos($normalizedMessage, 'vũng tàu') !== false) {
            return 'Vũng Tàu';
        }
        if (strpos($normalizedMessage, 'vung tau') !== false) {
            return 'Vũng Tàu';
        }
        if (strpos($normalizedMessage, 'quy nhơn') !== false) {
            return 'Quy Nhơn';
        }
        if (strpos($normalizedMessage, 'quy nhon') !== false) {
            return 'Quy Nhơn';
        }
        if (strpos($normalizedMessage, 'hội an') !== false) {
            return 'Hội An';
        }
        if (strpos($normalizedMessage, 'hoi an') !== false) {
            return 'Hội An';
        }
        if (strpos($normalizedMessage, 'mũi né') !== false) {
            return 'Mũi Né';
        }
        if (strpos($normalizedMessage, 'mui ne') !== false) {
            return 'Mũi Né';
        }
        if (strpos($normalizedMessage, 'cần thơ') !== false) {
            return 'Cần Thơ';
        }
        if (strpos($normalizedMessage, 'can tho') !== false) {
            return 'Cần Thơ';
        }
        if (strpos($normalizedMessage, 'cát bà') !== false) {
            return 'Cát Bà';
        }
        if (strpos($normalizedMessage, 'cat ba') !== false) {
            return 'Cát Bà';
        }
        if (strpos($normalizedMessage, 'yên bái') !== false) {
            return 'Yên Bái';
        }
        if (strpos($normalizedMessage, 'yen bai') !== false) {
            return 'Yên Bái';
        }
        if (strpos($normalizedMessage, 'mộc châu') !== false) {
            return 'Mộc Châu';
        }
        if (strpos($normalizedMessage, 'moc chau') !== false) {
            return 'Mộc Châu';
        }
        if (strpos($normalizedMessage, 'tam đảo') !== false) {
            return 'Tam Đảo';
        }
        if (strpos($normalizedMessage, 'tam dao') !== false) {
            return 'Tam Đảo';
        }

        return null;
    }

    private function buildQuery(array $intent) {
        if ($intent['type'] === 'hotel') {
            return $this->buildHotelQuery($intent);
        }
        
        if ($intent['type'] === 'tour') {
            return $this->buildTourQuery($intent);
        }

        return $this->buildTourQuery($intent);
    }

    private function buildTourQuery(array $intent) {
        $baseFields = 'SELECT t.id, t.name, t.duration, t.price, t.discount_price, t.departure_location, t.rating, COALESCE(d.name, t.name) AS diem_den
                       FROM tours t
                       LEFT JOIN destinations d ON t.destination_id = d.id
                       WHERE t.status = "active"';
        $order = ' ORDER BY t.created_at DESC LIMIT 20';
        $params = [];

        if (!empty($intent['location'])) {
            // Chỉ tìm theo tên tour và tên destination, không tìm theo điểm xuất phát
            $baseFields .= ' AND (t.name LIKE :location OR d.name LIKE :location)';
            $params[':location'] = '%' . $intent['location'] . '%';
            $order = ' ORDER BY t.rating DESC, t.bookings DESC LIMIT 20';
        } else {
            // Không có location, giữ nguyên order mặc định
        }

        $sql = $baseFields . $order;
        $paramLog = $this->stringifyParams($params);

        return [
            'sql' => $sql,
            'params' => $params,
            'param_log' => $paramLog
        ];
    }

    private function buildHotelQuery(array $intent) {
        $sql = 'SELECT h.id, h.name, h.city, h.address, h.price, h.discount_price, h.rating, h.stars
                FROM hotels h
                WHERE h.status = "active"';
        $order = ' ORDER BY h.rating DESC LIMIT 20';
        $params = [];

        if (!empty($intent['location'])) {
            $sql .= ' AND (h.city LIKE :location OR h.name LIKE :location OR h.address LIKE :location)';
            $params[':location'] = '%' . $intent['location'] . '%';
        } else {
            // Không có location, giữ nguyên query
        }

        $finalSql = $sql . $order;
        $paramLog = $this->stringifyParams($params);

        return [
            'sql' => $finalSql,
            'params' => $params,
            'param_log' => $paramLog
        ];
    }

    private function normalizeRows($rows) {
        if (empty($rows)) {
            return [];
        }

        $normalized = [];
        foreach ($rows as $row) {
            if (is_object($row)) {
                $normalized[] = get_object_vars($row);
            } else if (is_array($row)) {
                $normalized[] = $row;
            }
        }

        return $normalized;
    }

    private function stringifyParams($params) {
        if (empty($params)) {
            return new stdClass();
        }

        $formatted = [];
        foreach ($params as $key => $value) {
            $newKey = ltrim($key, ':');
            $formatted[$newKey] = $value;
        }

        return $formatted;
    }
}
