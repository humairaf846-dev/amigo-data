<?php
// Koneksi basis data (PDO). SQLite dibuat otomatis dari database/schema_sqlite.sql + seed.sql.
class Database {
    private static ?PDO $pdo = null;

    public static function pdo(): PDO {
        if (self::$pdo) return self::$pdo;
        $cfg = require CONFIG_PATH . '/config.php';
        if ($cfg['db_driver'] === 'mysql') {
            $m = $cfg['mysql'];
            self::$pdo = new PDO("mysql:host={$m['host']};port={$m['port']};dbname={$m['db']};charset=utf8mb4", $m['user'], $m['pass']);
        } else {
            $baru = !file_exists($cfg['sqlite_path']);
            self::$pdo = new PDO('sqlite:' . $cfg['sqlite_path']);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
            if ($baru) {
                self::$pdo->exec(file_get_contents(ROOT_PATH . '/database/schema_sqlite.sql'));
                self::$pdo->exec(file_get_contents(ROOT_PATH . '/database/seed.sql'));
            }
        }
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        self::migrasi();
        return self::$pdo;
    }
    // Tabel tambahan yang dibuat otomatis bila belum ada (aman untuk database lama)
    private static function migrasi(): void {
        self::$pdo->exec("CREATE TABLE IF NOT EXISTS INFOPEMBAYARAN (
  id_seller VARCHAR(10) NOT NULL PRIMARY KEY,
  gambar_qris VARCHAR(255) NULL,
  keterangan VARCHAR(255) NULL,
  diperbarui DATETIME NOT NULL,
  CONSTRAINT fk_infobayar_akun FOREIGN KEY (id_seller) REFERENCES AKUN(id_akun)
)");
        // Kolom teks QRIS (ditambahkan belakangan): tambahkan bila database lama belum punya
        try { self::$pdo->query('SELECT qris_payload FROM INFOPEMBAYARAN LIMIT 0'); }
        catch (PDOException $e) { self::$pdo->exec('ALTER TABLE INFOPEMBAYARAN ADD COLUMN qris_payload VARCHAR(512) NULL'); }
        // Siapa yang memeriksa bukti (seller atau admin), untuk kuitansi
        try { self::$pdo->query('SELECT diperiksa_oleh FROM BUKTIPEMBAYARAN LIMIT 0'); }
        catch (PDOException $e) { self::$pdo->exec('ALTER TABLE BUKTIPEMBAYARAN ADD COLUMN diperiksa_oleh VARCHAR(10) NULL'); }
        self::$pdo->exec("CREATE TABLE IF NOT EXISTS BATASAKSES (kunci VARCHAR(120) NOT NULL, waktu DATETIME NOT NULL)");
        self::$pdo->exec("CREATE TABLE IF NOT EXISTS BUKTIPEMBAYARAN (
  id_bukti VARCHAR(10) NOT NULL PRIMARY KEY,
  id_order VARCHAR(10) NOT NULL,
  file_bukti VARCHAR(255) NOT NULL,
  catatan_buyer VARCHAR(255) NULL,
  status_bukti VARCHAR(20) NOT NULL DEFAULT 'menunggu' CHECK (status_bukti IN ('menunggu', 'diterima', 'ditolak')),
  alasan_tolak VARCHAR(255) NULL,
  waktu_kirim DATETIME NOT NULL,
  waktu_diperiksa DATETIME NULL,
  CONSTRAINT fk_bukti_order FOREIGN KEY (id_order) REFERENCES `ORDER`(id_order)
)");
    }
    public static function jalankan(string $sql, array $p = []): PDOStatement {
        $st = self::pdo()->prepare($sql); $st->execute($p); return $st;
    }
    public static function semua(string $sql, array $p = []): array { return self::jalankan($sql, $p)->fetchAll(); }
    public static function satu(string $sql, array $p = []): ?array { $r = self::jalankan($sql, $p)->fetch(); return $r ?: null; }
    // ID berikutnya, contoh: PS006 -> PS007 (prefix + 3 digit)
    public static function idBaru(string $tabel, string $kolom, string $prefix): string {
        $r = self::satu("SELECT $kolom AS id FROM $tabel ORDER BY $kolom DESC LIMIT 1");
        $n = $r ? (int)substr($r['id'], strlen($prefix)) + 1 : 1;
        return $prefix . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
    }
}
