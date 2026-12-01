<?php $back = $role === 'seller' ? '/home/seller' : '/home/buyer'; $judulHalaman = 'Detail Postingan'; $req = $p['jenis_postingan'] === 'request'; $milik = $p['id_akun'] === $saya;
$aksiKepala = $milik ? '' : '<form method="post" action="' . base_url('/bookmark/' . $p['id_postingan']) . '">' . csrf_field() . '<button class="circle kuning" aria-label="Simpan ke bookmark" title="' . ($sudah_bookmark ? 'Sudah di bookmark' : 'Simpan ke bookmark') . '">' . ($sudah_bookmark ? '<svg viewBox="0 0 24 24" class="ikon-garis isi"><path d="M7 4h10a1 1 0 0 1 1 1v15l-6-4-6 4V5a1 1 0 0 1 1-1z"/></svg>' : '<svg viewBox="0 0 24 24" class="ikon-garis"><path d="M7 4h10a1 1 0 0 1 1 1v15l-6-4-6 4V5a1 1 0 0 1 1-1z"/></svg>') . '</button></form>'; ?>
<div class="detail">
  <div><div class="foto-detail"><?= thumb($p, 'penuh') ?></div></div>
  <div>
    <h1 class="judul" style="font-size:26px;margin-top:14px"><?= e($p['judul']) ?></h1>
    <div class="harga" style="font-size:26px"><?= $req ? 'Budget ' : '' ?><?= rupiah($p['harga']) ?></div>
    <div class="chips" style="margin:10px 0 14px"><span class="chip <?= e(strtolower($p['nama_kategori'])) ?>"><?= e($p['nama_kategori']) ?></span><span class="chip polos"><?= e($p['fakultas']) ?></span><span class="chip <?= $req ? 'request' : 'polos' ?>"><?= $req ? 'Request' : 'Tawaran' ?></span><?php if ($p['status_postingan'] !== 'aktif'): ?><span class="chip merah"><?= e(ucfirst($p['status_postingan'])) ?></span><?php endif; ?></div>
    <div class="panel"><?= nl2br(e($p['deskripsi'])) ?><div class="muted" style="margin-top:8px">Lokasi: <?= e($p['lokasi']) ?><br>Diposting <?= e(date('d M Y', strtotime($p['waktu_dibuat']))) ?> · <?= e($p['nama_subkategori']) ?></div></div>
    <a class="panel mint" href="<?= base_url('/seller/' . $p['id_akun']) ?>" style="display:flex;align-items:center;gap:12px;margin-top:14px;text-decoration:none"><?= avatar($p['nama_pengguna']) ?><div><b><?= e($p['nama_pengguna']) ?></b><br><span class="muted">★ <?= number_format((float)$profil['rata_rata_rating'], 1) ?> · <?= (int)$profil['jumlah_ulasan'] ?> ulasan</span></div></a>
    <?php if ($milik): ?>
      <p style="font-weight:800;margin:20px 0 0;font-size:14px">Khusus pemilik postingan</p>
      <div class="dua"><a class="btn kuning" href="<?= base_url('/postingan/' . $p['id_postingan'] . '/ubah') ?>">Ubah</a>
        <form method="post" action="<?= base_url('/postingan/' . $p['id_postingan'] . '/hapus') ?>" onsubmit="return confirm('Hapus postingan ini?')"><?= csrf_field() ?><button class="btn peach penuh">Hapus</button></form></div>
    <?php elseif ($p['status_postingan'] === 'aktif'): ?>
      <a class="btn lilac penuh" href="<?= base_url('/chat/' . $p['id_postingan']) ?>"><?= $req ? 'Chat Pembeli' : 'Chat' ?></a>
      <?php if (!$req): ?><a class="btn penuh" href="<?= base_url('/pesan/' . $p['id_postingan']) ?>">Pesan Sekarang</a><?php endif; ?>
    <?php endif; ?>
  </div>
</div>
