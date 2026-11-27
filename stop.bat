@echo off
REM Beendet Laravel-Server (Port 8000) und Vite-Dev-Server (Port 5173)
cd /d "%~dp0"

for %%P in (8000 5173) do (
    for /f "tokens=5" %%A in ('netstat -ano ^| findstr /R /C:":%%P .*LISTENING"') do (
        taskkill /F /T /PID %%A >nul 2>&1
    )
)

taskkill /F /FI "WINDOWTITLE eq Tageskram Backend*" >nul 2>&1
taskkill /F /FI "WINDOWTITLE eq Tageskram Vite*" >nul 2>&1

if exist public\hot del /q public\hot
echo Tageskram wurde gestoppt.
