<div align="center">

# Smart Money Tracker

Aplikasi web manajemen keuangan pribadi berbasis **CodeIgniter 3** dan **MySQL 8** untuk pencatatan pemasukan, pengeluaran, pengelolaan dompet, anggaran bulanan, lampiran struk privat, ekspor laporan, serta impor mutasi CSV.

[![Framework](https://img.shields.io/badge/CodeIgniter-3.x-EE4323?style=flat-square&logo=codeigniter&logoColor=white)](https://codeigniter.com/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B%20%2F%208.x-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Database](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Google AI Studio](https://img.shields.io/badge/Inspired%20by-Google%20AI%20Studio-4285F4?style=flat-square&logo=google&logoColor=white)](https://aistudio.google.com/)

### [Buka Demo Live](https://web-production-433dad5a.up.railway.app)

</div>

---

## Daftar Isi

- [1. Ringkasan & Fitur Utama](#1-ringkasan--fitur-utama)
- [2. Arsitektur & Alur Transaksi](#2-arsitektur--alur-transaksi)
- [3. Daftar Modul & Rute](#3-daftar-modul--rute)
- [4. Skema Database](#4-skema-database)
- [5. Instalasi & Konfigurasi](#5-instalasi--konfigurasi)
- [6. Kontribusi & Kredit](#6-kontribusi--kredit)

---

## 1. Ringkasan & Fitur Utama

- **Autentikasi & Keamanan Sesi:** Login, registrasi, dan logout (`POST`-only) berbasis **Ion Auth**, dilengkapi regenerasi ID sesi, proteksi *brute-force*, proteksi CSRF, dan *cookie* `HttpOnly` + `SameSite=Lax`.
- **Manajemen Dompet & Kategori:** CRUD dompet (kas, rekening bank, e-wallet) dan kategori pemasukan/pengeluaran dengan pembatasan akses per pemilik akun dan ID URL terenkripsi (`encode_id` / `decode_id`).
- **Transaksi Atomik & Anggaran Bulanan:** Setiap pencatatan, perubahan, atau penghapusan transaksi memperbarui saldo dompet secara atomik di dalam transaksi database, lengkap dengan pemantauan anggaran bulanan.
- **Lampiran Struk Privat:** Berkas struk disimpan di direktori privat `uploads/struk/` (terproteksi `.htaccess` anti-eksekusi skrip) dan diakses melalui endpoint `File::serve()` bertoken HMAC-SHA256.
- **Dashboard, Ekspor & Impor:** Ringkasan KPI, grafik Chart.js tren bulanan & komposisi pengeluaran, DataTables interaktif, ekspor laporan Excel (`.xls`) & PDF, serta impor mutasi CSV.
- **Saran Kategori Otomatis:** Rekomendasi kategori transaksi berjalan mandiri berbasis aturan lokal, serta menyediakan hook opsional ke Gemini API melalui `AI_API_KEY` pada `.env`.

---

## 2. Arsitektur & Alur Transaksi

```mermaid
flowchart LR
    U["Pengguna (Browser)"] --> A["Auth Controller (Ion Auth)"]
    A --> D["Dashboard Controller"]
    U --> T["Transaksi & Dompet Controller"]
    T --> DB[("MySQL 8 (Transaksi Atomik)")]
    T --> UP["Private Storage (uploads/struk/)"]
    UP --> FS["File::serve() (Token HMAC-SHA256)"]
    D --> EX["Export (Excel / PDF) & Import (CSV)"]
    T --> AI["ai_category_helper (Lokal / Opsional Gemini API)"]
```

---

## 3. Daftar Modul & Rute

| Modul | Controller | Rute Utama | Keterangan |
| :--- | :--- | :--- | :--- |
| **Autentikasi** | `Auth.php` | `/login`, `/register`, `/logout` | Login, registrasi (seed dompet & kategori awal), dan logout `POST` |
| **Dashboard** | `Dashboard.php` | `/dashboard` | KPI saldo, arus kas bulanan, dan grafik Chart.js |
| **Dompet** | `Dompet.php` | `/dompet`, `/dompet/tambah`, `/dompet/edit/{hash}`, `/dompet/hapus/{hash}` | CRUD dompet dengan proteksi kepemilikan akun |
| **Kategori** | `Kategori.php` | `/kategori`, `/kategori/tambah`, `/kategori/edit/{hash}`, `/kategori/hapus/{hash}` | CRUD kategori pemasukan & pengeluaran |
| **Transaksi** | `Transaksi.php` | `/transaksi`, `/transaksi/tambah`, `/transaksi/detail/{hash}`, `/transaksi/suggest-category` | Mutasi saldo atomik, lampiran struk, & saran kategori |
| **Anggaran** | `Anggaran.php` | `/anggaran`, `/anggaran/tambah` | Pengaturan & evaluasi batas anggaran per kategori/bulan |
| **Berkas Privat** | `File.php` | `/file/serve/{token}` | Penyajian struk bertoken HMAC-SHA256 & cek kepemilikan |
| **Ekspor** | `Export.php` | `/export`, `/export/excel`, `/export/pdf` | Unduh rekapitulasi mutasi ke Excel dan cetak PDF |
| **Impor** | `Import.php` | `/import`, `/import/template` | Unggah & validasi mutasi CSV secara massal |

---

## 4. Skema Database

Skema lengkap tersedia di `database/001_schema_smart_money.sql` dengan 8 tabel utama (seluruh tabel bisnis dilengkapi kolom audit `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, dan `deleted_by`):

| Tabel | Fungsi |
| :--- | :--- |
| `tb_users`, `tb_groups`, `tb_users_groups`, `tb_login_attempts` | Manajemen pengguna, grup role, dan pelacakan percobaan login (Ion Auth) |
| `tb_dompet` | Master dompet/rekening milik pengguna beserta saldo aktif |
| `tb_kategori` | Master kategori pemasukan dan pengeluaran |
| `tb_transaksi` | Catatan transaksi pemasukan/pengeluaran dan referensi lampiran struk |
| `tb_anggaran` | Target batas anggaran bulanan per kategori |

---

## 5. Instalasi & Konfigurasi

1. **Salin konfigurasi environment:**
   ```bash
   cp .env.example .env
   ```
   Sesuaikan variabel pada `.env`:
   - `BASE_URL`: URL dasar aplikasi
   - `APP_KEY`: string acak 64-karakter hex
   - `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`: koneksi database MySQL
   - `AI_API_KEY`, `AI_API_URL`, `AI_MODEL`: *(opsional)* jika ingin mengaktifkan saran kategori via Gemini API
2. **Impor skema database:**
   Jalankan berkas `database/001_schema_smart_money.sql` ke database MySQL tujuan.
3. **Akses aplikasi:**
   - Email: `admin@example.com` | Password: `password`
   - Akun demo `budi@example.com` sudah dinonaktifkan pada instance yang berjalan.

### Deploy dengan Docker

Repo ini menyertakan `Dockerfile` (php:8.2-apache) dan `docker-entrypoint.sh` yang membaca variabel `PORT` — kompatibel dengan Railway, Render, Fly.io, maupun Docker lokal.

```bash
docker build -t smart-money-tracker .
docker run -p 8080:8080 -e PORT=8080 \
  -e DB_HOST=host.docker.internal -e DB_PORT=3306 \
  -e DB_USER=root -e DB_PASS=secret -e DB_NAME=db_smart_money \
  -e APP_KEY=$(openssl rand -hex 32) \
  smart-money-tracker
```

Variabel environment yang dibutuhkan: `CI_ENV`, `BASE_URL`, `APP_KEY`, `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`.

---

## Demo Live

Instance publik berjalan di Railway dengan MySQL 9:

**https://web-production-433dad5a.up.railway.app**

---

## 6. Kontribusi & Kredit

- **Konsep & Prototipe Awal:** Proyek ini berawal dari eksperimen dan kontribusi konsep di **[Google AI Studio](https://aistudio.google.com/)** (termasuk ide antarmuka *Smart Money Tracker* dan alur pencatatan keuangan).
- **Implementasi Produksi:** Dibangun ulang menjadi aplikasi web berbasis **CodeIgniter 3**, **MySQL 8**, dan arsitektur MVC terstandarisasi oleh **Abdul Kuswardanu (`vramsir21`)**.
