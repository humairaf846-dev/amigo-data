#!/usr/bin/env bash
# Menjalankan AMIGO di laptop ini: http://127.0.0.1:8000  (Ctrl+C untuk berhenti)
# Server otomatis dinyalakan ulang bila berhenti atau ada worker yang mati.
cd "$(dirname "$0")"
command -v php >/dev/null || { echo "PHP belum terpasang. Pasang PHP 8.1+ lalu ulangi."; exit 1; }
OPSI=""
# Bila php.ini bermasalah (misal sisa Laravel Herd yang sudah dihapus), jalankan PHP tanpa php.ini
if php -r 'echo 1;' 2>&1 | grep -q -i "startup\|warning"; then
  echo "Pengaturan php.ini bermasalah, menjalankan PHP tanpa php.ini (-n)."
  OPSI="-n"
fi
# Batas unggah 6 MB (foto produk & bukti pembayaran maks. 5 MB)
OPSI="$OPSI -d upload_max_filesize=6M -d post_max_size=8M -d max_execution_time=60"
# 4 worker supaya beberapa pengguna bisa dilayani bersamaan (kirim email OTP butuh beberapa detik)
WORKER=4
export PHP_CLI_SERVER_WORKERS=$WORKER
# macOS: tanpa ini, worker hasil fork() bisa di-crash oleh runtime Objective-C (muncul error 502 di link)
export OBJC_DISABLE_INITIALIZE_FORK_SAFETY=YES

BERHENTI=0; PHPPID=""
matikan() { [ -n "$PHPPID" ] || return; pkill -P $PHPPID 2>/dev/null; kill $PHPPID 2>/dev/null; wait $PHPPID 2>/dev/null; }
trap 'BERHENTI=1; matikan; exit 0' INT TERM
echo "AMIGO berjalan di http://127.0.0.1:8000  (Ctrl+C untuk berhenti)"
while [ $BERHENTI = 0 ]; do
  # "[::]" = terima koneksi IPv4 dan IPv6, supaya http://localhost:8000 juga bisa dibuka di semua browser
  php $OPSI -S "[::]:8000" -t public public/index.php & PHPPID=$!
  # Penjaga: bila jumlah worker berkurang (ada yang mati), nyalakan ulang server
  sleep 3
  while kill -0 $PHPPID 2>/dev/null; do
    if [ "$(pgrep -P $PHPPID | wc -l | tr -d ' ')" -lt $WORKER ]; then
      echo "[$(date '+%H:%M:%S')] Ada worker yang berhenti, menyalakan ulang server..."
      matikan; break
    fi
    sleep 10
  done
  matikan
  [ $BERHENTI = 0 ] && { echo "[$(date '+%H:%M:%S')] Server berhenti, menyalakan ulang..."; sleep 1; }
done
