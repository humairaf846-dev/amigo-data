<?php $ubah = !empty($ubah); $p = $p ?: []; $v = fn($k) => e($p[$k] ?? ''); $back = $ubah ? '/saya' : '/home/' . (SesiLogin::cari($_SESSION['id_sesi'])['role_aktif'] ?? 'buyer'); $judulHalaman = $ubah ? 'Ubah Postingan' : 'Buat Postingan'; $lebar = 'sempit';
$peran = SesiLogin::cari($_SESSION['id_sesi'])['role_aktif'] ?? 'buyer'; ?>
<form class="lembar polos" method="post" enctype="multipart/form-data" action="<?= base_url($ubah ? '/postingan/' . $p['id_postingan'] . '/ubah' : '/postingan') ?>" novalidate><?= csrf_field() ?>
  <?php foreach ($errors ?? [] as $er): ?><div class="alert"><?= e($er) ?></div><?php endforeach; ?>
  <?php if (!$ubah): ?><p class="muted" style="margin:0 0 10px"><?= $peran === 'seller' ? 'Kamu membuat postingan tawaran sebagai Seller.' : 'Kamu membuat postingan request sebagai Buyer.' ?></p><?php endif; ?>
  <label class="unggah" id="u"><?php if ($ubah && !empty($p['foto_produk'])): ?><img src="<?= e(base_url($p['foto_produk'])) ?>" alt="" onerror="this.remove()"><span class="chip preloved" style="position:relative;margin-top:auto;margin-bottom:12px;margin-left:auto;margin-right:12px;z-index:2">Ganti Foto</span><?php else: ?><span class="plus">+</span>Unggah foto produk<?php endif; ?>
    <input type="file" name="foto_produk" accept="image/*" id="foto"></label>
  <label>Judul</label><input name="judul" maxlength="100" value="<?= $v('judul') ?>" placeholder="Contoh: Buku Basis Data">
  <label>Lokasi</label><input name="lokasi" value="<?= $v('lokasi') ?>" placeholder="Contoh: Perpustakaan Pusat UB">
  <div class="dua"><div><label><?= $peran === 'buyer' && !$ubah ? 'Budget (Rp)' : 'Harga (Rp)' ?></label><input type="number" name="harga" min="1" value="<?= $v('harga') ?>" placeholder="Rp 0"></div>
  <div><label>Fakultas</label><input name="fakultas" value="<?= $v('fakultas') ?>" placeholder="Contoh: FILKOM"></div></div>
  <label>Deskripsi</label><textarea name="deskripsi" placeholder="Tulis deskripsi produk..."><?= $v('deskripsi') ?></textarea>
  <div class="dua"><div><label>Kategori</label><select name="id_kategori" id="kat"><option value="">Pilih kategori</option><?php foreach ($kategori as $k): ?><option value="<?= e($k['id_kategori']) ?>" <?= ($p['id_kategori'] ?? '') === $k['id_kategori'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option><?php endforeach; ?></select></div>
  <div><label>Sub-Kategori</label><select name="id_subkategori" id="sub"><option value="">Pilih sub</option><?php foreach ($kategori as $k) foreach ($k['sub'] as $s): ?><option value="<?= e($s['id_kategori']) ?>" data-induk="<?= e($k['id_kategori']) ?>" <?= ($p['id_subkategori'] ?? '') === $s['id_kategori'] ? 'selected' : '' ?>><?= e($s['nama_kategori']) ?></option><?php endforeach; ?></select></div></div>
  <button class="btn penuh" style="margin-top:26px"><?= $ubah ? 'Simpan' : 'Publikasikan' ?></button>
</form>
<script>
(function(){var kat=document.getElementById('kat'),sub=document.getElementById('sub');
function saring(){[].forEach.call(sub.options,function(o){if(!o.dataset.induk)return;var ok=!kat.value||o.dataset.induk===kat.value;o.hidden=!ok;o.disabled=!ok;if(!ok&&o.selected)sub.value=''})}
kat.addEventListener('change',saring);saring();
document.getElementById('foto').addEventListener('change',function(e){var f=e.target.files[0];if(!f)return;var u=document.getElementById('u');var i=u.querySelector('img')||u.insertBefore(document.createElement('img'),u.firstChild);i.src=URL.createObjectURL(f)})})();
</script>
