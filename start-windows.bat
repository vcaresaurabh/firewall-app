@echo off
rem Wwwebtech Firewall - run on Windows: double-click this file.
rem Checks the tools, sets everything up the first time, starts the server and opens Chrome.
rem Keep this window open while you use the site; closing it stops the server.
setlocal
cd /d "%~dp0"
title Wwwebtech Firewall

echo.
echo === Checking tools ===
where php >nul 2>nul
if errorlevel 1 goto nophp
where composer >nul 2>nul
if errorlevel 1 goto nocomposer
where npm >nul 2>nul
if errorlevel 1 goto nonode

echo.
echo === PHP packages ===
if not exist vendor\autoload.php (
    call composer install --no-interaction
    if errorlevel 1 goto failed
)
if not exist vendor\minishlink\web-push (
    call composer install --no-interaction
    if errorlevel 1 goto failed
)
echo [ok] vendor

echo.
echo === Site styles and scripts ===
if not exist public\build\manifest.json (
    call npm install --no-audit --no-fund
    if errorlevel 1 goto failed
    call npm run build
    if errorlevel 1 goto failed
)
echo [ok] public\build

rem First free port from 8000 up (another program may already use 8000)
set PORT=8000
:findport
netstat -ano | findstr /R /C:":%PORT% .*LISTENING" >nul
if errorlevel 1 goto portfree
set /a PORT+=1
goto findport
:portfree

echo.
echo === Settings and database ===
php scripts\local-setup.php %PORT%
if errorlevel 1 goto failed

echo Starting the server on port %PORT% ... Chrome opens in a few seconds.
echo Keep this window open. Press Ctrl+C to stop.
echo.
rem Scheduled push notifications: the scheduler checks every minute in its own minimized window
tasklist /v /fi "imagename eq cmd.exe" | findstr /C:"Wwwebtech scheduler" >nul
if errorlevel 1 start "Wwwebtech scheduler" /min cmd /k php artisan schedule:work
start "" cmd /c "timeout /t 4 /nobreak >nul & start "" http://localhost:%PORT%/dashboard"
php artisan serve --host=127.0.0.1 --port=%PORT%
echo.
echo The server stopped.
pause
exit /b 0

:nophp
echo.
echo [X] PHP was not found.
echo     Install Laravel Herd from https://herd.laravel.com/windows (it includes PHP and Composer),
echo     then close this window and double-click start-windows.bat again.
pause
exit /b 1

:nocomposer
echo.
echo [X] Composer was not found.
echo     Install Laravel Herd from https://herd.laravel.com/windows (it includes Composer),
echo     or Composer from https://getcomposer.org/Composer-Setup.exe, then run this file again.
pause
exit /b 1

:nonode
echo.
echo [X] Node.js was not found.
echo     Install Node.js 20 LTS from https://nodejs.org, then run this file again.
pause
exit /b 1

:failed
echo.
echo [X] Setup stopped because of the error above.
echo     Copy the text in this window and send it to get it fixed.
pause
exit /b 1
