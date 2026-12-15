// AutoPrestige : menu, favoris, comparateur, simulateurs, essai à domicile, devis WhatsApp.
(() => {
    const $ = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => [...r.querySelectorAll(s)];
    const fcfa = (n) => Math.round(n).toLocaleString('fr-FR').replace(/ | /g, ' ');
    const WA = document.body.dataset.wa || '';
    const carPage = (() => { const el = $('[data-car-page]'); return el ? JSON.parse(el.dataset.carPage) : null; })();

    // Menu
    const nav = $('#nav');
    const onScroll = () => nav?.classList.toggle('scrolled', scrollY > 10);
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    $('#burger')?.addEventListener('click', (e) => {
        const open = $('#navLinks').classList.toggle('open');
        e.currentTarget.setAttribute('aria-expanded', open);
    });

    // Apparitions au défilement
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    }), { threshold: 0.08 });
    $$('.reveal').forEach((el, i) => { el.style.transitionDelay = `${(i % 3) * 70}ms`; io.observe(el); });

    // Favoris et comparateur, gardés dans le navigateur
    const store = {
        get: (k) => { try { return JSON.parse(localStorage.getItem(k) || '[]'); } catch { return []; } },
        set: (k, v) => localStorage.setItem(k, JSON.stringify(v)),
    };
    const MAX_COMPARE = 3;
    function toggle(key, slug, max) {
        let list = store.get(key);
        if (list.includes(slug)) list = list.filter((s) => s !== slug);
        else { list.push(slug); if (max && list.length > max) list.shift(); }
        store.set(key, list);
        refresh();
    }
    function refresh() {
        const favs = store.get('ap_favs'), cmp = store.get('ap_compare');
        $$('[data-fav]').forEach((b) => { const on = favs.includes(b.dataset.fav); b.classList.toggle('on', on); b.setAttribute('aria-pressed', on); });
        $$('[data-compare]').forEach((b) => { const on = cmp.includes(b.dataset.compare); b.classList.toggle('on', on); b.setAttribute('aria-pressed', on); });
        $$('[data-fav-count]').forEach((el) => { el.textContent = favs.length; el.hidden = !favs.length; });
        $$('[data-compare-count]').forEach((el) => { el.textContent = cmp.length; el.hidden = !cmp.length && el.classList.contains('pill-count'); });
        const bar = $('#compareBar');
        if (bar) bar.hidden = !cmp.length || !!$('#compareApp');
        document.body.style.paddingBottom = bar && !bar.hidden ? '70px' : '';
        if (favFilterOn) applyFavFilter();
        renderCompare();
    }
    document.addEventListener('click', (e) => {
        const fav = e.target.closest('[data-fav]');
        if (fav) { e.preventDefault(); toggle('ap_favs', fav.dataset.fav); }
        const cmp = e.target.closest('[data-compare]');
        if (cmp) { e.preventDefault(); toggle('ap_compare', cmp.dataset.compare, MAX_COMPARE); }
        if (e.target.closest('[data-compare-clear]')) { store.set('ap_compare', []); refresh(); }
    });

    // Filtre « Mes favoris » du catalogue
    let favFilterOn = new URLSearchParams(location.search).has('favoris');
    const favBtn = $('[data-fav-filter]');
    function applyFavFilter() {
        const favs = store.get('ap_favs');
        let shown = 0;
        $$('.grid-cars [data-car]').forEach((c) => { const ok = !favFilterOn || favs.includes(c.dataset.car); c.hidden = !ok; if (ok) shown++; });
        const empty = $('[data-fav-empty]');
        if (empty) empty.hidden = !(favFilterOn && !shown);
        favBtn?.classList.toggle('on', favFilterOn);
    }
    favBtn?.addEventListener('click', () => { favFilterOn = !favFilterOn; applyFavFilter(); });
    if (favBtn) applyFavFilter();

    // Photo d'accueil qui change toute seule
    const hero = $('#heroPhoto');
    if (hero) {
        const slides = JSON.parse(hero.dataset.slides || '[]');
        const img = $('img', hero);
        let cur = 0, timer;
        const show = (i) => {
            if (!slides.length || !img) return;
            cur = (i + slides.length) % slides.length;
            const s = slides[cur];
            img.classList.add('fade');
            setTimeout(() => {
                img.src = s.img; img.alt = `${s.name}, photo réelle`;
                $('[data-h="name"]', hero).textContent = s.name;
                $('[data-h="price"]', hero).textContent = s.price;
                $('[data-h="monthly"]', hero).textContent = s.monthly;
                hero.href = s.url;
                img.onload = () => img.classList.remove('fade');
                if (img.complete) img.classList.remove('fade');
            }, 300);
            $$('.hero-dots button', hero).forEach((b, k) => b.classList.toggle('on', k === cur));
            clearInterval(timer);
            timer = setInterval(() => show(cur + 1), 5000);
        };
        $$('.hero-dots button', hero).forEach((b) => b.addEventListener('click', (e) => { e.preventDefault(); show(+b.dataset.go); }));
        slides.forEach((s) => { const i = new Image(); i.src = s.img; });
        if (slides.length > 1 && !matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => show(cur + 1), 5000);
    }

    // Simulateur de crédit
    let lastPlan = '';
    $$('[data-finance]').forEach((box) => {
        const sel = $('[data-fin-car]', box);
        const get = (k) => +$(`[data-in="${k}"]`, box).value;
        const out = (k, v) => { const el = $(`[data-out="${k}"]`, box); if (el) el.textContent = v; };
        const res = (k, v) => { const el = $(`[data-res="${k}"]`, box); if (el) el.textContent = v; };
        function calc() {
            const price = sel ? +sel.value : +box.dataset.price;
            const downPct = get('down'), months = get('months'), rate = get('rate');
            out('down', `${downPct} %`); out('months', `${months} mois`); out('rate', `${String(rate).replace('.', ',')} %`);
            const down = price * downPct / 100, loan = price - down, r = rate / 100 / 12;
            const monthly = loan <= 0 ? 0 : (r ? loan * r / (1 - (1 + r) ** -months) : loan / months);
            res('monthly', fcfa(monthly));
            res('downAmt', `${fcfa(down)} FCFA`);
            res('loan', `${fcfa(loan)} FCFA`);
            res('cost', `${fcfa(monthly * months - loan)} FCFA`);
            lastPlan = `apport ${downPct} % (${fcfa(down)} FCFA), ${months} mois à ${String(rate).replace('.', ',')} %, soit environ ${fcfa(monthly)} FCFA/mois`;
            $$('[data-plan]').forEach((i) => { i.value = lastPlan; });
            updateQuotes();
        }
        $$('input', box).forEach((i) => i.addEventListener('input', calc));
        sel?.addEventListener('change', calc);
        calc();
    });

    // Devis WhatsApp prérempli avec la voiture et le plan de financement
    function updateQuotes() {
        if (!carPage) return;
        const text = `Bonjour, je souhaite un devis pour la ${carPage.name} ${carPage.year} (${carPage.price_f}, couleur ${carPage.color}).`
            + (lastPlan ? `\nFinancement envisagé : ${lastPlan}.` : '')
            + `\n${carPage.url}`;
        $$('[data-wa-quote]').forEach((a) => { a.href = `https://wa.me/${WA}?text=${encodeURIComponent(text)}`; });
    }
    updateQuotes();

    // Économies de carburant
    $$('[data-savings]').forEach((box) => {
        const modeSel = $('[data-sv-mode]', box);
        const val = (k) => +$(`[data-in="${k}"]`, box).value || 0;
        const set = (k, v) => { const el = $(`[data-res="${k}"]`, box); if (el) el.textContent = v; };
        function calc() {
            const mode = modeSel ? modeSel.value : box.dataset.mode;
            const km = val('km'), month = km * 30;
            $('[data-out="km"]', box).textContent = `${km} km`;
            const fuelCost = month / 100 * 8 * val('fuelPrice');
            const evFull = month / 100 * 17 * val('kwhPrice');
            const evCost = mode === 'phev' ? evFull * 0.6 + fuelCost * 0.4 * (5.5 / 8) : evFull;
            if (mode === 'fuel') {
                set('main', fcfa(fuelCost)); set('fuelCost', `${fcfa(fuelCost)}`); set('five', `${fcfa(fuelCost * 60)} FCFA`);
                $('[data-bar="fuel"]', box).style.width = '100%';
                return;
            }
            const saved = Math.max(fuelCost - evCost, 0);
            set('main', fcfa(saved)); set('fuelCost', fcfa(fuelCost)); set('evCost', fcfa(evCost)); set('five', `${fcfa(saved * 60)} FCFA économisés`);
            $('[data-bar="fuel"]', box).style.width = '100%';
            const evBar = $('[data-bar="ev"]', box);
            if (evBar) evBar.style.width = `${Math.max(4, evCost / fuelCost * 100)}%`;
            const lbl = $$('.saving-bar.ev span', box)[0];
            if (lbl && modeSel) lbl.textContent = mode === 'ev' ? 'Électrique' : 'Hybride';
        }
        $$('input, select', box).forEach((i) => i.addEventListener('input', calc));
        calc();
    });

    // Formulaire d'essai : champs utiles seulement
    $$('[data-booking]').forEach((form) => {
        const sync = () => {
            const type = $('input[name="type"]:checked', form)?.value;
            const place = $('input[name="visit_place"]:checked', form)?.value;
            $$('[data-visit]', form).forEach((el) => { el.hidden = type !== 'essai'; });
            const addr = $('[data-address]', form);
            if (addr) addr.hidden = type !== 'essai' || place !== 'domicile';
        };
        form.addEventListener('change', sync);
        sync();
    });

    // Photo en grand
    document.addEventListener('click', (e) => {
        const z = e.target.closest('[data-zoom]');
        if (!z) return;
        const box = document.createElement('div');
        box.className = 'lightbox';
        box.innerHTML = `<img src="${z.dataset.zoom}" alt="">`;
        box.addEventListener('click', () => box.remove());
        addEventListener('keydown', function esc(ev) { if (ev.key === 'Escape') { box.remove(); removeEventListener('keydown', esc); } });
        document.body.appendChild(box);
    });

    // Partager
    $$('[data-share]').forEach((b) => b.addEventListener('click', async () => {
        const data = { title: document.title, url: location.href };
        if (navigator.share) { try { await navigator.share(data); } catch { /* annulé */ } return; }
        await navigator.clipboard?.writeText(location.href);
        b.textContent = '✓';
        setTimeout(() => { b.textContent = '↗'; }, 1500);
    }));

    // Page comparateur
    function renderCompare() {
        const app = $('#compareApp');
        if (!app) return;
        const all = JSON.parse(app.dataset.cars);
        const picked = store.get('ap_compare').map((s) => all.find((c) => c.slug === s)).filter(Boolean);
        const table = $('[data-compare-table]', app);
        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        if (!picked.length) {
            table.innerHTML = '<div class="empty"><h3>Choisissez des voitures à comparer.</h3><p class="muted" style="margin-top:8px">Touchez ⇄ sur une voiture, ou choisissez ci-dessous.</p></div>';
        } else {
            const rows = [
                ['Prix', (c) => c.price_f, (c) => -c.price],
                ['Mensualité dès', (c) => `${c.monthly_f}/mois`, (c) => -c.price],
                ['Année', (c) => c.year, (c) => c.year],
                ['Énergie', (c) => c.fuel],
                ['Puissance', (c) => (c.power ? `${c.power} ch` : '—'), (c) => c.power || 0],
                ['Autonomie', (c) => (c.range ? `${fcfa(c.range)} km` : '—'), (c) => c.range || 0],
                ['Kilométrage', (c) => `${fcfa(c.mileage)} km`, (c) => -c.mileage],
                ['Boîte', (c) => c.transmission],
                ['Carrosserie', (c) => c.body],
                ['Places', (c) => c.seats, (c) => c.seats],
                ['Couleur', (c) => c.color],
                ['Équipements', (c) => (c.features || []).map(esc).join('<br>') || '—'],
            ];
            let html = '<table class="compare-table"><thead><tr><th></th>';
            picked.forEach((c) => {
                html += `<td class="compare-head">${c.image ? `<img src="${esc(c.image)}" alt="">` : '<div class="no-photo">Photo à venir</div>'}<strong><a href="${esc(c.url)}">${esc(c.name)}</a></strong><button data-compare="${esc(c.slug)}">Retirer</button></td>`;
            });
            html += '</tr></thead><tbody>';
            rows.forEach(([label, fmt, score]) => {
                const scores = score ? picked.map(score) : [];
                const best = score && picked.length > 1 && new Set(scores).size > 1 ? Math.max(...scores) : null;
                html += `<tr><th>${label}</th>`;
                picked.forEach((c, i) => {
                    const v = label === 'Équipements' ? fmt(c) : esc(fmt(c));
                    html += `<td class="${best !== null && scores[i] === best ? 'best' : ''}">${v}</td>`;
                });
                html += '</tr>';
            });
            html += '<tr><th></th>';
            picked.forEach((c) => { html += `<td><a class="btn btn-dark btn-sm" href="${esc(c.url)}#essai">Essayer</a></td>`; });
            html += '</tr></tbody></table>';
            table.innerHTML = html;
        }
        const rest = all.filter((c) => !picked.includes(c));
        $('[data-pick-title]', app).hidden = !rest.length || picked.length >= MAX_COMPARE;
        $('[data-compare-pick]', app).innerHTML = picked.length >= MAX_COMPARE ? '' : rest.map((c) => `<button data-compare="${esc(c.slug)}">${c.image ? `<img src="${esc(c.image)}" alt="">` : ''}<span>${esc(c.name)}<br><span class="muted" style="font-weight:600">${esc(c.price_f)}</span></span></button>`).join('');
    }

    refresh();
})();
