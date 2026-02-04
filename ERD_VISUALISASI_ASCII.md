# 🎨 ERD VISUALISASI KOMPREHENSIF

## Diagram 1: Entity Relationship Lengkap (Detail)

```
╔════════════════════════════════════════════════════════════════════════════╗
║                      SISTEM MANAJEMEN PEMINJAMAN ALAT                      ║
║                         DATABASE ARCHITECTURE                              ║
╚════════════════════════════════════════════════════════════════════════════╝

┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃         USERS (Pengguna)      ┃
┣━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┫
┃ PK: id (BIGINT)              ┃
┃ UK: email (VARCHAR)          ┃
┃ - name (VARCHAR)             ┃
┃ - password (VARCHAR)         ┃
┃ - role (VARCHAR)             ┃  ┌─────────────────────┐
┃   • admin                     ┃  │ Roles:              │
┃   • petugas                   ┃  │ • admin: Full access│
┃   • peminjam (default)        ┃  │ • petugas: Approval │
┃ - phone (VARCHAR)            ┃  │ • peminjam: Borrow  │
┃ - address (TEXT)             ┃  └─────────────────────┘
┃ - created_at (TIMESTAMP)     ┃
┃ - updated_at (TIMESTAMP)     ┃
┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛
    │                        │
    │ 1:N (as borrower)      │ 1:N (as approver)
    │ (ON DELETE CASCADE)    │ (ON DELETE SET NULL)
    │                        │
    ▼                        ▼
┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓       ┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃   BORROWINGS (Peminjaman)     ┃       ┃   ACTIVITY_LOGS (Log Aktivitas)┃
┣━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┫       ┣━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┫
┃ PK: id (BIGINT)              ┃       ┃ PK: id (BIGINT)              ┃
┃ FK: user_id → USERS          ┃       ┃ FK: user_id → USERS (NULL)   ┃
┃ FK: item_id → ITEMS          ┃       ┃ - action (VARCHAR)           ┃
┃ FK: approved_by → USERS(NULL)┃       ┃ - model_type (VARCHAR)       ┃
┃ - quantity (INT)             ┃       ┃ - model_id (BIGINT)          ┃
┃ - borrow_date (DATE)         ┃       ┃ - changes (JSON)             ┃
┃ - due_date (DATE)            ┃       ┃ - ip_address (VARCHAR)       ┃
┃ - return_date (DATE, NULL)   ┃       ┃ - created_at (TIMESTAMP)     ┃
┃ - status (ENUM):             ┃       ┃ - updated_at (TIMESTAMP)     ┃
┃   • pending                   ┃       ┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛
┃   • approved                  ┃
┃   • borrowed                  ┃       ┌──────────────────────────────┐
┃   • returned                  ┃       │ Action Types:                │
┃   • overdue                   ┃       │ • created     (CREATE)       │
┃ - notes (TEXT)               ┃       │ • updated     (UPDATE)       │
┃ - created_at (TIMESTAMP)     ┃       │ • deleted     (DELETE)       │
┃ - updated_at (TIMESTAMP)     ┃       │ • approved    (STATUS)       │
┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛       │ • returned    (RETURN)       │
    │                                   │ • paid        (PAYMENT)      │
    │ N:1 (ON DELETE CASCADE)           │ • borrowing   (AUDIT)        │
    │                                   └──────────────────────────────┘
    ▼
┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃     ITEMS (Alat/Barang)       ┃
┣━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┫
┃ PK: id (BIGINT)              ┃
┃ UK: item_code (VARCHAR)      ┃
┃ FK: category_id → CATEGORIES ┃
┃ - name (VARCHAR)             ┃       ┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃ - stock (INT)                ┃◄──────┫ CATEGORIES (Kategori Alat)   ┃
┃ - description (TEXT)         ┃       ┣━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┫
┃ - created_at (TIMESTAMP)     ┃       ┃ PK: id (BIGINT)              ┃
┃ - updated_at (TIMESTAMP)     ┃       ┃ UK: name (VARCHAR)           ┃
┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛       ┃ - description (TEXT)         ┃
                                        ┃ - created_at (TIMESTAMP)     ┃
                                        ┃ - updated_at (TIMESTAMP)     ┃
                                        ┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛

    ▼
┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃    FINES (Denda Keterlambatan)┃
┣━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┫
┃ PK: id (BIGINT)              ┃
┃ FK: borrowing_id → BORROWINGS┃
┃ - amount (DECIMAL 10,2)      ┃
┃ - fine_date (DATE)           ┃
┃ - paid_date (DATE, NULL)     ┃
┃ - status (ENUM):             ┃
┃   • unpaid                    ┃
┃   • paid                      ┃
┃ - notes (TEXT)               ┃
┃ - created_at (TIMESTAMP)     ┃
┃ - updated_at (TIMESTAMP)     ┃
┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛
```

