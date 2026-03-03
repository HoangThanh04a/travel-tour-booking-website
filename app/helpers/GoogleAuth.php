<?php
/**
 * Google OAuth Helper
 * Xử lý đăng nhập bằng Google OAuth 2.0
 */

class GoogleAuth {
    private $clientId;
    private $clientSecret;
    private $redirectUri;
    private $authUrl = 'https://accounts.google.com/o/oauth2/v2/auth';
    private $tokenUrl = 'https://oauth2.googleapis.com/token';
    private $userInfoUrl = 'https://www.googleapis.com/oauth2/v2/userinfo';

    public function __construct() {
        $this->clientId = getenv('GOOGLE_CLIENT_ID') ?: '';
        $this->clientSecret = getenv('GOOGLE_CLIENT_SECRET') ?: '';
        $this->redirectUri = SITE_URL . '/user/google/callback';
    }

    /**
     * Tạo URL để redirect user đến Google OAuth
     */
    public function getAuthUrl() {
        $params = [
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'access_type' => 'online',
            'prompt' => 'consent'
        ];

        return $this->authUrl . '?' . http_build_query($params);
    }

    /**
     * Lấy access token từ authorization code
     */
    public function getAccessToken($code) {
        $data = [
            'code' => $code,
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'redirect_uri' => $this->redirectUri,
            'grant_type' => 'authorization_code'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->tokenUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log('Google OAuth Error: Failed to get access token. HTTP Code: ' . $httpCode . ', Response: ' . $response . ', CURL Error: ' . $curlError);
            return false;
        }

        $tokenData = json_decode($response, true);
        
        if (isset($tokenData['access_token'])) {
            return $tokenData['access_token'];
        }

        error_log('Google OAuth Error: No access_token in response. Response: ' . $response);
        return false;
    }

    /**
     * Lấy thông tin user từ Google
     */
    public function getUserInfo($accessToken) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->userInfoUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log('Google OAuth Error: Failed to get user info. HTTP Code: ' . $httpCode . ', Response: ' . $response . ', CURL Error: ' . $curlError);
            return false;
        }

        $userInfo = json_decode($response, true);
        
        if (isset($userInfo['id'])) {
            return [
                'google_id' => $userInfo['id'],
                'email' => $userInfo['email'] ?? '',
                'name' => $userInfo['name'] ?? '',
                'avatar' => $userInfo['picture'] ?? '',
                'verified' => isset($userInfo['verified_email']) ? $userInfo['verified_email'] : false
            ];
        }

        error_log('Google OAuth Error: No user id in response. Response: ' . $response);
        return false;
    }

    /**
     * Kiểm tra cấu hình Google OAuth
     */
    public function isConfigured() {
        return !empty($this->clientId) && !empty($this->clientSecret);
    }
}

