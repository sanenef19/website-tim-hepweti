<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

ensure_teacher_photo_column($pdo);
$rows = $pdo->query("
    SELECT name, photo_path
    FROM teachers
    WHERE photo_path IS NOT NULL AND TRIM(photo_path) <> ''
    ORDER BY name ASC
")->fetchAll();

$teachers = [];
foreach ($rows as $row) {
    $name = trim((string)$row['name']);
    $photoPath = (string)$row['photo_path'];
    $fileName = basename($photoPath);
    if (
        $name === '' ||
        $photoPath !== 'image/teachers/'.$fileName ||
        !preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $fileName)
    ) {
        continue;
    }

    $teachers[] = [
        'name' => $name,
        'photo' => BASE_URL.'/image/teachers/'.$fileName
    ];
}

echo json_encode(['teachers' => $teachers], JSON_UNESCAPED_UNICODE);
