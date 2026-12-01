<h1 class="judul" style="margin-bottom:14px">Bookmark</h1>
<div class="chips" style="margin-bottom:18px"><a class="chip <?= $kat === '' ? 'on' : '' ?>" href="<?= base_url('/bookmark') ?>">Semua</a><a class="chip <?= $kat === 'jastip' ? 'on' : '' ?>" href="<?= base_url('/bookmark?kategori=jastip') ?>">Jastip</a><a class="chip <?= $kat === 'preloved' ? 'on' : '' ?>" href="<?= base_url('/bookmark?kategori=preloved') ?>">Preloved</a></div>
<div class="daftar dua-kol"><?php foreach ($daftar as $b): ?>
<a class="baris-kartu" href="<?= base_url('/postingan/' . $b['id_postingan']) ?>"><?= thumb($b + ['nama_kategori' => ucfirst($b['kategori'])]) ?>
  <div class="isi"><b><?= e($b['judul']) ?></b><span class="muted"><?= e(ucfirst($b['kategori'])) ?> · <?= e($b['lokasi']) ?></span><br><span class="harga"><?= rupiah($b['harga']) ?></span></div>
  <div class="label-kanan"><span class="chip <?= e($b['kategori']) ?>"><?= e(ucfirst($b['kategori'])) ?></span><?php if ($b['status_postingan'] !== 'aktif'): ?><span class="chip merah"><?= e(ucfirst($b['status_postingan'])) ?></span><?php endif; ?></div></a>
<?php endforeach; ?></div>
<?php if (!$daftar): ?><div class="kosong">Belum ada bookmark.</div><?php endif; ?>
