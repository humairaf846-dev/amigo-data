<?php
// Seller mengatur cara buyer membayar: gambar QRIS miliknya dan/atau nomor rekening / e-wallet.
class InfoPembayaranController extends Controller {
    public function form(): void {
        $id = $this->wajibLogin();
        view('info_pembayaran', ['judul' => 'Info Pembayaran', 'info' => Database::satu('SELECT * FROM INFOPEMBAYARAN WHERE id_seller = ?', [$id])]);
    }
    public function simpan(): void {
        $id = $this->wajibLogin();
        $lama = Database::satu('SELECT * FROM INFOPEMBAYARAN WHERE id_seller = ?', [$id]);
        $gambar = $lama['gambar_qris'] ?? null;
        $payload = $lama['qris_payload'] ?? null;
        $ket = mb_substr(trim($_POST['keterangan'] ?? ''), 0, 255);
        $info = '';
        try {
            if (!empty($_POST['hapus_qris'])) { $gambar = null; $payload = null; }
            if ($baru = $this->simpanGambar()) {
                $gambar = $baru;
                // Teks QR dibaca di browser (jsQR); server memastikan itu QRIS yang sah
                $teks = trim($_POST['qris_payload'] ?? '');
                $payload = ($teks !== '' && Qris::sah($teks)) ? $teks : null;
                $info = $payload ? ' QRIS terbaca: nominal pesanan akan otomatis masuk ke QR.'
                    : ($teks !== '' ? ' QR ini bukan QRIS standar, jadi buyer perlu mengetik nominal sendiri.'
                                    : ' QR tidak terbaca otomatis, jadi buyer perlu mengetik nominal sendiri. Coba unggah screenshot QRIS yang lebih jelas.');
            }
        } catch (RuntimeException $ex) {
            view('info_pembayaran', ['judul' => 'Info Pembayaran', 'info' => ['gambar_qris' => $gambar, 'keterangan' => $ket], 'error' => $ex->getMessage()]); return;
        }
        if (!$gambar && $ket === '') {
            view('info_pembayaran', ['judul' => 'Info Pembayaran', 'info' => $lama, 'error' => 'Isi minimal salah satu: gambar QRIS atau nomor rekening / e-wallet.']); return;
        }
        if ($lama && $lama['gambar_qris'] && $lama['gambar_qris'] !== $gambar) @unlink(ROOT_PATH . '/public/' . $lama['gambar_qris']);
        InfoPembayaran::simpan($id, $gambar, $ket, $payload);
        flash('ok', 'Info pembayaran disimpan.' . $info);
        redirect('/seller/pembayaran');
    }
    private function simpanGambar(): ?string {
        $f = $_FILES['qris'] ?? null;
        if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
        if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $f['size'] > 5 * 1024 * 1024) throw new RuntimeException('Ukuran gambar QRIS maksimal 5 MB.');
        if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Gagal mengunggah gambar. Coba lagi.');
        $info = @getimagesize($f['tmp_name']);
        $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
        if (!$ext) throw new RuntimeException('Gambar QRIS harus berformat JPG, PNG, atau WEBP.');
        $dir = ROOT_PATH . '/public/uploads/qris';
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $nama = bin2hex(random_bytes(12)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], "$dir/$nama")) throw new RuntimeException('Gagal menyimpan gambar.');
        return 'uploads/qris/' . $nama;
    }
}
