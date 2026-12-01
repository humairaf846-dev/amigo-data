<?php
// Entitas ProfilSeller (tabel PROFILSELLER; id_seller = id_akun)
class ProfilSeller {
    // Profil dibuat otomatis saat akun pertama kali memakai role seller / diulas
    public static function pastikanProfil(string $id_akun): void {
        if (Database::satu('SELECT 1 AS x FROM PROFILSELLER WHERE id_seller = ?', [$id_akun])) return;
        $a = Akun::cari($id_akun);
        Database::jalankan('INSERT INTO PROFILSELLER (id_seller, nama_seller, rata_rata_rating, jumlah_ulasan) VALUES (?,?,0.0,0)', [$id_akun, $a['nama_pengguna']]);
    }
    public static function cari(string $id_seller): ?array {
        self::pastikanProfil($id_seller);
        return Database::satu('SELECT * FROM PROFILSELLER WHERE id_seller = ?', [$id_seller]);
    }
    public static function perbaruiRataRataRating(string $id_seller, float $rata_rata_rating): bool {
        self::pastikanProfil($id_seller);
        $n = (int)Database::satu('SELECT COUNT(*) AS n FROM ULASAN WHERE id_seller = ?', [$id_seller])['n'];
        return Database::jalankan('UPDATE PROFILSELLER SET rata_rata_rating = ?, jumlah_ulasan = ? WHERE id_seller = ?', [round($rata_rata_rating, 1), $n, $id_seller])->rowCount() > 0;
    }
}
