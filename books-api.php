<?php
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents(__DIR__ . '/books.json'), true);
if (json_last_error() !== JSON_ERROR_NONE || !isset($data['books']) || !is_array($data['books'])) {
    http_response_code(500);
    echo json_encode(['error' => 'Invalid books.json: ' . json_last_error_msg()], JSON_PRETTY_PRINT);
    exit;
}

$books = $data['books'];

if (isset($_GET['genre']) && $_GET['genre'] !== '') {
    $genre = (string)$_GET['genre'];
    $books = array_filter($books, function ($book) use ($genre) {
        return in_array($genre, $book['genres'], true);
    });
}

if (isset($_GET['available']) && $_GET['available'] !== '') {
    $requested = strtolower((string)$_GET['available']);
    if ($requested === 'true' || $requested === 'false') {
        $wanted = ($requested === 'true');
        $books = array_filter($books, function ($book) use ($wanted) {
            return $book['available'] === $wanted;
        });
    }
}

$books = array_values($books);
echo json_encode(['count' => count($books), 'books' => $books], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

