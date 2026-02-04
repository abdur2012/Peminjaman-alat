#!/bin/bash
# Script untuk menjalankan Laravel + Vite dengan cepat

echo ""
echo "========================================"
echo "  UJIKOM 2026 - Quick Start"
echo "========================================"
echo ""

cd d:\laravel\ujikom2026 || exit

# Check apakah dependencies sudah terinstall
if [ ! -d "vendor" ]; then
    echo "Menginstall dependencies..."
    composer install
fi

if [ ! -d "node_modules" ]; then
    echo "Menginstall npm packages..."
    npm install
fi

echo ""
echo "Pilih mode:"
echo "1. Backend (php artisan serve)"
echo "2. Frontend (npm run dev)"
echo "3. Setup awal (composer + npm)"
echo ""

read -p "Pilih (1-3): " choice

case $choice in
    1)
        echo ""
        echo "Starting Backend... (http://localhost:8000)"
        echo ""
        php artisan serve
        ;;
    2)
        echo ""
        echo "Starting Frontend..."
        echo ""
        npm run dev
        ;;
    3)
        echo "Setup awal..."
        composer install
        npm install
        npm run build
        php artisan key:generate
        php artisan migrate:fresh --seed
        echo "Setup selesai!"
        ;;
    *)
        echo "Pilihan tidak valid"
        ;;
esac
