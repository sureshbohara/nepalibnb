APP_ENV=production
APP_DEBUG=false


composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache




composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
