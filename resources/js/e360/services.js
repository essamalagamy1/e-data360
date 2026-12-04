// Services showcase (like a restaurant menu site): one service at a time. Its 8-second animation rolls in
// along an arc on a colour stroke, the next one peeks from the corner, the name sits beside it, a card says
// what you get or shows our work in it, and the strip below picks a service. It turns by itself every loop.
import { svg, reducedMotion } from './util.js';

export function initServices() {
    const root = document.querySelector('[data-showcase]');
    if (!root) return;
    const titles = [...root.querySelectorAll('[data-sc-title]')];
    const cards = [...root.querySelectorAll('[data-sc-card]')];
    const gos = [...root.querySelectorAll('[data-sc-go]')];
    const dots = [...root.querySelectorAll('[data-sc-dot]')];
    const screen = root.querySelector('[data-sc-screen]');
    const demo = root.querySelector('[data-sc-demo]');
    const peek = root.querySelector('[data-sc-next]');
    const stroke = root.querySelector('[data-sc-stroke]');
    const time = root.querySelector('[data-sc-time]');
    const n = cards.length;
    if (!n) return;
    const still = reducedMotion();
    let cur = -1, timer = 0, hover = false, visible = true;
    const keyOf = (i) => cards[(i + n) % n].dataset.demo;
    const make = (k) => (DEMOS[k] || DEMOS.powerbi)();

    // small still frames for the strip and the peek
    root.querySelectorAll('[data-sc-thumb]').forEach((t) => { const node = make(t.dataset.scThumb); freeze(node); t.append(node); });

    function freeze(node) { node.dataset.still = ''; node.pauseAnimations?.(); node.setCurrentTime?.(4.6); }

    // the stroke behind the screen takes a new, slightly different shape each time
    const shapes = [
        'M10 330 C 90 250, 200 200, 320 150 C 420 108, 510 70, 590 40 C 600 70, 590 96, 560 112 C 470 150, 380 200, 280 250 C 190 296, 110 350, 60 392 C 30 380, 10 360, 10 330 Z',
        'M20 360 C 120 280, 230 190, 350 140 C 440 102, 520 86, 595 70 C 598 100, 585 122, 555 134 C 470 166, 370 222, 270 282 C 190 330, 120 372, 70 398 C 40 392, 20 380, 20 360 Z',
        'M0 300 C 100 230, 220 160, 340 120 C 430 90, 520 50, 600 20 C 604 52, 592 80, 566 96 C 480 140, 380 186, 290 236 C 200 286, 110 340, 50 380 C 18 360, 0 330, 0 300 Z',
    ];

    function show(i, dir = 1) {
        i = (i + n) % n;
        if (i === cur) return;
        const first = cur < 0;
        cur = i;
        const color = cards[i].style.getPropertyValue('--sc');
        root.style.setProperty('--sc', color);
        titles.forEach((el, k) => { el.hidden = k !== i; });
        cards.forEach((el, k) => { el.hidden = k !== i; });
        gos.forEach((b, k) => b.setAttribute('aria-selected', String(k === i)));
        dots.forEach((d, k) => d.classList.toggle('is-on', k === i));
        stroke?.setAttribute('d', shapes[i % shapes.length]);

        const node = make(keyOf(i));
        if (still) freeze(node);
        // the new screen rolls in from the top corner along an arc; the old one rolls out the other way
        if (!first && !still) {
            const old = demo.firstElementChild;
            if (old) {
                const ghost = old.cloneNode(true);
                ghost.classList.add('x-menu-show__ghost');
                screen.append(ghost);
                ghost.animate([{ transform: 'none', opacity: 1 }, { transform: `translate(${-dir * 38}%, 46%) rotate(${-dir * 24}deg) scale(.6)`, opacity: 0 }], { duration: 650, easing: 'cubic-bezier(.5,0,.75,0)' }).finished.then(() => ghost.remove());
            }
            demo.replaceChildren(node);
            demo.animate([{ transform: `translate(${dir * 42}%, -52%) rotate(${dir * 26}deg) scale(.55)`, opacity: 0 }, { opacity: 1, offset: 0.35 }, { transform: 'none', opacity: 1 }], { duration: 900, easing: 'cubic-bezier(.2,.8,.2,1)', delay: 120, fill: 'backwards' });
            root.querySelector(`[data-sc-title="${i}"]`)?.animate([{ opacity: 0, transform: 'translateY(18px)' }, { opacity: 1, transform: 'none' }], { duration: 600, delay: 220, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' });
            cards[i].animate([{ opacity: 0, transform: 'translateY(14px)' }, { opacity: 1, transform: 'none' }], { duration: 600, delay: 300, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' });
        } else {
            demo.replaceChildren(node);
        }
        // the next service waits in the corner, like the next plate on a menu
        const p = make(keyOf(i + 1)); freeze(p); peek.replaceChildren(p);
        if (!first && !still) peek.animate([{ opacity: 0, transform: 'translate(20%, -20%) scale(.8)' }, { opacity: 1, transform: 'none' }], { duration: 700, delay: 450, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' });

        // keep the chosen name in view on narrow screens
        const li = gos[i].parentElement, list = li.parentElement;
        if (list.scrollWidth > list.clientWidth + 2) list.scrollTo({ left: li.offsetLeft - (list.clientWidth - li.offsetWidth) / 2, behavior: still ? 'auto' : 'smooth' });
        restartClock();
    }

    function restartClock() {
        if (time) { time.classList.remove('is-run'); void time.offsetWidth; time.classList.add('is-run'); }
        clearTimeout(timer);
        if (!still && !hover && visible) timer = setTimeout(() => show(cur + 1, 1), 8000);
    }

    gos.forEach((b, i) => b.addEventListener('click', () => show(i, i >= cur ? 1 : -1)));
    root.querySelector('[data-sc-prev]')?.addEventListener('click', () => show(cur - 1, -1));
    root.querySelector('[data-sc-next-btn]')?.addEventListener('click', () => show(cur + 1, 1));
    root.querySelectorAll('[data-sc-replay]').forEach((b) => b.addEventListener('click', () => { const k = cur; cur = -2; demo.replaceChildren(); show(k, 1); }));
    peek.addEventListener('click', () => show(cur + 1, 1));

    // tabs in each card: what you get / our work in it
    cards.forEach((c) => {
        const tabs = [...c.querySelectorAll('[data-sc-tab]')], panes = [...c.querySelectorAll('[data-sc-pane]')];
        tabs.forEach((t, k) => t.addEventListener('click', () => {
            tabs.forEach((x, j) => x.setAttribute('aria-selected', String(j === k)));
            panes.forEach((pn, j) => { pn.hidden = j !== k; });
        }));
    });

    // pause while the visitor is reading or pointing, and while it's off screen
    root.addEventListener('pointerenter', () => { hover = true; clearTimeout(timer); });
    root.addEventListener('pointerleave', () => { hover = false; restartClock(); });
    root.addEventListener('focusin', () => { hover = true; clearTimeout(timer); });
    new IntersectionObserver(([e]) => { visible = e.isIntersecting; if (visible) restartClock(); else clearTimeout(timer); }, { threshold: 0.3 }).observe(root);

    // keyboard and swipe
    root.addEventListener('keydown', (e) => {
        const rtl = document.documentElement.dir === 'rtl';
        if (e.key === 'ArrowRight') show(cur + (rtl ? -1 : 1), rtl ? -1 : 1);
        if (e.key === 'ArrowLeft') show(cur + (rtl ? 1 : -1), rtl ? 1 : -1);
    });
    let x0 = null;
    screen.addEventListener('pointerdown', (e) => { x0 = e.clientX; });
    screen.addEventListener('pointerup', (e) => {
        if (x0 === null) return;
        const dx = e.clientX - x0; x0 = null;
        if (Math.abs(dx) > 40) { const rtl = document.documentElement.dir === 'rtl'; show(cur + ((dx < 0) !== rtl ? 1 : -1), 1); }
    });

    show(0);
}

/* ------------------------------------------------------------------ the animations
   Each returns a fresh SVG (viewBox 480x300) that plays an 8-second story and loops.
   Every animation in one SVG shares the same 8 s clock, so the beats stay in step. */

const LOOP = 8;
const OUT = 7.35; // everything fades out here and the story starts again

const pad = (keys) => {
    const a = keys.slice();
    if (a[0][0] > 0) a.unshift([0, a[0][1]]);
    if (a.at(-1)[0] < LOOP) a.push([LOOP, a.at(-1)[1]]);
    return a;
};
const kt = (a) => a.map((k) => (k[0] / LOOP).toFixed(4)).join(';');
const splines = (k) => Array.from({ length: k - 1 }, () => '.2 .7 .1 1').join(';');
// timeline: [[seconds, value], ...] → a looping <animate> on the shared 8 s clock
const tl = (attr, keys, extra = {}) => {
    const a = pad(keys);
    return svg('animate', { attributeName: attr, dur: `${LOOP}s`, repeatCount: 'indefinite', values: a.map((k) => k[1]).join(';'), keyTimes: kt(a), ...extra });
};
const tt = (type, keys, smooth = true) => {
    const a = pad(keys);
    return svg('animateTransform', {
        attributeName: 'transform', type, dur: `${LOOP}s`, repeatCount: 'indefinite', values: a.map((k) => k[1]).join(';'), keyTimes: kt(a),
        ...(smooth ? { calcMode: 'spline', keySplines: splines(a.length) } : {}),
    });
};
// shown from t0 to the end of the loop
const life = (node, t0, fade = 0.35) => { node.setAttribute('opacity', 0); node.append(tl('opacity', [[t0, 0], [t0 + fade, 1], [OUT, 1], [OUT + 0.4, 0]])); return node; };
// slides in from (dx, dy) at t0
const slideIn = (node, t0, dx, dy, d = 0.5) => { node.append(tt('translate', [[t0, `${dx} ${dy}`], [t0 + d, '0 0']])); return life(node, t0); };

const frame = (children) => svg('svg', { viewBox: '0 0 480 300', preserveAspectRatio: 'xMidYMid meet', 'aria-hidden': 'true' }, children);
const R = (x, y, w, h, fill, rx = 6, extra = {}) => svg('rect', { x, y, width: w, height: h, rx, style: `fill: ${fill}`, ...extra });
const C = (cx, cy, r, fill, extra = {}) => svg('circle', { cx, cy, r, style: `fill: ${fill}`, ...extra });
const G = (kids, extra = {}) => svg('g', extra, kids);
const T = (x, y, text, style = '') => { const t = svg('text', { x, y, class: 'd-txt', style }); t.textContent = text; return t; };

const LIME = 'var(--lime)', CYAN = 'var(--cyan)', AQUA = 'var(--aqua)', GREEN = 'var(--green)', MINT = 'var(--mint)';
const FAINT = 'color-mix(in srgb, var(--ink) 7%, transparent)';
const FAINT2 = 'color-mix(in srgb, var(--ink) 13%, transparent)';
const INK = 'var(--ink)', MUTE = 'var(--mute)', RED = '#F87171';
const tint = (c, p) => `color-mix(in srgb, ${c} ${p}%, transparent)`;
const CARD = 'fill: var(--bg-2); stroke: var(--line); stroke-width: 2';

// a column that grows at t0, then follows the heights in `later` ([[t, h], ...])
function column(x, base, w, h, fill, t0, later = []) {
    const last = later.length ? later.at(-1)[1] : h;
    const keys = [[t0, 0], [t0 + 0.6, h], ...later, [OUT, last], [OUT + 0.4, 0]];
    const r = R(x, base, w, 0, fill, 4);
    r.append(tl('height', keys), tl('y', keys.map(([t, v]) => [t, base - v])));
    return r;
}

function cursor(path, clicks = []) {
    // path: [[t, x, y], ...]; clicks: times where it presses
    const arrow = G([svg('path', { d: 'M0 0 L0 18 L5 14 L8.5 21 L11.5 19.8 L8 13 L14 13 Z', style: 'fill: var(--ink); stroke: var(--bg); stroke-width: 1.3' })]);
    arrow.append(tt('translate', path.map(([t, x, y]) => [t, `${x} ${y}`])));
    const wrap = G([arrow]);
    clicks.forEach((t) => {
        const p = path.reduce((best, k) => (Math.abs(k[0] - t) < Math.abs(best[0] - t) ? k : best));
        const ring = svg('circle', { cx: p[1], cy: p[2], r: 2, style: 'fill: none; stroke: var(--ink); stroke-width: 2', opacity: 0 });
        ring.append(tl('r', [[t, 2], [t + 0.45, 16]]), tl('opacity', [[t - 0.01, 0], [t, 0.8], [t + 0.45, 0]]));
        wrap.prepend(ring);
    });
    return life(wrap, path[0][0], 0.2);
}

const DEMOS = {
    // Data from Excel, SQL and SharePoint flows into one report; a slicer is clicked and every visual follows.
    powerbi() {
        const k = [];
        [['X', GREEN, 40], ['SQL', CYAN, 122], ['S', AQUA, 204]].forEach(([label, c, y], i) => {
            k.push(slideIn(G([R(22, y, 62, 50, FAINT2, 12), R(32, y + 12, 26, 26, c, 7), T(64, y + 30, label, 'font-size: 10px; font-weight: 700; fill: var(--ink)')]), 0.15 + i * 0.2, -20, 0));
            // data running to the report
            for (let p = 0; p < 5; p++) {
                const s = 0.8 + p * 0.32 + i * 0.1;
                const dot = C(90, y + 25, 3.4, c, { opacity: 0 });
                dot.append(tl('cx', [[s, 90], [s + 0.7, 178]]), tl('cy', [[s, y + 25], [s + 0.7, 146]]), tl('opacity', [[s - 0.01, 0], [s, 1], [s + 0.65, 1], [s + 0.7, 0]]));
                k.push(dot);
            }
        });
        k.push(slideIn(R(176, 22, 284, 248, FAINT, 16), 0.7, 20, 0));
        [LIME, CYAN, MINT].forEach((c, i) => {
            const x = 192 + i * 88;
            const bar = R(x + 12, 58, 0, 9, c, 4);
            bar.append(tl('width', [[1.4 + i * 0.12, 0], [2 + i * 0.12, 44 + i * 6], [4.5, 44 + i * 6], [4.9, 30 + i * 12], [6.3, 30 + i * 12], [6.7, 44 + i * 6]]));
            k.push(life(G([R(x, 36, 78, 44, tint(c, 22), 10), R(x + 12, 45, 30, 5, MUTE, 3), bar]), 1.3 + i * 0.12));
        });
        const H1 = [56, 92, 70, 120, 98, 136], H2 = [100, 60, 118, 76, 128, 84];
        H1.forEach((h, i) => k.push(column(196 + i * 28, 252, 18, h, i % 2 ? CYAN : LIME, 2 + i * 0.08, [[4.6, h], [5, H2[i]], [6.4, H2[i]], [6.8, h]])));
        [104, 136, 168].forEach((y) => k.push(life(R(380, y, 66, 24, FAINT2, 12), 1.8)));
        const on = R(380, 104, 66, 24, LIME, 12);
        on.append(tl('y', [[4.55, 104], [4.6, 136], [6.35, 136], [6.4, 104]]));
        k.push(life(on, 1.8));
        // automatic refresh: a turning arrow in the corner
        const spin = G([svg('path', { d: 'M-7 0 A7 7 0 1 1 0 7', style: 'fill: none; stroke: var(--lime); stroke-width: 2.4; stroke-linecap: round' }), svg('path', { d: 'M-1 4 L0 7 L-3 9', style: 'fill: none; stroke: var(--lime); stroke-width: 2.4; stroke-linecap: round' })]);
        spin.append(svg('animateTransform', { attributeName: 'transform', type: 'rotate', from: '0', to: '360', dur: '1.6s', repeatCount: 'indefinite' }));
        k.push(life(G([spin], { transform: 'translate(440 44)' }), 2.6));
        k.push(cursor([[3.2, 330, 280], [4.4, 412, 146], [5.6, 412, 146], [6.2, 412, 114], [7.2, 412, 114]], [4.55, 6.35]));
        return frame(k);
    },

    // A sheet fills with numbers, then turns into a dashboard inside the same file.
    excel() {
        const k = [];
        k.push(life(R(20, 18, 440, 252, FAINT, 14), 0));
        k.push(life(R(20, 18, 440, 26, tint(GREEN, 70), 14), 0));
        k.push(life(R(32, 52, 416, 16, FAINT2, 5), 0.1));
        const typing = R(60, 56, 0, 8, LIME, 3);
        typing.append(tl('width', [[0.3, 0], [1.6, 120], [2.1, 120], [2.3, 0]]));
        k.push(life(typing, 0.25));
        const sheet = G([]);
        for (let r = 0; r < 6; r++) for (let c = 0; c < 6; c++) {
            const t = 0.3 + (r * 6 + c) * 0.035;
            const val = R(40 + c * 70, 84 + r * 28, 18 + ((r * 3 + c * 5) % 30), 6, c === 0 ? MUTE : INK, 3, { opacity: 0 });
            val.append(tl('opacity', [[t, 0], [t + 0.1, 0.75]]));
            sheet.append(R(32 + c * 70, 76 + r * 28, 64, 22, FAINT2, 4), val);
        }
        sheet.append(tl('opacity', [[2.6, 1], [3.1, 0.12], [OUT, 0.12], [OUT + 0.3, 0]]));
        k.push(sheet);
        const sel = svg('rect', { x: 30, y: 74, width: 0, height: 170, rx: 4, style: 'fill: color-mix(in srgb, var(--lime) 14%, transparent); stroke: var(--lime); stroke-width: 2' });
        sel.append(tl('width', [[1.7, 0], [2.4, 420], [2.8, 420], [2.9, 0]]));
        k.push(sel);
        [LIME, CYAN, MINT, GREEN].forEach((c, i) => k.push(slideIn(G([R(36 + i * 104, 80, 94, 46, tint(c, 26), 10), R(48 + i * 104, 92, 34, 5, MUTE, 3), R(48 + i * 104, 104, 52, 11, c, 4)]), 3 + i * 0.1, 0, -16)));
        const H1 = [50, 84, 66, 104, 78], H2 = [90, 52, 100, 64, 96];
        H1.forEach((h, i) => k.push(column(48 + i * 40, 248, 26, h, i === 3 ? LIME : CYAN, 3.4 + i * 0.08, [[5, h], [5.4, H2[i]], [6.5, H2[i]], [6.9, h]])));
        const donut = (c, len, off, t0) => {
            const d = svg('circle', { cx: 360, cy: 192, r: 40, style: `fill: none; stroke: ${c}; stroke-width: 18`, 'stroke-dasharray': '0 252', 'stroke-dashoffset': off, transform: 'rotate(-90 360 192)' });
            d.append(tl('stroke-dasharray', [[t0, '0 252'], [t0 + 0.7, `${len} 252`]]));
            return life(d, t0, 0.1);
        };
        k.push(donut(LIME, 120, 0, 3.6), donut(AQUA, 80, -124, 3.8), donut(GREEN, 44, -208, 4));
        // sheet tabs: Data, then Dashboard
        k.push(life(R(32, 252, 64, 14, FAINT2, 4), 0), life(R(100, 252, 84, 14, FAINT2, 4), 0));
        const tab = R(32, 252, 64, 14, GREEN, 4);
        tab.append(tl('x', [[2.85, 32], [2.9, 100]]), tl('width', [[2.85, 64], [2.9, 84]]));
        k.push(life(tab, 0));
        k.push(cursor([[3.6, 300, 290], [4.7, 140, 258], [5.8, 140, 258], [6.6, 260, 290]], [4.95]));
        return frame(k);
    },

    // Month by month the gauges move; when a number slips under its line, an alert pops up.
    kpi() {
        const k = [];
        ['1', '2', '3', '4'].forEach((m, i) => k.push(slideIn(G([R(24 + i * 60, 20, 52, 30, FAINT, 8), T(46 + i * 60, 40, m, 'font-size: 12px; font-weight: 700; fill: var(--ink-2)')]), 0.1 + i * 0.08, 0, -10)));
        const hi = svg('rect', { x: 24, y: 20, width: 52, height: 30, rx: 8, style: 'fill: none; stroke: var(--mint); stroke-width: 2.5' });
        hi.append(tl('x', [[1.6, 24], [1.75, 84], [3.1, 84], [3.25, 144], [4.6, 144], [4.75, 204]]));
        k.push(life(hi, 0.4));
        // three gauges on the right
        const vals = [[-60, 10, 40, 25], [-20, 30, -10, 50], [20, -30, 0, -70]];
        [MINT, CYAN, LIME].forEach((c, i) => {
            const x = 384, y = 26 + i * 80, cy = y + 44;
            const needle = G([svg('path', { d: `M${x} ${cy} L${x} ${cy - 34}`, style: 'stroke: var(--ink); stroke-width: 3; stroke-linecap: round' }), C(x, cy, 5, c)]);
            const v = vals[i];
            needle.append(tt('rotate', [[0.5, `-90 ${x} ${cy}`], [1.1, `${v[0]} ${x} ${cy}`], [1.6, `${v[0]} ${x} ${cy}`], [1.9, `${v[1]} ${x} ${cy}`], [3.1, `${v[1]} ${x} ${cy}`], [3.4, `${v[2]} ${x} ${cy}`], [4.6, `${v[2]} ${x} ${cy}`], [4.9, `${v[3]} ${x} ${cy}`]]));
            const arc = svg('path', { d: `M${x - 44} ${cy} A44 44 0 0 1 ${x + 44} ${cy}`, style: `fill: none; stroke: ${tint(c, 35)}; stroke-width: 10; stroke-linecap: round` });
            k.push(life(G([R(x - 66, y, 132, 66, tint(c, 12), 12), arc, needle]), 0.3 + i * 0.12));
        });
        // the trend with its target line
        k.push(life(R(24, 62, 270, 196, FAINT, 14), 0.2));
        k.push(life(svg('path', { d: 'M36 168 L282 168', style: 'stroke: var(--mute); stroke-width: 1.5; stroke-dasharray: 5 5' }), 0.6));
        const line = svg('polyline', { points: '40,200 88,150 136,160 184,126 232,138 278,214', style: 'fill: none; stroke: var(--mint); stroke-width: 3.5; stroke-linejoin: round; stroke-linecap: round', 'stroke-dasharray': '0 420' });
        line.append(tl('stroke-dasharray', [[0.8, '0 420'], [4.8, '360 420']]));
        k.push(life(line, 0.7, 0.1));
        const warn = C(278, 214, 7, RED, { opacity: 0 });
        warn.append(tl('opacity', [[4.8, 0], [4.85, 1], [OUT, 1], [OUT + 0.3, 0]]), tl('r', [[4.85, 7], [5.2, 11], [5.55, 7], [5.9, 11], [6.25, 7]]));
        k.push(warn);
        // the alert card
        const bell = G([svg('path', { d: 'M-9 6 Q-9 -10 0 -10 Q9 -10 9 6 L12 9 L-12 9 Z', style: 'fill: #F87171' }), C(0, 13, 3, RED)]);
        bell.append(tt('rotate', [[5.1, '0'], [5.2, '-18'], [5.3, '16'], [5.4, '-12'], [5.5, '8'], [5.6, '0']], false));
        const toast = G([svg('rect', { x: 0, y: 0, width: 214, height: 54, rx: 14, style: 'fill: var(--bg-2); stroke: #F87171; stroke-width: 1.5' }), R(0, 0, 6, 54, RED, 3), G([bell], { transform: 'translate(30 26)' }), R(54, 16, 112, 8, INK, 4), R(54, 31, 70, 6, MUTE, 3)], { transform: 'translate(52 76)' });
        const tw = G([toast]);
        tw.append(tt('translate', [[5, '0 -30'], [5.4, '0 0']]));
        k.push(life(tw, 5, 0.25));
        return frame(k);
    },

    // A system builds itself in the browser, a row is added, and the phone app shows the same data.
    web() {
        const k = [svg('defs', {}, [svg('clipPath', { id: 'x-web-clip' }, [svg('rect', { x: 100, y: 104, width: 230, height: 160 })])])];
        k.push(life(R(18, 20, 316, 250, FAINT, 14), 0));
        k.push(life(R(18, 20, 316, 24, FAINT2, 14), 0));
        [AQUA, LIME, GREEN].forEach((c, i) => k.push(life(C(34 + i * 13, 32, 4, c), 0.1)));
        k.push(slideIn(R(30, 54, 68, 204, tint(AQUA, 18), 10), 0.4, -12, 0));
        [0, 1, 2, 3].forEach((i) => k.push(life(R(42, 70 + i * 26, 44, 8, i === 0 ? AQUA : MUTE, 4), 0.6 + i * 0.08)));
        k.push(slideIn(R(108, 54, 140, 16, INK, 6), 0.6, 0, -8));
        k.push(slideIn(R(262, 78, 56, 20, LIME, 10), 0.8, 0, -8));
        const rows = G([], { 'clip-path': 'url(#x-web-clip)' });
        for (let r = 0; r < 5; r++) {
            const y = 110 + r * 28;
            const row = G([R(108, y, 210, 22, FAINT2, 6), R(116, y + 8, 70, 6, INK, 3, { opacity: 0.7 }), R(198, y + 8, 44, 6, MUTE, 3), R(262, y + 5, 46, 12, r % 2 ? CYAN : MINT, 6)]);
            if (r === 1) {
                // its status changes after the click
                const done = R(262, y + 5, 46, 12, LIME, 6, { opacity: 0 });
                done.append(tl('opacity', [[4.6, 0], [4.75, 1]]));
                row.append(done);
            }
            row.append(tt('translate', [[1.1 + r * 0.12, '0 10'], [1.5 + r * 0.12, '0 0'], [3.3, '0 0'], [3.65, '0 28']]));
            rows.append(life(row, 1.1 + r * 0.12));
        }
        const newRow = G([R(108, 110, 210, 22, tint(LIME, 30), 6), R(116, 118, 80, 6, INK, 3), R(262, 115, 46, 12, LIME, 6)]);
        newRow.append(tt('translate', [[3.35, '0 -12'], [3.7, '0 0']]));
        rows.append(life(newRow, 3.35, 0.3));
        k.push(rows);
        // the phone
        k.push(slideIn(svg('rect', { x: 356, y: 30, width: 106, height: 216, rx: 20, style: CARD }), 0.3, 20, 0));
        const login = G([R(372, 96, 74, 16, FAINT2, 8), R(372, 120, 74, 16, FAINT2, 8), R(372, 148, 74, 18, AQUA, 9), C(409, 70, 12, tint(AQUA, 40))]);
        login.setAttribute('opacity', 0);
        login.append(tl('opacity', [[0.6, 0], [0.9, 1], [3.7, 1], [3.9, 0]]));
        k.push(login);
        const app = G([R(370, 58, 78, 34, tint(LIME, 30), 9), R(370, 98, 78, 34, tint(CYAN, 30), 9),
            column(374, 226, 12, 40, LIME, 4.2), column(392, 226, 12, 64, CYAN, 4.3), column(410, 226, 12, 30, AQUA, 4.4), column(428, 226, 12, 52, MINT, 4.5)]);
        app.append(tt('translate', [[3.8, '0 30'], [4.2, '0 0']]));
        k.push(life(app, 3.8, 0.3));
        const sync = svg('path', { d: 'M334 150 L354 150', style: 'stroke: var(--lime); stroke-width: 3; stroke-linecap: round; stroke-dasharray: 4 5' });
        sync.append(tl('stroke-dashoffset', [[3.4, 0], [4.4, -27]]));
        k.push(life(sync, 3.4, 0.2));
        k.push(cursor([[1.8, 200, 290], [2.9, 290, 88], [3.7, 290, 88], [4.4, 290, 140], [5.6, 285, 140], [6.6, 200, 290]], [3.1, 4.6]));
        return frame(k);
    },

    // Three slides in a row: the title, a chart that builds with a pointer on it, and the big number.
    deck() {
        const k = [];
        const slide = (kids, tIn, tOut) => {
            const g = G([svg('rect', { x: 70, y: 34, width: 340, height: 210, rx: 14, style: CARD }), ...kids]);
            const keys = [[tIn, '420 0'], [tIn + 0.5, '0 0']];
            if (tOut) keys.push([tOut, '0 0'], [tOut + 0.5, '-440 0']);
            g.append(tt('translate', keys));
            return life(g, tIn, 0.2);
        };
        k.push(life(R(84, 46, 340, 210, FAINT, 14), 0), life(R(78, 40, 340, 210, FAINT2, 14), 0));
        k.push(slide([R(96, 70, 180, 22, INK, 7), R(96, 102, 120, 10, MUTE, 5), R(96, 200, 60, 6, LIME, 3), C(350, 140, 52, tint(LIME, 25)), C(350, 140, 30, LIME)], 0, 2.1));
        const s2 = [R(96, 58, 150, 14, INK, 6)];
        [70, 110, 90, 140, 120].forEach((h, i) => s2.push(column(110 + i * 54, 224, 34, h, i === 3 ? LIME : CYAN, 2.7 + i * 0.1)));
        const laser = C(140, 150, 6, RED, { opacity: 0 });
        laser.append(tl('cx', [[3.4, 140], [3.9, 290], [4.4, 300]]), tl('cy', [[3.4, 150], [3.9, 96], [4.4, 90]]), tl('opacity', [[3.35, 0], [3.4, 0.9], [4.4, 0.9], [4.5, 0]]));
        s2.push(laser);
        k.push(slide(s2, 2.1, 4.7));
        const ring = svg('circle', { cx: 190, cy: 142, r: 54, style: 'fill: none; stroke: var(--lime); stroke-width: 20', transform: 'rotate(-90 190 142)', 'stroke-dasharray': '0 340' });
        ring.append(tl('stroke-dasharray', [[5.2, '0 340'], [6, '250 340']]));
        k.push(slide([svg('circle', { cx: 190, cy: 142, r: 54, style: `fill: none; stroke: ${FAINT2}; stroke-width: 20` }), ring, R(276, 108, 110, 26, INK, 8), R(276, 146, 80, 10, MUTE, 5), R(276, 166, 96, 10, MUTE, 5)], 4.7));
        [0, 1, 2].forEach((i) => k.push(life(C(222 + i * 18, 264, 4, FAINT2), 0)));
        const dot = C(222, 264, 5, LIME);
        dot.append(tl('cx', [[2.15, 222], [2.4, 240], [4.75, 240], [5, 258]]));
        k.push(life(dot, 0));
        return frame(k);
    },

    // A lesson plays, the steps tick off one by one, and the certificate arrives at the end.
    course() {
        const k = [];
        k.push(slideIn(R(24, 24, 250, 150, FAINT, 14), 0, 0, -10));
        const play = svg('path', { d: 'M138 76 L168 99 L138 122 Z', style: 'fill: var(--lime)', opacity: 0 });
        play.append(tl('opacity', [[0, 0], [0.15, 1], [0.6, 1], [0.8, 0]]));
        k.push(play);
        const chart = svg('polyline', { points: '48,150 92,120 136,134 180,94 224,104 252,66', style: 'fill: none; stroke: var(--cyan); stroke-width: 4; stroke-linecap: round; stroke-linejoin: round', 'stroke-dasharray': '0 400' });
        chart.append(tl('stroke-dasharray', [[0.8, '0 400'], [3, '260 400']]));
        k.push(life(chart, 0.8, 0.1));
        k.push(life(R(40, 160, 218, 5, FAINT2, 3), 0.2));
        const prog = R(40, 160, 0, 5, LIME, 3);
        prog.append(tl('width', [[0.6, 0], [5, 218]]));
        k.push(life(prog, 0.6, 0.1));
        const P = [[48, 232], [108, 210], [168, 232], [228, 210], [288, 232]];
        const pts = P.map((p) => p.join(',')).join(' ');
        k.push(life(svg('polyline', { points: pts, style: `fill: none; stroke: ${FAINT2}; stroke-width: 5; stroke-linecap: round` }), 0.3));
        const done = svg('polyline', { points: pts, style: 'fill: none; stroke: var(--lime); stroke-width: 5; stroke-linecap: round', 'stroke-dasharray': '0 400' });
        done.append(tl('stroke-dasharray', [[1, '0 400'], [5, '270 400']]));
        k.push(life(done, 1, 0.1));
        P.forEach(([x, y], i) => {
            const t = 1 + i;
            k.push(life(svg('circle', { cx: x, cy: y, r: 13, style: CARD }), 0.3));
            const fill = C(x, y, 13, LIME, { opacity: 0 });
            fill.append(tl('opacity', [[t, 0], [t + 0.15, 1], [OUT, 1], [OUT + 0.3, 0]]), tl('r', [[t, 6], [t + 0.25, 15], [t + 0.4, 13]]));
            const check = svg('path', { d: `M${x - 6} ${y} l4 5 l8 -10`, style: 'fill: none; stroke: var(--navy); stroke-width: 3; stroke-linecap: round; stroke-linejoin: round', opacity: 0 });
            check.append(tl('opacity', [[t + 0.15, 0], [t + 0.25, 1], [OUT, 1], [OUT + 0.3, 0]]));
            k.push(fill, check);
        });
        const star = svg('path', { d: 'M0 -16 L4.7 -6.5 L15.2 -4.9 L7.6 2.4 L9.4 12.9 L0 8 L-9.4 12.9 L-7.6 2.4 L-15.2 -4.9 L-4.7 -6.5 Z', style: 'fill: var(--navy)' });
        star.append(svg('animateTransform', { attributeName: 'transform', type: 'rotate', from: '0', to: '360', dur: '4s', repeatCount: 'indefinite' }));
        const cert = G([svg('rect', { x: 0, y: 0, width: 160, height: 200, rx: 14, style: 'fill: var(--bg-2); stroke: var(--lime); stroke-width: 2' }), R(24, 26, 112, 12, INK, 5), R(40, 48, 80, 7, MUTE, 3), C(80, 112, 30, LIME), G([star], { transform: 'translate(80 112)' }), R(30, 160, 100, 7, MUTE, 3), R(50, 174, 60, 7, MUTE, 3)], { transform: 'translate(300 30)' });
        const cw = G([cert]);
        cw.append(tt('translate', [[5.4, '0 260'], [6, '0 0']]));
        k.push(life(cw, 5.4, 0.2));
        [LIME, CYAN, MINT, AQUA, GREEN, LIME].forEach((c, i) => {
            const bit = R(318 + i * 24, 10, 6, 10, c, 2, { opacity: 0 });
            bit.append(tl('y', [[6, 10], [7.3, 250 - i * 12]]), tl('opacity', [[5.95, 0], [6, 1], [7.1, 1], [7.3, 0]]));
            k.push(bit);
        });
        return frame(k);
    },
};
