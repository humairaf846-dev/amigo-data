<?php $back = '/home/buyer'; $lebar = 'sempit'; ?>
<form method="get" action="<?= base_url('/postingan') ?>" class="lembar polos" id="fk">
  <h2 style="margin:6px 0 14px">Kategori Utama</h2>
  <div class="kat-bulat" style="justify-content:flex-start;gap:32px"><?php foreach ($daftar as $i => $k): ?>
    <label><input type="radio" name="kategori" value="<?= e($k['id_kategori']) ?>" <?= $i === 0 ? 'checked' : '' ?>><span class="lingkar gbr"><?= gambarKategori($k['nama_kategori']) ?></span><?= e($k['nama_kategori']) ?></label><?php endforeach; ?></div>
  <h2 style="margin:26px 0 14px">Sub-Kategori</h2>
  <?php foreach ($daftar as $i => $k): ?><div class="chips subgrup" data-kat="<?= e($k['id_kategori']) ?>" <?= $i ? 'style="display:none"' : '' ?>>
    <?php foreach ($k['sub'] as $j => $s): ?><label class="chip polos" style="margin:0;cursor:pointer;font-size:14px;padding:8px 18px"><input type="radio" name="sub_<?= e($k['id_kategori']) ?>" value="<?= e($s['id_kategori']) ?>" <?= $j === 0 ? 'checked' : '' ?> style="display:none"><?= e($s['nama_kategori']) ?></label><?php endforeach; ?></div><?php endforeach; ?>
  <input type="hidden" name="sub" id="sub">
  <button class="btn penuh" style="margin-top:34px">Lihat Postingan</button>
</form>
<style>.chip.polos:has(input:checked){background:var(--mint)}</style>
<script>
(function(){var f=document.getElementById('fk');
function sinkron(){var kat=f.querySelector('input[name=kategori]:checked').value;
f.querySelectorAll('.subgrup').forEach(function(g){g.style.display=g.dataset.kat===kat?'flex':'none'});
var pilih=f.querySelector('input[name=sub_'+kat+']:checked');document.getElementById('sub').value=pilih?pilih.value:''}
f.addEventListener('change',sinkron);f.addEventListener('submit',function(){sinkron();f.querySelectorAll('input[name^=sub_]').forEach(function(i){i.disabled=true})});sinkron()})();
</script>
