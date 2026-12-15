
if ('serviceWorker' in navigator) {
  window.addEventListener('load', async () => {
    try {
      console.log('Memulai registrasi Service Worker...');

      const registration = await navigator.serviceWorker.register('/sw.js');

      console.log('Service Worker berhasil didaftarkan!');
      console.log('Scope:', registration.scope);
      console.log('Status:', registration.active?.state || 'Menunggu aktivasi');

    } catch (error) {
      console.error('Registrasi Service Worker gagal:', error);
    }
  });
} else {
  console.error('Browser tidak mendukung Service Worker.');
}
