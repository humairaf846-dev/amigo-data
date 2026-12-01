<?php
// Entitas BuktiPembayaran (tabel BUKTIPEMBAYARAN): bukti transfer dari buyer, diperiksa seller.
class BuktiPembayaran {
    public static function kirim(string $id_order, string $file_bukti, ?string $catatan): string {
        $id = Database::idBaru('BUKTIPEMBAYARAN', 'id_bukti', 'BP');
        Database::jalankan("INSERT INTO BUKTIPEMBAYARAN (id_bukti, id_order, file_bukti, catatan_buyer, status_bukti, waktu_kirim) VALUES (?,?,?,?,'menunggu',?)",
            [$id, $id_order, $file_bukti, $catatan ?: null, date('Y-m-d H:i:s')]);
        return $id;
    }
    // Bukti terakhir untuk sebuah order (null bila belum pernah dikirim)
    public static function terakhir(string $id_order): ?array {
        return Database::satu('SELECT * FROM BUKTIPEMBAYARAN WHERE id_order = ? ORDER BY id_bukti DESC', [$id_order]);
    }
    public static function cari(string $id_bukti): ?array {
        return Database::satu('SELECT b.*, o.id_akun_buyer, p.id_akun AS id_seller FROM BUKTIPEMBAYARAN b
            JOIN `ORDER` o ON o.id_order = b.id_order JOIN POSTINGAN p ON p.id_postingan = o.id_postingan WHERE b.id_bukti = ?', [$id_bukti]);
    }
    public static function terima(string $id_bukti, ?string $oleh = null): bool {
        return Database::jalankan("UPDATE BUKTIPEMBAYARAN SET status_bukti = 'diterima', waktu_diperiksa = ?, diperiksa_oleh = ? WHERE id_bukti = ? AND status_bukti = 'menunggu'",
            [date('Y-m-d H:i:s'), $oleh, $id_bukti])->rowCount() > 0;
    }
    public static function tolak(string $id_bukti, string $alasan, ?string $oleh = null): bool {
        return Database::jalankan("UPDATE BUKTIPEMBAYARAN SET status_bukti = 'ditolak', alasan_tolak = ?, waktu_diperiksa = ?, diperiksa_oleh = ? WHERE id_bukti = ? AND status_bukti = 'menunggu'",
            [$alasan, date('Y-m-d H:i:s'), $oleh, $id_bukti])->rowCount() > 0;
    }
    // Terima bukti + tandai pembayaran lunas + pesanan masuk tahap Diproses (dipakai seller maupun admin)
    public static function terimaDanLunasi(array $o, array $b, string $oleh): void {
        self::terima($b['id_bukti'], $oleh);
        $pb = Pembayaran::getByOrder($o['id_order']);
        if (!$pb || $pb['status_pembayaran'] !== 'menunggu') {
            Pembayaran::simpanPembayaran($o['id_order'], 'BUKTI-' . $b['id_bukti'], (int)$o['total_harga']);
        }
        Pembayaran::perbaruiStatusPembayaran($o['id_order'], 'berhasil');
        Order::perbaruiStatusOrder($o['id_order'], 'diproses');
    }
    // Semua bukti terakhir per order, untuk halaman verifikasi admin
    public static function daftarAdmin(): array {
        return Database::semua("SELECT b.*, o.total_harga, o.status_order, o.jumlah, p.judul, p.foto_produk, k.nama_kategori,
              ab.nama_pengguna AS nama_buyer, a.nama_pengguna AS nama_seller
            FROM BUKTIPEMBAYARAN b JOIN `ORDER` o ON o.id_order = b.id_order JOIN POSTINGAN p ON p.id_postingan = o.id_postingan
            JOIN KATEGORI k ON k.id_kategori = p.id_kategori JOIN AKUN ab ON ab.id_akun = o.id_akun_buyer JOIN AKUN a ON a.id_akun = p.id_akun
            WHERE b.id_bukti = (SELECT MAX(b2.id_bukti) FROM BUKTIPEMBAYARAN b2 WHERE b2.id_order = b.id_order)
            ORDER BY b.waktu_kirim DESC");
    }
    public static function jumlahMenungguAdmin(): int {
        return (int)(Database::satu("SELECT COUNT(*) AS n FROM BUKTIPEMBAYARAN b JOIN `ORDER` o ON o.id_order = b.id_order
            WHERE b.status_bukti = 'menunggu' AND o.status_order = 'menunggu_pembayaran'")['n'] ?? 0);
    }
    // Jumlah bukti yang menunggu dicek oleh seller (untuk penanda di menu)
    public static function jumlahMenunggu(string $id_seller): int {
        return (int)(Database::satu("SELECT COUNT(*) AS n FROM BUKTIPEMBAYARAN b JOIN `ORDER` o ON o.id_order = b.id_order
            JOIN POSTINGAN p ON p.id_postingan = o.id_postingan
            WHERE p.id_akun = ? AND b.status_bukti = 'menunggu' AND o.status_order = 'menunggu_pembayaran'", [$id_seller])['n'] ?? 0);
    }
}
