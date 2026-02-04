# 🏗️ SISTEM MANAJEMEN PEMINJAMAN ALAT - ARCHITECTURE OVERVIEW

## 📐 System Architecture Diagram

```
┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃                  APLIKASI PEMINJAMAN ALAT - ARCHITECTURE               ┃
┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛

                            CLIENT LAYER
                  ┌─────────────────────────────┐
                  │     Web Browser / Mobile     │
                  │  (Vue.js 3 + Inertia.js)    │
                  └──────────────┬──────────────┘
                                 │
                                 │ HTTP/HTTPS
                                 │
                  ┌──────────────▼──────────────┐
                  │      API LAYER              │
                  ├─────────────────────────────┤
                  │  • Laravel 11 Routes        │
                  │  • Authentication           │
                  │  • Authorization (Policies) │
                  │  • Request Validation       │
                  │  • Response Formatting      │
                  └──────────────┬──────────────┘
                                 │
                ┌────────────────┼────────────────┐
                │                │                │
                ▼                ▼                ▼
      ┌──────────────────┐ ┌──────────────────┐ ┌──────────────────┐
      │ User Controller  │ │ Item Controller  │ │Borrowing Control │
      └────────┬─────────┘ └────────┬─────────┘ └────────┬─────────┘
               │                    │                    │
               │         ┌──────────┴────────────────┐   │
               │         │   Business Logic Layer    │   │
               │         ├────────────────────────┬──┘   │
               │         │ Services & Models      │      │
               │         └────────────────┬───────┘      │
               │                          │              │
               │    ┌─────────────────────┴──────────┐   │
               │    │   Data Access Layer            │   │
               │    │  • Model Relationships         │   │
               │    │  • Query Builders              │   │
               │    │  • Database Transactions       │   │
               │    │  • Activity Logging            │   │
               │    └──────────────┬─────────────────┘   │
               │                   │                     │
               └───────────────────┼─────────────────────┘
                                   │
                      ┌────────────▼────────────┐
                      │   DATABASE LAYER        │
                      ├──────────────────────────┤
                      │  MySQL / PostgreSQL      │
                      │                          │
                      │  ┌──────────────────┐   │
                      │  │ 6 Tables         │   │
                      │  │ • USERS          │   │
                      │  │ • CATEGORIES     │   │
                      │  │ • ITEMS          │   │
                      │  │ • BORROWINGS     │   │
                      │  │ • FINES          │   │
                      │  │ • ACTIVITY_LOGS  │   │
                      │  └──────────────────┘   │
                      │                          │
                      │  Constraints:           │
                      │  • FK relationships     │
                      │  • Data validation      │
                      │  • Transaction support  │
                      │  • Referential integrity│
                      └──────────────────────────┘
```

---

## 📊 Database Entity Diagram (Detailed)

