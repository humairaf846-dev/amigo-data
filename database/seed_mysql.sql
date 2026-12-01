-- AMIGO - Data contoh (seed) | Kelompok 4
-- Isi disesuaikan dengan desain Figma (nama, postingan, foto). Jalankan SETELAH skema.
USE amigo;
-- Login: email @student.ub.ac.id apa pun, password bebas (kolom password di bawah tidak dipakai untuk login).

INSERT INTO AKUN (id_akun, email_ub, password, nama_pengguna) VALUES
('AK001','adinda.hiyat@student.ub.ac.id','$2y$10$HnQ8x9QiFMBLcAZappN22uYZsKKFuGXzzvdcN.dSPc0z7WNytwEMe','Adinda Hiyat'),
('AK002','udin.mujarot@student.ub.ac.id','$2y$10$HnQ8x9QiFMBLcAZappN22uYZsKKFuGXzzvdcN.dSPc0z7WNytwEMe','Udin Mujarot'),
('AK003','dinda.rahmawati@student.ub.ac.id','$2y$10$HnQ8x9QiFMBLcAZappN22uYZsKKFuGXzzvdcN.dSPc0z7WNytwEMe','Dinda Rahmawati'),
('AK004','rafi.ahmad@student.ub.ac.id','$2y$10$HnQ8x9QiFMBLcAZappN22uYZsKKFuGXzzvdcN.dSPc0z7WNytwEMe','Rafi Ahmad'),
('AK005','sinta.maharani@student.ub.ac.id','$2y$10$HnQ8x9QiFMBLcAZappN22uYZsKKFuGXzzvdcN.dSPc0z7WNytwEMe','Sinta Maharani'),
('AK006','bayu.kurniawan@student.ub.ac.id','$2y$10$HnQ8x9QiFMBLcAZappN22uYZsKKFuGXzzvdcN.dSPc0z7WNytwEMe','Bayu Kurniawan');

INSERT INTO OTP (id_otp, id_akun, kode_otp, waktu_dibuat, waktu_kedaluwarsa, status_otp) VALUES
('OT001','AK001','482913','2026-10-22 08:15:00','2026-10-22 08:20:00','terpakai'),
('OT002','AK002','731054','2026-10-22 09:00:00','2026-10-22 09:05:00','kedaluwarsa'),
('OT003','AK002','115387','2026-10-22 09:07:00','2026-10-22 09:12:00','terpakai');

INSERT INTO SESILOGIN (id_sesi, id_akun, token_sesi, role_aktif, waktu_login, status_sesi) VALUES
('SS001','AK001','tok_ak001_a1b2c3','seller','2026-10-22 08:16:10','berakhir'),
('SS002','AK002','tok_ak002_d4e5f6','buyer','2026-10-22 09:08:30','berakhir');

INSERT INTO KATEGORI (id_kategori, id_induk, nama_kategori) VALUES
('KT001',NULL,'Jastip'),
('KT002',NULL,'Preloved'),
('KT003','KT001','Makanan dan Minuman'),
('KT004','KT001','Titip Beli Barang'),
('KT005','KT002','Buku dan Alat Tulis'),
('KT006','KT002','Elektronik'),
('KT007','KT002','Pakaian'),
('KT008','KT002','Perabot Kos');

INSERT INTO PROFILSELLER (id_seller, nama_seller, rata_rata_rating, jumlah_ulasan) VALUES
('AK001','Adinda Hiyat',4.7,3),
('AK003','Dinda Rahmawati',0.0,0),
('AK004','Rafi Ahmad',0.0,0),
('AK005','Sinta Maharani',0.0,0),
('AK006','Bayu Kurniawan',0.0,0);

INSERT INTO POSTINGAN (id_postingan, id_akun, id_kategori, id_subkategori, jenis_postingan, judul, deskripsi, harga, fakultas, foto_produk, lokasi, status_postingan, waktu_dibuat) VALUES
('PS001','AK001','KT002','KT005','tawaran','Buku Basis Data','Kondisi 90%, tidak ada coretan.',150000,'FILKOM','/uploads/basis-data.jpg','Perpustakaan Pusat UB','aktif','2026-10-20 14:30:00'),
('PS002','AK003','KT002','KT005','tawaran','Buku Kalkulus 2','Buku Kalkulus jilid 2, masih lengkap dan bersih.',100000,'FMIPA','/uploads/kalkulus.jpg','Gedung FMIPA','aktif','2026-10-21 10:00:00'),
('PS003','AK003','KT001','KT003','tawaran','Titip Boba FILKOM','Titip beli boba, diantar ke Gedung FILKOM.',20000,'FILKOM','/uploads/boba.jpg','Gedung FILKOM','aktif','2026-10-22 09:30:00'),
('PS004','AK004','KT001','KT003','tawaran','Titip Mie Udon','Titip beli mie udon, diantar ke area kampus.',68000,'FEB','/uploads/udon.jpg','Kantin FEB','aktif','2026-10-22 11:00:00'),
('PS005','AK005','KT001','KT003','tawaran','Titip Kopi Janji','Titip beli kopi, bisa pilih varian.',15000,'FT','/uploads/kopi-janji.jpg','Gedung FT','aktif','2026-10-22 13:15:00'),
('PS006','AK006','KT001','KT003','tawaran','Titip Seblak Teras','Titip beli seblak, level pedas bisa request.',17500,'FIA','/uploads/seblak.jpg','Gedung FIA','aktif','2026-10-22 15:40:00'),
('PS007','AK001','KT001','KT004','tawaran','Jastip Print Skripsi','Print dan jilid skripsi, antar ke fakultas.',25000,'FILKOM','/uploads/print-skripsi.jpg','Gedung FILKOM','aktif','2026-10-18 08:00:00'),
('PS008','AK001','KT002','KT006','tawaran','Kalkulator Casio fx','Masih mulus, lengkap dengan cover.',120000,'FT','/uploads/kalkulator.jpg','Gedung FT','terjual','2026-10-10 09:10:00'),
('PS009','AK001','KT002','KT008','tawaran','Meja Lipat Kos','Meja lipat kayu, kokoh, cocok untuk kos.',60000,'FP','/uploads/meja-lipat.jpg','Area FP','aktif','2026-10-19 16:00:00'),
('PS010','AK004','KT001','KT003','request','Cari Titip Mie Gacoan','Cari yang bisa titip Mie Gacoan level 2.',15000,'FILKOM','/uploads/mie-gacoan.jpg','Gedung FILKOM','aktif','2026-10-23 11:20:00'),
('PS011','AK005','KT002','KT006','request','Butuh Kalkulator','Cari kalkulator scientific bekas untuk kuliah.',120000,'FT','/uploads/kalkulator.jpg','Gedung FT','aktif','2026-10-23 12:45:00'),
('PS012','AK006','KT001','KT004','request','Titip Print Skripsi','Butuh jastip print skripsi 120 halaman.',25000,'FIA','/uploads/print-skripsi.jpg','Gedung FIA','aktif','2026-10-23 14:00:00');

