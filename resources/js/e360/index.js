// Entry for the redesigned site (pages that use the e360 layout).
import { readData } from './util.js';
import { initHero } from './hero.js';
import { initServices } from './services.js';
import { createGallery } from './gallery.js';
import { createOverlay } from './overlay.js';
import { initVoices } from './voices.js';
import { createProjectShow } from './pshow.js';
import { initPages } from './pages.js';

export function boot() {
    const root = document.documentElement;
    if (!root.classList.contains('e360')) return;
    const data = readData();

    initTheme();
    initNav();
    if (document.querySelector('[data-hero]')) initHero(data);
    initServices();
    initVoices(data);
    initGalleries(data);
    initPages();
    if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost')) {
        addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
    }
}

function initTheme() {
    const btn = document.querySelector('[data-theme-toggle]');
    if (!btn) return;
    const sync = () => {
        const dark = document.documentElement.dataset.theme !== 'light';
        btn.setAttribute('aria-label', dark ? btn.dataset.labelLight : btn.dataset.labelDark);
        document.querySelectorAll('meta[name="theme-color"]').forEach((m) => m.setAttribute('content', dark ? '#001B35' : '#F0F8F5'));
    };
    btn.addEventListener('click', () => {
        const next = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
        const apply = () => { document.documentElement.dataset.theme = next; sync(); };
        // a soft cross-fade where the browser supports it
        if (document.startViewTransition && !matchMedia('(prefers-reduced-motion: reduce)').matches) document.startViewTransition(apply);
        else apply();
        try { localStorage.setItem('e360-theme', next); } catch {}
    });
    // follow the device when it switches (sunset, a schedule) as long as the visitor hasn't chosen here
    matchMedia('(prefers-color-scheme: dark)').addEventListener?.('change', (e) => {
        let saved = null; try { saved = localStorage.getItem('e360-theme'); } catch {}
        if (saved) return;
        document.documentElement.dataset.theme = e.matches ? 'dark' : 'light';
        sync();
    });
    sync();
}

function initNav() {
    const nav = document.querySelector('[data-nav]');
    if (!nav) return;
    const onScroll = () => nav.classList.toggle('is-scrolled', scrollY > 12);
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // the burger (tablets) and the «more» tab (phones) both open the same menu
    const toggles = [...document.querySelectorAll('[data-menu-toggle]')];
    const menu = document.getElementById('x-menu');
    if (!toggles.length || !menu) return;
    let opener = toggles[0];
    const set = (open) => {
        toggles.forEach((t) => t.setAttribute('aria-expanded', open));
        menu.hidden = !open;
        document.documentElement.classList.toggle('x-lock', open);
    };
    toggles.forEach((t) => t.addEventListener('click', () => { opener = t; set(menu.hidden); }));
    menu.addEventListener('click', (e) => { if (e.target.closest('a') || e.target === menu) set(false); });
    addEventListener('keydown', (e) => { if (e.key === 'Escape' && !menu.hidden) { set(false); opener.focus(); } });
}

function initGalleries(data) {
    const nodes = document.querySelectorAll('[data-gallery]');
    const show = document.querySelector('[data-pshow]');
    if ((!nodes.length && !show) || !data.projects?.length) return;
    const t = data.portfolio || {};
    const overlay = createOverlay(t);
    const open = (p, list, card) => overlay.show(p, list, card);

    // home page: the showcase alone (no 3D gallery beside it), same as the first view of /portfolio
    if (!nodes.length) {
        createProjectShow(show, { items: data.projects, t, wa: show.dataset.wa, onOpen: open }).setActive(true);
        overlay.fromHash(data.projects);
        return;
    }

    nodes.forEach((node) => {
        const teaser = node.hasAttribute('data-teaser');
        const items = teaser ? data.projects.slice(0, 18) : data.projects;
        const g = createGallery(node, { items, t, teaser, total: teaser ? data.projects.length : 0, onOpen: open });
        if (!teaser) initPortfolioControls(g, data.projects, t, data, open);
    });
    overlay.fromHash(data.projects);
}

// Filters and layout switch on the portfolio page.
function initPortfolioControls(g, all, t, { selectedType: selected, topic }, open) {
    const filters = document.querySelector('[data-filters]');
    const modes = document.querySelector('[data-modes]');
    const count = document.querySelector('[data-count]');
    const empty = document.querySelector('[data-empty]');
    let current = all;
    // the menu-style showcase sits beside the 3D layouts as one more way to look; the plain grid comes first
    const psNode = document.querySelector('[data-pshow]');
    const stage = document.querySelector('.x-pf-stage');
    const ps = psNode ? createProjectShow(psNode, { items: all, t, wa: psNode.dataset.wa, onOpen: open }) : null;
    const useShow = (on) => { ps?.setActive(on); if (stage) stage.hidden = on; if (!on) requestAnimationFrame(() => dispatchEvent(new Event('resize'))); };
    useShow(false);

    const setCount = () => { if (count) count.textContent = (t.count || ':count').replace(':count', current.length); };

    filters?.addEventListener('click', (e) => {
        const b = e.target.closest('[data-filter]');
        if (!b) return;
        filters.querySelectorAll('[data-filter]').forEach((x) => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
        const f = b.dataset.filter;
        current = f === 'all' ? all : f === 'topic' ? topic.slugs.map((s) => all.find((p) => p.slug === s)).filter(Boolean) : all.filter((p) => p.types.some((x) => x.slug === f));
        if (empty) empty.hidden = current.length > 0;
        g.setItems(current);
        if (current.length) ps?.setItems(current);
        setCount();
    });

    modes?.addEventListener('click', (e) => {
        const b = e.target.closest('[data-mode-btn]');
        if (!b) return;
        modes.querySelectorAll('[data-mode-btn]').forEach((x) => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
        const m = b.dataset.modeBtn;
        useShow(m === 'show');
        if (m !== 'show') g.setMode(m);
        try { localStorage.setItem('e360-gallery-v5', m); } catch {}
    });
    try {
        const saved = localStorage.getItem('e360-gallery-v5');
        const btn = saved && modes?.querySelector(`[data-mode-btn="${saved}"]`);
        btn?.click();
    } catch {}
    if (topic) filters?.querySelector('[data-filter="topic"]')?.click();
    else if (selected) filters?.querySelector(`[data-filter="${CSS.escape(selected)}"]`)?.click();
    setCount();
}
