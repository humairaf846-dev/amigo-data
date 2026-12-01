<?php
// Entitas Pembayaran (tabel PEMBAYARAN)
class Pembayaran {
    public static function simpanPembayaran(string $id_order, string $kode_qris, int $total_bayar): string {
        $id = Database::idBaru('PEMBAYARAN', 'id_pembayaran', 'PB');
        Database::jalankan("INSERT INTO PEMBAYARAN (id_pembayaran, id_order, kode_qris, total_bayar, status_pembayaran, waktu_bayar) VALUES (?,?,?,?,'menunggu',NULL)",
            [$id, $id_order, $kode_qris, $total_bayar]);
        return $id;
    }
    // Pembayaran terakhir untuk sebuah order
    public static function getByOrder(string $id_order): ?array {
        return Database::satu('SELECT * FROM PEMBAYARAN WHERE id_order = ? ORDER BY id_pembayaran DESC', [$id_order]);
    }
    public static function perbaruiStatusPembayaran(string $id_order, string $status_pembayaran): bool {
        if (!in_array($status_pembayaran, ['berhasil', 'gagal', 'kedaluwarsa'], true)) return false;
        $p = self::getByOrder($id_order);
        if (!$p) return false;
        $waktu = $status_pembayaran === 'berhasil' ? date('Y-m-d H:i:s') : null;
        return Database::jalankan('UPDATE PEMBAYARAN SET status_pembayaran = ?, waktu_bayar = ? WHERE id_pembayaran = ?', [$status_pembayaran, $waktu, $p['id_pembayaran']])->rowCount() > 0;
    }
}
