# 📊 ANALISIS PROJECT APLIKASI PEMINJAMAN ALAT

## 📋 RINGKASAN PROJECT

**Nama Aplikasi:** Sistem Manajemen Peminjaman Alat  
**Teknologi:** Laravel 11 + Vue.js + Tailwind CSS  
**Database:** MySQL/PostgreSQL  
**Fitur Utama:** Manajemen peminjaman, persetujuan, pengembalian, dan denda

---

## 🏗️ ARSITEKTUR SISTEM

### Stack Teknologi
- **Backend:** Laravel 11 (PHP Framework)
- **Frontend:** Vue.js 3 + Inertia.js
- **Styling:** Tailwind CSS
- **Database:** Relational (MySQL/PostgreSQL)
- **Build Tools:** Vite

### Struktur Folder
```
├── app/
│   ├── Models/              # Entity Models
│   ├── Http/Controllers/    # Business Logic
│   ├── Exports/             # Export functionality
│   └── Policies/            # Authorization
├── database/
│   ├── migrations/          # Schema definitions
│   ├── factories/           # Fake data generators
│   └── seeders/             # Database seeding
├── resources/
│   ├── css/                 # Stylesheets
│   ├── js/                  # Vue components
│   └── views/               # Blade templates
├── routes/                  # API routes
└── storage/                 # File storage
```

---

## 📊 ENTITY RELATIONSHIP DIAGRAM (ERD)

