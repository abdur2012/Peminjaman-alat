# 🚀 QUICK START GUIDE - Aplikasi Peminjaman Alat

## 1️⃣ SETUP AWAL

### A. Database Configuration
Edit file `.env` dan pastikan konfigurasi database sudah benar:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ujikom2026
DB_USERNAME=root
DB_PASSWORD=
```

### B. Install Dependencies
```bash
cd d:\laravel\ujikom2026
composer install
npm install
npm run build
```

### C. Generate Key
```bash
php artisan key:generate
```

### D. Run Migrations
```bash
php artisan migrate
```

### E. Seed Database dengan Data Test
```bash
php artisan db:seed
```

---

## 2️⃣ JALANKAN APLIKASI

```bash
php artisan serve
```

Akses: **http://localhost:8000**

---

## 3️⃣ TEST ACCOUNT LOGIN

### Admin
```
Email: admin@example.com
Password: password
Role: Admin
```

### Petugas
```
Email: officer@example.com
Password: password
Role: Petugas
```

### Peminjam
```
Email: user@example.com
Password: password
Role: Peminjam
```

---

## 4️⃣ TESTING WORKFLOW

### Test Case 1: Peminjaman Alat Normal (Tanpa Denda)

1. **Login sebagai PEMINJAM**
   - Email: user@example.com
   - Password: password

2. **Lihat Dashboard**
   - Klik "Dashboard" di sidebar
   - Lihat statistik: Alat Dipinjam, Menunggu, Denda

3. **Ajukan Peminjaman**
   - Klik "Ajukan Peminjaman"
   - Pilih alat: "Proyektor" (qty: 1)
   - Due Date: Set ke 7 hari ke depan
   - Klik "Kirim Permohonan"
   - Status: **PENDING** (menunggu persetujuan)

4. **Login sebagai PETUGAS**
   - Email: officer@example.com
   - Password: password
   - Di dashboard lihat "Menunggu Persetujuan"

5. **Petugas Approve Peminjaman**
   - Klik ikon "Setuju" (✓)
   - Status berubah: **APPROVED**

6. **Petugas Confirm Borrow**
   - Saat peminjam ambil alat, klik ikon "Confirm" (✓ circle)
   - Status berubah: **BORROWED**

7. **Peminjam Kembalikan (Tepat Waktu)**
   - Login kembali sebagai peminjam
   - Di dashboard klik "Peminjaman Saya"
   - Klik detail peminjaman
   - Petugas klik "Return" (↶)
   - Status: **RETURNED**
   - **TIDAK ADA DENDA** ✓

---

### Test Case 2: Peminjaman Alat dengan Denda (Telat)

1. **Buat Peminjaman Baru** (seperti test case 1, sampai status BORROWED)

2. **Tunggu Past Due Date**
   - Edit database langsung atau modifikasi due_date di database
   - Set due_date lebih dulu dari tanggal hari ini

3. **Petugas Input Pengembalian**
   - Klik "Return"
   - Sistem otomatis hitung denda:
     - Misal overdue 3 hari
     - Denda: 3 × Rp 10.000 = Rp 30.000

4. **Peminjam Lihat & Bayar Denda**
   - Login sebagai peminjam
   - Dashboard akan menampilkan "Denda Belum Dibayar"
   - Klik "Bayar" pada denda
   - Status denda berubah: **PAID**

---

### Test Case 3: Admin View

1. **Login sebagai ADMIN**
   - Email: admin@example.com
   - Password: password

2. **Lihat Dashboard Admin**
   - Total Users: 6
   - Total Stok Alat: banyak
   - Peminjaman Overdue: berapakah
   - Denda Belum Dibayar: berapa total

3. **Kelola User**
   - Klik "Kelola User" di sidebar
   - Lihat list semua users
   - Bisa create, edit, delete user

4. **Kelola Alat**
   - Klik "Kelola Alat"
   - View/Edit/Delete items

5. **Kelola Kategori**
   - Klik "Kategori"
   - View/Edit/Delete categories

6. **Laporan Denda**
   - Klik "Laporan Denda"
   - Lihat semua denda (paid & unpaid)

---

## 5️⃣ FEATURE TESTING

### Test Permission

#### Admin dapat:
- ✅ Buka semua halaman
- ✅ Create/Edit/Delete user
- ✅ Create/Edit/Delete item
- ✅ Create/Edit/Delete category
- ✅ Approve/Reject peminjaman
- ✅ View laporan lengkap

#### Petugas dapat:
- ✅ Approve/Reject peminjaman
- ✅ Confirm borrow
- ✅ Input return
- ✅ View items
- ✅ Lihat denda
- ❌ Tidak bisa manage user
- ❌ Tidak bisa create item

#### Peminjam dapat:
- ✅ Ajukan peminjaman
- ✅ Edit peminjaman (jika masih pending)
- ✅ Lihat status peminjaman mereka
- ✅ Bayar denda
- ❌ Tidak bisa akses user management
- ❌ Tidak bisa akses item management

---

## 6️⃣ DATABASE QUERY TESTING

### Check Users
```sql
SELECT id, name, email, role FROM users;
```

### Check Borrowings
```sql
SELECT b.*, u.name as peminjam, i.name as alat, b.status 
FROM borrowings b
JOIN users u ON b.user_id = u.id
JOIN items i ON b.item_id = i.id
ORDER BY b.created_at DESC;
```

### Check Fines
```sql
SELECT f.*, b.id as borrowing_id, u.name as peminjam, i.name as alat
FROM fines f
JOIN borrowings b ON f.borrowing_id = b.id
JOIN users u ON b.user_id = u.id
JOIN items i ON b.item_id = i.id
ORDER BY f.created_at DESC;
```

### Check Stock
```sql
SELECT i.name, i.stock, COUNT(b.id) as sedang_dipinjam, 
       (i.stock - COUNT(b.id)) as tersedia
