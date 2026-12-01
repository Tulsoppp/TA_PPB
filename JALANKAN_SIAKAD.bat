@echo off
title SIAKAD KRS - Teknik Informatika UTM
cd /d "%~dp0"

echo ========================================================
echo    SIAKAD KRS Terintegrasi - Teknik Informatika UTM
echo ========================================================
echo.

where php >nul 2>&1
if errorlevel 1 (
    echo [ERROR] PHP tidak ditemukan di PATH sistem.
    echo Pastikan PHP / Laragon sudah terinstal dan terdaftar di PATH.
    pause
    exit /b 1
)

if not exist ".env" (
    echo [INFO] Menyiapkan file konfigurasi .env...
    copy ".env.example" ".env" >nul
    php artisan key:generate
)

if not exist "database\database.sqlite" (
    echo [INFO] Menyiapkan database SQLite dan data awal...
    type nul > "database\database.sqlite"
    php artisan migrate --seed --force
)

if not exist "public\build\manifest.json" (
    where npm >nul 2>&1
    if not errorlevel 1 (
        echo [INFO] Membangun aset tampilan Tailwind CSS...
        call npm run build
    )
)

netstat -ano | findstr ":8000 " | findstr "LISTENING" >nul 2>&1
if not errorlevel 1 (
    echo [INFO] Server SIAKAD sudah berjalan di http://127.0.0.1:8000
    echo Membuka aplikasi di browser...
    start "" "http://127.0.0.1:8000"
    timeout /t 3 >nul
    exit /b 0
)

echo [INFO] Menjalankan server lokal di http://127.0.0.1:8000 ...
echo [INFO] Browser akan terbuka otomatis dalam beberapa detik.
echo [INFO] Biarkan jendela ini tetap terbuka selama aplikasi digunakan.
echo [INFO] Tekan Ctrl+C untuk menghentikan server.
echo.

start "" /min cmd /c "timeout /t 2 /nobreak >nul & start "" "http://127.0.0.1:8000""
php artisan serve --host=127.0.0.1 --port=8000
pause
