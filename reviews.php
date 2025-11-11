<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = DatabaseConfig::getSampleData();
$reviews = $data['reviews'];

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        echo json_encode($reviews);
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $newReview = [
            'id' => max(array_column($reviews, 'id')) + 1,
            'book_id' => $input['book_id'],
            'user_id' => $input['user_id'],
            'rating' => $input['rating'],
            'comment' => $input['comment']
        ];
        echo json_encode(['message' => 'Review added', 'review' => $newReview]);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}
?>