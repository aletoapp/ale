@echo off
chcp 65001 >nul
cd /d "%~dp0"
where ffmpeg >nul 2>nul
if errorlevel 1 (
  echo ffmpeg nao encontrado. Instale com:  winget install Gyan.FFmpeg
  echo Depois feche e abra esta janela e rode de novo.
  pause
  exit /b 1
)
if not exist original mkdir original
rem 1.mp4 = Home (cortado em 7s) | 2.mp4 = Portfolio (duracao inteira)
call :opt 1 7
call :opt 2 0
echo.
echo Pronto. Os originais ficaram em "original\".
pause
exit /b 0

:opt
if not exist "%~1.mp4" if not exist "original\%~1.mp4" (echo %~1.mp4 nao encontrado & goto :eof)
if not exist "original\%~1.mp4" copy "%~1.mp4" "original\%~1.mp4" >nul
set "T="
if not "%~2"=="0" set "T=-t %~2"
ffmpeg -y -v error -i "original\%~1.mp4" %T% -vf "scale='min(1280,iw)':-2" -r 30 -c:v libx264 -preset slow -crf 24 -profile:v high -pix_fmt yuv420p -c:a aac -b:a 96k -ac 2 -shortest -movflags +faststart "%~1.mp4"
for %%F in ("%~1.mp4") do echo %~1.mp4 otimizado: %%~zF bytes
goto :eof
