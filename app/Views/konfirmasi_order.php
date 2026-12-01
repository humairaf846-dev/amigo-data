<?php $back = '/pesan/' . $r['id_postingan']; $judulHalaman = 'Konfirmasi Order'; $lebar = 'sempit'; ?>
<div class="lembar polos">
<div class="panel"><div style="display:flex;align-items:center;gap:14px;margin-bottom:8px"><?= thumb($p, '') ?><div><b style="font-size:17px"><?= e($p['judul']) ?></b><br><span class="muted">Seller: <?= e($p['nama_pengguna']) ?></span></div></div>
<div class="rincian">
  <div class="baris"><span>Jumlah</span><b><?= (int)$r['jumlah'] ?></b></div>
  <div class="baris"><span>Harga item</span><b><?= rupiah($r['harga_item']) ?></b></div>
  <div class="baris"><span>Biaya layanan</span><b><?= rupiah($r['biaya_layanan']) ?></b></div>
  <div class="baris"><span>Lokasi antar</span><b><?= e($r['lokasi_antar']) ?></b></div>
  <?php if ($r['catatan']): ?><div class="baris"><span>Catatan</span><b><?= e($r['catatan']) ?></b></div><?php endif; ?>
  <div class="baris total"><span>Total Harga</span><b><?= rupiah($r['total_harga']) ?></b></div></div></div>
<form method="post" action="<?= base_url('/konfirmasi') ?>"><?= csrf_field() ?>
  <button class="btn lilac penuh" name="aksi" value="simpan">Konfirmasi</button>
  <button class="btn penuh" name="aksi" value="bayar">Bayar Sekarang</button></form>
<p class="muted" style="text-align:center;margin-top:14px">Order dibuat dengan status Menunggu Pembayaran</p>
</div>