```
╔════════════════════════════════════════════════════════════════════════════╗
║                        DATABASE SCHEMA OVERVIEW                            ║
╚════════════════════════════════════════════════════════════════════════════╝

┌────────────────────────────────────────────────────────────────────────────┐
│                          USERS (Authentication)                            │
├────────────────────────────────────────────────────────────────────────────┤
│ PK  id              │ BIGINT UNSIGNED                                      │
│ UK  email           │ VARCHAR(255) - UNIQUE INDEX                          │
│     name            │ VARCHAR(255)                                         │
│     password        │ VARCHAR(255) - Hashed                                │
│     role            │ ENUM('admin', 'petugas', 'peminjam') - Default:      │
│                     │ 'peminjam'                                           │
│     phone           │ VARCHAR(20) - Nullable                               │
│     address         │ TEXT - Nullable                                      │
│     timestamps      │ created_at, updated_at                               │
│                                                                            │
│ Indexes: PRIMARY(id), UNIQUE(email), INDEX(role)                          │
│ Relations: 1→N BORROWINGS, 1→N ACTIVITY_LOGS                             │
└────────────────────────────────────────────────────────────────────────────┘
                    │
                    │ 1:N Relationship
                    │
                    ▼
┌────────────────────────────────────────────────────────────────────────────┐
│                      BORROWINGS (Core Transactions)                        │
├────────────────────────────────────────────────────────────────────────────┤
│ PK  id              │ BIGINT UNSIGNED                                      │
│ FK  user_id         │ → USERS(id) ON DELETE CASCADE                        │
│ FK  item_id         │ → ITEMS(id) ON DELETE CASCADE                        │
│ FK  approved_by     │ → USERS(id) ON DELETE SET NULL (Nullable)           │
│     quantity        │ INT - Default: 1                                     │
│     borrow_date     │ DATE - Not null (cannot be future)                  │
│     due_date        │ DATE - Not null (must be >= borrow_date)            │
│     return_date     │ DATE - Nullable                                      │
│     status          │ ENUM('pending','approved','borrowed','returned',     │
│                     │ 'overdue') - Default: 'pending'                     │
│     notes           │ TEXT - Nullable                                      │
│     timestamps      │ created_at, updated_at                               │
│                                                                            │
│ Indexes: PRIMARY(id), FK(user_id), FK(item_id), FK(approved_by)           │
│          INDEX(status), INDEX(due_date), INDEX(status,due_date)          │
│ Composite: (user_id,status), (item_id,status), (borrow_date,due_date)   │
│                                                                            │
│ Relations: N→1 USERS(borrower), N→1 USERS(approver), N→1 ITEMS,         │
│           1→N FINES                                                       │
└────────────────────────────────────────────────────────────────────────────┘
        │                       │
        │ user_id             │ item_id (FK)
        │ 1:N                 │ 1:N
        │                     │
        ▼                     ▼
   ┌─────────────────┐  ┌──────────────────────────────────┐
   │  USERS(as user) │  │         ITEMS (Inventory)        │
   │  (already shown)│  ├──────────────────────────────────┤
   └─────────────────┘  │ PK  id              │ BIGINT U.   │
                        │ UK  item_code       │ VARCHAR     │
        ┌───────────────┤ FK  category_id     │ → CATEGORIES│
        │  approved_by  │     name            │ VARCHAR(255)│
        │  (also USERS) │     stock           │ INT - 0+    │
        │               │     description     │ TEXT        │
        │               │     timestamps      │ created/upd │
        ▼               │                                    │
   ┌──────────────────┐ │ Indexes: PRIMARY, UNIQUE(code),   │
   │ USERS(approver)  │ │ FK(category_id), INDEX(name)     │
   │ Same as USERS    │ │ Composite: (category_id,stock)   │
   │ but used for     │ │                                    │
   │ approvals        │ │ Relations: N→1 CATEGORIES,        │
   └──────────────────┘ │           1→N BORROWINGS         │
                        └──────────────────────────────────┘
                                   │
                                   │ category_id (FK)
                                   │ 1:N
                                   │
                                   ▼
                        ┌──────────────────────────────────┐
                        │     CATEGORIES (Classification)  │
                        ├──────────────────────────────────┤
                        │ PK  id         │ BIGINT UNSIGNED │
                        │ UK  name       │ VARCHAR UNIQUE  │
                        │     description│ TEXT - Nullable │
                        │     timestamps │ created/updated │
                        │                                  │
                        │ Indexes: PRIMARY, UNIQUE(name)   │
                        │ Relations: 1→N ITEMS             │
                        └──────────────────────────────────┘

        │
        │ 1:N Relationship (from BORROWINGS)
        │
        ▼
┌────────────────────────────────────────────────────────────────────────────┐
│                   FINES (Late Return Penalties)                            │
├────────────────────────────────────────────────────────────────────────────┤
│ PK  id              │ BIGINT UNSIGNED                                      │
│ FK  borrowing_id    │ → BORROWINGS(id) ON DELETE CASCADE                   │
│     amount          │ DECIMAL(10,2) - in Rupiah                           │
│     fine_date       │ DATE - When fine was created                         │
│     paid_date       │ DATE - Nullable (when paid)                          │
│     status          │ ENUM('unpaid','paid') - Default: 'unpaid'           │
│     notes           │ TEXT - Nullable                                      │
│     timestamps      │ created_at, updated_at                               │
│                                                                            │
│ Indexes: PRIMARY(id), FK(borrowing_id), INDEX(status), INDEX(fine_date)  │
│ Relations: N→1 BORROWINGS                                                │
└────────────────────────────────────────────────────────────────────────────┘

        │
        │ 1:N Relationship (from USERS)
        │
        ▼
┌────────────────────────────────────────────────────────────────────────────┐
│                    ACTIVITY_LOGS (Audit Trail)                            │
├────────────────────────────────────────────────────────────────────────────┤
│ PK  id              │ BIGINT UNSIGNED                                      │
│ FK  user_id         │ → USERS(id) ON DELETE SET NULL (Nullable)           │
│     action          │ VARCHAR(255) - created, updated, deleted, approved   │
│     model_type      │ VARCHAR(255) - User, Item, Borrowing, Fine, etc.    │
│     model_id        │ BIGINT UNSIGNED - ID of affected entity             │
│     changes         │ JSON - Detailed change history                       │
│     ip_address      │ VARCHAR(45) - IPv4/IPv6 support                      │
│     timestamps      │ created_at (immutable), updated_at                   │
│                                                                            │
│ Indexes: PRIMARY(id), FK(user_id), INDEX(action), INDEX(model_type)      │
│          INDEX(model_id), INDEX(created_at)                               │
│ Composite: (user_id,created_at) - For user activity history              │
│                                                                            │
│ Relations: N→1 USERS                                                      │
│ Note: IMMUTABLE - Cannot be deleted or updated after creation             │
└────────────────────────────────────────────────────────────────────────────┘
```

