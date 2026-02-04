# 🔥 UJIKOM 2026 - Perintah Cepat di VS Code

## ⌨️ Keyboard Shortcuts

| Shortcut | Perintah | Fungsi |
|----------|----------|--------|
| `Ctrl+Shift+R` | Backend | Jalankan `php artisan serve` |
| `Ctrl+Shift+D` | Frontend | Jalankan `npm run dev` |
| `Ctrl+Shift+M` | Migrate | Jalankan `php artisan migrate:fresh --seed` |
| `Ctrl+Shift+T` | Tinker | Jalankan `php artisan tinker` |
| `Ctrl+Shift+B` | Build | Jalankan `npm run build` |

## 🚀 Cara Menggunakan

### Method 1: Keyboard Shortcut (Tercepat)
```
Tekan Ctrl+Shift+R untuk start backend
```

### Method 2: Command Palette
```
Tekan Ctrl+Shift+P → ketik "Backend" → Enter
```

### Method 3: Run Task
```
Terminal → Run Task → pilih task yang diinginkan
```

### Method 4: Double-click run.bat
```
d:\laravel\ujikom2026\run.bat
```

## 📋 Setup Pertama Kali

1. Buka Terminal baru (Ctrl+\`)
2. Jalankan:
```bash
composer install
npm install
npm run build
php artisan key:generate
php artisan migrate:fresh --seed
```

3. Tunggu semua selesai (5-10 menit pertama kali)

## ✅ Test Aplikasi

1. **Tekan** `Ctrl+Shift+R` (Backend)
2. **Buka** http://localhost:8000
3. **Di terminal baru**, tekan `Ctrl+Shift+D` (Frontend)

Selesai! Aplikasi sudah jalan.

## 🆘 Troubleshooting

### Error: "Command not found"
```bash
# Install composer global
composer require global laravel/installer
```

### Port 8000 sudah terpakai
```bash
php artisan serve --port=8001
```

### Database error
```bash
php artisan migrate:fresh --seed
```

### Clear Cache
```bash
php artisan config:cache
php artisan view:clear
php artisan cache:clear
```

