REM https://www.windowscentral.com/how-create-and-run-batch-file-windows-10
REm @echo off
REM Generate Prite key/ certificate files and sore them in the files in the subfolder /out

REM openssl req -newkey rsa:2048 -nodes -keyout privatekey.pem -x509 -days 365 -out RaedCertificate.pem

REM Display the contents of the certificate and store it in the file rev.txt
REM openssl x509 -text -noout -in RaedCertificate.pem > CertificateContents.txt

start chrome http://slproweb.com/products/Win32OpenSSL.html
start chrome https://www.keycdn.com/blog/openssl-tutorial
set message = Opened Sites
echo %message%
rem set b =%1%
rem echo 'rrr%1% 56655%2%'
