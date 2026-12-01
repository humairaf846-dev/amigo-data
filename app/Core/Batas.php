<?php
// Pembatas frekuensi sederhana (rate limit) berbasis tabel BATASAKSES.
// Contoh: Batas::coba('kirim-otp:email@x', 10, 3600) -> false bila sudah 10 kali dalam 1 jam terakhir.
class Batas {
    public static function hitung(string $kunci, int $detik): int {
        $sejak = date('Y-m-d H:i:s', time() - $detik);
        return (int)(Database::satu('SELECT COUNT(*) AS n FROM BATASAKSES WHERE kunci = ? AND waktu >= ?', [$kunci, $sejak])['n'] ?? 0);
    }
    public static function catat(string $kunci): void {
        Database::jalankan('INSERT INTO BATASAKSES (kunci, waktu) VALUES (?, ?)', [$kunci, date('Y-m-d H:i:s')]);
        if (random_int(1, 50) === 1) {   // sesekali bersihkan catatan lama (> 1 hari)
            Database::jalankan('DELETE FROM BATASAKSES WHERE waktu < ?', [date('Y-m-d H:i:s', time() - 86400)]);
        }
    }
    // Catat percobaan bila masih di bawah batas; false bila batas sudah tercapai
    public static function coba(string $kunci, int $maks, int $detik): bool {
        if (self::hitung($kunci, $detik) >= $maks) return false;
        self::catat($kunci);
        return true;
    }
    public static function hapus(string $kunci): void {
        Database::jalankan('DELETE FROM BATASAKSES WHERE kunci = ?', [$kunci]);
    }
    // Alamat IP pengunjung. Lewat Cloudflare Tunnel semua koneksi datang dari 127.0.0.1,
    // jadi IP asli diambil dari header CF-Connecting-IP (hanya dipercaya bila koneksinya lokal).
    public static function ip(): string {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '-';
        $lokal = in_array($ip, ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true);
        if ($lokal && !empty($_SERVER['HTTP_CF_CONNECTING_IP'])) return substr($_SERVER['HTTP_CF_CONNECTING_IP'], 0, 64);
        return $ip;
    }
}