FROM items i
LEFT JOIN borrowings b ON i.id = b.item_id AND b.status = 'borrowed'
GROUP BY i.id, i.name, i.stock;
```

---

## 7️⃣ COMMON ISSUES & SOLUTIONS

### Issue: "Column not found" saat db:seed
**Solution**: 
```bash
php artisan migrate
php artisan db:seed
```

### Issue: 404 "Route not found"
**Solution**: 
```bash
php artisan route:cache
php artisan route:clear
```

### Issue: Login tidak bisa ke dashboard
**Solution**: Pastikan sudah jalankan migrations dan seeding
```bash
php artisan migrate:fresh --seed
```

### Issue: CORS atau validation error
**Solution**: Clear cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 8️⃣ FILE PENTING UNTUK REFERENCE

### Controllers
- `app/Http/Controllers/DashboardController.php` - Dashboard logic
- `app/Http/Controllers/BorrowingController.php` - Workflow peminjaman
- `app/Http/Controllers/FineController.php` - Logic denda

### Models
- `app/Models/Borrowing.php` - Metode `markAsReturned()`, `isOverdue()`
- `app/Models/Fine.php` - Metode `markAsPaid()`
- `app/Models/User.php` - Metode `getTotalFines()`, `isAdmin()`, dll

### Views
- `resources/views/layouts/app.blade.php` - Main layout
- `resources/views/dashboard/*.blade.php` - 3 dashboard berbeda

### Routes
- `routes/web.php` - Semua route kecuali auth
- `routes/auth.php` - Auth routes (login, register, dll)

---

## 9️⃣ NEXT STEPS

### Immediate (Segera)
1. ✅ Test seluruh workflow
2. ✅ Cek permissions & authorization
3. ✅ Validate semua form input
4. ✅ Test responsiveness

### Short Term (Minggu depan)
1. Buat remaining view files (users, items, categories, fines, auth)
2. Add email notifications
3. Add activity logging
4. Setup scheduled tasks untuk overdue checking

### Medium Term (Bulan depan)
1. Add PDF export untuk reports
2. Add dashboard charts
3. Add barcode scanning
4. Add photo evidence

### Long Term (Kuartal depan)
1. Mobile app development
2. Payment gateway integration
3. Multi-location support
4. Advanced analytics

---

## 🎯 KEY METRICS UNTUK MONITOR

- Total Peminjaman per bulan
- Tingkat Keterlambatan
- Total Denda yang dikumpulkan
- Item yang paling sering dipinjam
- User yang paling aktif
- Tingkat Return tepat waktu

---

## 📞 SUPPORT & DOCUMENTATION

- **Full Documentation**: Buka `DOKUMENTASI.md`
- **Implementation Checklist**: Buka `CHECKLIST.md`
- **API Documentation**: (akan dibuat nanti)

---

**Happy Testing! 🎉**

Jika ada pertanyaan atau error, silakan check log files di `storage/logs/`

---

Last Updated: 17 Januari 2026
