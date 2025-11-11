<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = DatabaseConfig::getSampleData();
$books = $data['books'];

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'],'/'));
$bookId = isset($request[1]) ? intval($request[1]) : null;

switch($method) {
    case 'GET':
        if ($bookId) {
            $book = array_filter($books, fn($b) => $b['id'] === $bookId);
            echo json_encode($book ? array_values($book)[0] : ['error' => 'Book not found']);
        } else {
            echo json_encode($books);
        }
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $newBook = [
            'id' => max(array_column($books, 'id')) + 1,
            'title' => $input['title'],
            'author' => $input['author'],
            'isbn' => $input['isbn']
        ];
        echo json_encode(['message' => 'Book created', 'book' => $newBook]);
        break;
        
    case 'PUT':
        if ($bookId) {
            $input = json_decode(file_get_contents('php://input'), true);
            echo json_encode(['message' => "Book $bookId updated", 'data' => $input]);
        }
        break;
        
    case 'DELETE':
        if ($bookId) {
            echo json_encode(['message' => "Book $bookId deleted"]);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}
?>