<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/classes/User.php';
if (!empty($_SESSION['user'])) { header('Location: game.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';
    try {
        $userModel = new User();
        $user = $userModel->login($identity, $password);
        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user'] = $user;
            header('Location: game.php'); exit;
        }
        $error = 'Username/email atau password tidak sesuai.';
    } catch (Throwable $ex) {
        $error = 'Koneksi database bermasalah. Pastikan database sudah diimpor.';
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - MemoryMatch</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="auth-page"><a class="brand auth-brand" href="index.php">✦ MemoryMatch</a>
<div class="auth-card"><div class="auth-icon">🎮</div><h1>Selamat datang!</h1><p class="muted">Masuk untuk melanjutkan permainanmu.</p>
<?php if (isset($_GET['registered'])): ?><div class="success">Akun berhasil dibuat. Silakan masuk.</div><?php endif; ?>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="POST">
<label>Username atau email</label><input name="identity" required placeholder="Masukkan username/email">
<label>Password</label><input type="password" name="password" required placeholder="Masukkan password">
<button class="btn btn-full" type="submit">Masuk</button>
</form><p class="switch-auth">Belum punya akun? <a href="register.php">Daftar</a></p></div></body></html>
