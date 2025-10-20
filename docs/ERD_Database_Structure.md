# ERD (Entity Relationship Diagram) - Sistem ATK PT INALUM

## Database Structure

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│     ROLES       │    │      USERS      │    │     BARANG      │
├─────────────────┤    ├─────────────────┤    ├─────────────────┤
│ id (PK)         │◄───┤ id (PK)         │    │ id (PK)         │
│ name            │    │ email           │    │ nama            │
└─────────────────┘    │ password        │    │ harga           │
                       │ role_id (FK)    │    │ stok            │
                       │ created_at      │    └─────────────────┘
                       └─────────────────┘             │
                                                       │
┌─────────────────┐    ┌─────────────────┐         │
│   CUSTOMER       │    │ REQUEST_BARANG │         │
├─────────────────┤    ├─────────────────┤         │
│ id (PK)         │    │ id (PK)         │         │
│ nama            │    │ user_id (FK)    │◄────────┘
│ telp            │    │ barang_id (FK)  │
└─────────────────┘    │ qty             │
                       │ keterangan      │
                       │ status          │
                       │ created_at      │
                       └─────────────────┘
                                │
┌─────────────────┐    ┌─────────────────┐         │
│ BARANG_MASUK    │    │ BARANG_KELUAR   │         │
├─────────────────┤    ├─────────────────┤         │
│ id (PK)         │    │ id (PK)         │         │
│ barang_id (FK)  │    │ barang_id (FK)  │◄────────┘
│ qty             │    │ qty             │
│ created_at      │    │ customer_id (FK)│
└─────────────────┘    │ keterangan      │
                       │ created_at      │
                       └─────────────────┘
                                │
┌─────────────────┐             │
│ RECIP_BARANG    │             │
├─────────────────┤             │
│ id (PK)         │             │
│ barang_id (FK)  │◄────────────┘
│ qty             │
│ supplier        │
│ no_po           │
│ keterangan      │
│ created_at      │
└─────────────────┘
```

## Relationships

1. **USERS** → **ROLES** (Many-to-One)
   - One role can have many users
   - Foreign Key: users.role_id → roles.id

2. **USERS** → **REQUEST_BARANG** (One-to-Many)
   - One user can make many requests
   - Foreign Key: request_barang.user_id → users.id

3. **BARANG** → **REQUEST_BARANG** (One-to-Many)
   - One barang can be requested many times
   - Foreign Key: request_barang.barang_id → barang.id

4. **BARANG** → **BARANG_MASUK** (One-to-Many)
   - One barang can have many incoming records
   - Foreign Key: barang_masuk.barang_id → barang.id

5. **BARANG** → **BARANG_KELUAR** (One-to-Many)
   - One barang can have many outgoing records
   - Foreign Key: barang_keluar.barang_id → barang.id

6. **BARANG** → **RECIP_BARANG** (One-to-Many)
   - One barang can have many receipt records
   - Foreign Key: recip_barang.barang_id → barang.id

7. **CUSTOMER** → **BARANG_KELUAR** (One-to-Many)
   - One customer can receive many outgoing items
   - Foreign Key: barang_keluar.customer_id → customer.id

## Key Tables Description

### Core Tables
- **ROLES**: User roles (admin, user)
- **USERS**: System users with authentication
- **BARANG**: Master data of items/stationery
- **CUSTOMER**: People who receive items

### Transaction Tables
- **REQUEST_BARANG**: User requests for items
- **BARANG_MASUK**: Items coming into warehouse
- **BARANG_KELUAR**: Items going out of warehouse
- **RECIP_BARANG**: Receipt from suppliers

### Status Values
- **REQUEST_BARANG.status**: 'pending', 'approved', 'rejected'
- **ROLES.name**: 'admin', 'user'
