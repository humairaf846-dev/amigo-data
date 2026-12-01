<?php
// Controller penelusuran kategori (DRT - PS-05, PS-06, PS-07)
class PenelusuranKategoriController extends Controller {
    public function getKategoriUtama(): void {
        $this->wajibLogin();
        $utama = Kategori::getKategoriUtama();
        foreach ($utama as &$k) $k['sub'] = Kategori::getSubKategori($k['id_kategori']);
        view('kategori', ['judul' => 'Kategori', 'daftar' => $utama]);
    }
    public function filterPostingan(): void {
        $this->wajibLogin();
        $kat = $_GET['kategori'] ?? ''; $sub = $_GET['sub'] ?? '';
        $k = Kategori::cari($kat); $s = Kategori::cari($sub);
        if (!$k || !$s) { flash('error', 'Kategori tidak ditemukan.'); redirect('/kategori'); }
        $hasil = Postingan::getPostinganByKategori($kat, $sub);
        $urut = $_GET['urut'] ?? 'semua';
        if ($urut === 'termurah') usort($hasil, fn($a, $b) => $a['harga'] <=> $b['harga']);   // 'terbaru' sudah urutan bawaan
        view('daftar_postingan', ['judul' => $k['nama_kategori'] . ' · ' . $s['nama_kategori'], 'hasil' => $hasil, 'k' => $k, 's' => $s, 'urut' => $urut, 'back' => '/kategori']);
    }
    public function getSubKategori(string $id): array { return Kategori::getSubKategori($id); }
}
