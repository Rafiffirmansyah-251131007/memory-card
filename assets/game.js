const board = document.getElementById('board');
const difficultySelect = document.getElementById('difficulty');
const scoreEl = document.getElementById('score');
const movesEl = document.getElementById('moves');
const timerEl = document.getElementById('timer');
const matchesEl = document.getElementById('matches');
const messageEl = document.getElementById('message');
const modal = document.getElementById('resultModal');
const resultSummary = document.getElementById('resultSummary');

const symbols = ['🍓','🐼','🌙','🚀','🍀','🎧','🐳','⭐'];
const settings = {
  easy: { pairs: 4, base: 100, penalty: 5 },
  medium: { pairs: 6, base: 150, penalty: 7 },
  hard: { pairs: 8, base: 200, penalty: 10 }
};
let cards = [], opened = [], locked = false, moves = 0, matches = 0, score = 0;
let seconds = 0, timerId = null, previewId = null, started = false, saved = false, phase = 'preview';

function shuffle(items) {
  const copy = [...items];
  for (let i = copy.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [copy[i], copy[j]] = [copy[j], copy[i]];
  }
  return copy;
}
function formatTime(total) {
  return String(Math.floor(total / 60)).padStart(2, '0') + ':' + String(total % 60).padStart(2, '0');
}
function startTimer() {
  if (timerId) clearInterval(timerId);
  timerId = setInterval(() => { seconds++; timerEl.textContent = formatTime(seconds); }, 1000);
}
function initGame() {
  clearInterval(timerId);
  clearInterval(previewId);
  const level = difficultySelect.value;
  const config = settings[level];
  cards = shuffle([...symbols.slice(0, config.pairs), ...symbols.slice(0, config.pairs)]
    .map((symbol, index) => ({ id: index, symbol })));
  opened = []; locked = false; moves = 0; matches = 0; score = 0;
  seconds = 0; started = false; saved = false; phase = 'preview';
  scoreEl.textContent = score; movesEl.textContent = moves;
  timerEl.textContent = '00:00'; matchesEl.textContent = `0/${config.pairs}`;
  messageEl.textContent = 'Hafalkan posisi semua kartu! Kartu akan ditutup dalam 5 detik.';
  modal.classList.add('hidden');
  board.className = `card-board ${level}`;
  board.innerHTML = '';
  cards.forEach(card => {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'memory-card flipped previewing';
    button.dataset.id = card.id;
    button.setAttribute('aria-label', `Kartu ${card.symbol} untuk dihafalkan`);
    button.innerHTML = `<span class="card-back">✦</span><span class="card-front">${card.symbol}</span>`;
    button.addEventListener('click', () => flipCard(card, button));
    board.appendChild(button);
  });
  let previewSeconds = 5;
  previewId = setInterval(() => {
    previewSeconds--;
    if (previewSeconds > 0) {
      messageEl.textContent = `Hafalkan posisi kartu! ${previewSeconds} detik lagi kartu ditutup.`;
      return;
    }
    clearInterval(previewId);
    phase = 'playing';
    board.querySelectorAll('.memory-card').forEach(button => {
      button.classList.remove('flipped', 'previewing');
      button.querySelector('.card-front').textContent = '';
      button.setAttribute('aria-label', 'Kartu tertutup');
    });
    messageEl.textContent = 'Kartu sudah ditutup! Sekarang cari pasangan berdasarkan ingatanmu.';
  }, 1000);
}
function flipCard(card, button) {
  if (phase !== 'playing' || locked || button.classList.contains('matched') || button.classList.contains('flipped')) return;
  if (!started) { started = true; startTimer(); }
  button.classList.add('flipped');
  button.querySelector('.card-front').textContent = card.symbol;
  button.setAttribute('aria-label', `Kartu ${card.symbol}`);
  opened.push({ card, button });
  if (opened.length === 2) {
    moves++;
    movesEl.textContent = moves;
    locked = true;
    if (opened[0].card.symbol === opened[1].card.symbol) {
      const config = settings[difficultySelect.value];
      const timeBonus = Math.max(0, 30 - seconds);
      score += config.base + timeBonus;
      scoreEl.textContent = score;
      opened.forEach(item => item.button.classList.add('matched'));
      matches++;
      matchesEl.textContent = `${matches}/${config.pairs}`;
      opened = []; locked = false;
      messageEl.textContent = 'Cocok! Bagus, lanjutkan. ✨';
      if (matches === config.pairs) finishGame();
    } else {
      score = Math.max(0, score - settings[difficultySelect.value].penalty);
      scoreEl.textContent = score;
          messageEl.textContent = 'Belum cocok. Coba ingat kembali posisi kartunya!';
      const pair = [...opened];
      setTimeout(() => {
        pair.forEach(item => {
          item.button.classList.remove('flipped');
          item.button.querySelector('.card-front').textContent = '';
          item.button.setAttribute('aria-label', 'Kartu tertutup');
        });
        opened = []; locked = false;
      }, 850);
    }
  }
}
async function finishGame() {
  clearInterval(timerId);
  locked = true;
  const level = difficultySelect.value;
  // Bonus penyelesaian; semakin sedikit langkah dan semakin cepat, skor makin tinggi.
  score += Math.max(0, 200 - (moves * 5) - seconds);
  scoreEl.textContent = score;
  resultSummary.textContent = `Level ${level === 'easy' ? 'Mudah' : level === 'medium' ? 'Sedang' : 'Sulit'} · Skor ${score} · ${moves} langkah · ${formatTime(seconds)}`;
  modal.classList.remove('hidden');
  if (!saved) {
    saved = true;
    try {
      const response = await fetch(window.MEMORY_GAME.saveUrl, {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ difficulty: level, score, moves, duration: seconds })
      });
      const result = await response.json();
      modal.querySelector('.muted').textContent = result.ok
        ? 'Skor berhasil disimpan ke papan peringkat!'
        : 'Skor belum berhasil disimpan. Coba periksa koneksi database.';
    } catch (error) {
      modal.querySelector('.muted').textContent = 'Tidak dapat menghubungi server untuk menyimpan skor.';
    }
  }
}
document.getElementById('restart').addEventListener('click', initGame);
difficultySelect.addEventListener('change', initGame);
initGame();
