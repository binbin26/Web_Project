<?php
// Bật hiển thị lỗi để debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ Sửa đường dẫn - index.php nằm cùng cấp với thư mục api
require_once __DIR__ . '/../index.php'; 

use App\Controllers\AutoNewsController;

header('Content-Type: application/json; charset=utf-8');

try {
    $controller = new AutoNewsController();
    $controller->fetchNews();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ], JSON_UNESCAPED_UNICODE);
}