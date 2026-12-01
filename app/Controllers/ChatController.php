<?php
// Controller chat Buyer-Seller (FHY - PS-21, PS-22)
class ChatController extends Controller {
    public function daftarChat(): void {
        $id = $this->wajibLogin();
        $akun = Akun::cari($id);
        view('daftar_chat', ['judul' => 'Chat', 'daftar' => RuangChat::getByAkun($id), 'saya' => $id, 'nama' => $akun['nama_pengguna'] ?? '', 'email' => $akun['email_ub'] ?? '']);
    }
    // PS-21: buka (atau buat) ruang chat dari sebuah postingan
    public function bukaChat(string $idp): void {
        $id = $this->wajibLogin();
        $p = Postingan::getDetailPostingan($idp);
        if (!$p || $p['status_postingan'] !== 'aktif') { flash('error', 'Postingan tidak tersedia.'); redirect('/kategori'); }
        if ($p['id_akun'] === $id) { flash('error', 'Tidak bisa chat dengan postingan sendiri.'); redirect('/postingan/' . $idp); }
        // Postingan tawaran: pembeli menghubungi seller. Postingan request: seller menghubungi pembeli.
        [$buyer, $seller] = $p['jenis_postingan'] === 'request' ? [$p['id_akun'], $id] : [$id, $p['id_akun']];
        $this->tampilRuang(RuangChat::getAtauBuatRuangChat($buyer, $seller, $idp));
    }
    public function bukaRuang(string $id_ruang): void { $this->tampilRuang($id_ruang); }

    private function tampilRuang(string $id_ruang): void {
        $id = $this->wajibLogin();
        $r = RuangChat::cari($id_ruang);
        if (!$r || !in_array($id, [$r['id_buyer'], $r['id_seller']], true)) { flash('error', 'Ruang chat tidak ditemukan.'); redirect('/chat'); }
        $p = Postingan::getDetailPostingan($r['id_postingan']);
        view('chat', ['judul' => 'Chat', 'p' => $p, 'ruang' => $r, 'pesan' => PesanChat::getPesanByRuang($id_ruang, $id), 'saya' => $id]);
    }
    // PS-22: kirim pesan
    public function kirimPesan(string $id_ruang): void {
        $id = $this->wajibLogin();
        $r = RuangChat::cari($id_ruang);
        if (!$r || !in_array($id, [$r['id_buyer'], $r['id_seller']], true)) { flash('error', 'Ruang chat tidak valid.'); redirect('/chat'); }
        $isi = trim($_POST['isi_pesan'] ?? '');
        if ($isi !== '') {
            $idp = PesanChat::simpanPesan($id_ruang, $id, mb_substr($isi, 0, 1000));
            PesanChat::teruskanPesanKeSeller($idp, $id === $r['id_buyer'] ? $r['id_seller'] : $r['id_buyer']);
        }
        redirect('/ruang/' . $id_ruang);
    }
}
