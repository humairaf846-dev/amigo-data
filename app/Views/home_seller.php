<div style="display:flex;justify-content:space-between;align-items:center"><div><p class="sapaan">Halo, <?= e(explode(' ', $nama)[0]) ?></p><h1 class="judul" style="margin:0">Ada request hari ini?</h1></div><a href="<?= base_url('/profil') ?>"><?= avatar($nama) ?></a></div>
<?php if (empty($ada_info)): ?><a class="banner-cek lilac" href="<?= base_url('/seller/pembayaran') ?>"><span class="angka">!</span><span><b>Atur QRIS / rekening kamu</b><br><span class="muted" style="color:var(--teks)">Supaya buyer tahu ke mana harus membayar</span></span><span class="panah">›</span></a><?php endif; ?>
<?php if (!empty($perlu_cek)): ?><a class="banner-cek" href="<?= base_url('/seller/pesanan') ?>"><span class="angka"><?= (int)$perlu_cek ?></span><span><b>Bukti pembayaran menunggu dicek</b><br><span class="muted" style="color:var(--teks)">Terima bukti supaya pesanan bisa diproses</span></span><span class="panah">›</span></a><?php endif; ?>
<div class="seksi"><h2>Request Pembeli</h2><a href="<?= base_url('/cari?jenis=request') ?>">Lihat semua</a></div>
<div class="daftar dua-kol"><?php foreach ($feed as $p) require VIEW_PATH . '/_baris.php'; ?></div>
<?php if (!$feed): ?><div class="kosong">Belum ada request dari pembeli.</div><?php endif; ?>
<a class="btn peach fab" href="<?= base_url('/postingan/baru') ?>">+ Posting Tawaran</a>
