# Sistem Informasi PuskoPabri 2026

Aplikasi manajemen koperasi terpadu untuk **PuskoPabri Sumatera Barat** (1 Kantor Pusat Lubuk Alung & 6 Kantor Cabang, 58 Resort) yang telah dibangun menggunakan **Laravel 13**, **PHP 8.6 (Docker)**, dan **MySQL terbaru (`mysql:latest`)**.

> **Live Preview UI (Client Testing — GitHub Pages)**:
> https://260199.github.io/sistem-informasi-puskopabri2026/
> *(Catatan: GitHub Pages hanya melayani situs statis sehingga preview online berjalan dengan penyimpanan lokal browser. Untuk backend penuh **Laravel 13 + PHP 8.6 + MySQL**, jalankan via Docker Compose di bawah ini atau deploy ke hosting Docker/PHP seperti Railway, Render, Fly.io, atau VPS.)*

---

## Arsitektur & Stack Terbaru

| Komponen | Versi / Image |
| --- | --- |
| Backend Framework | **Laravel 13** (`v13.50+`) |
| Runtime PHP (Docker) | **`php:8.6-fpm-alpine`** (OPcache, PDO MySQL, GD, Intl, Zip, BCMath) |
| Web Server | **`nginx:alpine`** (FastCGI, security headers, upload 32MB) |
| Database (Docker) | **`mysql:latest`** (`utf8mb4_unicode_ci`) |
| Frontend UI | Tailwind CSS, Chart.js 4, Lucide Icons, SweetAlert2, SheetJS (Excel) |
| Autentikasi & Keamanan | Bcrypt password hashing, Session Auth + CSRF, Rate Limiting (5x/60d), RBAC 4 Peran, safe formula parser (tanpa `eval`) |

---

## Fitur Utama

- **Landing Page & Peta Cabang**: Hero slideshow, marquee informasi, detail 6 kantor cabang + Google Maps interaktif.
- **Dashboard Analitik**: KPI ringkas, tren 12 bulan (Chart.js), filter per kantor/bulan/tahun, growth MoM.
- **Rekap Harian & Validasi Hari Kerja**: Perhitungan otomatis **14 rumus resmi PuskoPabri** di server & client, wajib foto bukti untuk Casbon > 0, validasi urutan Senin–Jumat, kunci status FINAL, dan import Excel (`.xlsx`).
- **Auto-Sync Buku Kas Kantor**: Setiap transaksi Casbon di Rekap Harian tersinkronisasi otomatis menjadi mutasi *Kas Keluar — Pencairan Casbon*.
- **Saldo Awal & Audit**: Manajemen kas induk kantor, saldo awal resort (termasuk data 2025 Cabang Payakumbuh), audit selisih saldo, dan peralihan saldo resort.
- **Laporan & Pengaturan**: Laporan Simpanan, Laporan Ringkas, Master Cabang/Resort, Manajemen User RBAC, Kustomisasi 14 Rumus, Log Email Notifikasi, Backup/Restore JSON, serta Blueprint Database.

---

## Cara Menjalankan dengan Docker (PHP 8.6 + MySQL Terbaru)

Pastikan Docker & Docker Compose sudah terpasang, lalu jalankan:

```bash
git clone https://github.com/260199/sistem-informasi-puskopabri2026.git
cd sistem-informasi-puskopabri2026

# Opsional: salin dan sesuaikan kredensial env
cp .env.docker.example .env

# Build & jalankan seluruh stack (Laravel + Nginx + MySQL terbaru)
docker compose up -d --build
```

Entrypoint container akan otomatis:
1. Menunggu hingga container MySQL siap.
2. Membuat `APP_KEY` otomatis jika belum diisi.
3. Menjalankan `php artisan migrate --force`.
4. Menjalankan `php artisan db:seed --force` (idempotent — tidak menggandakan data saat restart).
5. Mengaktifkan cache konfigurasi, route, dan view Laravel.

Akses aplikasi di:
- Aplikasi Web: **http://localhost:8000**
- Healthcheck & Info Versi: **http://localhost:8000/health**

---

## Akun Pengujian Default (Seeded dengan Bcrypt)

> ⚠️ **Penting**: Segera ubah seluruh password default sebelum digunakan di lingkungan produksi.

