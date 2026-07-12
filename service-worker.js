const CACHE = 'nbc-ticket-static-v4';
const STATIC_ASSETS = [
  '/', '/index.html', '/offline.html', '/manifest.webmanifest',
  '/assets/css/site.css', '/assets/js/frontend-config.js', '/assets/js/site.js',
  '/assets/images/istores-logo.png'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE)
      .then(cache => Promise.allSettled(STATIC_ASSETS.map(asset => cache.add(asset))))
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys()
      .then(keys => Promise.all(keys.filter(key => key !== CACHE).map(key => caches.delete(key))))
      .then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', event => {
  if (event.request.method !== 'GET') return;
  const url = new URL(event.request.url);
  if (url.origin !== self.location.origin || url.pathname.startsWith('/api/') || url.pathname.startsWith('/admin/')) return;

  if (event.request.mode === 'navigate') {
    const navigationPath = url.pathname === '/' ? '/index.html' : url.pathname.endsWith('/') ? `${url.pathname}index.html` : url.pathname;
    const fallbackPath = url.pathname.startsWith('/Admin') || url.pathname === '/GatePass' ? '/offline.html' : '/index.html';
    event.respondWith(
      fetch(event.request)
        .then(response => {
          if (response.ok) caches.open(CACHE).then(cache => cache.put(navigationPath, response.clone()));
          return response;
        })
        .catch(() => caches.match(navigationPath).then(hit => hit || caches.match(fallbackPath)))
    );
    return;
  }

  event.respondWith(
    caches.match(event.request).then(hit => hit || fetch(event.request).then(response => {
      if (response.ok) caches.open(CACHE).then(cache => cache.put(event.request, response.clone()));
      return response;
    }))
  );
});
