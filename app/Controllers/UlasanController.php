<?php
// Controller ulasan (NKP - PS-31, PS-32)
class UlasanController extends Controller {
    private function orderBisaDiulas(string $id_order, string $id): ?array {
        $o = Order::cari($id_order);
        return ($o && $o['id_akun_buyer'] === $id && $o['status_order'] === 'selesai' && !Ulasan::cekUlasanOrder($id_order)) ? $o : null;
    }
    public function bukaFormUlasan(string $id_order): void {
        $id = $this->wajibLogin();
        $o = $this->orderBisaDiulas($id_order, $id);
        if (!$o) { flash('error', 'Order belum selesai atau sudah diulas.'); redirect('/order/' . $id_order); }
        view('form_ulasan', ['judul' => 'Beri Ulasan', 'o' => $o]);
    }
    public function kirimUlasan(string $id_order): void {
        $id = $this->wajibLogin();
        $o = $this->orderBisaDiulas($id_order, $id);
        if (!$o) { flash('error', 'Order belum selesai atau sudah diulas.'); redirect('/order/' . $id_order); }
        $rating = (int)($_POST['rating'] ?? 0); $teks = trim($_POST['teks_ulasan'] ?? '');
        if ($rating < 1 || $rating > 5) { view('form_ulasan', ['judul' => 'Beri Ulasan', 'o' => $o, 'error' => 'Pilih rating 1 sampai 5.', 'teks' => $teks]); return; }
        Ulasan::simpanUlasan($id_order, $o['id_seller'], $id, $rating, $teks);
        ProfilSeller::perbaruiRataRataRating($o['id_seller'], Ulasan::hitungRataRataRating($o['id_seller']));
        flash('ok', 'Terima kasih, ulasanmu tersimpan.'); redirect('/seller/' . $o['id_seller']);
    }
    public function profilSeller(string $id_seller): void {
        $this->wajibLogin();
        if (!Akun::cari($id_seller)) { http_response_code(404); view('404', ['judul' => 'Tidak ditemukan']); return; }
        view('profil_seller', ['judul' => 'Profil Seller', 'profil' => ProfilSeller::cari($id_seller), 'ulasan' => Ulasan::getUlasanBySeller($id_seller), 'postingan' => Postingan::getPostinganBySeller($id_seller)]);
    }
}
