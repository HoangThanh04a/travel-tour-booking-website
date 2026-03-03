<?php
/**
 * Content Filter Helper
 * Lọc và kiểm tra nội dung có chứa từ ngữ thô tục
 */

class ContentFilter {
    private static $badWords = [];
    private static $badWordsFile = '';
    
    /**
     * Khởi tạo danh sách từ ngữ cấm
     */
    private static function initBadWords() {
        if (!empty(self::$badWords)) {
            return;
        }
        
        // Đường dẫn file danh sách từ ngữ cấm
        self::$badWordsFile = ROOT . DS . 'app' . DS . 'config' . DS . 'bad_words.txt';
        
        // Danh sách từ ngữ cấm mặc định (tiếng Việt)
        $defaultBadWords = [
            'địt', 'đụ', 'đéo', 'đm', 'đmm', 'dm', 'vl', 'vcl', 'vcc', 'vkl',
            'đmm', 'đcm', 'đkm', 'đkm', 'đjt', 'đjtme', 'đjt mẹ',
            'cặc', 'buồi', 'lồn', 'cave', 'đĩ', 'điếm',
            'ngu', 'ngu như bò', 'đồ ngu', 'ngu dốt',
            'chó', 'đồ chó', 'đồ chó má',
            'súc vật', 'đồ súc vật',
            'cút', 'cút đi', 'đi chết đi',
            'thằng ngu', 'con ngu', 'thằng chó', 'con chó',
            'đồ khốn', 'khốn nạn', 'đồ khốn nạn',
            'mẹ mày', 'bố mày', 'ông mày', 'bà mày',
            'fuck', 'shit', 'damn', 'bitch', 'asshole', 'bastard',
            'crap', 'piss', 'piss off', 'hell', 'dammit'
        ];
        
        // Đọc từ file nếu có
        if (file_exists(self::$badWordsFile)) {
            $fileWords = file(self::$badWordsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $defaultBadWords = array_merge($defaultBadWords, $fileWords);
        }
        
        // Loại bỏ trùng lặp và normalize
        self::$badWords = array_unique(array_map('trim', $defaultBadWords));
    }
    
    /**
     * Kiểm tra nội dung có chứa từ ngữ thô tục không
     * 
     * @param string $content Nội dung cần kiểm tra
     * @return array ['hasBadWords' => bool, 'badWords' => array, 'filtered' => string]
     */
    public static function checkContent($content) {
        self::initBadWords();
        
        $originalContent = $content;
        $contentLower = mb_strtolower($content, 'UTF-8');
        $foundBadWords = [];
        
        // Tách hashtag ra để không kiểm tra từ trong hashtag
        // Tìm tất cả hashtag và thay thế tạm thời
        $hashtags = [];
        $hashtagPattern = '/#\w+/u';
        $contentWithoutHashtags = preg_replace_callback($hashtagPattern, function($matches) use (&$hashtags) {
            $placeholder = 'HASHTAG_PLACEHOLDER_' . count($hashtags);
            $hashtags[$placeholder] = $matches[0];
            return $placeholder;
        }, $content);
        $contentLowerWithoutHashtags = mb_strtolower($contentWithoutHashtags, 'UTF-8');
        
        foreach (self::$badWords as $badWord) {
            $badWordLower = mb_strtolower(trim($badWord), 'UTF-8');
            
            // Kiểm tra từ có trong nội dung (đã loại bỏ hashtag)
            if (mb_stripos($contentLowerWithoutHashtags, $badWordLower, 0, 'UTF-8') !== false) {
                // Tìm các vị trí xuất hiện
                $pos = 0;
                while (($pos = mb_stripos($contentLowerWithoutHashtags, $badWordLower, $pos, 'UTF-8')) !== false) {
                    // Kiểm tra xem có phải là từ độc lập không
                    $before = $pos > 0 ? mb_substr($contentLowerWithoutHashtags, $pos - 1, 1, 'UTF-8') : '';
                    $after = mb_substr($contentLowerWithoutHashtags, $pos + mb_strlen($badWordLower, 'UTF-8'), 1, 'UTF-8');
                    
                    // Kiểm tra xem không phải trong placeholder hashtag
                    $isInHashtag = false;
                    foreach ($hashtags as $placeholder => $hashtag) {
                        if (mb_stripos($contentWithoutHashtags, $placeholder, $pos - 20, 'UTF-8') !== false) {
                            $placeholderPos = mb_stripos($contentWithoutHashtags, $placeholder, 0, 'UTF-8');
                            $placeholderLen = mb_strlen($placeholder, 'UTF-8');
                            if ($pos >= $placeholderPos && $pos < $placeholderPos + $placeholderLen) {
                                $isInHashtag = true;
                                break;
                            }
                        }
                    }
                    
                    if ($isInHashtag) {
                        $pos++;
                        continue; // Bỏ qua nếu trong hashtag
                    }
                    
                    // Từ được coi là độc lập nếu không phải chữ cái hoặc số
                    $isWordBoundary = !ctype_alnum($before) && !ctype_alnum($after);
                    
                    if ($isWordBoundary || $pos == 0 || ($pos + mb_strlen($badWordLower, 'UTF-8')) == mb_strlen($contentLowerWithoutHashtags, 'UTF-8')) {
                        if (!in_array($badWord, $foundBadWords)) {
                            $foundBadWords[] = $badWord;
                        }
                        break; // Chỉ cần tìm thấy 1 lần
                    }
                    $pos++;
                }
            }
        }
        
        $hasBadWords = !empty($foundBadWords);
        $filtered = $hasBadWords ? self::replaceBadWords($originalContent, $foundBadWords, $hashtags) : $originalContent;
        
        return [
            'hasBadWords' => $hasBadWords,
            'badWords' => $foundBadWords,
            'filtered' => $filtered,
            'original' => $originalContent
        ];
    }
    
    /**
     * Chuẩn hóa text (loại bỏ dấu, khoảng trắng thừa)
     */
    private static function normalizeText($text) {
        // Loại bỏ dấu tiếng Việt để so sánh tốt hơn
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', $text); // Loại bỏ khoảng trắng thừa
        return trim($text);
    }
    
    /**
     * Thay thế từ ngữ thô tục bằng ký tự ***
     * Bỏ qua các từ trong hashtag
     */
    private static function replaceBadWords($content, $badWords, $hashtags = []) {
        // Tách hashtag ra trước
        $hashtagPattern = '/#\w+/u';
        $contentWithoutHashtags = preg_replace_callback($hashtagPattern, function($matches) use (&$hashtags) {
            $placeholder = 'HASHTAG_PLACEHOLDER_' . count($hashtags);
            $hashtags[$placeholder] = $matches[0];
            return $placeholder;
        }, $content);
        
        $contentLower = mb_strtolower($contentWithoutHashtags, 'UTF-8');
        
        foreach ($badWords as $badWord) {
            $badWordLower = mb_strtolower(trim($badWord), 'UTF-8');
            $replacement = str_repeat('*', mb_strlen($badWord, 'UTF-8'));
            
            // Tìm và thay thế (không phân biệt hoa thường)
            $offset = 0;
            while (($pos = mb_stripos($contentLower, $badWordLower, $offset, 'UTF-8')) !== false) {
                // Kiểm tra xem có phải trong hashtag placeholder không
                $isInHashtag = false;
                foreach ($hashtags as $placeholder => $hashtag) {
                    $placeholderPos = mb_stripos($contentWithoutHashtags, $placeholder, 0, 'UTF-8');
                    if ($placeholderPos !== false) {
                        $placeholderLen = mb_strlen($placeholder, 'UTF-8');
                        if ($pos >= $placeholderPos && $pos < $placeholderPos + $placeholderLen) {
                            $isInHashtag = true;
                            break;
                        }
                    }
                }
                
                if ($isInHashtag) {
                    $offset = $pos + mb_strlen($badWordLower, 'UTF-8');
                    continue; // Bỏ qua nếu trong hashtag
                }
                
                // Lấy độ dài từ cần thay
                $wordLength = mb_strlen($badWord, 'UTF-8');
                
                // Lấy phần trước, từ cần thay, và phần sau
                $before = mb_substr($contentWithoutHashtags, 0, $pos, 'UTF-8');
                $wordPart = mb_substr($contentWithoutHashtags, $pos, $wordLength, 'UTF-8');
                $after = mb_substr($contentWithoutHashtags, $pos + $wordLength, null, 'UTF-8');
                
                // Thay thế
                $contentWithoutHashtags = $before . $replacement . $after;
                $contentLower = mb_strtolower($contentWithoutHashtags, 'UTF-8');
                
                // Tăng offset để tìm tiếp
                $offset = $pos + mb_strlen($replacement, 'UTF-8');
            }
        }
        
        // Khôi phục hashtag
        foreach ($hashtags as $placeholder => $hashtag) {
            $contentWithoutHashtags = str_replace($placeholder, $hashtag, $contentWithoutHashtags);
        }
        
        return $contentWithoutHashtags;
    }
    
    /**
     * Kiểm tra và lọc tiêu đề
     */
    public static function filterTitle($title) {
        return self::checkContent($title);
    }
    
    /**
     * Kiểm tra và lọc nội dung
     */
    public static function filterContent($content) {
        return self::checkContent($content);
    }
    
    /**
     * Thêm từ ngữ vào danh sách cấm
     */
    public static function addBadWord($word) {
        self::initBadWords();
        
        $word = trim($word);
        if (!empty($word) && !in_array($word, self::$badWords)) {
            self::$badWords[] = $word;
            
            // Lưu vào file
            if (!file_exists(self::$badWordsFile)) {
                $dir = dirname(self::$badWordsFile);
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
            }
            
            file_put_contents(self::$badWordsFile, $word . PHP_EOL, FILE_APPEND);
        }
    }
    
    /**
     * Lấy danh sách từ ngữ cấm
     */
    public static function getBadWords() {
        self::initBadWords();
        return self::$badWords;
    }
}

