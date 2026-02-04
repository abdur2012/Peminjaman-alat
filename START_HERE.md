# ⚡ AKSES CEPAT - Ujikom 2026

## 🚀 Start Aplikasi (3 Terminal)

### Terminal 1: Backend (Laravel)
```bash
cd d:\laravel\ujikom2026
php artisan serve
```
✅ Akses: http://localhost:8000

### Terminal 2: Frontend (Vite)
```bash
cd d:\laravel\ujikom2026
npm run dev
```

### Terminal 3: Database (Jika perlu)
```bash
cd d:\laravel\ujikom2026
php artisan tinker
```

---

## 🔧 Setup Pertama Kali

Jalankan ini satu kali saja:

```bash
composer install
npm install
npm run build
php artisan key:generate
php artisan migrate
php artisan db:seed
```

---

## 📋 File Penting

| File | Fungsi |
|------|--------|
| [app/Http/Controllers/ItemController.php](app/Http/Controllers/ItemController.php) | Controller Alat |
| [app/Models/Item.php](app/Models/Item.php) | Model Alat |
| [routes/web.php](routes/web.php) | Routes |
| [.env](.env) | Konfigurasi |
| [database/migrations/](database/migrations/) | Database Schema |

---

## 🐛 Debug Mode

### Lihat Database Query
Buka `config/app.php`, ubah:
```php
'debug' => env('APP_DEBUG', false),  // ganti true untuk production
```

### Lihat Error Detail
Edit `.env`:
```env
APP_DEBUG=true
```

---

## 💾 Quick Commands

```bash
# Migration
php artisan migrate:fresh --seed

# Tinker (PHP Interactive Shell)
php artisan tinker

# Lihat Routes
php artisan route:list

# Cache Config
php artisan config:cache

# Build Frontend
npm run build
```

---

## ✅ Checklist Akses Cepat

- [ ] Terminal 1: `php artisan serve` ✅
- [ ] Terminal 2: `npm run dev` ✅
- [ ] Buka http://localhost:8000
- [ ] Login dengan akun demo
- [ ] Semua berfungsi normal ✅

