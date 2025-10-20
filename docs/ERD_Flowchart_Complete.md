# ERD dan Flowchart Sistem Webstationery PT INALUM

## 📊 ENTITY RELATIONSHIP DIAGRAM (ERD)

### Struktur Database Lengkap

```mermaid
erDiagram
    ROLES {
        int id PK
        varchar name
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
    }
    
    USER_STATUS {
        int id PK
        varchar name UK
    }
    
    BARANG {
        int id PK
        varchar nama
        decimal harga
        int stok
    }
    
    CUSTOMER {
        int id PK
        varchar nama
        varchar telp
    }
    
    REQUEST_BARANG {
        int id PK
        int user_id FK
        int barang_id FK
        int qty
        text keterangan
        enum status
        timestamp created_at
    }
    
    BARANG_MASUK {
        int id PK
        int barang_id FK
        int qty
        datetime created_at
    }
    
    BARANG_KELUAR {
        int id PK
        int barang_id FK
        int qty
        int customer_id FK
        text keterangan
        datetime created_at
    }
    
    RECIP_BARANG {
        int id PK
        int barang_id FK
        int qty
        varchar supplier
        varchar no_po
        text keterangan
        timestamp created_at
    }

    ROLES ||--o{ USERS : "has"
    USER_STATUS ||--o{ USERS : "defines"
    USERS ||--o{ REQUEST_BARANG : "makes"
    BARANG ||--o{ REQUEST_BARANG : "requested_in"
    BARANG ||--o{ BARANG_MASUK : "received_in"
    BARANG ||--o{ BARANG_KELUAR : "issued_in"
    BARANG ||--o{ RECIP_BARANG : "received_via"
    CUSTOMER ||--o{ BARANG_KELUAR : "receives"
```

### Relasi Antar Tabel

1. **ROLES → USERS** (One-to-Many)
   - Satu role dapat dimiliki oleh banyak user
   - Foreign Key: `users.role_id → roles.id`

2. **USERS → REQUEST_BARANG** (One-to-Many)
   - Satu user dapat membuat banyak request
   - Foreign Key: `request_barang.user_id → users.id`

3. **BARANG → REQUEST_BARANG** (One-to-Many)
   - Satu barang dapat diminta berkali-kali
   - Foreign Key: `request_barang.barang_id → barang.id`

4. **BARANG → BARANG_MASUK** (One-to-Many)
   - Satu barang dapat memiliki banyak record masuk
   - Foreign Key: `barang_masuk.barang_id → barang.id`

5. **BARANG → BARANG_KELUAR** (One-to-Many)
   - Satu barang dapat memiliki banyak record keluar
   - Foreign Key: `barang_keluar.barang_id → barang.id`

6. **BARANG → RECIP_BARANG** (One-to-Many)
   - Satu barang dapat memiliki banyak receipt
   - Foreign Key: `recip_barang.barang_id → barang.id`

7. **CUSTOMER → BARANG_KELUAR** (One-to-Many)
   - Satu customer dapat menerima banyak barang
   - Foreign Key: `barang_keluar.customer_id → customer.id`

8. **USER_STATUS → USERS** (One-to-Many)
   - Satu status dapat dimiliki oleh banyak user
   - Foreign Key: `users.status_id → user_status.id`

## 🔄 FLOWCHART SISTEM

### 1. Flowchart Login dan Autentikasi

```mermaid
flowchart TD
    A[User Akses Sistem] --> B{Login Valid?}
    B -->|Ya| C[Session Created]
    B -->|Tidak| D[Login Gagal]
    C --> E{User Role?}
    E -->|Admin| F[Dashboard Admin]
    E -->|User| G[Dashboard User]
    D --> A
    F --> H[Menu Admin]
    G --> I[Menu User]
```

### 2. Flowchart Permintaan Barang

```mermaid
flowchart TD
    A[User Login] --> B[Pilih Menu Request]
    B --> C[Pilih Barang & Jumlah]
    C --> D[Isi Keterangan]
    D --> E[Submit Request]
    E --> F[Status: PENDING]
    F --> G[Admin Review]
    G --> H{Admin Decision}
    H -->|Approve| I[Status: APPROVED]
    H -->|Reject| J[Status: REJECTED]
    I --> K[Barang Siap Keluar]
    J --> L[Request Ditolak]
```

### 3. Flowchart Penerimaan Barang

```mermaid
flowchart TD
    A[Supplier Kirim Barang] --> B[Admin Terima Barang]
    B --> C[Input Data Penerimaan]
    C --> D[Pilih Barang & Jumlah]
    D --> E[Input Supplier & No. PO]
    E --> F[Simpan ke BARANG_MASUK]
    F --> G[Update Stok Barang]
    G --> H[Stok Bertambah]
    H --> I[Data Tersimpan]
```

### 4. Flowchart Pengeluaran Barang

