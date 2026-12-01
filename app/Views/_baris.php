<?php /* partial: kartu postingan bentuk baris; butuh $p */ $req = $p['jenis_postingan'] === 'request'; ?>
<a class="baris-kartu" href="<?= base_url('/postingan/' . $p['id_postingan']) ?>">
  <?= thumb($p) ?>
  <div class="isi"><b><?= e($p['judul']) ?></b><span class="muted">oleh <?= e(namaPendek($p['nama_pengguna'])) ?> · <?= e($p['fakultas']) ?></span><br><span class="harga"><?= $req ? 'Budget ' : '' ?><?= rupiah($p['harga']) ?></span></div>
  <div class="label-kanan"><span class="chip <?= e(strtolower($p['nama_kategori'])) ?>"><?= e($p['nama_kategori']) ?></span><?php if ($p['status_postingan'] !== 'aktif'): ?><span class="chip merah"><?= e(ucfirst($p['status_postingan'])) ?></span><?php endif; ?></div>
</a>
