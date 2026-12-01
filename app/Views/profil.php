<?php $lebar = 'sempit'; ?>
<h1 class="pagehead" style="justify-content:center;font-size:19px;margin:0 0 12px">Profil</h1>
<div style="text-align:center"><?= avatar($akun['nama_pengguna'], 'besar') ?><h2 style="margin-top:12px;font-size:24px"><?= e($akun['nama_pengguna']) ?></h2><p class="muted"><?= e($akun['email_ub']) ?></p></div>
<div class="panel mint" style="display:flex;align-items:center;justify-content:space-between;margin:18px 0 4px;border-radius:28px"><div><span class="muted" style="font-size:12px">Role aktif</span><br><b style="font-size:20px"><?= e($role ? ucfirst($role) : 'Belum dipilih') ?></b></div><span class="chip">Aktif</span></div>
<?php // Menu mengikuti role aktif: seller melihat menu penjualan, buyer hanya menu pembelian ?>
<?php if ($role === 'seller'): ?>
<a class="menu" href="<?= base_url('/saya') ?>"><span class="titik" style="background:var(--peach-l)"></span>Postingan Saya<span class="panah">›</span></a>
<?php if (!empty($admin)): ?><a class="menu" href="<?= base_url('/admin/pembayaran') ?>"><span class="titik" style="background:var(--kuning)"></span>Verifikasi Pembayaran (Admin)<?php if (!empty($admin_cek)): ?> <span class="angka"><?= (int)$admin_cek ?></span><?php endif; ?><span class="panah">›</span></a><?php endif; ?>
<a class="menu" href="<?= base_url('/seller/pesanan') ?>"><span class="titik" style="background:var(--peach)"></span>Pesanan Masuk<?php if (!empty($perlu_cek)): ?> <span class="angka"><?= (int)$perlu_cek ?></span><?php endif; ?><span class="panah">›</span></a>
<a class="menu" href="<?= base_url('/seller/pembayaran') ?>"><span class="titik" style="background:var(--mint)"></span>Info Pembayaran (QRIS)<span class="panah">›</span></a>
<a class="menu" href="<?= base_url('/riwayat') ?>"><span class="titik" style="background:var(--lilac-l)"></span>Riwayat Penjualan<span class="panah">›</span></a>
<a class="menu" href="<?= base_url('/seller/' . $akun['id_akun']) ?>"><span class="titik" style="background:#fff"></span>Profil Seller &amp; Ulasan Saya<span class="panah">›</span></a>
<a class="menu" href="<?= base_url('/bookmark') ?>"><span class="titik" style="background:var(--mint-l)"></span>Bookmark<span class="panah">›</span></a>
<?php elseif ($role === 'buyer'): ?>
<a class="menu" href="<?= base_url('/saya') ?>"><span class="titik" style="background:var(--peach-l)"></span>Postingan Saya<span class="panah">›</span></a>
<a class="menu" href="<?= base_url('/riwayat') ?>"><span class="titik" style="background:var(--lilac-l)"></span>Riwayat Pembelian<span class="panah">›</span></a>
<a class="menu" href="<?= base_url('/bookmark') ?>"><span class="titik" style="background:var(--mint-l)"></span>Bookmark<span class="panah">›</span></a>
<?php endif; ?>
<?php if (!$role): ?><a class="menu" href="<?= base_url('/role') ?>"><span class="titik" style="background:var(--kuning)"></span>Pilih Role<span class="panah">›</span></a><?php endif; ?>
<form method="post" action="<?= base_url('/logout') ?>"><?= csrf_field() ?><button class="btn peach penuh" style="margin-top:22px">Logout</button></form>
