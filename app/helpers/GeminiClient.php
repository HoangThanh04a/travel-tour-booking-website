<?php
/**
 * GeminiClient
 * Helper để gọi Google Gemini API
 */

class GeminiClient {
    /**
     * @var string
     */
    private $apiKey;

    /**
     * @var string
     */
    private $baseUrl = 'https://generativelanguage.googleapis.com/v1/models/gemini-1.5-flash-latest:generateContent';

    public function __construct($apiKey = null) {
        // Ưu tiên key truyền trực tiếp, sau đó đến hằng số cấu hình hoặc biến môi trường
        $envKey = getenv('GEMINI_API_KEY') ?: ($_ENV['GEMINI_API_KEY'] ?? '');
        $this->apiKey = $apiKey ?? (defined('GEMINI_API_KEY') ? GEMINI_API_KEY : $envKey);

        if (empty($this->apiKey)) {
            throw new Exception('Gemini API key chưa được cấu hình. Vui lòng thiết lập GEMINI_API_KEY.');
        }
    }

    /**
     * Gửi prompt tới Gemini và nhận phản hồi
     *
     * @param string $prompt
     * @param string|null $systemInstruction
     * @param array $history
     * @return string
     * @throws Exception
     */
    public function generate($prompt, $systemInstruction = null, $history = []) {
        $contentParts = [];

        // Thêm lịch sử hội thoại
        if (!empty($history) && is_array($history)) {
            foreach ($history as $turn) {
                if (!isset($turn['role'], $turn['content'])) {
                    continue;
                }
                $role = $turn['role'] === 'assistant' ? 'model' : 'user';
                $contentParts[] = [
                    'role' => $role,
                    'parts' => [
                        ['text' => (string)$turn['content']]
                    ]
                ];
            }
        }

        // Thêm prompt hiện tại
        $contentParts[] = [
            'role' => 'user',
            'parts' => [
                ['text' => $prompt]
            ]
        ];

        $payload = [
            'contents' => $contentParts,
            'generationConfig' => [
                'temperature' => 0.7,
                'topK' => 40,
                'topP' => 0.95,
                'maxOutputTokens' => 2048, // Tăng số token tối đa để có response dài hơn
                'candidateCount' => 1,
            ],
            'safetySettings' => [
                [
                    'category' => 'HARM_CATEGORY_HATE_SPEECH',
                    'threshold' => 'BLOCK_NONE'
                ],
                [
                    'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
                [
                    'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                    'threshold' => 'BLOCK_NONE'
                ],
                [
                    'category' => 'HARM_CATEGORY_HARASSMENT',
                    'threshold' => 'BLOCK_NONE'
                ],
            ]
        ];

        // Thêm systemInstruction riêng nếu có (Gemini API hỗ trợ systemInstruction riêng)
        if (!empty($systemInstruction)) {
            $payload['systemInstruction'] = [
                'parts' => [
                    ['text' => $systemInstruction]
                ]
            ];
        }

        $url = $this->baseUrl . '?key=' . urlencode($this->apiKey);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new Exception('Không thể kết nối Gemini: ' . $error);
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = json_decode($response, true);

        if ($httpCode >= 400) {
            $message = $data['error']['message'] ?? ('HTTP ' . $httpCode);
            throw new Exception('Gemini API error: ' . $message);
        }

        if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            throw new Exception('Gemini API trả về dữ liệu không hợp lệ.');
        }

        return $data['candidates'][0]['content']['parts'][0]['text'];
    }
}
