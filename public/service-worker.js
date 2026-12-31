// Warkop Suganda POS - Service Worker v6.0.0
const CACHE_NAME = 'street-coffee-cache-v6';
const RUNTIME_CACHE = 'street-coffee-runtime-v6';

const STATIC_ASSETS = [
  '/manifest.json',
  '/offline.html',
  '/assets/img/logo-suganda.png',
  '/assets/icons/icon-192.png',
  '/assets/icons/icon-512.png'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      return cache.addAll(STATIC_ASSETS);
    })
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  const allowedCaches = [CACHE_NAME, RUNTIME_CACHE];
  event.waitUntil(
    caches.keys().then((keys) => {
      return Promise.all(
        keys.map((key) => {
          if (!allowedCaches.includes(key)) {
            return caches.delete(key);
          }
        })
      );
    })
  );
  self.clients.claim();
});

self.addEventListener('message', (event) => {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
});

self.addEventListener('fetch', (event) => {
  const { request } = event;
  if (request.method !== 'GET') {
    return;
  }

  const url = new URL(request.url);

  // Skip dynamic API/export endpoints
  if (url.pathname.includes('/export-csv') || url.pathname.startsWith('/pos/checkout')) {
    return;
  }

  // Network-first for HTML page navigations, fallback to offline.html
  if (request.mode === 'navigate' || request.destination === 'document') {
    event.respondWith(
      fetch(request).catch(() => {
        return caches.match('/offline.html');
      })
    );
    return;
  }

  // Network-first for local CSS/JS so UI updates apply immediately across all profiles
  if (url.origin === self.location.origin && (url.pathname.startsWith('/assets/css/') || url.pathname.startsWith('/assets/js/'))) {
    event.respondWith(
      caches.open(RUNTIME_CACHE).then((cache) => {
        return fetch(request)
          .then((networkResponse) => {
            if (networkResponse && networkResponse.ok) {
              cache.put(request, networkResponse.clone());
            }
            return networkResponse;
          })
          .catch(() => caches.match(request));
      })
    );
    return;
  }

  // Stale-while-revalidate for icons, uploaded product images, manifest, and CDN assets
  const isLocalMedia = url.origin === self.location.origin && (
    url.pathname.startsWith('/assets/') ||
    url.pathname.startsWith('/uploads/') ||
    url.pathname === '/manifest.json'
  );
  const isTrustedCdn = (
    url.hostname === 'cdn.jsdelivr.net' ||
    url.hostname === 'fonts.googleapis.com' ||
    url.hostname === 'fonts.gstatic.com'
  );

  if (isLocalMedia || isTrustedCdn) {
    event.respondWith(
      caches.open(RUNTIME_CACHE).then((cache) => {
        return caches.match(request).then((cachedResponse) => {
          const networkFetch = fetch(request).then((networkResponse) => {
            if (networkResponse && (networkResponse.ok || networkResponse.type === 'opaque')) {
              cache.put(request, networkResponse.clone());
            }
            return networkResponse;
          }).catch(() => cachedResponse);

          return cachedResponse || networkFetch;
        });
      })
    );
  }
});
