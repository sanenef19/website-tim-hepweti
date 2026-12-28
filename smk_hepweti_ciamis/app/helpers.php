<?php
function layout_header(string $title): void {
    $user = current_user();
    $flash = get_flash();
    ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($title)?> | <?=e(APP_NAME)?></title><link rel="icon" type="image/png" href="<?=e(BASE_URL)?>/assets/logo2.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?=e(BASE_URL)?>/assets/style.css?v=<?=e((string)filemtime(__DIR__.'/../assets/style.css'))?>" rel="stylesheet">
</head>
<body>
<div class="app-shell">
<?php if ($user): ?>
<aside class="sidebar">
  <div class="brand"><div class="brand-icon"><img src="assets/logo2.png" alt="Logo SMK Hepweti" style="width:42px;height:42px;object-fit:contain"></div><div><b>SMK HEPWETI</b><small>School Management</small></div></div>
  <div class="nav-label">MENU UTAMA</div>
  <nav class="side-nav">
  <?php
  $menus = [
    ['dashboard','grid-1x2','Dashboard',['admin','guru','siswa']],
    ['teachers','person-badge','Data Guru',['admin']],
    ['students','people','Data Siswa',['admin','guru']],
    ['profile','person-circle','Profil Sekolah',['admin','guru','siswa']],
    ['facilities','buildings','Fasilitas Sekolah',['admin','guru','siswa']],
    ['majors','diagram-3','Program Keahlian',['admin']],
    ['classes','building','Data Kelas',['admin','guru']],
    ['grades','journal-check','Nilai & Rapor',['admin','guru','siswa']],
    ['internships','briefcase','PKL / Prakerin',['admin','guru','siswa']],
    ['ppdb','person-plus','PPDB Online',['admin']],
        ['event-hfc','calendar-event','PROGRAM KEGIATAN SEKOLAH',['admin','guru','siswa']],
    ['reports','file-earmark-pdf','Cetak Laporan',['admin','guru']],
    ['users','shield-lock','Pengguna',['admin']]
  ];
  foreach ($menus as [$slug,$icon,$label,$roles]) {
    if (in_array($user['role'],$roles,true)) {
      $active = ($_GET['page'] ?? 'dashboard') === $slug ? 'active' : '';
      echo '<a class="side-link '.$active.'" href="'.e(url($slug)).'"><i class="bi bi-'.$icon.'"></i><span>'.e($label).'</span></a>';
    }
  }
  ?>
  </nav>
  <div class="sidebar-bottom"><div class="school-mini">SMK HEPWETI CIAMIS<br><small>Tahun Pelajaran <?=date('Y')?>/<?=date('Y')+1?></small></div></div>
</aside>
<?php endif; ?>
<main class="main-area">
<?php if ($user): ?>
<header class="topbar">
  <div><h1><?=e($title)?></h1></div>
  <div class="user-menu"><div class="avatar"><?=e(strtoupper(substr($user['name'],0,1)))?></div><div><b><?=e($user['name'])?></b><small><?=e(ucfirst($user['role']))?></small></div><a class="btn btn-light btn-sm ms-2" href="<?=e(url('logout'))?>" title="Keluar"><i class="bi bi-box-arrow-right"></i></a></div>
</header>
<?php endif; ?>
<div class="content-wrap">
<?php if ($flash): ?><div class="alert alert-<?=e($flash['type'])?> alert-dismissible fade show"><?=e($flash['message'])?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php
}
function layout_footer(): void { ?>
</div></main></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?=e(BASE_URL)?>/assets/app.js?v=<?=e((string)filemtime(__DIR__.'/../assets/app.js'))?>"></script>
</body></html>
<?php }
function page_title(string $title): void { layout_header($title); }
function post_string(string $key): string { return trim((string)($_POST[$key] ?? '')); }
function can_manage(): bool { return in_array(current_user()['role'] ?? '', ['admin','guru'], true); }

function ensure_teacher_photo_column(PDO $pdo): void {
    $photoColumn = $pdo->query("SHOW COLUMNS FROM teachers LIKE 'photo_path'")->fetch();
    if (!$photoColumn) {
        $pdo->exec('ALTER TABLE teachers ADD photo_path VARCHAR(255) NULL');
    }
}

function school_profile_data(PDO $pdo): array {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS school_profile (
         id TINYINT PRIMARY KEY,
         vision TEXT NOT NULL,
         mission TEXT NOT NULL,
         photo_path VARCHAR(255) NOT NULL DEFAULT 'image/tentang.webp',
         updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");

    $photoColumn = $pdo->query("SHOW COLUMNS FROM school_profile LIKE 'photo_path'")->fetch();
    if (!$photoColumn) {
        $pdo->exec("ALTER TABLE school_profile ADD photo_path VARCHAR(255) NOT NULL DEFAULT 'image/tentang.webp'");
    }

    $defaultVision = 'Menjadikan SMK HEPWETI Ciamis sebagai pusat pencetak wirausahawan muda yang kreatif, inovatif, dan berkarakter Teknopreneur di tahun 2030.';
    $defaultMission = implode("\n", [
        'Mengembangkan pembelajaran project based learning yang berbasis produk nyata dan kebutuhan pasar',
        'Mewujudkan SMK HEPWETI Ciamis sebagai teaching industry yang produknya dijual dan menguntungkan',
        'Menanamkan nilai mandiri, kreatif, dan pantang menyerah melalui program kewirausahaan',
        'Menerapkan digital marketing untuk memasarkan produk siswa ke pasar lokal dan nasional',
        'Membentuk lulusan yang beriman, beretika, dan cinta produk Indonesia'
    ]);

    $stmt = $pdo->prepare('SELECT vision, mission, photo_path FROM school_profile WHERE id = 1');
    $stmt->execute();
    $profile = $stmt->fetch();

    if (!$profile) {
        $insert = $pdo->prepare('INSERT INTO school_profile(id, vision, mission) VALUES(1, ?, ?)');
        $insert->execute([$defaultVision, $defaultMission]);
        return ['vision' => $defaultVision, 'mission' => $defaultMission, 'photo_path' => 'image/tentang.webp'];
    }

    return $profile;
}

