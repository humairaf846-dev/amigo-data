<?php $back = '/chat'; $lawan = $saya === $ruang['id_buyer'] ? $ruang['nama_seller'] : $ruang['nama_buyer']; $peranLawan = $saya === $ruang['id_buyer'] ? 'Seller' : 'Buyer';
$judulHalaman = $lawan; $lebar = 'sempit'; ?>
<div class="chat-box">
<p class="muted" style="margin:-8px 0 12px;text-align:center"><?= $peranLawan ?> · <a href="<?= e(waAdmin('Halo ' . admin()['nama'] . ', saya butuh bantuan soal ' . $p['judul'] . ' (' . $p['id_postingan'] . ').')) ?>" target="_blank" rel="noopener">Butuh bantuan? Chat Admin</a></p>
<a class="produk mint" href="<?= base_url('/postingan/' . $p['id_postingan']) ?>" style="text-decoration:none"><?= thumb($p) ?><div><b><?= e($p['judul']) ?></b><br><span class="harga"><?= rupiah($p['harga']) ?></span></div></a>
<div class="bubble-area"><?php foreach ($pesan as $m): $s = $m['id_pengirim'] === $saya; ?>
  <div class="bubble <?= $s ? 'saya' : '' ?>"><?= nl2br(e($m['isi_pesan'])) ?></div><div class="bubble-jam <?= $s ? 'saya' : '' ?>"><?= e(date('H:i', strtotime($m['waktu_kirim']))) ?><?= $s ? ' · ' . e($m['status_pesan']) : '' ?></div>
<?php endforeach; if (!$pesan): ?><div class="kosong">Mulai percakapan dengan <?= e($lawan) ?>.</div><?php endif; ?></div>
<?php if ($p['jenis_postingan'] === 'tawaran' && $saya === $ruang['id_buyer'] && $p['status_postingan'] === 'aktif'): ?><a class="btn lilac penuh" style="margin:0 0 10px" href="<?= base_url('/pesan/' . $p['id_postingan']) ?>">Lanjut Pesan</a><?php endif; ?>
<form class="kirim" method="post" action="<?= base_url('/chat/' . $ruang['id_ruang_chat'] . '/kirim') ?>"><?= csrf_field() ?><input name="isi_pesan" placeholder="Ketik pesan..." autocomplete="off" required aria-label="Pesan"><button aria-label="Kirim">→</button></form>
</div>
