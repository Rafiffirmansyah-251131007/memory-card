// Musik latar orisinal untuk MemoryMatch. Tidak memakai lagu berhak cipta
// atau file eksternal; nada dibuat langsung oleh browser saat tombol musik ditekan.
(() => {
  const button = document.getElementById('musicToggle');
  if (!button) return;
  let audioContext = null, master = null, playing = false, timer = null, noteIndex = 0;
  const melody = [523.25,659.25,783.99,659.25,587.33,698.46,880,698.46,523.25,659.25,783.99,987.77,880,783.99,659.25,587.33];
  const bass = [130.81,164.81,196,164.81];

  function tone(frequency, start, duration, volume, type='sine') {
    const oscillator = audioContext.createOscillator();
    const gain = audioContext.createGain();
    oscillator.type = type;
    oscillator.frequency.setValueAtTime(frequency, start);
    gain.gain.setValueAtTime(0.0001, start);
    gain.gain.exponentialRampToValueAtTime(volume, start + 0.035);
    gain.gain.exponentialRampToValueAtTime(0.0001, start + duration);
    oscillator.connect(gain); gain.connect(master);
    oscillator.start(start); oscillator.stop(start + duration + 0.03);
  }
  function schedule() {
    if (!playing) return;
    const now = audioContext.currentTime, i = noteIndex % melody.length;
    tone(melody[i], now, 0.42, 0.075, 'triangle');
    tone(melody[(i+4)%melody.length]/2, now, 0.62, 0.035);
    if (noteIndex % 4 === 0) tone(bass[Math.floor(noteIndex/4)%bass.length], now, 1.25, 0.045);
    noteIndex++;
    timer = setTimeout(schedule, 440);
  }
  async function start() {
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtx) { button.textContent = 'Audio tidak didukung'; return; }
    if (!audioContext) {
      audioContext = new AudioCtx();
      master = audioContext.createGain(); master.gain.value = 0.55; master.connect(audioContext.destination);
    }
    await audioContext.resume();
    playing = true; button.textContent = '♫ Musik: ON'; button.classList.add('playing'); button.setAttribute('aria-pressed','true'); schedule();
  }
  async function stop() {
    playing = false; clearTimeout(timer);
    if (audioContext && audioContext.state === 'running') await audioContext.suspend();
    button.textContent = '♫ Musik: OFF'; button.classList.remove('playing'); button.setAttribute('aria-pressed','false');
  }
  button.addEventListener('click', () => playing ? stop() : start());
})();
