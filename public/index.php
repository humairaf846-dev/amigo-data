<?php
// Front controller AMIGO: semua permintaan masuk lewat file ini.
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/Views');
define('CONFIG_PATH', ROOT_PATH . '/config');

// Server bawaan PHP: biarkan file statis (css, gambar) dilayani langsung
if (PHP_SAPI === 'cli-server') {
    $f = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($f)) return false;
}
// Muat .env bila ada
if (is_file(ROOT_PATH . '/.env')) {
    foreach (file(ROOT_PATH . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $ln) {
        if ($ln[0] === '#' || !str_contains($ln, '=')) continue;
        [$k, $v] = explode('=', $ln, 2);
        if (getenv(trim($k)) === false) putenv(trim($k) . '=' . trim($v));   // variabel environment yang sudah ada tidak ditimpa
    }
}
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

spl_autoload_register(function ($c) {
    foreach (['Core', 'Models', 'Controllers', 'Services'] as $d) {
        $f = APP_PATH . "/$d/$c.php"; if (is_file($f)) { require $f; return; }
    }
});
require APP_PATH . '/Core/helpers.php';

// Pengaturan siap pakai: zona waktu WIB, error tidak ditampilkan ke pengunjung (dicatat ke storage/error.log)
date_default_timezone_set('Asia/Jakarta');
ini_set('display_errors', getenv('TAMPILKAN_ERROR') === 'true' ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', ROOT_PATH . '/storage/error.log');
// Cookie sesi: tidak bisa dibaca JavaScript, tidak dikirim dari situs lain, Secure bila lewat HTTPS (link tunnel)
$https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => $https]);
ini_set('session.use_strict_mode', '1');
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');

$path = '/' . trim(substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), strlen(BASE_URL)), '/');
if (str_starts_with($path, '/index.php')) $path = substr($path, 10) ?: '/';
$metode = $_SERVER['REQUEST_METHOD'];

// Daftar rute: [metode, pola, Controller@aksi]
$rute = require APP_PATH . '/routes.php';
try {
    // Unggahan melebihi batas server: PHP mengosongkan $_POST, beri pesan yang jelas (bukan "sesi kedaluwarsa")
    if ($metode === 'POST' && empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        flash('error', 'Ukuran file terlalu besar. Maksimal 5 MB, coba kirim screenshot atau foto yang lebih kecil.');
        redirect(parse_url($_SERVER['HTTP_REFERER'] ?? '/', PHP_URL_PATH) ?: '/');
    }
    // Simulasi webhook payment gateway hanya aktif untuk tes otomatis (DEMO_GATEWAY=true)
    $webhook = str_starts_with($path, '/pembayaran/notifikasi');
    if ($webhook && getenv('DEMO_GATEWAY') !== 'true') { http_response_code(404); exit('Tidak ditemukan'); }
    if ($metode === 'POST' && !$webhook && !hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'] ?? '')) {
        http_response_code(419);
        view('404', ['judul' => 'Sesi kedaluwarsa', 'pesan' => 'Sesi formulir kedaluwarsa. Kembali dan muat ulang halaman, lalu coba lagi.']); exit;
    }
    foreach ($rute as [$m, $pola, $aksi]) {
        if ($m === $metode && preg_match('#^' . $pola . '$#', $path, $mm)) {
            [$kelas, $fungsi] = explode('@', $aksi);
            (new $kelas())->$fungsi(...array_slice($mm, 1));
            exit;
        }
    }
    http_response_code(404); view('404', ['judul' => 'Tidak ditemukan']);
} catch (Throwable $ex) {
    // Detail error dicatat di storage/error.log; pengunjung hanya melihat pesan umum
    error_log('[' . date('Y-m-d H:i:s') . "] $metode $path: " . $ex->getMessage() . ' @ ' . $ex->getFile() . ':' . $ex->getLine());
    http_response_code(500);
    try { view('404', ['judul' => 'Terjadi kesalahan', 'pesan' => 'Maaf, terjadi kesalahan di server. Coba lagi sebentar lagi.']); }
    catch (Throwable $e) { echo 'Maaf, terjadi kesalahan di server. Coba lagi sebentar lagi.'; }
}
