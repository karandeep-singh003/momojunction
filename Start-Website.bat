@echo off
cd /d "%~dp0"
set "PHP=D:\XAMPP\php\php.exe"
if not exist "%PHP%" set "PHP=C:\xampp\php\php.exe"
if not exist "%PHP%" set "PHP=php"
if not exist ".env" (
  copy ".env.example" ".env" >nul
  "%PHP%" artisan key:generate
)
echo Band karne ke liye yeh window close kar do.
start "" http://127.0.0.1:8000
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
pause
