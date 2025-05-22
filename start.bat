@echo off
echo ======================================
echo Laravel PWA Projekat - Pokretanje...
echo ======================================

REM Pokretanje Composer install (ako treba)
echo Instalacija PHP paketa...
composer install

REM Migracije i seederi
echo Pokretanje migracija...
php artisan migrate:fresh --seed --force

REM Storage link
echo Pravljenje symbolic link-a za storage...
php artisan storage:link

REM Instalacija NodeJS paketa
echo Instalacija NPM paketa...
npm install

REM Pokretanje Vite build sistema
echo Pokretanje frontend build-a...
start npm run dev

REM Pokretanje Laravel development servera
echo Pokretanje Laravel servera...
start php artisan serve

echo ======================================
echo Sve je pokrenuto! Otvori browser na: http://127.0.0.1:8000
echo ======================================

pause
