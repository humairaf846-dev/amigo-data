<?php
// Konfigurasi AMIGO. Nilai dapat diganti lewat file .env (lihat .env.example).
return [
    'app_name'   => 'AMIGO',
    'db_driver'  => getenv('DB_DRIVER') ?: 'sqlite',      // sqlite (default) atau mysql
    'sqlite_path'=> getenv('SQLITE_PATH') ?: __DIR__ . '/../storage/amigo.sqlite',   // SQLITE_PATH dipakai tes otomatis
    'mysql' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'db'   => getenv('DB_DATABASE') ?: 'amigo',
        'user' => getenv('DB_USERNAME') ?: 'root',
        'pass' => getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '',
    ],
    'demo_otp'   => (getenv('DEMO_OTP') ?: 'true') === 'true',  // true: kode OTP ditampilkan di halaman (tanpa SMTP)
    // true: tombol "Siapkan pesanan contoh" muncul di Riwayat Pesanan buyer (khusus demo ulasan). DEMO_TOOLS=false untuk mematikan.
    'demo_tools' => (getenv('DEMO_TOOLS') ?: 'true') === 'true',
    'otp_menit'  => 5,
    // Pengirim email OTP (Gmail: buat App Password di myaccount.google.com/apppasswords)
    'smtp' => [
        'host' => getenv('SMTP_HOST') ?: 'smtp.gmail.com',
        'port' => getenv('SMTP_PORT') ?: '465',
        'user' => getenv('SMTP_USER') ?: '',
        'pass' => str_replace(' ', '', getenv('SMTP_PASS') ?: ''),   // App Password Gmail boleh ditulis dengan spasi
        'from' => getenv('SMTP_FROM') ?: '',
        'nama' => getenv('SMTP_FROM_NAME') ?: 'AMIGO',
    ],
    'maks_foto'  => 5 * 1024 * 1024,
    // Admin AMIGO: QRIS untuk SEMUA pembayaran + WhatsApp untuk chat admin. Bisa diganti lewat .env.
    // ADMIN_QRIS=off mematikan QRIS admin (pembayaran kembali memakai Info Pembayaran tiap seller).
    'admin' => [
        'nama'         => getenv('ADMIN_NAMA') ?: 'Admin AMIGO',
        // Email (login) yang menjadi admin; boleh lebih dari satu, pisahkan dengan koma
        'email'        => array_filter(array_map('trim', explode(',', strtolower(getenv('ADMIN_EMAIL') ?: 'faizahumaira@student.ub.ac.id')))),
        'wa'           => getenv('ADMIN_WA') ?: '08197633468',
        'qris_payload' => getenv('ADMIN_QRIS') === 'off' ? '' : (getenv('ADMIN_QRIS') ?: '00020101021126690021ID.CO.BANKMANDIRI.WWW01189360000801588260510211715882605160303UKE51440014ID.CO.QRIS.WWW0215ID10243132950490303UKE5204274153033605802ID5918Hisuniverses Store6013Cimahi (Kota)61054051162070703A0163046229'),
        'qris_gambar'  => getenv('ADMIN_QRIS') === 'off' ? '' : (getenv('ADMIN_QRIS_GAMBAR') ?: 'assets/img/qris-admin.jpg'),
    ],
];
