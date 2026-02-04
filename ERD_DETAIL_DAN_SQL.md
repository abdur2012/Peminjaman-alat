# 🏗️ ENTITY RELATIONSHIP DIAGRAM (ERD) - DETAILED

## ERD Text Format (Mermaid)

```mermaid
erDiagram
    USERS ||--o{ BORROWINGS : "makes"
    USERS ||--o{ ACTIVITY_LOGS : "logs"
    USERS ||--o{ BORROWINGS : "approves"
    CATEGORIES ||--o{ ITEMS : "contains"
    ITEMS ||--o{ BORROWINGS : "can-be"
    BORROWINGS ||--o{ FINES : "generates"
    
    USERS {
        int id PK
        string name
        string email UK
        string password
        string role
        string phone
        text address
        timestamp timestamps
    }
    
    CATEGORIES {
        int id PK
        string name UK
        text description
        timestamp timestamps
    }
    
    ITEMS {
        int id PK
        string name
        int category_id FK
        int stock
        text description
        string item_code UK
        timestamp timestamps
    }
    
    BORROWINGS {
        int id PK
        int user_id FK
        int item_id FK
        int quantity
        date borrow_date
        date due_date
        date return_date
        enum status
        text notes
        int approved_by FK
        timestamp timestamps
    }
    
    FINES {
        int id PK
        int borrowing_id FK
        decimal amount
        date fine_date
        date paid_date
        enum status
        text notes
        timestamp timestamps
    }
    
    ACTIVITY_LOGS {
        int id PK
        int user_id FK
        string action
        string model_type
        int model_id
        json changes
        string ip_address
        timestamp timestamps
    }
```

---

## SQL Schema Definition

```sql
-- ============================================
-- USERS TABLE
-- ============================================
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'peminjam', -- admin, petugas, peminjam
    phone VARCHAR(20) NULL,
    address TEXT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- ============================================
-- CATEGORIES TABLE
-- ============================================
CREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    INDEX idx_name (name)
);

-- ============================================
-- ITEMS TABLE
-- ============================================
CREATE TABLE items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    stock INT DEFAULT 0,
    description TEXT NULL,
    item_code VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    CONSTRAINT fk_items_category FOREIGN KEY (category_id) 
        REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_category_id (category_id),
    INDEX idx_item_code (item_code),
    INDEX idx_name (name)
);

-- ============================================
-- BORROWINGS TABLE
-- ============================================
CREATE TABLE borrowings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    item_id BIGINT UNSIGNED NOT NULL,
    quantity INT DEFAULT 1,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('pending', 'approved', 'borrowed', 'returned', 'overdue') 
        DEFAULT 'pending',
    notes TEXT NULL,
    approved_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    CONSTRAINT fk_borrowings_user FOREIGN KEY (user_id) 
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_borrowings_item FOREIGN KEY (item_id) 
        REFERENCES items(id) ON DELETE CASCADE,
    CONSTRAINT fk_borrowings_approver FOREIGN KEY (approved_by) 
        REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_item_id (item_id),
    INDEX idx_approved_by (approved_by),
    INDEX idx_status (status),
    INDEX idx_due_date (due_date),
    INDEX idx_status_due_date (status, due_date)
);

-- ============================================
-- FINES TABLE
-- ============================================
CREATE TABLE fines (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    borrowing_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    fine_date DATE NOT NULL,
    paid_date DATE NULL,
    status ENUM('unpaid', 'paid') DEFAULT 'unpaid',
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    CONSTRAINT fk_fines_borrowing FOREIGN KEY (borrowing_id) 
        REFERENCES borrowings(id) ON DELETE CASCADE,
    INDEX idx_borrowing_id (borrowing_id),
    INDEX idx_status (status),
    INDEX idx_fine_date (fine_date)
);

-- ============================================
-- ACTIVITY_LOGS TABLE
-- ============================================
CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    action VARCHAR(255) NOT NULL,
    model_type VARCHAR(255) NOT NULL,
    model_id BIGINT UNSIGNED NOT NULL,
    changes JSON NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    CONSTRAINT fk_activity_logs_user FOREIGN KEY (user_id) 
        REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_model_type (model_type),
    INDEX idx_model_id (model_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
);

-- ============================================
-- INDEXES FOR PERFORMANCE
-- ============================================
CREATE INDEX idx_borrowings_user_status ON borrowings(user_id, status);
CREATE INDEX idx_borrowings_item_status ON borrowings(item_id, status);
CREATE INDEX idx_borrowings_dates ON borrowings(borrow_date, due_date, return_date);
CREATE INDEX idx_items_category_stock ON items(category_id, stock);
```

