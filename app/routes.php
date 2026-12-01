<?php
// Daftar rute AMIGO: [metode, pola URL, 'Controller@aksi']
return [
    ['GET',  '/',                          'AutentikasiController@halamanAwal'],          // UI-01
    ['GET',  '/login',                     'AutentikasiController@formLogin'],            // UI-02
    ['GET',  '/unduh',                     'AutentikasiController@unduh'],                // halaman unduh / pasang aplikasi
    ['POST', '/login',                     'AutentikasiController@validasiLogin'],
    ['GET',  '/otp',                       'AutentikasiController@formOtp'],              // UI-03
    ['POST', '/otp',                       'AutentikasiController@verifikasiKodeOTP'],
    ['POST', '/otp/kirim-ulang',           'AutentikasiController@kirimUlangOtp'],
    ['POST', '/logout',                    'AutentikasiController@logout'],
    ['GET',  '/profil',                    'AutentikasiController@profil'],               // UI-04
    ['GET',  '/role',                      'PemilihanRoleController@formRole'],           // UI-05
    ['POST', '/role',                      'PemilihanRoleController@pilihRole'],
    ['GET',  '/home/seller',               'PemilihanRoleController@homeSeller'],         // UI-06
    ['GET',  '/home/buyer',                'PemilihanRoleController@homeBuyer'],          // UI-07
    ['GET',  '/kategori',                  'PenelusuranKategoriController@getKategoriUtama'],   // UI-08
    ['GET',  '/postingan',                 'PenelusuranKategoriController@filterPostingan'],    // UI-09
    ['GET',  '/cari',                      'PencarianController@cariPostingan'],          // UI-10
    ['GET',  '/postingan/baru',            'PostinganController@bukaFormPostingan'],      // UI-13
    ['POST', '/postingan',                 'PostinganController@publikasikanPostingan'],
    ['GET',  '/saya',                      'PostinganController@getPostinganSaya'],       // UI-14
    ['GET',  '/postingan/(PS\d+)',         'PostinganController@getDetailPostingan'],     // UI-11
    ['GET',  '/postingan/(PS\d+)/ubah',    'PostinganController@getDataPostingan'],       // UI-15
    ['POST', '/postingan/(PS\d+)/ubah',    'PostinganController@ubahPostingan'],
    ['POST', '/postingan/(PS\d+)/hapus',   'PostinganController@hapusPostingan'],
    ['POST', '/bookmark/(PS\d+)',          'BookmarkController@simpanBookmark'],
    ['GET',  '/bookmark',                  'BookmarkController@getDaftarBookmark'],       // UI-12
    ['GET',  '/chat',                      'ChatController@daftarChat'],
    ['GET',  '/ruang/(RC\d+)',            'ChatController@bukaRuang'],
    ['GET',  '/chat/(PS\d+)',              'ChatController@bukaChat'],                    // UI-16
    ['POST', '/chat/(RC\d+)/kirim',        'ChatController@kirimPesan'],
    ['GET',  '/pesan/(PS\d+)',             'OrderController@bukaFormPesanan'],            // UI-17
    ['POST', '/pesan/(PS\d+)',             'OrderController@lanjutkanPemesanan'],
    ['GET',  '/konfirmasi',                'OrderController@halamanKonfirmasi'],          // UI-18
    ['POST', '/konfirmasi',                'OrderController@konfirmasiOrder'],
    ['GET',  '/pembayaran/(OD\d+)',        'PembayaranController@bayarOrder'],            // UI-19
    ['POST', '/pembayaran/notifikasi/(OD\d+)', 'PembayaranController@terimaNotifikasiPembayaran'],
    ['GET',  '/pembayaran/(OD\d+)/bukti',  'BuktiPembayaranController@formBukti'],        // kirim bukti pembayaran (buyer)
    ['POST', '/pembayaran/(OD\d+)/bukti',  'BuktiPembayaranController@kirimBukti'],
    ['GET',  '/bukti/(BP\d+)',             'BuktiPembayaranController@gambar'],
    ['GET',  '/seller/pembayaran',         'InfoPembayaranController@form'],              // QRIS / rekening milik seller
    ['POST', '/seller/pembayaran',         'InfoPembayaranController@simpan'],
    ['GET',  '/seller/pesanan',            'BuktiPembayaranController@pesananMasuk'],     // pesanan masuk (seller)
    ['GET',  '/seller/pesanan/(OD\d+)',    'BuktiPembayaranController@detailPesanan'],
    ['POST', '/seller/pesanan/(OD\d+)/terima', 'BuktiPembayaranController@terimaBukti'],
    ['POST', '/seller/pesanan/(OD\d+)/tolak',  'BuktiPembayaranController@tolakBukti'],
    ['POST', '/seller/pesanan/(OD\d+)/proses', 'BuktiPembayaranController@prosesLanjut'],
    ['GET',  '/admin/pembayaran',          'AdminController@daftar'],                     // verifikasi pembayaran (admin)
    ['GET',  '/admin/pembayaran/(OD\d+)',  'AdminController@detail'],
    ['POST', '/admin/pembayaran/(OD\d+)/terima', 'AdminController@terima'],
    ['POST', '/admin/pembayaran/(OD\d+)/tolak',  'AdminController@tolak'],
    ['GET',  '/order/(OD\d+)/kuitansi',    'AdminController@kuitansi'],                   // kuitansi LUNAS
    ['GET',  '/order/(OD\d+)',             'StatusOrderController@getStatusPesanan'],     // UI-20
    ['POST', '/demo/status/(OD\d+)',       'StatusOrderController@majukanStatusDemo'],
    ['POST', '/demo/pesanan-contoh',       'StatusOrderController@siapkanContohUlasan'],
    ['GET',  '/riwayat',                   'StatusOrderController@riwayatPesanan'],       // UI-21
    ['GET',  '/ulasan/(OD\d+)',            'UlasanController@bukaFormUlasan'],            // UI-22
    ['POST', '/ulasan/(OD\d+)',            'UlasanController@kirimUlasan'],
    ['GET',  '/seller/(AK\d+)',            'UlasanController@profilSeller'],              // UI-23
];
