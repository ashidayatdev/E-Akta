#!/bin/sh
# Menyiapkan project E-Akta saat container dijalankan.
set -e
cd /var/www/html
umask 000

log() { echo "[e-akta] $*"; }

# 1. File .env
if [ ! -f .env ]; then
    cp .env.example .env
    log ".env dibuat dari .env.example"
fi

# 2. Dependensi PHP
if [ ! -f vendor/autoload.php ]; then
    log "menjalankan composer install (pertama kali bisa beberapa menit)..."
    composer install --no-interaction --prefer-dist --no-progress
fi

# 3. APP_KEY
if ! grep -qE '^APP_KEY=.+' .env; then
    php artisan key:generate --force
fi

# 4. Folder yang harus bisa ditulis Apache (www-data)
mkdir -p storage/app/public/archives storage/framework/cache/data \
         storage/framework/sessions storage/framework/views \
         storage/logs storage/fonts bootstrap/cache
chmod -R a+rwX storage bootstrap/cache 2>/dev/null || true

# 5. Tunggu database siap
envval() { grep -E "^$1=" .env | tail -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//'; }
DB_HOST_V=$(envval DB_HOST); DB_PORT_V=$(envval DB_PORT)
DB_USER_V=$(envval DB_USERNAME); DB_PASS_V=$(envval DB_PASSWORD)
log "menunggu database ${DB_HOST_V}:${DB_PORT_V}..."
tries=0
until H="$DB_HOST_V" P="$DB_PORT_V" U="$DB_USER_V" W="$DB_PASS_V" php -r \
    'new PDO("mysql:host=".getenv("H").";port=".getenv("P"), getenv("U"), getenv("W"));' 2>/dev/null; do
    tries=$((tries + 1))
    if [ "$tries" -ge 60 ]; then
        log "PERINGATAN: database belum bisa dihubungi, lanjut tanpa migrasi."
        RUN_MIGRATIONS=false
        break
    fi
    sleep 2
done

# 6. Migrasi (dijalankan sebagai www-data supaya file log tidak dimiliki root)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    log "menjalankan php artisan migrate..."
    runuser -u www-data -- php artisan migrate --force || log "PERINGATAN: migrasi gagal, cek log di atas."
fi

log "siap di http://localhost:8000"
exec "$@"
