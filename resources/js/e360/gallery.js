// 3D project gallery: every project in one scene, laid out as a spiral you scroll down through,
// a ring, a tunnel or a curved wall (or a plain grid). Click a card for details.
import { el, clamp, reducedMotion, isRTL } from './util.js';

const TAU = Math.PI * 2;

// Each layout maps a card's distance from the focus (d, in cards) to a pose.
const LAYOUTS = {
    coil: {
        // A spiral that turns by itself: projects come down it one after another, each passing the front.
        size: (W) => clamp(W * 0.2, 160, 280),
        unit: (g) => g.cw * 0.8,
        radius: (g) => clamp(g.W * 0.26, 140, 380),
        scene: (g) => `translateY(${(-LAYOUTS.coil.radius(g) * 0.24).toFixed(0)}px) translateZ(${(-LAYOUTS.coil.radius(g)).toFixed(0)}px) rotateX(-12deg)`,
        pose(d, g) {
            const R = LAYOUTS.coil.radius(g);
            const a = d * 0.56;
            const c = Math.cos(a);
            const far = Math.abs(d);
            const o = far > 6 ? 0 : far > 4.2 ? 1 - (far - 4.2) / 1.8 : 1;
            return {
                x: R * Math.sin(a) * g.dir, y: -d * g.cw * 0.24, z: R * c,
                ry: a * g.dir, s: 1 + 0.06 * Math.max(0, 1 - far), o: o * (0.22 + 0.78 * Math.pow((c + 1) / 2, 1.5)), dim: (1 - c) / 2,
            };
        },
    },
    spiral: {
        // A helix: scrolling the page walks you down it, each project turning to the front in its place.
        size: (W) => clamp(W * 0.26, 190, 330),
        unit: () => 1,
        radius: (g) => clamp(g.W * 0.33, 140, 480),
        scene: (g) => `translateZ(${(-LAYOUTS.spiral.radius(g)).toFixed(0)}px) rotateX(-5deg)`,
        pose(d, g) {
            const R = LAYOUTS.spiral.radius(g);
            const a = d * 0.62;
            const c = Math.cos(a);
            const far = Math.abs(d);
            const o = far > 5 ? 0 : far > 2.8 ? 1 - (far - 2.8) / 2.2 : 1;
            return {
                x: R * Math.sin(a) * g.dir, y: d * g.cw * 0.6, z: R * c,
                ry: (a + (c < 0 ? Math.PI : 0)) * g.dir, s: 1 + 0.1 * Math.max(0, 1 - far), o: o * (0.35 + 0.65 * (c + 1) / 2), dim: (1 - c) / 2,
            };
        },
    },
    ring: {
        // A carousel ring seen slightly from above: the back half shows through, dimmed.
        size: (W) => clamp(W * 0.2, 170, 300),
        unit: (g) => g.cw * 0.85,
        radius: (g) => { const step = TAU / g.slots; return (g.cw * 1.1) / (2 * Math.sin(step / 2)); },
        scene: (g) => `translateY(${g.teaser ? -17 : -6}%) translateZ(${(-LAYOUTS.ring.radius(g) * 0.92).toFixed(0)}px) rotateX(-10deg)`,
        pose(d, g) {
            const step = TAU / g.slots;
            const R = LAYOUTS.ring.radius(g);
            const a = d * step;
            const front = (Math.cos(a) + 1) / 2; // 1 in front, 0 at the back
            const spare = Math.abs(d) > g.slots / 2 ? 0 : 1; // more projects than slots: the extras wait unseen
            return {
                x: R * Math.sin(a) * g.dir, y: 0, z: R * Math.cos(a),
                ry: (a + (Math.cos(a) < 0 ? Math.PI : 0)) * g.dir, s: 1, o: spare * (0.28 + 0.72 * Math.pow(front, 1.4)), dim: 1 - front,
            };
        },
    },
    tunnel: {
        // Cards line the walls of a tunnel and come to the middle as they reach you.
        size: (W) => clamp(W * 0.28, 220, 380),
        unit: () => 170,
        pose(d, g) {
            const k = clamp(Math.abs(d) * 1.2, 0, 1);
            const ang = d * 1.15 + 0.5;
            const Rt = Math.min(g.W * 0.5, g.H * 0.85);
            const o = d < -0.3 ? clamp(1 + (d + 0.3) * 2.8, 0, 1) : d > 8 ? clamp(1 - (d - 8) / 2.5, 0, 1) : 1;
            return {
                x: Math.cos(ang) * Rt * k * g.dir, y: Math.sin(ang) * Rt * 0.7 * k, z: Math.min(-d * 520 + 150, 700),
                ry: -Math.cos(ang) * 0.6 * k * g.dir, rx: Math.sin(ang) * 0.45 * k, s: 1, o, dim: clamp(d / 9, 0, 0.8),
            };
        },
    },
    wall: {
        size: (W) => clamp(W * 0.19, 150, 250),
        unit: (g) => (g.cw * 1.1) / g.rows,
        pose(d, g) {
            // d arrives in card units; the wall moves a whole column (rows cards) at a time.
            const col = d.col, row = d.row;
            const Rw = Math.max(g.W * 0.95, 700);
            const a = (col * g.cw * 1.1) / Rw;
            const rowH = g.cw * 0.625 * 1.14;
            const far = Math.abs(a);
            return {
                x: Rw * Math.sin(a) * g.dir, y: (row - (g.rows - 1) / 2) * rowH, z: Rw * (1 - Math.cos(a)) * 0.9 - 260,
                ry: a * g.dir, s: 1, o: far > 1.25 ? 0 : far > 1 ? 1 - (far - 1) / 0.25 : 1,
            };
        },
    },
};

