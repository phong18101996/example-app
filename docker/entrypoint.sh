#!/bin/sh

set -u   # KHÔNG dùng -e

cd /var/www

echo "🚀 Starting Laravel container..."

# ===============================
# 1. Wait for Database
# ===============================
DB_HOST="${DB_HOST:-mysql}"
DB_PORT="${DB_PORT:-3306}"

echo "⏳ Waiting for database at $DB_HOST:$DB_PORT..."

until nc -z "$DB_HOST" "$DB_PORT"; do
  sleep 1
done

echo "✅ Database is ready!"

# ===============================
# 2. Ensure APP_KEY
# ===============================
if [ -z "${APP_KEY:-}" ]; then
    echo "🔑 APP_KEY missing. Generating..."
    php artisan key:generate --force
else
    echo "🔑 APP_KEY exists."
fi

# ===============================
# 3. Storage permissions
# ===============================
php artisan storage:link || true
chown -R www-data:www-data storage bootstrap/cache

# ===============================
# 4. Migrate (SAFE)
# ===============================
php artisan migrate --force || true

# ===============================
# 5. Clear cache
# ===============================
php artisan optimize:clear || true

echo "🎉 Laravel is ready!"

# ===============================
# 6. Start PHP-FPM (PID 1)
# ===============================
exec php-fpm -F
