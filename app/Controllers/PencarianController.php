<?php
// Controller pencarian & filter (NKP - PS-08, PS-09)
class PencarianController extends Controller {
    public function cariPostingan(): void {
        $this->wajibLogin();
        if (isset($_GET['reset'])) redirect('/cari');          // resetFilter: kembali ke semua postingan aktif
        $kata = trim($_GET['q'] ?? ''); $fak = trim($_GET['fakultas'] ?? ''); $jenis = $_GET['jenis'] ?? '';
        // Harga boleh ditulis "5.000", "Rp 5.000", atau "5000": ambil angkanya saja
        $angka = function (string $k): ?int { $d = preg_replace('/\D/', '', (string)($_GET[$k] ?? '')); return $d === '' ? null : (int)substr($d, 0, 12); };
        $min = $angka('harga_min'); $maks = $angka('harga_maks');
        $err = null;
        if ($min !== null && $maks !== null && $min > $maks) { [$min, $maks] = [$maks, $min]; $err = 'Harga minimum lebih besar dari maksimum, jadi keduanya ditukar otomatis.'; }
        $ada = $kata !== '' || $fak !== '' || $jenis !== '' || $min !== null || $maks !== null;
        $rp = fn(?int $n) => $n === null ? '' : number_format($n, 0, ',', '.');
        $hasil = $ada ? Postingan::cariPostinganAktif($kata, $fak, $min, $maks, $jenis) : Postingan::getSemuaPostinganAktif();
        view('pencarian', ['judul' => 'Pencarian', 'back' => $this->homeRole(), 'hasil' => $hasil, 'fakultas' => Postingan::getDaftarFakultas(), 'error' => $err,
            'f' => ['q' => $kata, 'fakultas' => $fak, 'jenis' => $jenis, 'harga_min' => $rp($min), 'harga_maks' => $rp($maks), 'min' => $min, 'maks' => $maks]]);
    }
}