---

## Diagram 2: Relationship Flow Chart

```
┌─────────────────────────────────────────────────────────────────────────┐
│                        RELATIONSHIP FLOW DIAGRAM                        │
└─────────────────────────────────────────────────────────────────────────┘

USER CREATES BORROWING REQUEST
        │
        ▼
    ┌───────────────────────────────────────────┐
    │ BORROWINGS                                 │
    │ status = 'pending'                        │
    │ user_id = logged_in_user                  │
    │ item_id = selected_item                   │
    │ approved_by = NULL                        │
    └───────────────────────────────────────────┘
        │
        │ PETUGAS APPROVES REQUEST
        │
        ▼
    ┌───────────────────────────────────────────┐
    │ BORROWINGS                                 │
    │ status = 'approved'                       │
    │ approved_by = petugas_user_id             │
    │ ACTIVITY_LOG created                      │
    └───────────────────────────────────────────┘
        │
        │ USER TAKES ITEM
        │
        ▼
    ┌───────────────────────────────────────────┐
    │ BORROWINGS                                 │
    │ status = 'borrowed'                       │
    │ ITEMS stock decreased                     │
    │ ACTIVITY_LOG created                      │
    └───────────────────────────────────────────┘
        │
        ├─────────────────┬──────────────────┤
        │ (TWO PATHS)     │                  │
        │                 │                  │
        ▼ ON TIME         ▼ LATE RETURN      ▼
    ┌──────────────┐  ┌──────────────────┐
    │ RETURNED    │  │ OVERDUE          │
    │ (by due_date)│  │ (after due_date) │
    └──────────────┘  │                  │
         │            └──────────────────┘
         │                  │
         │ USER RETURNS    │ SYSTEM CREATES
         │ ITEM            │ FINES RECORD
         │ return_date =   │ FINES.status
         │ today           │ = 'unpaid'
         ▼                  │
    ┌─────────────────────┐ │
    │ BORROWINGS          │ │
    │ status='returned'   │ │
    │ ITEMS stock restored│ │
    │ NO FINE GENERATED   │ ▼
    └─────────────────────┘ ┌──────────────┐
         │                  │ FINES TABLE  │
         │                  │ status='unpaid'
         │                  │ amount=calc  │
         ▼                  └──────────────┘
    ACTIVITY_LOG                 │
    created                       │ USER PAYS FINE
                                  │ PETUGAS MARKS
                                  ▼
                            ┌──────────────┐
                            │ FINES TABLE  │
                            │ status='paid'│
                            │ paid_date=now│
                            └──────────────┘
                                  │
                                  ▼
                            ACTIVITY_LOG
                            created
```

---

## Diagram 3: Data Integrity & Constraints

