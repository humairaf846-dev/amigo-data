<h1 class="judul" style="margin-bottom:14px">Chat</h1>
<a class="baris-kartu admin-wa" href="<?= e(waAdmin('Halo ' . admin()['nama'] . ', saya ' . ($nama ?? '') . ' (' . ($email ?? '') . '). Saya mau tanya: ')) ?>" target="_blank" rel="noopener">
  <span class="avatar wa-bulat"><?= ikonWa() ?></span>
  <div class="isi"><b><?= e(admin()['nama']) ?></b><span class="muted">WhatsApp · <span style="white-space:nowrap"><?= e(waAdminTampil()) ?></span></span><br><span>Tanya pembayaran, pesanan, atau kendala akun</span></div>
  <div class="label-kanan"><span class="chip">Chat via WA</span></div></a>
<h2 style="margin:20px 0 12px;font-size:16px">Percakapan dengan buyer / seller</h2>
<div class="daftar dua-kol"><?php foreach ($daftar as $r): ?>
<a class="baris-kartu" href="<?= base_url('/ruang/' . $r['id_ruang_chat']) ?>"><?= avatar($r['nama_lawan']) ?>
  <div class="isi"><b><?= e($r['nama_lawan']) ?></b><span class="muted"><?= e($r['judul']) ?></span><br><span><?= e(mb_strimwidth($r['pesan_terakhir'] ?? 'Belum ada pesan', 0, 46, '…')) ?></span></div></a>
<?php endforeach; ?></div>
<?php if (!$daftar): ?><div class="kosong">Belum ada percakapan. Buka sebuah postingan lalu tekan Chat.</div><?php endif; ?>
