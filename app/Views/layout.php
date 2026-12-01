<?php
$role = null; $login = false;
if (!empty($_SESSION['id_sesi'])) { $s = SesiLogin::cari($_SESSION['id_sesi']); if ($s && $s['status_sesi'] === 'aktif') { $login = true; $role = $s['role_aktif']; } }
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
$cocok = fn(array $kata) => array_reduce($kata, fn($c, $k) => $c || str_contains($uri, $k), false) ? 'on' : '';
$home = $role === 'seller' ? '/home/seller' : '/home/buyer';
$menu = [['Beranda', '<svg viewBox="0 0 24 24"><path d="M4 11l8-7 8 7v8a1 1 0 0 1-1 1h-4v-6H9v6H5a1 1 0 0 1-1-1z"/></svg>', $home, ['/home', '/postingan', '/kategori']], ['Bookmark', '<svg viewBox="0 0 24 24"><path d="M7 4h10a1 1 0 0 1 1 1v15l-6-4-6 4V5a1 1 0 0 1 1-1z"/></svg>', '/bookmark', ['/bookmark']], ['Chat', '<svg viewBox="0 0 24 24"><path d="M5 5h14a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H10l-4 3v-3H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1z"/></svg>', '/chat', ['/chat', '/ruang']], ['Profil', '<svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>', '/profil', ['/profil', '/saya', '/riwayat', '/order', '/seller']]];
?><!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<!-- PWA: bisa dipasang di HP seperti aplikasi -->
<link rel="manifest" href="<?= base_url('manifest.json') ?>">
<meta name="theme-color" content="#FFF6EE">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="AMIGO">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<link rel="apple-touch-icon" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">
<link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/img/favicon-32.png') ?>">
<title><?= e($judul) ?> · AMIGO</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/amigo.css') ?>?v=<?= @filemtime(dirname(__DIR__, 2) . '/public/assets/css/amigo.css') ?>"></head>
<body>
<header class="topbar">
  <a class="logo" href="<?= base_url($login && $role ? $home : '/') ?>">amigo</a>
  <?php if ($login && $role): ?>
  <nav><?php foreach ($menu as [$nm, $ik, $url, $kt]): ?><a class="<?= $cocok($kt) ?>" href="<?= base_url($url) ?>"><?= $nm ?></a><?php endforeach; ?><a class="<?= $cocok(['/cari']) ?>" href="<?= base_url('/cari') ?>">Cari</a><?php if ($role === 'seller'): ?><a class="<?= $cocok(['/seller/pesanan']) ?>" href="<?= base_url('/seller/pesanan') ?>">Pesanan</a><?php endif; ?><?php if ($login && adalahAdmin($s['id_akun'] ?? null)): ?><a class="<?= $cocok(['/admin']) ?>" href="<?= base_url('/admin/pembayaran') ?>">Admin</a><?php endif; ?></nav>
  <a class="pengguna" href="<?= base_url('/profil') ?>"><span class="muted"><?= e(ucfirst($role)) ?></span></a>
  <?php endif; ?>
</header>
<div class="wrap <?= e($lebar ?? '') ?>">
<?php if (!empty($back)): ?>
  <div class="pagehead"><a class="circle" href="<?= base_url($back) ?>" aria-label="Kembali">‹</a><h1><?= e($judulHalaman ?? $judul) ?></h1><?= $aksiKepala ?? '' ?></div>
<?php endif; ?>
<?php if ($login && $role === 'seller' && str_starts_with($uri, '/home') && adalahAdmin($s['id_akun'] ?? null) && ($nCek = BuktiPembayaran::jumlahMenungguAdmin())): ?><a class="banner-cek" href="<?= base_url('/admin/pembayaran') ?>"><span class="angka"><?= $nCek ?></span><span><b>Admin: bukti pembayaran perlu dicek</b><br><span class="muted" style="color:var(--teks)">Cocokkan dengan uang masuk di aplikasi merchant</span></span><span class="panah">›</span></a><?php endif; ?>
<?php foreach (['ok' => 'ok', 'error' => ''] as $f => $kls) if ($m = flash($f)) echo '<div class="alert ' . $kls . '">' . e($m) . '</div>'; ?>
<?= $content ?>
</div>
<?php if ($login && $role): ?>
<nav class="nav" aria-label="Menu utama"><?php foreach ($menu as [$nm, $ik, $url, $kt]): ?><a class="<?= $cocok($kt) ?>" href="<?= base_url($url) ?>" aria-label="<?= $nm ?>"><?= $ik ?></a><?php endforeach; ?></nav>
<?php endif; ?>
<script>
// PWA: daftarkan service worker. Ajakan pasang hanya ada di link /unduh (tidak tampil di halaman lain)
(function () {
  if ('serviceWorker' in navigator) window.addEventListener('load', function () { navigator.serviceWorker.register('<?= base_url('sw.js') ?>').catch(function () {}); });
  window.addEventListener('beforeinstallprompt', function (e) {   // disimpan untuk tombol di halaman /unduh
    e.preventDefault(); window.amigoTawaran = e; document.dispatchEvent(new Event('amigo-bisa-pasang'));
  });
})();
// Cegah tombol formulir ditekan berulang kali: kunci tombol + tampilkan status loading
(function(){
  document.addEventListener('submit', function(e){
    var f = e.target;
    if (e.defaultPrevented) return;
    if (f.dataset.terkirim) { e.preventDefault(); return; }
    f.dataset.terkirim = '1';
    var b = e.submitter || f.querySelector('button:not([type=button]),input[type=submit]');
    setTimeout(function(){            // ditunda agar nilai tombol (name/value) tetap ikut terkirim
      f.querySelectorAll('button:not([type=button]),input[type=submit]').forEach(function(x){ x.disabled = true; });
      if (b && b.tagName === 'BUTTON') { b.dataset.asli = b.innerHTML; b.classList.add('memuat'); b.innerHTML = '<span class="putar"></span>' + (b.dataset.memuat || 'Memproses…'); }
    }, 0);
  });
  // Saat kembali ke halaman lewat tombol Back, aktifkan lagi tombolnya
  window.addEventListener('pageshow', function(){
    document.querySelectorAll('form[data-terkirim]').forEach(function(f){
      delete f.dataset.terkirim;
      f.querySelectorAll('button,input[type=submit]').forEach(function(x){ x.disabled = false; if (x.dataset.asli) { x.innerHTML = x.dataset.asli; x.classList.remove('memuat'); } });
    });
  });
})();
</script>
</body></html>
