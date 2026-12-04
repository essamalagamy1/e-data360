// Small behaviours for the inner pages. Each one looks for its own markup and does nothing if it isn't there.

// CSS animations keep running (and cost battery) even when you have scrolled past them.
// Mark every block that is off screen so its animations pause, and the whole page while the tab is hidden.
function pauseOffscreen() {
    const blocks = document.querySelectorAll('main > section, main > article, main > header, .x-section, .x-hero, footer');
    if (!('IntersectionObserver' in window) || !blocks.length) return;
    // SVG drawings that animate themselves (<animate>) ignore CSS: they are paused through the SVG itself.
    // Still frames (thumbnails frozen on purpose) carry data-still and are never woken.
    const svgsIn = (node) => new Set([...node.querySelectorAll('animate, animateTransform, animateMotion')].map((a) => {
        let s = a.ownerSVGElement; while (s?.ownerSVGElement) s = s.ownerSVGElement; return s;
    }).filter((s) => s && !s.closest('[data-still]')));
    const setPaused = (node, off) => svgsIn(node).forEach((s) => (off ? s.pauseAnimations() : s.unpauseAnimations()));
    const io = new IntersectionObserver((list) => list.forEach((e) => {
        e.target.classList.toggle('x-off', !e.isIntersecting);
        setPaused(e.target, !e.isIntersecting);
    }), { rootMargin: '120px 0px' });
    blocks.forEach((b) => io.observe(b));
    document.addEventListener('visibilitychange', () => {
        document.documentElement.classList.toggle('x-off', document.hidden);
        if (document.hidden) setPaused(document, true);
        else blocks.forEach((b) => { if (!b.classList.contains('x-off')) setPaused(b, false); });
    });
}

// The org chart on /about-us builds itself once, when it scrolls into view
function orgChart() {
    const org = document.querySelector('[data-org]');
    if (!org) return;
    if (!('IntersectionObserver' in window)) { org.classList.add('is-in'); return; }
    const io = new IntersectionObserver(([e]) => { if (e.isIntersecting) { org.classList.add('is-in'); io.disconnect(); } }, { threshold: 0.18 });
    io.observe(org);
}

export function initPages() {
    pauseOffscreen();
    orgChart();
    liveDashboard();
    zoom();
    dropFiles();
    readingBar();
    keyOpen();
    madd();
}

/* the live Power BI report loads only when the visitor asks for it: the page stays light until then */
function liveDashboard() {
    document.querySelectorAll('[data-live]').forEach((fig) => {
        fig.querySelector('[data-live-start]')?.addEventListener('click', () => {
            const f = document.createElement('iframe');
            f.src = fig.dataset.live; f.title = 'Power BI'; f.allowFullscreen = true; f.loading = 'eager';
            fig.querySelector('.x-pd__view').replaceChildren(f);
            fig.classList.add('is-live');
        }, { once: true });
    });
}

/* the screenshots open big in a dialog; Escape or a click outside closes it */
function zoom() {
    const box = document.querySelector('[data-zoom-box]');
    if (!box) return;
    const img = box.querySelector('img');
    document.querySelectorAll('[data-zoom]').forEach((b) => b.addEventListener('click', () => {
        img.src = b.dataset.zoom;
        box.showModal();
    }));
    box.querySelector('[data-zoom-close]')?.addEventListener('click', () => box.close());
    box.addEventListener('click', (e) => { if (e.target === box) box.close(); });
}

/* a file field that shows the chosen file's name, and takes a file dropped on it */
function dropFiles() {
    document.querySelectorAll('[data-drop]').forEach((zone) => {
        const input = zone.querySelector('input[type=file]'), out = zone.querySelector('[data-drop-name]');
        const sync = () => { const f = input.files?.[0]; zone.classList.toggle('has-file', !!f); if (out) out.textContent = f ? f.name : out.dataset.empty; };
        input.addEventListener('change', sync);
        ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, (e) => { e.preventDefault(); zone.classList.add('is-over'); }));
        ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.remove('is-over')));
        zone.addEventListener('drop', (e) => { e.preventDefault(); if (e.dataTransfer.files.length) { input.files = e.dataTransfer.files; sync(); } });
    });
}

/* a thin bar at the top that fills as you read an article */
function readingBar() {
    const bar = document.querySelector('[data-read-bar]'), art = document.querySelector('[data-read]');
    if (!bar || !art) return;
    const set = () => {
        const r = art.getBoundingClientRect();
        const p = Math.min(1, Math.max(0, -r.top / Math.max(1, r.height - innerHeight)));
        bar.style.transform = `scaleX(${p})`;
    };
    addEventListener('scroll', set, { passive: true }); set();
}

/* things that act like buttons but aren't <button>: Enter and Space press them */
function keyOpen() {
    document.querySelectorAll('[role=button][tabindex]').forEach((n) => n.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); n.click(); }
    }));
}

/* Thmanyah's madd: in each big Arabic title, the longest word gets a stretched letter (a run of tatweel,
   which the font draws as one smooth line). Done here, not in the HTML, so search and copy see the plain word. */
const NO_JOIN = 'اأإآدذرزوؤةىءـ';
const ARABIC = /[ء-ي]/;
export function stretchWord(word, n = 3) {
    const letters = [...word];
    if (letters.length < 4 || /ـ/.test(word)) return null;
    // the joining letter nearest to 60% of the word, that has an Arabic letter after it
    const target = Math.round(letters.length * 0.6);
    let best = -1;
    for (let i = 1; i < letters.length - 1; i++) {
        if (!ARABIC.test(letters[i]) || NO_JOIN.includes(letters[i]) || !ARABIC.test(letters[i + 1])) continue;
        if (best < 0 || Math.abs(i - target) < Math.abs(best - target)) best = i;
    }
    if (best < 0) return null;
    return letters.slice(0, best + 1).join('') + 'ـ'.repeat(n) + letters.slice(best + 1).join('');
}
function madd() {
    if (document.documentElement.lang !== 'ar') return;
    const sel = 'h1, .x-head h2, .x-cta h2, .x-pd__ask h2, .x-tale__part h3';
    document.querySelectorAll(sel).forEach((h) => {
        if (h.closest('[data-hero]') && h.querySelector('[data-hero-word]')) return;
        const walker = document.createTreeWalker(h, NodeFilter.SHOW_TEXT);
        let pick = null, len = 0;
        for (let t = walker.nextNode(); t; t = walker.nextNode()) {
            for (const w of t.data.split(/\s+/)) {
                const L = [...w].filter((c) => ARABIC.test(c)).length;
                if (L > len) { len = L; pick = { t, w }; }
            }
        }
        if (!pick || len < 4) return;
        const s = stretchWord(pick.w, len > 6 ? 2 : 3);
        if (s) pick.t.data = pick.t.data.replace(pick.w, s);
    });
}
