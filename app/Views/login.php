<div class="split">
  <div class="hero-login"><?php require VIEW_PATH . '/_maskot.php'; ?><h2>amigo</h2><p class="muted">Titip &amp; jual barang, antar sesama mahasiswa UB.</p></div>
  <div class="card-login">
    <div class="tampil-mobile" style="text-align:center"><?php require VIEW_PATH . '/_maskot.php'; ?></div>
    <h1 class="judul" style="text-align:center">Selamat datang!</h1>
    <p class="sapaan" style="text-align:center">Masuk pakai email UB kamu ya</p>
    <form method="post" action="<?= base_url('/login') ?>" novalidate><?= csrf_field() ?>
      <label for="email">Email UB</label><input id="email" type="email" name="email_ub" value="<?= e($email ?? '') ?>" placeholder="udin@student.ub.ac.id" autocomplete="username">
      <label for="pw">Password</label><div class="pw"><input id="pw" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password"><button type="button" class="mata" onclick="var i=document.getElementById('pw');i.type=i.type==='password'?'text':'password'" aria-label="Tampilkan password"><svg viewBox="0 0 24 24" class="ikon-garis"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
      <?php if (!empty($error)): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
      <button class="btn penuh" data-memuat="Mengirim kode OTP…">Masuk</button>
    </form>
    <p class="muted" style="text-align:center;margin-top:16px">Kode OTP akan dikirim ke email UB kamu</p>
  </div>
</div>
