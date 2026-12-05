// Hero: the dashboard starts in pieces scattered round the screen; in three seconds each piece flies in
// from its own side and they gather into the board. Then a demo pointer clicks around it.
import { reducedMotion } from './util.js';
import { buildDashboard } from './dashboard.js';

const DURATION = 3000;

export function initHero(data) {
    const hero = document.querySelector('[data-hero]');
    if (!hero) return;
    const dash = buildDashboard(hero, data.dash, data.locale);
    const dashEl = hero.querySelector('[data-dash]');
    const pilot = demoPointer(hero, dashEl);
    let run = 0;
    let anims = [];

    const stopAnims = () => { anims.forEach((a) => a.cancel()); anims = []; dashEl.classList.remove('is-assembling', 'is-gathering'); };

    const finish = () => {
        stopAnims();
        hero.classList.add('is-built', 'is-landed');
        dash.showDonut(true);
        dash.animateIn();
        pilot.start(1000);   // the pointer comes in one second after the board is whole (also after «replay»)
    };

    const play = () => {
        const id = ++run;
        pilot.stop();
        stopAnims();
        hero.classList.remove('is-built', 'is-landed');
        dash.reset();
        if (reducedMotion() || !dashEl.animate) return finish();
        dash.showDonut(true);
        anims = assemble(dashEl);
        hero.classList.add('is-built');
        dash.animateIn();
        setTimeout(() => id === run && hero.classList.add('is-landed'), DURATION * 0.55);
        Promise.all(anims.map((a) => a.finished)).then(() => { if (id === run) finish(); }, () => {});
    };

    hero.querySelector('[data-hero-skip]')?.addEventListener('click', () => { run++; finish(); });
    hero.querySelector('[data-hero-replay]')?.addEventListener('click', play);

    /* colour themes for the dashboard: only CSS variables change, so every chart follows at once */
    hero.querySelectorAll('[data-pal]').forEach((b) => b.addEventListener('click', () => {
        hero.querySelectorAll('[data-pal]').forEach((x) => x.setAttribute('aria-pressed', x === b));
        if (b.dataset.pal === 'brand') dashEl.removeAttribute('data-pal');
        else dashEl.dataset.pal = b.dataset.pal;
    }));

    // Start once the fonts are in, so the layout is the final one.
    Promise.race([document.fonts?.ready || Promise.resolve(), new Promise((r) => setTimeout(r, 300))]).then(() => requestAnimationFrame(play));
}

/* ---------------------------------------------------------------- the gathering
   The pieces start scattered outside the board, each from its own side (the golden angle spreads
   them all the way round), fly in turning and settling, and the empty frame fills in behind them. */

function assemble(dashEl) {
    const out = [];
    const box = dashEl.getBoundingClientRect();
    const cx = box.left + box.width / 2, cy = box.top + box.height / 2;
    const far = Math.max(innerWidth, innerHeight) * 0.72;
    const pieces = [
        ...dashEl.querySelectorAll('.x-dash__head'),
        ...dashEl.querySelectorAll('.x-kpi'),
        ...dashEl.querySelectorAll('.x-panel'),
    ];
    dashEl.classList.add('is-gathering');
    // the frame fills in once most pieces are home
    setTimeout(() => dashEl.classList.remove('is-gathering'), DURATION * 0.62);

    const n = pieces.length;
    const step = DURATION * 0.34 / Math.max(1, n - 1);   // arrivals spread over the first third
    pieces.forEach((p, i) => {
        const r = p.getBoundingClientRect();
        // start roughly on the piece's own side of the board, turned by the golden angle so no two share a side
        const own = Math.atan2(r.top + r.height / 2 - cy, r.left + r.width / 2 - cx);
        const a = own * 0.35 + i * 2.39996;
        const dx = Math.cos(a) * far, dy = Math.sin(a) * far * 0.8;
        const spin = (i % 2 ? 1 : -1) * (18 + (i * 7) % 22);
        out.push(p.animate([
            { transform: `translate(${dx}px, ${dy}px) rotate(${spin}deg) scale(.7)`, opacity: 0 },
            { opacity: 1, offset: 0.2 },
            { transform: `translate(${dx * -0.025}px, ${dy * -0.025}px) rotate(${spin * -0.06}deg) scale(1.02)`, offset: 0.82 },
            { transform: 'none', opacity: 1 },
        ], { duration: DURATION * 0.62, delay: 80 + i * step, easing: 'cubic-bezier(.22,.8,.3,1)', fill: 'backwards' }));
    });
    // a small settle of the whole board when the last piece lands
    out.push(dashEl.animate([
        { transform: 'none' }, { transform: 'none', offset: 0.86 }, { transform: 'scale(1.012)', offset: 0.93 }, { transform: 'none' },
    ], { duration: DURATION, easing: 'ease-out' }));
    return out;
}

