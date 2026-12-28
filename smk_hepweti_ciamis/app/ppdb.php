<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_applicant_status'])) {
    require_role(['admin']);
    $applicantId = filter_var($_POST['applicant_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $decision = post_string('decision');

    if ($applicantId === false || !in_array($decision, ['Diterima', 'Ditolak'], true)) {
        flash('Data keputusan pendaftar tidak valid.', 'danger');
    } else {
        try {
            $pdo->beginTransaction();
            $find = $pdo->prepare('SELECT id, name, nisn, gender, phone, major_choice, status FROM applicants WHERE id = ? FOR UPDATE');
            $find->execute([$applicantId]);
            $applicant = $find->fetch();

            if (!$applicant) {
                $pdo->rollBack();
                flash('Pendaftar tidak ditemukan.', 'danger');
            } elseif ($decision === 'Ditolak') {
                if ($applicant['status'] !== 'Menunggu') {
                    $pdo->rollBack();
                    flash('Hanya pendaftar yang masih menunggu dapat ditolak.', 'danger');
                } else {
                    $update = $pdo->prepare("UPDATE applicants SET status = 'Ditolak' WHERE id = ?");
                    $update->execute([$applicantId]);
                    audit_log($pdo, 'UPDATE', 'applicants #'.$applicantId.' status diubah menjadi Ditolak');
                    $pdo->commit();
                    flash('Pendaftar ditolak dan datanya tetap tersimpan.');
                }
            } else {
                if ($applicant['status'] === 'Ditolak') {
                    $pdo->rollBack();
                    flash('Pendaftar yang sudah ditolak tidak dapat diterima.', 'danger');
                } else {
                    $majorLength = preg_match_all('/./us', $applicant['major_choice']);
                    if (
                        trim($applicant['nisn']) === '' ||
                        trim($applicant['name']) === '' ||
                        !in_array($applicant['gender'], ['L', 'P'], true) ||
                        $majorLength === false ||
                        $majorLength > 100
                    ) {
                        $pdo->rollBack();
                        flash('Data pendaftar belum lengkap atau pilihan jurusan melebihi batas Data Siswa.', 'danger');
                    } else {
                        $student = $pdo->prepare('SELECT id FROM students WHERE nis = ?');
                        $student->execute([$applicant['nisn']]);
                        $existingStudent = $student->fetch();

                        if ($existingStudent && $applicant['status'] === 'Diterima') {
                            $pdo->commit();
                            flash('Pendaftar ini sudah diterima dan tercatat di Data Siswa.', 'info');
                        } elseif ($existingStudent) {
                            $pdo->rollBack();
                            flash('NIS/NISN sudah digunakan di Data Siswa. Data pendaftar tetap tersimpan.', 'danger');
                        } else {
                            $insert = $pdo->prepare('INSERT INTO students(nis, name, gender, major, phone) VALUES(?, ?, ?, ?, ?)');
                            $insert->execute([
                                $applicant['nisn'],
                                $applicant['name'],
                                $applicant['gender'],
                                $applicant['major_choice'],
                                $applicant['phone']
                            ]);
                            $update = $pdo->prepare("UPDATE applicants SET status = 'Diterima' WHERE id = ?");
                            $update->execute([$applicantId]);
                            audit_log($pdo, 'CREATE', 'students from applicant #'.$applicantId);
                            $pdo->commit();
                            flash('Pendaftar diterima dan berhasil ditambahkan ke Data Siswa.');
                        }
                    }
                }
            }
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ((int)($e->errorInfo[1] ?? 0) === 1062) {
                flash('NIS/NISN sudah digunakan di Data Siswa. Data pendaftar tetap tersimpan.', 'danger');
            } else {
                throw $e;
            }
        }
    }

    header('Location: '.url('ppdb'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q=$pdo->prepare('INSERT INTO applicants(name,nisn,gender,origin_school,phone,major_choice,status) VALUES(?,?,?,?,?,?,?)');
    $q->execute([post_string('name'),post_string('nisn'),post_string('gender'),post_string('origin_school'),post_string('phone'),post_string('major_choice'),'Menunggu']);
    flash('Anda Sudah Mendaftar!!!'); header('Location: '.url('ppdb')); exit;
}
if (current_user()) {
    require_role(['admin']); page_title('PPDB Online');
    $rows=$pdo->query("SELECT * FROM applicants WHERE status = 'Menunggu' ORDER BY id DESC")->fetchAll();
    $acceptedRows=$pdo->query("SELECT * FROM applicants WHERE status = 'Diterima' ORDER BY id DESC")->fetchAll();
    $rejectedRows=$pdo->query("SELECT * FROM applicants WHERE status = 'Ditolak' ORDER BY id DESC")->fetchAll();
    ?><div class="panel"><div class="panel-heading"><div><h5>Pendaftar Baru</h5><small>Data calon peserta didik baru.</small></div><span class="count-badge"><?=count($rows)?> pendaftar</span></div>
    <div class="table-responsive"><table class="table"><thead><tr><th>Nama</th><th>NISN</th><th>Asal Sekolah</th><th>HP</th><th>Pilihan Jurusan</th><th>Status</th><th>Terima</th><th>Tolak</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['nisn'])?></td><td><?=e($r['origin_school'])?></td><td><?=e($r['phone'])?></td><td><?=e($r['major_choice'])?></td><td><?=e($r['status'])?></td>
    <td><form method="post"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="update_applicant_status" value="1"><input type="hidden" name="applicant_id" value="<?=e($r['id'])?>"><input type="hidden" name="decision" value="Diterima"><button class="btn btn-sm btn-success" type="submit" onclick="return confirm('Terima pendaftar dan masukkan ke Data Siswa?')">Terima</button></form></td>
    <td><form method="post"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="update_applicant_status" value="1"><input type="hidden" name="applicant_id" value="<?=e($r['id'])?>"><input type="hidden" name="decision" value="Ditolak"><button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Tolak pendaftar ini? Datanya akan tetap tersimpan dengan status Ditolak.')" >Tolak</button></form></td>
    </tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="8" class="text-center text-muted py-4">Belum ada pendaftar baru.</td></tr><?php endif; ?></tbody></table></div></div>
    <div class="panel"><div class="panel-heading"><div><h5>CALON PENDAFTAR YANG DITERIMA</h5><small>Data calon peserta didik yang telah diterima.</small></div><span class="count-badge">Diterima · <?=count($acceptedRows)?> pendaftar</span></div>
    <div class="table-responsive"><table class="table"><thead><tr><th>Nama</th><th>NISN</th><th>Asal Sekolah</th><th>HP</th><th>Pilihan Jurusan</th><th>Status</th></tr></thead><tbody><?php foreach($acceptedRows as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['nisn'])?></td><td><?=e($r['origin_school'])?></td><td><?=e($r['phone'])?></td><td><?=e($r['major_choice'])?></td><td><span class="badge bg-success"><?=e($r['status'])?></span></td></tr><?php endforeach; ?><?php if(!$acceptedRows): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada calon pendaftar yang diterima.</td></tr><?php endif; ?></tbody></table></div></div>
    <div class="panel"><div class="panel-heading"><div><h5>CALON PENDAFTAR YANG DITOLAK</h5><small>Data calon peserta didik yang telah ditolak.</small></div><span class="count-badge">Ditolak · <?=count($rejectedRows)?> pendaftar</span></div>
    <div class="table-responsive"><table class="table"><thead><tr><th>Nama</th><th>NISN</th><th>Asal Sekolah</th><th>HP</th><th>Pilihan Jurusan</th><th>Status</th></tr></thead><tbody><?php foreach($rejectedRows as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['nisn'])?></td><td><?=e($r['origin_school'])?></td><td><?=e($r['phone'])?></td><td><?=e($r['major_choice'])?></td><td><span class="badge bg-danger"><?=e($r['status'])?></span></td></tr><?php endforeach; ?><?php if(!$rejectedRows): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada calon pendaftar yang ditolak.</td></tr><?php endif; ?></tbody></table></div></div><?php layout_footer();
} else {
    layout_header('PPDB Online');
    $majors = $pdo->query('SELECT code, name FROM majors ORDER BY name ASC')->fetchAll();
    ?><div class="login-screen"><div class="login-card ppdb-card"><div class="login-logo"><i class="bi bi-mortarboard-fill"></i></div><div class="eyebrow text-center">PENERIMAAN PESERTA DIDIK BARU</div><h2 class="text-center">Daftar Sekarang</h2><p class="text-center text-muted">SMK HEPWETI CIAMIS</p>
    <form method="post"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input class="form-control" name="name" required></div><div class="col-md-6"><label class="form-label">NISN/NIS</label><input class="form-control" name="nisn" required></div>
    <div class="col-md-6"><label class="form-label">Jenis Kelamin</label><select class="form-select" name="gender"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div><div class="col-md-6"><label class="form-label">Asal Sekolah</label><input class="form-control" name="origin_school" required></div>
    <div class="col-md-6"><label class="form-label">Nomor HP / WhatsApp</label><input class="form-control" name="phone" required></div><div class="col-md-6"><label class="form-label">Pilihan Jurusan</label><select class="form-select" name="major_choice" required><option value="" disabled selected>Pilih jurusan</option><?php foreach ($majors as $major): ?><option value="<?=e($major['name'])?>"><?=e($major['name'])?><?=e($major['code'] ? ' ('.$major['code'].')' : '')?></option><?php endforeach; ?></select></div>
    </div><button class="btn btn-primary w-100 mt-4">Kirim Pendaftaran</button></form><div class="text-center mt-3"><a href="<?=e(url('login'))?>">Login Admin</a></div></div></div><?php layout_footer();
}
