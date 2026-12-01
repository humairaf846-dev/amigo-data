<?php
// Bukti pembayaran: buyer mengirim bukti transfer QRIS, seller memeriksa (terima/tolak),
// lalu seller memproses pesanan tahap demi tahap sampai selesai.
class BuktiPembayaranController extends Controller {
    private const MAKS_BYTE = 5 * 1024 * 1024;

    // ---------- Buyer ----------
    private function orderBuyer(string $id_order, string $id): array {
        $o = Order::cari($id_order);
        if (!$o || $o['id_akun_buyer'] !== $id) { flash('error', 'Order tidak ditemukan.'); redirect('/riwayat'); }
        return $o;
    }
    public function formBukti(string $id_order): void {
        $id = $this->wajibLogin();
        $o = $this->orderBuyer($id_order, $id);
        if ($o['status_order'] !== 'menunggu_pembayaran') { flash('error', 'Pesanan ini sudah dibayar.'); redirect('/order/' . $id_order); }
        $bukti = BuktiPembayaran::terakhir($id_order);
        if ($bukti && $bukti['status_bukti'] === 'menunggu') { flash('ok', 'Bukti pembayaran sudah dikirim dan sedang diperiksa seller.'); redirect('/order/' . $id_order); }
        view('bukti_form', ['judul' => 'Kirim Bukti Pembayaran', 'o' => $o, 'ditolak' => $bukti && $bukti['status_bukti'] === 'ditolak' ? $bukti : null]);
    }
    public function kirimBukti(string $id_order): void {
        $id = $this->wajibLogin();
        $o = $this->orderBuyer($id_order, $id);
        if ($o['status_order'] !== 'menunggu_pembayaran') { flash('error', 'Pesanan ini sudah dibayar.'); redirect('/order/' . $id_order); }
        $bukti = BuktiPembayaran::terakhir($id_order);
        if ($bukti && $bukti['status_bukti'] === 'menunggu') redirect('/order/' . $id_order);   // cegah kirim dobel
        $catatan = mb_substr(trim($_POST['catatan'] ?? ''), 0, 255);
        try {
            $file = $this->simpanGambar();
        } catch (RuntimeException $ex) {
            view('bukti_form', ['judul' => 'Kirim Bukti Pembayaran', 'o' => $o, 'error' => $ex->getMessage(), 'catatan' => $catatan, 'ditolak' => null]); return;
        }
        BuktiPembayaran::kirim($id_order, $file, $catatan);
        if (verifikasiOlehAdmin()) {
            $this->kabariAdmin($o, $catatan);
            flash('ok', 'Bukti pembayaran terkirim. Admin akan mencocokkan dengan uang masuk, lalu kamu dapat kuitansi.');
        } else {
            flash('ok', 'Bukti pembayaran terkirim ke seller. Pesanan diproses setelah seller menerima bukti.');
        }
        redirect('/order/' . $id_order);
    }
    // Email pemberitahuan ke admin (bila pengirim Gmail sudah diatur); kegagalan tidak menghentikan proses
    private function kabariAdmin(array $o, string $catatan): void {
        $cfg = require CONFIG_PATH . '/config.php';
        if (OtpService::belumDiatur() || empty(admin()['email'])) return;
        $judul = "Bukti pembayaran baru: {$o['id_order']} " . rupiah($o['total_harga']);
        $teks = "Ada bukti pembayaran baru yang perlu dicek.\n\nOrder: {$o['id_order']} - {$o['judul']}\nBuyer: {$o['nama_buyer']}\nSeller: {$o['nama_seller']}\n"
              . 'Nominal: ' . rupiah($o['total_harga']) . ($catatan !== '' ? "\nCatatan buyer: $catatan" : '')
              . "\n\nCocokkan dengan uang masuk di aplikasi merchant, lalu buka AMIGO > Profil > Verifikasi Pembayaran (Admin).";
        $html = '<div style="font-family:Arial,sans-serif;color:#2b2b2b"><h2 style="color:#f28c28;margin:0 0 12px">amigo</h2>' . nl2br(htmlspecialchars($teks)) . '</div>';
        foreach (admin()['email'] as $ke) {
            $m = new SmtpMailer($cfg['smtp']);
            if (!$m->kirim($ke, $judul, $html, $teks)) error_log('[' . date('Y-m-d H:i:s') . "] Gagal email admin $ke: {$m->galat}");
        }
    }
    private function simpanGambar(): string {
        $f = $_FILES['bukti'] ?? null;
        if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) throw new RuntimeException('Pilih foto / screenshot bukti pembayaran dulu.');
        if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) throw new RuntimeException('Ukuran gambar maksimal 5 MB.');
        if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Gagal mengunggah gambar. Coba lagi.');
        if ($f['size'] > self::MAKS_BYTE) throw new RuntimeException('Ukuran gambar maksimal 5 MB.');
        $info = @getimagesize($f['tmp_name']);
        $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
        if (!$ext) throw new RuntimeException('Bukti harus berupa gambar JPG, PNG, atau WEBP.');
        $nama = bin2hex(random_bytes(12)) . '.' . $ext;
        $dir = ROOT_PATH . '/storage/bukti';
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        if (!move_uploaded_file($f['tmp_name'], "$dir/$nama")) throw new RuntimeException('Gagal menyimpan gambar.');
        return $nama;
    }
    // Gambar bukti hanya bisa dilihat buyer dan seller pesanan tersebut
    public function gambar(string $id_bukti): void {
        $id = $this->wajibLogin();
        $b = BuktiPembayaran::cari($id_bukti);
        $path = $b ? ROOT_PATH . '/storage/bukti/' . basename($b['file_bukti']) : '';
        if (!$b || ($b['id_akun_buyer'] !== $id && $b['id_seller'] !== $id && !adalahAdmin($id)) || !is_file($path)) { http_response_code(404); exit('Tidak ditemukan'); }
        $mime = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'][pathinfo($path, PATHINFO_EXTENSION)] ?? 'application/octet-stream';
        header('Content-Type: ' . $mime); header('Content-Length: ' . filesize($path));
        header('Cache-Control: private, max-age=3600'); header('X-Content-Type-Options: nosniff');
        readfile($path); exit;
    }

    // ---------- Seller ----------
    private function orderSeller(string $id_order, string $id): array {
        $o = Order::cari($id_order);
        if (!$o || $o['id_seller'] !== $id) { flash('error', 'Pesanan tidak ditemukan.'); redirect('/seller/pesanan'); }
        return $o;
    }
    public function pesananMasuk(): void {
        $id = $this->wajibLogin();
        view('pesanan_masuk', ['judul' => 'Pesanan Masuk', 'daftar' => Order::getOrderSeller($id), 'f' => $_GET['f'] ?? 'cek', 'ada_info' => adminQrisAktif() || InfoPembayaran::cari($id)]);
    }
    public function detailPesanan(string $id_order): void {
        $id = $this->wajibLogin();
        $o = $this->orderSeller($id_order, $id);
        view('pesanan_seller', ['judul' => 'Kelola Pesanan', 'o' => $o, 'bukti' => BuktiPembayaran::terakhir($id_order),
            'timeline' => Order::STATUS, 'indeks' => array_search($o['status_order'], Order::STATUS, true), 'oleh_admin' => verifikasiOlehAdmin()]);
    }
    public function terimaBukti(string $id_order): void {
        $id = $this->wajibLogin();
        $o = $this->orderSeller($id_order, $id);
        if (verifikasiOlehAdmin()) { flash('error', 'Pembayaran masuk ke QRIS admin, jadi bukti diverifikasi oleh admin.'); redirect('/seller/pesanan/' . $id_order); }
        $b = BuktiPembayaran::terakhir($id_order);
        if (!$b || $b['status_bukti'] !== 'menunggu' || $o['status_order'] !== 'menunggu_pembayaran') { flash('error', 'Tidak ada bukti yang perlu diperiksa.'); redirect('/seller/pesanan/' . $id_order); }
        BuktiPembayaran::terimaDanLunasi($o, $b, $id);
        flash('ok', 'Bukti diterima. Pesanan masuk tahap Diproses.');
        redirect('/seller/pesanan/' . $id_order);
    }
    public function tolakBukti(string $id_order): void {
        $id = $this->wajibLogin();
        $this->orderSeller($id_order, $id);
        if (verifikasiOlehAdmin()) { flash('error', 'Pembayaran masuk ke QRIS admin, jadi bukti diverifikasi oleh admin.'); redirect('/seller/pesanan/' . $id_order); }
        $alasan = mb_substr(trim($_POST['alasan'] ?? ''), 0, 255);
        if ($alasan === '') { flash('error', 'Tulis alasan penolakan supaya buyer tahu apa yang salah.'); redirect('/seller/pesanan/' . $id_order); }
        $b = BuktiPembayaran::terakhir($id_order);
        if (!$b || !BuktiPembayaran::tolak($b['id_bukti'], $alasan, $id)) { flash('error', 'Tidak ada bukti yang perlu diperiksa.'); redirect('/seller/pesanan/' . $id_order); }
        flash('ok', 'Bukti ditolak. Buyer diminta mengirim bukti yang benar.');
        redirect('/seller/pesanan/' . $id_order);
    }
    // Seller memajukan pesanan ke tahap berikutnya (Diproses -> ... -> Selesai)
    public function prosesLanjut(string $id_order): void {
        $id = $this->wajibLogin();
        $o = $this->orderSeller($id_order, $id);
        $i = array_search($o['status_order'], Order::STATUS, true);
        if ($i >= 1 && $i < count(Order::STATUS) - 1) {
            Order::perbaruiStatusOrder($id_order, Order::STATUS[$i + 1]);
            flash('ok', 'Status pesanan diperbarui.');
        }
        redirect('/seller/pesanan/' . $id_order);
    }
}
