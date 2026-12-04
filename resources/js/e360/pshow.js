// Projects, shown one at a time like plates on a menu: the dashboard rolls in on a colour stroke,
// its name sits beside it, a card at the side tells about it, and a strip below picks the next one.
import { reducedMotion } from './util.js';

const SHAPES = [
    'M10 330 C 90 250, 200 200, 320 150 C 420 108, 510 70, 590 40 C 600 70, 590 96, 560 112 C 470 150, 380 200, 280 250 C 190 296, 110 350, 60 392 C 30 380, 10 360, 10 330 Z',
    'M20 360 C 120 280, 230 190, 350 140 C 440 102, 520 86, 595 70 C 598 100, 585 122, 555 134 C 470 166, 370 222, 270 282 C 190 330, 120 372, 70 398 C 40 392, 20 380, 20 360 Z',
    'M0 300 C 100 230, 220 160, 340 120 C 430 90, 520 50, 600 20 C 604 52, 592 80, 566 96 C 480 140, 380 186, 290 236 C 200 286, 110 340, 50 380 C 18 360, 0 330, 0 300 Z',
];
// one identity colour per kind of work, so the stroke and the card change with it
const COLOR = { 'dashbord-power-bi': '#BFFA65', 'dashbord-excel': '#72B00B', 'excel-made': '#72B00B', 'web-sites': '#00D3B5', powerpoint: '#82F67D', 'dorat-tdryby': '#1E6FD9' };
const colorOf = (p) => COLOR[p.types?.[0]?.slug] || '#00C2C6';
const el = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text != null) n.textContent = text; return n; };
const two = (i) => String(i + 1).padStart(2, '0');

