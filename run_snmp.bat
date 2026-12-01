@echo off
setlocal
cd /d "%~dp0"
if not exist "Part1_SNMP\index.php" (
    echo Could not find Part1_SNMP\index.php. Extract the full assignment folder first.
    pause
    exit /b 1
)
set /p "SNMP_COMMUNITY=SNMP community [public]: "
if "%SNMP_COMMUNITY%"=="" set "SNMP_COMMUNITY=public"
set "PHP_EXE=%LOCALAPPDATA%\Microsoft\WinGet\Packages\PHP.PHP.8.5_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe"
if not exist "%PHP_EXE%" set "PHP_EXE=php"
if /i "%PHP_EXE%"=="php" (
    where php >nul 2>&1
    if errorlevel 1 (
        echo PHP was not found. Install PHP 8.5 or reopen Windows after installing it.
        pause
        exit /b 1
    )
)
start "" "http://127.0.0.1:8501/index.php"
"%PHP_EXE%" -S 127.0.0.1:8501 -t "%~dp0"
pause