```
╔════════════════════════════════════════════════════════════════════════════╗
║                   DATA INTEGRITY & CONSTRAINT RULES                        ║
╚════════════════════════════════════════════════════════════════════════════╝

┌─ PRIMARY KEY CONSTRAINTS ─────────────────────────────────────────────┐
│                                                                        │
│ USERS.id                  → UNIQUE, AUTO_INCREMENT, NOT NULL         │
│ CATEGORIES.id             → UNIQUE, AUTO_INCREMENT, NOT NULL         │
│ ITEMS.id                  → UNIQUE, AUTO_INCREMENT, NOT NULL         │
│ BORROWINGS.id             → UNIQUE, AUTO_INCREMENT, NOT NULL         │
│ FINES.id                  → UNIQUE, AUTO_INCREMENT, NOT NULL         │
│ ACTIVITY_LOGS.id          → UNIQUE, AUTO_INCREMENT, NOT NULL         │
│                                                                        │
└────────────────────────────────────────────────────────────────────────┘

┌─ UNIQUE KEY CONSTRAINTS ──────────────────────────────────────────────┐
│                                                                        │
│ USERS.email               → UNIQUE (untuk login)                     │
│ CATEGORIES.name           → UNIQUE (tidak boleh duplikat)            │
│ ITEMS.item_code           → UNIQUE (barcode/kode inventory)          │
│                                                                        │
└────────────────────────────────────────────────────────────────────────┘

┌─ FOREIGN KEY CONSTRAINTS ─────────────────────────────────────────────┐
│                                                                        │
│ ITEMS.category_id                                                     │
│   ├─ REFERENCES: CATEGORIES.id                                        │
│   └─ ACTION: ON DELETE CASCADE (hapus kategori → hapus items)         │
│                                                                        │
│ BORROWINGS.user_id                                                    │
│   ├─ REFERENCES: USERS.id                                            │
│   └─ ACTION: ON DELETE CASCADE (hapus user → hapus borrowings)        │
│                                                                        │
│ BORROWINGS.item_id                                                    │
│   ├─ REFERENCES: ITEMS.id                                            │
│   └─ ACTION: ON DELETE CASCADE (hapus item → hapus borrowings)        │
│                                                                        │
│ BORROWINGS.approved_by                                                │
│   ├─ REFERENCES: USERS.id                                            │
│   ├─ NULLABLE: YES                                                    │
│   └─ ACTION: ON DELETE SET NULL (hapus petugas → approved_by=NULL)    │
│                                                                        │
│ FINES.borrowing_id                                                    │
│   ├─ REFERENCES: BORROWINGS.id                                        │
│   └─ ACTION: ON DELETE CASCADE (hapus borrowing → hapus fines)        │
│                                                                        │
│ ACTIVITY_LOGS.user_id                                                 │
│   ├─ REFERENCES: USERS.id                                            │
│   ├─ NULLABLE: YES                                                    │
│   └─ ACTION: ON DELETE SET NULL (hapus user → user_id=NULL dalam log)│
│                                                                        │
└────────────────────────────────────────────────────────────────────────┘

┌─ CHECK CONSTRAINTS (RECOMMENDED) ──────────────────────────────────────┐
│                                                                        │
│ BORROWINGS.quantity > 0                                              │
│   └─ Jumlah peminjaman harus lebih dari 0                            │
│                                                                        │
│ BORROWINGS.due_date >= BORROWINGS.borrow_date                        │
│   └─ Tanggal batas pengembalian harus >= tanggal peminjaman          │
│                                                                        │
│ BORROWINGS.return_date >= BORROWINGS.borrow_date (if not null)       │
│   └─ Tanggal pengembalian harus >= tanggal peminjaman                │
│                                                                        │
│ ITEMS.stock >= 0                                                      │
│   └─ Stok tidak boleh negatif                                        │
│                                                                        │
│ FINES.amount >= 0                                                     │
│   └─ Jumlah denda tidak boleh negatif                                │
│                                                                        │
└────────────────────────────────────────────────────────────────────────┘

┌─ ENUM CONSTRAINTS ────────────────────────────────────────────────────┐
│                                                                        │
│ USERS.role ∈ {'admin', 'petugas', 'peminjam'}                        │
│   └─ Default: 'peminjam'                                             │
│                                                                        │
│ BORROWINGS.status ∈ {'pending', 'approved', 'borrowed', 'returned',  │
│                       'overdue'}                                      │
│   └─ Default: 'pending'                                              │
│   └─ Flow: pending → approved → borrowed → returned (or overdue)      │
│                                                                        │
│ FINES.status ∈ {'unpaid', 'paid'}                                     │
│   └─ Default: 'unpaid'                                               │
│                                                                        │
└────────────────────────────────────────────────────────────────────────┘
```

---

## Diagram 4: Index Strategy

