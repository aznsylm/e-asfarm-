const CACHE_NAME = 'e-asfarm-v15';
const OFFLINE_URL = '/offline.html';

const PRECACHE_ASSETS = [
  OFFLINE_URL,
  '/favicon.svg',
  '/manifest.json',
  '/assets/images/icons/icon-192x192.png'
];

// Install: pre-cache minimal app shell (offline page & brand icons)
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => cache.addAll(PRECACHE_ASSETS))
      .then(() => self.skipWaiting())
  );
});

// Activate: remove obsolete cache versions automatically
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(
        keys
          .filter((key) => key !== CACHE_NAME)
          .map((key) => caches.delete(key))
      )
    ).then(() => self.clients.claim())
  );
});

// Fetch strategy (Session & CSRF Safe for CodeIgniter 4)
self.addEventListener('fetch', (event) => {
  const { request } = event;

  // 1. Never intercept non-GET (POST/PUT/DELETE) — protects CSRF & form mutations
  if (request.method !== 'GET') return;

  const url = new URL(request.url);
  if (url.origin !== self.location.origin) return;

  // 2. Never intercept auth callbacks, logout, API JSON, exports, or uploaded user media
  if (
    url.pathname.startsWith('/logout') ||
    url.pathname.startsWith('/auth') ||
    url.pathname.startsWith('/api') ||
    url.pathname.startsWith('/uploads') ||
    url.pathname.includes('/ekspor') ||
    url.pathname.includes('/export-') ||
    url.pathname.includes('/sertifikat/unduh')
  ) {
    return;
  }

  // 3. HTML navigation (including /pengguna/*, /admin/*, /login, public):
  //    STRICT Network-Only with friendly /offline.html fallback.
  //    NEVER caches authenticated HTML or CSRF tokens!
  if (request.mode === 'navigate' || (request.headers.get('accept') || '').includes('text/html')) {
    event.respondWith(
      fetch(request).catch(() => caches.match(OFFLINE_URL))
    );
    return;
  }

  // 4. Never cache dynamic JSON/AJAX under /admin or /pengguna
  if (url.pathname.startsWith('/admin') || url.pathname.startsWith('/pengguna') || url.pathname.startsWith('/login')) {
    return;
  }

  // 5. Same-origin static UI assets: Stale-While-Revalidate
  if (/\.(css|js|png|jpg|jpeg|webp|svg|ico|woff2?)$/i.test(url.pathname)) {
    event.respondWith(
      caches.match(request).then((cached) => {
        const networkFetch = fetch(request)
          .then((response) => {
            if (response && response.status === 200 && response.type === 'basic') {
              const copy = response.clone();
              caches.open(CACHE_NAME).then((cache) => cache.put(request, copy));
            }
            return response;
          })
          .catch(() => cached);

        return cached || networkFetch;
      })
    );
  }
});
