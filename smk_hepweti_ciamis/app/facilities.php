<?php
$facilities = [
    ['laptop', 'Laboratorium Komputer', 'Ruangan ber-AC dengan perangkat komputer terbaru dan koneksi internet cepat.'],
    ['house-door', 'Musholla', 'Tempat ibadah yang nyaman dengan fasilitas wudhu yang memadai.'],
    ['book', 'Perpustakaan', 'Koleksi buku lengkap dengan ruang baca yang nyaman dan sistem digital.'],
    ['wifi', 'WiFi Area Free', 'Akses internet nirkabel kecepatan tinggi di seluruh area sekolah.'],
];

page_title('Fasilitas Sekolah');
?>
<div class="panel">
  <div class="panel-heading">
    <div>
      <h5>Fasilitas Sekolah</h5>
      <small>Fasilitas untuk mendukung kegiatan belajar di SMK HEPWETI CIAMIS.</small>
    </div>
  </div>
  <div class="row g-3">
    <?php foreach ($facilities as [$icon, $name, $description]): ?>
      <div class="col-md-6 col-xl-4">
        <article class="border rounded-3 p-4 h-100 d-flex gap-3">
          <i class="bi bi-<?=e($icon)?> fs-3 text-primary" aria-hidden="true"></i>
          <div>
            <h6 class="fw-bold"><?=e($name)?></h6>
            <p class="text-muted mb-0"><?=e($description)?></p>
          </div>
        </article>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php layout_footer(); ?>
