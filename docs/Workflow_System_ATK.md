# WORKFLOW SISTEM ATK PT INALUM

## 1. WORKFLOW PERMINTAAN BARANG

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   USER LOGIN    │    │  AJUKAN REQUEST │    │  ADMIN APPROVE  │
│                 │    │                 │    │                 │
│ 1. Login ke     │───►│ 2. Pilih barang │───►│ 3. Review       │
│    sistem       │    │    & jumlah     │    │    request      │
│                 │    │                 │    │                 │
│                 │    │ 3. Isi          │    │ 4. Setujui/     │
│                 │    │    keterangan   │    │    Tolak        │
└─────────────────┘    └─────────────────┘    └─────────────────┘
                                │                        │
                                ▼                        ▼
                       ┌─────────────────┐    ┌─────────────────┐
                       │ STATUS: PENDING │    │ STATUS: APPROVED│
                       │                 │    │    / REJECTED   │
                       │ - Menunggu      │    │                 │
                       │   persetujuan   │    │ - Request       │
                       │                 │    │   diproses      │
                       └─────────────────┘    └─────────────────┘
```

## 2. WORKFLOW PENERIMAAN BARANG

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│  SUPPLIER       │    │  ADMIN RECEIPT  │    │  UPDATE STOK    │
│                 │    │                 │    │                 │
│ 1. Kirim barang │───►│ 2. Terima      │───►│ 3. Stok         │
│    ke gudang    │    │    barang      │    │    bertambah    │
│                 │    │                 │    │                 │
│                 │    │ 3. Catat        │    │ 4. Data tersimpan│
│                 │    │    supplier    │    │    di database  │
│                 │    │    & no. PO     │    │                 │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

## 3. WORKFLOW PENGELUARAN BARANG

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│  ADMIN KELUAR   │    │  VALIDASI STOK  │    │  UPDATE STOK    │
│                 │    │                 │    │                 │
│ 1. Pilih barang │───►│ 2. Cek stok     │───►│ 3. Stok         │
│    & penerima   │    │    tersedia     │    │    berkurang    │
│                 │    │                 │    │                 │
│ 2. Isi jumlah   │    │ 3. Validasi     │    │ 4. Data tersimpan│
│    & keterangan │    │    jumlah       │    │    di database  │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

## 4. WORKFLOW APPROVAL

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│  REQUEST       │    │  ADMIN REVIEW   │    │  STATUS UPDATE  │
│  PENDING       │    │                 │    │                 │
│                 │    │ 1. Lihat detail │───►│ 1. APPROVED     │
│ - Menunggu     │───►│    request      │    │    - Request    │
│   persetujuan  │    │                 │    │      disetujui  │
│                 │    │ 2. Pertimbangkan│    │                 │
│                 │    │    kelayakan    │    │ 2. REJECTED     │
│                 │    │                 │    │    - Request    │
│                 │    │ 3. Keputusan   │    │      ditolak    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

## 5. ALUR KERJA LENGKAP SISTEM

```
┌─────────────────────────────────────────────────────────────────┐
│                    SISTEM ATK PT INALUM                        │
└─────────────────────────────────────────────────────────────────┘

┌─────────────┐    ┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│   LOGIN     │    │   REQUEST   │    │  APPROVAL   │    │ PENGELUARAN │
│             │    │             │    │             │    │             │
│ 1. User     │───►│ 2. User     │───►│ 3. Admin    │───►│ 4. Admin    │
│    login    │    │    ajukan   │    │    review   │    │    keluarkan│
│             │    │    request  │    │    & approve│    │    barang   │
└─────────────┘    └─────────────┘    └─────────────┘    └─────────────┘
       │                   │                   │                   │
       ▼                   ▼                   ▼                   ▼
┌─────────────┐    ┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│  SESSION    │    │  DATABASE   │    │  DATABASE   │    │  DATABASE   │
│  MANAGEMENT │    │  REQUEST    │    │  STATUS     │    │  STOCK      │
│             │    │  TABLE      │    │  UPDATE     │    │  UPDATE     │
└─────────────┘    └─────────────┘    └─────────────┘    └─────────────┘
```

## 6. MENU NAVIGASI SISTEM

```
┌─────────────────────────────────────────────────────────────────┐
│                        DASHBOARD                               │
└─────────────────────────────────────────────────────────────────┘
                                │
        ┌───────────────────────┼───────────────────────┐
        │                       │                       │
        ▼                       ▼                       ▼
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│   REQUEST   │    │   RECEIPT   │    │ PENGELUARAN │
│             │    │             │    │             │
│ - Ajukan    │    │ - Approval  │    │ - Keluarkan│
│   permintaan│    │   request   │    │   barang    │
│             │    │ - Terima    │    │             │
│             │    │   barang    │    │             │
└─────────────┘    └─────────────┘    └─────────────┘
        │                       │                       │
        ▼                       ▼                       ▼
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│   MASTER   │    │   MASTER    │    │   MASTER   │
│   DATA     │    │   DATA      │    │   DATA     │
│            │    │             │    │            │
│ - Barang   │    │ - Barang    │    │ - Barang   │
│ - User     │    │ - Customer  │    │ - Customer │
│ - Customer │    │ - Stok      │    │ - Stok     │
└─────────────┘    └─────────────┘    └─────────────┘
```

## 7. STATUS FLOW

```
REQUEST STATUS FLOW:
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│   PENDING   │───►│  APPROVED   │    │  REJECTED   │
│             │    │             │    │             │
│ - Menunggu  │    │ - Disetujui │    │ - Ditolak   │
│   approval  │    │ - Bisa      │    │ - Tidak     │
│             │    │   diproses  │    │   diproses  │
└─────────────┘    └─────────────┘    └─────────────┘
```

## 8. DATABASE TRANSACTIONS

```
STOCK MANAGEMENT:
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│ BARANG_MASUK│    │    BARANG    │    │BARANG_KELUAR│
│             │    │             │    │             │
│ + Stok      │───►│  STOK +/-   │◄───│ - Stok      │
│             │    │             │    │             │
│ - Supplier  │    │ - Real-time │    │ - Customer  │
│ - No. PO    │    │ - Validation│    │ - Keterangan│
└─────────────┘    └─────────────┘    └─────────────┘
```

## 9. SECURITY & VALIDATION

```
VALIDATION LAYERS:
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│  CLIENT     │    │   SERVER    │    │  DATABASE   │
│  SIDE       │    │   SIDE      │    │   SIDE      │
│             │    │             │    │             │
│ - JavaScript│    │ - PHP       │    │ - Constraints│
│ - Form      │    │ - Validation│    │ - Foreign    │
│   validation│    │ - Sanitize  │    │   Keys      │
│             │    │ - Security  │    │ - Triggers   │
└─────────────┘    └─────────────┘    └─────────────┘
```
