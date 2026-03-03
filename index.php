<?php
/**
 * TripAI - Nền tảng gợi ý du lịch thông minh
 * Entry point của ứng dụng
 */

// Bắt đầu session
session_start();

// Định nghĩa các hằng số
define('ROOT', dirname(__FILE__));
define('DS', DIRECTORY_SEPARATOR);
define('APP_PATH', ROOT . DS . 'app' . DS);
define('CORE_PATH', ROOT . DS . 'core' . DS);
define('PUBLIC_PATH', ROOT . DS . 'public' . DS);

// Require config
require_once APP_PATH . 'config' . DS . 'config.php';

// Require core files
require_once CORE_PATH . 'App.php';
require_once CORE_PATH . 'Controller.php';
require_once CORE_PATH . 'Database.php';

// Khởi động ứng dụng
$app = new App();

