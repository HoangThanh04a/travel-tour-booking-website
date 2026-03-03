<?php
/**
 * Base Controller Class
 * Tất cả controller sẽ kế thừa class này
 */

class Controller {
    
    /**
     * Load view với data
     */
    public function view($view, $data = []) {
        // Chuyển array thành biến
        extract($data);
        
        // Kiểm tra file view có tồn tại
        if (file_exists(APP_PATH . 'views/' . $view . '.php')) {
            require_once APP_PATH . 'views/' . $view . '.php';
        } else {
            die("View không tồn tại: " . $view);
        }
    }

    /**
     * Load model
     */
    public function model($model) {
        // Require model file
        if (file_exists(APP_PATH . 'models/' . $model . '.php')) {
            require_once APP_PATH . 'models/' . $model . '.php';
            return new $model();
        } else {
            die("Model không tồn tại: " . $model);
        }
    }

    /**
     * Redirect đến URL
     */
    public function redirect($url) {
        header('Location: ' . $url);
        exit();
    }

    /**
     * Lấy base URL
     */
    public function getBaseUrl() {
        return 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
    }
}

