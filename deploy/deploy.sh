#!/usr/bin/env bash
# Rilis portal ICT di host 192.168.1.9, dilayani di https://ict.pralon.com/.
#
#   sudo bash deploy/deploy.sh            # pull → build → up → cek
#   sudo bash deploy/deploy.sh --no-pull  # tanpa git pull (pakai kode yang sudah ada di direktori ini)
set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
COMPOSE="docker compose"
export PORTAL_PORT="${PORTAL_PORT:-8089}"
PULL=1
[ "${1:-}" = "--no-pull" ] && PULL=0

cd "$APP_DIR"
git config --global --add safe.directory "$APP_DIR" 2>/dev/null || true

log() { printf '\n== %s\n' "$1"; }

if [ "$PULL" = 1 ]; then
  log "git pull"
  git fetch --quiet origin
  git merge --ff-only origin/"$(git rev-parse --abbrev-ref HEAD)"
  git log --oneline -1
  # Skrip ini ikut berubah oleh pull di atas; sisanya dijalankan ulang dari berkas yang baru.
  exec bash "${BASH_SOURCE[0]}" --no-pull
fi

log "pengaturan"
if [ ! -f app/config.local.php ]; then
  echo "GAGAL: app/config.local.php belum ada. Salin dari app/config.example.php lalu isi."
  exit 1
fi
# Hanya root dan PHP di container (www-data, gid 82 di image alpine) yang boleh membacanya.
chown root:82 app/config.local.php
chmod 640 app/config.local.php
# Gambar tampilan aplikasi dari CMS: satu-satunya folder yang boleh ditulisi PHP di container.
mkdir -p public/shots
chown 82:82 public/shots
chmod 755 public/shots

log "build image"
$COMPOSE build

log "jalankan container"
$COMPOSE up -d --force-recreate

log "cek"
docker ps --filter name=ict-portal --format '{{.Names}} | {{.Status}}'
check() {  # check <path> <status yang diharapkan>
  local code
  code=$(curl -sS -o /dev/null -m 20 -w '%{http_code}' "http://127.0.0.1:${PORTAL_PORT}$1" || echo 000)
  printf '%-28s -> %s (harus %s)\n' "$1" "$code" "$2"
  [ "$code" = "$2" ]
}
ok=0
for attempt in 1 2 3 4 5; do
  if check / 200; then ok=1; break; fi
  sleep 2
done
check /admin/login.php 200 || ok=0
# Yang di luar public/ dan semua dotfile tidak boleh terjangkau.
check /app/config.local.php 404 || ok=0
check /database/portal_apps.sql 404 || ok=0
check /.git/HEAD 403 || ok=0
check /shots/ 403 || ok=0
check /shots/.gitignore 403 || ok=0
[ "$ok" = 1 ] || { echo "GAGAL: ada cek yang tidak sesuai"; exit 1; }
echo "selesai: $(git log --oneline -1)"