| Peran (RBAC) | Username | Password | Cakupan |
| --- | --- | --- | --- |
| **Super Admin** | `ham260199` | `akuaja001` | Seluruh cabang & pengaturan sistem |
| **Pimpinan** | `pimpinan` | `pimpinan` | Akses pantau seluruh cabang |
| **Admin Staff (Payakumbuh)** | `titindh` | `titin 2026` | Cabang Payakumbuh |
| **Admin Staff (Padang)** | `staff_padang` | `staff123` | Cabang Padang |
| **Admin Staff (Lubuk Alung)** | `staff_lubukalung` | `staff123` | Cabang Lubuk Alung |
| **Admin Staff (Pesisir 1)** | `staff_pesisir1` | `staff123` | Cabang Pesisir 1 |
| **Admin Staff (Pesisir 2)** | `staff_pesisir2` | `staff123` | Cabang Pesisir 2 |
| **Admin Staff (Solok)** | `staff_solok` | `staff123` | Cabang Solok |
| **Kepala Cabang** | `kacab_la` / `kacab_padang` / `kacab_pyk` / `kacab_ps1` / `kacab_ps2` / `kacab_solok` | `kacab123` | Pantau cabang masing-masing |

---

## Ringkasan API Endpoint

| Method | Endpoint | Akses | Deskripsi |
| --- | --- | --- | --- |
| `GET` | `/health` | Publik | Cek status Laravel, versi PHP, & koneksi MySQL |
| `GET` | `/api/bootstrap` | Publik / Auth | Data awal publik (Landing) atau state penuh sesuai RBAC |
| `POST` | `/api/login` | Publik | Login session (Bcrypt + Rate Limit 5x/60d) |
| `POST` | `/api/logout` | Auth | Logout & invalidasi session |
| `GET` | `/api/branches` | Publik | Daftar 6 kantor cabang |
| `GET` | `/api/formulas` | Publik | Daftar 14 rumus resmi |
| `PUT` | `/api/formulas/{key}` | Super Admin | Ubah rumus & hitung ulang seluruh rekap |
| `GET` | `/api/resorts` | Auth (Scoped) | Daftar resort sesuai hak akses cabang |
| `GET` | `/api/records` | Auth (Scoped) | Filter rekap harian per cabang/resort/bulan/tanggal |
| `POST` | `/api/records` | Super Admin / Staff | Simpan rekap + hitung 14 rumus + sync Casbon ke Kas |
| `DELETE` | `/api/records/{id}` | Super Admin / Staff | Hapus rekap & hitung ulang saldo berantai |
| `POST` | `/api/records/recalculate` | Super Admin | Hitung ulang seluruh rekap harian di server |
| `GET` / `POST` | `/api/cash-transactions` | Auth (Scoped) | Buku Kas Kantor masuk/keluar |
| `GET` / `POST` | `/api/users` | Super Admin / Pimpinan | Manajemen pengguna RBAC |
| `POST` | `/api/state/sync` | Auth (Scoped) | Sinkronisasi transaksi SPA ke MySQL secara atomik |

---

## Menjalankan Pengujian Otomatis (Local / CI)

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan test
```

---

## Struktur Direktori Utama

- `app/Http/Controllers/Api/` — Auth, Bootstrap, RekapRecord, Resource, StateSync controllers
- `app/Models/` — 13 Eloquent model (HeadOffice, Branch, Resort, User, RekapRecord, CashTransaction, BalanceTransfer, Formula, SaldoConfig, SaldoAuditLog, EmailConfig, EmailLog, BackupLog, AppSetting)
- `app/Services/` — `FormulaEvaluator` (parser matematika aman tanpa `eval`) & `RekapCalculationService`
- `database/migrations/` & `database/seeders/` — Skema MySQL ternormalisasi & `PuskopabriSeeder`
- `resources/views/app.blade.php` — Frontend terintegrasi penuh dengan API Laravel + MySQL
- `demo/index.html` — Versi preview interaktif statis untuk **GitHub Pages**
- `docker/`, `Dockerfile`, `docker-compose.yml` — Konfigurasi container PHP 8.6 + Nginx + MySQL terbaru
- `.github/workflows/` — Auto-deploy GitHub Pages (`deploy-pages.yml`) & CI PHPUnit (`ci.yml`)

---

## Deploy Full Laravel + MySQL ke Cloud (Opsional)

Karena GitHub Pages bersifat statis, untuk server live client dengan MySQL asli Anda dapat langsung menghubungkan repository ini ke:
- **Railway / Render / Fly.io**: Deteksi otomatis `Dockerfile` + tambahkan plugin/service MySQL.
- **VPS Ubuntu**: Jalankan `docker compose up -d --build` di balik reverse proxy Caddy/Nginx + SSL Let's Encrypt.
