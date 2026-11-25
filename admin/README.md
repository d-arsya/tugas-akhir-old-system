# Pondok Roja — Admin Panel (`admin.pondokroja.com`)

Panel Administrasi Utama dan **Source of Truth** untuk ekosistem aplikasi Pondok Roja. Aplikasi ini mengelola seluruh data santri, calon santri baru (PSB), keuangan/tagihan SPP, merchant mitra pesantren, dan transaksi E-Wallet.

---

## 🏛️ Peran dalam Ekosistem Shared-Database

Aplikasi `admin.pondokroja.com` adalah **satu-satunya aplikasi yang memiliki otoritas skema database** (menjalankan Migrations) pada database MySQL bersama (`roja` dengan prefix tabel `tbr_`).

- **Database Authority**: Seluruh file migrasi berada di `database/migrations/`. Aplikasi lain (`merchant`, `psb`, `santri`) hanya mengonsumsi atau berinteraksi dengan tabel yang dikelola oleh Admin Panel.
- **Shared Storage**: Folder `storage/app/public` pada aplikasi ini di-mount ke container `psb` dan `santri` agar berkas/dokumen yang diunggah atau digenerate oleh Admin dapat diakses secara sinkron oleh aplikasi lain.

---

## 🚀 Fitur & Modul Utama

1. **Manajemen Santri & Akademik (`StudentController`, `StudentGradeController`)**
   - Pengelolaan data induk santri, mutasi kelas/grade, jenjang pendidikan (`Level`), dan tahun ajaran (`AcademicYear`).
   - Ekspor & Impor data santri menggunakan format Excel (`maatwebsite/excel`).
2. **Penerimaan Santri Baru (`RegistrantController`)**
   - Verifikasi dan persetujuan (approval/rejection) data calon santri yang mendaftar dari portal `psb.pondokroja.com`.
   - Pengembalian data tidak valid kepada pendaftar untuk direvisi.
3. **Keuangan & Tagihan SPP (`StudentInvoiceController`, `StudentCapabilityController`)**
   - Penentuan kategori biaya/kemampuan finansial santri (`StudentCapability`).
   - Pembuatan tagihan rutin/insidentil serta pencatatan riwayat pembayaran SPP.
   - Pengecekan otomatis jatuh tempo tagihan via scheduler (`invoice:duedate`).
4. **Manajemen E-Wallet Pesantren (`EwalletController`)**
   - Top-up saldo E-Wallet santri & monitoring mutasi transaksi polymorphic (`EwalletTransaction`).
   - Verifikasi bukti transfer bank untuk penambahan saldo E-Wallet.
   - Pembuatan QR Code (`simplesoftwareio/simple-qrcode`).
5. **Manajemen Merchant (`MerchantController`)**
   - Pendataan mitra/merchant pesantren, pemantauan saldo E-Wallet merchant, dan riwayat penarikan/belanja.

---

## 🛠️ Stack Teknologi & Dependensi

- **Framework**: Laravel 8.x (PHP 8.2 compatible)
- **Runtime & Web Server**: FrankenPHP (`dunglas/frankenphp:php8.2`) di dalam Docker Container `roja-admin`
- **Database**: MySQL (Database: `roja`, Prefix: `tbr_`)
- **Key Packages**:
  - `barryvdh/laravel-dompdf` — Generate dokumen/laporan PDF
  - `maatwebsite/excel` — Import/Export laporan spreadsheet
  - `simplesoftwareio/simple-qrcode` — Generate QR Code E-Wallet
  - `spatie/db-dumper` — Automated MySQL database backup via Artisan
  - `yajra/laravel-datatables-oracle` — Server-side DataTables

---

## ⏰ Background Jobs & Scheduler

Container `roja-admin` menjalankan `supervisord` yang mengelola `schedule:work` dan `queue:work` dengan driver `database`. Jadwal rutin yang dikonfigurasi pada `app/Console/Kernel.php`:

| Command | Jadwal | Deskripsi |
|---|---|---|
| `database:backup` | Sesuai frekuensi di `settings.backup_frequency` | Backup otomatis database MySQL menggunakan `spatie/db-dumper` |
| `auth_log:logout` | Setiap menit | Menandai sesi login yang kedaluwarsa |
| `invoice:duedate` | Setiap hari | Memeriksa dan memperbarui status tagihan yang melewati tanggal jatuh tempo |

---

## 💻 Pengembangan Lokal (Local Development)

### Domain & Port
- **URL Lokal**: `https://admin.local` (di-proxy oleh Caddy Host ke port `8001`)
- **Container Name**: `roja-admin`

### Perintah Penting (melalui Docker CLI)
```bash
# Menjalankan migrasi database (HANYA dijalankan di container admin)
docker exec -it roja-admin php artisan migrate

# Clear cache & config
docker exec -it roja-admin php artisan optimize:clear

# Menjalankan manual backup database
docker exec -it roja-admin php artisan database:backup
```

