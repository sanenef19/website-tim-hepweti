<?php
require_role(['admin','guru','siswa']);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_role(['admin','guru']);
    $q=$pdo->prepare('INSERT INTO grades(student_name,subject,semester,score,teacher_name) VALUES(?,?,?,?,?)');
    $q->execute([post_string('student_name'),post_string('subject'),post_string('semester'),(float)($_POST['score']??0),current_user()['name']]);
    flash('Nilai berhasil disimpan.'); header('Location: '.url('grades')); exit;
}
page_title('Nilai & Rapor');
$rows=$pdo->query('SELECT * FROM grades ORDER BY id DESC LIMIT 300')->fetchAll();
?>
<div class="panel"><div class="panel-heading"><div><h5>Data Nilai Siswa</h5><small>Nilai akademik berdasarkan mata pelajaran dan semester.</small></div></div>
<?php if(in_array(current_user()['role'],['admin','guru'],true)): ?><form method="post" class="record-form"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><div class="row g-3">
<div class="col-md-3"><label class="form-label">Nama Siswa</label><input name="student_name" class="form-control" required></div><div class="col-md-3"><label class="form-label">Mata Pelajaran</label><input name="subject" class="form-control" required></div><div class="col-md-2"><label class="form-label">Semester</label><select name="semester" class="form-select"><option>Ganjil</option><option>Genap</option></select></div><div class="col-md-2"><label class="form-label">Nilai</label><input name="score" type="number" min="0" max="100" class="form-control" required></div><div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary">Simpan Nilai</button></div></div></form><hr><?php endif; ?>
<div class="table-responsive"><table class="table"><thead><tr><th>Siswa</th><th>Mata Pelajaran</th><th>Semester</th><th>Nilai</th><th>Guru</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?=e($r['student_name'])?></td><td><?=e($r['subject'])?></td><td><?=e($r['semester'])?></td><td><b><?=e($r['score'])?></b></td><td><?=e($r['teacher_name'])?></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="5" class="text-center text-muted">Belum ada nilai.</td></tr><?php endif; ?></tbody></table></div></div><?php layout_footer(); ?>
