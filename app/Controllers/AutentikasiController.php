<?php
// Controller autentikasi: login, OTP, logout, profil. (PS-01 s.d. PS-04 dikerjakan bersama; implementasi dipegang NKP)
class AutentikasiController extends Controller {
    public function halamanAwal(): void {
        if ($this->idAkun()) redirect($this->role() ? $this->homeRole() : '/role');
        view('awal', ['judul' => 'Selamat Datang']);
    }
    public function formLogin(): void { view('login', ['judul' => 'Login']); }
    // Halaman unduh dinonaktifkan: arahkan ke halaman utama
    public function unduh(): void { redirect('/'); }

    // PS-01: validasi input dan format email UB (khusus @student.ub.ac.id), password apa pun diterima,
    // akun dibuat otomatis bila belum ada, lalu kirim OTP ke email tersebut
    public function validasiLogin(): void {
        // Buang spasi dan titik yang tidak sengaja terketik di ujung: "nama@student.ub.ac.id." -> "nama@student.ub.ac.id"
        $email = rtrim(strtolower(trim($_POST['email_ub'] ?? '')), '. ');
        $pass = $_POST['password'] ?? '';
        $err = '';
        if ($email === '' || $pass === '') $err = 'Email dan password wajib diisi.';
        elseif (!preg_match('/^[a-z0-9._%+-]+@student\.ub\.ac\.id$/', $email)) $err = 'Gunakan email UB berformat nama@student.ub.ac.id.';
        if ($err) { view('login', ['judul' => 'Login', 'error' => $err, 'email' => $email]); return; }
        // Kode masih baru (< 60 detik) dan belum dipakai: jangan kirim email lagi, langsung ke halaman OTP
        if ($idAktif = OTP::akunDenganKodeBaru($email, 60)) {
            $_SESSION['akun_menunggu_otp'] = $idAktif; $_SESSION['email_otp'] = $email;
            flash('ok', 'Kode OTP sudah dikirim ke email kamu. Cek inbox atau folder Spam.'); redirect('/otp');
        }
        if ($pesan = $this->cekBatasKirim($email)) { view('login', ['judul' => 'Login', 'error' => $pesan, 'email' => $email]); return; }
        $id = Akun::masukAtauDaftar($email, $pass);
        if (!OTP::buatDanKirimOTP($id, $email)) {
            view('login', ['judul' => 'Login', 'error' => OtpService::belumDiatur() ? 'Pengiriman email OTP belum diatur. Isi SMTP_USER dan SMTP_PASS di file .env.' : 'Kode OTP gagal dikirim ke email. Coba lagi sebentar lagi.', 'email' => $email]); return;
        }
        $_SESSION['akun_menunggu_otp'] = $id; $_SESSION['email_otp'] = $email;
        redirect('/otp');
    }
    // Batas pengiriman OTP supaya link publik tidak dipakai untuk spam email. Null = boleh kirim.
    private function cekBatasKirim(string $email): ?string {
        if (Batas::hitung('kirim-otp:' . $email, 3600) >= 10) return 'Terlalu banyak permintaan kode untuk email ini. Coba lagi 1 jam lagi.';
        if (Batas::hitung('kirim-otp-ip:' . Batas::ip(), 3600) >= 60) return 'Terlalu banyak permintaan dari jaringan ini. Coba lagi nanti.';
        Batas::catat('kirim-otp:' . $email); Batas::catat('kirim-otp-ip:' . Batas::ip());
        return null;
    }
    public function formOtp(): void {
        $id = $_SESSION['akun_menunggu_otp'] ?? null;
        if (!$id) redirect('/login');
        view('otp', ['judul' => 'Verifikasi OTP', 'email' => $_SESSION['email_otp'] ?? '']);
    }
    // PS-02: verifikasi OTP, buat sesi
    public function verifikasiKodeOTP(): void {
        $id = $_SESSION['akun_menunggu_otp'] ?? null;
        if (!$id) redirect('/login');
        $kode = trim($_POST['kode_otp'] ?? '');
        $hasil = $kode === '' ? 'kosong' : OTP::verifikasiOTP($id, $kode);
        if ($hasil === 'salah') {
            // Maksimal 5 kali salah; setelah itu kode hangus supaya tidak bisa ditebak terus-menerus
            Batas::catat('otp-salah:' . $id);
            $sisa = 5 - Batas::hitung('otp-salah:' . $id, 900);
            if ($sisa <= 0) {
                OTP::hanguskan($id); Batas::hapus('otp-salah:' . $id);
                flash('error', 'Kode salah 5 kali. Demi keamanan kode dibatalkan, tekan "Kirim ulang kode" untuk kode baru.'); redirect('/otp');
            }
            flash('error', "Kode OTP salah. Sisa percobaan: $sisa."); redirect('/otp');
        }
        if ($hasil !== 'valid') {
            $msg = ['kosong' => 'Kode OTP wajib diisi.', 'kedaluwarsa' => 'Kode OTP sudah kedaluwarsa atau dibatalkan. Tekan "Kirim ulang kode".'][$hasil];
            flash('error', $msg); redirect('/otp');
        }
        Batas::hapus('otp-salah:' . $id);
        session_regenerate_id(true);
        $_SESSION['id_sesi'] = SesiLogin::buatSesi($id);
        unset($_SESSION['akun_menunggu_otp'], $_SESSION['email_otp']);
        redirect('/role');
    }
    public function kirimUlangOtp(): void {
        $id = $_SESSION['akun_menunggu_otp'] ?? null;
        if (!$id) redirect('/login');
        if (OTP::akunDenganKodeBaru($_SESSION['email_otp'], 60)) { flash('error', 'Tunggu 1 menit sebelum minta kode baru. Cek juga folder Spam.'); redirect('/otp'); }
        if ($pesan = $this->cekBatasKirim($_SESSION['email_otp'])) { flash('error', $pesan); redirect('/otp'); }
        if (OTP::buatDanKirimOTP($id, $_SESSION['email_otp'])) flash('ok', 'Kode OTP baru telah dikirim ke email kamu.');
        else flash('error', 'Kode OTP gagal dikirim. Coba lagi sebentar lagi.');
        redirect('/otp');
    }
    // PS-03: akhiri sesi
    public function logout(): void {
        if (!empty($_SESSION['id_sesi'])) SesiLogin::hapusSesi($_SESSION['id_sesi']);
        $_SESSION = []; session_regenerate_id(true);
        flash('ok', 'Kamu sudah keluar.'); redirect('/login');
    }
    public function profil(): void {
        $id = $this->wajibLogin();
        view('profil', ['judul' => 'Profil', 'akun' => Akun::cari($id), 'role' => $this->role(), 'perlu_cek' => verifikasiOlehAdmin() ? 0 : BuktiPembayaran::jumlahMenunggu($id),
            'admin' => adalahAdmin($id), 'admin_cek' => adalahAdmin($id) ? BuktiPembayaran::jumlahMenungguAdmin() : 0]);
    }
}
