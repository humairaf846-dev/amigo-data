<?php
// Entitas Postingan (tabel POSTINGAN). jenis_postingan: 'tawaran' (Seller) atau 'request' (Buyer).
class Postingan {
    private const DASAR = "SELECT p.*, a.nama_pengguna, k.nama_kategori AS nama_kategori, s.nama_kategori AS nama_subkategori
        FROM POSTINGAN p JOIN AKUN a ON a.id_akun = p.id_akun
        JOIN KATEGORI k ON k.id_kategori = p.id_kategori JOIN KATEGORI s ON s.id_kategori = p.id_subkategori ";

    public static function getFeedRequest(): array {
        return Database::semua(self::DASAR . "WHERE p.status_postingan = 'aktif' AND p.jenis_postingan = 'request' ORDER BY p.waktu_dibuat DESC");
    }
    public static function getFeedTawaran(): array {
        return Database::semua(self::DASAR . "WHERE p.status_postingan = 'aktif' AND p.jenis_postingan = 'tawaran' ORDER BY p.waktu_dibuat DESC");
    }
    public static function getPostinganByKategori(string $id_kategori, string $id_subkategori): array {
        return Database::semua(self::DASAR . "WHERE p.status_postingan = 'aktif' AND p.id_kategori = ? AND p.id_subkategori = ? ORDER BY p.waktu_dibuat DESC", [$id_kategori, $id_subkategori]);
    }
    public static function getSemuaPostinganAktif(): array {
        return Database::semua(self::DASAR . "WHERE p.status_postingan = 'aktif' ORDER BY p.waktu_dibuat DESC");
    }
    public static function cariPostinganAktif(string $kata_kunci, string $fakultas, ?int $harga_min, ?int $harga_maks, string $jenis_postingan): array {
        $sql = self::DASAR . "WHERE p.status_postingan = 'aktif'"; $p = [];
        if ($kata_kunci !== '') { $sql .= ' AND (p.judul LIKE ? OR p.deskripsi LIKE ?)'; $p[] = "%$kata_kunci%"; $p[] = "%$kata_kunci%"; }
        if ($fakultas !== '')   { $sql .= ' AND p.fakultas = ?'; $p[] = $fakultas; }
        if ($harga_min !== null)  { $sql .= ' AND p.harga >= ?'; $p[] = $harga_min; }
        if ($harga_maks !== null) { $sql .= ' AND p.harga <= ?'; $p[] = $harga_maks; }
        if ($jenis_postingan !== '') { $sql .= ' AND p.jenis_postingan = ?'; $p[] = $jenis_postingan; }
        return Database::semua($sql . ' ORDER BY p.waktu_dibuat DESC', $p);
    }
    public static function getDaftarFakultas(): array {
        return array_column(Database::semua('SELECT DISTINCT fakultas FROM POSTINGAN ORDER BY fakultas'), 'fakultas');
    }
    // Mengembalikan id_postingan baru
    public static function simpanPostingan(string $id_akun, array $d): string {
        $id = Database::idBaru('POSTINGAN', 'id_postingan', 'PS');
        Database::jalankan('INSERT INTO POSTINGAN (id_postingan, id_akun, id_kategori, id_subkategori, jenis_postingan, judul, deskripsi, harga, fakultas, foto_produk, lokasi, status_postingan, waktu_dibuat)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',
            [$id, $id_akun, $d['id_kategori'], $d['id_subkategori'], $d['jenis_postingan'], $d['judul'], $d['deskripsi'], (int)$d['harga'],
             $d['fakultas'], $d['foto_produk'], $d['lokasi'], 'aktif', date('Y-m-d H:i:s')]);
        return $id;
    }
    public static function getPostinganBySeller(string $id_akun): array {
        return Database::semua(self::DASAR . "WHERE p.id_akun = ? AND p.status_postingan <> 'dihapus' ORDER BY p.waktu_dibuat DESC", [$id_akun]);
    }
    public static function getDetailPostingan(string $id_postingan): ?array {
        return Database::satu(self::DASAR . 'WHERE p.id_postingan = ?', [$id_postingan]);
    }
    public static function updatePostingan(string $id_postingan, array $d): bool {
        $kolom = 'id_kategori = ?, id_subkategori = ?, judul = ?, deskripsi = ?, harga = ?, fakultas = ?, lokasi = ?';
        $p = [$d['id_kategori'], $d['id_subkategori'], $d['judul'], $d['deskripsi'], (int)$d['harga'], $d['fakultas'], $d['lokasi']];
        if (!empty($d['foto_produk'])) { $kolom .= ', foto_produk = ?'; $p[] = $d['foto_produk']; }
        $p[] = $id_postingan;
        Database::jalankan("UPDATE POSTINGAN SET $kolom WHERE id_postingan = ?", $p);
        return true;
    }
    // Penghapusan bersifat lunak (status 'dihapus') agar bookmark dan riwayat order tetap utuh
    public static function hapusPostingan(string $id_postingan): bool {
        return Database::jalankan("UPDATE POSTINGAN SET status_postingan = 'dihapus' WHERE id_postingan = ?", [$id_postingan])->rowCount() > 0;
    }
    // 'jastip' atau 'preloved' berdasarkan kategori utama postingan
    public static function getKategoriPostingan(string $id_postingan): string {
        $r = Database::satu('SELECT k.nama_kategori FROM POSTINGAN p JOIN KATEGORI k ON k.id_kategori = p.id_kategori WHERE p.id_postingan = ?', [$id_postingan]);
        return strtolower($r['nama_kategori'] ?? 'preloved');
    }
    // [status_postingan, id_akun pemilik]
    public static function cekKetersediaan(string $id_postingan): array {
        $r = Database::satu('SELECT status_postingan, id_akun FROM POSTINGAN WHERE id_postingan = ?', [$id_postingan]);
        return $r ? [$r['status_postingan'], $r['id_akun']] : ['tidak ada', ''];
    }
}