```mermaid
flowchart TD
    A[Admin Pilih Pengeluaran] --> B[Pilih Barang & Customer]
    B --> C[Cek Stok Tersedia]
    C --> D{Stok Cukup?}
    D -->|Ya| E[Input Jumlah & Keterangan]
    D -->|Tidak| F[Stok Tidak Cukup]
    E --> G[Simpan ke BARANG_KELUAR]
    G --> H[Update Stok Barang]
    H --> I[Stok Berkurang]
    I --> J[Data Tersimpan]
    F --> K[Transaksi Dibatalkan]
```

### 5. Flowchart Approval Request

```mermaid
flowchart TD
    A[Request Pending] --> B[Admin Review Request]
    B --> C[Lihat Detail Request]
    C --> D{Cek Kelayakan}
    D -->|Layak| E[Approve Request]
    D -->|Tidak Layak| F[Reject Request]
    E --> G[Status: APPROVED]
    F --> H[Status: REJECTED]
    G --> I[Request Dapat Diproses]
    H --> J[Request Ditolak]
```

### 6. Flowchart Manajemen Stok

```mermaid
flowchart TD
    A[Stok Barang] --> B{Operasi Stok}
    B -->|Masuk| C[Barang Masuk]
    B -->|Keluar| D[Barang Keluar]
    C --> E[Update Stok +]
    D --> F[Update Stok -]
    E --> G[Stok Bertambah]
    F --> H[Stok Berkurang]
    G --> I[Validasi Stok]
    H --> I
    I --> J{Stok Valid?}
    J -->|Ya| K[Simpan Perubahan]
    J -->|Tidak| L[Rollback Transaksi]
```

## 🏗️ ARSITEKTUR SISTEM LENGKAP

### Layer Architecture

```mermaid
graph TB
    subgraph "PRESENTATION LAYER"
        A[Login Page]
        B[Dashboard]
        C[Request Page]
        D[Admin Panel]
    end
    
    subgraph "BUSINESS LOGIC LAYER"
        E[Authentication]
        F[Session Management]
        G[Validation Logic]
        H[Stock Management]
        I[Approval Logic]
    end
    
    subgraph "DATA ACCESS LAYER"
        J[PDO Connection]
        K[Query Builder]
        L[Transaction Manager]
    end
    
    subgraph "DATABASE LAYER"
        M[MySQL Database]
        N[Tables & Indexes]
        O[Constraints]
    end
    
    A --> E
    B --> F
    C --> G
    D --> H
    E --> J
    F --> K
    G --> L
    H --> M
    I --> N
    J --> O
```

## 📋 WORKFLOW LENGKAP SISTEM

### Alur Kerja Utama

```mermaid
sequenceDiagram
    participant U as User
    participant S as System
    participant A as Admin
    participant D as Database
    
    U->>S: Login
    S->>D: Validate Credentials
    D-->>S: User Data
    S-->>U: Dashboard
    
    U->>S: Request Barang
    S->>D: Save Request
    D-->>S: Request ID
    S-->>U: Request Submitted
    
    A->>S: Review Request
    S->>D: Get Request Data
    D-->>S: Request Details
    A->>S: Approve/Reject
    S->>D: Update Status
    D-->>S: Status Updated
    
    A->>S: Process Approved Request
    S->>D: Update Stock
    D-->>S: Stock Updated
    S-->>A: Transaction Complete
```

## 🔐 SECURITY FLOW

### Keamanan Sistem

```mermaid
flowchart TD
    A[User Request] --> B[Input Validation]
    B --> C[SQL Injection Check]
    C --> D[XSS Prevention]
    D --> E[Session Validation]
    E --> F[Role Authorization]
    F --> G[Database Query]
    G --> H[Response Sanitization]
    H --> I[Output to User]
```

## 📊 STATUS FLOW DIAGRAM

### Status Request Barang

```mermaid
stateDiagram-v2
    [*] --> PENDING: User Submit Request
    PENDING --> APPROVED: Admin Approve
    PENDING --> REJECTED: Admin Reject
    APPROVED --> PROCESSED: Admin Process
    REJECTED --> [*]: End
    PROCESSED --> [*]: End
```

## 🎯 KESIMPULAN

### Fitur Utama Sistem:
1. **Manajemen User** - Login, role-based access
2. **Manajemen Barang** - CRUD operations untuk master data
3. **Request System** - Permintaan barang dengan approval workflow
4. **Stock Management** - Penerimaan dan pengeluaran barang
5. **Reporting** - Dashboard dan laporan stok

### Teknologi yang Digunakan:
- **Frontend**: HTML, CSS, JavaScript, Bootstrap
- **Backend**: PHP dengan PDO
- **Database**: MySQL
- **Server**: Apache/XAMPP

### Keamanan:
- Password hashing dengan bcrypt
- Session management
- Input validation dan sanitization
- SQL injection prevention
- XSS protection
