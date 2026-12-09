<?php
$data = json_decode(file_get_contents(__DIR__ . '/books.json'), true);

if (json_last_error() !== JSON_ERROR_NONE || !is_array($data) || !isset($data['books']) || !is_array($data['books'])) {
    die('Invalid JSON: ' . htmlspecialchars(json_last_error_msg(), ENT_QUOTES, 'UTF-8'));
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$totalCopies = 0;
$availableBooks = 0;
foreach ($data['books'] as $book) {
    $totalCopies += (int)$book['copies'];
    if ($book['available'] === true) {
        $availableBooks++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SLCB Library Catalog</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 32px; color: #243447; background: #f5f7fa; }
        h1 { color: #174a70; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #ccd5df; padding: 10px; text-align: left; }
        th { background: #174a70; color: white; }
        tr:nth-child(even) { background: #edf3f8; }
        small { display: block; color: #687789; margin-top: 4px; }
        .summary { margin-top: 18px; padding: 14px; background: white; border-left: 4px solid #174a70; }
    </style>
</head>
<body>
<h1>SLCB Library Catalog</h1>
<table>
    <thead>
        <tr><th>Title</th><th>Author</th><th>Year</th><th>Genres</th><th>Shelf</th><th>Status</th></tr>
    </thead>
    <tbody>
    <?php foreach ($data['books'] as $b): ?>
        <tr>
            <td><?= e($b['title']) ?>
                <?php if (isset($b['subtitle']) && $b['subtitle'] !== null && $b['subtitle'] !== ''): ?>
                    <small><?= e($b['subtitle']) ?></small>
                <?php endif; ?>
            </td>
            <td><?= e($b['author']) ?></td>
            <td><?= e($b['year']) ?></td>
            <td><?= e(implode(', ', $b['genres'])) ?></td>
            <td><?= e('Floor ' . $b['shelf']['floor'] . ' · ' . $b['shelf']['section']) ?></td>
            <td><?= $b['available'] === true ? 'Available' : 'Borrowed' ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div class="summary">
    <strong>Total copies:</strong> <?= e($totalCopies) ?><br>
    <strong>Available books:</strong> <?= e($availableBooks) ?>
</div>
</body>
</html>

