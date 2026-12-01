<?php $back = '/profil'; $judulHalaman = 'Riwayat Pesanan'; $f = $_GET['f'] ?? '';
$label = ['menunggu_pembayaran' => 'Menunggu Pembayaran', 'diproses' => 'Diproses', 'diserahkan_ke_kurir' => 'Diserahkan ke Kurir', 'transit' => 'Transit', 'sedang_dikirim' => 'Sedang Dikirim', 'selesai' => 'Selesai']; ?>
<?php // Tampilan seller: riwayat penjualan (pesanan dari buyer) beserta pendapatan dan ulasan yang diterima ?>
<div class="panel lilac" style="display:flex;align-items:center;justify-content:space-between;margin:0 0 14px;border-radius:24px"><div><span class="muted" style="font-size:12px;color:var(--teks)">Riwayat sebagai</span><br><b style="font-size:18px">Seller · penjualanmu</b></div><a class="btn kecil" href="<?= base_url('/seller/pesanan') ?>">Pesanan Masuk</a></div>
<div class="statbox" style="margin:0 0 16px"><div><b><?= (int)$ringkasan['total'] ?></b><span class="muted">Pesanan</span></div><div><b><?= (int)$ringkasan['selesai'] ?></b><span class="muted">Selesai</span></div><div><b><?= rupiah($ringkasan['pendapatan']) ?></b><span class="muted">Pendapatan</span></div><div><b>★ <?= number_format($ringkasan['rating'], 1) ?></b><span class="muted"><?= (int)$ringkasan['ulasan'] ?> ulasan</span></div></div>
<div class="chips" style="margin-bottom:18px"><a class="chip <?= $f === '' ? 'on' : '' ?>" href="<?= base_url('/riwayat') ?>">Semua</a><a class="chip <?= $f === 'berjalan' ? 'on' : '' ?>" href="<?= base_url('/riwayat?f=berjalan') ?>">Berjalan</a><a class="chip <?= $f === 'selesai' ? 'on' : '' ?>" href="<?= base_url('/riwayat?f=selesai') ?>">Terjual</a></div>
<div class="daftar dua-kol"><?php foreach ($daftar as $o) {
    if ($f === 'selesai' && $o['status_order'] !== 'selesai') continue;
    if ($f === 'berjalan' && $o['status_order'] === 'selesai') continue;
    $teksStatus = $o['status_order'] === 'menunggu_pembayaran' && $o['status_bukti'] === 'menunggu' ? 'Bukti perlu dicek'
        : ($o['status_order'] === 'menunggu_pembayaran' && $o['status_bukti'] === 'ditolak' ? 'Bukti ditolak' : $label[$o['status_order']]); ?>
<a class="baris-kartu" href="<?= base_url('/order/' . $o['id_order']) ?>"><?= thumb($o) ?>
  <div class="isi"><b><?= e($o['judul']) ?></b><span class="muted">Pembeli: <?= e(namaPendek($o['nama_buyer'])) ?> · <?= (int)$o['jumlah'] ?> item · <?= e(date('d M Y', strtotime($o['waktu_dibuat']))) ?></span><br><span class="harga"><?= rupiah($o['harga_item']) ?></span>
    <?php if ($o['status_order'] === 'selesai'): ?><br><span class="muted"><?= $o['rating_ulasan'] ? 'Ulasan buyer: ' . bintang((int)$o['rating_ulasan']) : 'Buyer belum memberi ulasan' ?></span><?php endif; ?></div>
  <div class="label-kanan"><span class="chip <?= $o['status_order'] === 'selesai' ? 'polos' : ($o['status_order'] === 'menunggu_pembayaran' ? 'merah' : 'preloved') ?>"><?= e($teksStatus) ?></span></div>
</a>
<?php } ?></div>
<?php if (!$daftar): ?><div class="kosong">Belum ada pesanan masuk untuk postinganmu.</div><?php endif; ?>
