<?php $back = '/profil'; $judulHalaman = 'Profil Seller'; $lebar = 'sempit'; ?>
<div style="text-align:center"><?= avatar($profil['nama_seller'], 'besar') ?><h2 style="margin-top:12px;font-size:24px"><?= e($profil['nama_seller']) ?></h2><p class="muted">Seller</p></div>
<div class="statbox" style="margin-top:14px"><div><b>★ <?= number_format((float)$profil['rata_rata_rating'], 1) ?></b><span class="muted">Rata-rata Rating</span></div><div><b><?= (int)$profil['jumlah_ulasan'] ?></b><span class="muted">Ulasan</span></div></div>
<div class="seksi"><h2>Ulasan Pembeli</h2></div>
<?php foreach ($ulasan as $u): ?><div class="ulasan"><div class="kepala"><?= avatar($u['nama_pengguna']) ?><div><b><?= e($u['nama_pengguna']) ?></b><br><span class="bintang-kecil"><?= bintang((int)$u['rating']) ?></span></div></div><div><?= e($u['teks_ulasan']) ?></div></div>
<?php endforeach; if (!$ulasan): ?><div class="kosong">Belum ada ulasan.</div><?php endif; ?>
<?php $aktif = array_filter($postingan, fn($x) => $x['status_postingan'] === 'aktif'); if ($aktif): ?><div class="seksi"><h2>Postingan Aktif</h2></div><div class="daftar"><?php foreach ($aktif as $p) require VIEW_PATH . '/_baris.php'; ?></div><?php endif; ?>
