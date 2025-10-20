# ERD (Entity Relationship Diagram) - Sistem WebStationery

## 📊 Database Schema Lengkap

```mermaid
erDiagram
    ROLES {
        int id PK
        varchar name UK
        varchar description
        timestamp created_at
    }
    
    USER_STATUS {
        int id PK
        varchar name UK
        varchar description
    }
    
    USERS {
        int id PK
        varchar email UK
        varchar name
        varchar password
        int role_id FK
        varchar seksi
        int status_id FK
        enum status
        timestamp created_at
        timestamp updated_at
    }
    
    BARANG {
        int id PK
        varchar nama
        decimal harga
        int stok
        varchar satuan
        varchar kategori
        text deskripsi
        timestamp created_at
        timestamp updated_at
    }
    
    CUSTOMER {
        int id PK
        varchar nama
        varchar telp
        varchar alamat
        varchar email
        timestamp created_at
        timestamp updated_at
    }
    
    REQUEST_BARANG {
        int id PK
        int user_id FK
        int barang_id FK
        int qty
        text keterangan
        enum status
        text alasan_reject
        timestamp created_at
        timestamp updated_at
        timestamp approved_at
    }
    
    BARANG_MASUK {
        int id PK
        int barang_id FK
        int qty
        varchar supplier
        varchar no_po
        text keterangan
        datetime created_at
        int created_by FK
    }
    
    BARANG_KELUAR {
        int id PK
        int barang_id FK
        int qty
        int customer_id FK
        text keterangan
        datetime created_at
        int created_by FK
    }
    
    RECIP_BARANG {
        int id PK
        int barang_id FK
        int qty
        varchar supplier
        varchar no_po
        text keterangan
        timestamp created_at
        int created_by FK
    }

    ROLES ||--o{ USERS : "has"
    USER_STATUS ||--o{ USERS : "defines"
    USERS ||--o{ REQUEST_BARANG : "makes"
    USERS ||--o{ BARANG_MASUK : "creates"
    USERS ||--o{ BARANG_KELUAR : "creates"
    USERS ||--o{ RECIP_BARANG : "creates"
    BARANG ||--o{ REQUEST_BARANG : "requested_in"
    BARANG ||--o{ BARANG_MASUK : "received_in"
    BARANG ||--o{ BARANG_KELUAR : "issued_in"
    BARANG ||--o{ RECIP_BARANG : "received_via"
    CUSTOMER ||--o{ BARANG_KELUAR : "receives"
```

## 🔗 Relasi Antar Tabel

### 1. **ROLES → USERS** (One-to-Many)
- Satu role dapat dimiliki oleh banyak user
- Foreign Key: `users.role_id → roles.id`
- Constraint: `ON DELETE RESTRICT`

### 2. **USER_STATUS → USERS** (One-to-Many)
- Satu status dapat dimiliki oleh banyak user
- Foreign Key: `users.status_id → user_status.id`
- Constraint: `ON DELETE RESTRICT`

### 3. **USERS → REQUEST_BARANG** (One-to-Many)
- Satu user dapat membuat banyak request
- Foreign Key: `request_barang.user_id → users.id`
- Constraint: `ON DELETE CASCADE`

### 4. **BARANG → REQUEST_BARANG** (One-to-Many)
- Satu barang dapat diminta dalam banyak request
- Foreign Key: `request_barang.barang_id → barang.id`
- Constraint: `ON DELETE RESTRICT`

### 5. **BARANG → BARANG_MASUK** (One-to-Many)
- Satu barang dapat masuk berkali-kali
- Foreign Key: `barang_masuk.barang_id → barang.id`
- Constraint: `ON DELETE RESTRICT`

### 6. **BARANG → BARANG_KELUAR** (One-to-Many)
- Satu barang dapat keluar berkali-kali
- Foreign Key: `barang_keluar.barang_id → barang.id`
- Constraint: `ON DELETE RESTRICT`

### 7. **BARANG → RECIP_BARANG** (One-to-Many)
- Satu barang dapat diterima berkali-kali
- Foreign Key: `recip_barang.barang_id → barang.id`
- Constraint: `ON DELETE RESTRICT`

### 8. **CUSTOMER → BARANG_KELUAR** (One-to-Many)
- Satu customer dapat menerima banyak barang
- Foreign Key: `barang_keluar.customer_id → customer.id`
- Constraint: `ON DELETE RESTRICT`

## 📋 Atribut Detail

### **Tabel ROLES**
- `id`: Primary Key (Auto Increment)
- `name`: Nama role (admin, user)
- `description`: Deskripsi role
- `created_at`: Timestamp pembuatan

### **Tabel USERS**
- `id`: Primary Key (Auto Increment)
- `email`: Email unik untuk login
- `name`: Nama lengkap user
- `password`: Password ter-hash
- `role_id`: Foreign Key ke roles
- `seksi`: Departemen/seksi user
- `status_id`: Foreign Key ke user_status
- `status`: Status aktif (active, inactive)
- `created_at`: Timestamp registrasi
- `updated_at`: Timestamp update terakhir

### **Tabel BARANG**
- `id`: Primary Key (Auto Increment)
- `nama`: Nama barang
- `harga`: Harga satuan
- `stok`: Jumlah stok tersedia
- `satuan`: Satuan barang (pcs, box, etc)
- `kategori`: Kategori barang
- `deskripsi`: Deskripsi barang
- `created_at`: Timestamp pembuatan
- `updated_at`: Timestamp update terakhir

### **Tabel REQUEST_BARANG**
- `id`: Primary Key (Auto Increment)
- `user_id`: Foreign Key ke users
- `barang_id`: Foreign Key ke barang
- `qty`: Jumlah yang diminta
- `keterangan`: Keterangan request
- `status`: Status (pending, approved, rejected)
- `alasan_reject`: Alasan jika ditolak
- `created_at`: Timestamp request
- `updated_at`: Timestamp update terakhir
- `approved_at`: Timestamp approval

## 🔒 Constraints dan Validasi

### **Primary Keys**
- Semua tabel memiliki `id` sebagai Primary Key
- Auto increment untuk semua Primary Key

### **Foreign Keys**
- Semua Foreign Key memiliki constraint `ON DELETE RESTRICT`
- Kecuali `users` ke `request_barang` menggunakan `ON DELETE CASCADE`

### **Unique Constraints**
- `users.email` → UNIQUE
- `roles.name` → UNIQUE
- `user_status.name` → UNIQUE

### **Check Constraints**
- `request_barang.status` → IN ('pending', 'approved', 'rejected')
- `users.status` → IN ('active', 'inactive')
- `barang.stok` → >= 0
- `request_barang.qty` → > 0
- `barang_masuk.qty` → > 0
- `barang_keluar.qty` → > 0

## 📊 Indexes untuk Performance

### **Primary Indexes**
- `users.email` → UNIQUE INDEX
- `barang.nama` → INDEX
- `request_barang.status` → INDEX
- `request_barang.created_at` → INDEX
- `barang_masuk.created_at` → INDEX
- `barang_keluar.created_at` → INDEX

### **Composite Indexes**
- `request_barang(user_id, status)` → INDEX
- `request_barang(barang_id, status)` → INDEX
- `barang_masuk(barang_id, created_at)` → INDEX
- `barang_keluar(barang_id, created_at)` → INDEX
