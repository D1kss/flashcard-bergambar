(() => {
    const player = document.getElementById('player');
    if (!player) return;

    const play = document.getElementById('play');
    const replay = document.getElementById('replay');
    const status = document.getElementById('player-status');

    const start = () => player.play().catch(() => {
        status.textContent = 'Suara tidak bisa diputar di perangkat ini. Coba lagi.';
    });

    // Tombol Play berubah menjadi Pause saat suara berjalan.
    play.addEventListener('click', () => (player.paused ? start() : player.pause()));
    replay.addEventListener('click', () => { player.currentTime = 0; start(); });

    player.addEventListener('play', () => { play.textContent = '❚❚ Pause'; status.textContent = ''; });
    player.addEventListener('pause', () => { play.textContent = '▶ Play Audio'; });
})();
