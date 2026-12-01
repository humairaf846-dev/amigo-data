<?php
// Entitas InfoPembayaran: QRIS / nomor rekening milik seller, ditampilkan ke buyer di halaman pembayaran.
class InfoPembayaran {
    public static function cari(string $id_seller): ?array {
        $r = Database::satu('SELECT * FROM INFOPEMBAYARAN WHERE id_seller = ?', [$id_seller]);
        return ($r && ($r['gambar_qris'] || $r['keterangan'])) ? $r : null;
    }
    public static function simpan(string $id_seller, ?string $gambar_qris, ?string $keterangan, ?string $qris_payload): void {
        $ada = Database::satu('SELECT id_seller FROM INFOPEMBAYARAN WHERE id_seller = ?', [$id_seller]);
        $sql = $ada ? 'UPDATE INFOPEMBAYARAN SET gambar_qris = ?, keterangan = ?, qris_payload = ?, diperbarui = ? WHERE id_seller = ?'
                    : 'INSERT INTO INFOPEMBAYARAN (gambar_qris, keterangan, qris_payload, diperbarui, id_seller) VALUES (?,?,?,?,?)';
        Database::jalankan($sql, [$gambar_qris, $keterangan ?: null, $qris_payload, date('Y-m-d H:i:s'), $id_seller]);
    }
}
