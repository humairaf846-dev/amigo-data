<?php $back = '/riwayat'; $judulHalaman = 'Status Order'; $lebar = 'sempit';
$label = ['menunggu_pembayaran' => 'Menunggu Pembayaran', 'diproses' => 'Diproses', 'diserahkan_ke_kurir' => 'Diserahkan ke Kurir', 'transit' => 'Transit', 'sedang_dikirim' => 'Sedang Dikirim', 'selesai' => 'Selesai']; ?>
<div class="tl-wrap">
<div class="panel mint" style="display:flex;justify-content:space-between;border-radius:22px;padding:12px 18px"><b>Order <?= e($order['id_order']) ?></b><b class="harga"><?= rupiah($order['total_harga']) ?></b></div>
<div class="muted" style="margin:8px 4px 0"><?= e($order['judul']) ?> · <?= waktu($order['waktu_dibuat']) ?></div>
<ul class="tl"><?php foreach ($timeline as $i => $st): $akhir = $i === count($timeline) - 1;
  $kls = $i < $indeks || ($akhir && $i === $indeks) ? 'sudah' : ($i === $indeks ? 'kini' : ''); ?>
  <li class="<?= $kls ?>"><b><?= e($label[$st]) ?></b><small><?= $kls === 'sudah' ? 'Selesai' : ($kls === 'kini' ? 'Sedang berlangsung' : 'Menunggu') ?></small></li><?php endforeach; ?></ul>
<?php if ($indeks >= 1): ?><a class="btn putih penuh" href="<?= base_url('/order/' . $order['id_order'] . '/kuitansi') ?>">🧾 Lihat Kuitansi Pembayaran</a><?php endif; ?>
<?php if ($order['id_seller'] === $saya): ?><a class="btn lilac penuh" href="<?= base_url('/seller/pesanan/' . $order['id_order']) ?>">Kelola Pesanan (Seller)</a>
<?php elseif ($order['status_order'] === 'menunggu_pembayaran' && $bukti && $bukti['status_bukti'] === 'menunggu'): ?>
  <div class="panel peach" style="text-align:center"><b>Bukti pembayaran terkirim ✓</b><br><span class="muted" style="color:var(--teks)">Menunggu <?= verifikasiOlehAdmin() ? 'admin mencocokkan dengan uang masuk' : 'seller memeriksa' ?> dan menerima buktimu. Setelah itu kamu dapat kuitansi dan pesanan diproses.</span></div>
  <?php if (verifikasiOlehAdmin()): ?><a class="btn wa penuh" href="<?= e(waAdmin('Halo ' . admin()['nama'] . ', saya sudah kirim bukti pembayaran order ' . $order['id_order'] . ' (' . $order['judul'] . ', ' . rupiah($order['total_harga']) . '). Mohon dicek ya, terima kasih!')) ?>" target="_blank" rel="noopener"><?= ikonWa() ?> Kabari Admin via WhatsApp</a><?php endif; ?>
  <a class="bukti-mini" href="<?= base_url('/bukti/' . $bukti['id_bukti']) ?>" target="_blank" rel="noopener"><img src="<?= base_url('/bukti/' . $bukti['id_bukti']) ?>" alt="Bukti pembayaran yang dikirim"></a>
<?php elseif ($order['status_order'] === 'menunggu_pembayaran' && $order['id_akun_buyer'] === $saya): ?>
  <?php if ($bukti && $bukti['status_bukti'] === 'ditolak'): ?><div class="alert">Bukti pembayaran ditolak seller: “<?= e($bukti['alasan_tolak']) ?>”</div>
  <a class="btn penuh" href="<?= base_url('/pembayaran/' . $order['id_order'] . '/bukti') ?>">Kirim Ulang Bukti</a>
  <?php else: ?><a class="btn penuh" href="<?= base_url('/pembayaran/' . $order['id_order']) ?>">Bayar Sekarang</a><?php endif; ?>
<?php elseif ($order['status_order'] === 'selesai' && $order['id_akun_buyer'] === $saya): ?>
  <?php if ($sudah_ulas): ?><div class="btn abu penuh">Sudah diulas ✓</div><?php else: ?><a class="btn penuh" href="<?= base_url('/ulasan/' . $order['id_order']) ?>">Beri Ulasan</a><?php endif; ?>
<?php else: ?><div class="btn abu penuh">Beri Ulasan</div><p class="muted" style="text-align:center">Aktif saat pesanan selesai</p><?php endif; ?>
</div>
