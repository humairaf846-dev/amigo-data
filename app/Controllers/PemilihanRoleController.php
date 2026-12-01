<?php
// Controller pemilihan role & homepage (DRT - PS-04 Pilih Role; PS-01 s.d. PS-04 dikerjakan bersama)
class PemilihanRoleController extends Controller {
    public function formRole(): void {
        $this->wajibLogin();
        view('role', ['judul' => 'Pilih Role']);
    }
    public function pilihRole(): void {
        $this->wajibLogin();
        $role = $_POST['role'] ?? '';
        if (!SesiLogin::aturRole($_SESSION['id_sesi'], $role)) { flash('error', 'Pilih salah satu role.'); redirect('/role'); }
        if ($role === 'seller') ProfilSeller::pastikanProfil($this->idAkun());
        redirect($role === 'seller' ? '/home/seller' : '/home/buyer');
    }
    // Seller melihat feed request dari Buyer
    public function homeSeller(): void {
        $id = $this->wajibRole('seller');
        view('home_seller', ['judul' => 'Beranda Seller', 'nama' => $this->namaAkun(), 'feed' => Postingan::getFeedRequest(), 'perlu_cek' => verifikasiOlehAdmin() ? 0 : BuktiPembayaran::jumlahMenunggu($id), 'ada_info' => adminQrisAktif() || InfoPembayaran::cari($id)]);
    }
    // Buyer melihat feed tawaran dari Seller
    public function homeBuyer(): void {
        $this->wajibRole('buyer');
        view('home_buyer', ['judul' => 'Beranda Buyer', 'nama' => $this->namaAkun(), 'feed' => Postingan::getFeedTawaran(), 'kategori' => Kategori::getKategoriUtama()]);
    }
}
