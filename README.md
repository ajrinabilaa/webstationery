# WebStationery - Sistem Manajemen Stok Alat Tulis

Sistem manajemen stok sederhana untuk alat tulis dengan fitur request, penerimaan, pengeluaran, dan monitoring stok.

## Fitur Utama

### 1. **Dashboard**
- Statistik total barang, stok, users, dan customer
- Menu navigasi ke semua fitur
- Tampilan modern dengan Bootstrap 5

### 2. **Request Barang**
- User dapat membuat request barang
- Admin dapat approve/reject request
- Status tracking (pending, approved, rejected)

### 3. **Recip (Penerimaan dari Supplier)**
- Penerimaan barang dari supplier
- Tracking supplier dan nomor PO
- Otomatis update stok

### 4. **Penerimaan Barang**
- Penerimaan barang masuk ke gudang
- Update stok otomatis
- History penerimaan

### 5. **Pengeluaran Barang**
- Pengeluaran barang dari gudang
- Validasi stok tersedia
- Tracking customer
- Update stok otomatis

### 6. **Kelola Stok**
- Monitoring stok real-time
- Alert stok rendah
- Edit stok manual
- Statistik nilai stok

### 7. **Manajemen Data**
- Kelola barang
- Kelola customer
- Kelola user

## Instalasi

1. **Setup Database**
   ```sql
   -- Import file webstationery.sql ke MySQL
   mysql -u root -p < webstationery.sql
   ```

2. **Konfigurasi Database**
   - Edit file `config/db.php` sesuai setting database Anda

3. **Akses Sistem**
   - Buka browser ke `http://localhost/webstationery`
   - Login dengan:
     - Email: `admin@example.com`
     - Password: `admin123`

## Struktur Database

### Tabel Utama
- `users` - Data user sistem
- `roles` - Role user (admin, user)
- `barang` - Data barang
- `customer` - Data customer
- `barang_masuk` - History barang masuk
- `barang_keluar` - History barang keluar
- `request_barang` - Request barang dari user
- `recip_barang` - Penerimaan dari supplier

### Relasi
- User memiliki role
- Barang masuk/keluar terkait dengan barang
- Request terkait dengan user dan barang
- Recip terkait dengan barang

## Fitur Keamanan

- Session management
- Password hashing
- Input validation
- SQL injection protection dengan PDO

## Teknologi

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: Bootstrap 5, Font Awesome
- **Server**: Apache/Nginx

## Struktur File

```
webstationery/
├── admin/                 # Halaman admin
│   ├── dashboard.php     # Dashboard utama
│   ├── request.php      # Kelola request
│   ├── recip.php        # Kelola recip
│   ├── penerimaan.php   # Kelola penerimaan
│   ├── pengeluaran.php  # Kelola pengeluaran
│   ├── stok.php         # Kelola stok
│   ├── barang.php       # Kelola barang
│   ├── customer.php     # Kelola customer
│   ├── user.php         # Kelola user
│   ├── header.php       # Header template
│   └── footer.php       # Footer template
├── login/               # Halaman login
│   ├── index.php       # Form login
│   └── process.php     # Proses login/logout
├── config/
│   └── db.php          # Konfigurasi database
├── index.php           # Redirect ke login
└── webstationery.sql   # Database schema
```

## Cara Penggunaan

1. **Login** ke sistem dengan kredensial admin
2. **Dashboard** - Lihat statistik dan akses menu
3. **Request** - Kelola permintaan barang dari user
4. **Recip** - Kelola penerimaan dari supplier
5. **Penerimaan** - Kelola barang masuk ke gudang
6. **Pengeluaran** - Kelola barang keluar dari gudang
7. **Stok** - Monitor dan kelola stok barang

## Kontribusi

Sistem ini dibuat untuk keperluan pembelajaran dan dapat dikembangkan lebih lanjut sesuai kebutuhan.

## Lisensi

Open source - bebas digunakan dan dimodifikasi.
