@echo off
echo ======================================
echo Laravel PWA Projekat - Pokretanje...
echo ======================================

REM Instalacija PHP paketa
echo Instalacija PHP paketa...
call composer install

REM Pokretanje migracija i seedera
echo Pokretanje migracija...
call php artisan migrate:fresh --seed --force

REM Pravljenje symbolic link-a za storage
echo Pravljenje symbolic link-a za storage...
call php artisan storage:link

REM Instalacija NodeJS paketa
echo Instalacija NPM paketa...
call npm install

REM Pokretanje frontend build-a (otvara se u posebnom prozoru)
echo Pokretanje frontend build-a...
start cmd /k "npm run dev"

REM Pokretanje Laravel servera (otvara se u posebnom prozoru)
echo Pokretanje Laravel servera...
start cmd /k "php artisan serve"

echo ======================================
echo Sve je pokrenuto! Otvori browser na: http://127.0.0.1:8000
echo ======================================

pause
