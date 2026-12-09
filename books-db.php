<?php
header('Content-Type: application/json; charset=utf-8');
mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli('localhost', 'root', '', 'ipt2');
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed'], JSON_PRETTY_PRINT);
    exit;
}
$conn->set_charset('utf8mb4');

$result = $conn->query('SELECT isbn, title, author, year, copies, available, subtitle, genres, shelf_floor, shelf_section FROM books');
if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Database query failed'], JSON_PRETTY_PRINT);
    $conn->close();
    exit;
}

$rows = $result->fetch_all(MYSQLI_ASSOC);
$books = [];

foreach ($rows as $row) {
    $genreList = array_map('trim', explode(',', (string)$row['genres']));
    $books[] = [
        'isbn' => (string)$row['isbn'],
        'title' => (string)$row['title'],
        'author' => (string)$row['author'],
        'year' => (int)$row['year'],
        'copies' => (int)$row['copies'],
        'available' => ((int)$row['available'] === 1),
        'subtitle' => $row['subtitle'] === null ? null : (string)$row['subtitle'],
        'genres' => $genreList,
        'shelf' => [
            'floor' => (int)$row['shelf_floor'],
            'section' => (string)$row['shelf_section']
        ]
    ];
}

echo json_encode(['count' => count($books), 'books' => $books], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
$conn->close();

