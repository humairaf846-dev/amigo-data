// Service worker AMIGO (PWA): tampilan (CSS, ikon, gambar) disimpan di HP supaya cepat dibuka.
// Halaman berisi data pribadi (pesanan, chat, bukti bayar) TIDAK disimpan; bila offline tampil halaman offline.
const VERSI = 'amigo-v5';
const AWAL = ['/offline.html', '/assets/css/amigo.css', '/assets/img/ikon-192.png', '/assets/img/ikon-512.png',
  '/assets/img/kategori-jastip.png', '/assets/img/kategori-preloved.png', '/assets/img/kategori-buku.png', '/assets/img/kategori-elektronik.png'];

self.addEventListener('install', e => {
  e.waitUntil(caches.open(VERSI).then(c => c.addll(AWAL)).then(() => self.skipWaiting()));
});
self.addEventListener('activate', e => {
  e.waitUntil(caches.keys().then(ks => Promise.all(ks.filter(k => k !== VERSI).map(k => caches.delete(k)))).then(() => self.clients.claim()));
});
self.addEventListener('fetch', e => {
  const req = e.request, url = new URL(req.url);
  if (req.method !== 'GET' || url.origin !== location.origin) return;           // POST & situs lain: biarkan normal
  if (req.mode === 'navigate') {                                                 // halaman: selalu dari server, offline -> halaman offline
    e.respondWith(fetch(req).catch(() => caches.match('/offline.html')));
    return;
  }
  if (url.pathname.startsWith('/assets/') || url.pathname.startsWith('/uploads/')) {
    // Aset tampilan: pakai simpanan dulu (cepat), lalu perbarui di belakang layar
    e.respondWith(caches.open(VERSI).then(async c => {
      const lama = await c.match(req);
      const baru = fetch(req).then(r => { if (r.ok) c.put(req, r.clone()); return r; }).catch(() => lama);
      return lama || baru;
    }));
  }
  // Selain itu (mis. /bukti/... gambar bukti pembayaran) tidak disimpan di HP
});
