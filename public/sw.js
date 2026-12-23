/* Service worker Waktu Solat Malaysia
 *
 * Matlamat utama: waktu solat mesti kekal boleh dilihat tanpa sambungan.
 * Itu keperluan sebenar aplikasi ini -- orang membukanya di masjid, di
 * basement, atau bila data mudah alih habis.
 */

const VERSION    = 'v1';
const SHELL      = `waktusolat-shell-${VERSION}`;
const DATA       = `waktusolat-data-${VERSION}`;
const SHELL_URLS = [
    '/',
    '/manifest.webmanifest',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
    '/icons/icon-maskable-512.png',
];

/* ─── Pasang ─── */
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(SHELL)
            .then(cache => cache.addAll(SHELL_URLS))
            // Jangan gagalkan pemasangan hanya kerana satu aset tidak dapat diambil
            .catch(() => undefined)
            .then(() => self.skipWaiting())
    );
});

/* ─── Aktif: buang cache versi lama ─── */
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys()
            .then(keys => Promise.all(
                keys.filter(k => k !== SHELL && k !== DATA)
                    .map(k => caches.delete(k))
            ))
            .then(() => self.clients.claim())
    );
});

/* ─── Strategi ─── */

// Rangkaian dahulu, jatuh ke cache bila gagal. Untuk kandungan yang
// patut segar tetapi mesti tetap ada ketika luar talian.
async function networkFirst(request, cacheName) {
    const cache = await caches.open(cacheName);
    try {
        const fresh = await fetch(request);
        if (fresh && fresh.ok) cache.put(request, fresh.clone());
        return fresh;
    } catch (err) {
        const cached = await cache.match(request);
        if (cached) return cached;
        throw err;
    }
}

// Sajikan cache serta-merta, segarkan di latar belakang.
// Untuk senarai zon, yang hampir tidak pernah berubah.
async function staleWhileRevalidate(request, cacheName) {
    const cache  = await caches.open(cacheName);
    const cached = await cache.match(request);

    const update = fetch(request)
        .then(fresh => {
            if (fresh && fresh.ok) cache.put(request, fresh.clone());
            return fresh;
        })
        .catch(() => undefined);

    return cached || update.then(r => {
        if (r) return r;
        throw new Error('tiada rangkaian dan tiada cache');
    });
}

self.addEventListener('fetch', event => {
    const { request } = event;

    if (request.method !== 'GET') return;

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) return;

    // Kiraan pelawat mesti sentiasa langsung -- jangan sekali-kali cache.
    if (url.pathname.startsWith('/api/visitor')) return;

    // Carian GPS tiada makna bila luar talian.
    if (url.pathname.startsWith('/waktu-solat/gps')) return;

    // Halaman itu sendiri.
    if (request.mode === 'navigate') {
        event.respondWith(
            networkFirst(request, SHELL).catch(() => caches.match('/'))
        );
        return;
    }

    if (url.pathname === '/api/zones') {
        event.respondWith(staleWhileRevalidate(request, DATA));
        return;
    }

    if (url.pathname === '/api/prayer-times') {
        event.respondWith(networkFirst(request, DATA));
        return;
    }

    // Aset statik: cache dahulu.
    event.respondWith(
        caches.match(request).then(cached => cached || fetch(request))
    );
});
