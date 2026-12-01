<?php
// Mengolah teks QRIS (format EMVCo: TAG(2) + PANJANG(2) + NILAI, diakhiri CRC16 di tag 63).
// Dipakai untuk mengubah QRIS statis milik seller menjadi QRIS dinamis yang sudah berisi nominal pesanan,
// sehingga buyer tinggal scan tanpa mengetik jumlah.
class Qris {
    // CRC-16/CCITT-FALSE (polinomial 0x1021, awal 0xFFFF), hasil 4 digit hex huruf besar
    public static function crc16(string $s): string {
        $crc = 0xFFFF;
        for ($i = 0, $n = strlen($s); $i < $n; $i++) {
            $crc ^= ord($s[$i]) << 8;
            for ($b = 0; $b < 8; $b++) $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) & 0xFFFF : ($crc << 1) & 0xFFFF;
        }
        return sprintf('%04X', $crc);
    }
    // Pecah teks QRIS menjadi daftar [tag => nilai]; null bila formatnya rusak
    public static function urai(string $p): ?array {
        $hasil = []; $i = 0; $n = strlen($p);
        while ($i < $n) {
            if ($i + 4 > $n) return null;
            $tag = substr($p, $i, 2); $len = substr($p, $i + 2, 2);
            if (!ctype_digit($tag) || !ctype_digit($len)) return null;
            $nilai = substr($p, $i + 4, (int)$len);
            if (strlen($nilai) !== (int)$len) return null;
            $hasil[$tag] = $nilai; $i += 4 + (int)$len;
        }
        return $hasil;
    }
    // QRIS sah: diawali 000201, struktur tag benar, ada kode negara ID, dan CRC cocok
    public static function sah(string $p): bool {
        if (strlen($p) < 30 || strlen($p) > 512 || !preg_match('/^[\x20-\x7E]+$/', $p)) return false;
        if (!str_starts_with($p, '000201') || !preg_match('/6304[0-9A-Fa-f]{4}$/', $p)) return false;
        $t = self::urai($p);
        if (!$t || ($t['58'] ?? '') !== 'ID' || !isset($t['59'])) return false;
        return strtoupper(substr($p, -4)) === self::crc16(substr($p, 0, -4));
    }
    public static function namaMerchant(string $p): string {
        return trim(self::urai($p)['59'] ?? '');
    }
    // QRIS dinamis: tag 01 = 12 (dinamis), tag 54 = nominal, CRC dihitung ulang
    public static function denganNominal(string $p, int $nominal): ?string {
        if ($nominal <= 0 || !self::sah($p)) return null;
        $t = self::urai($p);
        unset($t['63'], $t['54']);
        $t['01'] = '12';
        $t['54'] = (string)$nominal;
        ksort($t, SORT_STRING);   // urutan tag naik: 00, 01, 26..51, 52, 53, 54, 58, 59, 60, ...
        $teks = '';
        foreach ($t as $tag => $nilai) $teks .= $tag . sprintf('%02d', strlen($nilai)) . $nilai;
        $teks .= '6304';
        return $teks . self::crc16($teks);
    }
}
