<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/helpers.php';
require_login();
header('Content-Type: application/json; charset=utf-8');
$term = trim((string) ($_GET['q'] ?? ''));
$category = (int) ($_GET['category'] ?? 0);
$sql = <<<'SQL'
SELECT
    b.id,
    b.title,
    b.author,
    b.isbn,
    b.cover_url,
    b.stock,
    c.name AS category
FROM books AS b
JOIN categories AS c ON c.id = b.category_id
WHERE 1 = 1
SQL;
$params = [];
if ($term !== '') {
    $sql .= ' AND (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)';
    $needle = '%' . $term . '%';
    array_push($params, $needle, $needle, $needle);
}
if ($category) {
    $sql .= ' AND c.id=?';
    $params[] = $category;
}
$sql .= ' ORDER BY b.title LIMIT 60';
$stmt = db()->prepare($sql);
$stmt->execute($params);
echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
