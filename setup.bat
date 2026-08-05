@echo off
setlocal enabledelayedexpansion
cd /d "%~dp0"

echo Instalando dependencias...
call composer install
if not exist .env copy .env.example .env
if not exist database\database.sqlite type nul > database\database.sqlite

for /f "tokens=*" %%i in ('php -r "echo ini_get('extension_dir');"') do set EXTDIR=%%i
(
echo extension_dir = "%EXTDIR%"
echo extension=pdo_sqlite
echo extension=sqlite3
) > php-local.ini

php -c php-local.ini artisan key:generate --force
php -c php-local.ini artisan migrate:fresh --seed --force
call npm install
call npm run build
echo.
echo Listo. Ejecuta serve.bat para iniciar en http://127.0.0.1:8000
