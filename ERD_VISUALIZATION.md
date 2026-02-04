# 🎨 ERD VISUALIZATION - INTERACTIVE

## Online ERD Viewers

Anda dapat memvisualisasikan ERD ini menggunakan tools online berikut:

### 1. Mermaid Diagram (Built-in GitHub Support)

Cukup paste kode ini ke dalam markdown file atau GitHub:

```mermaid
erDiagram
    USERS ||--o{ BORROWINGS : "creates"
    USERS ||--o{ ACTIVITY_LOGS : "generates"
    USERS ||--o{ BORROWINGS : "approves"
    CATEGORIES ||--o{ ITEMS : "contains"
    ITEMS ||--o{ BORROWINGS : "is_borrowed"
    BORROWINGS ||--o{ FINES : "generates"
    
    USERS {
        int id PK
        string name
        string email UK
        string password
        string role "admin|petugas|peminjam"
        string phone
        text address
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }
    
    CATEGORIES {
        int id PK
        string name UK
        text description
        timestamp created_at
        timestamp updated_at
    }
    
    ITEMS {
        int id PK
        string name
        int category_id FK
        int stock
        text description
        string item_code UK
        timestamp created_at
        timestamp updated_at
    }
    
    BORROWINGS {
        int id PK
        int user_id FK
        int item_id FK
        int quantity
        date borrow_date
        date due_date
        date return_date
        string status PK "pending|approved|borrowed|returned|overdue"
        text notes
        int approved_by FK
        timestamp created_at
        timestamp updated_at
    }
    
    FINES {
        int id PK
        int borrowing_id FK
        decimal amount
        date fine_date
        date paid_date
        string status "unpaid|paid"
        text notes
        timestamp created_at
        timestamp updated_at
    }
    
    ACTIVITY_LOGS {
        int id PK
        int user_id FK
        string action
        string model_type
        int model_id
        json changes
        string ip_address
        timestamp created_at
        timestamp updated_at
    }
```

---

### 2. Draw.io (Diagram.net)

#### URL: https://www.draw.io/

**Langkah-langkah:**
1. Buka https://www.draw.io/
2. Klik "New Diagram"
3. Pilih "Entity Relationship"
4. Buat entities sesuai dengan struktur di atas

**Atau import dari file:**
- Download XML/VSDX dari repository
- Drag & drop ke draw.io

---

### 3. Lucidchart

#### URL: https://www.lucidchart.com/

**Fitur:**
- Professional ERD templates
- Collaboration real-time
- Export ke berbagai format

---

### 4. SQL Design & Analysis

#### URL: https://sqldbm.com/

**Fitur:**
- Otomatis generate SQL script
- Kolaborasi tim
- Version control

---

## ASCII Art ERD (For Terminal/Plain Text)

```
                    ╔════════════════════════════════════════╗
                    ║     APLIKASI PEMINJAMAN ALAT (v1.0)    ║
                    ║         DATABASE ARCHITECTURE          ║
                    ╚════════════════════════════════════════╝

                              ┌──────────────┐
                              │    USERS     │
                              │              │
                        ┌─────┤  id (PK)     ├─────┐
                        │     │  email (UK)  │     │
                        │     │  role (ENUM) │     │
                        │     └──────────────┘     │
                        │                          │
              ┌─────────┴─────────┐      ┌────────┴────────┐
              │                   │      │                 │
              │                   │      │                 │
         (1:N│user_id)    (1:N│approved_by)        (1:N│user_id)
              │                   │      │                 │
         ┌────▼──────────────┐    │      │     ┌───────────▼───────┐
         │  BORROWINGS       │    │      │     │  ACTIVITY_LOGS    │
         │                  │    │      │     │                   │
         │  id (PK)         │    │      │     │  id (PK)          │
         │  user_id (FK)    ├────┘      │     │  user_id (FK)     │
         │  item_id (FK)    │           │     │  action (VARCHAR) │
         │  quantity        │           │     │  model_type (V)   │
         │  borrow_date     │           │     │  changes (JSON)   │
         │  due_date        │           │     │  ip_address       │
         │  return_date     │           │     └───────────────────┘
         │  status (ENUM)   │           │
         │  approved_by (FK)├───────────┘
         │  notes           │
         └────┬─────────────┘
              │
              │ (1:N│item_id)
              │
         ┌────▼──────────────┐
         │    ITEMS          │
         │                  │
         │  id (PK)         │
         │  name            │
         │  category_id (FK)├──────┐
         │  stock           │      │
         │  item_code (UK)  │      │
         │  description     │      │
         └──────────────────┘      │
                                   │ (1:N│category_id)
                                   │
                            ┌──────▼────────────┐
                            │   CATEGORIES      │
                            │                  │
                            │  id (PK)         │
                            │  name (UK)       │
                            │  description     │
                            └───────────────────┘

         ┌──────────────────────────┐
         │    FINES (Denda)         │
         │                         │
         │  id (PK)               │
         │  borrowing_id (FK)──┐  │
         │  amount             │  │
         │  fine_date          │  │
         │  paid_date          │  │
         │  status (ENUM)      │  │
         │  notes              │  │
         └─────────┬───────────┘  │
                   │              │
                   └──────────────┘
              (N:1│borrowing_id)
              (Links back to BORROWINGS)
```

---

## Table Relationship Cheat Sheet

### USERS (Pusat)
```
1 User dapat memiliki:
├─ N Borrowings (sebagai peminjam)
├─ N Borrowings (sebagai approver)
└─ N Activity Logs
```

### BORROWINGS (Core Transaction)
```
1 Borrowing terdiri dari:
├─ 1 User (peminjam)
├─ 1 Item (yang dipinjam)
├─ 1 User (approver)
└─ N Fines (jika terlambat)
```