---

## 🔄 Business Process Flow Diagrams

### Process 1: Borrowing Request Flow

```
START
  │
  ├─► USER: Fill borrowing form
  │    • Select item
  │    • Enter quantity
  │    • Set due date
  │
  ├─► CREATE Borrowing Record
  │    ├─ status = 'pending'
  │    ├─ user_id = current_user
  │    ├─ borrow_date = TODAY
  │    ├─ CHECK stock >= quantity
  │    └─ CREATE Activity Log
  │
  ├─► PENDING (Waiting for approval)
  │    │
  │    ├─ PETUGAS: Review request
  │    │
  │    ├─► APPROVE
  │    │    ├─ UPDATE status = 'approved'
  │    │    ├─ SET approved_by = petugas_id
  │    │    ├─ CREATE Activity Log
  │    │    └─ NOTIFY user (email)
  │    │       │
  │    │       └─► BORROWED
  │    │            ├─ UPDATE status = 'borrowed'
  │    │            ├─ DECREMENT item.stock
  │    │            ├─ CREATE Activity Log
  │    │            │
  │    │            ├─► RETURN (On time)
  │    │            │    ├─ UPDATE status = 'returned'
  │    │            │    ├─ SET return_date = TODAY
  │    │            │    ├─ INCREMENT item.stock
  │    │            │    ├─ CREATE Activity Log
  │    │            │    └─ END (Success ✓)
  │    │            │
  │    │            └─► OVERDUE (Late)
  │    │                 ├─ UPDATE status = 'overdue'
  │    │                 ├─ CREATE Fine record
  │    │                 │  ├─ amount = CALCULATE
  │    │                 │  ├─ status = 'unpaid'
  │    │                 │  └─ CREATE Activity Log
  │    │                 ├─ NOTIFY user (email)
  │    │                 │
  │    │                 └─► PAYMENT
  │    │                      ├─ USER: Pay fine
  │    │                      ├─ UPDATE fine.status = 'paid'
  │    │                      ├─ SET paid_date = TODAY
  │    │                      ├─ CREATE Activity Log
  │    │                      │
  │    │                      └─► RETURN (Final)
  │    │                           ├─ UPDATE status = 'returned'
  │    │                           ├─ SET return_date = TODAY
  │    │                           ├─ INCREMENT item.stock
  │    │                           ├─ CREATE Activity Log
  │    │                           └─ END (Success ✓)
  │    │
  │    └─► REJECT
  │         ├─ UPDATE status = 'pending' (or delete)
  │         ├─ CREATE Activity Log
  │         ├─ NOTIFY user (email)
  │         └─ END
  │
  └─ END (Various outcomes)
```

---

### Process 2: Overdue Detection & Fine Generation

```
NIGHTLY JOB (Scheduled task)
  │
  ├─► GET all BORROWINGS where:
  │    • status IN ('pending','approved','borrowed')
  │    • due_date < TODAY
  │    • return_date IS NULL
  │    • No existing unpaid FINES
  │
  ├─► FOR EACH overdue borrowing:
  │    │
  │    ├─ CALCULATE:
  │    │  • days_late = DATEDIFF(TODAY, due_date)
  │    │  • amount = days_late * RATE (configurable)
  │    │
  │    ├─ CREATE Fine record
  │    │  ├─ borrowing_id = current borrowing
  │    │  ├─ amount = calculated amount
  │    │  ├─ fine_date = TODAY
  │    │  ├─ status = 'unpaid'
  │    │  └─ CREATE Activity Log
  │    │
  │    ├─ UPDATE Borrowing
  │    │  ├─ status = 'overdue'
  │    │  └─ CREATE Activity Log
  │    │
  │    └─ SEND Notification
  │         └─ Email to borrower about overdue & fine
  │
  ├─ REPORT Generation
  │  ├─ Total fines created: N
  │  ├─ Total amount: Rp X
  │  └─ Log report
  │
  └─ END (Check again tomorrow)
```

---

## 📈 Data Model Relationships

