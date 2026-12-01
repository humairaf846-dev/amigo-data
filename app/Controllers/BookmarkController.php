<?php
// Controller bookmark (MHS - PS-10 s.d. PS-12)
class BookmarkController extends Controller {
    public function simpanBookmark(string $id_postingan): void {
        $id = $this->wajibLogin();
        [$status] = Postingan::cekKetersediaan($id_postingan);
        if ($status !== 'aktif') { flash('error', 'Postingan tidak tersedia.'); redirect('/home/' . ($this->role() ?? 'buyer')); }
        if (Bookmark::cekBookmark($id, $id_postingan)) flash('ok', 'Postingan sudah ada di bookmark.');
        else { Bookmark::simpanBookmark($id, $id_postingan, Postingan::getKategoriPostingan($id_postingan)); flash('ok', 'Disimpan ke bookmark.'); }
        redirect('/postingan/' . $id_postingan);
    }
    public function getDaftarBookmark(): void {
        $id = $this->wajibLogin();
        $kat = $_GET['kategori'] ?? '';
        $daftar = in_array($kat, ['jastip', 'preloved'], true) ? Bookmark::getBookmarkByKategori($id, $kat) : Bookmark::getBookmarkByAkun($id);
        view('bookmark', ['judul' => 'Bookmark', 'daftar' => $daftar, 'kat' => $kat]);
    }
}
