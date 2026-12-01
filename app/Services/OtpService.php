<?php
// Mengirim kode OTP ke email UB lewat SMTP (Gmail). Selalu dicatat juga ke storage/mail.log.
class OtpService {
    public static string $galat = '';

    public static function belumDiatur(): bool {
        $cfg = require CONFIG_PATH . '/config.php';
        return $cfg['smtp']['user'] === '' || $cfg['smtp']['pass'] === '';
    }

    public static function kirim(string $email, string $kode): bool {
        $cfg = require CONFIG_PATH . '/config.php';
        $menit = $cfg['otp_menit'];
        $teks = "Kode OTP AMIGO kamu: $kode\nBerlaku $menit menit. Jangan bagikan kode ini ke siapa pun.";
        file_put_contents(ROOT_PATH . '/storage/mail.log', '[' . date('Y-m-d H:i:s') . "] ke=$email | " . str_replace("\n", ' ', $teks) . "\n", FILE_APPEND);

        $smtp = $cfg['smtp'];
        if ($smtp['user'] === '' || $smtp['pass'] === '') {
            // SMTP belum diatur: hanya boleh lanjut bila mode demo (kode tampil di halaman)
            self::$galat = 'Pengiriman email belum diatur (SMTP_USER/SMTP_PASS kosong di .env).';
            return $cfg['demo_otp'];
        }
        $m = new SmtpMailer($smtp);
        $ok = $m->kirim($email, "Kode OTP AMIGO: $kode", self::html($kode, $menit), $teks);
        if (!$ok) {
            self::$galat = $m->galat;
            file_put_contents(ROOT_PATH . '/storage/mail.log', '[' . date('Y-m-d H:i:s') . "] GAGAL kirim ke=$email | {$m->galat}\n", FILE_APPEND);
        }
        return $ok || $cfg['demo_otp'];
    }

    private static function html(string $kode, int $menit): string {
        $digit = implode('', array_map(fn($d) => "<td style=\"width:44px;height:52px;border:1.5px solid #ffd6a0;border-radius:10px;background:#fff8ee;font:700 26px Arial,sans-serif;color:#2b2b2b;text-align:center\">$d</td><td style=\"width:6px\"></td>", str_split($kode)));
        return <<<HTML
<!doctype html><html><body style="margin:0;background:#f5f5f7;padding:24px 12px;font-family:Arial,sans-serif;color:#2b2b2b">
<table role="presentation" width="100%" style="max-width:440px;margin:0 auto;background:#fff;border-radius:16px;padding:28px 24px">
<tr><td style="text-align:center"><div style="font:800 28px Arial,sans-serif;color:#f28c28">amigo</div>
<p style="font-size:16px;margin:18px 0 6px">Ini kode OTP kamu</p>
<p style="font-size:13px;color:#777;margin:0 0 18px">Masukkan kode ini di halaman verifikasi AMIGO.</p>
<table role="presentation" style="margin:0 auto"><tr>$digit</tr></table>
<p style="font-size:13px;color:#777;margin:18px 0 0">Berlaku <b>$menit menit</b>. Jangan bagikan kode ini ke siapa pun.</p>
<p style="font-size:12px;color:#aaa;margin:20px 0 0">Kalau kamu tidak merasa login ke AMIGO, abaikan email ini.</p>
</td></tr></table></body></html>
HTML;
    }
}
