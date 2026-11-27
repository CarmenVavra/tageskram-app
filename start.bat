@echo off
REM Startet Tageskram: Laravel-Server (Port 8000) und Vite-Dev-Server (Port 5173)
cd /d "%~dp0"

if not exist vendor (
    echo Installiere Composer-Abhaengigkeiten ...
    call composer install
)
if not exist node_modules (
    echo Installiere npm-Abhaengigkeiten ...
    call npm install
)
if not exist database\database.sqlite (
    type nul > database\database.sqlite
    php artisan migrate --seed --force
)

REM Eventuell alte Prozesse beenden, damit keine Port-Konflikte entstehen
call "%~dp0stop.bat" >nul 2>&1

start "Tageskram Backend" cmd /k php artisan serve --host=127.0.0.1 --port=8000
start "Tageskram Vite" cmd /k npm run dev

echo.
echo Tageskram laeuft auf http://127.0.0.1:8000
timeout /t 3 >nul
start "" http://127.0.0.1:8000