```
┌─────────────────────────────────────────────────────────────────────────┐
│                      DATABASE INDEX STRATEGY                            │
└─────────────────────────────────────────────────────────────────────────┘

TABLE: USERS
├─ PRIMARY KEY: id
├─ INDEX: email (untuk login queries)
└─ INDEX: role (untuk role-based filtering)

TABLE: CATEGORIES
├─ PRIMARY KEY: id
└─ INDEX: name (untuk kategori lookups)

TABLE: ITEMS
├─ PRIMARY KEY: id
├─ INDEX: category_id (FK - otomatis dari Laravel)
├─ INDEX: item_code (UK - otomatis)
├─ INDEX: name (untuk full-text search)
└─ COMPOSITE INDEX: (category_id, stock)

TABLE: BORROWINGS
├─ PRIMARY KEY: id
├─ INDEX: user_id (FK - untuk user's borrowings)
├─ INDEX: item_id (FK - untuk item's borrowing history)
├─ INDEX: approved_by (FK - untuk approver's approval)
├─ INDEX: status (sering difilter)
├─ INDEX: due_date (untuk overdue detection)
├─ INDEX: created_at (untuk time-based queries)
├─ COMPOSITE INDEX: (status, due_date) - untuk overdue queries
├─ COMPOSITE INDEX: (user_id, status) - untuk user borrowing status
├─ COMPOSITE INDEX: (item_id, status) - untuk item availability
└─ COMPOSITE INDEX: (borrow_date, due_date, return_date)

TABLE: FINES
├─ PRIMARY KEY: id
├─ INDEX: borrowing_id (FK)
├─ INDEX: status (frequently filtered)
└─ INDEX: fine_date (untuk time-based reports)

TABLE: ACTIVITY_LOGS
├─ PRIMARY KEY: id
├─ INDEX: user_id (FK)
├─ INDEX: model_type (untuk specific model audits)
├─ INDEX: model_id (untuk specific record audits)
├─ INDEX: action (untuk action type filtering)
├─ INDEX: created_at (untuk time-range queries)
└─ COMPOSITE INDEX: (user_id, created_at) - untuk user activity trail
```

---

## Diagram 5: Database Growth Projection

```
┌─────────────────────────────────────────────────────────────────────────┐
│              ESTIMATED DATABASE GROWTH (12 MONTHS)                      │
└─────────────────────────────────────────────────────────────────────────┘

USERS TABLE
┌──────────┬─────────┬──────────┬───────────┐
│ Month    │ Records │ Size (KB)│ Cum. Size │
├──────────┼─────────┼──────────┼───────────┤
│ Month 1  │ 50      │ 5        │ 5 KB      │
│ Month 3  │ 150     │ 15       │ 15 KB     │
│ Month 6  │ 300     │ 30       │ 30 KB     │
│ Month 12 │ 500     │ 50       │ 50 KB     │
└──────────┴─────────┴──────────┴───────────┘

ITEMS TABLE
┌──────────┬─────────┬──────────┬───────────┐
│ Month    │ Records │ Size (KB)│ Cum. Size │
├──────────┼─────────┼──────────┼───────────┤
│ Month 1  │ 100     │ 10       │ 10 KB     │
│ Month 6  │ 150     │ 15       │ 15 KB     │
│ Month 12 │ 200     │ 20       │ 20 KB     │
└──────────┴─────────┴──────────┴───────────┘

BORROWINGS TABLE (Primary growth)
┌──────────┬─────────┬──────────┬───────────┐
│ Month    │ Records │ Size (KB)│ Cum. Size │
├──────────┼─────────┼──────────┼───────────┤
│ Month 1  │ 100     │ 10       │ 10 KB     │
│ Month 3  │ 350     │ 35       │ 35 KB     │
│ Month 6  │ 750     │ 75       │ 75 KB     │
│ Month 9  │ 1200    │ 120      │ 120 KB    │
│ Month 12 │ 1600    │ 160      │ 160 KB    │
└──────────┴─────────┴──────────┴───────────┘

FINES TABLE
┌──────────┬─────────┬──────────┬───────────┐
│ Month    │ Records │ Size (KB)│ Cum. Size │
├──────────┼─────────┼──────────┼───────────┤
│ Month 1  │ 5       │ 1        │ 1 KB      │
│ Month 3  │ 25      │ 5        │ 5 KB      │
│ Month 6  │ 50      │ 10       │ 10 KB     │
│ Month 12 │ 100     │ 20       │ 20 KB     │
└──────────┴─────────┴──────────┴───────────┘

ACTIVITY_LOGS TABLE (Largest growth)
┌──────────┬─────────┬──────────┬───────────┐
│ Month    │ Records │ Size (KB)│ Cum. Size │
├──────────┼─────────┼──────────┼───────────┤
│ Month 1  │ 500     │ 50       │ 50 KB     │
│ Month 3  │ 2000    │ 200      │ 200 KB    │
│ Month 6  │ 4500    │ 450      │ 450 KB    │
│ Month 9  │ 7000    │ 700      │ 700 KB    │
│ Month 12 │ 10000   │ 1000     │ 1 MB      │
└──────────┴─────────┴──────────┴───────────┘

TOTAL DATABASE SIZE
┌──────────┬──────────────────────────┐
│ Month    │ Cumulative Size          │
├──────────┼──────────────────────────┤
│ Month 1  │ ~76 KB                   │
│ Month 3  │ ~280 KB                  │
│ Month 6  │ ~615 KB                  │
│ Month 9  │ ~945 KB                  │
│ Month 12 │ ~1.25 MB                 │
└──────────┴──────────────────────────┘

RECOMMENDATION: Archive ACTIVITY_LOGS > 12 months jika database mencapai 10 MB
```

