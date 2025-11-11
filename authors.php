<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = DatabaseConfig::getSampleData();
$authors = $data['authors'];

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'],'/'));
$authorId = isset($request[1]) ? intval($request[1]) : null;

switch($method) {
    case 'GET':
        if ($authorId) {
            $author = array_filter($authors, fn($a) => $a['id'] === $authorId);
            echo json_encode($author ? array_values($author)[0] : ['error' => 'Author not found']);
        } else {
            echo json_encode($authors);
        }
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $newAuthor = [
            'id' => max(array_column($authors, 'id')) + 1,
            'name' => $input['name'],
            'nationality' => $input['nationality']
        ];
        echo json_encode(['message' => 'Author created', 'author' => $newAuthor]);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}
?>