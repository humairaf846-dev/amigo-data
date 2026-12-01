<?php
// Entitas Ulasan (tabel ULASAN; satu order hanya boleh satu ulasan)
class Ulasan {
    public static function cekUlasanOrder(string $id_order): bool {
        return (bool)Database::satu('SELECT 1 AS x FROM ULASAN WHERE id_order = ?', [$id_order]);
    }
    public static function simpanUlasan(string $id_order, string $id_seller, string $id_buyer, int $rating, string $teks_ulasan): string {
        ProfilSeller::pastikanProfil($id_seller);
        $id = Database::idBaru('ULASAN', 'id_ulasan', 'UL');
        Database::jalankan('INSERT INTO ULASAN (id_ulasan, id_order, id_seller, id_buyer, rating, teks_ulasan, waktu_ulasan) VALUES (?,?,?,?,?,?,?)',
            [$id, $id_order, $id_seller, $id_buyer, $rating, $teks_ulasan, date('Y-m-d H:i:s')]);
        return $id;
    }
    public static function hitungRataRataRating(string $id_seller): float {
        return (float)(Database::satu('SELECT AVG(rating) AS r FROM ULASAN WHERE id_seller = ?', [$id_seller])['r'] ?? 0);
    }
    public static function getUlasanBySeller(string $id_seller): array {
        return Database::semua('SELECT u.*, a.nama_pengguna FROM ULASAN u JOIN AKUN a ON a.id_akun = u.id_buyer WHERE u.id_seller = ? ORDER BY u.waktu_ulasan DESC', [$id_seller]);
    }
}
