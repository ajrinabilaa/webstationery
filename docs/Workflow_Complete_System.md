# Workflow/Flowchart - Sistem WebStationery

## 🔄 Alur Proses Bisnis Lengkap

### 1. **AUTENTIKASI & AUTHORIZATION**

```mermaid
flowchart TD
    A[User Akses Sistem] --> B{Login Valid?}
    B -->|Ya| C[Session Created]
    B -->|Tidak| D[Login Gagal]
    C --> E{User Role?}
    E -->|Admin| F[Dashboard Admin]
    E -->|User| G[Dashboard User]
    D --> A
    F --> H[Menu Admin Lengkap]
    G --> I[Menu User Terbatas]
    
    H --> J[Request Management]
    H --> K[Inventory Management]
    H --> L[User Management]
    
    I --> M[Request Barang]
    I --> N[Lihat Status Request]
```

### 2. **PROSES REQUEST BARANG (User Side)**

```mermaid
flowchart TD
    A[User Login] --> B[Pilih Menu Request]
    B --> C[Pilih Barang dari List]
    C --> D[Input Jumlah & Keterangan]
    D --> E[Submit Request]
    E --> F[Validasi Input]
    F -->|Valid| G[Simpan ke Database]
    F -->|Invalid| H[Tampilkan Error]
    G --> I[Status: PENDING]
    I --> J[Notifikasi ke Admin]
    H --> D
    J --> K[User Lihat Status]
```

### 3. **PROSES APPROVAL REQUEST (Admin Side)**

```mermaid
flowchart TD
    A[Admin Login] --> B[Menu Receipt/Approval]
    B --> C[Lihat List Request Pending]
    C --> D[Pilih Request untuk Review]
    D --> E[Detail Request]
    E --> F{Cek Stok Tersedia?}
    F -->|Ya| G[Evaluasi Request]
    F -->|Tidak| H[Reject Request]
    G --> I{Approve Request?}
    I -->|Ya| J[Update Status: APPROVED]
    I -->|Tidak| K[Update Status: REJECTED]
    J --> L[Notifikasi ke User]
    K --> M[Notifikasi ke User]
    H --> N[Update Status: REJECTED]
    N --> M
    L --> O[Request Siap Diproses]
    M --> P[Request Ditolak]
```

### 4. **PROSES PENERIMAAN BARANG**

```mermaid
flowchart TD
    A[Supplier Kirim Barang] --> B[Admin Terima Barang]
    B --> C[Pengecekan Fisik]
    C --> D[Input Data Penerimaan]
    D --> E[Pilih Barang & Jumlah]
    E --> F[Input Supplier & No. PO]
    F --> G[Input Keterangan]
    G --> H[Validasi Data]
    H -->|Valid| I[Simpan ke BARANG_MASUK]
    H -->|Invalid| J[Tampilkan Error]
    I --> K[Update Stok Barang]
    K --> L[Stok Bertambah]
    L --> M[Record Tersimpan]
    J --> D
    M --> N[Notifikasi Stok Update]
```

### 5. **PROSES PENGELUARAN BARANG**

```mermaid
flowchart TD
    A[Admin Pilih Pengeluaran] --> B[Pilih Barang & Customer]
    B --> C[Cek Stok Tersedia]
    C --> D{Stok Cukup?}
    D -->|Ya| E[Input Jumlah & Keterangan]
    D -->|Tidak| F[Alert Stok Tidak Cukup]
    E --> G[Validasi Input]
    G -->|Valid| H[Simpan ke BARANG_KELUAR]
    G -->|Invalid| I[Tampilkan Error]
    H --> J[Update Stok Barang]
    J --> K[Stok Berkurang]
    K --> L[Record Tersimpan]
    F --> M[Transaksi Dibatalkan]
    I --> E
    L --> N[Notifikasi Stok Update]
```

### 6. **PROSES MONITORING STOK**

```mermaid
flowchart TD
    A[Admin Akses Menu Stok] --> B[Lihat Daftar Barang]
    B --> C[Filter & Search]
    C --> D[Lihat Detail Stok]
    D --> E{Stok Rendah?}
    E -->|Ya| F[Alert Stok Rendah]
    E -->|Tidak| G[Stok Normal]
    F --> H[Notifikasi Admin]
    G --> I[Continue Monitoring]
    H --> J[Action Required]
    I --> K[Update Real-time]
    J --> L[Restock atau Adjust]
```

### 7. **PROSES MANAJEMEN DATA**

```mermaid
flowchart TD
    A[Admin Login] --> B[Pilih Menu Management]
    B --> C{Menu Type?}
    C -->|Barang| D[Kelola Data Barang]
    C -->|Customer| E[Kelola Data Customer]
    C -->|User| F[Kelola Data User]
    
    D --> D1[Tambah Barang]
    D --> D2[Edit Barang]
    D --> D3[Hapus Barang]
    D --> D4[Lihat History]
    
    E --> E1[Tambah Customer]
    E --> E2[Edit Customer]
    E --> E3[Hapus Customer]
    E --> E4[Lihat History]
    
    F --> F1[Tambah User]
    F --> F2[Edit User]
    F --> F3[Reset Password]
    F --> F4[Aktivasi/Deaktivasi]
```