```
┌─────────────────────────────────────────────────────────────────────────┐
│                    RELATIONSHIP MULTIPLICITY                            │
└─────────────────────────────────────────────────────────────────────────┘

USERS (1)
  │
  ├─ (1:N) ──► BORROWINGS (N)
  │             └─ User dapat memiliki banyak peminjaman
  │             └─ Constrain: user_id NOT NULL, FK ON DELETE CASCADE
  │
  ├─ (1:N) ──► BORROWINGS.approved_by (N)
  │             └─ Petugas dapat approve banyak peminjaman
  │             └─ Constraint: approved_by NULLABLE, FK ON DELETE SET NULL
  │
  └─ (1:N) ──► ACTIVITY_LOGS (N)
               └─ User dapat generate banyak activity logs
               └─ Constraint: user_id NULLABLE, FK ON DELETE SET NULL


CATEGORIES (1)
  │
  └─ (1:N) ──► ITEMS (N)
               └─ Kategori dapat memiliki banyak items
               └─ Constraint: category_id NOT NULL, FK ON DELETE CASCADE


ITEMS (1)
  │
  └─ (1:N) ──► BORROWINGS (N)
               └─ Item dapat dipinjam berkali-kali
               └─ Constraint: item_id NOT NULL, FK ON DELETE CASCADE


BORROWINGS (1)
  │
  └─ (1:N) ──► FINES (N)
               └─ 1 peminjaman dapat memiliki 1-N denda
               └─ Constraint: borrowing_id NOT NULL, FK ON DELETE CASCADE
               └─ Business rule: Max 1 unpaid fine per borrowing


Total Relationships: 6 FK + 1 Self-Reference = 7 relationships
Cardinality Coverage: 100%
Referential Integrity: ENFORCED (via constraints & triggers)
```

---

## 🎯 Key Features Mapping

```
┌─────────────────────────────────────────────────────────────────────────┐
│                 FEATURE ↔ DATABASE TABLE MAPPING                        │
└─────────────────────────────────────────────────────────────────────────┘

FEATURE 1: User Management
├─ Tables: USERS
├─ Operations: Create, Read, Update, Delete
├─ Fields Used: email(UK), role(ENUM), phone, address
└─ Security: Password hashing, Role validation

FEATURE 2: Category Management
├─ Tables: CATEGORIES
├─ Operations: CRUD
├─ Fields Used: name(UK), description
└─ Constraint: On Delete Cascade to ITEMS

FEATURE 3: Item/Inventory Management
├─ Tables: ITEMS, CATEGORIES
├─ Operations: CRUD
├─ Fields Used: stock, category_id(FK), item_code(UK)
└─ Validation: Stock >= borrowed quantity

FEATURE 4: Borrowing Workflow
├─ Tables: BORROWINGS, USERS, ITEMS, ACTIVITY_LOGS
├─ Operations: Create request, Approve, Mark borrowed, Return
├─ Status Flow: pending→approved→borrowed→returned (or overdue)
├─ Fields Used: status(ENUM), due_date, return_date, approved_by(FK)
└─ Constraint: due_date >= borrow_date

FEATURE 5: Late Fee System
├─ Tables: FINES, BORROWINGS, USERS
├─ Operations: Auto-create on overdue, Mark as paid
├─ Calculation: days_late * rate
├─ Fields Used: amount, fine_date, paid_date, status(ENUM)
└─ Trigger: Daily overdue detection & fine creation

FEATURE 6: Audit Trail
├─ Tables: ACTIVITY_LOGS
├─ Operations: Auto-log all CRUD operations
├─ Fields Used: action, model_type, model_id, changes(JSON), ip_address
├─ Immutability: Cannot delete or update logs
└─ Purpose: Compliance & Security

FEATURE 7: Reporting & Analytics
├─ Tables: All (read-only joins)
├─ Queries: Borrowing history, Fines summary, Item usage, User activity
├─ Export: Excel (Items, Borrowings, Fines, Reports)
└─ Metrics: Overdue %, Total fines, Popular items, etc.
```

---

## 💾 Data Integrity Cascade

