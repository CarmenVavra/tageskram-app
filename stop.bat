@echo off
REM Beendet Laravel-Server (Port 8555) und Vite-Dev-Server (Port 6750)
cd /d "%~dp0"

powershell -NoProfile -Command "Get-NetTCPConnection -LocalPort 8555,6750 -State Listen -ErrorAction SilentlyContinue | ForEach-Object { Stop-Process -Id $_.OwningProcess -Force -ErrorAction SilentlyContinue }"

taskkill /F /FI "WINDOWTITLE eq Tageskram Backend*" >nul 2>&1
taskkill /F /FI "WINDOWTITLE eq Tageskram Vite*" >nul 2>&1

if exist public\hot del /q public\hot
echo Tageskram wurde gestoppt.
