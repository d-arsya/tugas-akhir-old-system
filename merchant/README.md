# Pondok Roja — Portal Mitra / Merchant (`merchant.pondokroja.com`)

Portal khusus bagi para mitra pesantren (pedagang kantin, koperasi, atau penyedia jasa di lingkungan Pondok Roja) untuk menerima pembayaran dari santri berbasis E-Wallet secara cepat melalui pemindaian QR Code.

---

## 🏛️ Peran dalam Ekosistem Shared-Database

Aplikasi `merchant.pondokroja.com` terhubung ke database tunggal ekosistem Pondok Roja (`roja` dengan prefix tabel `tbr_`).

- **Hak Akses Data**:
  - **Read & Write**: Mengelola data profil merchant sendiri (`merchants`), saldo E-Wallet merchant (`ewallets`), serta mencatat transaksi E-Wallet (`ewallet_transactions`, `ewallet_transaction_items`, `ewallet_transaction_details`).
  - **Read-Only**: Mengakses identitas pembeli/santri (`students`, `student_grades`) untuk kepastian validasi PIN dan pelaporan penjualan.
- **Konfigurasi Prefix Kritis**: Pastikan `.env` memiliki konfigurasi `DB_TABLE_PREFIX=tbr_` agar model Eloquent dapat berinteraksi dengan tabel yang sama dengan Admin, Santri, dan PSB.

---

## 🚀 Fitur & Alur Transaksi Utama

1. **Pemindaian QR Code Santri (`QRCodeController`)**
   - Merchant memindai QR Code dinamis yang digenerate dari portal Santri (berisi ID `EwalletTransaction` dengan status awal `process`).
2. **Pencatatan Item Belanja (`TransactionController::store`)**
   - Merchant memasukkan rincian harga dan item barang yang dibeli oleh santri, dicatat pada tabel `ewallet_transaction_items`.
3. **Validasi PIN & Eksekusi Pembayaran (`TransactionController::validatePin`)**
   - Santri memasukkan PIN otorisasi transaksi secara langsung pada perangkat merchant.
   - Sistem memvalidasi PIN dan kecukupan saldo E-Wallet santri, mengubah status transaksi menjadi `valid`, memotong saldo santri, dan menambah saldo E-Wallet merchant dalam satu alur transaksional.
4. **Manajemen Saldo & Penarikan (`EwalletController`)**
   - Merchant dapat memantau akumulasi saldo penerimaan harian serta mengajukan penarikan dana (withdraw/settlement) yang akan diproses oleh Bendahara di Admin Panel.

---

## 🛠️ Stack Teknologi & Perbedaan Versi

> [!WARNING]
> **Perbedaan Versi Laravel**: Berbeda dengan 3 aplikasi lain di ekosistem Pondok Roja yang berjalan pada Laravel 8.x, portal Merchant ini dibangun menggunakan **Laravel 10.x**.

- **Framework**: Laravel 10.x (PHP 8.2 compatible)
- **Runtime & Web Server**: FrankenPHP (`dunglas/frankenphp:php8.2`) di dalam Docker Container `roja-merchant`
- **Database**: MySQL (Database: `roja`, Prefix: `tbr_`)
- **Key Packages**:
  - `laravel/sanctum` (^3.2) — API Token & Session Authentication
  - `yajra/laravel-datatables` (10.0) — Server-side DataTables untuk Laravel 10

---

## 💻 Pengembangan Lokal (Local Development)

### Domain & Port
- **URL Lokal**: `https://merchant.local` (di-proxy oleh Caddy Host ke port `8002`)
- **Container Name**: `roja-merchant`

### Perintah Penting (melalui Docker CLI)
```bash
# Clear cache & config
docker exec -it roja-merchant php artisan optimize:clear

# Menjalankan queue worker
docker exec -it roja-merchant php artisan queue:work
```

