<?php
/**
 * Core Application Class
 * Xử lý routing và khởi tạo controller
 */

class App {
    protected $controller = 'Home';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // Kiểm tra controller có tồn tại không
        if (isset($url[0]) && file_exists(APP_PATH . 'controllers/' . ucfirst($url[0]) . '.php')) {
            $this->controller = ucfirst($url[0]);
            unset($url[0]);
        }

        // Require controller
        require_once APP_PATH . 'controllers/' . $this->controller . '.php';
        $controllerName = $this->controller . 'Controller';
        $this->controller = new $controllerName;

        // Kiểm tra method
        if (isset($url[1])) {
            $methodName = $url[1];
            // Chuyển đổi dấu gạch ngang thành camelCase (ví dụ: cancel-tour -> cancelTour)
            if (strpos($methodName, '-') !== false) {
                $parts = explode('-', $methodName);
                $methodName = $parts[0];
                for ($i = 1; $i < count($parts); $i++) {
                    $methodName .= ucfirst($parts[$i]);
                }
            }
            
            if (method_exists($this->controller, $methodName)) {
                $this->method = $methodName;
                unset($url[1]);
            }
        }

        // Lấy params
        $this->params = $url ? array_values($url) : [];

        // Gọi controller & method với params
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return ['Home'];
    }
}

