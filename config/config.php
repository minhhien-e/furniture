<?php


// 1. Đường dẫn gốc & thư mục chính
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}
define('APP_PATH', ROOT_PATH . '/app');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('PUBLIC_UPLOAD_PATH', '/assets/uploads');
define('UPLOAD_DIR', ROOT_PATH . '/assets/uploads');

// 2. Cấu hình chung ứng dụng
define('APP_NAME', 'Đồ Gỗ Lâm Thành Bình');
define('APP_URL', getenv('APP_URL') ?: 'https://dogolamthanhbinh.com');
define('APP_TIMEZONE', 'Asia/Ho_Chi_Minh');
define('DEFAULT_PAGE_SIZE', 12);
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB

// 3. Cấu hình kết nối MySQL (mặc định khớp Laragon)
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'furniture');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '');

// 4. Thiết lập môi trường PHP
date_default_timezone_set(APP_TIMEZONE);
mb_internal_encoding('UTF-8');

// 5. Nạp các thành phần lõi dùng chung
require_once __DIR__ . '/database.php';
require_once APP_PATH . '/DI/ContainerBuilder.php';
require_once APP_PATH . '/Core/BaseEntity.php';
require_once APP_PATH . '/Core/BaseController.php';
require_once APP_PATH . '/Helpers/ImageUploader.php';
