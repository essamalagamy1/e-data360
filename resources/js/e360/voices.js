// Clients and what they said, in one band.
// The sector's name runs across the full width; balls (clients and sectors) are thrown up from the bottom,
// slow down near the top, fall back out of sight and get thrown again. Hover slows the band so a ball can
// be caught; clicking a client shows their review, clicking a sector switches the band and the reviews to it.
import { el, clamp, reducedMotion, isRTL } from './util.js';

const SECTOR_COLORS = {
    edu: 'var(--cyan)', health: 'var(--aqua)', energy: 'var(--mint)', realestate: 'var(--green)', retail: 'var(--lime)',
    industry: 'var(--mint)', gov: 'var(--cyan)', hr: 'var(--aqua)', business: 'var(--lime)', hospitality: 'var(--green)',
};
const colorOf = (key) => SECTOR_COLORS[key] || 'var(--lime)';

export function initVoices(data) {
    const band = document.querySelector('[data-band]');
    const spot = document.querySelector('[data-spot]');
    if (!band || !spot) return;
    const t = data.voices || {};
    const sectors = (data.sectors || []).filter((s) => s.count > 0 || s.clients > 0);
    const clients = data.clients || [];
    const reviews = data.reviews || [];
    if (!sectors.length || !reviews.length) return;

    const word = band.querySelector('[data-band-word]');
    const meta = band.querySelector('[data-band-meta]');
    const ballBox = band.querySelector('[data-band-balls]');
    const chipBox = band.querySelector('[data-band-chips]');
    const label = (key) => sectors.find((s) => s.key === key)?.label || '';

    let active = null; // sector key, null = all
    let list = reviews;
    let idx = 0;

    /* ---------- the review card */
    const stars = el('div', { class: 'x-spot__stars', 'aria-hidden': 'true' });
    const quote = el('blockquote', { class: 'x-spot__q' });
    const avatar = el('span', { class: 'x-spot__avatar', 'aria-hidden': 'true' });
    const who = el('strong');
    const role = el('small');
    const tag = el('button', { type: 'button', class: 'x-spot__tag' });
    const count = el('span', { class: 'x-spot__count' });
    const bar = el('i', { class: 'x-spot__bar' }, [el('em')]);
    const prev = el('button', { type: 'button', class: 'x-icon-btn', 'aria-label': t.prev || 'Previous' }, [arrow(-1)]);
    const next = el('button', { type: 'button', class: 'x-icon-btn', 'aria-label': t.next || 'Next' }, [arrow(1)]);
    const body = el('div', { class: 'x-spot__body' }, [stars, quote, el('div', { class: 'x-spot__by' }, [avatar, el('span', {}, [who, role]), tag])]);
    spot.replaceChildren(
        body,
        el('div', { class: 'x-spot__nav' }, [prev, count, next, bar]),
    );
    prev.addEventListener('click', () => go(-1, true));
    next.addEventListener('click', () => go(1, true));
    tag.addEventListener('click', () => setSector(tag.dataset.key === active ? null : tag.dataset.key));

    function showReview(r, dir = 0) {
        stars.textContent = '★'.repeat(clamp(r.rating || 5, 1, 5));
        quote.textContent = r.text;
        who.textContent = r.who || t.client || '';
        role.textContent = r.role || '';
        avatar.textContent = (r.who || '★').trim().charAt(0);
        tag.textContent = label(r.sector);
        tag.dataset.key = r.sector;
        tag.style.setProperty('--c', colorOf(r.sector));
        spot.style.setProperty('--c', colorOf(r.sector));
        count.textContent = `${String(idx + 1).padStart(2, '0')} / ${String(list.length).padStart(2, '0')}`;
        balls.forEach((b) => b.node.classList.toggle('is-on', !!b.review && b.review.id === r.id));
        if (dir && !reducedMotion()) {
            const x = dir * (isRTL() ? -1 : 1) * 26;
            body.animate([{ opacity: 0, transform: `translateX(${x}px)` }, { opacity: 1, transform: 'none' }], { duration: 480, easing: 'cubic-bezier(.2,.7,.1,1)' });
        }
        restartTimer();
    }
    function go(k, user) {
        if (!list.length) return;
        idx = (idx + k + list.length) % list.length;
        showReview(list[idx], k);
        if (user) hold = performance.now() + 12000;
    }

    /* ---------- autoplay: every 8 s, paused while the reader hovers the card */
    const PERIOD = 8000;
    let started = performance.now(), hold = 0, overSpot = false;
    spot.addEventListener('pointerenter', () => { overSpot = true; });
    spot.addEventListener('pointerleave', () => { overSpot = false; started = performance.now() - progress * PERIOD; });
    let progress = 0;
    function restartTimer() { started = performance.now(); progress = 0; }

    /* ---------- the big sector word + its numbers */
    function setWord() {
        const text = active ? label(active) : (t.word_all || '');
        const n = active ? sectors.find((s) => s.key === active)?.count : reviews.length;
        band.style.setProperty('--sc', active ? colorOf(active) : 'var(--lime)');
        const inner = el('span', { text });
        if (!reducedMotion() && word.firstChild) {
            const old = word.firstChild;
            old.animate([{ transform: 'none', opacity: 1 }, { transform: 'translateY(-40%)', opacity: 0 }], { duration: 420, easing: 'cubic-bezier(.65,0,.35,1)', fill: 'forwards' }).finished.then(() => old.remove());
            inner.animate([{ transform: 'translateY(40%)', opacity: 0 }, { transform: 'none', opacity: 1 }], { duration: 620, delay: 120, easing: 'cubic-bezier(.2,.7,.1,1)', fill: 'backwards' });
            word.append(inner);
        } else word.replaceChildren(inner);
        fitWord(inner);
        const names = active ? clients.filter((c) => c.sector === active).slice(0, 6).map((c) => c.name) : [];
        meta.replaceChildren(
            el('b', { text: String(n || 0) }),
            el('span', { text: active ? (t.reviews_in || '') : (t.reviews_all || '') }),
            ...(names.length ? [el('small', { text: names.join('، ') })] : []),
        );
        chipBox.querySelectorAll('button').forEach((c) => c.setAttribute('aria-pressed', String((c.dataset.key || null) === active)));
    }
    // the word always spans the band: measure it once at a reference size, then scale
    function fitWord(node) {
        node.style.fontSize = '100px';
        const w = node.getBoundingClientRect().width || 1;
        const target = band.clientWidth * 0.94;
        node.style.fontSize = clamp((100 * target) / w, 60, band.clientHeight * 0.62) + 'px';
    }

    function setSector(key) {
        active = key;
        list = key ? reviews.filter((r) => r.sector === key) : reviews;
        if (!list.length) list = reviews;
        idx = 0;
        setWord();
        showReview(list[0], 1);
        balls.forEach((b) => b.node.classList.toggle('is-dim', !!key && b.sector !== key));
    }

    /* ---------- sector chips (keyboard and screen-reader way in, and a legend) */
    chipBox.replaceChildren(
        chip(null, t.all_sectors || ''),
        ...sectors.map((s) => chip(s.key, s.label)),
    );
    function chip(key, text) {
        const b = el('button', { type: 'button', 'aria-pressed': 'false', text, style: { '--c': key ? colorOf(key) : 'var(--lime)' } });
        if (key) b.dataset.key = key;
        b.addEventListener('click', () => setSector(key));
        return b;
    }

    /* ---------- the balls */
    const balls = [];
    sectors.forEach((s) => balls.push(makeBall({ kind: 'sector', sector: s.key, text: s.label, size: 1 })));
    // every organisation we worked for gets a ball, not only the ones that wrote a review
    let nClient = 0;
    clients.forEach((c) => {
        if (sectors.some((s) => s.key === c.sector)) balls.push(makeBall({ kind: 'client', sector: c.sector, text: c.name, review: reviews.find((r) => r.sector === c.sector && r.tag === c.name) || null, size: 0, n: nClient++ }));
    });
    ballBox.replaceChildren(...balls.map((b) => b.node));

    function makeBall({ kind, sector, text, review, size, n = 0 }) {
        const node = el('button', {
            type: 'button', class: `x-ball x-ball--${kind}`, style: { '--c': colorOf(sector) },
            'aria-label': text,
        }, [el('span', { text })]);
        const b = { node, kind, sector, review, size, n, x: 0, y: 0, vx: 0, vy: 0, r: 30, wait: 0, back: false, held: false, off: false };
        node.addEventListener('click', () => {
            if (kind === 'sector') { setSector(active === sector ? null : sector); return; }
            // a client ball opens its sector: the band and the reviews switch to that sector
            if (active !== sector) setSector(sector);
            const i = review ? list.findIndex((x) => x.id === review.id) : -1;
            if (i >= 0) { idx = i; showReview(list[idx], 1); }
            balls.forEach((x) => x.node.classList.toggle('is-on', x === b));
            hold = performance.now() + 15000;
            spot.scrollIntoView?.({ block: 'nearest', behavior: reducedMotion() ? 'auto' : 'smooth' });
        });
        node.addEventListener('pointerenter', () => { b.held = true; });
        node.addEventListener('pointerleave', () => { b.held = false; });
        node.addEventListener('focus', () => { b.held = true; });
        node.addEventListener('blur', () => { b.held = false; });
        return b;
    }

    let W = 0, H = 0, G = 80;
    function measure() {
        W = band.clientWidth; H = band.clientHeight;
        // gravity chosen so a throw to the top takes ~6 s up and down: slow, floaty
        G = (2 * H * 0.8) / 9;
        const base = clamp(W / 1400, 0.62, 1);
        // a phone has room for fewer balls: every sector, and the first clients only
        const phone = W < 700;
        balls.forEach((b) => {
            b.off = phone && b.kind === 'client' && b.n >= 12;
            b.node.hidden = b.off;
            b.r = phone ? (b.kind === 'sector' ? 40 : 29) : (b.kind === 'sector' ? clamp(62 * base, 44, 66) : clamp(40 * base, 30, 44));
            b.node.style.setProperty('--d', `${2 * b.r}px`);
        });
        if (word.firstChild) fitWord(word.firstChild);
    }

    function launch(b, first) {
        const apex = H * (0.06 + Math.random() * (b.kind === 'sector' ? 0.3 : 0.42));
        b.x = b.r + Math.random() * (W - 2 * b.r);
        b.vx = (W / 2 - b.x) * 0.02 * Math.random() + (Math.random() - 0.5) * 14;
        b.vy = -Math.sqrt(2 * G * (H + b.r - apex));
        b.y = H + b.r;
        b.back = b.kind === 'client' && Math.random() < 0.45;
        b.node.classList.toggle('is-back', b.back);
        if (first) {
            // start mid-flight so the band is full the moment it is seen
            const tt = Math.random() * (2 * -b.vy / G);
            b.x += b.vx * tt; b.y += b.vy * tt + 0.5 * G * tt * tt; b.vy += G * tt;
        }
    }

    function place(b) {
        b.node.style.transform = `translate3d(${(b.x - b.r).toFixed(1)}px, ${(b.y - b.r).toFixed(1)}px, 0)`;
    }

    let raf = 0, last = 0, visible = false, slow = 1, over = false;
    band.addEventListener('pointerenter', () => { over = true; });
    band.addEventListener('pointerleave', () => { over = false; });

    function frame(now) {
        raf = 0;
        const dt = Math.min(0.05, (now - (last || now)) / 1000);
        last = now;
        slow += ((over ? 0.22 : 1) - slow) * 0.08;
        for (const b of balls) {
            if (b.held || b.off) continue;
            if (b.wait > 0) { b.wait -= dt; continue; }
            const s = dt * slow;
            b.vy += G * s;
            b.x += b.vx * s; b.y += b.vy * s;
            if (b.x < b.r) { b.x = b.r; b.vx = Math.abs(b.vx); }
            if (b.x > W - b.r) { b.x = W - b.r; b.vx = -Math.abs(b.vx); }
            if (b.vy > 0 && b.y > H + b.r + 4) { launch(b); b.wait = Math.random() * 1.4; }
            place(b);
        }
        // the review card moves on by itself unless the reader is busy with it
        if (!overSpot && now > hold) {
            progress = (now - started) / PERIOD;
            if (progress >= 1) go(1, false);
        }
        bar.firstChild.style.transform = `scaleX(${clamp(progress, 0, 1).toFixed(3)})`;
        if (visible) raf = requestAnimationFrame(frame);
    }

    function still() {
        // reduced motion: lay the balls out once, no flight
        balls.filter((b) => !b.off).forEach((b, i) => {
            const cols = Math.max(4, Math.floor(W / 120));
            b.x = ((i % cols) + 0.5) * (W / cols);
            b.y = H * 0.2 + Math.floor(i / cols) * 90;
            if (b.y > H - b.r) b.node.hidden = true;
            place(b);
        });
    }

    measure();
    if (reducedMotion()) still();
    else balls.forEach((b) => launch(b, true));
    balls.forEach(place);
    setWord();
    showReview(list[0]);

    new ResizeObserver(() => { measure(); if (reducedMotion()) still(); }).observe(band);
    document.fonts?.ready.then(() => word.firstChild && fitWord(word.firstChild));
    new IntersectionObserver(([e]) => {
        visible = e.isIntersecting;
        last = 0;
        if (visible && !raf && !reducedMotion()) raf = requestAnimationFrame(frame);
    }, { rootMargin: '80px' }).observe(band);
    // reduced motion still gets a manual review card; autoplay stays off
    if (reducedMotion()) hold = Infinity;
}

function arrow(dir) {
    const ns = 'http://www.w3.org/2000/svg';
    const s = document.createElementNS(ns, 'svg');
    s.setAttribute('viewBox', '0 0 24 24');
    s.setAttribute('aria-hidden', 'true');
    const p = document.createElementNS(ns, 'path');
    // "previous" points to the reading start: right in Arabic, left in English
    const toRight = (dir > 0) === !isRTL();
    p.setAttribute('d', toRight ? 'M9 5l7 7-7 7' : 'M15 5l-7 7 7 7');
    s.append(p);
    return s;
}
