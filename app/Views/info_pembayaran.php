<?php $back = '/profil'; $judulHalaman = 'Info Pembayaran'; $lebar = 'sempit'; $ada = !empty($info['gambar_qris']); ?>
<div class="lembar polos">
<?php if (adminQrisAktif()): ?><div class="alert ok" style="margin-bottom:14px">Saat ini semua pembayaran memakai QRIS <?= e(admin()['nama']) ?> (<?= e(Qris::namaMerchant(admin()['qris_payload'])) ?>). Info di bawah hanya cadangan dan belum ditampilkan ke buyer.</div><?php endif; ?>
<p class="sapaan" style="margin:4px 0 16px">Buyer melihat info ini di halaman pembayaran, lalu mengirim bukti transfer ke kamu.</p>
<?php if (!empty($error)): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="<?= base_url('/seller/pembayaran') ?>" enctype="multipart/form-data"><?= csrf_field() ?>
  <label>Gambar QRIS kamu <span class="muted">(dari DANA, GoPay, OVO, ShopeePay, atau bank)</span></label>
  <label class="unggah bukti <?= $ada ? 'ada' : '' ?>" id="kotak"><?php if ($ada): ?><img src="<?= e(base_url($info['gambar_qris'])) ?>" alt="QRIS saat ini"><?php endif; ?>
    <span class="plus">+</span><span id="teks"><?= $ada ? 'Ganti gambar QRIS' : 'Pilih gambar QRIS' ?></span><small class="muted">JPG, PNG, atau WEBP · maks. 5 MB</small>
    <input type="file" name="qris" id="berkas" accept="image/jpeg,image/png,image/webp"></label>
  <input type="hidden" name="qris_payload" id="payload">
  <div class="status-qr" id="statusQr"><?php if (!empty($info['qris_payload'])): ?><span class="chip">QRIS dinamis aktif ✓</span> <?= e(Qris::namaMerchant($info['qris_payload'])) ?> · nominal pesanan otomatis masuk ke QR<?php elseif ($ada): ?><span class="chip polos">QR statis</span> buyer mengetik nominal sendiri<?php endif; ?></div>
  <?php if ($ada): ?><label style="display:flex;align-items:center;gap:8px;font-weight:700;margin-top:10px"><input type="checkbox" name="hapus_qris" value="1" style="width:20px;min-height:20px"> Hapus gambar QRIS</label><?php endif; ?>
  <label for="keterangan">Nomor rekening / e-wallet <span class="muted">(opsional bila sudah ada QRIS)</span></label>
  <textarea id="keterangan" name="keterangan" maxlength="255" placeholder="Contoh: DANA 0812-3456-7890 a.n. Adinda Hiyat&#10;BRI 1234-5678-9012 a.n. Adinda Hiyat"><?= e($info['keterangan'] ?? '') ?></textarea>
  <button class="btn penuh" data-memuat="Menyimpan…">Simpan Info Pembayaran</button>
</form>
<p class="muted" style="text-align:center;margin-top:14px">Info ini hanya terlihat oleh buyer yang memesan barangmu.</p>
</div>
<script src="<?= base_url('assets/js/jsQR.js') ?>"></script>
<script>
// Pratinjau + baca isi QR di browser. Bila QRIS standar, teksnya dikirim supaya nominal bisa dimasukkan otomatis.
(function () {
  var berkas = document.getElementById('berkas'), payload = document.getElementById('payload'), status = document.getElementById('statusQr');
  function tulis(html) { status.innerHTML = html; }
  // Urai format QRIS (TAG 2 digit + PANJANG 2 digit + NILAI); null bila rusak
  function urai(s) {
    var t = {}, i = 0;
    while (i < s.length) {
      var k = s.substr(i, 2), n = s.substr(i + 2, 2);
      if (!/^\d\d$/.test(k) || !/^\d\d$/.test(n) || i + 4 + (+n) > s.length) return null;
      t[k] = s.substr(i + 4, +n); i += 4 + (+n);
    }
    return t;
  }
  function baca(img) {
    var skala = Math.min(1, 1200 / Math.max(img.naturalWidth, img.naturalHeight));
    var c = document.createElement('canvas'); c.width = Math.round(img.naturalWidth * skala); c.height = Math.round(img.naturalHeight * skala);
    var ctx = c.getContext('2d'); ctx.drawImage(img, 0, 0, c.width, c.height);
    var hasil = window.jsQR ? jsQR(ctx.getImageData(0, 0, c.width, c.height).data, c.width, c.height) : null;
    var teks = hasil ? hasil.data.trim() : '';
    payload.value = teks;
    if (!teks) return tulis('<span class="chip merah">QR tidak terbaca</span> coba screenshot QRIS yang lebih jelas, atau buyer mengetik nominal sendiri');
    var tag = urai(teks);
    var m = tag && tag['00'] === '01' && tag['58'] === 'ID' && tag['59'] && /6304[0-9A-F]{4}$/i.test(teks);
    var nama = m ? tag['59'].replace(/[<>&"']/g, '') : '';
    tulis(m ? '<span class="chip">QRIS terbaca ✓</span> ' + nama + ' · nominal pesanan akan otomatis masuk ke QR'
            : '<span class="chip polos">Bukan QRIS standar</span> buyer akan mengetik nominal sendiri');
  }
  berkas.addEventListener('change', function () {
    var k = document.getElementById('kotak'), f = this.files[0], lama = k.querySelector('img');
    payload.value = ''; if (!f) return; if (lama) lama.remove();
    var img = document.createElement('img'); img.alt = 'Pratinjau QRIS';
    img.onload = function () { try { baca(img); } catch (e) { tulis('<span class="chip merah">QR tidak terbaca</span>'); } };
    img.src = URL.createObjectURL(f);
    k.insertBefore(img, k.firstChild); k.classList.add('ada'); document.getElementById('teks').textContent = f.name;
    tulis('Membaca QR…');
  });
})();
</script>
