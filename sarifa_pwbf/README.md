# Laporan Instalasi Project Laravel

Dokumen ini menjelaskan langkah-langkah instalasi dan konfigurasi untuk menjalankan aplikasi Laravel pada proyek `sarifa_pwbf`.

## 1. Ringkasan

Aplikasi ini dibangun dengan Laravel 13.x dan menggunakan:
- PHP 8.3+
- Laravel Framework 13.8
- Filament 5.6
- Vite, Tailwind CSS, dan Alpine.js untuk front-end

## 2. Persyaratan Sistem

Pastikan lingkungan sudah memenuhi:
- PHP 8.3 atau lebih baru
- Composer
- Node.js (disarankan versi 18+)
- NPM atau Yarn
- Database (MySQL, MariaDB, PostgreSQL, atau SQLite)

## 3. Langkah Instalasi

1. Buka folder proyek:
   ```bash
   cd c:\laragon\www\uts_pwbf\sarifa_pwbf
   ```
2. Install dependensi PHP:
   ```bash
   composer install
   ```
3. Install dependensi NPM:
   ```bash
   npm install --ignore-scripts
   ```
4. Salin file lingkungan:
   ```bash
   copy .env.example .env
   ```
5. Generate application key:
   ```bash
   php artisan key:generate
   ```
6. Atur konfigurasi database di file `.env` sesuai lingkungan lokal.

## 4. Migrasi Database

Jalankan migrasi untuk membuat tabel yang diperlukan:
```bash
php artisan migrate
```

Catatan:
- Jika menggunakan SQLite, pastikan file database dibuat atau jalankan `touch database/database.sqlite`.
- Pastikan konfigurasi `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sudah benar.

## 5. Build Aset Frontend

Setelah dependensi Node terpasang, jalankan:
```bash
npm run build
```

Untuk pengembangan dengan hot reload, jalankan:
```bash
npm run dev
```

## 6. Menjalankan Aplikasi

Untuk menjalankan server lokal Laravel:
```bash
php artisan serve
```

Kemudian buka browser di:
```text
http://127.0.0.1:8000
```

## 7. Tes Aplikasi

Untuk menjalankan pengujian otomatis, gunakan:
```bash
php artisan test
```

## 8. Catatan Tambahan

- Proyek ini memiliki konfigurasi Filament pada `app/Filament` dan `app/Providers/Filament`.
- Jika menggunakan Laravel Breeze atau paket lainnya, pastikan semua package sudah terpasang dengan benar.
- Jika terjadi error permission pada file, periksa hak akses folder dan file `.env`.

## 9. Referensi Perintah Composer

Beberapa perintah penting yang tersedia pada `composer.json`:
- `composer setup` : install dependensi, salin `.env`, generate key, migrasi, dan build aset.
- `composer test`  : membersihkan config lalu menjalankan test.

---

Dokumen ini dibuat sebagai laporan instalasi untuk membantu setup lingkungan lokal dan menjalankan aplikasi Laravel pada proyek `sarifa_pwbf`.
