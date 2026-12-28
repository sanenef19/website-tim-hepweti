<?php
require_role(['admin','guru']);
page_title('Cetak Laporan');
$counts=[];
foreach(['students'=>'Data Siswa','teachers'=>'Data Guru','attendance'=>'Absensi','grades'=>'Nilai','payments'=>'Pembayaran SPP','applicants'=>'Pendaftar PPDB'] as $t=>$label) {
    $counts[$label]=(int)$pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
}
?>
<div class="panel"><div class="panel-heading"><div><h5>Ringkasan Data Sekolah</h5><small>Pratinjau jumlah data yang tersimpan.</small></div><button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button></div>
<div class="row g-3"><?php foreach($counts as $label=>$n): ?><div class="col-6 col-md-4"><div class="stat-card"><div class="stat-number"><?=number_format($n)?></div><div class="stat-label"><?=e($label)?></div></div></div><?php endforeach; ?></div>
<div class="mt-4 print-only"><h3>SMK HEPWETI CIAMIS</h3><p>Laporan ringkasan sistem - <?=date('d-m-Y H:i')?></p></div>
</div><?php layout_footer(); ?>
