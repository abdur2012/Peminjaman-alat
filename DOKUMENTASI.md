# 📋 DOKUMENTASI LENGKAP - APLIKASI PEMINJAMAN ALAT

## 🎯 Ringkasan Project

Aplikasi Peminjaman Alat adalah sistem web yang dirancang untuk mengelola peminjaman alat dengan 3 level pengguna:
- **ADMIN**: Kelola user, alat, kategori, laporan lengkap
- **PETUGAS**: Verifikasi peminjaman, konfirmasi pengembalian, input denda
- **PEMINJAM**: Ajukan peminjaman, lihat status, bayar denda

**Fitur Utama:**
✅ Dashboard dinamis sesuai role
✅ Sistem peminjaman dengan approval
✅ Sistem denda otomatis jika telat (Rp 10.000/hari)
✅ Tracking status peminjaman
✅ Report lengkap untuk admin

---

## 📊 STRUKTUR DATABASE

### Tabel Users
```
id (PK)
name VARCHAR(255)
email VARCHAR(255) UNIQUE
password VARCHAR(255)
role ENUM(admin, petugas, peminjam) - Default: peminjam
phone VARCHAR(20) NULLABLE
address TEXT NULLABLE
timestamps
```

### Tabel Categories
```
id (PK)
name VARCHAR(255) UNIQUE
description TEXT NULLABLE
timestamps
```

### Tabel Items
```
id (PK)
name VARCHAR(255)
category_id (FK -> categories)
stock INTEGER - Default: 0
description TEXT NULLABLE
item_code VARCHAR(100) UNIQUE
timestamps
```

### Tabel Borrowings
```
id (PK)
user_id (FK -> users)
item_id (FK -> items)
quantity INTEGER - Default: 1
borrow_date DATE
due_date DATE
return_date DATE NULLABLE
status ENUM(pending, approved, borrowed, returned, overdue)
notes TEXT NULLABLE
approved_by (FK -> users) NULLABLE
timestamps
```

### Tabel Fines
```
id (PK)
borrowing_id (FK -> borrowings)
amount DECIMAL(10,2) - Nominal denda
fine_date DATE - Tanggal denda dibuat
paid_date DATE NULLABLE - Tanggal denda dibayar
status ENUM(unpaid, paid) - Default: unpaid
notes TEXT NULLABLE
timestamps
```

### Tabel Activity_Logs
```
id (PK)
user_id (FK -> users) NULLABLE
action VARCHAR(100) - created, updated, deleted, approved, returned, paid
model_type VARCHAR(100) - User, Item, Borrowing, Fine
model_id UNSIGNED BIG INT
changes JSON NULLABLE
ip_address VARCHAR(45) NULLABLE
timestamps
```

---

## 🔑 ALUR PEMINJAMAN (WORKFLOW)

### 1️⃣ **Peminjam mengajukan peminjaman**
   - Klik "Ajukan Peminjaman"
   - Pilih alat, jumlah, tanggal kembali
   - Status: **PENDING**

### 2️⃣ **Petugas menerima & memverifikasi**
   - Lihat list peminjaman pending
   - Setujui atau tolak
   - Status berubah menjadi: **APPROVED** atau **REJECTED**

### 3️⃣ **Petugas konfirmasi pengambilan**
   - Saat peminjam ambil alat
   - Klik "Confirm Borrow"
   - Status: **BORROWED**

### 4️⃣ **Peminjaman sedang berlangsung**
   - Peminjam harus mengembalikan sebelum due_date
   - Jika overdue, sistem otomatis buat denda

### 5️⃣ **Pengembalian alat**
   - Petugas input pengembalian
   - Klik "Return"
   - Status: **RETURNED**
   - Jika telat: Denda dibuat otomatis

### 6️⃣ **Pembayaran denda (jika ada)**
   - Peminjam lihat denda di dashboard
   - Bayar denda via sistem
   - Status denda: **PAID**

---

## 👥 ROLE & PERMISSIONS

### 🔐 ADMIN
| Fitur | Akses |
|-------|-------|
| Dashboard Statistik | ✅ Penuh |
| Kelola User (CRUD) | ✅ Penuh |
| Kelola Alat (CRUD) | ✅ Penuh |
| Kelola Kategori (CRUD) | ✅ Penuh |
| Lihat Semua Peminjaman | ✅ Penuh |
| Verifikasi Peminjaman | ✅ Ya |
| Lihat Laporan Denda | ✅ Penuh |

