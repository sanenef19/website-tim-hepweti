<?php
require_role(['admin']);
page_title('Peserta Didik Diterima');

$acceptedStudents = $pdo->query("
    SELECT name, origin_school
    FROM applicants
    WHERE status = 'Diterima'
    ORDER BY name ASC
")->fetchAll();
?>
<div class="panel">
  <div class="panel-heading">
    <div>
      <h5>Daftar Peserta Didik yang Diterima</h5>
      <small><?=count($acceptedStudents)?> peserta didik diterima.</small>
    </div>
    <span class="count-badge"><?=count($acceptedStudents)?> peserta didik</span>
  </div>
  <?php if ($acceptedStudents): ?>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr><th>No.</th><th>Nama Peserta Didik</th><th>Asal Sekolah</th></tr>
        </thead>
        <tbody>
          <?php foreach ($acceptedStudents as $index => $student): ?>
            <tr>
              <td><?=number_format($index + 1)?></td>
              <td><?=e($student['name'])?></td>
              <td><?=e($student['origin_school'])?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="text-center text-muted py-4 mb-0">Belum ada peserta didik yang diterima.</p>
  <?php endif; ?>
</div>
<?php layout_footer(); ?>
