@echo off
setlocal
cd /d "%~dp0"
title CineVerse - Laravel 12
where php >nul 2>&1
if errorlevel 1 (
  echo PHP belum ditemukan. Buka terminal Laragon, lalu jalankan JALANKAN.bat dari folder proyek.
  goto gagal
)
if not exist .env copy .env.example .env >nul
if not exist vendor\autoload.php (
  where composer >nul 2>&1
  if errorlevel 1 (
    echo Composer belum ditemukan. Gunakan terminal Laragon atau pasang Composer 2.
    goto gagal
  )
  echo Memasang dependensi Laravel 12. Internet diperlukan pada instalasi pertama.
  call composer install --prefer-dist --no-interaction
  if errorlevel 1 goto gagal
)
findstr /X /C:"APP_KEY=" .env >nul
if not errorlevel 1 (
  php artisan key:generate
  if errorlevel 1 goto gagal
)
php artisan config:clear
if errorlevel 1 goto gagal
php artisan --version
if errorlevel 1 goto gagal
echo.
echo Buka http://127.0.0.1:8000 di browser. Tekan Ctrl+C untuk menghentikan server.
php artisan serve --host=127.0.0.1 --port=8000
if errorlevel 1 goto gagal
exit /b 0
:gagal
echo.
echo Proses belum berhasil. Periksa pesan error di atas.
pause
exit /b 1
