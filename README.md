# Smart Money Tracker (CodeIgniter 3)

Aplikasi web manajemen keuangan pribadi berbasis **CodeIgniter 3** dan **MySQL 8** dengan autentikasi `Ion Auth`, manajemen multi-dompet atomik, kategori pemasukan/pengeluaran, anggaran bulanan, unggahan struk privat bertoken HMAC-SHA256, ekspor Excel/PDF, impor mutasi CSV, dan hook opsional saran kategori AI.

## Fitur Utama
- **Autentikasi & Keamanan**: `Ion Auth` (Bcrypt cost 10, `track_login_attempts`, `sess_regenerate(TRUE)`), CSRF aktif, cookie `HttpOnly` & `SameSite=Lax`, URL ID obfuscation (`encode_id`/`decode_id`), serta isolasi kepemilikan `user_id` anti-IDOR.
- **Audit Trail & Soft Delete**: Seluruh tabel memiliki 6 kolom audit INT (`created_at/by`, `updated_at/by`, `deleted_at/by`) dan mekanisme soft delete.
- **Dompet, Kategori, Transaksi & Anggaran**: Mutasi saldo dompet dibungkus transaksi database atomik (`trans_start()` / `trans_complete()`).
- **Struk Privat**: Unggahan struk disimpan di `./uploads/struk/` dengan `.htaccess` anti-PHP dan dilayani melalui `File::serve()` bertoken HMAC-SHA256.
- **Dashboard & Laporan**: Grafik Chart.js (tren 6 bulan & komposisi pengeluaran), DataTables dengan paginasi `<` / `>` dan persistensi `localStorage`, ekspor Excel/PDF bulanan, serta impor mutasi CSV.
- **Hook AI Opsional**: Endpoint `POST /transaksi/suggest-category` membaca `AI_API_KEY` dari `.env` (jika kosong, otomatis memakai aturan kata kunci lokal).

## Akun Bawaan (Seed)
- **Admin**: `admin@example.com` / `password`
- **Member Demo**: `budi@example.com` / `password`

## Pengaturan Lokal
1. Salin `.env.example` ke `.env` dan sesuaikan `BASE_URL`, kredensial MySQL, serta `APP_KEY`.
2. Impor skema dan seed awal dari `database/001_schema_smart_money.sql`.
3. Akses `http://localhost:8000/personal/smart-money-tracker/`.
