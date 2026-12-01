<?php $back = '/profil'; $judulHalaman = 'Postingan Saya'; ?>
<div class="daftar dua-kol"><?php foreach ($daftar as $p): ?>
<div><?php require VIEW_PATH . '/_baris.php'; ?>
<div style="display:flex;gap:10px;margin:8px 8px 0"><a class="btn kuning kecil" href="<?= base_url('/postingan/' . $p['id_postingan'] . '/ubah') ?>">Ubah</a>
<form method="post" action="<?= base_url('/postingan/' . $p['id_postingan'] . '/hapus') ?>" onsubmit="return confirm('Hapus postingan ini?')"><?= csrf_field() ?><button class="btn peach kecil">Hapus</button></form></div></div>
<?php endforeach; ?></div>
<?php if (!$daftar): ?><div class="kosong">Kamu belum punya postingan.</div><?php endif; ?>
<a class="btn peach fab" href="<?= base_url('/postingan/baru') ?>">+ Buat Postingan</a>
