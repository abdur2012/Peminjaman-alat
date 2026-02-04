# Panduan Laporan Rekap dan Export Excel

## 📋 Deskripsi Fitur

Laporan rekap adalah fitur yang memungkinkan **Admin** saja untuk melihat ringkasan lengkap sistem peminjaman barang dan mengekspor data ke dalam format Excel.

## 🔐 Keamanan & Akses

- **Hanya Role Admin** yang dapat mengakses fitur laporan
- Middleware `IsAdmin` melindungi semua route laporan
- User non-admin akan mendapatkan pesan **403 Unauthorized** jika mencoba mengakses

## 📍 Route dan URL

### Dashboard Laporan
- **URL**: `/reports`
- **Route Name**: `report.index`
- **Method**: GET

### Export Endpoints
1. **Export Lengkap (Semua Data)**
   - URL: `/reports/export`
   - Route: `report.export`
   - File: `Laporan_Rekap_YYYY-MM-DD_HH-MM-SS.xlsx`

2. **Export Data Peminjaman**
   - URL: `/reports/export-borrowings`
   - Route: `report.export-borrowings`
   - File: `Laporan_Peminjaman_YYYY-MM-DD_HH-MM-SS.xlsx`

3. **Export Data Denda**
   - URL: `/reports/export-fines`
   - Route: `report.export-fines`
   - File: `Laporan_Denda_YYYY-MM-DD_HH-MM-SS.xlsx`

4. **Export Data Stok Barang**
   - URL: `/reports/export-items`
   - Route: `report.export-items`
   - File: `Laporan_Stok_Barang_YYYY-MM-DD_HH-MM-SS.xlsx`

## 📊 Konten Laporan Dashboard

### Statistik Umum (Cards)
- Total Barang
- Total Peminjaman
- Total Denda
- Total Pengguna

### Statistik Peminjaman
- Aktif (Sedang Dipinjam)
- Sudah Dikembalikan
- Terlambat

### Statistik Denda
- Total Denda (Rp)
- Denda Terbayar (Rp)
- Denda Belum Terbayar (Rp)

### Data Lainnya
- Top 10 Barang yang Sering Dipinjam
- Top 10 Peminjam
- Peminjaman Terbaru (10 entri)
- Denda Terbaru (10 entri)

## 📁 File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── ReportController.php
│   └── Middleware/
│       └── IsAdmin.php
├── Exports/
│   ├── ReportExport.php
│   ├── BorrowingsExport.php
│   ├── FinesExport.php
│   ├── ItemsExport.php
│   └── (Sheet classes)
├── Models/
│   ├── Borrowing.php
│   ├── Fine.php
│   ├── Item.php
│   └── User.php
│
resources/
├── views/
│   └── reports/
│       └── index.blade.php
│
routes/
└── web.php
```

## 🛠️ Installation & Setup

### 1. Package Installation (✓ Sudah Diinstall)
```bash
composer require maatwebsite/excel
```

### 2. File Created
- ✅ `app/Http/Controllers/ReportController.php`
- ✅ `app/Http/Middleware/IsAdmin.php`
- ✅ `app/Exports/ReportExport.php`
- ✅ `app/Exports/BorrowingsExport.php`
- ✅ `app/Exports/FinesExport.php`
- ✅ `app/Exports/ItemsExport.php`
- ✅ `resources/views/reports/index.blade.php`
- ✅ Routes ditambahkan ke `routes/web.php`
- ✅ Middleware didaftarkan di `bootstrap/app.php`

## 📈 Export Excel Features

### Multiple Sheets (Laporan Lengkap)
Ketika export lengkap, file Excel akan berisi tab-tab berikut:
1. **Dashboard** - Ringkasan statistik
2. **Peminjaman** - Detail semua peminjaman
3. **Denda** - Detail semua denda
4. **Stok Barang** - Daftar barang dan stok
5. **Kategori** - Daftar kategori dan jumlah barang
6. **Pengguna** - Daftar pengguna dan statistik peminjaman

### Styling
- Header berwarna-warni sesuai kategori
- Auto-sized columns
- Centered text untuk header
- Formatting currency untuk nominal denda

## 🎯 Menggunakan Fitur

### 1. Akses Dashboard Laporan
- Login sebagai Admin
- Buka menu atau akses `/reports` langsung
- Anda akan melihat dashboard dengan statistik lengkap

### 2. Export Data
- Pilih tombol export sesuai kebutuhan
- File akan otomatis diunduh
- Format: Excel (.xlsx) dengan timestamp

### 3. Cetak Laporan
- Klik tombol "Cetak" di dashboard
- Gunakan Print Preview browser
- Pilih "Save as PDF" untuk menyimpan sebagai PDF

## 🔒 Keamanan

### Authorization
```php
// Middleware di constructor ReportController
public function __construct()
{
    $this->middleware(['auth', 'admin']);
}
```

### Di Routes
```php
Route::middleware('role:admin')->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('report.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('report.export');
    // ... other routes
});
```

## 📋 Kolom Data Export

### Peminjaman
- ID, Peminjam, Barang, Jumlah, Tanggal Pinjam, Tanggal Jatuh Tempo, Tanggal Kembali, Status, Catatan

### Denda
- ID, Peminjam, Barang, Jumlah Denda, Tanggal Denda, Tanggal Bayar, Status, Catatan

### Stok Barang
- ID, Kode Barang, Nama Barang, Kategori, Stok, Deskripsi

### Kategori
- ID, Nama Kategori, Jumlah Barang

### Pengguna
- ID, Nama, Email, Telepon, Alamat, Jumlah Peminjaman

## 🐛 Troubleshooting

### Jika mendapat error 403
- Pastikan Anda login sebagai Admin
- Periksa role di database: `SELECT * FROM users WHERE role = 'admin';`

### Jika file tidak terunduh
- Pastikan storage sudah writable: `chmod -R 755 storage/`
- Clear cache: `php artisan cache:clear`

### Jika data tidak muncul
- Pastikan ada data di database
- Jalankan: `php artisan migrate:fresh --seed`

## 🚀 Cara Menggunakan Dari Blade Template

```blade
<!-- Link ke Dashboard Laporan -->
<a href="{{ route('report.index') }}">Lihat Laporan</a>

<!-- Link Export Lengkap -->
<a href="{{ route('report.export') }}">Export Lengkap</a>

<!-- Link Export Peminjaman -->
<a href="{{ route('report.export-borrowings') }}">Export Peminjaman</a>
```

## 📝 Controller Methods

```php
// Menampilkan dashboard laporan
ReportController@index()

// Export semua data (multi-sheet)
ReportController@export()

// Export data peminjaman
ReportController@exportBorrowings()

// Export data denda
ReportController@exportFines()

// Export data stok barang
ReportController@exportItems()

// Helper: Trend peminjaman 7 hari terakhir
ReportController@getBorrowingsTrend()

// Helper: Trend denda 7 hari terakhir
ReportController@getFinesTrend()
```

## 🎨 UI/UX Features

✅ Dashboard dengan cards statistik  
✅ Gradient backgrounds untuk visual appeal  
✅ Responsive design (mobile-friendly)  
✅ Hover effects pada tables  
✅ Color-coded status badges  
✅ Print-friendly styling  
✅ Currency formatting untuk nominal  
✅ Date formatting yang konsisten  

## ✨ Next Steps (Optional Enhancements)

- [ ] Tambah filter date range untuk export
- [ ] Tambah chart/grafik untuk visualisasi trend
- [ ] Email automated reports
- [ ] Schedule export otomatis
- [ ] Add signature pada laporan
- [ ] Export format PDF
- [ ] CSV export option
