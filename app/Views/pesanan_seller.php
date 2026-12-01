<?php $back = '/seller/pesanan'; $judulHalaman = 'Kelola Pesanan'; $lebar = 'sempit';
$label = ['menunggu_pembayaran' => 'Menunggu Pembayaran', 'diproses' => 'Diproses', 'diserahkan_ke_kurir' => 'Diserahkan ke Kurir', 'transit' => 'Transit', 'sedang_dikirim' => 'Sedang Dikirim', 'selesai' => 'Selesai'];
$belumBayar = $o['status_order'] === 'menunggu_pembayaran';
$cek = $belumBayar && $bukti && $bukti['status_bukti'] === 'menunggu' && empty($oleh_admin);
$tungguAdmin = $belumBayar && $bukti && $bukti['status_bukti'] === 'menunggu' && !empty($oleh_admin); ?>
<div class="lembar polos">
<div class="panel"><div style="display:flex;align-items:center;gap:14px;margin-bottom:8px"><?= thumb($o) ?><div><b style="font-size:17px"><?= e($o['judul']) ?></b><br><span class="muted">Buyer: <?= e($o['nama_buyer']) ?> · Order <?= e($o['id_order']) ?></span></div></div>
<div class="rincian">
  <div class="baris"><span>Jumlah</span><b><?= (int)$o['jumlah'] ?></b></div>
  <div class="baris"><span>Lokasi antar</span><b><?= e($o['lokasi_antar']) ?></b></div>
  <?php if ($o['catatan']): ?><div class="baris"><span>Catatan</span><b><?= e($o['catatan']) ?></b></div><?php endif; ?>
  <div class="baris"><span>Dipesan</span><b><?= waktu($o['waktu_dibuat']) ?></b></div>
  <div class="baris total"><span>Total</span><b><?= rupiah($o['total_harga']) ?></b></div></div></div>

<h2 style="margin:24px 0 12px">Bukti Pembayaran</h2>
<?php if (!$bukti): ?>
  <div class="panel kosong" style="padding:24px">Buyer belum mengirim bukti pembayaran.</div>
<?php else: ?>
  <div class="panel bukti-panel">
    <a href="<?= base_url('/bukti/' . $bukti['id_bukti']) ?>" target="_blank" rel="noopener" class="bukti-gambar" title="Buka ukuran penuh"><img src="<?= base_url('/bukti/' . $bukti['id_bukti']) ?>" alt="Bukti pembayaran dari <?= e($o['nama_buyer']) ?>"></a>
    <div class="rincian">
      <div class="baris"><span>Dikirim</span><b><?= waktu($bukti['waktu_kirim']) ?></b></div>
      <?php if ($bukti['catatan_buyer']): ?><div class="baris"><span>Catatan buyer</span><b><?= e($bukti['catatan_buyer']) ?></b></div><?php endif; ?>
      <div class="baris"><span>Status</span><b><?= ['menunggu' => 'Menunggu dicek', 'diterima' => 'Diterima ✓', 'ditolak' => 'Ditolak'][$bukti['status_bukti']] ?></b></div>
      <?php if ($bukti['status_bukti'] === 'ditolak'): ?><div class="baris"><span>Alasan</span><b><?= e($bukti['alasan_tolak']) ?></b></div><?php endif; ?>
    </div>
    <p class="muted" style="margin:8px 0 0">Klik gambar untuk melihat ukuran penuh. Cocokkan nominal <b><?= rupiah($o['total_harga']) ?></b> dengan bukti.</p>
  </div>
<?php endif; ?>

<?php if ($cek): ?>
  <form method="post" action="<?= base_url('/seller/pesanan/' . $o['id_order'] . '/terima') ?>"><?= csrf_field() ?>
    <button class="btn penuh" data-memuat="Menyimpan…" onclick="return confirm('Terima bukti pembayaran ini? Pesanan akan masuk tahap Diproses.')">✓ Terima Bukti &amp; Proses Pesanan</button></form>
  <details class="tolak"><summary class="btn peach penuh">Tolak Bukti</summary>
    <form method="post" action="<?= base_url('/seller/pesanan/' . $o['id_order'] . '/tolak') ?>"><?= csrf_field() ?>
      <label for="alasan">Alasan penolakan</label>
      <textarea id="alasan" name="alasan" maxlength="255" required placeholder="Contoh: nominal tidak sesuai, gambar buram, dll."></textarea>
      <button class="btn peach penuh" data-memuat="Menyimpan…">Kirim Penolakan</button></form>
  </details>
<?php elseif ($tungguAdmin): ?>
  <div class="panel peach" style="text-align:center;margin-top:14px"><b>Menunggu verifikasi admin</b><br><span class="muted" style="color:var(--teks)">Pembayaran masuk ke QRIS <?= e(admin()['nama']) ?>. Admin mencocokkan bukti dengan uang masuk; setelah diterima, kamu bisa memproses pesanan.</span></div>
<?php elseif ($belumBayar): ?>
  <p class="muted" style="text-align:center;margin-top:14px"><?= $bukti && $bukti['status_bukti'] === 'ditolak' ? 'Menunggu buyer mengirim ulang bukti pembayaran.' : 'Pesanan diproses setelah buyer mengirim bukti dan kamu menerimanya.' ?></p>
<?php else: ?>
  <h2 style="margin:26px 0 0">Proses Pesanan</h2>
  <ul class="tl"><?php foreach ($timeline as $i => $st): $akhir = $i === count($timeline) - 1;
    $kls = $i < $indeks || ($akhir && $i === $indeks) ? 'sudah' : ($i === $indeks ? 'kini' : ''); ?>
    <li class="<?= $kls ?>"><b><?= e($label[$st]) ?></b><small><?= $kls === 'sudah' ? 'Selesai' : ($kls === 'kini' ? 'Sedang berlangsung' : 'Menunggu') ?></small></li><?php endforeach; ?></ul>
  <?php if ($o['status_order'] !== 'selesai'): $berikut = $timeline[$indeks + 1]; ?>
    <form method="post" action="<?= base_url('/seller/pesanan/' . $o['id_order'] . '/proses') ?>"><?= csrf_field() ?>
      <button class="btn lilac penuh" data-memuat="Memperbarui…">Lanjut ke: <?= e($label[$berikut]) ?> →</button></form>
  <?php else: ?><div class="alert ok">Pesanan selesai. Buyer sekarang bisa memberi ulasan.</div><?php endif; ?>
<?php endif; ?>
</div>
