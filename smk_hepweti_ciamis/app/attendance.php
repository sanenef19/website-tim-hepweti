<?php
require_role(['admin','guru','siswa']);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $student=post_string('student_name'); $date=post_string('attendance_date'); $status=post_string('status'); $note=post_string('note');
    if ($student && $date && in_array($status,['Hadir','Izin','Sakit','Alpa'],true)) {
        $q=$pdo->prepare('INSERT INTO attendance(student_name,attendance_date,status,note,created_by) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status),note=VALUES(note)');
        $q->execute([$student,$date,$status,$note,current_user()['id']]); flash('Absensi berhasil disimpan.'); header('Location: '.url('attendance')); exit;
    }
}
page_title('Absensi Online');
$rows=$pdo->query('SELECT * FROM attendance ORDER BY attendance_date DESC,id DESC LIMIT 250')->fetchAll();
?>
<div class="panel"><div class="panel-heading"><div><h5>Input Absensi</h5><small>Catat kehadiran siswa per tanggal.</small></div></div>
<?php if(in_array(current_user()['role'],['admin','guru'],true)): ?>
<form method="post" class="record-form"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><div class="row g-3">
<div class="col-md-3"><label class="form-label">Nama Siswa</label><input class="form-control" name="student_name" required></div>
<div class="col-md-3"><label class="form-label">Tanggal</label><input class="form-control" type="date" name="attendance_date" value="<?=date('Y-m-d')?>" required></div>
<div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="status"><option>Hadir</option><option>Izin</option><option>Sakit</option><option>Alpa</option></select></div>
<div class="col-md-3"><label class="form-label">Catatan</label><input class="form-control" name="note"></div><div class="col-md-1 d-flex align-items-end"><button class="btn btn-primary">Simpan</button></div>
</div></form><hr>
<?php endif; ?>
<div class="table-responsive"><table class="table"><thead><tr><th>Tanggal</th><th>Nama Siswa</th><th>Status</th><th>Catatan</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?=e($r['attendance_date'])?></td><td><?=e($r['student_name'])?></td><td><span class="role-chip"><?=e($r['status'])?></span></td><td><?=e($r['note'])?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="4" class="text-center text-muted">Belum ada catatan absensi.</td></tr><?php endif; ?>
</tbody></table></div></div><?php layout_footer(); ?>