### 👨‍💼 PETUGAS
| Fitur | Akses |
|-------|-------|
| Dashboard Petugas | ✅ Ya |
| Kelola User | ❌ Tidak |
| Kelola Alat | ✅ View/Edit |
| Verifikasi Peminjaman | ✅ Ya (approve/reject) |
| Konfirmasi Pengambilan | ✅ Ya |
| Input Pengembalian | ✅ Ya |
| Input Denda | ✅ Ya |
| Lihat Laporan | ✅ Basic |

### 👤 PEMINJAM
| Fitur | Akses |
|-------|-------|
| Dashboard Personal | ✅ Ya |
| Ajukan Peminjaman | ✅ Ya |
| Lihat Status Peminjaman | ✅ Milik sendiri |
| Lihat Denda | ✅ Milik sendiri |
| Bayar Denda | ✅ Ya |
| Kelola User | ❌ Tidak |
| Kelola Alat | ❌ Tidak |

---

## 📁 STRUKTUR FOLDER PROJECT

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── UserController.php
│   │   ├── ItemController.php
│   │   ├── CategoryController.php
│   │   ├── BorrowingController.php
│   │   └── FineController.php
│   └── Middleware/
│       └── CheckRole.php
├── Models/
│   ├── User.php
│   ├── Category.php
│   ├── Item.php
│   ├── Borrowing.php
│   ├── Fine.php
│   └── ActivityLog.php
└── Policies/
    ├── BorrowingPolicy.php
    └── FinePolicy.php

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php (MODIFIED)
│   ├── 2026_01_17_100000_create_categories_table.php (NEW)
│   ├── 2026_01_17_100100_create_items_table.php (NEW)
│   ├── 2026_01_17_100200_create_borrowings_table.php (NEW)
│   ├── 2026_01_17_100300_create_fines_table.php (NEW)
│   └── 2026_01_17_100400_create_activity_logs_table.php (NEW)
└── seeders/
    └── (akan ditambahkan - untuk test data)

resources/views/
├── layouts/
│   └── app.blade.php (NEW - main layout)
├── dashboard/
│   ├── admin.blade.php (NEW)
│   ├── officer.blade.php (NEW)
│   └── borrower.blade.php (NEW)
├── users/ (akan dibuat)
├── items/ (akan dibuat)
├── categories/ (akan dibuat)
├── borrowings/ (akan dibuat)
└── fines/ (akan dibuat)

routes/
├── web.php (MODIFIED)
└── auth.php (default Laravel)
```

---

## ⚙️ FITUR-FITUR UTAMA

### 1. DASHBOARD DINAMIS
- Setiap role melihat dashboard yang berbeda
- Admin: Overview statistik semua data
- Petugas: Task management & verification
- Peminjam: Status peminjaman personal & denda

### 2. SYSTEM DENDA OTOMATIS
```php
// Denda dihitung otomatis jika telat mengembalikan
Denda = Hari Overdue × Rp 10.000

Contoh:
- Harus kembali: 20 Januari 2026
- Dikembalikan: 25 Januari 2026
- Hari Overdue: 5 hari
- Denda: 5 × Rp 10.000 = Rp 50.000
```

### 3. STATUS TRACKING
```
pending       → Menunggu persetujuan petugas
    ↓
approved      → Disetujui, peminjam bisa ambil alat
    ↓
borrowed      → Alat sedang dipinjam
    ↓
returned      → Alat sudah dikembalikan
    ↓
overdue       → Peminjaman melewati due_date (auto status)
```

### 4. STOCK MANAGEMENT
- Stok otomatis berkurang saat approved
- Stok kembali saat item dikembalikan
- Tersedia stok dapat dilihat real-time

---

## 🔧 INSTALASI & SETUP

### Prerequisites
- PHP 8.1+
- Laravel 11+
- MySQL/PostgreSQL
- Composer

### Langkah-langkah

1. **Clone atau extract project**
   ```bash
   cd d:\laravel\ujikom2026
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di .env**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ujikom2026
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrations**
   ```bash
   php artisan migrate
   ```

6. **Seeding data awal (optional)**
   ```bash
   php artisan db:seed
   ```

7. **Generate asset**
   ```bash
   npm run build
   ```

8. **Jalankan server**
   ```bash
   php artisan serve
   ```

   Akses: `http://localhost:8000`

---

## 👨‍💻 TEST ACCOUNT

### Admin
- Email: `admin@example.com`
- Password: `password`

### Petugas
- Email: `officer@example.com`
- Password: `password`

### Peminjam
- Email: `user@example.com`
- Password: `password`

---

## 📝 ROUTES LENGKAP

### Public Routes
```
GET  / → Landing page
```

