# AMIGO - Aplikasi Jastip & Preloved Mahasiswa UB (Kelompok 4)

Aplikasi PHP native (arsitektur MVC) untuk Modul 3 Praktikum Rekayasa Sistem Informasi.

## Cara menjalankan
1. Pasang **PHP 8.1 atau lebih baru** (ekstensi `pdo_sqlite` aktif; bawaan di kebanyakan instalasi).
2. Isi pengirim email OTP di `.env` (lihat bagian *Mengirim OTP lewat Gmail*).
3. Pilih salah satu:
   - **Hanya di laptop sendiri** — Mac/Linux: `./jalankan.sh` · Windows: klik dua kali `jalankan.bat`, lalu buka http://127.0.0.1:8000
   - **Dibagikan ke teman (link internet)** — Mac: `./bagikan.sh` (butuh `cloudflared`: `brew install cloudflared`).
     Link `https://….trycloudflare.com` muncul di Terminal dan disimpan di `storage/link.txt`.
     Link aktif selama jendela Terminal terbuka dan laptop menyala, dan **berganti** setiap kali dijalankan ulang.

Di Safari, ketik alamat lengkap dengan `http://` supaya tidak diubah menjadi https.
Database **SQLite** dibuat otomatis (`storage/amigo.sqlite`) berikut data contoh, jadi tidak perlu instal MySQL.

## Tampilan HP & laptop
Satu aplikasi, tampilan menyesuaikan perangkat:
- **HP** — mengikuti desain Figma: kolom tunggal, menu bawah berbentuk pil.
- **Laptop / tablet lebar (≥ 960 px)** — menu atas, kartu berkolom banyak, detail dua kolom, login dua sisi; diperbesar 1,3× di layar lebar.

### Pasang di HP seperti aplikasi (PWA)
Buka link AMIGO di HP (harus **https**, misalnya link dari `./bagikan.sh`), lalu:
- **Android (Chrome):** tekan **Pasang** pada kartu "Pasang AMIGO di HP kamu" (atau menu ⋮ → *Instal aplikasi*).
- **iPhone (Safari):** tombol **Bagikan** → **Tambahkan ke Layar Utama** → **Tambah**.

Ikon AMIGO muncul di layar HP dan terbuka layar penuh tanpa bilah browser. Tampilan (CSS, ikon, gambar) disimpan di HP supaya cepat;
halaman berisi data pribadi tidak disimpan. Bila internet putus, tampil halaman "Kamu sedang offline".
Setelah mengubah CSS/gambar, naikkan `VERSI` di `public/sw.js` supaya HP pengguna memuat versi baru.

## Login
- Hanya email **`@student.ub.ac.id`**. Password apa pun diterima.
- Email yang belum terdaftar otomatis dibuatkan akun (nama diambil dari bagian depan email, misal `budi.santoso@...` jadi "Budi Santoso").
- Setelah login, kode OTP 6 digit dikirim ke email tersebut (berlaku 5 menit).

## Mengirim OTP lewat Gmail
1. Di akun Google pengirim, aktifkan **Verifikasi 2 Langkah**.
2. Buka https://myaccount.google.com/apppasswords, buat App Password (16 huruf).
3. Salin `.env.example` menjadi `.env`, lalu isi:
   ```
   SMTP_USER=emailpengirim@gmail.com
   SMTP_PASS=abcd efgh ijkl mnop
   DEMO_OTP=false
   ```
4. Jalankan ulang aplikasi. Kalau pengiriman gagal, alasannya dicatat di `storage/mail.log`.

## Akun contoh (dari data seed, sesuai desain Figma)
Password bebas. Email `@student.ub.ac.id` lain juga bisa, akunnya dibuat otomatis.

| Email | Nama | Peran di data contoh |
|---|---|---|
| adinda.hiyat@student.ub.ac.id | Adinda Hiyat | Seller (Buku Basis Data, Print Skripsi, Meja Lipat) |
| udin.mujarot@student.ub.ac.id | Udin Mujarot | Buyer (punya riwayat pesanan & bookmark) |
| dinda.rahmawati@student.ub.ac.id | Dinda Rahmawati | Seller (Buku Kalkulus 2, Titip Boba) |
| rafi.ahmad@student.ub.ac.id | Rafi Ahmad | Seller/Buyer |
| sinta.maharani@student.ub.ac.id | Sinta Maharani | Seller/Buyer |
| bayu.kurniawan@student.ub.ac.id | Bayu Kurniawan | Seller/Buyer |

Gambar ilustrasi (kategori, role, avatar) ada di `public/assets/img/`, foto produk contoh di `public/uploads/`; keduanya diambil dari file desain.

Seller membuat postingan **tawaran**, Buyer membuat postingan **request** (tombol di beranda masing-masing).

## Alur pembayaran
1. Seller mengatur **Info Pembayaran** (Profil → Info Pembayaran): unggah gambar QRIS miliknya dan/atau tulis nomor rekening / e-wallet.
   QR dibaca otomatis di browser. Bila itu **QRIS standar** (ada logo QRIS), aplikasi membuat **QRIS dinamis** untuk tiap pesanan:
   nominal pesanan sudah terisi di QR, buyer tinggal scan & bayar. QR non-QRIS tetap ditampilkan, buyer mengetik nominal sendiri.
2. Buyer memesan → halaman Pembayaran menampilkan QRIS/rekening seller → buyer membayar lalu **mengirim foto bukti transfer**.
3. Seller membuka **Pesanan Masuk** (Profil, banner di beranda, atau menu "Pesanan" di laptop), memeriksa bukti, lalu **Terima** atau **Tolak** (dengan alasan; buyer bisa kirim ulang).
4. Setelah diterima, seller memajukan pesanan: Diproses → Diserahkan ke Kurir → Transit → Sedang Dikirim → Selesai. Buyer lalu bisa memberi ulasan.

