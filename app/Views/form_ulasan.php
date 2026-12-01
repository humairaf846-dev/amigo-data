<?php $back = '/order/' . $o['id_order']; $judulHalaman = 'Beri Ulasan'; $lebar = 'sempit'; ?>
<form class="lembar polos" method="post" action="<?= base_url('/ulasan/' . $o['id_order']) ?>"><?= csrf_field() ?>
  <div class="produk lilac"><?= thumb($o) ?><div><b><?= e($o['judul']) ?></b><br><span class="muted" style="color:var(--teks)">Seller: <?= e($o['nama_seller']) ?></span></div></div>
  <?php if (!empty($error)): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
  <h2 style="text-align:center;margin-top:26px">Bagaimana pesananmu?</h2>
  <div class="bintang-pilih"><?php for ($i = 5; $i >= 1; $i--): ?><input type="radio" id="r<?= $i ?>" name="rating" value="<?= $i ?>"><label for="r<?= $i ?>" title="<?= $i ?> bintang">★</label><?php endfor; ?></div>
  <p style="text-align:center;font-weight:800;color:var(--abu)" id="ket">Pilih 1 sampai 5 bintang</p>
  <label>Teks Ulasan</label><textarea name="teks_ulasan" placeholder="Tulis ulasan untuk seller..."><?= e($teks ?? '') ?></textarea>
  <button class="btn penuh" style="margin-top:26px">Kirim</button>
</form>
<script>document.querySelectorAll('.bintang-pilih input').forEach(function(r){r.addEventListener('change',function(){document.getElementById('ket').textContent=r.value+' dari 5'})})</script>
