#!/bin/bash
set -e

echo "Building Laravel app for Railway..."

# Install composer dependencies
composer install --no-dev --optimize-autoloader --no-interaction

# Create storage directories
mkdir -p storage/framework/{cache,sessions,views}
mkdir -p storage/app/public/profiles
mkdir -p bootstrap/cache

# Set permissions
chmod -R 775 storage bootstrap/cache

echo "Build complete!"
