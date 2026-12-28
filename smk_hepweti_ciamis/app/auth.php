<?php
if ($page === 'logout') {
    session_destroy(); header('Location: '.url('login')); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = post_string('email'); $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email=? AND is_active=1 LIMIT 1');
    $stmt->execute([$email]); $u = $stmt->fetch();
    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];
        audit_log($pdo,'LOGIN','Login berhasil');
        header('Location: '.url('dashboard')); exit;
    }
    flash('Email atau password salah.','danger');
}
layout_header('Login');
?>
<div class="login-screen"><div class="login-card">
 <div class="login-logo"><img src="assets/logo2.png" alt="Logo SMK Hepweti" style="width:72px;height:72px;object-fit:contain"></div>
 <div class="eyebrow text-center">SELAMAT DATANG</div><h2>Portal Sekolah</h2>
 <p class="text-muted text-center">SMK HEPWETI CIAMIS</p>
 <form method="post" class="mt-4">
 <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
 <label class="form-label">Email</label><input class="form-control form-control-lg mb-3" type="email" name="email" required placeholder="admin@hepweti.sch.id">
 <label class="form-label" for="login-password">Password</label><div class="password-field mb-4"><input class="form-control form-control-lg" id="login-password" type="password" name="password" required placeholder="Masukkan password"><button class="password-toggle" type="button" data-password-toggle aria-controls="login-password" aria-label="Tampilkan password" aria-pressed="false"><i class="bi bi-eye-slash" aria-hidden="true"></i></button></div>
 <button class="btn btn-primary btn-lg w-100">Masuk ke Dashboard <i class="bi bi-arrow-right"></i></button>
 </form>
</div></div>
<?php layout_footer(); ?>

