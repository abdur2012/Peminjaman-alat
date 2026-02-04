@echo off
REM Script untuk menjalankan Laravel + Vite dengan cepat
REM Jalankan 2x: sekali untuk backend, sekali untuk frontend

echo.
echo ========================================
echo   UJIKOM 2026 - Quick Start
echo ========================================
echo.

cd /d d:\laravel\ujikom2026

REM Check apakah dependencies sudah terinstall
if not exist "vendor\" (
    echo Menginstall dependencies...
    call composer install
)

if not exist "node_modules\" (
    echo Menginstall npm packages...
    call npm install
)

echo.
echo Pilih mode:
echo 1. Backend (php artisan serve)
echo 2. Frontend (npm run dev)
echo 3. Setup awal (composer + npm)
echo.

set /p choice="Pilih (1-3): "

if "%choice%"=="1" (
    echo.
    echo Starting Backend... (http://localhost:8000)
    echo.
    php artisan serve
) else if "%choice%"=="2" (
    echo.
    echo Starting Frontend...
    echo.
    npm run dev
) else if "%choice%"=="3" (
    echo Setup awal...
    call composer install
    call npm install
    call npm run build
    call php artisan key:generate
    call php artisan migrate:fresh --seed
    echo Setup selesai!
) else (
    echo Pilihan tidak valid
)

pause
