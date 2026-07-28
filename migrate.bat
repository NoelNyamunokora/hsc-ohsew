@echo off
setlocal enabledelayedexpansion

REM Find PHP executable
for /f "tokens=*" %%i in ('where php.exe 2^>nul') do (
    set "PHP_PATH=%%i"
    goto :found_php
)

REM If not found in PATH, try common locations
if not defined PHP_PATH (
    if exist "C:\xampp\php\php.exe" (
        set "PHP_PATH=C:\xampp\php\php.exe"
    ) else if exist "C:\wamp\bin\php\php.exe" (
        set "PHP_PATH=C:\wamp\bin\php\php.exe"
    ) else (
        echo PHP not found
        exit /b 1
    )
)

:found_php
echo Using PHP: !PHP_PATH!
"!PHP_PATH!" artisan migrate --force
pause
