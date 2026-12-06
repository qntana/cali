@echo off
echo [1/2] composer install...
call composer install
echo [2/2] migrate + seed...
php artisan migrate --seed
echo Selesai. Jalankan: php artisan serve
pause
