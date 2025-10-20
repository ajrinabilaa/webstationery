# Arsitektur Sistem WebStationery - Komprehensif

## 🏗️ **ARSITEKTUR SISTEM LENGKAP**

### **1. LAYER ARCHITECTURE**

```
┌─────────────────────────────────────────────────────────────────┐
│                        PRESENTATION LAYER                       │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │   ADMIN     │  │    USER     │  │   LOGIN     │  │   DASHBOARD │ │
│  │  INTERFACE  │  │ INTERFACE   │  │   PAGE      │  │   MODULE    │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                        BUSINESS LOGIC LAYER                     │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │   REQUEST   │  │ INVENTORY    │  │   USER      │  │   REPORTING │ │
│  │  MANAGER    │  │  MANAGER     │  │  MANAGER    │  │   MANAGER   │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │  AUTHENTIC. │  │  AUTHORIZ.  │  │  VALIDATION │  │   SECURITY  │ │
│  │  MANAGER    │  │  MANAGER    │  │  MANAGER    │  │   MANAGER   │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                        DATA ACCESS LAYER                        │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │   DATABASE  │  │   SESSION    │  │   CACHE     │  │   LOGGING   │ │
│  │  CONNECTOR  │  │  MANAGER    │  │  MANAGER    │  │   MANAGER   │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                        DATABASE LAYER                           │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │   MYSQL     │  │   TABLES    │  │   INDEXES   │  │   TRIGGERS  │ │
│  │  DATABASE   │  │   & VIEWS   │  │   & KEYS    │  │   & PROCS   │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
└─────────────────────────────────────────────────────────────────┘
```

### **2. COMPONENT DIAGRAM**

```mermaid
graph TB
    subgraph "Frontend Layer"
        A[Admin Dashboard]
        B[User Dashboard]
        C[Login Interface]
        D[Responsive UI]
    end
    
    subgraph "Application Layer"
        E[Request Controller]
        F[Inventory Controller]
        G[User Controller]
        H[Auth Controller]
    end
    
    subgraph "Business Logic"
        I[Request Service]
        J[Inventory Service]
        K[User Service]
        L[Auth Service]
    end
    
    subgraph "Data Layer"
        M[Database Connection]
        N[Session Management]
        O[File Storage]
    end
    
    subgraph "Database"
        P[MySQL Database]
        Q[Tables & Relations]
        R[Stored Procedures]
    end
    
    A --> E
    B --> E
    C --> H
    D --> E
    
    E --> I
    F --> J
    G --> K
    H --> L
    
    I --> M
    J --> M
    K --> M
    L --> N
    
    M --> P
    N --> P
    O --> P
    
    P --> Q
    Q --> R
```

## 🔄 **SYSTEM WORKFLOW ARCHITECTURE**

### **Request Processing Flow**

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   USER REQUEST  │───►│  VALIDATION     │───►│  BUSINESS LOGIC │
│                 │    │  LAYER          │    │  LAYER          │
└─────────────────┘    └─────────────────┘    └─────────────────┘
                                │                        │
                                ▼                        ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   ERROR         │    │  DATA ACCESS     │    │  DATABASE       │
│   HANDLING      │◄───│  LAYER          │───►│  LAYER          │
└─────────────────┘    └─────────────────┘    └─────────────────┘
                                │                        │
                                ▼                        ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   RESPONSE      │◄───│  DATA           │◄───│  TRANSACTION    │
│   GENERATION    │    │  PROCESSING     │    │  MANAGEMENT     │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

### **Security Architecture**

```
┌─────────────────────────────────────────────────────────────────┐
│                        SECURITY LAYERS                          │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │   INPUT     │  │   SESSION   │  │   DATABASE  │  │   OUTPUT    │ │
│  │ VALIDATION  │  │  SECURITY   │  │  SECURITY   │  │  SECURITY   │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │   CSRF      │  │   XSS       │  │   SQL       │  │   AUTHENT.  │ │
│  │ PROTECTION  │  │ PROTECTION  │  │ INJECTION   │  │   & AUTH.   │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
└─────────────────────────────────────────────────────────────────┘
```

## 📊 **DATABASE ARCHITECTURE**

### **Table Relationships**

```mermaid
erDiagram
    ROLES ||--o{ USERS : "defines"
    USER_STATUS ||--o{ USERS : "status"
    USERS ||--o{ REQUEST_BARANG : "creates"
    USERS ||--o{ BARANG_MASUK : "records"
    USERS ||--o{ BARANG_KELUAR : "records"
    USERS ||--o{ RECIP_BARANG : "records"
    BARANG ||--o{ REQUEST_BARANG : "requested"
    BARANG ||--o{ BARANG_MASUK : "received"
    BARANG ||--o{ BARANG_KELUAR : "issued"
    BARANG ||--o{ RECIP_BARANG : "received"
    CUSTOMER ||--o{ BARANG_KELUAR : "receives"
```

### **Index Strategy**

```sql
-- Primary Indexes
CREATE UNIQUE INDEX idx_users_email ON users(email);
CREATE INDEX idx_barang_nama ON barang(nama);
CREATE INDEX idx_request_status ON request_barang(status);
CREATE INDEX idx_request_created ON request_barang(created_at);

-- Composite Indexes
CREATE INDEX idx_request_user_status ON request_barang(user_id, status);
CREATE INDEX idx_request_barang_status ON request_barang(barang_id, status);
CREATE INDEX idx_masuk_barang_date ON barang_masuk(barang_id, created_at);
CREATE INDEX idx_keluar_barang_date ON barang_keluar(barang_id, created_at);

-- Foreign Key Indexes
CREATE INDEX idx_users_role ON users(role_id);
CREATE INDEX idx_users_status ON users(status_id);
CREATE INDEX idx_request_user ON request_barang(user_id);
CREATE INDEX idx_request_barang ON request_barang(barang_id);
CREATE INDEX idx_masuk_barang ON barang_masuk(barang_id);
CREATE INDEX idx_keluar_barang ON barang_keluar(barang_id);
CREATE INDEX idx_keluar_customer ON barang_keluar(customer_id);
```

