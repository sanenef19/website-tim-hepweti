<?php
require __DIR__.'/module.php';
render_module($pdo, 'Program Keahlian', 'majors', ['code' => ['label' => 'Kode Jurusan', 'type' => 'text', 'required' => true], 'name' => ['label' => 'Nama Program Keahlian', 'type' => 'text', 'required' => true], 'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'required' => false]]);
