<?php
require __DIR__.'/module.php';
render_module($pdo, 'Data Kelas', 'classes', ['class_name' => ['label' => 'Nama Kelas', 'type' => 'text', 'required' => true], 'grade' => ['label' => 'Tingkat', 'type' => 'select', 'required' => true, 'options' => ['10' => 'X', '11' => 'XI', '12' => 'XII']], 'major' => ['label' => 'Jurusan', 'type' => 'text', 'required' => false], 'homeroom_teacher' => ['label' => 'Wali Kelas', 'type' => 'text', 'required' => false], 'academic_year' => ['label' => 'Tahun Pelajaran', 'type' => 'text', 'required' => false]]);
