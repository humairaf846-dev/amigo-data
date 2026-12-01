<?php
// Pengirim email lewat SMTP (contoh: Gmail + App Password) tanpa library tambahan.
// Gmail: SMTP_HOST=smtp.gmail.com, SMTP_PORT=465 (SSL) atau 587 (STARTTLS).
class SmtpMailer {
    private $s;
    public string $galat = '';

    public function __construct(private array $c) {}

    public function kirim(string $ke, string $subjek, string $html, string $teks): bool {
        try {
            $host = $this->c['host']; $port = (int)$this->c['port'];
            $ssl = $port === 465;
            $this->s = @stream_socket_client(($ssl ? 'ssl://' : 'tcp://') . "$host:$port", $no, $msg, 15);
            if (!$this->s) throw new RuntimeException("Tidak bisa terhubung ke $host:$port ($msg)");
            stream_set_timeout($this->s, 15);
            $this->baca(220);
            $this->cmd('EHLO amigo.local', 250);
            if (!$ssl) {
                $this->cmd('STARTTLS', 220);
                if (!stream_socket_enable_crypto($this->s, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new RuntimeException('STARTTLS gagal');
                $this->cmd('EHLO amigo.local', 250);
            }
            $this->cmd('AUTH LOGIN', 334);
            $this->cmd(base64_encode($this->c['user']), 334);
            $this->cmd(base64_encode($this->c['pass']), 235);
            $dari = $this->c['from'] ?: $this->c['user'];
            $this->cmd("MAIL FROM:<$dari>", 250);
            $this->cmd("RCPT TO:<$ke>", [250, 251]);
            $this->cmd('DATA', 354);
            $batas = 'b' . bin2hex(random_bytes(8));
            $kepala = [
                'From: =?UTF-8?B?' . base64_encode($this->c['nama']) . "?= <$dari>",
                "To: <$ke>",
                'Subject: =?UTF-8?B?' . base64_encode($subjek) . '?=',
                'Date: ' . date('r'),
                'Message-ID: <' . bin2hex(random_bytes(12)) . '@amigo.local>',
                'MIME-Version: 1.0',
                "Content-Type: multipart/alternative; boundary=\"$batas\"",
            ];
            $isi = implode("\r\n", $kepala) . "\r\n\r\n"
                . "--$batas\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($teks))
                . "--$batas\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($html))
                . "--$batas--";
            $this->cmd($isi . "\r\n.", 250);
            $this->cmd('QUIT', 221);
            return true;
        } catch (Throwable $e) {
            $this->galat = $e->getMessage();
            return false;
        } finally {
            if ($this->s) fclose($this->s);
        }
    }
    private function cmd(string $baris, int|array $harap): void {
        fwrite($this->s, $baris . "\r\n");
        $this->baca($harap);
    }
    private function baca(int|array $harap): void {
        $resp = '';
        while (($l = fgets($this->s, 515)) !== false) {
            $resp .= $l;
            if (strlen($l) < 4 || $l[3] === ' ') break;   // baris terakhir balasan multi-baris
        }
        $kode = (int)substr($resp, 0, 3);
        if (!in_array($kode, (array)$harap, true)) throw new RuntimeException('SMTP: ' . trim($resp ?: 'tidak ada balasan'));
    }
}
