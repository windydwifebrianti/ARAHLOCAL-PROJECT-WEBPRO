@echo off
title ARAHLOCAL Local Server
echo ====================================================
echo   ARAHLOCAL - Tropical Modern Travel Marketplace
echo   Starting Laravel server...
echo   URL: http://127.0.0.1:8000
echo   (Tekan Ctrl+C untuk berhenti)
echo ====================================================
cd /d "%~dp0"
php artisan serve --host=127.0.0.1 --port=8000
pause
