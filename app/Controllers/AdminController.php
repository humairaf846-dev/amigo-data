<?php
// Admin AMIGO: memverifikasi bukti pembayaran ke QRIS admin dengan mencocokkan notifikasi uang masuk
// di aplikasi merchant, lalu menerima / menolak. Juga menampilkan kuitansi pembayaran untuk buyer.
class AdminController extends Controller {
    private function wajibAdmin(): string {
        $id = $this->wajibLogin();
        if (!adalahAdmin($id)) { http_response_code(404); view('404', ['judul' => 'Tidak ditemukan']); exit; }
        return $id;
    }
    public function daftar(): void {
        $this->wajibAdmin();
        view('admin_pembayaran', ['judul' => 'Verifikasi Pembayaran', 'daftar' => BuktiPembayaran::daftarAdmin(), 'f' => $_GET['f'] ?? 'cek']);
    }
    private function ambil(string $id_order): array {
        $o = Order::cari($id_order);
        $b = $o ? BuktiPembayaran::terakhir($id_order) : null;
        if (!$o || !$b) { flash('error', 'Bukti pembayaran tidak ditemukan.'); redirect('/admin/pembayaran'); }
        return [$o, $b];
    }
    public function detail(string $id_order): void {
        $this->wajibAdmin();
        [$o, $b] = $this->ambil($id_order);
        view('admin_bukti', ['judul' => 'Cek Bukti Pembayaran', 'o' => $o, 'bukti' => $b]);
    }
    public function terima(string $id_order): void {
        $id = $this->wajibAdmin();
        [$o, $b] = $this->ambil($id_order);
        if ($b['status_bukti'] !== 'menunggu' || $o['status_order'] !== 'menunggu_pembayaran') { flash('error', 'Bukti ini sudah diperiksa.'); redirect('/admin/pembayaran/' . $id_order); }
        BuktiPembayaran::terimaDanLunasi($o, $b, $id);
        flash('ok', "Pembayaran {$o['id_order']} diterima. Seller bisa memproses pesanan dan buyer mendapat kuitansi.");
        redirect('/admin/pembayaran');
    }
    public function tolak(string $id_order): void {
        $id = $this->wajibAdmin();
        [$o, $b] = $this->ambil($id_order);
        $alasan = mb_substr(trim($_POST['alasan'] ?? ''), 0, 255);
        if ($alasan === '') { flash('error', 'Tulis alasan penolakan supaya buyer tahu apa yang salah.'); redirect('/admin/pembayaran/' . $id_order); }
        if (!BuktiPembayaran::tolak($b['id_bukti'], $alasan, $id)) { flash('error', 'Bukti ini sudah diperiksa.'); redirect('/admin/pembayaran/' . $id_order); }
        flash('ok', "Bukti {$o['id_order']} ditolak. Buyer diminta mengirim bukti yang benar.");
        redirect('/admin/pembayaran');
    }
    // Kuitansi pembayaran (LUNAS) — untuk buyer, seller pesanan, dan admin
    public function kuitansi(string $id_order): void {
        $id = $this->wajibLogin();
        $o = Order::cari($id_order);
        if (!$o || ($o['id_akun_buyer'] !== $id && $o['id_seller'] !== $id && !adalahAdmin($id))) { flash('error', 'Kuitansi tidak ditemukan.'); redirect('/riwayat'); }
        $pb = Pembayaran::getByOrder($id_order);
        if (!$pb || $pb['status_pembayaran'] !== 'berhasil') { flash('error', 'Kuitansi tersedia setelah pembayaran diterima.'); redirect('/order/' . $id_order); }
        $b = BuktiPembayaran::terakhir($id_order);
        $pemeriksa = $b && $b['diperiksa_oleh'] ? Akun::cari($b['diperiksa_oleh']) : null;
        $adm = admin();
        $penerima = adminQrisAktif() ? Qris::namaMerchant($adm['qris_payload']) . ' (' . $adm['nama'] . ')' : $o['nama_seller'];
        view('kuitansi', ['judul' => 'Kuitansi ' . $id_order, 'o' => $o, 'pb' => $pb, 'bukti' => $b, 'penerima' => $penerima,
            'diverifikasi' => $pemeriksa ? (adalahAdmin($pemeriksa['id_akun']) ? $adm['nama'] : 'Seller (' . $pemeriksa['nama_pengguna'] . ')') : 'Sistem']);
    }
}