## 🔄 **INTEGRASI SISTEM LENGKAP**

### **Siklus Hidup Barang**

```mermaid
flowchart LR
    A[Supplier] --> B[Penerimaan Barang]
    B --> C[Update Stok]
    C --> D[Monitoring Stok]
    D --> E[Request User]
    E --> F[Approval Admin]
    F --> G[Pengeluaran Barang]
    G --> H[Update Stok]
    H --> I[History Tracking]
    I --> D
```

### **Role-based Workflow**

```mermaid
flowchart TD
    A[Login System] --> B{Role Check}
    B -->|Admin| C[Full Access]
    B -->|User| D[Limited Access]
    
    C --> C1[Request Management]
    C --> C2[Inventory Management]
    C --> C3[User Management]
    C --> C4[Reporting]
    
    D --> D1[Request Barang]
    D --> D2[Lihat Status]
    D --> D3[History Request]
```

## 📊 **DATABASE TRANSACTIONS**

### **Transaction Flow**

```mermaid
flowchart TD
    A[Start Transaction] --> B[Validate Input]
    B --> C{Validation Pass?}
    C -->|Yes| D[Execute Query]
    C -->|No| E[Rollback]
    D --> F[Update Related Tables]
    F --> G[Commit Transaction]
    G --> H[Success Response]
    E --> I[Error Response]
    H --> J[End Transaction]
    I --> J
```

### **Stok Management Flow**

```mermaid
flowchart TD
    A[Stok Operation] --> B{Operation Type?}
    B -->|Masuk| C[Barang Masuk]
    B -->|Keluar| D[Barang Keluar]
    
    C --> C1[Validate Input]
    C1 --> C2[Check Barang Exists]
    C2 --> C3[Insert BARANG_MASUK]
    C3 --> C4[Update Stok +]
    C4 --> C5[Log Transaction]
    
    D --> D1[Validate Input]
    D1 --> D2[Check Stok Available]
    D2 --> D3{Stok Cukup?}
    D3 -->|Yes| D4[Insert BARANG_KELUAR]
    D3 -->|No| D5[Error: Stok Tidak Cukup]
    D4 --> D6[Update Stok -]
    D6 --> D7[Log Transaction]
    D5 --> D8[End with Error]
```

## 🔐 **SECURITY & VALIDATION**

### **Authentication Flow**

```mermaid
flowchart TD
    A[User Input Credentials] --> B[Validate Format]
    B --> C{Format Valid?}
    C -->|No| D[Show Error]
    C -->|Yes| E[Check Database]
    E --> F{User Exists?}
    F -->|No| G[Invalid Credentials]
    F -->|Yes| H[Verify Password]
    H --> I{Password Match?}
    I -->|No| G
    I -->|Yes| J[Check User Status]
    J --> K{User Active?}
    K -->|No| L[Account Inactive]
    K -->|Yes| M[Create Session]
    M --> N[Redirect to Dashboard]
    D --> A
    G --> A
    L --> A
```

### **Authorization Check**

```mermaid
flowchart TD
    A[User Request] --> B[Check Session]
    B --> C{Session Valid?}
    C -->|No| D[Redirect to Login]
    C -->|Yes| E[Get User Role]
    E --> F[Check Permission]
    F --> G{Has Permission?}
    G -->|No| H[Access Denied]
    G -->|Yes| I[Allow Access]
    D --> J[Login Page]
    H --> K[Error Page]
    I --> L[Process Request]
```

## 📈 **REPORTING & ANALYTICS**

### **Report Generation Flow**

```mermaid
flowchart TD
    A[Admin Request Report] --> B[Select Report Type]
    B --> C{Report Type?}
    C -->|Stok| D[Generate Stok Report]
    C -->|Transaksi| E[Generate Transaction Report]
    C -->|User| F[Generate User Report]
    
    D --> D1[Query Stok Data]
    D1 --> D2[Calculate Statistics]
    D2 --> D3[Format Report]
    
    E --> E1[Query Transaction Data]
    E1 --> E2[Group by Period]
    E2 --> E3[Format Report]
    
    F --> F1[Query User Data]
    F1 --> F2[Calculate Activity]
    F2 --> F3[Format Report]
    
    D3 --> G[Display Report]
    E3 --> G
    F3 --> G
```

Sistem WebStationery ini dirancang dengan workflow yang terstruktur, memastikan setiap proses bisnis berjalan dengan efisien dan aman, dengan kontrol akses yang ketat dan validasi data yang komprehensif.
