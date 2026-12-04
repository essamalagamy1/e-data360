/* E-Data 360 site worker: makes repeat visits load from the phone, and lets the site open like an installed app.
   - built files (/build, hashed names), fonts, brand files and picture thumbnails: kept on the device after the first visit
   - pages: always fetched fresh from the site; the last copy is shown only when there is no connection
   The admin panel, forms and anything that is not a plain GET are never touched. */
const VERSION = 'e360-v1';
const STATIC = `${VERSION}-static`;
const PAGES = `${VERSION}-pages`;

self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const keep = [STATIC, PAGES];
        for (const key of await caches.keys()) if (!keep.includes(key)) await caches.delete(key);
        await self.clients.claim();
    })());
});

const isStatic = (url) => /^\/(build|fonts|brand)\//.test(url.pathname) || url.pathname.startsWith('/storage/thumbs/');
const skip = (url) => /^\/(admin|livewire|filament|login|logout|api)\b/.test(url.pathname);

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;
    const url = new URL(req.url);
    if (url.origin !== self.location.origin || skip(url)) return;

    if (isStatic(url)) {
        event.respondWith((async () => {
            const cache = await caches.open(STATIC);
            const hit = await cache.match(req);
            if (hit) return hit;
            const res = await fetch(req);
            if (res.ok) cache.put(req, res.clone());
            return res;
        })());
        return;
    }

    if (req.mode === 'navigate') {
        event.respondWith((async () => {
            try {
                const res = await fetch(req);
                if (res.ok) (await caches.open(PAGES)).put(req, res.clone());
                return res;
            } catch (e) {
                return (await caches.match(req)) || (await caches.match('/')) || Response.error();
            }
        })());
    }
});
