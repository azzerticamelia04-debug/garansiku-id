#!/bin/sh
set -e

# Jika APP_KEY belum diatur, buat key sementara
if [ -z "$APP_KEY" ]; then
    echo "[entrypoint] APP_KEY belum diatur, membuat key sementara."
    APP_KEY="$(php artisan key:generate --show)"
    export APP_KEY
fi

# Jalankan migration, ulangi sampai database siap
echo "[entrypoint] Menjalankan migration..."
tries=0
until php artisan migrate --force; do
    tries=$((tries + 1))
    if [ "$tries" -ge 15 ]; then
        echo "[entrypoint] Migration gagal setelah 15 percobaan."
        exit 1
    fi
    echo "[entrypoint] Database belum siap, coba lagi dalam 3 detik..."
    sleep 3
done

echo "[entrypoint] Menjalankan aplikasi."
exec "$@"