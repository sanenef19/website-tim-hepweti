<?php
require __DIR__.'/module.php';
$majorNames = $pdo->query("
    SELECT name FROM majors
    UNION
    SELECT major FROM students WHERE major IS NOT NULL AND major <> ''
    ORDER BY name
")->fetchAll(PDO::FETCH_COLUMN);
$majorOptions = [];
foreach ($majorNames as $majorName) {
    $majorOptions[$majorName] = $majorName;
}

render_module($pdo, 'Data Siswa', 'students', ['nis' => ['label' => 'NIS', 'type' => 'text', 'required' => true], 'name' => ['label' => 'Nama Lengkap', 'type' => 'text', 'required' => true], 'gender' => ['label' => 'Jenis Kelamin', 'type' => 'select', 'required' => true, 'options' => ['L' => 'Laki-laki', 'P' => 'Perempuan']], 'class_name' => ['label' => 'Kelas', 'type' => 'text', 'required' => false], 'major' => ['label' => 'Jurusan', 'type' => 'select', 'required' => false, 'options' => $majorOptions], 'phone' => ['label' => 'No. HP', 'type' => 'text', 'required' => false], 'address' => ['label' => 'Alamat', 'type' => 'textarea', 'required' => false]], 'id DESC', 'NO.');
