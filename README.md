How to Set Laravel Frame work - Xampp -  Manual - Breeze - Laravel 12

Nomor   = Langkah-Langkah
!	= Kendala Yang ditemukan
><	= Solusi

1. Unduh Xampp
2. Hubungkan Xampp Php kedalam pc enviroment dengan Enviroment Variable/path
3. Check Hubungan Php dan Perangkat dengan 'PHP --v' di cmd
4. Unduh composer Innstaller dan pasang.
5. Check Composer Instalasi di cmd dengan mengentik 'Composer'
6. Buka Folder yang ingin digunakan untuk menyimpan laravel -> C:\xampp\htdocs (untuk penghubungan local server)
7. Buka CMD dari path history drive dengan mengetik 'cmd'
8. buat framework project dengan menegtik'composer create-project --prefer-dist laravel/laravel:^12.0 (nama project)'
! "git was not found in your path skipping source download"
>< Unduh Git
! "Failed to download laravel/laravel from dist..."
>< Buka Xampp - Apache - Config - PHP.ini => Edit - Find Next (f3) => ;Extention=zip hapus ; dan save
9. Create Data Base kosong MySQL xampp apache
10. samakan Data/Nama database dengan Laravel .env dengan VSC
11. Buka CMD Terminal VSC (Ctrl + `) ketik composer 'composer require laravel/breeze --dev'
12. Ketik 'php artisan breeze:install'
13. Blade
14. Support dark mode
15. PTEST
16. ketik 'npm install && npm run dev'
! "npm is not recognized"
>< Unduh node js
17. Ketik 'php artisan migrate'
! "Nothing to migrate.."
>< php artisan migrate:reset => php artisan migrate
18. Buka localhost:8000 on chrome
! "Vite manifest not found.."
><. Ketik 'npm build run' di terminal
19. Register
20. Logged to Dashboard.
