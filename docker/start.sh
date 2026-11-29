#!/bin/sh
set -e
# Platform (Railway/Render) menyediakan $PORT; default 80
PORT="${PORT:-80}"
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
# Seed hanya sekali (saat belum ada user)
php artisan tinker --execute="if (App\Models\User::count()===0) { Artisan::call('db:seed', ['--force'=>true]); }"

exec apache2-foreground