/* ---------------------------------------------------------------- the demo pointer
   Moves to a part of the dashboard, clicks it (the real click handler runs, so the filters really change),
   waits, and moves on. Steps aside while a visitor uses the board, and comes back two seconds after they stop. */

function demoPointer(hero, dashEl) {
    const cur = hero.querySelector('[data-cursor]');
    if (!cur || reducedMotion()) return { start() {}, stop() {} };
    let timer = 0, step = 0, active = false, paused = false, visible = true, ready = false;   // ready: the board is whole
    const pick = (sel, n = 0) => dashEl.querySelectorAll(sel)[n];
    const script = [
        () => pick('.x-legend li', 1),
        () => pick('[data-regions] > *', 0),
        () => pick('[data-pal]', 1),
        () => pick('[data-period]', 2),
        () => pick('[data-cats] > *', 2),
        () => pick('.x-chip-f--clear') || pick('.x-chip-f'),
        () => pick('[data-pal]', 3),
        () => pick('[data-period]', 1),
        () => pick('.x-legend li', 0),
        () => pick('.x-chip-f--clear') || pick('.x-chip-f'),
        () => pick('[data-pal]', 0),
    ];

    const place = (x, y, dur) => {
        cur.style.transition = dur ? `transform ${dur}ms cubic-bezier(.45,0,.2,1), opacity .3s` : 'opacity .3s';
        cur.style.transform = `translate(${x}px, ${y}px)`;
    };

    const next = () => {
        if (!active || paused || !visible) return;
        // one full round shows every trick; after that the pointer rests so the page sits still (and light)
        if (step >= script.length) { active = false; cur.classList.remove('is-on'); return; }
        let target = null;
        for (let tries = 0; tries < script.length && !target; tries++) {
            target = script[step % script.length]();
            step++;
        }
        if (!target) return;
        const d = dashEl.getBoundingClientRect(), r = target.getBoundingClientRect();
        const x = r.left - d.left + r.width * 0.5, y = r.top - d.top + r.height * 0.55;
        cur.classList.add('is-on');
        place(x, y, 850);
        timer = setTimeout(() => {
            cur.classList.remove('is-click'); void cur.getBoundingClientRect(); cur.classList.add('is-click');
            target.click();
            timer = setTimeout(next, 1700);
        }, 900);
    };

    // A visitor's own hand takes over: the pointer leaves at once, and comes back two seconds after
    // the last touch, click, scroll or mouse move on the board, starting a fresh round if the last one ended.
    const IDLE = 2000;
    const busy = () => {
        if (!ready) return;   // still gathering: the pointer has not started yet
        paused = true; clearTimeout(timer); cur.classList.remove('is-on');
        timer = setTimeout(() => {
            paused = false;
            if (!active) { active = true; step = 0; }
            if (step >= script.length) step = 0;
            next();
        }, IDLE);
    };
    ['pointerdown', 'pointermove', 'wheel', 'keydown'].forEach((ev) => dashEl.addEventListener(ev, (e) => {
        if (e.isTrusted) busy();
    }, { passive: true }));
    new IntersectionObserver(([e]) => {
        visible = e.isIntersecting;
        clearTimeout(timer);
        if (visible && active && !paused) timer = setTimeout(next, 800);
    }).observe(dashEl);

    return {
        start(delay = 0) {
            active = true; ready = true; paused = false; step = 0; clearTimeout(timer);
            const d = dashEl.getBoundingClientRect();
            place(d.width * 0.92, d.height * 0.1, 0);
            timer = setTimeout(next, delay);
        },
        stop() { active = false; ready = false; paused = false; clearTimeout(timer); cur.classList.remove('is-on'); },
    };
}
