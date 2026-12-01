@echo off
setlocal

if "%~2"=="" (
    echo Usage: encdec ^<filename^> ^<yourname^>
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

set "file=%~1"
set "name=%~2"
set "key=%name%key.hex"

if not exist "%file%" (
    echo File not found: "%file%"
    exit /b 1
)

echo Step 1: Generating a 32-byte shared key
"%OPENSSL_EXE%" rand -hex -out "%key%" 32
if errorlevel 1 exit /b 1

echo Step 2: Encrypting file with AES-256-CBC and PBKDF2
"%OPENSSL_EXE%" enc -aes-256-cbc -pbkdf2 -salt -in "%file%" -out "%file%.enc" -pass file:"%key%"
if errorlevel 1 exit /b 1

echo Step 3: Hashing original file with SHA-256
"%OPENSSL_EXE%" dgst -sha256 -binary -out "%file%.sha256" "%file%"
if errorlevel 1 exit /b 1

echo Step 4: Decrypting file
"%OPENSSL_EXE%" enc -d -aes-256-cbc -pbkdf2 -in "%file%.enc" -out "%file%.dec" -pass file:"%key%"
if errorlevel 1 exit /b 1

echo Step 5: Comparing original and decrypted files
fc.exe /b "%file%" "%file%.dec" >nul
if errorlevel 1 (
    echo ERROR: Original and decrypted files differ.
    exit /b 1
)
echo Original and decrypted files match.

echo Step 6: Hashing decrypted file with SHA-256
"%OPENSSL_EXE%" dgst -sha256 -binary -out "%file%.dec.sha256" "%file%.dec"
if errorlevel 1 exit /b 1

echo Step 7: Comparing hashes
fc.exe /b "%file%.sha256" "%file%.dec.sha256" >nul
if errorlevel 1 (
    echo ERROR: SHA-256 hashes differ.
    exit /b 1
)

echo All operations completed successfully.
endlocal
