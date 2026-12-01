<?php
// Controller pembayaran QRIS (MHS - PS-28, PS-29)
class PembayaranController extends Controller {
    // PS-28: buat QRIS dinamis lewat payment gateway (idempoten: pakai pembayaran 'menunggu' yang sudah ada)
    public function bayarOrder(string $id_order): void {
        $id = $this->wajibLogin();
        $o = Order::cari($id_order);
        if (!$o || $o['id_akun_buyer'] !== $id) { flash('error', 'Order tidak ditemukan.'); redirect('/riwayat'); }
        if ($o['status_order'] !== 'menunggu_pembayaran') { flash('error', 'Order ini tidak sedang menunggu pembayaran.'); redirect('/order/' . $id_order); }
        $bukti = BuktiPembayaran::terakhir($id_order);
        if ($bukti && $bukti['status_bukti'] === 'menunggu') { flash('ok', 'Bukti pembayaran sedang diperiksa seller.'); redirect('/order/' . $id_order); }
        $pb = Pembayaran::getByOrder($id_order);
        if ($pb && $pb['status_pembayaran'] === 'menunggu' && isset($_GET['ulang'])) {   // Bayar Ulang: QRIS lama dibatalkan, buat yang baru
            Pembayaran::perbaruiStatusPembayaran($id_order, 'kedaluwarsa'); $pb = null;
        }
        if (!$pb || $pb['status_pembayaran'] !== 'menunggu') {
            $kode = PaymentGatewayClient::buatQrisDinamis($id_order, Order::getTotalOrder($id_order));
            Pembayaran::simpanPembayaran($id_order, $kode, Order::getTotalOrder($id_order));
            $pb = Pembayaran::getByOrder($id_order);
        }
        // QRIS admin dipakai untuk semua pembayaran; bila dimatikan (ADMIN_QRIS=off) pakai Info Pembayaran seller
        $adm = admin();
        if (!empty($adm['qris_payload']) && Qris::sah($adm['qris_payload'])) {
            $info = ['gambar_qris' => $adm['qris_gambar'], 'keterangan' => null, 'qris_payload' => $adm['qris_payload']];
            $penerima = Qris::namaMerchant($adm['qris_payload']) . ' (' . $adm['nama'] . ')';
        } else {
            $info = InfoPembayaran::cari($o['id_seller']);
            $penerima = $o['nama_seller'];
        }
        // QRIS + nominal pesanan ini (null bila hanya ada QR statis / rekening)
        $dinamis = !empty($info['qris_payload']) ? Qris::denganNominal($info['qris_payload'], (int)$pb['total_bayar']) : null;
        view('pembayaran_qris', ['judul' => 'Pembayaran', 'o' => $o, 'pb' => $pb, 'bukti' => $bukti, 'info' => $info, 'qris_dinamis' => $dinamis, 'penerima' => $penerima]);
    }
    // PS-29: notifikasi dari gateway (webhook). Di demo dikirim lewat tombol simulasi.
    public function terimaNotifikasiPembayaran(string $id_order): void {
        if (!hash_equals(PaymentGatewayClient::KUNCI, $_POST['kunci'] ?? '')) { http_response_code(403); exit('Kunci tidak valid'); }
        $status = $_POST['status'] ?? '';
        $o = Order::cari($id_order); $pb = Pembayaran::getByOrder($id_order);
        if (!$o || !$pb || $pb['status_pembayaran'] !== 'menunggu') { flash('error', 'Tidak ada pembayaran yang menunggu.'); redirect('/riwayat'); }
        if (!Pembayaran::perbaruiStatusPembayaran($id_order, $status)) { flash('error', 'Status notifikasi tidak dikenal.'); redirect('/pembayaran/' . $id_order); }
        if ($status === 'berhasil') {
            Order::perbaruiStatusOrder($id_order, 'diproses');
            flash('ok', 'Pembayaran berhasil. Pesananmu sedang diproses.'); redirect('/order/' . $id_order);
        }
        flash('error', 'Pembayaran ' . $status . '. Silakan coba bayar lagi.'); redirect('/pembayaran/' . $id_order);
    }
}
