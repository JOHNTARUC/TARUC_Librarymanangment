<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = DatabaseConfig::getSampleData();
$loans = $data['loans'];

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        echo json_encode($loans);
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $newLoan = [
            'id' => max(array_column($loans, 'id')) + 1,
            'user_id' => $input['user_id'],
            'book_id' => $input['book_id'],
            'borrowed_date' => date('Y-m-d'),
            'returned' => false
        ];
        echo json_encode(['message' => 'Loan created', 'loan' => $newLoan]);
        break;
        
    case 'PUT':
        echo json_encode(['message' => 'Loan marked as returned']);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}
?>