<?php
// Entitas Order (tabel `ORDER`; nama dikutip karena ORDER adalah kata cadangan SQL)
class Order {
    public const STATUS = ['menunggu_pembayaran', 'diproses', 'diserahkan_ke_kurir', 'transit', 'sedang_dikirim', 'selesai'];

    // Mengembalikan id_order baru berstatus menunggu_pembayaran
    public static function simpanOrder(string $id_akun, array $r): string {
        $id = Database::idBaru('`ORDER`', 'id_order', 'OD');
        Database::jalankan("INSERT INTO `ORDER` (id_order, id_akun_buyer, id_postingan, jumlah, catatan, lokasi_antar, harga_item, biaya_layanan, total_harga, status_order, waktu_dibuat)
            VALUES (?,?,?,?,?,?,?,?,?,?,?)",
            [$id, $id_akun, $r['id_postingan'], $r['jumlah'], $r['catatan'] ?: null, $r['lokasi_antar'], $r['harga_item'], $r['biaya_layanan'], $r['total_harga'], 'menunggu_pembayaran', date('Y-m-d H:i:s')]);
        return $id;
    }
    public static function cari(string $id_order): ?array {
        return Database::satu("SELECT o.*, p.judul, p.foto_produk, p.id_akun AS id_seller, a.nama_pengguna AS nama_seller, ab.nama_pengguna AS nama_buyer FROM `ORDER` o
            JOIN POSTINGAN p ON p.id_postingan = o.id_postingan JOIN AKUN a ON a.id_akun = p.id_akun
            JOIN AKUN ab ON ab.id_akun = o.id_akun_buyer WHERE o.id_order = ?", [$id_order]);
    }
    public static function getTotalOrder(string $id_order): int {
        return (int)(Database::satu('SELECT total_harga FROM `ORDER` WHERE id_order = ?', [$id_order])['total_harga'] ?? 0);
    }
    public static function perbaruiStatusOrder(string $id_order, string $status_order): bool {
        if (!in_array($status_order, self::STATUS, true)) return false;
        return Database::jalankan('UPDATE `ORDER` SET status_order = ? WHERE id_order = ?', [$status_order, $id_order])->rowCount() > 0;
    }
    // Status terkini + daftar tahapan (timeline) untuk halaman Status Order
    public static function getStatusTerkini(string $id_order): array {
        $o = self::cari($id_order);
        return $o ? ['order' => $o, 'timeline' => self::STATUS, 'indeks' => array_search($o['status_order'], self::STATUS, true)] : [];
    }
    // Pesanan masuk untuk seller (semua order pada postingan miliknya) + status bukti terakhir
    public static function getOrderSeller(string $id_seller): array {
        return Database::semua("SELECT o.*, p.judul, p.foto_produk, k.nama_kategori, a.nama_pengguna AS nama_buyer,
              (SELECT b.status_bukti FROM BUKTIPEMBAYARAN b WHERE b.id_order = o.id_order ORDER BY b.id_bukti DESC LIMIT 1) AS status_bukti,
              (SELECT u.rating FROM ULASAN u WHERE u.id_order = o.id_order LIMIT 1) AS rating_ulasan
            FROM `ORDER` o JOIN POSTINGAN p ON p.id_postingan = o.id_postingan JOIN KATEGORI k ON k.id_kategori = p.id_kategori
            JOIN AKUN a ON a.id_akun = o.id_akun_buyer
            WHERE p.id_akun = ? ORDER BY o.waktu_dibuat DESC", [$id_seller]);
    }
    public static function getOrderBuyer(string $id_akun): array {
        return Database::semua("SELECT o.*, p.judul, p.foto_produk, k.nama_kategori,
              (SELECT b.status_bukti FROM BUKTIPEMBAYARAN b WHERE b.id_order = o.id_order ORDER BY b.id_bukti DESC LIMIT 1) AS status_bukti,
              (SELECT COUNT(*) FROM ULASAN u WHERE u.id_order = o.id_order) AS sudah_ulas
            FROM `ORDER` o JOIN POSTINGAN p ON p.id_postingan = o.id_postingan JOIN KATEGORI k ON k.id_kategori = p.id_kategori
            WHERE o.id_akun_buyer = ? ORDER BY o.waktu_dibuat DESC", [$id_akun]);
    }
    // Jumlah pesanan buyer yang sudah selesai tetapi belum diulas (siap diberi rating dan ulasan)
    public static function jumlahSiapDiulas(string $id_buyer): int {
        return (int)(Database::satu("SELECT COUNT(*) AS n FROM `ORDER` o WHERE o.id_akun_buyer = ? AND o.status_order = 'selesai'
            AND NOT EXISTS (SELECT 1 FROM ULASAN u WHERE u.id_order = o.id_order)", [$id_buyer])['n'] ?? 0);
    }
    // KHUSUS DEMO: membuat satu pesanan yang sudah lunas dan selesai untuk buyer, supaya fitur ulasan bisa langsung didemokan
    // tanpa menunggu alur bayar - verifikasi - kirim. Barang diambil dari tawaran seller lain (bukan miliknya sendiri).
    public static function buatContohSelesai(string $id_buyer): ?string {
        $kandidat = Database::semua("SELECT id_postingan, harga FROM POSTINGAN WHERE jenis_postingan = 'tawaran' AND status_postingan = 'aktif' AND id_akun <> ? ORDER BY id_postingan", [$id_buyer]);
        if (!$kandidat) return null;
        $n = (int)(Database::satu('SELECT COUNT(*) AS n FROM `ORDER` WHERE id_akun_buyer = ?', [$id_buyer])['n'] ?? 0);
        $p = $kandidat[$n % count($kandidat)];
        $harga = (int)$p['harga']; $biaya = self::ambilBiayaLayanan($harga);
        $id = self::simpanOrder($id_buyer, ['id_postingan' => $p['id_postingan'], 'jumlah' => 1, 'catatan' => 'Pesanan contoh untuk demo ulasan',
            'lokasi_antar' => 'Gedung FILKOM', 'harga_item' => $harga, 'biaya_layanan' => $biaya, 'total_harga' => $harga + $biaya]);
        Pembayaran::simpanPembayaran($id, '00020101021226670016ID.CO.AMIGO.WWW' . substr($id, 2), $harga + $biaya);
        Pembayaran::perbaruiStatusPembayaran($id, 'berhasil');
        self::perbaruiStatusOrder($id, 'selesai');
        return $id;
    }
    public static function ambilBiayaLayanan(int $harga_item): int { return $harga_item < 100000 ? 2000 : 3000; }
}
