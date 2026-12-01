<?php $lebar = 'sempit'; ?>
<div class="lembar polos unduh">
  <div style="text-align:center">
    <img src="<?= base_url('assets/img/ikon-192.png') ?>" alt="Ikon aplikasi AMIGO" width="112" height="112" style="border-radius:28px;border:2px solid var(--garis)">
    <h1 class="judul" style="margin-top:14px">Unduh Aplikasi AMIGO</h1>
    <p class="sapaan">Titip &amp; jual barang, antar sesama mahasiswa UB.<br>Gratis · tanpa Play Store / App Store · ukuran kecil</p>
  </div>

  <div id="sudah" class="alert ok" hidden>AMIGO sudah terpasang di perangkat ini. Buka dari ikon AMIGO di layar utama.</div>

  <!-- Android & laptop (Chrome / Edge): tombol pasang langsung -->
  <div id="blokPasang">
    <button type="button" class="btn penuh" id="tombolPasang" disabled data-label="Pasang Aplikasi AMIGO">Menyiapkan…</button>
    <p class="muted" id="infoPasang" style="text-align:center;margin-top:8px"></p>
  </div>

  <!-- Petunjuk manual per perangkat -->
  <div class="langkah-unduh">
    <details id="dAndroid"><summary><b>📱 Android</b> (Chrome)</summary>
      <ol><li>Tekan tombol <b>Pasang Aplikasi AMIGO</b> di atas.</li>
          <li>Bila tombol tidak aktif: buka menu <b>⋮</b> di kanan atas Chrome → <b>Instal aplikasi</b> / <b>Tambahkan ke layar utama</b>.</li>
          <li>Ikon AMIGO muncul di layar HP. Buka dari situ.</li></ol></details>
    <details id="dIos"><summary><b>🍎 iPhone / iPad</b> (Safari)</summary>
      <ol><li>Buka halaman ini di <b>Safari</b>.</li>
          <li>Tekan tombol <b>Bagikan</b> <span class="ikon-bagikan">⬆︎</span> di bawah layar.</li>
          <li>Pilih <b>Tambahkan ke Layar Utama</b> → <b>Tambah</b>.</li></ol></details>
    <details id="dLaptop"><summary><b>💻 Laptop</b> (Chrome / Edge)</summary>
      <ol><li>Tekan tombol <b>Pasang Aplikasi AMIGO</b> di atas,</li>
          <li>atau klik ikon <b>pasang</b> (⊕ / layar dengan panah) di ujung kanan kolom alamat.</li>
          <li>AMIGO terbuka di jendela sendiri seperti aplikasi desktop.</li></ol></details>
  </div>

  <!-- Di laptop: QR untuk membuka halaman ini di HP -->
  <div id="blokQr" class="panel" style="text-align:center;margin-top:18px" hidden>
    <b>Pasang di HP? Scan QR ini dengan kamera HP</b>
    <div id="qrUnduh" class="qr-dinamis" style="width:200px;margin:12px auto"></div>
    <span class="muted" id="alamat"></span>
  </div>

  <a class="btn putih penuh" href="<?= base_url('/') ?>" style="margin-top:18px">Buka AMIGO di browser saja</a>
</div>
<script src="<?= base_url('assets/js/qrcode.js') ?>"></script>
<script>
(function () {
  var ua = navigator.userAgent, ios = /iphone|ipad|ipod/i.test(ua), android = /android/i.test(ua);
  var hp = matchMedia('(max-width: 959px)').matches || ios || android;
  var terpasang = matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
  var tombol = document.getElementById('tombolPasang'), info = document.getElementById('infoPasang');
  if (terpasang) { document.getElementById('sudah').hidden = false; document.getElementById('blokPasang').hidden = true; }
  // Buka petunjuk yang sesuai perangkat
  document.getElementById(ios ? 'dIos' : android ? 'dAndroid' : hp ? 'dAndroid' : 'dLaptop').open = true;
  if (ios) { tombol.hidden = true; info.innerHTML = 'Di iPhone, pasang lewat tombol <b>Bagikan</b> Safari (lihat langkah di bawah).'; }
  function siap() {
    if (!window.amigoTawaran) return;
    tombol.disabled = false; tombol.textContent = tombol.dataset.label; info.textContent = '';
  }
  document.addEventListener('amigo-bisa-pasang', siap); siap();
  setTimeout(function () { if (tombol.disabled && !ios && !terpasang) { tombol.textContent = tombol.dataset.label; info.innerHTML = 'Bila tombol tidak aktif, ikuti langkah manual di bawah.'; } }, 2500);
  tombol.addEventListener('click', function () {
    var t = window.amigoTawaran; if (!t) return;
    t.prompt(); t.userChoice.then(function (r) { if (r && r.outcome === 'accepted') { tombol.disabled = true; tombol.textContent = 'Terpasang ✓'; } }).finally(function () { window.amigoTawaran = null; });
  });
  window.addEventListener('appinstalled', function () { tombol.disabled = true; tombol.textContent = 'Terpasang ✓'; });
  // QR berisi alamat halaman ini (supaya HP bisa langsung membuka & memasang)
  if (!hp) {
    var url = location.origin + '<?= base_url('/unduh') ?>';
    try { var q = qrcode(0, 'M'); q.addData(url); q.make(); document.getElementById('qrUnduh').innerHTML = q.createSvgTag({ cellSize: 6, margin: 2, scalable: true }); } catch (e) {}
    document.getElementById('alamat').textContent = url; document.getElementById('blokQr').hidden = false;
  }
})();
</script>
