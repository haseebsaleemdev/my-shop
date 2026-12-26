#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Configure Apache to listen on Render's dynamic $PORT
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Optional: write Aiven CA certificate from env var if provided
if [ -n "${DB_SSL_CA_CERT:-}" ]; then
    printf "%b\n" "$DB_SSL_CA_CERT" > /tmp/aiven-ca.pem
    export MYSQL_ATTR_SSL_CA=/tmp/aiven-ca.pem
fi

# Generate APP_KEY at runtime if not supplied
if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    echo "WARNING: APP_KEY was not set; generated an ephemeral key for this boot."
fi

php artisan config:clear
php artisan migrate --force

# Seed demo store data on first boot only (when users table is empty)
USER_COUNT=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tr -dc '0-9' || echo "1")
if [ "$USER_COUNT" = "0" ]; then
    echo "Empty database detected — seeding initial store data..."
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
