<?php
// Entitas PesanChat (tabel PESANCHAT)
class PesanChat {
    public static function simpanPesan(string $id_ruang_chat, string $id_pengirim, string $isi_pesan): string {
        $id = Database::idBaru('PESANCHAT', 'id_pesan', 'PC');
        Database::jalankan("INSERT INTO PESANCHAT (id_pesan, id_ruang_chat, id_pengirim, isi_pesan, waktu_kirim, status_pesan) VALUES (?,?,?,?,?,'terkirim')",
            [$id, $id_ruang_chat, $id_pengirim, $isi_pesan, date('Y-m-d H:i:s')]);
        return $id;
    }
    // Notifikasi ke penerima dicatat pada storage/notifikasi.log (pengganti push notification)
    public static function teruskanPesanKeSeller(string $id_pesan, string $id_seller): bool {
        return file_put_contents(ROOT_PATH . '/storage/notifikasi.log', '[' . date('Y-m-d H:i:s') . "] pesan=$id_pesan untuk=$id_seller\n", FILE_APPEND) !== false;
    }
    public static function getPesanByRuang(string $id_ruang_chat, string $id_pembaca): array {
        Database::jalankan("UPDATE PESANCHAT SET status_pesan = 'dibaca' WHERE id_ruang_chat = ? AND id_pengirim <> ?", [$id_ruang_chat, $id_pembaca]);
        return Database::semua('SELECT m.*, a.nama_pengguna FROM PESANCHAT m JOIN AKUN a ON a.id_akun = m.id_pengirim WHERE m.id_ruang_chat = ? ORDER BY m.waktu_kirim, m.id_pesan', [$id_ruang_chat]);
    }
}
