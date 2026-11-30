<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## Deployment ke Railway

### Prerequisites
- Akun Railway ([railway.app](https://railway.app))
- Project sudah ter-push ke GitHub/GitLab

### ⚠️ PENTING: Gunakan Dockerfile untuk PHP GD
Railway harus menggunakan **Dockerfile** (bukan Nixpacks) untuk memastikan ekstensi PHP GD aktif dengan benar.

### Langkah Deploy

1. **Connect Repository ke Railway**
   - Buka Railway Dashboard
   - Klik "New Project" > "Deploy from GitHub repo"
   - Pilih repository RojiApi

2. **Pastikan Menggunakan Dockerfile**
   - Di Railway Project Settings > Build
   - Pilih "Use Dockerfile" atau pastikan `railway.toml` sudah ada
   - File `Dockerfile` akan otomatis terdeteksi

3. **Set Environment Variables**
   Tambahkan environment variables berikut di Railway:
   ```
   APP_NAME=RojiAPI
   APP_ENV=production
   APP_KEY=base64:your-app-key-here
   APP_DEBUG=false
   APP_URL=https://your-app.up.railway.app
   
   DB_CONNECTION=mysql
   DB_HOST=your-mysql-host
   DB_PORT=3306
   DB_DATABASE=your-database
   DB_USERNAME=your-username
   DB_PASSWORD=your-password
   
   FILESYSTEM_DISK=public
   ```

4. **Verifikasi Deploy**
   Setelah deploy selesai (~5-7 menit untuk Dockerfile), cek endpoint:
   ```
   GET https://your-app.up.railway.app/api/health/extensions
   ```
   
   Response yang benar:
   ```json
   {
     "php_version": "8.4.x",
     "extensions": {
       "gd": true,
       "exif": true,
       "webp_support": true,
       "jpeg_support": true,
       "png_support": true
     },
     "all_ok": true
   }
   ```

5. **Troubleshooting**
   - Jika masih error GD: pastikan Railway menggunakan Dockerfile, bukan Nixpacks
   - Cek Railway Build Logs untuk melihat proses instalasi GD extension
   - Jalankan di Railway Shell:
     ```bash
     php -m | grep gd
     php check-extensions.php
     ```

### File Konfigurasi Deployment
- **`Dockerfile`** - ✅ Recommended: Build PHP 8.4 dengan GD extension lengkap
- **`railway.toml`** - Konfigurasi Railway untuk gunakan Dockerfile
- **`nixpacks.toml`** - Backup config (gunakan jika Dockerfile tidak tersedia)
- **`.php-version`** - Spesifikasi versi PHP
- **`check-extensions.php`** - Script untuk cek status extensions
