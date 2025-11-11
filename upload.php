<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulate file upload
    echo json_encode([
        'message' => 'File uploaded successfully',
        'filename' => 'book_cover_' . time() . '.jpg',
        'path' => '/uploads/book_covers/'
    ]);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>