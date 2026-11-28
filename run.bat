@echo off
cd /d "%~dp0siteb2"
echo =======================================================
echo Starting PHP Server at http://localhost:8000 ...
echo Close this window to stop the server.
echo =======================================================
start http://localhost:8000/index.php?id=gbook
if exist "%~dp0php\php.exe" (
    "%~dp0php\php.exe" -S localhost:8000
) else (
    php -S localhost:8000
)
pause