---

## Table Relationships Matrix

| From Table | To Table | Type | Relationship | Constraint |
|-----------|----------|------|--------------|-----------|
| USERS | BORROWINGS | 1:N | User → Many Borrowings (as borrower) | CASCADE |
| USERS | BORROWINGS | 1:N | User → Many Borrowings (as approver) | SET NULL |
| USERS | ACTIVITY_LOGS | 1:N | User → Many Activity Logs | SET NULL |
| CATEGORIES | ITEMS | 1:N | Category → Many Items | CASCADE |
| ITEMS | BORROWINGS | 1:N | Item → Many Borrowings | CASCADE |
| BORROWINGS | FINES | 1:N | Borrowing → Many Fines | CASCADE |

---

## Cardinality & Multiplicity

```
USERS
┌─────────────┐
│     1       │ ──────── N │ BORROWINGS (as borrower)
│     1       │ ──────── N │ BORROWINGS (as approver)
│     1       │ ──────── N │ ACTIVITY_LOGS
└─────────────┘

CATEGORIES
┌─────────────┐
│     1       │ ──────── N │ ITEMS
└─────────────┘

ITEMS
┌─────────────┐
│     N       │ ──────── 1 │ CATEGORIES
│     1       │ ──────── N │ BORROWINGS
└─────────────┘

BORROWINGS
┌─────────────┐
│     N       │ ──────── 1 │ USERS (as borrower)
│     N       │ ──────── 1 │ ITEMS
│     N       │ ──────── 1 │ USERS (as approver)
│     1       │ ──────── N │ FINES
└─────────────┘

FINES
┌─────────────┐
│     N       │ ──────── 1 │ BORROWINGS
└─────────────┘

ACTIVITY_LOGS
┌─────────────┐
│     N       │ ──────── 1 │ USERS
└─────────────┘
```

---

## Attribute Details

### USERS Attributes
- **PK:** id (BIGINT UNSIGNED)
- **UK:** email (VARCHAR 255)
- **FK:** none
- **Attributes:** name, password, role, phone, address, email_verified_at, remember_token
- **Temporal:** created_at, updated_at

### CATEGORIES Attributes
- **PK:** id (BIGINT UNSIGNED)
- **UK:** name (VARCHAR 255)
- **FK:** none
- **Attributes:** description
- **Temporal:** created_at, updated_at

### ITEMS Attributes
- **PK:** id (BIGINT UNSIGNED)
- **UK:** item_code (VARCHAR 255)
- **FK:** category_id → CATEGORIES.id
- **Attributes:** name, stock, description
- **Temporal:** created_at, updated_at

### BORROWINGS Attributes
- **PK:** id (BIGINT UNSIGNED)
- **FK:** user_id → USERS.id
- **FK:** item_id → ITEMS.id
- **FK:** approved_by → USERS.id
- **Attributes:** quantity, borrow_date, due_date, return_date, status (ENUM), notes
- **Temporal:** created_at, updated_at

### FINES Attributes
- **PK:** id (BIGINT UNSIGNED)
- **FK:** borrowing_id → BORROWINGS.id
- **Attributes:** amount (DECIMAL), fine_date, paid_date, status (ENUM), notes
- **Temporal:** created_at, updated_at

### ACTIVITY_LOGS Attributes
- **PK:** id (BIGINT UNSIGNED)
- **FK:** user_id → USERS.id (nullable)
- **Attributes:** action, model_type, model_id, changes (JSON), ip_address
- **Temporal:** created_at, updated_at

---

## Data Constraints

### PRIMARY KEYS
```
USERS.id          → Unique identifier untuk setiap user
CATEGORIES.id     → Unique identifier untuk setiap kategori
ITEMS.id          → Unique identifier untuk setiap alat
BORROWINGS.id     → Unique identifier untuk setiap peminjaman
FINES.id          → Unique identifier untuk setiap denda
ACTIVITY_LOGS.id  → Unique identifier untuk setiap log
```

### UNIQUE KEYS
```
USERS.email           → Setiap email harus unik (untuk login)
CATEGORIES.name       → Setiap kategori harus unik
ITEMS.item_code       → Setiap kode alat harus unik (untuk barcode/tracking)
```

### FOREIGN KEYS
```
ITEMS.category_id        → Must exist in CATEGORIES.id (CASCADE)
BORROWINGS.user_id       → Must exist in USERS.id (CASCADE)
BORROWINGS.item_id       → Must exist in ITEMS.id (CASCADE)
BORROWINGS.approved_by   → Must exist in USERS.id or NULL (SET NULL)
FINES.borrowing_id       → Must exist in BORROWINGS.id (CASCADE)
ACTIVITY_LOGS.user_id    → Must exist in USERS.id or NULL (SET NULL)
```

