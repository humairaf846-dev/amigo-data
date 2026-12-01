<?php $back = '/order/' . $o['id_order']; $judulHalaman = 'Kuitansi Pembayaran'; $lebar = 'sempit';
$noKuitansi = 'AMG-' . date('Ymd', strtotime($pb['waktu_bayar'] ?? 'now')) . '-' . $o['id_order']; ?>
<div class="lembar polos kuitansi" id="kuitansi">
  <div class="kuitansi-kepala"><img src="<?= base_url('assets/img/ikon-192.png') ?>" alt="" width="56" height="56"><div><b style="font-size:22px">amigo</b><br><span class="muted">Kuitansi Pembayaran</span></div><span class="cap-lunas">LUNAS</span></div>
  <div class="rincian">
    <div class="baris"><span>No. kuitansi</span><b><?= e($noKuitansi) ?></b></div>
    <div class="baris"><span>Order</span><b><?= e($o['id_order']) ?></b></div>
    <div class="baris"><span>Barang / jasa</span><b><?= e($o['judul']) ?> × <?= (int)$o['jumlah'] ?></b></div>
    <div class="baris"><span>Buyer</span><b><?= e($o['nama_buyer']) ?></b></div>
    <div class="baris"><span>Seller</span><b><?= e($o['nama_seller']) ?></b></div>
    <div class="baris"><span>Harga item</span><b><?= rupiah($o['harga_item']) ?></b></div>
    <div class="baris"><span>Biaya layanan</span><b><?= rupiah($o['biaya_layanan']) ?></b></div>
    <div class="baris"><span>Metode</span><b>QRIS · <?= e($penerima) ?></b></div>
    <div class="baris"><span>Dibayar & diverifikasi</span><b><?= waktu($pb['waktu_bayar']) ?></b></div>
    <div class="baris"><span>Diverifikasi oleh</span><b><?= e($diverifikasi) ?></b></div>
    <div class="baris total"><span>Total dibayar</span><b><?= rupiah($pb['total_bayar']) ?></b></div>
  </div>
  <p class="muted" style="text-align:center;margin:16px 0 0">Kuitansi ini sah sebagai bukti pembayaran di AMIGO.<br>Simpan / screenshot untuk arsipmu.</p>
</div>
<div class="tanpa-cetak">
  <button type="button" class="btn penuh" onclick="window.print()">Simpan / Cetak Kuitansi (PDF)</button>
  <a class="btn putih penuh" href="<?= base_url('/order/' . $o['id_order']) ?>">Kembali ke Status Order</a>
</div>
