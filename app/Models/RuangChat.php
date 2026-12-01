<?php
// Entitas RuangChat (tabel RUANGCHAT)
class RuangChat {
    // Mengembalikan id_ruang_chat yang sudah ada, atau membuat baru
    public static function getAtauBuatRuangChat(string $id_buyer, string $id_seller, string $id_postingan): string {
        $r = Database::satu('SELECT id_ruang_chat FROM RUANGCHAT WHERE id_buyer = ? AND id_seller = ? AND id_postingan = ?', [$id_buyer, $id_seller, $id_postingan]);
        if ($r) return $r['id_ruang_chat'];
        $id = Database::idBaru('RUANGCHAT', 'id_ruang_chat', 'RC');
        Database::jalankan('INSERT INTO RUANGCHAT (id_ruang_chat, id_buyer, id_seller, id_postingan, waktu_dibuat) VALUES (?,?,?,?,?)',
            [$id, $id_buyer, $id_seller, $id_postingan, date('Y-m-d H:i:s')]);
        return $id;
    }
    // Daftar ruang chat milik akun (sebagai buyer atau seller) beserta pesan terakhir
    public static function getByAkun(string $id): array {
        return Database::semua("SELECT r.*, p.judul, p.harga, p.foto_produk, k.nama_kategori,
              CASE WHEN r.id_buyer = ? THEN s.nama_pengguna ELSE b.nama_pengguna END AS nama_lawan,
              (SELECT isi_pesan FROM PESANCHAT m WHERE m.id_ruang_chat = r.id_ruang_chat ORDER BY m.waktu_kirim DESC, m.id_pesan DESC LIMIT 1) AS pesan_terakhir
            FROM RUANGCHAT r JOIN POSTINGAN p ON p.id_postingan = r.id_postingan JOIN KATEGORI k ON k.id_kategori = p.id_kategori
            JOIN AKUN b ON b.id_akun = r.id_buyer JOIN AKUN s ON s.id_akun = r.id_seller
            WHERE r.id_buyer = ? OR r.id_seller = ? ORDER BY r.waktu_dibuat DESC", [$id, $id, $id]);
    }
    public static function cari(string $id): ?array {
        return Database::satu('SELECT r.*, b.nama_pengguna AS nama_buyer, s.nama_pengguna AS nama_seller FROM RUANGCHAT r
            JOIN AKUN b ON b.id_akun = r.id_buyer JOIN AKUN s ON s.id_akun = r.id_seller WHERE r.id_ruang_chat = ?', [$id]);
    }
}
