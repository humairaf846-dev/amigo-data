<?php $back = '/pembayaran/' . $o['id_order']; $judulHalaman = 'Kirim Bukti Pembayaran'; $lebar = 'sempit'; ?>
<div class="lembar polos">
<div class="produk lilac"><?= thumb($o) ?><div><b><?= e($o['judul']) ?></b><br><span class="muted" style="color:var(--teks)">Seller: <?= e($o['nama_seller']) ?> · Order <?= e($o['id_order']) ?></span></div></div>
<div class="panel" style="display:flex;justify-content:space-between;align-items:center;margin-top:12px"><span class="muted" style="font-size:15px">Total yang dibayar</span><b class="harga" style="font-size:22px"><?= rupiah($o['total_harga']) ?></b></div>

<?php if (!empty($ditolak)): ?><div class="alert">Bukti sebelumnya ditolak seller: “<?= e($ditolak['alasan_tolak']) ?>”. Kirim bukti yang benar ya.</div><?php endif; ?>
<?php if (!empty($error)): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

<form method="post" action="<?= base_url('/pembayaran/' . $o['id_order'] . '/bukti') ?>" enctype="multipart/form-data"><?= csrf_field() ?>
  <label style="margin-top:20px">Foto / screenshot bukti transfer</label>
  <label class="unggah bukti" id="kotak"><span class="plus">+</span><span id="teks">Pilih gambar bukti pembayaran</span><small class="muted">JPG, PNG, atau WEBP · maks. 5 MB</small>
    <input type="file" name="bukti" id="berkas" accept="image/jpeg,image/png,image/webp" required></label>
  <label for="catatan">Catatan untuk seller <span class="muted">(opsional)</span></label>
  <textarea id="catatan" name="catatan" maxlength="255" placeholder="Contoh: transfer dari DANA a.n. Udin, jam 10.15"><?= e($catatan ?? '') ?></textarea>
  <button class="btn penuh" data-memuat="Mengirim bukti…">Kirim Bukti ke Seller</button>
</form>
<p class="muted" style="text-align:center;margin-top:14px">Pesanan akan diproses setelah seller memeriksa dan menerima bukti pembayaranmu.</p>
</div>
<script>
// Pratinjau gambar yang dipilih sebelum dikirim
document.getElementById('berkas').addEventListener('change', function () {
  var k = document.getElementById('kotak'), f = this.files[0], lama = k.querySelector('img');
  if (lama) lama.remove();
  if (!f) return;
  var img = document.createElement('img'); img.alt = 'Pratinjau bukti'; img.src = URL.createObjectURL(f);
  k.insertBefore(img, k.firstChild); k.classList.add('ada');
  document.getElementById('teks').textContent = f.name;
});
</script>
