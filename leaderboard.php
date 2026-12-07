<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/classes/Score.php';
$difficulty = $_GET['difficulty'] ?? 'easy';
if (!in_array($difficulty, ['easy','medium','hard'], true)) $difficulty = 'easy';
$scores = (new Score())->leaderboard($difficulty);
$labels = ['easy' => 'Mudah', 'medium' => 'Sedang', 'hard' => 'Sulit'];
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Peringkat - MemoryMatch</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="game-page"><nav class="nav"><a class="brand" href="index.php">✦ MemoryMatch</a><div>
<?php if (!empty($_SESSION['user'])): ?><span class="nav-user">👋 <?= e($_SESSION['user']['username']) ?></span><a class="btn btn-outline" href="game.php">Main Game</a><a class="btn btn-outline" href="logout.php">Keluar</a>
<?php else: ?><a class="btn btn-outline" href="login.php">Masuk</a><?php endif; ?></div></nav>
<main class="game-wrap"><div class="page-heading"><span class="eyebrow">HALL OF FAME</span><h1>🏆 Papan Peringkat</h1><p class="muted">Pemain dengan skor terbaik di setiap tingkat kesulitan.</p></div>
<div class="leader-tabs">
<?php foreach ($labels as $key => $label): ?><a class="tab <?= $difficulty === $key ? 'active' : '' ?>" href="?difficulty=<?= $key ?>"><?= $label ?></a><?php endforeach; ?>
</div>
<section class="leader-panel"><h2>Level <?= e($labels[$difficulty]) ?></h2>
<?php if (!$scores): ?><div class="empty-state">Belum ada skor untuk level ini. Jadilah pemain pertama! 🎮</div>
<?php else: ?><div class="table-wrap"><table><thead><tr><th>Peringkat</th><th>Pemain</th><th>Skor</th><th>Langkah</th><th>Waktu</th></tr></thead><tbody>
<?php foreach ($scores as $i => $row): ?><tr><td><?= $i === 0 ? '🥇' : ($i === 1 ? '🥈' : ($i === 2 ? '🥉' : '#'.($i+1))) ?></td><td><?= e($row['username']) ?></td><td><strong><?= (int)$row['score'] ?></strong></td><td><?= (int)$row['moves'] ?></td><td><?= gmdate('i:s', (int)$row['duration_seconds']) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<div class="bottom-actions"><a class="btn" href="<?= !empty($_SESSION['user']) ? 'game.php' : 'login.php' ?>">Main Sekarang →</a></div></main></body></html>
