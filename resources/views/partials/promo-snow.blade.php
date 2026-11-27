{{-- Chegirmalar (.promo-banner) ichida mayin qor yog'ishi --}}
{{-- Olib tashlash uchun welcome.blade.php dagi @include('partials.promo-snow') qatorini o'chirish kifoya --}}
<style>
.promo-banner > .promo-main,
.promo-banner > .promo-side {
    position: relative;
    z-index: 1;
}
.promo-snow-canvas {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 0;
    display: block;
}
</style>

<canvas class="promo-snow-canvas" id="promoSnowCanvas" aria-hidden="true"></canvas>

<script>
(function () {
    const canvas = document.getElementById('promoSnowCanvas');
    if (!canvas) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const banner = canvas.closest('.promo-banner');
    if (!banner) return;

    let running = false;
    let rafId = null;
    let w = 0, h = 0, dpr = 1;
    const flakes = [];
    const COUNT = window.innerWidth < 600 ? 24 : 44;

    function resetFlake(f, randomY) {
        f.x = Math.random() * w;
        f.y = randomY ? Math.random() * h : -8 - Math.random() * 24;
        f.r = 1.1 + Math.random() * 2.2;
        f.vy = 0.28 + Math.random() * 0.48;
        f.vx = (Math.random() - 0.5) * 0.25;
        f.swayAmp = 0.25 + Math.random() * 0.55;
        f.swayFreq = 0.008 + Math.random() * 0.012;
        f.phase = Math.random() * Math.PI * 2;
        f.alpha = 0.28 + Math.random() * 0.48;
    }

    function resize() {
        const rect = banner.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        w = rect.width;
        h = rect.height;
        canvas.width = Math.round(w * dpr);
        canvas.height = Math.round(h * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        if (!flakes.length) {
            for (let i = 0; i < COUNT; i++) {
                const f = {};
                resetFlake(f, true);
                flakes.push(f);
            }
        }
    }

    let frame = 0;
    function tick() {
        if (!running) { rafId = null; return; }
        rafId = requestAnimationFrame(tick);
        if (!w || !h) { resize(); return; }

        frame++;
        ctx.clearRect(0, 0, w, h);

        for (let i = 0; i < flakes.length; i++) {
            const f = flakes[i];
            f.y += f.vy;
            f.x += f.vx + Math.sin(frame * f.swayFreq + f.phase) * f.swayAmp;

            if (f.y > h + 10) resetFlake(f, false);
            if (f.x < -10) f.x = w + 8;
            if (f.x > w + 10) f.x = -8;

            // Soft feathered winter snowflake
            const grad = ctx.createRadialGradient(f.x, f.y, 0, f.x, f.y, f.r * 1.6);
            grad.addColorStop(0, `rgba(255, 250, 240, ${f.alpha})`);
            grad.addColorStop(1, 'rgba(255, 250, 240, 0)');
            ctx.fillStyle = grad;
            ctx.beginPath();
            ctx.arc(f.x, f.y, f.r * 1.6, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    const ro = new ResizeObserver(resize);
    ro.observe(banner);

    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            running = entry.isIntersecting;
            if (running) {
                resize();
                if (!rafId) rafId = requestAnimationFrame(tick);
            }
        });
    }, { rootMargin: '120px' });
    io.observe(banner);
})();
</script>
