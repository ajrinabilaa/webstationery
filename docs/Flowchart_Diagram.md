# Flowchart Diagram - Sistem Webstationery PT INALUM

## 1. Flowchart Login dan Autentikasi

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

## 2. Flowchart Permintaan Barang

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

## 3. Flowchart Penerimaan Barang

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

## 4. Flowchart Pengeluaran Barang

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

## 5. Flowchart Approval Request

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

## 6. Flowchart Manajemen Stok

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

## 7. Arsitektur Sistem Lengkap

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

## 8. Workflow Lengkap Sistem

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

## 9. Status Flow Diagram

```mermaid
stateDiagram-v2
    [*] --> PENDING: User Submit Request
    PENDING --> APPROVED: Admin Approve
    PENDING --> REJECTED: Admin Reject
    APPROVED --> PROCESSED: Admin Process
    REJECTED --> [*]: End
    PROCESSED --> [*]: End
```

## 10. Security Flow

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
