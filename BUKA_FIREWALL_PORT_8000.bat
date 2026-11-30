@echo off
echo ========================================
echo MEMBUKA FIREWALL WINDOWS UNTUK PORT 8000
echo ========================================
echo.
echo Script ini harus dijalankan sebagai Administrator!
echo Klik kanan file ini, pilih "Run as Administrator"
echo.
pause

netsh advfirewall firewall add rule name="Laravel Port 8000 Inbound" dir=in action=allow protocol=TCP localport=8000
netsh advfirewall firewall add rule name="Laravel Port 8000 Outbound" dir=out action=allow protocol=TCP localport=8000

echo.
echo ========================================
echo FIREWALL BERHASIL DIKONFIGURASI!
echo ========================================
echo.
echo Port 8000 sekarang bisa diakses dari HP/device lain
echo dalam jaringan WiFi yang sama.
echo.
echo Jalankan Laravel dengan:
echo php artisan serve --host=0.0.0.0 --port=8000
echo.
pause
