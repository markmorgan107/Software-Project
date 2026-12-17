@echo off
cd /d "%~dp0"
if not exist "..\..\php\php.exe" (
 echo Extract the CampusGuide folder into XAMPP htdocs first.
 pause
 exit /b 1
)
"..\..\php\php.exe" install.php
if errorlevel 1 (
 echo Check MySQL in the XAMPP Control Panel and the database settings.
 pause
 exit /b 1
)
echo Save the admin password above. Open http://localhost/CampusGuide/
pause
