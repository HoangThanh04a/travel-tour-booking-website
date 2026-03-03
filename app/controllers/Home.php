<?php
/**
 * Home Controller
 * Xử lý trang chủ
 */

class HomeController extends Controller {
    
    public function index() {
        $data = [
            'title' => 'Trang chủ - ' . APP_NAME,
            'description' => APP_DESC
        ];

        $this->view('home/index', $data);
    }

    public function about() {
        $data = [
            'title' => 'Về chúng tôi - ' . APP_NAME
        ];

        $this->view('home/about', $data);
    }

    public function features() {
        $data = [
            'title' => 'Tính năng - ' . APP_NAME
        ];

        $this->view('home/features', $data);
    }

    /**
     * API endpoint để lấy Exchange Rate API URL từ config
     * Frontend sẽ gọi endpoint này để lấy API URL
     */
    public function getExchangeApiUrl() {
        header('Content-Type: application/json');
        
        $response = [
            'success' => true,
            'apiUrl' => EXCHANGE_API_URL
        ];
        
        echo json_encode($response);
        exit;
    }
}

