// The hero's sample dashboard. One small fact table (time × channel × region × category) feeds every
// visual, so clicking any part (a donut slice, a region, a category, a point in time) filters all the
// others, the way a Power BI report does.
import { el, svg, fmt, compact, countTo, rng, clamp, reducedMotion } from './util.js';

const PERIODS = {
    week: { n: 7, base: 6200, seed: 7 },
    month: { n: 30, base: 6600, seed: 30 },
    year: { n: 12, base: 198000, seed: 12 },
};
const CH = ['var(--accent)', 'var(--accent-2)', 'var(--accent-3)'];
const REG = ['var(--lime)', 'var(--aqua)', 'var(--green)', 'var(--cyan)', 'var(--mint)'];
const CAT = ['var(--cyan)', 'var(--lime)', 'var(--aqua)', 'var(--green)'];
const DIMS = ['b', 'c', 'r', 'k']; // bucket, channel, region, category

// The new Saudi Riyal sign (SAMA, 2025), from the SIL-OFL "saudi_riyal" font by Emran Alhaddad.
const RIYAL = 'M750 1119C730 1163 716 1211 711 1262L1136 1172C1156 1127 1169 1079 1174 1028ZM1136 901C1156 857 1169 809 1174 758L843 828V693L1136 631C1156 587 1169 538 1174 488L843 558V72C793 100 748 138 711 183V586L579 614V6C528 34 483 72 447 117V642L151 705C131 750 117 798 112 849L447 777V948L88 1024C68 1068 55 1117 50 1167L425 1088C456 1081 482 1063 499 1038L568 936C575 926 579 913 579 899V749L711 721V992Z';
export const riyal = () => svg('svg', { class: 'x-sar', viewBox: '40 0 1150 1270', 'aria-label': 'SAR', role: 'img' }, [svg('path', { d: RIYAL })]);

function buildCells(key) {
    const p = PERIODS[key];
    const r = rng(p.seed * 131);
    const chW = [1.25, 0.95, 0.62], regW = [1.4, 1.05, 0.82, 0.48, 0.33], catW = [1.2, 0.9, 0.75, 0.55];
    // each region / category has its own rhythm, so filtering changes the shape of the trend, not just its size
    const phase = Array.from({ length: 12 }, () => r() * Math.PI * 2);
    const cells = [];
    for (let b = 0; b < p.n; b++) {
        const trend = 1 + (b / p.n) * 0.45;
        for (let c = 0; c < 3; c++) for (let g = 0; g < 5; g++) for (let k = 0; k < 4; k++) {
            const wave = 1 + 0.28 * Math.sin(b * 0.7 + phase[g + k]) + 0.18 * Math.sin(b * 0.33 + phase[c + 6]);
            const v = p.base * trend * wave * chW[c] * regW[g] * catW[k] * (0.75 + r() * 0.5) / 6;
            const aov = [240, 410, 1250][c] * (0.85 + k * 0.12);
            const growth = -0.06 + r() * 0.3 + (c === 0 ? 0.08 : 0);
            cells.push({ b, c, r: g, k, v, o: v / aov, prev: v / (1 + growth), sat: 88 + r() * 3 + [4, 3, 1][c] + (g === 0 ? 1 : 0) });
        }
    }
    return cells;
}

function labelsFor(key, locale) {
    const loc = locale === 'ar' ? 'ar-SA-u-nu-latn-ca-gregory' : 'en-US';
    if (key === 'year') return Array.from({ length: 12 }, (_, i) => new Date(2026, i, 1).toLocaleDateString(loc, { month: 'short' }));
    if (key === 'week') return Array.from({ length: 7 }, (_, i) => new Date(2026, 10, 29 + i).toLocaleDateString(loc, { weekday: 'short' }));
    return Array.from({ length: 30 }, (_, i) => String(i + 1));
}

