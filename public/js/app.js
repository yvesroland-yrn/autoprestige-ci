// Navigation, apparitions au scroll, cartes inclinables 3D, compteurs.
const nav = document.getElementById('nav');
const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 30);
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();

document.getElementById('burger')?.addEventListener('click', () => document.getElementById('navLinks').classList.toggle('open'));

const io = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
}), { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach((el, i) => { el.style.transitionDelay = `${(i % 4) * 80}ms`; io.observe(el); });

if (matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('[data-tilt]').forEach((card) => {
        card.addEventListener('pointermove', (e) => {
            const r = card.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;
            card.style.transform = `perspective(900px) rotateY(${x * 10}deg) rotateX(${-y * 10}deg) translateY(-6px)`;
        });
        card.addEventListener('pointerleave', () => { card.style.transform = ''; });
    });
}

document.querySelectorAll('[data-count]').forEach((el) => {
    const end = +el.dataset.count;
    const start = performance.now();
    const step = (now) => {
        const p = Math.min((now - start) / 1600, 1);
        el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
        if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
});

// Vitrine d'accueil : un modèle à la fois sur son socle, la carte en pierre change avec un fondu de brume.
(() => {
    const root = document.getElementById('showcase');
    if (!root) return;
    const slides = JSON.parse(root.dataset.slides || '[]');
    const stone = document.getElementById('stone');
    if (!stone || slides.length < 2) return;
    const body = stone.querySelector('[data-stone]');
    const thumbs = [...root.querySelectorAll('[data-go]')];
    const bar = root.querySelector('.rail-progress i');
    const idx = root.querySelector('[data-idx]');
    const DUR = 7000;
    let cur = 0, timer = null, busy = false;

    const restartBar = () => { if (!bar) return; bar.classList.remove('run'); void bar.offsetWidth; bar.style.setProperty('--dur', DUR + 'ms'); bar.classList.add('run'); };
    const schedule = () => { clearTimeout(timer); timer = setTimeout(() => go(cur + 1), DUR); restartBar(); };

    function go(i) {
        if (busy) return;
        const next = (i + slides.length) % slides.length;
        if (next === cur) return schedule();
        busy = true;
        cur = next;
        const s = slides[cur];
        thumbs.forEach((t, k) => t.classList.toggle('active', k === cur));
        if (idx) idx.textContent = String(cur + 1).padStart(2, '0');
        const scene = document.getElementById('heroScene')?.showroom;
        scene?.spin(1);
        setTimeout(() => scene?.setColor(s.color), 250);
        body.classList.remove('swap-in');
        body.classList.add('swap-out');
        setTimeout(() => {
            body.querySelectorAll('[data-f]').forEach((el) => { el.textContent = s[el.dataset.f] ?? ''; });
            stone.querySelectorAll('[data-f-href]').forEach((el) => { el.href = s[el.dataset.fHref]; });
            body.classList.remove('swap-out');
            body.classList.add('swap-in');
            busy = false;
        }, 450);
        schedule();
    }

    root.querySelector('[data-next]')?.addEventListener('click', () => go(cur + 1));
    root.querySelector('[data-prev]')?.addEventListener('click', () => go(cur - 1));
    thumbs.forEach((t) => t.addEventListener('click', () => go(+t.dataset.go)));
    addEventListener('keydown', (e) => {
        if (window.scrollY > innerHeight * 0.6) return;
        if (e.key === 'ArrowRight') go(cur + 1);
        if (e.key === 'ArrowLeft') go(cur - 1);
    });
    let sx = null;
    root.addEventListener('touchstart', (e) => { sx = e.touches[0].clientX; }, { passive: true });
    root.addEventListener('touchend', (e) => { if (sx === null) return; const dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) go(cur + (dx < 0 ? 1 : -1)); sx = null; });
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) schedule();
})();

// Voile progressif sur le fond de glace quand on descend, pour garder le texte lisible.
addEventListener('scroll', () => {
    document.body.style.setProperty('--veil', Math.min(scrollY / innerHeight, 1) * 0.55);
}, { passive: true });
