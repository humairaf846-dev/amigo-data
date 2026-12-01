#!/usr/bin/env bash
# Uji asap (smoke test) alur utama AMIGO. Jalankan: bash tests/smoke.sh  (server otomatis dinyalakan di port 8765)
cd "$(dirname "$0")/.."
# Memakai database terpisah (storage/tes.sqlite) supaya data aplikasi yang sedang berjalan tidak terhapus
export SQLITE_PATH="$PWD/storage/tes.sqlite"; rm -f "$SQLITE_PATH"
PHPOPS=""; php -r 'echo 1;' 2>&1 | grep -q -i "startup\|warning" && PHPOPS="-n"   # php.ini rusak (sisa Herd) -> tanpa php.ini
DEMO_OTP=true DEMO_GATEWAY=true SMTP_USER= ADMIN_QRIS=off php $PHPOPS -S 127.0.0.1:8765 -t public public/index.php >/dev/null 2>&1 & SRV=$!
trap 'kill $SRV 2>/dev/null' EXIT; sleep 1
U=http://127.0.0.1:8765; J=$(mktemp); GAGAL=0
tok(){ grep -o 'name="_csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }
get(){ curl -s -b $J -c $J "$U$1"; }
post(){ local p=$1; shift; local t; t=$(get "${CSRF_FROM:-/login}" | tok); curl -s -b $J -c $J -o /dev/null -w "%{http_code}" -d "_csrf=$t" "$@" "$U$p"; }
cek(){ if echo "$2" | grep -q "$3"; then echo "OK    $1"; else echo "GAGAL $1"; GAGAL=1; fi; }
login(){ # $1 email
  CSRF_FROM=/login post /login --data-urlencode "email_ub=$1" --data-urlencode "password=password123" >/dev/null
  local kode; kode=$(grep "ke=$1 " storage/mail.log | tail -1 | sed 's/.*kamu: \([0-9]\{6\}\).*/\1/')
  CSRF_FROM=/otp post /otp -d "kode_otp=$kode" >/dev/null; }

printf '\x89PNG\r\n\x1a\n' > /tmp/x.png; python3 - <<'PY'
import struct,zlib
def ch(t,d): c=struct.pack('>I',len(d))+t+d; return c+struct.pack('>I',zlib.crc32(t+d)&0xffffffff)
raw=zlib.compress(b'\x00\xff\x80\x80'); open('/tmp/x.png','wb').write(b'\x89PNG\r\n\x1a\n'+ch(b'IHDR',struct.pack('>IIBBBBB',1,1,8,2,0,0,0))+ch(b'IDAT',zlib.compress(b'\x00\xff\x80\x80'))+ch(b'IEND',b''))
PY

# --- Buyer: Udin (AK002)
login udin.mujarot@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
cek "Beranda buyer"        "$(get /home/buyer)" "Tawaran dari Seller"
cek "PS-05 kategori utama"          "$(get /kategori)" "Jastip"
cek "PS-07 filter kategori"   "$(get '/postingan?kategori=KT001&sub=KT003')" "Jastip"
cek "PS-08 cari"              "$(get '/cari?q=a')" "Pencarian\|kartu"
cek "PS-09 reset"             "$(curl -s -L -b $J -c $J "$U/cari?reset=1")" "Reset"
cek "PS-17 detail postingan"            "$(get /postingan/PS001)" "Pesan Sekarang"
CSRF_FROM=/postingan/PS001 post /bookmark/PS001 >/dev/null
cek "PS-10/11 bookmark"          "$(get /bookmark)" "PS001\|🔖"
CSRF_FROM=/chat/PS001 get /chat/PS001 >/dev/null
RC=$(get /chat/PS001 | grep -o '/chat/RC[0-9]*/kirim' | head -1)
CSRF_FROM=/chat/PS001 post "$RC" -d "isi_pesan=Halo kak, ready?" >/dev/null
cek "PS-21/22 chat"              "$(get /chat/PS001)" "Halo kak"
CSRF_FROM=/pesan/PS001 post /pesan/PS001 -d jumlah=2 -d lokasi_antar=FILKOM -d catatan=tes >/dev/null
cek "PS-24/26 konfirmasi"        "$(get /konfirmasi)" "Total"
CSRF_FROM=/konfirmasi post /konfirmasi >/dev/null
ID=$(get /riwayat | grep -o 'order/OD[0-9]*' | sort -r | head -1 | sed 's#order/##')
cek "PS-27/28 QRIS ($ID)"        "$(get /pembayaran/$ID)" "Total yang harus dibayar"
CSRF_FROM=/pembayaran/$ID post /pembayaran/notifikasi/$ID -d kunci=amigo-demo-key -d status=berhasil >/dev/null
cek "PS-29 status diproses"   "$(get /order/$ID)" "Diproses"
for i in 1 2 3 4; do CSRF_FROM=/profil post /demo/status/$ID >/dev/null; done
cek "PS-30 status selesai"  "$(get /order/$ID)" "/ulasan/$ID"
CSRF_FROM=/ulasan/$ID post /ulasan/$ID -d rating=5 -d "teks_ulasan=Mantap" >/dev/null
cek "PS-31/32 ulasan tersimpan"  "$(get /seller/AK001)" "Mantap"
cek "ulasan ganda ditolak"    "$(curl -s -L -b $J -c $J "$U/ulasan/$ID")" "sudah diulas\|Sudah diulas"
cek "daftar chat"            "$(get /chat)" "Halo kak"
CSRF_FROM=/profil post /logout >/dev/null
cek "PS-03 logout"            "$(get /home/buyer | head -c 300; curl -s -L -b $J "$U/home/buyer")" "Selamat datang"

# --- Bukti pembayaran: Udin (buyer) membeli Buku Kalkulus 2 milik Dinda (AK003)
login udin.mujarot@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
CSRF_FROM=/pesan/PS002 post /pesan/PS002 -d jumlah=1 -d lokasi_antar=FMIPA -d catatan= >/dev/null
CSRF_FROM=/konfirmasi post /konfirmasi -d aksi=simpan >/dev/null
OB=$(get /riwayat | grep -o 'order/OD[0-9]*' | sort -r | head -1 | sed 's#order/##')
cek "QRIS punya tombol kirim bukti" "$(get /pembayaran/$OB)" "Kirim Bukti"
T=$(get /pembayaran/$OB/bukti | tok)
curl -s -b $J -c $J -o /dev/null -F "_csrf=$T" -F bukti=@/tmp/x.png -F "catatan=Transfer DANA" "$U/pembayaran/$OB/bukti"
cek "bukti terkirim ($OB)"     "$(get /order/$OB)" "Bukti pembayaran terkirim"
cek "riwayat: tunggu seller"   "$(get /riwayat)" "Menunggu konfirmasi seller"
T=$(get /profil | tok)
cek "kirim bukti dobel dicegah" "$(curl -s -L -b $J -c $J -F "_csrf=$T" "$U/pembayaran/$OB/bukti")" "Bukti pembayaran terkirim"
CSRF_FROM=/profil post /logout >/dev/null
login dinda.rahmawati@student.ub.ac.id
CSRF_FROM=/role post /role -d role=seller >/dev/null
cek "seller: banner cek bukti" "$(get /home/seller)" "Bukti pembayaran menunggu dicek"
cek "seller: pesanan masuk"    "$(get /seller/pesanan)" "Cek Bukti"
BP=$(get /seller/pesanan/$OB | grep -o '/bukti/BP[0-9]*' | head -1 | sed 's#/bukti/##')
cek "seller: lihat gambar bukti" "$(curl -s -b $J -o /dev/null -w '%{http_code} %{content_type}' "$U/bukti/$BP")" "200 image/png"
CSRF_FROM=/seller/pesanan/$OB post /seller/pesanan/$OB/tolak --data-urlencode "alasan=Nominal tidak sesuai" >/dev/null
cek "seller: tolak bukti"      "$(get /seller/pesanan/$OB)" "Nominal tidak sesuai"
CSRF_FROM=/profil post /logout >/dev/null
login udin.mujarot@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
cek "buyer: lihat alasan tolak" "$(get /order/$OB)" "Nominal tidak sesuai"
T=$(get /pembayaran/$OB/bukti | tok)
curl -s -b $J -c $J -o /dev/null -F "_csrf=$T" -F bukti=@/tmp/x.png "$U/pembayaran/$OB/bukti"
cek "buyer: kirim ulang bukti" "$(get /order/$OB)" "Bukti pembayaran terkirim"
CSRF_FROM=/profil post /logout >/dev/null
login adinda.hiyat@student.ub.ac.id
CSRF_FROM=/role post /role -d role=seller >/dev/null
BP2=$(php -n -r '$p=new PDO("sqlite:".getenv("SQLITE_PATH"));echo $p->query("SELECT id_bukti FROM BUKTIPEMBAYARAN ORDER BY id_bukti DESC LIMIT 1")->fetchColumn();')
cek "orang lain tak bisa lihat bukti" "$(curl -s -b $J -o /dev/null -w '%{http_code}' "$U/bukti/$BP2")" "404"
CSRF_FROM=/profil post /logout >/dev/null
login dinda.rahmawati@student.ub.ac.id
CSRF_FROM=/role post /role -d role=seller >/dev/null
CSRF_FROM=/seller/pesanan/$OB post /seller/pesanan/$OB/terima >/dev/null
cek "seller: terima -> diproses" "$(get /seller/pesanan/$OB)" "Lanjut ke: Diserahkan ke Kurir"
for i in 1 2 3 4; do CSRF_FROM=/seller/pesanan/$OB post /seller/pesanan/$OB/proses >/dev/null; done
cek "seller: proses sampai selesai" "$(get /seller/pesanan/$OB)" "Pesanan selesai"
CSRF_FROM=/profil post /logout >/dev/null
login udin.mujarot@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
cek "buyer: bisa beri ulasan"  "$(get /order/$OB)" "/ulasan/$OB"
CSRF_FROM=/profil post /logout >/dev/null

# --- Info pembayaran seller, keamanan OTP, halaman error
login dinda.rahmawati@student.ub.ac.id
CSRF_FROM=/role post /role -d role=seller >/dev/null
cek "seller: pengingat atur QRIS" "$(get /home/seller)" "Atur QRIS"
T=$(get /seller/pembayaran | tok)
# QR palsu (bukan QRIS) -> disimpan sebagai QR statis, tanpa nominal otomatis
curl -s -b $J -c $J -o /dev/null -F "_csrf=$T" -F qris=@/tmp/x.png -F "qris_payload=https://contoh.com/bukan-qris" -F "keterangan=GoPay 0899-1111 a.n. Dinda" "$U/seller/pembayaran"
cek "QR bukan QRIS -> statis"  "$(get /seller/pembayaran)" "QR statis"
# QRIS sah (contoh fiktif, CRC benar) -> QRIS dinamis aktif
STATIS=$(php -n -r 'require "app/Services/Qris.php"; $t=fn($a,$v)=>$a.sprintf("%02d",strlen($v)).$v; $i=$t("00","01").$t("01","11").$t("26",$t("00","ID.CO.CONTOH.WWW").$t("01","936000000000000001")).$t("52","5814").$t("53","360").$t("58","ID").$t("59","DINDA TOKO").$t("60","MALANG")."6304"; echo $i.Qris::crc16($i);')
T=$(get /seller/pembayaran | tok)
curl -s -b $J -c $J -o /dev/null -F "_csrf=$T" -F qris=@/tmp/x.png -F "qris_payload=$STATIS" -F "keterangan=GoPay 0899-1111 a.n. Dinda" "$U/seller/pembayaran"
cek "seller: simpan QRIS"      "$(get /seller/pembayaran)" "GoPay 0899-1111"
cek "QRIS sah -> dinamis aktif" "$(get /seller/pembayaran)" "QRIS dinamis aktif"
CSRF_FROM=/profil post /logout >/dev/null
login udin.mujarot@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
CSRF_FROM=/pesan/PS003 post /pesan/PS003 -d jumlah=1 -d lokasi_antar=FILKOM >/dev/null
CSRF_FROM=/konfirmasi post /konfirmasi -d aksi=simpan >/dev/null
OQ=$(get /riwayat | grep -o 'order/OD[0-9]*' | sort -r | head -1 | sed 's#order/##')
H=$(get /pembayaran/$OQ)
cek "buyer: lihat QRIS seller"  "$H" "uploads/qris/"
cek "buyer: nominal ada di QR"  "$H" "sudah ada di QR"
QD=$(echo "$H" | grep -o 'data-qris="[^"]*"' | sed 's/data-qris="//;s/"$//')
TOTAL=$(echo "$H" | grep -o 'class="total">Rp [0-9.]*' | tr -dc 0-9)
cek "QR dinamis: CRC sah & nominal = total" "$(php -n -r 'require "app/Services/Qris.php"; $q=$argv[1]; echo (Qris::sah($q) && Qris::urai($q)["54"]===$argv[2] && Qris::urai($q)["01"]==="12") ? "cocok" : "beda";' "$QD" "$TOTAL")" "^cocok$"
cek "buyer: lihat no. e-wallet" "$H" "GoPay 0899-1111"
cek "halaman 404 rapi"          "$(get /tidak-ada)" "Halaman tidak ditemukan"
CSRF_FROM=/profil post /logout >/dev/null
CSRF_FROM=/login post /login --data-urlencode "email_ub=coba.otp@student.ub.ac.id" -d password=x >/dev/null
for i in 1 2 3 4; do CSRF_FROM=/otp post /otp -d kode_otp=000000 >/dev/null; done
cek "OTP salah: sisa percobaan" "$(get /otp)" "Sisa percobaan: 1"
CSRF_FROM=/otp post /otp -d kode_otp=000000 >/dev/null
cek "OTP salah 5x: dibatalkan"  "$(get /otp)" "dibatalkan"
KODE=$(grep "ke=coba.otp@student.ub.ac.id " storage/mail.log | tail -1 | sed 's/.*kamu: \([0-9]\{6\}\).*/\1/')
CSRF_FROM=/otp post /otp -d kode_otp=$KODE >/dev/null
cek "kode lama tak berlaku lagi" "$(get /otp)" "Kode OTP salah"
CSRF_FROM=/login post /login --data-urlencode "email_ub=coba.otp@student.ub.ac.id" -d password=x >/dev/null
N1=$(grep -c "ke=coba.otp@student.ub.ac.id " storage/mail.log)
CSRF_FROM=/login post /login --data-urlencode "email_ub=coba.otp@student.ub.ac.id" -d password=x >/dev/null
N2=$(grep -c "ke=coba.otp@student.ub.ac.id " storage/mail.log)
cek "login ulang < 60 dtk: tak kirim dobel" "$((N2 - N1))" "^0$"

# --- Buyer membuat request
login udin.mujarot@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
T=$(get /postingan/baru | tok)
curl -s -b $J -c $J -o /dev/null -F "_csrf=$T" -F judul="Cari Charger Uji" -F id_kategori=KT002 -F id_subkategori=KT006 -F harga=30000 -F fakultas=FT -F lokasi="FT" -F deskripsi="Butuh charger" -F foto_produk=@/tmp/x.png "$U/postingan"
cek "buyer buat request"      "$(get /saya)" "Budget"
CSRF_FROM=/profil post /logout >/dev/null

# --- Seller: Adinda (AK001)
login adinda.hiyat@student.ub.ac.id
CSRF_FROM=/role post /role -d role=seller >/dev/null
cek "Beranda seller"       "$(get /home/seller)" "Posting Tawaran"
T=$(get /postingan/baru | tok)
curl -s -b $J -c $J -o /dev/null -F "_csrf=$T" -F judul="Buku Uji Smoke" -F id_kategori=KT002 -F id_subkategori=KT006 -F harga=15000 -F fakultas=FILKOM -F lokasi="Gedung A" -F deskripsi="Bekas bagus" -F foto_produk=@/tmp/x.png "$U/postingan"
cek "PS-14 buat postingan"    "$(get /saya)" "Buku Uji Smoke"
cek "validasi harga 0 ditolak" "$(T=$(get /postingan/baru | tok); curl -s -b $J -c $J -F "_csrf=$T" -F judul=x -F harga=0 "$U/postingan")" "Harga harus lebih dari 0"
PID=$(get /saya | grep -o 'PS[0-9]*/ubah' | head -1 | sed 's#/ubah##')
CSRF_FROM=/postingan/$PID/ubah post /postingan/$PID/hapus >/dev/null
cek "PS-20 hapus"             "$(get /saya | grep -c Smoke)" "^0$"
# --- QRIS admin (Hisuniverses Store) + Chat Admin via WhatsApp: server kedua dengan pengaturan bawaan
DEMO_OTP=true SMTP_USER= ADMIN_EMAIL=admin.uji@student.ub.ac.id php $PHPOPS -S 127.0.0.1:8766 -t public public/index.php >/dev/null 2>&1 & SRV2=$!
trap 'kill $SRV $SRV2 2>/dev/null' EXIT; sleep 1
U=http://127.0.0.1:8766; J=$(mktemp)
login udin.mujarot@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
CSRF_FROM=/pesan/PS004 post /pesan/PS004 -d jumlah=1 -d lokasi_antar=FEB >/dev/null
CSRF_FROM=/konfirmasi post /konfirmasi -d aksi=simpan >/dev/null
OA=$(get /riwayat | grep -o 'order/OD[0-9]*' | sort -r | head -1 | sed 's#order/##')
H=$(get /pembayaran/$OA)
cek "QRIS admin dipakai"        "$H" "Bayar ke Hisuniverses Store"
QD=$(echo "$H" | grep -o 'data-qris="[^"]*"' | sed 's/data-qris="//;s/"$//')
TOTAL=$(echo "$H" | grep -o 'class="total">Rp [0-9.]*' | tr -dc 0-9)
cek "QRIS admin: nominal = total" "$(php -n -r 'require "app/Services/Qris.php"; $q=$argv[1]; $t=Qris::urai($q); echo (Qris::sah($q) && $t["54"]===$argv[2] && $t["59"]==="Hisuniverses Store") ? "cocok" : "beda";' "$QD" "$TOTAL")" "^cocok$"
cek "bayar: tombol WA admin"     "$H" "wa.me/628197633468?text="
C=$(get /chat)
cek "chat: kartu Admin WA"       "$C" "wa.me/628197633468"
cek "chat: nomor admin tampil"   "$C" "0819-7633-468"
CSRF_FROM=/profil post /logout >/dev/null
login adinda.hiyat@student.ub.ac.id
CSRF_FROM=/role post /role -d role=seller >/dev/null
cek "seller: tanpa pengingat QRIS" "$(get /home/seller | grep -c 'Atur QRIS')" "^0$"
cek "bukan admin: halaman admin 404" "$(curl -s -b $J -o /dev/null -w '%{http_code}' $U/admin/pembayaran)" "^404$"
CSRF_FROM=/profil post /logout >/dev/null
# Buyer kirim bukti untuk order QRIS admin ($OA, Titip Mie Udon milik Rafi)
login udin.mujarot@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
T=$(get /pembayaran/$OA/bukti | tok)
curl -s -b $J -c $J -o /dev/null -F "_csrf=$T" -F bukti=@/tmp/x.png "$U/pembayaran/$OA/bukti"
H=$(get /order/$OA)
cek "buyer: menunggu cek admin"  "$H" "admin mencocokkan"
cek "buyer: tombol kabari admin" "$H" "Kabari Admin via WhatsApp"
cek "kuitansi belum ada sebelum lunas" "$(curl -s -L -b $J -c $J $U/order/$OA/kuitansi)" "Kuitansi tersedia setelah pembayaran diterima"
CSRF_FROM=/profil post /logout >/dev/null
# Seller tidak boleh menerima bukti ke QRIS admin
login rafi.ahmad@student.ub.ac.id
CSRF_FROM=/role post /role -d role=seller >/dev/null
cek "seller: tunggu verifikasi admin" "$(get /seller/pesanan/$OA)" "Menunggu verifikasi admin"
CSRF_FROM=/profil post /seller/pesanan/$OA/terima >/dev/null
cek "seller: tak bisa terima bukti" "$(get /seller/pesanan/$OA)" "Menunggu verifikasi admin"
CSRF_FROM=/profil post /logout >/dev/null
# Admin memverifikasi
login admin.uji@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
[ -z "$(get /profil | grep 'Verifikasi Pembayaran')$(get /home/buyer | grep 'Admin: bukti')" ] && echo "OK    admin sebagai buyer: verifikasi disembunyikan" || { echo "GAGAL admin sebagai buyer: verifikasi disembunyikan"; GAGAL=1; }
CSRF_FROM=/profil post /role -d role=seller >/dev/null
cek "admin sebagai seller: banner perlu dicek"  "$(get /home/seller)" "Admin: bukti pembayaran perlu dicek"
cek "admin sebagai seller: menu verifikasi"     "$(get /profil)" "Verifikasi Pembayaran"
cek "admin: daftar verifikasi"   "$(get /admin/pembayaran)" "$OA"
cek "admin: halaman cek bukti"   "$(get /admin/pembayaran/$OA)" "Uang Sudah Masuk"
CSRF_FROM=/profil post /admin/pembayaran/$OA/terima >/dev/null
cek "admin: diterima"            "$(get /admin/pembayaran/$OA)" "Sudah diterima"
CSRF_FROM=/profil post /logout >/dev/null
login udin.mujarot@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
cek "buyer: pesanan diproses"    "$(get /order/$OA)" "Lihat Kuitansi"
K=$(get /order/$OA/kuitansi)
cek "kuitansi: LUNAS"            "$K" "LUNAS"
cek "kuitansi: diverifikasi admin" "$K" "Admin AMIGO"
cek "kuitansi: QRIS Hisuniverses" "$K" "Hisuniverses Store"
CSRF_FROM=/profil post /logout >/dev/null
login sinta.maharani@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
cek "orang lain tak bisa lihat kuitansi" "$(curl -s -L -b $J -c $J $U/order/$OA/kuitansi)" "Kuitansi tidak ditemukan"

# --- Profil dan Riwayat Pesanan dibedakan menurut role; demo ulasan lewat pesanan contoh
login rina.demo@student.ub.ac.id
CSRF_FROM=/role post /role -d role=buyer >/dev/null
P=$(get /profil)
cek "profil buyer: menu pembelian"        "$P" "Riwayat Pembelian"
[ -z "$(echo "$P" | grep 'Pesanan Masuk\|Info Pembayaran\|Profil Seller\|Verifikasi Pembayaran')" ] && echo "OK    profil buyer: tanpa menu seller" || { echo "GAGAL profil buyer: tanpa menu seller"; GAGAL=1; }
cek "riwayat buyer: pembelianmu"          "$(get /riwayat)" "Buyer · pembelianmu"
cek "riwayat buyer: tombol pesanan contoh" "$(get /riwayat)" "Siapkan pesanan contoh"
CSRF_FROM=/riwayat post /demo/pesanan-contoh >/dev/null
R=$(get /riwayat)
cek "pesanan contoh: siap diulas"         "$R" "Pesanan siap diulas"
OC=$(echo "$R" | grep -o 'ulasan/OD[0-9]*' | head -1 | sed 's#ulasan/##')
cek "form ulasan terbuka ($OC)"           "$(get /ulasan/$OC)" "Bagaimana pesananmu"
T=$(get /ulasan/$OC | tok)
cek "ulasan tanpa rating ditolak"         "$(curl -s -b $J -c $J -d "_csrf=$T" -d teks_ulasan=x "$U/ulasan/$OC")" "Pilih rating 1 sampai 5"
SELL=$(get /ulasan/$OC | grep -o 'Seller: [^<]*' | head -1 | sed 's/Seller: //')
cek "ulasan pesanan contoh tersimpan"     "$(curl -s -L -b $J -c $J -d "_csrf=$T" -d rating=5 -d 'teks_ulasan=Cepat dan ramah' "$U/ulasan/$OC")" "Cepat dan ramah"
cek "ulasan ganda ditolak"                "$(curl -s -L -b $J -c $J "$U/ulasan/$OC")" "sudah diulas"
CSRF_FROM=/riwayat post /logout >/dev/null
login adinda.hiyat@student.ub.ac.id
CSRF_FROM=/role post /role -d role=seller >/dev/null
P=$(get /profil)
cek "profil seller: menu penjualan"       "$P" "Pesanan Masuk"
cek "profil seller: profil dan ulasan"    "$P" "Profil Seller"
cek "riwayat seller: penjualanmu"         "$(get /riwayat)" "Seller · penjualanmu"
cek "riwayat seller: nama pembeli"        "$(get /riwayat)" "Pembeli: Udin"
[ -z "$(get /riwayat | grep 'Beri Ulasan\|Siapkan pesanan contoh')" ] && echo "OK    riwayat seller: tanpa tombol ulasan" || { echo "GAGAL riwayat seller: tanpa tombol ulasan"; GAGAL=1; }

echo; [ $GAGAL = 0 ] && echo "SEMUA LULUS" || { echo "ADA YANG GAGAL"; exit 1; }
