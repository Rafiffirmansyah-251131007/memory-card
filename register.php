<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/classes/User.php';
if (!empty($_SESSION['user'])) { header('Location: game.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (strlen($username) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Username minimal 3 karakter, email harus valid, dan password minimal 6 karakter.';
    } else {
        try {
            $userModel = new User();
            $userModel->register($username, $email, $password);
            header('Location: login.php?registered=1'); exit;
        } catch (PDOException $ex) {
            $error = 'Username atau email sudah digunakan. Silakan pilih yang lain.';
        }
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - MemoryMatch</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="auth-page"><a class="brand auth-brand" href="index.php">✦ MemoryMatch</a>
<div class="auth-card"><div class="auth-icon">🧠</div><h1>Buat akun</h1><p class="muted">Daftar dulu agar skor permainanmu tersimpan.</p>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="POST">
<label>Username</label><input name="username" required minlength="3" maxlength="30" placeholder="Contoh: rafif123">
<label>Email</label><input type="email" name="email" required placeholder="nama@email.com">
<label>Password</label><input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter">
<button class="btn btn-full" type="submit">Daftar Sekarang</button>
</form><p class="switch-auth">Sudah punya akun? <a href="login.php">Masuk</a></p></div></body></html>
