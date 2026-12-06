#!/bin/sh
composer install && php artisan migrate --seed && echo "Selesai. Jalankan: php artisan serve"