## 🔧 **TECHNICAL SPECIFICATIONS**

### **Technology Stack**

```
┌─────────────────────────────────────────────────────────────────┐
│                        TECHNOLOGY STACK                         │
├─────────────────────────────────────────────────────────────────┤
│  Frontend:     │  HTML5, CSS3, JavaScript, Bootstrap 5         │
│  Backend:      │  PHP 8.0+, MySQL 8.0+                         │
│  Framework:    │  Vanilla PHP (Custom MVC)                     │
│  Database:     │  MySQL with InnoDB Engine                      │
│  Server:       │  Apache/Nginx with PHP-FPM                     │
│  Security:     │  PDO, Prepared Statements, Password Hashing    │
│  UI/UX:        │  Font Awesome, Custom CSS, Responsive Design   │
└─────────────────────────────────────────────────────────────────┘
```

### **File Structure**

```
webstationery/
├── admin/                          # Admin Panel
│   ├── dashboard.php              # Admin Dashboard
│   ├── header.php                 # Admin Header & Sidebar
│   ├── footer.php                 # Admin Footer
│   ├── logout.php                 # Logout Handler
│   ├── barang.php                 # Master Data Barang
│   ├── user.php                   # Master Data User
│   ├── customer.php               # Master Data Customer
│   ├── request.php                # Request Management
│   ├── recip.php                  # Receipt & Approval
│   ├── penerimaan.php             # Penerimaan Barang
│   ├── pengeluaran.php            # Pengeluaran Barang
│   ├── stok.php                   # Stok Management
│   ├── pembelian.php              # Pembelian History
│   └── api/                       # API Endpoints
│       └── sync_simhc.php         # Sync API
├── login/                          # Authentication
│   ├── index.php                  # Login Page
│   └── process.php                # Login Processor
├── config/                         # Configuration
│   └── db.php                     # Database Configuration
├── docs/                          # Documentation
│   ├── ERD_Complete_System.md     # ERD Documentation
│   ├── Workflow_Complete_System.md # Workflow Documentation
│   └── System_Architecture_Complete.md # Architecture Docs
├── images/                        # Static Assets
│   └── warehouse-bg.jpg           # Background Images
├── dashboard_user_modern.php       # User Dashboard
├── dashboard_user_fixed.php       # Alternative User Dashboard
├── user_request.php               # User Request Interface
├── index.php                      # Landing Page
└── logout.php                     # Global Logout
```

## 🔐 **SECURITY ARCHITECTURE**

### **Authentication Flow**

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   USER INPUT    │───►│  INPUT          │───►│  DATABASE       │
│   CREDENTIALS   │    │  VALIDATION     │    │  VERIFICATION   │
└─────────────────┘    └─────────────────┘    └─────────────────┘
                                │                        │
                                ▼                        ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   ERROR         │    │  SESSION        │    │  ROLE           │
│   HANDLING      │◄───│  CREATION       │◄───│  ASSIGNMENT      │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

### **Authorization Matrix**

| Role | Dashboard | Request | Receipt | Penerimaan | Pengeluaran | Stok | Data | User |
|------|-----------|---------|---------|------------|-------------|------|------|------|
| Admin | ✅ Full | ✅ Full | ✅ Full | ✅ Full | ✅ Full | ✅ Full | ✅ Full | ✅ Full |
| User | ✅ Limited | ✅ Create | ❌ No | ❌ No | ❌ No | ❌ No | ❌ No | ❌ No |

## 📈 **PERFORMANCE OPTIMIZATION**

### **Database Optimization**

```sql
-- Query Optimization
SELECT b.nama, b.stok, 
       COALESCE(SUM(bm.qty), 0) as total_masuk,
       COALESCE(SUM(bk.qty), 0) as total_keluar
FROM barang b
LEFT JOIN barang_masuk bm ON b.id = bm.barang_id
LEFT JOIN barang_keluar bk ON b.id = bk.barang_id
WHERE b.stok < 10
GROUP BY b.id, b.nama, b.stok;

-- Index Optimization
CREATE INDEX idx_barang_stok ON barang(stok);
CREATE INDEX idx_masuk_date ON barang_masuk(created_at);
CREATE INDEX idx_keluar_date ON barang_keluar(created_at);
```

### **Caching Strategy**

```
┌─────────────────────────────────────────────────────────────────┐
│                        CACHING LAYERS                          │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │   BROWSER   │  │   SERVER    │  │   DATABASE  │  │   SESSION   │ │
│  │   CACHE     │  │   CACHE     │  │   CACHE     │  │   CACHE     │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
└─────────────────────────────────────────────────────────────────┘
```

## 🚀 **DEPLOYMENT ARCHITECTURE**

### **Production Environment**

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   LOAD          │    │   WEB           │    │   DATABASE      │
│   BALANCER      │───►│   SERVER        │───►│   SERVER        │
│   (Nginx)       │    │   (Apache)      │    │   (MySQL)       │
└─────────────────┘    └─────────────────┘    └─────────────────┘
                                │
                                ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   FILE          │    │   BACKUP        │    │   MONITORING    │
│   STORAGE       │    │   SYSTEM         │    │   SYSTEM        │
│   (NFS)         │    │   (Automated)    │    │   (Logs)        │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

Sistem WebStationery dirancang dengan arsitektur yang scalable, secure, dan maintainable, memastikan performa optimal dan keamanan data yang tinggi.
