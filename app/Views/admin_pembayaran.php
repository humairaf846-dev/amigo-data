<?php $back = '/profil'; $judulHalaman = 'Verifikasi Pembayaran';
$filter = [
    'cek'      => ['Perlu Dicek', fn($b) => $b['status_bukti'] === 'menunggu' && $b['status_order'] === 'menunggu_pembayaran'],
    'diterima' => ['Diterima', fn($b) => $b['status_bukti'] === 'diterima'],
    'ditolak'  => ['Ditolak', fn($b) => $b['status_bukti'] === 'ditolak'],
    'semua'    => ['Semua', fn($b) => true],
];
if (!isset($filter[$f])) $f = 'cek';
$tampil = array_filter($daftar, $filter[$f][1]); ?>
<p class="sapaan" style="margin:-6px 0 14px">Cocokkan setiap bukti dengan notifikasi uang masuk di aplikasi merchant <b><?= e(adminQrisAktif() ? Qris::namaMerchant(admin()['qris_payload']) : 'QRIS admin') ?></b>, lalu terima atau tolak.</p>
<div class="chips" style="margin-bottom:18px"><?php foreach ($filter as $k => [$nm, $fn]): $n = count(array_filter($daftar, $fn)); ?>
  <a class="chip <?= $f === $k ? 'on' : '' ?>" href="<?= base_url('/admin/pembayaran?f=' . $k) ?>"><?= $nm ?><?php if ($k === 'cek' && $n): ?> <span class="angka"><?= $n ?></span><?php endif; ?></a><?php endforeach; ?></div>
<div class="daftar dua-kol"><?php foreach ($tampil as $b): ?>
<a class="baris-kartu" href="<?= base_url('/admin/pembayaran/' . $b['id_order']) ?>"><?= thumb($b) ?>
  <div class="isi"><b><?= e($b['id_order']) ?> · <?= e($b['judul']) ?></b><span class="muted"><?= e(namaPendek($b['nama_buyer'])) ?> → <?= e(namaPendek($b['nama_seller'])) ?> · dikirim <?= waktu($b['waktu_kirim']) ?></span><br><span class="harga"><?= rupiah($b['total_harga']) ?></span></div>
  <div class="label-kanan"><span class="chip <?= ['menunggu' => 'merah', 'diterima' => '', 'ditolak' => 'polos'][$b['status_bukti']] ?>"><?= ['menunggu' => 'Perlu Dicek', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'][$b['status_bukti']] ?></span></div>
</a>
<?php endforeach; ?></div>
<?php if (!$tampil): ?><div class="kosong"><?= $f === 'cek' ? 'Tidak ada bukti pembayaran yang perlu dicek. 🎉' : 'Belum ada data di sini.' ?></div><?php endif; ?>
