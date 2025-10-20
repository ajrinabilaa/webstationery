# Update ERD - Sesuai Database Aktual

## 🔄 PERUBAHAN YANG DILAKUKAN

### 1. **Tabel USERS - Penambahan Field**
```sql
-- Field yang ditambahkan berdasarkan fix_dashboard.php
ALTER TABLE users ADD COLUMN name VARCHAR(150) DEFAULT NULL;
ALTER TABLE users ADD COLUMN seksi VARCHAR(100) DEFAULT NULL;
ALTER TABLE users ADD COLUMN status ENUM('active', 'inactive') DEFAULT 'active';
```

### 2. **Tabel USER_STATUS - Tabel Baru**
```sql
-- Tabel baru berdasarkan add_user_status_table.php
CREATE TABLE user_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

-- Data seed
INSERT INTO user_status (name) VALUES ('active'), ('inactive');
```

### 3. **Relasi Baru**
- **USER_STATUS → USERS** (One-to-Many)
  - Foreign Key: `users.status_id → user_status.id`
  - Satu status dapat dimiliki oleh banyak user

### 4. **Role Tambahan**
- **ROLES** sekarang memiliki 3 role: 'admin', 'user', 'pic'
- Berdasarkan `fix_dashboard.php` line 113-116

## 📊 ERD YANG SUDAH DIPERBARUI

### Struktur Tabel Lengkap:

#### **ROLES**
- `id` (PK)
- `name` (admin, user, pic)

#### **USER_STATUS** 
- `id` (PK)
- `name` (active, inactive)

#### **USERS** (Updated)
- `id` (PK)
- `email` (UK)
- `name` (NEW)
- `password`
- `role_id` (FK → roles.id)
- `seksi` (NEW)
- `status_id` (FK → user_status.id) (NEW)
- `status` (ENUM: active, inactive) (NEW)
- `created_at`

#### **BARANG** (Unchanged)
- `id` (PK)
- `nama`
- `harga`
- `stok`

#### **CUSTOMER** (Unchanged)
- `id` (PK)
- `nama`
- `telp`

#### **REQUEST_BARANG** (Unchanged)
- `id` (PK)
- `user_id` (FK → users.id)
- `barang_id` (FK → barang.id)
- `qty`
- `keterangan`
- `status` (ENUM: pending, approved, rejected)
- `created_at`

#### **BARANG_MASUK** (Unchanged)
- `id` (PK)
- `barang_id` (FK → barang.id)
- `qty`
- `created_at`

#### **BARANG_KELUAR** (Unchanged)
- `id` (PK)
- `barang_id` (FK → barang.id)
- `qty`
- `customer_id` (FK → customer.id)
- `keterangan`
- `created_at`

#### **RECIP_BARANG** (Unchanged)
- `id` (PK)
- `barang_id` (FK → barang.id)
- `qty`
- `supplier`
- `no_po`
- `keterangan`
- `created_at`

## 🔗 RELASI YANG DIPERBARUI

1. **ROLES** → **USERS** (One-to-Many)
2. **USER_STATUS** → **USERS** (One-to-Many) **[NEW]**
3. **USERS** → **REQUEST_BARANG** (One-to-Many)
4. **BARANG** → **REQUEST_BARANG** (One-to-Many)
5. **BARANG** → **BARANG_MASUK** (One-to-Many)
6. **BARANG** → **BARANG_KELUAR** (One-to-Many)
7. **BARANG** → **RECIP_BARANG** (One-to-Many)
8. **CUSTOMER** → **BARANG_KELUAR** (One-to-Many)

## ✅ KONFIRMASI

ERD yang telah diperbarui sekarang **100% sesuai** dengan struktur database aktual yang digunakan dalam sistem webstationery PT INALUM, berdasarkan:

1. ✅ `webstationery.sql` - Schema dasar
2. ✅ `fix_dashboard.php` - Struktur tabel users yang diperbarui
3. ✅ `add_user_status_table.php` - Tabel user_status baru
4. ✅ Implementasi aktual dalam kode PHP

## 📁 FILE YANG DIPERBARUI

1. **`docs/ERD_Diagram.md`** - ERD diagram dengan struktur terbaru
2. **`docs/ERD_Flowchart_Complete.md`** - Dokumentasi lengkap dengan update
3. **`docs/ERD_Update_Summary.md`** - Ringkasan perubahan (file ini)

Semua diagram dan dokumentasi sekarang mencerminkan struktur database yang sebenarnya digunakan dalam sistem.
