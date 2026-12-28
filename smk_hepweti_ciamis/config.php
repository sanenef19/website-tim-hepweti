<?php
declare(strict_types=1);
session_start();

define('APP_NAME', 'SIMS SMK HEPWETI CIAMIS');
define('BASE_URL', '/smk_hepweti_ciamis'); // Sesuaikan jika nama folder berbeda
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_smk_hepweti');
define('DB_USER', 'root');
define('DB_PASS', '');

date_default_timezone_set('Asia/Jakarta');

try {
    $pdo = new PDO(
        'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa konfigurasi database pada config.php.');
}

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function url(string $page = 'dashboard'): string {
    return BASE_URL . '/index.php?page=' . urlencode($page);
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['_csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(419);
            exit('Permintaan tidak valid. Muat ulang halaman.');
        }
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!current_user()) { header('Location: '.url('login')); exit; }
}
function require_role(array $roles): void {
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403); exit('Anda tidak memiliki izin mengakses halaman ini.');
    }
}
function flash(string $message, string $type='success'): void {
    $_SESSION['flash'] = ['message'=>$message, 'type'=>$type];
}
function get_flash(): ?array {
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function audit_log(PDO $pdo, string $action, string $detail=''): void {
    if (!current_user()) return;
    $stmt = $pdo->prepare('INSERT INTO audit_logs(user_id,action,detail,ip_address) VALUES(?,?,?,?)');
    $stmt->execute([current_user()['id'], $action, $detail, $_SERVER['REMOTE_ADDR'] ?? '']);
}
