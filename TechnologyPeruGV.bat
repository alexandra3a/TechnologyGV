cd /d c:\xampp\htdocs\TechnologyGV
FOR /F "tokens=4 delims= " %%i in ('route print ^| find " 0.0.0.0"') do set localip=%%i
php artisan serve --host=%localip% --port=85

cmd.exe