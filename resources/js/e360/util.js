// Small helpers shared by the redesign scripts.
const SVGNS = 'http://www.w3.org/2000/svg';

export function svg(tag, attrs = {}, children = []) {
    const n = document.createElementNS(SVGNS, tag);
    for (const [k, v] of Object.entries(attrs)) if (v !== undefined && v !== null) n.setAttribute(k, v);
    for (const c of [].concat(children)) if (c) n.append(c);
    return n;
}

export function el(tag, attrs = {}, children = []) {
    const n = document.createElement(tag);
    for (const [k, v] of Object.entries(attrs)) {
        if (v === undefined || v === null || v === false) continue;
        if (k === 'text') n.textContent = v;
        else if (k === 'html') n.innerHTML = v;
        else if (k === 'style' && typeof v === 'object') for (const [p, pv] of Object.entries(v)) n.style.setProperty(p.startsWith('--') ? p : p.replace(/[A-Z]/g, (m) => '-' + m.toLowerCase()), pv);
        else n.setAttribute(k, v === true ? '' : v);
    }
    for (const c of [].concat(children)) if (c !== null && c !== undefined && c !== false) n.append(c);
    return n;
}

export const lerp = (a, b, t) => a + (b - a) * t;
export const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

export const ease = {
    inOutSine: (t) => -(Math.cos(Math.PI * t) - 1) / 2,
    outCubic: (t) => 1 - Math.pow(1 - t, 3),
    inOutCubic: (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2),
    outBack: (t) => { const c1 = 1.5, c3 = c1 + 1; return 1 + c3 * Math.pow(t - 1, 3) + c1 * Math.pow(t - 1, 2); },
};

const nf = new Intl.NumberFormat('en-US');
export const fmt = (n, d = 0) => nf.format(Number(n.toFixed(d)));
export const compact = (n) => (n >= 1e6 ? (n / 1e6).toFixed(2) + 'M' : n >= 1e3 ? (n / 1e3).toFixed(1) + 'K' : fmt(n));

export const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Animate a number inside an element.
export function countTo(node, to, { dur = 900, format = fmt, from = null } = {}) {
    const start = from ?? (Number(node.dataset.v) || 0);
    node.dataset.v = to;
    if (reducedMotion()) { node.textContent = format(to); return; }
    const t0 = performance.now();
    const step = (now) => {
        const k = Math.min(1, (now - t0) / dur);
        node.textContent = format(lerp(start, to, ease.outCubic(k)));
        if (k < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
}

// Deterministic pseudo-random numbers, so the sample dashboard looks the same on every visit.
export function rng(seed) {
    let s = seed >>> 0;
    return () => { s = (s * 1664525 + 1013904223) >>> 0; return s / 4294967296; };
}

export function readData() {
    const node = document.getElementById('e360-data');
    if (!node) return {};
    try { return JSON.parse(node.textContent); } catch { return {}; }
}

export const isRTL = () => document.documentElement.dir === 'rtl';
