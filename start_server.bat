@echo off
echo Démarrage du serveur du label de musique...
echo.
cd /d "%~dp0"
python run_server.py
pause
