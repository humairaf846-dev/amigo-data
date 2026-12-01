<?php $lebar = 'sempit'; ?>
<h1 class="judul" style="margin-top:20px">Mau masuk sebagai apa?</h1>
<p class="sapaan" style="margin-bottom:26px">Satu akun, dua peran. Pilih sesuai kebutuhanmu.</p>
<form method="post" action="<?= base_url('/role') ?>"><?= csrf_field() ?><div class="dua-peran">
<button class="rolebox s" name="role" value="seller"><span class="atas"><span class="ikon gbr"><img src="<?= base_url('assets/img/role-seller.png') ?>" alt=""></span><span><small>Masuk sebagai</small><b>Seller</b></span></span><p>Posting tawaran jastip &amp; preloved, lihat request dari pembeli.</p></button>
<button class="rolebox b" name="role" value="buyer"><span class="atas"><span class="ikon gbr"><img src="<?= base_url('assets/img/role-buyer.png') ?>" alt=""></span><span><small>Masuk sebagai</small><b>Buyer</b></span></span><p>Cari barang atau jasa titip, buat request ke seller.</p></button>
</div></form>
<p class="muted" style="text-align:center;margin-top:20px">Ingin ganti role? Kamu bisa kembali ke halaman ini dari menu Profil.</p>
