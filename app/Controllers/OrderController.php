<?php
// Controller order (DRT - PS-23 s.d. PS-27)
class OrderController extends Controller {
    public function bukaFormPesanan(string $idp): void {
        $id = $this->wajibLogin();
        $p = Postingan::getDetailPostingan($idp);
        if (!$p || $p['status_postingan'] !== 'aktif') { flash('error', 'Postingan tidak tersedia untuk dipesan.'); redirect('/kategori'); }   // PS-23
        if ($p['jenis_postingan'] === 'request') { flash('error', 'Postingan request tidak bisa dipesan. Hubungi pembeli lewat chat.'); redirect('/postingan/' . $idp); }
        if ($p['id_akun'] === $id) { flash('error', 'Tidak bisa memesan postingan sendiri.'); redirect('/postingan/' . $idp); }
        view('form_pesanan', ['judul' => 'Form Pesanan', 'p' => $p, 'in' => $_SESSION['ringkasan_order'] ?? []]);
    }
    private function validasiInputPesanan(array $in): array {
        $err = [];
        if ((int)($in['jumlah'] ?? 0) < 1) $err[] = 'Jumlah minimal 1.';
        if (trim($in['lokasi_antar'] ?? '') === '') $err[] = 'Lokasi antar wajib diisi.';
        return $err;
    }
    // PS-26: rincian biaya
    private function hitungRincianBiaya(int $harga, int $jumlah): array {
        $item = $harga * $jumlah; $layanan = Order::ambilBiayaLayanan($item);
        return ['harga_item' => $item, 'biaya_layanan' => $layanan, 'total_harga' => $item + $layanan];
    }
    public function lanjutkanPemesanan(string $idp): void {
        $id = $this->wajibLogin();
        $p = Postingan::getDetailPostingan($idp);
        if (!$p || $p['status_postingan'] !== 'aktif' || $p['id_akun'] === $id || $p['jenis_postingan'] === 'request') { flash('error', 'Postingan tidak bisa dipesan.'); redirect('/kategori'); }
        $err = $this->validasiInputPesanan($_POST);
        if ($err) { view('form_pesanan', ['judul' => 'Form Pesanan', 'p' => $p, 'in' => $_POST, 'errors' => $err]); return; }
        $_SESSION['ringkasan_order'] = ['id_postingan' => $idp, 'jumlah' => (int)$_POST['jumlah'], 'catatan' => trim($_POST['catatan'] ?? ''), 'lokasi_antar' => trim($_POST['lokasi_antar'])]
            + $this->hitungRincianBiaya((int)$p['harga'], (int)$_POST['jumlah']);
        redirect('/konfirmasi');
    }
    public function halamanKonfirmasi(): void {
        $this->wajibLogin();
        $r = $_SESSION['ringkasan_order'] ?? null;
        if (!$r) redirect('/kategori');
        view('konfirmasi_order', ['judul' => 'Konfirmasi Order', 'r' => $r, 'p' => Postingan::getDetailPostingan($r['id_postingan'])]);
    }
    // PS-27: simpan order berstatus menunggu_pembayaran, lanjut ke pembayaran
    public function konfirmasiOrder(): void {
        $id = $this->wajibLogin();
        $r = $_SESSION['ringkasan_order'] ?? null;
        if (!$r) redirect('/kategori');
        [$status] = Postingan::cekKetersediaan($r['id_postingan']);
        if ($status !== 'aktif') { flash('error', 'Postingan sudah tidak tersedia.'); unset($_SESSION['ringkasan_order']); redirect('/kategori'); }
        $id_order = Order::simpanOrder($id, $r);
        unset($_SESSION['ringkasan_order']);
        // Tombol 'Konfirmasi' menyimpan order saja; 'Bayar Sekarang' langsung ke pembayaran
        redirect(($_POST['aksi'] ?? '') === 'simpan' ? '/order/' . $id_order : '/pembayaran/' . $id_order);
    }
}