INSERT INTO INFOPEMBAYARAN (id_seller, gambar_qris, keterangan, diperbarui) VALUES
('AK001',NULL,'DANA 0812-0000-0000 a.n. Adinda Hiyat (contoh, ganti dengan nomor asli)','2026-10-20 08:00:00');

INSERT INTO BOOKMARK (id_bookmark, id_akun, id_postingan, kategori, waktu_disimpan) VALUES
('BM001','AK002','PS007','jastip','2026-10-21 09:05:00'),
('BM002','AK002','PS002','preloved','2026-10-21 11:30:00'),
('BM003','AK002','PS003','jastip','2026-10-22 10:00:00');

INSERT INTO RUANGCHAT (id_ruang_chat, id_buyer, id_seller, id_postingan, waktu_dibuat) VALUES
('RC001','AK002','AK001','PS001','2026-10-21 09:10:00');

INSERT INTO PESANCHAT (id_pesan, id_ruang_chat, id_pengirim, isi_pesan, waktu_kirim, status_pesan) VALUES
('PC001','RC001','AK002','Kak, bukunya masih ada?','2026-10-21 09:11:00','dibaca'),
('PC002','RC001','AK001','Masih ada kok, kondisi 90%','2026-10-21 09:12:00','dibaca'),
('PC003','RC001','AK002','Boleh COD di FILKOM?','2026-10-21 09:13:00','dibaca'),
('PC004','RC001','AK001','Boleh, besok jam 10 ya','2026-10-21 09:14:00','terkirim');

INSERT INTO `ORDER` (id_order, id_akun_buyer, id_postingan, jumlah, catatan, lokasi_antar, harga_item, biaya_layanan, total_harga, status_order, waktu_dibuat) VALUES
('OD001','AK002','PS001',1,'Dibungkus plastik','Gedung FILKOM lt. 1',150000,2000,152000,'selesai','2026-10-23 10:00:00'),
('OD002','AK002','PS007',1,NULL,'Gedung FILKOM',25000,2000,27000,'selesai','2026-10-18 10:00:00'),
('OD003','AK002','PS008',1,NULL,'Gedung FT',120000,2000,122000,'selesai','2026-10-10 10:00:00'),
('OD004','AK005','PS007',1,NULL,'Gedung FT',25000,2000,27000,'selesai','2026-10-19 10:00:00'),
('OD005','AK006','PS001',1,NULL,'Gedung FIA',150000,2000,152000,'selesai','2026-10-20 15:00:00');

INSERT INTO PEMBAYARAN (id_pembayaran, id_order, kode_qris, total_bayar, status_pembayaran, waktu_bayar) VALUES
('PB001','OD001','00020101021226670016ID.CO.AMIGO.WWW01',152000,'berhasil','2026-10-23 10:05:00'),
('PB002','OD002','00020101021226670016ID.CO.AMIGO.WWW02',27000,'berhasil','2026-10-18 10:05:00'),
('PB003','OD003','00020101021226670016ID.CO.AMIGO.WWW03',122000,'berhasil','2026-10-10 10:05:00'),
('PB004','OD004','00020101021226670016ID.CO.AMIGO.WWW04',27000,'berhasil','2026-10-19 10:05:00'),
('PB005','OD005','00020101021226670016ID.CO.AMIGO.WWW05',152000,'berhasil','2026-10-20 15:05:00');

INSERT INTO ULASAN (id_ulasan, id_order, id_seller, id_buyer, rating, teks_ulasan, waktu_ulasan) VALUES
('UL001','OD002','AK001','AK002',5,'Seller ramah dan barang sesuai deskripsi','2026-10-19 16:20:00'),
('UL002','OD004','AK001','AK005',5,'Respon cepat, COD lancar','2026-10-20 10:00:00'),
('UL003','OD005','AK001','AK006',4,'Barang oke, sedikit telat 10 menit','2026-10-21 09:00:00');
