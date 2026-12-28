<?php
require_login();
page_title('Profil Sekolah');

$profile = school_profile_data($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_role(['admin', 'guru']);
    $vision = post_string('vision');
    $mission = implode("\n", array_filter(array_map('trim', preg_split('/\R/', post_string('mission')) ?: [])));
    $photoPath = $profile['photo_path'];

    if ($vision === '' || $mission === '') {
        flash('Visi dan Misi wajib diisi.', 'danger');
    } else {
        $upload = $_FILES['photo'] ?? null;
        $uploadError = null;

        if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($upload['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])) {
                $uploadError = 'Foto gagal diunggah. Silakan pilih ulang file foto.';
            } else {
                $fileSize = filesize($upload['tmp_name']);
                $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
                $extensions = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if ($fileSize === false || $fileSize > 5 * 1024 * 1024) {
                    $uploadError = 'Ukuran foto maksimal 5 MB.';
                } elseif (!isset($extensions[$mimeType])) {
                    $uploadError = 'Format foto harus JPG, PNG, atau WebP.';
                } else {
                    $uploadDirectory = __DIR__.'/../image/profile';
                    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
                        $uploadError = 'Folder penyimpanan foto tidak dapat dibuat.';
                    } else {
                        $fileName = bin2hex(random_bytes(16)).'.'.$extensions[$mimeType];
                        if (!move_uploaded_file($upload['tmp_name'], $uploadDirectory.'/'.$fileName)) {
                            $uploadError = 'Foto tidak dapat disimpan. Periksa izin folder image.';
                        } else {
                            $photoPath = 'image/profile/'.$fileName;
                        }
                    }
                }
            }
        }

        if ($uploadError) {
            flash($uploadError, 'danger');
        } else {
            $save = $pdo->prepare("
                INSERT INTO school_profile(id, vision, mission, photo_path) VALUES(1, ?, ?, ?)
                ON DUPLICATE KEY UPDATE vision = VALUES(vision), mission = VALUES(mission), photo_path = VALUES(photo_path)
            ");
            $save->execute([$vision, $mission, $photoPath]);
            audit_log($pdo, 'UPDATE', 'profil visi, misi, dan foto');
            flash('Profil sekolah berhasil disimpan.');
        }
    }
    header('Location: '.url('profile'));
    exit;
}

$missionItems = array_values(array_filter(array_map('trim', preg_split('/\R/', $profile['mission']) ?: [])));
?>
<div class="panel">
  <?php if (can_manage()): ?>
  <div class="d-flex justify-content-end mb-3 profile-actions">
    <button type="button" class="btn btn-outline-primary btn-sm" id="edit-profile-btn">
      <i class="bi bi-pencil-square me-1"></i>Edit
    </button>
  </div>
  <?php endif; ?>

  <img
    src="<?=e(BASE_URL)?>/<?=e($profile['photo_path'])?>"
    alt="Lingkungan SMK HEPWETI Ciamis"
    class="profile-school-photo rounded-3 shadow-sm mb-4"
  >

  <div class="row g-4" id="profile-view">
    <div class="col-md-6">
      <div class="h-100 pe-md-3">
        <h5>Visi</h5>
        <p class="mb-0">
          <?=e($profile['vision'])?>
        </p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="h-100 ps-md-3 profile-mission-column">
        <h5>Misi</h5>
        <ul class="mb-0 ps-3">
          <?php foreach ($missionItems as $item): ?>
          <li><?=e($item)?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>

  <?php if (can_manage()): ?>
  <form method="post" enctype="multipart/form-data" id="profile-edit-form" class="d-none">
    <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
    <div class="mb-4">
      <label class="form-label fw-semibold" for="profile-photo">Foto Sekolah</label>
      <input class="form-control" type="file" id="profile-photo" name="photo" accept="image/jpeg,image/png,image/webp">
      <small class="text-muted">Format JPG, PNG, atau WebP. Maksimal 5 MB. Kosongkan jika tidak ingin mengganti foto.</small>
    </div>
    <div class="row g-4">
      <div class="col-md-6">
        <label class="form-label fw-semibold" for="profile-vision">Visi</label>
        <textarea class="form-control" id="profile-vision" name="vision" rows="8" required><?=e($profile['vision'])?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold" for="profile-mission">Misi</label>
        <textarea class="form-control" id="profile-mission" name="mission" rows="8" required><?=e($profile['mission'])?></textarea>
        <small class="text-muted">Satu baris untuk satu butir misi.</small>
      </div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-4">
      <button type="button" class="btn btn-outline-secondary" id="cancel-profile-btn">Batal</button>
      <button type="submit" class="btn btn-primary"><i class="bi bi-floppy me-1"></i>Simpan</button>
    </div>
  </form>
  <script>
    (() => {
      const editButton = document.getElementById('edit-profile-btn');
      const cancelButton = document.getElementById('cancel-profile-btn');
      const view = document.getElementById('profile-view');
      const form = document.getElementById('profile-edit-form');

      editButton?.addEventListener('click', () => {
        view.classList.add('d-none');
        editButton.classList.add('d-none');
        form.classList.remove('d-none');
      });

      cancelButton?.addEventListener('click', () => {
        form.classList.add('d-none');
        view.classList.remove('d-none');
        editButton.classList.remove('d-none');
      });
    })();
  </script>
  <?php endif; ?>
</div>
<section class="school-contact-panel">
  <div class="school-contact-grid">
    <div>
      <h3>Informasi Kontak</h3>
      <div class="school-contact-row">
        <i class="bi bi-geo-alt" aria-hidden="true"></i>
        <div>
          <h4>Alamat</h4>
          <p>Jl. Siliwangi No. 258, Maleber, Kec. Ciamis, Kabupaten Ciamis, Jawa Barat 46214</p>
        </div>
      </div>
      <div class="school-contact-row">
        <i class="bi bi-telephone" aria-hidden="true"></i>
        <div>
          <h4>Telepon</h4>
          <p><a href="tel:+62895416132293">+62 895-4161-32293</a></p>
        </div>
      </div>
      <div class="school-contact-row">
        <i class="bi bi-envelope" aria-hidden="true"></i>
        <div>
          <h4>Email</h4>
          <p><a href="mailto:Hepweti@gmail.com">Hepweti@gmail.com</a></p>
        </div>
      </div>
      <div class="school-contact-row mb-0">
        <i class="bi bi-clock" aria-hidden="true"></i>
        <div>
          <h4>Jam Operasional</h4>
          <p>Senin-Jumat: 07.30 - 16.00 WIB</p>
          <p>Sabtu: 08.00 - 12.00 WIB</p>
        </div>
      </div>
    </div>
    <div class="school-contact-map">
      <h3>Lokasi Google Maps</h3>
      <iframe
        src="https://maps.google.com/maps?q=Jl.+Siliwangi+No.+258,+Maleber,+Kec.+Ciamis,+Kabupaten+Ciamis,+Jawa+Barat+46214&amp;t=&amp;z=16&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
        title="Peta Lokasi SMKS HEPWETI CIAMIS"
        aria-label="Peta digital lokasi SMKS HEPWETI CIAMIS"
        allowfullscreen
        referrerpolicy="no-referrer-when-downgrade"
      ></iframe>
      <a
        href="https://www.google.com/maps/search/?api=1&amp;query=SMKS+Hepweti+Ciamis+Jl.+Siliwangi+No.+258+Maleber+Ciamis"
        target="_blank"
        rel="noopener noreferrer"
      >Buka di Google Maps <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
    </div>
  </div>
</section>
<?php layout_footer(); ?>
