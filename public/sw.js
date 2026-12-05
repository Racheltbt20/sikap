const CACHE_NAME = 'sikap-static-v2';
const STATIC_ASSETS = [
  '/assets/css/style.css',
  '/assets/img/icons/icon-192.png',
  '/assets/img/icons/icon-512.png',
  '/offline.html',
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS))
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  const req = event.request;

  // Form submit (POST/PUT/DELETE) dibiarin lewat langsung ke network,
  // SW sama sekali gak ikut campur di sini.
  if (req.method !== 'GET') {
    return;
  }

  const url = new URL(req.url);
  const isStaticAsset = url.pathname.startsWith('/assets/');

  if (!isStaticAsset) {
    // Halaman PHP (data pelanggaran, siswa, dsb) : network-only.
    // Kalau gagal (offline), tampilin halaman offline sederhana.
    event.respondWith(fetch(req).catch(() => caches.match('/offline.html')));
    return;
  }

  // Aset statis: cache-first biar loading cepet.
  event.respondWith(
    caches.match(req).then((cached) => {
      return cached || fetch(req).then((res) => {
        const resClone = res.clone();
        caches.open(CACHE_NAME).then((cache) => cache.put(req, resClone));
        return res;
      });
    })
  );
});