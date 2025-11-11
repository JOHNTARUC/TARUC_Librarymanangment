<?php
class DatabaseConfig {
    public static function getSampleData() {
        return [
            'books' => [
                ['id' => 1, 'title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'isbn' => '978-0-7432-7356-5'],
                ['id' => 2, 'title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'isbn' => '978-0-06-112008-4'],
                ['id' => 3, 'title' => '1984', 'author' => 'George Orwell', 'isbn' => '978-0-452-28423-4']
            ],
            'authors' => [
                ['id' => 1, 'name' => 'F. Scott Fitzgerald', 'nationality' => 'American'],
                ['id' => 2, 'name' => 'Harper Lee', 'nationality' => 'American'],
                ['id' => 3, 'name' => 'George Orwell', 'nationality' => 'British']
            ],
            'users' => [
                ['id' => 1, 'username' => 'admin', 'email' => 'admin@library.com'],
                ['id' => 2, 'username' => 'librarian', 'email' => 'lib@library.com'],
                ['id' => 3, 'username' => 'user', 'email' => 'user@example.com']
            ],
            'loans' => [
                ['id' => 1, 'user_id' => 3, 'book_id' => 1, 'borrowed_date' => '2024-01-15', 'returned' => false]
            ],
            'reviews' => [
                ['id' => 1, 'book_id' => 1, 'user_id' => 3, 'rating' => 5, 'comment' => 'Excellent book!']
            ]
        ];
    }
}
?>