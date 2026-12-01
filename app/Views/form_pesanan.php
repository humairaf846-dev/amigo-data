<?php $back = '/postingan/' . $p['id_postingan']; $judulHalaman = 'Form Pesanan'; $lebar = 'sempit'; ?>
<form class="lembar polos" method="post" action="<?= base_url('/pesan/' . $p['id_postingan']) ?>" novalidate><?= csrf_field() ?>
  <?php foreach ($errors ?? [] as $er): ?><div class="alert"><?= e($er) ?></div><?php endforeach; ?>
  <div class="produk lilac"><?= thumb($p) ?><div><b><?= e($p['judul']) ?></b><br><span class="harga"><?= rupiah($p['harga']) ?></span></div></div>
  <label>Jumlah</label><div class="stepper"><button type="button" onclick="u(-1)" aria-label="Kurangi">−</button><input type="number" name="jumlah" id="jml" min="1" value="<?= e($in['jumlah'] ?? 1) ?>"><button type="button" onclick="u(1)" aria-label="Tambah">+</button></div>
  <label>Catatan untuk Seller</label><textarea name="catatan" placeholder="Contoh: tolong dibungkus plastik"><?= e($in['catatan'] ?? '') ?></textarea>
  <label>Lokasi Pengantaran / Titik Temu</label><input name="lokasi_antar" value="<?= e($in['lokasi_antar'] ?? '') ?>" placeholder="Contoh: Gedung FILKOM lt. 1">
  <button class="btn penuh" style="margin-top:30px">Lanjutkan</button>
</form>
<script>function u(d){var i=document.getElementById('jml');i.value=Math.max(1,(parseInt(i.value)||1)+d)}</script>