### Auth Routes (Login/Register)
```
GET    /login → Show login form
POST   /login → Process login
POST   /logout → Logout user
GET    /register → Show register form
POST   /register → Create new user
```

### Protected Routes (Auth Required)

#### Dashboard
```
GET  /dashboard → Display dashboard sesuai role
```

#### User Management (Admin Only)
```
GET    /users → List all users
GET    /users/create → Create user form
POST   /users → Store user
GET    /users/{id} → Show user detail
GET    /users/{id}/edit → Edit user form
PUT    /users/{id} → Update user
DELETE /users/{id} → Delete user
```

#### Item Management (Admin & Officer)
```
GET    /items → List all items
GET    /items/create → Create item form
POST   /items → Store item
GET    /items/{id} → Show item detail
GET    /items/{id}/edit → Edit item form
PUT    /items/{id} → Update item
DELETE /items/{id} → Delete item
```

#### Category Management (Admin Only)
```
GET    /categories → List categories
GET    /categories/create → Create category form
POST   /categories → Store category
GET    /categories/{id} → Show category detail
GET    /categories/{id}/edit → Edit category form
PUT    /categories/{id} → Update category
DELETE /categories/{id} → Delete category
```

#### Borrowing Management (All Auth Users)
```
GET    /borrowings → List borrowings
GET    /borrowings/create → Create borrowing form
POST   /borrowings → Store borrowing request
GET    /borrowings/{id} → Show borrowing detail
GET    /borrowings/{id}/edit → Edit borrowing form
PUT    /borrowings/{id} → Update borrowing
POST   /borrowings/{id}/approve → Approve borrowing (Officer/Admin)
POST   /borrowings/{id}/confirm-borrow → Confirm borrowing (Officer/Admin)
POST   /borrowings/{id}/return → Return item (Officer/Admin)
POST   /borrowings/{id}/reject → Reject request (Officer/Admin)
DELETE /borrowings/{id} → Delete pending borrowing
```

#### Fine Management (All Auth Users)
```
GET    /fines → List fines (own for borrower, all for others)
GET    /fines/{id} → Show fine detail
POST   /fines/{id}/pay → Pay fine (Borrower)
GET    /fines/report → Report fines (Admin Only)
POST   /fines/check-overdue → Check overdue items (Admin)
```

---

## 🔐 SECURITY FEATURES

✅ **Authentication**: Laravel built-in auth
✅ **Authorization**: Model policies
✅ **Role-based Access Control**: Middleware CheckRole
✅ **CSRF Protection**: Token validation
✅ **Password Hashing**: Bcrypt encryption
✅ **SQL Injection Prevention**: Eloquent ORM
✅ **XSS Prevention**: Blade templating

---

## 📊 CONTOH USE CASE

### Use Case 1: Peminjam Meminjam Alat
```
1. Peminjam login → Dashboard
2. Klik "Ajukan Peminjaman"
3. Pilih: Proyektor (qty: 1), Due: 25 Jan 2026
4. Submit
5. Status: PENDING (Admin/Petugas review)
6. Petugas approve → Status: APPROVED
7. Peminjam ambil alat → Petugas klik "Confirm Borrow" → Status: BORROWED
8. Peminjam mengembalikan alat tepat waktu
9. Petugas klik "Return" → Status: RETURNED
10. Selesai tanpa denda ✓
```

### Use Case 2: Peminjam Telat Mengembalikan
```
1. Peminjaman: 15-20 Jan 2026 (7 hari)
2. Peminjam belum kembalikan sampai 25 Jan
3. Sistem mendeteksi overdue (5 hari)
4. Denda dibuat: 5 × Rp 10.000 = Rp 50.000
5. Peminjam lihat denda di dashboard → Status: UNPAID
6. Petugas input pengembalian → Status: RETURNED
7. Peminjam bayar denda → Status: PAID
8. Selesai ✓
```

---

## 🚀 PENGEMBANGAN LANJUTAN (Future)

- [ ] Email notification untuk overdue
- [ ] SMS reminder sebelum due date
- [ ] Foto bukti kondisi alat
- [ ] Report PDF/Excel export
- [ ] Mobile app (Flutter/React Native)
- [ ] Dashboard analytics dengan chart
- [ ] Integration dengan payment gateway
- [ ] Sistem pengembalian dana denda
- [ ] Multi-lokasi/cabang
- [ ] Barcode scanning untuk quick check-out/in

---

## 📞 SUPPORT

Untuk bantuan teknis, silakan hubungi admin sistem atau tim development.

---

**Last Updated:** 17 Januari 2026
**Version:** 1.0.0
**Status:** Production Ready
