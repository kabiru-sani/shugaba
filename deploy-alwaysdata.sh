#!/usr/bin/env bash
set -e

echo "==> Installing production Composer dependencies (--no-dev)..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Ensuring storage & upload directories exist..."
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache public/assets/images/shugaba/uploads
chmod -R 775 storage bootstrap/cache public/assets/images/shugaba/uploads

echo "==> Publishing Livewire static assets..."
php artisan vendor:publish --tag=livewire:assets --force

echo "==> Running database migrations & initial CMS seeder..."
php artisan migrate --force
php artisan db:seed --class=CmsContentSeeder --force

echo "==> Building Laravel production caches..."
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Deployment complete! Disk usage:"
du -sh .
