// Service worker HITERA (pengganti workbox dari next-pwa).
// Strategi: network-first untuk halaman, cache-first untuk aset statis.
// Data user tidak pernah di-cache (halaman dashboard selalu dari network).
const CACHE = 'hitera-v1';
const STATIC_ASSETS = ['/manifest.json', '/logo.png'];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE).then((cache) => cache.addAll(STATIC_ASSETS)).then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    if (request.method !== 'GET') return;

    const url = new URL(request.url);
    const isStatic = url.pathname.startsWith('/build/') || STATIC_ASSETS.includes(url.pathname);

    if (isStatic) {
        event.respondWith(
            caches.match(request).then((cached) => cached || fetch(request).then((response) => {
                const clone = response.clone();
                caches.open(CACHE).then((cache) => cache.put(request, clone));
                return response;
            }))
        );
        return;
    }

    // Halaman: network-first, fallback cache hanya untuk landing.
    event.respondWith(
        fetch(request).catch(() => caches.match(request))
    );
});