### Visualisasi ERD

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                                                                               │
│                          ┌──────────────┐                                    │
│                          │    USERS     │                                    │
│                          ├──────────────┤                                    │
│                          │ id (PK)      │◄──────────────┐                    │
│                          │ name         │               │                    │
│                          │ email        │               │                    │
│                          │ password     │               │                    │
│                          │ role         │               │ (1:N)              │
│                          │ phone        │               │                    │
│                          │ address      │               │                    │
│                          │ timestamps   │               │                    │
│                          └──────────────┘               │                    │
│                              ▲    ▲                     │                    │
│                  (1:N) ┌──────┘    │                    │                    │
│                        │      (1:N)│approved_by         │                    │
│                        │           │                    │                    │
│                        │      ┌────▼───────────┐        │                    │
│                        │      │  BORROWINGS   │        │                    │
│                        │      ├───────────────┤        │                    │
│      ┌─────────────┐   │      │ id (PK)       │        │                    │
│      │ CATEGORIES  │   │      │ user_id (FK)  ├────────┘                    │
│      ├─────────────┤   │      │ item_id (FK)  │                             │
│      │ id (PK)     │   │      │ quantity      │                             │
│      │ name        │   │      │ borrow_date   │                             │
│      │ description │   │      │ due_date      │                             │
│      │ timestamps  │   │      │ return_date   │                             │
│      └─────────────┘   │      │ status        │                             │
│          ▲             │      │ notes         │                             │
│          │(1:N)        │      │ approved_by   │                             │
│          │             │      │ timestamps    │                             │
│          │             │      └────┬──────────┘                             │
│      ┌───┴──────────┐   │           │                                        │
│      │    ITEMS     │   │           │(1:N)                                   │
│      ├──────────────┤   │           │                                        │
│      │ id (PK)      │◄──┘           │                                        │
│      │ name         │               │                                        │
│      │ category_id  │               │                                        │
│      │ stock        │               │                                        │
│      │ description  │               │                                        │
│      │ item_code    │               │                                        │
│      │ timestamps   │               │                                        │
│      └──────────────┘               │                                        │
│                                     │                                        │
│                        ┌────────────▼───┐                                    │
│                        │     FINES      │                                    │
│                        ├────────────────┤                                    │
│                        │ id (PK)        │                                    │
│                        │ borrowing_id   │(N:1)                               │
│                        │ amount         │                                    │
│                        │ fine_date      │                                    │
│                        │ paid_date      │                                    │
│                        │ status         │                                    │
│                        │ notes          │                                    │
│                        │ timestamps     │                                    │
│                        └────────────────┘                                    │
│                                                                               │
│                        ┌────────────────┐                                    │
│                        │ ACTIVITY_LOGS  │                                    │
│                        ├────────────────┤                                    │
│                        │ id (PK)        │                                    │
│                        │ user_id (FK)   │                                    │
│                        │ action         │                                    │
│                        │ model_type     │                                    │
│                        │ model_id       │                                    │
│                        │ changes (JSON) │                                    │
│                        │ ip_address     │                                    │
│                        │ timestamps     │                                    │
│                        └────────────────┘                                    │
│                                                                               │
└─────────────────────────────────────────────────────────────────────────────┘
```

---

## 📑 PENJELASAN ENTITY

### 1. **USERS** (Pengguna)
**Deskripsi:** Menyimpan informasi pengguna sistem

| Field | Type | Keterangan |
|-------|------|-----------|
| id | BIGINT (PK) | Primary Key |
| name | VARCHAR | Nama pengguna |
| email | VARCHAR (UNIQUE) | Email unik untuk login |
| password | VARCHAR | Password terenkripsi |
| role | VARCHAR | admin, petugas, peminjam |
| phone | VARCHAR | Nomor telepon |
| address | TEXT | Alamat pengguna |
| email_verified_at | TIMESTAMP | Verifikasi email |
| timestamps | TIMESTAMP | created_at, updated_at |

**Relationships:**
- 1:N dengan BORROWINGS (sebagai peminjam)
- 1:N dengan BORROWINGS (sebagai approver via approved_by)
- 1:N dengan ACTIVITY_LOGS

---

### 2. **CATEGORIES** (Kategori Alat)
**Deskripsi:** Kategori/jenis alat yang tersedia

| Field | Type | Keterangan |
|-------|------|-----------|
| id | BIGINT (PK) | Primary Key |
| name | VARCHAR (UNIQUE) | Nama kategori |
| description | TEXT | Deskripsi kategori |
| timestamps | TIMESTAMP | created_at, updated_at |

**Relationships:**
- 1:N dengan ITEMS

---

### 3. **ITEMS** (Alat/Barang)
**Deskripsi:** Data alat yang dapat dipinjam

| Field | Type | Keterangan |
|-------|------|-----------|
| id | BIGINT (PK) | Primary Key |
| name | VARCHAR | Nama alat |
| category_id | BIGINT (FK) | Referensi ke CATEGORIES |
| stock | INT | Jumlah stok tersedia |
| description | TEXT | Deskripsi alat |
| item_code | VARCHAR (UNIQUE) | Kode unik alat (barcode) |
| timestamps | TIMESTAMP | created_at, updated_at |

**Relationships:**
- N:1 dengan CATEGORIES
- 1:N dengan BORROWINGS

---

### 4. **BORROWINGS** (Peminjaman)
**Deskripsi:** Transaksi peminjaman alat oleh pengguna

| Field | Type | Keterangan |
|-------|------|-----------|
| id | BIGINT (PK) | Primary Key |
| user_id | BIGINT (FK) | Referensi ke USERS (peminjam) |
| item_id | BIGINT (FK) | Referensi ke ITEMS |
| quantity | INT | Jumlah alat yang dipinjam |
| borrow_date | DATE | Tanggal peminjaman |
| due_date | DATE | Tanggal batas pengembalian |
| return_date | DATE | Tanggal pengembalian aktual (nullable) |
| status | ENUM | pending, approved, borrowed, returned, overdue |
| notes | TEXT | Catatan peminjaman |
| approved_by | BIGINT (FK) | Referensi ke USERS (petugas persetujuan) |
| timestamps | TIMESTAMP | created_at, updated_at |

**Status Flow:**
```
pending → approved → borrowed → returned (normal flow)
       ↘             ↗
        overdue (jika melebihi due_date)
