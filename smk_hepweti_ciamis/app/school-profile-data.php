<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$profile = school_profile_data($pdo);
$missionItems = array_values(array_filter(array_map('trim', preg_split('/\R/', $profile['mission']) ?: [])));

echo json_encode([
    'vision' => $profile['vision'],
    'mission' => $missionItems,
    'photo' => BASE_URL.'/'.$profile['photo_path']
], JSON_UNESCAPED_UNICODE);
