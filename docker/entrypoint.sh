#!/bin/sh

# Wait for PostgreSQL to be ready
echo "Waiting for PostgreSQL..."
until pg_isready -h postgres -U dictapi; do
  echo "PostgreSQL is unavailable - sleeping"
  sleep 2
done

echo "PostgreSQL is up - executing command"

# Run migrations and seeders
php artisan migrate --force
php artisan db:seed --force

# Generate Swagger documentation
php artisan l5-swagger:generate

# Start PHP-FPM in background
php-fpm -D

# Wait a bit for php-fpm to start
sleep 3

# Start nginx in foreground
nginx -g 'daemon off;'

