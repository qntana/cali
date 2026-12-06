# Cali Social Area (Laravel 11) - project lengkap

Syarat: PHP 8.2+, Composer, MySQL aktif (mis. XAMPP/Laragon).

1. Ekstrak zip ini, buka terminal di foldernya.
2. Buat database kosong bernama `cali_social_area` (phpMyAdmin atau: CREATE DATABASE cali_social_area;).
3. Jika MySQL kamu pakai password, isi DB_PASSWORD di file `.env`.
4. Sekali saja: `composer install` lalu `php artisan migrate --seed`
   (Windows: cukup klik dua kali setup.bat)
5. `php artisan serve` lalu buka http://127.0.0.1:8000

Akun: staff@cali.test / password123  |  customer@cali.test / password123
Upload foto produk tersimpan di public/storage (tanpa storage:link).
Warna brand: public/css/cali.css (variabel --cali).
