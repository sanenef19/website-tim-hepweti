<?php
require_role(['admin','guru','siswa']);
global $pdo;
$pdo->exec("CREATE TABLE IF NOT EXISTS events_hfc (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  event_date DATE NOT NULL,
  location VARCHAR(150) NOT NULL DEFAULT '',
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

if ($_SERVER['REQUEST_METHOD']==='POST' && can_manage()) {
  if (($_POST['action']??'')==='delete') {
    $pdo->prepare("DELETE FROM events_hfc WHERE id=?")->execute([(int)($_POST['id']??0)]);
    flash('Event berhasil dihapus.');
  } else {
    $title=post_string('title'); $date=post_string('event_date');
    if ($title && $date) {
      $pdo->prepare("INSERT INTO events_hfc(title,event_date,location,description) VALUES(?,?,?,?)")
          ->execute([$title,$date,post_string('location'),post_string('description')]);
      flash('Event berhasil ditambahkan.');
    } else flash('Nama event dan tanggal wajib diisi.','danger');
  }
  header('Location: '.url('event-hfc')); exit;
}
$events=$pdo->query("SELECT * FROM events_hfc ORDER BY event_date DESC")->fetchAll();
$featuredPrograms = [
  [
    'title' => 'Tahfizh Quran',
    'description' => 'Program penghafalan Al-Quran dengan target minimal 3 juz selama 3 tahun belajar.',
    'image' => 'program.webp',
  ],
  [
    'title' => 'Teknologi Informasi',
    'description' => 'Pembelajaran pemrograman, jaringan komputer, dan pengembangan aplikasi website.',
    'image' => 'program2.png',
  ],
  [
    'title' => 'Robotika & IoT',
    'description' => 'Pengembangan kompetensi dalam bidang robotika dan Internet of Things melalui berbagai proyek.',
    'image' => 'program3.jpg',
  ],
];
page_title('PROGRAM KEGIATAN SEKOLAH');
?>
<?php if (can_manage()): ?>
<div class="panel">
  <div class="panel-heading"><div><h5>Tambah Kegiatan Sekolah</h5><small>Isi data kegiatan SMK Hepweti Ciamis.</small></div></div>
  <form method="post" class="record-form">
    <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
    <div class="row g-3">
      <div class="col-md-5"><label class="form-label">Nama Kegiatan</label><input name="title" class="form-control" required></div>
      <div class="col-md-3"><label class="form-label">Tanggal</label><input type="date" name="event_date" class="form-control" required></div>
      <div class="col-md-4"><label class="form-label">Lokasi</label><input name="location" class="form-control"></div>
      <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3"></textarea></div>
      <div class="col-12"><button class="btn btn-primary">Simpan Kegiatan</button></div>
    </div>
  </form>
</div>
<?php endif; ?>
<div class="panel">
  <div class="panel-heading"><div><h5>Daftar Kegiatan</h5><small><?=count($events)?> kegiatan · <?=count($featuredPrograms)?> program unggulan.</small></div></div>
  <?php if (!$events && !$featuredPrograms): ?><p class="text-muted mb-0">Belum ada kegiatan.</p><?php endif; ?>
  <?php foreach ($events as $ev): ?>
  <div class="d-flex justify-content-between align-items-start border-bottom py-3">
    <div>
      <strong><?=e($ev['title'])?></strong>
      <div class="text-muted small"><?=e(date('d M Y',strtotime($ev['event_date'])))?><?= $ev['location'] ? ' · '.e($ev['location']) : '' ?></div>
      <?php if ($ev['description']): ?><p class="mb-0 mt-1"><?=nl2br(e($ev['description']))?></p><?php endif; ?>
    </div>
    <?php if (can_manage()): ?>
    <form method="post" onsubmit="return confirm('Hapus event ini?')">
      <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
      <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$ev['id']?>">
      <button class="btn btn-sm btn-outline-danger">Hapus</button>
    </form>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
  <?php foreach ($featuredPrograms as $program): ?>
  <div class="d-flex align-items-start gap-3 border-bottom py-3">
    <img
      src="<?=e(BASE_URL)?>/image/<?=e($program['image'])?>"
      alt="<?=e($program['title'])?>"
      class="rounded flex-shrink-0"
      style="width:96px;height:68px;object-fit:cover"
    >
    <div>
      <strong><?=e($program['title'])?></strong>
      <span class="badge text-bg-success ms-2">Program Unggulan</span>
      <p class="text-muted mb-0 mt-1"><?=e($program['description'])?></p>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php layout_footer();
