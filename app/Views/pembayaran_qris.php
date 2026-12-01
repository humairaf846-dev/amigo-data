<?php $back = '/order/' . $o['id_order']; $judulHalaman = 'Pembayaran'; $lebar = 'sempit'; ?>
<div class="lembar polos">
<div class="panel qris">
  <span class="muted">Total yang harus dibayar</span><div class="total"><?= rupiah($pb['total_bayar']) ?></div>
  <span class="muted">Order <?= e($o['id_order']) ?> · <?= e($o['judul']) ?></span>
  <?php if ($info): ?>
    <div class="bayar-ke"><b>Bayar ke <?= e($penerima) ?></b>
      <?php if ($qris_dinamis): ?>
        <div class="qr-dinamis" id="qrDinamis" data-qris="<?= e($qris_dinamis) ?>" role="img" aria-label="QRIS berisi nominal <?= rupiah($pb['total_bayar']) ?>"></div>
        <span class="chip">Nominal <?= rupiah($pb['total_bayar']) ?> sudah ada di QR</span>
        <span class="muted">Scan dengan aplikasi bank / e-wallet, lalu tinggal bayar.<br>a.n. <?= e(Qris::namaMerchant($qris_dinamis)) ?></span>
        <?php if ($info['gambar_qris']): ?><details class="qr-asli"><summary>QR tidak bisa di-scan? Pakai QRIS asli</summary>
          <a href="<?= e(base_url($info['gambar_qris'])) ?>" target="_blank" rel="noopener" class="qris-seller"><img src="<?= e(base_url($info['gambar_qris'])) ?>" alt="QRIS asli <?= e($penerima) ?>"></a>
          <span class="muted">Dengan QR ini, ketik nominal <b><?= rupiah($pb['total_bayar']) ?></b> sendiri.</span></details><?php endif; ?>
      <?php elseif ($info['gambar_qris']): ?><a href="<?= e(base_url($info['gambar_qris'])) ?>" target="_blank" rel="noopener" class="qris-seller" title="Buka ukuran penuh"><img src="<?= e(base_url($info['gambar_qris'])) ?>" alt="QRIS milik <?= e($o['nama_seller']) ?>"></a><span class="muted">Scan QRIS di atas, lalu <b>ketik nominal <?= rupiah($pb['total_bayar']) ?></b></span><?php endif; ?>
      <?php if ($info['keterangan']): ?><div class="rekening"><?= nl2br(e($info['keterangan'])) ?></div><?php endif; ?>
    </div>
  <?php else: ?>
    <div class="alert" style="text-align:left">Seller belum mengatur QRIS / nomor rekening. Tanyakan cara pembayarannya lewat Chat dulu ya.</div>
    <a class="btn lilac penuh" href="<?= base_url('/chat/' . $o['id_postingan']) ?>">Chat Seller</a>
  <?php endif; ?>
</div>
<ol class="langkah">
  <li><?= $qris_dinamis ? 'Scan QR di atas, nominal <b>' . rupiah($pb['total_bayar']) . '</b> sudah terisi otomatis.' : 'Bayar <b>tepat ' . rupiah($pb['total_bayar']) . '</b> ke QRIS / rekening di atas.' ?></li>
  <li>Simpan screenshot / foto bukti transfernya.</li>
  <li>Tekan tombol di bawah untuk mengirim bukti ke seller.</li>
</ol>
<?php if ($bukti && $bukti['status_bukti'] === 'ditolak'): ?><div class="alert">Bukti sebelumnya ditolak seller: “<?= e($bukti['alasan_tolak']) ?>”</div><?php endif; ?>
<a class="btn penuh" href="<?= base_url('/pembayaran/' . $o['id_order'] . '/bukti') ?>">Saya Sudah Bayar – Kirim Bukti</a>
<p class="muted" style="text-align:center">Pesanan diproses setelah bukti pembayaranmu diperiksa dan diterima.</p>
<a class="btn wa penuh" href="<?= e(waAdmin('Halo ' . admin()['nama'] . ', saya mau tanya soal pembayaran order ' . $o['id_order'] . ' (' . $o['judul'] . ', ' . rupiah($pb['total_bayar']) . ').')) ?>" target="_blank" rel="noopener"><?= ikonWa() ?> Ada kendala? Chat Admin via WhatsApp</a>
</div>
<?php if ($qris_dinamis): ?>
<script src="<?= base_url('assets/js/qrcode.js') ?>"></script>
<script>
// Gambar QRIS dinamis (berisi nominal) sebagai SVG. Bila gagal, buka QRIS asli seller.
(function () {
  var el = document.getElementById('qrDinamis');
  try { var qr = qrcode(0, 'M'); qr.addData(el.dataset.qris); qr.make(); el.innerHTML = qr.createSvgTag({ cellSize: 6, margin: 2, scalable: true }); }
  catch (e) { el.remove(); var d = document.querySelector('.qr-asli'); if (d) d.open = true; }
})();
</script>
<?php endif; ?>