```

**Relationships:**
- N:1 dengan USERS (peminjam)
- N:1 dengan USERS (approver via approved_by)
- N:1 dengan ITEMS
- 1:N dengan FINES

---

### 5. **FINES** (Denda)
**Deskripsi:** Daftar denda ketika peminjam terlambat mengembalikan

| Field | Type | Keterangan |
|-------|------|-----------|
| id | BIGINT (PK) | Primary Key |
| borrowing_id | BIGINT (FK) | Referensi ke BORROWINGS |
| amount | DECIMAL(10,2) | Nominal denda (Rupiah) |
| fine_date | DATE | Tanggal denda dibuat |
| paid_date | DATE | Tanggal denda dibayar (nullable) |
| status | ENUM | unpaid, paid |
| notes | TEXT | Catatan denda |
| timestamps | TIMESTAMP | created_at, updated_at |

**Relationships:**
- N:1 dengan BORROWINGS

---

### 6. **ACTIVITY_LOGS** (Log Aktivitas)
**Deskripsi:** Audit trail untuk semua aktivitas sistem

| Field | Type | Keterangan |
|-------|------|-----------|
| id | BIGINT (PK) | Primary Key |
| user_id | BIGINT (FK) | Referensi ke USERS |
| action | VARCHAR | created, updated, deleted, approved, returned |
| model_type | VARCHAR | User, Item, Borrowing, Fine |
| model_id | BIGINT | ID dari entity yang diubah |
| changes | JSON | Detail perubahan data |
| ip_address | VARCHAR | IP address pengguna |
| timestamps | TIMESTAMP | created_at, updated_at |

**Relationships:**
- N:1 dengan USERS

---

## 🔗 RELASI DATABASE

### Many-to-One (N:1) Relationships
```
ITEMS           → CATEGORIES    (Banyak alat dalam satu kategori)
BORROWINGS      → USERS         (Banyak peminjaman oleh satu pengguna)
BORROWINGS      → ITEMS         (Banyak peminjaman untuk satu alat)
BORROWINGS      → USERS         (via approved_by - banyak persetujuan oleh satu petugas)
FINES           → BORROWINGS    (Banyak denda untuk satu peminjaman)
ACTIVITY_LOGS   → USERS         (Banyak log untuk satu pengguna)
```

### One-to-Many (1:N) Relationships
```
USERS       → BORROWINGS    (Satu pengguna dapat melakukan banyak peminjaman)
USERS       → ACTIVITY_LOGS (Satu pengguna dapat melakukan banyak aktivitas)
CATEGORIES  → ITEMS         (Satu kategori memiliki banyak alat)
ITEMS       → BORROWINGS    (Satu alat dapat dipinjam berkali-kali)
BORROWINGS  → FINES         (Satu peminjaman dapat memiliki banyak denda)
```

### Foreign Keys (Constraints)
```
ITEMS.category_id           → CATEGORIES.id         (ON DELETE CASCADE)
BORROWINGS.user_id          → USERS.id              (ON DELETE CASCADE)
BORROWINGS.item_id          → ITEMS.id              (ON DELETE CASCADE)
BORROWINGS.approved_by      → USERS.id              (ON DELETE SET NULL)
FINES.borrowing_id          → BORROWINGS.id         (ON DELETE CASCADE)
ACTIVITY_LOGS.user_id       → USERS.id              (ON DELETE SET NULL)
```

---

## 🎯 FITUR UTAMA APLIKASI

### 1. **Manajemen User**
- ✅ Registrasi dan login
- ✅ Role-based access (admin, petugas, peminjam)
- ✅ Profil pengguna
- ✅ Manajemen password

### 2. **Manajemen Alat (Items)**
- ✅ CRUD alat/barang
- ✅ Kategori alat
- ✅ Tracking stok
- ✅ Kode unik item (barcode)

### 3. **Sistem Peminjaman**
- ✅ Ajuan peminjaman
- ✅ Persetujuan oleh petugas
- ✅ Tracking status peminjaman
- ✅ Pengembalian alat
- ✅ Deteksi peminjaman overdue

### 4. **Sistem Denda**
- ✅ Kalkulasi denda otomatis untuk keterlambatan
- ✅ Tracking status pembayaran denda
- ✅ Laporan denda

### 5. **Activity Logging**
- ✅ Audit trail semua aktivitas
- ✅ Tracking IP address
- ✅ Rekam jejak perubahan data

### 6. **Laporan & Export**
- ✅ Export peminjaman ke Excel
- ✅ Export denda
- ✅ Export alat
- ✅ Laporan rekap

---

## 💾 DATA FLOW

### Alur Peminjaman Normal
```
1. User membuat request peminjaman
   ↓
2. Sistem menyimpan dengan status 'pending'
   ↓
3. Petugas menyetujui/menolak
   ↓
4. Status berubah menjadi 'approved'
   ↓
5. Alat diserahkan ke peminjam (status 'borrowed')
   ↓
6. Peminjam mengembalikan alat sebelum due_date
   ↓
7. Status berubah menjadi 'returned' (tidak ada denda)
```

### Alur Peminjaman dengan Keterlambatan
```
1-5. (Sama seperti di atas)
   ↓
6. Peminjam TIDAK mengembalikan sebelum due_date
   ↓
7. Sistem otomatis mendeteksi overdue
   ↓
8. Status berubah menjadi 'overdue'
   ↓
