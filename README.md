# Toko Dashboard

Dashboard manajemen toko berbasis PHP untuk monitoring transaksi, produk, dan laporan penjualan.

**Nama:** Muhammad Yusuf Abdul Kamal  
**NIM:** 202461316062  
**Jurusan:** Bisnis Digital

---

## Deskripsi

Aplikasi web dashboard untuk mengelola dan memonitor aktivitas toko. Dibangun dengan arsitektur yang clean dan scalable, siap untuk deployment di Nginx.

### Fitur Utama

- Dashboard dengan statistik real-time (revenue, orders, AOV, new customers)
- Manajemen dan daftar produk
- Daftar transaksi dengan filter status
- Laporan penjualan dan top products
- Export data ke CSV
- Responsive design

---

## Struktur Direktori

```
toko-dashboard/
├── public/                 # Document root (untuk Nginx)
│   ├── index.php          # Entry point aplikasi
│   ├── export.php         # Handler export CSV
│   └── assets/
│       ├── css/
│       │   └── style.css  # Stylesheet utama
│       └── js/
│           └── app.js     # JavaScript aplikasi
├── app/
│   └── Helpers/
│       └── functions.php  # Helper functions
├── views/
│   ├── layouts/
│   │   └── main.php       # Base template
│   ├── partials/
│   │   ├── header.php
│   │   ├── sidebar.php
│   │   └── footer.php
│   └── pages/
│       ├── dashboard.php
│       ├── products.php
│       ├── transactions.php
│       └── reports.php
├── config/
│   └── app.php            # Konfigurasi aplikasi
├── data/
│   └── dummy.php          # Data generator
├── storage/
│   └── exports/           # Direktori hasil export
└── nginx.conf.example     # Contoh konfigurasi Nginx
```

---

## Teknologi

- PHP 8.x
- Bootstrap 5.3
- Bootstrap Icons
- Nginx (production)

---

## Instalasi

### Development (PHP Built-in Server)

```bash
cd toko-dashboard
php -S localhost:8000 -t public
```

Akses di browser: `http://localhost:8000`

#### Kenapa Tidak Perlu htdocs/XAMPP untuk Development?

PHP sudah menyediakan built-in web server sejak versi 5.4. Untuk keperluan development, cukup jalankan perintah `php -S` di direktori project tanpa perlu menginstall XAMPP atau meletakkan file di folder `htdocs`.

Keuntungan menggunakan PHP built-in server:

1. **Praktis** - Tidak perlu install software tambahan, cukup PHP saja
2. **Portable** - Project bisa diletakkan di mana saja, tidak terikat lokasi htdocs
3. **Isolated** - Setiap project bisa jalan di port berbeda tanpa konflik
4. **Ringan** - Tidak perlu menjalankan Apache/MySQL jika tidak dibutuhkan

Contoh menjalankan di port berbeda:
```bash
php -S localhost:8080 -t public    # Project A
php -S localhost:8081 -t public    # Project B
```

### Production (Nginx)

#### Kenapa Nginx, Bukan XAMPP/Apache?

XAMPP adalah paket development yang berisi Apache, MySQL, dan PHP. Cocok untuk belajar, tapi tidak ideal untuk production karena:

| Aspek | XAMPP/Apache | Nginx |
|-------|--------------|-------|
| Arsitektur | Process-based (1 request = 1 process) | Event-driven (async, non-blocking) |
| Memory | Boros memory saat traffic tinggi | Hemat memory, bisa handle ribuan koneksi |
| Static files | Diproses oleh PHP | Langsung serve tanpa PHP |
| Konfigurasi | .htaccess tersebar di banyak folder | Satu file terpusat, lebih mudah di-maintain |
| Performa | Cukup untuk development | Optimal untuk production |
| Penggunaan | Local development | VPS, cloud server, production |

Nginx lebih cocok untuk production karena:
- Performa tinggi dengan resource minimal
- Reverse proxy dan load balancing built-in
- Konfigurasi terpusat dan mudah di-version control
- Standar industri untuk deployment aplikasi web modern

#### Instalasi Nginx

1. Copy file konfigurasi Nginx:
```bash
sudo cp nginx.conf.example /etc/nginx/sites-available/toko-dashboard
```

2. Edit konfigurasi sesuai kebutuhan:
```bash
sudo nano /etc/nginx/sites-available/toko-dashboard
```

3. Aktifkan site:
```bash
sudo ln -s /etc/nginx/sites-available/toko-dashboard /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## Konfigurasi

Edit file `config/app.php` untuk mengubah pengaturan aplikasi:

```php
define('APP_NAME', 'Toko Dashboard');
define('BASE_URL', '/');
date_default_timezone_set('Asia/Jakarta');
```

---

## Struktur Data

### Products
```php
[
    'id' => 1,
    'name' => 'Kopi Susu 250ml',
    'sku' => 'SKU-001'
]
```

### Orders
```php
[
    'id' => 1000,
    'date' => DateTimeImmutable,
    'date_iso' => '2026-01-15',
    'customer' => 'Andi',
    'status' => 'PAID',        // PAID, PENDING, CANCELLED
    'total' => 45000.0,
    'items' => [...],
    'is_new_customer' => true,
    'channel' => 'WhatsApp'    // Marketplace, Instagram, Website, WhatsApp
]
```

---

## Helper Functions

| Function | Deskripsi |
|----------|-----------|
| `generate_data()` | Generate dummy data dengan seed konsisten |
| `filter_orders()` | Filter orders berdasarkan date range |
| `compute_kpi()` | Hitung KPI (revenue, orders, AOV, new customers) |
| `daily_series()` | Data series harian untuk chart |
| `top_products()` | Produk terlaris berdasarkan revenue |
| `recent_orders()` | Orders terbaru (sorted desc) |
| `rupiah()` | Format angka ke Rupiah |
| `tanggal()` | Format tanggal Indonesia |
| `e()` | Escape HTML output |

---

## Halaman

| Route | Deskripsi |
|-------|-----------|
| `?page=dashboard` | Dashboard utama dengan statistik |
| `?page=products` | Daftar produk |
| `?page=transactions` | Daftar transaksi dengan filter |
| `?page=reports` | Laporan penjualan |
| `export.php?type=products` | Export produk ke CSV |
| `export.php?type=transactions` | Export transaksi ke CSV |
