<?php
require_role(['admin']);
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['delete_user'])) {
    $deleteId=(int)$_POST['delete_user'];
    if ($deleteId<=0) {
        flash('Akun tidak valid.','danger');
    } elseif ($deleteId===(int)current_user()['id']) {
        flash('Akun yang sedang digunakan tidak dapat dihapus.','danger');
    } else {
        $q=$pdo->prepare('DELETE FROM users WHERE id=?');
        $q->execute([$deleteId]);
        if ($q->rowCount()) {
            audit_log($pdo,'DELETE','users #'.$deleteId);
            flash('Akun berhasil dihapus.');
        } else {
            flash('Akun tidak ditemukan.','danger');
        }
    }
    header('Location: '.url('users'));exit;
}
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['change_user_email'])) {
    $userId=filter_var($_POST['user_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    $newEmail=post_string('new_email');
    if ($userId===false) {
        flash('Akun tidak valid.','danger');
    } elseif (!filter_var($newEmail,FILTER_VALIDATE_EMAIL)) {
        flash('Masukkan alamat email yang valid.','danger');
    } else {
        $find=$pdo->prepare('SELECT email FROM users WHERE id=?');
        $find->execute([$userId]);
        $user=$find->fetch();
        if (!$user) {
            flash('Akun tidak ditemukan.','danger');
        } elseif (strcasecmp($user['email'],$newEmail)===0) {
            flash('Alamat email tidak berubah.','info');
        } else {
            try {
                $update=$pdo->prepare('UPDATE users SET email=? WHERE id=?');
                $update->execute([$newEmail,$userId]);
                audit_log($pdo,'UPDATE','email users #'.$userId);
                if ((int)$userId===(int)current_user()['id']) {
                    $_SESSION['user']['email']=$newEmail;
                }
                flash('Alamat email berhasil diganti.');
            } catch (PDOException $e) {
                if ((string)$e->getCode()==='23000' && (int)($e->errorInfo[1]??0)===1062) {
                    flash('Alamat email sudah digunakan.','danger');
                } else {
                    throw $e;
                }
            }
        }
    }
    header('Location: '.url('users'));exit;
}
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['change_user_password'])) {
    $userId=filter_var($_POST['user_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    $newPassword=(string)($_POST['new_password']??'');
    if ($userId===false) {
        flash('Akun tidak valid.','danger');
    } elseif (strlen($newPassword)<8) {
        flash('Password baru minimal 8 karakter.','danger');
    } else {
        $q=$pdo->prepare('UPDATE users SET password=? WHERE id=?');
        $q->execute([password_hash($newPassword,PASSWORD_DEFAULT),$userId]);
        if ($q->rowCount()) {
            audit_log($pdo,'UPDATE','password users #'.$userId);
            flash('Password pengguna berhasil diganti.');
        } else {
            flash('Akun tidak ditemukan.','danger');
        }
    }
    header('Location: '.url('users'));exit;
}
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=post_string('name');$email=post_string('email');$role=post_string('role');$pass=(string)($_POST['password']??'');
    if($name && filter_var($email,FILTER_VALIDATE_EMAIL) && strlen($pass)>=8 && in_array($role,['admin','guru','siswa'],true)) {
        $q=$pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)');
        try{$q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),$role]);flash('Pengguna berhasil dibuat.');}catch(PDOException $e){flash('Email sudah digunakan.','danger');}
        header('Location: '.url('users'));exit;
    } else flash('Lengkapi data. Password minimal 8 karakter.','danger');
}
page_title('Manajemen Pengguna');$rows=$pdo->query('SELECT id,name,email,role,is_active,created_at FROM users ORDER BY id DESC')->fetchAll();
?>
<div class="panel"><div class="panel-heading"><div><h5>Tambah Akun</h5><small>Buat akun Admin, Guru, atau Siswa.</small></div></div><form method="post" class="record-form"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><div class="row g-3">
<div class="col-md-3"><label class="form-label">Nama</label><input class="form-control" name="name" required></div><div class="col-md-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div><div class="col-md-2"><label class="form-label">Peran</label><select class="form-select" name="role"><option>admin</option><option>guru</option><option>siswa</option></select></div><div class="col-md-2"><label class="form-label" for="new-user-password">Password</label><div class="password-field"><input class="form-control" id="new-user-password" type="password" name="password" minlength="8" required><button class="password-toggle" type="button" data-password-toggle aria-controls="new-user-password" aria-label="Tampilkan password" aria-pressed="false"><i class="bi bi-eye-slash" aria-hidden="true"></i></button></div></div><div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary">Buat Akun</button></div></div></form><hr>
<div class="table-responsive"><table class="table"><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Ganti Password</th><th>Hapus</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['email'])?><details class="user-email-change"><summary class="user-email-change-label">Ganti Email</summary><form method="post" class="user-email-change-form"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="change_user_email" value="1"><input type="hidden" name="user_id" value="<?=e($r['id'])?>"><input class="form-control form-control-sm" type="email" name="new_email" required placeholder="Email baru" aria-label="Email baru untuk <?=e($r['name'])?>"><button class="btn btn-sm btn-outline-primary" type="submit" data-confirm="Ganti alamat email akun ini?">Simpan</button></form></details></td><td><?=e($r['role'])?></td><td><?= $r['is_active']?'Aktif':'Nonaktif' ?></td><td><form method="post" class="d-flex align-items-center gap-2"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="change_user_password" value="1"><input type="hidden" name="user_id" value="<?=e($r['id'])?>"><div class="password-field"><input class="form-control form-control-sm" id="user-password-<?=e($r['id'])?>" type="password" name="new_password" minlength="8" required placeholder="Min. 8 karakter" aria-label="Password baru untuk <?=e($r['name'])?>"><button class="password-toggle" type="button" data-password-toggle aria-controls="user-password-<?=e($r['id'])?>" aria-label="Tampilkan password" aria-pressed="false"><i class="bi bi-eye-slash" aria-hidden="true"></i></button></div><button class="btn btn-sm btn-outline-primary" type="submit" data-confirm="Ganti password akun ini?">Simpan</button></form></td><td><?php if((int)$r['id']===(int)current_user()['id']): ?><button class="btn btn-sm btn-outline-secondary" type="button" disabled title="Akun yang sedang digunakan tidak dapat dihapus" aria-label="Akun sendiri tidak dapat dihapus"><i class="bi bi-trash"></i></button><?php else: ?><form method="post" class="d-inline"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="delete_user" value="<?=e($r['id'])?>"><button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="Hapus akun ini? Tindakan ini tidak dapat dibatalkan." title="Hapus akun" aria-label="Hapus akun <?=e($r['name'])?>"><i class="bi bi-trash"></i></button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></div><?php layout_footer(); ?>