### ITEMS (Inventory)
```
1 Item dapat memiliki:
├─ 1 Category
├─ N Borrowings (history)
└─ [N Fines] (indirectly via Borrowings)
```

### CATEGORIES (Classification)
```
1 Category dapat memiliki:
└─ N Items
```

### FINES (Late Fees)
```
1 Fine terhubung ke:
└─ 1 Borrowing (which has 1 User)
```

### ACTIVITY_LOGS (Audit)
```
1 Log terbuat dari:
├─ 1 User (who performed action)
├─ Action type (created, updated, etc)
└─ Reference ke model apapun
```

---

## Entity Count Relationships

```
USERS (1) ────┐
              ├─ BORROWINGS (n)
              │
              ├─ FINES (m) [via Borrowings]
              │
              └─ ACTIVITY_LOGS (p)


CATEGORIES (1) ────┐
                   ├─ ITEMS (q)
                   │
                   ├─ BORROWINGS (n) [via Items]
                   │
                   └─ FINES (m) [via Borrowings]


Total Relationships:
n + m + p + q = Kompleks tapi ter-manage
```

---

## Foreign Key Overview

| FK | Table | Column | References | Action |
|-------|-------|--------|-----------|--------|
| FK1 | items | category_id | categories.id | CASCADE |
| FK2 | borrowings | user_id | users.id | CASCADE |
| FK3 | borrowings | item_id | items.id | CASCADE |
| FK4 | borrowings | approved_by | users.id | SET NULL |
| FK5 | fines | borrowing_id | borrowings.id | CASCADE |
| FK6 | activity_logs | user_id | users.id | SET NULL |

---

## Data Flow Diagram

```
┌──────────┐
│ Frontend │
│ (Vue.js) │
└────┬─────┘
     │
     ▼
┌──────────────┐
│ Laravel API  │
│  (Backend)   │
└────┬─────────┘
     │
     ├─────► VALIDATION & AUTHORIZATION
     │       (Role checks, ownership)
     │
     │
     ▼
┌──────────────────┐
│ Database Logic   │
│ (Models/Queries) │
└────┬─────────────┘
     │
     │ ┌────────────────────────────┐
     ├─┤ CREATE/UPDATE/DELETE       │
     │ ├─ Check constraints         │
     │ ├─ Validate foreign keys     │
     │ └─ Update timestamps         │
     │ └────────────────────────────┘
     │
     │ ┌────────────────────────────┐
     ├─┤ QUERY EXECUTION            │
     │ ├─ Use indexes               │
     │ ├─ Join relations            │
     │ └─ Apply filters             │
     │ └────────────────────────────┘
     │
     │ ┌────────────────────────────┐
     ├─┤ LOGGING & AUDIT            │
     │ ├─ Create activity log       │
     │ ├─ Record changes (JSON)     │
     │ └─ Track IP address          │
     │ └────────────────────────────┘
     │
     ▼
┌──────────────┐
│ MySQL DB     │
│ (Storage)    │
└──────────────┘
```

---

## Query Optimization Tips

### Common Queries & Indexes

**1. Find user's borrowings**
```sql
SELECT b.* FROM borrowings b 
WHERE b.user_id = ? AND b.created_at > ?
ORDER BY b.created_at DESC;
-- Index: (user_id, created_at)
```

**2. Check overdue items**
```sql
SELECT b.* FROM borrowings b 
WHERE b.status IN ('pending','approved','borrowed') 
  AND b.due_date < CURDATE();
-- Index: (status, due_date)
```

**3. Get item availability**
```sql
SELECT i.stock - COUNT(b.id) as available FROM items i
LEFT JOIN borrowings b ON i.id = b.item_id 
  AND b.status IN ('pending','approved','borrowed')
WHERE i.id = ?
GROUP BY i.id;
-- Index: (item_id, status) on borrowings
```

**4. Get unpaid fines**
```sql
SELECT f.* FROM fines f 
WHERE f.status = 'unpaid' 
ORDER BY f.fine_date DESC;
-- Index: (status, fine_date)
```

---

## Tools for Diagram Generation

### Online Tools (No Installation)
- 🌐 **Mermaid Live**: https://mermaid.live/
- 🌐 **Draw.io**: https://www.draw.io/
- 🌐 **Lucidchart**: https://www.lucidchart.com/
- 🌐 **DBDiagram**: https://dbdiagram.io/

### Desktop Tools
- 💻 **DBeaver**: Free database tool
- 💻 **MySQL Workbench**: Official MySQL tool
- 💻 **Visual Studio Code** + Extensions
- 💻 **Vertabelo**: Professional ER diagramming

### Command Line Tools
```bash
# Install graphviz
apt-get install graphviz

# Generate from dot file
dot -Tpng erd.dot -o erd.png
```

---

## ERD Files Reference

| File | Purpose | Format |
|------|---------|--------|
| ANALISIS_PROJECT_DAN_ERD.md | Lengkap analisis + teori | Markdown |
| ERD_DETAIL_DAN_SQL.md | SQL schema + details | Markdown + SQL |
| ERD_VISUALISASI_ASCII.md | ASCII diagrams | ASCII Art |
| RINGKASAN_EKSEKUTIF.md | Executive summary | Markdown |
| ERD_VISUALIZATION.md | File ini (reference) | Markdown + Mermaid |

---

## Next Steps

1. **Review ERD** di file-file yang telah dibuat
2. **Validate** struktur database dengan tim development
3. **Optimize** queries berdasarkan usage patterns
4. **Document** custom queries dalam Wiki
5. **Archive** old activity logs (>12 months) untuk performance

---

_ERD Visualization Reference_  
_Generated: February 3, 2026_  
_Updated: Latest Version_
