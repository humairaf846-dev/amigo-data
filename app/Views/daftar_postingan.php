<?php $back = $back ?? '/kategori'; $judulHalaman = $judul; $qs = 'kategori=' . urlencode($k['id_kategori']) . '&sub=' . urlencode($s['id_kategori']); ?>
<div class="chips" style="margin-bottom:18px"><?php foreach (['semua' => 'Semua', 'terbaru' => 'Terbaru', 'termurah' => 'Termurah'] as $u => $nm): ?><a class="chip <?= $urut === $u ? 'on' : '' ?>" href="<?= base_url('/postingan?' . $qs . '&urut=' . $u) ?>"><?= $nm ?></a><?php endforeach; ?></div>
<div class="kartu-grid"><?php foreach ($hasil as $p) require VIEW_PATH . '/_kartu.php'; ?></div>
<?php if (!$hasil): ?><div class="kosong">Belum ada postingan di subkategori ini.</div><?php endif; ?>
