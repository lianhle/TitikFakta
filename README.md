# TitikFakta - Portal Berita Modern

## Deskripsi Project
TitikFakta adalah platform portal berita digital berbasis web yang dirancang untuk menyajikan informasi terkini dengan cepat, tepat, dan terpercaya. Proyek ini dilengkapi dengan Content Management System (CMS) internal bagi redaksi untuk manajemen artikel secara komprehensif.

## Tech Stack
- **Backend:** Laravel 12, PHP 8.3+
- **Frontend:** Blade Templates, Vanilla CSS, Vanilla JavaScript, Vite
- **Database:** SQLite (Default untuk lokal) / MySQL (Produksi)
- **Tooling:** Composer, NPM

## Cara Setup
Pastikan Node.js, PHP, dan Composer sudah terinstal.
1. Salin `.env.example` ke `.env` (pastikan DB\_CONNECTION sudah disesuaikan, misalnya `sqlite`).
2. Instal dependensi backend: `composer install`
3. Instal dependensi frontend: `npm install`
4. Buat key aplikasi: `php artisan key:generate`
5. Jalankan migrasi dan isi data awal: `php artisan migrate --seed`
6. Tautkan folder storage publik: `php artisan storage:link`

## Cara Menjalankan Project
Proyek ini membutuhkan 2 server yang berjalan bersamaan di terminal berbeda:

1. **Jalankan Frontend (Terminal 1):**
   ```bash
   npm run dev
   ```
   *Ini akan melakukan kompilasi aset frontend seperti CSS & JS secara real-time.*

2. **Jalankan Backend (Terminal 2):**
   ```bash
   php artisan serve
   ```
   *Ini akan menjalankan server Laravel bawaan.*

## Akses Website
Setelah server berjalan, Anda dapat mengakses website pada browser Anda melalui URL berikut:
- **Halaman Utama / Portal Berita:** [http://127.0.0.1:8000](http://127.0.0.1:8000)

## Akses Admin
Untuk masuk ke sistem CMS (Content Management System), kunjungi halaman berikut:
- **Halaman Login Admin:** [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)

**Kredensial Default (Super Admin):**
- **Email:** `admin@titikfakta.id`
- **Password:** `TitikFakta@2025`

## Penjelasan Frontend & Backend
Proyek TitikFakta ini memisahkan tugas frontend dan backend namun tetap dalam satu repositori yang terintegrasi (Monolith):
- **Frontend:** Mengurus antarmuka pengguna (UI). Tampilan dibuat dengan Laravel Blade (`resources/views/`), serta disesuaikan menggunakan CSS dan JavaScript murni yang diproses menggunakan Vite (`vite.config.js`). File yang sudah dikompilasi akan berada di folder `public/`.
- **Backend:** Mengurus logika bisnis dan manajemen data. Dibangun menggunakan framework Laravel (`app/`, `routes/`, `database/`). Backend bertanggung jawab merespons permintaan (request) dari browser, mengambil/menyimpan data ke database, dan merender tampilan yang dikirim ke layar (Blade).

Untuk melihat detail lengkap penataan foldernya, baca [docs/PROJECT_STRUCTURE.md](docs/PROJECT_STRUCTURE.md).