```
┌──────────────────────────────────────────────────────────────────────────┐
│                    CASCADE & REFERENTIAL INTEGRITY                       │
└──────────────────────────────────────────────────────────────────────────┘

DELETE SCENARIOS:

1. Delete CATEGORY
   ├─ CASCADE to ITEMS (all items in category deleted)
   ├─ CASCADE to BORROWINGS (all borrowings of those items)
   ├─ CASCADE to FINES (all fines for those borrowings)
   └─ IMPACT: High - avoid deleting if possible

2. Delete USER (peminjam)
   ├─ CASCADE to BORROWINGS (user's borrowings)
   ├─ CASCADE to FINES (associated fines)
   ├─ CASCADE to ACTIVITY_LOGS (user's logs)
   └─ IMPACT: Medium - archive instead of delete

3. Delete USER (petugas/approver)
   ├─ SET NULL on BORROWINGS.approved_by
   ├─ Keep borrowing records intact
   └─ IMPACT: Low - safe to delete

4. Delete ITEM
   ├─ CASCADE to BORROWINGS (item's borrowing history)
   ├─ CASCADE to FINES (associated fines)
   └─ IMPACT: Medium - archive instead of delete

5. Delete BORROWING
   ├─ CASCADE to FINES (associated fines deleted)
   └─ IMPACT: Medium - soft delete recommended

RECOMMENDATION: Use soft deletes (add deleted_at column) instead of hard deletes
to preserve audit trail.
```

---

## 📊 ER Diagram (Crow's Foot Notation)

```
┌─────────────────────────────────────────────────────────────────────────┐
│                        CROW'S FOOT NOTATION                             │
│                      (Cardinality & Optionality)                        │
└─────────────────────────────────────────────────────────────────────────┘

Legend:
  ─── = exactly one (mandatory)
  ─o─ = zero or one (optional)
  ──| = at least one (mandatory)
 ─o| = zero or more (optional)
  
  E.g., ──|< means "one or many" (1:N mandatory)
        ─o| means "zero or many" (0:N optional)


USERS ─o─────────┬─┐ BORROWINGS ─o──┬──┐ FINES
                 └┘ (user_id)  └─ (borrowing_id)
                  
USERS ─o─────────┬─┐ BORROWINGS
(approver)       └┘ (approved_by)

USERS ─o─────────┬─┐ ACTIVITY_LOGS
                 └┘ (user_id)

CATEGORIES ─┬─┐ ITEMS ─┬─┐ BORROWINGS
           └┘      └┘

              Alternative: with cardinality numbers

USERS ────────(1:N)──────── BORROWINGS
                         ╱
                        ╱
            ╱─────────╱
           ╱
      ITEMS
       ╱
      ╱
CATEGORIES
```

---

## 🔐 Security & Access Control

```
┌─────────────────────────────────────────────────────────────────────────┐
│              ROLE-BASED ACCESS CONTROL (RBAC) MATRIX                    │
└─────────────────────────────────────────────────────────────────────────┘

TABLE         | ADMIN | PETUGAS | PEMINJAM | AUDIT TRAIL
──────────────┼───────┼─────────┼──────────┼────────────
USERS         | CRUD  | R,U(self)| R,U(self)| ✓ All ops
CATEGORIES    | CRUD  | R       | R        | ✓ All ops
ITEMS         | CRUD  | R       | R        | ✓ All ops
BORROWINGS    | CRUD  | C,R,U   | R(own),C | ✓ All ops
FINES         | CRUD  | R,U     | R(own)   | ✓ All ops
ACTIVITY_LOGS | R     | R       | -        | ✓ Auto

Legend: C=Create, R=Read, U=Update, D=Delete, R(own)=own records only
```

---

## 📈 Performance Optimization Strategy

```
┌─────────────────────────────────────────────────────────────────────────┐
│              INDEX STRATEGY & QUERY OPTIMIZATION                        │
└─────────────────────────────────────────────────────────────────────────┘

CRITICAL INDEXES (Must have):
├─ USERS(email) ..................... For login queries
├─ ITEMS(item_code) ............... For barcode lookups
├─ BORROWINGS(user_id) ............ For user's borrowing history
├─ BORROWINGS(status) ............. For status filtering
├─ BORROWINGS(due_date) ........... For overdue detection
├─ BORROWINGS(status, due_date) ... COMPOSITE (overdue queries)
├─ FINES(status) .................. For unpaid fines
└─ ACTIVITY_LOGS(user_id, created_at) ... For audit trails

SECONDARY INDEXES (Recommended):
├─ BORROWINGS(item_id)
├─ BORROWINGS(approved_by)
├─ ITEMS(category_id, stock)
├─ FINES(fine_date)
└─ ACTIVITY_LOGS(created_at)

QUERY PATTERNS:
1. Get user's borrowings ......... Use INDEX(user_id)
2. Find overdue items ........... Use INDEX(status, due_date)
3. Calculate stock .............. Use INDEX(item_id, status)
4. Audit user activities ........ Use INDEX(user_id, created_at)
5. Generate reports ............ Use multiple indexes
```

---

_Updated: February 3, 2026_  
_Status: Complete & Production Ready_