9. Sistem membuat record denda (status 'unpaid')
   ↓
10. Peminjam membayar denda
   ↓
11. Petugas menandai denda sebagai 'paid'
   ↓
12. Peminjam mengembalikan alat
   ↓
13. Status peminjaman berubah menjadi 'returned'
```

---

## 📊 METRICS & STATISTICS

### Analisis Data yang Dapat Dihasilkan

**Dari USERS:**
- Total pengguna per role
- Pengguna aktif vs tidak aktif

**Dari ITEMS & CATEGORIES:**
- Total alat per kategori
- Alat paling sering dipinjam
- Alat dengan stok rendah

**Dari BORROWINGS:**
- Total peminjaman per bulan
- Rata-rata durasi peminjaman
- Persentase peminjaman overdue
- Rata-rata lama peminjaman per user

**Dari FINES:**
- Total denda yang belum dibayar
- Total pendapatan denda
- Pengguna dengan denda terbanyak

**Dari ACTIVITY_LOGS:**
- Audit trail untuk compliance
- Tracking perubahan data
- Security monitoring

---

## 🔒 SECURITY & INTEGRITY

### Data Validation
- Email unique untuk setiap user
- Item code unique untuk setiap alat
- Category name unique

### Referential Integrity
- Cascade delete untuk menghapus items ketika category dihapus
- Cascade delete untuk menghapus borrowings & fines ketika item dihapus
- Set null untuk approver jika petugas dihapus

### Authorization
- Role-based access control
- Policy gates untuk resource authorization
- Activity logging untuk audit trail

---

## 📈 OPTIMASI DATABASE

### Indexing Recommendations
```sql
-- Index pada foreign keys (sudah otomatis dari Laravel)
ALTER TABLE items ADD INDEX idx_category_id (category_id);
ALTER TABLE borrowings ADD INDEX idx_user_id (user_id);
ALTER TABLE borrowings ADD INDEX idx_item_id (item_id);
ALTER TABLE borrowings ADD INDEX idx_approved_by (approved_by);
ALTER TABLE borrowings ADD INDEX idx_status (status);
ALTER TABLE borrowings ADD INDEX idx_due_date (due_date);
ALTER TABLE fines ADD INDEX idx_borrowing_id (borrowing_id);
ALTER TABLE activity_logs ADD INDEX idx_user_id (user_id);
ALTER TABLE activity_logs ADD INDEX idx_model_type (model_type);

-- Index pada kolom yang sering dicari
ALTER TABLE items ADD INDEX idx_item_code (item_code);
ALTER TABLE users ADD INDEX idx_email (email);
ALTER TABLE borrowings ADD INDEX idx_status_due_date (status, due_date);
```

---

## 🚀 EXPANSION POSSIBILITIES

### Fitur yang Dapat Ditambahkan
1. **Multi-item borrowing:** Izin peminjaman multiple items dalam satu transaksi
2. **Renewal:** Perpanjangan peminjaman tanpa mengembalikan
3. **Reservation:** Pre-order alat yang sedang dipinjam
4. **Maintenance tracking:** Melacak pemeliharaan alat
5. **Depreciation:** Tracking nilai dan umur alat
6. **Email notifications:** Notifikasi otomatis untuk approval, due date reminder, overdue
7. **Mobile app:** Aplikasi mobile untuk peminjaman
8. **QR code integration:** Scanning dengan QR code
9. **Analytics dashboard:** Dashboard analytics yang lebih mendalam
10. **Multi-location:** Support untuk multiple lokasi/warehouse

---

## 📝 KESIMPULAN

Aplikasi Peminjaman Alat ini memiliki struktur database yang **well-designed** dengan:
- ✅ Normalisasi data yang baik (3NF)
- ✅ Relasi yang jelas dan terstruktur
- ✅ Referential integrity yang ketat
- ✅ Audit trail yang komprehensif
- ✅ Role-based access control
- ✅ Skalabilitas yang baik

**Total Entities:** 6 (Users, Categories, Items, Borrowings, Fines, ActivityLogs)  
**Total Relationships:** 10+ relasi Many-to-One dan One-to-Many  
**Status Management:** 5 status untuk borrowings (pending, approved, borrowed, returned, overdue)  
**Role Support:** 3 roles (admin, petugas, peminjam)

---

_Generated: February 3, 2026_
_Project: Sistem Manajemen Peminjaman Alat_
