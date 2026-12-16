#!/bin/bash
# Railway menyuntikkan $PORT. Apache distandarkan ke port tersebut agar domain publik berfungsi.
TARGET_PORT="${PORT:-80}"
sed -ri "s/^Listen 80$/Listen ${TARGET_PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${TARGET_PORT}>/" /etc/apache2/sites-available/000-default.conf
# Pengaturan error reporting produksi PHP 8.1 agar log tetap bersih dari deprecation notice.
cat > /usr/local/etc/php/conf.d/zz-ci3-compat.ini <<'INI'
error_reporting = E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_STRICT
display_errors = Off
log_errors = On
INI
echo "Apache listening on ${TARGET_PORT}"
exec apache2-foreground
