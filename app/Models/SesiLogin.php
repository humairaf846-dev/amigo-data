<?php
// Entitas SesiLogin (tabel SESILOGIN)
class SesiLogin {
    public static function buatSesi(string $id_akun): string {
        $id = Database::idBaru('SESILOGIN', 'id_sesi', 'SS');
        Database::jalankan("INSERT INTO SESILOGIN (id_sesi, id_akun, token_sesi, role_aktif, waktu_login, status_sesi) VALUES (?,?,?,NULL,?,'aktif')",
            [$id, $id_akun, bin2hex(random_bytes(16)), date('Y-m-d H:i:s')]);
        return $id;
    }
    public static function cari(string $id_sesi): ?array {
        return Database::satu('SELECT * FROM SESILOGIN WHERE id_sesi = ?', [$id_sesi]);
    }
    public static function aturRole(string $id_sesi, string $role): bool {
        if (!in_array($role, ['seller', 'buyer'], true)) return false;
        return Database::jalankan('UPDATE SESILOGIN SET role_aktif = ? WHERE id_sesi = ?', [$role, $id_sesi])->rowCount() > 0;
    }
    public static function hapusSesi(string $id_sesi): bool {
        // status diubah 'berakhir' dan token diganti agar tidak dapat dipakai lagi
        return Database::jalankan("UPDATE SESILOGIN SET status_sesi = 'berakhir', token_sesi = ? WHERE id_sesi = ?",
            ['berakhir_' . bin2hex(random_bytes(8)), $id_sesi])->rowCount() > 0;
    }
}
