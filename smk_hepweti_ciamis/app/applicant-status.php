<?php
require_role(['admin']);

$statusPages = [
    'pending-applicants' => [
        'status' => 'Menunggu',
        'title' => 'Pendaftar Menunggu Persetujuan',
        'description' => 'calon peserta didik menunggu persetujuan',
        'empty' => 'Tidak ada pendaftar yang menunggu persetujuan.',
    ],
    'rejected-applicants' => [
        'status' => 'Ditolak',
        'title' => 'Pendaftar Ditolak',
        'description' => 'calon peserta didik ditolak',
        'empty' => 'Tidak ada pendaftar yang ditolak.',
    ],
];
$pageData = $statusPages[$page] ?? null;

if ($pageData === null) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

$query = $pdo->prepare("
    SELECT name, origin_school
    FROM applicants
    WHERE status = ?
    ORDER BY name ASC
");
$query->execute([$pageData['status']]);
$applicants = $query->fetchAll();

page_title($pageData['title']);
?>
<div class="panel">
  <div class="panel-heading">
    <div>
      <h5>Daftar <?=e($pageData['title'])?></h5>
      <small><?=count($applicants)?> <?=e($pageData['description'])?>.</small>
    </div>
    <span class="count-badge"><?=count($applicants)?> pendaftar</span>
  </div>
  <?php if ($applicants): ?>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr><th>No.</th><th>Nama Peserta Didik</th><th>Asal Sekolah</th></tr>
        </thead>
        <tbody>
          <?php foreach ($applicants as $index => $applicant): ?>
            <tr>
              <td><?=number_format($index + 1)?></td>
              <td><?=e($applicant['name'])?></td>
              <td><?=e($applicant['origin_school'])?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="text-center text-muted py-4 mb-0"><?=e($pageData['empty'])?></p>
  <?php endif; ?>
</div>
<?php layout_footer(); ?>
