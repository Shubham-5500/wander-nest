<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$pdo->exec(
    'INSERT INTO site_stats (id, total_hits) VALUES (1, 1)
     ON DUPLICATE KEY UPDATE total_hits = total_hits + 1'
);

$stmt = $pdo->query('SELECT total_hits FROM site_stats WHERE id = 1 LIMIT 1');
$row = $stmt->fetch();

echo json_encode([
    'ok' => true,
    'hits' => (int) ($row['total_hits'] ?? 0)
]);