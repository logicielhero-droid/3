@echo off
echo Verification de Python...
py --version
echo.
echo Installation des packages Python requis...
py -m pip install -r requirements.txt
echo Installation terminee!
pause
