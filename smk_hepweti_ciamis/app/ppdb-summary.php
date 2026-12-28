<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$rows = $pdo->query("
    SELECT COALESCE(NULLIF(TRIM(major_choice), ''), 'Belum memilih') AS major,
           COUNT(*) AS total
    FROM applicants
    GROUP BY COALESCE(NULLIF(TRIM(major_choice), ''), 'Belum memilih')
    ORDER BY major ASC
")->fetchAll();

$majors = array_map(static function (array $row): array {
    return ['name' => $row['major'], 'total' => (int)$row['total']];
}, $rows);

echo json_encode([
    'total' => array_sum(array_column($majors, 'total')),
    'majors' => $majors
], JSON_UNESCAPED_UNICODE);