### CHECK CONSTRAINTS (Rekomendasi)
```
BORROWINGS.quantity > 0
BORROWINGS.due_date >= BORROWINGS.borrow_date
BORROWINGS.return_date >= BORROWINGS.borrow_date (if not null)
FINES.amount >= 0
```

### ENUM Values
```
USERS.role:
  - 'admin'      (Administrator sistem)
  - 'petugas'    (Petugas/Staff peminjaman)
  - 'peminjam'   (Pengguna peminjam - default)

BORROWINGS.status:
  - 'pending'    (Menunggu persetujuan)
  - 'approved'   (Sudah disetujui)
  - 'borrowed'   (Alat sudah diambil)
  - 'returned'   (Alat sudah dikembalikan)
  - 'overdue'    (Terlambat dikembalikan)

FINES.status:
  - 'unpaid'     (Denda belum dibayar)
  - 'paid'       (Denda sudah dibayar)
```

---

## Normalization Analysis

### Normal Form Status: 3NF ✅

**First Normal Form (1NF):**
- ✅ Semua nilai adalah atomic (tidak ada array/nested data, kecuali JSON untuk audit)
- ✅ Tidak ada repeating groups

**Second Normal Form (2NF):**
- ✅ Memenuhi 1NF
- ✅ Semua non-key attributes fully dependent pada primary key

**Third Normal Form (3NF):**
- ✅ Memenuhi 2NF
- ✅ Tidak ada transitive dependencies
- ✅ Setiap atribut hanya bergantung pada primary key

**Boyce-Codd Normal Form (BCNF):**
- ✅ Determinan adalah candidate key

---

## Database Statistics & Estimates

### Typical Data Distribution
```
Users:           100-500 users
Categories:      5-10 categories
Items:           50-200 items
Borrowings:      1000-5000 records
Fines:           100-500 records
Activity Logs:   10000-50000 records
```

### Growth Estimates
```
Monthly new borrowings:    100-200
Monthly new fines:         10-30
Monthly new activity logs: 500-1000
```

### Storage Estimates
```
Users:          ~100 KB
Categories:     ~5 KB
Items:          ~50 KB
Borrowings:     ~500 KB - 2 MB
Fines:          ~50 KB
Activity Logs:  ~5-50 MB (tergantung detail JSON changes)
Total:          ~6-55 MB (bisa lebih tergantung data retention policy)
```

---

## Query Patterns

### Common Queries

**1. Borrowing History for User**
```sql
SELECT b.*, i.name, c.name as category
FROM borrowings b
JOIN items i ON b.item_id = i.id
JOIN categories c ON i.category_id = c.id
WHERE b.user_id = ?
ORDER BY b.created_at DESC;
```

**2. Overdue Borrowings**
```sql
SELECT b.*, u.name, i.name
FROM borrowings b
JOIN users u ON b.user_id = u.id
JOIN items i ON b.item_id = i.id
WHERE b.status IN ('pending', 'approved', 'borrowed', 'overdue')
  AND b.due_date < CURDATE()
ORDER BY b.due_date ASC;
```

**3. Unpaid Fines**
```sql
SELECT f.*, b.*, u.name
FROM fines f
JOIN borrowings b ON f.borrowing_id = b.id
JOIN users u ON b.user_id = u.id
WHERE f.status = 'unpaid'
ORDER BY f.fine_date DESC;
```

**4. Item Availability**
```sql
SELECT i.*, c.name, i.stock - COUNT(b.id) as available
FROM items i
LEFT JOIN categories c ON i.category_id = c.id
LEFT JOIN borrowings b ON i.id = b.item_id 
  AND b.status IN ('pending', 'approved', 'borrowed')
GROUP BY i.id
ORDER BY available DESC;
```

**5. User Activity Audit Trail**
```sql
SELECT *
FROM activity_logs
WHERE user_id = ? AND created_at >= ?
ORDER BY created_at DESC;
```

---

## Performance Optimization Tips

1. **Add Indexes** untuk frequently queried fields
2. **Use Query Caching** untuk read-heavy operations
3. **Archive old Activity Logs** untuk reduce table size
4. **Partition ACTIVITY_LOGS** by date untuk large datasets
5. **Use Views** untuk common queries
6. **Optimize Joins** dengan proper indexing
7. **Monitor slow queries** dengan query logging

---

_ERD Documentation - Aplikasi Peminjaman Alat_
_Generated: February 3, 2026_
