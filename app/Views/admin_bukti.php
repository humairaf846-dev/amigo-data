<?php $back = '/admin/pembayaran'; $judulHalaman = 'Cek Bukti Pembayaran'; $lebar = 'sempit';
$cek = $bukti['status_bukti'] === 'menunggu' && $o['status_order'] === 'menunggu_pembayaran'; ?>
<div class="lembar polos">
<div class="panel"><div style="display:flex;align-items:center;gap:14px;margin-bottom:8px"><?= thumb($o) ?><div><b style="font-size:17px"><?= e($o['judul']) ?></b><br><span class="muted">Order <?= e($o['id_order']) ?></span></div></div>
<div class="rincian">
  <div class="baris"><span>Buyer</span><b><?= e($o['nama_buyer']) ?></b></div>
  <div class="baris"><span>Seller</span><b><?= e($o['nama_seller']) ?></b></div>
  <div class="baris"><span>Bukti dikirim</span><b><?= waktu($bukti['waktu_kirim']) ?></b></div>
  <?php if ($bukti['catatan_buyer']): ?><div class="baris"><span>Catatan buyer</span><b><?= e($bukti['catatan_buyer']) ?></b></div><?php endif; ?>
  <div class="baris total"><span>Harus masuk</span><b><?= rupiah($o['total_harga']) ?></b></div></div></div>

<h2 style="margin:22px 0 12px">Foto bukti dari buyer</h2>
<div class="panel bukti-panel"><a href="<?= base_url('/bukti/' . $bukti['id_bukti']) ?>" target="_blank" rel="noopener" class="bukti-gambar" title="Buka ukuran penuh"><img src="<?= base_url('/bukti/' . $bukti['id_bukti']) ?>" alt="Bukti pembayaran <?= e($o['id_order']) ?>"></a>
<p class="muted" style="margin:0">Klik gambar untuk ukuran penuh.</p></div>

<?php if ($cek): ?>
  <div class="panel mint" style="margin-top:16px"><b>Sebelum menerima, pastikan di aplikasi merchant:</b>
    <ol class="langkah" style="margin:8px 0 0">
      <li>Ada uang masuk sebesar <b><?= rupiah($o['total_harga']) ?></b></li>
      <li>Waktunya sekitar <b><?= waktu($bukti['waktu_kirim']) ?></b> atau sedikit sebelumnya</li>
      <li>Nama / nominal di foto bukti sama dengan transaksi tersebut</li>
    </ol></div>
  <form method="post" action="<?= base_url('/admin/pembayaran/' . $o['id_order'] . '/terima') ?>"><?= csrf_field() ?>
    <button class="btn penuh" data-memuat="Menyimpan…" onclick="return confirm('Uang <?= rupiah($o['total_harga']) ?> sudah masuk dan cocok? Pesanan akan diteruskan ke seller.')">✓ Uang Sudah Masuk – Terima</button></form>
  <details class="tolak"><summary class="btn peach penuh">Tolak Bukti</summary>
    <form method="post" action="<?= base_url('/admin/pembayaran/' . $o['id_order'] . '/tolak') ?>"><?= csrf_field() ?>
      <label for="alasan">Alasan penolakan</label>
      <textarea id="alasan" name="alasan" maxlength="255" required placeholder="Contoh: belum ada uang masuk, nominal kurang Rp 2.000, gambar buram"></textarea>
      <button class="btn peach penuh" data-memuat="Menyimpan…">Kirim Penolakan</button></form>
  </details>
<?php else: ?>
  <div class="alert <?= $bukti['status_bukti'] === 'diterima' ? 'ok' : '' ?>" style="margin-top:16px">
    <?= $bukti['status_bukti'] === 'diterima' ? 'Sudah diterima pada ' . waktu($bukti['waktu_diperiksa']) . '.' : ($bukti['status_bukti'] === 'ditolak' ? 'Ditolak: ' . e($bukti['alasan_tolak']) : 'Pesanan ini sudah tidak menunggu pembayaran.') ?></div>
  <?php if ($bukti['status_bukti'] === 'diterima'): ?><a class="btn lilac penuh" href="<?= base_url('/order/' . $o['id_order'] . '/kuitansi') ?>">Lihat Kuitansi</a><?php endif; ?>
<?php endif; ?>
</div>
