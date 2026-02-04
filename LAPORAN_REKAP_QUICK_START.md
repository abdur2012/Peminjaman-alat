# 🚀 QUICK START - LAPORAN REKAP & EXPORT EXCEL

## 5 Langkah Akses Laporan Rekap

### 1️⃣ Login sebagai Admin
```
URL: http://localhost:8000/login
Email: admin@example.com
Password: password
```

### 2️⃣ Akses Dashboard Laporan
**Pilih salah satu:**
- Klik menu sidebar: **"Laporan Rekap"**
- Atau akses langsung: `http://localhost:8000/reports`

### 3️⃣ Lihat Statistik
Dashboard akan menampilkan:
- 📊 4 Card Statistik Umum
- 📈 Statistik Peminjaman
- 💰 Statistik Denda
- 🏆 Top 10 Barang & Peminjam
- 📋 Data Terbaru

### 4️⃣ Export ke Excel
Pilih tombol export:
- **Export Semua** - Lengkap (6 sheets)
- **Export Peminjaman** - Data peminjaman saja
- **Export Denda** - Data denda saja
- **Export Stok Barang** - Data barang saja

File akan otomatis terunduh dengan nama:
```
Laporan_Rekap_2026-01-31_14-30-45.xlsx
Laporan_Peminjaman_2026-01-31_14-30-45.xlsx
Laporan_Denda_2026-01-31_14-30-45.xlsx
Laporan_Stok_Barang_2026-01-31_14-30-45.xlsx
```

### 5️⃣ Buka File Excel
- ✅ File format: `.xlsx` (Excel 2007+)
- ✅ Multiple sheets untuk export lengkap
- ✅ Auto-formatted columns
- ✅ Warna header untuk setiap sheet
- ✅ Currency format (Rp)
- ✅ Date format (dd-mm-yyyy)

---

## 📋 Sheet Content (Export Lengkap)

### Sheet 1: Dashboard
```
Ringkasan Statistik:
- Total Barang
- Total Peminjaman
- Total Denda
- Total Pengguna
- Peminjaman Aktif/Dikembalikan/Terlambat
- Total Denda Terbayar/Belum Terbayar
```

### Sheet 2: Peminjaman
```
Kolom:
ID | Peminjam | Barang | Jumlah | Tanggal Pinjam | 
Tanggal Jatuh Tempo | Tanggal Kembali | Status | Catatan
```

### Sheet 3: Denda
```
Kolom:
ID | Peminjam | Barang | Jumlah Denda | Tanggal Denda | 
Tanggal Bayar | Status | Catatan
```

### Sheet 4: Stok Barang
```
Kolom:
ID | Kode Barang | Nama Barang | Kategori | Stok | Deskripsi
```

### Sheet 5: Kategori
```
Kolom:
ID | Nama Kategori | Jumlah Barang
```

### Sheet 6: Pengguna
```
Kolom:
ID | Nama | Email | Telepon | Alamat | Jumlah Peminjaman
```

---

## 🎨 Fitur Dashboard

### Statistik Cards
| Card | Warna | Info |
|------|-------|------|
| Total Barang | 🔵 Biru | Semua barang di sistem |
| Total Peminjaman | 🟢 Hijau | Semua riwayat peminjaman |
| Total Denda | 🔴 Merah | Semua denda |
| Total Pengguna | 🟣 Ungu | User non-admin |

### Status Badges
- 🔵 **Aktif** = Sedang dipinjam
- 🟢 **Terbayar** = Denda sudah dibayar
- 🟢 **Dikembalikan** = Barang sudah kembali
- 🔴 **Terlambat** = Peminjaman melewati jatuh tempo
- 🔴 **Belum Terbayar** = Denda belum dibayar

### Data Tables
- **Top 10 Barang** - Urut berdasarkan jumlah peminjaman
- **Top 10 Peminjam** - Urut berdasarkan jumlah pinjam
- **Peminjaman Terbaru** - 10 data terakhir
- **Denda Terbaru** - 10 data terakhir

---

## 🔐 Keamanan

✅ **Hanya Admin yang bisa akses**
- Non-admin users akan ditolak dengan error **403 Unauthorized**
- Session harus valid (sudah login)
- Role check dilakukan di middleware dan controller

✅ **Tidak ada akses langsung ke Excel**
- Excel hanya bisa di-generate oleh sistem
- Data fresh dari database setiap kali export

---

## 💡 Tips & Tricks

### 1. Cetak Laporan
```
1. Klik tombol "Cetak"
2. Gunakan browser's Print Preview
3. Pilih "Save as PDF" untuk simpan offline
4. Atau print langsung ke printer
```

### 2. Filter Data di Excel
```
1. Buka file Excel yang sudah di-download
2. Highlight header row
3. Gunakan Data → AutoFilter
4. Klik dropdown di kolom yang ingin difilter
5. Pilih value yang ingin ditampilkan
```

### 3. Buat Chart di Excel
```
1. Select data
2. Insert → Chart
3. Pilih chart type (Column, Line, Pie, dll)
4. Customize sesuai kebutuhan
```

### 4. Share Report
```
1. Export file ke Excel
2. Share file .xlsx ke stakeholder
3. Mereka bisa membuka dan analyze tanpa login
```

---

## ❓ FAQ

**Q: Berapa lama file di-generate?**  
A: Instant! File generated langsung dari database

**Q: Bisakah saya edit file Excel?**  
A: Ya, file Excel standard - bisa diedit seperti file Excel biasa

**Q: Bagaimana jika data berubah?**  
A: Buat export baru untuk mendapatkan data terbaru

**Q: Apakah file tersimpan di server?**  
A: File langsung di-download ke browser, tidak tersimpan di server

**Q: Bisakah non-admin akses laporan?**  
A: Tidak. Hanya admin yang punya akses penuh ke laporan

**Q: Format file apa yang di-export?**  
A: Excel format (.xlsx) - kompatibel dengan Microsoft Excel dan LibreOffice

---

## 🎯 Penggunaan Umum

### Use Case 1: Laporan Harian
```
Setiap hari:
1. Buka /reports
2. Klik "Export Lengkap"
3. Rename file dengan tanggal
4. Simpan di folder archive
```

### Use Case 2: Analisis Peminjaman
```
1. Buka /reports
2. Lihat "Top 10 Barang Sering Dipinjam"
3. Lihat "Top 10 Peminjam"
4. Export data peminjaman untuk detailed analysis
```

### Use Case 3: Audit Denda
```
1. Buka /reports
2. Lihat "Statistik Denda"
3. Export denda untuk cross-check
4. Identifikasi denda yang belum terbayar
```

### Use Case 4: Monitoring Stok
```
1. Buka /reports
2. Export "Stok Barang"
3. Identifikasi barang dengan stok rendah
4. Buat purchase order jika diperlukan
```

---

## 🔧 Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Error 403 Unauthorized | Login dengan akun admin |
| File tidak terunduh | Refresh halaman, coba lagi |
| Data kosong di Excel | Pastikan ada data di database |
| Menu tidak muncul | Pastikan sudah login sebagai admin |
| Export lambat | Tunggu sebentar, data besar butuh proses |

---

## 📞 Support

Untuk pertanyaan atau bantuan:
1. Periksa dokumentasi di `LAPORAN_REKAP_DOKUMENTASI.md`
2. Lihat implementation details di `IMPLEMENTASI_LAPORAN_REKAP.md`
3. Verifikasi checklist di `LAPORAN_REKAP_CHECKLIST.md`

---

**Status**: ✅ Ready to Use  
**Version**: 1.0.0  
**Terakhir Update**: 31 Januari 2026
