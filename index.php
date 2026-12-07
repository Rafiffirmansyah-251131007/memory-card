<?php
require_once __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Memory Match - Game Kartu</title><link rel="stylesheet" href="assets/style.css">
</head>
<body class="landing">
  <nav class="nav"><a class="brand" href="index.php">✦ MemoryMatch</a><div>
    <?php if (!empty($_SESSION['user'])): ?>
      <span class="nav-user">Halo, <?= e($_SESSION['user']['username']) ?></span>
      <a class="btn btn-outline" href="game.php">Main Game</a><a class="btn btn-outline" href="logout.php">Keluar</a>
    <?php else: ?>
      <a class="btn btn-outline" href="login.php">Masuk</a><a class="btn" href="register.php">Daftar</a>
    <?php endif; ?>
  </div></nav>
  <main class="hero">
    <div class="hero-copy">
      <span class="eyebrow">TRAIN YOUR MEMORY</span>
      <h1>Seberapa kuat<br><span>ingatanmu?</span></h1>
      <p>Cocokkan semua kartu, kumpulkan skor, naikkan level kesulitan, dan buktikan kemampuanmu di papan peringkat.</p>
      <div class="hero-actions">
        <?php if (!empty($_SESSION['user'])): ?><a class="btn btn-large" href="game.php">Mulai Bermain →</a>
        <?php else: ?><a class="btn btn-large" href="register.php">Buat Akun & Bermain →</a><?php endif; ?>
        <a class="btn btn-large btn-outline" href="leaderboard.php">Lihat Peringkat</a>
      </div>
      <div class="feature-row"><span>🧠 Latih ingatan</span><span>🏆 Kejar peringkat</span><span>⚡ 3 tingkat kesulitan</span></div>
    </div>
    <div class="preview-grid" aria-label="Contoh kartu">
      <div class="preview-card c1">🍓</div><div class="preview-card c2">?</div><div class="preview-card c3">🐼</div>
      <div class="preview-card c4">?</div><div class="preview-card c5">🌙</div><div class="preview-card c6">?</div>
    </div>
  </main>
  <footer>MemoryMatch · Game sederhana untuk melatih daya ingat</footer>
</body></html>