Foto bukti disimpan di `storage/bukti/` (bukan folder publik) dan hanya bisa dibuka buyer & seller pesanan itu.

## Admin (QRIS Hisuniverses Store)
- Selama QRIS admin aktif (bawaan; atur di `config/config.php` atau `.env`: `ADMIN_QRIS`, `ADMIN_WA`, `ADMIN_EMAIL`), **semua pembayaran masuk ke QRIS admin** dengan nominal otomatis.
- Bukti pembayaran **diverifikasi admin**: pilih role **Seller**, lalu Profil → *Verifikasi Pembayaran (Admin)* (menu ini tidak tampil saat role Buyer). Admin mencocokkan dengan notifikasi uang masuk di aplikasi merchant, lalu **Terima/Tolak**. Seller baru memproses pesanan setelah diterima.
- Admin mendapat **email** setiap ada bukti baru (bila Gmail pengirim sudah diatur); buyer juga bisa menekan *Kabari Admin via WhatsApp*.
- Setelah diterima, buyer/seller/admin bisa membuka **Kuitansi Pembayaran** (status LUNAS, bisa disimpan sebagai PDF).
- Email admin bawaan: `faizahumaira@student.ub.ac.id` (ganti / tambah dengan `ADMIN_EMAIL=a@student.ub.ac.id,b@student.ub.ac.id`).
- Chat Admin via WhatsApp ada di halaman **Chat** dan halaman pembayaran.

## Tampilan menurut role
- **Profil**: role *Buyer* hanya melihat Postingan Saya, Riwayat Pembelian, Bookmark, Ganti Role, Logout. Role *Seller* melihat Postingan Saya, Pesanan Masuk, Info Pembayaran (QRIS), Riwayat Penjualan, Profil Seller & Ulasan Saya (dan Verifikasi Pembayaran bila akunnya admin).
- **Riwayat Pesanan**: Buyer melihat pembeliannya (status, total bayar, tombol *Beri Ulasan*). Seller melihat penjualannya (nama pembeli, pendapatan, ulasan yang diterima, ringkasan pesanan/selesai/pendapatan/rating).

## Demo ulasan (rating dan ulasan)
Ulasan hanya bisa diberikan pada pesanan **Selesai** yang **belum diulas**. Di Riwayat Pesanan buyer:
- bila ada pesanan seperti itu, muncul banner *Pesanan siap diulas* dan tombol **Beri Ulasan**;
- bila belum ada, muncul tombol **Siapkan pesanan contoh**. Satu klik membuat pesanan yang sudah lunas dan selesai, jadi demo ulasan bisa langsung jalan di akun mana pun.
Tombol ini bisa dimatikan dengan `DEMO_TOOLS=false` di `.env`. Akun contoh `udin.mujarot@student.ub.ac.id` juga punya satu pesanan siap diulas (OD001) pada database baru.

## Keamanan & batasan
- Kirim OTP dibatasi: 10× per email per jam, 60× per jaringan per jam, jeda 60 detik selama kode lama masih aktif.
- Salah memasukkan OTP 5× → kode dibatalkan, harus minta kode baru.
- Error tidak ditampilkan ke pengunjung; detailnya dicatat di `storage/error.log`.
- Unggahan foto produk, QRIS, dan bukti maks. 5 MB (JPG/PNG/WEBP).
- Simulasi webhook payment gateway (`/pembayaran/notifikasi`) hanya aktif untuk tes otomatis (`DEMO_GATEWAY=true`).

## Memakai MySQL (opsional)
1. Buat database dan impor `database/schema_mysql.sql` lalu `database/seed_mysql.sql`.
2. Salin `.env.example` menjadi `.env`, isi `DB_DRIVER=mysql` dan kredensialnya.

> Jalur MySQL belum diuji pada server MySQL sungguhan; pengujian otomatis dilakukan pada SQLite.

## Struktur
```
public/            index.php (front controller), manifest.json + sw.js + offline.html (PWA), assets/, uploads/
app/Core/          Database, Controller dasar, helpers
app/Models/        14 entitas (12 entitas Class Diagram + BuktiPembayaran, InfoPembayaran)
app/Controllers/   11 controller sesuai Class Diagram + BuktiPembayaranController, InfoPembayaranController
app/Services/      OtpService, SmtpMailer, Qris (QRIS statis -> dinamis), PaymentGatewayClient
app/Views/         tampilan UI-01 s.d. UI-23
database/          skema MySQL & SQLite + data contoh
storage/           database SQLite, foto bukti pembayaran, log (mail, error, server)
tests/smoke.sh     lebih dari 75 uji alur utama (login, OTP, pesan, QRIS dinamis, QRIS admin, bukti bayar, verifikasi admin, kuitansi, ulasan)
```
Uji cepat: `bash tests/smoke.sh` — memakai database terpisah (`storage/tes.sqlite`), data aplikasi tidak terhapus.

## Pembagian kode per anggota
- **MHS**: BookmarkController, PembayaranController (+ Akun, Bookmark, Pembayaran)
- **FHY**: PostinganController, ChatController, StatusOrderController (+ Postingan, RuangChat, PesanChat)
- **DRT**: PenelusuranKategoriController, OrderController, PemilihanRoleController (+ Kategori, Order, SesiLogin)
- **NKP**: AutentikasiController, PencarianController, UlasanController (+ OTP, Ulasan, ProfilSeller)