export function buildDashboard(hero, t, locale) {
    const kpiBox = hero.querySelector('[data-kpis]');
    const trendBox = hero.querySelector('[data-trend]');
    const slot = hero.querySelector('[data-donut-slot]');
    const legend = hero.querySelector('[data-legend]');
    const regionsBox = hero.querySelector('[data-regions]');
    const catsBox = hero.querySelector('[data-cats]');
    const chips = hero.querySelector('[data-dash-filters]');
    const floatNum = hero.querySelector('[data-float-num]');

    let period = 'month';
    let cells = buildCells(period);
    let labels = labelsFor(period, locale);
    const F = { b: null, c: null, r: null, k: null };
    let hoverC = -1;

    // Sum the fact table under the current filters, ignoring the filter on `skip` (a visual never filters itself).
    function agg(by, skip = by) {
        const n = by === 'b' ? PERIODS[period].n : by === 'c' ? 3 : by === 'r' ? 5 : by === 'k' ? 4 : 1;
        const out = Array.from({ length: n }, () => ({ v: 0, o: 0, prev: 0, sat: 0 }));
        for (const x of cells) {
            let ok = true;
            for (const d of DIMS) if (d !== skip && F[d] !== null && x[d] !== F[d]) { ok = false; break; }
            if (!ok) continue;
            const a = out[by ? x[by] : 0];
            a.v += x.v; a.o += x.o; a.prev += x.prev; a.sat += x.sat * x.o;
        }
        return out;
    }

    /* ---------- filter chips ---------- */
    const names = {
        b: (i) => labels[i], c: (i) => t.channel_names[i], r: (i) => t.region_names[i], k: (i) => t.cat_names[i],
    };
    function renderChips() {
        if (!chips) return;
        const on = DIMS.filter((d) => F[d] !== null);
        chips.classList.toggle('is-on', on.length > 0);
        chips.replaceChildren(
            el('span', { class: 'x-chips__lbl', text: on.length ? t.filtered : t.hint }),
            ...on.map((d) => {
                const b = el('button', { type: 'button', class: 'x-chip-f' }, [el('span', { text: names[d](F[d]) }), el('i', { 'aria-hidden': 'true', text: '×' })]);
                b.addEventListener('click', () => setF(d, null));
                return b;
            }),
            ...(on.length > 1 ? [(() => { const b = el('button', { type: 'button', class: 'x-chip-f x-chip-f--clear', text: t.clear }); b.addEventListener('click', clearAll); return b; })()] : []),
        );
    }
    function setF(d, v) { F[d] = F[d] === v ? null : v; renderAll(false); }
    function clearAll() { for (const d of DIMS) F[d] = null; renderAll(false); }

    /* ---------- KPIs ---------- */
    const kpis = [
        { key: 'revenue', lbl: t.revenue, sar: true, color: 'var(--accent)' },
        { key: 'orders', lbl: t.orders, color: 'var(--accent-2)' },
        { key: 'aov', lbl: t.aov, sar: true, color: 'var(--accent-3)' },
        { key: 'sat', lbl: t.satisfaction, unit: '%', color: 'var(--emerald)' },
    ].map((k, i) => {
        const val = el('span', { class: 'x-kpi__num', text: '0' });
        const node = el('div', { class: 'x-kpi', 'data-piece': '', style: { '--d': i, '--kc': k.color } }, [
            el('div', { class: 'x-kpi__lbl', text: k.lbl }),
            el('div', { class: 'x-kpi__val' }, [val, k.sar ? riyal() : k.unit ? el('small', { text: k.unit }) : null]),
            el('div', { class: 'x-kpi__d' }),
            svg('svg', { class: 'x-kpi__spark', viewBox: '0 0 100 24', preserveAspectRatio: 'none' }),
        ]);
        kpiBox.append(node);
        return { ...k, node, val, delta: node.querySelector('.x-kpi__d'), spark: node.querySelector('svg') };
    });

    function renderKpis(animate) {
        const [a] = agg(null, null);
        const series = agg('b', 'b');
        const sel = F.b !== null ? series[F.b] : a;
        const val = { revenue: sel.v, orders: sel.o, aov: sel.v / (sel.o || 1), sat: sel.sat / (sel.o || 1) };
        const prev = { revenue: sel.prev, orders: sel.o * (sel.prev / sel.v) * 0.97, aov: (sel.v / (sel.o || 1)) * 0.97, sat: sel.sat / (sel.o || 1) - 1.2 };
        const fmtK = { revenue: (n) => compact(n), orders: (n) => fmt(n), aov: (n) => fmt(n), sat: (n) => n.toFixed(1) };
        for (const k of kpis) {
            countTo(k.val, val[k.key], { format: fmtK[k.key], ...(animate ? { from: 0 } : {}) });
            const d = (val[k.key] / prev[k.key] - 1) * 100;
            k.delta.className = 'x-kpi__d ' + (d >= 0 ? 'up' : 'down');
            k.delta.textContent = (d >= 0 ? '▲ ' : '▼ ') + Math.abs(d).toFixed(1) + '% ' + t.vs;
            const pts = series.map((s) => (k.key === 'revenue' ? s.v : k.key === 'orders' ? s.o : k.key === 'aov' ? s.v / (s.o || 1) : s.sat / (s.o || 1)));
            const mn = Math.min(...pts), mx = Math.max(...pts);
            const X = (i) => (i / (pts.length - 1)) * 100, Y = (p) => 21 - ((p - mn) / (mx - mn || 1)) * 18;
            const line = pts.map((p, i) => `${i ? 'L' : 'M'}${X(i).toFixed(1)} ${Y(p).toFixed(1)}`).join('');
            k.spark.replaceChildren(
                svg('path', { d: `${line}L100 24L0 24Z`, fill: k.color, opacity: 0.16 }),
                svg('path', { d: line, fill: 'none', stroke: k.color, 'stroke-width': 1.6, 'vector-effect': 'non-scaling-stroke' }),
                ...(F.b !== null ? [svg('circle', { cx: X(F.b), cy: Y(pts[F.b]), r: 2.2, fill: k.color })] : []),
            );
        }
        if (floatNum) {
            const g = (a.v / a.prev - 1) * 100;
            floatNum.textContent = (g >= 0 ? '+' : '') + g.toFixed(1) + '%';
        }
    }

    /* ---------- trend: revenue stacked by channel ---------- */
    const tip = el('div', { class: 'tip' });
    trendBox.dataset.piece = '';
    trendBox.closest('.x-panel').style.setProperty('--d', 4);

    function renderTrend(animate) {
        const w = Math.max(240, trendBox.clientWidth), h = Math.max(150, trendBox.clientHeight);
        const pad = { l: 4, r: 4, t: 10, b: 20 };
        const n = PERIODS[period].n;
        // per bucket, per channel (respecting every filter except time and channel)
        const stack = Array.from({ length: n }, () => [0, 0, 0]);
        for (const x of cells) {
            if (F.r !== null && x.r !== F.r) continue;
            if (F.k !== null && x.k !== F.k) continue;
            stack[x.b][x.c] += x.v;
        }
        const tot = stack.map((s) => s[0] + s[1] + s[2]);
        const mx = Math.max(...tot) * 1.1;
        const X = (i) => pad.l + (i / (n - 1)) * (w - pad.l - pad.r);
        const Y = (v) => pad.t + (1 - v / mx) * (h - pad.t - pad.b);
        const layers = [0, 1, 2].map((c) => {
            const lo = stack.map((s) => s.slice(0, c).reduce((a, b) => a + b, 0));
            const hi = stack.map((s, i) => lo[i] + s[c]);
            const top = hi.map((v, i) => `${i ? 'L' : 'M'}${X(i).toFixed(1)} ${Y(v).toFixed(1)}`).join('');
            const bottom = lo.map((v, i) => `L${X(n - 1 - i).toFixed(1)} ${Y(lo[n - 1 - i]).toFixed(1)}`).join('');
            const dim = (F.c !== null && F.c !== c) || (hoverC !== -1 && hoverC !== c);
            return svg('g', { class: 'x-layer', opacity: dim ? 0.18 : 1 }, [
                svg('path', { d: top + bottom + 'Z', fill: CH[c], opacity: 0.32 }),
                svg('path', { d: top, fill: 'none', stroke: CH[c], 'stroke-width': 2, 'stroke-linejoin': 'round' }),
            ]);
        });
        const every = n > 12 ? 5 : 1;
        const ticks = labels.map((lb, i) => (i % every === 0 || i === n - 1)
            ? svg('text', { x: X(i), y: h - 4, 'text-anchor': i === 0 ? 'start' : i === n - 1 ? 'end' : 'middle', 'font-size': 10, fill: F.b === i ? 'var(--ink)' : 'var(--mute)' }, [document.createTextNode(lb)]) : null).filter(Boolean);
        const grid = [0.25, 0.5, 0.75].map((g) => svg('line', { x1: 0, x2: w, y1: pad.t + g * (h - pad.t - pad.b), y2: pad.t + g * (h - pad.t - pad.b), stroke: 'var(--line)', 'stroke-dasharray': '3 5' }));
        const bw = (w - pad.l - pad.r) / (n - 1);
        const band = F.b !== null ? svg('rect', { x: X(F.b) - bw / 2, y: pad.t, width: bw, height: h - pad.t - pad.b, rx: 4, fill: 'var(--ink)', opacity: 0.09 }) : null;
        const cross = svg('line', { y1: pad.t, y2: h - pad.b, stroke: 'var(--ink-2)', 'stroke-dasharray': '2 4', opacity: 0 });
        const dot = svg('circle', { r: 4.5, fill: 'var(--bg-2)', stroke: 'var(--ink)', 'stroke-width': 2, opacity: 0 });
        const s = svg('svg', { viewBox: `0 0 ${w} ${h}`, preserveAspectRatio: 'none' }, [...grid, band, ...layers, cross, dot, ...ticks]);
        trendBox.replaceChildren(s, tip);

        if (animate && !reducedMotion()) {
            s.animate([{ clipPath: 'inset(0 100% 0 0)' }, { clipPath: 'inset(0 0 0 0)' }], { duration: 1300, easing: 'cubic-bezier(.2,.7,.1,1)' });
        }
        const at = (ev) => {
            const r = s.getBoundingClientRect();
            return clamp(Math.round((((ev.clientX - r.left) / r.width) * w - pad.l) / bw), 0, n - 1);
        };
        s.addEventListener('pointermove', (ev) => {
            const i = at(ev), x = X(i), y = Y(tot[i]);
            cross.setAttribute('x1', x); cross.setAttribute('x2', x); cross.setAttribute('opacity', 0.6);
            dot.setAttribute('cx', x); dot.setAttribute('cy', y); dot.setAttribute('opacity', 1);
            tip.replaceChildren(
                el('b', { text: labels[i] }),
                el('span', { class: 'tip__v' }, [document.createTextNode(fmt(tot[i]) + ' '), riyal()]),
                ...[0, 1, 2].map((c) => el('span', { class: 'tip__row' }, [el('i', { style: { background: CH[c] } }), document.createTextNode(`${t.channel_names[c]} ${Math.round((stack[i][c] / tot[i]) * 100)}%`)])),
            );
            const r = s.getBoundingClientRect();
            tip.style.left = clamp((x / w) * 100, 14, 86) + '%';
            tip.style.top = (y / h) * r.height + 'px';
        });
        s.addEventListener('pointerleave', () => { cross.setAttribute('opacity', 0); dot.setAttribute('opacity', 0); });
        s.addEventListener('click', (ev) => setF('b', at(ev)));
    }

    /* ---------- donut: channels ---------- */
    const R = 46, SW = 16, C = 2 * Math.PI * R;
    const segs = [0, 1, 2].map((i) => svg('circle', { class: 'seg', cx: 60, cy: 60, r: R, fill: 'none', stroke: CH[i], 'stroke-width': SW, 'stroke-linecap': 'round', transform: 'rotate(-90 60 60)' }));
    const center = el('div', { class: 'center' }, [el('b'), el('span')]);
    const donutSvg = svg('svg', { viewBox: '0 0 120 120' }, segs);
    slot.append(donutSvg, center);
    let shares = [0.45, 0.33, 0.22], chVals = [0, 0, 0];

    function renderDonut() {
        chVals = agg('c').map((a) => a.v);
        const sum = chVals.reduce((a, b) => a + b, 0) || 1;
        shares = chVals.map((v) => v / sum);
        const gap = 0.05 * R;
        let off = 0;
        const focus = hoverC !== -1 ? hoverC : F.c ?? -1;
        shares.forEach((s, i) => {
            const len = Math.max(0, s * C - gap - SW * 0.5);
            segs[i].setAttribute('stroke-dasharray', `${len} ${C - len}`);
            segs[i].setAttribute('stroke-dashoffset', -(off + (gap + SW * 0.5) / 2));
            segs[i].style.opacity = focus === -1 || focus === i ? 1 : 0.22;
            segs[i].setAttribute('stroke-width', focus === i ? SW + 4 : SW);
            off += s * C;
        });
        center.firstChild.textContent = focus === -1 ? compact(sum) : Math.round(shares[focus] * 100) + '%';
        center.lastChild.textContent = focus === -1 ? t.total : t.channel_names[focus];
        legend.replaceChildren(...t.channel_names.map((nm, k) => {
            const li = el('li', { class: F.c === k ? 'is-on' : '', tabindex: 0, role: 'button', 'aria-pressed': F.c === k ? 'true' : 'false' },
                [el('i', { style: { background: CH[k] } }), el('span', { text: nm }), el('b', { text: Math.round(shares[k] * 100) + '%' })]);
            li.addEventListener('mouseenter', () => hover(k));
            li.addEventListener('mouseleave', () => hover(-1));
            li.addEventListener('click', () => setF('c', k));
            li.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); setF('c', k); } });
            return li;
        }));
    }
    function hover(k) { hoverC = k; renderDonut(); renderTrend(false); }
    segs.forEach((sg, k) => {
        sg.addEventListener('mouseenter', () => hover(k));
        sg.addEventListener('mouseleave', () => hover(-1));
        sg.addEventListener('click', () => setF('c', k));
    });
    slot.closest('.x-panel').dataset.piece = '';
    slot.closest('.x-panel').style.setProperty('--d', 5);

    /* ---------- regions: horizontal bars ---------- */
    const bars = t.region_names.map((nm, i) => {
        const fill = el('div', { class: 'x-hbar__fill', style: { background: REG[i] } });
        const val = el('b');
        const row = el('button', { type: 'button', class: 'x-hbar' }, [el('span', { text: nm }), el('div', { class: 'x-hbar__track' }, fill), val]);
        row.addEventListener('click', () => setF('r', i));
        regionsBox.append(row);
        return { row, fill, val };
    });
    regionsBox.closest('.x-panel').dataset.piece = '';
    regionsBox.closest('.x-panel').style.setProperty('--d', 6);
    function renderRegions() {
        const v = agg('r').map((a) => a.v);
        const mx = Math.max(...v) || 1;
        v.forEach((x, i) => {
            bars[i].fill.style.width = (x / mx) * 100 + '%';
            bars[i].val.textContent = compact(x);
            bars[i].row.classList.toggle('is-dim', F.r !== null && F.r !== i);
            bars[i].row.setAttribute('aria-pressed', F.r === i ? 'true' : 'false');
        });
    }

    /* ---------- categories: columns ---------- */
    const cols = (t.cat_names || []).map((nm, i) => {
        const bar = el('i', { style: { background: `linear-gradient(180deg, ${CAT[i]}, color-mix(in srgb, ${CAT[i]} 45%, transparent))` } });
        const val = el('b');
        const col = el('button', { type: 'button', class: 'x-col' }, [val, el('span', { class: 'x-col__bar' }, bar), el('span', { class: 'x-col__lbl', text: nm })]);
        col.addEventListener('click', () => setF('k', i));
        catsBox?.append(col);
        return { col, bar, val };
    });
    if (catsBox) { catsBox.closest('.x-panel').dataset.piece = ''; catsBox.closest('.x-panel').style.setProperty('--d', 7); }
    function renderCats() {
        if (!catsBox) return;
        const v = agg('k').map((a) => a.v);
        const mx = Math.max(...v) || 1;
        v.forEach((x, i) => {
            cols[i].bar.style.height = Math.max(4, (x / mx) * 100) + '%';
            cols[i].val.textContent = compact(x);
            cols[i].col.classList.toggle('is-dim', F.k !== null && F.k !== i);
            cols[i].col.setAttribute('aria-pressed', F.k === i ? 'true' : 'false');
        });
    }

    function renderAll(animate) {
        renderChips(); renderKpis(animate); renderTrend(animate); renderDonut(); renderRegions(); renderCats();
    }

    /* ---------- periods ---------- */
    hero.querySelectorAll('[data-period]').forEach((b) => b.addEventListener('click', () => {
        if (b.dataset.period === period) return;
        period = b.dataset.period;
        hero.querySelectorAll('[data-period]').forEach((x) => { x.classList.toggle('is-on', x === b); x.setAttribute('aria-selected', x === b); });
        cells = buildCells(period);
        labels = labelsFor(period, locale);
        F.b = null;
        renderAll(false);
        renderTrend(true);
    }));

    let ro;
    let shown = false;
    renderDonut();
    renderChips();
    bars.forEach((b) => { b.fill.style.width = '0'; });
    return {
        reset() { shown = false; },
        channelShares: () => shares,
        showDonut(on) { slot.style.opacity = on ? 1 : 0; slot.style.transition = on ? 'opacity .25s' : 'none'; },
        donutTarget(layer) {
            const a = donutSvg.getBoundingClientRect(), b = layer.getBoundingClientRect();
            return { x: a.left + a.width / 2 - b.left, y: a.top + a.height / 2 - b.top, r: (a.width * R) / 120, w: (a.width * SW) / 120 };
        },
        animateIn() {
            if (shown) return;
            shown = true;
            renderAll(true);
            ro ||= new ResizeObserver(() => renderTrend(false));
            ro.observe(trendBox);
        },
    };
}
