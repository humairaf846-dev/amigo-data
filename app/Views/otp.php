<?php $back = '/login'; $judulHalaman = ''; $lebar = 'sempit'; ?>
<div class="lembar polos" style="margin-top:6px">
<h1 class="judul">Verifikasi OTP</h1>
<p class="sapaan">Masukkan 6 digit kode yang kami kirim ke email UB kamu.<br><b><?= e($email) ?></b></p>
<form method="post" action="<?= base_url('/otp') ?>" id="fotp"><?= csrf_field() ?>
  <div class="otp"><?php for ($i = 0; $i < 6; $i++): ?><input inputmode="numeric" maxlength="1" pattern="[0-9]" aria-label="Digit <?= $i + 1 ?>" <?= $i === 0 ? 'autofocus autocomplete="one-time-code"' : '' ?>><?php endfor; ?></div>
  <input type="hidden" name="kode_otp" id="kode">
  <p class="muted" style="text-align:center">Kode berlaku selama 5 menit</p>
  <button class="btn penuh" data-memuat="Memverifikasi…">Verifikasi</button>
</form>
<form method="post" action="<?= base_url('/otp/kirim-ulang') ?>"><?= csrf_field() ?><button class="btn putih penuh" data-memuat="Mengirim ulang…">Kirim ulang kode</button></form>
</div>
<script>
(function(){var k=[].slice.call(document.querySelectorAll('.otp input')),h=document.getElementById('kode');
function gabung(){h.value=k.map(function(i){return i.value}).join('')}
k.forEach(function(el,i){el.addEventListener('input',function(){el.value=el.value.replace(/\D/g,'').slice(-1);if(el.value&&k[i+1])k[i+1].focus();gabung()});
el.addEventListener('keydown',function(e){if(e.key==='Backspace'&&!el.value&&k[i-1]){k[i-1].focus()}});
el.addEventListener('paste',function(e){var t=(e.clipboardData.getData('text')||'').replace(/\D/g,'').slice(0,6);if(!t)return;e.preventDefault();t.split('').forEach(function(c,j){if(k[j])k[j].value=c});(k[Math.min(t.length,5)]).focus();gabung()})});
document.getElementById('fotp').addEventListener('submit',gabung)})();
</script>