export function createGallery(root, { items, t = {}, teaser = false, total = 0, onOpen }) {
    // phones start with every project side by side; a ring is hard to read at that width
    let mode = (teaser && innerWidth <= 760 && 'grid') || root.dataset.startMode || root.dataset.mode || 'ring';
    root.dataset.mode = mode;
    let list = [];
    let cards = [];
    let pos = 0, target = 0, scrollShift = 0;
    let raf = 0, visible = false, auto = (teaser || mode === 'coil' || mode === 'ring') && !reducedMotion(), idleUntil = 0, hover = false;
    let drag = null;
    let geo = { W: 0, H: 0, cw: 260, n: 0, rows: 3, dir: 1, slots: 14, step: teaser ? 120 : 160, teaser };   // the home ring sits higher in a shorter box
    let nowIdx = -1;

    const scene = el('div', { class: 'x-gallery__scene' });
    const label = el('div', { class: 'x-gallery__label', 'aria-hidden': 'true' }, [el('b'), el('span')]);
    const hint = el('p', { class: 'x-gallery__hint', text: t.hint || '' });
    // spiral mode: which project is in front, and how far down the spiral you are
    const now = el('div', { class: 'x-gallery__now', 'aria-hidden': 'true' }, [
        el('b'), el('span'), el('i', {}, [el('em')]),
    ]);
    // the stage is "display: contents" except in spiral mode, where it sticks to the screen while the page scrolls
    const stage = el('div', { class: 'x-gallery__stage' }, [label, scene, now, hint]);
    root.replaceChildren(stage);
    root.setAttribute('role', 'region');

    const spiral = () => mode === 'spiral';

    function measure() {
        geo.n = list.length;
        if (spiral()) {
            root.style.height = `${Math.round(innerHeight + Math.max(0, geo.n - 1) * geo.step)}px`;
            hint.textContent = t.hint_spiral || t.hint || '';
        } else {
            root.style.height = '';
            hint.textContent = t.hint || '';
        }
        const r = (spiral() ? stage : root).getBoundingClientRect();
        geo.W = r.width; geo.H = r.height || 560;
        geo.dir = isRTL() ? -1 : 1;
        const L = LAYOUTS[mode];
        if (!L) return;
        geo.cw = L.size(geo.W);
        geo.rows = geo.H > 600 ? 3 : 2;
        geo.slots = Math.max(10, Math.min(geo.n, 18));
        scene.style.transform = L.scene ? L.scene(geo) : '';
        root.style.setProperty('--cw', geo.cw + 'px');
    }

    function setItems(next) {
        list = next.slice();
        cards = list.map((p, i) => {
            const b = el('button', { type: 'button', class: 'x-card', 'aria-label': p.title, 'data-i': i }, [
                el('img', { loading: mode === 'grid' && i < 6 ? 'eager' : 'lazy', decoding: 'async', alt: '', src: p.img }),
                el('span', { class: 'x-card__t', text: p.title }),
            ]);
            b.addEventListener('click', (e) => {
                if (drag?.moved) { e.preventDefault(); return; }
                onOpen?.(p, list, b);
            });
            b.addEventListener('focus', () => {
                if (spiral()) { if (Math.abs(i - target) > 0.5) scrollToCard(i); return; }
                if (mode !== 'grid') { stopAuto(); target = nearest(i); kick(); }
            });
            return b;
        });
        scene.replaceChildren(...cards);
        label.firstChild.textContent = total || list.length;
        label.lastChild.textContent = (t.count || ':count').replace(':count', list.length).replace(/^\d+\s*/, '');
        pos = target = 0;
        nowIdx = -1;
        measure();
        fromScroll();
        pos = target;
        render();
        kick();
    }

    // The integer position closest to `target` that lands card i in front (positions wrap around).
    function nearest(i) {
        const n = list.length || 1;
        if (mode === 'wall') {
            const cols = Math.ceil(n / geo.rows);
            const c = Math.floor(i / geo.rows);
            const cur = target / geo.rows;
            return (cur + wrap(c - cur, cols)) * geo.rows;
        }
        return target + wrap(i - target, n);
    }

    function render() {
        if (mode === 'grid' || !LAYOUTS[mode]) return;
        const L = LAYOUTS[mode];
        const n = list.length;
        const p = pos + scrollShift;
        const cols = Math.ceil(n / geo.rows);
        for (let i = 0; i < n; i++) {
            const c = cards[i];
            let d;
            if (mode === 'wall') d = { col: wrap(Math.floor(i / geo.rows) - p / geo.rows, cols), row: i % geo.rows };
            else if (mode === 'spiral') d = i - p;
            else d = wrap(i - p, n);
            const q = L.pose(d, geo);
            const hidden = q.o < 0.03;
            if (hidden) {
                // park hidden cards far behind the scene: a card behind the camera would render huge
                if (!c.classList.contains('is-out')) { c.style.transform = 'translate3d(0, 0, -4000px) scale(.01)'; c.style.opacity = '0'; c.classList.add('is-out'); c.tabIndex = -1; }
                continue;
            }
            c.style.transform = `translate3d(${q.x.toFixed(1)}px, ${q.y.toFixed(1)}px, ${q.z.toFixed(1)}px) rotateY(${q.ry.toFixed(4)}rad) rotateX(${(q.rx || 0).toFixed(4)}rad) scale(${q.s})`;
            c.style.opacity = q.o.toFixed(3);
            c.style.filter = q.dim ? `brightness(${(1 - q.dim * 0.55).toFixed(2)}) saturate(${(1 - q.dim * 0.5).toFixed(2)})` : '';
            c.classList.remove('is-out');
            c.tabIndex = 0;
        }
        if (spiral()) showNow(clamp(Math.round(p), 0, n - 1), n ? p / Math.max(1, n - 1) : 0);
        if (mode === 'coil' && n) {
            const f = ((Math.round(p) % n) + n) % n;
            cards.forEach((c, k) => c.classList.toggle('is-front', k === f));
        }
    }

    function showNow(i, f) {
        now.lastChild.firstChild.style.transform = `scaleX(${clamp(f, 0, 1).toFixed(4)})`;
        if (i === nowIdx || !list[i]) return;
        nowIdx = i;
        now.firstChild.textContent = `${String(i + 1).padStart(2, '0')} / ${String(list.length).padStart(2, '0')}`;
        now.children[1].textContent = list[i].title;
        cards.forEach((c, k) => c.classList.toggle('is-front', k === i));
    }

    // spiral: the page's scroll position decides which project is in front
    function fromScroll() {
        if (!spiral()) return;
        const r = root.getBoundingClientRect();
        target = clamp(-r.top / geo.step, 0, Math.max(0, list.length - 1));
    }
    function scrollToCard(i) {
        const top = root.getBoundingClientRect().top + scrollY + i * geo.step;
        scrollTo({ top, behavior: reducedMotion() ? 'auto' : 'smooth' });
    }

    function tick(now) {
        raf = 0;
        const coil = mode === 'coil';
        if ((auto || (coil && !reducedMotion())) && !spiral() && !drag && now > idleUntil && !(coil && hover)) target += coil ? 0.0065 : mode === 'tunnel' ? 0.006 : 0.0045;
        const diff = target - pos;
        pos += diff * (drag ? 0.35 : spiral() ? 0.13 : 0.1);
        render();
        if (visible && ((auto && !spiral()) || (coil && !reducedMotion()) || drag || Math.abs(diff) > 0.0005)) raf = requestAnimationFrame(tick);
    }
    const kick = () => { if (!raf && visible) raf = requestAnimationFrame(tick); };
    const stopAuto = (ms = 6000) => { idleUntil = performance.now() + ms; };

    /* ---------- input */
    const unit = () => LAYOUTS[mode]?.unit(geo) || 200;
    const snap = (v) => (mode === 'wall' ? Math.round(v / geo.rows) * geo.rows : Math.round(v));

    root.addEventListener('pointerenter', () => { hover = true; });
    root.addEventListener('pointerleave', () => { hover = false; kick(); });
    root.addEventListener('pointerdown', (e) => {
        if (mode === 'grid' || spiral() || e.button !== 0) return;
        drag = { x: e.clientX, y: e.clientY, t0: target, moved: false, id: e.pointerId, vx: 0, lx: e.clientX, lt: performance.now() };
        stopAuto();
    });
    root.addEventListener('pointermove', (e) => {
        if (!drag || drag.ended || e.pointerId !== drag.id) return;
        const dx = e.clientX - drag.x;
        if (!drag.moved && Math.abs(dx) > 7 && Math.abs(dx) > Math.abs(e.clientY - drag.y)) {
            drag.moved = true;
            root.setPointerCapture(e.pointerId);
            root.classList.add('is-dragging');
        }
        if (!drag.moved) return;
        const now = performance.now();
        drag.vx = (e.clientX - drag.lx) / Math.max(1, now - drag.lt);
        drag.lx = e.clientX; drag.lt = now;
        target = drag.t0 - (dx / unit()) * geo.dir;
        kick();
    });
    const end = (e) => {
        if (!drag || drag.ended || (e && e.pointerId !== drag.id)) return;
        drag.ended = true;
        if (drag.moved) {
            target = snap(target - ((drag.vx * 220) / unit()) * geo.dir);
            root.classList.remove('is-dragging');
            const d = drag;
            setTimeout(() => { if (drag === d) drag = null; }, 0); // let the click after a drag see `moved`
        } else drag = null;
        stopAuto();
        kick();
    };
    root.addEventListener('pointerup', end);
    root.addEventListener('pointercancel', end);
    // on touch the card holds the pointer first: handing it to the root fires this event from the card, and that is not the end of the drag
    root.addEventListener('lostpointercapture', (e) => { if (e.target === root) end(e); });

    let wheelSnap = 0;
    root.addEventListener('wheel', (e) => {
        if (mode === 'grid' || spiral()) return;
        const horizontal = Math.abs(e.deltaX) > Math.abs(e.deltaY);
        if (!horizontal && !e.shiftKey) return; // never hijack normal page scrolling
        e.preventDefault();
        stopAuto();
        target += ((horizontal ? e.deltaX : e.deltaY) / unit()) * geo.dir;
        clearTimeout(wheelSnap);
        wheelSnap = setTimeout(() => { target = snap(target); kick(); }, 140);
        kick();
    }, { passive: false });

    root.addEventListener('keydown', (e) => {
        if (mode === 'grid') return;
        if (spiral()) {
            const fwd = isRTL() ? 'ArrowLeft' : 'ArrowRight', back = isRTL() ? 'ArrowRight' : 'ArrowLeft';
            const k = { ArrowDown: 1, ArrowUp: -1, [fwd]: 1, [back]: -1 }[e.key];
            if (!k) return;
            e.preventDefault();
            const i = clamp(Math.round(target) + k, 0, list.length - 1);
            scrollToCard(i);
            cards[i]?.focus({ preventScroll: true });
            return;
        }
        const step = mode === 'wall' ? geo.rows : 1;
        const k = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
        if (!k) return;
        e.preventDefault();
        stopAuto();
        target = snap(target) + k * step * geo.dir;
        kick();
        // move focus with the scene so keyboard users stay on the card in front
        const n = list.length;
        const front = ((Math.round(mode === 'wall' ? target : target) % n) + n) % n;
        cards[front]?.focus({ preventScroll: true });
    });

    /* ---------- scroll: walks down the spiral; the teaser ring turns a little as the page scrolls past it */
    addEventListener('scroll', () => {
        if (!visible) return;
        if (spiral()) { fromScroll(); kick(); return; }
        if (!teaser || mode === 'grid' || reducedMotion()) return;
        const r = root.getBoundingClientRect();
        scrollShift = ((r.top + r.height / 2 - innerHeight / 2) / innerHeight) * -2.2;
        kick();
        if (!raf) render();
    }, { passive: true });
    addEventListener('resize', () => { if (spiral()) { measure(); fromScroll(); render(); } });

    new IntersectionObserver(([e]) => {
        visible = e.isIntersecting;
        if (visible) { fromScroll(); kick(); }
    }, { rootMargin: '100px' }).observe(root);
    new ResizeObserver(() => { measure(); render(); }).observe(root);

    function setMode(m) {
        if (m === mode) return;
        const was = mode;
        mode = m;
        root.dataset.mode = m;
        cards.forEach((c) => { c.style.transform = ''; c.style.opacity = ''; c.style.filter = ''; c.classList.remove('is-out', 'is-front'); c.tabIndex = 0; });
        if ((m === 'coil' || m === 'ring') && !reducedMotion()) auto = true;
        scrollShift = 0;
        nowIdx = -1;
        if (was === 'spiral') pos = target = Math.round(pos);
        pos = target = snap(target);
        measure();
        if (m === 'spiral') { fromScroll(); pos = target; }
        if (m !== 'grid') { render(); kick(); }
    }

    setItems(items);
    return { setItems, setMode, get mode() { return mode; } };
}

function wrap(d, n) {
    if (n <= 0) return 0;
    return ((((d + n / 2) % n) + n) % n) - n / 2;
}
