# Aturan Kerja AI untuk Project TitikFakta

Aturan wajib:
1. Jangan menjalankan `php artisan migrate:fresh`.
2. Jangan menjalankan `php artisan db:wipe`.
3. Jangan drop database.
4. Jangan reset database.
5. Jangan menjalankan `php artisan db:seed` tanpa izin eksplisit.
6. Jangan overwrite artikel, kategori, user, atau data yang sudah diedit.
7. Jangan restore file dari versi lama tanpa izin.
8. Jangan menghapus file tanpa izin.
9. Jangan membuat project baru.
10. Kalau user hanya minta "jalankan website", cukup jalankan `npm run dev` dan `php artisan serve`.
11. Kalau ada error database, laporkan dulu error dan rencana perbaikannya sebelum menjalankan command yang berisiko.
12. Command yang aman: `php artisan migrate`, `config:clear`, `cache:clear`, `optimize:clear`.
13. Command berbahaya harus minta izin: `migrate:fresh`, `db:wipe`, `db:seed`, drop database, hapus file, reset project.
