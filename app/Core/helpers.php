<?php
// Fungsi bantu global untuk tampilan dan alur halaman.
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function base_url(string $p = ''): string { return BASE_URL . '/' . ltrim($p, '/'); }
function redirect(string $p): never { header('Location: ' . base_url($p)); exit; }
function rupiah($n): string { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }
function waktu($t): string { return $t ? date('d/m/Y H:i', strtotime($t)) : '-'; }

function flash(string $key, ?string $val = null): ?string {
    if ($val !== null) { $_SESSION['flash'][$key] = $val; return null; }
    $v = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $v;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }

function view(string $name, array $data = []): void {
    extract($data);
    $judul = $data['judul'] ?? 'AMIGO';
    ob_start();
    require VIEW_PATH . '/' . $name . '.php';
    $content = ob_get_clean();
    require VIEW_PATH . '/layout.php';
}

// Lingkaran avatar berisi huruf awal nama (pengganti foto profil)
function avatar(string $nama, string $kelas = ''): string {
    // Bila ada gambar public/assets/img/avatar-<nama depan>.png, pakai gambar itu
    $depan = strtolower(preg_replace('/[^a-z]/i', '', explode(' ', trim($nama))[0]));
    if ($depan !== '' && is_file(ROOT_PATH . "/public/assets/img/avatar-$depan.png")) {
        return '<img class="avatar foto ' . e($kelas) . '" src="' . e(base_url("assets/img/avatar-$depan.png")) . '" alt="' . e($nama) . '">';
    }
    $warna = ['#C9B6FF', '#FFB5A0', '#9BE5C5', '#FFE3D8', '#E9E1FF'];
    $w = $warna[crc32($nama) % count($warna)];
    return '<span class="avatar ' . e($kelas) . '" style="background:' . $w . '">' . e(mb_strtoupper(mb_substr($nama, 0, 1))) . '</span>';
}
// Foto produk; bila berkas tidak ada, tampil ubin berwarna dengan ikon kategori
function thumb(array $p, string $kelas = ''): string {
    $ikon = ['jastip' => '🛍️', 'preloved' => '👕'][strtolower($p['nama_kategori'] ?? '')] ?? '📦';
    $img = !empty($p['foto_produk']) ? '<img src="' . e(base_url($p['foto_produk'])) . '" alt="" loading="lazy" onerror="this.remove()">' : '';
    return '<div class="thumb ' . e($kelas) . '"><span>' . $ikon . '</span>' . $img . '</div>';
}
// "Dinda Rahmawati" -> "Dinda R." (seperti di desain kartu)
function namaPendek(string $nama): string {
    $b = preg_split('/\s+/', trim($nama));
    return count($b) > 1 ? $b[0] . ' ' . mb_strtoupper(mb_substr($b[1], 0, 1)) . '.' : $nama;
}
// Ilustrasi kategori dari desain: jastip, preloved, buku, elektronik
function gambarKategori(string $nama): string {
    return '<img src="' . e(base_url('assets/img/kategori-' . strtolower($nama) . '.png')) . '" alt="">';
}
// Pengaturan admin (QRIS & WhatsApp) dari config/config.php
function admin(): array {
    static $a = null;
    if ($a === null) { $cfg = require CONFIG_PATH . '/config.php'; $a = $cfg['admin'] ?? []; }
    return $a;
}
// Nomor WA admin untuk ditampilkan: 08197633468 -> 0819-7633-468
function waAdminTampil(): string {
    $n = preg_replace('/\D/', '', admin()['wa'] ?? '');
    if (str_starts_with($n, '62')) $n = '0' . substr($n, 2);
    return trim(chunk_split($n, 4, '-'), '-');
}
// Link wa.me ke admin dengan pesan yang sudah terisi (nomor diubah ke format internasional 62...)
function waAdmin(string $pesan = ''): string {
    $n = preg_replace('/\D/', '', admin()['wa'] ?? '');
    if (str_starts_with($n, '0')) $n = '62' . substr($n, 1);
    return 'https://wa.me/' . $n . ($pesan !== '' ? '?text=' . rawurlencode($pesan) : '');
}
// Apakah akun ini admin? (email terdaftar di config admin.email / ADMIN_EMAIL)
function adalahAdmin(?string $id_akun): bool {
    if (!$id_akun) return false;
    $a = Akun::cari($id_akun);
    return $a && in_array(strtolower($a['email_ub']), admin()['email'] ?? [], true);
}
// Bukti pembayaran diperiksa admin (bila QRIS admin aktif) atau oleh seller masing-masing
function verifikasiOlehAdmin(): bool { return adminQrisAktif(); }
// QRIS admin aktif (dipakai untuk semua pembayaran)?
function adminQrisAktif(): bool {
    $q = admin()['qris_payload'] ?? '';
    return $q !== '' && Qris::sah($q);
}
// Ikon gelembung chat WhatsApp (SVG garis, mengikuti warna teks)
function ikonWa(): string {
    return '<svg viewBox="0 0 24 24" class="ikon-garis" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/><path d="M9 9.5c0 2.8 2.7 5.5 5.5 5.5l1-1.5-2-1-1 1c-1-.4-2-1.4-2.5-2.5l1-1-1-2z"/></svg>';
}
function bintang(int $n): string { return str_repeat('★', $n) . str_repeat('☆', 5 - $n); }
// Gambar QR sederhana (simulasi, tidak dapat dipindai) dari isi kode QRIS
function qrSvg(string $data): string {
    $n = 25; $bits = ''; $h = '';
    for ($i = 0; strlen($bits) < $n * $n; $i++) { $h = hash('sha256', $data . $i); foreach (str_split($h, 2) as $b) $bits .= str_pad(decbin(hexdec($b)), 8, '0', STR_PAD_LEFT); }
    $finder = fn($x, $y) => ($x < 8 && $y < 8) || ($x >= $n - 8 && $y < 8) || ($x < 8 && $y >= $n - 8);
    $r = '';
    for ($y = 0; $y < $n; $y++) for ($x = 0; $x < $n; $x++) {
        if ($finder($x, $y)) continue;
        if ($bits[$y * $n + $x] === '1') $r .= "<rect x=\"$x\" y=\"$y\" width=\"1\" height=\"1\"/>";
    }
    foreach ([[0, 0], [$n - 7, 0], [0, $n - 7]] as [$fx, $fy])
        $r .= "<rect x=\"$fx\" y=\"$fy\" width=\"7\" height=\"7\"/><rect x=\"" . ($fx + 1) . "\" y=\"" . ($fy + 1) . "\" width=\"5\" height=\"5\" fill=\"#fff\"/><rect x=\"" . ($fx + 2) . "\" y=\"" . ($fy + 2) . "\" width=\"3\" height=\"3\"/>";
    return "<svg viewBox=\"-1 -1 " . ($n + 2) . ' ' . ($n + 2) . "\" fill=\"#2b1b22\" shape-rendering=\"crispEdges\" role=\"img\" aria-label=\"Kode QRIS (simulasi)\"><rect x=\"-1\" y=\"-1\" width=\"" . ($n + 2) . "\" height=\"" . ($n + 2) . "\" fill=\"#fff\"/>$r</svg>";
}
