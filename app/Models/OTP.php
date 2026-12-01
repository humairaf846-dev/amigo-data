<?php
// Entitas OTP (tabel OTP)
class OTP {
    public static function buatDanKirimOTP(string $id_akun, string $email): bool {
        $cfg = require CONFIG_PATH . '/config.php';
        Database::jalankan("UPDATE OTP SET status_otp = 'kedaluwarsa' WHERE id_akun = ? AND status_otp = 'aktif'", [$id_akun]);
        $kode = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $dibuat = date('Y-m-d H:i:s');
        $habis  = date('Y-m-d H:i:s', time() + $cfg['otp_menit'] * 60);
        Database::jalankan('INSERT INTO OTP (id_otp, id_akun, kode_otp, waktu_dibuat, waktu_kedaluwarsa, status_otp) VALUES (?,?,?,?,?,?)',
            [Database::idBaru('OTP', 'id_otp', 'OT'), $id_akun, $kode, $dibuat, $habis, 'aktif']);
        return OtpService::kirim($email, $kode);
    }
    // Hasil: 'valid', 'salah', atau 'kedaluwarsa'
    public static function verifikasiOTP(string $id_akun, string $kode_otp): string {
        $o = Database::satu("SELECT * FROM OTP WHERE id_akun = ? AND kode_otp = ? AND status_otp = 'aktif' ORDER BY id_otp DESC", [$id_akun, $kode_otp]);
        if (!$o) return 'salah';
        if (date('Y-m-d H:i:s') > $o['waktu_kedaluwarsa']) {
            Database::jalankan("UPDATE OTP SET status_otp = 'kedaluwarsa' WHERE id_otp = ?", [$o['id_otp']]);
            return 'kedaluwarsa';
        }
        Database::jalankan("UPDATE OTP SET status_otp = 'terpakai' WHERE id_otp = ?", [$o['id_otp']]);
        return 'valid';
    }
    // id_akun bila email ini punya kode aktif yang dibuat < $detik lalu (dipakai untuk jeda kirim ulang)
    public static function akunDenganKodeBaru(string $email, int $detik): ?string {
        $o = Database::satu("SELECT o.id_akun FROM OTP o JOIN AKUN a ON a.id_akun = o.id_akun
            WHERE a.email_ub = ? AND o.status_otp = 'aktif' AND o.waktu_dibuat >= ? ORDER BY o.id_otp DESC",
            [$email, date('Y-m-d H:i:s', time() - $detik)]);
        return $o['id_akun'] ?? null;
    }
    // Batalkan semua kode aktif milik akun (setelah terlalu banyak salah)
    public static function hanguskan(string $id_akun): void {
        Database::jalankan("UPDATE OTP SET status_otp = 'kedaluwarsa' WHERE id_akun = ? AND status_otp = 'aktif'", [$id_akun]);
    }
    // Khusus mode demo: kode aktif terakhir untuk ditampilkan di halaman OTP
    public static function kodeAktif(string $id_akun): ?string {
        $o = Database::satu("SELECT kode_otp FROM OTP WHERE id_akun = ? AND status_otp = 'aktif' ORDER BY id_otp DESC", [$id_akun]);
        return $o['kode_otp'] ?? null;
    }
}
