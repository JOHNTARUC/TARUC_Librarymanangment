<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = DatabaseConfig::getSampleData();
$users = $data['users'];

$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['REQUEST_URI'];

if (strpos($path, 'register') !== false && $method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    echo json_encode(['message' => 'User registered successfully', 'user_id' => 4]);
} 
elseif (strpos($path, 'login') !== false && $method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    echo json_encode(['message' => 'Login successful', 'token' => 'demo-token']);
}
elseif ($method === 'GET') {
    echo json_encode($users);
}
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>