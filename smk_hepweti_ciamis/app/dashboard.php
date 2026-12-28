<?php
page_title('Dashboard');
$stats = [];
foreach ([
 'Siswa'=>['students','id'],
 'Guru'=>['teachers','id'],
 'Kelas'=>['classes','id'],
 'Jurusan'=>['majors','id']
] as $label=>$cfg) {
 try { $stats[$label]=(int)$pdo->query("SELECT COUNT(*) FROM {$cfg[0]}")->fetchColumn(); } catch(Throwable $e) {$stats[$label]=0;}
}
$majorNames = $pdo->query('SELECT name FROM majors ORDER BY name ASC')->fetchAll(PDO::FETCH_COLUMN);
$applicantCounts = $pdo->query("
 SELECT
  SUM(CASE WHEN status = 'Diterima' THEN 1 ELSE 0 END) AS accepted,
  SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) AS pending,
  SUM(CASE WHEN status = 'Ditolak' THEN 1 ELSE 0 END) AS rejected
 FROM applicants
")->fetch();
?>
<div class="welcome-panel"><div><span class="pill">TAHUN PELAJARAN <?=date('Y')?> / <?=date('Y')+1?></span><h2>Selamat datang, <?=e(current_user()['name'])?> 👋</h2><p>Kelola aktivitas akademik SMK HEPWETI CIAMIS dari satu tempat.</p></div><div class="welcome-art"><img src="assets/logo2.png" alt="Logo SMK Hepweti" class="welcome-logo"></div></div>
<div class="row g-3 mt-1">
<?php foreach ($stats as $label=>$value): ?>
<div class="col-6 col-xl-3"><div class="stat-card">
<?php if ($label === 'Jurusan'): ?>
<div class="major-info d-flex flex-column flex-md-row align-items-stretch gap-3">
<div class="major-summary flex-shrink-0"><div class="stat-icon"><i class="bi bi-people"></i></div><div class="stat-number"><?=number_format($value)?></div><div class="stat-label">Total Jurusan</div></div>
<div class="major-list-wrap flex-grow-1 border-start ps-3"><ul class="major-list list-unstyled mb-0"><?php foreach ($majorNames as $majorName): ?><li class="border-bottom"><?=e($majorName)?></li><?php endforeach; ?></ul></div>
</div>
<?php else: ?>
<div class="stat-icon"><i class="bi bi-people"></i></div><div class="stat-number"><?=number_format($value)?></div><div class="stat-label">Total <?=e($label)?></div>
<?php endif; ?>
</div></div>
<?php endforeach; ?>
</div>
<div class="row g-3 mt-1">
<div class="col-xl-7"><div class="panel h-100">
<h5 class="text-center mb-3">JUMLAH CALON PESERTA DIDIK BARU</h5>
<div class="row g-3 text-center">
<div class="col-12 col-md-4"><?php if ((current_user()['role'] ?? '') === 'admin'): ?><a class="applicant-stat-link" href="<?=e(url('accepted-applicants'))?>" aria-label="Lihat daftar peserta didik yang diterima"><?php endif; ?><div class="p-3 rounded-3 border bg-light h-100"><h6 class="mb-2">DITERIMA</h6><div class="fs-3 fw-bold"><?=number_format((int)$applicantCounts['accepted'])?></div><?php if ((current_user()['role'] ?? '') === 'admin'): ?><small>Lihat nama peserta didik</small><?php endif; ?></div><?php if ((current_user()['role'] ?? '') === 'admin'): ?></a><?php endif; ?></div>
<div class="col-12 col-md-4"><?php if ((current_user()['role'] ?? '') === 'admin'): ?><a class="applicant-stat-link applicant-stat-link--pending" href="<?=e(url('pending-applicants'))?>" aria-label="Lihat daftar peserta didik yang menunggu persetujuan"><?php endif; ?><div class="p-3 rounded-3 border bg-light h-100"><h6 class="mb-2">MENUNGGU PERSETUJUAN</h6><div class="fs-3 fw-bold"><?=number_format((int)$applicantCounts['pending'])?></div><?php if ((current_user()['role'] ?? '') === 'admin'): ?><small>Lihat nama peserta didik</small><?php endif; ?></div><?php if ((current_user()['role'] ?? '') === 'admin'): ?></a><?php endif; ?></div>
<div class="col-12 col-md-4"><?php if ((current_user()['role'] ?? '') === 'admin'): ?><a class="applicant-stat-link applicant-stat-link--rejected" href="<?=e(url('rejected-applicants'))?>" aria-label="Lihat daftar peserta didik yang ditolak"><?php endif; ?><div class="p-3 rounded-3 border bg-light h-100"><h6 class="mb-2">DITOLAK</h6><div class="fs-3 fw-bold text-danger"><?=number_format((int)$applicantCounts['rejected'])?></div><?php if ((current_user()['role'] ?? '') === 'admin'): ?><small>Lihat nama peserta didik</small><?php endif; ?></div><?php if ((current_user()['role'] ?? '') === 'admin'): ?></a><?php endif; ?></div>
</div></div></div>
<div class="col-xl-5"><div class="panel h-100"><div class="panel-heading"><div><h5>Akses Cepat</h5><small>Menu yang sering digunakan</small></div><i class="bi bi-lightning-charge"></i></div>
<div class="quick-grid">
<a href="<?=e(url('students'))?>"><i class="bi bi-person-lines-fill"></i><span>Data Siswa</span></a>
<a href="<?=e(url('ppdb'))?>"><i class="bi bi-person-plus"></i><span>Calon Murid</span></a>
<a href="<?=e(url('grades'))?>"><i class="bi bi-journal-check"></i><span>Nilai</span></a>
<a href="<?=e(url('teachers'))?>"><i class="bi bi-person-badge"></i><span>Data Guru</span></a>
<a href="<?=e(url('event-hfc'))?>"><i class="bi bi-calendar-event"></i><span>PROGRAM KEGIATAN SEKOLAH</span></a>
<a href="<?=e(url('reports'))?>"><i class="bi bi-file-pdf"></i><span>Laporan</span></a>
</div></div></div></div>
<?php layout_footer(); ?>
