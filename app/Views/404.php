<?php $kode = http_response_code(); ?>
<div class="splash"><h1><?= $kode === 404 ? '404' : 'Ups!' ?></h1><p class="tag"><?= e($pesan ?? 'Halaman tidak ditemukan') ?></p><a class="btn" href="<?= base_url('/') ?>">Kembali ke Beranda</a></div>
