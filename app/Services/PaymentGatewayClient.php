<?php
// Simulasi Payment Gateway QRIS Dinamis. Ganti isi buatQrisDinamis() dengan API gateway asli bila tersedia.
class PaymentGatewayClient {
    public const KUNCI = 'amigo-demo-key';   // kunci bersama untuk notifikasi (webhook)

    public static function buatQrisDinamis(string $id_order, int $total): string {
        // Format mirip payload QRIS: nominal dan nomor order ikut tertanam
        return '00020101021226670016ID.CO.AMIGO.WWW0118' . $id_order . '54' . str_pad((string)strlen((string)$total), 2, '0', STR_PAD_LEFT) . $total . '6304' . strtoupper(substr(md5($id_order . $total), 0, 4));
    }
}
