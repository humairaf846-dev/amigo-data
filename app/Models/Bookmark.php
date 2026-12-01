<?php
// Entitas Bookmark (tabel BOOKMARK)
class Bookmark {
    public static function cekBookmark(string $id_akun, string $id_postingan): bool {
        return (bool)Database::satu('SELECT 1 AS x FROM BOOKMARK WHERE id_akun = ? AND id_postingan = ?', [$id_akun, $id_postingan]);
    }
    public static function simpanBookmark(string $id_akun, string $id_postingan, string $kategori): bool {
        return Database::jalankan('INSERT INTO BOOKMARK (id_bookmark, id_akun, id_postingan, kategori, waktu_disimpan) VALUES (?,?,?,?,?)',
            [Database::idBaru('BOOKMARK', 'id_bookmark', 'BM'), $id_akun, $id_postingan, $kategori, date('Y-m-d H:i:s')])->rowCount() > 0;
    }
    private const DASAR = "SELECT b.*, p.judul, p.harga, p.lokasi, p.foto_produk, p.status_postingan FROM BOOKMARK b JOIN POSTINGAN p ON p.id_postingan = b.id_postingan ";
    public static function getBookmarkByAkun(string $id_akun): array {
        return Database::semua(self::DASAR . 'WHERE b.id_akun = ? ORDER BY b.waktu_disimpan DESC', [$id_akun]);
    }
    public static function getBookmarkByKategori(string $id_akun, string $kategori): array {
        return Database::semua(self::DASAR . 'WHERE b.id_akun = ? AND b.kategori = ? ORDER BY b.waktu_disimpan DESC', [$id_akun, $kategori]);
    }
}