---

## Diagram 6: Access Pattern Matrix

```
┌──────────────────────────────────────────────────────────────────────────┐
│                     ROLE-BASED ACCESS PATTERNS                           │
└──────────────────────────────────────────────────────────────────────────┘

┌─ ADMIN ──────────────────────────────────────────────────────────────────┐
│ Access: FULL                                                             │
├─────────────────────────────────────────────────────────────────────────┤
│ USERS        │ View: ALL, Create: YES, Update: YES, Delete: YES        │
│ CATEGORIES   │ View: ALL, Create: YES, Update: YES, Delete: YES        │
│ ITEMS        │ View: ALL, Create: YES, Update: YES, Delete: YES        │
│ BORROWINGS   │ View: ALL, Create: YES, Update: YES, Delete: YES        │
│ FINES        │ View: ALL, Create: YES, Update: YES, Delete: YES        │
│ ACTIVITY_LOG │ View: ALL, Create: NO (auto), Update: NO, Delete: NO    │
└─────────────────────────────────────────────────────────────────────────┘

┌─ PETUGAS (Staff) ────────────────────────────────────────────────────────┐
│ Access: MODERATE                                                         │
├─────────────────────────────────────────────────────────────────────────┤
│ USERS        │ View: OWN + ALL, Create: NO, Update: OWN, Delete: NO    │
│ CATEGORIES   │ View: ALL, Create: NO, Update: NO, Delete: NO           │
│ ITEMS        │ View: ALL, Create: NO, Update: NO, Delete: NO           │
│ BORROWINGS   │ View: ALL, Create: YES, Update: YES (approve), Delete:NO│
│ FINES        │ View: ALL, Create: NO, Update: YES (mark paid), Delete:NO
│ ACTIVITY_LOG │ View: ALL, Create: NO (auto), Update: NO, Delete: NO    │
└─────────────────────────────────────────────────────────────────────────┘

┌─ PEMINJAM (Borrower) ────────────────────────────────────────────────────┐
│ Access: LIMITED                                                          │
├─────────────────────────────────────────────────────────────────────────┤
│ USERS        │ View: OWN, Create: NO, Update: OWN, Delete: NO          │
│ CATEGORIES   │ View: ALL, Create: NO, Update: NO, Delete: NO           │
│ ITEMS        │ View: ALL, Create: NO, Update: NO, Delete: NO           │
│ BORROWINGS   │ View: OWN, Create: YES, Update: OWN (return), Delete: NO│
│ FINES        │ View: OWN, Create: NO, Update: NO, Delete: NO           │
│ ACTIVITY_LOG │ View: NO, Create: NO, Update: NO, Delete: NO            │
└─────────────────────────────────────────────────────────────────────────┘

QUERY FREQUENCY ESTIMATE (per day)
├─ Borrowing Lookup: 100-200 queries
├─ Overdue Check: 10-20 queries
├─ Item Availability: 50-100 queries
├─ Fine Report: 5-10 queries
├─ Activity Log Search: 2-5 queries
└─ Total: ~170-335 queries/day (LOW TRAFFIC APPLICATION)
```

