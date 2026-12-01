<?php
// Controller status order (FHY - PS-30)
class StatusOrderController extends Controller {
    public function getStatusPesanan(string $id_order): void {
        $id = $this->wajibLogin();
        $s = Order::getStatusTerkini($id_order);
        if (!$s || ($s['order']['id_akun_buyer'] !== $id && $s['order']['id_seller'] !== $id)) { flash('error', 'Order tidak ditemukan.'); redirect('/riwayat'); }
        $s['judul'] = 'Status Order'; $s['sudah_ulas'] = Ulasan::cekUlasanOrder($id_order); $s['saya'] = $id;
        $s['bukti'] = BuktiPembayaran::terakhir($id_order);
        view('status_order', $s);
    }
    // Riwayat Pesanan dibedakan menurut role aktif: buyer melihat pembelian, seller melihat penjualan
    public function riwayatPesanan(): void {
        $id = $this->wajibPeran();
        if ($this->role() === 'seller') {
            $daftar = Order::getOrderSeller($id);
            $selesai = array_filter($daftar, fn($o) => $o['status_order'] === 'selesai');
            $profil = ProfilSeller::cari($id);
            view('riwayat_seller', ['judul' => 'Riwayat Pesanan', 'daftar' => $daftar,
                'ringkasan' => ['total' => count($daftar), 'selesai' => count($selesai),
                    'pendapatan' => array_sum(array_map(fn($o) => (int)$o['harga_item'], $selesai)),
                    'rating' => (float)($profil['rata_rata_rating'] ?? 0), 'ulasan' => (int)($profil['jumlah_ulasan'] ?? 0)]]);
            return;
        }
        $cfg = require CONFIG_PATH . '/config.php';
        view('riwayat', ['judul' => 'Riwayat Pesanan', 'daftar' => Order::getOrderBuyer($id),
            'siap_ulas' => Order::jumlahSiapDiulas($id), 'alat_demo' => (bool)$cfg['demo_tools']]);
    }
    // Khusus demo: membuat pesanan yang sudah selesai dan belum diulas untuk buyer yang sedang login
    public function siapkanContohUlasan(): void {
        $id = $this->wajibPeran();
        $cfg = require CONFIG_PATH . '/config.php';
        if (!$cfg['demo_tools'] || $this->role() !== 'buyer') { flash('error', 'Pesanan contoh hanya tersedia untuk buyer pada mode demo.'); redirect('/riwayat'); }
        $idOrder = Order::buatContohSelesai($id);
        if (!$idOrder) { flash('error', 'Belum ada tawaran seller yang bisa dipesan.'); redirect('/riwayat'); }
        flash('ok', 'Pesanan ' . $idOrder . ' sudah selesai dan siap diberi rating dan ulasan.');
        redirect('/riwayat');
    }
    // Khusus demo: memajukan tahap pengiriman (pada sistem nyata dilakukan seller/kurir)
    public function majukanStatusDemo(string $id_order): void {
        $id = $this->wajibLogin();
        $o = Order::cari($id_order);
        if ($o && ($o['id_akun_buyer'] === $id || $o['id_seller'] === $id)) {
            $i = array_search($o['status_order'], Order::STATUS, true);
            if ($i >= 1 && $i < count(Order::STATUS) - 1) Order::perbaruiStatusOrder($id_order, Order::STATUS[$i + 1]);
        }
        redirect('/order/' . $id_order);
    }
}
