// Naikkan versi setiap kali ada perubahan di daftar aset offline.
const CACHE_NAME = 'sikap-static-v16';

const STATIC_ASSETS = [
  '/assets/css/style.css',
  '/assets/css/theme.css',
  '/assets/img/logo.png',
  '/assets/img/offline.png',
  '/assets/img/icons/icon-192.png',
  '/assets/img/icons/icon-512.png',
  '/assets/js/sw-register.js',
  '/assets/js/search.js',
  '/assets/js/toast.js',
  '/assets/js/login.js',
  '/assets/js/akun-hapus.js',
  '/assets/js/akun-tambah.js',
  '/assets/js/akun-edit.js',
  '/assets/js/jenis-pelanggaran-hapus.js',
  '/assets/js/jenis-pelanggaran-form.js',
  '/assets/js/combobox.js',
  '/assets/js/pelanggaran-catat.js',
  '/assets/js/penebusan-catat.js',
  '/assets/js/penebusan-verifikasi.js',
  '/assets/js/siswa-hapus.js',
  '/assets/js/siswa-show.js',
  '/assets/js/sheet-handle.js',
  '/assets/js/drawer.js',
  '/assets/js/daftar-halaman.js',
  '/assets/js/count-up.js',
  '/assets/js/foto-bukti.js',
  '/assets/js/foto-viewer.js',
  '/assets/js/form-simpan.js',
  '/assets/js/intro.js',
  '/assets/js/nav-riwayat.js',
  '/assets/js/pagebar-back.js',
  '/offline.html',
];

// INSTALL
self.addEventListener('install', (event) => {
  event.waitUntil(
    (async () => {
      const cache = await caches.open(CACHE_NAME);
      // cache: 'reload' = ambil langsung dari server, bukan dari cache browser
      await cache.addAll(
        STATIC_ASSETS.map((url) => new Request(url, { cache: 'reload' }))
      );
      await self.skipWaiting();
    })()
  );
});

// ACTIVATE
self.addEventListener('activate', (event) => {
  event.waitUntil(
    (async () => {
      const keys = await caches.keys();

      await Promise.all(
        keys
          .filter((key) => key !== CACHE_NAME)
          .map((key) => caches.delete(key))
      );

      await self.clients.claim();
    })()
  );
});

// FETCH
self.addEventListener('fetch', (event) => {
  const req = event.request;
  const url = new URL(req.url);

  // Hanya menangani GET.
  if (req.method !== 'GET') return;

  // Abaikan permintaan dari domain lain.
  if (url.origin !== self.location.origin) return;

  // Aset statis: Network First, Cache Fallback.
  if (url.pathname.startsWith('/assets/')) {
    event.respondWith(
      // cache: 'no-cache' = selalu tanya server apakah file sudah berubah
      fetch(req, { cache: 'no-cache' })
        .then(async (res) => {
          if (res.ok) {
            const cache = await caches.open(CACHE_NAME);
            await cache.put(req, res.clone());
          }
          return res;
        })
        .catch(async () => {
          return await caches.match(req) ||
            await caches.match(req, { ignoreSearch: true }) ||
            Response.error();
        })
    );

    return;
  }

  // Halaman website: Network First, Offline Fallback.
  // Hanya berlaku untuk navigasi halaman.
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).catch(async () => {
        return await caches.match('/offline.html') ||
          new Response(
            'Tidak ada koneksi internet.',
            {
              status: 503,
              headers: {
                'Content-Type': 'text/plain; charset=utf-8'
              }
            }
          );
      })
    );
  }
});
