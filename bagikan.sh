#!/usr/bin/env bash
# Menjalankan AMIGO + membuat link publik (Cloudflare Tunnel) supaya teman bisa membuka dari HP / laptop mana pun.
# Pakai: ./bagikan.sh   (biarkan jendela Terminal ini tetap terbuka; Ctrl+C untuk berhenti)
cd "$(dirname "$0")"
command -v cloudflared >/dev/null || { echo "cloudflared belum terpasang. Jalankan: brew install cloudflared"; exit 1; }
mkdir -p storage
LOG_SERVER=storage/server.log; LOG_TUNNEL=storage/tunnel.log; : > "$LOG_TUNNEL"

./jalankan.sh > "$LOG_SERVER" 2>&1 & SERVER=$!
# Cegah laptop sleep selama link dibagikan (layar boleh mati, tapi jangan tutup laptop)
caffeinate -ims -w $$ & JAGA=$!
trap 'echo; echo "Menghentikan AMIGO..."; kill $SERVER $TUNNEL $JAGA 2>/dev/null; rm -f storage/link.txt; exit 0' INT TERM

buat_link() {
  [ -n "$TUNNEL" ] && kill $TUNNEL 2>/dev/null
  : > "$LOG_TUNNEL"
  cloudflared tunnel --no-autoupdate --url http://127.0.0.1:8000 > "$LOG_TUNNEL" 2>&1 & TUNNEL=$!
  printf "Menyiapkan link"; LINK=""
  for i in $(seq 1 60); do
    LINK=$(grep -o 'https://[a-z0-9-]*\.trycloudflare\.com' "$LOG_TUNNEL" | head -1)
    [ -n "$LINK" ] && break; printf "."; sleep 1
  done
  echo
  [ -z "$LINK" ] && { echo "Link gagal dibuat. Cek koneksi internet, lalu lihat $LOG_TUNNEL"; return 1; }
  echo "$LINK" > storage/link.txt
  echo "============================================================"
  echo "  AMIGO sudah online! Bagikan link ini ke teman (HP & laptop):"
  echo
  echo "    $LINK"
  echo
  echo "  Di laptop ini juga bisa: http://127.0.0.1:8000"
  echo "  Jangan tutup jendela ini & jangan tutup layar laptop."
  echo "  Tekan Ctrl+C untuk berhenti."
  echo "============================================================"
}
TUNNEL=""
buat_link || { kill $SERVER $JAGA 2>/dev/null; exit 1; }
# Tetap berjalan. Link gratis trycloudflare bisa dihapus Cloudflare sewaktu-waktu ("Tunnel not found"):
# bila itu terjadi atau tunnel mati, buat link baru otomatis.
while kill -0 $SERVER 2>/dev/null; do
  sleep 15
  if ! kill -0 $TUNNEL 2>/dev/null || grep -q "Tunnel not found" "$LOG_TUNNEL"; then
    echo; echo "[$(date '+%H:%M')] Link lama diputus Cloudflare. Membuat link BARU (bagikan lagi ke teman)..."
    buat_link || sleep 30
  fi
done
echo "Server berhenti. Jalankan ./bagikan.sh lagi."
kill $TUNNEL $JAGA 2>/dev/null
