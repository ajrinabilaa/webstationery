# ERD Diagram - Sistem Webstationery PT INALUM

## 🗂️ Entity Relationship Diagram (Mudah Dipahami)

### **📊 ERD Visual - Sistem WebStationery PT INALUM**

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                           🏢 SISTEM WEBSTATIONERY PT INALUM                    │
└─────────────────────────────────────────────────────────────────────────────────┘

┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   👥 ROLES      │    │   👤 USERS      │    │   📦 BARANG     │
│                 │    │                 │    │                 │
│ • id (PK)       │◄───┤ • id (PK)       │    │ • id (PK)       │
│ • name          │    │ • email (UK)     │    │ • nama          │
│                 │    │ • name          │    │ • harga         │
│                 │    │ • password      │    │ • stok          │
│                 │    │ • role_id (FK)  │    │                 │
│                 │    │ • seksi         │    │                 │
│                 │    │ • status        │    │                 │
│                 │    │ • created_at    │    │                 │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │                       │                       │
         │                       ▼                       │
         │              ┌─────────────────┐              │
         │              │ 📝 REQUEST_     │              │
         │              │    BARANG       │              │
         │              │                 │              │
         │              │ • id (PK)       │              │
         │              │ • user_id (FK)  │◄─────────────┤
         │              │ • barang_id (FK)│              │
         │              │ • qty           │              │
         │              │ • keterangan    │              │
         │              │ • status        │              │
         │              │ • created_at    │              │
         │              └─────────────────┘              │
         │                                                │
         │                                                │
         │                       │                       │
         │                       ▼                       │
         │              ┌─────────────────┐              │
         │              │ 📥 BARANG_     │              │
         │              │    MASUK       │              │
         │              │                 │              │
         │              │ • id (PK)       │              │
         │              │ • barang_id (FK)│◄─────────────┤
         │              │ • qty           │              │
         │              │ • created_at    │              │
         │              └─────────────────┘              │
         │                                                │
         │                                                │
         │                       │                       │
         │                       ▼                       │
         │              ┌─────────────────┐              │
         │              │ 📤 BARANG_     │              │
         │              │    KELUAR      │              │
         │              │                 │              │
         │              │ • id (PK)       │              │
         │              │ • barang_id (FK)│◄─────────────┤
         │              │ • qty           │              │
         │              │ • customer_id   │              │
         │              │ • keterangan    │              │
         │              │ • created_at    │              │
         │              └─────────────────┘              │
         │                       │                       │
         │                       │                       │
         │                       ▼                       │
         │              ┌─────────────────┐              │
         │              │ 🏢 CUSTOMER     │              │
         │              │                 │              │
         │              │ • id (PK)       │              │
         │              │ • nama          │              │
         │              │ • telp          │              │
         │              └─────────────────┘              │
         │                                                │
         │                                                │
         │                       │                       │
         │                       ▼                       │
         │              ┌─────────────────┐              │
         │              │ 📋 RECIP_       │              │
         │              │    BARANG       │              │
         │              │                 │              │
         │              │ • id (PK)       │              │
         │              │ • barang_id (FK)│◄─────────────┤
         │              │ • qty           │              │
         │              │ • supplier      │              │
         │              │ • no_po         │              │
         │              │ • keterangan    │              │
         │              │ • created_at    │              │
         │              └─────────────────┘              │
         └────────────────────────────────────────────────┘
```

### **🔗 Relasi Antar Tabel:**

```
1. ROLES ──┐
           ├──► USERS (1:Many)
           └─── "Satu role memiliki banyak user"

2. USERS ──┐
           ├──► REQUEST_BARANG (1:Many)
           └─── "Satu user membuat banyak request"

3. BARANG ──┬──► REQUEST_BARANG (1:Many)
           ├──► BARANG_MASUK (1:Many)
           ├──► BARANG_KELUAR (1:Many)
           └──► RECIP_BARANG (1:Many)
           └─── "Satu barang memiliki banyak transaksi"

4. CUSTOMER ──┐
              ├──► BARANG_KELUAR (1:Many)
              └─── "Satu customer menerima banyak barang"
