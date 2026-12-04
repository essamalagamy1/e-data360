// Project detail overlay. The clicked card's image flies into place, then the details open around it.
// The live Power BI dashboard or the project video can play right inside it.
import { el, svg, isRTL, reducedMotion } from './util.js';

const icon = (d) => svg('svg', { viewBox: '0 0 24 24', 'aria-hidden': 'true' }, [svg('path', { d })]);

export function createOverlay(t) {
    let list = [], idx = 0, lastFocus = null, closing = 0;

    const img = el('img', { alt: '' });
    const media = el('div', { class: 'x-ov__media' }, [img, el('div', { class: 'x-ov__shade' })]);
    const prev = el('button', { type: 'button', class: 'x-icon-btn x-ov__nav x-ov__nav--prev', 'aria-label': t.prev }, [icon('M15 5l-7 7 7 7')]);
    const next = el('button', { type: 'button', class: 'x-icon-btn x-ov__nav x-ov__nav--next', 'aria-label': t.next }, [icon('M9 5l7 7-7 7')]);
    const close = el('button', { type: 'button', class: 'x-icon-btn x-ov__close', 'aria-label': t.close }, [icon('M6 6l12 12M18 6L6 18')]);
    const thumbs = el('div', { class: 'x-ov__thumbs', 'aria-label': t.gallery });
    const title = el('h2', { id: 'x-ov-title' });
    const tags = el('div', { class: 'x-ov__tags' });
    const short = el('p', { class: 'x-ov__short' });
    const text = el('p', { class: 'x-ov__text' });
    const side = el('aside', { class: 'x-ov__side' });
    const body = el('div', { class: 'x-ov__body' }, [el('div', {}, [title, tags, short, text]), side]);
    const panel = el('article', { class: 'x-ov__panel' }, [close, media, prev, next, thumbs, body]);
    const scrim = el('div', { class: 'x-ov__scrim' });
    const ov = el('div', { class: 'x-ov', role: 'dialog', 'aria-modal': 'true', 'aria-labelledby': 'x-ov-title', hidden: true }, [scrim, panel]);
    document.body.append(ov);
    media.append(prev, next);

    scrim.addEventListener('click', hide);
    close.addEventListener('click', hide);
    prev.addEventListener('click', () => go(-1));
    next.addEventListener('click', () => go(1));
    ov.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { e.preventDefault(); hide(); }
        else if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
            if (e.target.closest('iframe, video, input')) return;
            e.preventDefault();
            go((e.key === 'ArrowRight' ? 1 : -1) * (isRTL() ? -1 : 1));
        } else if (e.key === 'Tab') trap(e);
    });

    function trap(e) {
        const f = [...panel.querySelectorAll('button, a[href], iframe, video[controls]')].filter((n) => n.offsetParent !== null);
        if (!f.length) return;
        const first = f[0], last = f.at(-1);
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }

    function stopMedia() {
        media.querySelectorAll('iframe, video').forEach((n) => n.remove());
        img.hidden = false;
        media.classList.remove('is-live');
    }

    function playIn(node) {
        stopMedia();
        img.hidden = true;
        media.classList.add('is-live');
        media.prepend(node);
        panel.scrollTo({ top: 0, behavior: "smooth" });
    }

    function fill(p) {
        stopMedia();
        img.src = p.full || p.img;
        img.alt = p.title;
        title.textContent = p.title;
        tags.replaceChildren(...p.types.map((x) => el('span', { text: x.name })));
        short.textContent = p.short || '';
        short.hidden = !p.short;
        text.textContent = p.body && p.body !== p.short ? p.body : '';

        const shots = [{ src: p.full || p.img, caption: p.title }, ...p.gallery.filter((g) => g.src !== p.img)];
        thumbs.replaceChildren(...shots.map((s, i) => {
            const b = el('button', { type: 'button', 'aria-label': s.caption || `${t.gallery} ${i + 1}`, 'aria-current': i === 0 ? 'true' : 'false' },
                [el('img', { src: s.src, alt: '', loading: 'lazy' })]);
            b.addEventListener('click', () => {
                stopMedia();
                img.src = s.src;
                thumbs.querySelectorAll('button').forEach((x) => x.setAttribute('aria-current', x === b ? 'true' : 'false'));
            });
            return b;
        }));
        thumbs.hidden = shots.length < 2;

        const acts = [];
        if (p.powerbi) {
            const b = el('button', { type: 'button', class: 'x-btn x-btn--solid', text: t.live_dashboard });
            b.addEventListener('click', () => playIn(el('iframe', { src: p.powerbi, title: p.title, allowfullscreen: true, loading: 'lazy' })));
            acts.push(b);
        }
        if (p.video) {
            const b = el('button', { type: 'button', class: 'x-btn x-btn--ghost', text: t.watch || '▶' });
            b.addEventListener('click', () => {
                const v = el('video', { src: p.video, controls: true, playsinline: true, preload: 'metadata' });
                playIn(v);
                v.play().catch(() => {});
            });
            acts.push(b);
        }
        if (p.site) acts.push(el('a', { class: 'x-btn x-btn--ghost', href: p.site, target: '_blank', rel: 'noopener', text: t.visit }));
        acts.push(el('a', { class: 'x-btn x-btn--ghost', href: p.url, text: t.full_page }));
        acts.push(el('a', { class: 'x-btn x-btn--solid', href: similarHref(p), target: '_blank', rel: 'noopener', text: t.want_similar }));
        side.replaceChildren(...acts);

        const many = list.length > 1;
        prev.hidden = next.hidden = !many;
        panel.scrollTop = 0;
    }

    function similarHref(p) {
        const wa = document.querySelector('.x-wa')?.href;
        if (!wa) return p.url;
        try {
            const u = new URL(wa);
            u.searchParams.set('text', `${t.want_similar}: ${p.title}\n${location.origin}${new URL(p.url).pathname}`);
            return u.toString();
        } catch { return wa; }
    }

    function go(k) {
        if (list.length < 2) return;
        idx = (idx + k + list.length) % list.length;
        const dir = k * (isRTL() ? -1 : 1);
        fill(list[idx]);
        setHash(list[idx]);
        if (!reducedMotion()) {
            body.animate([{ opacity: 0, transform: `translateX(${dir * 30}px)` }, { opacity: 1, transform: 'none' }], { duration: 420, easing: 'cubic-bezier(.2,.7,.1,1)' });
            img.animate([{ opacity: 0, transform: 'scale(1.04)' }, { opacity: 1, transform: 'none' }], { duration: 500, easing: 'cubic-bezier(.2,.7,.1,1)' });
        }
    }

    function show(p, l = [p], from = null) {
        clearTimeout(closing);
        list = l;
        idx = Math.max(0, list.findIndex((x) => x.id === p.id));
        lastFocus = document.activeElement;
        fill(p);
        setHash(p);
        ov.hidden = false;
        document.documentElement.classList.add('x-lock');
        requestAnimationFrame(() => {
            ov.classList.add('is-open');
            close.focus({ preventScroll: true });
            if (from && !reducedMotion()) flyFrom(from, p.img);
        });
    }

    // FLIP: a copy of the card image travels from the card to the media frame.
    function flyFrom(card, src) {
        const a = card.getBoundingClientRect();
        const b = media.getBoundingClientRect();
        if (!a.width || !b.width) return;
        const ghost = el('img', { src, alt: '', class: 'x-ov__ghost' });
        Object.assign(ghost.style, { left: a.left + 'px', top: a.top + 'px', width: a.width + 'px', height: a.height + 'px' });
        document.body.append(ghost);
        img.style.opacity = '0';
        const dx = b.left - a.left, dy = b.top - a.top, sx = b.width / a.width, sy = b.height / a.height;
        const anim = ghost.animate([
            { transform: 'none', borderRadius: '16px' },
            { transform: `translate(${dx}px, ${dy}px) scale(${sx}, ${sy})`, borderRadius: `${18 / sx}px` },
        ], { duration: 620, easing: 'cubic-bezier(.2,.7,.1,1)', fill: 'forwards' });
        anim.finished.then(() => {
            img.style.opacity = '';
            ghost.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 180, fill: 'forwards' }).finished.then(() => ghost.remove());
        });
    }

    function hide() {
        if (ov.hidden) return;
        ov.classList.remove('is-open');
        stopMedia();
        document.documentElement.classList.remove('x-lock');
        if (location.hash.startsWith('#p-')) history.replaceState(null, '', location.pathname + location.search);
        closing = setTimeout(() => { ov.hidden = true; }, 450);
        lastFocus?.focus?.({ preventScroll: true });
    }

    function setHash(p) {
        history.replaceState(null, '', `#p-${p.id}`);
    }

    // Opening a shared link like /portfolio#p-12 opens that project straight away.
    function fromHash(all) {
        const m = location.hash.match(/^#p-(\d+)$/);
        if (!m) return;
        const p = all.find((x) => String(x.id) === m[1]);
        if (p) show(p, all);
    }

    return { show, hide, fromHash };
}
