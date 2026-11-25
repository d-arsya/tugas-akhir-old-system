# Pondok Roja — Portal Penerimaan Santri Baru (`psb.pondokroja.com`)

Portal publik self-service untuk Penerimaan Santri Baru (PSB) di lingkungan Pondok Roja. Aplikasi ini memfasilitasi calon santri dan orang tua/wali untuk melakukan registrasi secara bertahap (multi-step registration), mengunggah dokumen persyaratan, dan memantau status kelulusan/penerimaan.

---

## 🏛️ Peran dalam Ekosistem Shared-Database

Aplikasi `psb.pondokroja.com` terintegrasi langsung dengan database tunggal `roja` (prefix `tbr_`) dan berbagi penyimpanan berkas dengan Admin Panel.

- **Model & Akses Tabel Kritis**:
  - Model `Member` di aplikasi ini dikonfigurasikan untuk mengakses tabel **`registrants`** (`$table = 'registrants'`).
  - Calon santri baru mendaftar dan dicatat di tabel `registrants`. Data ini kemudian direview dan diproses langsung oleh panitia PSB di aplikasi **Admin Panel (`admin.pondokroja.com`)**.
- **Shared Storage Mount**:
  - Semua lampiran berkas pendaftaran (foto, akta kelahiran, KK, ijazah) disimpan di bawah path yang diatur pada variabel `ADMIN_STORAGE_PATH` (`/var/www/roja-apps/admin.local/storage/app/public`), sehingga file yang diunggah pendaftar otomatis dapat dibaca dan diverifikasi oleh admin tanpa duplikasi file.

---

## 🚀 Fitur & Alur Pendaftaran Utama

1. **Registrasi & Verifikasi Email (`RegisterController`, `MustVerifyEmail`)**
   - Pembuatan akun pendaftar baru (`Member`) dengan verifikasi email otomatis untuk kepastian kepemilikan alamat email.
2. **Pendaftaran Multi-Step (Bertahap)**
   - Formulir pendaftaran dibagi menjadi beberapa tahap terstruktur:
     - `PersonalController` — Identitas pribadi & riwayat penyakit (`DiseaseHistory`)
     - `FamilyController` — Identitas orang tua (Ayah & Ibu)
     - `GuardianController` — Identitas wali santri
     - `IdentityController` — Data domisili & asal sekolah
     - `AttachmentController` — Unggah dokumen persyaratan
   - Data sementara disimpan di session sebelum finalisasi submit.
3. **Alur Perbaikan Data Invalid (`Invalid/`)**
   - Jika dokumen atau data dikembalikan oleh Admin karena tidak valid/kurang jelas, pendaftar diarahkan ke menu perbaikan data (`/invalid/data/*`) untuk mengajukan revisi.
4. **Cetak Bukti Pendaftaran (`PrintController`)**
   - Calon santri dapat mengunduh dan mencetak kartu/bukti pendaftaran resmi jika status registrasi dinyatakan lengkap/diterima.

---

## 🛠️ Stack Teknologi & Dependensi

- **Framework**: Laravel 8.x (PHP 8.2 compatible)
- **Runtime & Web Server**: FrankenPHP (`dunglas/frankenphp:php8.2`) di dalam Docker Container `roja-psb`
- **Database**: MySQL (Database: `roja`, Prefix: `tbr_`)
- **Key Packages**:
  - `laravel/ui` (^3.3) — UI Scaffolding & Auth
  - `fideloper/proxy` (^4.4) — Trusted Proxy untuk header reverse proxy Caddy

---

## 💻 Pengembangan Lokal (Local Development)

### Domain & Port
- **URL Lokal**: `https://psb.local` (di-proxy oleh Caddy Host ke port `8003`)
- **Container Name**: `roja-psb`

### Perintah Penting (melalui Docker CLI)
```bash
# Clear cache & config
docker exec -it roja-psb php artisan optimize:clear

# Menjalankan queue worker (untuk pengiriman email verifikasi)
docker exec -it roja-psb php artisan queue:work
```

