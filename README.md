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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

Aplikasi Peminjaman Alat
Aplikasi web berbasis Laravel 12 untuk manajemen peminjaman alat dengan sistem role-based access control (RBAC) dan proses approval yang komprehensif.

📋 Fitur Utama
👥 Sistem Role (3 Peran)
Admin: Kelola seluruh sistem, lihat statistik menyeluruh, persetujuan peminjaman
Petugas: Verifikasi dan persetujuan permintaan peminjaman, kelola status peminjaman
Peminjam: Ajukan permintaan peminjaman, pantau status, kelola riwayat peminjaman
🔧 Manajemen Peminjaman
✅ Pengajuan peminjaman alat oleh peminjam
⏳ Verifikasi dan persetujuan oleh petugas/admin
📊 Dashboard per-role dengan statistik real-time
🔄 Tracking status peminjaman (Pending → Approved → Returned)
📝 Sistem catatan dan keterangan detail
🎨 User Interface
Interface modern dengan Tailwind CSS
Responsive design untuk semua perangkat
Status badge dengan warna-warna intuitif
Notifikasi flash message untuk setiap aksi
🔐 Keamanan
Middleware autentikasi untuk proteksi route
Role-based middleware untuk akses kontrol
CSRF protection
Password hashing dengan bcrypt
🚀 Instalasi & Setup
Prerequisites
PHP 8.2+
Laravel 12
MySQL 8.0+
Composer
XAMPP atau webserver lokal
Step-by-Step Installation
Buka terminal dan navigasi ke folder proyek:

cd c:\xampp\htdocs\alat_peminjaman
Install dependencies:

composer install
Setup environment:

copy .env.example .env
php artisan key:generate
Konfigurasi database di .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alat_peminjaman
DB_USERNAME=root
DB_PASSWORD=
Jalankan migrasi:

php artisan migrate --force
Seed data awal (roles + user contoh):

php artisan db:seed
Jalankan server:

php artisan serve
Server akan berjalan di http://127.0.0.1:8000

📱 Akun Demo untuk Testing
Setelah seeder dijalankan, gunakan akun berikut:

Peran	Email	Password
Admin	admin@example.com	password
Petugas	petugas@example.com	password
Peminjam	peminjam@example.com	password
📂 Struktur Folder
alat_peminjaman/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Controller untuk setiap fitur
│   │   ├── Middleware/         # Auth & Role middleware
│   │   └── Kernel.php          # HTTP kernel config
│   └── Models/
│       ├── User.php            # User model
│       ├── Role.php            # Role model
│       └── Borrowing.php       # Borrowing model
├── database/
│   ├── migrations/             # Database schema
│   └── seeders/                # Data seeding
├── resources/views/
│   ├── layouts/                # Blade layouts
│   ├── auth/                   # Login view
│   ├── borrowings/             # Peminjaman views
│   ├── admin/                  # Admin dashboard
│   ├── petugas/                # Petugas dashboard
│   └── peminjam/               # Peminjam dashboard
├── routes/
│   └── web.php                 # Web routes
└── config/
    └── app.php                 # App config
🔄 Alur Peminjaman
Untuk Peminjam:
Login dengan akun peminjam
Klik "Ajukan Peminjaman"
Isi form: nama alat, jumlah, tanggal mulai, catatan
Submit form
Status akan berubah menjadi "Menunggu Persetujuan"
Tunggu persetujuan dari petugas
Untuk Petugas:
Login dengan akun petugas
Lihat "Permintaan Menunggu Persetujuan" di dashboard
Klik "Detail" untuk melihat info lengkap
Pilih aksi:
Setujui: Peminjaman diizinkan
Tolak: Peminjaman ditolak
Tandai Dikembalikan (jika sudah disetujui): Alat telah dikembalikan
Untuk Admin:
Login dengan akun admin
Lihat statistik menyeluruh di dashboard
Kelola semua peminjaman
Verifikasi dan persetujuan seperti petugas
🗄️ Database Schema
Tabel roles
id (Primary Key)
name (string, unique)
created_at & updated_at
Tabel users
id (Primary Key)
role_id (Foreign Key ke roles)
name (string)
email (string, unique)
password (string)
created_at & updated_at
Tabel borrowings
id (Primary Key)
user_id (Foreign Key ke users)
item_name (string) - Nama alat
quantity (integer) - Jumlah unit
start_date (date) - Tanggal mulai peminjaman
end_date (date, nullable) - Tanggal selesai
status (string) - pending, approved, rejected, returned
notes (text, nullable) - Catatan/keterangan
created_at & updated_at
🔌 API Routes
GET    /                        # Home
GET    /login                   # Login form
POST   /login                   # Process login
POST   /logout                  # Process logout

GET    /borrowings              # List semua peminjaman
GET    /borrowings/create       # Form ajukan peminjaman (peminjam only)
POST   /borrowings              # Store peminjaman (peminjam only)
GET    /borrowings/{id}         # Detail peminjaman
POST   /borrowings/{id}/status  # Update status (petugas/admin only)

GET    /admin                   # Admin dashboard (admin only)
GET    /petugas                 # Petugas dashboard (petugas only)
GET    /peminjam                # Peminjam dashboard (peminjam only)
🎯 Validasi Form
Form Pengajuan Peminjaman
Nama Alat: Wajib diisi, max 255 karakter
Jumlah: Wajib diisi, min 1, max 100 unit
Tanggal Mulai: Wajib diisi, minimal hari ini atau sesudahnya
Tanggal Selesai: Opsional, harus sama atau setelah tanggal mulai
Catatan: Opsional, max 1000 karakter
🛠️ Teknologi yang Digunakan
Framework: Laravel 12
Database: MySQL
Frontend: Blade Templates + Tailwind CSS
Icon: Font Awesome 6.4
Authentication: Laravel Built-in Auth
Middleware: Custom Role Middleware
📝 Catatan Penting
Backup Database: Selalu lakukan backup sebelum production
Keamanan: Ubah APP_KEY di .env di production
Email: Konfigurasi mail di .env jika ingin notifikasi email
Session: Session driver diatur ke database untuk persistence
🐛 Troubleshooting
Error: "Column 'role_id' doesn't exist"
Jalankan: php artisan migrate --fresh --seed
Error: "CSRF token mismatch"
Pastikan form memiliki @csrf
Login tidak berfungsi
Pastikan database sudah di-seed dengan data user
Jalankan: php artisan db:seed
Halaman tidak bisa diakses
Pastikan sudah login
Periksa role Anda sesuai akses ke halaman tersebut
📧 Kontak & Dukungan
Untuk pertanyaan atau bug report, silakan buat issue di repository atau hubungi tim development.
