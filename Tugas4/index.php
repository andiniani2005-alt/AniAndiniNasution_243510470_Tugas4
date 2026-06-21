<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Menyesuaikan dengan nama folder tugas barumu
$uri = str_replace('/Tugas4', '', $uri);
$uri = rtrim($uri, '/');

if (preg_match('/^\/api\/projects/', $uri)) {
    require_once 'api/projects.php';
} elseif ($uri === '/' || $uri === '' || $uri === '/index.php') {
    echo json_encode([
        "success" => true,
        "message" => "Portfolio API berjalan di folder Tugas4!"
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "message" => "Endpoint tidak ditemukan di router Tugas4"
    ]);
}