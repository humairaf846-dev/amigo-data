<?php
// Entitas Akun (tabel AKUN)
class Akun {
    // Login dengan email UB: password apa pun diterima. Bila email belum terdaftar,
    // akun dibuat otomatis (terhubung ke email UB tersebut). Mengembalikan id_akun.
    public static function masukAtauDaftar(string $email_ub, string $password): string {
        $a = Database::satu('SELECT id_akun FROM AKUN WHERE email_ub = ?', [$email_ub]);
        if ($a) return $a['id_akun'];
        $id = Database::idBaru('AKUN', 'id_akun', 'AK');
        Database::jalankan('INSERT INTO AKUN (id_akun, email_ub, password, nama_pengguna) VALUES (?,?,?,?)',
            [$id, $email_ub, password_hash($password, PASSWORD_DEFAULT), self::namaDariEmail($email_ub)]);
        return $id;
    }
    // rani.putri@student.ub.ac.id -> "Rani Putri"
    public static function namaDariEmail(string $email_ub): string {
        $depan = preg_replace('/[._\-+]+/', ' ', strstr($email_ub, '@', true));
        $nama = trim(preg_replace('/\d+/', '', $depan)) ?: $depan;
        return ucwords(strtolower($nama));
    }
    public static function cari(string $id_akun): ?array {
        return Database::satu('SELECT id_akun, email_ub, nama_pengguna FROM AKUN WHERE id_akun = ?', [$id_akun]);
    }
}
