<?php $back = '/profil'; $judulHalaman = 'Pesanan Masuk';
$label = ['menunggu_pembayaran' => 'Menunggu Pembayaran', 'diproses' => 'Diproses', 'diserahkan_ke_kurir' => 'Diserahkan ke Kurir', 'transit' => 'Transit', 'sedang_dikirim' => 'Sedang Dikirim', 'selesai' => 'Selesai'];
$perluCek = fn($o) => $o['status_order'] === 'menunggu_pembayaran' && $o['status_bukti'] === 'menunggu';
$filter = [
    'cek'     => ['Perlu Dicek', $perluCek],
    'proses'  => ['Diproses', fn($o) => !in_array($o['status_order'], ['menunggu_pembayaran', 'selesai'], true)],
    'selesai' => ['Selesai', fn($o) => $o['status_order'] === 'selesai'],
    'semua'   => ['Semua', fn($o) => true],
];
if (!isset($filter[$f])) $f = 'cek';
$tampil = array_filter($daftar, $filter[$f][1]); ?>
<?php if (empty($ada_info)): ?><a class="banner-cek lilac" style="margin:0 0 16px" href="<?= base_url('/seller/pembayaran') ?>"><span class="angka">!</span><span><b>Atur QRIS / rekening kamu</b><br><span class="muted" style="color:var(--teks)">Supaya buyer tahu ke mana harus membayar</span></span><span class="panah">›</span></a><?php endif; ?>
<div class="chips" style="margin-bottom:18px"><?php foreach ($filter as $k => [$nm, $fn]): $n = count(array_filter($daftar, $fn)); ?>
  <a class="chip <?= $f === $k ? 'on' : '' ?>" href="<?= base_url('/seller/pesanan?f=' . $k) ?>"><?= $nm ?><?php if ($k === 'cek' && $n): ?> <span class="angka"><?= $n ?></span><?php endif; ?></a><?php endforeach; ?></div>
<div class="daftar dua-kol"><?php foreach ($tampil as $o): ?>
<a class="baris-kartu" href="<?= base_url('/seller/pesanan/' . $o['id_order']) ?>"><?= thumb($o) ?>
  <div class="isi"><b><?= e($o['judul']) ?></b><span class="muted">dari <?= e(namaPendek($o['nama_buyer'])) ?> · <?= (int)$o['jumlah'] ?> item · <?= e(date('d M Y', strtotime($o['waktu_dibuat']))) ?></span><br><span class="harga"><?= rupiah($o['total_harga']) ?></span></div>
  <div class="label-kanan"><?php if ($perluCek($o)): ?><span class="chip merah"><?= verifikasiOlehAdmin() ? 'Dicek Admin' : 'Cek Bukti' ?></span>
    <?php elseif ($o['status_order'] === 'menunggu_pembayaran'): ?><span class="chip polos"><?= $o['status_bukti'] === 'ditolak' ? 'Bukti Ditolak' : 'Belum Bayar' ?></span>
    <?php else: ?><span class="chip <?= $o['status_order'] === 'selesai' ? 'polos' : 'preloved' ?>"><?= e($label[$o['status_order']]) ?></span><?php endif; ?></div>
</a>
<?php endforeach; ?></div>
<?php if (!$tampil): ?><div class="kosong"><?= $f === 'cek' ? 'Tidak ada bukti pembayaran yang perlu dicek.' : 'Belum ada pesanan di sini.' ?></div><?php endif; ?>
