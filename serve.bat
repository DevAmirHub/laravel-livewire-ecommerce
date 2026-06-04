@echo off
cd /d "%~dp0"
"%USERPROFILE%\.config\herd\bin\php85\php.exe" artisan serve %*
