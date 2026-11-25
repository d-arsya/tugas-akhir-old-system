# Pondok Roja — Portal Santri (`santri.pondokroja.com`)

Portal mandiri (self-service) bagi santri aktif Pondok Roja untuk melihat tagihan pendidikan/SPP, memantau riwayat pembayaran, mengelola mutasi saldo E-Wallet, serta melakukan pembayaran belanja digital ke merchant pondok melalui pemindaian QR Code.

---

## 🏛️ Peran dalam Ekosistem Shared-Database

Aplikasi `santri.pondokroja.com` berjalan sebagai konsumen utama data santri yang dikelola pada MySQL bersama (`roja` prefix `tbr_`).

- **Hak Akses Data**:
  - **Read & Write**: Mengelola profil dan kata sandi akun santri (`students`, `student_password_resets`), membuat permintaan transaksi E-Wallet (`ewallet_transactions`), dan mengonfirmasi pembayaran dengan PIN.
  - **Read-Only**: Membaca tagihan SPP (`student_invoices`, `student_invoice_transactions`), riwayat bayar (`student_transactions`), serta data kelas (`student_grades`).
- **Shared Storage Mount**: Folder penyimpanan Admin Panel di-mount ke path yang didefinisikan pada `ADMIN_UPLOAD_PATH` (`/var/www/roja-apps/admin.local/storage/app/public`) agar santri dapat mengunduh atau melihat berkas resmi yang diterbitkan oleh pesantren.

---

## 🚀 Fitur & Alur Kerja Utama

1. **Informasi Tagihan & Riwayat Pembayaran SPP (`StudentInvoice`, `HistoryPaymentController`)**
   - Menampilkan daftar tagihan rutin/insidentil santri beserta status pelunasan dan riwayat pembayaran resmi.
2. **Dompet Digital / E-Wallet (`EwalletController`, `EwalletTransactionHistoryController`)**
   - Pemantauan saldo real-time akun santri (`tbr_ewallets`).
   - Riwayat lengkap mutasi masuk (top-up) dan mutasi keluar (belanja/transfer).
3. **Pembayaran Digital via QR Code Merchant (`EwalletController`)**
   - Santri memulai transaksi belanja dengan memindai atau membuat sesi pemindaian QR Code yang akan dibaca oleh perangkat Merchant.
   - Otorisasi transaksi diamankan menggunakan PIN khusus E-Wallet santri.

---

## 🛠️ Stack Teknologi & Dependensi

- **Framework**: Laravel 8.x (PHP 8.2 compatible)
- **Runtime & Web Server**: FrankenPHP (`dunglas/frankenphp:php8.2`) di dalam Docker Container `roja-santri`
- **Database**: MySQL (Database: `roja`, Prefix: `tbr_`)
- **Key Packages**:
  - `laravel/sanctum` (^2.11) — API Token & Authenticated Session
  - `yajra/laravel-datatables-oracle` (~9.0) — Server-side DataTables

---

## 💻 Pengembangan Lokal (Local Development)

### Domain & Port
- **URL Lokal**: `https://santri.local` (di-proxy oleh Caddy Host ke port `8004`)
- **Container Name**: `roja-santri`

### Perintah Penting (melalui Docker CLI)
```bash
# Clear cache & config
docker exec -it roja-santri php artisan optimize:clear

# Menjalankan queue worker
docker exec -it roja-santri php artisan queue:work
```

