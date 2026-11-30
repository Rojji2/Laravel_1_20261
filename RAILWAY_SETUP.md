# Railway Setup Instructions

## Required Environment Variables

Set these in Railway Dashboard > Variables:

```bash
# Application
APP_NAME=RojiAPI
APP_ENV=production
APP_KEY=base64:GENERATE_THIS_WITH_php_artisan_key_generate
APP_DEBUG=false
APP_URL=https://your-app.up.railway.app

# Database (use Railway MySQL addon or external)
DB_CONNECTION=mysql
DB_HOST=your-mysql-host
DB_PORT=3306
DB_DATABASE=railway
DB_USERNAME=root
DB_PASSWORD=your-password

# Session & Cache
SESSION_DRIVER=file
CACHE_DRIVER=file

# Storage
FILESYSTEM_DISK=public

# Optional: Increase limits for image upload
PHP_MEMORY_LIMIT=256M
PHP_POST_MAX_SIZE=10M
PHP_UPLOAD_MAX_FILESIZE=10M
```

## Generate APP_KEY

Run locally:
```bash
php artisan key:generate --show
```

Copy the output and paste to Railway APP_KEY variable.

## Database Setup

After first deploy, run in Railway Shell:
```bash
php artisan migrate --force
```

## Verify PHP GD Extension

Check this URL after deploy:
```
https://your-app.up.railway.app/api/health/extensions
```

Should return: `"gd": true`

## Troubleshooting

1. **App not responding**: Check Railway logs for errors
2. **Storage errors**: Make sure storage directories are writable
3. **GD not loaded**: PHP 8.4 on Railway should have GD by default
4. **Upload fails**: Check storage/logs/laravel.log for details
