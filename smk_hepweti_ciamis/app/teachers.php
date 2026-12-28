<?php
ensure_teacher_photo_column($pdo);
require __DIR__.'/module.php';
render_module($pdo, 'Data Guru', 'teachers', [
    'nip' => ['label' => 'NIP / NUPTK', 'type' => 'text', 'required' => false],
    'name' => ['label' => 'Nama Guru', 'type' => 'text', 'required' => true],
    'subject' => ['label' => 'Mata Pelajaran', 'type' => 'text', 'required' => false],
    'phone' => ['label' => 'No. HP', 'type' => 'text', 'required' => false],
    'email' => ['label' => 'Email', 'type' => 'email', 'required' => false],
    'photo_path' => [
        'label' => 'Foto Guru',
        'type' => 'file',
        'accept' => 'image/jpeg,image/png,image/webp',
        'upload_dir' => 'image/teachers',
        'max_size' => 5 * 1024 * 1024,
        'mime_types' => ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'],
        'display' => 'image'
    ]
]);
