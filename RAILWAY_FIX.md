# FIX: Railway Running Apache Instead of PHP artisan serve

## MASALAH
Railway mendeteksi Apache dan menjalankan Apache server, bukan `php artisan serve`.

Error di logs:
```
AH00163: Apache/2.4.71 (Debian) PHP/8.48 configured
```

## SOLUSI

### 1. Set Environment Variable di Railway Dashboard

Buka: **Railway Dashboard → Variables** dan tambahkan:

```bash
NIXPACKS_NO_MUSL=1
PORT=8000
```

### 2. Redeploy

Setelah save variables, trigger manual redeploy atau push commit baru.

### 3. Verifikasi

Setelah deploy, Railway logs seharusnya tampilkan:
```
Laravel development server started on http://0.0.0.0:8000
```

BUKAN:
```
Apache/2.4.71 configured
```

## Alternative: Gunakan Railway CLI

Jika web dashboard tidak bekerja, gunakan Railway CLI:

```bash
# Install Railway CLI
npm install -g @railway/cli

# Login
railway login

# Link project
railway link

# Set variables
railway variables set NIXPACKS_NO_MUSL=1
railway variables set PORT=8000

# Redeploy
railway up
```

## Jika Masih Gagal

Railway mungkin cache build. Force rebuild:
1. Dashboard → Settings → Danger Zone → "Clear Build Cache"
2. Redeploy
