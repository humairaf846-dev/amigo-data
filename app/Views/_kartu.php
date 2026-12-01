<?php /* partial: kartu postingan bentuk grid; butuh $p */ $req = $p['jenis_postingan'] === 'request'; ?>
<a class="kartu" href="<?= base_url('/postingan/' . $p['id_postingan']) ?>">
  <div style="position:relative"><?= thumb($p) ?><span class="chip <?= e(strtolower($p['nama_kategori'])) ?>" style="position:absolute;top:8px;left:8px;z-index:2"><?= e($p['nama_kategori']) ?></span></div>
  <b><?= e($p['judul']) ?></b><span class="muted">oleh <?= e(namaPendek($p['nama_pengguna'])) ?></span>
  <div class="bawah"><span class="harga"><?= $req ? 'Budget ' : '' ?><?= rupiah($p['harga']) ?></span><?php if (!$req): ?><span class="pesan-btn">Pesan</span><?php endif; ?></div>
</a>