---

## Diagram 7: Data Consistency Rules

```
┌──────────────────────────────────────────────────────────────────────────┐
│                    DATA CONSISTENCY RULES                                │
└──────────────────────────────────────────────────────────────────────────┘

RULE 1: Stock Management
┌────────────────────────────────────────────────────────────────────────┐
│ ITEMS.stock harus selalu:                                             │
│ = Original Stock - ∑(borrowed items) + ∑(returned items)              │
│                                                                        │
│ Validasi:                                                             │
│ ├─ Saat create borrowing → check: available_stock >= quantity        │
│ ├─ Saat approve borrowing → decrement stock                          │
│ ├─ Saat return → increment stock                                     │
│ └─ Negative stock NOT ALLOWED                                        │
└────────────────────────────────────────────────────────────────────────┘

RULE 2: Borrowing Status Workflow
┌────────────────────────────────────────────────────────────────────────┐
│ Valid Status Transitions:                                             │
│ pending    ──approved──> borrowed ──returned──> returned   [NO FINE]  │
│         \              /         \            /                       │
│          \────rejected            overdue    ────→ overdue [+ FINE]   │
│                                                                        │
│ Timestamp Validations:                                                │
│ ├─ borrow_date: cannot be future                                     │
│ ├─ due_date: >= borrow_date                                          │
│ ├─ return_date: >= borrow_date and <= today                          │
│ └─ returned_date: only set when status = 'returned'                  │
└────────────────────────────────────────────────────────────────────────┘

RULE 3: Fine Generation
┌────────────────────────────────────────────────────────────────────────┐
│ Fines created ONLY when:                                              │
│ ├─ BORROWINGS.due_date < TODAY                                       │
│ ├─ BORROWINGS.status = 'overdue'                                     │
│ ├─ BORROWINGS.return_date IS NULL (not yet returned)                │
│ └─ No existing unpaid FINES for this borrowing                       │
│                                                                        │
│ Amount Calculation:                                                   │
│ ├─ days_late = DATEDIFF(TODAY, due_date)                             │
│ ├─ amount = days_late * daily_rate (configurable)                    │
│ └─ Multiple fines NOT allowed per borrowing (business rule)          │
└────────────────────────────────────────────────────────────────────────┘

RULE 4: Approval Chain
┌────────────────────────────────────────────────────────────────────────┐
│ approved_by rules:                                                     │
│ ├─ Can ONLY be set by USERS with role = 'petugas' or 'admin'         │
│ ├─ Cannot be same as user_id (cannot approve own request)            │
│ ├─ Only 'petugas' can approve 'pending' borrowings                   │
│ └─ Once approved, cannot be changed to another approver              │
└────────────────────────────────────────────────────────────────────────┘

RULE 5: User Role Constraints
┌────────────────────────────────────────────────────────────────────────┐
│ Role-specific rules:                                                   │
│ ├─ 'peminjam': Can only create own borrowings                        │
│ ├─ 'petugas': Can approve and manage borrowings                      │
│ ├─ 'admin': Can manage everything + user management                  │
│ └─ Cannot demote admin to other roles (minimum 1 admin required)     │
└────────────────────────────────────────────────────────────────────────┘

RULE 6: Activity Log Integrity
┌────────────────────────────────────────────────────────────────────────┐
│ Every data modification must log:                                      │
│ ├─ WHO (user_id)                                                      │
│ ├─ WHAT (action type)                                                │
│ ├─ WHERE (model_type + model_id)                                     │
│ ├─ HOW (changes in JSON)                                             │
│ ├─ WHEN (created_at timestamp)                                       │
│ └─ FROM WHERE (ip_address)                                           │
│                                                                        │
│ Immutable: Activity logs CANNOT be deleted or updated                │
└────────────────────────────────────────────────────────────────────────┘
```

---

_Visualisasi Komprehensif ERD_
_Updated: February 3, 2026_
