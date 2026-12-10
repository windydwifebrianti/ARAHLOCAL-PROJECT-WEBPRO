@echo off
title ARAHLOCAL Frontend Preview Server
echo ====================================================
echo   ARAHLOCAL - Tropical Modern Travel Marketplace
echo   Starting local PHP Blade preview server...
echo   URL: http://127.0.0.1:8000
echo ====================================================
cd /d "%~dp0"
php -S 127.0.0.1:8000 -t public public\index.php
pause
