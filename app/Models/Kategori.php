<?php
// Entitas Kategori (tabel KATEGORI, self-reference id_induk)
class Kategori {
    public static function getKategoriUtama(): array {
        return Database::semua('SELECT * FROM KATEGORI WHERE id_induk IS NULL ORDER BY id_kategori');
    }
    public static function getSubKategori(string $id_kategori): array {
        return Database::semua('SELECT * FROM KATEGORI WHERE id_induk = ? ORDER BY id_kategori', [$id_kategori]);
    }
    public static function cari(string $id): ?array {
        return Database::satu('SELECT * FROM KATEGORI WHERE id_kategori = ?', [$id]);
    }
}
