<div style="display:flex;justify-content:space-between;align-items:center"><div><p class="sapaan">Halo, <?= e(explode(' ', $nama)[0]) ?></p><h1 class="judul" style="margin:0">Mau cari apa hari ini?</h1></div><a href="<?= base_url('/profil') ?>"><?= avatar($nama) ?></a></div>
<form action="<?= base_url('/cari') ?>" method="get" style="margin-top:18px"><input name="q" class="cari" placeholder="Cari barang atau jastip..." aria-label="Cari"></form>
<div class="seksi"><h2>Kategori</h2><a href="<?= base_url('/kategori') ?>">Lihat semua</a></div>
<div class="kat-home">
  <?php foreach ([['Jastip', '/kategori'], ['Preloved', '/kategori'], ['Buku', '/postingan?kategori=KT002&sub=KT005'], ['Elektronik', '/postingan?kategori=KT002&sub=KT006']] as [$nm, $url]): ?>
  <a href="<?= base_url($url) ?>"><span class="lingkar gbr"><?= gambarKategori($nm) ?></span><?= $nm ?></a>
  <?php endforeach; ?></div>
<div class="seksi"><h2>Tawaran dari Seller</h2><a href="<?= base_url('/cari?jenis=tawaran') ?>">Lihat semua</a></div>
<div class="kartu-grid"><?php foreach ($feed as $p) require VIEW_PATH . '/_kartu.php'; ?></div>
<?php if (!$feed): ?><div class="kosong">Belum ada tawaran.</div><?php endif; ?>
<a class="btn peach fab" href="<?= base_url('/postingan/baru') ?>">+ Buat Request</a>
