@echo off
cd /d "%~dp0"
where php >nul 2>nul || (echo PHP belum terpasang atau belum masuk PATH. & pause & exit /b 1)
echo AMIGO berjalan di http://127.0.0.1:8000  (Ctrl+C untuk berhenti)
php -d upload_max_filesize=6M -d post_max_size=8M -d max_execution_time=60 -S 127.0.0.1:8000 -t public public/index.php