export function createProjectShow(root, { items, t, wa, onOpen }) {
    const q = (s) => root.querySelector(s);
    const screen = q('[data-ps-screen]'), demo = q('[data-ps-demo]'), peek = q('[data-ps-next]');
    const stroke = q('[data-ps-stroke]'), time = q('[data-ps-time]'), thumbs = q('[data-ps-thumbs]');
    const eyebrow = q('[data-ps-eyebrow]'), kind = q('[data-ps-kind]'), name = q('[data-ps-name]');
    const card = q('[data-ps-card]'), count = q('[data-ps-count]');
    const still = reducedMotion();
    let list = items, cur = -1, timer = 0, hover = false, visible = true, active = true;

    // phones get the 640 px picture even for the big screen (it is barely 400 px wide there); lazy must be set before src or the browser fetches at once
    const wide = () => innerWidth > 700;
    const img = (p, big, lazy) => { const i = new Image(); i.alt = big ? p.title : ''; i.decoding = 'async'; if (lazy) i.loading = 'lazy'; i.src = big && wide() ? (p.big || p.img) : p.img; i.draggable = false; return i; };

    function buildStrip() {
        thumbs.replaceChildren(...list.map((p, i) => {
            const li = el('li'), b = el('button');
            b.type = 'button'; b.setAttribute('role', 'tab'); b.style.setProperty('--sc', colorOf(p));
            const th = el('span', 'x-menu-show__thumb'); const im = img(p, false, true); th.append(im);
            b.append(th, el('span', 'x-menu-show__tname', p.title));
            b.addEventListener('click', () => show(i, i >= cur ? 1 : -1));
            li.append(b); return li;
        }));
    }

    function fillCard(p, i) {
        const tabs = card.querySelectorAll('[data-ps-tab]'), panes = card.querySelectorAll('[data-ps-pane]');
        tabs.forEach((x, k) => x.setAttribute('aria-selected', String(k === 0)));
        panes.forEach((x, k) => { x.hidden = k !== 0; });
        const shotsTab = tabs[1];
        if (shotsTab) shotsTab.hidden = !(p.gallery?.length);

        const ov = panes[0];
        ov.querySelector('[data-ps-badge]').textContent = two(i);
        ov.querySelector('[data-ps-h]').textContent = p.title;
        ov.querySelector('[data-ps-short]').textContent = p.short || '';
        const body = (p.body || '').replace(/\s+/g, ' ').trim();
        ov.querySelector('[data-ps-body]').textContent = p.short ? '' : (body.length > 200 ? body.slice(0, 200).replace(/\s\S*$/, '') + '…' : body);
        const tags = ov.querySelector('[data-ps-tags]');
        tags.replaceChildren(...(p.types || []).map((x) => el('li', null, x.name)));

        const grid = panes[1];
        grid.replaceChildren(...(p.gallery || []).slice(0, 6).map((g) => {
            const b = el('button', 'x-ps-shot'); b.type = 'button';
            const im = new Image(); im.loading = 'lazy'; im.src = g.src; im.alt = g.caption || ''; b.append(im);
            b.addEventListener('click', () => onOpen?.(p, list, screen));
            return b;
        }));

        card.querySelector('[data-ps-wa]').href = `https://wa.me/${wa}?text=${encodeURIComponent((t.wa_like || '') + p.title)}`;
        card.style.setProperty('--sc', colorOf(p));
    }

    function show(i, dir = 1) {
        if (!list.length) return;
        i = (i + list.length) % list.length;
        if (i === cur) return;
        const first = cur < 0;
        cur = i;
        const p = list[i];
        root.style.setProperty('--sc', colorOf(p));
        stroke?.setAttribute('d', SHAPES[i % SHAPES.length]);
        thumbs.querySelectorAll('button').forEach((b, k) => b.setAttribute('aria-selected', String(k === i)));
        if (count) count.textContent = `${two(i)} / ${two(list.length - 1)}`;

        eyebrow.textContent = two(i);
        kind.textContent = p.types?.[0]?.name || '';
        name.textContent = p.title;
        fillCard(p, i);

        const node = img(p, true);
        if (!first && !still) {
            const old = demo.firstElementChild;
            if (old) {
                const ghost = el('div', 'x-menu-show__demo x-menu-show__ghost'); ghost.append(old.cloneNode(true));
                screen.append(ghost);
                ghost.animate([{ transform: 'none', opacity: 1 }, { transform: `translate(${-dir * 38}%, 46%) rotate(${-dir * 24}deg) scale(.6)`, opacity: 0 }], { duration: 650, easing: 'cubic-bezier(.5,0,.75,0)' }).finished.then(() => ghost.remove());
            }
            demo.replaceChildren(node);
            demo.animate([{ transform: `translate(${dir * 42}%, -52%) rotate(${dir * 26}deg) scale(.55)`, opacity: 0 }, { opacity: 1, offset: 0.35 }, { transform: 'none', opacity: 1 }], { duration: 900, easing: 'cubic-bezier(.2,.8,.2,1)', delay: 120, fill: 'backwards' });
            q('[data-ps-title]').animate([{ opacity: 0, transform: 'translateY(18px)' }, { opacity: 1, transform: 'none' }], { duration: 600, delay: 220, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' });
            card.animate([{ opacity: 0, transform: 'translateY(14px)' }, { opacity: 1, transform: 'none' }], { duration: 600, delay: 300, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' });
        } else {
            demo.replaceChildren(node);
        }

        // the next project waits in the corner, like the next plate on a menu
        const nx = list[(i + 1) % list.length];
        peek.replaceChildren(img(nx));
        if (!first && !still) peek.animate([{ opacity: 0, transform: 'translate(20%, -20%) scale(.8)' }, { opacity: 1, transform: 'none' }], { duration: 700, delay: 450, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' });
        // warm the next big picture so it is ready when it rolls in
        const pre = new Image(); pre.src = wide() ? (nx.big || nx.img) : nx.img;

        const li = thumbs.children[i];
        if (li && thumbs.scrollWidth > thumbs.clientWidth + 2) thumbs.scrollTo({ left: li.offsetLeft - (thumbs.clientWidth - li.offsetWidth) / 2, behavior: still ? 'auto' : 'smooth' });
        clock();
    }

    function clock() {
        if (time) { time.classList.remove('is-run'); void time.offsetWidth; time.classList.add('is-run'); }
        clearTimeout(timer);
        if (!still && !hover && visible && active) timer = setTimeout(() => show(cur + 1, 1), 7000);
    }

    q('[data-ps-prev]')?.addEventListener('click', () => show(cur - 1, -1));
    q('[data-ps-next-btn]')?.addEventListener('click', () => show(cur + 1, 1));
    peek.addEventListener('click', () => show(cur + 1, 1));
    screen.addEventListener('click', (e) => { if (!moved) onOpen?.(list[cur], list, screen); });
    q('[data-ps-open]')?.addEventListener('click', () => onOpen?.(list[cur], list, screen));
    card.querySelectorAll('[data-ps-tab]').forEach((tb, k) => tb.addEventListener('click', () => {
        card.querySelectorAll('[data-ps-tab]').forEach((x, j) => x.setAttribute('aria-selected', String(j === k)));
        card.querySelectorAll('[data-ps-pane]').forEach((x, j) => { x.hidden = j !== k; });
    }));

    root.addEventListener('pointerenter', () => { hover = true; clearTimeout(timer); });
    root.addEventListener('pointerleave', () => { hover = false; clock(); });
    root.addEventListener('focusin', () => { hover = true; clearTimeout(timer); });
    new IntersectionObserver(([e]) => { visible = e.isIntersecting; if (visible) clock(); else clearTimeout(timer); }, { threshold: 0.3 }).observe(root);
    root.addEventListener('keydown', (e) => {
        const rtl = document.documentElement.dir === 'rtl';
        if (e.key === 'ArrowRight') show(cur + (rtl ? -1 : 1), rtl ? -1 : 1);
        if (e.key === 'ArrowLeft') show(cur + (rtl ? 1 : -1), rtl ? 1 : -1);
    });
    let x0 = null, moved = false;
    screen.addEventListener('pointerdown', (e) => { x0 = e.clientX; moved = false; });
    screen.addEventListener('pointerup', (e) => {
        if (x0 === null) return;
        const dx = e.clientX - x0; x0 = null;
        if (Math.abs(dx) > 40) { moved = true; const rtl = document.documentElement.dir === 'rtl'; show(cur + ((dx < 0) !== rtl ? 1 : -1), 1); }
    });

    buildStrip();
    show(0);

    return {
        setItems(next) { list = next; cur = -1; buildStrip(); demo.replaceChildren(); show(0); },
        setActive(on) { active = on; root.hidden = !on; if (on) clock(); else clearTimeout(timer); },
    };
}
