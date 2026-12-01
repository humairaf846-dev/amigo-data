<?php /* $back dikirim controller */ ?>
<form method="get" action="<?= base_url('/cari') ?>" class="lembar polos" style="max-width:none">
  <input name="q" value="<?= e($f['q']) ?>" class="cari" placeholder="Cari barang atau jastip..." aria-label="Kata kunci">
  <div class="dua" style="margin-top:0"><div><label>Fakultas</label><select name="fakultas"><option value="">Semua fakultas</option><?php foreach ($fakultas as $x): ?><option <?= $f['fakultas'] === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select></div>
  <div><label>Jenis Postingan</label><select name="jenis"><option value="">Tawaran / Request</option><option value="tawaran" <?= $f['jenis'] === 'tawaran' ? 'selected' : '' ?>>Tawaran</option><option value="request" <?= $f['jenis'] === 'request' ? 'selected' : '' ?>>Request</option></select></div>
  <div><label for="hMin">Harga Min</label><input id="hMin" type="text" inputmode="numeric" autocomplete="off" name="harga_min" value="<?= $f['harga_min'] !== '' ? 'Rp ' . e($f['harga_min']) : '' ?>" placeholder="Rp 0"></div>
  <div><label for="hMaks">Harga Maks</label><input id="hMaks" type="text" inputmode="numeric" autocomplete="off" name="harga_maks" value="<?= $f['harga_maks'] !== '' ? 'Rp ' . e($f['harga_maks']) : '' ?>" placeholder="Rp tanpa batas"></div></div>
  <a class="btn putih" href="<?= base_url('/cari?reset=1') ?>">Reset</a>
</form>
<div id="hasilCari" aria-live="polite">
<?php if (!empty($error)): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<div class="seksi"><h2>Hasil Pencarian</h2><span class="muted"><?= count($hasil) ?> postingan</span></div>
<div class="kartu-grid"><?php foreach ($hasil as $p) require VIEW_PATH . '/_kartu.php'; ?></div>
<?php if (!$hasil): ?><div class="kosong">Tidak ada postingan yang cocok<?= ($f['min'] !== null || $f['maks'] !== null) ? ' di rentang harga ini. Coba perlebar rentang harganya.' : '.' ?></div><?php endif; ?>
</div>
<script>
// Pencarian langsung: hasil berubah otomatis saat mengetik / memilih, tanpa menekan "Cari"
(function () {
  var form = document.querySelector('form[action$="/cari"]'), wadah = document.getElementById('hasilCari');
  var min = document.getElementById('hMin'), maks = document.getElementById('hMaks');
  // Ketik 5000 -> tampil "Rp 5.000" langsung di dalam kolom
  var fmt = function (v) { v = String(v).replace(/\D/g, '').replace(/^0+(?=\d)/, '').slice(0, 12); return v === '' ? '' : 'Rp ' + v.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); };
  var nilai = function (el) { var d = el.value.replace(/\D/g, ''); return d === '' ? null : +d; };
  var timer = null, permintaan = 0;

  function muat(final) {
    var a = nilai(min), b = nilai(maks);
    // Saat masih mengetik dan minimum > maksimum, tunggu dulu (misal maks baru diketik "5" dari "5.000")
    if (!final && a !== null && b !== null && a > b) return;
    var url = form.action + '?' + new URLSearchParams(new FormData(form)).toString();
    var ke = ++permintaan;
    wadah.style.opacity = '.55';
    fetch(url, { credentials: 'same-origin' }).then(function (r) { return r.text(); }).then(function (html) {
      if (ke !== permintaan) return;                       // abaikan jawaban lama
      var baru = new DOMParser().parseFromString(html, 'text/html').getElementById('hasilCari');
      if (baru) wadah.innerHTML = baru.innerHTML; else location.href = url;
      wadah.style.opacity = '';
      history.replaceState(null, '', url);
    }).catch(function () { wadah.style.opacity = ''; });
  }
  function nanti() { clearTimeout(timer); timer = setTimeout(muat, 300); }

  [min, maks].forEach(function (el) {
    el.addEventListener('input', function () {
      var sisa = el.value.length - el.selectionStart; el.value = fmt(el.value);
      var pos = Math.max(0, el.value.length - sisa); el.setSelectionRange(pos, pos);
      nanti();
    });
    el.addEventListener('change', function () { clearTimeout(timer); muat(true); });   // selesai mengetik / pindah kolom
  });
  form.q.addEventListener('input', nanti);
  form.fakultas.addEventListener('change', function () { muat(); });
  form.jenis.addEventListener('change', function () { muat(); });
  // Enter: tetap di halaman, langsung tampilkan hasil
  form.addEventListener('submit', function (e) { e.preventDefault(); clearTimeout(timer); muat(true); });
})();
</script>
