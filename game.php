<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Main Game - MemoryMatch</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="game-page">
<nav class="nav"><a class="brand" href="index.php">✦ MemoryMatch</a><div><span class="nav-user">👋 <?= e($_SESSION['user']['username']) ?></span><button id="musicToggle" class="btn btn-outline music-btn" type="button" aria-pressed="false">♫ Musik: OFF</button><a class="btn btn-outline" href="leaderboard.php">Peringkat</a><a class="btn btn-outline" href="logout.php">Keluar</a></div></nav>
<main class="game-wrap">
  <div class="page-heading"><span class="eyebrow">MEMORY CHALLENGE</span><h1>Temukan pasangan kartu!</h1><p class="muted">Hafalkan semua kartu saat dibuka, lalu temukan pasangan setelah kartu ditutup.</p></div>
  <section class="game-panel">
    <div class="game-controls">
      <div><label for="difficulty">Tingkat kesulitan</label><select id="difficulty">
        <option value="easy">Mudah · 8 kartu</option><option value="medium">Sedang · 12 kartu</option><option value="hard">Sulit · 16 kartu</option>
      </select></div>
      <button id="restart" class="btn btn-outline" type="button">↻ Ulangi</button>
    </div>
    <div class="stats">
      <div class="stat"><span>Skor</span><strong id="score">0</strong></div>
      <div class="stat"><span>Langkah</span><strong id="moves">0</strong></div>
      <div class="stat"><span>Waktu</span><strong id="timer">00:00</strong></div>
      <div class="stat"><span>Pasangan</span><strong id="matches">0/4</strong></div>
    </div>
    <div id="board" class="card-board" aria-live="polite"></div>
    <p class="game-hint" id="message">Hafalkan posisi semua kartu sebelum permainan dimulai.</p>
  </section>
  <div class="bottom-actions"><a href="leaderboard.php" class="text-link">🏆 Lihat papan peringkat</a></div>
</main>
<div id="resultModal" class="modal hidden"><div class="modal-card"><div class="result-icon">🏆</div><h2>Hebat! Semua kartu cocok.</h2><p id="resultSummary"></p><p class="muted">Skor kamu sedang disimpan...</p><button class="btn btn-full" onclick="location.reload()">Main Lagi</button><a class="text-link" href="leaderboard.php">Lihat Peringkat</a></div></div>
<script>window.MEMORY_GAME = { saveUrl: 'save_score.php' };</script>
<script src="assets/music.js"></script><script src="assets/game.js"></script>
</body></html>
