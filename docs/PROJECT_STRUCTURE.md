# Struktur Proyek TitikFakta

Proyek TitikFakta ini adalah aplikasi berbasis Laravel yang membedakan tanggung jawab masing-masing folder dengan jelas. Berikut adalah penjelasan komponen utamanya:

## 1. Backend (Logika & Konfigurasi Utama)
- **`app/`**: Berisi inti dari aplikasi backend seperti Models (representasi tabel database), Controllers (logika bisnis), dan Middleware.
- **`routes/`**: Tempat mendaftarkan rute-rute aplikasi (seperti `web.php` untuk rute web frontend dan dashboard admin).
- **`config/`**: Kumpulan konfigurasi aplikasi seperti database, cache, session, dan konfigurasi framework lainnya.

## 2. Frontend (Tampilan & Aset Visual)
- **`resources/`**: Tempat menyimpan file yang belum dicompile, seperti Blade templates (`resources/views/`), serta CSS murni dan JavaScript mentah.
- **`public/`**: Folder yang terekspos ke internet. Di sinilah letak file hasil compile dari frontend (seperti CSS/JS yang sudah diproses) serta file publik lainnya (misalnya favicon, logo, dan file upload dari pengguna).
- **`vite.config.js`**: Konfigurasi bundler untuk memproses file aset di folder `resources/` (seperti CSS/JS) ke dalam folder `public/build/`.

## 3. Database (Struktur Data & Konfigurasi)
- **`database/migrations/`**: Berisi file-file yang mendefinisikan struktur tabel database (skema).
- **`database/seeders/`**: Digunakan untuk mengisi tabel database dengan data awal atau data *dummy*.
- **`database/factories/`**: Membuat data palsu dalam jumlah besar yang biasanya dipakai untuk testing dan seeder.
- **`.env`**: File konfigurasi utama lingkungan pengembangan (kredensial database, URL aplikasi, mode debug).

## 4. Storage (Penyimpanan File)
- **`storage/`**: Folder utama untuk menyimpan file yang diunggah pengguna, log framework, serta file sementara/cache yang dihasilkan Laravel. Folder ini tidak bisa diakses langsung melalui URL.
- **`public/storage/`**: Sebuah *symlink* (shortcut) yang mengarah ke `storage/app/public/` sehingga file yang diizinkan untuk publik (seperti gambar artikel atau avatar) dapat diakses via URL web.

## 5. Dependencies (Paket & Pustaka)
- **`composer.json`** & **`vendor/`**: Konfigurasi dan tempat penyimpanan pustaka PHP/Backend.
- **`package.json`** & **`node_modules/`**: Konfigurasi dan tempat penyimpanan pustaka JavaScript/Frontend (seperti Vite atau library JS lainnya).

## 6. Command Penting
Berikut adalah perintah-perintah yang sering digunakan saat pengembangan:
- `npm run dev` : Menjalankan server pengembangan Vite untuk mengompilasi aset (Frontend) secara *real-time*.
- `php artisan serve` : Menjalankan server bawaan PHP untuk menjalankan website lokal di port `8000` (Backend).
- `php artisan migrate` : Mengeksekusi file *migrations* untuk membuat atau mengubah tabel di database sesuai skema terbaru.
- `php artisan db:seed` : Mengisi database yang kosong dengan data default atau data *dummy* dari file *seeders*.