```

### **📊 Kategori Tabel:**

```
┌─────────────────────────────────────────────────────────┐
│                    📋 KATEGORI TABEL                    │
├─────────────────────────────────────────────────────────┤
│ 👥 USER MANAGEMENT                                      │
│ ├── ROLES (Master Role)                                 │
│ └── USERS (Data Karyawan/Admin)                        │
│                                                         │
│ 📦 MASTER DATA                                          │
│ ├── BARANG (Data Barang & Stok)                        │
│ └── CUSTOMER (Data Customer)                           │
│                                                         │
│ 📝 TRANSAKSI                                            │
│ ├── REQUEST_BARANG (Permintaan Barang)                 │
│ ├── BARANG_MASUK (Barang Masuk)                        │
│ ├── BARANG_KELUAR (Barang Keluar)                      │
│ └── RECIP_BARANG (Receipt Barang)                      │
└─────────────────────────────────────────────────────────┘
```

## 📊 **Diagram Alur Kerja Sistem**

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                        🔄 ALUR KERJA SISTEM WEBSTATIONERY                     │
└─────────────────────────────────────────────────────────────────────────────────┘

┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   👤 USER       │    │   👨‍💼 ADMIN      │    │   📊 DATABASE   │
│                 │    │                 │    │                 │
│ 1. Login        │    │ 1. Login Admin  │    │ • USERS         │
│ 2. Request      │───►│ 2. Review       │───►│ • BARANG        │
│    Barang       │    │    Request      │    │ • REQUEST_      │
│ 3. Lihat Status │    │ 3. Approve/     │    │   BARANG       │
│                 │    │    Reject       │    │ • BARANG_MASUK  │
│                 │    │ 4. Kelola Stok  │    │ • BARANG_KELUAR │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │                       │                       │
         ▼                       ▼                       ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                              📋 PROSES DETAIL                                 │
├─────────────────────────────────────────────────────────────────────────────────┤
│ 1. USER LOGIN                                                                    │
│    └── Validasi → Session → Dashboard                                           │
│                                                                                 │
│ 2. REQUEST BARANG                                                               │
│    └── Pilih Barang → Input Qty → Submit → Status: PENDING                    │
│                                                                                 │
│ 3. ADMIN REVIEW                                                                 │
│    └── Lihat Request → Cek Kelayakan → Decision                                │
│                                                                                 │
│ 4. APPROVAL PROCESS                                                             │
│    ├── APPROVE → Status: APPROVED → Barang Siap Keluar                         │
│    └── REJECT → Status: REJECTED → Request Ditolak                            │
│                                                                                 │
│ 5. STOCK MANAGEMENT                                                             │
│    ├── BARANG MASUK → Update Stok +                                            │
│    └── BARANG KELUAR → Update Stok -                                           │
└─────────────────────────────────────────────────────────────────────────────────┘
```

## 📊 **Diagram Sederhana - Alur Data**

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                           📊 ALUR DATA SISTEM                                 │
└─────────────────────────────────────────────────────────────────────────────────┘

┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│ 👥 USER         │    │ 📦 MASTER       │    │ 📝 TRANSAKSI    │
│ MANAGEMENT      │    │ DATA            │    │                 │
│                 │    │                 │    │                 │
│ • ROLES         │    │ • BARANG        │    │ • REQUEST_      │
│ • USERS         │    │ • CUSTOMER      │    │   BARANG        │
│                 │    │                 │    │ • BARANG_MASUK  │
│                 │    │                 │    │ • BARANG_KELUAR │
│                 │    │                 │    │ • RECIP_BARANG  │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │                       │                       │
         └───────────────────────┼───────────────────────┘
                                 │
                                 ▼
                    ┌─────────────────┐
                    │ 🔗 RELASI       │
                    │                 │
                    │ USERS ──►       │
                    │ REQUEST_BARANG  │
                    │                 │
                    │ BARANG ──►      │
                    │ REQUEST_BARANG  │
                    │ BARANG_MASUK    │
                    │ BARANG_KELUAR   │
                    │ RECIP_BARANG    │
                    │                 │
                    │ CUSTOMER ──►    │
                    │ BARANG_KELUAR   │
                    └─────────────────┘
