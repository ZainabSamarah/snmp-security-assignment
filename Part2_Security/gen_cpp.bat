@echo off
setlocal

if "%~1"=="" (
    echo Usage: gen_cpp ^<YourName^>
    exit /b 1
)

set "OPENSSL_EXE=%ProgramFiles%\OpenSSL-Win64\bin\openssl.exe"
if not exist "%OPENSSL_EXE%" set "OPENSSL_EXE=openssl"
if /i "%OPENSSL_EXE%"=="openssl" (
    where openssl.exe >nul 2>&1
    if errorlevel 1 (
        echo OpenSSL was not found. Install it or reopen Command Prompt.
        exit /b 1
    )
)

set "name=%~1"
set "key=%name%PrivateKey.pem"
set "cert=%name%Certificate.pem"
set "pub=%name%PublicKey.pem"

set /p "fullName=Your full name: "
set /p "fatherSurname=Father and surname: "
set /p "registration=University registration number: "
set /p "university=University name: "
set /p "branch=Department or branch: "
set /p "country=Country code (for example IL): "
if "%fullName%"=="" exit /b 1
if "%fatherSurname%"=="" exit /b 1
if "%registration%"=="" exit /b 1
if "%university%"=="" exit /b 1
if "%branch%"=="" exit /b 1
if "%country%"=="" exit /b 1
set "subject=/CN=%fullName%/O=%registration%-%fatherSurname%/OU=%university%-%branch%/C=%country%"

"%OPENSSL_EXE%" req -x509 -newkey rsa:2048 -noenc -sha256 -days 365 -keyout "%key%" -out "%cert%" -subj "%subject%"
if errorlevel 1 exit /b 1

"%OPENSSL_EXE%" x509 -in "%cert%" -pubkey -noout > "%pub%"
if errorlevel 1 exit /b 1

echo Generated %key%, %cert%, and %pub%.
start "" notepad "%cert%"
start "" notepad "%key%"
start "" notepad "%pub%"
endlocal
