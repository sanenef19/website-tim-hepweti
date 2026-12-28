<?php
require __DIR__.'/module.php';
render_module($pdo, 'E-learning', 'learning_materials', ['title' => ['label' => 'Judul Materi', 'type' => 'text', 'required' => true], 'subject' => ['label' => 'Mata Pelajaran', 'type' => 'text', 'required' => true], 'teacher_name' => ['label' => 'Nama Guru', 'type' => 'text', 'required' => false], 'class_name' => ['label' => 'Kelas', 'type' => 'text', 'required' => false], 'material_url' => ['label' => 'URL Materi', 'type' => 'url', 'required' => false], 'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'required' => false]]);
