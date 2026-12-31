document.querySelectorAll('[data-hero-slider]').forEach(function (hero) {
    const slides = Array.from(hero.querySelectorAll('.hhero-slide'));
    const dots = Array.from(hero.querySelectorAll('.hhero-dot'));
    const prevBtn = hero.querySelector('.hhero-arrow--prev');
    const nextBtn = hero.querySelector('.hhero-arrow--next');
    const autoplay = hero.dataset.autoplay === '1';
    const intervalMs = Math.max(2000, parseInt(hero.dataset.interval || '5500', 10));
    let current = 0;
    let timer = null;

    function syncVideos() {
        slides.forEach((s, idx) => {
            const v = s.querySelector('video.js-hero-video');
            if (!v) return;
            if (idx === current) {
                v.play().catch(() => {});
            } else {
                v.pause();
            }
        });
    }

    function goTo(index) {
        if (slides.length <= 1) return;
        current = (index + slides.length) % slides.length;
        slides.forEach((s, i) => s.classList.toggle('is-active', i === current));
        dots.forEach((d, i) => d.classList.toggle('is-active', i === current));
        syncVideos();
    }

    function startTimer() {
        if (!autoplay || slides.length <= 1) return;
        stopTimer();
        timer = setInterval(() => goTo(current + 1), intervalMs);
    }
    function stopTimer() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    if (prevBtn) prevBtn.addEventListener('click', () => { goTo(current - 1); startTimer(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { goTo(current + 1); startTimer(); });
    dots.forEach(d => d.addEventListener('click', () => { goTo(parseInt(d.dataset.go, 10)); startTimer(); }));

    hero.addEventListener('mouseenter', stopTimer);
    hero.addEventListener('mouseleave', startTimer);

    // Video play/pause & mute/unmute controls
    hero.querySelectorAll('.js-hero-mute').forEach(btn => {
        btn.addEventListener('click', function () {
            const v = this.closest('.hhero-slide')?.querySelector('video.js-hero-video');
            if (!v) return;
            v.muted = !v.muted;
            this.textContent = v.muted ? '🔇 Unmute' : '🔊 Mute';
        });
    });
    hero.querySelectorAll('.js-hero-play').forEach(btn => {
        btn.addEventListener('click', function () {
            const v = this.closest('.hhero-slide')?.querySelector('video.js-hero-video');
            if (!v) return;
            if (v.paused) {
                v.play().catch(() => {});
                this.textContent = '⏸ Pause';
            } else {
                v.pause();
                this.textContent = '▶ Play';
            }
        });
    });

    syncVideos();
    startTimer();
});