```

## 🎯 **ERD FINAL - Siap Disalin**

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                    🏢 SISTEM WEBSTATIONERY PT INALUM - ERD FINAL               │
└─────────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────────┐
│                              📊 STRUKTUR DATABASE                              │
├─────────────────────────────────────────────────────────────────────────────────┤
│                                                                                 │
│  ┌─────────────┐    ┌─────────────┐    ┌─────────────┐    ┌─────────────┐     │
│  │   ROLES    │    │   USERS     │    │   BARANG    │    │  CUSTOMER   │     │
│  │            │    │             │    │             │    │             │     │
│  │ • id (PK)  │◄───┤ • id (PK)   │    │ • id (PK)   │    │ • id (PK)   │     │
│  │ • name     │    │ • email(UK) │    │ • nama      │    │ • nama      │     │
│  └─────────────┘    │ • name      │    │ • harga     │    │ • telp      │     │
│                     │ • password  │    │ • stok      │    └─────────────┘     │
│                     │ • role_id  │    └─────────────┘                        │
│                     │ • seksi    │           │                                │
│                     │ • status   │           │                                │
│                     │ • created  │           │                                │
│                     └─────────────┘           │                                │
│                           │                   │                                │
│                           │                   │                                │
│                           ▼                   │                                │
│                    ┌─────────────┐            │                                │
│                    │ REQUEST_    │◄───────────┤                                │
│                    │ BARANG       │            │                                │
│                    │             │            │                                │
│                    │ • id (PK)   │            │                                │
│                    │ • user_id   │            │                                │
│                    │ • barang_id │            │                                │
│                    │ • qty       │            │                                │
│                    │ • status    │            │                                │
│                    │ • created   │            │                                │
│                    └─────────────┘            │                                │
│                           │                   │                                │
│                           │                   │                                │
│                           ▼                   │                                │
│                    ┌─────────────┐            │                                │
│                    │ BARANG_     │◄───────────┤                                │
│                    │ MASUK       │            │                                │
│                    │             │            │                                │
│                    │ • id (PK)   │            │                                │
│                    │ • barang_id │            │                                │
│                    │ • qty       │            │                                │
│                    │ • created   │            │                                │
│                    └─────────────┘            │                                │
│                           │                   │                                │
│                           │                   │                                │
│                           ▼                   │                                │
│                    ┌─────────────┐            │                                │
│                    │ BARANG_     │◄───────────┤                                │
│                    │ KELUAR      │            │                                │
│                    │             │            │                                │
│                    │ • id (PK)   │            │                                │
│                    │ • barang_id │            │                                │
│                    │ • qty       │            │                                │
│                    │ • customer_ │            │                                │
│                    │   id        │            │                                │
│                    │ • created   │            │                                │
│                    └─────────────┘            │                                │
│                           │                   │                                │
│                           │                   │                                │
│                           ▼                   │                                │
│                    ┌─────────────┐            │                                │
│                    │ RECIP_      │◄───────────┤                                │
│                    │ BARANG      │            │                                │
│                    │             │            │                                │
│                    │ • id (PK)   │            │                                │
│                    │ • barang_id │            │                                │
│                    │ • qty       │            │                                │
│                    │ • supplier  │            │                                │
│                    │ • no_po     │            │                                │
│                    │ • created   │            │                                │
│                    └─────────────┘            │                                │
└─────────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────────┐
│                              🔗 RELASI TABEL                                  │
├─────────────────────────────────────────────────────────────────────────────────┤
│                                                                                 │
│ 1. ROLES (1) ────────────► USERS (Many)                                       │
│    └── Satu role memiliki banyak user                                          │
│                                                                                 │
│ 2. USERS (1) ────────────► REQUEST_BARANG (Many)                              │
│    └── Satu user membuat banyak request                                        │
│                                                                                 │
│ 3. BARANG (1) ───────────► REQUEST_BARANG (Many)                              │
│    ├──► BARANG_MASUK (Many)                                                    │
│    ├──► BARANG_KELUAR (Many)                                                  │
│    └──► RECIP_BARANG (Many)                                                   │
│    └── Satu barang memiliki banyak transaksi                                   │
│                                                                                 │
│ 4. CUSTOMER (1) ────────► BARANG_KELUAR (Many)                               │
│    └── Satu customer menerima banyak barang                                    │
│                                                                                 │
└─────────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────────┐
│                              📋 KATEGORI TABEL                                │
├─────────────────────────────────────────────────────────────────────────────────┤
│                                                                                 │
│ 👥 USER MANAGEMENT          📦 MASTER DATA              📝 TRANSAKSI           │
│ ├── ROLES                   ├── BARANG                  ├── REQUEST_BARANG     │
│ └── USERS                   └── CUSTOMER               ├── BARANG_MASUK      │
│                                                         ├── BARANG_KELUAR     │
│                                                         └── RECIP_BARANG      │
│                                                                                 │
└─────────────────────────────────────────────────────────────────────────────────┘
```

## 📋 **Penjelasan Tabel Sederhana**

### **👥 Tabel User Management**
- **ROLES**: Data role (Admin, User, PIC)
- **USERS**: Data karyawan/admin yang bisa login

### **📦 Tabel Master Data**
- **BARANG**: Data barang dan stok
- **CUSTOMER**: Data customer yang menerima barang

### **📝 Tabel Transaksi**
- **REQUEST_BARANG**: Permintaan barang dari user
- **BARANG_MASUK**: Barang yang masuk ke gudang
- **BARANG_KELUAR**: Barang yang keluar dari gudang
- **RECIP_BARANG**: Receipt/penerimaan barang dari supplier

## 🎯 **Cara Kerja Sistem (Sederhana)**

1. **User Login** → Masuk ke sistem
2. **Request Barang** → Minta barang yang dibutuhkan
3. **Admin Review** → Admin cek dan approve/reject
4. **Barang Masuk** → Admin input barang baru
5. **Barang Keluar** → Admin keluarkan barang ke customer
6. **Update Stok** → Stok otomatis terupdate
